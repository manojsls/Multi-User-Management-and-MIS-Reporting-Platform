const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const BaseService = require("../../services/BaseService");
const Transaction = require("../../models/transactions.model");
const Template = require("../../models/template.model");
const TemplateType = require("../../models/templateTypes.model");
const TemplateField = require("../../models/templateFields.model");

const mongoose = require("mongoose");
const { STATUS, USER_TYPE } = require("../../../config/constants");
const {
  success,
  conflict,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const {
  franchiseWiseDetailPageSchema,
  dispenserWiseDetailPageSchema,
  productWiseDetailPageSchema,
  dsmWiseDetailPageSchema,
  assetWiseDetailPageSchema,
  receiveFuelPageSchema,
  vendorWiseDetailPageSchema,
} = require("../../validationSchema/backend/general.schema");
const { populate } = require("dotenv");

const transactionService = new BaseService(Transaction);
const templateService = new BaseService(Template);
const templateTypeService = new BaseService(TemplateType);

// TODO: Add Modal map with different Modal and table name
const MODAL_MAP = {
  franchise: "users",
  company: "users",
  product: "productmasters",
};

const SUM_FIELDS = ["deliveredQuantity", "totalAmount"];

async function getTemplateFields(userId, templateTypeOrder, master = false) {
  let templateFields = [];

  const templateType = await templateTypeService.findOne({
    order: templateTypeOrder,
  });

  if (!templateType) {
    throw new ApiError(notFound.code, `Template ${notFound.message.default}`);
  }

  // Fetch User Template
  let userTemplate = {};
  if (!master) {
    userTemplate = await templateService.findOne(
      {
        userId: userId,
        templateType: templateType?._id,
        status: STATUS.active,
      },
      {},
      {
        populate: [
          {
            path: "templateFields.templateId",
            select: "populateType populateOn fieldName fieldDisplayName",
          },
        ],
      }
    );
  }

  // if user Template Not Found fetch Master Template
  if (master || !userTemplate) {
    const masterTemplate = await templateService.findOne(
      {
        templateType: templateType?._id,
        status: STATUS.active,
      },
      {},
      {
        populate: [
          {
            path: "templateFields.templateId",
            select: "populateType populateOn fieldName fieldDisplayName",
          },
        ],
      }
    );

    if (!masterTemplate) {
      throw new ApiError(notFound.code, `Template ${notFound.message.default}`);
    } else {
      templateFields = masterTemplate.templateFields;
    }
  } else {
    templateFields = userTemplate.templateFields;
  }

  return templateFields;
}

async function buildFullAggregationPipeline({ templateFields, sort = {}, skip = 0, limit = 25 }) {
  const lookups = [];
  const project = {};
  const populationFields = {};

  // Extract fields from template
  templateFields
    .sort((a, b) => a.order - b.order)
    .forEach((field) => {
      const item = field.templateId;
      if (!item) return;

      const populateOn = item.populateOn?.trim() || "";
      const fieldName = item.fieldName?.trim();

      if (populateOn) {
        if (populationFields[populateOn]) {
          populationFields[populateOn] += " " + fieldName;
        } else {
          populationFields[populateOn] = fieldName;
        }
      } else {
        project[fieldName] = 1;
      }
    });

  // Generate lookups + unwind + projection
  for (const [path, fields] of Object.entries(populationFields)) {
    const collection = MODAL_MAP[path] || path.toLowerCase() + "s";

    lookups.push(
      {
        $lookup: {
          from: collection,
          localField: path,
          foreignField: "_id",
          as: path,
        },
      },
      {
        $unwind: {
          path: `$${path}`,
          preserveNullAndEmptyArrays: true,
        },
      }
    );

    fields.split(" ").forEach((field) => {
      if (field.trim()) {
        project[`${path}.${field}`] = 1;
      }
    });
  }

  return [
    ...lookups,
    { $project: project },
    ...(Object.keys(sort).length ? [{ $sort: sort }] : []),
    ...(skip ? [{ $skip: skip }] : []),
    ...(limit ? [{ $limit: limit }] : []),
  ];
}

async function buildDateWiseSummaryPipeline({ templateFields, skip = 0, limit = 25 }) {
  const lookups = [];
  const populationFields = {};

  const groupStage = {
    _id: "$fuelingDate", // grouping key
  };

  const addFieldsStage = {
    fuelingDate: {
      $dateToString: { format: "%Y-%m-%d", date: "$fuelingStopTime", timezone: "+05:30" },
    },
  };

  // Split into sumFields vs lastFields based on template
  const lastFields = [];

  templateFields.sort((a, b) => a.order - b.order).forEach((field) => {
    const item = field.templateId;
    if (!item) return;

    const populateOn = item.populateOn?.trim();
    const fieldName = item.fieldName?.trim();

    if (populateOn) {
      // Collect populate fields
      if (!populationFields[populateOn]) {
        populationFields[populateOn] = new Set();
      }
      populationFields[populateOn].add(fieldName);
      lastFields.push(`${populateOn}.${fieldName}`);
    } else {
      if (SUM_FIELDS.includes(fieldName)) {
        groupStage[fieldName] = { $sum: `$${fieldName}` };
      } else {
        groupStage[fieldName] = { $last: `$${fieldName}` };
      }
    }
  });

  // Handle population-based fields
  for (const [path, fieldSet] of Object.entries(populationFields)) {
    const collection = MODAL_MAP[path] || path.toLowerCase() + "s";

    lookups.push(
      {
        $lookup: {
          from: collection,
          localField: path,
          foreignField: "_id",
          as: path,
        },
      },
      {
        $unwind: {
          path: `$${path}`,
          preserveNullAndEmptyArrays: true,
        },
      }
    );

    for (const field of fieldSet) {
      const dottedKey = `${path}.${field}`;
      const aliasKey = `${path}_${field}`;
      groupStage[aliasKey] = { $last: `$${dottedKey}` };
    }
  }

  const pipeline = [
    { $addFields: addFieldsStage },
    ...lookups,
    { $sort: { fuelingStopTime: -1 } },
    { $group: groupStage },
    { $sort: { _id: -1 } },
  ];

  return pipeline;
}

exports.getFranchiseWiseDetailReport = asyncHandler(async (req, res) => {
  const { error, value: validateData } = franchiseWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validateData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validateData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: new mongoose.Types.ObjectId(validateData.franchiseId),
    company: new mongoose.Types.ObjectId(validateData.companyId),
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  if (validateData.search) {
    const regex = new RegExp(`${validateData.search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 1);
    } else {
      templateFields = await getTemplateFields(req.user._id, 1, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildFullAggregationPipeline({
    templateFields,
    sort: { fuelingStopTime: -1 },
    skip: validateData.skip,
    limit: validateData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  // console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

exports.getFranchiseWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = franchiseWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(validatedData.companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(validatedData.franchiseId) },
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  if (validatedData.search) {
    const regex = new RegExp(`${validatedData.search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 2);
    } else {
      templateFields = await getTemplateFields(req.user._id, 2, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildDateWiseSummaryPipeline({
    templateFields,
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  // console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

exports.getDispenserWiseDetailReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = dispenserWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: new mongoose.Types.ObjectId(validatedData.franchiseId),
    company: new mongoose.Types.ObjectId(validatedData.companyId),
    dispenser: new mongoose.Types.ObjectId(validatedData.dispenserId),
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  if (validatedData.search) {
    const regex = new RegExp(`${validatedData.search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }
  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 3);
    } else {
      templateFields = await getTemplateFields(req.user._id, 3, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildFullAggregationPipeline({
    templateFields,
    sort: { fuelingStopTime: -1 },
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  // console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

exports.getDispenserWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = dispenserWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(validatedData.companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(validatedData.franchiseId) },
    dispenser: { $eq: new mongoose.Types.ObjectId(validatedData.dispenserId) },
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  if (validatedData.search) {
    const regex = new RegExp(`${validatedData.search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 4);
    } else {
      templateFields = await getTemplateFields(req.user._id, 4, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildDateWiseSummaryPipeline({
    templateFields,
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  // console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

exports.getProductWiseDetailReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = productWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: new mongoose.Types.ObjectId(validatedData.franchiseId),
    company: new mongoose.Types.ObjectId(validatedData.companyId),
    product: new mongoose.Types.ObjectId(validatedData.productId),
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  if (validatedData.search) {
    const regex = new RegExp(`${validatedData.search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 5);
    } else {
      templateFields = await getTemplateFields(req.user._id, 5, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildFullAggregationPipeline({
    templateFields,
    sort: { fuelingStopTime: -1 },
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

exports.getProductWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = productWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(validatedData.companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(validatedData.franchiseId) },
    product: { $eq: new mongoose.Types.ObjectId(validatedData.productId) },
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  if (validatedData.search) {
    const regex = new RegExp(`${validatedData.search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 6);
    } else {
      templateFields = await getTemplateFields(req.user._id, 6, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildDateWiseSummaryPipeline({
    templateFields,
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  // console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

exports.getDsmWiseDetailReport = asyncHandler(async (req, res) => {
  const { error } = dsmWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, dsmId, startDate, endDate, limit, skip, search } = req.query;

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: franchiseId,
    company: companyId,
    dsm: dsmId,
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const getDsmwiseDetail = await getDetailedReportData(filters, limit, skip);

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getDsmwiseDetail) {
    const totals = getDsmwiseDetail.reduce(
      (accumulator, detail) => {
        if (detail["deliveredQuantity"]) {
          accumulator.totalDeliveredQty += detail["deliveredQuantity"];
        }
        if (detail["totalAmount"]) {
          accumulator.totalAmount += detail["totalAmount"];
        }
        return accumulator;
      },
      { totalDeliveredQty: 0, totalAmount: 0 }
    );

    totalDeliveredQty = totals.totalDeliveredQty;
    totalAmount = totals.totalAmount;
  }
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: getDsmwiseDetail,
        count: totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getDsmwiseDetail ? getDsmwiseDetail.length : 0}  DsmWise Detail Report  ${success.message.found}`
    )
  );
});

exports.getDsmWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error } = dsmWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, dsmId, startDate, endDate, limit, skip, search } = req.query;

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(franchiseId) },
    dsm: { $eq: new mongoose.Types.ObjectId(dsmId) },
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const getDsmwiseSummary = await getAggregatePipelineData(filters, limit, skip);

  if (!getDsmwiseSummary.getSummaryData) {
    throw new ApiError(conflict.code, "No repot data were Found ");
  }

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getDsmwiseSummary) {
    const totals = getDsmwiseSummary.getSummaryData.reduce(
      (accumulator, detail) => {
        if (detail["deliveredQuantity"]) {
          accumulator.totalDeliveredQty += detail["deliveredQuantity"];
        }
        if (detail["totalAmount"]) {
          accumulator.totalAmount += detail["totalAmount"];
        }
        return accumulator;
      },
      { totalDeliveredQty: 0, totalAmount: 0 }
    );

    totalDeliveredQty = totals.totalDeliveredQty;
    totalAmount = totals.totalAmount;
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: getDsmwiseSummary.getSummaryData,
        count: getDsmwiseSummary.totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getDsmwiseSummary.totalCount ? getDsmwiseSummary.totalCount : 0}  Dsmwise Summary Report  ${success.message.found}`
    )
  );
});

exports.getAssetWiseDetailReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = assetWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: new mongoose.Types.ObjectId(validatedData.franchiseId),
    company: new mongoose.Types.ObjectId(validatedData.companyId),
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  filters = validatedData.assetId ? { ...filters, asset: new mongoose.Types.ObjectId(validatedData.assetId) } : filters;

  // if (search) {
  //   const regex = new RegExp(`${search}`);
  //   filters = {
  //     ...filters,
  //     name: { $regex: regex, $options: "i" },
  //   };
  // }

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 9);
    } else {
      templateFields = await getTemplateFields(req.user._id, 9, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildFullAggregationPipeline({
    templateFields,
    sort: { fuelingStopTime: -1 },
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  // console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

exports.getAssetWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = assetWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(validatedData.companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(validatedData.franchiseId) },
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  filters = validatedData.assetId
    ? { ...filters, asset: { $eq: new mongoose.Types.ObjectId(validatedData.assetId) } }
    : filters;

  if (validatedData.search) {
    const regex = new RegExp(`${validatedData.search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 10);
    } else {
      templateFields = await getTemplateFields(req.user._id, 10, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildDateWiseSummaryPipeline({
    templateFields,
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  // console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

exports.getVendorWiseDetailReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = vendorWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }


  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: new mongoose.Types.ObjectId(validatedData.franchiseId),
    company: new mongoose.Types.ObjectId(validatedData.companyId),
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  filters = validatedData.vendorEmail ? { ...filters, vendorEmail: validatedData.vendorEmail } : filters;

  // if (search) {
  //   const regex = new RegExp(`${search}`);
  //   filters = {
  //     ...filters,
  //     name: { $regex: regex, $options: "i" },
  //   };
  // }

  // console.log('FIlters: ', filters);

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 11);
    } else {
      templateFields = await getTemplateFields(req.user._id, 11, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildFullAggregationPipeline({
    templateFields,
    sort: { fuelingStopTime: -1 },
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);
  // console.log("Total Count: ", totalCount);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});


exports.getVendorWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = vendorWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const fuelingStartDate = new Date(validatedData.startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(validatedData.endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(validatedData.companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(validatedData.franchiseId) },
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

   filters = validatedData.vendorEmail ? { ...filters, vendorEmail: validatedData.vendorEmail } : filters;

  if (validatedData.search) {
    const regex = new RegExp(`${validatedData.search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  let templateFields = [];
  // Fetch Template for User
  if (req.user) {
    if (req.user.userType == USER_TYPE.USER_GROUP) {
      templateFields = await getTemplateFields(req.user._id, 12);
    } else {
      templateFields = await getTemplateFields(req.user._id, 12, true);
    }
  }


  // Build Lookup and Project
  let pipeline = await buildDateWiseSummaryPipeline({
    templateFields,
    skip: validatedData.skip,
    limit: validatedData.limit,
  });

  pipeline = [{ $match: filters }, ...pipeline];

  // console.dir(pipeline, { depth: null });

  // Fetch Transaction data
  const transactions = await transactionService.findWithAggregate(pipeline);
  // console.log("Transactions: ", transactions);

  let totalAmount = 0;
  let totalQuantity = 0;
  if (transactions) {
    transactions.forEach((item) => {
      totalQuantity += item?.deliveredQuantity || 0;
      totalAmount += item?.totalAmount || 0;
    });
  }

  // Get Total Count
  const totalCount = await transactionService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        count: totalCount,
        totalDispenseQuantity: totalQuantity,
        totalAmount: totalAmount,
        templateFields: templateFields,
      },
      `${transactions ? transactions.length : 0}  Transactions  ${success.message.found}`
    )
  );
});

const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const BaseService = require("../../services/BaseService");
const Transaction = require("../../models/transactions.model");
const TemplateField = require("../../models/templateFields.model");
const Template = require('../../models/template.model');

const mongoose = require("mongoose");
const { STATUS } = require("../../../config/constants");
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
} = require("../../validationSchema/backend/general.schema");


const transactionService = new BaseService(Transaction);

const templateFieldService = new BaseService(TemplateField);

const companyFieldValue = "company";

const franchiseFieldValue = "franchise";

const dispenserFieldValue = "dispenser";

const tankFieldValue = "tank";

const productFieldValue = "product";

const productPriceFieldValue = "productPrice";

const assetFieldValue = "asset";

const assetOrderIdFieldValue = "assetOrderId";

const dsmFieldValue = "dsm";

const operatorFieldValue = "operator";

const createdByFieldValue = "createdBy";

const updatedByFieldValue = "updatedBy";

const getTemplateDynamicFields = async () => {
  const companyDynamicFields = ["_id"];
  const franchiseDynamicFields = ["_id"];
  const dispenserDynamicFields = ["_id"];
  const tankDynamicFields = ["_id"];
  const productDynamicFields = ["_id"];
  const productPriceDynamicFields = ["_id"];
  const assetDynamicFields = ["_id"];
  const assetOrderIdDynamicFields = ["_id"];
  const dsmDynamicFields = ["_id"];
  const operatorDynamicFields = ["_id"];
  const createdByDynamicFields = ["_id"];
  const updatedByDynamicFields = ["_id"];

  let tempFieldsfilters = {
    populateType: "Y",
  };

  const getTemplateField = await templateFieldService.find(tempFieldsfilters);

  if (getTemplateField) {
    await Promise.all(
      getTemplateField.map((tempFieldInfo, index) => {
        if (tempFieldInfo.populateOn === companyFieldValue) {
          companyDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === franchiseFieldValue) {
          franchiseDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === dispenserFieldValue) {
          dispenserDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === tankFieldValue) {
          tankDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === productFieldValue) {
          productDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === productPriceFieldValue) {
          productPriceDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === assetFieldValue) {
          assetDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === assetOrderIdFieldValue) {
          assetOrderIdDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === dsmFieldValue) {
          dsmDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === operatorFieldValue) {
          operatorDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === createdByFieldValue) {
          createdByDynamicFields.push(tempFieldInfo.fieldName);
        }
        if (tempFieldInfo.populateOn === updatedByFieldValue) {
          updatedByDynamicFields.push(tempFieldInfo.fieldName);
        }
      })
    );
  }
  return {
    companyFields: companyDynamicFields,
    franchiseFields: franchiseDynamicFields,
    dispenserFields: dispenserDynamicFields,
    tankFields: tankDynamicFields,
    productFields: productDynamicFields,
    productPriceFields: productPriceDynamicFields,
    assetFields: assetDynamicFields,
    assetOrderIdFields: assetOrderIdDynamicFields,
    dsmFields: dsmDynamicFields,
    operatorFields: operatorDynamicFields,
    createdByFields: createdByDynamicFields,
    updatedByFields: updatedByDynamicFields,
  };
};
const getDetailedReportData = async (filters = {}, limit = 0, skip = 0) => {
  if (!filters || typeof filters !== "object") {
    throw new ApiError(conflict.code, "Invalid filters provided for aggregation pipeline");
  }
  const getAllFields = await getTemplateDynamicFields();
  const getReportData = await transactionService.find(
    filters,
    {},
    {
      populate: [
        {
          path: companyFieldValue,
          select: getAllFields.companyFields,
        },
        {
          path: franchiseFieldValue,
          select: getAllFields.franchiseFields,
        },
        {
          path: dispenserFieldValue,
          select: getAllFields.dispenserFields,
        },
        {
          path: tankFieldValue,
          select: getAllFields.tankFields,
        },
        {
          path: productFieldValue,
          select: getAllFields.productFields,
        },
        {
          path: productPriceFieldValue,
          select: getAllFields.productPriceFields,
        },
        {
          path: assetFieldValue,
          select: getAllFields.assetFields,
        },
        {
          path: assetOrderIdFieldValue,
          select: getAllFields.assetOrderIdFields,
        },
        {
          path: dsmFieldValue,
          select: getAllFields.dsmFields,
        },
        {
          path: operatorFieldValue,
          select: getAllFields.operatorFields,
        },
        {
          path: createdByFieldValue,
          select: getAllFields.createdByFields,
        },
        {
          path: updatedByFieldValue,
          select: getAllFields.updatedByFields,
        },
      ],
      limit: limit,
      skip: skip,
      sort: "-createdAt",
    }
  );
  return getReportData;
};
const getAggregatePipelineData = async (filters = {}, limit = 0, skip = 0, reportFlag = 0) => {
  if (!filters || typeof filters !== "object") {
    throw new ApiError(conflict.code, "Invalid filters provided for aggregation pipeline");
  }

  const getAllFields = await getTemplateDynamicFields();

  const companyProjection = getAllFields.companyFields.reduce((comProj, fieldIndex) => {
    comProj[`${companyFieldValue}.${fieldIndex}`] = 1;
    return comProj;
  }, {});

  const franchiseProjection = getAllFields.franchiseFields.reduce((franchProj, fieldIndex) => {
    franchProj[`${franchiseFieldValue}.${fieldIndex}`] = 1;
    return franchProj;
  }, {});

  const dispenserProjection = getAllFields.dispenserFields.reduce((dispProj, fieldIndex) => {
    dispProj[`${dispenserFieldValue}.${fieldIndex}`] = 1;
    return dispProj;
  }, {});

  const tankProjection = getAllFields.tankFields.reduce((tankProj, fieldIndex) => {
    tankProj[`${tankFieldValue}.${fieldIndex}`] = 1;
    return tankProj;
  }, {});

  const productProjection = getAllFields.productFields.reduce((prodProj, fieldIndex) => {
    prodProj[`${productFieldValue}.${fieldIndex}`] = 1;
    return prodProj;
  }, {});

  const productPriceProjection = getAllFields.productPriceFields.reduce((prodPriceProj, fieldIndex) => {
    prodPriceProj[`${productPriceFieldValue}.${fieldIndex}`] = 1;
    return prodPriceProj;
  }, {});

  const assetProjection = getAllFields.assetFields.reduce((assetProj, fieldIndex) => {
    assetProj[`${assetFieldValue}.${fieldIndex}`] = 1;
    return assetProj;
  }, {});

  const assetOrderIdProjection = getAllFields.assetOrderIdFields.reduce((assetOIdProj, fieldIndex) => {
    assetOIdProj[`${assetOrderIdFieldValue}.${fieldIndex}`] = 1;
    return assetOIdProj;
  }, {});

  const dsmProjection = getAllFields.dsmFields.reduce((dsmProj, fieldIndex) => {
    dsmProj[`${dsmFieldValue}.${fieldIndex}`] = 1;
    return dsmProj;
  }, {});

  const operatorProjection = getAllFields.operatorFields.reduce((operatorProj, fieldIndex) => {
    operatorProj[`${operatorFieldValue}.${fieldIndex}`] = 1;
    return operatorProj;
  }, {});

  const countPipeline = [
    { $match: { ...filters } },
    {
      $group: {
        _id: {
          date: { $dateToString: { format: "%Y-%m-%d", date: "$fuelingStopTime", timezone: "+05:30" } },
          asset: {
            $cond: [{ $eq: [reportFlag, 10] }, "$asset", null],
          },
        },
      },
    },
    { $count: "totalCount" },
  ];

  const totalCountResult = await transactionService.findWithAggregate(countPipeline);
  const totalCount = totalCountResult[0]?.totalCount || 0;

  const getSkip = parseInt(skip) || 0;
  const getLimit = parseInt(limit) || 25;
  const aggregatePipeline = [
    {
      $match: {
        ...filters,
      },
    },
    {
      $lookup: {
        from: "users",
        localField: companyFieldValue,
        foreignField: "_id",
        as: "companyDetails",
      },
    },

    {
      $lookup: {
        from: "users",
        localField: franchiseFieldValue,
        foreignField: "_id",
        as: "franchiseDetails",
      },
    },
    {
      $lookup: {
        from: "dispensers",
        localField: dispenserFieldValue,
        foreignField: "_id",
        as: "dispenserDetails",
      },
    },

    {
      $lookup: {
        from: "tanks",
        localField: tankFieldValue,
        foreignField: "_id",
        as: "tankDetails",
      },
    },
    {
      $lookup: {
        from: "productmasters",
        localField: productFieldValue,
        foreignField: "_id",
        as: "productDetails",
      },
    },
    {
      $lookup: {
        from: "productprices",
        localField: productPriceFieldValue,
        foreignField: "_id",
        as: "productPriceDetails",
      },
    },
    {
      $lookup: {
        from: "assets",
        localField: assetFieldValue,
        foreignField: "_id",
        as: "assetDetails",
      },
    },

    {
      $lookup: {
        from: "deliveryservicemanagers",
        localField: dsmFieldValue,
        foreignField: "_id",
        as: "dsmDetails",
      },
    },
    {
      $lookup: {
        from: "operators",
        localField: operatorFieldValue,
        foreignField: "_id",
        as: "operatorDetails",
      },
    },
    {
      $lookup: {
        from: "assetorders",
        localField: assetOrderIdFieldValue,
        foreignField: "_id",
        as: "assetOrderIdDetails",
      },
    },

    {
      $addFields: {
        companyDetails: { $arrayElemAt: ["$companyDetails", 0] },
        franchiseDetails: { $arrayElemAt: ["$franchiseDetails", 0] },
        dispenserDetails: { $arrayElemAt: ["$dispenserDetails", 0] },
        tankDetails: { $arrayElemAt: ["$tankDetails", 0] },
        productDetails: { $arrayElemAt: ["$productDetails", 0] },
        productPriceDetails: { $arrayElemAt: ["$productPriceDetails", 0] },
        assetDetails: { $arrayElemAt: ["$assetDetails", 0] },
        dsmDetails: { $arrayElemAt: ["$dsmDetails", 0] },
        operatorDetails: { $arrayElemAt: ["$operatorDetails", 0] },
        assetOrderIdDetails: { $arrayElemAt: ["$assetOrderIdDetails", 0] },
      },
    },
    {
      $addFields: {
        company: {
          $ifNull: ["$companyDetails", { _id: null, name: "Unknown Company name" }],
        },
        franchise: {
          $ifNull: ["$franchiseDetails", { _id: null, name: "Unknown Franchise name" }],
        },
        dispenser: {
          $ifNull: ["$dispenserDetails", { _id: null, dispenserName: "Unknown dispenser name" }],
        },
        tank: {
          $ifNull: ["$tankDetails", { _id: null, tankName: "Unknown tank name" }],
        },
        product: {
          $ifNull: ["$productDetails", { _id: null, name: "Unknown product name" }],
        },
        productPrice: {
          $ifNull: ["$productPriceDetails", { _id: null, price: "Unknown product price" }],
        },

        asset: {
          $ifNull: ["$assetDetails", { _id: null, assetNo: "Unknown asset No." }],
        },
        dsm: {
          $ifNull: ["$dsmDetails", { _id: null, name: "Unknown dsm name" }],
        },
        operator: {
          $ifNull: ["$operatorDetails", { _id: null, name: "Unknown operator name" }],
        },
        assetOrderId: {
          $ifNull: ["$assetOrderIdDetails", { _id: null, orderId: "Unknown asset order id" }],
        },
      },
    },

    {
      $project: {
        ...companyProjection,
        ...franchiseProjection,
        ...dispenserProjection,
        pumpNo: 1,
        nozzleNo: 1,
        ...tankProjection,
        ...productProjection,
        ...productPriceProjection,
        ...assetProjection,
        assetNo: 1,
        ...assetOrderIdProjection,
        ...dsmProjection,
        dsmFirstName: 1,
        ...operatorProjection,
        operatorFirstName: 1,
        orderId: 1,
        localId: 1,
        transactionNo: 1,
        transactionOnlyNo: 1,
        receiptNo: 1,
        kFactorSymbol: 1,
        kFactor: 1,
        fuelingStartTime: 1,
        fuelingStopTime: 1,
        presetQuantity: 1,
        deliveredQuantity: 1,
        unitPrice: 1,
        currency: 1,
        totalAmount: 1,
        initialTotalizer: 1,
        finalTotalizer: 1,
        hourOdoMeter: 1,
        initialTankAtgVolume: 1,
        finalTankAtgVolume: 1,
      },
    },
    {
      $group: {
        _id: {
          date: { $dateToString: { format: "%Y-%m-%d", date: "$fuelingStopTime", timezone: "+05:30" } },
          asset: {
            $cond: [{ $eq: [reportFlag, 10] }, "$asset", null],
          },
        },
        reportsummary: { $push: "$$ROOT" },
        deliveredQuantity: { $sum: "$deliveredQuantity" },
        totalAmount: { $sum: "$totalAmount" },
        company: { $first: "$company" },
        franchise: { $first: "$franchise" },
        dispenser: { $first: "$dispenser" },
        nozzleNo: { $first: "$nozzleNo" },
        product: { $first: "$product" },
        dsm: { $first: "$dsm" },
        asset: { $first: "$asset" },
        assetNo: { $first: "$assetNo" },
        productPrice: { $first: "$productPrice" },
        transactionNo: { $first: "$transactionNo" },
        fuelingStartTime: { $first: "$fuelingStartTime" },
        fuelingStopTime: { $first: "$fuelingStopTime" },
      },
    },
    {
      $sort: { "_id.date": 1 },
    },
    {
      $skip: getSkip,
    },
    {
      $limit: getLimit,
    },
  ];

  const getSummaryData = await transactionService.findWithAggregate(aggregatePipeline);
  const dataWithCount = { getSummaryData: getSummaryData, totalCount: totalCount };

  return dataWithCount;
};

exports.getFranchiseWiseDetailReport = asyncHandler(async (req, res) => {
  const { error } = franchiseWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, startDate, endDate, limit, skip, search } = req.query;

  console.log("Query Data: ", { franchiseId, companyId, startDate, endDate, limit, skip, search });

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: franchiseId,
    company: companyId,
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

  const getFranchisewiseDetail = await getDetailedReportData(filters, limit, skip);

  console.log(getFranchisewiseDetail);

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getFranchisewiseDetail) {
    const totals = getFranchisewiseDetail.reduce(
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
        data: getFranchisewiseDetail,
        count: totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getFranchisewiseDetail ? getFranchisewiseDetail.length : 0}  Franchisewise Detail Report  ${success.message.found}`
    )
  );
});

exports.getFranchiseWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error } = franchiseWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, startDate, endDate, limit, skip, search } = req.query;

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(franchiseId) },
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

  const getFranchisewiseSummary = await getAggregatePipelineData(filters, limit, skip);

  if (!getFranchisewiseSummary.getSummaryData) {
    throw new ApiError(conflict.code, "No repot data were Found ");
  }

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getFranchisewiseSummary) {
    const totals = getFranchisewiseSummary.getSummaryData.reduce(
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
        data: getFranchisewiseSummary.getSummaryData,
        count: getFranchisewiseSummary.totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getFranchisewiseSummary.totalCount ? getFranchisewiseSummary.totalCount : 0}  Franchisewise Summary Report  ${success.message.found}`
    )
  );
});

exports.getDispenserWiseDetailReport = asyncHandler(async (req, res) => {
  const { error } = dispenserWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, dispenserId, startDate, endDate, limit, skip, search } = req.query;

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: franchiseId,
    company: companyId,
    dispenser: dispenserId,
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

  const getDispenserwiseDetail = await getDetailedReportData(filters, limit, skip);

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getDispenserwiseDetail) {
    const totals = getDispenserwiseDetail.reduce(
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
        data: getDispenserwiseDetail,
        count: totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getDispenserwiseDetail ? getDispenserwiseDetail.length : 0}  Dispenser Detail Report  ${success.message.found}`
    )
  );
});

exports.getDispenserWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error } = dispenserWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, dispenserId, startDate, endDate, limit, skip, search } = req.query;

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(franchiseId) },
    dispenser: { $eq: new mongoose.Types.ObjectId(dispenserId) },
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

  const getDispenserwiseSummary = await getAggregatePipelineData(filters, limit, skip);

  if (!getDispenserwiseSummary.getSummaryData) {
    throw new ApiError(conflict.code, "No repot data were Found ");
  }

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getDispenserwiseSummary) {
    const totals = getDispenserwiseSummary.getSummaryData.reduce(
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
        data: getDispenserwiseSummary.getSummaryData,
        count: getDispenserwiseSummary.totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getDispenserwiseSummary.totalCount ? getDispenserwiseSummary.totalCount : 0}  Dispenserwise Summary Report  ${success.message.found}`
    )
  );
});

exports.getProductWiseDetailReport = asyncHandler(async (req, res) => {
  const { error } = productWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, productId, startDate, endDate, limit, skip, search } = req.query;

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: franchiseId,
    company: companyId,
    product: productId,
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

  const getProductwiseDetail = await getDetailedReportData(filters, limit, skip);

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getProductwiseDetail) {
    const totals = getProductwiseDetail.reduce(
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
        data: getProductwiseDetail,
        count: totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getProductwiseDetail ? getProductwiseDetail.length : 0}  Productwise Detail Report  ${success.message.found}`
    )
  );
});

exports.getProductWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error } = productWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, productId, startDate, endDate, limit, skip, search } = req.query;

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(franchiseId) },
    product: { $eq: new mongoose.Types.ObjectId(productId) },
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

  const getProductwiseSummary = await getAggregatePipelineData(filters, limit, skip);

  if (!getProductwiseSummary.getSummaryData) {
    throw new ApiError(conflict.code, "No repot data were Found ");
  }

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getProductwiseSummary) {
    const totals = getProductwiseSummary.getSummaryData.reduce(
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
        data: getProductwiseSummary.getSummaryData,
        count: getProductwiseSummary.totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getProductwiseSummary.totalCount ? getProductwiseSummary.totalCount : 0}  Productwise Detail Report  ${success.message.found}`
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
  const { error } = assetWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, companyId, assetId, startDate, endDate, limit, skip, search } = req.query;
  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: franchiseId,
    company: companyId,
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };
  filters = assetId ? { ...filters, asset: assetId } : filters;

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const getAssetwiseDetail = await getDetailedReportData(filters, limit, skip);

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getAssetwiseDetail) {
    const totals = getAssetwiseDetail.reduce(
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
        data: getAssetwiseDetail,
        count: totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getAssetwiseDetail ? getAssetwiseDetail.length : 0}  AssetWise Detail Report  ${success.message.found}`
    )
  );
});

exports.getAssetWiseSummaryReport = asyncHandler(async (req, res) => {
  const { error } = assetWiseDetailPageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }
  console.log("test filters tet");

  const { franchiseId, companyId, assetId, startDate, endDate, limit, skip, search } = req.query;

  const fuelingStartDate = new Date(startDate + "T00:00:00Z");
  const fuelingEndDate = new Date(endDate + "T23:59:59Z");

  let filters = {
    status: { $ne: STATUS.deleted },
    company: { $eq: new mongoose.Types.ObjectId(companyId) },
    franchise: { $eq: new mongoose.Types.ObjectId(franchiseId) },
    fuelingStopTime: {
      $gte: fuelingStartDate,
      $lte: fuelingEndDate,
    },
  };

  filters = assetId ? { ...filters, asset: { $eq: new mongoose.Types.ObjectId(assetId) } } : filters;

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const getAssetwiseSummary = await getAggregatePipelineData(filters, limit, skip, (reportFlag = 10));

  if (!getAssetwiseSummary.getSummaryData) {
    throw new ApiError(conflict.code, "No repot data were Found ");
  }

  let totalDeliveredQty = 0;
  let totalAmount = 0;

  if (getAssetwiseSummary) {
    const totals = getAssetwiseSummary.getSummaryData.reduce(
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
        data: getAssetwiseSummary.getSummaryData,
        count: getAssetwiseSummary.totalCount,
        totalDispenseQuantity: totalDeliveredQty,
        totalAmount: totalAmount,
      },
      `${getAssetwiseSummary.totalCount ? getAssetwiseSummary.totalCount : 0}  Assetwise Summary Report  ${success.message.found}`
    )
  );
});

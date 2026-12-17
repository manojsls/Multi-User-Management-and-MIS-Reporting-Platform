const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const { setDataToFirebase } = require("../../../utils/firebase");
const BaseService = require("../../services/BaseService");
const Asset = require("../../models/asset.model");
const Dispenser = require("../../models/dispensers.model");
const mongoose = require("mongoose");
const { STATUS } = require("../../../config/constants");
const {
  success,
  conflict,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { getAllWithFranchise, franchisePageSchema } = require("../../validationSchema/backend/general.schema");
const { assetSchema, getAssetWithOrder, getAllAssetSchema } = require("../../validationSchema/backend/asset.schema");

const assetService = new BaseService(Asset);
const dispenserService = new BaseService(Dispenser);

//@description get asset
//@ route GET /api/v1/backend/franchises/asset/upload-asset-images
//@access public

exports.getAsset = asyncHandler(async (req, res) => {
  const { error } = franchisePageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, limit, skip, search } = req.query;

  let filters = {
    status: { $ne: STATUS.deleted },
    franchise: franchiseId,
  };

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const asset = await assetService.find(
    filters,
    {},
    {
      limit: limit,
      skip: skip,
      sort: "-createdAt",
    }
  );

  const totalCount = await assetService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: asset,
        count: totalCount,
      },
      `${asset ? asset.length : 0} Asset ${success.message.found}`
    )
  );
});

//@description get all asset
//@ route route GET /api/v1/backend/franchises/asset//get-all
//@access public
exports.getAllAsset = asyncHandler(async (req, res) => {
  const { error, value } = getAllAssetSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { company, franchise, ignoreAssetWithIds } = value;

  let filters = {
    status: { $ne: STATUS.deleted },
  };

  if (franchise) {
    filters = { ...filters, franchise };
  } else if (company) {
    filters = { ...filters, company };
  }

  if (ignoreAssetWithIds) {
    const assetIds = ignoreAssetWithIds.split(",");
    filters = {
      ...filters,
      _id: { $nin: assetIds.map((id) => new mongoose.Types.ObjectId(id)) },
    };
  }

  const assets = await assetService.find(filters);

  // send res
  return res
    .status(success.code)
    .json(
      new ApiResponse(success.code, { data: assets }, `${assets ? assets.length : 0} Asset ${success.message.found}`)
    );
});

exports.getAllVendors = asyncHandler(async (req, res) => {
  const { error, value } = getAllAssetSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { company, franchise, ignoreAssetWithIds } = value;

  let filters = {
    vendorEmail: { $nin: [null, ""] },
    status: { $ne: STATUS.deleted },
  };

  if (franchise) {
    filters = { ...filters, franchise: { $eq: new mongoose.Types.ObjectId(franchise) } };
  } else if (company) {
    filters = { ...filters, company: { $eq: new mongoose.Types.ObjectId(company)} };
  }

  if (ignoreAssetWithIds) {
    const assetIds = ignoreAssetWithIds.split(",");
    filters = {
      ...filters,
      _id: { $nin: assetIds.map((id) => new mongoose.Types.ObjectId(id)) },
    };
  }

  const pipeline = [
    {
      $match: filters,
    },
    {
      $group: {
        _id: {
          vendorName: "$vendorName",
          vendorEmail: "$vendorEmail",
        },
      },
    },
    {
      $project: {
        _id: 0,
        vendorName: "$_id.vendorName",
        vendorEmail: "$_id.vendorEmail",
      },
    },
  ];

  const assets = await assetService.findWithAggregate(pipeline);

  // send res
  return res
    .status(success.code)
    .json(
      new ApiResponse(success.code, { data: assets }, `${assets ? assets.length : 0} Vendors ${success.message.found}`)
    );
});

exports.getAssetsWithOrder = asyncHandler(async (req, res) => {
  const { error, value } = getAssetWithOrder.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { company, franchise, deliveryDate } = value;

  let filters = {
    status: { $ne: STATUS.deleted },
  };

  if (franchise) {
    filters = {
      ...filters,
      franchise: { $eq: new mongoose.Types.ObjectId(franchise) },
    };
  } else if (company) {
    filters = {
      ...filters,
      company: { $eq: new mongoose.Types.ObjectId(company) },
    };
  }

  //console.log("Filters: ", filters);

  const aggregatePipeline = [
    {
      $match: {
        ...filters, // Any initial filters you want to apply
      },
    },
    {
      $lookup: {
        from: "assetorders",
        localField: "_id",
        foreignField: "asset",
        as: "assetOrders",
      },
    },
    {
      $unwind: {
        path: "$assetOrders",
        preserveNullAndEmptyArrays: true, // Keep Asset records even if they don't have matching AssetOrders
      },
    },
    {
      $addFields: {
        deliveryDateStr: {
          $dateToString: { format: "%Y-%m-%d", date: "$assetOrders.deliveryDate" },
        },
      },
    },
    {
      $match: {
        $or: [
          { deliveryDateStr: { $eq: new Date("2025-02-27").toISOString().slice(0, 10) } }, // Match the date part
          { assetOrders: { $size: 0 } }, // Or when there are no matching orders
        ],
        "assetOrders.status": 1, // Ensure active orders
      },
    },
    {
      $project: {
        _id: 1,
        assetNo: 1,
        "assetOrders.deliveryDate": 1,
        "assetOrders.status": 1,
      },
    },
  ];

  const asset = await Asset.aggregate(aggregatePipeline);
  console.log(asset);
  // console.log("Pipeline: ", aggregatePipeline);

  // const asset = await assetService.findWithAggregate(aggregatePipeline);

  // send res
  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: asset }, `${asset ? asset.length : 0} Asset ${success.message.found}`));
});

//@description get asset details
//@ route GET /api/v1/backend/franchises/asset//details/:id
//@access public
exports.getAssetDetails = asyncHandler(async (req, res) => {
  const asset = await assetService.findById(req.params.id);

  if (!asset) {
    throw new ApiError(notFound.code, `Asset ${notFound.message.default}`);
  }

  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: asset }, `Asset ${success.message.found}`));
});

//@description create asset details
//@ route GET /api/v1/backend/franchises/asset/details/:id
//@access public

exports.createAsset = asyncHandler(async (req, res) => {
  const { error, value } = assetSchema.validate(req.body);

  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const assetExistsAssetNo = await assetService.findOne({ franchise:value.franchise, assetNo: value.assetNo, status: STATUS.active });
  if (assetExistsAssetNo) {
    throw new ApiError(conflict.code, conflict.message.asset_exists);
  }

  if (value.tagId != "") {
    const assetExistsTagId = await assetService.findOne({ franchise:value.franchise, tagId: value.tagId, status: STATUS.active });
    if (assetExistsTagId) {
      throw new ApiError(conflict.code, conflict.message.asset_tag_exists);
    }
  }

  const asset = await assetService.create({
    ...value,
    createdBy: req.user._id,
    createdIp: req.ip,
    updatedBy: req.user._id,
    updatedIp: req.ip,
  });

  const createdAsset = await assetService.findById(asset._id);
  if (!createdAsset) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the asset.`);
  }

  // Update asset add/update on Firebase
  setDataToFirebase(`${value.franchise}/log_status`, {
    asset_updated: 1,
  });

  // Update asset add/update on Firebase for all dispenser
  const dispenserData = await dispenserService.find({ franchise: value.franchise });
  if (dispenserData) {
    dispenserData.map(async (fetchRow, index) => {
      setDataToFirebase(`${value.franchise}/live_fueling/${fetchRow._id}`, {
        asset_updated: 1,
      });
    })
  }

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdAsset,
      },
      `Asset ${created.message.default}`
    )
  );
});

exports.updateAsset = asyncHandler(async (req, res) => {
  const { error, value } = assetSchema.validate(req.body);

  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  const verifiedAsset = req.verifiedAsset;

  if (verifiedAsset.assetNo !== value.assetNo) {
    const assetNumExists = await assetService.findOne({ franchise:value.franchise, assetNo: value.assetNo, status: STATUS.active });
    if (assetNumExists) {
      throw new ApiError(conflict.code, conflict.message.asset_exists);
    }
  }

  if (verifiedAsset.tagId != value.tagId) {
    const assetTagIdExists = await assetService.findOne({ franchise:value.franchise, tagId: value.tagId, status: STATUS.active });
    if (assetTagIdExists) {
      throw new ApiError(conflict.code, conflict.message.asset_tag_exists);
    }
  }

  // create asset object - entry in db
  const asset = await assetService.findByIdAndUpdate(verifiedAsset._id, {
    ...value,
    updatedBy: req.user._id,
    updatedIp: req.ip,
  });

  // check for user creation
  const updatedAsset = await assetService.findById(asset._id);
  if (!updatedAsset) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the Asset.`);
  }

  // Update asset add/update on Firebase
  setDataToFirebase(`${updatedAsset.franchise}/log_status`, {
    asset_updated: 1,
  });

  // Update asset add/update on Firebase for all dispenser
  const dispenserData = await dispenserService.find({ franchise: updatedAsset.franchise });
  if (dispenserData) {
    dispenserData.map(async (fetchRow, index) => {
      setDataToFirebase(`${updatedAsset.franchise}/live_fueling/${fetchRow._id}`, {
        asset_updated: 1,
      });
    })
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: updatedAsset,
      },
      `Asset ${success.message.updated}`
    )
  );
});

exports.updateAssetStatus = asyncHandler(async (req, res) => {
  // Disabling User with status 2

  const verifiedAsset = req.verifiedAsset;

  let status = STATUS.inactive;
  if (verifiedAsset.status === STATUS.inactive) {
    status = STATUS.active;

    const assetNumExists = await assetService.findOne({ franchise:verifiedAsset.franchise, assetNo: verifiedAsset.assetNo, status: STATUS.active });
    // if (assetNumExists) {
    //   throw new ApiError(conflict.code, conflict.message.asset_exists);
    // }

    const assetTagIdExists = await assetService.findOne({ franchise:verifiedAsset.franchise, tagId: verifiedAsset.tagId, status: STATUS.active });
    // if (assetTagIdExists) {
    //   throw new ApiError(conflict.code, conflict.message.asset_tag_exists);
    // }

    if (assetNumExists || assetTagIdExists) {
      throw new ApiError(conflict.code, conflict.message.asset_and_tag_exists);
    }
  }

  const asset = await assetService.findByIdAndUpdate(verifiedAsset._id, {
    status,
  });

  // check for user creation
  const updatedAsset = await assetService.findById(verifiedAsset._id);
  if (!updatedAsset) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the Asset.`);
  }

  // Update asset add/update on Firebase
  setDataToFirebase(`${updatedAsset.franchise}/log_status`, {
    asset_updated: 1,
  });

  // Update asset add/update on Firebase for all dispenser
  const dispenserData = await dispenserService.find({ franchise: updatedAsset.franchise });
  if (dispenserData) {
    dispenserData.map(async (fetchRow, index) => {
      setDataToFirebase(`${updatedAsset.franchise}/live_fueling/${fetchRow._id}`, {
        asset_updated: 1,
      });
    })
  }

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Asset ${success.message.updated}`));
});

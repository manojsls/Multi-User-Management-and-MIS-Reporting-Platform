const ApiError = require('../../../utils/ApiError')
const asyncHandler = require("../../../utils/asyncHandler");
const BaseService = require('../../services/BaseService');
const Asset = require('../../models/asset.model');
const { notFound } = require('../../../config/responseMessages');

const assetService = new BaseService(Asset);

exports.verifyAssetMaster = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const asset = await assetService.findById(id);

  if (!asset) {
    throw new ApiError(notFound.code, `Assset  ${notFound.message.default}`);
  }

  req.verifiedAsset = asset;
  next();
});



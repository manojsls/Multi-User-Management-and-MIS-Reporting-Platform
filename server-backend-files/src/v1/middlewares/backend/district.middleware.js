const ApiError = require('../../../utils/ApiError');
const asyncHandler = require('../../../utils/asyncHandler');
const BaseService = require('../../services/BaseService');
const District = require('../../models/districts.model');
const { notFound } = require('../../../config/responseMessages');

const districtService = new BaseService(District);

exports.verifyDistrict = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const district = await districtService.findOne({ _id: id });
  if (!district) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  req.verifiedDistrict = district;
  next();
});

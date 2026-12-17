const ApiError = require('../../../utils/ApiError');
const asyncHandler = require('../../../utils/asyncHandler');
const BaseService = require('../../services/BaseService');
const DeviceMake = require('../../models/deviceMakes.model');
const { notFound } = require('../../../config/responseMessages');

const deviceMakeService = new BaseService(DeviceMake);

exports.verifyDeviceMake = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const deviceMake = await deviceMakeService.findOne({ _id: id });
  if (!deviceMake) {
    throw new ApiError(notFound.code, notFound.message.company_not_found);
  }

  req.verifiedDeviceMake = deviceMake;
  next();
});

const ApiError = require('../../../utils/ApiError')
const asyncHandler = require("../../../utils/asyncHandler");
const BaseService = require('../../services/BaseService');
const Dispenser = require('../../models/dispensers.model');
const { notFound } = require('../../../config/responseMessages');

const dispenserService = new BaseService(Dispenser);

exports.verifyDispenser = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const dispensser = await dispenserService.findById(id);

  if (!dispensser) {
    throw new ApiError(notFound.code, `Dispenser ${notFound.message.default}`);
  }

  req.verifiedDispenser = dispensser;
  next();
});

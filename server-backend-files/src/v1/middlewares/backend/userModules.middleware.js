const ApiError = require('../../../utils/ApiError')
const asyncHandler = require("../../../utils/asyncHandler");
const BaseService = require('../../services/BaseService');
const UserModule = require('../../models/userModules.model');
const { notFound } = require('../../../config/responseMessages');

const userModuleService = new BaseService(UserModule);

exports.verifyUserModule = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const userModule = await userModuleService.findById(id);

  if (!userModule) {
    throw new ApiError(notFound.code, `UserModule ${notFound.message.default}`);
  }

  req.verifiedUserModule = userModule;
  next();
});

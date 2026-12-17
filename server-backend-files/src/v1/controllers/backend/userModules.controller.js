const asyncHandler = require("../../../utils/asyncHandler");
const ApiResponse = require("../../../utils/ApiResponse");
const ApiError = require("../../../utils/ApiError");
const BaseService = require('../../services/BaseService');
const UserModule = require('../../models/userModules.model')

const { success, notFound, unprocessableEntity, internalServerError } = require("../../../config/responseMessages");
const { userModuleSchema } = require('../../validationSchema/backend/userModule.schema');

const userModulesService = new BaseService(UserModule);

exports.getUserModules = asyncHandler(async (req, res) => {
  const userModules = await userModulesService.find({}, {}, { sort: 'moduleOrders' });

  if (!userModules) {
    throw new ApiError(notFound.code, `User Modules ${notFound.message.default}`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: userModules,
      },
      `User Modules ${success.message.found}`
    )
  );
});

exports.createUserModule = asyncHandler(async (req, res) => {
  const { error, value } = userModuleSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  const userModule = await userModulesService.create(value);

  const createdUserModule = await userModulesService.findById(userModule._id);
  if (!createdUserModule) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the user module.`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: createdUserModule,
      },
      `User Module ${success.message.created}`
    )
  );
})

exports.updateUserModule = asyncHandler(async (req, res) => {
  const { error, value } = userModuleSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  const verifiedUserModule = req.verifiedUserModule;

  const userModule = await userModulesService.findByIdAndUpdate(verifiedUserModule._id, value);

  const updatedUserModule = await userModulesService.findById(userModule._id);
  if (!updatedUserModule) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the user module.`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: updatedUserModule,
      },
      `User Module ${success.message.updated}`
    )
  );
})
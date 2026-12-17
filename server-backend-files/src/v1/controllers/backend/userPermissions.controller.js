const asyncHandler = require("../../../utils/asyncHandler");
const ApiResponse = require("../../../utils/ApiResponse");
const ApiError = require("../../../utils/ApiError");
const BaseService = require("../../services/BaseService");
const UserPermission = require('../../models/userPermissions.model')

const { success, notFound } = require("../../../config/responseMessages");

const userPermissionsService = new BaseService(UserPermission)

exports.getUserPermissions = asyncHandler(async (req, res) => {
  const userId = req.params.userId;

  const userPermissions = await userPermissionsService.find({ userId }, {}, { sort: 'moduleOrders' });

  if (!userPermissions) {
    throw new ApiError(notFound.code, `User Permissions ${notFound.message.default}`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: userPermissions,
      },
      `User Permissions ${success.message.found}`
    )
  );
});
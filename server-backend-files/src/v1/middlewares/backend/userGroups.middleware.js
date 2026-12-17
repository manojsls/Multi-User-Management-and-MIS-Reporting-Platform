const ApiError = require('../../../utils/ApiError')
const asyncHandler = require("../../../utils/asyncHandler");
const UserService = require('../../services/backend/UserService');
const { USER_TYPE, PROJECT_WITHOUT_CREDS } = require("../../../config/constants");
const { notFound } = require('../../../config/responseMessages');

const userService = new UserService();

exports.verifyUserGroup = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const user = await userService.findOne(
    { _id: id, userType: USER_TYPE.USER_GROUP.key },
    { ...PROJECT_WITHOUT_CREDS }
  );

  if (!user) {
    throw new ApiError(notFound.code, `Structure ${notFound.message.default}`);
  }

  req.verifiedUserGroup = user;
  next();
});

const ApiError = require('../../../utils/ApiError')
const asyncHandler = require("../../../utils/asyncHandler");
const UserService = require('../../services/backend/UserService');
const { USER_TYPE, PROJECT_WITHOUT_CREDS } = require("../../../config/constants");
const { notFound } = require('../../../config/responseMessages');

const userService = new UserService();

exports.verifyCompany = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const user = await userService.findOne(
    { _id: id, userType: USER_TYPE.COMPANY.key },
    { ...PROJECT_WITHOUT_CREDS }
  );

  if (!user) {
    throw new ApiError(notFound.code, notFound.message.company_not_found);
  }

  req.verifiedCompany = user;
  next();
});

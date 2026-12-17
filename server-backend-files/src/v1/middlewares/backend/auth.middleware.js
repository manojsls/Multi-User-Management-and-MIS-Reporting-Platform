const jwt = require('jsonwebtoken');
const ApiError = require('../../../utils/ApiError');
const asyncHandler = require('../../../utils/asyncHandler');
const UserService = require('../../services/backend/UserService');
const { unauthorized } = require('../../../config/responseMessages');

const userService = new UserService();

exports.verifyJWT = asyncHandler(async (req, res, next) => {
  try {
    const token = req.cookies?.accessToken || req.header("Authorization")?.replace("Bearer ", "");
    if (!token) {
      throw new ApiError(unauthorized.code, unauthorized.message.unauthorized_request);
    }
  
    const decodedToken = jwt.verify(token, process.env.ACCESS_TOKEN_SECRET);
    const user = await userService.findById(decodedToken?._id);
    if (!user) {
      throw new ApiError(unauthorized.code, unauthorized.message.invalid_access_token);
    }
  
    req.user = user;
    next();
  } catch (error) {
    throw new ApiError(unauthorized.code, unauthorized.message.token_expired);
  }
});
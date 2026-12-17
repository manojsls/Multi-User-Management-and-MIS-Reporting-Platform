const ApiError = require('../../../utils/ApiError');
const asyncHandler = require('../../../utils/asyncHandler');
const UserService = require('../../services/frontend/UserService');
const { unauthorized } = require('../../../config/responseMessages');

const userService = new UserService();

exports.verifyToken = asyncHandler(async (req, res, next) => {
  try {
    const token = req.header("Authorization")?.replace("Bearer ", "");
    if (!token) {
      throw new ApiError(unauthorized.code, unauthorized.message.unauthorized_request);
    }
  
    if(token == "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9"){
      const franchiseId = req.query.franchiseId;
      const user = await userService.findById(franchiseId);
      if (!user) {
        throw new ApiError(unauthorized.code, unauthorized.message.invalid_franchise_id);
      }
    
      req.user = user;
      next();
    } else {
      throw new ApiError(unauthorized.code, unauthorized.message.token_expired);
    }
  } catch (error) {
    throw new ApiError(unauthorized.code, unauthorized.message.token_expired);
  }
});
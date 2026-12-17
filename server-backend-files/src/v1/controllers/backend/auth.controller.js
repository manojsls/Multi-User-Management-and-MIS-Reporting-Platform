const jwt = require("jsonwebtoken");
const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const BaseService = require('../../services/BaseService');
const UserService = require('../../services/backend/UserService');
const UserModule = require('../../models/userModules.model');
const UserPermission = require('../../models/userPermissions.model');

const { ACCESS_TOKEN, REFRESH_TOKEN, COOKIE_OPTIONS, PROJECT_WITHOUT_CREDS, USER_TYPE } = require("../../../config/constants");
const {
  success,
  unprocessableEntity,
  notFound,
  unauthorized,
  internalServerError,
} = require("../../../config/responseMessages");

const { loginSchema, changePasswordSchema, forgetPasswordSchema, updateProfileSchema } = require("../../validationSchema/backend/auth.schema");
const { sendForgetPasswordEmail } = require('../../../utils/customMailer');

const userService = new UserService();
const userModulesService = new BaseService(UserModule);
const userPermissionService = new BaseService(UserPermission);

exports.loginUser = asyncHandler(async (req, res) => {
  const { error } = loginSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { email, password } = req.body;

  const user = await userService.findOne({ email });
  if (!user) {
    throw new ApiError(notFound.code, notFound.message.user_not_exit);
  }

  // TODO: Restrict user to login of type Superadmin, Company and Usergroups only

  const isPasswordCorrect = await user.isPasswordCorrect(password);
  if (!isPasswordCorrect) {
    throw new ApiError(unauthorized.code, unauthorized.message.invalid_user_credentials);
  }

  const { accessToken, refreshToken } = await generateAccessAndRefreshToken(user._id);
  // const loogedInUser = await userService.findById(user._id);
  const loogedInUser = await userService.findOne(
    {
      _id: user._id,
    },
    { ...PROJECT_WITHOUT_CREDS },
    {
      populate: [
        {
          path: "address.state",
          select: "name",
        },
        {
          path: "address.district",
          select: "name",
        },
      ],
    }
  );

  // Fetch User Permission Modules
  let userPermissions = [];
  if (USER_TYPE.SUPER_ADMIN.key == loogedInUser.userType) {
    userPermissions = await userModulesService.find({}, {}, { sort: 'moduleOrders' });
  } else {
    userPermissions = await userPermissionService.find({ userId: loogedInUser._id }, {}, { sort: 'moduleOrders' });
  }

  return res
    .status(success.code)
    .cookie(ACCESS_TOKEN, accessToken, COOKIE_OPTIONS)
    .cookie(REFRESH_TOKEN, refreshToken, COOKIE_OPTIONS)
    .json(
      new ApiResponse(
        success.code,
        {
          accessToken,
          refreshToken,
          user: loogedInUser,
          userPermissions
        },
        success.message.login_success
      )
    );
});

exports.refreshAccessToken = asyncHandler(async (req, res) => {
  const incomingRefreshToken = req.cookies.refreshToken || req.body.regreshToken;
  if (!incomingRefreshToken) {
    throw new ApiError(unauthorized.code, unauthorized.message.unauthorized_request);
  }

  try {
    const decodedToken = jwt.verify(incomingRefreshToken, process.env.REFRESH_TOKEN_SECRET);

    const user = await userService.findById(decodedToken?._id, true);
    if (!user) {
      throw new ApiError(unauthorized.code, unauthorized.message.invalid_refresh_token);
    }

    if (incomingRefreshToken !== user?.refreshToken) {
      throw new ApiError(unauthorized.code, unauthorized.message.refresh_token_used_expired);
    }

    const { accessToken, refreshToken } = await generateAccessAndRefreshToken(user._id);

    return res
      .status(success.code)
      .cookie(ACCESS_TOKEN, accessToken, COOKIE_OPTIONS)
      .cookie(REFRESH_TOKEN, refreshToken, COOKIE_OPTIONS)
      .json(new ApiResponse(success.code, { accessToken, refreshToken }, success.message.token_refresh));
  } catch (error) {
    throw new ApiError(error.statusCode, error.messgae);
  }
});

exports.logoutUser = asyncHandler(async (req, res) => {
  const userId = req.user._id;

  // Clear refresh token
  await userService.findByIdAndUpdate(userId, {
    refreshToken: "",
  });

  return res
    .status(success.code)
    .clearCookie(ACCESS_TOKEN, COOKIE_OPTIONS)
    .clearCookie(REFRESH_TOKEN, COOKIE_OPTIONS)
    .json(new ApiResponse(success.code, {}, success.message.logout_success));
});

exports.forgetPassword = asyncHandler(async (req, res) => {
  const { error, value } = forgetPasswordSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { email, changePasswordURL } = value;

  const user = await userService.findOne({ email: email });
  if (!user) {
    throw new ApiError(notFound.code, notFound.message.user_not_exit);
  }

  // Generate OTP
  const otp = Math.floor(100000 + Math.random() * 900000);

  // Send Email
  const emailRes = await sendForgetPasswordEmail(user.email, user.name, otp, changePasswordURL);
  if (!emailRes) {
    throw new ApiError(internalServerError.code, 'Failed to send Email');
  }
  
  // Save User OTP
  await userService.findByIdAndUpdate(user._id, { emailOTP:  otp });

  return res.status(success.code).json(new ApiResponse(success.code, {}, `OTP Sent on Email Id`));
});

exports.changePassword = asyncHandler(async (req, res) => {
  const { error, value } = changePasswordSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { email, otp, newPassword } = value;

  const user = await userService.findOne({ email: email });

  if (otp != user.emailOTP) {
    throw new ApiError(unprocessableEntity.code, "Wrong OTP!!");
  }

  user.password = newPassword;
  user.emailOTP = null;
  await user.save({ validateBeforeSave: false });

  return res.status(success.code).json(new ApiResponse(success.code, {}, success.message.password_changed));
});

exports.updateProfile = asyncHandler(async (req, res) => {
  const { error, value } = updateProfileSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const user = await userService.findById(req.user._id);
  if (!user) {
    throw new ApiError(notFound.code, notFound.message.user_not_exit);
  }

  const updatedUser = await userService.findByIdAndUpdate(req.user._id, {
    ...value
  });

  return res.status(success.code).json(new ApiResponse(success.code, {}, `User Profile ${success.message.updated}`));
});

exports.getCurrentUser = asyncHandler(async (req, res) => {
  return res.status(success.code).json(new ApiResponse(success.code, req.user, success.message.fetch_user_data));
});

const generateAccessAndRefreshToken = async (userId) => {
  try {
    const user = await userService.findById(userId, true);

    const accessToken = user.generateAccessToken();
    const refreshToken = user.generateRefreshToken();

    user.refreshToken = refreshToken;
    await user.save({ validateBeforeSave: false });

    return { accessToken, refreshToken };
  } catch (error) {
    throw new ApiError(internalServerError.code, internalServerError.message.server_error);
  }
};

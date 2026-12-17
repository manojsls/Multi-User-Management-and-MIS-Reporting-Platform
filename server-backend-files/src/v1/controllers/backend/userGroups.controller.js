const bcrypt = require('bcrypt');
const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const BaseService = require("../../services/BaseService");
const UserService = require("../../services/backend/UserService");
const UserPermission = require("../../models/userPermissions.model");

const { STATUS, PROJECT_WITHOUT_CREDS, USER_TYPE } = require("../../../config/constants");
const {
  success,
  conflict,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { pageSchema } = require("../../validationSchema/backend/general.schema");
const { userGroupSchema } = require("../../validationSchema/backend/userGroups.schema");

const userService = new UserService();
const userPermissionsService = new BaseService(UserPermission);

exports.getUserGroups = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = pageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { limit, skip, search } = validatedData;

  let filters = {
    userType: USER_TYPE.USER_GROUP.key,
    status: { $ne: STATUS.deleted },
  };

  // TODO: Put Parent ID Condition a/c to user type
  if (req.user.userType == USER_TYPE["COMPANY"]["key"]) {
    filters = {
      ...filters,
      "parentsDetails.parentId": req.user._id,
      "parentsDetails.parentLabel": req.user.ownLabel,
    };
  }

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const userGroups = await userService.find(
    filters,
    { ...PROJECT_WITHOUT_CREDS },
    {
      populate: [
        {
          path: "parentsDetails.parentId",
          select: "name",
        },
      ],
      limit: limit,
      skip: skip,
      sort: "-createdAt",
    }
  );

  const totalCount = await userService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: userGroups,
        count: totalCount,
      },
      `${userGroups ? userGroups.length : 0} UserGroups ${success.message.found}`
    )
  );
});

exports.getAllUserGroups = asyncHandler(async (req, res) => {
  const { parentId, parentLabel } = req.query;

  let filters = {
    userType: USER_TYPE.USER_GROUP.key,
    ownLabel: 23,
    status: { $ne: STATUS.deleted },
  };

  if (parentId && parentLabel) {
    filters = {
      ...filters,
      "parentsDetails.parentId": parentId,
      "parentsDetails.parentLabel": parentLabel,
    };
  }

  const userGroups = await userService.find(filters, { ...PROJECT_WITHOUT_CREDS });

  // send res
  return res
    .status(success.code)
    .json(
      new ApiResponse(
        success.code,
        { data: userGroups },
        `${userGroups ? userGroups.length : 0} User Groups ${success.message.found}`
      )
    );
});

exports.getUserGroupDetails = asyncHandler(async (req, res) => {
  const userGroup = await userService.findOne({
    _id: req.params.id,
    userType: USER_TYPE.USER_GROUP.key,
    status: { $ne: STATUS.deleted },
  });

  if (!userGroup) {
    throw new ApiError(notFound.code, notFound.message.company_not_found);
  }

  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: userGroup }, `User Group ${success.message.found}`));
});

exports.createUserGroup = asyncHandler(async (req, res) => {
  const { error, value: validatedData } = userGroupSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { modulePermissions, ...userData } = validatedData;

  const userGroup = await userService.create({
    ...userData,
    userType: USER_TYPE['USER_GROUP']['key'],
    ownLabel: 23,
    createdBy: req.user._id,
    updatedBy: req.user._id,
  });

  const createdUserGroup = await userService.findById(userGroup._id);
  if (!createdUserGroup) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the user group.`);
  }

  // TODO: Add Company permission
  modulePermissions.forEach(async (module) => {
    module["userId"] = createdUserGroup["_id"];

    const addedPermission = await userPermissionsService.create(module);

    if (addedPermission) {
      // console.log("Permission Added: ", addedPermission);
    }
  });

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdUserGroup,
      },
      `UserGroup ${created.message.default}`
    )
  );
});

exports.updateUserGroup = asyncHandler(async (req, res) => {
  // Validate company data
  const { error, value: validatedData } = userGroupSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  const verifiedUserGroup = req.verifiedUserGroup;

  const { modulePermissions, ...userData } = validatedData;

  if (userData.password) {
    userData.password = await bcrypt.hash(userData.password, 10)
  }

  // create user object - entry in db
  const user = await userService.findByIdAndUpdate(verifiedUserGroup._id, {
    ...userData,
    updatedBy: req.user._id,
  });

  // check for user creation
  const updatedUser = await userService.findById(user._id);
  if (!updatedUser) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the UserGroup.`);
  }

  
  // TODO: Update User Permissions
  await userPermissionsService.delete({ userId: updatedUser['_id'] });

  modulePermissions.forEach(async (module) => {
    module['userId'] = updatedUser['_id'];

    const addedPermission = await userPermissionsService.create(module);
    
    if (addedPermission) {
      // console.log("Permission Added: ", addedPermission);
    }
  });

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: updatedUser,
      },
      `UserGroup ${success.message.updated}`
    )
  );
});

exports.updateUserGroupStatus = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const verifiedUserGroup = req.verifiedUserGroup;

  let status = STATUS.inactive;
  if (verifiedUserGroup.status === STATUS.inactive) {
    status = STATUS.active;
  }

  const user = await userService.findByIdAndUpdate(verifiedUserGroup._id, {
    status,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `User Group ${success.message.updated}`));
});

exports.deleteUserGroup = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const user = await userService.findByIdAndUpdate(req.verifiedUserGroup._id, {
    status: STATUS.deleted,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `User Group ${success.message.removed}`));
});

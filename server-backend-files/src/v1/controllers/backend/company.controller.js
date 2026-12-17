const bcrypt = require('bcrypt');
const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const BaseService = require('../../services/BaseService');
const UserService = require('../../services/backend/UserService');
const UserPermission = require('../../models/userPermissions.model');

const { STATUS, PROJECT_WITHOUT_CREDS, USER_TYPE } = require("../../../config/constants");
const { success, conflict, created, unprocessableEntity, notFound, internalServerError } = require("../../../config/responseMessages");

const { pageSchema } = require("../../validationSchema/backend/general.schema");
const { createCompanySchema, updateCompanySchema } = require("../../validationSchema/backend/company.schema");

const userService = new UserService();
const userPermissionsService = new BaseService(UserPermission);

exports.getCompanies = asyncHandler(async (req, res) => {
  const { error } = pageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { limit, skip, search } = req.query;

  let filters = {
    userType: USER_TYPE.COMPANY.key,
    status: { $ne: STATUS.deleted },
  };

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const companies = await userService.find(
    filters,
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
      limit: limit,
      skip: skip,
      sort: "-createdAt"
    }
  );

  const totalCount = await userService.count(filters);

  // send res
  return res
    .status(success.code)
    .json(new ApiResponse(
      success.code, 
      {
        data: companies,
        count: totalCount,
      },
      `${companies ? companies.length : 0} Company ${success.message.found}`
    ));
});

exports.getAllCompanies = asyncHandler(async (req, res) => {
  let filters = {
    userType: USER_TYPE.COMPANY.key,
    status: { $ne: STATUS.deleted },
  };

  const companies = await userService.find(
    filters,
    { ...PROJECT_WITHOUT_CREDS },
  );

  // send res
  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: companies }, `${companies ? companies.length : 0} Company ${success.message.found}`));
});

exports.getCompanyDetails = asyncHandler(async (req, res) => {
  const company = await userService.findById(req.params.id);

  if (!company) {
    throw new ApiError(notFound.code, notFound.message.company_not_found);
  }

  return res.status(success.code)
    .json(new ApiResponse(success.code, { data: company }, `Company ${success.message.found}`));
});

exports.createCompany = asyncHandler(async (req, res) => {
  const { error } = createCompanySchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  // Get user data from request body
  const {
    name,
    email,
    phone,
    contactPersonName,
    password,
    address,
    alerts,
    modulePermissions
  } = req.body;

  // check if yser already exists: username, email
  const existedUser = await userService.findOne({ email });

  if (existedUser) {
    throw new ApiError(conflict.code, conflict.message.user_exists_email);
  }

  // create user object - entry in db
  const user = await userService.create({
    name,
    email,
    phone,
    contactPersonName,
    password,
    address,
    alerts,
    userType: USER_TYPE.COMPANY.key,
    ownLabel: 1,
    createdBy: req.user._id,
    updatedBy: req.user._id,
  });

  // check for user creation
  // remove password and refresh token fields
  const createdUser = await userService.findById(user._id);
  if (!createdUser) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the company.`);
  }

  // TODO: Add Company permission 
  modulePermissions.forEach(async (module) => {
    module['userId'] = createdUser['_id'];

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
        data: createdUser,
      },
      created.message.company_created
    )
  );
});

exports.updateCompany = asyncHandler(async (req, res) => {
  // Validate company data
  const { error } = updateCompanySchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  // Get user data from request body
  const { email, name, contactPersonName, phone, password, address, alerts, modulePermissions } = req.body;
  const verifiedCompany = req.verifiedCompany;

  // check if yser already exists: email
  if (verifiedCompany?.email !== email) {
    const existedUser = await userService.findOne({ email });
    if (existedUser) {
      throw new ApiError(conflict.code, conflict.message.user_exists_email);
    }
  }

  const updateData = {
    name,
    email,
    phone,
    contactPersonName,
    password,
    address,
    alerts,
    updatedBy: req.user._id
  }

  if (password) {
    updateData.password = await bcrypt.hash(password, 10);
  }

  // create user object - entry in db
  const user = await userService.findByIdAndUpdate(verifiedCompany._id, updateData);

  // check for user creation
  // remove password and refresh token fields
  const updatedUser = await userService.findById(user._id);
  if (!updatedUser) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the company.`);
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
      `Company ${success.message.updated}`
    )
  );
});

exports.updateCompanyLogo = asyncHandler(async (req, res) => {
  const verifiedCompany = req.verifiedCompany;
  
  if (!req.file) {
    throw new ApiError(unprocessableEntity.code, 'Image File not found');
  }

  const logo = req.file.path;

  // create user object - entry in db
  const user = await userService.findByIdAndUpdate(verifiedCompany._id, {
    logo,
    updatedBy: req.user._id
  });

  // check for user creation
  // remove password and refresh token fields
  const updatedUser = await userService.findById(user._id);
  if (!updatedUser) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the company.`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: updatedUser,
      },
      `Company ${success.message.updated}`
    )
  );
});

exports.updateCompanyStatus = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const verifiedCompany = req.verifiedCompany;

  let status = STATUS.inactive;
  if (verifiedCompany.status === STATUS.inactive) {
    status = STATUS.active;
  }

  const user = await userService.findByIdAndUpdate(req.verifiedCompany._id, {
    status
  });

  // send res
  return res.status(success.code).json(
    new ApiResponse(success.code, {}, `Company ${success.message.updated}`)
  );
});

exports.deleteCompany = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const user = await userService.findByIdAndUpdate(req.verifiedCompany._id, {
    status: STATUS.deleted
  });

  // send res
  return res.status(success.code).json(
    new ApiResponse(success.code, {}, `Company ${success.message.removed}`)
  );
});

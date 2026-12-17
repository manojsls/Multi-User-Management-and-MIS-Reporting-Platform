const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const UserService = require("../../services/backend/UserService");

const { STATUS, PROJECT_WITHOUT_CREDS, USER_TYPE, USER_FOR } = require("../../../config/constants");
const {
  success,
  forbidden,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { pageSchema } = require("../../validationSchema/backend/general.schema");
const { structureSchema } = require("../../validationSchema/backend/structure.schema");

const userService = new UserService();

exports.getStructures = asyncHandler(async (req, res) => {
  const { error, value } = pageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { limit, skip, search } = value;

  let filters = {
    userType: USER_TYPE.STRUCTURE.key,
    status: { $ne: STATUS.deleted },
  };

  // TODO: Put Parent ID Condition a/c to user type
  let parentId = null;
  let parentLabel = null;

  if (req.user.userType == USER_TYPE["COMPANY"]["key"]) {
    parentId = req.user._id;
    parentLabel = req.user.ownLabel;
  } else if (req.user.userType == USER_TYPE["USER_GROUP"]["key"]) {

    if (req.user.userFor == USER_FOR['FRANCHISE']['key']) {
      throw new ApiError(forbidden.code, forbidden.message.default);
    }

    const lastParent = req.user.parentsDetails[req.user.parentsDetails.length - 1];
    parentId = lastParent['parentId'];
    parentLabel = lastParent['parentLabel'];
  }

  if (parentId && parentLabel) {
    filters = {
      ...filters,
      "parentsDetails.parentId": parentId,
      "parentsDetails.parentLabel": parentLabel,
    };
  }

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
        data: companies,
        count: totalCount,
      },
      `${companies ? companies.length : 0} Structures ${success.message.found}`
    )
  );
});

exports.getAllStructures = asyncHandler(async (req, res) => {
  const { parentId, parentLabel, ownLabel } = req.query;

  let filters = {
    userType: USER_TYPE.STRUCTURE.key,
    status: { $ne: STATUS.deleted },
  };

  if (ownLabel) {
    filters = {
      ...filters,
      ownLabel: ownLabel,
    };
  }

  if (parentId && parentLabel) {
    filters = {
      ...filters,
      "parentsDetails.parentId": parentId,
      "parentsDetails.parentLabel": parentLabel,
    };
  }

  const structures = await userService.find(filters, { ...PROJECT_WITHOUT_CREDS });

  // send res
  return res
    .status(success.code)
    .json(
      new ApiResponse(
        success.code,
        { data: structures },
        `${structures ? structures.length : 0} Structures ${success.message.found}`
      )
    );
});

exports.getStructureDetails = asyncHandler(async (req, res) => {
  const company = await userService.findById(req.params.id);

  if (!company) {
    throw new ApiError(notFound.code, notFound.message.company_not_found);
  }

  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: company }, `Company ${success.message.found}`));
});

exports.createStructure = asyncHandler(async (req, res) => {
  const { error } = structureSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  // Get structure data from request body
  const { name, contactPersonName, ownLabel, parentsData } = req.body;

  // Get Company Data
  const companyId = parentsData[0]["parentId"];
  const companyDetails = await userService.findOne({
    _id: companyId,
    userType: USER_TYPE.COMPANY.key,
  });

  if (!companyDetails) {
    throw new ApiError(notFound.code, `Company ${notFound.message.default}`);
  }

  // Generate Random Email and Password for structure
  let randomNumber = Math.floor(Math.random() * 100000);
  randomEmail = "structure".concat(randomNumber, "@gmail.com");

  const structureData = {
    name: name,
    contactPersonName: contactPersonName,
    email: randomEmail,
    phone: 9999999999,
    password: "123456",
    userType: USER_TYPE.STRUCTURE.key,
    parentsDetails: parentsData,
    ownLabel: ownLabel,
    address: companyDetails.address,
    alerts: companyDetails.alerts,
  };

  // save Structure Record into db
  const structure = await userService.create(structureData);

  const createdStructure = await userService.findById(structure._id);
  if (!createdStructure) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the structure.`);
  }

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdStructure,
      },
      `Structure ${created.message.default}`
    )
  );
});

exports.updateStructure = asyncHandler(async (req, res) => {
  // Validate company data
  const { error } = structureSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  // Get user data from request body
  const { name, contactPersonName, ownLabel, parentsData } = req.body;
  const verifiedStructure = req.verifiedStructure;

  // create user object - entry in db
  const user = await userService.findByIdAndUpdate(verifiedStructure._id, {
    name,
    contactPersonName,
    ownLabel,
    parentsData,
    updatedBy: req.user._id,
  });

  // check for user creation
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
      `Structure ${success.message.updated}`
    )
  );
});

exports.updateStructureStatus = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const verifiedStructure = req.verifiedStructure;

  let status = STATUS.inactive;
  if (verifiedStructure.status === STATUS.inactive) {
    status = STATUS.active;
  }

  const user = await userService.findByIdAndUpdate(verifiedStructure._id, {
    status,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Structure ${success.message.updated}`));
});

exports.deleteStructure = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const user = await userService.findByIdAndUpdate(req.verifiedStructure._id, {
    status: STATUS.deleted,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Structure ${success.message.removed}`));
});

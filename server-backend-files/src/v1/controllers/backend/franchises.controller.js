const bcrypt = require("bcrypt");
const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const { setDataToFirebase } = require("../../../utils/firebase");
const BaseService = require("../../services/BaseService");
const UserService = require("../../services/backend/UserService");

const { STATUS, PROJECT_WITHOUT_CREDS, USER_TYPE, USER_FOR, SPECIAL_USER } = require("../../../config/constants");
const {
  success,
  conflict,
  forbidden,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { pageSchema } = require("../../validationSchema/backend/general.schema");
const {
  franchiseSchema,
  updateFranchiseSchema,
  printerAddressSchema,
} = require("../../validationSchema/backend/franchises.schema");

const userService = new UserService();

exports.getFranchises = asyncHandler(async (req, res) => {
  const { error, value } = pageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { limit, skip, search } = value;

  let filters = {
    userType: USER_TYPE.FRANCHISE_CUSTOMER.key,
    status: { $ne: STATUS.deleted },
  };

  // TODO: Put Parent ID Condition a/c to user type
  let parentId = null;
  let parentLabel = null;

  if (req.user.userType == USER_TYPE["COMPANY"]["key"]) {
    parentId = req.user._id;
    parentLabel = req.user.ownLabel;
  } else if (req.user.userType == USER_TYPE["USER_GROUP"]["key"]) {
    if (req.user.userFor == USER_FOR["FRANCHISE"]["key"]) {
      if(SPECIAL_USER.includes(req.user.email)){
        const slastParent = req.user.parentsDetails[req.user.parentsDetails.length - 2];
        parentId = slastParent["parentId"];
        parentLabel = slastParent["parentLabel"];

        const lastParent = req.user.parentsDetails[req.user.parentsDetails.length - 1];
        const franchiseId = lastParent["parentId"];
        if (franchiseId) {
          filters = {
            ...filters,
            "_id": franchiseId
          };
        }

      } else {
        throw new ApiError(forbidden.code, forbidden.message.default);
      }
    } else {
      const lastParent = req.user.parentsDetails[req.user.parentsDetails.length - 1];
      parentId = lastParent["parentId"];
      parentLabel = lastParent["parentLabel"];
    }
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

  const franchises = await userService.find(
    filters,
    { ...PROJECT_WITHOUT_CREDS },
    {
      populate: [
        {
          path: "parentsDetails.parentId",
          select: "name",
        },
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
      sort: "-createdAt",
    }
  );

  const totalCount = await userService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: franchises,
        count: totalCount,
      },
      `${franchises ? franchises.length : 0} Franchises ${success.message.found}`
    )
  );
});

exports.getAllFranchises = asyncHandler(async (req, res) => {
  const { parentId, parentLabel, ownLabel } = req.query;

  let filters = {
    userType: USER_TYPE.FRANCHISE_CUSTOMER.key,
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

exports.getFranchiseDetails = asyncHandler(async (req, res) => {
  let franchise = await userService.findOne(
    {
      _id: req.params.id,
    },
    {},
    {
      populate: [
        {
          path: "parentsDetails.parentId",
          select: "name companyType",
        },
      ],
    }
  );

  if (!franchise) {
    throw new ApiError(notFound.code, notFound.message.user_not_exit);
  }

  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: franchise }, `Franchise ${success.message.found}`));
});

exports.createFranchise = asyncHandler(async (req, res) => {
  const { error, value } = franchiseSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  // Get structure data from request body
  const {
    name,
    shortName,
    email,
    phone,
    contactPersonName,
    password,
    sapcode,
    parentsData,
    address,
    alerts,
    subscription,
  } = value;

  // check if yser already exists: username, email
  const existedUser = await userService.findOne({ email });

  if (existedUser) {
    throw new ApiError(conflict.code, conflict.message.user_exists_email);
  }

  // Created Unique alternate sapcode
  const alternateSapcode = await uniqueAlternateSapcode();

  // Created Unique Transaction No
  const initialTransactionNo = await uniqueTransactionNo();

  // create user object - entry in db
  const franchise = await userService.create({
    name,
    shortName,
    email,
    phone,
    contactPersonName,
    password,
    sapcode,
    alternateSapcode,
    latitude: value?.latitude || null,
    longitude: value?.longitude || null,
    parentsDetails: parentsData,
    initialTransactionNo,
    address,
    alerts,
    subscription,
    userType: USER_TYPE.FRANCHISE_CUSTOMER.key,
    ownLabel: 22,
    createdBy: req.user._id,
    updatedBy: req.user._id,
  });

  // check for user creation
  // remove password and refresh token fields
  const createdFranchise = await userService.findById(franchise._id);
  if (!createdFranchise) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the company.`);
  }

  // Create Entry on Firebase
  setDataToFirebase(createdFranchise._id, {
    clear_sale_command: 0,
    version_control: {
      version_update: 0,
    },
    log_status: {
      asset_updated: 0,
      asset_verification_type: 0,
      logs_common_info: 0,
      logs_dispenser_info: 0,
      price_status: 0,
      show_common_logs: 0,
      show_dispenser_logs: 0,
      suspend_count_triger: 8,
    },
  });

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdFranchise,
      },
      `Structure ${created.message.default}`
    )
  );
});

exports.updateFranchise = asyncHandler(async (req, res) => {
  // Validate company data
  const { error, value } = updateFranchiseSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  // Get user data from request body
  const {
    name,
    shortName,
    email,
    phone,
    contactPersonName,
    password,
    sapcode,
    parentsData,
    address,
    alerts,
    subscription,
    interlocks,
  } = value;
  const verifiedFranchise = req.verifiedFranchise;

  // check if yser already exists: email
  if (verifiedFranchise?.email !== email) {
    const existedUser = await userService.findOne({ email });
    if (existedUser) {
      throw new ApiError(conflict.code, conflict.message.user_exists_email);
    }
  }

  const updateData = {
    name,
    shortName,
    email,
    phone,
    contactPersonName,
    password,
    sapcode,
    latitude: value?.latitude || null,
    longitude: value?.longitude || null,
    parentsDetails: parentsData,
    address,
    alerts,
    subscription,
    createdBy: req.user._id,
    updatedBy: req.user._id,
  };

  if (password) {
    updateData.password = await bcrypt.hash(password, 10);
  }

  // create user object - entry in db
  const franchise = await userService.findByIdAndUpdate(verifiedFranchise._id, updateData);

  // check for user creation
  const updatedFranchise = await userService.findById(franchise._id);
  if (!updatedFranchise) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the franchise.`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: updatedFranchise,
      },
      `Franchise ${success.message.updated}`
    )
  );
});

exports.updateFranchisePrinterData = asyncHandler(async (req, res) => {
  const { error, value } = printerAddressSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  // Disabling User with status 2
  const verifiedFranchise = req.verifiedFranchise;

  const { printerAddress } = value;
  const user = await userService.findByIdAndUpdate(verifiedFranchise._id, {
    printerAddress,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Printer Data ${success.message.updated}`));
});

exports.updateFranchiseStatus = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const verifiedFranchise = req.verifiedFranchise;

  let status = STATUS.inactive;
  if (verifiedFranchise.status === STATUS.inactive) {
    status = STATUS.active;
  }

  const user = await userService.findByIdAndUpdate(verifiedFranchise._id, {
    status,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Franchise ${success.message.updated}`));
});

exports.deleteFranchise = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const user = await userService.findByIdAndUpdate(req.verifiedFranchise._id, {
    status: STATUS.deleted,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Franchise ${success.message.removed}`));
});

async function uniqueTransactionNo() {
  const lastFranchise = await userService.findOne(
    { userType: USER_TYPE["FRANCHISE_CUSTOMER"]["key"] },
    {},
    { sort: { createdAt: -1 } }
  );
  let initialTransactionNo = 1000000000000; // Default initial transaction number

  if (lastFranchise && lastFranchise.initialTransactionNo) {
    initialTransactionNo = lastFranchise.initialTransactionNo + 100000000;
  }

  return initialTransactionNo;
}

async function uniqueAlternateSapcode() {
  const lastFranchise = await userService.findOne(
    { userType: USER_TYPE["FRANCHISE_CUSTOMER"]["key"] },
    {},
    { sort: { createdAt: -1 } }
  );
  let alternateSapcode = 100000; // Default initial alternate sapcode number

  if (lastFranchise && lastFranchise.alternateSapcode) {
    alternateSapcode = lastFranchise.alternateSapcode + 100000;
  }

  return alternateSapcode;
}

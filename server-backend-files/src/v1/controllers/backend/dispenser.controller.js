const bcrypt = require('bcrypt');
const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const { setDataToFirebase } = require("../../../utils/firebase");
const BaseService = require("../../services/BaseService");
const UserService = require("../../services/backend/UserService");
const Dispenser = require("../../models/dispensers.model");
const ProductPrice = require("../../models/productPrices.model");
const Transaction = require("../../models/transactions.model");


const { STATUS, USER_TYPE } = require("../../../config/constants");
const {
  success,
  conflict,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { franchisePageSchema, getAllWithFranchise } = require("../../validationSchema/backend/general.schema");
const { createDispenserSchema, updateDispenserSchema } = require("../../validationSchema/backend/dispenser.schema");

const dispenserService = new BaseService(Dispenser);
const productPriceService = new BaseService(ProductPrice);
const userService = new UserService();
const transactionService = new BaseService(Transaction);

exports.getDispensers = asyncHandler(async (req, res) => {
  const { error } = franchisePageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, limit, skip, search } = req.query;

  let filters = {
    franchise: franchiseId,
    status: { $ne: STATUS.deleted },
  };

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const dispensers = await dispenserService.find(
    filters,
    {},
    {
      populate: [
        {
          path: "make",
          select: "name",
        },
        {
          path: "dsmId",
          select: "name email phone",
        },
      ],
      limit: limit,
      skip: skip,
      sort: "-createdAt",
    }
  );

  const totalCount = await dispenserService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: dispensers,
        count: totalCount,
      },
      `${dispensers ? dispensers.length : 0} Dispenser ${success.message.found}`
    )
  );
});

exports.getAllDispensers = asyncHandler(async (req, res) => {
  const { error } = getAllWithFranchise.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId } = req.query;

  let filters = {
    franchise: franchiseId,
    status: { $ne: STATUS.deleted },
  };

  const dispensers = await dispenserService.find(filters);

  // send res
  return res
    .status(success.code)
    .json(
      new ApiResponse(
        success.code,
        { data: dispensers },
        `${dispensers ? dispensers.length : 0} Dispensers ${success.message.found}`
      )
    );
});

exports.getDispenserDetails = asyncHandler(async (req, res) => {

  const dispenser = await dispenserService.findOne(
    { _id: req.params.id },
    {},
    {
      populate: [
        {
          path: "dsmId",
          select: "_id name email phone",
        },
      ]
    }
  );

  if (!dispenser) {
    throw new ApiError(notFound.code, `Dispenser ${notFound.message.default}`);
  }

  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: dispenser }, `Dispenser ${success.message.found}`));
});

exports.getDispenserDetailsByDsmId = asyncHandler(async (req, res) => {

  const dispenser = await dispenserService.findOne(
    { dsmId: req.params.dsmId },
    {},
    {}
  );

  if (!dispenser) {
    throw new ApiError(notFound.code, `Dispenser ${notFound.message.default}`);
  }

  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: dispenser }, `Dispenser ${success.message.found}`));
});

exports.getPrintTransactionRequest = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const transId = req.params.transId ;

  const treansaction = await transactionService.findById(transId);
  if (!treansaction) {
    throw new ApiError(notFound.code, notFound.message.transaction_not_found);
  }

  // Update print Data on Firebase
  setDataToFirebase(`${treansaction.franchise}/live_fueling/${treansaction.dispenser}`, {
    reprint_data: {
      asset: treansaction.asset+'aa',
      assetTagId: treansaction.assetTagId,
      deliveredQuantity: treansaction.deliveredQuantity,
      finalTotalizer: treansaction.finalTotalizer,
      initialTotalizer: treansaction.initialTotalizer,
      localId: treansaction.localId,
      status: 1,
    },
  });
  
  // send res
  return res.status(success.code).json(
    new ApiResponse(success.code, {}, `Company ${success.message.print_success}`)
  );
});

exports.getSetDefaultPrintObjectToFirebase = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  let filters = {
      status: { $ne: STATUS.deleted },
    };
    
  const dispenserData = await dispenserService.find(filters);
  if (!dispenserData) {
    throw new ApiError(notFound.code, notFound.message.transaction_not_found);
  }

  dispenserData.forEach((dispenser) => {
  // Update print Data on Firebase
    setDataToFirebase(`${dispenser.franchise}/live_fueling/${dispenser._id}`, {
      reprint_data: {
        asset: "NA",
        assetTagId: "NA",
        deliveredQuantity: 0,
        finalTotalizer: 0,
        initialTotalizer: 0,
        localId: 0,
        status: 0,
      },
    });
  });
  
  // send res
  return res.status(success.code).json(
    new ApiResponse(success.code, {}, `Company ${success.message.print_success}`)
  );
});

exports.createDispenser = asyncHandler(async (req, res) => {
  const { error } = createDispenserSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchise, bowserNo, machineId, dispenserName, make, pumpNo, nozzleNo, volumeThreshold,
    dsmId, name, email, phone, password, parentsDetails
   } = req.body;

  const currDsmId = await createAndUpdateDSMDetails({ dsmId, name, email, phone, password, parentsDetails });

  const franchiseData = await userService.findById(franchise);
  if (!franchiseData) {
    throw new ApiError(notFound.code, notFound.message.user_not_exit);
  }

  const dispenser = await dispenserService.create({
    company: franchiseData["parentsDetails"][0]["parentId"],
    franchise,
    machineId,
    bowserNo,
    dispenserName,
    make,
    pumpNo,
    nozzleNo,
    volumeThreshold,
    dsmId: currDsmId,
    createdBy: req.user._id,
    createdIp: req.ip,
    updatedBy: req.user._id,
    updatedIp: req.ip,
  });

  const createdDispenser = await dispenserService.findOne({ _id: dispenser._id });
  if (!createdDispenser) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the Dispenser.`);
  }

  const productPrice = await productPriceService.findOne(
    { franchise: franchise },
    {},
    {
      populate: [
        {
          path: "product",
          select: "name colorCode",
        },
      ],
    }
  );
  if (!productPrice) {
    throw new ApiError(notFound.code, `Product ${notFound.message.default}`);
  }

  // Create Dispenser Data on Firebase
  setDataToFirebase(`${franchise}/live_fueling/${createdDispenser._id}`, {
    amount: 0,
    asset_id: "NA",
    asset_no: "NA",
    asset_tag_id: "NA",
    asset_updated: 0,
    vendor_name: "NA",
    color: productPrice["product"]["colorCode"],
    currency: productPrice["currency"],
    nozzle_no: createdDispenser["nozzleNo"],
    product_id: productPrice["product"]["_id"],
    product: productPrice["product"]["name"],
    pump_no: createdDispenser["pumpNo"],
    rate: productPrice["price"],
    status: "NA",
    tnx_no: 0,
    update_time: 0,
    volume: 0.0,
    reprint_data: {
      asset: "NA",
      assetTagId: "NA",
      deliveredQuantity: 0,
      finalTotalizer: 0,
      initialTotalizer: 0,
      localId: 0,
      status: 0,
    },
  });

  // Update verification on Firebase
  setDataToFirebase(`${franchise}/log_status`, {
    asset_verification_type: createdDispenser["assetVerificationType"],
  });

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdDispenser,
      },
      `Dispenser ${created.message.default}`
    )
  );
});

exports.updateDispenser = asyncHandler(async (req, res) => {
  const { error } = updateDispenserSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  let { franchise, bowserNo, machineId, dispenserName, make, pumpNo, nozzleNo, volumeThreshold,
    dsmId, name, email, phone, password, parentsDetails
   } = req.body;
 
  const currDsmId = await createAndUpdateDSMDetails({ dsmId, name, email, phone, password, parentsDetails });

  const dispenser = await dispenserService.findByIdAndUpdate(req.verifiedDispenser._id, {
    machineId,
    bowserNo,
    dispenserName,
    make,
    pumpNo,
    nozzleNo,
    volumeThreshold,
    dsmId: currDsmId,
    updatedBy: req.user._id,
    updatedIp: req.ip,
  });

  // check for user creation
  const updatedDispenser = await dispenserService.findOne({ _id: dispenser._id });
  if (!updatedDispenser) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the Dispenser.`);
  }

  const productPrice = await productPriceService.findOne(
    { franchise: franchise },
    {},
    {
      populate: [
        {
          path: "product",
          select: "name colorCode",
        },
      ],
    }
  );
  if (!productPrice) {
    throw new ApiError(notFound.code, `Product ${notFound.message.default}`);
  }

  // Update Dispenser Data on Firebase
  setDataToFirebase(`${franchise}/live_fueling/${updatedDispenser._id}`, {
    color: productPrice["product"]["colorCode"],
    currency: productPrice["currency"],
    nozzle_no: updatedDispenser["nozzleNo"],
    product_id: productPrice["product"]["_id"],
    product: productPrice["product"]["name"],
    pump_no: updatedDispenser["pumpNo"],
    rate: productPrice["price"],
    reprint_data: {
      asset: "NA",
      assetTagId: "NA",
      deliveredQuantity: 0,
      finalTotalizer: 0,
      initialTotalizer: 0,
      localId: 0,
      status: 0,
    },
  });

  // Update verification on Firebase
  setDataToFirebase(`${franchise}/log_status`, {
    asset_verification_type: updatedDispenser["assetVerificationType"],
  });

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: updatedDispenser,
      },
      `Dispenser ${success.message.updated}`
    )
  );
});

async function createAndUpdateDSMDetails({ dsmId, name, email, phone, password, parentsDetails }) {

  if(dsmId === "NA"){
    // add dsm data to table
    // check if yser already exists: username, email
    const existedUser = await userService.findOne({ email });
    if (existedUser) {
      throw new ApiError(conflict.code, conflict.message.user_exists_email);
    }

    // create user object - entry in db
    const dsmUser = await userService.create({
      name,
      email,
      phone,
      password,
      parentsDetails,
      userType: USER_TYPE.DSM_USER.key,
      ownLabel: 24
    });

    // check for user creation
    const createdDsmUser = await userService.findById(dsmUser._id);
    if (!createdDsmUser) {
      throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the DSM.`);
    }

    return createdDsmUser["_id"];

  } else {
    // update dsm data to table
    // check if yser already exists: email
    const existedUser = await userService.findOne({ email });
    if (existedUser) {
      const existedUserId = existedUser?._id;
      if (existedUserId.toString() !== dsmId) {
        throw new ApiError(conflict.code, conflict.message.user_exists_email);
      }
    }

    const updateData = {
      name,
      email,
      phone,
      password,
      parentsDetails: parentsDetails
    };

    if (password) {
      updateData.password = await bcrypt.hash(password, 10);
    }

    // create user object - entry in db
    const updateDsmUser = await userService.findByIdAndUpdate(dsmId, updateData);
    
    // check for user update
    const updatedDsmUser = await userService.findById(updateDsmUser._id);
    
    if (!updatedDsmUser) {
      throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the DSM.`);
    }

    return updatedDsmUser["_id"];

  }
}

exports.updateDispenserStatus = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const verifiedDispenser = req.verifiedDispenser;

  let status = STATUS.inactive;
  if (verifiedDispenser.status === STATUS.inactive) {
    status = STATUS.active;
  }

  const tank = await dispenserService.findByIdAndUpdate(verifiedDispenser._id, {
    status,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Dispenser ${success.message.updated}`));
});

exports.deleteDispenser = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const tank = await dispenserService.findByIdAndUpdate(req.verifiedDispenser._id, {
    status: STATUS.deleted,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Dispenser ${success.message.removed}`));
});

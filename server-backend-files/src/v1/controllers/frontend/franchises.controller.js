const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const { setDataToFirebase } = require("../../../utils/firebase");

const ProductPrices = require("../../models/productPrices.model");
const Dispensers = require("../../models/dispensers.model");

const Countries = require("../../models/countries.model");
const States = require("../../models/states.model");
const Districts = require("../../models/districts.model");
const DeviceMakes = require("../../models/deviceMakes.model");
const ProductMasters = require("../../models/productMasters.model");
const Transaction = require("../../models/transactions.model");
const TransactionTemp = require("../../models/transactionsTemps.model");
const TransactionsAlready = require("../../models/transactionsAlreadys.model");

const Asset = require("../../models/asset.model");
const AssetOrder = require("../../models/assetOrders.model");
const LogFile = require("../../models/logFiles.model");
const VersionUpdate = require("../../models/versionUpdates.model");

const BaseService = require("../../services/BaseService");
const UserService = require("../../services/frontend/UserService");

const { STATUS, PROJECT_WITHOUT_CREDS, USER_TYPE } = require("../../../config/constants");
const {
  success,
  conflict,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { addTransactionsSchema } = require("../../validationSchema/frontend/transactions.schema");
const { versionUpdatesSchema } = require("../../validationSchema/frontend/versionUpdates.schema");

const userService = new UserService();
const productPricesService = new BaseService(ProductPrices);
const dispensersService = new BaseService(Dispensers);

const countriesService = new BaseService(Countries);
const statesService = new BaseService(States);
const districtsService = new BaseService(Districts);
const deviceMakesService = new BaseService(DeviceMakes);
const productMastersService = new BaseService(ProductMasters);

const transactionService = new BaseService(Transaction);
const transactionTempService = new BaseService(TransactionTemp);
const transactionsAlreadyService = new BaseService(TransactionsAlready);

const assetService = new BaseService(Asset);
const assetOrderService = new BaseService(AssetOrder);
const logFileService = new BaseService(LogFile);
const versionUpdateService = new BaseService(VersionUpdate);

exports.getFranchiseDetails = asyncHandler(async (req, res) => {
  let franchise = await userService.findOne(
    {
      _id: req.query.franchiseId,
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

  const products = await productPricesService.findOne({ franchise: franchise._id });
  const dispensers = await dispensersService.findOne({ _id: req.query.dispenserId, franchise: franchise._id });
  const assetsData = await assetService.find({ franchise: franchise._id, status: STATUS.active });

  const countries = await countriesService.findOne({ });
  const states = await statesService.findOne({ _id: franchise.address.state });
  const districts = await districtsService.findOne({ _id: franchise.address.district });
  const deviceMakes = await deviceMakesService.find({ });
  const productMasters = await productMastersService.find({ });

  return res
    .status(success.code)
    .json(
      new ApiResponse(success.code,
        {
          franchise: franchise,
          products: products,
          dispensers: dispensers,
          assets: assetsData,
          countries: countries,
          states: states,
          districts: districts,
          deviceMakes: deviceMakes,
          productMasters: productMasters
        }, `Franchise ${success.message.found}`)
    );
});

exports.getAssetOrder = asyncHandler(async (req, res) => {
  let orderData = await assetOrderService.findOne(
    {
      franchise: req.query.franchiseId,
      assetTagId: req.query.assetTagId,
      deliveryDate: {
        $gte: new Date(new Date(req.query.currentDate).setHours(0, 0, 0, 0)),
        $lt: new Date(new Date(req.query.currentDate).setHours(23, 59, 59, 999)),
      },
      status: 1,
    },
    {_id:1, asset:1, assetNo:1, assetTagId:1, orderId:1, quantity:1, deliveryDate:1, createdAt:1},
    {
      populate: [
        {
          path: "asset",
          select: "vendorEmail",
        },
      ],
    }
  );

  return res
    .status(success.code)
    .json(
      new ApiResponse(success.code,
        {
          orderData:orderData
        }, `Franchise Asset Order ${success.message.found}`)
    );
});


exports.uploadLogFile = asyncHandler(async (req, res) => {
  if (!req.file) {
    throw new ApiError(unprocessableEntity.code, 'Log File not found');
  }

  const fileName = req.file.path;

  // Get log files data from request body
  const { company, franchise, file_name, status, createdAt, updatedAt } = req.body;

  const createdLogFile = await logFileService.create({
    company,
    franchise,
    file_name: fileName,
    status,
    createdAt,
    updatedAt
  });

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        updatedId: createdLogFile._id,
      },
      `Log File ${created.message.default}`
    )
  );
});


exports.addTransactionData = asyncHandler(async (req, res) => {
  const { error } = addTransactionsSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  // Get transaction data from request body
  const { company, franchise, dispenser, pumpNo, nozzleNo, product, productPrice, asset, assetNo, assetTagId, vendorEmail, assetOrderId, 
    orderId, deliveryDate, orderDate, localId, transactionNo, transactionOnlyNo, receiptNo, fuelingStartTime, fuelingStopTime, 
    presetQuantity, deliveredQuantity, unitPrice, currency, totalAmount, initialTotalizer, finalTotalizer, presetType
  } = req.body;

  // create transaction object - entry in db
  const transactionsParam = {
    company: company, 
    franchise: franchise, 
    dispenser: dispenser, 
    pumpNo: pumpNo, 
    nozzleNo: nozzleNo, 
    product: product, 
    productPrice: productPrice, 
    asset: asset,
    assetNo: assetNo,
    assetTagId: assetTagId,
    vendorEmail: vendorEmail, 
    localId: localId,
    transactionNo: transactionNo, 
    transactionOnlyNo: transactionOnlyNo, 
    receiptNo: receiptNo, 
    fuelingStartTime: fuelingStartTime, 
    fuelingStopTime: fuelingStopTime, 
    deliveredQuantity: deliveredQuantity, 
    unitPrice: unitPrice,
    currency: currency, 
    totalAmount: totalAmount, 
    initialTotalizer: initialTotalizer, 
    finalTotalizer: finalTotalizer,
    uploadedFrom: 'direcrt',
    status: 1
  };

  if(presetType == "Order"){
    transactionsParam.assetOrderId = assetOrderId;
    transactionsParam.orderId = orderId;
    transactionsParam.deliveryDate = deliveryDate; 
    transactionsParam.orderDate = orderDate;
    transactionsParam.presetQuantity = presetQuantity;
  }

  let currentTransactionId    = 0;
  // check this order transaction available or not
  const checkTransactionParam   = {franchise: franchise, dispenser: dispenser, asset: asset, assetTagId: assetTagId,
       deliveredQuantity: deliveredQuantity, finalTotalizer: finalTotalizer};
    if(presetType == "Order"){
      checkTransactionParam.assetOrderId = assetOrderId;
      checkTransactionParam.orderId = orderId;
    }
  const avalTransactionData = await transactionService.findOne(
    checkTransactionParam,
    {_id:1},
    {}
  );

  if(avalTransactionData){
    currentTransactionId    = avalTransactionData._id
    const transactionAlreadyObject = await transactionsAlreadyService.create(transactionsParam);
  } else {
    const transactionObject = await transactionService.create(transactionsParam);
    currentTransactionId    = transactionObject._id;
  }

  if(presetType == "Order" && assetOrderId){
    // update order active to delivered
    const orderParam = { status: 2 };
    const orderObject = await assetOrderService.findByIdAndUpdate(assetOrderId, orderParam);
  }

  // check for transaction creation
  const createdTransactions = await transactionService.findById(currentTransactionId);
  if (!createdTransactions) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the Transaction.`);
  }

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        createdTransactions,
      },
      `Transaction ${created.message.default}`
    )
  );
});

exports.addBulkTransactionData = asyncHandler(async (req, res) => {

  // Get transaction data from request body
  const { transactions, presetType } = req.body;

  let returnData = [];
  for (const trancInfo of transactions) {
    // create transaction object - entry in db
    const transactionsParam = {
      company: trancInfo.company.companyId, 
      franchise: trancInfo.franchise, 
      dispenser: trancInfo.dispenser, 
      pumpNo: trancInfo.pumpNo, 
      nozzleNo: trancInfo.nozzleNo, 
      product: trancInfo.product, 
      productPrice: trancInfo.productPrice, 
      asset: trancInfo.asset,
      assetNo: trancInfo.assetNo,
      assetTagId: trancInfo.assetTagId,
      vendorEmail: trancInfo.vendorEmail, 
      localId: trancInfo.localId,
      transactionNo: trancInfo.transactionNo, 
      transactionOnlyNo: trancInfo.transactionOnlyNo, 
      receiptNo: trancInfo.receiptNo, 
      fuelingStartTime: trancInfo.fuelingStartTime, 
      fuelingStopTime: trancInfo.fuelingStopTime, 
      deliveredQuantity: trancInfo.deliveredQuantity, 
      unitPrice: trancInfo.unitPrice,
      currency: trancInfo.currency, 
      totalAmount: trancInfo.totalAmount, 
      initialTotalizer: trancInfo.initialTotalizer, 
      finalTotalizer: trancInfo.finalTotalizer,  
      uploadedFrom: 'cron',
      status: 1
    };
  
    if(presetType == "Order"){
      transactionsParam.assetOrderId = trancInfo.assetOrderId;
      transactionsParam.orderId = trancInfo.orderId;
      transactionsParam.deliveryDate = trancInfo.deliveryDate; 
      transactionsParam.orderDate = trancInfo.orderDate;
      transactionsParam.presetQuantity = trancInfo.presetQuantity;
    }


    // check this order transaction available or not
    const checkTransactionParam   = {franchise: trancInfo.franchise, dispenser: trancInfo.dispenser, asset: trancInfo.asset, 
        assetTagId: trancInfo.assetTagId, deliveredQuantity: trancInfo.deliveredQuantity, finalTotalizer: trancInfo.finalTotalizer};
      if(presetType == "Order"){
        checkTransactionParam.assetOrderId = trancInfo.assetOrderId;
        checkTransactionParam.orderId = trancInfo.orderId;
      }
    const avalTransactionData = await transactionService.findOne(
      checkTransactionParam,
      {_id:1},
      {}
    );

    if(avalTransactionData){
      returnData.push(trancInfo._id);
      const transactionAlreadyObject = await transactionsAlreadyService.create(transactionsParam);
    } else {
      const transactionObject = await transactionService.create(transactionsParam);
      returnData.push(trancInfo._id);
    }
    
  }

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        updatedIds: returnData,
      },
      `Transaction ${created.message.default}`
    )
  );
});

exports.addBulkLastDateTransactionData = asyncHandler(async (req, res) => {

  // Get transaction data from request body
  const { transactions, presetType } = req.body;

  let returnData = [];
  for (const trancInfo of transactions) {
    // create transaction object - entry in db
    const transactionsParam = {
      company: trancInfo.company.companyId, 
      franchise: trancInfo.franchise, 
      dispenser: trancInfo.dispenser, 
      pumpNo: trancInfo.pumpNo, 
      nozzleNo: trancInfo.nozzleNo, 
      product: trancInfo.product, 
      productPrice: trancInfo.productPrice, 
      asset: trancInfo.asset,
      assetNo: trancInfo.assetNo,
      assetTagId: trancInfo.assetTagId,
      vendorEmail: trancInfo.vendorEmail, 
      localId: trancInfo.localId,
      transactionNo: trancInfo.transactionNo, 
      transactionOnlyNo: trancInfo.transactionOnlyNo, 
      receiptNo: trancInfo.receiptNo, 
      fuelingStartTime: trancInfo.fuelingStartTime, 
      fuelingStopTime: trancInfo.fuelingStopTime, 
      deliveredQuantity: trancInfo.deliveredQuantity, 
      unitPrice: trancInfo.unitPrice,
      currency: trancInfo.currency, 
      totalAmount: trancInfo.totalAmount, 
      initialTotalizer: trancInfo.initialTotalizer, 
      finalTotalizer: trancInfo.finalTotalizer,  
      uploadedFrom: 'othercrom',
      status: 1
    };
  
    if(presetType == "Order"){
      transactionsParam.assetOrderId = trancInfo.assetOrderId;
      transactionsParam.orderId = trancInfo.orderId;
      transactionsParam.deliveryDate = trancInfo.deliveryDate; 
      transactionsParam.orderDate = trancInfo.orderDate;
      transactionsParam.presetQuantity = trancInfo.presetQuantity;
    }


    // check this order transaction available or not
    const checkTransactionParam   = {franchise: trancInfo.franchise, dispenser: trancInfo.dispenser, asset: trancInfo.asset, 
        assetTagId: trancInfo.assetTagId, deliveredQuantity: trancInfo.deliveredQuantity, finalTotalizer: trancInfo.finalTotalizer};
      if(presetType == "Order"){
        checkTransactionParam.assetOrderId = trancInfo.assetOrderId;
        checkTransactionParam.orderId = trancInfo.orderId;
      }
    const avalTransactionData = await transactionService.findOne(
      checkTransactionParam,
      {_id:1},
      {}
    );

    if(avalTransactionData){
      returnData.push(trancInfo._id);
      const transactionAlreadyObject = await transactionsAlreadyService.create(transactionsParam);
    } else {
      const transactionObject = await transactionService.create(transactionsParam);
      returnData.push(trancInfo._id);
    }
    
  }

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        updatedIds: returnData,
      },
      `Transaction ${created.message.default}`
    )
  );
});

exports.uploadTransactionTempData = asyncHandler(async (req, res) => {

  // Get transaction data from request body
  const { transactionJsonData } = req.body;
  const franchiseId = req.query.franchiseId;

  // create transaction temp object - entry in db
  const transactionsParam = {
    franchise: franchiseId, 
    transactionJsonData: JSON.stringify(transactionJsonData)
  };

  const transactionObject = await transactionTempService.create(transactionsParam);

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        transactionObject,
      },
      `Transaction temp  ${created.message.default}`
    )
  );
});


exports.postVersionUpdateData = asyncHandler(async (req, res) => {
  const { error, value } = versionUpdatesSchema.validate(req.body);
  if (error) {
    console.log(error.details[0].message);
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const createdData = await versionUpdateService.create({ ...value });

  const createdVersionUpdateData = await versionUpdateService.findById(createdData._id);
  if (!createdVersionUpdateData) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the Version Update Data.`);
  }

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdVersionUpdateData,
      },
      `Version Update ${created.message.default}`
    )
  );
});

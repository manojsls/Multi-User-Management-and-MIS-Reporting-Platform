const { exec } = require('node:child_process');
const { getDataFromFirebase, setDataToFirebase, getContiniousData } = require('./firebaseDatabase');
const { API_BASE_URL, POST_TRANSACTIONS_URI, UPDATE_TRANSACTIONS_URI, presetVolumeMargin, POST_BULK_TRANSACTIONS_URI,
  GET_ASSET_ORDER, UPLOAD_TRANSACTIONS_TEMP_URI, FETCH_FRANCHISEE_INFO_URI, POST_BULK_LAST_DATETRANSACTIONS_URI } = require('../config/commonConstant');
const Axios = require('./axiosService');
const Logger = require('./Logger');
const convert = require('xml-js');
const commonFunctions = require('./commonFunctions');

const Asset = require("../models/asset.model");
const Dispensers = require("../models/dispensers.model");
const ProductPrice = require("../models/productPrices.model");

const Transactions = require("../models/transactions.model");
const TransactionsTemp = require("../models/transactionsTemps.model");
const TransactionsTempTrack = require("../models/transactionsTempTrack.model");
const Reprint = require("../models/reprints.model");

const BaseService = require("../services/BaseService");
const UserService = require("../services/UserService");

const Printer = require('../utils/printer');

const userService = new UserService();
const assetService = new BaseService(Asset);
const dispensersService = new BaseService(Dispensers);
const productPriceService = new BaseService(ProductPrice);

const transactionsService = new BaseService(Transactions);
const transactionsTempService = new BaseService(TransactionsTemp);
const TransactionsTempTrackService = new BaseService(TransactionsTempTrack);
const reprintService = new BaseService(Reprint);

// Get dispenser pump nozzle details from local database
exports.getDispenserPumpNozzleDetails = async function(franchiseId,dispenserId,PRESETTYPE)
{
  const currentDateTime                 = await new Date();
  const currentDate                     = currentDateTime.getFullYear()+''+(currentDateTime.getMonth()+1).toString().padStart(2,"0")+''+(currentDateTime.getDate()).toString().padStart(2,"0");
  let initialTransactionNo              = global.dispenserMachineId;;
  // if(PRESETTYPE == "Order"){
  //   initialTransactionNo                = global.sapcode;
  // } else {
  //   initialTransactionNo                = global.alternateSapcode;
  // }
  let returnData                        = {};
  returnData.status                     = false;
  returnData.dispenserId                = 0;
  returnData.pumoNo                     = 0;
  returnData.nozzleNo                   = 0;
  returnData.machineId                  = 0;
  returnData.dispenderName              = 0;
  returnData.makeId                     = 0;
  returnData.makeName                   = 0;
  returnData.suspendCountTriger         = 3;
  
  returnData.productId                  = 0;
  returnData.franchiseProductId         = 0;
  returnData.productName                = 0;
  returnData.productShortName           = 0;
  returnData.colorCode                  = 0;
  returnData.unitPrice                  = 0;
  returnData.currency                   = 0;
  
  returnData.volumeThreshold            = 0;
  returnData.assetVerificationType      = 0;   // 0: None, 1: ANPR, 2: RFID

  returnData.assetId                    = 0;
  returnData.assetNo                    = 0;
  returnData.assetTagId                 = 0;
  returnData.vendorName                 = "";
  returnData.vendorEmail                = "";
  returnData.localId                    = 0;
  returnData.transactionOnlyNo          = process.env.INITIAL_TRANSACTION_NUMBER;
  returnData.transactionNo              = initialTransactionNo + '-' + currentDate + '-' + returnData.transactionOnlyNo;
  returnData.receiptNo                  = process.env.INITIAL_RECEIPT_NUMBER;
  returnData.fuelingStartTime           = await new Date();
  returnData.fuelingEndTime             = await new Date();

  returnData.getAssetOrder              = "No";
  returnData.assetOrderId               = "";
  returnData.orderId                    = "";
  returnData.deliveryDate               = "";
  returnData.orderDate                  = "";
  returnData.getAssetOrderStartTime     = 0;
  returnData.getAssetOrderEndTime       = 0;

  returnData.currentOperation           = "NoOperation";
  returnData.priceSet                   = "No";

  returnData.getInitialTotalizer        = "No";
  returnData.initialTotalizer           = 0;
  returnData.getFinalTotalize           = "No";
  returnData.finalTotalizer             = 0;

  returnData.nozzleForPreset            = "No";
  returnData.nozzleForPresetStartTime   = 0;
  returnData.nozzleForPresetEndTime     = 0;

  returnData.checkAssetIagId            = "No";
  returnData.tagIdMatchedInLocalDB      = "No";

  returnData.presetQuantity             = 0;
  returnData.deliveredQuantity          = 0;

  returnData.totalAmount                = 0;

  returnData.addDataToDatabase          = "No";
  returnData.lastTransactionLocalId     = 0;
  returnData.currTransactionLocalDBId   = 0;

  const dispenserData = await dispensersService.findOne(
    {franchise: franchiseId, _id: dispenserId},
    {_id:1, pumpNo:1, nozzleNo:1, machineId:1, dispenderName:1, make:1, volumeThreshold:1, assetVerificationType:1, suspendCountTriger:1},
    {
      populate: [
        {
          path: "make",
          select: "name useFor",
        },
      ],
    }
  );

  if(dispenserData){
    returnData.dispenserId                = dispenserData._id;
    returnData.pumoNo                     = dispenserData.pumpNo;
    returnData.nozzleNo                   = dispenserData.nozzleNo;
    returnData.machineId                  = dispenserData.machineId;
    returnData.dispenderName              = dispenserData.dispenderName;

    returnData.makeId                     = dispenserData.make._id;
    returnData.makeName                   = dispenserData.make.name;

    returnData.status                     = true;
    
    const productPriceData = await productPriceService.findOne(
      {franchise: franchiseId},
      {_id:1, product:1, price:1, currency:1},
      {
        populate: [
          {
            path: "product",
            select: "name shortName image colorCode",
          }
        ],
      }
    );

    if(productPriceData){
      returnData.productId            = productPriceData.product._id;
      returnData.franchiseProductId   = productPriceData._id;
      returnData.productName          = productPriceData.product.name;
      returnData.productShortName     = productPriceData.product.shortName;
      returnData.colorCode            = productPriceData.product.colorCode;
      returnData.unitPrice            = productPriceData.price;
      returnData.currency             = productPriceData.currency;
    }     

    returnData.volumeThreshold            = dispenserData.volumeThreshold;
    returnData.assetVerificationType      = dispenserData.assetVerificationType;
    returnData.suspendCountTriger         = dispenserData.suspendCountTriger;

    // get last transaction data
    const transactionData = await transactionsService.findOne(
      {franchise: franchiseId, dispenser: dispenserId},
      {_id:0, transactionNo:1, transactionOnlyNo:1, receiptNo:1},
      {sort: "-fuelingStopTime"}
    );

    if(transactionData){
      const lastTransactionDate           = transactionData.transactionNo.split("-");
      if(initialTransactionNo == lastTransactionDate[0] && currentDate == lastTransactionDate[1]){
        returnData.transactionOnlyNo      = await commonFunctions.increaseOneNumberString(transactionData.transactionOnlyNo,process.env.TRANSACTION_LENGTH);
        returnData.transactionNo          = initialTransactionNo + '-' + currentDate + '-' + returnData.transactionOnlyNo;
      }
      returnData.receiptNo                = await commonFunctions.increaseOneNumberString(transactionData.receiptNo,process.env.RECEIPT_LENGTH);
    }
  }

  //await commonFunctions.delay(300);
  return returnData;
}


// Add Transaction Data In Local Database And Server
exports.addTransactionDataInLocalDatabaseAndServer = async function(franchiseId,dispenserId,localDispenserData,PRESETTYPE)
{
  if (localDispenserData.lastTransactionLocalId != localDispenserData.localId && localDispenserData.deliveredQuantity > 0) {

    const companyParam = {
      companyId: global.companyId,
      companyName: global.companyName,
      companyType: global.companyType,
    };

    let initialTotalizer  = 0;
    if(localDispenserData.initialTotalizer === 0){
      initialTotalizer  =  (localDispenserData.finalTotalizer - localDispenserData.deliveredQuantity);
    } else if(localDispenserData.initialTotalizer === "NAN"){
      initialTotalizer  =  (localDispenserData.finalTotalizer - localDispenserData.deliveredQuantity);
    } else {
      initialTotalizer  =  localDispenserData.initialTotalizer;
    }
   
    const transactionAddParam = {
      company: companyParam,
      franchise: franchiseId,
      dispenser: dispenserId,
      pumpNo: localDispenserData.pumoNo,
      nozzleNo: localDispenserData.nozzleNo,
      product: localDispenserData.productId,
      productPrice: localDispenserData.franchiseProductId, 
      asset: localDispenserData.assetId,
      assetNo: localDispenserData.assetNo,
      assetTagId: localDispenserData.assetTagId,
      vendorEmail: localDispenserData.vendorEmail, 
      localId: localDispenserData.localId,
      transactionNo: localDispenserData.transactionNo,
      transactionOnlyNo: localDispenserData.transactionOnlyNo,
      receiptNo: localDispenserData.receiptNo,
      fuelingStartTime: localDispenserData.fuelingStartTime,
      fuelingStopTime: localDispenserData.fuelingEndTime,
      deliveredQuantity: localDispenserData.deliveredQuantity,
      unitPrice: localDispenserData.unitPrice,
      currency: localDispenserData.currency,
      totalAmount: localDispenserData.totalAmount,
      initialTotalizer: initialTotalizer,
      finalTotalizer: localDispenserData.finalTotalizer,
      dataPosted: 0,
      dataPostedOnServer: 0,
      presetType: PRESETTYPE
    };

    if(PRESETTYPE == "Order"){
      transactionAddParam.assetOrderId = localDispenserData.assetOrderId;
      transactionAddParam.orderId = localDispenserData.orderId;
      transactionAddParam.deliveryDate = localDispenserData.deliveryDate; 
      transactionAddParam.orderDate = localDispenserData.orderDate;
      transactionAddParam.presetQuantity = localDispenserData.presetQuantity!=0?localDispenserData.presetQuantity:localDispenserData.deliveredQuantity;
    }

    // check this order transaction available or not
    const checkTransactionParam   = {franchise: franchiseId, dispenser: dispenserId, asset: localDispenserData.asset, assetTagId: localDispenserData.assetTagId,
       deliveredQuantity: localDispenserData.deliveredQuantity, finalTotalizer: localDispenserData.finalTotalizer};
    if(PRESETTYPE == "Order"){
      checkTransactionParam.assetOrderId = localDispenserData.assetOrderId;
      checkTransactionParam.orderId = localDispenserData.orderId;
    }
    const avalTransactionData = await transactionsService.findOne(
      checkTransactionParam,
      {_id:1},
      {}
    );

    if(avalTransactionData){

      localDispenserData.lastTransactionLocalId   = localDispenserData.localId;
      localDispenserData.addDataToDatabase        = "Yes";
      localDispenserData.currTransactionLocalDBId = avalTransactionData._id;
      global.currTanscAddInDb                     = "Already";

      if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `${localDispenserData.transactionNo} Transaction is already added in Local DB Or server`);
      if (global.showDispenserLogs) console.log(`${localDispenserData.transactionNo} Transaction is already added in Local DB Or server`);
      console.log(`${localDispenserData.transactionNo} Transaction is already added in Local DB Or server`);

    } else {

      // Saving Transaction data in Local DB  
      const localTransactionRes = await transactionsService.create(transactionAddParam);
      if(localTransactionRes){

        localDispenserData.lastTransactionLocalId   = localDispenserData.localId;
        localDispenserData.addDataToDatabase        = "Yes";
        localDispenserData.currTransactionLocalDBId = localTransactionRes._id;
        global.currTanscAddInDb                     = "New";

        if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `Transaction Added Successfully into Local DB.`);
        if (global.showDispenserLogs) console.log(`Transaction Added Successfully into Local DB.`);
        console.log(`Transaction Added Successfully into Local DB.`);
        
        if(await Axios.checkInternetAvailability() && localDispenserData.currTransactionLocalDBId != "0"){

          transactionAddParam.company     = transactionAddParam.company.companyId;
          delete transactionAddParam.dataPosted;
          delete transactionAddParam.dataPostedOnServer;

          // Saving Transaction data on Server
          const axiosResponse = await Axios.post(`${API_BASE_URL}${POST_TRANSACTIONS_URI}?franchiseId=${franchiseId}`,
            transactionAddParam
          );

          if(axiosResponse && axiosResponse?.data){

            const responseData = axiosResponse.data;
            if(responseData?.data && responseData.success && responseData.statusCode == 201){

              if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `Transaction data saved on server.`);
              if (global.showDispenserLogs) console.log(`Transaction data saved on server.`);

              if(localDispenserData.currTransactionLocalDBId != 0){
                const transactionUpdateParam = { dataPosted: 1 };
                // Updating Transaction sync details in local db
                const updateResponse = await transactionsService.findByIdAndUpdate(localDispenserData.currTransactionLocalDBId,transactionUpdateParam);
                if(updateResponse){

                  if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `Updated transaction data in Local Db.`);
                  if (global.showDispenserLogs) console.log(`Updated transaction data in Local Db.`);

                } else {

                  if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Failed to update transaction data in Local db.`);
                  if (global.showDispenserLogs) console.log(`Failed to update transaction data in Local db.`);

                }
              }
              
            } else {

              if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Failed to save transaction data on server.`);
              if (global.showDispenserLogs) console.log(`Failed to save transaction data on server.`);

            }
          } else {

            if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Failed to save transaction data on server.`);
            if (global.showDispenserLogs) console.log(`Failed to save transaction data on server.`);

          }

        } else {

          if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Internet is not available for send data to server.`);
          if (global.showDispenserLogs) console.log(`Internet is not available for send data to server.`);

        }

      } else {

        if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Failed to Add Transaction into Local DB.`);
        if (global.showDispenserLogs) console.log(`Failed to Add Transaction into Local DB.`);

      }

    }

  } else {

    if(localDispenserData.presetQuantity == 0 && localDispenserData.deliveredQuantity == 0 && localDispenserData.totalAmount == 0){
      global.currTanscAddInDb                   = "falseTransaction";
    }
    
    localDispenserData.addDataToDatabase        = "Yes";

  }

  return "Success";
}

// Update Transaction Temp data ro Server
exports.uploadTransactionTempDataToServer = async function(franchiseId,localDispenserData)
{
  let returnData                        = {};
  returnData.status                     = false;
 
  if(franchiseId){

    if(await Axios.checkInternetAvailability()){

      // Update Transaction data to Server
      const axiosResponse = await Axios.post(`${API_BASE_URL}${UPLOAD_TRANSACTIONS_TEMP_URI}?franchiseId=${franchiseId}`,
        {transactionJsonData:localDispenserData}
      );

      if(axiosResponse && axiosResponse?.data){

        const responseData = axiosResponse.data;
        if(responseData?.data && responseData.success && responseData.statusCode == 201){

          if (global.logsDispenserInfo) Logger.dispencerInfo("Dispenser", `Transaction temp data saved on server.`);
          if (global.showDispenserLogs) console.log(`Transaction temp data saved on server.`);

        } else {

          if (global.logsDispenserInfo) Logger.dispencerError("Dispenser", `Failed to upload Transaction temp data on server.`);
          if (global.showDispenserLogs) console.log(`Failed to upload Transaction temp data on server.`);

        }
      }  else {

        if (global.logsDispenserInfo) Logger.dispencerError("Dispenser", `Failed to upload transaction temp data on server.`);
        if (global.showDispenserLogs) console.log(`Failed to upload transaction temp data on server.`);
      }

    } else {

      if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Internet is not available for send data to server.`);
      if (global.showDispenserLogs) console.log(`Internet is not available for send data to server.`);

    }
  }

  return returnData;
}


// get Product Price From Firebase And Update To Local database
exports.getProductPriceFromFirebaseAndUpdateToLocalDb = async function(franchiseId,dispenserId,localDispenserData)
{
  let returnData                        = {};
  returnData.status                     = false;
  returnData.franchiseProductId         = localDispenserData.franchiseProductId;
  if(returnData.franchiseProductId != 0){
    const priceLink   = `${franchiseId}/product_status/${returnData.franchiseProductId}`;
    const priceData   = await getDataFromFirebase(priceLink);
    if(priceData){
      let currPrice     = 0;
      let currCurrency  = ""
      if(await commonFunctions.checkVariableType(priceData) == "Array"){
        currPrice       = priceData[0].price;
        currCurrency    = priceData[0].price_currency;
      } else {
        currPrice       = priceData.price;
        currCurrency    = priceData.price_currency;
      }
      if(currPrice != 0){
        const productPriceUpdateParam = {
          price: currPrice,
          currency: currCurrency
        };  

        if(returnData.franchiseProductId != 0){
          const productPriceUpdate = await productPriceService.findByIdAndUpdate(returnData.franchiseProductId,productPriceUpdateParam);
          if(productPriceUpdate){
            if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `Fetch product price from firebase`);
            if (global.showDispenserLogs) console.log(`Synergy Dispenser Fetch product price from firebase`);
            returnData.unitPrice         = productPriceUpdateParam.price;
            returnData.currency          = productPriceUpdateParam.currency;
            returnData.status            = true;
          }
        }
        
      }
    }
  }

  //await commonFunctions.delay(300);
  return returnData;
}


// Get asset order from server
exports.getAssetOrder = async function(franchiseId,current_tagid,orderCurrentDate) {
  let returnData    = {};
  returnData.status = false;
  const currentTagid          = current_tagid.toUpperCase();
  const orderDataResponse     = await Axios.get(`${API_BASE_URL}${GET_ASSET_ORDER}?franchiseId=${franchiseId}&assetTagId=${currentTagid}&currentDate=${orderCurrentDate}`);
  if(orderDataResponse){
    const orderDataRes        = orderDataResponse.data;
    if (orderDataRes.data != undefined && orderDataRes.success && orderDataRes.data.orderData) {
      const orderData         = orderDataRes.data.orderData;

      const deliveryDateTime  = await new Date(orderData.deliveryDate);
      const deliveryDate      = deliveryDateTime.getFullYear()+'-'+(deliveryDateTime.getMonth()+1).toString().padStart(2,"0")+'-'+(deliveryDateTime.getDate()).toString().padStart(2,"0");

      const orderDateTime     = await new Date(orderData.createdAt);
      const orderDate         = orderDateTime.getFullYear()+'-'+(orderDateTime.getMonth()+1).toString().padStart(2,"0")+'-'+(orderDateTime.getDate()).toString().padStart(2,"0");

      returnData.assetOrderId     = orderData._id;
      returnData.assetId          = orderData.asset._id;
      returnData.assetNo          = orderData.assetNo;
      returnData.assetTagId       = orderData.assetTagId;
      returnData.vendorName       = orderData.asset.vendorName;
      returnData.vendorEmail      = orderData.asset.vendorEmail;
      returnData.orderId          = orderData.orderId;
      returnData.presetQuantity   = orderData.quantity;
      returnData.deliveryDate     = deliveryDate;
      returnData.orderDate        = orderDate;
      returnData.status           = true;
    }
  }

  return returnData;
}


// check asset iag id in local database
exports.checkAssetIagIdInLocalDB = async function(franchiseId,current_tagid) {
  let returnData    = {};
  returnData.status = false;
  const currentTagid          = current_tagid.toUpperCase();
  const assetData = await assetService.findOne(
    {franchise: franchiseId, tagId: currentTagid},
    {_id:1, assetNo:1, tagId:1, vendorName:1, vendorEmail:1},
    {}
  );

  if(assetData){
    returnData.assetId          = assetData._id;
    returnData.assetNo          = assetData.assetNo;
    returnData.assetTagId       = assetData.tagId;
    returnData.vendorName       = assetData.vendorName;
    returnData.vendorEmail      = assetData.vendorEmail;
    returnData.status           = true;
  }   

  return returnData;
}

// add Curr Transc Data To Transc Temp Table to local database
exports.addCurrTranscDataToTranscTempTable = async function(franchiseId,dispenserData,temptableCountTrigger)
{
  if(franchiseId && dispenserData){

    await transactionsTempService.delete({});

    const transactionAddParam = {
      franchise: franchiseId,
      transactionJsonData: JSON.stringify(dispenserData)
    };
    const localTransactionTrmpRes = await transactionsTempService.create(transactionAddParam);

    const transactionTempTrackAddParam = {
      franchise: franchiseId,
      addedTrigerTime: temptableCountTrigger,
      currVariableJsonData: JSON.stringify(dispenserData),
      transactionJsonData: localTransactionTrmpRes?.transactionJsonData,
      dataFrom: "addTempTable"
    };
    const localTransactionTempTrackDataRes = await TransactionsTempTrackService.create(transactionTempTrackAddParam);

  }

  return "Success";
}

// get Curr Transc Data To Transc Temp Table from local database
exports.getCurrTranscDataFromTranscTempTable = async function(franchiseId,localDispenserData,PRESETTYPE,temptableCountTrigger) {

  let returnData    = {};
  returnData.status = false;

  if(franchiseId && localDispenserData){

    const transctionTempResponse = await transactionsTempService.findOne({ franchise: franchiseId},{},{});

    const transactionTempTrackAddParam = {
      franchise: franchiseId,
      addedTrigerTime: temptableCountTrigger,
      currVariableJsonData: JSON.stringify(localDispenserData),
      transactionJsonData: transctionTempResponse?.transactionJsonData,
      dataFrom: "getTempTable"
    };
    const localTransactionTempTrackDataRes = await TransactionsTempTrackService.create(transactionTempTrackAddParam);

    if(transctionTempResponse){

      const transctionTempData                        = JSON.parse(transctionTempResponse.transactionJsonData);

      localDispenserData.assetId                      = transctionTempData.assetId;
      localDispenserData.assetNo                      = transctionTempData.assetNo;
      localDispenserData.assetTagId                   = transctionTempData.assetTagId;
      localDispenserData.vendorName                   = transctionTempData.vendorName;
      localDispenserData.vendorEmail                  = transctionTempData.vendorEmail;

      if(PRESETTYPE == "Order"){
        localDispenserData.getAssetOrder              = transctionTempData.getAssetOrder;
        localDispenserData.assetOrderId               = transctionTempData.assetOrderId;
        localDispenserData.orderId                    = transctionTempData.orderId;
        localDispenserData.deliveryDate               = transctionTempData.deliveryDate;
        localDispenserData.orderDate                  = transctionTempData.orderDate;
        localDispenserData.getAssetOrderStartTime     = transctionTempData.getAssetOrderStartTime;
        localDispenserData.getAssetOrderEndTime       = transctionTempData.getAssetOrderEndTime;

        localDispenserData.presetQuantity             = transctionTempData.presetQuantity;
      }

      localDispenserData.fuelingStartTime             = transctionTempData.fuelingStartTime;

      localDispenserData.getInitialTotalizer          = transctionTempData.getInitialTotalizer;
      localDispenserData.initialTotalizer             = transctionTempData.initialTotalizer;

      localDispenserData.priceSet                     = transctionTempData.priceSet;
      localDispenserData.nozzleForPreset              = transctionTempData.nozzleForPreset;
      localDispenserData.nozzleForPresetStartTime     = transctionTempData.nozzleForPresetStartTime;
      localDispenserData.nozzleForPresetEndTime       = transctionTempData.nozzleForPresetEndTime;

      localDispenserData.checkAssetIagId              = transctionTempData.checkAssetIagId;
      localDispenserData.tagIdMatchedInLocalDB        = transctionTempData.tagIdMatchedInLocalDB;

      returnData.status                               = true;

    }
  }   
  
  return returnData;
}

// clear Data To Transc Temp Table to local database
exports.clearDataToTranscTempTable = async function() {

  const localTransactionTrmpRes = await transactionsTempService.delete({});

  return "Success";
}

exports.updateAssetDataToLocalDBAndFirebase = async function(franchiseId,dispenserId)
{
  let returnData    = {};
  try {
    if (global.showCommonLogs) console.log("Started syncing Franchisee data from servere");

    const apiResponse = await Axios.get(`${API_BASE_URL}${FETCH_FRANCHISEE_INFO_URI}?franchiseId=${franchiseId}&dispenserId=${dispenserId}`);
    const resData = apiResponse.data;
    if (resData.data != undefined && resData.success) {

      if (global.showCommonLogs) console.log("Get Franchisee data from servere");

      const franchiseData = resData.data?.franchise;
      if (franchiseData) {
        const assetsData = resData.data?.assets;

       //------------------------- Delete old data to all tables code start here -------------------------
          const assetsDelete = await assetService.delete({});

          if (global.showCommonLogs) console.log("Delete all old asset data in local database");

        //------------------------- Delete old data to all tables code end here  -------------------------

        //------------------------- Insert data in tables code start here -------------------------
          const companyParam = {
            _id: franchiseData.parentsDetails[0]._id,
            companyId: franchiseData.parentsDetails[0].parentId._id,
            companyName: franchiseData.parentsDetails[0].parentId.name,
            companyType: franchiseData.parentsDetails[0].parentId.companyType,
          };

          // Insert assets master data to local database code start here
          if(assetsData && assetsData.length > 0){
            returnData['assets'] = [];
            assetsData.forEach(async (assetsDataInfo, index) => {
              const assetsParam = {
                _id: assetsDataInfo._id,
                company: companyParam,
                franchise: assetsDataInfo.franchise,
                assetNo: assetsDataInfo.assetNo,
                registrationYear: assetsDataInfo.registrationYear,
                assetType: assetsDataInfo.assetType,
                vendorName: assetsDataInfo.vendorName,
                vendorEmail: assetsDataInfo.vendorEmail,
                vendorPhone: assetsDataInfo.vendorPhone,
                dailyLimit: assetsDataInfo.dailyLimit,
                monthlyLimit: assetsDataInfo.monthlyLimit,
                adhocLimit: assetsDataInfo.adhocLimit,
                tagId: assetsDataInfo.tagId,
                status: assetsDataInfo.status
              };
              const assetsInsert = await assetService.create(assetsParam);
              returnData['assets'].push(assetsInsert);
              if (global.showCommonLogs) console.log("Insert assets master data to local database");
            });
          }
          // Insert assets master data to local database code end here

        //------------------------- Insert data in tables code end here -------------------------
      }
    }
    
    await delayProcess(1000);
    return returnData;
  } catch (error) {
    if (global.showCommonLogs) console.log(error);
    return returnData;
  }
}

exports.updateSuspendedCountTrigerFromFirebase = async function(dispenserId,data)
{
  let returnData    = {};
  try {
    if (global.showCommonLogs) console.log("Updating suspended count triger");

    const susCountUpdateParam = {
      suspendCountTriger: data
    };  
    await dispensersService.findByIdAndUpdate(dispenserId,susCountUpdateParam);
    await delayProcess(100);
    return returnData;
  } catch (error) {
    if (global.showCommonLogs) console.log(error);
    return returnData;
  }
}

exports.uploadNotPostedTransactionToServer = async function(franchiseId,PRESETTYPE)
{
  try {
    const transactionsToUpload = await transactionsService.find(
      { franchise: franchiseId, dataPosted: 0 },
      { },
      {sort: "-fuelingStopTime", skip:0, limit: 50}
    );

    if (transactionsToUpload && transactionsToUpload.length > 0) {

      if(await Axios.checkInternetAvailability()){

        // Saving Transaction data on Server
        const axiosResponse = await Axios.post(`${API_BASE_URL}${POST_BULK_TRANSACTIONS_URI}?franchiseId=${franchiseId}`, {
          transactions: transactionsToUpload,
          presetType: PRESETTYPE
        });

        if(axiosResponse && axiosResponse?.data){

          const responseData = axiosResponse.data;
          if(responseData?.data && responseData.success && responseData.statusCode == 201){

            if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `Bulk transaction data saved on server.`);
            if (global.showDispenserLogs) console.log(`Bulk transaction data saved on server.`);

            // Update uploaded transaction data in local db.
            const updatedIds      =  responseData.data?.updatedIds;
            if(updatedIds.length>0){
              updatedIds.forEach(async (updateId) => {

                const transactionUpdateParam = { dataPosted: 1 };
                // Updating Transaction sync details in local db
                const updateResponse = await transactionsService.findByIdAndUpdate(updateId,transactionUpdateParam);
                if (updateResponse) {

                  if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `Updated transaction data in Local Db. ${updateId}`);
                  if (global.showDispenserLogs) console.log(`Updated transaction data in Local Db. ${updateId}`);

                }

              });
            }
          } else {

            if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Failed to save bulk transaction data on server.`);
            if (global.showDispenserLogs) console.log(`Failed to save bulk transaction data on server.`);

          }
        } else {

          if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Failed to save bulk transaction data on server.`);
          if (global.showDispenserLogs) console.log(`Failed to save bulk transaction data on server.`);

        }
      } else {

        if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Internet is not available for send data to server.`);
        if (global.showDispenserLogs) console.log(`Internet is not available for send data to server.`);

      }
    } else {

      if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `No Transaction found to upload to the server.`);
      if (global.showDispenserLogs) console.log(`No Transaction found to upload to the server.`);

    }
  } catch (error) {

    if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Bulk transaction cron Error: ${error.message}`);
    if (global.showDispenserLogs) console.log(`Bulk transaction cron Error: ${error.message}`);

  }

  return true;
}

async function delayProcess(time) {
  return new Promise(resolve => setTimeout(resolve, time));
}

exports.uploadNotPostedLastDateTransactionToServer = async function(franchiseId,PRESETTYPE)
{
  try {
    const currentDateTime                       = await new Date();
    const currentDate                           = currentDateTime.getFullYear()+'-'+(currentDateTime.getMonth()+1).toString().padStart(2,"0")+'-'+(currentDateTime.getDate()).toString().padStart(2,"0");
    const currDateStartTime                     = `${currentDate}T00:00:00.000Z`;
    const transactionsToUpload = await transactionsService.find(
      { franchise: franchiseId, dataPostedOnServer: 0, fuelingStopTime: { $lte: new Date(currDateStartTime) } },
      { },
      {sort: "fuelingStopTime", skip:0, limit: 50}
    );

    if (transactionsToUpload && transactionsToUpload.length > 0) {

      if(await Axios.checkInternetAvailability()){

        // Saving Transaction data on Server
        const axiosResponse = await Axios.post(`${API_BASE_URL}${POST_BULK_LAST_DATETRANSACTIONS_URI}?franchiseId=${franchiseId}`, {
          transactions: transactionsToUpload,
          presetType: PRESETTYPE
        });

        if(axiosResponse && axiosResponse?.data){

          const responseData = axiosResponse.data;
          if(responseData?.data && responseData.success && responseData.statusCode == 201){

            if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `Bulk transaction data saved on server.`);
            if (global.showDispenserLogs) console.log(`Bulk transaction data saved on server.`);

            // Update uploaded transaction data in local db.
            const updatedIds      =  responseData.data?.updatedIds;
            if(updatedIds.length>0){
              updatedIds.forEach(async (updateId) => {

                const transactionUpdateParam = { dataPostedOnServer: 1 };
                // Updating Transaction sync details in local db
                const updateResponse = await transactionsService.findByIdAndUpdate(updateId,transactionUpdateParam);
                if (updateResponse) {

                  if (global.logsDispenserInfo) Logger.dispencerInfo("Synergy Dispenser", `Updated transaction data in Local Db. ${updateId}`);
                  if (global.showDispenserLogs) console.log(`Updated transaction data in Local Db. ${updateId}`);

                }

              });
            }
          } else {

            if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Failed to save bulk transaction data on server.`);
            if (global.showDispenserLogs) console.log(`Failed to save bulk transaction data on server.`);

          }
        } else {

          if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Failed to save bulk transaction data on server.`);
          if (global.showDispenserLogs) console.log(`Failed to save bulk transaction data on server.`);

        }
      } else {

        if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Internet is not available for send data to server.`);
        if (global.showDispenserLogs) console.log(`Internet is not available for send data to server.`);

      }
    } else {

      if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `No Transaction found to upload to the server.`);
      if (global.showDispenserLogs) console.log(`No Transaction found to upload to the server.`);

    }
  } catch (error) {

    if (global.logsDispenserInfo) Logger.dispencerError("Synergy Dispenser", `Bulk transaction cron Error: ${error.message}`);
    if (global.showDispenserLogs) console.log(`Bulk transaction cron Error: ${error.message}`);

  }

  return true;
}



exports.AddReprintDataToLocalDBFromFirebase = async function(franchiseId,dispenserId)
{
  let returnData                        = {};
  returnData.status                     = false;
  if(franchiseId != 0){
    const reprintLink   = `${franchiseId}/live_fueling/${dispenserId}/reprint_data`;
    const reprintData   = await getDataFromFirebase(reprintLink);
    //console.log(`Reprint data get from firebase`);  
    if(reprintData){
      
      let asset     = "NA";
      let assetTagId  = "NA";
      let deliveredQuantity     = 0;
      let finalTotalizer  = 0;
      let initialTotalizer     = 0;
      let localId  = 0;

      if(await commonFunctions.checkVariableType(reprintData) == "Array"){
        asset     = reprintData[0].asset;
        assetTagId  = reprintData[0].assetTagId;
        deliveredQuantity     = reprintData[0].deliveredQuantity;
        finalTotalizer  = reprintData[0].finalTotalizer;
        initialTotalizer     = reprintData[0].initialTotalizer;
        localId  = reprintData[0].localId;
      } else {
        currPrice       = priceData.price;
        currCurrency    = priceData.price_currency;
        asset     = reprintData.asset;
        assetTagId  = reprintData.assetTagId;
        deliveredQuantity     = reprintData.deliveredQuantity;
        finalTotalizer  = reprintData.finalTotalizer;
        initialTotalizer     = reprintData.initialTotalizer;
        localId  = reprintData.localId;
      }

      //console.log(reprintData);
      if(asset !== "NA" && assetTagId !== "NA" && deliveredQuantity > 0 && finalTotalizer > 0 && initialTotalizer > 0 && localId > 0){
        //console.log("Reprint data get from firebase");
        // check this order transaction available or not
        const checkTransactionParam   = {franchise: franchiseId, dispenser: dispenserId, asset: asset, assetTagId: assetTagId,
          deliveredQuantity: deliveredQuantity, finalTotalizer: finalTotalizer, initialTotalizer: initialTotalizer, localId: localId};
        const avalTransactionData = await transactionsService.findOne(
          checkTransactionParam,
          {_id:1},
          {}
        );    

        if(avalTransactionData){
          const reprintAddParam = {
            transactionId: avalTransactionData._id,
            franchise: franchiseId, 
            dispenser: dispenserId, 
            asset: asset, 
            assetTagId: assetTagId,
            deliveredQuantity: deliveredQuantity, 
            finalTotalizer: finalTotalizer, 
            initialTotalizer: initialTotalizer, 
            localId: localId,
            status: 1
          };  

          const localReprintRes = await reprintService.create(reprintAddParam);
          //console.log("Reprint data add in local reprint table");
        }
      }
    }
  }

  await commonFunctions.delay(300);
  return "success";
}

exports.reprintTransactionFromLocalReprintTable = async function(franchiseId,dispenserId,productName,PRESET_TYPE) {

  if(franchiseId && dispenserId && productName){
    const reprintResponse = await reprintService.findOne({ franchise: franchiseId, dispenser: dispenserId, status: 1},{},{});
    if(reprintResponse){
      //console.log("Reprint trigger in idle");
      const reprintTransactionParam   = {
        _id: reprintResponse.transactionId, 
        franchise: reprintResponse.franchise, 
        dispenser: reprintResponse.dispenser, 
        asset: reprintResponse.asset, 
        assetTagId: reprintResponse.assetTagId,
        deliveredQuantity: reprintResponse.deliveredQuantity, 
        finalTotalizer: reprintResponse.finalTotalizer, 
        initialTotalizer: reprintResponse.initialTotalizer, 
        localId: reprintResponse.localId
      };
      const reprintTransData = await transactionsService.findOne(
        reprintTransactionParam,
        {},
        {}
      );    

      if(reprintTransData){
        //console.log("Reprint data get from transaction table");
        const printCurrentDate         = (reprintTransData.fuelingStopTime.getDate()).toString().padStart(2,"0")+'-'+(reprintTransData.fuelingStopTime.getMonth()+1).toString().padStart(2,"0")+'-'+reprintTransData.fuelingStopTime.getFullYear();
        const printCurrentTime         = (reprintTransData.fuelingStopTime.getHours()).toString().padStart(2,"0")+':'+(reprintTransData.fuelingStopTime.getMinutes()).toString().padStart(2,"0")+':'+(reprintTransData.fuelingStopTime.getSeconds()).toString().padStart(2,"0");

        const printData = {
          address: global.printerAddress,
          companyName: global.companyName,
          projectShortName: global.projectShortName,
          sapcode: global.sapcode,
          dispenserBowserNo: global.dispenserBowserNo,
          dispenserName: global.dispenserName,
          product: productName,

          orderId: reprintTransData.orderId || '',
          orderNo: reprintTransData.orderId || '',
          orderDate: reprintTransData.orderDate || '',
          orderQuantity: reprintTransData.presetQuantity || 0,
    
          deliveryDate: printCurrentDate,
          deliveryDTime: printCurrentTime,
          receiptNo: reprintTransData.receiptNo,
          nozzleNo: reprintTransData.nozzleNo,
          rate: reprintTransData.unitPrice,
          volume: reprintTransData.deliveredQuantity,
          amount: reprintTransData.totalAmount,
          vehicleNo: reprintTransData.assetNo,
          currTransactionLocalDBId: reprintTransData._id,
          dispenserId: reprintTransData.dispenser,
          localId: reprintTransData.localId,
          transactionNo:  reprintTransData.transactionNo
        };

        const printerResponse = await Printer.printLayout(printData,PRESET_TYPE);
        if(printerResponse){
          const reprintUpdateParam = { status: 0 };
          const updateResponse = await reprintService.findByIdAndUpdate(reprintResponse._id,reprintUpdateParam);
          //console.log("Reprint request send to printer");
        }

      }

    }
  }   
  
  return "success";
}
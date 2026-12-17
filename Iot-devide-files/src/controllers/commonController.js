const {
  getDataFromFirebase,
  setDataToFirebase,
  getContiniousData,
} = require("../utils/firebaseDatabase");
const {
  API_BASE_URL,
  FETCH_FRANCHISEE_INFO_URI,
  STATUS,
} = require("../config/commonConstant");
const Axios = require("../utils/axiosService");
var convert = require("xml-js");

const Asset = require("../models/asset.model");
const Countries = require("../models/countries.model");
const DeviceMakes = require("../models/deviceMakes.model");
const Dispensers = require("../models/dispensers.model");
const Districts = require("../models/districts.model");
const LogFile = require("../models/logFiles.model");
const ProductMasters = require("../models/productMasters.model");
const ProductPrices = require("../models/productPrices.model");
const States = require("../models/states.model");
const Transaction = require("../models/transactions.model");
const TransactionsTemp = require("../models/transactionsTemps.model");

const BaseService = require("../services/BaseService");
const UserService = require("../services/UserService");

const { default: mongoose } = require("mongoose");

const assetService = new BaseService(Asset);
const countriesService = new BaseService(Countries);
const deviceMakesService = new BaseService(DeviceMakes);
const dispensersService = new BaseService(Dispensers);
const districtsService = new BaseService(Districts);
const logFileService = new BaseService(LogFile);
const productMastersService = new BaseService(ProductMasters);
const productPricesService = new BaseService(ProductPrices);
const statesService = new BaseService(States);
const transactionService = new BaseService(Transaction);
const transactionsTempService = new BaseService(TransactionsTemp);

const userService = new UserService();

// Started Syncing Franchise Info
exports.syncingFranchiseDetails = async function (franchiseId, dispenserId) {
  let returnData = {};
  try {
    if (global.showCommonLogs)
      console.log("Started syncing Franchisee data from servere");

    const apiResponse = await Axios.get(
      `${API_BASE_URL}${FETCH_FRANCHISEE_INFO_URI}?franchiseId=${franchiseId}&dispenserId=${dispenserId}`,
    );
    const resData = apiResponse.data;
    if (resData.data != undefined && resData.success) {
      if (global.showCommonLogs)
        console.log("Get Franchisee data from servere");

      const franchiseData = resData.data?.franchise;
      if (franchiseData) {
        const productsData = resData.data?.products;
        const dispensersData = resData.data?.dispensers;
        const assetsData = resData.data?.assets;

        const countriesData = resData.data?.countries;
        const statesData = resData.data?.states;
        const districtsData = resData.data?.districts;
        const deviceMakesData = resData.data?.deviceMakes;
        const productMastersData = resData.data?.productMasters;

        //------------------------- Delete old data to all tables code start here -------------------------
        const assetsDelete = await assetService.delete({});
        const countriesDelete = await countriesService.delete({});
        const deviceMakesDelete = await deviceMakesService.delete({});
        const dispensersDelete = await dispensersService.delete({});
        const districtsDelete = await districtsService.delete({});
        const logFileDelete = await logFileService.delete({});
        const productMastersDelete = await productMastersService.delete({});
        const productPricesDelete = await productPricesService.delete({});
        const statesDelete = await statesService.delete({});
        const transactionDelete = await transactionService.delete({});
        const transactionsTempDelete = await transactionsTempService.delete({});

        const franchiseDelete = await userService.delete({});

        if (global.showCommonLogs)
          console.log("Delete all old data in local database");

        //------------------------- Delete old data to all tables code end here  -------------------------

        //------------------------- Insert data in tables code start here -------------------------
        const companyParam = {
          _id: franchiseData.parentsDetails[0]._id,
          companyId: franchiseData.parentsDetails[0].parentId._id,
          companyName: franchiseData.parentsDetails[0].parentId.name,
          companyType: franchiseData.parentsDetails[0].parentId.companyType,
        };

        // Insert franchise data to local database code start here
        const franchiseParam = {
          _id: franchiseData._id,
          company: companyParam,
          name: franchiseData.name,
          shortName: franchiseData.shortName,
          contactPersonName: franchiseData.contactPersonName,
          email: franchiseData.email,
          emailVerify: franchiseData.emailVerify,
          phone: franchiseData.phone,
          phoneVerify: franchiseData.phoneVerify,
          password: franchiseData.password,
          refreshToken: "",
          sapcode: franchiseData.sapcode,
          latitude: franchiseData?.latitude || null,
          longitude: franchiseData?.longitude || null,
          alternateSapcode: franchiseData.alternateSapcode,
          logo: "",
          userType: franchiseData.userType,
          initialTransactionNo: franchiseData.initialTransactionNo,
          printerAddress: franchiseData.printerAddress,
          address: {
            _id: franchiseData.address._id,
            state: franchiseData.address.state,
            district: franchiseData.address.district,
            city: franchiseData.address.city,
            pincode: franchiseData.address.pincode,
            address: franchiseData.address.address,
          },
          alerts: {
            _id: franchiseData.alerts._id,
            sms: franchiseData.alerts.sms,
            email: franchiseData.alerts.email,
            notification: franchiseData.alerts.notification,
          },
          subscription: {
            _id: franchiseData.subscription._id,
            fromDate: franchiseData.subscription.fromDate,
            toDate: franchiseData.subscription.toDate,
            gracePeriod: franchiseData.subscription.gracePeriod,
          },
          status: franchiseData.status,
        };
        const franchiseInsert = await userService.create(franchiseParam);
        returnData["franchise"] = franchiseInsert;
        if (global.showCommonLogs)
          console.log("Insert francghise data to local database");

        // Insert franchise data to local database code end here

        // Insert franchise product data to local database code start here
        if (productsData) {
          const productPriceParam = {
            _id: productsData._id,
            company: companyParam,
            franchise: productsData.franchise,
            product: productsData.product,
            price: productsData.price,
            currency: productsData.currency,
            addUpdateType: productsData.addUpdateType,
            addDate: productsData.lowProductLevel || "",
            addDateTime: productsData.leakage || "",
            status: productsData.status,
          };
          const productPriceInsert =
            await productPricesService.create(productPriceParam);
          returnData["productPrice"] = productPriceInsert;
          if (global.showCommonLogs)
            console.log(
              "Insert francghise product price data to local database",
            );
        }
        // Insert franchise product data to local database code end here

        // Insert franchise dispenser data to local database code start here
        if (dispensersData) {
          const dispenserParam = {
            _id: dispensersData._id,
            company: companyParam,
            franchise: dispensersData.franchise,
            machineId: dispensersData.machineId,
            bowserNo: dispensersData.bowserNo,
            dispenderName: dispensersData.dispenserName,
            make: dispensersData.make,
            pumpNo: dispensersData.pumpNo,
            nozzleNo: dispensersData.nozzleNo,
            volumeThreshold: dispensersData.volumeThreshold,
            assetVerificationType: dispensersData.assetVerificationType,
            suspendCountTriger: 3,
            status: dispensersData.status,
          };
          const dispenserInsert =
            await dispensersService.create(dispenserParam);
          returnData["dispenser"] = dispenserInsert;
          if (global.showCommonLogs)
            console.log("Insert francghise dispenser data to local database");
        }
        // Insert franchise dispenser data to local database code end here

        // Insert assets master data to local database code start here
        if (assetsData && assetsData.length > 0) {
          returnData["assets"] = [];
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
              dailyLimit: assetsDataInfo?.dailyLimit || null,
              monthlyLimit: assetsDataInfo?.monthlyLimit || null,
              adhocLimit: assetsDataInfo?.adhocLimit || null,
              tagId: assetsDataInfo.tagId,
              status: assetsDataInfo.status,
            };
            const assetsInsert = await assetService.create(assetsParam);
            returnData["assets"].push(assetsInsert);
            if (global.showCommonLogs)
              console.log("Insert assets master data to local database");
          });
        }
        // Insert assets master data to local database code end here

        // Insert country data to local database code start here
        if (countriesData) {
          const countryParam = {
            _id: countriesData._id,
            countryId: countriesData.countryId,
            name: countriesData.name,
            iso2: countriesData.iso2,
            iso3: countriesData.iso3,
            numericCode: countriesData.numericCode,
            phoneCode: countriesData.phoneCode,
            capital: countriesData.capital,
            region: countriesData.region,
            latitude: countriesData.latitude,
            longitude: countriesData.longitude,
            status: 1,
          };
          const countryInsert = await countriesService.create(countryParam);
          returnData["country"] = countryInsert;
          if (global.showCommonLogs)
            console.log("Insert country data to local database");
        }
        // Insert country data to local database code end here

        // Insert state data to local database code start here
        if (statesData) {
          const stateParam = {
            _id: statesData._id,
            stateId: statesData.stateId,
            name: statesData.name,
            stateCode: statesData.stateCode,
            type: statesData.type,
            latitude: statesData.latitude,
            longitude: statesData.longitude,
            country: statesData.country,
            status: 1,
          };
          const stateInsert = await statesService.create(stateParam);
          returnData["state"] = stateInsert;
          if (global.showCommonLogs)
            console.log("Insert state data to local database");
        }
        // Insert state data to local database code end here

        // Insert districts data to local database code start here
        if (districtsData) {
          const districtsParam = {
            _id: districtsData._id,
            name: districtsData.name,
            latitude: "",
            longitude: "",
            pincode: districtsData.pincode,
            state: districtsData.state,
            country: districtsData.country,
            status: 1,
          };
          const districtsInsert = await districtsService.create(districtsParam);
          returnData["districts"] = districtsInsert;
          if (global.showCommonLogs)
            console.log("Insert district data to local database");
        }
        // Insert districts data to local database code end here

        // Insert device make data to local database code start here
        if (deviceMakesData && deviceMakesData.length > 0) {
          returnData["device"] = [];
          deviceMakesData.forEach(async (deviceMakesInfo, index) => {
            const deviceMakesParam = {
              _id: deviceMakesInfo._id,
              name: deviceMakesInfo.name,
              useFor: deviceMakesInfo.useFor,
              status: deviceMakesInfo.status,
            };
            const deviceMakesInsert =
              await deviceMakesService.create(deviceMakesParam);
            returnData["device"].push(deviceMakesInsert);
            if (global.showCommonLogs)
              console.log("Insert device make data to local database");
          });
        }
        // Insert device make data to local database code end here

        // Insert product master data to local database code start here
        if (productMastersData && productMastersData.length > 0) {
          returnData["productMaster"] = [];
          productMastersData.forEach(async (productMastersInfo, index) => {
            const productMastersParam = {
              _id: productMastersInfo._id,
              name: productMastersInfo.name,
              shortName: productMastersInfo.shortName,
              description: productMastersInfo.description,
              image: "",
              colorCode: productMastersInfo.colorCode,
              status: productMastersInfo.status,
            };
            const productMastersInsert =
              await productMastersService.create(productMastersParam);
            returnData["productMaster"].push(productMastersInsert);
            if (global.showCommonLogs)
              console.log("Insert product master data to local database");
          });
        }
        // Insert product master data to local database code end here

        //------------------------- Insert data in tables code end here -------------------------
      }
    }

    await delayProcess(1000);
    return returnData;
  } catch (error) {
    if (global.showCommonLogs) console.log(error);
    return returnData;
  }
};

async function delayProcess(time) {
  return new Promise((resolve) => setTimeout(resolve, time));
}

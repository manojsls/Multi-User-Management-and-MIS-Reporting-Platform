const path = require('path');
require('dotenv').config({path: __dirname+'/.env'});
process.env.TZ = 'Asia/Calcutta';

const { exec } = require('node:child_process');
const {dbConnection} = require('./src/utils/mongo');

// connect to mongo
dbConnection();

const {callPm2FlishTime} = require('./src/config/commonConstant');
const Logger = require('./src/utils/Logger');
const { getDataFromFirebase, setDataToFirebase, getContiniousData } = require('./src/utils/firebaseDatabase');
const commonFunctions = require('./src/utils/commonFunctions');
const commonDispenserFunctions = require('./src/utils/commonDispenserFunctions');

//------------------------------- global variable code start here -------------------------------
  global.franchiseId                = 0;
  global.companyId                  = 0;
  global.companyName                = 0;
  global.projectShortName           = "JPFMS";
  global.sapcode                    = 0;
  global.printerAddress             = 0;

  global.dispenserId                = 0;
  global.dispenserMachineId         = 0;
  global.dispenserBowserNo          = "";
  global.dispenserName              = "";
  global.dispenserMakeId            = 0;

  //Logs variable
  global.logsCommonInfo             = 0;
  global.logsDispenserInfo          = 0;
  global.logsDispenserRfidInfo      = 0;
  global.showCommonLogs             = 0;
  global.showDispenserLogs          = 0;
//------------------------------- global variable code end here -------------------------------


//------------------------------- some essential code start here -------------------------------
  exec("pm2 flush", async (error, stdout, stderr) => {
    if (global.showCommonLogs) console.log("Flush pm2 Log : ", stdout);
  });

  exec("sudo truncate -s 0 /var/log/mongodb/mongod.log", async (error, stdout, stderr) => {
    if (global.showCommonLogs) console.log("Truncate mongo log : ", stdout);
  });
  
  setInterval(pm2_flash_data, callPm2FlishTime); 
  async function pm2_flash_data() { 
    // * Flush log files
    exec("pm2 flush", async (error, stdout, stderr) => {
      if (global.showCommonLogs) console.log("Flush pm2 Log : ", stdout);
    });
  } 

//------------------------------- some essential code end here -------------------------------


//------------------------------- main code start here -------------------------------
  init_cron();
  main();
  async function main() 
  {
    await commonFunctions.delay(500);

    //Get Franchise Info from local database
    const franchiseResponseData               =   await commonFunctions.getFranchiseDetails();
    if(franchiseResponseData){
      global.franchiseId        = franchiseResponseData.franchiseData._id;
      global.companyId          = franchiseResponseData.franchiseData.company.companyId;
      global.companyName        = franchiseResponseData.franchiseData.company.companyName;
      global.projectShortName   = franchiseResponseData.franchiseData.shortName;
      global.sapcode            = franchiseResponseData.franchiseData.sapcode;
      global.alternateSapcode   = franchiseResponseData.franchiseData.alternateSapcode;
      global.printerAddress     = franchiseResponseData.franchiseData.printerAddress;

      global.dispenserId        = franchiseResponseData.dispenserData._id;
      global.dispenserMachineId = franchiseResponseData.dispenserData.machineId;
      global.dispenserBowserNo  = franchiseResponseData.dispenserData.bowserNo;
      global.dispenserName      = franchiseResponseData.dispenserData.dispenderName;
      global.dispenserMakeId    = franchiseResponseData.dispenserData.make;
    }

    if(global.companyId && global.franchiseId && global.dispenserId) {

      // Fetching status from Firebase start here
      getContiniousData(`${global.franchiseId}/log_status/logs_common_info`, getLogsCommonInfoStatus);
      getContiniousData(`${global.franchiseId}/log_status/logs_dispenser_info`, getLogsDispenserInfoStatus);
      getContiniousData(`${global.franchiseId}/log_status/logs_dispenser_rfid_info`, getLogsDispenserRfidInfoStatus);
      getContiniousData(`${global.franchiseId}/log_status/show_common_logs`, getShowCommonLogsStatus);
      getContiniousData(`${global.franchiseId}/log_status/show_dispenser_logs`, getShowDispenserLogsStatus);
      

      if (global.logsDispenserInfo) Logger.dispencerInfo("Dispenser", `Call synergy dispenser: ${global.dispenserMakeId}`);
      if (global.showDispenserLogs) console.log(`Call synergy dispenser: ${global.dispenserMakeId}`);
      require('./src/controllers/synergyDispenser');

    }
  }

  function getLogsCommonInfoStatus(data) {
    if (data === 1) {
      global.logsCommonInfo = true;
    } else {
      global.logsCommonInfo = false;
    }
  }

  function getLogsDispenserInfoStatus(data) {
    if (data === 1) {
      global.logsDispenserInfo = true;
    } else {
      global.logsDispenserInfo = false;
    }
  }

  function getLogsDispenserRfidInfoStatus(data) {
    if (data === 1) {
      global.logsDispenserRfidInfo = true;
    } else {
      global.logsDispenserRfidInfo = false;
    }
  }

  function getShowCommonLogsStatus(data) {
    if (data === 1) {
      global.showCommonLogs = true;
    } else {
      global.showCommonLogs = false;
    }
  }

  function getShowDispenserLogsStatus(data) {
    if (data === 1) {
      global.showDispenserLogs = true;
    } else {
      global.showDispenserLogs = false;
    }
  }

  async function init_cron() {
    if (global.showCommonLogs) console.log('Init Cron Jobs...');
    require('./src/crons');
  }
//------------------------------- main code end here -------------------------------

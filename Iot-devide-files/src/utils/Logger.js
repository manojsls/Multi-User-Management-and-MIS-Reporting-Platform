const fs = require('fs');
const path = require('path');

const commonFunctions = require('../utils/commonFunctions');

const Logger = {}
let loggerDate = new Date();

let logFilePostFix = generateLogPrefix(loggerDate);

let commonLogFileName = path.join(__dirname, '../logs', `Log-Common-${logFilePostFix}`);
let dispenserLogFileName = path.join(__dirname, '../logs', `Log-Dispencer-${logFilePostFix}`);

let commonStream = fs.createWriteStream(commonLogFileName, { flags: 'a+' });
let dispencerStream = fs.createWriteStream(dispenserLogFileName, { flags: 'a+' });

let currFranchiseData               = {};
getFranchiseIdFromLocalDB();
async function getFranchiseIdFromLocalDB() {
  const currFranchiseResponseData   =   await commonFunctions.getFranchiseDetails();
  if(currFranchiseResponseData){
    currFranchiseData.franchiseId     = currFranchiseResponseData.franchiseData._id;
    currFranchiseData.companyId       = currFranchiseResponseData.franchiseData.company.companyId;
    currFranchiseData.companyName     = currFranchiseResponseData.franchiseData.company.companyName;
    currFranchiseData.companyType     = currFranchiseResponseData.franchiseData.company.companyType;
  }
  if(currFranchiseData){
    commonFunctions.insertLogFiles(currFranchiseData,commonLogFileName,dispenserLogFileName);
  }
}

async function checkAndInitLogger() {
  const todayDate = new Date();
  if (loggerDate != todayDate) {
    logFilePostFix = generateLogPrefix(todayDate);

    commonLogFileName = path.join(__dirname, '../logs', `Log-Common-${logFilePostFix}`);
    dispenserLogFileName = path.join(__dirname, '../logs', `Log-Dispencer-${logFilePostFix}`);

    commonStream = fs.createWriteStream(commonLogFileName, { flags: 'a+' });
    dispencerStream = fs.createWriteStream(dispenserLogFileName, { flags: 'a+' });
    
    const currFranchiseResponseData   =   await commonFunctions.getFranchiseDetails();
    if(currFranchiseResponseData){
      currFranchiseData.franchiseId     = currFranchiseResponseData.franchiseData._id;
      currFranchiseData.companyId       = currFranchiseResponseData.franchiseData.company.companyId;
      currFranchiseData.companyName     = currFranchiseResponseData.franchiseData.company.companyName;
      currFranchiseData.companyType     = currFranchiseResponseData.franchiseData.company.companyType;
    }
    if(currFranchiseData){
      commonFunctions.insertLogFiles(currFranchiseData,commonLogFileName,dispenserLogFileName);
    }

    loggerDate = todayDate;
  }
}

function generateLogPrefix(todayDate) {
  return `${todayDate.getFullYear()}-${todayDate.getMonth() + 1}-${todayDate.getDate()}.txt`;
}

// For Common Log Start Here
Logger.commonInfo = (from, msg) => {
  checkAndInitLogger();
  const message = `${new Date().toString()} : [info] [${from}] ${msg} \n`;
  commonStream.write(message);
}

Logger.commonDebug = (from, msg) => {
  checkAndInitLogger();
  const message = `${new Date().toString()} : [debug] [${from}] ${msg} \n`;
  commonStream.write(message);
}

Logger.commonError = (from, msg) => {
  checkAndInitLogger();
  const message = `${new Date().toString()} : [error] [${from}] ${msg} \n`;
  commonStream.write(message);
}
// For Common Log End Here


// For Dispenser Log Start Here
Logger.dispencerInfo = (from, msg) => {
  checkAndInitLogger();
  const message = `${new Date().toString()} : [info] [${from}] ${msg} \n`;
  dispencerStream.write(message);
}

Logger.dispencerDebug = (from, msg) => {
  checkAndInitLogger();
  const message = `${new Date().toString()} : [debug] [${from}] ${msg} \n`;
  dispencerStream.write(message);
}

Logger.dispencerError = (from, msg) => {
  checkAndInitLogger();
  const message = `${new Date().toString()} : [error] [${from}] ${msg} \n`;
  dispencerStream.write(message);
}
// For Dispenser Log End Here

module.exports = Logger;
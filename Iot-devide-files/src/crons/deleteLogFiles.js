const fs = require('fs');
const path = require('path');
const CronJob = require('cron').CronJob;
const { crons } = require('../config/commonConstant');
const Logger = require('../utils/Logger');

const BaseService = require("../services/BaseService");
const LogFile = require("../models/logFiles.model");

const logFilesService = new BaseService(LogFile);

const messagePart   = "UploadLogFileCron";

async function init() {
  try {
    const todayFullDate = new Date();	
    todayFullDate.setDate(todayFullDate.getDate() - crons.deleteOldLogFiles);
    const lastDateTime = `${todayFullDate.getFullYear()}-${(todayFullDate.getMonth()+1).toString().padStart(2,"0")}-${(todayFullDate.getDate()).toString().padStart(2,"0")}`;
    const logFilesToDelete = await logFilesService.find(
      { 
        franchise: global.franchiseId,
        dataPosted: 1, 
        createdAt: {
          $lt: new Date(new Date(lastDateTime).setHours(23, 59, 59, 999)),
        }
      },
      {},
      {skip:0, limit: 50}
    );
        
    if (logFilesToDelete && logFilesToDelete.length > 0) {
      logFilesToDelete.forEach(async (logFile) => {

        const filePath = path.resolve(logFile.file_name);
        if (fs.existsSync(filePath)) {
          fs.unlinkSync(filePath);

          if (global.logsCommonInfo) Logger.commonInfo(messagePart, `Removed Log File: ${filePath}`);
          if (global.showCommonLogs) console.log(`Removed Log File: ${filePath}`);
        } else {
          if (global.logsCommonInfo) Logger.commonError(messagePart, `File does not exist: ${filePath}`);
          if (global.showCommonLogs) console.log('File does not exist:', filePath);
        }

        await logFilesService.findByIdAndDelete(logFile._id);
        if (global.logsCommonInfo) Logger.commonInfo(messagePart, 'Log File data removed from local DB');
        if (global.showCommonLogs) console.log(messagePart, 'Log File data removed from local DB');
      });
    } else {
      if (global.logsCommonInfo) Logger.commonInfo(messagePart, 'No Log File found to delete.');
      if (global.showCommonLogs) console.log(messagePart, 'No Log Files Found to delete');
    }
  } catch (error) {
    if (global.logsCommonInfo) Logger.commonInfo(messagePart, `cron Error: ${error.message}`);
    if (global.showCommonLogs) console.log(` cron Error: ${error.message}`);
    return;
  }
}

let croneTime     =   "";
let croneStatus   =   false; 
if(process.env.NODE_ENV == 'development'){
  croneTime       =   '*/1 * * * *';
  croneStatus     =   true; 
} else if(process.env.NODE_ENV == 'staging'){
  croneTime       =   '*/5 * * * *';
  croneStatus     =   false; 
} else if(process.env.NODE_ENV == 'production'){
  croneTime       =   process.env.CRON_LOG_FILES_DELETE;
  croneStatus     =   true;
}

if(croneStatus){
  const job = new CronJob(croneTime, init, null, true, crons.cronTimezone);
}
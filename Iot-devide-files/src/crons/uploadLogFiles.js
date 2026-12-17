const fs = require('fs');
const path = require('path');
const FormData = require('form-data');
const CronJob = require('cron').CronJob;
const { crons, API_BASE_URL, UPLOAD_LOG_FILE_URI } = require('../config/commonConstant');
const Axios = require('../utils/axiosService');
const Logger = require('../utils/Logger');

const BaseService = require("../services/BaseService");
const LogFile = require("../models/logFiles.model");

const logFilesService = new BaseService(LogFile);

const messagePart   = "UploadLogFileCron";

async function init() {
  try {
    const filesToUpload = await logFilesService.find(
      { franchise: global.franchiseId, dataPosted: 0 },
      { },
      {skip:0, limit: 5}
    );

    if (filesToUpload && filesToUpload.length > 0) {
      if(await Axios.checkInternetAvailability()){
        filesToUpload.forEach(async (logFile) => {
          let companyId = "";
          if (logFile['company'] && logFile['company']['companyId']) {
            companyId = logFile['company']['companyId'];
          }
          
          const form = new FormData();
          form.append('company', companyId.toString());
          form.append('franchise', logFile.franchise.toString());
          form.append('file_name', logFile.file_name);

          const filePath = path.resolve(logFile.file_name); // Ensure absolute path
          if (fs.existsSync(filePath)) {
              const fileStream = fs.createReadStream(filePath);
              form.append('logFile', fileStream, logFile.file_name);
          } else {
            if (global.logsCommonInfo) Logger.commonError(messagePart, `'File does not exist: ${filePath}`);
            if (global.showCommonLogs) console.error('File does not exist:', filePath);
          }

          form.append('status', logFile.status);
          form.append('createdAt', logFile.createdAt.toString());
          form.append('updatedAt', logFile.updatedAt.toString());
  
          // Saving Receive Fuel data on Server
          const axiosResponse = await Axios.post(
              `${API_BASE_URL}${UPLOAD_LOG_FILE_URI}?franchiseId=${global.franchiseId}`, 
              form, 
              {
              ...form.getHeaders()
            }
          );
  
          if (axiosResponse && axiosResponse?.data) {
  
            const responseData = axiosResponse.data;
            if(responseData?.data && responseData.success && responseData.statusCode == 201){
  
              if (global.logsCommonInfo) Logger.commonInfo(messagePart, `Log File data saved on server.`);
              if (global.showCommonLogs) console.log(messagePart, `Log File data saved on server.`);
  
              // Update uploaded Receive Fuel data in local db.
              const updatedId      =  responseData.data?.updatedId;
              if(updatedId){
                // UpdatingLog File sync details in local db
                const updateResponse = await logFilesService.findByIdAndUpdate(logFile._id, { dataPosted: 1 });
                if (updateResponse) {
                  if (global.logsCommonInfo) Logger.commonInfo(messagePart, `Updated Log File data in Local Db. ${updatedId}`);
                  if (global.showCommonLogs) console.log(messagePart, `Updated Log File data in Local Db. ${updatedId}`);
                }
              }
            } else {
              if (global.logsCommonInfo) Logger.commonError(messagePart, `Failed to save Log File data on server.`);
              if (global.showCommonLogs) console.log(messagePart, `Failed to save Log File data on server.`);
            }
          } else {
            if (global.logsCommonInfo) Logger.commonError(messagePart, `Failed to save Log File data on server.`);
            if (global.showCommonLogs) console.log(messagePart, `Failed to save Log File data on server.`);
          }
        });
      } else {
        if (global.logsCommonInfo) Logger.commonError(messagePart, `Internet is not available for send bulk data to server.`);
        if (global.showCommonLogs) console.log(messagePart, `Internet is not available for send bulk data to server.`);
      }
    } else {
      if (global.logsCommonInfo) Logger.commonInfo(messagePart, 'No Log File found to upload to the server.');
      if (global.showCommonLogs) console.log(messagePart, 'No Log Files Found to Upload');
    }

  } catch (error) {
    
    if (global.logsCommonInfo) Logger.commonInfo(messagePart, `Bulk transaction cron Error: ${error.message}`);
    if (global.showCommonLogs) console.log(`Bulk transaction cron Error: ${error.message}`);
    return;
  }
}

let croneTime = "";
let croneStatus = false;
if (process.env.NODE_ENV == 'development') {
  croneTime = '*/1 * * * *';
  croneStatus = true;
} else if (process.env.NODE_ENV == 'staging') {
  croneTime = '*/5 * * * *';
  croneStatus = false;
} else if (process.env.NODE_ENV == 'production') {
  croneTime = process.env.CRON_LOG_FILES_UPLOAD;
  croneStatus = true;
}

if (croneStatus) {
  const job = new CronJob(croneTime, init, null, true, crons.cronTimezone);
}
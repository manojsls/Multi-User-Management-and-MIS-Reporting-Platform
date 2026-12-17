const CronJob = require('cron').CronJob;
const { crons, PRESET_TYPE, API_BASE_URL, POST_BULK_TRANSACTIONS_URI } = require('../config/commonConstant');
const Axios = require('../utils/axiosService');
const Logger = require('../utils/Logger');

const BaseService = require("../services/BaseService");
const Transactions = require("../models/transactions.model");

const transactionsService = new BaseService(Transactions);

async function init() {
  try {
    const transactionsToUpload = await transactionsService.find(
      { franchise: global.franchiseId, dataPosted: 0 },
      { },
      {sort: "-fuelingStopTime", skip:0, limit: 50}
    );

    if (transactionsToUpload && transactionsToUpload.length > 0) {

      if(await Axios.checkInternetAvailability()){

        // Saving Transaction data on Server
        const axiosResponse = await Axios.post(`${API_BASE_URL}${POST_BULK_TRANSACTIONS_URI}?franchiseId=${global.franchiseId}`, {
          transactions: transactionsToUpload,
          presetType: PRESET_TYPE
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
  croneTime = process.env.CRON_TRANSACTION_UPLOAD;
  croneStatus = true;
}

if (croneStatus) {
  const job = new CronJob(croneTime, init, null, true, crons.cronTimezone);
}
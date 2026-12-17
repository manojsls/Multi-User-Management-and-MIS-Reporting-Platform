const CronJob = require('cron').CronJob;
const { crons } = require('../config/commonConstant');
const Logger = require('../utils/Logger');

const BaseService = require("../services/BaseService");
const TransactionsTempTrack = require("../models/transactionsTempTrack.model");

const TransactionsTempTrackService = new BaseService(TransactionsTempTrack);

async function init() {
  try {
    const todayFullDate           =  await new Date();
    todayFullDate.setDate(todayFullDate.getDate() - crons.deleteOldTransactionsTempTrack);
    const lastDateTime            =  `${todayFullDate.getFullYear()}-${(todayFullDate.getMonth()+1).toString().padStart(2,"0")}-${(todayFullDate.getDate()).toString().padStart(2,"0")}`;

    const transactionsToDelete = await TransactionsTempTrackService.find(
      { franchise: global.franchiseId, 
        createdAt: {
          $lt: new Date(new Date(lastDateTime).setHours(23, 59, 59, 999)),
        }
      },
      {_id:1},
      {skip:0, limit: 50}
    );

    if (transactionsToDelete && transactionsToDelete.length > 0) {

      transactionsToDelete.forEach(async (trancTempTrackInfo) => {
        const deleteResponse = await TransactionsTempTrackService.findByIdAndDelete(trancTempTrackInfo._id);
        if(deleteResponse){
          if (global.logsDispenserInfo) Logger.dispencerInfo("Dispenser", `Delete transaction temp track from table ${trancTempTrackInfo._id}`);
          if (global.showDispenserLogs) console.log(`Delete transaction temp track from table ${trancTempTrackInfo._id}`);
        }
      });
      
    } else {

      if (global.logsDispenserInfo) Logger.dispencerInfo("Dispenser", `No transaction temp track found to delete.`);
      if (global.showDispenserLogs) console.log(`No transaction temp track found to delete.`);

    }
  } catch (error) {

    if (global.logsDispenserInfo) Logger.dispencerError("Dispenser", `Delete transaction temp track cron Error: ${error.message}`);
    if (global.showDispenserLogs) console.log(`Delete transaction temp track cron Error: ${error.message}`);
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
  croneTime = process.env.CRON_TRANSACTION_TEMP_TRACK_DELETE;
  croneStatus = true;
}

if (croneStatus) {
  const job = new CronJob(croneTime, init, null, true, crons.cronTimezone);
}
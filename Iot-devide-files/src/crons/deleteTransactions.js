const CronJob = require('cron').CronJob;
const { crons } = require('../config/commonConstant');
const Logger = require('../utils/Logger');

const BaseService = require("../services/BaseService");
const Transactions = require("../models/transactions.model");

const transactionsService = new BaseService(Transactions);

async function init() {
  try {
    const todayFullDate           =  await new Date();
    todayFullDate.setDate(todayFullDate.getDate() - crons.deleteOldTransactions);
    const lastDateTime            =  `${todayFullDate.getFullYear()}-${(todayFullDate.getMonth()+1).toString().padStart(2,"0")}-${(todayFullDate.getDate()).toString().padStart(2,"0")}`;

    const transactionsToUpload = await transactionsService.find(
      { franchise: global.franchiseId, 
        dataPosted: 1,
        fuelingStopTime: {
          $lt: new Date(new Date(lastDateTime).setHours(23, 59, 59, 999)),
        }
      },
      {_id:1},
      {skip:0, limit: 50}
    );

    if (transactionsToUpload && transactionsToUpload.length > 0) {

      transactionsToUpload.forEach(async (trancInfo) => {
        const deleteResponse = await transactionsService.findByIdAndDelete(trancInfo._id);
        if(deleteResponse){
          if (global.logsDispenserInfo) Logger.dispencerInfo("Dispenser", `Delete transaction from table ${trancInfo._id}`);
          if (global.showDispenserLogs) console.log(`Delete transaction from table ${trancInfo._id}`);
        }
      });
      
    } else {

      if (global.logsDispenserInfo) Logger.dispencerInfo("Dispenser", `No Transaction found to delete.`);
      if (global.showDispenserLogs) console.log(`No Transaction found to delete.`);

    }
  } catch (error) {

    if (global.logsDispenserInfo) Logger.dispencerError("Dispenser", `Delete transaction cron Error: ${error.message}`);
    if (global.showDispenserLogs) console.log(`Delete transaction cron Error: ${error.message}`);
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
  croneTime = process.env.CRON_TRANSACTION_DELETE;
  croneStatus = true;
}

if (croneStatus) {
  const job = new CronJob(croneTime, init, null, true, crons.cronTimezone);
}
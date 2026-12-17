const path = require('path');
require('dotenv').config({path: __dirname+'/.env'});
process.env.TZ = 'Asia/Calcutta';
const express = require('express');

const { exec } = require('node:child_process');
const {dbConnection} = require('./src/utils/mongo');
//const Logger = require('./src/utils/Logger');
const { getDataFromFirebase, setDataToFirebase, getContiniousData } = require('./src/utils/firebaseDatabase');
const commonController = require('./src/controllers/commonController');

// connect to mongo
dbConnection();


//------------------------------- global value code start here -------------------------------
//Logs variable
global.logsCommonInfo     = 1;
global.showCommonLogs     = 1;
//------------------------------- global value code end here -------------------------------

//------------------------------- Syncing Franchise Details code start here -------------------------------
const app = express();
app.use(express.json());

app.get('/syncingFranchiseDetailsFromServer', async (req, res) => {
  try {
    const franchiseId = req.query.franchiseId;
    const dispenserId = req.query.dispenserId;
    if(!franchiseId || !dispenserId){
      res.status(400).json({success: false, message: 'Please provide franchise id and dispenser id'});
    }
    if (global.showCommonLogs) console.log("Call syncingFranchiseDetailsFromServer API");
    let responseData  = [];
    const syncResponseData               =   await commonController.syncingFranchiseDetails(franchiseId,dispenserId);
    if(syncResponseData){
      res.status(200).json({success: true, message: 'Syncing Franchise Details Successfully', data: syncResponseData});
    } else {
      res.status(400).json({success: false, message: 'some error in Syncing Franchise Details.Please try again'});
    }
  } catch(error) { 
    res.status(400).json({success: false, message: error});
  }
});

app.get('/ping', async(req, res) => {
  res.end('Server is running..');
})

app.listen(process.env.SYNCING_DATA_PORT, () => {
  console.log(`Server Syncing started on port: ${process.env.SYNCING_DATA_PORT}`);
}); 
//------------------------------- Syncing Franchise Details code end here -------------------------------
const { SerialPort } = require("serialport"); //SerialPort
const {
  InterByteTimeoutParser,
} = require("@serialport/parser-inter-byte-timeout");
const {
  getDataFromFirebase,
  setDataToFirebase,
  getContiniousData,
} = require("../utils/firebaseDatabase");
const Logger = require("../utils/Logger");
const { exec } = require("node:child_process");

const { PRESET_TYPE, fuelingStatus } = require("../config/commonConstant");
const { synergyCommand } = require("../config/synergyConstant");
const commonFunctions = require("../utils/commonFunctions");
const commonDispenserFunctions = require("../utils/commonDispenserFunctions");
const synergyFunctions = require("../utils/synergyFunctions");

const Printer = require("../utils/printer");

//------------------------------- global variable code start here -------------------------------
global.currPriceStatus = false;
global.currPriceChange = false;
global.assetAddedInLocalDb = true;

global.rfidStatus = "";
global.rfidReadPosition = 0;
global.RFIDPollArray = [];
global.curr_pump_status = "";
global.curr_pump_count = 0;

global.currentTagId = "";
global.suspendCount = 0;
global.suspendCountTriger = 3;

const currentDateTimeFLID = new Date();
global.localIdPrefix =
  currentDateTimeFLID.getFullYear() +
  (currentDateTimeFLID.getMonth() + 1).toString().padStart(2, "0") +
  currentDateTimeFLID.getDate().toString().padStart(2, "0");

global.printLayoutCount = 0;
global.currTanscAddInDb = "No";

// when machine continue in log time payable or stop state then run clear sale command
global.runClearsaleFromFirebase = 0;

global.temptableCountTrigger = 0;

//------------------------------- global variable code end here -------------------------------

//------------------------------- relay comport open code start here -------------------------------
global.relayComPort = "/dev/ttyS9"; // com port for ubuntu system
global.relayPort = new SerialPort({
  path: global.relayComPort,
  baudRate: 9600,
});

global.relayPort.on("open", () => {
  if (global.logsDispenserInfo)
    Logger.dispencerInfo("Relay", `Relay Comport open: ${global.relayComPort}`);
  if (global.showDispenserLogs)
    console.log(`Relay Comport open: ${global.relayComPort}`);
});

global.relayPort.on("error", (err) => {
  if (global.logsDispenserInfo)
    Logger.dispencerError("Relay", `Relay Comport Error: ${err.message}`);
  if (global.showDispenserLogs)
    console.log(`Relay Comport Error: ${err.message}`);
});

relay_test_data();
async function relay_test_data() {
  global.relayPort.write("#*SP21", async () => {
    if (global.logsDispenserInfo)
      Logger.dispencerError("Relay", `Sp21 command sent`);
    if (global.showDispenserLogs) console.log(`Sp21 command sent`);
  });
}

//const relayParser = global.relayPort.pipe(new InterByteTimeoutParser({ interval: 60, maxBufferSize: 65536}));
global.relayPort.setMaxListeners(20000000); // Increase listener limit for this instance
global.relayPort.removeAllListeners("data"); // Clears previous listeners
global.relayPort.on("data", async (data) => {
  //relayParser.on('data', async (data) => {

  const relayResponse = await data.toString("hex");
  if (relayResponse.slice(2, 4) == "a5") {
    global.RFIDPollArray = await relayResponse.match(/.{1,2}/g); // break string every 2 position
    global.rfidReadPosition = 6;
    if (global.RFIDPollArray[6] == 40) {
      global.currentTagId = relayResponse.slice(14, 30).toUpperCase();
      global.rfidStatus =
        "read success with response 40 -- " +
        global.currentTagId +
        " - " +
        relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log("RFIDPollarray===================>", global.RFIDPollArray);
      if (global.showDispenserLogs)
        console.log(
          "global.tag_id======================>19",
          global.currentTagId,
        );
    } else if (global.RFIDPollArray[6] == 50) {
      global.rfidStatus = "read failed with response 50 -- " + relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log(
          "RFIDPollarray read failed 50 ======================>",
          global.RFIDPollArray,
        );
    } else if (global.RFIDPollArray[6] == 70) {
      global.rfidStatus = "read failed with response 70 -- " + relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log(
          "RFIDPollarray read failed 70 ======================>",
          global.RFIDPollArray,
        );
    }
  } else if (relayResponse.slice(2, 6) == "0f52") {
    global.RFIDPollArray = await relayResponse.match(/.{1,2}/g); // break string every 2 position
    global.rfidReadPosition = 4;
    if (global.RFIDPollArray[4] == 40) {
      global.currentTagId = relayResponse.slice(10, 26).toUpperCase();
      global.rfidStatus =
        "read success with response 40 -- " +
        global.currentTagId +
        " - " +
        relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log("RFIDPollarray===================>", global.RFIDPollArray);
      if (global.showDispenserLogs)
        console.log(
          "global.tag_id======================>19",
          global.currentTagId,
        );
    } else if (global.RFIDPollArray[4] == 50) {
      global.rfidStatus = "read failed with response 50 -- " + relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log(
          "RFIDPollarray read failed 50 ======================>",
          global.RFIDPollArray,
        );
    } else if (global.RFIDPollArray[4] == 70) {
      global.rfidStatus = "read failed with response 70 -- " + relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log(
          "RFIDPollarray read failed 70 ======================>",
          global.RFIDPollArray,
        );
    }
  } else if (relayResponse.slice(2, 6) == "0252") {
    global.RFIDPollArray = await relayResponse.match(/.{1,2}/g); // break string every 2 position
    global.rfidReadPosition = 4;
    if (global.RFIDPollArray[4] == 40) {
      global.currentTagId = relayResponse.slice(10, 26).toUpperCase();
      global.rfidStatus =
        "read success with response 40 -- " +
        global.currentTagId +
        " - " +
        relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log("RFIDPollarray===================>", global.RFIDPollArray);
      if (global.showDispenserLogs)
        console.log(
          "global.tag_id======================>19",
          global.currentTagId,
        );
    } else if (global.RFIDPollArray[4] == 50) {
      global.rfidStatus = "read failed with response 50 -- " + relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log(
          "RFIDPollarray read failed 50 ======================>",
          global.RFIDPollArray,
        );
    } else if (global.RFIDPollArray[4] == 70) {
      global.rfidStatus = "read failed with response 70 -- " + relayResponse;
      if (global.logsDispenserRfidInfo)
        Logger.dispencerError("Relay", `RFIDPollarray ${global.RFIDPollArray}`);
      if (global.showDispenserLogs)
        console.log(
          "RFIDPollarray read failed 70 ======================>",
          global.RFIDPollArray,
        );
    }
  }

  global.relayPort.on("closed", function () {
    if (global.showDispenserLogs)
      console.log(`Relay Comport closed:  ${global.relayComPort}`);
  });
});
//------------------------------- relay comport open code end here -------------------------------

//------------------------------- comport open code start here -------------------------------
var com_port = "/dev/ttyS7"; // com port for ubuntu system
let synergyDispenser = new SerialPort({
  path: com_port,
  parity: "even",
  baudRate: 9600,
});

synergyDispenser.on("open", () => {
  if (global.logsDispenserInfo)
    Logger.dispencerInfo("Synergy Dispenser", `Comport open: ${com_port}`);
  if (global.showDispenserLogs)
    console.log(`Synergy Dispenser Comport open: ${com_port}`);
});

synergyDispenser.on("error", (err) => {
  if (global.logsDispenserInfo)
    Logger.dispencerInfo("Synergy Dispenser", `Comport Error: ${err.message}`);
  if (global.showDispenserLogs)
    console.log(`Synergy Dispenser Comport Error: ${err.message}`);
});
//------------------------------- comport open code end here -------------------------------

main();
async function main() {
  await commonFunctions.delay(500);

  //------------------------------- local value code start here -------------------------------
  let localDispenserData = {};
  //------------------------------- local value code end here -------------------------------

  const dispenserResponseData =
    await commonDispenserFunctions.getDispenserPumpNozzleDetails(
      global.franchiseId,
      global.dispenserId,
      PRESET_TYPE,
    );
  if (dispenserResponseData) {
    localDispenserData = dispenserResponseData;
    global.suspendCountTriger = dispenserResponseData.suspendCountTriger;
  }

  if (
    global.franchiseId &&
    global.dispenserId &&
    localDispenserData.nozzleNo &&
    localDispenserData.pumoNo
  ) {
    // Fetching current price status from Firebase
    getContiniousData(
      `${global.franchiseId}/log_status/price_status`,
      getCurrentPriceStatus,
    );

    // Fetching current clear sale status from Firebase
    getContiniousData(
      `${global.franchiseId}/clear_sale_command`,
      getCurrentClearSaleStatus,
    );

    // Fetching current asset add/edit status from Firebase
    //getContiniousData(`${global.franchiseId}/log_status/asset_updated`, getAddEditAssetStatus);
    getContiniousData(
      `${global.franchiseId}/live_fueling/${global.dispenserId}/asset_updated`,
      getAddEditAssetStatus,
    );

    // Fetching current suspend Count status from Firebase
    getContiniousData(
      `${global.franchiseId}/log_status/suspend_count_triger`,
      getSuspendCountStatus,
    );

    // Fetching reprint request from firebase
    getContiniousData(
      `${global.franchiseId}/live_fueling/${global.dispenserId}/reprint_data/status`,
      getReprintTransactionStatus,
    );

    // Upload not posted transaction to server
    const remaningTranUploadRespinse =
      await commonDispenserFunctions.uploadNotPostedTransactionToServer(
        global.franchiseId,
        PRESET_TYPE,
      );

    // Upload not posted last date transaction to server
    const remaningLastDateTranUploadRespinse =
      await commonDispenserFunctions.uploadNotPostedLastDateTransactionToServer(
        global.franchiseId,
        PRESET_TYPE,
      );

    // update price from firebase to local db
    setInterval(get_product_price_from_firebase, 5000);
    async function get_product_price_from_firebase() {
      if (global.currPriceStatus) {
        const updatePriceResponseData =
          await commonDispenserFunctions.getProductPriceFromFirebaseAndUpdateToLocalDb(
            global.franchiseId,
            global.dispenserId,
            localDispenserData,
          );
        if (updatePriceResponseData && updatePriceResponseData.status == true) {
          if (
            updatePriceResponseData.unitPrice &&
            updatePriceResponseData.currency
          ) {
            localDispenserData.unitPrice = updatePriceResponseData.unitPrice;
            localDispenserData.currency = updatePriceResponseData.currency;

            global.currPriceStatus = false;
            global.currPriceChange = true;
          }
        }
      }
    }

    //------------------------------- set some variable in default mode code start here -----------------------------
    setSomeVariableInDefaultMode(localDispenserData);
    //------------------------------- set some variable in default mode code end here -------------------------------

    setInterval(send_poll_command, 800); // get status poll command send
    async function send_poll_command() {
      const chinese_get_status_poll =
        await synergyFunctions.getChineseStatusPollCommand();
      const CGetStatusPollRawHex = Buffer.from(chinese_get_status_poll, "hex");
      synergyDispenser.write(CGetStatusPollRawHex, async () => {
        if (global.logsDispenserInfo)
          Logger.dispencerInfo(
            "Synergy Dispenser",
            `STATUS POLL command sent: ${chinese_get_status_poll}`,
          );
        if (global.showDispenserLogs)
          console.log(`STATUS POLL command sent: ${chinese_get_status_poll}`);
      });
      console.log(`STATUS POLL command sent: ${chinese_get_status_poll}`);
      updateDispencerStatus(fuelingStatus.IDLE_STATUS);
    }

    const synergyParser = synergyDispenser.pipe(
      new InterByteTimeoutParser({ interval: 60, maxBufferSize: 65536 }),
    ); //65536   // 64 KB   //262144, // 256 KB
    synergyParser.on("data", async (data) => {
      var str = data.toString("hex"); // get hex buffer data to string
      responsePollArray = await str.match(/.{1,2}/g); // break string every 2 position
      if (global.logsDispenserInfo)
        Logger.dispencerInfo(
          "Synergy Dispenser",
          `Data Received: ${responsePollArray}`,
        );
      if (global.showDispenserLogs)
        console.log(`Synergy Dispenser Data Received:`, responsePollArray);

      //console.log(responsePollArray);
      //console.log(global.rfidStatus);

      if (responsePollArray[15] == "00" && responsePollArray[3] == "ba") {
        //  ################  IDLE STATE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: Idle`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: Idle`);

        updateDispencerStatus(
          fuelingStatus.IDLE_STATUS,
          localDispenserData,
          responsePollArray,
        );

        // Set current Price
        if (global.currPriceChange && localDispenserData.priceSet == "No") {
          // set price command
          const chinese_set_price =
            await synergyFunctions.getChinesePriceChangeCommand(
              localDispenserData.unitPrice,
            );
          const CSetPriceRawHex = Buffer.from(chinese_set_price, "hex");
          synergyDispenser.write(CSetPriceRawHex, async function () {
            if (global.logsDispenserInfo)
              Logger.dispencerInfo(
                "Synergy Dispenser",
                `Price set command sent:    ${chinese_set_price}`,
              );
            if (global.showDispenserLogs)
              console.log(
                `Synergy Dispenser Price set command sent:    ${chinese_set_price}`,
              );

            // Update price status to firebase
            setDataToFirebase(`${global.franchiseId}/log_status`, {
              price_status: 0,
            });
            //global.currPriceChange   = false;

            global.curr_pump_status =
              global.curr_pump_status +
              ` ---send Price set command: ${chinese_set_price} - ${await new Date().getTime()}`;
          });
        }

        // Reprint transaction details
        await commonDispenserFunctions.reprintTransactionFromLocalReprintTable(
          global.franchiseId,
          global.dispenserId,
          localDispenserData.productName,
          PRESET_TYPE,
        );

        //  ################  IDLE STATE End Here   ########################
      } else if (
        responsePollArray[15] == "02" &&
        responsePollArray[3] == "ba"
      ) {
        //  ################  CALL STATE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: Call`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: Call`);

        updateDispencerStatus(
          fuelingStatus.CALL_STATUS,
          localDispenserData,
          responsePollArray,
        );

        if (
          (RFIDPollArray != null || RFIDPollArray != undefined) &&
          RFIDPollArray[global.rfidReadPosition] == "40" &&
          global.assetAddedInLocalDb == true
        ) {
          if (global.curr_pump_count == 0) {
            global.curr_pump_status = "";
            global.curr_pump_count = 1;
          }

          //If PRESET_TYPE order then get order from server otherwise check tag id in local db and set asset details in variable
          if (PRESET_TYPE == "Order") {
            if (localDispenserData.getAssetOrder == "No") {
              if (localDispenserData.getInitialTotalizer == "No") {
                // get totalizer command
                const CGetTotalizerRawHex = Buffer.from(
                  synergyCommand.chinese_totalizer,
                  "hex",
                );
                synergyDispenser.write(CGetTotalizerRawHex, async function () {
                  if (global.logsDispenserInfo)
                    Logger.dispencerInfo(
                      "Synergy Dispenser",
                      `get totalizer command sent: ${synergyCommand.chinese_totalizer}`,
                    );
                  if (global.showDispenserLogs)
                    console.log(
                      `Synergy Dispenser get totalizer command sent: ${synergyCommand.chinese_totalizer}`,
                    );

                  global.curr_pump_status =
                    global.curr_pump_status +
                    ` ---send get totalizer command: ${synergyCommand.chinese_totalizer} - ${await new Date().getTime()}`;
                });
              }

              if (global.logsDispenserInfo)
                Logger.dispencerInfo(
                  "Synergy Dispenser",
                  `Current TagId: ${global.currentTagId}`,
                );
              if (global.showDispenserLogs)
                console.log(
                  `Synergy Dispenser Current TagId: ${global.currentTagId}`,
                );

              localDispenserData.getAssetOrderStartTime =
                await new Date().getTime();

              global.curr_pump_status =
                global.curr_pump_status +
                ` ---before get asset order - ${await new Date().getTime()}`;

              const orderCurrentDateTime = await new Date();
              const orderCurrentDate =
                orderCurrentDateTime.getFullYear() +
                "-" +
                (orderCurrentDateTime.getMonth() + 1)
                  .toString()
                  .padStart(2, "0") +
                "-" +
                orderCurrentDateTime.getDate().toString().padStart(2, "0");
              const orderDataResponse =
                await commonDispenserFunctions.getAssetOrder(
                  global.franchiseId,
                  global.currentTagId,
                  orderCurrentDate,
                );
              if (orderDataResponse && orderDataResponse.status == true) {
                if (global.logsDispenserInfo)
                  Logger.dispencerInfo(
                    "Synergy Dispenser",
                    `Get asset order: ${orderDataResponse.presetQuantity}`,
                  );
                if (global.showDispenserLogs)
                  console.log(
                    `Synergy Dispenser Get asset order: ${orderDataResponse.presetQuantity}`,
                  );

                global.curr_pump_status =
                  global.curr_pump_status +
                  ` ---after get asset order quantity: ${orderDataResponse.presetQuantity}  ${await new Date().getTime()}`;

                localDispenserData.assetId = orderDataResponse.assetId;
                localDispenserData.assetNo = orderDataResponse.assetNo;
                localDispenserData.assetTagId = orderDataResponse.assetTagId;
                localDispenserData.vendorName = orderDataResponse.vendorName;
                localDispenserData.vendorEmail = orderDataResponse.vendorEmail;
                localDispenserData.assetOrderId =
                  orderDataResponse.assetOrderId;
                localDispenserData.orderId = orderDataResponse.orderId;
                localDispenserData.deliveryDate =
                  orderDataResponse.deliveryDate;
                localDispenserData.orderDate = orderDataResponse.orderDate;

                localDispenserData.presetQuantity =
                  orderDataResponse.presetQuantity;
                localDispenserData.getAssetOrder = "Yes";
                localDispenserData.getAssetOrderEndTime =
                  await new Date().getTime();

                // set preset command
                const chinese_preset =
                  await synergyFunctions.getChinesePresetCommand(
                    localDispenserData.presetQuantity,
                  );
                const CLitterPresetRawHex = Buffer.from(chinese_preset, "hex");
                synergyDispenser.write(CLitterPresetRawHex, async function () {
                  if (global.logsDispenserInfo)
                    Logger.dispencerInfo(
                      "Synergy Dispenser",
                      `Set Preset command sent: ${chinese_preset}`,
                    );
                  if (global.showDispenserLogs)
                    console.log(
                      `Synergy Dispenser Set Preset command sent: ${chinese_preset}`,
                    );

                  localDispenserData.nozzleForPreset = "Yes";
                  localDispenserData.nozzleForPresetStartTime =
                    await new Date().getTime();

                  global.curr_pump_status =
                    global.curr_pump_status +
                    ` ---send preset command: ${chinese_preset} - ${await new Date().getTime()}`;
                });
              }
            }
          } else if (PRESET_TYPE == "Keyboard") {
            if (localDispenserData.checkAssetIagId == "No") {
              if (localDispenserData.getInitialTotalizer == "No") {
                // get totalizer command
                const CGetTotalizerRawHex = Buffer.from(
                  synergyCommand.chinese_totalizer,
                  "hex",
                );
                synergyDispenser.write(CGetTotalizerRawHex, async function () {
                  if (global.logsDispenserInfo)
                    Logger.dispencerInfo(
                      "Synergy Dispenser",
                      `get totalizer command sent: ${synergyCommand.chinese_totalizer}`,
                    );
                  if (global.showDispenserLogs)
                    console.log(
                      `Synergy Dispenser get totalizer command sent: ${synergyCommand.chinese_totalizer}`,
                    );

                  global.curr_pump_status =
                    global.curr_pump_status +
                    ` ---send get totalizer command: ${synergyCommand.chinese_totalizer} - ${await new Date().getTime()}`;
                });
              }

              if (global.logsDispenserInfo)
                Logger.dispencerInfo(
                  "Synergy Dispenser",
                  `Current TagId: ${global.currentTagId}`,
                );
              if (global.showDispenserLogs)
                console.log(
                  `Synergy Dispenser Current TagId: ${global.currentTagId}`,
                );

              global.curr_pump_status =
                global.curr_pump_status +
                ` ---before check asset tag id in localdb - ${await new Date().getTime()}`;

              const checkIagDataResponse =
                await commonDispenserFunctions.checkAssetIagIdInLocalDB(
                  global.franchiseId,
                  global.currentTagId,
                );
              if (checkIagDataResponse && checkIagDataResponse.status == true) {
                global.curr_pump_status =
                  global.curr_pump_status +
                  ` ---after check asset tag id in localdb - ${await new Date().getTime()}`;

                localDispenserData.assetId = checkIagDataResponse.assetId;
                localDispenserData.assetNo = checkIagDataResponse.assetNo;
                localDispenserData.assetTagId = checkIagDataResponse.assetTagId;
                localDispenserData.vendorName = checkIagDataResponse.vendorName;
                localDispenserData.vendorEmail =
                  checkIagDataResponse.vendorEmail;

                localDispenserData.tagIdMatchedInLocalDB = "Success";

                //console.log(`from local table assetId: ${localDispenserData.assetId} -- assetNo: ${localDispenserData.assetNo} -- assetTagId: ${localDispenserData.assetTagId}`);
              }
            }
          }

          if (
            ((global.currPriceChange === false &&
              localDispenserData.priceSet === "No") ||
              localDispenserData.priceSet === "Yes") &&
            localDispenserData.assetId != 0 &&
            localDispenserData.assetNo != 0 &&
            localDispenserData.assetTagId != 0 &&
            localDispenserData.assetTagId === global.currentTagId &&
            ((PRESET_TYPE === "Order" &&
              localDispenserData.nozzleForPreset === "Success") ||
              (PRESET_TYPE === "Keyboard" &&
                localDispenserData.tagIdMatchedInLocalDB === "Success"))
          ) {
            global.suspendCount = 0;

            // start pump command
            const CStartPumpRawHex = await Buffer.from(
              synergyCommand.chinese_start_pump,
              "hex",
            );
            synergyDispenser.write(CStartPumpRawHex, async function () {
              if (global.logsDispenserInfo)
                Logger.dispencerInfo(
                  "Synergy Dispenser",
                  `start pump command sent: ${synergyCommand.chinese_start_pump}`,
                );
              if (global.showDispenserLogs)
                console.log(
                  `Synergy Dispenser start pump command sent: ${synergyCommand.chinese_start_pump}`,
                );

              global.curr_pump_status =
                global.curr_pump_status +
                ` ---send start pump command: ${synergyCommand.chinese_start_pump} - ${await new Date().getTime()}`;
            });

            // start motor command by relay
            global.relayPort.write(
              synergyCommand.chinese_resume_sale,
              async function () {
                if (global.logsDispenserInfo)
                  Logger.dispencerInfo(
                    "Synergy Dispenser",
                    `start motor by relay command sent: ${synergyCommand.chinese_resume_sale}`,
                  );
                if (global.showDispenserLogs)
                  console.log(
                    `Synergy Dispenser start motor by relay command sent: ${synergyCommand.chinese_resume_sale}`,
                  );

                global.curr_pump_status =
                  global.curr_pump_status +
                  ` ---send start motor by relay command: ${synergyCommand.chinese_resume_sale} - ${await new Date().getTime()}`;
              },
            );

            localDispenserData.fuelingStartTime = await new Date();
            const transcTempData =
              await commonDispenserFunctions.addCurrTranscDataToTranscTempTable(
                global.franchiseId,
                localDispenserData,
                global.temptableCountTrigger,
              );

            //console.log(`after authorised condition assetId: ${localDispenserData.assetId} -- assetNo: ${localDispenserData.assetNo} -- assetTagId: ${localDispenserData.assetTagId}`);
          }
        }

        //  ################  CALL STATE End Here   ########################
      } else if (responsePollArray[3] == "b3") {
        //  ################  FUELING STATE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: Fueling`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: Fueling`);

        updateDispencerStatus(
          fuelingStatus.FUELING_STATUS,
          localDispenserData,
          responsePollArray,
        );
        if (
          RFIDPollArray[global.rfidReadPosition] == "40" &&
          localDispenserData.assetTagId == global.currentTagId
        ) {
          if (global.suspendCount > 0) {
            // start motor after suspend command by relay
            global.relayPort.write(
              synergyCommand.chinese_resume_sale,
              async function () {
                if (global.logsDispenserInfo)
                  Logger.dispencerInfo(
                    "Synergy Dispenser",
                    `start motor after sustend by relay command sent: ${synergyCommand.chinese_resume_sale}`,
                  );
                if (global.showDispenserLogs)
                  console.log(
                    `Synergy Dispenser start motor after sustend by relay command sent: ${synergyCommand.chinese_resume_sale}`,
                  );

                global.curr_pump_status =
                  global.curr_pump_status +
                  ` ---send start motor after sustend by relay command: ${synergyCommand.chinese_resume_sale} - ${await new Date().getTime()}`;
              },
            );

            global.suspendCount = 0;
          }
        } else {
          //if (global.suspendCount >= synergyCommand.chinese_suspend_count) {
          if (global.suspendCount >= global.suspendCountTriger) {
            // suspend motor command by relay
            global.relayPort.write(
              synergyCommand.chinese_suspend_sale,
              async function () {
                if (global.logsDispenserInfo)
                  Logger.dispencerInfo(
                    "Synergy Dispenser",
                    `suspend motor by relay command sent: ${synergyCommand.chinese_suspend_sale}`,
                  );
                if (global.showDispenserLogs)
                  console.log(
                    `Synergy Dispenser suspend motor by relay command sent: ${synergyCommand.chinese_suspend_sale}`,
                  );

                global.curr_pump_status =
                  global.curr_pump_status +
                  ` ---send suspend motor by relay command: ${synergyCommand.chinese_suspend_sale} - ${await new Date().getTime()}`;
              },
            );
          } else {
            global.suspendCount += 1;
            if (global.logsDispenserInfo)
              Logger.dispencerInfo(
                "Synergy Dispenser",
                `suspend counter increase: ${global.suspendCount}`,
              );
            if (global.showDispenserLogs)
              console.log(
                `Synergy Dispenser suspend counter increase: ${global.suspendCount}`,
              );

            global.curr_pump_status =
              global.curr_pump_status +
              ` ---suspend counter increase: ${global.suspendCount} - ${await new Date().getTime()}`;
          }
        }

        //  ################  FUELING STATE End Here   ########################
      } else if (responsePollArray[3] == "e3") {
        //  ################  PAYABLE STATE Start Here   ########################
        // add Curr Transc Data To Transc Miss Table to local database
        // const currLocalId = global.localIdPrefix + parseInt(await synergyFunctions.getStringFromArrayChinese(responsePollArray, 4, 7));
        //const chineseAmount = parseFloat(await synergyFunctions.getStringFromArrayChinese(responsePollArray, 12, 15) / 100).toFixed(2);
        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: Payable`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: Payable`);
        //console.log(`Synergy Dispenser Status: Payable`);
        //console.log(`before in payable condition ${chineseAmount}`);
        //console.log(`before in payable condition assetId: ${localDispenserData.assetId} -- assetNo: ${localDispenserData.assetNo} -- assetTagId: ${localDispenserData.assetTagId} -- unitPrice: ${localDispenserData.unitPrice}`);

        if (
          localDispenserData.assetId != 0 &&
          localDispenserData.assetNo != 0 &&
          localDispenserData.assetTagId != 0 &&
          localDispenserData.unitPrice > 0
        ) {
          //console.log(`after in payable condition`);
          //const curr_local_id = parseInt(await commonFunctions.getStringFromArrayChinese(statusPollArray, 4, 7));
          const local_id =
            global.localIdPrefix +
            parseInt(
              await synergyFunctions.getStringFromArrayChinese(
                responsePollArray,
                4,
                7,
              ),
            );
          const chinese_liter = parseFloat(
            (await synergyFunctions.getStringFromArrayChinese(
              responsePollArray,
              8,
              11,
            )) / 100,
          ).toFixed(2);
          const chinese_amount = parseFloat(
            (await synergyFunctions.getStringFromArrayChinese(
              responsePollArray,
              12,
              15,
            )) / 100,
          ).toFixed(2);
          const totalizer = parseInt(
            await synergyFunctions.getStringFromArrayChinese(
              responsePollArray,
              16,
              20,
            ),
          );
          const volume_totalizer = parseFloat(totalizer / 100).toFixed(2);
          //const chinese_price = parseFloat(await synergyFunctions.getStringFromArrayChinese(responsePollArray, 21, 23) / 100).toFixed(2);

          localDispenserData.localId = local_id;
          localDispenserData.fuelingEndTime = await new Date();
          localDispenserData.getFinalTotalize = "Yes";
          localDispenserData.finalTotalizer = volume_totalizer;
          localDispenserData.deliveredQuantity = chinese_liter;
          localDispenserData.totalAmount = chinese_amount;

          updateDispencerStatus(
            fuelingStatus.DISPENSING_COMPLETE,
            localDispenserData,
            responsePollArray,
            localDispenserData.transactionNo,
          );

          global.curr_pump_status =
            global.curr_pump_status +
            ` ---response payable before add in database - ${await new Date().getTime()}`;

          const transactionResponseData =
            await commonDispenserFunctions.addTransactionDataInLocalDatabaseAndServer(
              global.franchiseId,
              global.dispenserId,
              localDispenserData,
              PRESET_TYPE,
            );
          if (transactionResponseData) {
            global.curr_pump_status =
              global.curr_pump_status +
              ` ---response payable after add in database - ${await new Date().getTime()}`;

            if (global.currTanscAddInDb == "New") {
              // increate transaction number and receipt number start here
              const currentDateTime = await new Date();
              const currentDate =
                currentDateTime.getFullYear() +
                "" +
                (currentDateTime.getMonth() + 1).toString().padStart(2, "0") +
                "" +
                currentDateTime.getDate().toString().padStart(2, "0");
              let initialTransactionNo = global.dispenserMachineId;
              // if(PRESET_TYPE == "Order"){
              //   initialTransactionNo                      = global.sapcode;
              // } else {
              //   initialTransactionNo                      = global.alternateSapcode;
              // }
              localDispenserData.transactionOnlyNo =
                await commonFunctions.increaseOneNumberString(
                  localDispenserData.transactionOnlyNo,
                  process.env.TRANSACTION_LENGTH,
                );
              localDispenserData.transactionNo =
                initialTransactionNo +
                "-" +
                currentDate +
                "-" +
                localDispenserData.transactionOnlyNo;
              localDispenserData.receiptNo =
                await commonFunctions.increaseOneNumberString(
                  localDispenserData.receiptNo,
                  process.env.RECEIPT_LENGTH,
                );
              // increate transaction number and receipt number end here
            }

            if (
              global.currTanscAddInDb == "New" ||
              global.currTanscAddInDb == "Already" ||
              global.currTanscAddInDb == "falseTransaction"
            ) {
              if (global.printLayoutCount == 0) {
                global.printLayoutCount = 1;

                const printCurrentDate =
                  localDispenserData.fuelingEndTime
                    .getDate()
                    .toString()
                    .padStart(2, "0") +
                  "-" +
                  (localDispenserData.fuelingEndTime.getMonth() + 1)
                    .toString()
                    .padStart(2, "0") +
                  "-" +
                  localDispenserData.fuelingEndTime.getFullYear();
                const printCurrentTime =
                  localDispenserData.fuelingEndTime
                    .getHours()
                    .toString()
                    .padStart(2, "0") +
                  ":" +
                  localDispenserData.fuelingEndTime
                    .getMinutes()
                    .toString()
                    .padStart(2, "0") +
                  ":" +
                  localDispenserData.fuelingEndTime
                    .getSeconds()
                    .toString()
                    .padStart(2, "0");

                const printData = {
                  address: global.printerAddress,
                  companyName: global.companyName,
                  projectShortName: global.projectShortName,
                  sapcode: global.sapcode,
                  dispenserBowserNo: global.dispenserBowserNo,
                  dispenserName: global.dispenserName,
                  orderId: localDispenserData.orderId,
                  orderNo: localDispenserData.orderId,
                  orderDate: localDispenserData.orderDate,
                  orderQuantity:
                    localDispenserData.presetQuantity != 0
                      ? localDispenserData.presetQuantity
                      : localDispenserData.deliveredQuantity,
                  deliveryDate: printCurrentDate,
                  deliveryDTime: printCurrentTime,
                  receiptNo: localDispenserData.receiptNo,
                  nozzleNo: localDispenserData.nozzleNo,
                  product: localDispenserData.productName,
                  rate: localDispenserData.unitPrice,
                  volume: localDispenserData.deliveredQuantity,
                  amount: localDispenserData.totalAmount,
                  vehicleNo: localDispenserData.assetNo,
                  currTransactionLocalDBId:
                    localDispenserData.currTransactionLocalDBId,
                  dispenserId: localDispenserData.dispenserId,
                  localId: localDispenserData.localId,
                  transactionNo: localDispenserData.transactionNo,
                };
                const printerResponse = await Printer.printLayout(
                  printData,
                  PRESET_TYPE,
                );
              }

              // send get status command
              const CGetStatusRawHex = Buffer.from(
                synergyCommand.chinese_get_status,
                "hex",
              );
              synergyDispenser.write(CGetStatusRawHex, async function () {
                if (global.logsDispenserInfo)
                  Logger.dispencerInfo(
                    "Synergy Dispenser",
                    `Get status command sent: ${synergyCommand.chinese_get_status}`,
                  );
                if (global.showDispenserLogs)
                  console.log(
                    `Synergy Dispenser get status command sent: ${synergyCommand.chinese_get_status}`,
                  );

                global.curr_pump_status =
                  global.curr_pump_status +
                  ` ---send status command: ${synergyCommand.chinese_get_status} - ${await new Date().getTime()}`;
              });

              // stop motor command by relay after fueling
              global.relayPort.write(
                synergyCommand.chinese_suspend_sale,
                async function () {
                  if (global.logsDispenserInfo)
                    Logger.dispencerInfo(
                      "Synergy Dispenser",
                      `stop motor by relay command sent: ${synergyCommand.chinese_suspend_sale}`,
                    );
                  if (global.showDispenserLogs)
                    console.log(
                      `Synergy Dispenser stop motor by relay command sent: ${synergyCommand.chinese_suspend_sale}`,
                    );

                  global.curr_pump_status =
                    global.curr_pump_status +
                    ` ---send stop motor by relay command: ${synergyCommand.chinese_suspend_sale} - ${await new Date().getTime()}`;
                },
              );

              //------------------------------- set some variable in default mode code start here -----------------------------
              setSomeVariableInDefaultMode(localDispenserData);
              //------------------------------- set some variable in default mode code end here -------------------------------
            }
          }
        } else {
          //console.log(`else in payable condition`);
          const lastTranGetRes =
            await commonDispenserFunctions.getCurrTranscDataFromTranscTempTable(
              global.franchiseId,
              localDispenserData,
              PRESET_TYPE,
              global.temptableCountTrigger,
            );
          //console.log(`else in payable condition rrsponse fron set variable set`, lastTranGetRes);
          if (lastTranGetRes && lastTranGetRes.status == true) {
            //console.log(`else in payable condition set variable`);
            global.curr_machine_status =
              global.curr_machine_status +
              " --PAYABLE set aseet and order veriable";
          } else {
            //console.log(`else in payable condition set variable else`);
            global.curr_machine_status =
              global.curr_machine_status +
              " --PAYABLE set aseet and order veriable else clearSale";

            // send get status command
            const CGetStatusRawHex = Buffer.from(
              synergyCommand.chinese_get_status,
              "hex",
            );
            synergyDispenser.write(CGetStatusRawHex, async function () {
              if (global.logsDispenserInfo)
                Logger.dispencerInfo(
                  "Synergy Dispenser",
                  `Get status command sent: ${synergyCommand.chinese_get_status}`,
                );
              if (global.showDispenserLogs)
                console.log(
                  `Synergy Dispenser get status command sent: ${synergyCommand.chinese_get_status}`,
                );

              global.curr_pump_status =
                global.curr_pump_status +
                ` ---send status command: ${synergyCommand.chinese_get_status} - ${await new Date().getTime()}`;
            });

            // stop motor command by relay after fueling
            global.relayPort.write(
              synergyCommand.chinese_suspend_sale,
              async function () {
                if (global.logsDispenserInfo)
                  Logger.dispencerInfo(
                    "Synergy Dispenser",
                    `stop motor by relay command sent: ${synergyCommand.chinese_suspend_sale}`,
                  );
                if (global.showDispenserLogs)
                  console.log(
                    `Synergy Dispenser stop motor by relay command sent: ${synergyCommand.chinese_suspend_sale}`,
                  );

                global.curr_pump_status =
                  global.curr_pump_status +
                  ` ---send stop motor by relay command: ${synergyCommand.chinese_suspend_sale} - ${await new Date().getTime()}`;
              },
            );

            //------------------------------- set some variable in default mode code start here -----------------------------
            setSomeVariableInDefaultMode(localDispenserData);
            //------------------------------- set some variable in default mode code end here -------------------------------
          }
        }

        // Run clear sale command from firebase
        if (global.runClearsaleFromFirebase == 1) {
          // send get status command
          const CGetStatusRawHex = Buffer.from(
            synergyCommand.chinese_get_status,
            "hex",
          );
          synergyDispenser.write(CGetStatusRawHex, async function () {
            if (global.logsDispenserInfo)
              Logger.dispencerInfo(
                "Synergy Dispenser",
                `Firebase get status command sent: ${synergyCommand.chinese_get_status}`,
              );
            if (global.showDispenserLogs)
              console.log(
                `Synergy Dispenser Firebase get status command sent: ${synergyCommand.chinese_get_status}`,
              );

            await commonDispenserFunctions.uploadTransactionTempDataToServer(
              global.franchiseId,
              localDispenserData,
            );

            global.runClearsaleFromFirebase = 0;
            setDataToFirebase(`${global.franchiseId}`, {
              clear_sale_command: 0,
            });

            global.curr_pump_status =
              global.curr_pump_status +
              ` ---firebase send status command: ${synergyCommand.chinese_get_status} - ${await new Date().getTime()}`;
          });

          // stop motor command by relay after fueling
          global.relayPort.write(
            synergyCommand.chinese_suspend_sale,
            async function () {
              if (global.logsDispenserInfo)
                Logger.dispencerInfo(
                  "Synergy Dispenser",
                  `stop motor by relay command sent: ${synergyCommand.chinese_suspend_sale}`,
                );
              if (global.showDispenserLogs)
                console.log(
                  `Synergy Dispenser stop motor by relay command sent: ${synergyCommand.chinese_suspend_sale}`,
                );

              global.curr_pump_status =
                global.curr_pump_status +
                ` ---send stop motor by relay command: ${synergyCommand.chinese_suspend_sale} - ${await new Date().getTime()}`;
            },
          );
        }

        //  ################  PAYABLE STATE End Here   ########################
      } else if (responsePollArray[3] == "e4") {
        //  ################  PRESET STATE RESPONSE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Preset response`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Preset response`);

        localDispenserData.nozzleForPreset = "Success";
        localDispenserData.nozzleForPresetEndTime = await new Date().getTime();

        global.curr_pump_status =
          global.curr_pump_status +
          ` ---response Preset  - ${await new Date().getTime()}`;

        //  ################  PRESET STATE RESPONSE End Here   ########################
      } else if (responsePollArray[3] == "e7") {
        //  ################  SHUT DOWN STATE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: Shut Down`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: Shut Down`);

        //  ################  SHUT DOWN STATE End Here   ########################
      } else if (responsePollArray[3] == "e8") {
        //  ################  START UP STATE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: Start Up`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: Start Up`);

        //  ################  START UP STATE End Here   ########################
      } else if (responsePollArray[3] == "e9") {
        //  ################  PUT VEHICLE NO STATE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: Put Vehicle No`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: Put Vehicle No`);

        //  ################  PUT VEHICLE NO STATE End Here   ########################
      } else if (responsePollArray[3] == "eb") {
        //  ################  EB STATE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: EB`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: EB`);

        //  ################  EB STATE End Here   ########################
      } else if (responsePollArray[3] == "a3") {
        //  ################  TOTALIZER STATE RESPONSE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Totalizer response`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Totalizer response`);

        //var totalizer = parseInt(await synergyFunctions.getStringFromArrayChinese(responsePollArray, 16, 20));
        //var volume_totalizer = parseFloat(totalizer / 100).toFixed(2);

        //var volumeTotalizer = await parseFloat(await synergyFunctions.getStringFromArrayChinese(responsePollArray, 4, 9)).toFixed(2);
        var volumeTotalizer = await parseFloat(
          await synergyFunctions.getStringFromArrayChinese(
            responsePollArray,
            4,
            8,
          ),
        ).toFixed(2);
        localDispenserData.getInitialTotalizer = "Yes";
        const volume_totalizers = parseFloat(volumeTotalizer / 100).toFixed(2);
        localDispenserData.initialTotalizer = volume_totalizers;

        global.curr_pump_status =
          global.curr_pump_status +
          ` ---response Totalizer: ${volume_totalizers}  - ${await new Date().getTime()}`;

        //  ################  TOTALIZER STATE RESPONSE End Here   ########################
      } else if (responsePollArray[3] == "a1") {
        //  ################  PRISE SET STATE RESPONSE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Price set response`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Price set response`);

        // set price command
        const chinese_set_price =
          await synergyFunctions.getChinesePriceChangeCommand(
            localDispenserData.unitPrice,
          );
        const CSetPriceRawHex = Buffer.from(chinese_set_price, "hex");
        synergyDispenser.write(CSetPriceRawHex, async function () {
          if (global.logsDispenserInfo)
            Logger.dispencerInfo(
              "Synergy Dispenser",
              `Price set command sent:    ${chinese_set_price}`,
            );
          if (global.showDispenserLogs)
            console.log(
              `Synergy Dispenser Price set command sent:    ${chinese_set_price}`,
            );

          // Update price status to firebase
          setDataToFirebase(`${global.franchiseId}/log_status`, {
            price_status: 0,
          });
          //global.currPriceChange   = false;

          global.curr_pump_status =
            global.curr_pump_status +
            ` ---send Price set command: ${chinese_set_price} - ${await new Date().getTime()}`;
        });

        localDispenserData.priceSet = "Yes";
        global.currPriceChange = false;

        global.curr_pump_status =
          global.curr_pump_status +
          ` ---response Price set  - ${await new Date().getTime()}`;

        //  ################  PRISE SET STATE RESPONSE End Here   ########################
      } else {
        //  ################  ELSE STATE Start Here   ########################

        if (global.logsDispenserInfo)
          Logger.dispencerInfo("Synergy Dispenser", `Status: ELSE`);
        if (global.showDispenserLogs)
          console.log(`Synergy Dispenser Status: ELSE`);

        //  ################  ELSE STATE End Here   ########################
      }
    });

    synergyDispenser.on("closed", function () {
      if (global.logsDispenserInfo)
        Logger.dispencerInfo("Synergy Dispenser", `Comport closed`);
      if (global.showDispenserLogs)
        console.log(`Synergy Dispenser Comport closed`);
    });
  }
}

function getCurrentPriceStatus(data) {
  if (data === 1) {
    global.currPriceStatus = true;
  } else {
    global.currPriceStatus = false;
  }
}

async function getAddEditAssetStatus(data) {
  if (data === 1) {
    global.assetAddedInLocalDb = false;
    const firebaeResponseData =
      await commonDispenserFunctions.updateAssetDataToLocalDBAndFirebase(
        global.franchiseId,
        global.dispenserId,
      );
    if (firebaeResponseData) {
      global.assetAddedInLocalDb = true;
      // setDataToFirebase(`${global.franchiseId}/log_status`, {
      //   asset_updated: 0,
      // });
      setDataToFirebase(
        `${global.franchiseId}/live_fueling/${global.dispenserId}`,
        {
          asset_updated: 0,
        },
      );
    }
  }
}

async function getSuspendCountStatus(data) {
  if (data > 1) {
    const firebaeResponseData1 =
      await commonDispenserFunctions.updateSuspendedCountTrigerFromFirebase(
        global.dispenserId,
        data,
      );
    if (firebaeResponseData1) {
      global.suspendCountTriger = data;
      const updateSusCountData = { curr_suspend_count_triger: data };
      setDataToFirebase(
        `${global.franchiseId}/live_fueling/${global.dispenserId}`,
        updateSusCountData,
      );
    }
  }
}

function getCurrentClearSaleStatus(data) {
  if (data === 1) {
    global.runClearsaleFromFirebase = 1;
  } else {
    global.runClearsaleFromFirebase = 0;
  }
}

async function getReprintTransactionStatus(data) {
  if (data === 1) {
    //console.log("Reprint Detect");
    const firebaeResponseData =
      await commonDispenserFunctions.AddReprintDataToLocalDBFromFirebase(
        global.franchiseId,
        global.dispenserId,
      );
    if (firebaeResponseData) {
      setDataToFirebase(
        `${global.franchiseId}/live_fueling/${global.dispenserId}/reprint_data`,
        {
          status: 0,
        },
      );
    }
  }
}

async function setSomeVariableInDefaultMode(localDispenserData) {
  //------------------------------- set some value in default mode code start here -------------------------------
  localDispenserData.assetId = 0;
  localDispenserData.assetNo = 0;
  localDispenserData.assetTagId = 0;
  localDispenserData.vendorName = "";
  localDispenserData.vendorEmail = "";
  localDispenserData.localId = 0;
  localDispenserData.fuelingStartTime = await new Date();
  localDispenserData.fuelingEndTime = await new Date();

  localDispenserData.getAssetOrder = "No";
  localDispenserData.assetOrderId = "";
  localDispenserData.orderId = "";
  localDispenserData.deliveryDate = "";
  localDispenserData.orderDate = "";
  localDispenserData.getAssetOrderStartTime = 0;
  localDispenserData.getAssetOrderEndTime = 0;

  localDispenserData.getInitialTotalizer = "No";
  localDispenserData.initialTotalizer = 0;
  localDispenserData.getFinalTotalize = "No";
  localDispenserData.finalTotalizer = 0;

  localDispenserData.nozzleForPreset = "No";
  localDispenserData.nozzleForPresetStartTime = 0;
  localDispenserData.nozzleForPresetEndTime = 0;

  localDispenserData.checkAssetIagId = "No";
  localDispenserData.tagIdMatchedInLocalDB = "No";

  localDispenserData.presetQuantity = 0;
  localDispenserData.deliveredQuantity = 0;

  localDispenserData.totalAmount = 0;

  localDispenserData.addDataToDatabase = "No";
  localDispenserData.lastTransactionLocalId = 0;
  localDispenserData.currTransactionLocalDBId = 0;

  global.printLayoutCount = 0;
  global.currTanscAddInDb = "No";
  global.curr_pump_count = 0;

  global.temptableCountTrigger = await new Date().getTime();

  global.RFIDPollArray = [];
  global.currentTagId = "";
  //------------------------------- set some value in default mode code end here -------------------------------
}

async function updateDispencerStatus(
  status,
  localDispenserData = undefined,
  responsePollArray = undefined,
  transactionNumber = "0",
) {
  const updateData = {
    status: status,
    update_time: await new Date().getTime(),
  };

  if (responsePollArray !== undefined) {
    if (status === fuelingStatus.CALL_STATUS) {
      updateData.amount = 0.0;
      updateData.asset_id = "NA";
      updateData.asset_no = "NA";
      updateData.asset_tag_id = "";
      updateData.vendor_name = "";
      updateData.rate = localDispenserData.unitPrice;
      updateData.tnx_no = 0;
      updateData.volume = 0.0;
    } else if (status === fuelingStatus.FUELING_STATUS) {
      const volume = parseFloat(
        (await synergyFunctions.getStringFromArrayChinese(
          responsePollArray,
          4,
          7,
        )) / 100,
      ).toFixed(2);
      const total_amount = parseFloat(
        (await synergyFunctions.getStringFromArrayChinese(
          responsePollArray,
          8,
          11,
        )) / 100,
      ).toFixed(2);
      const unit_price = parseFloat(
        (await synergyFunctions.getStringFromArrayChinese(
          responsePollArray,
          12,
          14,
        )) / 100,
      ).toFixed(2);
      updateData.amount = total_amount;
      updateData.asset_id = localDispenserData.assetId;
      updateData.asset_no = localDispenserData.assetNo;
      updateData.asset_tag_id = localDispenserData.assetTagId;
      updateData.vendor_name = localDispenserData.vendorName;
      updateData.rate = localDispenserData.unitPrice; //unit_price;
      updateData.tnx_no = 0;
      updateData.volume = volume;
    } else if (status === fuelingStatus.DISPENSING_COMPLETE) {
      const volume = parseFloat(
        (await synergyFunctions.getStringFromArrayChinese(
          responsePollArray,
          8,
          11,
        )) / 100,
      ).toFixed(2);
      const total_amount = parseFloat(
        (await synergyFunctions.getStringFromArrayChinese(
          responsePollArray,
          12,
          15,
        )) / 100,
      ).toFixed(2);
      const unit_price = parseFloat(
        (await synergyFunctions.getStringFromArrayChinese(
          responsePollArray,
          21,
          23,
        )) / 100,
      ).toFixed(2);
      updateData.amount = total_amount;
      updateData.asset_id = localDispenserData.assetId;
      updateData.asset_no = localDispenserData.assetNo;
      updateData.asset_tag_id = localDispenserData.assetTagId;
      updateData.vendor_name = localDispenserData.vendorName;
      updateData.rate = localDispenserData.unitPrice; //unit_price;
      updateData.tnx_no = transactionNumber;
      updateData.volume = volume;
    }
  }

  updateData.rfid_reader_response = global.rfidStatus;

  if (global.curr_pump_status != "") {
    updateData.pump_status = global.curr_pump_status;
  }

  // Updating Firebase Fueling Data
  if (global.showDispenserLogs)
    console.log("Updating Firebase Data:", updateData);
  setDataToFirebase(
    `${global.franchiseId}/live_fueling/${global.dispenserId}`,
    updateData,
  );
}

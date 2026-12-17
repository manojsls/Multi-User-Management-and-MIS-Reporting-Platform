module.exports = {
  callPm2FlishTime: 7200000,
  crons: {
    cronExpForGetAllOffers: "0 */1 * * *",
    cronTimezone: "Asia/Kolkata",
    deleteOldLogFiles: 15,
    deleteOldTransactions: 365,
    deleteOldTransactionsTempTrack: 45,
  },

  //Preset volume margin
  presetVolumeMargin: 1,
  PRESET_TYPE: "Keyboard", // Order / Keyboard

  // Default Pagination Settings
  DEFAULT_PAGE_LIMIT: 25,
  DEFAULT_PAGE_SKIP: 0,

  // Status
  STATUS: {
    inactive: 0,
    cancelled: 0,
    active: 1,
    banned: 2,
    delivered: 2,
    deleted: 3,
  },

  firebaseConfig: {
    apiKey: "",
    authDomain: "",
    databaseURL: "",
    projectId: "",
    storageBucket: "",
    messagingSenderId: "",
    appId: "",
    measurementId: "",
  },

  fuelingStatus: {
    IDLE_STATUS: "Idle Status",
    CALL_STATUS: "Call Status",
    FUELING_STATUS: "Fueling Status",
    DISPENSING_COMPLETE: "Dispensing Complete",
    VEHICLE_STATUS: "Vehicle Status",
  },

  API_BASE_URL: "http://127.0.0.1:3333/api/v1/frontend",
  FETCH_FRANCHISEE_INFO_URI: "/franchises/getFranchisesDetails",

  POST_TRANSACTIONS_URI: "/franchises/postTransactionData",
  POST_BULK_TRANSACTIONS_URI: "/franchises/postBulkTransactionData",
  POST_BULK_LAST_DATETRANSACTIONS_URI:
    "/franchises/postBulkLastDateTransactionData",

  UPLOAD_LOG_FILE_URI: "/franchises/uploadLogFile",

  UPLOAD_TRANSACTIONS_TEMP_URI: "/franchises/uploadTransactionTempData",

  GET_ASSET_ORDER: "/franchises/getAssetOrder",
};

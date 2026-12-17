exports.EXPRESS_LIMIT = "1024kb";

exports.ACCESS_TOKEN = "accessToken";
exports.REFRESH_TOKEN = "refreshToken";
exports.COOKIE_OPTIONS = {
  httpOnly: true,
  secure: true,
};

exports.BLUETOOTH_ACCESS_TOKEN = "accessBluetoothToken";
exports.BLUETOOTH_REFRESH_TOKEN = "refreshBluetoothToken";
exports.BLUETOOTH_COOKIE_OPTIONS = {
  httpOnly: true,
  secure: true,
};

// Default Pagination Settings
exports.DEFAULT_PAGE_LIMIT = 25;
exports.DEFAULT_PAGE_SKIP = 0;

// Status
exports.STATUS = {
  inactive: 0,
  cancelled: 0,
  active: 1,
  banned: 2,
  delivered: 2,
  deleted: 3,
};

// User Type
exports.USER_TYPE = {
  SUPER_ADMIN: { key: 0, name: "Super User" }, //0
  COMPANY: { key: 1, name: "Company" }, //1
  STRUCTURE: { key: 2, name: "Structure" }, //2
  FRANCHISE_CUSTOMER: { key: 3, name: "Franchisee/Customer" }, //3
  USER_GROUP: { key: 4, name: "User Group" }, //4
  DSM_USER: { key: 5, name: "DSM User" }, //5
};

exports.INTERLOCKS = {
  alertOnOff: {
    priority: 1,
    message: "Alert On Off Message",
  },
  atgCommunication: {
    priority: 2,
    message: "Atg communication broke",
  },
  doorAccess: {
    priority: 3,
    message: "Door is Open",
  },
  highWaterLevel: {
    priority: 4,
    message: "High Water level",
  },
  lowProductLevel: {
    priority: 5,
    message: "Low Product Lavel",
  },
  leakage: {
    priority: 6,
    message: "Leakage alert",
  },
};

// User Labels
exports.USER_LABELS = [
  { short: "su", long: "Super User" }, //0
  { short: "co", long: "Company" }, //1
  { short: "st1", long: "Structure 1" }, //2
  { short: "st2", long: "Structure 2" }, //3
  { short: "st3", long: "Structure 3" }, //4
  { short: "st4", long: "Structure 4" }, //5
  { short: "st5", long: "Structure 5" }, //6
  { short: "st6", long: "Structure 6" }, //7
  { short: "st7", long: "Structure 7" }, //8
  { short: "st8", long: "Structure 8" }, //9
  { short: "st9", long: "Structure 9" }, //10
  { short: "st10", long: "Structure 10" }, //11
  { short: "st11", long: "Structure 11" }, //12
  { short: "st12", long: "Structure 12" }, //13
  { short: "st13", long: "Structure 13" }, //14
  { short: "st14", long: "Structure 14" }, //15
  { short: "st15", long: "Structure 15" }, //16
  { short: "st16", long: "Structure 16" }, //17
  { short: "st17", long: "Structure 17" }, //18
  { short: "st18", long: "Structure 18" }, //19
  { short: "st19", long: "Structure 19" }, //20
  { short: "st20", long: "Structure 20" }, //21
  { short: "fr", long: "Franchisee/Customer" }, //22
  { short: "gu", long: "User Groups" }, //23
  { short: "dsmu", long: "DSM User" }, //24
];

// User For
exports.USER_FOR = {
  NONE: { key: 0, name: "None" }, //0
  COMPANY: { key: 1, name: "Company" }, //1
  STRUCTURE: { key: 2, name: "Structure" }, //2
  FRANCHISE: { key: 3, name: "Franchisee/Customer" }, //3
};

exports.licenceExpireMessageShow = 30; //in days

// Firebase Section
exports.firebaseConfig = {
  apiKey: "",
  authDomain: "",
  databaseURL: "",
  projectId: "",
  storageBucket: "",
  messagingSenderId: "",
  appId: "",
  measurementId: "",
};

exports.firebaseAlertsMessage = {
  packaeWillExpire:
    "Your licence will expire on {dateTimeVariable}. Please renew for uninterrupted service.",
  packageInGracePeriod:
    "Your licence grace period will end on {dateTimeVariable}. Please renew for uninterrupted service.",
  packageExpired:
    "Your licence has expired. Please renew to continue services.",
};

// Excel Section
exports.excelRequestResponseDataCount = 10000; // for admin section
exports.excelFileDeletePeriod = 3;
exports.excelFilePath = {
  ptsExcelFolder: "/ptsExcel/",
  ptsExcelLink: process.env.STORE_FILES_BASE_URL + "/ptsExcel/",
  franchiseUserExcelFolder: "/franchiseUserExcel/",
  franchiseUserExcelLink:
    process.env.STORE_FILES_BASE_URL + "/franchiseUserExcel/",
  adminExcelFolder: "/adminExcel/",
  adminExcelLink: process.env.STORE_FILES_BASE_URL + "/adminExcel/",
};
exports.excelRequestType = {
  FRANCHISE_DETAILED: "Franchise Wise Detailed Report",
  FRANCHISE_SUMMARY: "Franchise Wise Summary Report",
  DISPENSER_DETAILED: "Dispenser Wise Detailed Report",
  DISPENSER_SUMMARY: "Dispenser Wise Summary Report",
  PRODUCT_DETAILED: "Product Wise Detailed Report",
  PRODUCT_SUMMARY: "Product Wise Summary Report",
  DSM_DETAILED: "SDM Wise Detailed Report",
  DSM_SUMMARY: "SDM Wise Summary Report",
  PAYMENT_DETAILED: "Payment Mode Wise Detailed Report",
  PAYMENT_SUMMARY: "Payment Mode Wise Summary Report",
  RECEIVE_FUEL: "Receive fuel",
  SHIFT_DETAILED: "Shift Wise Detailed Report",
  SHIFT_SUMMARY: "Shift Wise Summary Report",
};

// LOG Section
exports.logFileDeletePeriod = 30;
exports.logFilePath = {
  generalLogFolder: "/logFile/",
  generalLogLink: process.env.STORE_FILES_BASE_URL + "/logFile/",
  generalDebugLogFolder: "/debugLogFile/",
  generalDebugLogLink: process.env.STORE_FILES_BASE_URL + "/debugLogFile/",
  generalDuTestingLogFolder: "/duTestingLogFile/",
  generalDuTestingLogLink:
    process.env.STORE_FILES_BASE_URL + "/duTestingLogFile/",
};
exports.userImage = {
  generalImageFolder: "/DrishtiJpfmsIotLogFiles/",
  generalImageLink:
    process.env.STORE_FILES_BASE_URL + "/DrishtiJpfmsIotLogFiles/",
};

// Remove Password & Token From User
exports.PROJECT_WITHOUT_CREDS = { password: 0, refreshToken: 0 };
exports.BTUser_PROJECT_WITHOUT_CREDS = { password: 0, refreshToken: 0 };

// CRON JOBS
exports.CRONS = {
  cronExpForGetAllOffers: "0 */1 * * *",
  cronTimezone: "Asia/Kolkata",
  deleteOldLogFiles: 180,
};

exports.bluetoothUserAppVersion = ["1.0.3", "1.0.4"];

exports.SPECIAL_USER = ["abc@gmail.com"];

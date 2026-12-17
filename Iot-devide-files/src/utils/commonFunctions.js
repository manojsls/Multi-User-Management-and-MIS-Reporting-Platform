const Dispensers = require("../models/dispensers.model");
const LogFile = require("../models/logFiles.model");

const BaseService = require("../services/BaseService");
const UserService = require("../services/UserService");

const userService = new UserService();
const dispensersService = new BaseService(Dispensers);
const logFileService = new BaseService(LogFile);

exports.delay = async function (time) {
  return new Promise(resolve => setTimeout(resolve, time));
}

async function delayProcess(time) {
  return new Promise(resolve => setTimeout(resolve, time));
}

exports.hex2a = async function (hexx) {
  // hex to ascii converstion
  var hex = hexx.toString() //force conversion
  var str = ''
  for (var i = 0; i < hex.length; i += 2)
    str += String.fromCharCode(parseInt(hex.substr(i, 2), 16))
  return str
}

exports.hex2bin = async function (hex) {
  // hex to ascii converstion
  return ('00000000' + parseInt(hex, 16).toString(2)).substr(-8)
}

exports.byteCount = async function (s) {
  return encodeURI(s).split(/%..|./).length - 1;
}

exports.hex2bin1 = async function (hex) {
  return (parseInt(hex, 16).toString(2)).padStart(8, '0');
}

exports.hexadeciToDeci = async function (hex) {
  return parseInt(hex, 16);
}

exports.xor = async function (hex1, hex2) {
  const buf1 = Buffer.from(hex1, 'hex');
  const buf2 = Buffer.from(hex2, 'hex');
  const bufResult = buf1.map((b, i) => b ^ buf2[i]);
  return bufResult.toString('hex');
}

exports.ascii_to_hexa = async function (str) {
  var arr1 = [];
  for (var n = 0, l = str.length; n < l; n ++) 
  {
    var hex = Number(str.charCodeAt(n)).toString(16);
    arr1.push(hex);
  }
  return arr1.join('');
}

exports.dec2Bin = async function (dec) {
  return (dec >>> 0).toString(2);
}

exports.isNumeric = async function (str) {
  let code, i, len;

  for (i = 0, len = str.length; i < len; i++) {
    code = str.charCodeAt(i);
    if (!(code > 47 && code < 58) && // numeric (0-9)
        !(code == 46)) { // period .
      return false;
    }
  }
  return true;
};

exports.checkVariableType = async function (variable) {
  if (Array.isArray(variable)) return "Array";
  if (variable !== null && typeof variable === "object") return "Object";
  return typeof variable;
}

exports.increaseOneNumberString = async function (numberString,length) {
  const currNumber        = (parseInt(numberString) + 1);
  const remainingLength   = (length - (currNumber.toString().length));
  return '0'.repeat(remainingLength) + currNumber;
}

exports.isCurrentTimeAfterDuration = async function (notifiedAt, duration) {
  const currentTime     = new Date();
  const notifiedAtDate  = new Date(notifiedAt);
  const expectedTime    = new Date(notifiedAtDate.getTime() + duration * 1000);
  return currentTime > expectedTime;
}

exports.getPositionInString = async function (string, subString, index) {
  return string.split(subString, index).join(subString).length;
}

exports.get_check_sum = async function (hexx) {
  let cs = 0;
  var hexstr = hexx.toString() //force conversion
  var nstr = '';
  for (var i = 0; i < hexstr.length; i += 2)
    nstr += String.fromCharCode(parseInt(hexstr.substr(i, 2), 16));
  for (let char of nstr) cs ^= char.charCodeAt(0);
  return cs.toString(16).padStart(2, '0');
}


exports.getPositionInArray = async function (arr, value, n) {
  let count = 0;
  for (let i = 0; i < arr.length; i++) {
    if (arr[i] === value) {
      count++;
      if (count === n) return i;
    }
  }
  return -1; // Not found
}

exports.getDataFromArrayTillIndex = async function (arr, firstIndex, lastIndex) {
  let newArray    = [];
  for (let i = firstIndex; i < arr.length; i++) {
    if(i <= lastIndex){
      newArray.push(arr[i]);
    }
  }
  return newArray.join(''); // Not found
}


// Get Franchise Info from local database
exports.getFranchiseDetails = async function()
{
  let returnData    = {};
  const franchiseData = await userService.findOne(
    {},
    {_id:1, company:1, shortName:1, sapcode:1, alternateSapcode:1, printerAddress:1},
    {}
  );
  returnData.franchiseData = franchiseData;
  const dispenserData = await dispensersService.findOne(
    {franchise: franchiseData._id},
    {_id:1, machineId:1, bowserNo:1, dispenderName:1, make:1},
    {}
  );
  returnData.dispenserData = dispenserData;

  //await delayProcess(300);
  return returnData;
}

exports.insertLogFiles = async function(currFranchiseData,commonLogFileName,dispenserLogFileName) {
  if(currFranchiseData){

    const companyParam = {
      companyId: currFranchiseData.companyId,
      companyName: currFranchiseData.companyName,
      companyType: currFranchiseData.companyType,
    };

    // Insert common log files
    const commonLogFilesData = await logFileService.findOne(
      {franchise: currFranchiseData.franchiseId, file_name: commonLogFileName },
      {_id:1},
      {}
    );

    if(!commonLogFilesData){
      const commonLogFilesAddParam =  { 
        company: companyParam,
        franchise: currFranchiseData.franchiseId,
        file_name: commonLogFileName,
        dataPosted: 0
      };  
      await logFileService.create(commonLogFilesAddParam);
    }

    // dispenser common log files
    const dispenserLogFilesData = await logFileService.findOne(
      {franchise: currFranchiseData.franchiseId, file_name: dispenserLogFileName },
      {_id:1},
      {}
    );

    if(!dispenserLogFilesData){
      const dispenserLogFilesAddParam =  { 
        company: companyParam,
        franchise: currFranchiseData.franchiseId,
        file_name: dispenserLogFileName,
        dataPosted: 0
      };  
      await logFileService.create(dispenserLogFilesAddParam);
    }
  }    
}
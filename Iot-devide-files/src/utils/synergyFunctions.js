var crc = require('crc');
const { synergyCommand } = require('../config/synergyConstant');
const commonFunctions = require('./commonFunctions');

exports.getStringFromArrayChinese = async function (arr, min, max) {
  var final_result = '';
  if (arr !== undefined && arr.length > min && arr.length >= max) {
    var new_array = [];
    for (var i = min; i <= max; i++) {
      new_array.push(arr[i]);
    }
    let j = 0;
    while (j < new_array.length) {
      final_result += new_array[j];
      j++;
    }
  }
  return final_result;
}

exports.getChineseStatusPollCommand = async function () {
  const chinese_get_status_poll_pre =   synergyCommand.chinese_get_status_poll_pre;
  const chinese_get_status_poll_post=   synergyCommand.chinese_get_status_poll_post;
  const current_date                =   new Date();
  const current_date_time           =   (current_date.getFullYear().toString().substr(-2))+(current_date.getMonth()+1).toString().padStart(2,"0")+(current_date.getDate()).toString().padStart(2,"0")+(current_date.getHours()).toString().padStart(2,"0")+(current_date.getMinutes()).toString().padStart(2,"0")+(current_date.getSeconds()).toString().padStart(2,"0");
  const before_crc_command          =   chinese_get_status_poll_pre + current_date_time + chinese_get_status_poll_post;
  const crc_command                 =   crc.crc16(Buffer.from(before_crc_command, 'hex')).toString(16).padStart(4,"0").toUpperCase();
  const checksum                    =   (crc.crc16(Buffer.from(before_crc_command, 'hex')) & "0x7f7f").toString(16).padStart(4,"0").toUpperCase();
  return before_crc_command + checksum;
}

exports.getChinesePriceChangeCommand = async function (currentPrice) {
  const chinese_set_price_pre       =   synergyCommand.chinese_set_price_pre;
  const current_date                =   new Date();
  const current_date_time           =   (current_date.getFullYear().toString().substr(-2))+(current_date.getMonth()+1).toString().padStart(2,"0")+(current_date.getDate()).toString().padStart(2,"0")+(current_date.getHours()).toString().padStart(2,"0")+(current_date.getMinutes()).toString().padStart(2,"0");
  const curr_price                  =   parseInt(currentPrice * 100);
  const current_price               =   curr_price.toString().padStart(6,"0");
  const before_crc_command          =   chinese_set_price_pre + current_date_time + current_price + current_price + current_price + current_price + current_price + current_price + current_price + current_price;
  //const price_command               =   "FA0125A10100000003 2110271853009501009501009501009501009501009501009501009501";
  const checksum                    =   (crc.crc16(Buffer.from(before_crc_command, 'hex')) & "0x7f7f").toString(16).padStart(4,"0").toUpperCase();
  return before_crc_command + checksum;
}

exports.getChinesePresetCommand = async function (currentVolume) {
  const chinese_preset_pre          =   synergyCommand.chinese_preset_pre;
  const current_volume              =   (parseInt(currentVolume)*100).toString().padStart(8,"0");
  const before_crc_command          =   chinese_preset_pre + current_volume;
  //const preset_command            =   "FA0108E402 00001200";  // 12 liter
  const checksum                    =   (crc.crc16(Buffer.from(before_crc_command, 'hex')) & "0x7f7f").toString(16).padStart(4,"0").toUpperCase();
  return before_crc_command + checksum;
}

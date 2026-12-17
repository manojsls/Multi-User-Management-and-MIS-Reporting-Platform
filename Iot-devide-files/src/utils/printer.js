const { SerialPort } = require('serialport');

let printerPort = '';

async function isPortAvailable(portName) {
  const ports = await SerialPort.list();
  return ports.some(p => p.path === portName);
}

(async () => {
  const usbPortAvailable = await isPortAvailable("/dev/ttyUSB0");
  if(usbPortAvailable){
    console.log(`available USB ${usbPortAvailable}`);
    printerPort = new SerialPort({
      path: '/dev/ttyUSB0',  //'/dev/ttyUSB0', // Change this based on your system (e.g., 'COM3' on Windows)
      baudRate: 9600,       // Ensure the correct baud rate for CSN-A4L
      autoOpen: false,
    }); 
  } else {
    const acmPortAvailable = await isPortAvailable("/dev/ttyACM0");
    if(acmPortAvailable){
      console.log(`available ACM ${acmPortAvailable}`);
      printerPort = new SerialPort({
        path: '/dev/ttyACM0',  //'/dev/ttyACM1', // Change this based on your system (e.g., 'COM3' on Windows)
        baudRate: 9600,       // Ensure the correct baud rate for CSN-A4L
        autoOpen: false,
      }); 
    }
  }
})();

const LF    = "\x0a";
const FS    = "\x1c";
const FF    = "\x0c";
const GS    = "\x1d";
const DLE   = "\x10";
const EOT   = "\x04";
const NUL   = "\x00";
const ESC   = "\x1b";
const EOL   = "\n";

// Function to send command to the printer
function sendCommand(command) {
  printerPort.write(command, (err) => {
    if (err) {
      console.error('Error writing to printer:', err.message);
    }
  });
}

// Function to print text with alignment and size
function printText(text, size = 0, alignment = 'left') {
  let alignCmd;
  switch (alignment) {
    case 'center':
      alignCmd = ESC + 'a' + '\x01'; // Center alignment
      //alignCmd = '\x1b\x61\x01'; // Center alignment
      break;
    case 'right':
      alignCmd = ESC + 'a' + '\x02'; // Right alignment
      //alignCmd = '\x1b\x61\x02'; // Right alignment
      break;
    default:
      alignCmd = ESC + 'a' + '\x00'; // Left alignment
      //alignCmd = '\x1b\x61\x00'; // Left alignment
      break;
  }

  let sizeCmd = GS + '!' + String.fromCharCode(size); // Text size command
  //let sizeCmd = '\x1D\x21' + String.fromCharCode(size); // Text size command

  sendCommand(alignCmd + sizeCmd + text + '\n');
}

function setSpaceBetweenWords(firstText, lastText){
  const maxText         =  32;
  const remainingText   =  (maxText - (firstText.toString().length + lastText.toString().length));
  return firstText + ' '.repeat(remainingText) + lastText;
}

async function printLayout(printData,PRESETTYPE) {
  // Open the port and print text
  printerPort.open(async (err) => {
    if (err) {
      console.error('Error opening port:', err.message);
    }
    
    sendCommand('\x1b\x64\x01'); // Feed 1 lines
    sendCommand('\x1B\x4D\x00');  // Set Fornt 00	Standard font, 01	Condensed font, 02	Smallest font
    sendCommand('\x1B\x20\x00');  // Character Spacing 00, 01, 02
    sendCommand('\x1B\x52\x00');  // Selecting international character set 00 USA, 
    sendCommand('\x1B\x33\x20');  // Line space default 33, 
    sendCommand('\x1B\x21\x00');  // Charector Height
    
    //printText("KPIL", 0, 'center');
    if(printData.address && printData.address.length > 0){
      printData.address.forEach(async (addressInfo) => {
        if(addressInfo != ""){
          printText(addressInfo, 0, 'center');
        }
      });
    }
    
    // if(printData.sapcode){
    //   printText(`SAPCC-${printData.sapcode}`, 0, 'center');
    // }
    
    printText('################################', 0, 'center');

    printText('DELIVERY RECEIPT', 0, 'center');

    

    if(PRESETTYPE == "Order"){
      sendCommand('\x1b\x64\x00'); // Feed 0 lines

      printText('################################', 0, 'center');

      sendCommand('\x1b\x64\x00'); // Feed 0 lines

      printText(setSpaceBetweenWords('Order No:', printData.orderNo), 0, 'left');
      printText(setSpaceBetweenWords('Order Date:', printData.orderDate), 0, 'left');
      printText(setSpaceBetweenWords('Order Volume:', parseFloat(printData.orderQuantity).toFixed(2)), 0, 'left');

    }
    
    sendCommand('\x1b\x64\x00'); // Feed 0 lines

    printText('################################', 0, 'center');

    sendCommand('\x1b\x64\x00'); // Feed 0 lines
    
    printText(setSpaceBetweenWords('Date:', printData.deliveryDate), 0, 'left');
    printText(setSpaceBetweenWords('Time:', printData.deliveryDTime), 0, 'left');
    printText(setSpaceBetweenWords('Receipt No:', printData.receiptNo), 0, 'left');
    printText(setSpaceBetweenWords('Bowser No:', printData.dispenserBowserNo), 0, 'left');
    //printText(setSpaceBetweenWords('Nozzle No:', printData.nozzleNo), 0, 'left');
    printText(setSpaceBetweenWords('Product:', printData.product), 0, 'left');
    printText(setSpaceBetweenWords('Rate (in Rs/Lit):', parseFloat(printData.rate).toFixed(2)), 0, 'left');
    printText(setSpaceBetweenWords('Volume (in Lit):', parseFloat(printData.volume).toFixed(2)), 0, 'left');
    printText(setSpaceBetweenWords('Amount (in Rs):', parseFloat(printData.amount).toFixed(2)), 0, 'left');

    printText('################################', 0, 'center');
    //printText(printData?.projectShortName || 'JPFMS', 0, 'center');
    printText(setSpaceBetweenWords('Vehicle No:', printData.vehicleNo), 0, 'left');

    sendCommand('\x1b\x64\x00'); // Feed 0 lines

    printText('################################', 0, 'center');

    sendCommand('\x1b\x64\x00'); // Feed 0 lines

    //printText("Thank you. Please visit", 0, 'center');
    //printText("again!!!", 0, 'center');
    printText("Our Motto: ", 0, 'center');
    printText("RFID Fueling | Smart Monitoring", 0, 'center');

    sendCommand('\x1b\x64\x03'); // Feed 3 lines ESC + 'd' + '\x03'
    sendCommand('\x1b\x6D'); // Cut paper ESC + 'm'
    // port.close();
  });
  return "Print success!!!";
}

module.exports.printLayout = printLayout;
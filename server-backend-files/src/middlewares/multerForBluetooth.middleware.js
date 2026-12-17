const multer = require("multer");
const path = require('path');
const getPath = (fieldname) => {
  switch (fieldname) {
    case 'logFile':
      return './public/bluetoothlogs';
    default:
      return './public/temp';
  }
};

// Define storage
const storage = multer.diskStorage({
  destination: function (req, file, cb) {
    cb(null, getPath(file.fieldname))
  },
  filename: function (req, file, cb) {
    const uniqueSuffix = Date.now() + '-' + Math.round(Math.random() * 1E9);
    const fileExtension = file.originalname.split('.').pop().toLowerCase();
    let fileNameWithoutExtension;
    if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff'].includes(fileExtension)) {
      fileNameWithoutExtension = 'IMG';
    } else if (['xls', 'xlsx'].includes(fileExtension)) {
      fileNameWithoutExtension = 'EXCEL';
    } else {
      fileNameWithoutExtension = file.originalname.replace(`.${fileExtension}`, '');
    }
    //cb(null, `${fileNameWithoutExtension}-${uniqueSuffix}.${fileExtension}`);
    cb(null, `${fileNameWithoutExtension}.${fileExtension}`);
  }
});

// File filter function
const fileFilter = function (req, file, cb) {
  // Allowed extensions
  const fileTypes = /txt/;
  const extName = fileTypes.test(path.extname(file.originalname).toLowerCase());
  //const mimeType = fileTypes.test(file.mimetype);
  //if (extName && mimeType) {
  if (extName) {
    cb(null, true);
  } else {
    cb(new Error('Only txt documents are allowed!'));
  }
};

// Initialize multer
exports.upload = multer({ 
  storage: storage, 
  fileFilter: fileFilter, 
  limits: { fileSize: 5 * 1024 * 1024 } // 5MB limit 
});
const multer = require("multer");
const getPath = (fieldname) => {
  switch (fieldname) {
    case 'logo':
      return './public/images/companylogo';
    case 'dipchart':
      return './public/dipcharts';
    case 'logFile':
      return './public/logs'
    default:
      return './public/temp';
  }
};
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
    cb(null, `${fileNameWithoutExtension}-${uniqueSuffix}.${fileExtension}`);
  }
})
exports.upload = multer({ storage: storage });
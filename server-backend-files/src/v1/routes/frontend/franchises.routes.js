const Router = require('express').Router;
const franchiseController = require('../../controllers/frontend/franchises.controller');
const { verifyToken } = require('../../middlewares/frontend/auth.middleware');
const { upload } = require("../../../middlewares/multer.middleware");

const router = Router();

router.route('/getFranchisesDetails').get(verifyToken, franchiseController.getFranchiseDetails);
router.route('/getAssetOrder').get(verifyToken, franchiseController.getAssetOrder);

router.route('/uploadLogFile').post(verifyToken, upload.single("logFile"), franchiseController.uploadLogFile);

router.route('/uploadTransactionTempData').post(verifyToken, franchiseController.uploadTransactionTempData);

router.route('/postTransactionData').post(verifyToken, franchiseController.addTransactionData);
router.route('/postBulkTransactionData').post(verifyToken, franchiseController.addBulkTransactionData);

router.route('/postBulkLastDateTransactionData').post(verifyToken, franchiseController.addBulkLastDateTransactionData);

router.route('/postVersionUpdateData').post(verifyToken, franchiseController.postVersionUpdateData);

module.exports = router;
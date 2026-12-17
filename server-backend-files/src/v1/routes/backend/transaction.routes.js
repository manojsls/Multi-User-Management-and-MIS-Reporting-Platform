const Router = require('express').Router;

const transactionController = require('../../controllers/backend/transaction.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
// const { verifyTemplateMaster } = require('../../middlewares/backend/template.middleware');

const router = Router();

router.route('/get-franchisewise-detail-report').get(verifyJWT, transactionController.getFranchiseWiseDetailReport); 
router.route('/get-franchisewise-summary-report').get(verifyJWT, transactionController.getFranchiseWiseSummaryReport); 

router.route('/get-dispenserwise-detail-report').get(verifyJWT, transactionController.getDispenserWiseDetailReport);
router.route('/get-dispenserwise-summary-report').get(verifyJWT, transactionController.getDispenserWiseSummaryReport); 
router.route('/get-productwise-detail-report').get(verifyJWT, transactionController.getProductWiseDetailReport); 
router.route('/get-productwise-summary-report').get(verifyJWT, transactionController.getProductWiseSummaryReport); 
router.route('/get-dsmwise-detail-report').get(verifyJWT, transactionController.getDsmWiseDetailReport);
router.route('/get-dsmwise-summary-report').get(verifyJWT, transactionController.getDsmWiseSummaryReport); 
router.route('/get-assetwise-detail-report').get(verifyJWT, transactionController.getAssetWiseDetailReport); 
router.route('/get-assetwise-summary-report').get(verifyJWT, transactionController.getAssetWiseSummaryReport);
router.route('/get-vendorwise-detail-report').get(verifyJWT, transactionController.getVendorWiseDetailReport); 
router.route('/get-vendorwise-summary-report').get(verifyJWT, transactionController.getVendorWiseSummaryReport);








module.exports = router;
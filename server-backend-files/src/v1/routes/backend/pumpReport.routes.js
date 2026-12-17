const Router = require('express').Router;
const pumpReportController = require('../../controllers/backend/pumpReports.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');

const router = new Router();

router.route('/detailedReport').post(verifyJWT, pumpReportController.getDetailedPumpReport);
router.route('/summaryReport').post(verifyJWT, pumpReportController.getSummaryPumpReport);

module.exports = router;
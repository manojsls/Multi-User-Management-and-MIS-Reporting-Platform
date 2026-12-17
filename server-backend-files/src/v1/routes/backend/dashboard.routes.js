const Router = require('express').Router;
const dashboardController = require('../../controllers/backend/dashboard.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');

const router = new Router();

router.route('/salesData').post(verifyJWT, dashboardController.getSalesData);
router.route('/recentTransactions').post(verifyJWT, dashboardController.getRecentTransactions);

router.route('/getTransactionsGraphData').post(verifyJWT, dashboardController.getTransactionsGraphData);

module.exports = router;
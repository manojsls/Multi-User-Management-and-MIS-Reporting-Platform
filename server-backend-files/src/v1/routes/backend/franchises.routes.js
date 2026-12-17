const Router = require('express').Router;
const franchiseController = require('../../controllers/backend/franchises.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
const { verifyFranchise } = require('../../middlewares/backend/franchises.middleware');

const router = Router();

router.route('/').get(verifyJWT, franchiseController.getFranchises);
router.route('/details/:id').get(verifyJWT, franchiseController.getFranchiseDetails);
router.route('/get-all').get(verifyJWT, franchiseController.getAllFranchises);

router.route('/').post(verifyJWT, franchiseController.createFranchise);
router.route('/update/:id').post(verifyJWT, verifyFranchise, franchiseController.updateFranchise);
router.route('/update-status/:id').post(verifyJWT, verifyFranchise, franchiseController.updateFranchiseStatus);
router.route('/update-printer/:id').post(verifyJWT, verifyFranchise, franchiseController.updateFranchisePrinterData);

router.route('/delete/:id').delete(verifyJWT, verifyFranchise, franchiseController.deleteFranchise);

module.exports = router;
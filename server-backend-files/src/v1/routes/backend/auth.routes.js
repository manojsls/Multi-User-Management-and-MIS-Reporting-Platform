const Router = require('express').Router;
const authController = require('../../controllers/backend/auth.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');

const router = Router();

router.route('/login').post(authController.loginUser);
router.route('/refresh-token').post(authController.refreshAccessToken);

// Secured Routes
router.route('/logout').post(verifyJWT, authController.logoutUser);
router.route('/current-user').get(verifyJWT, authController.getCurrentUser);
router.route('/update-profile').post(verifyJWT, authController.updateProfile);

// Forget Password
router.route('/forget-password').post(authController.forgetPassword);
router.route('/change-password').post(authController.changePassword);

module.exports = router;
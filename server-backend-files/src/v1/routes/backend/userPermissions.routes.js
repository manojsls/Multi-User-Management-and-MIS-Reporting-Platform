const Router = require('express').Router;
const userPermissionsController = require('../../controllers/backend/userPermissions.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');

const router = new Router();

// Get User Permissions
router.route('/user/:userId').get(verifyJWT, userPermissionsController.getUserPermissions);

module.exports = router;

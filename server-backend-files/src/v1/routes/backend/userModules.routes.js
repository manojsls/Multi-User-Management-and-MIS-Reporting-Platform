const Router = require('express').Router;
const userModulesController = require('../../controllers/backend/userModules.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
const { verifyUserModule } = require("../../middlewares/backend/userModules.middleware");

const router = new Router();

router.route('/').get(verifyJWT, userModulesController.getUserModules);
router.route('/').post(verifyJWT, userModulesController.createUserModule);
router.route('/update/:id').post(verifyJWT, verifyUserModule, userModulesController.updateUserModule);

module.exports = router;

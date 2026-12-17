const Router = require('express').Router;
const userGroupController = require('../../controllers/backend/userGroups.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
const { verifyUserGroup } = require('../../middlewares/backend/userGroups.middleware');

const router = Router();

router.route('/').get(verifyJWT, userGroupController.getUserGroups);
router.route('/details/:id').get(verifyJWT, userGroupController.getUserGroupDetails);
router.route('/get-all').get(verifyJWT, userGroupController.getAllUserGroups);

router.route('/').post(verifyJWT, userGroupController.createUserGroup);
router.route('/update/:id').post(verifyJWT, verifyUserGroup, userGroupController.updateUserGroup);
router.route('/update-status/:id').post(verifyJWT, verifyUserGroup, userGroupController.updateUserGroupStatus);

router.route('/delete/:id').delete(verifyJWT, verifyUserGroup, userGroupController.deleteUserGroup);

module.exports = router;
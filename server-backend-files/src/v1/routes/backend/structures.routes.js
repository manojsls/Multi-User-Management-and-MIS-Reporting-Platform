const Router = require('express').Router;
const structureController = require('../../controllers/backend/structures.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
const { verifyStructure } = require('../../middlewares/backend/structures.middleware');

const router = Router();

router.route('/').get(verifyJWT, structureController.getStructures);
router.route('/details/:id').get(verifyJWT, structureController.getStructureDetails);
router.route('/get-all').get(verifyJWT, structureController.getAllStructures);

router.route('/').post(verifyJWT, structureController.createStructure);
router.route('/update/:id').post(verifyJWT, verifyStructure, structureController.updateStructure);
router.route('/update-status/:id').post(verifyJWT, verifyStructure, structureController.updateStructureStatus);

router.route('/delete/:id').delete(verifyJWT, verifyStructure, structureController.deleteStructure);

module.exports = router;
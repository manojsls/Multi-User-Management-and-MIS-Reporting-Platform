const Router = require('express').Router;

const templateDataController = require('../../controllers/backend/templateData.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
const { verifyTemplateFieldMaster, verifyTemplateTypeMaster } = require('../../middlewares/backend/templateData.middleware');

const router = Router();

router.route('/get-template-type-data').get(verifyJWT, templateDataController.getTemplateType);
router.route('/templateTypeList').get(verifyJWT, templateDataController.getTemplateTypeList);
router.route('/createTemplateType').post(verifyJWT, templateDataController.createTemplateType); 
router.route('/templateTypeDetails/:id').get(verifyJWT, templateDataController.getTemplateTypeDetail);
router.route('/templateTypeUpdate/:id').post(verifyJWT,verifyTemplateTypeMaster, templateDataController.updateTemplateType); 
router.route('/templateTypeStatus/:id').post(verifyJWT,verifyTemplateTypeMaster, templateDataController.updateTemplateTypeStatus); 




router.route('/get-template-fields-data').get(verifyJWT, templateDataController.getTemplateField);
router.route('/').get(verifyJWT, templateDataController.getTemplateFieldList);
router.route('/').post(verifyJWT, templateDataController.createTempateField); 
router.route('/templateFieldDetails/:id').get(verifyJWT, templateDataController.getTemplateFieldDetail);
router.route('/templateFieldUpdate/:id').post(verifyJWT,verifyTemplateFieldMaster, templateDataController.updateTemplateField); 
router.route('/templateFieldStatus/:id').post(verifyJWT,verifyTemplateFieldMaster, templateDataController.updateTemplateFieldStatus); 







module.exports = router;
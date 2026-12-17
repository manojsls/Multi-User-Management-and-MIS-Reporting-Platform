const Router = require('express').Router;

const templateController = require('../../controllers/backend/templates.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
const { verifyTemplateMaster } = require('../../middlewares/backend/template.middleware');

const router = Router();

router.route('/getTemplateData').get(verifyJWT, templateController.getTemplate); 
router.route('/getAllUserData').get(verifyJWT, templateController.getAllUserData); 
router.route('/templateDetails/:id').get(verifyJWT, templateController.getTemplateDetails); 

router.route('/addTemplate').post(verifyJWT, templateController.createTemplate); 
router.route('/updateTemplate/:id').post(verifyJWT,verifyTemplateMaster, templateController.updateTemplate);
router.route('/updateStatus/:id').post(verifyJWT,verifyTemplateMaster, templateController.updateTemplateStatus); 
router.route('/manage-template-field-order/:id').post(verifyJWT, templateController.templateFieldOrderUpdate); 

////////////user template routes/////////////////
router.route('/getUserTemplateData').get(verifyJWT, templateController.getUserTemplate); 
router.route('/get-user-template-by-userid').post(verifyJWT, templateController.getUserTemplateByUserId); 







module.exports = router;
const Router = require("express").Router;
const companyController = require("../../controllers/backend/company.controller");
const { verifyJWT } = require("../../middlewares/backend/auth.middleware");
const { verifyCompany } = require("../../middlewares/backend/company.middleware");
const { upload } = require("../../../middlewares/multer.middleware");

const router = Router();

router.route("/").get(verifyJWT, companyController.getCompanies);
router.route("/details/:id").get(verifyJWT, companyController.getCompanyDetails);
router.route("/get-all").get(verifyJWT, companyController.getAllCompanies);

router.route("/").post(verifyJWT, companyController.createCompany);
router.route("/update/:id").post(verifyJWT, verifyCompany, companyController.updateCompany);

router.route("/update-logo/:id").post(verifyJWT, verifyCompany, upload.single("logo"), companyController.updateCompanyLogo);
router.route("/update-status/:id").post(verifyJWT, verifyCompany, companyController.updateCompanyStatus);

router.route("/delete/:id").delete(verifyJWT, verifyCompany, companyController.deleteCompany);

module.exports = router;

const Router = require("express").Router;
const dispenserController = require("../../controllers/backend/dispenser.controller");
const { verifyJWT } = require("../../middlewares/backend/auth.middleware");
const { verifyDispenser } = require("../../middlewares/backend/dispenser.middleware");

const router = Router();

router.route("/").get(verifyJWT, dispenserController.getDispensers);
router.route("/details/:id").get(verifyJWT, dispenserController.getDispenserDetails);
router.route("/get-all").get(verifyJWT, dispenserController.getAllDispensers);

router.route("/dispenser-details/:dsmId").get(verifyJWT, dispenserController.getDispenserDetailsByDsmId);
router.route("/print-transaction/:transId").get(verifyJWT, dispenserController.getPrintTransactionRequest);
router.route("/set-default-print-object-to-firebase").get(verifyJWT, dispenserController.getSetDefaultPrintObjectToFirebase);

router.route("/").post(verifyJWT, dispenserController.createDispenser);
router.route("/update/:id").post(verifyJWT, verifyDispenser, dispenserController.updateDispenser);
router.route("/update-status/:id").post(verifyJWT, verifyDispenser, dispenserController.updateDispenserStatus);

router.route("/delete/:id").delete(verifyJWT, verifyDispenser, dispenserController.deleteDispenser);

module.exports = router;

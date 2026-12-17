const Router = require('express').Router;
const assetController = require('../../controllers/backend/asset.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
const { verifyAssetMaster } = require('../../middlewares/backend/asset.middleware');

const router = Router();
router.route('/').get(verifyJWT, assetController.getAsset); // fetch asset list
router.route('/details/:id').get(verifyJWT, assetController.getAssetDetails); // get asset detail by id
router.route('/get-all').get(verifyJWT, assetController.getAllAsset);
router.route('/get-all-vendors').get(verifyJWT, assetController.getAllVendors);
router.route('/orders').get(verifyJWT, assetController.getAssetsWithOrder);

router.route('/').post(verifyJWT, assetController.createAsset); // create asset 
router.route('/update/:id').post(verifyJWT,verifyAssetMaster, assetController.updateAsset); // update asset 
router.route('/update-status/:id').post(verifyJWT,verifyAssetMaster, assetController.updateAssetStatus); // update asset status





module.exports = router;
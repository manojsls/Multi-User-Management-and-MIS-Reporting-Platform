const Router = require('express').Router;
const productController = require('../../controllers/backend/products.controller');
const { verifyJWT } = require('../../middlewares/backend/auth.middleware');
const { verifyProductMaster } = require('../../middlewares/backend/products.middleware');

const router = Router();

router.route('/').get(verifyJWT, productController.getProducts);
router.route('/details/:id').get(verifyJWT, productController.getProductDetails);
router.route('/get-all').get(verifyJWT, productController.getAllProducts);

router.route('/').post(verifyJWT, productController.createProduct);
router.route('/update/:id').post(verifyJWT, verifyProductMaster, productController.updateProduct);
router.route('/update-status/:id').post(verifyJWT, verifyProductMaster, productController.updateProductStatus);

router.route('/delete/:id').delete(verifyJWT, verifyProductMaster, productController.deleteProduct);

module.exports = router;
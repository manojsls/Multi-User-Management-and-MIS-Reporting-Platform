const ApiError = require('../../../utils/ApiError')
const asyncHandler = require("../../../utils/asyncHandler");
const BaseService = require('../../services/BaseService');
const ProductMaster = require('../../models/productMasters.model');
const ProductPrice = require('../../models/productPrices.model');
const { notFound } = require('../../../config/responseMessages');

const productMasterService = new BaseService(ProductMaster);
const productPriceService = new BaseService(ProductPrice);

exports.verifyProductMaster = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const product = await productMasterService.findById(id);

  if (!product) {
    throw new ApiError(notFound.code, `Product Master ${notFound.message.default}`);
  }

  req.verifiedProduct = product;
  next();
});

exports.verifyProductPrice = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;

  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const productPrice = await productPriceService.findById(id);

  if (!productPrice) {
    throw new ApiError(notFound.code, `Product Price ${notFound.message.default}`);
  }

  req.verifiedProductPrice = productPrice;
  next();
});

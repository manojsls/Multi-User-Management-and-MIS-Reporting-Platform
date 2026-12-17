const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const BaseService = require("../../services/BaseService");
const ProductMaster = require("../../models/productMasters.model");
const { STATUS } = require("../../../config/constants");
const {
  success,
  conflict,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { pageSchema } = require("../../validationSchema/backend/general.schema");
const { productMasterSchema } = require("../../validationSchema/backend/products.schema");

const productMasterService = new BaseService(ProductMaster);

exports.getProducts = asyncHandler(async (req, res) => {
  const { error } = pageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { limit, skip, search } = req.query;

  let filters = {
    status: { $ne: STATUS.deleted },
  };

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const products = await productMasterService.find(
    filters,
    {},
    {
      limit: limit,
      skip: skip,
      sort: "-createdAt",
    }
  );

  const totalCount = await productMasterService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: products,
        count: totalCount,
      },
      `${products ? products.length : 0} Prodcuts ${success.message.found}`
    )
  );
});

exports.getAllProducts = asyncHandler(async (req, res) => {

  let filters = {
    status: { $ne: STATUS.deleted },
  };

  const products = await productMasterService.find(filters);

  // send res
  return res
    .status(success.code)
    .json(
      new ApiResponse(
        success.code,
        { data: products },
        `${products ? products.length : 0} Products ${success.message.found}`
      )
    );
});

exports.getProductDetails = asyncHandler(async (req, res) => {
  const product = await productMasterService.findById(req.params.id);

  if (!product) {
    throw new ApiError(notFound.code, `Product ${notFound.message.default}`);
  }

  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: product }, `Product ${success.message.found}`));
});

exports.createProduct = asyncHandler(async (req, res) => {
  const { error } = productMasterSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { name, shortName, description, colorCode } = req.body;

  const productExists = await productMasterService.findOne({ shortName: shortName  });
  if (productExists) {
    throw new ApiError(conflict.code, conflict.message.product_exists);
  }

  const product = await productMasterService.create({
    name,
    shortName,
    description,
    colorCode,
    createdBy: req.user._id,
    createdIp: req.ip,
    updatedBy: req.user._id,
    updatedIp: req.ip
  });

  const createdProduct = await productMasterService.findById(product._id);
  if (!createdProduct) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the product.`);
  }

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdProduct,
      },
      `Product ${created.message.default}`
    )
  );
});

exports.updateProduct = asyncHandler(async (req, res) => {
  const { error } = productMasterSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  // Get user data from request body
  const { name, shortName, description, colorCode } = req.body;
  const verifiedProduct = req.verifiedProduct;

  if (verifiedProduct.shortName !== shortName) {
    const productExists = await productMasterService.findOne({ shortName: shortName  });
    if (productExists) {
      throw new ApiError(conflict.code, conflict.message.product_exists);
    }
  }

  // create user object - entry in db
  const product = await productMasterService.findByIdAndUpdate(verifiedProduct._id, {
    name,
    shortName,
    description,
    colorCode,
    updatedBy: req.user._id,
    updatedIp: req.ip
  });

  // check for user creation
  const updatedProduct = await productMasterService.findById(product._id);
  if (!updatedProduct) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the product.`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: updatedProduct,
      },
      `Product ${success.message.updated}`
    )
  );
});

exports.updateProductStatus = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const verifiedProduct = req.verifiedProduct;

  let status = STATUS.inactive;
  if (verifiedProduct.status === STATUS.inactive) {
    status = STATUS.active;
  }

  const user = await productMasterService.findByIdAndUpdate(verifiedProduct._id, {
    status,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Product ${success.message.updated}`));
});

exports.deleteProduct = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const user = await productMasterService.findByIdAndUpdate(req.verifiedProduct._id, {
    status: STATUS.deleted,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Product ${success.message.removed}`));
});

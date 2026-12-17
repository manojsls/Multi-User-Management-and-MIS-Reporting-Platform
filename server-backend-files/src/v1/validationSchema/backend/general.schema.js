const Joi = require('@hapi/joi');
const { DEFAULT_PAGE_LIMIT, DEFAULT_PAGE_SKIP } = require('../../../config/constants');

exports.pageSchema = Joi.object({
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow("")
});

exports.franchisePageSchema = Joi.object({
  franchiseId: Joi.string().required(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});

exports.getAllWithFranchise = Joi.object({
  franchiseId: Joi.string().required(),
});


exports.salesDataSchema = Joi.object({
  franchiseId: Joi.string().required(),
  transactionDate: Joi.string().required(),
});

exports.getGraphDataSchema = Joi.object({
  franchiseId: Joi.string().required(),
  startDate: Joi.string().required(),
  endDate: Joi.string().required()
});

exports.pumpReportSchema = Joi.object({
  dispenserId: Joi.string().required(),
  startDate: Joi.string().required(),
  endDate: Joi.string().required(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
});

exports.stateSchema = Joi.object({
  name: Joi.string().required(),
  stateCode: Joi.string().required(),
  type: Joi.string().required(),
  latitude: Joi.string().required(),
  longitude: Joi.string().required(),
  country: Joi.string().required()
});

exports.districtSchema = Joi.object({
  name: Joi.string().required(),
  latitude: Joi.string().required(),
  longitude: Joi.string().required(),
  pincode: Joi.string().required(),
  state: Joi.string().required(),
  country: Joi.string().required()
});

exports.getDeviceMakeSchema = Joi.object({
  useFor: Joi.string().optional().valid("Dispenser", "ATG").default('Dispenser'),
});

exports.deviceMakeSchema = Joi.object({
  name: Joi.string().required(),
  useFor: Joi.string().required().valid("Dispenser", "ATG"),
});

exports.templatePageSchema = Joi.object({
  userType: Joi.number().required(),
  userId: Joi.string().required(),
  templateFor: Joi.number().required().valid(0,1),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});

exports.reportTemplatePageSchema = Joi.object({
  userId: Joi.string().required(),
  templateTypeOrder: Joi.number().required(),
  
});

exports.franchiseWiseDetailPageSchema = Joi.object({
  franchiseId: Joi.string().required(),
  companyId: Joi.string().required(),
  startDate: Joi.string().required(),
  endDate: Joi.string().required(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});

exports.dispenserWiseDetailPageSchema = Joi.object({
  franchiseId: Joi.string().required(),
  companyId: Joi.string().required(),
  dispenserId: Joi.string().required(),
  startDate: Joi.string().required(),
  endDate: Joi.string().required(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});
exports.productWiseDetailPageSchema = Joi.object({
  franchiseId: Joi.string().required(),
  companyId: Joi.string().required(),
  productId: Joi.string().required(),
  startDate: Joi.string().required(),
  endDate: Joi.string().required(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});

exports.assetWiseDetailPageSchema = Joi.object({
  franchiseId: Joi.string().required(),
  companyId: Joi.string().required(),
  assetId: Joi.string().optional().allow("").empty(""),
  startDate: Joi.string().required(),
  endDate: Joi.string().required(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});

exports.vendorWiseDetailPageSchema = Joi.object({
  franchiseId: Joi.string().required(),
  companyId: Joi.string().required(),
  vendorEmail: Joi.string().optional().allow("").empty(""),
  startDate: Joi.string().required(),
  endDate: Joi.string().required(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});

exports.bluetoothUserLogFilesPageSchema = Joi.object({
  userId: Joi.string().required(),
  startDate: Joi.string().required(),
  endDate: Joi.string().required(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});
const Joi = require("@hapi/joi");
const { DEFAULT_PAGE_LIMIT, DEFAULT_PAGE_SKIP } = require("../../../config/constants");

exports.getAssetPageSchema = Joi.object({
  companyId: Joi.string().allow("", null).optional(),
  franchiseId: Joi.string().allow("", null).optional(),
  assetId: Joi.string().allow("", null).optional(),
  limit: Joi.number().default(DEFAULT_PAGE_LIMIT).optional(),
  skip: Joi.number().default(DEFAULT_PAGE_SKIP).optional(),
  search: Joi.string().optional().allow(""),
});

exports.getAllAssetsSchema = Joi.object({
  company: Joi.string().allow("", null).optional(),
  franchise: Joi.when("company", {
    is: Joi.exist(),
    then: Joi.string().optional().allow("", null),
    otherwise: Joi.string().required(),
  }),
  asset: Joi.string().allow("", null).optional(),
  deliveryDate: Joi.string().allow("", null).optional(),
});

exports.assetOrdersSchema = Joi.object({
  company: Joi.string().required(),
  franchise: Joi.string().required(),
  asset: Joi.string().required(),
  quantity: Joi.number().required(),
  deliveryDate: Joi.string().required(),
});

exports.bulkAssetOrdersSchema = Joi.object({
  company: Joi.string().optional().allow('', null),
  franchise: Joi.string().required(),
  deliveryDate: Joi.string().required(),
  ordersData: Joi.array()
    .items(
      Joi.object({
        selectCheckbox: Joi.string().optional().allow("", null),
        dataId: Joi.string().optional().allow("", null),
        assetNo: Joi.string().required(),
        assetTagId: Joi.string().required(),
        assetId: Joi.string().required(),
        quantity: Joi.number().required(),
      })
    )
    .required(),
});

exports.cancelAssetOrderSchema = Joi.object({
  remarks: Joi.string().required(),
});

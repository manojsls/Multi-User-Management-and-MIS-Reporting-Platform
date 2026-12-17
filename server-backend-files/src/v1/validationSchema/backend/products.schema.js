const Joi = require("@hapi/joi");

exports.productMasterSchema = Joi.object({
  name: Joi.string().required(),
  shortName: Joi.string().required(),
  description: Joi.string().optional().allow("", null),
  colorCode: Joi.string().optional().allow("", null),
});

exports.productPriceSchema = Joi.object({
  dataId: Joi.string().optional().allow("", null),
  franchise: Joi.string().required(),
  product: Joi.string().required(),
  price: Joi.number().required(),
  currency: Joi.string().required(),
  addUpdateType: Joi.number().valid(1, 2, 3, 4).required(),
});

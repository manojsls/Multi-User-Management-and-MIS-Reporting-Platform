const Joi = require("@hapi/joi");

exports.assetSchema = Joi.object({
  company: Joi.string().required(),
  franchise: Joi.string().required(),
  assetNo: Joi.string().required(),
  assetRegNo: Joi.string().optional().allow("", null),
  tagId: Joi.string(),
  registrationYear: Joi.number().required(),
  assetType: Joi.string().required(),
  vendorName: Joi.string().optional().allow("", null),
  vendorEmail: Joi.string().optional().allow("", null),
  vendorPhone: Joi.number().optional().allow("", null),
  dailyLimit: Joi.number().optional().allow("", null),
  monthlyLimit: Joi.number().optional().allow("", null),
  adhocLimit: Joi.number().optional().allow("", null),
});

exports.getAllAssetSchema = Joi.object({
  company: Joi.string().optional().allow("", null),
  franchise: Joi.when('company', {
    is: Joi.exist(),
    then: Joi.string().optional().allow("", null),
    otherwise: Joi.string().required()
  }),
  ignoreAssetWithIds: Joi.string().optional().allow('', null)
});

exports.getAssetWithOrder = Joi.object({
  company: Joi.string().optional().allow("", null),
  franchise: Joi.when('company', {
    is: Joi.exist(),
    then: Joi.string().optional().allow("", null),
    otherwise: Joi.string().required()
  }),
  deliveryDate: Joi.string().required(),
});
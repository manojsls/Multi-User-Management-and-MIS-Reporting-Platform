const Joi = require("@hapi/joi");

const addressSchema = Joi.object({
  state: Joi.string().required(),
  district: Joi.string().required(),
  city: Joi.string().required(),
  pincode: Joi.number().required(),
  address: Joi.string().required(),
});

const alertSchema = Joi.object({
  sms: Joi.number().valid(0, 1).required(),
  email: Joi.number().valid(0, 1).required(),
  notification: Joi.number().valid(0, 1).required(),
});

const subscriptionSchema = Joi.object({
  fromDate: Joi.string().optional().allow(""),
  toDate: Joi.string().optional().allow(""),
  gracePeriod: Joi.number().optional().allow(""),
});

exports.franchiseSchema = Joi.object({
  name: Joi.string().required(),
  shortName: Joi.string().required(),
  email: Joi.string().email().required(),
  phone: Joi.number().required(),
  contactPersonName: Joi.string().required(),
  password: Joi.string().min(6).max(30).required(),
  sapcode: Joi.string().optional().allow(""),
  parentsData: Joi.array().items(
    Joi.object({
      parentId: Joi.string().required(),
      parentLabel: Joi.number().required(),
    })
  ),
  address: addressSchema,
  alerts: alertSchema,
  subscription: subscriptionSchema,
  latitude: Joi.string().optional('', null),
  longitude: Joi.string().optional('', null),
});

exports.updateFranchiseSchema = Joi.object({
  name: Joi.string().required(),
  shortName: Joi.string().required(),
  email: Joi.string().email().required(),
  phone: Joi.number().required(),
  contactPersonName: Joi.string().required(),
  password: Joi.string().min(6).max(30).optional(),
  sapcode: Joi.string().optional().allow(""),
  parentsData: Joi.array().items(
    Joi.object({
      parentId: Joi.string().required(),
      parentLabel: Joi.number().required(),
    })
  ),
  latitude: Joi.string().optional('', null),
  longitude: Joi.string().optional('', null),
  address: addressSchema,
  alerts: alertSchema,
  subscription: subscriptionSchema,
});

exports.printerAddressSchema = Joi.object({
  printerAddress: Joi.array().items(Joi.string().optional().allow("", null)).optional(),
});

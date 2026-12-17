const Joi = require("@hapi/joi");
const { modulePermissionSchema } = require('./userPermission.schema');

exports.createCompanySchema = Joi.object({
  name: Joi.string().required(),
  email: Joi.string().email().required(),
  phone: Joi.number().required(),
  contactPersonName: Joi.string().required(),
  password: Joi.string().min(6).max(30).required(),
  address: Joi.object({
    state: Joi.string().required(),
    district: Joi.string().required(),
    city: Joi.string().required(),
    pincode: Joi.number().required(),
    address: Joi.string().required(),
  }),
  alerts: Joi.object({
    sms: Joi.number().valid(0, 1).required(),
    email: Joi.number().valid(0, 1).required(),
    notification: Joi.number().valid(0, 1).required(),
  }),
  modulePermissions: Joi.array().items(modulePermissionSchema).required()
});

exports.updateCompanySchema = Joi.object({
  name: Joi.string().required(),
  email: Joi.string().email().required(),
  phone: Joi.number().required(),
  contactPersonName: Joi.string().required(),
  password: Joi.string().min(6).max(30).optional(),
  address: Joi.object({
    state: Joi.string().required(),
    district: Joi.string().required(),
    city: Joi.string().required(),
    pincode: Joi.number().required(),
    address: Joi.string().required(),
  }),
  alerts: Joi.object({
    sms: Joi.number().valid(0, 1).required(),
    email: Joi.number().valid(0, 1).required(),
    notification: Joi.number().valid(0, 1).required(),
  }),
  modulePermissions: Joi.array().items(modulePermissionSchema).required()
});

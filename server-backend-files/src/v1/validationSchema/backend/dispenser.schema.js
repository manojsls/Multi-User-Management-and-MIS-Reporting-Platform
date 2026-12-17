const Joi = require("@hapi/joi");

exports.createDispenserSchema = Joi.object({
  franchise: Joi.string().required(),
  machineId: Joi.string().required(),
  bowserNo: Joi.string().required(),
  dispenserName: Joi.string().required(),
  make: Joi.string().required(),
  pumpNo: Joi.number().required(),
  nozzleNo: Joi.number().required(),
  volumeThreshold: Joi.number().required(),

  dsmId: Joi.string().optional(),
  name: Joi.string().required(),
  email: Joi.string().email().required(),
  phone: Joi.number().required(),
  password: Joi.string().min(6).max(30).required(),
  parentsDetails: Joi.array().items(
    Joi.object({
      parentId: Joi.string().required(),
      parentLabel: Joi.number().required(),
    })
  ),
});

exports.updateDispenserSchema = Joi.object({
  franchise: Joi.string().required(),
  machineId: Joi.string().required(),
  bowserNo: Joi.string().required(),
  dispenserName: Joi.string().required(),
  make: Joi.string().required(),
  pumpNo: Joi.number().required(),
  nozzleNo: Joi.number().required(),
  volumeThreshold: Joi.number().required(),

  dsmId: Joi.string().optional(),
  name: Joi.string().required(),
  email: Joi.string().email().required(),
  phone: Joi.number().required(),
  password: Joi.string().min(6).max(30).optional(),
  parentsDetails: Joi.array().items(
    Joi.object({
      parentId: Joi.string().required(),
      parentLabel: Joi.number().required(),
    })
  ),
});
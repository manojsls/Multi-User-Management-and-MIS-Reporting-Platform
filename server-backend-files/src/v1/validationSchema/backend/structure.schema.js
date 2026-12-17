const Joi = require("@hapi/joi");

exports.structureSchema = Joi.object({
  dataId: Joi.string().optional().allow(""),
  name: Joi.string().required(),
  contactPersonName: Joi.string().required(),
  ownLabel: Joi.number().required(),
  parentsData: Joi.array().items(Joi.object({
    parentId: Joi.string().required(),
    parentLabel: Joi.number().required()
  })),
});
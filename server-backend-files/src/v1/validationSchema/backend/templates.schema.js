const Joi = require("@hapi/joi");

exports.templateSchema = Joi.object({
  userId: Joi.string(),
  templateFor: Joi.number().valid(0, 1).required(),
  templateName: Joi.string().required(),
  templateType: Joi.string().required(),
  templateFields: Joi.array().items(Joi.object({
    templateId: Joi.string().required(), order: Joi.number().required(),
    }).required()),
});

exports.manageTempOrderSchema = Joi.object({
  templateEditId: Joi.string().required(),
  templateFields: Joi.array().items(Joi.object({
    id: Joi.string().required(), order: Joi.number().required(),
    }).required()),
});
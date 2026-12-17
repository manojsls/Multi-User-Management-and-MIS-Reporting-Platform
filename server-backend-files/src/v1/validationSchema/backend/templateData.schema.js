const Joi = require("@hapi/joi");

exports.templateFieldSchema = Joi.object({
    populateType: Joi.string().required(),
    fieldName: Joi.string().required(),
    fieldDisplayName: Joi.string().required(),
    order: Joi.number().required(),
    populateOn: Joi.string().optional().allow("", null),
 
});

exports.templateTypeSchema = Joi.object({
    name: Joi.string().required(),
    order: Joi.number().required(),
 
});
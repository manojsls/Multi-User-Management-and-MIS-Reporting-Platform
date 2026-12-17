const Joi = require("@hapi/joi");

exports.versionUpdatesSchema = Joi.object({
    franchise: Joi.string().required(),
    version: Joi.string().required(),
    runNPMInstall: Joi.boolean().default(false),
    files: Joi.array().items(
        Joi.object({
            url: Joi.string().required(),
            dir: Joi.string().required()
        })
    )
});

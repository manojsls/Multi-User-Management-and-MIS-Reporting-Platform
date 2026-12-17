const Joi = require("@hapi/joi");
const { modulePermissionSchema } = require("./userPermission.schema");

exports.userGroupSchema = Joi.object({
  dataId: Joi.string().optional().allow(""),
  name: Joi.string().required(),
  email: Joi.string().email().required(),
  phone: Joi.number().required(),
  userFor: Joi.number().required(),
  password: Joi.when("dataId", {
    is: Joi.exist(),
    then: Joi.string().min(6).max(30).required(),
    otherwise: Joi.string().min(6).max(30).optional(),
  }),
  parentsDetails: Joi.array().items(
    Joi.object({
      parentId: Joi.string().required(),
      parentLabel: Joi.number().required(),
    })
  ),
  address: Joi.object({
    address: Joi.string().required(),
  }),
  modulePermissions: Joi.array().items(modulePermissionSchema).required(),
});

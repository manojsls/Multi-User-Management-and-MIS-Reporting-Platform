const Joi = require("@hapi/joi");

exports.userModuleSchema = Joi.object({
  userId: Joi.string().allow(null, "").optional(),
  moduleId: Joi.number().required(),
  moduleName: Joi.string().required(),
  moduleDisplayName: Joi.string().required(),
  moduleOrders: Joi.number().integer().required(),
  moduleIcone: Joi.string().allow(null, "").optional(),
  firstData: Joi.array()
    .items(
      Joi.object({
        moduleId: Joi.number().required(),
        moduleName: Joi.string().required(),
        moduleDisplayName: Joi.string().required(),
        moduleOrders: Joi.number().integer().required(),
        secondData: Joi.array()
          .items(
            Joi.object({
              moduleId: Joi.number().required(),
              moduleName: Joi.string().required(),
              moduleDisplayName: Joi.string().required(),
              moduleOrders: Joi.number().integer().required(),
              thirdData: Joi.array()
                .items(
                  Joi.object({
                    moduleId: Joi.number().required(),
                    moduleName: Joi.string().required(),
                    moduleDisplayName: Joi.string().required(),
                    moduleOrders: Joi.number().integer().required(),
                    fourthData: Joi.array()
                      .items(
                        Joi.object({
                          moduleId: Joi.number().required(),
                          moduleName: Joi.string().required(),
                          moduleDisplayName: Joi.string().required(),
                          moduleOrders: Joi.number().integer().required(),
                        })
                      )
                      .optional(),
                  })
                )
                .optional(),
            })
          )
          .optional(),
      })
    )
    .optional(),
});

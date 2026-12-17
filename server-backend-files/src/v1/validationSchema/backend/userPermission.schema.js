const Joi = require("@hapi/joi");

exports.modulePermissionSchema = Joi.object({
  userId: Joi.string().allow(null, "").optional(),
  moduleId: Joi.number().required(),
  moduleName: Joi.string().required(),
  moduleDisplayName: Joi.string().required(),
  moduleOrders: Joi.number().integer().required(),
  moduleIcone: Joi.string().allow(null, "").optional(),
  viewData: Joi.string().valid("Y", "N").default("N").optional(),
  addData: Joi.string().valid("Y", "N").default("N").optional(),
  editData: Joi.string().valid("Y", "N").default("N").optional(),
  deleteData: Joi.string().valid("Y", "N").default("N").optional(),
  downloadData: Joi.string().valid("Y", "N").default("N").optional(),
  firstData: Joi.array()
    .items(
      Joi.object({
        moduleId: Joi.number().required(),
        moduleName: Joi.string().required(),
        moduleDisplayName: Joi.string().required(),
        moduleOrders: Joi.number().integer().required(),
        viewData: Joi.string().valid("Y", "N").default("N").optional(),
        addData: Joi.string().valid("Y", "N").default("N").optional(),
        editData: Joi.string().valid("Y", "N").default("N").optional(),
        deleteData: Joi.string().valid("Y", "N").default("N").optional(),
        downloadData: Joi.string().valid("Y", "N").default("N").optional(),
        secondData: Joi.array()
          .items(
            Joi.object({
              moduleId: Joi.number().required(),
              moduleName: Joi.string().required(),
              moduleDisplayName: Joi.string().required(),
              moduleOrders: Joi.number().integer().required(),
              viewData: Joi.string().valid("Y", "N").default("N").optional(),
              addData: Joi.string().valid("Y", "N").default("N").optional(),
              editData: Joi.string().valid("Y", "N").default("N").optional(),
              deleteData: Joi.string().valid("Y", "N").default("N").optional(),
              downloadData: Joi.string().valid("Y", "N").default("N").optional(),
              thirdData: Joi.array()
                .items(
                  Joi.object({
                    moduleId: Joi.number().required(),
                    moduleName: Joi.string().required(),
                    moduleDisplayName: Joi.string().required(),
                    moduleOrders: Joi.number().integer().required(),
                    viewData: Joi.string().valid("Y", "N").default("N").optional(),
                    addData: Joi.string().valid("Y", "N").default("N").optional(),
                    editData: Joi.string().valid("Y", "N").default("N").optional(),
                    deleteData: Joi.string().valid("Y", "N").default("N").optional(),
                    downloadData: Joi.string().valid("Y", "N").default("N").optional(),
                    fourthData: Joi.array()
                      .items(
                        Joi.object({
                          moduleId: Joi.number().required(),
                          moduleName: Joi.string().required(),
                          moduleDisplayName: Joi.string().required(),
                          moduleOrders: Joi.number().integer().required(),
                          viewData: Joi.string().valid("Y", "N").default("N").optional(),
                          addData: Joi.string().valid("Y", "N").default("N").optional(),
                          editData: Joi.string().valid("Y", "N").default("N").optional(),
                          deleteData: Joi.string().valid("Y", "N").default("N").optional(),
                          downloadData: Joi.string().valid("Y", "N").default("N").optional(),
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

const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const BaseService = require("../../services/BaseService");
const template = require("../../models/template.model");
const templateType = require("../../models/templateTypes.model");
const User = require("../../models/user.model");

const { STATUS } = require("../../../config/constants");
const {
  success,
  conflict,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { templatePageSchema, reportTemplatePageSchema } = require("../../validationSchema/backend/general.schema");
const { templateSchema, manageTempOrderSchema } = require("../../validationSchema/backend/templates.schema");

const templateService = new BaseService(template);
const templateTypeService = new BaseService(templateType);
const userService = new BaseService(User);

exports.getTemplate = asyncHandler(async (req, res) => {
  const { error } = templatePageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { userType, userId, templateFor, limit, skip, search } = req.query;

  let filters = {
    status: { $ne: STATUS.deleted },
    templateFor: templateFor,
  };

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }

  const templateData = await templateService.find(
    filters,
    {},
    {
      limit: limit,
      skip: skip,
      sort: "-createdAt",
    }
  );

  const totalCount = await templateService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: templateData,
        count: totalCount,
      },
      `${templateData ? templateData.length : 0}  Template ${success.message.found}`
    )
  );
});

exports.createTemplate = asyncHandler(async (req, res) => {
  const { error } = templateSchema.validate(req.body);

  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { userId, templateName, templateType, templateFields, templateFor } = req.body;

  const superUserData = await userService.findOne({
    userType: 0,
    ownLabel: 0,
  });
  // Create a new ObjectId
  const fetchedtId = superUserData._id;

  // Convert ObjectId to string
  const superUserId = fetchedtId.toString();

  const templateUserId = templateFor == 0 ? superUserId : userId;

  const templateExist = await templateService.findOne({
    templateType: templateType,
    userId: templateUserId,
  });

  if (templateExist) {
    throw new ApiError(conflict.code, conflict.message.template_exist);
  }
  const templateTypeName = await templateTypeService.findOne({
    _id: templateType,
  });
  const userData = await userService.findOne({
    _id: templateUserId,
  });
  if (!userData) {
    throw new ApiError(conflict.code, conflict.message.user_not_exist);
  }
  const templateCreated = await templateService.create({
    userId: templateUserId,
    userName: userData.name,
    templateName,
    templateType,
    templateFields,
    templateFor,
    templateTypeName: templateTypeName.name,
    createdBy: req.user._id,
    createdIp: req.ip,
    updatedBy: req.user._id,
    updatedIp: req.ip,
  });

  const createdTemplate = await templateService.findById(templateCreated._id);
  if (!createdTemplate) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the Template.`);
  }

  // send res
  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdTemplate,
      },
      `Template ${created.message.default}`
    )
  );
});

exports.getTemplateDetails = asyncHandler(async (req, res) => {
  const template = await templateService.findOne(
    {_id: req.params.id},
    {},
    {
      populate: [
        {
          path:"templateFields.templateId",
          select: "fieldName fieldDisplayName",
        },
      ],
    }
  );

  if (!template) {
    throw new ApiError(notFound.code, `Template ${notFound.message.default}`);
  }
  
  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: template }, `Template ${success.message.found}`));
});

exports.updateTemplate = asyncHandler(async (req, res) => {
  const { error } = templateSchema.validate(req.body);

  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  const { userId, templateName, templateType, templateFields, templateFor } = req.body;
  const superUserData = await userService.findOne({
    userType: 0,
    ownLabel: 0,
  });
  // Create a new ObjectId
  const fetchedtId = superUserData._id;

  // Convert ObjectId to string
  const superUserId = fetchedtId.toString();
  const templateUserId = templateFor == 0 ? superUserId : userId;

  const verifiedTemplate = req.verifiedTemplate;
  if (verifiedTemplate.templateType != templateType) {
    const templateExists = await templateService.findOne({
      templateType: templateType,
      _id: templateFor == 0 ? superUserId : userId,
    });

    if (templateExists) {
      throw new ApiError(conflict.code, conflict.message.template_exist);
    }
  }
  const templateTypeName = await templateTypeService.findOne({
    _id: templateType,
  });

  const userData = await userService.findOne({
    _id: templateUserId,
  });

  if (!userData) {
    throw new ApiError(conflict.code, conflict.message.user_not_exist);
  }

  // create template object - entry in db
  const updatedTemplate = await templateService.findByIdAndUpdate(verifiedTemplate._id, {
    userId: templateUserId,
    userName: userData.name,
    templateName,
    templateType,
    templateFields,
    templateFor,
    templateTypeName: templateTypeName.name,
    updatedBy: req.user._id,
    updatedIp: req.ip,
  });

  // check for template updation
  const getUpdatedTemplate = await templateService.findById(updatedTemplate._id);
  if (!getUpdatedTemplate) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the template.`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: getUpdatedTemplate,
      },
      `Template ${success.message.updated}`
    )
  );
});

exports.updateTemplateStatus = asyncHandler(async (req, res) => {
  // Disabling template with status 2

  const verifiedTemplate = req.verifiedTemplate;

  let status = STATUS.inactive;
  if (verifiedTemplate.status === STATUS.inactive) {
    status = STATUS.active;
  }

  const template = await templateService.findByIdAndUpdate(verifiedTemplate._id, {
    status,
  });

  // send res
  return res.status(success.code).json(new ApiResponse(success.code, {}, `Template ${success.message.updated}`));
});

exports.getUserTemplate = asyncHandler(async (req, res) => {
  const { error } = templatePageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { userType, userId, templateFor, limit, skip, search } = req.query;
  let filters = {
    status: { $ne: STATUS.inactive },
    templateFor: templateFor,
  };

  if (search) {
    const regex = new RegExp(`${search}`);
    filters = {
      ...filters,
      name: { $regex: regex, $options: "i" },
    };
  }
  if (userType != 0) {
    filters = {
      ...filters,
      userId: userId,
    };
  }

  const templateData = await templateService.find(filters, {}, {});

  const totalCount = await templateService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: templateData,
        count: totalCount,
      },
      `${templateData ? templateData.length : 0}  Template ${success.message.found}`
    )
  );
});

exports.getAllUserData = asyncHandler(async (req, res) => {
  let filters = {
    status: { $ne: STATUS.deleted },
  };

  const users = await userService.find(filters);
  // send res
  return res
    .status(success.code)
    .json(new ApiResponse(success.code, { data: users }, `${users ? users.length : 0} Users ${success.message.found}`));
});

exports.getUserTemplateByUserId = asyncHandler(async (req, res) => {
  const { error } = reportTemplatePageSchema.validate(req.query);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { userId, templateTypeOrder } = req.query;

  const templateTypeData = await templateTypeService.findOne({
    order: templateTypeOrder,
  });
  if (!templateTypeData) {
    throw new ApiError(conflict.code, conflict.message.template_not_exist);
  }

  let filters = {
    status: { $ne: STATUS.inactive },
    userId: userId,
    templateType: templateTypeData._id,
  };

  const templateData = await templateService.find(filters, {});
  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: templateData,
      },
      `${templateData ? templateData.length : 0}  Template ${success.message.found}`
    )
  );
});

exports.templateFieldOrderUpdate = asyncHandler(async (req, res) => {
  const { templateFields, templateEditId } = req.body;
  if (!templateEditId) {
    throw new ApiError(conflict.code, "Template Edit id is required");
  }
  if (!templateFields) {
    throw new ApiError(conflict.code, "Template field order is required");
  }

  const templateArray = Object.values(templateFields);

  const transformedArray = templateArray.((item) => {
    return {
      id: item._id,
      order: item.order,
    };
  });
 
  await Promise.all(
    transformedArray.map(async (fetchRow, index) => {
      await templateService.findByIdAndUpdateArray(
        templateEditId,
        { $set: { "templateFields.$[element].order": fetchRow["order"] } },
        {
          arrayFilters: [{ "element._id": fetchRow["id"] }],
          new: true,
        }
      );
    })
  );

  // send res

  return res
    .status(success.code)
    .json(new ApiResponse(success.code, {}, `Template fields Update  ${success.message.found}`));
});

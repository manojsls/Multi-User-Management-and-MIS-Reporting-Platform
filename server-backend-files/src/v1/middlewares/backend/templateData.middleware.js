const ApiError = require('../../../utils/ApiError')
const asyncHandler = require("../../../utils/asyncHandler");
const BaseService = require('../../services/BaseService');
const TemplateField = require('../../models/templateFields.model');
const TemplateType = require('../../models/templateTypes.model');
const { notFound } = require('../../../config/responseMessages');

const templateFieldMasterService = new BaseService(TemplateField);
const templateTypeMasterService = new BaseService(TemplateType);

exports.verifyTemplateFieldMaster = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;
  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const templateField = await templateFieldMasterService.findById(id);

  if (!templateField) {
    throw new ApiError(notFound.code, `Template Field  ${notFound.message.default}`);
  }

  req.verifiedTemplateField = templateField;
  next();
});

exports.verifyTemplateTypeMaster = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;
  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const tempType = await templateTypeMasterService.findById(id);

  if (!tempType) {
    throw new ApiError(notFound.code, `Template Type   ${notFound.message.default}`);
  }

  req.verifiedTemplateType = tempType;
  next();
});



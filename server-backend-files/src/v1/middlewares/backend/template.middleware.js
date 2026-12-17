const ApiError = require('../../../utils/ApiError')
const asyncHandler = require("../../../utils/asyncHandler");
const BaseService = require('../../services/BaseService');
const Template = require('../../models/template.model');
const { notFound } = require('../../../config/responseMessages');

const templateService = new BaseService(Template);

exports.verifyTemplateMaster = asyncHandler(async (req, res, next) => {
  const id = req.params?.id || req.body?.id;
  if (!id) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  const getTemplate = await templateService.findById(id);

  if (!getTemplate) {
    throw new ApiError(notFound.code, `Template  ${notFound.message.default}`);
  }

  req.verifiedTemplate = getTemplate;
  next();
});



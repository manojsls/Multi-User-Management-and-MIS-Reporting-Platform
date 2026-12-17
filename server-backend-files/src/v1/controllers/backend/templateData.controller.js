const asyncHandler = require("../../../utils/asyncHandler");
const ApiError = require("../../../utils/ApiError");
const ApiResponse = require("../../../utils/ApiResponse");
const BaseService = require("../../services/BaseService");
const TemplateType = require("../../models/templateTypes.model");
const TemplateField = require("../../models/templateFields.model");
const { STATUS } = require("../../../config/constants");
const {
  success,
  conflict,
  created,
  unprocessableEntity,
  notFound,
  internalServerError,
} = require("../../../config/responseMessages");

const { pageSchema } = require("../../validationSchema/backend/general.schema");
const { templateFieldSchema, templateTypeSchema } = require("../../validationSchema/backend/templateData.schema");

const templateTypeService = new BaseService(TemplateType);
const templateFieldService = new BaseService(TemplateField);


exports.getTemplateType = asyncHandler(async (req, res) => {
    let filters = {
      status: { $ne: STATUS.inactive },
    };
   

    const templateType = await templateTypeService.find(filters);

    // send res
    return res
      .status(success.code)
      .json(new ApiResponse(success.code, { data: templateType }, `${templateType ? templateType.length : 0} template type ${success.message.found}`));
  });
  
  exports.getTemplateTypeList = asyncHandler(async (req, res) => {
    const { error } = pageSchema.validate(req.query);
    if (error) {
      throw new ApiError(unprocessableEntity.code, error.details[0].message);
    }
  
    const { limit, skip, search } = req.query;
  
    let filters = {
      status: { $ne: STATUS.deleted },
    };
   
  
    if (search) {
      const regex = new RegExp(`${search}`);
      filters = {
        ...filters,
        name: { $regex: regex, $options: "i" },
      };
    }
  
    const templateTypes = await templateTypeService.find(
      filters,
      {},
      {
        limit: limit,
        skip: skip,
        sort: "-createdAt",
      }
    );
  
    const totalCount = await templateTypeService.count(filters);
  
    // send res
    return res.status(success.code).json(
      new ApiResponse(
        success.code,
        {
          data: templateTypes,
          count: totalCount,
        },
        `${templateTypes ? templateTypes.length : 0} Template type ${success.message.found}`
      )
    );
  });

  exports.createTemplateType = asyncHandler(async (req, res) => {
    const { error } = templateTypeSchema.validate(req.body);
  
    if (error) {
  
      throw new ApiError(unprocessableEntity.code, error.details[0].message);
    }
  
    const { name, order } = req.body;
  
    const tempExistsName = await templateTypeService.findOne({
        name: name,
    });

    if (tempExistsName ) {
        throw new ApiError(conflict.code, conflict.message.temp_name_exists);
      }
   
    const tempExistsOrder = await templateTypeService.findOne({
      order: order,
    });

    if (tempExistsOrder ) {
        throw new ApiError(conflict.code, conflict.message.temp_order_exists);
      }
  
    const templateType = await templateTypeService.create({
        name, 
        order, 
        createdBy: req.user._id,
        createdIp: req.ip,
        updatedBy: req.user._id,
        updatedIp: req.ip,
    });
  
    const createdType = await templateTypeService.findById(templateType._id);
    if (!createdType) {
      throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the template Type.`);
    }
  
    // send res
    return res.status(created.code).json(
      new ApiResponse(
        created.code,
        {
          data: createdType,
        },
        `template Type ${created.message.default}`
      )
    );
  });
  exports.getTemplateTypeDetail = asyncHandler(async (req, res) => {
    const templateType = await templateTypeService.findById(req.params.id);
  
    if (!templateType) {
      throw new ApiError(notFound.code, `Template field ${notFound.message.default}`);
    }
  
    return res.status(success.code).json(new ApiResponse(success.code, { data: templateType }, `Template Field ${success.message.found}`));
  });
  exports.updateTemplateType = asyncHandler(async (req, res) => {
 
    const { error } = templateTypeSchema.validate(req.body);
    if (error) {
      
      throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
    }
  
    // Get template data from request body
    const { name, order} = req.body;  
   
    const verifiedTemplateType = req.verifiedTemplateType;

    
  
    if (verifiedTemplateType.name !== name ) {
      const fieldNameExists = await templateTypeService.findOne({ name: name });
     
      if (fieldNameExists ) {
        throw new ApiError(conflict.code, conflict.message.field_name_exists);
      }
    }
    if (verifiedTemplateType.order != order ) {
      const fieldExistsOrder = await templateTypeService.findOne({ order: order });
     
      if (fieldExistsOrder ) {
        throw new ApiError(conflict.code, conflict.message.field_order_exists);
      }
    }

   
    
   
  
    // create template field object - entry in db
    const templateType = await templateTypeService.findByIdAndUpdate(verifiedTemplateType._id, {
        name,
        order, 
        updatedBy: req.user._id,
        updatedIp: req.ip,
    });
  
    // check for user creation
    const updatedTempType = await templateTypeService.findById(templateType._id);
    if (!updatedTempType) {
      throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the Template type.`);
    }
  
    
   
  
    // send res
    return res.status(success.code).json(
      new ApiResponse(
        success.code,
        {
          data: updatedTempType,
        },
        `Template type ${success.message.updated}`
      )
    );
  });
  exports.updateTemplateTypeStatus = asyncHandler(async (req, res) => {
    // Disabling User with status 2
    const verifiedTemplateType = req.verifiedTemplateType;
  
    let status = STATUS.inactive;
  

    if (verifiedTemplateType.status === STATUS.inactive) {
      status = STATUS.active;
    }
  
    const temType = await templateTypeService.findByIdAndUpdate(verifiedTemplateType._id, {
      status,
    });
  
    // send res
    return res.status(success.code).json(new ApiResponse(success.code, {}, `Template type ${success.message.updated}`));
  });

exports.getTemplateField = asyncHandler(async (req, res) => {

    let filters = {
      status: { $ne: STATUS.inactive },
    };
   

    const templateField = await templateFieldService.find(filters);
  
    // send res
    return res
      .status(success.code)
      .json(new ApiResponse(success.code, { data: templateField }, `${templateField ? templateField.length : 0} template Field ${success.message.found}`));
  });

  
  exports.createTempateField = asyncHandler(async (req, res) => {
    const { error } = templateFieldSchema.validate(req.body);
  
    if (error) {
  
      throw new ApiError(unprocessableEntity.code, error.details[0].message);
    }
  
    const { fieldName, fieldDisplayName, order, populateOn, populateType } = req.body;
  
    // const fieldExistsName = await templateFieldService.findOne({
    //     fieldName: fieldName,
    // });

    // if (fieldExistsName ) {
    //     throw new ApiError(conflict.code, conflict.message.field_name_exists);
    //   }
   
    const fieldExistsOrder = await templateFieldService.findOne({
      order: order,
    });

    if (fieldExistsOrder ) {
        throw new ApiError(conflict.code, conflict.message.field_order_exists);
      }
          if(populateType === 'Y' && populateOn && fieldName){
            const fieldExistsPopulateOn = await templateFieldService.findOne({
              populateOn: populateOn,
              fieldName: fieldName
            });
        
            if (fieldExistsPopulateOn ) {
                throw new ApiError(conflict.code, conflict.message.field_populateon_exists);
              }

          }
   

    const fieldExistsDispName = await templateFieldService.findOne({
      fieldDisplayName: fieldDisplayName,
    });

    if (fieldExistsDispName ) {
        throw new ApiError(conflict.code, conflict.message.field_dispname_exists);
      }

   
  
    const templateField = await templateFieldService.create({
        fieldName, 
        fieldDisplayName, 
        order, 
        populateOn, 
        populateType,
        createdBy: req.user._id,
        createdIp: req.ip,
        updatedBy: req.user._id,
        updatedIp: req.ip,
    });
  
    const createdField = await templateFieldService.findById(templateField._id);
    if (!createdField) {
      throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the template Field.`);
    }
  
    // send res
    return res.status(created.code).json(
      new ApiResponse(
        created.code,
        {
          data: createdField,
        },
        `template Field ${created.message.default}`
      )
    );
  });

  exports.getTemplateFieldList = asyncHandler(async (req, res) => {
    const { error } = pageSchema.validate(req.query);
    if (error) {
      throw new ApiError(unprocessableEntity.code, error.details[0].message);
    }
  
    const { limit, skip, search } = req.query;
  
    let filters = {
      status: { $ne: STATUS.deleted },
    };
   
  
    if (search) {
      const regex = new RegExp(`${search}`);
      filters = {
        ...filters,
        name: { $regex: regex, $options: "i" },
      };
    }
  
    const templateFields = await templateFieldService.find(
      filters,
      {},
      {
        limit: limit,
        skip: skip,
        sort: "-createdAt",
      }
    );
  
    const totalCount = await templateFieldService.count(filters);
  
    // send res
    return res.status(success.code).json(
      new ApiResponse(
        success.code,
        {
          data: templateFields,
          count: totalCount,
        },
        `${templateFields ? templateFields.length : 0} Template ${success.message.found}`
      )
    );
  });

  
  exports.getTemplateFieldDetail = asyncHandler(async (req, res) => {
    const templateField = await templateFieldService.findById(req.params.id);
  
    if (!templateField) {
      throw new ApiError(notFound.code, `Template field ${notFound.message.default}`);
    }
    return res.status(success.code).json(new ApiResponse(success.code, { data: templateField }, `Template Field ${success.message.found}`));
  });
  
  exports.updateTemplateField = asyncHandler(async (req, res) => {
 
    const { error } = templateFieldSchema.validate(req.body);
    if (error) {
      
      throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
    }
  
    // Get template data from request body
    const { fieldName, fieldDisplayName, order, populateOn, populateType } = req.body;  
   
    const verifiedTemplateField = req.verifiedTemplateField;

    
  
    // if (verifiedTemplateField.fieldName !== fieldName ) {
    //   const fieldNameExists = await templateFieldService.findOne({ fieldName: fieldName });
     
    //   if (fieldNameExists ) {
    //     throw new ApiError(conflict.code, conflict.message.field_name_exists);
    //   }
    // }
    if (verifiedTemplateField.order != order ) {
      const fieldExistsOrder = await templateFieldService.findOne({ order: order });
     
      if (fieldExistsOrder ) {
        throw new ApiError(conflict.code, conflict.message.field_order_exists);
      }
    }

    if (verifiedTemplateField.populateOn !== populateOn ) {
      if(populateType !=='Y' && populateOn && fieldName){
      const fieldExistsPopOn = await templateFieldService.findOne({ populateOn: populateOn, fieldName:fieldName });

        if (fieldExistsPopOn ) {
          throw new ApiError(conflict.code, conflict.message.field_populateon_exists);
        }

      }
     
    
    }
    if (verifiedTemplateField.fieldDisplayName !== fieldDisplayName ) {
      const fieldExistsDispName = await templateFieldService.findOne({ fieldDisplayName: fieldDisplayName });
     
      if (fieldExistsDispName ) {
        throw new ApiError(conflict.code, conflict.message.field_dispname_exists);
      }
    }
    
   
  
    // create template field object - entry in db
    const templateField = await templateFieldService.findByIdAndUpdate(verifiedTemplateField._id, {
        fieldName, 
        fieldDisplayName, 
        order, 
        populateOn, 
        populateType,
        updatedBy: req.user._id,
        updatedIp: req.ip,
    });
  
    // check for user creation
    const updatedTempField = await templateFieldService.findById(templateField._id);
    if (!updatedTempField) {
      throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the Template Field.`);
    }
  
    
   
  
    // send res
    return res.status(success.code).json(
      new ApiResponse(
        success.code,
        {
          data: updatedTempField,
        },
        `Template Field ${success.message.updated}`
      )
    );
  });

  exports.updateTemplateFieldStatus = asyncHandler(async (req, res) => {
    // Disabling User with status 2
    const verifiedTemplateField = req.verifiedTemplateField;
  
    let status = STATUS.inactive;

    if (verifiedTemplateField.status === STATUS.inactive) {
      status = STATUS.active;
    }
  
    const temField = await templateFieldService.findByIdAndUpdate(verifiedTemplateField._id, {
      status,
    });
  
    // send res
    return res.status(success.code).json(new ApiResponse(success.code, {}, `Template Field ${success.message.updated}`));
  });


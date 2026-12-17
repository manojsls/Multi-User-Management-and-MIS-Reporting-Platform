const asyncHandler = require("../../../utils/asyncHandler");
const ApiResponse = require("../../../utils/ApiResponse");
const ApiError = require("../../../utils/ApiError");
const BaseService = require('../../services/BaseService');
const District = require('../../models/districts.model');

const { STATUS } = require("../../../config/constants");
const { unprocessableEntity, success, notFound, created } = require("../../../config/responseMessages");
const { pageSchema, districtSchema } = require("../../validationSchema/backend/general.schema");

const districtService = new BaseService(District);

exports.getDistricts = asyncHandler(async (req, res) => {
  const { error } = pageSchema.validate(req.params);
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

  const districts = await districtService.find(
    filters,
    {},
    {
      limit: limit,
      skip: skip,
    }
  );

  const totalCount = await districtService.count(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: districts,
        count: totalCount,
      },
      `Districts ${success.message.found}`
    )
  );
});

exports.getAllDistricts = asyncHandler(async (req, res) => {
  const stateId = req.params.stateId;

  let filters = {
    state: stateId,
    status: { $ne: STATUS.deleted },
  };

  const districts = await districtService.find(filters);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: districts,
      },
      `Districts ${success.message.found}`
    )
  );
});

exports.getDistrictDetails = asyncHandler(async (req, res) => {
  const districtId = req.params.id;

  const district = await districtService.findById(districtId);
  if (!district) {
    throw new ApiError(notFound.code, notFound.message.default);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: district,
      },
      `District ${success.message.found}`
    )
  );
});

exports.createDistrict = asyncHandler(async (req, res) => {
  const { error } = districtSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { name, latitude, longitude, pincode, state, country } = req.body;

  const district = await districtService.create({
    name,
    latitude,
    longitude,
    pincode,
    state,
    country
  });

  // check for state creation
  const createdDistrict = await districtService.findById(district._id);
  if (!createdDistrict) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.create_error} the district.`);
  }

  return res.status(created.code).json(
    new ApiResponse(
      created.code,
      {
        data: createdDistrict,
      },
      `District ${created.message.default}`
    )
  );
});

exports.updateDistrict = asyncHandler(async (req, res) => {
  // Validate company data
  const { error } = districtSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message, error.details);
  }

  // Get user data from request body
  const { name, latitude, longitude, pincode, state, country } = req.body;

  // create user object - entry in db
  const district = await districtService.findByIdAndUpdate(req.verifiedDistrict._id, {
    name, latitude, longitude, pincode, state, country
  });

  // check for state Updation
  const updatedDistrict = await districtService.findById(district._id);
  if (!updatedDistrict) {
    throw new ApiError(internalServerError.code, `${internalServerError.message.update_error} the district.`);
  }

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: updatedDistrict,
      },
      `District ${success.message.updated}`
    )
  );
});

exports.updateDistrictStatus = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const verifiedDistrict = req.verifiedDistrict;

  let status = STATUS.inactive;
  if (verifiedDistrict.status === STATUS.inactive) {
    status = STATUS.active;
  }

  const district = await districtService.findByIdAndUpdate(verifiedDistrict._id, {
    status
  });

  // send res
  return res.status(success.code).json(
    new ApiResponse(success.code, {}, `District ${success.message.updated}`)
  );
});

exports.deleteDistrict = asyncHandler(async (req, res) => {
  // Disabling User with status 2
  const district = await districtService.findByIdAndUpdate(req.verifiedDistrict._id, {
    status: STATUS.deleted
  });

  // send res
  return res.status(success.code).json(
    new ApiResponse(success.code, {}, `District ${success.message.removed}`)
  );
});


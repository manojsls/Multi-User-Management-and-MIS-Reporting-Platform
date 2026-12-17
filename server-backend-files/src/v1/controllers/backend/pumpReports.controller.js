const { default: mongoose } = require("mongoose");
const asyncHandler = require("../../../utils/asyncHandler");
const ApiResponse = require("../../../utils/ApiResponse");
const ApiError = require("../../../utils/ApiError");
const BaseService = require('../../services/BaseService');
const Transaction = require('../../models/transactions.model');

const { unprocessableEntity, success, notFound } = require("../../../config/responseMessages");
const { pumpReportSchema } = require("../../validationSchema/backend/general.schema");

const transactionService = new BaseService(Transaction);

exports.getDetailedPumpReport = asyncHandler(async (req, res) => {
  const { error, value } = pumpReportSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { dispenserId, startDate, endDate, limit, skip } = value;

  let filter = {
    dispenser: dispenserId,
    fuelingStopTime: {
      $gte: new Date(new Date(startDate).setHours(0, 0, 0, 0)),
      $lt: new Date(new Date(endDate).setHours(23, 59, 59, 999)),
    },
  };

  const transactions = await transactionService.find(
    filter,
    {},
    {
      populate: [
        {
          path: "product",
          select: "name",
        },
        {
          path: 'dispenser',
          select: 'bowserNo'
        }
      ],
      sort: "-fuelingStopTime",
      skip,
      limit,
    }
  );

  const totalCount = await transactionService.count(filter);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        totalCount: totalCount
      },
      `Dispenser Detailed Transaction Data ${success.message.found}`
    )
  );
});

exports.getSummaryPumpReport = asyncHandler(async (req, res) => {
  const { error, value } = pumpReportSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { dispenserId, startDate, endDate, limit, skip } = value;
  let filter = [
    {
      $match: {
        dispenser: { $eq: new mongoose.Types.ObjectId(dispenserId) },
        fuelingStopTime: {
          $gte: new Date(new Date(startDate).setHours(0, 0, 0, 0)),
          $lt: new Date(new Date(endDate).setHours(23, 59, 59, 999)),
        },
      },
    },
    {
      $group: {
        _id: {
          $dateToString: { format: "%Y-%m-%d", date: "$fuelingStopTime", timezone: "+05:30" },
        },
        totalAmount: { $sum: "$totalAmount" },
        deliveredQuantity: { $sum: "$deliveredQuantity" },
        unitPrice: { $last: "$unitPrice" },
        product: { $last: "$product" },
      },
    },
    {
      $lookup: {
        from: "productmasters",
        localField: "product",
        foreignField: "_id",
        as: "productDetails",
      },
    },
    {
      $unwind: "$productDetails",
    },
    {
      $project: {
        _id: 1,
        totalAmount: 1,
        deliveredQuantity: 1,
        unitPrice: 1,
        "productDetails.name": 1,
      },
    },
    {
      $sort: { _id: -1 },
    },
    {
      $skip: parseInt(skip),
    },
    {
      $limit: parseInt(limit),
    },
  ];

  const transactions = await transactionService.findWithAggregate(filter);

  let totalFilter = [
    {
      $match: {
        dispenser: { $eq: new mongoose.Types.ObjectId(dispenserId) },
        fuelingStopTime: { $gte: new Date(startDate), $lte: new Date(endDate) },
      },
    },
    {
      $group: {
        _id: {
          $dateToString: { format: "%Y-%m-%d", date: "$fuelingStopTime", timezone: "+05:30" },
        },
      },
    },
    { $count: "totalCount" },
  ];

  const totalRowCount = await transactionService.findWithAggregate(totalFilter);

  const totalCount = totalRowCount.length > 0 ? totalRowCount[0]["totalCount"] : 0;

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
        totalCount: totalCount
      },
      `Tank Inventery Report ${success.message.found}`
    )
  );
});

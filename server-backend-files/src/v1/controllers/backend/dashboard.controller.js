const { default: mongoose } = require("mongoose");
const asyncHandler = require("../../../utils/asyncHandler");
const ApiResponse = require("../../../utils/ApiResponse");
const ApiError = require("../../../utils/ApiError");
const BaseService = require("../../services/BaseService");
const Transaction = require("../../models/transactions.model");

const { unprocessableEntity, success, notFound } = require("../../../config/responseMessages");
const {
  franchisePageSchema,
  salesDataSchema,
  getGraphDataSchema,
} = require("../../validationSchema/backend/general.schema");

const transactionService = new BaseService(Transaction);

exports.getSalesData = asyncHandler(async (req, res) => {
  const { error, value } = salesDataSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, transactionDate } = value;

  let filter = [
    {
      $match: {
        franchise: { $eq: new mongoose.Types.ObjectId(franchiseId) },
        fuelingStopTime: {
          $gte: new Date(new Date(transactionDate).setHours(0, 0, 0, 0)),
          $lt: new Date(new Date(transactionDate).setHours(23, 59, 59, 999)),
        },
      },
    },
    {
      $group: {
        _id: {
          $dateToString: { format: "%Y-%m-%d", date: "$fuelingStopTime", timezone: "+05:30" },
        },
        totalQuantity: { $sum: "$deliveredQuantity" },
        totalTransactions: { $sum: 1 },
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
        totalQuantity: 1,
        totalTransactions: 1,
        "productDetails.name": 1,
        "productDetails.shortName": 1,
      },
    },
  ];

  const salesData = await transactionService.findWithAggregate(filter);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: salesData,
      },
      `Dispenser Sales Data ${success.message.found}`
    )
  );
});

exports.getRecentTransactions = asyncHandler(async (req, res) => {
  const { error, value } = franchisePageSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, limit, skip } = value;
  let filter = {
    franchise: franchiseId,
  };

  const transactions = await transactionService.find(
    filter,
    {
      fuelingStopTime: 1,
      product: 1,
      dispenser: 1,
      asset: 1,
      unitPrice: 1,
      deliveredQuantity: 1,
      presetQuantity: 1,
      totalAmount: 1,
    },
    {
      populate: [
        {
          path: "product",
          select: "name",
        },
        {
          path: 'dispenser',
          select: 'bowserNo'
        },
        {
          path: 'asset',
          select: 'assetNo assetRegNo assetType'
        }
      ],
      sort: "-fuelingStopTime",
      limit: limit,
    }
  );

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
      },
      `Recent Transactions ${success.message.found}`
    )
  );
});

exports.getTransactionsGraphData = asyncHandler(async (req, res) => {
  const { error, value } = getGraphDataSchema.validate(req.body);
  if (error) {
    throw new ApiError(unprocessableEntity.code, error.details[0].message);
  }

  const { franchiseId, startDate, endDate } = value;

  let interval = "day";
  const diffInDays = (new Date(endDate) - new Date(startDate)) / (1000 * 60 * 60 * 24);
  if (diffInDays >= 365) {
    interval = "year";
  } else if (diffInDays >= 75) {
    interval = "month";
  } else if (diffInDays >= 20) {
    interval = "week";
  }

  const pipeline = [
    {
      $match: {
        franchise: new mongoose.Types.ObjectId(franchiseId),
        fuelingStopTime: {
          $gte: new Date(new Date(startDate).setHours(0, 0, 0, 0)),
          $lt: new Date(new Date(endDate).setHours(23, 59, 59, 999)),
        },
      },
    },
    {
      $group: {
        _id: {
          timeBucket: {
            $dateTrunc: {
              date: "$fuelingStopTime",
              timezone: "+05:30",
              unit: interval,
              binSize: 1,
            },
          },
        },
        totalQuantity: { $sum: "$deliveredQuantity" },
        totalAmount: { $sum: "$totalAmount" },
      },
    },
    { $sort: { "_id.timeBucket": 1 } },
  ];

  const transactions = await transactionService.findWithAggregate(pipeline);

  // send res
  return res.status(success.code).json(
    new ApiResponse(
      success.code,
      {
        data: transactions,
      },
      `Transaction Graph Data ${success.message.found}`
    )
  );
});

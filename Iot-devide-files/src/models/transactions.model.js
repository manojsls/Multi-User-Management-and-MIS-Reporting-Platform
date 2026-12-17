const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const companySchema = new Schema({
    companyId: { type: Schema.Types.ObjectId},
    companyName: { type: String },
    companyType: { 
      type: String, 
      enum: [0, 1, 2], // 0:None, 1: CustomerOutlet, 2: FranchiseOutlet
      default: 0 
    }
});

const transactionsSchema = new Schema({
    company: companySchema,
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    dispenser: { type: Schema.Types.ObjectId, ref: "Dispenser" },
    pumpNo: Number,
    nozzleNo: Number,
    product: { type: Schema.Types.ObjectId, ref: "ProductMaster" },
    productPrice: { type: Schema.Types.ObjectId, ref: "ProductPrice" }, 
    asset: { type: Schema.Types.ObjectId, ref: "Assets" },
    assetNo: String,
    assetTagId: String,
    vendorEmail: { type: String, lowercase: true, trim: true },
    assetOrderId: String, 
    orderId: String, 
    deliveryDate: Date,
    orderDate: Date,
    localId: Number,
    transactionNo: String,
    transactionOnlyNo: String,
    receiptNo: String,
    fuelingStartTime: Date,
    fuelingStopTime: Date,
    presetQuantity: Number,
    deliveredQuantity: Number,
    unitPrice: Number,
    currency: String,
    totalAmount: Number,
    initialTotalizer: Number,
    finalTotalizer: Number,
    dataPosted: {
        type: Number,
        enum: [0, 1], // 0: Not posted, 1: Posted
        default: 0
    },
    dataPostedOnServer: {
        type: Number,
        enum: [0, 1], // 0: Not posted, 1: Posted
        default: 0
    },
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('Transaction', transactionsSchema);

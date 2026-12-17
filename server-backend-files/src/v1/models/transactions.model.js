const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const transactionsSchema = new Schema({
    company: { type: Schema.Types.ObjectId, ref: "User" },
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    dispenser: { type: Schema.Types.ObjectId, ref: "Dispenser" },
    pumpNo: Number,
    nozzleNo: Number,
    product: { type: Schema.Types.ObjectId, ref: "ProductMaster" },
    productPrice: { type: Schema.Types.ObjectId, ref: "ProductPrice" }, 
    asset: { type: Schema.Types.ObjectId, ref: "Asset" },
    assetNo: String,
    assetTagId: String,
    vendorEmail: { type: String, lowercase: true, trim: true },
    assetOrderId: { type: Schema.Types.ObjectId, ref: "AssetOrder" },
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
    uploadedFrom:  {
        type: String,
        enum: ['direcrt', 'cron', 'othercrom'],
        default: 'direcrt'
    },
    createdBy: { type: Schema.Types.ObjectId, ref: "User" },
    createdIp: String,
    updatedBy: { type: Schema.Types.ObjectId, ref: "User" },
    updatedIp: String,
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('Transaction', transactionsSchema);

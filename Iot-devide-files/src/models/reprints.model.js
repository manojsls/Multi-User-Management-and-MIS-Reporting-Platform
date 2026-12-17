const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const reprintsSchema = new Schema({
    transactionId: { type: Schema.Types.ObjectId, ref: "Transaction" },
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    dispenser: { type: Schema.Types.ObjectId, ref: "Dispenser" },
    asset: { type: Schema.Types.ObjectId, ref: "Assets" },
    assetTagId: String,
    deliveredQuantity: Number,
    finalTotalizer: Number,
    initialTotalizer: Number,
    localId: Number,
    status: {
        type: Number,
        enum: [0, 1], // 0: for not print, 1: for print
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('Reprint', reprintsSchema);

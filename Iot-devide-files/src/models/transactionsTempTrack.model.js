const mongoose = require('mongoose');
const Schema = mongoose.Schema;


const transactionsTempTrackSchema = new Schema({
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    addedTrigerTime: String,
    currVariableJsonData: String,
    transactionJsonData: String,
    dataFrom: {
        type: String,
        enum: ["addTempTable", "getTempTable"], 
        default: "addTempTable"
    },
}, {timestamps: true});

module.exports = mongoose.model('TransactionsTempTrack', transactionsTempTrackSchema);

const mongoose = require('mongoose');
const Schema = mongoose.Schema;


const transactionsTempsSchema = new Schema({
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    transactionJsonData: String
}, {timestamps: true});

module.exports = mongoose.model('TransactionsTemp', transactionsTempsSchema);

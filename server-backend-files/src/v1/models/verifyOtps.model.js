const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const verifyOtpsSchema = new Schema({
    phone: Number,
    email: String,
    code: String,
    expiresAt: Date
}, { timestamps: true });

module.exports = mongoose.model('VerifyOtp', verifyOtpsSchema);

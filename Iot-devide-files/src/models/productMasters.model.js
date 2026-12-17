const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const productMastersSchema = new Schema({
    name: { type: String, required: true, trim: true },
    shortName: { type: String, required: true, trim: true },
    description: { type: String, trim: true },
    image: String,
    colorCode: String,
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('ProductMaster', productMastersSchema);

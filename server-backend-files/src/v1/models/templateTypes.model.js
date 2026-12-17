const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const templateTypesSchema = new Schema({
    name: { type: String, required: true, trim: true },
    order: Number,
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('TemplateType', templateTypesSchema);

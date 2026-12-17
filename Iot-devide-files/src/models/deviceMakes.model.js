const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const deviceMakesSchema = new Schema({
    name: String,
    useFor: {
        type: String,
        enum: ["Dispenser", "ATG"],
        default: "Dispenser"
    },
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('DeviceMake', deviceMakesSchema);

const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const dispensersSchema = new Schema({
    company: { type: Schema.Types.ObjectId, ref: "User" },
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    machineId: String,
    bowserNo: String,
    dispenserName: String,
    make: { type: Schema.Types.ObjectId, ref: "DeviceMake" },
    pumpNo: Number,
    nozzleNo: Number,
    volumeThreshold: Number,
    assetVerificationType: {
        type: Number,
        enum: [0, 1, 2], // 0: None, 1: ANPR, 2: RFID
        default: 2
    },
    dsmId: { type: Schema.Types.ObjectId, ref: "User" },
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

module.exports = mongoose.model('Dispenser', dispensersSchema);

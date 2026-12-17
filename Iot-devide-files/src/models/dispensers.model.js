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

const dispensersSchema = new Schema({
    company: companySchema,
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    machineId: String,
    bowserNo: String,
    dispenderName: String,
    make: { type: Schema.Types.ObjectId, ref: "DeviceMake" },
    pumpNo: Number,
    nozzleNo: Number,
    volumeThreshold: Number,
    assetVerificationType: {
        type: Number,
        enum: [0, 1, 2], // 0: None, 1: ANPR, 2: RFID
        default: 2
    },
    suspendCountTriger: Number,
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('Dispenser', dispensersSchema);

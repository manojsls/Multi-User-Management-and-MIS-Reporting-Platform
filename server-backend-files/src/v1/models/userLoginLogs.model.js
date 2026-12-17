const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const userLoginLogsSchema = new Schema({
	userId: { type: Schema.Types.ObjectId, ref: "User" },
    token: String,
    loginStatus: { type: String, enum: ["Logout", "Login"], default: "Logout" },
    userFrom: { type: String, enum: ["Web", "App"], default: "Web" },
    createdBy: { type: Schema.Types.ObjectId, ref: "User" },
    createdIp: String,
    createdDate:  Date,
    updatedBy: { type: Schema.Types.ObjectId, ref: "User" },
    updatedIp: String,
    updatedDate: Date,
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('UserLoginLog', userLoginLogsSchema);

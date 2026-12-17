const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const districtsSchema = new Schema({
    name: String,
	latitude: String,
    longitude: String,
    pincode: String,
    state: { type: Schema.Types.ObjectId, ref: "State" },
    country: { type: Schema.Types.ObjectId, ref: "Country" },
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('District', districtsSchema);

const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const statesSchema = new Schema({
    stateId: Number,
    name: String,
    stateCode: String,
    type: String,
	latitude: String,
    longitude: String,
    country: { type: Schema.Types.ObjectId, ref: "Country" },
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('State', statesSchema);

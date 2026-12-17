const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const countriesSchema = new Schema({
    countryId: Number,
    name: String,
    iso2: String,
    iso3: String,
	numericCode: Number,
    phoneCode: Number,
    capital: String,
    region: String,
    latitude: String,
    longitude: String,
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('Country', countriesSchema);

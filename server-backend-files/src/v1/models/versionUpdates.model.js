const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const updatedFileSchema = new Schema({
    url: String,
    dir: String,
});

const versionUpdatesSchema = new Schema({
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    version: String,
    runNPMInstall: { type: Boolean, default: false },
    files: [updatedFileSchema]

}, { timestamps: true });

module.exports = mongoose.model('VersionUpdate', versionUpdatesSchema);

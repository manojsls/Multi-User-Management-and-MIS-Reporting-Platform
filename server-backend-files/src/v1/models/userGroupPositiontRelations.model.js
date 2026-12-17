const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const parentsLabelsSchema = new Schema({
    parentId: { type: Schema.Types.ObjectId, ref: "User" },
    parentLabel: {
        type: Number,
        enum: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22],
        default: 1
    }
});

const userGroupPositiontRelationsSchema = new Schema({
	userId: { type: Schema.Types.ObjectId, ref: "User" },
    positionId: { type: Schema.Types.ObjectId, ref: "User" },
    positionLabel: {
        type: Number,
        enum: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22],
        default: 1
    },
    positionLabelName: {
        type: String,
        enum: ["Company", "Structure 1", "Structure 2", "Structure 3", "Structure 4", "Structure 5", "Structure 6", "Structure 7", "Structure 8", "Structure 9", "Structure 10", "Structure 11", "Structure 12", "Structure 13", "Structure 14", "Structure 15", "Structure 16", "Structure 17", "Structure 18", "Structure 19", "Structure 20", "Franchisee/Customer"],
        default: "Company"
    },
    postingStatus: {
        type: String,
        enum: ["C","O"],            //C-Current posting, O-Old posting
        default: "C"
    },
    positioParentsDetails: [parentsLabelsSchema],
    postingStartDate:  Date,
    postingEndDate:  Date,
    createdBy: { type: Schema.Types.ObjectId, ref: "User" },
    createdIp: String,
    createdDate: Date,
    updatedBy: { type: Schema.Types.ObjectId, ref: "User" },
    updatedIp: String,
    updatedDate: Date
}, {timestamps: true});

module.exports = mongoose.model('UserGroupPositiontRelation', userGroupPositiontRelationsSchema);

const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const fourthModulesSchema = new Schema({
    moduleId : Number,
    moduleName : String,
    moduleDisplayName : String,
    moduleOrders : Number,
    viewData: { type: String, enum: ["Y", "N"], default: "N" },
    addData: { type: String, enum: ["Y", "N"], default: "N" },
    editData: { type: String, enum: ["Y", "N"], default: "N" },
    deleteData: { type: String, enum: ["Y", "N"], default: "N" },
    downloadData: { type: String, enum: ["Y", "N"], default: "N" }
});

const thirdModulesSchema = new Schema({
    moduleId : Number,
    moduleName : String,
    moduleDisplayName : String,
    moduleOrders : Number,
    viewData: { type: String, enum: ["Y", "N"], default: "N" },
    addData: { type: String, enum: ["Y", "N"], default: "N" },
    editData: { type: String, enum: ["Y", "N"], default: "N" },
    deleteData: { type: String, enum: ["Y", "N"], default: "N" },
    downloadData: { type: String, enum: ["Y", "N"], default: "N" },
    fourthData: [fourthModulesSchema]
});

const secondModulesSchema = new Schema({
    moduleId : Number,
    moduleName : String,
    moduleDisplayName : String,
    moduleOrders : Number,
    viewData: { type: String, enum: ["Y", "N"], default: "N" },
    addData: { type: String, enum: ["Y", "N"], default: "N" },
    editData: { type: String, enum: ["Y", "N"], default: "N" },
    deleteData: { type: String, enum: ["Y", "N"], default: "N" },
    downloadData: { type: String, enum: ["Y", "N"], default: "N" },
    thirdData: [thirdModulesSchema]
});

const firstModulesSchema = new Schema({
    moduleId : Number,
    moduleName : String,
    moduleDisplayName : String,
    moduleOrders : Number,
    viewData: { type: String, enum: ["Y", "N"], default: "N" },
    addData: { type: String, enum: ["Y", "N"], default: "N" },
    editData: { type: String, enum: ["Y", "N"], default: "N" },
    deleteData: { type: String, enum: ["Y", "N"], default: "N" },
    downloadData: { type: String, enum: ["Y", "N"], default: "N" },
    secondData: [secondModulesSchema]
});

const userPermissionsSchema = new Schema({
    userId: { type: Schema.Types.ObjectId, ref: "User" },
    moduleId: Number,
    moduleName: String,
	moduleDisplayName: String,
    moduleOrders: Number,
    moduleIcone: String,
    viewData: { type: String, enum: ["Y", "N"], default: "N" },
    addData: { type: String, enum: ["Y", "N"], default: "N" },
    editData: { type: String, enum: ["Y", "N"], default: "N" },
    deleteData: { type: String, enum: ["Y", "N"], default: "N" },
    downloadData: { type: String, enum: ["Y", "N"], default: "N" },
    firstData: [firstModulesSchema],
    createdBy: { type: Schema.Types.ObjectId, ref: "User" },
    createdIp: String,
}, {timestamps: true});

module.exports = mongoose.model('UserPermission', userPermissionsSchema);

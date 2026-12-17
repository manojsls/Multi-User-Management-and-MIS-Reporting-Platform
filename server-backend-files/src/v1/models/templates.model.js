const mongoose = require("mongoose");
const Schema = mongoose.Schema;

const fieldsData = new Schema({
  fieldId: { type: Schema.Types.ObjectId, ref: "TemplateField" },
  order: Number,
});

const templates = new Schema(
  {
    company: { type: Schema.Types.ObjectId, ref: "User" },
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    templateName: String,
    templateType: { type: Schema.Types.ObjectId, ref: "TemplateType" },
    templateFields: [fieldsData],
    templateFor: { 
        type: Number, 
        enum: [0, 1],   // 0: Master Template, 1: User Template
        default: 0 
    },
    createdBy: { type: Schema.Types.ObjectId, ref: "User" },
    createdIp: String,
    updatedBy: { type: Schema.Types.ObjectId, ref: "User" },
    updatedIp: String,
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
  },
  { timestamps: true }
);

module.exports = mongoose.model("Template", templates);

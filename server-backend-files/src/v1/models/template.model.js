const mongoose = require("mongoose");
const Schema = mongoose.Schema;

const fieldsData = new Schema({
  templateId: { type: Schema.Types.ObjectId, ref: "TemplateField" },
  order: Number,
});

const templatesSchema = new Schema(
  {
    userId: { type: Schema.Types.ObjectId, ref: "User" },
    userName: { type: String, trim: true },
    templateFor: {
      type: Number,
      enum: [0, 1], // 0: Master Template, 1: User Template
      default: 0,
    },
    templateName: { type: String, trim: true },
    templateType: { type: Schema.Types.ObjectId, ref: "TemplateType" },
    templateTypeName: { type: String, required: true, trim: true },
    templateFields: [fieldsData],

    createdBy: { type: Schema.Types.ObjectId, ref: "User" },
    updatedBy: { type: Schema.Types.ObjectId, ref: "User" },
    createdIp: String,
    updatedIp: String,
    status: {
      type: Number,
      enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
      default: 1,
    },
  },
  { timestamps: true }
);

module.exports = mongoose.model("template", templatesSchema);

const mongoose = require("mongoose");
const Schema = mongoose.Schema;

const templateFieldsSchema = new Schema(
  {
    populateType: { type: String, enum: ["N", "Y"], default: "N" },
    populateOn: { type: String, trim: true },
    fieldName: { type: String, required: true, trim: true },
    fieldDisplayName: { type: String, required: true, trim: true },
    order: Number,
    status: {
      type: Number,
      enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
      default: 1,
    },
  },
  { timestamps: true }
);

module.exports = mongoose.model("TemplateField", templateFieldsSchema);

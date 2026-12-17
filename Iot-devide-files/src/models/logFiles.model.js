const mongoose = require("mongoose");
const Schema = mongoose.Schema;

const companySchema = new Schema({
  companyId: { type: Schema.Types.ObjectId},
  companyName: { type: String },
  companyType: { 
    type: String, 
    enum: [0, 1, 2], // 0:None, 1: CustomerOutlet, 2: FranchiseOutlet
    default: 0 
  }
});

const logFilesSchema = new Schema(
  {
    company: companySchema,
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    file_name: String,
    dataPosted: {
      type: Number,
      enum: [0, 1], // 0: Not posted, 1: Posted
      default: 0
    },
    status: {
      type: Number,
      enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
      default: 1,
    },
  },
  { timestamps: true }
);

module.exports = mongoose.model("LogFile", logFilesSchema);

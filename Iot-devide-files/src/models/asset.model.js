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

const assetSchema = new Schema({
  company: companySchema,
  franchise: { type: Schema.Types.ObjectId, ref: "User" },
  assetNo: { type: String, required: true },
  registrationYear: { type: Number, required: true },
  assetType: { type: String, required: true },
  vendorName: { type: String, trim: true },
  vendorEmail: { type: String, lowercase: true, trim: true },
  vendorPhone: { type: Number, maxlength: 10, trim: true },
  dailyLimit: { type: Number },
  monthlyLimit: { type: Number },
  adhocLimit: { type: Number },
  tagId: { type: String, required: true },
  createdBy: { type: Schema.Types.ObjectId, ref: "User" },
  createdIp: String,
  updatedBy: { type: Schema.Types.ObjectId, ref: "User" },
  updatedIp: String,
  status: {
    type: Number,
    enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
    default: 1,
  },
},
{ timestamps: true });

module.exports = mongoose.model("Asset", assetSchema);

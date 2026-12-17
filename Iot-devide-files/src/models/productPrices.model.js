const mongoose = require('mongoose');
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

const productPriceSchema = new Schema({
    company: companySchema,
    franchise: { type: Schema.Types.ObjectId, ref: "User" },
    product: { type: Schema.Types.ObjectId, ref: "ProductMaster" },
    price: { type: Number, required: true, trim: true },
    currency: { type: String, required: true, trim: true },
    addUpdateType: { 
        type: Number, 
        enum: [1, 2, 3, 4], //1-Dynemic, 2-Manual, 3-App, 4-Franchise user app
        default: 1 
    },
    addDate: Date,
    addDateTime: Number,
    response: { type: String, trim: true },
    status: {
        type: Number,
        enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
        default: 1
    }
}, {timestamps: true});

module.exports = mongoose.model('ProductPrice', productPriceSchema);
const mongoose = require('mongoose');
const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');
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

const addressSchema = new Schema({
  state: { type: Schema.Types.ObjectId, ref: "State" },
  district: { type: Schema.Types.ObjectId, ref: "District" },
  city: String,
  pincode: Number,
  address: String
});

const alertsSchema = new Schema({
  sms: { type: Boolean, default: false },
  email: { type: Boolean, default: false },
  notification: { type: Boolean, default: false }
});

const subscriptionSchema = new Schema({
  fromDate: Date,
  toDate: Date,
  gracePeriod: Number
});

const userSchema = new Schema({
  company: companySchema,
  name: { type: String, required: true, trim: true },
  shortName: { type: String },
  contactPersonName: { type: String, trim: true },
  email: { type: String, required: true, unique: [true, 'Email Id is already in use with another user'], lowercase: true, trim: true },
  emailVerify: { type: String, enum: ["Y", "N"], default: "N" },
  phone: { type: Number, required: true, maxlength: 10, trim: true },
  phoneVerify: { type: String, enum: ["Y", "N"], default: "N" },
  password: { type: String, required: [true, 'Password is required'], trim: true },
  refreshToken: { type: String },
  sapcode: { type: Number },
  latitude: { type: String },
  longitude: { type: String },
  alternateSapcode: { type: Number },
  logo: { type: String },
  userType: {
    type: Number,
    enum: [0, 1, 2, 3, 4], // 0: Super User, 1: Company, 2: Structure, 3: Franchisee/Customer, 4: User Group
    default: 3
  },
  initialTransactionNo: Number,
  address: addressSchema,
  alerts: alertsSchema,
  subscription: subscriptionSchema,
  printerAddress: [String],
  lastLoginIp:  String,
  lastLoginDate: Date,
  lastUsedTankId: String,
  status: {
    type: Number,
    enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
    default: 1
  }
}, { timestamps: true });

userSchema.pre("save", async function (next) {
  //if (!this.isModified("password")) return next(); 
  //this.password = await bcrypt.hash(this.password, 10);
  next();
});

userSchema.methods.isPasswordCorrect = async function(password) {
  return await bcrypt.compare(password, this.password);
}

userSchema.methods.generateAccessToken = function() {
  return jwt.sign(
    {
      _id: this._id,
      email: this.email,
      name: this.name
    },
    process.env.ACCESS_TOKEN_SECRET,
    {
      expiresIn: process.env.ACCESS_TOKEN_EXPIRY
    }
  );
}

userSchema.methods.generateRefreshToken = function() {
  return jwt.sign(
    {
      _id: this._id,
    },
    process.env.REFRESH_TOKEN_SECRET,
    {
      expiresIn: process.env.REFRESH_TOKEN_EXPIRY
    }
  );
}

module.exports = mongoose.model('User', userSchema);
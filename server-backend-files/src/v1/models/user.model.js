const mongoose = require('mongoose');
const bcrypt = require('bcrypt');
const jwt = require('jsonwebtoken');

const State = require('./states.model');
const District = require('./districts.model');

const Schema = mongoose.Schema;

const parentsSchema = new Schema({
  parentId: { type: Schema.Types.ObjectId, ref: "User" },
  parentLabel: {
      type: Number,
      enum: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22],
      default: 1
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
})

const subscriptionSchema = new Schema({
  fromDate: Date,
  toDate: Date,
  gracePeriod: Number
})

const userSchema = new Schema({
  name: { type: String, required: true, trim: true },
  shortName: { type: String },
  contactPersonName: { type: String, trim: true },
  email: { type: String, required: true, unique: [true, 'Email Id is already in use with another user'], lowercase: true, trim: true },
  emailOTP: { type: Number },
  emailVerify: { type: String, enum: ["Y", "N"], default: "Y" },
  phone: { type: Number, required: true, maxlength: 10, trim: true },
  phoneVerify: { type: String, enum: ["Y", "N"], default: "Y" },
  password: { type: String, required: [true, 'Password is required'], trim: true },
  refreshToken: { type: String },
  sapcode: { type: String },
  alternateSapcode: { type: Number },
  logo: { type: String },
  latitude: { type: String },
  longitude: { type: String },
  userType: {
    type: Number,
    enum: [0, 1, 2, 3, 4, 5], // 0: Super User, 1: Company, 2: Structure, 3: Franchisee/Customer, 4: User Group, 5: DSM 
    default: 3
  },
  parentsDetails: [parentsSchema],
  ownLabel: {
      type: Number,
      enum: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24],
      default: 0
  },
  userFor: {
      type: Number,
      enum: [0, 1, 2, 3], // 0:None, 1: Company, 2: Structure, 3: Franchisee/Customer
      default: 0
  },
  initialTransactionNo: Number,
  address: addressSchema,
  alerts: alertsSchema,
  subscription: subscriptionSchema,
  printerAddress: [String],
  lastLoginIp:  String,
  lastLoginDate: Date,
  createdBy: { type: Schema.Types.ObjectId, ref: "User" },
  updatedBy: { type: Schema.Types.ObjectId, ref: "User" },
  status: {
    type: Number,
    enum: [0, 1, 2, 3], // 0: Inavtive, 1: Active, 2: Banned, 3: Deleted
    default: 1
  }
}, { timestamps: true });

userSchema.pre("save", async function (next) {
  if (!this.isModified("password")) return next(); 

  this.password = await bcrypt.hash(this.password, 10);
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
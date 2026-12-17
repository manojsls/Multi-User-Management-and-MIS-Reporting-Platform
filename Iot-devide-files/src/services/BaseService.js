const Country = require("../models/countries.model");
const DeviceMake = require("../models/deviceMakes.model");
const Dispenser = require("../models/dispensers.model");
const District = require("../models/districts.model");
const LogFile = require("../models/logFiles.model");
const ProductMaster = require("../models/productMasters.model");
const ProductPrice = require("../models/productPrices.model");
const State = require("../models/states.model");
const Transaction = require("../models/transactions.model");
const TransactionsTemp = require("../models/transactionsTemps.model");

const User = require("../models/user.model");

class BaseService {
  constructor(model) {
    this.model = model;
  }

  async findOne(filter = {}, projection = {}, options = {}) {
    return await this.model.findOne(filter, projection, options);
  }

  async findById(id) {
    return await this.model.findById(id);
  }

  async findByIdAndUpdate(id, update) {
    return await this.model.findByIdAndUpdate(id, update, { new: true });
  }

  async find(filter = {}, projection = {}, options = {}) {
    return await this.model.find(filter, projection, options);
  }

  async count(filter = {}) {
    return await this.model.countDocuments(filter);
  }

  async create(data) {
    return await this.model.create(data);
  }

  async delete(filter) {
    return await this.model.deleteMany(filter);
  }

  async findByIdAndDelete(id) {
    return await this.model.findByIdAndDelete(id);
  }
  
  async findWithAggregate(pipeline = []) {
    return await this.model.aggregate(pipeline);
  }
}

module.exports = BaseService;

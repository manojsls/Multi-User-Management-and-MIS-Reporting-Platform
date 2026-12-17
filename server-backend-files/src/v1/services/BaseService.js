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

  async findByIdAndUpdateArray(id, update, arrayFilter) {
    return await this.model.findByIdAndUpdate(id, update, arrayFilter);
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

  async updateMany(filter, update, options = { new: true }) {
    return await this.model.updateMany(filter, update, options)
  }

  async delete(filter) {
    return await this.model.deleteMany(filter);
  }

  async findByIdAndDelete(id) {
    return await this.model.findByIdAndDelete(id);
  }

  async findWithAggregate(pipeline) {
    return await this.model.aggregate(pipeline);
  }
}

module.exports = BaseService;

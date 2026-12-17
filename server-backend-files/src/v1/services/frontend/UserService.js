const BaseService = require("../BaseService");
const User = require('../../models/user.model');

class UserService extends BaseService {
  constructor() {
    super(User);
  }

  async findById(id) {
    return await this.model.findById(id).select("-password -refreshToken");
  }

  async findById(id, withCredentials = false) {
    let select = "-password -refreshToken";
    if (withCredentials) {
      select = "";
    }

    return await this.model.findById(id).select(select);
  }
}

module.exports = UserService;

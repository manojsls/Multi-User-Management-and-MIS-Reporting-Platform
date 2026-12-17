const mongoose = require('mongoose');
const Schema = mongoose.Schema;

const fourthMonulesSchema = new Schema({
    moduleId : Number,
    moduleName : String,
    moduleDisplayName : String,
    moduleOrders : Number
});

const thirdMonulesSchema = new Schema({
    moduleId : Number,
    moduleName : String,
    moduleDisplayName : String,
    moduleOrders : Number,
    fourthData: [fourthMonulesSchema]
});

const secondMonulesSchema = new Schema({
    moduleId : Number,
    moduleName : String,
    moduleDisplayName : String,
    moduleOrders : Number,
    thirdData: [thirdMonulesSchema]
});

const firstMonulesSchema = new Schema({
    moduleId: Number,
    moduleName: String,
    moduleDisplayName: String,
    moduleOrders: Number,
    secondData: [secondMonulesSchema]
});

const userModulesSchema = new Schema({
    moduleId: Number,
    moduleName: String,
	moduleDisplayName: String,
    moduleOrders: Number,
    moduleIcone: String,
    firstData: [firstMonulesSchema]
}, {timestamps: true});

module.exports = mongoose.model('UserModule', userModulesSchema);

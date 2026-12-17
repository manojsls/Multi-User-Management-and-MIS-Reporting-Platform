const mongoose = require('mongoose');
const MongoClient = require('mongodb').MongoClient;
const connections = {};

/**
 * create db connection
 * @method
 * @param {String} dbName
 * @returns {Object} db instance 
 */
exports.dbConnection = async function() {
    try {
        const options = {
            //keepAlive: true,
            //useNewUrlParser: true,
            //useUnifiedTopology: true
        };
        mongoose.set("strictQuery", false);
        await mongoose.connect(process.env.MONGODB_URL, options);   //pull connect
        console.log(`MongoDB conected!! DB HOST: ${mongoose.connection.host}`);
        return mongoose.connection;
    } catch (error) {
        console.log("MongoDB connection Failed!!", error);
        return Promise.reject(error);
    }
}

/**
 * create db connection
 * @method
 * @param {String} dbName
 * @returns {Object} db instance 
 */
exports.getInsuranceDbConnection = async function(dbName) {
    if(connections[dbName]) {
        return connections[dbName];
    } else {
        try {
            const options = {
                useNewUrlParser: true,
                useUnifiedTopology: true
            };
            let client = await MongoClient.connect(process.env.MONGODB_INSURANCE_URL, options);
            connections[dbName] = client.db(dbName);
            return connections[dbName];
        } catch (error) {
            return Promise.reject(error);
        }
    }
}

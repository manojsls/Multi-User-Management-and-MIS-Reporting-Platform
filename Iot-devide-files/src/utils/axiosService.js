const axios = require("axios");
const https = require('https');
const internetAvailable = require("internet-available");
class Axios {
  static checkInternetAvailability() {
    // Check internet availability
    return new Promise((resolve, reject) => {
      internetAvailable().then(function(){
        resolve(true);
      }).catch(function(){
        resolve(false);
      });
    });
  }

  static get(url, headers = {}) {
    try {
      // At request level
      const agent = new https.Agent({  
        rejectUnauthorized: false
      });
      axios.defaults.headers.common['Authorization'] = `Bearer ${process.env.ACCESS_TOKEN_FOR_API}`; 
      return axios.get(url, { httpsAgent: agent }, {
        headers: {
          ...headers,
        },
      });
    } catch (error) {
      if (error.code === "ECONNRESET") {
          console.error("Connection reset! Retrying...");
      } else {
          console.error("Error:", error.message);
      }
      return false;
    }
  }

  static post(url, body, headers = {}) {
    try {
      // At request level
      const agent = new https.Agent({  
        rejectUnauthorized: false
      });
      axios.defaults.headers.common['Authorization'] = `Bearer ${process.env.ACCESS_TOKEN_FOR_API}`; 
      return axios.post(url, body, { httpsAgent: agent }, {
        headers: {
          "Content-Type": "application/json",
          ...headers,
        },
      });
    } catch (error) {
      if (error.code === "ECONNRESET") {
          console.error("Connection reset! Retrying...");
      } else {
          console.error("Error:", error.message);
      }
      return false;
    }
  }

  static put(url, body) {
    try {
      // At request level
      const agent = new https.Agent({  
        rejectUnauthorized: false
      });
      axios.defaults.headers.common['Authorization'] = `Bearer ${process.env.ACCESS_TOKEN_FOR_API}`; 
      return axios.put(url, body, { httpsAgent: agent });
    } catch (error) {
      if (error.code === "ECONNRESET") {
          console.error("Connection reset! Retrying...");
      } else {
          console.error("Error:", error.message);
      }
      return false;
    }
  }

  static delete(url) {
    try {
      // At request level
      const agent = new https.Agent({  
        rejectUnauthorized: false
      });
      axios.defaults.headers.common['Authorization'] = `Bearer ${process.env.ACCESS_TOKEN_FOR_API}`; 
      return axios.delete(url, { httpsAgent: agent });
    } catch (error) {
      if (error.code === "ECONNRESET") {
          console.error("Connection reset! Retrying...");
      } else {
          console.error("Error:", error.message);
      }
      return false;
    }
  }

  static xmlpost(url, body, headers = {}) {
    try {
      // At request level
      const agent = new https.Agent({  
        rejectUnauthorized: false
      });
      axios.defaults.headers.common['Authorization'] = `Basic ${process.env.ACCESS_TVT_TOKEN_FOR_API}`; 
      return axios.post(url, body, { httpsAgent: agent }, {
        headers: {
          "Content-Type": "application/xml",
          ...headers,
        },
      });
    } catch (error) {
      if (error.code === "ECONNRESET") {
          console.error("Connection reset! Retrying...");
      } else {
          console.error("Error:", error.message);
      }
      return false;
    }
  }
}

module.exports = Axios;
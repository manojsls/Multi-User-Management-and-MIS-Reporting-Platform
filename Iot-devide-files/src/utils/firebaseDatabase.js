const {initializeApp} = require("firebase/app");
const { getDatabase, ref, onValue, push, set, child, update, remove  } = require("firebase/database");
const {firebaseConfig} = require("../config/commonConstant");

// Initialize Firebase
const firebaseApp = initializeApp(firebaseConfig);

// Initialize Realtime Database and get a reference to the service
const db = getDatabase();

function delay(time) {
  return new Promise(resolve => setTimeout(resolve, time));
}

exports.getContiniousData = async (path, callback = (data) => {}) => {
  const dbRef = ref(db, path);
  onValue(dbRef, (snapshot) => {
    const value = snapshot.val();
    callback(value);
  }, (errorObject) => {
    console.log('The read failed: ' + errorObject.name);
  });
}

exports.getDataFromFirebase = async (updateLink) => {
  const dbRef = ref(db, updateLink);
  let alertsData    = [];
  onValue(dbRef, (snapshot) => { 
    alertsData.push(snapshot.val());
  }, {
    onlyOnce: true
  });
  await delay(3000);
  return alertsData;
}

exports.setDataToFirebase = async (updateLink, updatedData) => {
  const dbRef = ref(db, updateLink);
  if(updatedData){
    update(dbRef, updatedData).then(response => {
    }).catch(error => {
      console.log(error);
    });
  }
  return true;
}
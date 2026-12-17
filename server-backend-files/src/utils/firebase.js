const {initializeApp} = require("firebase/app");
const { getDatabase, ref, onValue, update  } = require("firebase/database");

const { firebaseConfig } = require("../config/constants");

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
    //console.log(value);
    callback(value);
  }, (errorObject) => {
    console.log('The read failed: ' + errorObject.name);
  });
}

exports.getDataFromFirebase = async (updateLink) => {
  const dbRef = ref(db, updateLink);
  let alertsData    = [];
  onValue(dbRef, (snapshot) => { 
    //console.log('Snapsot Val: ', snapshot.val());
    alertsData.push(snapshot.val());
  }, {
    onlyOnce: true
  });

  await delay(3000);
  return alertsData;
}

exports.setDataToFirebase = async (updateLink, updatedData) => {
  const dbRef = ref(db, `${updateLink}`);
  if(updatedData){
    update(dbRef, updatedData).then(response => {
      // console.log(response);
    }).catch(error => {
      console.log(error);
    });
  }
  return true;
}
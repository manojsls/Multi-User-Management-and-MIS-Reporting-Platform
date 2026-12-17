<?php echo $this->extend('Layouts/Listing') ?>

<!-- side menu -->
<?php echo $this->section('sideMenu') ?>
<?= $this->include('Includes/Sidemenu') ?>
<?php echo $this->endSection() ?>
<!-- /side menu -->

<!-- top navigation -->
<?php echo $this->section('topNavigation') ?>
<?= $this->include('Includes/Navigation') ?>
<?php echo $this->endSection() ?>
<!-- /top navigation -->

<!-- page content -->
<?php echo $this->section('pageContent') ?>
<?php $validation = \Config\Services::validation(); ?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content pt-2 content-scroll">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="form-row">
        <div class="col-lg-12 col-12">
          <div class="mb-2">
            <div class="form-row align-items-center mb-3 circleform">
              <div class="col-lg-10 col-md-10 col-9">
                <div class="form-row align-items-center">
                  <div class="col-md-6 col-5">
                    <h5 class="heading_title mb-0">Live Fueling: </h5>
                  </div>

                  <?php if (session('BPCL_GROUP_ID') != '4'): ?>
                    <div class="col-md-6 col-7">
                      <div class="form-group pl-3 mb-0">
                        <form action="<?= $forAction ?>" method="post">
                          <select name="franchiseeId" id="franchiseeId" class="form-control rounded required"
                            onchange="this.form.submit();">
                            <option value="">Select Franchisee</option>
                            <?php if (!empty($franchisees)):
                              // print_r($franchisees); die('hhhhhhh');
                              foreach ($franchisees as $franchisee):
                                // print_r($franchiseeData['id']); die();
                                if (!empty($franchiseeData) && $franchisee['login_id'] == $franchiseeData['login_id']):
                            ?>
                                  <option value="<?= $franchisee['login_id'] ?>" selected>
                                    <?= $franchisee['name'] ?>
                                  </option>
                                <?php
                                else:
                                ?>
                                  <option value="<?= $franchisee['login_id'] ?>">
                                    <?= $franchisee['name'] ?>
                                  </option>
                                <?php
                                endif;
                                ?>
                            <?php endforeach;
                            endif; ?>
                          </select>
                        </form>
                      </div>
                    </div>
                  <?php endif; ?>
                </div>
              </div>

              <div class="col-lg-2 col-md-2 col-3 text-right">
                <a href="<?php echo base_url() . '/dashboard' ?>" class="btn btnsumit">Back</a>
              </div>
            </div>


            <div class="form-row align-items-center mb-3 circleform border-top pt-3">
              <?php if (!empty($dispensers)):
                foreach ($dispensers as $dispenser):
                  if (!empty($dispenser['pumps'])):
                    foreach ($dispenser['pumps'] as $pump):
                      $pumpId = $pump['pump_id'];
                      $suffix = $dispenser['dispenser_id'] . '_' . $pumpId;
              ?>
                      <div class="col-lg-3 col-md-6 col-12">
                        <div class="dispencard" style="background-color: #ffffff;">
                          <div class="status_ac">
                            Status
                            <span class="sta_box active" id="status_<?= $suffix ?>">Active</span>
                          </div>
                          <div class="dispiconbox">
                            <div class="disicon">
                              <img
                                src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/images/dispenser_icon.png"
                                alt="">
                            </div>
                            <div class="dispcontent">
                              <p>Name : <span><?= $dispenser['dispenser_name'] ?></span></p>
                              <p>Pump No : <span><?= $pumpId ?></span></p>
                              <p>Nozzle No : <span id="nozzle_<?= $suffix ?>">123456</span></p>
                              <p>Product : <span id="product_<?= $suffix ?>">Petrol</span></p>
                              <p>Rate (ltr): <span id="rate_<?= $suffix ?>">₹100.00</span></p>
                            </div>
                          </div>
                          <div class="dispen_btns">
                            <div class="dispenbut">Volume ( ltr ) :
                              <span id="volume_<?= $suffix ?>">1000</span>
                            </div>
                            <div class="dispenbut">Amount (Rs) :
                              <span id="amount_<?= $suffix ?>">1000.00</span>
                            </div>
                          </div>

                          <div class="nozzle-btns">
                            <?php
                            foreach ($pump['nozzles'] as $nozzle):
                            ?>
                              <div class="nozzle-item">
                                <img
                                  src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/images/dispenser_icon.png"
                                  alt="" class="nozzle-item-img">

                                <div class="nozzle-overlay" data-toggle="tooltip" data-placement="top" title="Testing not Done Please ensure testing is done before 08:00 AM">
                                  <img src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/images/alarm.gif" alt="">
                                  <!-- <img src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/images/lock.png" alt=""> -->
                                </div>
                              </div>
                            <?php
                            endforeach;
                            ?>
                          </div>
                        </div>
                      </div>
              <?php endforeach;
                  endif;
                endforeach;
              endif; ?>
            </div>


            <!-- /.card-body -->


          </div>
        </div>
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->


<script type="text/javascript">
  $(document).ready(function() {

    <?php if (isset($error)): ?>
      //alertMessageModelPopup('<?php //echo $error; 
                                ?>', 'Error');
    <?php endif; ?>


    // Submit Form on Dispenser Change

  });
</script>

<script type="module">
  // Import the functions you need from the SDKs you need
  import {
    initializeApp
  } from "https://www.gstatic.com/firebasejs/9.9.1/firebase-app.js";
  import {
    getDatabase,
    ref,
    onValue,
    set,
    child,
    get
  } from "https://www.gstatic.com/firebasejs/9.9.1/firebase-database.js";
  import {
    getAnalytics
  } from "https://www.gstatic.com/firebasejs/9.9.1/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  const firebaseConfig = {
    apiKey: "AIzaSyCLyiA0kYLVo2BaSspQW__sWNO832kEeZE",
    authDomain: "drishti-bpcl-iot.firebaseapp.com",
    databaseURL: "https://drishti-bpcl-iot-default-rtdb.firebaseio.com",
    projectId: "drishti-bpcl-iot",
    storageBucket: "drishti-bpcl-iot.appspot.com",
    messagingSenderId: "344143860193",
    appId: "1:344143860193:web:ef5dd71f30f4a3119e82a0",
    measurementId: "G-Z460SNDGM2"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);
  const db = getDatabase(app);

  // Seriealize Dispenser Data:
  let dispensers = <?php echo json_encode($dispensers); ?>;
  const franchiseeId = "<?= isset($franchiseeData) && isset($franchiseeData['login_id']) ? $franchiseeData['login_id'] : "0" ?>"

  // console.log(dispensers);
  dispensers.forEach(dispenser => {
    console.log(dispenser);
    const pumps = dispenser.pumps;
    pumps.forEach(pump => {
      console.log(pump);
      const suffix = `${dispenser.dispenser_id}_${pump.pump_id}`;
      console.log("Suffix: ", suffix)
      const dbRef = ref(db, `franchise${franchiseeId}/live_fueling/dispenser${dispenser.dispenser_id}/pump${pump.pump_id}`);

      onValue(dbRef, (snapshot) => {
        const value = snapshot.val();
        console.log(value);
        $(`#nozzle_${suffix}`).html(value['nozzle']);
        $(`#product_${suffix}`).html(value['product']);
        $(`#rate_${suffix}`).html(value['rate']);
        $(`#volume_${suffix}`).html(value['volume']);
        $(`#amount_${suffix}`).html(value['amount']);
        $(`#status_${suffix}`).html(getStatusString(value['status']));

      }, (errorObject) => {
        console.log('The read failed: ' + errorObject.name);
      });
    })
  });


  function getStatusString(status) {
    let statusStr = "Idle";
    switch (status) {
      case "IDLE STATE":
        statusStr = "Idle";
        break;
      case "CALL STATE":
        statusStr = "Call";
        break;
      case "PRESET READY STATE":
        statusStr = "Preset";
        break;
      case "FUELING STATE":
        statusStr = "Fueling";
        break;
      case "PAYABLE STATE":
        statusStr = "Payable";
        break;
      case "SUSPENDED STATE":
        statusStr = "Suspend";
        break;
      case "STOPPED STATE":
        statusStr = "Stopped";
        break;
      case "IN-OPERATIVE STATE":
        statusStr = "In-Opr";
        break;
      case "AUTHORIZE STATEE":
        statusStr = "Authorize";
        break;
      case "SUSPENDED STARTED STATE":
        statusStr = "Suspend";
        break;
      case "WAIT FOR PRESET STATE":
        statusStr = "Wait";
        break;
      case "STARTED STATE":
        statusStr = "Started";
        break;
      default:
        statusStr = "Idle";
    }

    return statusStr;
  }
</script>

<?php echo $this->endSection() ?>
<!-- /page content -->
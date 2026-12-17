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
<div class="right_col" role="main">
  <div class="">
    <div class="row">
      <div class="col-md-12 col-sm-12 ">
        <div class="x_panel">
          <div class="x_title">
            <h2>Live Fueling (<?= isset($dispenserData) && isset($dispenserData['machine_id']) ? $dispenserData['machine_id'] : '' ?>)</h2>
            <a href="<?php echo session('backendCompanySDPDataDispenserList'); ?>" class="btn btn-sm btn-primary pull-right">Back</a>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <br />

            <div class="row">
              <div class="col-md-6">
                <h4>Dispenser Details</h4>
                <table class="table table-bordered">
                  <tr>
                    <th scope="row">Dispenser Id</th>
                    <td class="text-left"><?= isset($dispenserData['id']) ? $dispenserData['id'] : '' ?></td>
                  </tr>
                  <tr>
                    <th scope="row">Dispenser Name</th>
                    <td class="text-left"><?= isset($dispenserData['dispenser_name']) ? $dispenserData['dispenser_name'] : '' ?></td>
                  </tr>
                  <tr>
                    <th scope="row">Machine Id</th>
                    <td class="text-left"><?= isset($dispenserData['machine_id']) ? $dispenserData['machine_id'] : '' ?></td>
                  </tr>
                  <tr>
                    <th scope="row">Make of Dispenser</th>
                    <td class="text-left">Testing</td>
                  </tr>
                  <tr>
                    <th scope="row">IP Address</th>
                    <td class="text-left"><?= isset($dispenserData['ip_address']) ? $dispenserData['ip_address'] : '' ?></td>
                  </tr>
                </table>
              </div>
              <div class="col-md-6">
                <h4>Live Fueling</h4>

                <table class="table table-bordered">
                  <tr>
                    <th scope="row">Machine No</th>
                    <td class="text-left" id="machineNo">0</td>
                  </tr>
                  <tr>
                    <th scope="row">Rate</th>
                    <td class="text-left" id="rate">0</td>
                  </tr>
                  <tr>
                    <th scope="row">Volume</th>
                    <td class="text-left" id="volume">0</td>
                  </tr>
                  <tr>
                    <th scope="row">Total Amount</th>
                    <td class="text-left" id="totalAmount">0</td>
                  </tr>
                  <tr>
                    <th scope="row">Pump Status</th>
                    <td class="text-left" id="pumpStatus">Idle</td>
                  </tr>
                </table>
              </div>
            </div>

            <br>

            <h2>High Low Logs:</h2>

            <form action="<?php echo $forAction; ?>" method="get" id="Data_Form" data-parsley-validate enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-12 col-sm-12 ">
                  <div class="x_panel">
                    <div class="x_content">
                      <div class="col-md-4">
                        <input type="hidden" name="page" id="page" value="<?php echo $page; ?>">
                        <input type="hidden" name="saveFlag" class="btn btn-success" value="saveFlag">
                        <div class="dataTables_length" id="datatable-responsive_length">
                          <label>
                            Show
                            <select name="length" id="length" aria-controls="datatable-responsive" class="form-control input-sm">
                              <option value="5" <?php if ($length == '5') echo 'selected'; ?>>5</option>
                              <option value="10" <?php if ($length == '10') echo 'selected'; ?>>10</option>
                              <option value="25" <?php if ($length == '25') echo 'selected'; ?>>25</option>
                              <option value="50" <?php if ($length == '50') echo 'selected'; ?>>50</option>
                              <option value="100" <?php if ($length == '100') echo 'selected'; ?>>100</option>
                              <option value="All" <?php if ($length == 'All') echo 'selected'; ?>>All</option>
                            </select>
                            entries
                          </label>
                        </div>
                      </div>
                      <div class="col-sm-3">
                        <div class="item form-group">
                          <div class="input-group date" data-provide="datepicker">
                            <input type="text" class="date-picker" name="startDate" id="startDate" value="<?php if (set_value('startDate')) : echo set_value('startDate');
                                                                                                          elseif (isset($editData['startDate'])) : echo $editData['startDate'];
                                                                                                          elseif (isset($_GET['startDate'])) : echo $_GET['startDate'];
                                                                                                          endif; ?>" class="form-control required  <?php if ($validation->hasError('startDate')) : ?> field_error <?php endif; ?>" placeholder="Select Start Date">
                            <div class="input-group-addon">
                              <span class="glyphicon glyphicon-th"></span>
                            </div>
                          </div>
                          <?php if ($validation->hasError('startDate')) : ?>
                            <span for="startDate" generated="true" class="error"><?php echo $validation->getError('startDate'); ?></span>
                          <?php endif; ?>
                        </div>
                      </div>

                      <div class="col-sm-3 ">
                        <div class="item form-group">
                          <div class="input-group date" data-provide="datepicker">
                            <input type="text" class="date-picker" name="endDate" id="endDate" value="<?php if (set_value('endDate')) : echo set_value('endDate');
                                                                                                      elseif (isset($editData['endDate'])) : echo $editData['endDate'];
                                                                                                      elseif (isset($_GET['endDate'])) : echo $_GET['endDate'];
                                                                                                      endif; ?>" class="form-control required  <?php if ($validation->hasError('endDate')) : ?> field_error <?php endif; ?>" placeholder="Select End Date">
                            <div class="input-group-addon">
                              <span class="glyphicon glyphicon-th"></span>
                            </div>
                          </div>
                          <?php if ($validation->hasError('endDate')) : ?>
                            <span for="endDate" generated="true" class="error"><?php echo $validation->getError('endDate'); ?></span>
                          <?php endif; ?>
                        </div>
                      </div>

                      <div class="col-sm-2">
                        <div class="item form-group">
                          <input type="submit" name="saveChanges" class="btn btn-success" value="Submit">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- <p>text here</p> -->
              <div class="x_content">
                <div class="row">
                  <div class="col-sm-12">
                    <div class="card-box table-responsive" style="padding-bottom:10px;">
                      <div id="datatable-responsive_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
                        <div class="row" style="overflow-x:auto">
                          <div class="col-sm-12">
                            <table class="table table-striped table-bordered dt-responsive nowrap dataTable no-footer dtr-inline" role="grid" aria-describedby="datatable-responsive_info" style="width: 100%;" width="100%" cellspacing="0">
                              <thead>
                                <tr role="row">
                                  <th>SNo</th>
                                  <th>Franchisee Name</th>
                                  <th>Dispenser Name</th>
                                  <th>Machine Id</th>
                                  <th>Status</th>
                                  <th>High Status</th>
                                  <th>Low Status</th>
                                  <th>Created At</th>
                                </tr>
                              </thead>
                              <tbody>
                                <?php if ($allData) :
                                  $i = $first;
                                  foreach ($allData as $row) :
                                ?>
                                    <tr role="row" class="odd">
                                      <td><?php echo $i; ?></td>
                                      <td><?= $row['franchiseeName'] ?></td>
                                      <td><?= $row['dispenserName'] ?></td>
                                      <td><?= $row['machine_id'] ?></td>
                                      <td><?= $row['status_type'] ?></td>
                                      <td><?= $row['high_status'] ?></td>
                                      <td><?= $row['low_status'] ?></td>
                                      <td><?= $row['created_at'] ?></td>
                                    </tr>
                                  <?php $i++;
                                  endforeach;
                                else : ?>
                                  <tr role="row" class="even">
                                    <td colspan="11" align="center">Data not found.</td>
                                  </tr>
                                <?php endif; ?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-5">
                            <div class="dataTables_info" id="datatable-responsive_info" role="status" aria-live="polite">
                              <?php echo $noOfContent; ?>
                            </div>
                          </div>
                          <div class="col-sm-7">
                            <div class="dataTables_paginate paging_simple_numbers" id="datatable-responsive_paginate">
                              <?php if ($allData) : echo $paginationData;
                              endif; ?>
                            </div>
                          </div>
                        </div>
                        <!-- </form> -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>


          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  $.fn.datepicker.defaults.format = "yyyy-mm-dd";
  $('.date-picker').datepicker({
    format: "yyyy-mm-dd",
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {

    <?php if (isset($error)) : ?>
      //alertMessageModelPopup('<?php //echo $error; ?>', 'Error');
    <?php endif; ?>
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

  const machine_id = "<?= isset($dispenserData) && isset($dispenserData['machine_id']) ? $dispenserData['machine_id'] : "0" ?>"
  const dbRef = ref(db, `Live_Data/${machine_id}`);

  onValue(dbRef, (snapshot) => {
    const value = snapshot.val();
    console.log(value);
    $("#machineNo").html(value['Machine_No']);
    $("#rate").html(value['Rate']);
    $("#volume").html(value['Volume']);
    $("#totalAmount").html(value['Amount']);
    $("#pumpStatus").html(value['Status']);
  }, (errorObject) => {
    console.log('The read failed: ' + errorObject.name);
  });
</script>

<?php echo $this->endSection() ?>
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('footerContent') ?>
<?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
<?php echo $this->extend('Layouts/Dashboard') ?>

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
<style type="text/css">
  .table-heading {
    color: #fff;
    background-color: #2A3F54;
  }

  .table-fields1 {
    color: #17A186;
    background-color: #fff;
    font-size: 18px;
    font-weight: bold;
  }

  .table-fields2 {
    color: #0069D9;
    background-color: #fff;
    font-size: 18px;
    font-weight: bold;
  }

  .table-fields3 {
    color: #31302C;
    background-color: #fff;
    font-size: 18px;
    font-weight: bold;
  }

  .table-fields4 {
    color: #F24D45;
    background-color: #fff;
    font-size: 18px;
    font-weight: bold;
  }

  .stock_overflowcard .tankcontent span.value_btn {
    display: inline;
  }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Main content -->
  <section class="content pt-2">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="form-row">

        <?php
        $showTopSelector = true;
        if (session('FRONT_USER_USER_TYPE') == USER_TYPE['USER_GROUP']['key'] && session('FRONT_USER_USER_FOR') == USER_FOR['FRANCHISE']['key']):
          $showTopSelector = false;
        endif;
        ?>
        <!-- Select Levels -->
        <div class="col-md-12 mb-3 <?= $showTopSelector ? '' : 'd-none' ?>">
          <div class="maincardbox">
            <form class="form-row" action="<?= base_url('/Homes/Dashboard/setDashboardData') ?>" method="post">
              <div class="col-md-3 col-12">
                <div class="form-group">
                  <h5 class="heading_title mb-0 mt-2">
                    Select Outlet
                  </h5>
                </div>
              </div>

              <?php if (session('FRONT_USER_USER_TYPE') == USER_TYPE['COMPANY']['key']): ?>
                <div class="col-lg-3 col-md-3 col-12">
                  <input type="hidden" name="company" value="<?= $companyId ?>">
                </div>
              <?php elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['USER_GROUP']['key'] && session('FRONT_USER_USER_FOR') == USER_FOR['COMPANY']['key']): ?>
                <div class="col-lg-3 col-md-3 col-12">
                  <input type="hidden" name="company" value="<?= $companyId ?>">
                </div>
              <?php elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['USER_GROUP']['key'] && session('FRONT_USER_USER_FOR') == USER_FOR['STRUCTURE']['key']): ?>
                <div class="col-lg-3 col-md-3 col-12">
                  <input type="hidden" name="company" value="<?= $companyId ?>">
                </div>
              <?php else: ?>
                <div class="col-lg-3 col-md-3 col-12">
                  <div class="form-group">
                    <select class="form-control rounded" name="company" id="company" required>
                      <option value="0">Select Company</option>
                      <?php
                      if (!empty($companies)):
                        foreach ($companies as $comapny):
                          ?>
                          <option value="<?= $comapny['_id'] ?>" <?= (!empty($companyId) && $companyId == $comapny['_id']) ? 'selected' : '' ?>><?= $comapny['name'] ?></option>
                          <?php
                        endforeach;
                      endif; ?>
                    </select>
                  </div>
                </div>

              <?php endif; ?>
              <div class="col-lg-3 col-md-3 col-12">
                <div class="form-group">
                  <select class="form-control rounded" name="franchisee" id="franchisee" required>
                    <option value="0">Select Project</option>
                    <?php if (!empty($franchisees)):
                      foreach ($franchisees as $comapny):
                        ?>
                        <option value="<?= $comapny['_id'] ?>" <?= (!empty($franchiseeId) && $companyId == $comapny['_id']) ? 'selected' : '' ?>><?= $comapny['name'] ?></option>
                        <?php
                      endforeach;
                    endif; ?>
                  </select>
                </div>
              </div>
              <div class="col-lg-3 col-md-3 col-12">
                <div class="form-group">
                  <button class="singbtn btn p-2 w-100" type="submit" name="" id="" value="Submit">Submit</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Pump And Tank Overview -->
        <div class="col-lg-4 col-md-5 col-12 content-scroll <?= $showTopSelector ? 'h-70' : '' ?>">
          <!-- Pump Status -->
          <div class="maincardbox">
            <h5 class="heading_title">
              Bowser Status
            </h5>
            <?php
            if (!empty($dispensers)):
              foreach ($dispensers as $dispenser): 
                if(!in_array(session('FRONT_USER_EMAIL'), SPECIAL_USER)): 
                ?>
                  <a href="<?= base_url('Master/Pumps/pumpDetailReport/' . $dispenser['_id']) ?>">
                <?php else: ?>
                  <a href="javascript:void(0);">
                <?php endif; ?>
                  <div class="stock_overflowcard mb-0">

                    <table class="table table-borderless mb-0">
                      <tbody class="tankcontent text-left ">
                        <tr>
                          <td>Bowser No:</td>
                          <td id="dispenserNo_<?= $dispenser['_id'] ?>">
                            <span><?= $dispenser['bowserNo'] ?></span>
                          </td>
                        </tr>
                        <tr>
                          <td>Status:</td>
                          <td id="dispenserStatus_<?= $dispenser['_id'] ?>">
                            <span class="sta_box idle d-inline">Disconnected</span>
                          </td>
                        </tr>
                        <tr>
                          <td>Unit Price:</td>
                          <td><span id="dispenserPrice_<?= $dispenser['_id'] ?>">1.00</span></td>
                        </tr>
                        <tr>
                          <td>Quantity:</td>
                          <td><span id="dispenserQuantity_<?= $dispenser['_id'] ?>">0</span></td>
                        </tr>
                        <tr>
                          <td>Amount:</td>
                          <td><span id="dispenserAmount_<?= $dispenser['_id'] ?>">0.00</span></td>
                        </tr>
                        <tr>
                          <td>Asset No:</td>
                          <td><span id="dispenserAsset_<?= $dispenser['_id'] ?>"></span></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </a>
                <?php
              endforeach;
            endif;
            ?>
          </div>

          <!-- Tank Overview -->
          <div class="maincardbox mt-3 d-none">
            <div class="form-row">
              <div class="col-md-8">
                <h5 class="heading_title">
                  Tank Overview
                </h5>
              </div>
            </div>

            <?php if (!empty($tanks)):
              foreach ($tanks as $tank):
                $fillPercent = 100;

                $fillColor = "progress-blue";
                if ($tank['product']['shortName'] == 'MS'):
                  $fillColor = "progress-yellow";
                elseif ($tank['product']['shortName'] == 'Xg'):
                  $fillColor = "progress-green";
                elseif ($tank['product']['shortName'] == 'Xp95'):
                  $fillColor = "progress-pink";
                elseif ($tank['product']['shortName'] == 'HSD'):
                  $fillColor = "progress-blue";
                endif;
                ?>
                <a href="<?= base_url('Master/Tanks/tankReceiveFuels/' . $tank['_id']) ?>">
                  <div class="stock_overflowcard">
                    <div class="stock_con">
                      <table class="table table-borderless">
                        <tbody class="tankcontent text-left ">
                          <tr>
                            <td>Status:</td>
                            <td id="tankStatus<?= $tank['_id'] ?>">
                              <span class="sta_box idle d-inline">Disconnected</span>
                            </td>
                          </tr>
                          <tr>
                            <td>Updated At:</td>
                            <td><span style="font-size: 14px;" id="tankUpdatedAT<?= $tank['_id'] ?>"></span></td>
                          </tr>
                          <tr>
                            <td>Tank Name:</td>
                            <td><span><?= $tank['tankName'] ?></span></td>
                          </tr>
                          <tr>
                            <td>Product:</td>
                            <td><span><?= $tank['product']['name'] ?></span></td>
                          </tr>
                          <tr>
                            <td>Avl. Vol:</td>
                            <td><span class="value_btn" id="tankVolume<?= $tank['_id'] ?>">00</span></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    <div class="stock_progree">
                      <div class="set-size charts-container">
                        <div class="tank-radial-chart <?= $fillColor ?>" id="tankRadialChart<?= $tank['_id'] ?>"
                          style="--fillPercent: <?= $fillPercent ?? 50 ?>%;">
                          <div class="tank-radial-inner">
                            <span id="tankRadialPercent<?= $tank['_id'] ?>">
                              <?= $fillPercent ?>
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>

            <!-- Remove: This Dummy Data -->
            <!-- <a href="<?= base_url('Master/Tanks/tankReceiveFuels/') ?>">
              <div class="stock_overflowcard">
                <div class="stock_con">
                  <table class="table table-borderless">
                    <tbody class="tankcontent text-left ">
                      <tr>
                        <td>Status:</td>
                        <td id="tankStatus">
                          <span class="sta_box idle d-inline">Disconnected</span>
                        </td>
                      </tr>
                      <tr>
                        <td>Updated At:</td>
                        <td><span style="font-size: 14px;" id="tankUpdatedAT">04 Jan 2025 00:00:00</span></td>
                      </tr>
                      <tr>
                        <td>Tank No:</td>
                        <td><span>01</span></td>
                      </tr>
                      <tr>
                        <td>Product:</td>
                        <td><span>Diesel</span></td>
                      </tr>
                      <tr>
                        <td>Avl. Vol:</td>
                        <td><span class="value_btn" id="tankVolume">1000</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <div class="stock_progree">
                  <div class="set-size charts-container">
                    <div class="tank-radial-chart progress-blue" id="tankRadialChart" style="--fillPercent: 50%;">
                      <div class="tank-radial-inner">
                        <span id="tankRadialPercent">
                          50
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </a> -->
          </div>
        </div>

        <!-- Sales & Transaction overview -->
        <div class="col-lg-8 col-md-7 col-12 content-scroll <?= $showTopSelector ? 'h-70' : '' ?>">

          <div class="form-row">
            <!-- Today Sales Summary -->
            <div class="col-lg-6 col-md-6 col-12">
              <div class="maincardbox" data-toggle="modal" data-target="#transactionModal" style="cursor: pointer;">
                <h5 class="heading_title">
                  Today Sales
                </h5>
                <?php if (!empty($salesData)):
                  foreach ($salesData as $salesInfo):
                    $fillColor = "blue_prog";
                    if ($salesInfo['productDetails']['shortName'] == 'MS'):
                      $fillColor = "yelloprog";
                    elseif ($salesInfo['productDetails']['shortName'] == 'Xg'):
                      $fillColor = "green_prog";
                    elseif ($salesInfo['productDetails']['shortName'] == 'Xp95'):
                      $fillColor = "purple_pro";
                    elseif ($salesInfo['productDetails']['shortName'] == 'HSD'):
                      $fillColor = "blue_prog";
                    endif;
                    ?>
                    <div class="mainca_proge">
                      <div class="totalsal_main">
                        <span class="totalsa_prod"><?= $salesInfo['productDetails']['name'] ?></span>
                        <span class="total_salequn"><?= $salesInfo['totalQuantity'] ?? 0 ?> ltr.</span>
                      </div>
                      <div class="progress">
                        <div class="progress-bar <?= $fillColor ?>" style="width: 100%"></div>
                      </div>
                    </div>
                    <?php
                  endforeach;
                else: ?>

                  <div class="mainca_proge">
                    <div class="totalsal_main">
                      <span class="totalsa_prod"><?= !empty($tanks) ? $tanks[0]['product']['name'] : 'Diesel' ?></span>
                      <span class="total_salequn">0 ltr.</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar blue_prog" style="width: 100%"></div>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Today Transactions Summary -->
            <div class="col-lg-6 col-md-6 col-12">
              <div class="maincardbox mobile-mt-3" data-toggle="modal" data-target="#transactionModal"
                style="cursor: pointer;">
                <h5 class="heading_title">
                  Today Transactions
                </h5>
                <?php if (!empty($salesData)):
                  foreach ($salesData as $salesInfo):
                    $fillColor = "blue_prog";
                    if ($salesInfo['productDetails']['shortName'] == 'MS'):
                      $fillColor = "yelloprog";
                    elseif ($salesInfo['productDetails']['shortName'] == 'Xg'):
                      $fillColor = "green_prog";
                    elseif ($salesInfo['productDetails']['shortName'] == 'Xp95'):
                      $fillColor = "purple_pro";
                    elseif ($salesInfo['productDetails']['shortName'] == 'HSD'):
                      $fillColor = "blue_prog";
                    endif;
                    ?>
                    <div class="mainca_proge">
                      <div class="totalsal_main">
                        <span class="totalsa_prod"><?= $salesInfo['productDetails']['name'] ?></span>
                        <span class="total_salequn"><?= $salesInfo['totalTransactions'] ?? 0 ?></span>
                      </div>
                      <div class="progress">
                        <div class="progress-bar <?= $fillColor ?>" style="width: 100%"></div>
                      </div>
                    </div>
                    <?php
                  endforeach;
                else: ?>
                  <div class="mainca_proge">
                    <div class="totalsal_main">
                      <span class="totalsa_prod"><?= !empty($tanks) ? $tanks[0]['product']['name'] : 'Diesel' ?></span>
                      <span class="total_salequn">0</span>
                    </div>
                    <div class="progress">
                      <div class="progress-bar blue_prog" style="width: 100%"></div>
                    </div>
                  </div>
                  <?php
                endif; ?>

              </div>
            </div>
          </div>

          <!-- Transaction Graph -->
          <div class="maincardbox my-2 mt-4 mb-4">
            <h5 class="heading_title">
              Fuelling Patterns
            </h5>
            <div class="form-row">
              <div class="col-lg-4 col-md-6 col-12">
                <div class="form-group">
                  <input type="text" class="form-control rounded" name="startDate" id="startDate" value="<?php echo date("d-m-Y", strtotime("-1 week"));
                  ; ?>" placeholder="Start Date">
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-12">
                <div class="form-group">
                  <input type="text" class="form-control rounded" name="endDate" id="endDate" value="<?php echo date("d-m-Y");
                  ; ?>" placeholder="End Date">
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-12">
                <div class="form-group">
                  <button class="singbtn btn p-2 w-100" type="submit" name="getGraph" id="getGraph"
                    value="Submit">Submit</button>
                </div>
              </div>
            </div>

            <canvas id="transactionGraph" style="width:100%; height: 250px;"></canvas>
          </div>

          <!-- Recent Transactions Table -->
          <div class="maincardbox my-2 mt-4 mb-4">
            <h5 class="heading_title">
              Recent Transactions
            </h5>
            <div class="form-row">
              <div class="table-responsive">
                <table class="table table-bordered">
                  <thead class="thead-dark">
                    <tr>
                      <th scope="col">Date</th>
                      <th scope="col">Time</th>
                      <th scope="col">Bowser No</th>
                      <th scope="col">Asset Id</th>
                      <th scope="col">Registration No</th>
                      <th scope="col">Asset Type</th>
                      <th scope="col">Unit Price</th>
                      <th scope="col">Quantity</th>
                      <th scope="col">Total Amount</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($recentTransactions)):
                      foreach ($recentTransactions as $transaction):
                        ?>
                        <tr>
                          <td><?= date("d-m-Y", strtotime($transaction['fuelingStopTime'])) ?></td>
                          <td><?= date("H:i:s", strtotime($transaction['fuelingStopTime'])) ?></td>
                          <td><?= $transaction['dispenser']['bowserNo'] ?></td>
                          <td><?= $transaction['asset']['assetNo'] ?></td>
                          <td><?= $transaction['asset']['assetRegNo'] ?></td>
                          <td><?= $transaction['asset']['assetType'] ?></td>
                          <td><?= number_format($transaction['unitPrice'], 2) ?></td>
                          <td><?= number_format($transaction['deliveredQuantity'], 2) ?></td>
                          <td><?= number_format($transaction['totalAmount'], 2) ?></td>
                        </tr>
                        <?php
                      endforeach;
                    endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div> <!-- col end -->

      </div> <!-- /.row -->
    </div> <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->


<?php echo $this->endSection() ?>
<!-- /page content -->


<!-- JS content -->
<?php echo $this->section('jsSection') ?>


<script>
  $(function () {
    $("#startDate").datepicker({
      dateFormat: "dd-mm-yy"
    });
  });
  $(function () {
    $("#endDate").datepicker({
      dateFormat: "dd-mm-yy"
    });
  });
  $(function () {
    $("#transactionDate").datepicker({
      dateFormat: "dd-mm-yy"
    });
  });
  // $('document').ready(function () {

  const transactionChartCTX = document.getElementById('transactionGraph');
  const transactionChart = new Chart(transactionChartCTX, {
    type: 'line',
    data: {
      labels: [],
      datasets: [{
        label: 'Quantity',
        borderColor: '#F30C02',
        backgroundColor: 'rgba(243, 10, 2, 0.1)',
        data: [],
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  let defaultLabel = <?php if (!empty($initialGraphData)) {
    echo json_encode($initialGraphData['label']);
  } else {
    print_r([]);
  }
  ; ?>;
  let defaultTotalAmt = <?php if (!empty($initialGraphData)) {
    echo json_encode($initialGraphData['totalAmount']);
  } else {
    print_r([]);
  }
  ; ?>;
  let defaultTotalQty = <?php if (!empty($initialGraphData)) {
    echo json_encode($initialGraphData['totalQuantity']);
  } else {
    print_r([]);
  }
  ; ?>;

  // let defaultLabel = ['2025-01-01', '2025-01-02', '2025-01-03', '2025-01-04', '2025-01-05', '2025-01-06', '2025-01-07'];
  // let defaultTotalAmt = [100, 200, 300, 400, 500, 600, 700];
  // let defaultTotalQty = [100, 200, 300, 400, 500, 600, 700];

  createTransactionChart(defaultLabel, defaultTotalAmt, defaultTotalQty);

  $('#getGraph').click(function (e) {
    e.preventDefault();

    const todayDate = new Date();
    const endDate1 = $('#endDate').val().split("-");
    const startDate1 = $('#startDate').val().split("-");

    const endDate = endDate1[2]+"-"+endDate1[1]+"-"+endDate1[0];
    const startDate = startDate1[2]+"-"+startDate1[1]+"-"+startDate1[0];

console.log(endDate);


    if (new Date(startDate).getTime() >= new Date(endDate).getTime()) {
      alert("The Start Date must be less than or Equal to End date");
      return false;
    } else if (new Date(endDate).getTime() >= todayDate.getTime()) {
      alert("The End Date must be less than or Equal to today date");
      return false;
    }

    $.ajax({
      url: "<?= base_url('Homes/Dashboard/transactionGraphData') ?>",
      method: 'post',
      data: {
        startDate: startDate,
        endDate: endDate
      },
      success: function (data) {
        if (data != null) {
          let response = JSON.parse(data);

          response = response.data;

          console.log(response);

          if (response.success == true && response.transaction_data != null) {
            const transactionData = response.transaction_data;
            createTransactionChart(transactionData.label, transactionData.totalAmount, transactionData.totalQuantity);

          }
        }
      }
    });
  });

  function createTransactionChart(labels, amounts, quantities) {
    // console.log("labels: ", labels);
    // console.log("quantities: ", quantities);

    // Update the chart data
    transactionChart.data.labels = labels;
    transactionChart.data.datasets[0].data = quantities;

    // Redraw the chart
    transactionChart.update();
  }
</script>

<!-- Get Franchisee Data According to Company Changes -->
<script type="text/javascript">
  const companyId = "<?= $companyId ?? 0 ?>";
  const franchiseeId = "<?= $franchiseeId ?? 0 ?>";

  if (companyId) {
    // console.log(`Testing: ${companyId} : ${franchiseeId}`);
    getFranchiseeByCompany(companyId, franchiseeId);
  }

  $('#company').on('change', function () {
    const companyId = $(this).val();
    const franchiseeId = '';
    getFranchiseeByCompany(companyId, franchiseeId);
  });

  function getFranchiseeByCompany(company, franchisee) {
    // console.log('Company: ', company, "Franchise: ", franchisee);

    $.ajax({
      type: 'post',
      url: '<?= base_url('Homes/Dashboard/getFranchiseeByCompany') ?>',
      data: {
        company: company,
        franchisee: franchisee
      },
      success: function (response) {
        $("#franchisee").html(response);
      }
    });
  }
</script>

<!--Live Fueling Firebase -->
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
    apiKey: "AIzaSyDGY9k7C4hhjMVCuk7rZtLTJxk4kjHa1fo",
    authDomain: "drishti-jpfms-iot.firebaseapp.com",
    databaseURL: "https://drishti-jpfms-iot-default-rtdb.firebaseio.com",
    projectId: "drishti-jpfms-iot",
    storageBucket: "drishti-jpfms-iot.firebasestorage.app",
    messagingSenderId: "842150398414",
    appId: "1:842150398414:web:a38414d4fa89c8b7d9839f",
    measurementId: "G-PGQEQCT2DV"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getAnalytics(app);
  const db = getDatabase(app);

  const dispensers = <?php if (!empty($dispensers)) {
    echo json_encode($dispensers);
  } else {
    echo null;
  } ?>;
  if (dispensers) {
    dispensers.forEach(dispenser => {
      const dispenserId = dispenser._id;
      console.log(dispenser);
      console.log(`${dispenser.franchise}/live_fueling/${dispenser._id}`);
      const dbRef = ref(db, `${dispenser.franchise}/live_fueling/${dispenser._id}`);

      onValue(dbRef, (snapshot) => {
        const value = snapshot.val();
        console.log(value);
        const currentTime = new Date().getTime();

        if (value) {
          if ((currentTime - value.update_time) > 600000) {
            $(`#dispenserStatus_${dispenserId}`).html('<span class="sta_box idle d-inline">Disconnected</span>');
          } else if (value.status) {
            $(`#dispenserStatus_${dispenserId}`).html(`<span class="sta_box active d-inline">${value.status}</span>`);
          } else {
            $(`#dispenserStatus_${dispenserId}`).html('<span class="sta_box idle d-inline">Disconnected</span>');
          }

          $(`#dispenserPrice_${dispenserId}`).html(value.rate);
          $(`#dispenserQuantity_${dispenserId}`).html(value.volume);
          $(`#dispenserAmount_${dispenserId}`).html(value.amount);
          $(`#dispenserAsset_${dispenserId}`).html(value.asset_no);
        }
      }, (errorObject) => {
        console.log('The read failed: ' + errorObject.name);
      });
    });
  }
</script>

<?php echo $this->endSection() ?>
<!-- /footer content -->
<?php

use App\Models\LoginModel;

echo $this->extend('Layouts/Listing') ?>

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
    <section class="content">
        <div class="container-fluide">
            <!-- Small boxes (Stat box) -->
            <div class="maincardbox mb-2 bg_graybox">
                <div class="form-row">
                    <div class="col-12">
                        <div class="form-row align-items-center mb-3 circleform maincardbox">
                            <div class="col-lg-2 col-md-6 col-12">
                                <h5 class="heading_title mb-0">Bowser Details:</h5>
                            </div>
                            <div class="col-lg-2 col-md-6 col-12">
                            </div>

                            <div class="col-md-6"></div>

                            <div class="col-lg-2 col-md-6 col-12 text-right">
                                <a href="<?php echo base_url() . '/dashboard' ?>" class="btn btnsumit">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-6 content-scroll h-70">
                        <!-- Tank Overview -->
                        <div class="maincardbox">
                            <div class="d-flex justify-content-start align-items-center mb-3">
                                <h5 class="heading_title mb-0">
                                    Status :
                                </h5>
                                <div class="ml-3" id="dispenserStatus<?= $dispenserData['_id'] ?? 0 ?>">
                                    <span class="sta_box idle">Idle</span>
                                </div>
                            </div>
                            <div class="dispencard border-0 p-0">
                                <div class="dispiconbox">
                                    <div class="disicon">
                                        <img src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/images/dispenser_icon.png"
                                            alt="">
                                    </div>
                                    <div class="dispcontent">
                                        <p>Pump No: <span
                                                id="dispenserPumpNo<?= $dispenserData['_id'] ?? 0 ?>">01</span></p>
                                        <p>Nozzle No: <span
                                                id="dispenserNozzleNo<?= $dispenserData['_id'] ?? 0 ?>">01</span></p>
                                        <p>Product : <span
                                                id="dispenserProduct<?= $dispenserData['_id'] ?? 0 ?>">Petrol</span></p>
                                    </div>
                                </div>
                                <div class="dispen_btns d-block mt-3">
                                    <div class="dispenbut w-100 p-3 mb-2">
                                        <h5 class="mb-0">Volume ( ltr )<br>
                                            <span id="dispenserVol<?= $dispenserData['_id'] ?? 0 ?>">1000.00</span>
                                        </h5>
                                    </div>
                                    <div class="dispenbut w-100 p-3 mb-2">
                                        <h5 class="mb-0">Price ( Rs )<br>
                                            <span id="dispenserPrice<?= $dispenserData['_id'] ?? 0 ?>">96960.00</span>
                                        </h5>
                                    </div>
                                    <div class="dispenbut w-100 p-3 mb-2">
                                        <h5 class="mb-0">Rate ( Rs/Ltr )<br>
                                            <span id="dispenserRate<?= $dispenserData['_id'] ?? 0 ?>">96.96</span>
                                        </h5>
                                    </div>
                                    <div class="dispenbut w-100 p-3 mb-2">
                                        <h5 class="mb-0">Asset No<br>
                                            <span id="dispenserAssetNo<?= $dispenserData['_id'] ?? 0 ?>"></span>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8 col-6 content-scroll h-70">
                        <div class="maincardbox mb-2">
                            <div class="form-row">
                                <div class="col-12">
                                    <div class="form-row">
                                        <!-- TODO: Remove col-md-4 -> col-md-2 when showing alert report -->
                                        <div class="col-md-6 p-0">
                                            <h5 class="heading_title">Bowser Details Report</h5>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <a href="<?= base_url('Master/Pumps/pumpDetailReport/' . ($dispenserData['_id'] ?? '')) ?>"
                                                    class="btn btn-sm btn-block btn-danger">Details Report</a>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <a href="<?= base_url('Master/Pumps/pumpSummaryReport/' . ($dispenserData['_id'] ?? '')) ?>"
                                                    class="btn btn-sm btn-block btn-outline-danger">Summary Report</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <form action="<?php echo $forAction; ?>" method="get" id="Data_Form"
                                        data-parsley-validate enctype="multipart/form-data" class="form-group">
                                        <div class="form-row align-items-center mb-3 circleform border-top pt-3">
                                            <input type="hidden" name="page" id="page" value="<?php echo $page; ?>">
                                            <input type="hidden" name="saveChanges" class="btn btn-success"
                                                value="saveChanges">

                                            <div class="col-lg-3 col-md-3 col-12">
                                                <div class="dataTables_length" id="datatable-responsive_length">
                                                    <label class="d-flex align-items-center justify-content-around">
                                                        Show
                                                        <select name="length" id="length"
                                                            aria-controls="datatable-responsive"
                                                            class="form-control input-sm mx-2">
                                                            <option value="5" <?php if ($length == '5')
                                                                echo 'selected="selected"'; ?>>5</option>
                                                            <option value="10" <?php if ($length == '10')
                                                                echo 'selected="selected"'; ?>>10</option>
                                                            <option value="25" <?php if ($length == '25')
                                                                echo 'selected="selected"'; ?>>25</option>
                                                            <option value="50" <?php if ($length == '50')
                                                                echo 'selected="selected"'; ?>>50</option>
                                                            <option value="100" <?php if ($length == '100')
                                                                echo 'selected="selected"'; ?>>100</option>
                                                            <option value="All" <?php if ($length == 'All')
                                                                echo 'selected="selected"'; ?>>All</option>
                                                        </select>
                                                        entries
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-3 col-12">
                                                <div class="form-group">
                                                    <input type="text" name="startDate" id="startDate"
                                                        value="<?php if (set_value('startDate')): echo set_value('startDate');
                                                        elseif (isset($editData['startDate'])): echo $editData['startDate'];
                                                        elseif (isset($_GET['startDate'])):
                                                            echo $_GET['startDate'];
                                                        else:
                                                            echo date("d-m-Y");
                                                        endif; ?>" title="Start Date"
                                                        class="form-control date-field required border  <?php if ($validation->hasError('startDate')): ?> field_error <?php endif; ?>"
                                                        placeholder="Start Date">

                                                    <?php if ($validation->hasError('startDate')): ?>
                                                        <span for="startDate" generated="true"
                                                            class="error"><?php echo $validation->getError('startDate'); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-3 col-12">
                                                <div class="form-group">
                                                    <input type="text" name="endDate" id="endDate" value="<?php if (set_value('endDate')): echo set_value('endDate');
                                                    elseif (isset($editData['endDate'])): echo $editData['endDate'];
                                                    elseif (isset($_GET['endDate'])):
                                                        echo $_GET['endDate'];
                                                    else:
                                                        echo date("d-m-Y");
                                                    endif; ?>"
                                                        title="End Date"
                                                        class="form-control date-field required border  <?php if ($validation->hasError('endDate')): ?> field_error <?php endif; ?>"
                                                        placeholder="Select End Date">

                                                    <?php if ($validation->hasError('endDate')): ?>
                                                        <span for="endDate" generated="true"
                                                            class="error"><?php echo $validation->getError('endDate'); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 col-md-6 col-12">
                                                <div class="form-group">
                                                    <button type="submit" class="btn btnsumit w-100">Submit</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="theme_table table-responsive bg-white border-0">
                                            <table id="misDataTable" class="table table-bordered" style="width:100%">
                                                <thead>
                                                    <tr role="row">
                                                        <th>Sno.</th>
                                                        <th>Date</th>
                                                        <th>Time</th>
                                                        <th>Bowser No</th>
                                                        <th>Product</th>
                                                        <th>Price</th>
                                                        <th>Quantity</th>
                                                        <th>Amount</th>
                                                        <!-- <th>Totalizer</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if ($allData):
                                                        // Show Receive Fuel Data
                                                        $i = $first;
                                                        foreach ($allData as $data):
                                                            ?>
                                                            <tr>
                                                                <td><?= $i ?></td>
                                                                <td><?= date("d-m-Y", strtotime($data['fuelingStopTime'])) ?></td>
                                                                <td><?= date("H:i:s", strtotime($data['fuelingStopTime'])) ?></td>
                                                                <td><?= $data['dispenser']['bowserNo'] ?></td>
                                                                <td><?= $data['product']['name'] ?></td>
                                                                <td><?= number_format($data['unitPrice'], 2) ?></td>
                                                                <td><?= number_format($data['deliveredQuantity'], 2) ?></td>
                                                                <td><?= number_format($data['totalAmount'], 2) ?></td>
                                                                <!-- <td><?= number_format($data['finalTotalizer'], 2) ?></td> -->
                                                            </tr>
                                                            <?php
                                                            $i++;
                                                        endforeach;
                                                    else: ?>
                                                        <tr role="row" class="even text-danger">
                                                            <td colspan="8" align="center">Data not found.</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>

                                            <div class="form-row w-100 p-4 border-top">
                                                <div class="col-sm-5">
                                                    <div class="dataTables_info" id="datatable-responsive_info"
                                                        role="status" aria-live="polite">
                                                        <?php echo $noOfContent; ?>
                                                    </div>
                                                </div>
                                                <div class="col-sm-7">
                                                    <div class="dataTables_paginate paging_simple_numbers"
                                                        id="datatable-responsive_paginate">
                                                        <?php if ($allData):
                                                            echo $paginationData;
                                                        endif; ?>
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
        </div>
        <!-- /.row -->
</div><!-- /.container-fluid -->
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php echo $this->endSection() ?>
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('jsSection') ?>

<script>
    $(function () {
        $(".date-field").datepicker({
            dateFormat: "dd-mm-yy"
        });
    });
</script>


<!--Live Fueling Firebase -->
<script type="module">
    // Import the functions you need from the SDKs you need
    import { initializeApp } from "https://www.gstatic.com/firebasejs/9.9.1/firebase-app.js";
    import { getDatabase, ref, onValue, set, child, get } from "https://www.gstatic.com/firebasejs/9.9.1/firebase-database.js";
    import { getAnalytics } from "https://www.gstatic.com/firebasejs/9.9.1/firebase-analytics.js";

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

    const franchiseeId = "<?= !empty($dispenserData) ? $dispenserData['franchise'] : '' ?>";
    const dispenserId = "<?= !empty($dispenserData) ? $dispenserData['_id'] : '' ?>";

    // console.log(`franchise${franchiseeId}/tank_status/tank${dispenserId}`);
    const dbRef = ref(db, `${franchiseeId}/live_fueling/${dispenserId}`);

    onValue(dbRef, (snapshot) => {
        const value = snapshot.val();
        const currentTime = new Date().getTime();

        if (value) {
            if ((currentTime - value.update_time) > 600000) {
                $(`#dispenserStatus${dispenserId}`).html('<span class="sta_box idle d-inline">Disconnected</span>');
            } else {
                // if (value.status == 'ONLINE') {
                $(`#dispenserStatus${dispenserId}`).html(`<span class="sta_box active d-inline">${value.status}</span>`);
                // } else {
                //     $(`#dispenserStatus${dispenserId}`).html('<span class="sta_box idle d-inline">Disconnected</span>');
                // }
            }

            $(`#dispenserPumpNo${dispenserId}`).html(parseFloat(value.pump_no).toFixed(2));
            $(`#dispenserNozzleNo${dispenserId}`).html(parseFloat(value.nozzle_no).toFixed(2));
            $(`#dispenserProduct${dispenserId}`).html(value.product);
            $(`#dispenserVol${dispenserId}`).html(parseFloat(value.volume).toFixed(2));
            $(`#dispenserPrice${dispenserId}`).html(parseFloat(value.amount).toFixed(2));
            $(`#dispenserRate${dispenserId}`).html(parseFloat(value.rate).toFixed(2));
            $(`#dispenserAssetNo${dispenserId}`).html(value.asset_no);
        }


    }, (errorObject) => {
        console.log('The read failed: ' + errorObject.name);
    });
</script>



<?php echo $this->endSection() ?>
<!-- /footer content -->
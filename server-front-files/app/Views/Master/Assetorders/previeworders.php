<?php echo $this->extend('Layouts/Addedit') ?>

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
      <div class="maincardbox mb-2">
        <div class="form-row mb-2">
          <div class="col-lg-12 col-12">
            <div class="form-row mb-2 align-items-center">
              <div class="col-lg-6 col-md-12">
                <div class="pump_dispa_main">
                  <h5 class="heading_title mb-0">Preview Asset Orders</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('FRONT_ASSET_ORDER_URL'); ?>" class="singbtn mb-0 btn">Back</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <?php if ($error): ?>
          <div class="col-md-12 text-danger mb-3 error">
            <?php echo $error ?>
          </div>
        <?php endif; ?>

        <!-- Data Table Starts here -->
        <div class="form-row">
          <div class="col-md-3"></div>
          <div class="col-md-6 col-12">
            <form action="<?= $forAction ?>" method="post" class="form-group">
              <div class="theme_table table-responsive bg-white border-0" style="">
                <table id="orderDataTable" class="table table-bordered" style="width:100%">
                  <thead>
                    <tr role="row">
                      <th>Select</th>
                      <th>Asset No</th>
                      <th>Quantity</th>
                      <th style="min-width: 100px;">Edit</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i = 0;
                    if ($ordersData):
                      foreach ($ordersData as $assetOrder):
                        ?>
                        <tr role="row" class="odd">
                          <td>
                            <div class="form-group form-check">
                              <input type="checkbox" class="form-check-input" id="select_<?= $assetOrder['assetNo'] ?>"
                                checked name="selectCheckbox_<?= $assetOrder['assetNo'] ?>">
                            </div>
                          </td>
                          <td><?= $assetOrder['assetNo'] ?></td>
                          <td>
                            <input type="hidden" name="assetId_<?= $assetOrder['assetNo'] ?>"
                              value="<?= $assetOrder['assetId'] ?>">
                            <input type="hidden" name="assetTagId_<?= $assetOrder['assetNo'] ?>"
                              value="<?= $assetOrder['assetTagId'] ?>">
                            <input type="hidden" name="dataId_<?= $assetOrder['assetNo'] ?>"
                              value="<?= $assetOrder['dataId'] ?>">
                            <input type="text" id="quantity_<?= $assetOrder['assetNo'] ?>"
                              name="quantity_<?= $assetOrder['assetNo'] ?>"
                              class="form-control quantity-field number rounded" readonly placeholder="Enter Quantity"
                              value="<?= $assetOrder['quantity'] ?>">
                            <span id="error_<?= $assetOrder['assetNo'] ?>" class="text-danger text-small"></span>
                          </td>
                          <td>
                            <button type="button" id="editBtn_<?= $assetOrder['assetNo'] ?>"
                              class="singbtn btn w-100 p-2 editbtn">Edit</button>
                          </td>
                        </tr>
                        <?php
                        $i++;
                      endforeach;
                    endif; ?>
                  </tbody>
                </table>

                <div class="form-row w-100">
                  <div class="col-md-9"></div>
                  <div class="col-md-3">
                    <button type="button" class="singbtn btn w-100 mt-4 p-2" id="placeOrderBtn" name="placeOrder"
                      value="placeOrder">Place Order</button>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="col-md-3"></div>
        </div>
        <!-- Data Table Ends here -->
      </div>

    </div>
    <!-- /.row -->
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
  let oTable = undefined;
  $(function () {
    oTable = new DataTable('#orderDataTable', {
      scrollX: true,
    });

    $('#orderDataTable_info').hide();
  });

  $(function () {
    $(".date-field").datepicker({
      dateFormat: "yy-mm-dd",
      minDate: 0
    });
  });

  $('#placeOrderBtn').on('click', (event) => {
    event.preventDefault();

    var sData = $('input', oTable.rows().nodes()).serializeArray();
    var orderData = {};
    console.log(sData);

    sData.forEach(function (item) {
      var nameParts = item.name.split('_');
      var key = nameParts[0];
      var id = nameParts[1];

      if (!orderData[id]) {
        orderData[id] = {};
      }

      orderData[id][key] = item.value;
    });

    console.log(orderData);
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>submitAssetOrders',
      data: {
        orderData,
      },
      success: function (response) {
        console.log(response);
        const resData = JSON.parse(response);
        console.log(resData);

        if (resData.status) {
          alertMessageModelPopup(resData.message, 'Success');

          setTimeout(() => {
            if (resData.redirectURL) {
              window.location.href = resData.redirectURL;
            }
          }, 1000);
        }
      }
    });
  })

  $(".editbtn").on("click", function () {
    const html = $(this).html();
    console.log(html);
    const fieldId = $(this).attr('id');
    const count = fieldId.split('_')[1];

    if (html == 'Edit') {
      $(`#quantity_${count}`).prop('readonly', false);
      $(this).html('Save');
    } else if (html == 'Save') {
      $(`#quantity_${count}`).prop('readonly', true);
      $(this).html('Edit');
    }
  });

  $(".quantity-field").on("input", function () {
    const value = $(this).val();
    const fieldId = $(this).attr('id');
    const count = fieldId.split('_')[1];
    const errorSpan = $(`#error_${count}`);

    if (value && isNumeric(value) && value > 0) {
      console.log('is Numeric');
      $(`#select_${count}`).prop('checked', true);
      errorSpan.text('');
    } else if (value == "") {
      console.log('Empty Value')
      $(`#select_${count}`).prop('checked', false);
      errorSpan.text('');
    } else {
      console.log("Value: ", value);
      $(`#select_${count}`).prop('checked', false);
      errorSpan.text('Please enter a number greater than 0');
    }
  });

  function isNumeric(value) {
    let result = true;
    if (!/^[0-9]+$/.test(value)) {
      result = false;
    }

    return result;
  }
</script>

<!-- State / District -->
<script type="text/javascript">
  var company = "<?= (!empty($company)) ? $company : 0 ?>";
  var franchise = "<?= (!empty($franchise)) ? $franchise : 0 ?>";

  console.log('Fetching Customer On LOad.. Company: ', company, ' Customer: ', franchise);
  getFranchiseByCompany(company, franchise);

  $(document).on('change', '#currentPageForm #company', function () {
    var company = $(this).val();
    var franchise = '';
    getFranchiseByCompany(company, franchise);
  });

  function getFranchiseByCompany(companyId, franchiseId) {
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>getFranchiseByCompany',
      data: {
        companyId: companyId,
        franchiseId: franchiseId
      },
      success: function (response) {
        $("#currentPageForm #franchise").html(response);
      }
    });
  }
</script>

<script type="text/javascript">
  $(document).ready(function () {
    <?php if ($error): ?>
      console.log('<?= $error ?>')
      alertMessageModelPopup('<?php echo $error; ?>', 'Error');
    <?php endif; ?>
  });
</script>
<?php echo $this->endSection() ?>
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('footerContent') ?>
<?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
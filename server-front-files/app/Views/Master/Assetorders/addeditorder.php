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
                  <h5 class="heading_title mb-0">Manage Asset Order</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('JPSbackendAssetOrderListing'); ?>" class="singbtn mb-0 btn">Back</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <form class="form-row" action="<?php echo $forAction; ?>" method="get" name="currentPageForm"
          id="currentPageForm" data-parsley-validate>

          <?php if ($error): ?>
            <div class="col-md-12 text-danger mb-3 error">
              <?php echo $error ?>
            </div>
          <?php endif; ?>

          <div class="col-md-3"></div>
          <div class="col-md-6">
            <div class="form-row">

              <?php if (!empty($companyData)): ?>
                <div class="col-lg-3 col-md-6 col-12">
                  <div class="form-group">
                    <label for="company">Company <span class="required">*</span></label>
                    <?php if (set_value('company')): $company = set_value('company');
                    elseif (isset($_GET['company'])):
                      $company = $_GET['company'];
                    else:
                      $company = '';
                    endif; ?>
                    <select name="company" id="company" class="form-control rounded required">
                      <option value="">Select company</option>
                      <?php foreach ($companyData as $companyInfo): ?>
                        <option value="<?php echo $companyInfo['_id']; ?>" <?php if ($company == $companyInfo['_id']):
                             echo 'selected=""';
                           endif; ?>><?php echo $companyInfo['name']; ?></option>
                      <?php endforeach; ?>
                    </select>
                    <?php if ($validation->hasError('company')): ?>
                      <span for="company" generated="true"
                        class="error"><?php echo $validation->getError('company'); ?></span>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endif; ?>
  
              <?php if (empty($franchiseId)): ?>
                <div class="col-lg-3 col-md-6 col-12">
                  <div class="form-group">
                    <label for="franchise">Customer <span class="required">*</span></label>
                    <?php if (set_value('franchise')): $franchise = set_value('franchise');
                    elseif (isset($_GET['franchise'])):
                      $franchise = $_GET['franchise'];
                    else:
                      $franchise = '';
                    endif; ?>
                    <select name="franchise" id="franchise" class="form-control rounded required">
                      <option value="">Select Customer</option>
                    </select>
                    <?php if ($validation->hasError('franchise')): ?>
                      <span for="franchise" generated="true"
                        class="error"><?php echo $validation->getError('franchise'); ?></span>
                    <?php endif; ?>
                  </div>
                </div>
              <?php else: ?>
                <input type="hidden" name="franchise" id="franchise" value="<?= $franchiseId ?>">
              <?php endif; ?>
  
              <div class="col-lg-3 col-md-6 col-12">
                <div class="form-group">
                  <label for="deliveryDate">Delivery Date <span class="required">*</span></label>
                  <input type="text" name="deliveryDate" id="deliveryDate" value="<?php if (set_value('deliveryDate')): echo set_value('deliveryDate');
                  elseif (isset($_GET['deliveryDate'])):
                    echo $_GET['deliveryDate'];
                  endif; ?>"
                    class="form-control date-field rounded required <?php if ($validation->hasError('deliveryDate')): ?> field_error <?php endif; ?>"
                    placeholder="Delivery Date">
                  <?php if ($validation->hasError('deliveryDate')): ?>
                    <span for="deliveryDate" generated="true"
                      class="error"><?php echo $validation->getError('deliveryDate'); ?></span>
                  <?php endif; ?>
                </div>
              </div>
  
              <div class="col-lg-3 col-md-6 col-12">
                <div class="form-group mt-2">
                  <button class="singbtn btn mt-4 p-2 w-100">Submit</button>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3"></div>
        </form>
        <!-- Filter Form Ends Here -->

        <!-- Data Table Starts here -->
         <div class="form-row">
           <div class="col-md-3"></div>
          <form action="<?= $forAction ?>" method="post" class="form-group col-md-6 col-12">
            <div class="theme_table table-responsive bg-white border-0" style="">
              <table id="orderDataTable" class="table table-bordered" style="width:100%">
                <thead>
                  <tr role="row">
                    <th>Select</th>
                    <th>Asset No</th>
                    <th>Quantity</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($ordersData):
                    foreach ($ordersData as $assetOrder):
                      ?>
                      <tr role="row" class="odd">
                        <td>
                          <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="select_<?= $assetOrder['assetNo'] ?>"
                              <?= !empty($assetOrder['quantity']) ? 'checked' : '' ?>
                              name="selectCheckbox_<?= $assetOrder['assetNo'] ?>">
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
                            name="quantity_<?= $assetOrder['assetNo'] ?>" class="form-control quantity-field number rounded"
                            placeholder="Enter Quantity" value="<?= $assetOrder['quantity'] ?>">
                          <span id="error_<?= $assetOrder['assetNo'] ?>" class="text-danger text-small"></span>
                        </td>
                      </tr>
                      <?php
                    endforeach;
                  else:
                    if ($assetOrdersData):
                      foreach ($assetOrdersData as $assetOrder):
                        ?>
                        <tr role="row" class="odd">
                          <td>
                            <div class="form-group form-check">
                              <input type="checkbox" class="form-check-input" id="select_<?= $assetOrder['asset']['assetNo'] ?>"
                                checked name="selectCheckbox_<?= $assetOrder['asset']['assetNo'] ?>">
                            </div>
                          </td>
                          <td><?= $assetOrder['asset']['assetNo'] ?></td>
                          <td>
                            <input type="hidden" name="assetId_<?= $assetOrder['asset']['assetNo'] ?>"
                              value="<?= $assetOrder['asset']['_id'] ?>">
                            <input type="hidden" name="assetTagId_<?= $assetOrder['asset']['assetNo'] ?>"
                              value="<?= $assetOrder['assetTagId'] ?>">
                            <input type="hidden" name="dataId_<?= $assetOrder['asset']['assetNo'] ?>"
                              value="<?= $assetOrder['_id'] ?>">
                            <input type="text" id="quantity_<?= $assetOrder['asset']['assetNo'] ?>"
                              name="quantity_<?= $assetOrder['asset']['assetNo'] ?>"
                              class="form-control quantity-field number rounded" placeholder="Enter Quantity"
                              value="<?= $assetOrder['quantity'] ?>">
                            <span id="error_<?= $assetOrder['asset']['assetNo'] ?>" class="text-danger text-small"></span>
                          </td>
                        </tr>
                        <?php
                      endforeach;
                    endif;
  
                    if ($assetsData):
                      foreach ($assetsData as $asset):
                        ?>
                        <tr role="row" class="odd">
                          <td>
                            <div class="form-group form-check">
                              <input type="checkbox" class="form-check-input" id="select_<?= $asset['assetNo'] ?>"
                                name="selectCheckbox_<?= $asset['assetNo'] ?>">
                            </div>
                          </td>
                          <td><?= $asset['assetNo'] ?></td>
                          <td>
                            <input type="hidden" name="assetId_<?= $asset['assetNo'] ?>" value="<?= $asset['_id'] ?>" />
                            <input type="hidden" name="assetTagId_<?= $asset['assetNo'] ?>" value="<?= $asset['tagId'] ?>" />
                            <input type="hidden" name="dataId_<?= $asset['assetNo'] ?>" value="" />
                            <input type="text" id="quantity_<?= $asset['assetNo'] ?>" name="quantity_<?= $asset['assetNo'] ?>"
                              class="form-control quantity-field number rounded" placeholder="Enter Quantity">
                            <span id="error_<?= $asset['assetNo'] ?>" class="text-danger text-small"></span>
                          </td>
                        </tr>
                      <?php endforeach;
                    endif;
                  endif; ?>
                </tbody>
              </table>
  
              <div class="form-row w-100">
                <div class="col-md-9"></div>
                <div class="col-md-3">
                  <button type="button" class="singbtn btn w-100 mt-4 p-2" id="previewBtn" name="previewOrder"
                    value="previewOrder">Preview Order</button>
                </div>
              </div>
            </div>
          </form>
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

  $('#previewBtn').on('click', (event) => {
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
      url: '<?php echo $PATH_TO_CONTROLLER; ?>submitPreviewOrder',
      data: {
        orderData,
      },
      success: function (response) {
        console.log(response);
        const resData = JSON.parse(response);
        console.log(resData);

        if (resData.redirectURL) {
          window.location.href = resData.redirectURL;
        }
      }
    });
  })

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
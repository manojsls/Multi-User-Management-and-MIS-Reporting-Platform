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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Asset Order</h5>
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
        <form class="form-row" action="<?php echo $forAction; ?>" method="post" name="currentPageForm"
          id="currentPageForm" data-parsley-validate enctype="multipart/form-data">

          <?php if ($error): ?>
            <div class="col-md-12 text-danger mb-3 error">
              <?php echo $error ?>
            </div>
          <?php endif; ?>

          <input type="hidden" name="dataId" id="dataId" value="<?php echo $editId; ?>">

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="company">Company <span class="required">*</span></label>
              <?php if (set_value('company')): $company = set_value('company');
              elseif (isset($editData['company'])):
                $company = $editData['company'];
              else:
                $company = '';
              endif; ?>
              <select name="company" id="company" class="form-control rounded required">
                <option value="">Select company</option>
                <?php if (!empty($companyData)):
                  foreach ($companyData as $companyInfo): ?>
                    <option value="<?php echo $companyInfo['_id']; ?>" <?php if ($company == $companyInfo['_id']):
                                                                        echo 'selected=""';
                                                                      endif; ?>><?php echo $companyInfo['name']; ?></option>
                <?php endforeach;
                endif; ?>
              </select>
              <?php if ($validation->hasError('company')): ?>
                <span for="company" generated="true" class="error"><?php echo $validation->getError('company'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="franchise">Franchise <span class="required">*</span></label>
              <?php if (set_value('franchise')): $franchise = set_value('franchise');
              elseif (isset($editData['franchise'])):
                $franchise = $editData['franchise'];
              else:
                $franchise = '';
              endif; ?>
              <select name="franchise" id="franchise" class="form-control rounded required">
                <option value="">Select Franchise</option>
              </select>
              <?php if ($validation->hasError('franchise')): ?>
                <span for="franchise" generated="true"
                  class="error"><?php echo $validation->getError('franchise'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="asset">Asset <span class="required">*</span></label>
              <?php if (set_value('asset')): $asset = set_value('asset');
              elseif (isset($editData['asset'])):
                $asset = $editData['asset'];
              else:
                $asset = '';
              endif; ?>
              <select name="asset" id="asset" class="form-control rounded required">
                <option value="">Select Asset</option>
              </select>
              <?php if ($validation->hasError('asset')): ?>
                <span for="asset" generated="true"
                  class="error"><?php echo $validation->getError('asset'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="quantity">Quantity <span class="required">*</span></label>
              <input type="number" name="quantity" id="quantity" value="<?php if (set_value('quantity')): echo set_value('quantity');
                                                              elseif (isset($editData['quantity'])):
                                                                echo $editData['quantity'];
                                                              endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('quantity')): ?> field_error <?php endif; ?>"
                placeholder="Quantity">
              <?php if ($validation->hasError('quantity')): ?>
                <span for="quantity" generated="true" class="error"><?php echo $validation->getError('quantity'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="deliveryDate">Delivery Date <span class="required">*</span></label>
              <input type="text" name="deliveryDate" id="deliveryDate" value="<?php if (set_value('deliveryDate')): echo set_value('deliveryDate');
                                                                    elseif (isset($editData['deliveryDate'])):
                                                                      echo $editData['deliveryDate'];
                                                                    endif; ?>"
                class="form-control date-field rounded required <?php if ($validation->hasError('deliveryDate')): ?> field_error <?php endif; ?>"
                placeholder="Delivery Date">
              <?php if ($validation->hasError('deliveryDate')): ?>
                <span for="deliveryDate" generated="true" class="error"><?php echo $validation->getError('deliveryDate'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group mt-2">
              <button class="singbtn btn mt-4 p-2 w-100" name="saveChanges" value="Submit">Submit</button>
            </div>
          </div>
        </form>
      </div>

    </div>
    <!-- /.row -->
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
    $(function() {
        $(".date-field").datepicker({
            dateFormat: "yy-mm-dd"
        });
    });
</script>

<!-- State / District -->
<script type="text/javascript">
  var company = "<?= (!empty($company)) ? $company : 0 ?>";
  var franchise = "<?= (!empty($franchise)) ? $franchise : 0 ?>";
  var assetId = "<?= (!empty($asset)) ? $asset : 0 ?>";

  console.log('Fetching Franchise On LOad.. Company: ', company, ' Franchise: ', franchise);
  getFranchiseByCompany(company, franchise);
  getAssetByFranchise(franchise, assetId);

  $(document).on('change', '#currentPageForm #company', function() {
    var company = $(this).val();
    var franchise = '';
    getFranchiseByCompany(company, franchise);
  });

  $(document).on('change', '#currentPageForm #franchise', function() {
    var franchiseId = $(this).val();
    var assetId = '';
    getAssetByFranchise(franchiseId, assetId);
  });

  function getFranchiseByCompany(companyId, franchiseId) {
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>getFranchiseByCompany',
      data: {
        companyId: companyId,
        franchiseId: franchiseId
      },
      success: function(response) {
        $("#currentPageForm #franchise").html(response);
      }
    });
  }

  function getAssetByFranchise(franchiseId, assetId) {
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>getAssetByFranchise',
      data: {
        franchiseId: franchiseId,
        assetId: assetId,
      },
      success: function(response) {
        $("#currentPageForm #asset").html(response);
      }
    });
  }
</script>

<script type="text/javascript">
  $(document).ready(function() {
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
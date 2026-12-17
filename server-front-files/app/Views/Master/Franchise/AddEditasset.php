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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Asset</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                 
                  <a href="<?php echo session('backendCompanyBPClDataAssetList'); ?>" class="singbtn mb-0 btn">Back</a>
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
              <label for="assetNo">Asset Id. <span class="required">*</span></label>
              <input type="text" name="assetNo" id="assetNo" value="<?php if (set_value('assetNo')): echo set_value('assetNo'); elseif (isset($editData['assetNo'])):
                echo $editData['assetNo'];
              endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('assetNo')): ?> field_error <?php endif; ?>"
                placeholder="Asset Id">
              <?php if ($validation->hasError('assetNo')): ?>
                <span for="assetNo" generated="true" class="error"><?php echo $validation->getError('assetNo'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="assetRegNo">Registration No.</label>
              <input type="text" name="assetRegNo" id="assetRegNo" value="<?php if (set_value('assetRegNo')): echo set_value('assetRegNo'); elseif (isset($editData['assetRegNo'])):
                echo $editData['assetRegNo'];
              endif; ?>"
                class="form-control rounded <?php if ($validation->hasError('assetRegNo')): ?> field_error <?php endif; ?>"
                placeholder="Registration No">
              <?php if ($validation->hasError('assetRegNo')): ?>
                <span for="assetRegNo" generated="true" class="error"><?php echo $validation->getError('assetRegNo'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="tagId">Tag Id. <span class="required">*</span></label>
              <input type="text" name="tagId" id="tagId" value="<?php if (set_value('tagId')): echo set_value('tagId'); elseif (isset($editData['tagId'])):
                echo $editData['tagId'];
              endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('tagId')): ?> field_error <?php endif; ?>"
                placeholder="Tag Id">
              <?php if ($validation->hasError('tagId')): ?>
                <span for="tagId" generated="true" class="error"><?php echo $validation->getError('tagId'); ?></span>
              <?php endif; ?>
            </div>
          </div>
        
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="registrationYear">Registration Year <span class="required">*</span></label>
              <input type="number" name="registrationYear" id="registrationYear" value="<?php if (set_value('registrationYear')): echo set_value('registrationYear'); elseif (isset($editData['registrationYear'])):
                echo $editData['registrationYear'];
              endif; ?>"
                class="form-control rounded required number <?php if ($validation->hasError('registrationYear')): ?> field_error <?php endif; ?>"
                placeholder="Registration Year">
              <?php if ($validation->hasError('registrationYear')): ?>
                <span for="registrationYear" generated="true" class="error"><?php echo $validation->getError('registrationYear'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="assetType">Asset Type <span class="required">*</span></label>
              <input type="text" name="assetType" id="assetType" value="<?php if (set_value('assetType')): echo set_value('assetType'); elseif (isset($editData['assetType'])):
                echo $editData['assetType'];
              endif; ?>"
                class="form-control rounded required  <?php if ($validation->hasError('assetType')): ?> field_error <?php endif; ?>"
                placeholder="Asset Type">
              <?php if ($validation->hasError('assetType')): ?>
                <span for="assetType" generated="true" class="error"><?php echo $validation->getError('assetType'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          
          
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="vendorName">Vendor Name</label>
              <input type="text" name="vendorName" id="vendorName" value="<?php if (set_value('vendorName')): echo set_value('vendorName'); elseif (isset($editData['vendorName'])):
                echo $editData['vendorName'];
              endif; ?>"
                class="form-control rounded <?php if ($validation->hasError('vendorName')): ?> field_error <?php endif; ?>"
                placeholder="Vendor Name">
              <?php if ($validation->hasError('vendorName')): ?>
                <span for="vendorName" generated="true" class="error"><?php echo $validation->getError('vendorName'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="vendorEmail">Vendor Email</label>
              <input type="text" name="vendorEmail" id="vendorEmail" value="<?php if (set_value('vendorEmail')): echo set_value('vendorEmail'); elseif (isset($editData['vendorEmail'])):
                echo $editData['vendorEmail'];
              endif; ?>"
                class="form-control rounded <?php if ($validation->hasError('vendorEmail')): ?> field_error <?php endif; ?>"
                placeholder="Vendor Email">
              <?php if ($validation->hasError('vendorEmail')): ?>
                <span for="vendorEmail" generated="true" class="error"><?php echo $validation->getError('vendorEmail'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="vendorPhone">Vendor Phone</label>
              <input type="text" name="vendorPhone" id="vendorPhone" value="<?php if (set_value('vendorPhone')): echo set_value('vendorPhone'); elseif (isset($editData['vendorPhone'])):
                echo $editData['vendorPhone'];
              endif; ?>"
                class="form-control rounded <?php if ($validation->hasError('vendorPhone')): ?> field_error <?php endif; ?>"
                placeholder="Vendor Phone">
              <?php if ($validation->hasError('vendorPhone')): ?>
                <span for="vendorPhone" generated="true" class="error"><?php echo $validation->getError('vendorPhone'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          
          
          <div class="col-lg-4 col-md-6 col-12 d-none">
            <div class="form-group">
              <label for="dailyLimit">Daily Limit <span class="required">*</span></label>
              <input type="number" name="dailyLimit" id="dailyLimit" value="<?php if (set_value('dailyLimit')): echo set_value('dailyLimit'); elseif (isset($editData['dailyLimit'])):
                echo $editData['dailyLimit'];
              endif; ?>"
                class="form-control rounded required number <?php if ($validation->hasError('dailyLimit')): ?> field_error <?php endif; ?>"
                placeholder="Daily Limit">
              <?php if ($validation->hasError('dailyLimit')): ?>
                <span for="dailyLimit" generated="true" class="error"><?php echo $validation->getError('dailyLimit'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12 d-none">
            <div class="form-group">
              <label for="monthlyLimit">Monthly Limit <span class="required">*</span></label>
              <input type="number" name="monthlyLimit" id="monthlyLimit" value="<?php if (set_value('monthlyLimit')): echo set_value('monthlyLimit'); elseif (isset($editData['monthlyLimit'])):
                echo $editData['monthlyLimit'];
              endif; ?>"
                class="form-control rounded required number <?php if ($validation->hasError('monthlyLimit')): ?> field_error <?php endif; ?>"
                placeholder="Monthly Limit">
              <?php if ($validation->hasError('monthlyLimit')): ?>
                <span for="monthlyLimit" generated="true" class="error"><?php echo $validation->getError('monthlyLimit'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12 d-none">
            <div class="form-group">
              <label for="adhocLimit">Adhoc Limit <span class="required">*</span></label>
              <input type="number" name="adhocLimit" id="adhocLimit" value="<?php if (set_value('adhocLimit')): echo set_value('adhocLimit'); elseif (isset($editData['adhocLimit'])):
                echo $editData['adhocLimit'];
              endif; ?>"
                class="form-control rounded required number <?php if ($validation->hasError('adhocLimit')): ?> field_error <?php endif; ?>"
                placeholder="Adhoc Limit">
              <?php if ($validation->hasError('adhocLimit')): ?>
                <span for="adhocLimit" generated="true" class="error"><?php echo $validation->getError('adhocLimit'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group mt-2">
              <button class="singbtn btn mt-4 p-2 w-100" name="saveChanges" id="saveChanges"
                value="Submit">Submit</button>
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
  $(document).ready(function () {
    <?php if ($error): ?>
      alertMessageModelPopup('<?php echo $error; ?>', 'Error');
    <?php endif; ?>
  });
</script>
<?php echo $this->endSection() ?>
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('footerContent') ?>

<?php echo $this->endSection() ?>
<!-- /footer content -->
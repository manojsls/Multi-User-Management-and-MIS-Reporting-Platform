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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Product</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('JPSgeneralSettingsProductListing'); ?>" class="singbtn mb-0 btn">Back</a>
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
              <label for="name">Product Name <span class="required">*</span></label>
              <input type="text" name="name" id="name" value="<?php if (set_value('name')): echo set_value('name');
                                                              elseif (isset($editData['name'])):
                                                                echo $editData['name'];
                                                              endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('name')): ?> field_error <?php endif; ?>"
                placeholder="Name">
              <?php if ($validation->hasError('name')): ?>
                <span for="name" generated="true" class="error"><?php echo $validation->getError('name'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="shortName">Short Name <span class="required">*</span></label>
              <input type="text" name="shortName" id="shortName" value="<?php if (set_value('shortName')): echo set_value('shortName');
                                                                                        elseif (isset($editData['shortName'])):
                                                                                          echo $editData['shortName'];
                                                                                        endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('shortName')): ?> field_error <?php endif; ?>"
                placeholder="Short Name">
              <?php if ($validation->hasError('shortName')): ?>
                <span for="shortName" generated="true"
                  class="error"><?php echo $validation->getError('shortName'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="description">Description <span class="required">*</span></label>
              <input type="text" name="description" id="description" value="<?php if (set_value('description')): echo set_value('description');
                                                                                        elseif (isset($editData['description'])):
                                                                                          echo $editData['description'];
                                                                                        endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('description')): ?> field_error <?php endif; ?>"
                placeholder="Product Description">
              <?php if ($validation->hasError('description')): ?>
                <span for="description" generated="true"
                  class="error"><?php echo $validation->getError('description'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="colorCode">Color Code <span class="required">*</span></label>
              <input type="text" name="colorCode" id="colorCode" value="<?php if (set_value('colorCode')): echo set_value('colorCode');
                                                                                        elseif (isset($editData['colorCode'])):
                                                                                          echo $editData['colorCode'];
                                                                                        endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('colorCode')): ?> field_error <?php endif; ?>"
                placeholder="#f3b002">
              <?php if ($validation->hasError('colorCode')): ?>
                <span for="colorCode" generated="true"
                  class="error"><?php echo $validation->getError('colorCode'); ?></span>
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
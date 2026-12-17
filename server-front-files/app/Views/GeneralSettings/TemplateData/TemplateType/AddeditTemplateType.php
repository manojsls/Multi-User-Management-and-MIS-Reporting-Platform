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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Template Type</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('JPSgeneralSettingsTemplateTypeListing'); ?>" class="singbtn mb-0 btn">Back</a>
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
              <label for="name">Template Type Name <span class="required">*</span></label>
              <input type="text" name="name" id="name" value="<?php if (set_value('name')): echo set_value('name');
                                                              elseif (isset($editData['name'])):
                                                                echo $editData['name'];
                                                              endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('name')): ?> field_error <?php endif; ?>"
                placeholder="Type Name">
              <?php if ($validation->hasError('name')): ?>
                <span for="name" generated="true" class="error"><?php echo $validation->getError('name'); ?></span>
              <?php endif; ?>
            </div>
          </div>

         

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="order">Template Type order <span class="required">*</span></label>
              <input type="number" name="order" id="order" value="<?php if (set_value('order')): echo set_value('order');
                                                                                        elseif (isset($editData['order'])):
                                                                                          echo $editData['order'];
                                                                                        endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('order')): ?> field_error <?php endif; ?>"
                placeholder="Template Type order">
              <?php if ($validation->hasError('order')): ?>
                <span for="order" generated="true"
                  class="error"><?php echo $validation->getError('order'); ?></span>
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
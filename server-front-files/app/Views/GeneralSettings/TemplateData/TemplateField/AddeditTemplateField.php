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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Template Field</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('JPSgeneralSettingsTemplateFieldListing'); ?>" class="singbtn mb-0 btn">Back</a>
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
              <label for="fieldName">Template Field Name <span class="required">*</span></label>
              <input type="text" name="fieldName" id="fieldName" value="<?php if (set_value('fieldName')): echo set_value('fieldName');
                                                              elseif (isset($editData['fieldName'])):
                                                                echo $editData['fieldName'];
                                                              endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('fieldName')): ?> field_error <?php endif; ?>"
                placeholder="Field Name">
              <?php if ($validation->hasError('fieldName')): ?>
                <span for="fieldName" generated="true" class="error"><?php echo $validation->getError('fieldName'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="fieldDisplayName">Template Field Display Name <span class="required">*</span></label>
              <input type="text" name="fieldDisplayName" id="fieldDisplayName" value="<?php if (set_value('fieldDisplayName')): echo set_value('fieldDisplayName');
                                                                                        elseif (isset($editData['fieldDisplayName'])):
                                                                                          echo $editData['fieldDisplayName'];
                                                                                        endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('fieldDisplayName')): ?> field_error <?php endif; ?>"
                placeholder="Field Display Name">
              <?php if ($validation->hasError('fieldDisplayName')): ?>
                <span for="fieldDisplayName" generated="true"
                  class="error"><?php echo $validation->getError('fieldDisplayName'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="order">Template Field order <span class="required">*</span></label>
              <input type="number" name="order" id="order" value="<?php if (set_value('order')): echo set_value('order');
                                                                                        elseif (isset($editData['order'])):
                                                                                          echo $editData['order'];
                                                                                        endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('order')): ?> field_error <?php endif; ?>"
                placeholder="Template Field order">
              <?php if ($validation->hasError('order')): ?>
                <span for="order" generated="true"
                  class="error"><?php echo $validation->getError('order'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="populateType">Populate Type <span class="required">*</span></label>
              <?php if(set_value('populateType')): $populateType = set_value('populateType'); elseif(isset($editData['populateType'])): $populateType = $editData['populateType']; else: $populateType = 'Y'; endif; ?>
              <select name="populateType" id="populateType" class="form-control rounded required">
                    <option value="">Select populate Type</option>
                    <option value="Y"  <?php if($populateType == 'Y'): echo 'selected=""'; endif; ?>>Yes</option>
                    <option value="N"  <?php if($populateType == 'N'): echo 'selected=""'; endif; ?>>No</option>
                   
                  </select>
             
              <?php if ($validation->hasError('populateType')): ?>
                <span for="populateType" generated="true"
                  class="error"><?php echo $validation->getError('populateType'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12 " id="populateOnId" style="<?php if($populateType=='Y'): echo 'display:true'; else: echo 'display:none'; endif; ?>" >
            <div class="form-group " >
              <label for="populateOn">Populate On <span class="required">*</span></label>
              <input type="text" name="populateOn" id="populateOn" value="<?php if (set_value('populateOn')): echo set_value('populateOn');
                                                                                        elseif (isset($editData['populateOn'])):
                                                                                          echo $editData['populateOn'];
                                                                                        endif; ?>"
                class="form-control rounded  <?php if ($validation->hasError('populateOn')): ?> field_error <?php endif; ?>"
                placeholder="Populate On">
              <?php if ($validation->hasError('populateOn')): ?>
                <span for="populateOn" generated="true"
                  class="error"><?php echo $validation->getError('populateOn'); ?></span>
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
   $(document).on('change','#populateType',function(){  
      if($(this).val() == 'Y'){
        $("#populateOnId").show();
      } else {
        $("#populateOnId").hide();
      }
    });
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
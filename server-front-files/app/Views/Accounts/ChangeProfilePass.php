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
  <div class="maincardbox mb-2">
    <div class="form-row mb-2">
      <div class="col-lg-12 col-12">
        <div class="form-row mb-2 align-items-center">
          <div class="col-lg-6 col-md-12">
            <div class="pump_dispa_main">
              <h5 class="heading_title mb-0">Change Password</h5>
            </div>
          </div>
          <div class="col-lg-6 col-md-12 text-right">
            <div class="dispbtn">
              <a href="<?= base_url('/profile') ?>" class="singbtn mb-0 btn">Update Profile</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <form class="form-row" action="<?php echo base_url() ?>/change-profile-pass" method="post" name="currentPageForm"
      id="currentPageForm" data-parsley-validate>

      <?php if ($error): ?>
        <div class="col-md-12 text-danger mb-3 error">
          <?php echo $error ?>
        </div>
      <?php endif; ?>
      <div class="col-md-3">
        <label for="middle-name" class="form-label">Verify Email <span class="required">*</span></label>
        <input type="text" name="email" id="email" value="<?php if (set_value('email')):
          echo set_value('email');
        endif; ?>"
          class="form-control required email <?php if ($validation->hasError('email')): ?> field_error <?php endif; ?>"
          placeholder="Verify Email">
        <?php if ($validation->hasError('email')): ?>
          <span for="email" generated="true" class="error"><?php echo $validation->getError('email'); ?></span>
        <?php endif; ?>
      </div>

      <div class="col-md-12">
        <div class="form-row">
          <div class="col-md-3">
            <div class="form-group mt-2">
              <button class="singbtn btn mt-4 p-2 w-100" name="saveChanges" value="Submit">Submit</button>
            </div>
          </div>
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
<?php echo $this->endSection() ?>
<!-- /footer content -->
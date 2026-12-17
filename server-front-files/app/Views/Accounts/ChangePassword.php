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
              <a href="<?= base_url('/profile') ?>" class="singbtn mb-0 btn">Profile</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <form class="form-row" action="<?php echo base_url() ?>/change-password" method="post" name="currentPageForm"
      id="currentPageForm" data-parsley-validate>

      <?php if ($error): ?>
        <div class="col-md-12 text-danger mb-3 error">
          <?php echo $error ?>
        </div>
      <?php endif; ?>
      <input type="hidden" name="email" value="<?= $_GET['email'] ?? '' ?>">
      <div class="col-md-3 form-group mb-3">
        <input autocomplete='off' type="number" name="currentOtp" id="currentOtp" value="<?php if (set_value('currentOtp')):
          echo set_value('currentOtp');
        endif; ?>"
          class="form-control rounded required <?php if ($validation->hasError('currentOtp')): ?> field_error <?php endif; ?>"
          placeholder="OTP">
        <?php if ($validation->hasError('currentOtp')): ?>
          <span for="currentOtp" generated="true" class="error"><?php echo $validation->getError('currentOtp'); ?></span>
        <?php endif; ?>
      </div>
      <div class="col-md-3 form-group mb-3">
        <input autocomplete='off' type="password" name="newPassword" id="newPassword" value="<?php if (set_value('newPassword')):
          echo set_value('newPassword');
        endif; ?>"
          class="form-control rounded required <?php if ($validation->hasError('newPassword')): ?> field_error <?php endif; ?>"
          placeholder="Password">
        <?php if ($validation->hasError('newPassword')): ?>
          <span for="newPassword" generated="true"
            class="error"><?php echo $validation->getError('newPassword'); ?></span>
        <?php endif; ?>
      </div>
      <div class="col-md-3 form-group mb-3">
        <input autocomplete='off' type="password" name="confPassword" id="confPassword" value="<?php if (set_value('confPassword')):
          echo set_value('confPassword');
        endif; ?>"
          class="form-control rounded required <?php if ($validation->hasError('confPassword')): ?> field_error <?php endif; ?>"
          placeholder="Confirm Password">
        <?php if ($validation->hasError('confPassword')): ?>
          <span for="confPassword" generated="true"
            class="error"><?php echo $validation->getError('confPassword'); ?></span>
        <?php endif; ?>
      </div>
      <div class="col-md-12">
        <div class="row">
          <div class="col-md-3">
            <div class="form-group">
              <button class="singbtn btn p-2 w-100" name="saveChanges" value="Submit">Submit</button>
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
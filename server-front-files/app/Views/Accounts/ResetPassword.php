<?php echo $this->extend('Layouts/Login') ?>
<?php echo $this->section('content') ?>
<?php $validation = \Config\Services::validation(); ?>
<div class="form-row">
  <!-- <div class="col-lg-8 col-md-6 col-12">
      </div> -->
  <div class="col-lg-4 col-md-12">
    <div class="card card_pos">
      <div class="card-header text-center">
        <a href="#" class="h1">
          <img src="<?php echo str_replace("/index.php", "", base_url()) ?>/public/images/logo_1.png" alt=""
            class="img-fluid w-50">
        </a>
      </div>
      <div class="card-body">
        <p class="login-box-msg">Reset Password</p>

        <!--Add error class to show message-->
        <?php if ($error): ?>
          <div class="text-danger text-center mb-3 error">
            <?php echo $error ?>
          </div>
        <?php endif; ?>

        <form action="<?php echo base_url() ?>/reset-password" method="post" name="currentPageForm"
          id="currentPageForm">

          <input type="hidden" name="email" value="<?= $_GET['email'] ?>">
          <div class="form-group mb-3">
            <input autocomplete='off' type="number" name="currentOtp" id="currentOtp" value="<?php if (set_value('currentOtp')):
              echo set_value('currentOtp');
            endif; ?>"
              class="form-control required <?php if ($validation->hasError('currentOtp')): ?> field_error <?php endif; ?>"
              placeholder="OTP">
            <?php if ($validation->hasError('currentOtp')): ?>
              <span for="currentOtp" generated="true"
                class="error"><?php echo $validation->getError('currentOtp'); ?></span>
            <?php endif; ?>
          </div>
          <div class="form-group mb-3">
            <input autocomplete='off' type="password" name="newPassword" id="newPassword" value="<?php if (set_value('newPassword')):
              echo set_value('newPassword');
            endif; ?>"
              class="form-control required <?php if ($validation->hasError('newPassword')): ?> field_error <?php endif; ?>"
              placeholder="Password">
            <?php if ($validation->hasError('newPassword')): ?>
              <span for="newPassword" generated="true"
                class="error"><?php echo $validation->getError('newPassword'); ?></span>
            <?php endif; ?>
          </div>
          <div class="form-group mb-3">
            <input autocomplete='off' type="password" name="confPassword" id="confPassword" value="<?php if (set_value('confPassword')):
              echo set_value('confPassword');
            endif; ?>"
              class="form-control required <?php if ($validation->hasError('confPassword')): ?> field_error <?php endif; ?>"
              placeholder="Confirm Password">
            <?php if ($validation->hasError('confPassword')): ?>
              <span for="confPassword" generated="true"
                class="error"><?php echo $validation->getError('confPassword'); ?></span>
            <?php endif; ?>
          </div>

          <div class="col-12 mt-2 text-center">
            <button type="submit" name="recoverformSubmit" class="btn singbtn w-100" value="Login">Reset
              Password</button>
          </div>

          <div class="row mt-2">
            <div class="col-12 for_text text-center">
              <a href="<?php echo base_url('/'); ?>">Go to Login</a>
            </div>
          </div>

        </form>
      </div>
      <!-- /.card-body -->
    </div>
  </div>
</div>
<?php echo $this->endSection() ?>
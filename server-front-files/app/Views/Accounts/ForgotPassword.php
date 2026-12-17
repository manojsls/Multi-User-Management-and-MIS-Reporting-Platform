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
        <p class="login-box-msg">Forgot Password</p>

        <!--Add error class to show message-->
        <?php if ($error): ?>
          <div class="text-danger text-center mb-3 error">
            <?php echo $error ?>
          </div>
        <?php endif; ?>

        <form action="<?php echo base_url() ?>/forgot-password" method="post" name="currentPageForm"
          id="currentPageForm">
          <div class="form-group mb-3">
            <input autocomplete='off' type="text" name="userEmail" id="userEmail" value="<?php if (set_value('userEmail')):
              echo set_value('userEmail');
            else:
              echo '';
            endif; ?>"
              class="form-control required email <?php if ($validation->hasError('userEmail')): ?> field_error <?php endif; ?>"
              placeholder="Email">

            <?php if ($validation->hasError('userEmail')): ?>
              <span for="userEmail" generated="true" class="text-danger pl-1 error">
                <?php echo $validation->getError('userEmail'); ?>
              </span>
            <?php endif; ?>

            <!-- <div class="text-danger pl-1 error  d-none">Email is required</div> -->
          </div>

          <!-- /.col -->
          <div class="col-12 mt-2 text-center">
            <button type="submit" name="recoverformSubmit" class="btn singbtn w-100" value="Login">Forget
              Password</button>
          </div>
          <!-- /.col -->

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
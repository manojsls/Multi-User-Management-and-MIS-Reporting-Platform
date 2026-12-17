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
                  <h5 class="heading_title mb-0">Profile</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn">
                  <a href="<?= base_url('/change-profile-pass') ?>" class="singbtn mb-0 btn">Change Password</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <form class="form-row" action="<?php echo base_url() ?>/profile" method="post" name="currentPageForm"
          id="currentPageForm" data-parsley-validate enctype="multipart/form-data">

          <?php if ($error): ?>
            <div class="col-md-12 text-danger mb-3 error">
              <?php echo $error ?>
            </div>
          <?php endif; ?>

          <div class="col-md-3 col-sm-3">
            <label class="form-label">Name <span class="required">*</span></label>
            <input type="text" name="name" id="name" value="<?php if (set_value('name')):
              echo set_value('name');
            else:
              echo $profileData['name'];
            endif; ?>"
              class="form-control required <?php if ($validation->hasError('name')): ?> field_error <?php endif; ?>"
              placeholder="Name">
            <?php if ($validation->hasError('name')): ?>
              <span for="name" generated="true" class="error"><?php echo $validation->getError('name'); ?></span>
            <?php endif; ?>
          </div>

          <div class="col-md-3 col-sm-3">
            <label class="form-label">Contact Person Name <span class="required">*</span></label>
            <input type="text" name="contactPersonName" id="contactPersonName" value="<?php if (set_value('contact_person')):
              echo set_value('contact_person');
            else:
              echo $profileData['contact_person'];
            endif; ?>"
              class="form-control required <?php if ($validation->hasError('contact_person')): ?> field_error <?php endif; ?>"
              placeholder="Contact Person Name">
            <?php if ($validation->hasError('contact_person')): ?>
              <span for="contact_person" generated="true"
                class="error"><?php echo $validation->getError('contact_person'); ?></span>
            <?php endif; ?>
          </div>
          <div class="col-md-3 col-sm-3">
            <label for="middle-name" class="form-label">Email <span class="required">*</span></label>
            <input type="text" name="email" id="email" value="<?php if (set_value('useremail')):
              echo set_value('useremail');
            else:
              echo $profileData['useremail'];
            endif; ?>"
              class="form-control required email <?php if ($validation->hasError('username')): ?> field_error <?php endif; ?>"
              placeholder="Email" disabled="disabled">
            <?php if ($validation->hasError('email')): ?>
              <span for="email" generated="true" class="error"><?php echo $validation->getError('email'); ?></span>
            <?php endif; ?>
          </div>
          <div class="col-md-3 col-sm-3">
            <label for="middle-name" class="form-label">Mobile <span class="required">*</span></label>
            <input type="text" name="phone" id="phone" value="<?php if (set_value('contact_num')):
              echo set_value('contact_num');
            else:
              echo $profileData['contact_num'];
            endif; ?>"
              class="form-control required <?php if ($validation->hasError('contact_num')): ?> field_error <?php endif; ?>"
              placeholder="Mobile">
            <?php if ($validation->hasError('contact_num')): ?>
              <span for="phone" generated="true" class="error"><?php echo $validation->getError('contact_num'); ?></span>
            <?php endif; ?>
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
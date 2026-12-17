<!-- <footer>
  <div class="pull-right">
    © <?php echo date('Y'); ?> <a href="https://www.Testing.com/">Testing Teletech Private Limited</a> All Right Reserved
  </div>
  <div class="clearfix"></div>
</footer> -->
<?php $this->session = \Config\Services::session(); ?>
<div class="alert-icon shadow-inner alertbox">
    <div class="alert alert-warning alert-success-style3 alert-st-bg2">
        <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
            <span class="icon-sc-cl" aria-hidden="true">×</span>
        </button>
        <p>Loading...</p>
    </div>
    <div class="alert alert-danger alert-mg-b alert-success-style4 alert-st-bg3">
        <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
            <span class="icon-sc-cl" aria-hidden="true">×</span>
        </button>
        <p>Loading...</p>
    </div>
    <div class="alert alert-success alert-success-style1 alert-st-bg">
        <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
            <span class="icon-sc-cl" aria-hidden="true">×</span>
        </button>
        <p>Loading...</p>
    </div>
    <div class="alert alert-info alert-success-style2 alert-st-bg1">
        <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">
            <span class="icon-sc-cl" aria-hidden="true">×</span>
        </button>
        <p>Loading...</p>
    </div>
</div>
<script>
<?php if($this->session->getFlashdata('alert_warning')): ?>
  alertMessageModelPopup('<?php echo $this->session->getFlashdata('alert_warning'); ?>','Warning');
<?php elseif($this->session->getFlashdata('alert_error')): ?>
  alertMessageModelPopup('<?php echo $this->session->getFlashdata('alert_error'); ?>','Error');
<?php elseif($this->session->getFlashdata('alert_success')): ?>
  alertMessageModelPopup('<?php echo $this->session->getFlashdata('alert_success'); ?>','Success');
<?php elseif($this->session->getFlashdata('alert_info')): ?>
  alertMessageModelPopup('<?php echo $this->session->getFlashdata('alert_success'); ?>','Info');
<?php endif; ?>
///////////     ALERT MESSAGE MODEL     ///////////////////
function alertMessageModelPopup(message,type){  
    console.log(message);
    console.log(type);
  $(".alert-icon.alertbox").addClass("active"); 
  $(".alert-icon.alertbox").children('.alert').css("display","none");
  if(type == 'Warning'){
    $(".alert-icon.alertbox").children('.alert-warning').css("display","block");
  $(".alert-icon.alertbox").children('.alert-warning').children('p').html(message);
  } else if(type == 'Error') {
    $(".alert-icon.alertbox").children('.alert-danger').css("display","block");
  $(".alert-icon.alertbox").children('.alert-danger').children('p').html(message);
  } else if(type == 'Success') {
        $(".alert-icon.alertbox").children('.alert-success').css("display","block");
  $(".alert-icon.alertbox").children('.alert-success').children('p').html(message);
  } else if(type == 'Info') {
    $(".alert-icon.alertbox").children('.alert-info').css("display","block");
  $(".alert-icon.alertbox").children('.alert-info').children('p').html(message);
  }
  setTimeout(AlertMessageModelPopupTimedOut, 5000);
}
function AlertMessageModelPopupTimedOut() { 
  $(".alert-icon.alertbox").removeClass("active");
}
</script>
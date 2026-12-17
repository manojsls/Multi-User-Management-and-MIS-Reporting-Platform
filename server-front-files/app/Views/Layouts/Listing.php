<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>JPFMS | <?php echo $title; ?></title>
  <meta name="description" content="<?php echo $description; ?>">
  <meta name="keywords" content="<?php echo $keyword; ?>">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet"
    href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet"
    href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/css/jquery-ui.css">
  <link rel="stylesheet"
    href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet"
    href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/css/style.css">
</head>

<body class="hold-transition sidebar-mini sidebar-mini layout-fixed layout-footer-fixed  sidebar-collapse">
  <div class="wrapper">

    <!-- top navigation -->
    <?php echo $this->renderSection('topNavigation') ?>
    <!-- /top navigation -->

    <!-- side menu -->
    <?php echo $this->renderSection('sideMenu') ?>
    <!-- /side menu -->

    <!-- page content -->
    <?php echo $this->renderSection('pageContent') ?>
    <!-- /page content -->

    <!-- footer content -->
    <?php echo $this->renderSection('footerContent') ?>
    <!-- /footer content -->
  </div>
  <div class="modal fade bs-example-modal-lg" id="myViewDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Modal title</h4>
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span></button>
            </div>
            <div class="modal-body">
                 <p>Loading...</p>
            </div>
        </div>
    </div>
</div>

  <!-- jQuery -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/jquery/jquery.min.js"></script>
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/jquery-ui/jquery-ui.min.js"></script>
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- JQVMap -->
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/jqvmap/jquery.vmap.min.js"></script>
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
  <!-- jQuery Knob Chart -->
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/jquery-knob/jquery.knob.min.js"></script>
  <!-- daterangepicker -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/moment/moment.min.js"></script>
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/daterangepicker/daterangepicker.js"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <!-- Summernote -->
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/summernote/summernote-bs4.min.js"></script>
  <!-- overlayScrollbars -->
  <!-- AdminLTE App -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/js/adminlte.min.js"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/js/demo.js"></script>
  <!-- <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/js/dashboard.js"></script> -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/chart.js/Chart.min.js"></script>
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/datatables/jquery.dataTables.min.js"></script>
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>

  <!-- Custom Theme Scripts -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/build/js/custom.js"></script>

  <!-- Form validation JS ============================================ -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/js/jquery.validate.js"></script>
  <!-- Custom JS Manoj -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/js/manoj.js"></script>
  <script>
    function showDetails(viewDetailLink,modalTitle,modalWidth){
        if(viewDetailLink){
            $('#myViewDetailsModal').modal('show');
            $('#myViewDetailsModal .modal-dialog').css('max-width',modalWidth);
            $('#myViewDetailsModal .modal-title').html(modalTitle);
            $.ajax({
              type: 'post',
               url: viewDetailLink,
             success: function(response){ 
                $('#myViewDetailsModal .modal-body').html(response);         
              } 
            });
        }
    }
  </script>
  <script>
    $(function () {
      new DataTable('#pumpstatusdatatable', {
        scrollX: true
      });
    });
  </script>
  <script>
    $(function () {
      $(".content-wrapper").click(function() {
        $('.sidebar-mini').addClass('sidebar-collapse');
      });
    });
  </script>
  <!-- footer content -->
  <?php echo $this->renderSection('jsSection') ?>
    <!-- /footer content -->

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
  $(".alert-icon.alertbox").children('.alert').css("display","none");
}
</script>

</body>

</html>
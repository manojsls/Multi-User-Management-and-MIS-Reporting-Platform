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

  <!-- jQuery -->
  <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/jquery/jquery.min.js"></script>
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/jquery-ui/jquery-ui.min.js"></script>
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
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
  

  <!-- footer content -->
  <?php echo $this->renderSection('jsSection') ?>
    <!-- /footer content -->
    <script>
    $(function () {
      $(".content-wrapper").click(function() {
        $('.sidebar-mini').addClass('sidebar-collapse');
      });
    });
  </script>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?php echo $description; ?>">
  <meta name="keywords" content="<?php echo $keyword; ?>">
  <title>JPFMS | <?php echo $title; ?></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet"
    href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet"
    href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet"
    href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/css/style.css">
</head>

<body class="hold-transition mainsec_login">
  <div class="container">
    <?php echo $this->renderSection('content') ?>
  </div>



  <!-- jQuery -->
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/vendors/jquery/dist/jquery.min.js"></script>
  <!-- Bootstrap -->
  <script
    src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Form validation JS ============================================ -->
    <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/js/jquery.validate.js"></script>
    <!-- Custom JS Manoj -->
    <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/js/manoj.js"></script>
    <script src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/dist/js/adminlte.min.js"></script>

</body>


</html>
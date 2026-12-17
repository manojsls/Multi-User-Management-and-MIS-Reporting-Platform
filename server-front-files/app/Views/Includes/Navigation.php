<nav class="main-header navbar navbar-expand navbar-white navbar-light "
  style="margin-left: 0px !important; position: fixed; width: 100%;">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item ">
      <a href="<?php echo session('FRONT_USER_USER_TYPE') != USER_TYPE['DSM_USER']['key'] ? base_url() . '/dashboard' : 'javascript:void(0);'; ?>" class="nav-link pt-0"><img
          src="<?php echo str_replace("/index.php", "", base_url()) ?>/public/images/logo_1.png" alt=""
          height="100%"></a>
    </li>
    <?php if(session('FRONT_USER_COMPANY_ID') && session('FRONT_USER_COMPANY_Name') && session('FRONT_USER_COMPANY_EMAIL')): ?>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="javascript:void(0);" class="nav-link feustace">
          <i class="fa fa-user mr-1 "></i>
          <?php echo session('FRONT_USER_COMPANY_Name'); ?></a>
      </li>
    <?php else: ?>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?php echo session('FRONT_USER_USER_TYPE') != USER_TYPE['DSM_USER']['key'] ? base_url() . '/profile' : 'javascript:void(0);'; ?>" class="nav-link feustace">
          <i class="fa fa-user mr-1 "></i>
          <?php echo session('FRONT_USER_NAME'); ?></a>
      </li>
    <?php endif; ?>    
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <?php if(session('FRONT_USER_COMPANY_ID') && session('FRONT_USER_COMPANY_Name') && session('FRONT_USER_COMPANY_EMAIL')): ?>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?php echo base_url() . '/profile'; ?>" class="nav-link feustace1">
          <i class="fa fa-user mr-1 "></i>
          <?php echo session('FRONT_USER_NAME'); ?></a>
      </li>
    <?php endif; ?>
    <li class="nav-item">
      <a class="nav-link notimaenu" href="<?php echo base_url() . '/logout'; ?>" title="Logout">
        <!-- <i class="fas fa-bell"></i> -->
        <i class="fas fa-sign-out-alt"></i>
      </a>
    </li>
  </ul>
</nav>
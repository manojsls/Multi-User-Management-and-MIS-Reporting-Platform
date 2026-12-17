<?php $LoginModel = new \App\Models\LoginModel(); ?>


<!-- Main Sidebar Container -->
<aside class="main-sidebar new_sidebar">
  <!-- Brand Logo -->


  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->

    <div class="user-panel px-3 pt-3 pb-2">
      <h5>
        <a href="#" class="text-primary">
          <i class="fa fa-user mr-1 "></i> <?= session('FRONT_USER_NAME') ?? "Test User" ?>
        </a>
      </h5>
    </div>
    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Dashboard Link -->
        <!-- <li class="nav-item">
          <a href="<?php echo base_url() . '/dashboard' ?>" class="nav-link">
            <i class="nav-icon fas fa-th"></i>
            <p>
              
            </p>
          </a>
        </li> -->
        <?php if (session('FRONT_USER_USER_TYPE') != USER_TYPE['DSM_USER']['key']){ ?>
        <li class="nav-item">
          <a href="<?php echo base_url() . '/dashboard' ?>" class="nav-link">
            <i class="nav-icon fas fa-th"></i>
            <p>
              Dashboard
            </p>
          </a>
        </li>
        <?php } ?>

        <!-- Menu Items -->
        <?php $MMData = $LoginModel->getMenuModule();
        // print_r('<pre>');
        // print_r($MMData);
        // die();
        if ($MMData): ?>
          <!-- <li class="nav-item"> -->
          <?php foreach ($MMData as $MMInfo):
            if ($MMInfo['child_data'] == 'Y'):
              $FMData = $LoginModel->getFirstMenuModule($MMInfo['id'], $MMInfo['module_id']);
              if ($FMData):
                ?>
                <li class="nav-item">
                  <a href="Javascript:void()" class="nav-link">
                    <i class="nav-icon far fa-plus-square"></i>
                    <p>
                      <?= $MMInfo['module_display_name'] ?>
                      <i class="fas fa-angle-left right"></i>
                    </p>
                  </a>

                  <ul class="nav nav-treeview">
                    <?php foreach ($FMData as $FMInfo):
                      if ($FMInfo['module_display_name'] == 'Sale' && 'ATG' == session('FRONT_DEVICE_TYPE')):
                      else:
                        if ($FMInfo['child_data'] == 'Y'):
                          $SMData = $LoginModel->getSecondMenuModule($MMInfo['id'], $MMInfo['module_id'], $FMInfo['id'], $FMInfo['module_id']);
                          if ($SMData):
                            ?>
                            <li class="nav-item">
                              <a href="Javascript:void()" class="nav-link">
                                <i class="nav-icon fas fa-layer-group"></i>
                                <p>
                                  <?= $FMInfo['module_display_name'] ?>
                                  <i class="fas fa-angle-left right"></i>
                                </p>
                              </a>
                              <ul class="nav nav-treeview">
                                <?php foreach ($SMData as $SMInfo):
                                  if ($SMInfo['child_data'] == 'Y'):
                                    $TMData = $LoginModel->getThirdMenuModule($MMInfo['id'], $MMInfo['module_id'], $FMInfo['id'], $FMInfo['module_id'], $SMInfo['id'], $SMInfo['module_id']);
                                    if ($TMData):
                                      ?>
                                      <li class="nav-item">
                                        <a href="Javascript:void()" class="nav-link">
                                          <i class="nav-icon fas fa-layer-group"></i>
                                          <p>
                                            <?= $SMInfo['module_display_name'] ?>
                                            <i class="fas fa-angle-left right"></i>
                                          </p>
                                        </a>
                                        <ul class="nav nav-treeview">
                                          <?php foreach ($TMData as $TMInfo): ?>
                                            <li class="nav-item">
                                              <a href="<?php echo base_url() . '/' . $MMInfo['module_name'] . '/' . $FMInfo['module_name'] . '/' . $SMInfo['module_name'] . '/' . $TMInfo['module_name'] . '/managedata' ?>"
                                                class="nav-link">
                                                <i class="nav-icon far fa-dot-circle"></i>
                                                <p><?php echo $TMInfo['module_display_name']; ?> </p>
                                              </a>
                                            </li>
                                          <?php endforeach; ?>
                                        </ul>
                                      </li>
                                    <?php endif;
                                  else: ?>
                                    <li class="nav-item">
                                      <a href="<?php echo base_url() . '/' . $MMInfo['module_name'] . '/' . $FMInfo['module_name'] . '/' . $SMInfo['module_name'] . '/managedata' ?>"
                                        class="nav-link">
                                        <i class="nav-icon far fa-dot-circle"></i>
                                        <p><?php echo $SMInfo['module_display_name']; ?> </p>
                                      </a>
                                    </li>
                                  <?php endif;
                                endforeach; ?>
                              </ul>
                            </li>
                          <?php endif;
                        else: ?>
                          <li class="nav-item">
                            <a href="<?php echo base_url() . '/' . $MMInfo['module_name'] . '/' . $FMInfo['module_name'] . '/managedata' ?>"
                              class="nav-link">
                              <i class="nav-icon far fa-dot-circle"></i>
                              <p><?php echo $FMInfo['module_display_name']; ?></p>
                            </a>
                          </li>
                        <?php endif;
                      endif;
                    endforeach; ?>
                  </ul>
                </li>
              <?php endif;
            else: ?>
              <li class="nav-item">
                <a href="<?php echo base_url() . '/' . $MMInfo['module_name'] . '/managedata' ?>" class="nav-link">
                  <i class="nav-icon far fa-dot-circle"></i>
                  <p><?php echo $MMInfo['module_display_name']; ?></p>
                </a>
              </li>
            <?php endif;
          endforeach; ?>
          <!-- </li> -->
        <?php endif; ?>

        <?php 
        if (session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']): ?>
          <!-- <li class="nav-item">
            <a href="<?= base_url() . '/master/bluetoothuser/userlisting/managedata' ?>" class="nav-link">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>
                DSM
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url() . '/master/bluetoothuser/userlisting/logfiles' ?>" class="nav-link">
              <i class="nav-icon fas fa-layer-group"></i>
              <p>
                Log Files
              </p>
            </a>
          </li> -->

          <li class="nav-item">
            <a href="Javascript:void()" class="nav-link">
              <i class="nav-icon far fa-plus-square"></i>
              <p>
                DSM <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: none;">
              <li class="nav-item">
                <a href="Javascript:void()" class="nav-link">
                  <i class="nav-icon fas fa-layer-group"></i>
                  <p>
                    DSM Master <i class="fas fa-angle-left right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="<?= base_url() . '/master/bluetoothuser/userlisting/managedata' ?>" class="nav-link">
                      <i class="nav-icon far fa-dot-circle"></i>
                      <p>DSM Listing </p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?= base_url() . '/master/bluetoothuser/userlisting/logfiles' ?>" class="nav-link">
                      <i class="nav-icon far fa-dot-circle"></i>
                      <p>Log Files Listing </p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </li>
          
        <?php endif;  ?>

        <?php /*
        if (session('FRONT_USER_USER_TYPE') == USER_TYPE['USER_GROUP']['key'] && session('FRONT_USER_USER_FOR') == USER_FOR['FRANCHISE']['key']): ?>
          <li class="nav-item">
            <a href="<?= base_url() . '/master/franchises/franchiseslisting/manageproductfranchiseuser/'.session('FRONT_USER_ID') ?>" class="nav-link">
              <i class="nav-icon fas fa-rupee-sign"></i>
              <p>
                Change Price
              </p>
            </a>
          </li>
        <?php endif; */ ?>

        <!-- Live Fueling Link -->
        <?php if ("ATG" != session('FRONT_DEVICE_TYPE')): ?>
          <!-- <li class="nav-item">
            <a href="<?= base_url() . '/Master/RetailOutlet/AddRetailOutlet/adminLiveFueling/' ?>" class="nav-link">
              <i class="nav-icon fas fa-gas-pump"></i>
              <p>
                Live Fueling
              </p>
            </a>
          </li> -->
        <?php endif; ?>

        <!-- Logout Link -->
        <li class="nav-item">
          <a href="<?php echo base_url() . '/logout'; ?>" class="nav-link">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>
              Log Out
            </p>
          </a>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>
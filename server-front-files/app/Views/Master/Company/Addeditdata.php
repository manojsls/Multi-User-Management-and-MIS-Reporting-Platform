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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Company</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('JPSbackendCompanyOwnerData'); ?>" class="singbtn mb-0 btn">Back</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <form class="form-row" action="<?php echo $forAction; ?>" method="post" name="currentPageForm"
          id="currentPageForm" data-parsley-validate enctype="multipart/form-data">

          <?php if ($error): ?>
            <div class="col-md-12 text-danger mb-3 error">
              <?php echo $error ?>
            </div>
          <?php endif; ?>

          <input type="hidden" name="dataId" id="dataId" value="<?php echo $editId; ?>">

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="name">Company Name <span class="required">*</span></label>
              <input type="text" name="name" id="name" value="<?php if (set_value('name')): echo set_value('name');
                                                              elseif (isset($editData['name'])):
                                                                echo $editData['name'];
                                                              endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('name')): ?> field_error <?php endif; ?>"
                placeholder="Name">
              <?php if ($validation->hasError('name')): ?>
                <span for="name" generated="true" class="error"><?php echo $validation->getError('name'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="contactPersonName">Contact Person Name <span class="required">*</span></label>
              <input type="text" name="contactPersonName" id="contactPersonName" value="<?php if (set_value('contactPersonName')): echo set_value('contactPersonName');
                                                                                        elseif (isset($editData['contactPersonName'])):
                                                                                          echo $editData['contactPersonName'];
                                                                                        endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('contactPersonName')): ?> field_error <?php endif; ?>"
                placeholder="Contact Person Name">
              <?php if ($validation->hasError('contactPersonName')): ?>
                <span for="contactPersonName" generated="true"
                  class="error"><?php echo $validation->getError('contactPersonName'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="email">Email <span class="required">*</span></label>
              <input type="text" name="email" id="email" value="<?php if (set_value('email')): echo set_value('email');
                                                                elseif (isset($editData['email'])):
                                                                  echo $editData['email'];
                                                                endif; ?>"
                class="form-control rounded required email <?php if ($validation->hasError('email')): ?> field_error <?php endif; ?>"
                placeholder="Email">
              <?php if ($validation->hasError('email')): ?>
                <span for="email" generated="true" class="error"><?php echo $validation->getError('email'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <?php if ($editId && $editData): ?>
            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group">
                <label for="newPassword">New Password</label>
                <input autocomplete='off' type="password" name="newPassword" id="newPassword" value="<?php if (set_value('password')):
                                                                                                        echo set_value('password');
                                                                                                      endif; ?>"
                  class="form-control rounded <?php if ($validation->hasError('password')): ?> field_error <?php endif; ?>"
                  placeholder="New Password">
                <?php if ($validation->hasError('password')): ?>
                  <span for="newPassword" generated="true"
                    class="error"><?php echo $validation->getError('password'); ?></span>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group">
                <label for="confPassword">Confirm Password</label>
                <input autocomplete='off' type="password" name="confPassword" id="confPassword" value="<?php if (set_value('confPassword')):
                                                                                                          echo set_value('confPassword');
                                                                                                        endif; ?>"
                  class="form-control rounded <?php if ($validation->hasError('confPassword')): ?> field_error <?php endif; ?>"
                  placeholder="Confirm Password">
                <?php if ($validation->hasError('confPassword')): ?>
                  <span for="confPassword" generated="true"
                    class="error"><?php echo $validation->getError('confPassword'); ?></span>
                <?php endif; ?>
              </div>
            </div>
          <?php else: ?>
            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group">
                <label for="newPassword">Password <span class="required">*</span></label>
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
            </div>
            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group">
                <label for="confPassword">Confirm Password <span class="required">*</span></label>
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
            </div>
          <?php endif; ?>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="phone">Mobile <span class="required">*</span></label>
              <input type="text" name="phone" id="phone" value="<?php if (set_value('phone')): echo set_value('phone');
                                                                elseif (isset($editData['phone'])):
                                                                  echo $editData['phone'];
                                                                endif; ?>"
                class="form-control rounded required number <?php if ($validation->hasError('phone')): ?> field_error <?php endif; ?>"
                placeholder="Mobile">
              <?php if ($validation->hasError('phone')): ?>
                <span for="phone" generated="true"
                  class="error"><?php echo $validation->getError('phone'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="address">Address <span class="required">*</span></label>
              <input type="text" name="address" id="address" value="<?php if (set_value('address')): echo set_value('address');
                                                                    elseif (isset($editData['address'])):
                                                                      echo $editData['address']['address'];
                                                                    endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('address')): ?> field_error <?php endif; ?>"
                placeholder="Address">
              <?php if ($validation->hasError('address')): ?>
                <span for="address" generated="true" class="error"><?php echo $validation->getError('address'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="state">State <span class="required">*</span></label>
              <?php if (set_value('state')): $state = set_value('state');
              elseif (isset($editData['address']['state'])):
                $state = $editData['address']['state'];
              else:
                $state = '';
              endif; ?>
              <select name="state" id="state" class="form-control rounded required">
                <option value="">Select state</option>
                <?php if (!empty($statesData)):
                  foreach ($statesData as $stateInfo): ?>
                    <option value="<?php echo $stateInfo['_id']; ?>" <?php if ($state == $stateInfo['_id']):
                                                                        echo 'selected=""';
                                                                      endif; ?>><?php echo $stateInfo['name']; ?></option>
                <?php endforeach;
                endif; ?>
              </select>
              <?php if ($validation->hasError('state')): ?>
                <span for="state" generated="true" class="error"><?php echo $validation->getError('state'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="district">District(Province) <span class="required">*</span></label>
              <?php if (set_value('district')): $district = set_value('district');
              elseif (isset($editData['address']['district'])):
                $district = $editData['address']['district'];
              else:
                $district = '';
              endif; ?>
              <select name="district" id="district" class="form-control rounded required">
                <option value="">Select district</option>
              </select>
              <?php if ($validation->hasError('district')): ?>
                <span for="district" generated="true"
                  class="error"><?php echo $validation->getError('district'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="city">City <span class="required">*</span></label>
              <input type="text" name="city" id="city" value="<?php if (set_value('city')): echo set_value('city');
                                                              elseif (isset($editData['address']['city'])):
                                                                echo $editData['address']['city'];
                                                              endif; ?>"
                class="form-control rounded required <?php if ($validation->hasError('city')): ?> field_error <?php endif; ?>"
                placeholder="City">
              <?php if ($validation->hasError('city')): ?>
                <span for="city" generated="true" class="error"><?php echo $validation->getError('city'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="pincode">Pincode <span class="required">*</span></label>
              <input type="text" name="pincode" id="pincode" value="<?php if (set_value('pincode')): echo set_value('pincode');
                                                                    elseif (isset($editData['address']['pincode'])):
                                                                      echo $editData['address']['pincode'];
                                                                    endif; ?>"
                class="form-control rounded required number <?php if ($validation->hasError('pincode')): ?> field_error <?php endif; ?>"
                placeholder="Pincode">
              <?php if ($validation->hasError('pincode')): ?>
                <span for="pincode" generated="true" class="error"><?php echo $validation->getError('pincode'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="">SMS Alert <span class="required">*</span></label>
              <div class="d-flex align-items-center pt-2">
                <?php if (set_value('smsAlert')): $smsAlert = set_value('smsAlert');
                elseif (isset($editData['alerts']['sms'])):
                  $smsAlert = $editData['alerts']['sms'];
                else:
                  $smsAlert = false;
                endif; ?>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="smsAlert" id="smsAlert1" value="1" <?php if ($smsAlert):
                                                                                                          echo 'checked=""';
                                                                                                        endif; ?> />
                  <label class="form-check-label" for="exampleRadios1">
                    Yes
                  </label>
                </div>
                <div class="form-check ml-5">
                  <input class="form-check-input" type="radio" name="smsAlert" id="smsAlert2" value="0" <?php if (!$smsAlert):
                                                                                                          echo 'checked=""';
                                                                                                        endif; ?> />
                  <label class="form-check-label" for="exampleRadios2">
                    No
                  </label>
                </div>
              </div>
              <?php if ($validation->hasError('smsAlert')): ?>
                <span for="smsAlert" generated="true"
                  class="error"><?php echo $validation->getError('smsAlert'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="">Email Alert <span class="required">*</span></label>
              <div class="d-flex align-items-center pt-2">
                <?php if (set_value('emailAlert')): $emailAlert = set_value('emailAlert');
                elseif (isset($editData['alerts']['email'])):
                  $emailAlert = $editData['alerts']['email'];
                else:
                  $emailAlert = false;
                endif; ?>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="emailAlert" id="emailAlert1" value="1" <?php if ($emailAlert):
                                                                                                              echo 'checked=""';
                                                                                                            endif; ?> />
                  <label class="form-check-label" for="exampleRadios1">
                    Yes
                  </label>
                </div>
                <div class="form-check ml-5">
                  <input class="form-check-input" type="radio" name="emailAlert" id="emailAlert2" value="0" <?php if (!$emailAlert):
                                                                                                              echo 'checked=""';
                                                                                                            endif; ?> />
                  <label class="form-check-label" for="exampleRadios2">
                    No
                  </label>
                </div>
              </div>

              <?php if ($validation->hasError('emailAlert')): ?>
                <span for="emailAlert" generated="true"
                  class="error"><?php echo $validation->getError('emailAlert'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="">Notification Alert <span class="required">*</span></label>
              <div class="d-flex align-items-center pt-2">
                <?php if (set_value('notificationAlert')): $notificationAlert = set_value('notificationAlert');
                elseif (isset($editData['alerts']['notification'])):
                  $notificationAlert = $editData['alerts']['notification'];
                else:
                  $notificationAlert = false;
                endif; ?>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="notificationAlert" id="notificationAlert1"
                    value="1" <?php if ($notificationAlert):
                                echo 'checked=""';
                              endif; ?> />
                  <label class="form-check-label" for="exampleRadios1">
                    Yes
                  </label>
                </div>
                <div class="form-check ml-5">
                  <input class="form-check-input" type="radio" name="notificationAlert" id="notificationAlert2"
                    value="0" <?php if (!$notificationAlert):
                                echo 'checked=""';
                              endif; ?> />
                  <label class="form-check-label" for="exampleRadios2">
                    No
                  </label>
                </div>
              </div>

              <?php if ($validation->hasError('notificationAlert')): ?>
                <span for="notificationAlert" generated="true"
                  class="error"><?php echo $validation->getError('notificationAlert'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="pincode">Logo</label>
              <div class="w-100">
                <input type="file" name="logo" id="logo" class="image" multiple
                  accept=".gif, .jpg, .png, .jpeg">
              </div>

              <?php if (isset($editData['logo'])): ?>
                <div id="ImageDiv">
                  <input type="hidden" name="priviousLogo" id="priviousLogo" value="<?php echo $editData['logo']; ?>">
                    <img src="<?= imageBaseUrl .''. $editData['logo']; ?>" width="100" border="0" alt="">&nbsp;
                </div>
              <?php endif; ?>

              <?php if ($validation->hasError('pincode')): ?>
                <span for="pincode" generated="true" class="error"><?php echo $validation->getError('pincode'); ?></span>
              <?php endif; ?>
            </div>
          </div>


          <!-- Permission Tree -->
          <div class="col-lg-12 mt-4 border-top pt-4">
            <div class="item form-group" id="permissionSectionDiv">
              <div class="col-md-12 col-sm-12 ">
                <fieldset>
                  <legend>Permission Section</legend>
                  <div class="check_repeat row module_head">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <?php if ($PERERROR): echo '<p style="color:red;">' . $PERERROR . '</p>';
                      endif; ?>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">&nbsp;</div>
                    <div class="col-md-10 col-sm-10 col-xs-12">
                      <div class="row">
                        <div class="col-md-4 col-sm-4 col-xs-12 text-aline-center">&nbsp;</div>
                        <div class="col-md-8">
                          <div class="row">
                            <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                              <p>View data</p>
                            </div>
                            <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                              <p>Add data</p>
                            </div>
                            <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                              <p>Edit data</p>
                            </div>
                            <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                              <p>Delete data</p>
                            </div>
                            <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                              <p>Download data</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php if ($menuData): $i = 1;
                    $MMC = 0;
                    $MMMatch = 'N';
                    foreach ($menuData as $MMDInfo):
                      if (!in_array($MMDInfo['moduleId'], $NotPerModule)):
                        $MMDID                         =   $MMDInfo['moduleId'];
                        if (isset($_POST['m_module_' . $MMDID])):
                          $m_module_active             =   'Y';
                          if (isset($_POST['m_module_view_data_' . $MMDID])):
                            $m_module_view_active      =   'Y';
                          else:
                            $m_module_view_active      =   'N';
                          endif;
                          if (isset($_POST['m_module_add_data_' . $MMDID])):
                            $m_module_add_active       =   'Y';
                          else:
                            $m_module_add_active       =   'N';
                          endif;
                          if (isset($_POST['m_module_edit_data_' . $MMDID])):
                            $m_module_edit_active      =   'Y';
                          else:
                            $m_module_edit_active      =   'N';
                          endif;
                          if (isset($_POST['m_module_delete_data_' . $MMDID])):
                            $m_module_delete_active    =   'Y';
                          else:
                            $m_module_delete_active    =   'N';
                          endif;
                          if (isset($_POST['m_module_download_data_' . $MMDID])):
                            $m_module_download_active  =   'Y';
                          else:
                            $m_module_download_active  =   'N';
                          endif;
                        elseif ($menuPerData && isset($menuPerData[$MMC]['moduleId']) && $menuPerData[$MMC]['moduleId'] == $MMDInfo['moduleId']):
                          $m_module_active             =   'Y';
                          if (isset($menuPerData[$MMC]['viewData']) && $menuPerData[$MMC]['viewData'] == 'Y'):
                            $m_module_view_active      =   'Y';
                          else:
                            $m_module_view_active      =   'N';
                          endif;
                          if (isset($menuPerData[$MMC]['addData']) && $menuPerData[$MMC]['addData'] == 'Y'):
                            $m_module_add_active       =   'Y';
                          else:
                            $m_module_add_active       =   'N';
                          endif;
                          if (isset($menuPerData[$MMC]['editData']) && $menuPerData[$MMC]['editData'] == 'Y'):
                            $m_module_edit_active      =   'Y';
                          else:
                            $m_module_edit_active      =   'N';
                          endif;
                          if (isset($menuPerData[$MMC]['deleteData']) && $menuPerData[$MMC]['deleteData'] == 'Y'):
                            $m_module_delete_active    =   'Y';
                          else:
                            $m_module_delete_active    =   'N';
                          endif;
                          if (isset($menuPerData[$MMC]['downloadData']) && $menuPerData[$MMC]['downloadData'] == 'Y'):
                            $m_module_download_active  =   'Y';
                          else:
                            $m_module_download_active  =   'N';
                          endif;
                          $MMMatch                     =   'Y';
                        else:
                          $m_module_active             =   'N';
                          $m_module_view_active        =   'N';
                          $m_module_add_active         =   'N';
                          $m_module_edit_active        =   'N';
                          $m_module_delete_active      =   'N';
                          $m_module_download_active    =   'N';
                        endif;
                  ?>
                        <div class="module_rows main_module_div">
                          <div class="check_repeat row">
                            <div class="col-md-2 col-sm-2 col-xs-12">
                              <P>Module <?php echo $i; ?></P>
                            </div>
                            <?php if ($MMDInfo['firstData']): ?>
                              <div class="col-md-10 col-sm-10 col-xs-12">
                                <div class="row">
                                  <div class="col-md-4 col-sm-4 col-xs-12 l_padding_no">
                                    <label for="m_module_<?php echo $MMDID; ?>">
                                      <input type="checkbox" name="m_module_<?php echo $MMDID; ?>" id="m_module_<?php echo $MMDID; ?>" value="Y" class="main_module" <?php if ($m_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                      endif; ?> />
                                      <?php echo ucfirst($MMDInfo['moduleDisplayName']); ?>
                                    </label>
                                  </div>
                                  <div class="col-md-8">
                                    <div class="row">
                                      <div class="col-md-2 col-sm-13 col-xs-12">
                                        <p>&nbsp;</p>
                                      </div>
                                      <div class="col-md-2 col-sm-13 col-xs-12">
                                        <p>&nbsp;</p>
                                      </div>
                                      <div class="col-md-2 col-sm-13 col-xs-12">
                                        <p>&nbsp;</p>
                                      </div>
                                      <div class="col-md-2 col-sm-13 col-xs-12">
                                        <p>&nbsp;</p>
                                      </div>
                                      <div class="col-md-2 col-sm-12 col-xs-12">
                                        <p>&nbsp;</p>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            <?php else: ?>
                              <div class="col-md-10 col-sm-10 col-xs-12">
                                <div class="row">
                                  <div class="col-md-4 col-sm-4 col-xs-12 l_padding_no">
                                    <label for="m_module_<?php echo $MMDID; ?>">
                                      <input type="checkbox" name="m_module_<?php echo $MMDID; ?>" id="m_module_<?php echo $MMDID; ?>" value="Y" class="main_module" <?php if ($m_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                      endif; ?> />
                                      <?php echo ucfirst($MMDInfo['moduleDisplayName']); ?>
                                    </label>
                                  </div>
                                  <div class="col-md-8">
                                    <div class="row">
                                      <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                        <label>
                                          <input type="checkbox" name="m_module_view_data_<?php echo $MMDID; ?>" id="m_module_view_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission" <?php if ($m_module_view_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                        endif; ?> />
                                        </label>
                                      </div>
                                      <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                        <label>
                                          <input type="checkbox" name="m_module_add_data_<?php echo $MMDID; ?>" id="m_module_add_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission" <?php if ($m_module_add_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                      endif; ?> />
                                        </label>
                                      </div>
                                      <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                        <label>
                                          <input type="checkbox" name="m_module_edit_data_<?php echo $MMDID; ?>" id="m_module_edit_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission" <?php if ($m_module_edit_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                        endif; ?> />
                                        </label>
                                      </div>
                                      <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                        <label>
                                          <input type="checkbox" name="m_module_delete_data_<?php echo $MMDID; ?>" id="m_module_delete_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission" <?php if ($m_module_delete_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                            endif; ?> />
                                        </label>
                                      </div>
                                      <div class="col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                        <label>
                                          <input type="checkbox" name="m_module_download_data_<?php echo $MMDID; ?>" id="m_module_download_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission" <?php if ($m_module_download_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                endif; ?> />
                                        </label>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            <?php endif; ?>
                          </div>
                          <?php
                          if ($MMDInfo['firstData']):
                            $FMC = 0;
                            $FMMatch = 'N';
                            foreach ($MMDInfo['firstData'] as $FMDInfo):
                              if (!in_array($FMDInfo['moduleId'], $NotPerModule)):
                                $FMDID                            =   $FMDInfo['moduleId'];
                                if (isset($_POST['f_module_' . $MMDID . '_' . $FMDID])):
                                  $f_module_active                =   'Y';
                                  if (isset($_POST['f_module_view_data_' . $MMDID . '_' . $FMDID])):
                                    $f_module_view_active         =   'Y';
                                  else:
                                    $f_module_view_active         =   'N';
                                  endif;
                                  if (isset($_POST['f_module_add_data_' . $MMDID . '_' . $FMDID])):
                                    $f_module_add_active          =   'Y';
                                  else:
                                    $f_module_add_active          =   'N';
                                  endif;
                                  if (isset($_POST['f_module_edit_data_' . $MMDID . '_' . $FMDID])):
                                    $f_module_edit_active         =   'Y';
                                  else:
                                    $f_module_edit_active         =   'N';
                                  endif;
                                  if (isset($_POST['f_module_delete_data_' . $MMDID . '_' . $FMDID])):
                                    $f_module_delete_active       =   'Y';
                                  else:
                                    $f_module_delete_active       =   'N';
                                  endif;
                                  if (isset($_POST['f_module_download_data_' . $MMDID . '_' . $FMDID])):
                                    $f_module_download_active     =   'Y';
                                  else:
                                    $f_module_download_active     =   'N';
                                  endif;
                                elseif ($menuPerData && isset($menuPerData[$MMC]['firstData'][$FMC]['moduleId']) && $menuPerData[$MMC]['firstData'][$FMC]['moduleId'] == $FMDInfo['moduleId']):
                                  $f_module_active                =   'Y';
                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['viewData']) && $menuPerData[$MMC]['firstData'][$FMC]['viewData'] == 'Y'):
                                    $f_module_view_active         =   'Y';
                                  else:
                                    $f_module_view_active         =   'N';
                                  endif;
                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['addData']) && $menuPerData[$MMC]['firstData'][$FMC]['addData'] == 'Y'):
                                    $f_module_add_active          =   'Y';
                                  else:
                                    $f_module_add_active          =   'N';
                                  endif;
                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['editData']) && $menuPerData[$MMC]['firstData'][$FMC]['editData'] == 'Y'):
                                    $f_module_edit_active         =   'Y';
                                  else:
                                    $f_module_edit_active         =   'N';
                                  endif;
                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['deleteData']) && $menuPerData[$MMC]['firstData'][$FMC]['deleteData'] == 'Y'):
                                    $f_module_delete_active       =   'Y';
                                  else:
                                    $f_module_delete_active       =   'N';
                                  endif;
                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['downloadData']) && $menuPerData[$MMC]['firstData'][$FMC]['downloadData'] == 'Y'):
                                    $f_module_download_active     =   'Y';
                                  else:
                                    $f_module_download_active     =   'N';
                                  endif;
                                  $FMMatch                        =   'Y';
                                else:
                                  $f_module_active                =   'N';
                                  $f_module_view_active           =   'N';
                                  $f_module_add_active            =   'N';
                                  $f_module_edit_active           =   'N';
                                  $f_module_delete_active         =   'N';
                                  $f_module_download_active       =   'N';
                                endif;
                          ?>
                                <div class="module_rows first_module_div">
                                  <div class="row inside-row">
                                    <div class="col-md-2 col-sm-2 col-xs-12">
                                      <div class="col-md-12 ol-sm-12col-xs-12 no-boder">
                                        <p>&nbsp;</p>
                                      </div>
                                    </div>
                                    <?php if ($FMDInfo['secondData']): ?>
                                      <div class="col-md-10 col-sm-10 col-xs-12">
                                        <div class="row">
                                          <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_25">
                                            <label for="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>">
                                              <input type="checkbox" name="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" id="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y" class="first_module" <?php if ($f_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                          endif; ?> />
                                              <?php echo ucfirst($FMDInfo['moduleDisplayName']); ?>
                                            </label>
                                          </div>
                                          <div class="col-md-8">
                                            <div class="row">
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    <?php else: ?>
                                      <div class="col-md-10 col-sm-10 col-xs-12">
                                        <div class="row">
                                          <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_25">
                                            <label for="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>">
                                              <input type="checkbox" name="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" id="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y" class="first_module" <?php if ($f_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                          endif; ?> />
                                              <?php echo ucfirst($FMDInfo['moduleDisplayName']); ?>
                                            </label>
                                          </div>
                                          <div class="col-md-8">
                                            <div class="row">
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox" name="f_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" id="f_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y" class="first_module_permission" <?php if ($f_module_view_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                              endif; ?>>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox" name="f_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" id="f_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y" class="first_module_permission" <?php if ($f_module_add_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                            endif; ?>>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox" name="f_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" id="f_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y" class="first_module_permission" <?php if ($f_module_edit_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                              endif; ?>>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox" name="f_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" id="f_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y" class="first_module_permission" <?php if ($f_module_delete_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                  endif; ?>>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox" name="f_module_download_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" id="f_module_download_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y" class="first_module_permission" <?php if ($f_module_download_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                      endif; ?>>
                                                </label>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    <?php endif; ?>
                                  </div>
                                  <?php
                                  if ($FMDInfo['secondData']):
                                    $SMC = 0;
                                    $SMMatch = 'N';
                                    foreach ($FMDInfo['secondData'] as $SMDInfo):
                                      if (!in_array($SMDInfo['moduleId'], $NotPerModule)):
                                        $SMDID                            =   $SMDInfo['moduleId'];
                                        if (isset($_POST['s_module_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                          $s_module_active                =   'Y';
                                          if (isset($_POST['s_module_view_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                            $s_module_view_active         =   'Y';
                                          else:
                                            $s_module_view_active         =   'N';
                                          endif;
                                          if (isset($_POST['s_module_add_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                            $s_module_add_active          =   'Y';
                                          else:
                                            $s_module_add_active          =   'N';
                                          endif;
                                          if (isset($_POST['s_module_edit_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                            $s_module_edit_active         =   'Y';
                                          else:
                                            $s_module_edit_active         =   'N';
                                          endif;
                                          if (isset($_POST['s_module_delete_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                            $s_module_delete_active       =   'Y';
                                          else:
                                            $s_module_delete_active       =   'N';
                                          endif;
                                          if (isset($_POST['s_module_download_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                            $s_module_download_active     =   'Y';
                                          else:
                                            $s_module_download_active     =   'N';
                                          endif;
                                        elseif ($menuPerData && isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['moduleId']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['moduleId'] == $SMDInfo['moduleId']):
                                          $s_module_active                =   'Y';
                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['viewData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['viewData'] == 'Y'):
                                            $s_module_view_active         =   'Y';
                                          else:
                                            $s_module_view_active         =   'N';
                                          endif;
                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['addData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['addData'] == 'Y'):
                                            $s_module_add_active          =   'Y';
                                          else:
                                            $s_module_add_active          =   'N';
                                          endif;
                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['editData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['editData'] == 'Y'):
                                            $s_module_edit_active         =   'Y';
                                          else:
                                            $s_module_edit_active         =   'N';
                                          endif;
                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['deleteData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['deleteData'] == 'Y'):
                                            $s_module_delete_active       =   'Y';
                                          else:
                                            $s_module_delete_active       =   'N';
                                          endif;
                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['downloadData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['downloadData'] == 'Y'):
                                            $s_module_download_active     =   'Y';
                                          else:
                                            $s_module_download_active     =   'N';
                                          endif;
                                          $SMMatch                        =   'Y';
                                        else:
                                          $s_module_active                =   'N';
                                          $s_module_view_active           =   'N';
                                          $s_module_add_active            =   'N';
                                          $s_module_edit_active           =   'N';
                                          $s_module_delete_active         =   'N';
                                          $s_module_download_active       =   'N';
                                        endif;
                                  ?>
                                        <div class="module_rows second_module_div">
                                          <div class="row inside-row">
                                            <div class="col-md-2 col-sm-2 col-xs-12">
                                              <div class="col-md-12 ol-sm-12col-xs-12 no-boder">
                                                <p>&nbsp;</p>
                                              </div>
                                            </div>
                                            <?php if ($SMDInfo['thirdData']): ?>
                                              <div class="col-md-10 col-sm-10 col-xs-12">
                                                <div class="row">
                                                  <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_50">
                                                    <label for="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>">
                                                      <input type="checkbox" name="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" id="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" value="Y" class="second_module" <?php if ($s_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                endif; ?> />
                                                      <?php echo ucfirst($SMDInfo['moduleDisplayName']); ?>
                                                    </label>
                                                  </div>
                                                  <div class="col-md-8">
                                                    <div class="row">
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                        <p>&nbsp;</p>
                                                      </div>
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                        <p>&nbsp;</p>
                                                      </div>
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                        <p>&nbsp;</p>
                                                      </div>
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                        <p>&nbsp;</p>
                                                      </div>

                                                    </div>
                                                  </div>
                                                </div>
                                              </div>
                                            <?php else: ?>
                                              <div class="col-md-10 col-sm-10 col-xs-12">
                                                <div class="row">
                                                  <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_50">
                                                    <label for="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>">
                                                      <input type="checkbox" name="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" id="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" value="Y" class="second_module" <?php if ($s_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                endif; ?> />
                                                      <?php echo ucfirst($SMDInfo['moduleDisplayName']); ?>
                                                    </label>
                                                  </div>
                                                  <div class="col-md-8">
                                                    <div class="row">
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                        <label>
                                                          <input type="checkbox" name="s_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" id="s_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" value="Y" class="second_module_permission" <?php if ($s_module_view_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                  endif; ?>>
                                                        </label>
                                                      </div>
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                        <label>
                                                          <input type="checkbox" name="s_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" id="s_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" value="Y" class="second_module_permission" <?php if ($s_module_add_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                endif; ?>>
                                                        </label>
                                                      </div>
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                        <label>
                                                          <input type="checkbox" name="s_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" id="s_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" value="Y" class="second_module_permission" <?php if ($s_module_edit_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                  endif; ?>>
                                                        </label>
                                                      </div>
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                        <label>
                                                          <input type="checkbox" name="s_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" id="s_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" value="Y" class="second_module_permission" <?php if ($s_module_delete_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                      endif; ?>>
                                                        </label>
                                                      </div>
                                                      <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                        <label>
                                                          <input type="checkbox" name="s_module_download_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" id="s_module_download_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>" value="Y" class="second_module_permission" <?php if ($s_module_download_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                          endif; ?>>
                                                        </label>
                                                      </div>
                                                    </div>
                                                  </div>
                                                </div>
                                              </div>
                                            <?php endif; ?>
                                          </div>
                                          <?php
                                          if ($SMDInfo['thirdData']):
                                            $TMC = 0;
                                            $TMMatch = 'N';
                                            foreach ($SMDInfo['thirdData'] as $TMDInfo):
                                              if (!in_array($TMDInfo['moduleId'], $NotPerModule)):
                                                $TMDID                            =   $TMDInfo['moduleId'];
                                                if (isset($_POST['t_module_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                                  $t_module_active                =   'Y';
                                                  if (isset($_POST['t_module_view_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                                    $t_module_view_active         =   'Y';
                                                  else:
                                                    $t_module_view_active         =   'N';
                                                  endif;
                                                  if (isset($_POST['t_module_add_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                                    $t_module_add_active          =   'Y';
                                                  else:
                                                    $t_module_add_active          =   'N';
                                                  endif;
                                                  if (isset($_POST['t_module_edit_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                                    $t_module_edit_active         =   'Y';
                                                  else:
                                                    $t_module_edit_active         =   'N';
                                                  endif;
                                                  if (isset($_POST['t_module_delete_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                                    $t_module_delete_active       =   'Y';
                                                  else:
                                                    $t_module_delete_active       =   'N';
                                                  endif;
                                                  if (isset($_POST['t_module_download_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                                    $t_module_download_active     =   'Y';
                                                  else:
                                                    $t_module_download_active     =   'N';
                                                  endif;
                                                elseif ($menuPerData && isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['moduleId']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['moduleId'] == $TMDInfo['moduleId']):
                                                  $t_module_active                =   'Y';
                                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['viewData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['viewData'] == 'Y'):
                                                    $t_module_view_active         =   'Y';
                                                  else:
                                                    $t_module_view_active         =   'N';
                                                  endif;
                                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['addData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['addData'] == 'Y'):
                                                    $t_module_add_active          =   'Y';
                                                  else:
                                                    $t_module_add_active          =   'N';
                                                  endif;
                                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['editData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['editData'] == 'Y'):
                                                    $t_module_edit_active         =   'Y';
                                                  else:
                                                    $t_module_edit_active         =   'N';
                                                  endif;
                                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['deleteData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['deleteData'] == 'Y'):
                                                    $t_module_delete_active       =   'Y';
                                                  else:
                                                    $t_module_delete_active       =   'N';
                                                  endif;
                                                  if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['downloadData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['downloadData'] == 'Y'):
                                                    $t_module_download_active     =   'Y';
                                                  else:
                                                    $t_module_download_active     =   'N';
                                                  endif;
                                                  $TMMatch                        =   'Y';
                                                else:
                                                  $t_module_active                =   'N';
                                                  $t_module_view_active           =   'N';
                                                  $t_module_add_active            =   'N';
                                                  $t_module_edit_active           =   'N';
                                                  $t_module_delete_active         =   'N';
                                                  $t_module_download_active       =   'N';
                                                endif;
                                          ?>
                                                <div class="module_rows third_module_div">
                                                  <div class="row inside-row">
                                                    <div class="col-md-2 col-sm-2 col-xs-12">
                                                      <div class="col-md-12 ol-sm-12col-xs-12 no-boder">
                                                        <p>&nbsp;</p>
                                                      </div>
                                                    </div>
                                                    <?php if ($TMDInfo['fourthData']): ?>
                                                      <div class="col-md-10 col-sm-10 col-xs-12">
                                                        <div class="row">
                                                          <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_75">
                                                            <label for="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>">
                                                              <input type="checkbox" name="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" id="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" value="Y" class="third_module" <?php if ($t_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                  endif; ?> />
                                                              <?php echo ucfirst($TMDInfo['moduleDisplayName']); ?>
                                                            </label>
                                                          </div>
                                                          <div class="col-md-8">
                                                            <div class="row">
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                                <p>&nbsp;</p>
                                                              </div>
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                                <p>&nbsp;</p>
                                                              </div>
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                                <p>&nbsp;</p>
                                                              </div>
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12">
                                                                <p>&nbsp;</p>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                      </div>
                                                    <?php else: ?>
                                                      <div class="col-md-10 col-sm-10 col-xs-12">
                                                        <div class="row">
                                                          <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_75">
                                                            <label for="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>">
                                                              <input type="checkbox" name="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" id="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" value="Y" class="third_module" <?php if ($t_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                  endif; ?> />
                                                              <?php echo ucfirst($TMDInfo['moduleDisplayName']); ?>
                                                            </label>
                                                          </div>

                                                          <div class="col-md-8">
                                                            <div class="row">
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                <label>
                                                                  <input type="checkbox" name="t_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" id="t_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" value="Y" class="third_module_permission" <?php if ($t_module_view_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                      endif; ?>>
                                                                </label>
                                                              </div>
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                <label>
                                                                  <input type="checkbox" name="t_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" id="t_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" value="Y" class="third_module_permission" <?php if ($t_module_add_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                    endif; ?>>
                                                                </label>
                                                              </div>
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                <label>
                                                                  <input type="checkbox" name="t_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" id="t_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" value="Y" class="third_module_permission" <?php if ($t_module_edit_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                      endif; ?>>
                                                                </label>
                                                              </div>
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                <label>
                                                                  <input type="checkbox" name="t_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" id="t_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" value="Y" class="third_module_permission" <?php if ($t_module_delete_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                          endif; ?>>
                                                                </label>
                                                              </div>
                                                              <div class="f_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                <label>
                                                                  <input type="checkbox" name="t_module_download_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" id="t_module_download_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>" value="Y" class="third_module_permission" <?php if ($t_module_download_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                              endif; ?>>
                                                                </label>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                      </div>
                                                    <?php endif; ?>
                                                  </div>
                                                  <?php
                                                  if ($TMDInfo['fourthData']):
                                                    $FOMC = 0;
                                                    $FOMMatch = 'N';
                                                    foreach ($TMDInfo['fourthData'] as $FOMDInfo):
                                                      if (!in_array($FOMDInfo['moduleId'], $NotPerModule)):
                                                        $FOMDID                            =   $FOMDInfo['moduleId'];
                                                        if (isset($_POST['fo_module_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID])):
                                                          $fo_module_active              =   'Y';
                                                          if (isset($_POST['fo_module_view_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID])):
                                                            $fo_module_view_active         =   'Y';
                                                          else:
                                                            $fo_module_view_active         =   'N';
                                                          endif;
                                                          if (isset($_POST['fo_module_add_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID])):
                                                            $fo_module_add_active          =   'Y';
                                                          else:
                                                            $fo_module_add_active          =   'N';
                                                          endif;
                                                          if (isset($_POST['fo_module_edit_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID])):
                                                            $fo_module_edit_active         =   'Y';
                                                          else:
                                                            $fo_module_edit_active         =   'N';
                                                          endif;
                                                          if (isset($_POST['fo_module_delete_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID])):
                                                            $fo_module_delete_active       =   'Y';
                                                          else:
                                                            $fo_module_delete_active       =   'N';
                                                          endif;
                                                          if (isset($_POST['fo_module_download_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID])):
                                                            $fo_module_download_active     =   'Y';
                                                          else:
                                                            $fo_module_download_active     =   'N';
                                                          endif;
                                                        elseif ($menuPerData && isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['moduleId']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['moduleId'] == $FOMDInfo['moduleId']):
                                                          $fo_module_active                =   'Y';
                                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['viewData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['viewData'] == 'Y'):
                                                            $fo_module_view_active         =   'Y';
                                                          else:
                                                            $fo_module_view_active         =   'N';
                                                          endif;
                                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['addData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['addData'] == 'Y'):
                                                            $fo_module_add_active          =   'Y';
                                                          else:
                                                            $fo_module_add_active          =   'N';
                                                          endif;
                                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['editData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['editData'] == 'Y'):
                                                            $fo_module_edit_active         =   'Y';
                                                          else:
                                                            $fo_module_edit_active         =   'N';
                                                          endif;
                                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['deleteData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['deleteData'] == 'Y'):
                                                            $fo_module_delete_active       =   'Y';
                                                          else:
                                                            $fo_module_delete_active       =   'N';
                                                          endif;
                                                          if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['downloadData']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['fourthData'][$FOMC]['downloadData'] == 'Y'):
                                                            $fo_module_download_active     =   'Y';
                                                          else:
                                                            $fo_module_download_active     =   'N';
                                                          endif;
                                                          $FOMMatch                        =   'Y';
                                                        else:
                                                          $fo_module_active                =   'N';
                                                          $fo_module_view_active           =   'N';
                                                          $fo_module_add_active            =   'N';
                                                          $fo_module_edit_active           =   'N';
                                                          $fo_module_delete_active         =   'N';
                                                          $fo_module_download_active       =   'N';
                                                        endif;
                                                  ?>
                                                        <div class="row inside-row fourth_module_div">
                                                          <div class="col-md-2 col-sm-2 col-xs-12">
                                                            <div class="col-md-12 ol-sm-12col-xs-12 no-boder">
                                                              <p>&nbsp;</p>
                                                            </div>
                                                          </div>
                                                          <div class="col-md-10 col-sm-10 col-xs-12">
                                                            <div class="row">
                                                              <div class="s_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_100">
                                                                <label for="fo_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>">
                                                                  <input type="checkbox" name="fo_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" id="fo_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" value="Y" class="fourth_module" <?php if ($fo_module_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                                        endif; ?> />
                                                                  <?php echo ucfirst($FOMDInfo['moduleDisplayName']); ?>
                                                                </label>
                                                              </div>
                                                              <div class="col-md-8">
                                                                <div class="row">
                                                                  <div class="s_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                    <label>
                                                                      <input type="checkbox" name="fo_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" id="fo_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" value="Y" class="fourth_module_permission" <?php if ($fo_module_view_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                                                                          endif; ?>>
                                                                    </label>
                                                                  </div>
                                                                  <div class="s_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                    <label>
                                                                      <input type="checkbox" name="fo_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" id="fo_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" value="Y" class="fourth_module_permission" <?php if ($fo_module_add_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                                                                        endif; ?>>
                                                                    </label>
                                                                  </div>
                                                                  <div class="s_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                    <label>
                                                                      <input type="checkbox" name="fo_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" id="fo_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" value="Y" class="fourth_module_permission" <?php if ($fo_module_edit_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                                                                          endif; ?>>
                                                                    </label>
                                                                  </div>
                                                                  <div class="s_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                    <label>
                                                                      <input type="checkbox" name="fo_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" id="fo_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" value="Y" class="fourth_module_permission" <?php if ($fo_module_delete_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                                                                              endif; ?>>
                                                                    </label>
                                                                  </div>
                                                                  <div class="s_check_repeat col-md-2 col-sm-13 col-xs-12 text-aline-center">
                                                                    <label>
                                                                      <input type="checkbox" name="fo_module_download_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" id="fo_module_download_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>_<?php echo $FOMDID; ?>" value="Y" class="fourth_module_permission" <?php if ($fo_module_download_active == 'Y'): echo 'checked="checked"';
                                                                                                                                                                                                                                                                                                                                                                                                                                  endif; ?>>
                                                                    </label>
                                                                  </div>
                                                                </div>
                                                              </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                  <?php if ($FOMMatch == 'Y'): $FOMC++;
                                                        endif;
                                                      endif;
                                                    endforeach;
                                                  endif; ?>
                                                </div>
                                          <?php if ($TMMatch == 'Y'): $TMC++;
                                                endif;
                                              endif;
                                            endforeach;
                                          endif; ?>
                                        </div>
                                  <?php if ($SMMatch == 'Y'): $SMC++;
                                        endif;
                                      endif;
                                    endforeach;
                                  endif; ?>
                                </div>
                          <?php if ($FMMatch == 'Y'): $FMC++;
                                endif;
                              endif;
                            endforeach;
                          endif; ?>
                        </div>
                  <?php $i++;
                        if ($MMMatch == 'Y'): $MMC++;
                        endif;
                      endif;
                    endforeach;
                  endif; ?>
                </fieldset>
              </div>
            </div>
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

<!-- State / District -->
<script type="text/javascript">
  var state = "<?= (!empty($editData['address']['state'])) ? $editData['address']['state'] : 0 ?>";
  var district = "<?= (!empty($editData['address']['state'])) ? $editData['address']['district'] : 0 ?>";

  console.log('Fetching District On LOad.. State: ', state, ' District: ', district);
  getDistrictByState(state, district);

  $(document).on('change', '#currentPageForm #state', function() {
    var state = $(this).val();
    var district = '';
    getDistrictByState(state, district);
  });

  function getDistrictByState(state, district) {
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>getDistrictByState',
      data: {
        state: state,
        district: district
      },
      success: function(response) {
        $("#currentPageForm #district").html(response);
      }
    });
  }
</script>

<!-- Permission Script -->
<script type="text/javascript">
  $(document).on('click', '#currentPageForm .main_module', function() {
    var curobj = $(this);
    if (curobj.prop("checked") == true) {
      curobj.closest('.main_module_div').find('.main_module_permission').prop('checked', true);
      curobj.closest('.main_module_div').children('.first_module_div').find('.first_module').prop('checked', true);
      curobj.closest('.main_module_div').children('.first_module_div').find('.first_module_permission').prop('checked', true);
      curobj.closest('.main_module_div').find('.second_module_div').find('.second_module').prop('checked', true);
      curobj.closest('.main_module_div').find('.second_module_div').find('.second_module_permission').prop('checked', true);
      curobj.closest('.main_module_div').find('.third_module_div').find('.third_module').prop('checked', true);
      curobj.closest('.main_module_div').find('.third_module_div').find('.third_module_permission').prop('checked', true);
    } else if (curobj.prop("checked") == false) {
      curobj.closest('.main_module_div').find('.main_module_permission').prop('checked', false);
      curobj.closest('.main_module_div').children('.first_module_div').find('.first_module').prop('checked', false);
      curobj.closest('.main_module_div').children('.first_module_div').find('.first_module_permission').prop('checked', false);
      curobj.closest('.main_module_div').find('.second_module_div').find('.second_module').prop('checked', false);
      curobj.closest('.main_module_div').find('.second_module_div').find('.second_module_permission').prop('checked', false);
      curobj.closest('.main_module_div').find('.third_module_div').find('.third_module').prop('checked', false);
      curobj.closest('.main_module_div').find('.third_module_div').find('.third_module_permission').prop('checked', false);
    }
  });

  $(document).on('click', '#currentPageForm .main_module_permission', function() {
    var curobj = $(this);
    var count1 = 0;
    curobj.closest('.main_module_div').find('.main_module_permission').each(function() {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .first_module', function() {
    var curobj = $(this);
    if (curobj.prop("checked") == true) {
      curobj.closest('.first_module_div').find('.first_module_permission').prop('checked', true);
      curobj.closest('.first_module_div').children('.second_module_div').find('.second_module').prop('checked', true);
      curobj.closest('.first_module_div').children('.second_module_div').find('.second_module_permission').prop('checked', true);
      curobj.closest('.first_module_div').find('.third_module_div').find('.third_module').prop('checked', true);
      curobj.closest('.first_module_div').find('.third_module_div').find('.third_module_permission').prop('checked', true);
    } else if (curobj.prop("checked") == false) {
      curobj.closest('.first_module_div').find('.first_module_permission').prop('checked', false);
      curobj.closest('.first_module_div').children('.second_module_div').find('.second_module').prop('checked', false);
      curobj.closest('.first_module_div').children('.second_module_div').find('.second_module_permission').prop('checked', false);
      curobj.closest('.first_module_div').find('.third_module_div').find('.third_module').prop('checked', false);
      curobj.closest('.first_module_div').find('.third_module_div').find('.third_module_permission').prop('checked', false);
    }
    var count1 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function() {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .first_module_permission', function() {
    var curobj = $(this);
    var count1 = 0;
    curobj.closest('.first_module_div').find('.first_module_permission').each(function() {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function() {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .second_module', function() {
    var curobj = $(this);
    if (curobj.prop("checked") == true) {
      curobj.closest('.second_module_div').find('.second_module_permission').prop('checked', true);
      curobj.closest('.second_module_div').children('.third_module_div').find('.third_module').prop('checked', true);
      curobj.closest('.second_module_div').children('.third_module_div').find('.third_module_permission').prop('checked', true);
    } else if (curobj.prop("checked") == false) {
      curobj.closest('.second_module_div').find('.second_module_permission').prop('checked', false);
      curobj.closest('.second_module_div').children('.third_module_div').find('.third_module').prop('checked', false);
      curobj.closest('.second_module_div').children('.third_module_div').find('.third_module_permission').prop('checked', false);
    }
    var count1 = 0;
    curobj.closest('.first_module_div').find('.second_module').each(function() {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function() {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .second_module_permission', function() {
    var curobj = $(this);
    var count1 = 0;
    curobj.closest('.second_module_div').find('.second_module_permission').each(function() {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.second_module_div').find('.second_module').prop('checked', true);
    else
      curobj.closest('.second_module_div').find('.second_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.first_module_div').find('.second_module').each(function() {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count3 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function() {
      if ($(this).prop("checked") == true)
        count3 = 1;
    });
    if (count3 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .third_module', function() {
    var curobj = $(this);
    if (curobj.prop("checked") == true)
      curobj.closest('.third_module_div').find('.third_module_permission').prop('checked', true);
    else if (curobj.prop("checked") == false)
      curobj.closest('.third_module_div').find('.third_module_permission').prop('checked', false);

    var count1 = 0;
    curobj.closest('.second_module_div').find('.third_module').each(function() {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.second_module_div').find('.second_module').prop('checked', true);
    else
      curobj.closest('.second_module_div').find('.second_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.first_module_div').find('.second_module').each(function() {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count3 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function() {
      if ($(this).prop("checked") == true)
        count3 = 1;
    });
    if (count3 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .third_module_permission', function() {
    var curobj = $(this);
    var count1 = 0;
    curobj.closest('.third_module_div').find('.third_module_permission').each(function() {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.third_module_div').find('.third_module').prop('checked', true);
    else
      curobj.closest('.third_module_div').find('.third_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.second_module_div').find('.third_module').each(function() {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.second_module_div').find('.second_module').prop('checked', true);
    else
      curobj.closest('.second_module_div').find('.second_module').prop('checked', false);

    var count3 = 0;
    curobj.closest('.first_module_div').find('.second_module').each(function() {
      if ($(this).prop("checked") == true)
        count3 = 1;
    });
    if (count3 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count4 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function() {
      if ($(this).prop("checked") == true)
        count4 = 1;
    });
    if (count4 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });
</script>
<script type="text/javascript">
  $(document).ready(function() {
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
<?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
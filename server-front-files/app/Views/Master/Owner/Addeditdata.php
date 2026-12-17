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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Owner</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('backendCompanyOwnerData'); ?>" class="singbtn mb-0 btn">Back</a>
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
              <label for="name">Name <span class="required">*</span></label>
              <input type="text" name="name" id="name" value="<?php if (set_value('name')): echo set_value('name'); elseif (isset($editData['name'])):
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
              <input type="text" name="contactPersonName" id="contactPersonName" value="<?php if (set_value('contactPersonName')): echo set_value('contactPersonName'); elseif (isset($editData['contact_person'])):
                echo $editData['contact_person'];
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
              <input type="text" name="email" id="email" value="<?php if (set_value('email')): echo set_value('email'); elseif (isset($editData['useremail'])):
                echo $editData['useremail'];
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
              <label for="contact_num">Mobile <span class="required">*</span></label>
              <input type="text" name="contact_num" id="contact_num" value="<?php if (set_value('contact_num')): echo set_value('contact_num'); elseif (isset($editData['contact_num'])):
                echo $editData['contact_num'];
              endif; ?>"
                class="form-control rounded required number <?php if ($validation->hasError('contact_num')): ?> field_error <?php endif; ?>"
                placeholder="Mobile">
              <?php if ($validation->hasError('contact_num')): ?>
                <span for="contact_num" generated="true"
                  class="error"><?php echo $validation->getError('contact_num'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="address">Address <span class="required">*</span></label>
              <input type="text" name="address" id="address" value="<?php if (set_value('address')): echo set_value('address'); elseif (isset($editData['address'])):
                echo $editData['address'];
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
              <?php if (set_value('state')): $state = set_value('state'); elseif (isset($editData['state'])):
                $state = $editData['state'];
              else:
                $state = '';
              endif; ?>
              <select name="state" id="state" class="form-control rounded required">
                <option value="">Select state</option>
                <?php if ($stateData):
                  foreach ($stateData as $stateInfo): ?>
                    <option value="<?php echo $stateInfo['bm_id']; ?>" <?php if ($state == $stateInfo['bm_id']):
                         echo 'selected=""';
                       endif; ?>><?php echo $stateInfo['bm_name']; ?></option>
                  <?php endforeach; endif; ?>
              </select>
              <?php if ($validation->hasError('state')): ?>
                <span for="state" generated="true" class="error"><?php echo $validation->getError('state'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="district">District(Province) <span class="required">*</span></label>
              <?php if (set_value('district')): $district = set_value('district'); elseif (isset($editData['district'])):
                $district = $editData['district'];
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
              <input type="text" name="city" id="city" value="<?php if (set_value('city')): echo set_value('city'); elseif (isset($editData['city'])):
                echo $editData['city'];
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
              <input type="text" name="pincode" id="pincode" value="<?php if (set_value('pincode')): echo set_value('pincode'); elseif (isset($editData['pincode'])):
                echo $editData['pincode'];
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
                <?php if (set_value('smsAlert')): $smsAlert = set_value('smsAlert'); elseif (isset($editData['smsAlert'])):
                  $smsAlert = $editData['smsAlert'];
                else:
                  $smsAlert = 'N';
                endif; ?>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="smsAlert" id="smsAlert1" value="Y" <?php if ($smsAlert == 'Y'):
                    echo 'checked=""';
                  endif; ?> />
                  <label class="form-check-label" for="exampleRadios1">
                    Yes
                  </label>
                </div>
                <div class="form-check ml-5">
                  <input class="form-check-input" type="radio" name="smsAlert" id="smsAlert2" value="N" <?php if ($smsAlert == 'N'):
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
                <?php if (set_value('emailAlert')): $emailAlert = set_value('emailAlert'); elseif (isset($editData['emailAlert'])):
                  $emailAlert = $editData['emailAlert'];
                else:
                  $emailAlert = 'N';
                endif; ?>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="emailAlert" id="emailAlert1" value="Y" <?php if ($emailAlert == 'Y'):
                    echo 'checked=""';
                  endif; ?> />
                  <label class="form-check-label" for="exampleRadios1">
                    Yes
                  </label>
                </div>
                <div class="form-check ml-5">
                  <input class="form-check-input" type="radio" name="emailAlert" id="emailAlert2" value="N" <?php if ($emailAlert == 'N'):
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
                <?php if (set_value('notificationAlert')): $notificationAlert = set_value('notificationAlert'); elseif (isset($editData['notificationAlert'])):
                  $notificationAlert = $editData['notificationAlert']; else:
                  $notificationAlert = 'N'; endif; ?>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="notificationAlert" id="notificationAlert1"
                    value="Y" <?php if ($notificationAlert == 'Y'):
                      echo 'checked=""'; endif; ?> />
                  <label class="form-check-label" for="exampleRadios1">
                    Yes
                  </label>
                </div>
                <div class="form-check ml-5">
                  <input class="form-check-input" type="radio" name="notificationAlert" id="notificationAlert2"
                    value="N" <?php if ($notificationAlert == 'N'):
                      echo 'checked=""'; endif; ?> />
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
              <label for="">Owner Status <span class="required">*</span></label>
              <div class="d-flex align-items-center pt-2">
                <?php if (set_value('status')): $ownerStatus = set_value('status'); elseif (isset($editData['status'])):
                  $ownerStatus = $editData['status'];
                else:
                  $ownerStatus = '1';
                endif; ?>

                <div class="form-check">
                  <input class="form-check-input" type="radio" name="status" id="status1" value="1" <?php if ($ownerStatus == '1'):
                    echo 'checked=""';
                  endif; ?> />
                  <label class="form-check-label" for="exampleRadios1">
                    Active
                  </label>
                </div>
                <div class="form-check ml-5">
                  <input class="form-check-input" type="radio" name="status" id="status2" value="0" <?php if ($ownerStatus == '0'):
                    echo 'checked=""';
                  endif; ?> />
                  <label class="form-check-label" for="exampleRadios2">
                    Inactive
                  </label>
                </div>
              </div>

              <?php if ($validation->hasError('status')): ?>
                <span for="status" generated="true" class="error"><?php echo $validation->getError('status'); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="pincode">Logo</label>
              <div class="w-100">
                <input type="file" name="imageLogo" id="imageLogo" class="image" multiple
                  accept=".gif, .jpg, .png, .jpeg">
              </div>

              <?php if (isset($editData['image'])): ?>
                <div id="ImageDiv">
                  <input type="hidden" name="priviousLogo" id="priviousLogo" value="<?php echo $editData['image']; ?>">
                  <img src="<?php echo $editData['image']; ?>" width="100" border="0" alt="">&nbsp;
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
              <div class="col-md-11 col-sm-11 ">
                <fieldset>
                  <legend>Permission Section</legend>
                  <div class="check_repeat row module_head">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                      <?php if ($PERERROR):
                        echo '<p style="color:red;">' . $PERERROR . '</p>';
                      endif; ?>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">&nbsp;</div>
                    <div class="col-md-10 col-sm-10 col-xs-12">
                      <div class="row">
                        <div class="col-md-4 col-sm-4 col-xs-12 text-aline-center">&nbsp;</div>
                        <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                          <p>View data</p>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                          <p>Add data</p>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                          <p>Edit data</p>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                          <p>Delete data</p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <?php $LoginModel = new \App\Models\LoginModel(); ?>

                  <?php
                  $menuCond = array();
                  $selectField = "*";
                  $userMenuView = $LoginModel->getMultipleDataFromTable('user_module', $menuCond, $selectField);
                  //echo '<pre>'; print_r($userMenuView); die;
                  ?>
                  <?php if ($userMenuView):
                    $i = 1;
                    $MMC = 0;
                    $firstMenuData = '';
                    $secondMenuData = '';
                    $thirdMenuData = '';
                    $MMDInfo = array();
                    foreach ($userMenuView as $MMDInfo):
                      $MMMatch = 'N';
                      $MMDID = $MMDInfo['module_id'];
                      if (isset($_POST['m_module_' . $MMDID])):
                        $m_module_active = 'Y';
                        if (isset($_POST['m_module_view_data_' . $MMDID])):
                          $m_module_view_active = 'Y';
                        else:
                          $m_module_view_active = 'N';
                        endif;
                        if (isset($_POST['m_module_add_data_' . $MMDID])):
                          $m_module_add_active = 'Y';
                        else:
                          $m_module_add_active = 'N';
                        endif;
                        if (isset($_POST['m_module_edit_data_' . $MMDID])):
                          $m_module_edit_active = 'Y';
                        else:
                          $m_module_edit_active = 'N';
                        endif;
                        if (isset($_POST['m_module_delete_data_' . $MMDID])):
                          $m_module_delete_active = 'Y';
                        else:
                          $m_module_delete_active = 'N';
                        endif;
                      elseif ($menuPerData && isset($menuPerData[$MMC]['module_id']) && $menuPerData[$MMC]['parent_main_module_id'] == $MMDInfo['module_id']):
                        // die('hello2');
                  
                        $m_module_active = 'Y';
                        if (isset($menuPerData[$MMC]['view_data']) && $menuPerData[$MMC]['view_data'] == 'Y'):
                          $m_module_view_active = 'Y';
                        else:
                          $m_module_view_active = 'N';
                        endif;
                        if (isset($menuPerData[$MMC]['add_data']) && $menuPerData[$MMC]['add_data'] == 'Y'):
                          $m_module_add_active = 'Y';
                        else:
                          $m_module_add_active = 'N';
                        endif;
                        if (isset($menuPerData[$MMC]['edit_data']) && $menuPerData[$MMC]['edit_data'] == 'Y'):
                          $m_module_edit_active = 'Y';
                        else:
                          $m_module_edit_active = 'N';
                        endif;
                        if (isset($menuPerData[$MMC]['delete_data']) && $menuPerData[$MMC]['delete_data'] == 'Y'):
                          $m_module_delete_active = 'Y';
                        else:
                          $m_module_delete_active = 'N';
                        endif;
                        $MMMatch = 'Y';
                      else:

                        $m_module_active = 'N';
                        $m_module_view_active = 'N';
                        $m_module_add_active = 'N';
                        $m_module_edit_active = 'N';
                        $m_module_delete_active = 'N';
                      endif;
                      ?>
                      <div class="module_rows main_module_div">
                        <div class="check_repeat row">
                          <div class="col-md-2 col-sm-2 col-xs-12">
                            <P>Module <?php echo $i; ?></P>
                          </div>

                          <?php if ($MMDInfo['child_data'] == 'Y'): ?>
                            <div class="col-md-10 col-sm-10 col-xs-12">
                              <div class="row">
                                <div class="col-md-4 col-sm-4 col-xs-12 l_padding_no">
                                  <label for="m_module_<?php echo $MMDID; ?>">
                                    <input type="checkbox" name="m_module_<?php echo $MMDID; ?>"
                                      id="m_module_<?php echo $MMDID; ?>" value="Y" class="main_module" <?php if ($m_module_active == 'Y'):
                                           echo 'checked="checked"';
                                         endif; ?> />
                                    <?php echo ucfirst($MMDInfo['module_display_name']); ?>
                                  </label>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12">
                                  <p>&nbsp;</p>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12">
                                  <p>&nbsp;</p>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12">
                                  <p>&nbsp;</p>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12">
                                  <p>&nbsp;</p>
                                </div>
                              </div>
                            </div>
                          <?php else: ?>
                            <div class="col-md-10 col-sm-10 col-xs-12">
                              <div class="row">
                                <div class="col-md-4 col-sm-4 col-xs-12 l_padding_no">
                                  <label for="m_module_<?php echo $MMDID; ?>">
                                    <input type="checkbox" name="m_module_<?php echo $MMDID; ?>"
                                      id="m_module_<?php echo $MMDID; ?>" value="Y" class="main_module" <?php if ($m_module_active == 'Y'):
                                           echo 'checked="checked"';
                                         endif; ?> />
                                    <?php echo ucfirst($MMDInfo['module_display_name']); ?>
                                  </label>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                  <label>
                                    <input type="checkbox" name="m_module_view_data_<?php echo $MMDID; ?>"
                                      id="m_module_view_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission"
                                      <?php if ($m_module_view_active == 'Y'):
                                        echo 'checked="checked"';
                                      endif; ?> />
                                  </label>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                  <label>
                                    <input type="checkbox" name="m_module_add_data_<?php echo $MMDID; ?>"
                                      id="m_module_add_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission"
                                      <?php if ($m_module_add_active == 'Y'):
                                        echo 'checked="checked"';
                                      endif; ?> />
                                  </label>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                  <label>
                                    <input type="checkbox" name="m_module_edit_data_<?php echo $MMDID; ?>"
                                      id="m_module_edit_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission"
                                      <?php if ($m_module_edit_active == 'Y'):
                                        echo 'checked="checked"';
                                      endif; ?> />
                                  </label>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                  <label>
                                    <input type="checkbox" name="m_module_delete_data_<?php echo $MMDID; ?>"
                                      id="m_module_delete_data_<?php echo $MMDID; ?>" value="Y" class="main_module_permission"
                                      <?php if ($m_module_delete_active == 'Y'):
                                        echo 'checked="checked"';
                                      endif; ?> />
                                  </label>
                                </div>
                              </div>
                            </div>
                          <?php endif; ?>
                        </div>

                        <?php
                        $menuCondF = array('main_module_id' => $MMDInfo['module_id']);
                        $selectFieldF = "*";
                        $firstMenuData = $LoginModel->getMultipleDataFromTable('user_first_module', $menuCondF, $selectFieldF);
                        //echo '<pre>'; print_r($firstMenuData); die;
                        ?>
                        <?php if (!empty($firstMenuData && $MMDInfo['child_data'] == 'Y')):
                          $FMC = 0;
                          $FMMatch = 'N';
                          foreach ($firstMenuData as $FMDInfo):
                            if (!in_array($FMDInfo['module_id'], $NotPerModule)):
                              $FMDID = $FMDInfo['module_id'];
                              if (isset($_POST['f_module_' . $MMDID . '_' . $FMDID])):
                                $f_module_active = 'Y';
                                if (isset($_POST['f_module_view_data_' . $MMDID . '_' . $FMDID])):
                                  $f_module_view_active = 'Y';
                                else:
                                  $f_module_view_active = 'N';
                                endif;
                                if (isset($_POST['f_module_add_data_' . $MMDID . '_' . $FMDID])):
                                  $f_module_add_active = 'Y';
                                else:
                                  $f_module_add_active = 'N';
                                endif;
                                if (isset($_POST['f_module_edit_data_' . $MMDID . '_' . $FMDID])):
                                  $f_module_edit_active = 'Y';
                                else:
                                  $f_module_edit_active = 'N';
                                endif;
                                if (isset($_POST['f_module_delete_data_' . $MMDID . '_' . $FMDID])):
                                  $f_module_delete_active = 'Y';
                                else:
                                  $f_module_delete_active = 'N';
                                endif;
                              elseif ($menuPerData && isset($menuPerData[$MMC]['firstData'][$FMC]['module_id']) && $menuPerData[$MMC]['firstData'][$FMC]['parent_first_module_id'] == $FMDInfo['module_id']):
                                $f_module_active = 'Y';
                                if (isset($menuPerData[$MMC]['firstData'][$FMC]['view_data']) && $menuPerData[$MMC]['firstData'][$FMC]['view_data'] == 'Y'):
                                  $f_module_view_active = 'Y';
                                else:
                                  $f_module_view_active = 'N';
                                endif;
                                if (isset($menuPerData[$MMC]['firstData'][$FMC]['add_data']) && $menuPerData[$MMC]['firstData'][$FMC]['add_data'] == 'Y'):
                                  $f_module_add_active = 'Y';
                                else:
                                  $f_module_add_active = 'N';
                                endif;
                                if (isset($menuPerData[$MMC]['firstData'][$FMC]['edit_data']) && $menuPerData[$MMC]['firstData'][$FMC]['edit_data'] == 'Y'):
                                  $f_module_edit_active = 'Y';
                                else:
                                  $f_module_edit_active = 'N';
                                endif;
                                if (isset($menuPerData[$MMC]['firstData'][$FMC]['delete_data']) && $menuPerData[$MMC]['firstData'][$FMC]['delete_data'] == 'Y'):
                                  $f_module_delete_active = 'Y';
                                else:
                                  $f_module_delete_active = 'N';
                                endif;
                                $FMMatch = 'Y';
                              else:
                                $f_module_active = 'N';
                                $f_module_view_active = 'N';
                                $f_module_add_active = 'N';
                                $f_module_edit_active = 'N';
                                $f_module_delete_active = 'N';
                              endif;
                              ?>
                              <div class="module_rows first_module_div">
                                <div class="row inside-row">
                                  <div class="col-md-2 col-sm-2 col-xs-12">
                                    <div class="col-md-12 ol-sm-12col-xs-12 no-boder">
                                      <p>&nbsp;</p>
                                    </div>
                                  </div>

                                  <?php if ($FMDInfo['child_data'] == 'Y'): ?>
                                    <div class="col-md-10 col-sm-10 col-xs-12">
                                      <div class="row">
                                        <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_25">
                                          <label for="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>">
                                            <input type="checkbox" name="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>"
                                              id="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y"
                                              class="first_module" <?php if ($f_module_active == 'Y'):
                                                echo 'checked="checked"';
                                              endif; ?> />
                                            <?php echo ucfirst($FMDInfo['module_display_name']); ?>
                                          </label>
                                        </div>
                                        <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12">
                                          <p>&nbsp;</p>
                                        </div>
                                        <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12">
                                          <p>&nbsp;</p>
                                        </div>
                                        <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12">
                                          <p>&nbsp;</p>
                                        </div>
                                        <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12">
                                          <p>&nbsp;</p>
                                        </div>
                                      </div>
                                    </div>
                                  <?php else: ?>
                                    <div class="col-md-10 col-sm-10 col-xs-12">
                                      <div class="row">
                                        <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_25">
                                          <label for="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>">
                                            <input type="checkbox" name="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>"
                                              id="f_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y"
                                              class="first_module" <?php if ($f_module_active == 'Y'):
                                                echo 'checked="checked"';
                                              endif; ?> />
                                            <?php echo ucfirst($FMDInfo['module_display_name']); ?>
                                          </label>
                                        </div>
                                        <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                          <label>
                                            <input type="checkbox"
                                              name="f_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>"
                                              id="f_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y"
                                              class="first_module_permission" <?php if ($f_module_view_active == 'Y'):
                                                echo 'checked="checked"';
                                              endif; ?>>
                                          </label>
                                        </div>
                                        <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                          <label>
                                            <input type="checkbox"
                                              name="f_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>"
                                              id="f_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y"
                                              class="first_module_permission" <?php if ($f_module_add_active == 'Y'):
                                                echo 'checked="checked"';
                                              endif; ?>>
                                          </label>
                                        </div>
                                        <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                          <label>
                                            <input type="checkbox"
                                              name="f_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>"
                                              id="f_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y"
                                              class="first_module_permission" <?php if ($f_module_edit_active == 'Y'):
                                                echo 'checked="checked"';
                                              endif; ?>>
                                          </label>
                                        </div>
                                        <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                          <label>
                                            <input type="checkbox"
                                              name="f_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>"
                                              id="f_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>" value="Y"
                                              class="first_module_permission" <?php if ($f_module_delete_active == 'Y'):
                                                echo 'checked="checked"';
                                              endif; ?>>
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  <?php endif; ?>
                                </div>

                                <?php
                                $menuCondS = array("main_module_id" => $MMDInfo['module_id'], "first_module_id" => $FMDInfo['module_id']);
                                $selectFieldS = "*";
                                $secondMenuData = $LoginModel->getMultipleDataFromTable('user_second_module', $menuCondS, $selectFieldS);
                                ?>
                                <?php if (!empty($secondMenuData && $FMDInfo['child_data'] == 'Y')):
                                  $SMC = 0;
                                  $SMMatch = 'N';
                                  foreach ($secondMenuData as $SMDInfo):
                                    $SMDID = $SMDInfo['module_id'];
                                    if (isset($_POST['s_module_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                      $s_module_active = 'Y';
                                      if (isset($_POST['s_module_view_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                        $s_module_view_active = 'Y';
                                      else:
                                        $s_module_view_active = 'N';
                                      endif;
                                      if (isset($_POST['s_module_add_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                        $s_module_add_active = 'Y';
                                      else:
                                        $s_module_add_active = 'N';
                                      endif;
                                      if (isset($_POST['s_module_edit_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                        $s_module_edit_active = 'Y';
                                      else:
                                        $s_module_edit_active = 'N';
                                      endif;
                                      if (isset($_POST['s_module_delete_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID])):
                                        $s_module_delete_active = 'Y';
                                      else:
                                        $s_module_delete_active = 'N';
                                      endif;
                                    elseif ($menuPerData && isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['module_id']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['parent_second_module_id'] == $SMDInfo['module_id']):
                                      $s_module_active = 'Y';
                                      if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['view_data']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['view_data'] == 'Y'):
                                        $s_module_view_active = 'Y';
                                      else:
                                        $s_module_view_active = 'N';
                                      endif;
                                      if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['add_data']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['add_data'] == 'Y'):
                                        $s_module_add_active = 'Y';
                                      else:
                                        $s_module_add_active = 'N';
                                      endif;
                                      if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['edit_data']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['edit_data'] == 'Y'):
                                        $s_module_edit_active = 'Y';
                                      else:
                                        $s_module_edit_active = 'N';
                                      endif;
                                      if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['delete_data']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['delete_data'] == 'Y'):
                                        $s_module_delete_active = 'Y';
                                      else:
                                        $s_module_delete_active = 'N';
                                      endif;
                                      $SMMatch = 'Y';
                                    else:
                                      $s_module_active = 'N';
                                      $s_module_view_active = 'N';
                                      $s_module_add_active = 'N';
                                      $s_module_edit_active = 'N';
                                      $s_module_delete_active = 'N';
                                    endif;
                                    ?>
                                    <div class="module_rows second_module_div">
                                      <div class="row inside-row">
                                        <div class="col-md-2 col-sm-2 col-xs-12">
                                          <div class="col-md-12 ol-sm-12col-xs-12 no-boder">
                                            <p>&nbsp;</p>
                                          </div>
                                        </div>

                                        <?php if ($SMDInfo['child_data'] == 'Y'): ?>

                                          <div class="col-md-10 col-sm-10 col-xs-12">
                                            <div class="row">
                                              <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_50">
                                                <label for="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>">
                                                  <input type="checkbox"
                                                    name="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    id="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    value="Y" class="second_module" <?php if ($s_module_active == 'Y'):
                                                      echo 'checked="checked"';
                                                    endif; ?> />
                                                  <?php echo ucfirst($SMDInfo['module_display_name']); ?>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12">
                                                <p>&nbsp;</p>
                                              </div>
                                            </div>
                                          </div>
                                        <?php else: ?>
                                          <div class="col-md-10 col-sm-10 col-xs-12">
                                            <div class="row">
                                              <div class="f_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_50">
                                                <label for="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>">
                                                  <input type="checkbox"
                                                    name="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    id="s_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    value="Y" class="second_module" <?php if ($s_module_view_active == 'Y'):
                                                      echo 'checked="checked"';
                                                    endif; ?> />
                                                  <?php echo ucfirst($SMDInfo['module_display_name']); ?>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox"
                                                    name="s_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    id="s_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    value="Y" class="second_module_permission" <?php if ($s_module_view_active == 'Y'):
                                                      echo 'checked="checked"';
                                                    endif; ?>>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox"
                                                    name="s_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    id="s_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    value="Y" class="second_module_permission" <?php if ($s_module_add_active == 'Y'):
                                                      echo 'checked="checked"';
                                                    endif; ?>>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox"
                                                    name="s_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    id="s_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    value="Y" class="second_module_permission" <?php if ($s_module_edit_active == 'Y'):
                                                      echo 'checked="checked"';
                                                    endif; ?>>
                                                </label>
                                              </div>
                                              <div class="f_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                                <label>
                                                  <input type="checkbox"
                                                    name="s_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    id="s_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>"
                                                    value="Y" class="second_module_permission" <?php if ($s_module_delete_active == 'Y'):
                                                      echo 'checked="checked"';
                                                    endif; ?>>
                                                </label>
                                              </div>
                                            </div>
                                          </div>
                                        <?php endif; ?>
                                      </div>
                                      <?php
                                      $menuCondT = array("main_module_id" => $MMDInfo['module_id'], "first_module_id" => $FMDInfo['module_id'], "second_module_id" => $SMDInfo['module_id']);
                                      $selectFieldT = "*";
                                      $thirdMenuData = $LoginModel->getMultipleDataFromTable('user_third_module', $menuCondT, $selectFieldT);
                                      ?>
                                      <?php if (!empty($thirdMenuData && $SMDInfo['child_data'] == 'Y')):
                                        $TMC = 0;
                                        $TMMatch = 'N';
                                        foreach ($thirdMenuData as $TMDInfo):
                                          $TMDID = $TMDInfo['module_id'];
                                          if (isset($_POST['t_module_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                            $t_module_active = 'Y';
                                            if (isset($_POST['t_module_view_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                              $t_module_view_active = 'Y';
                                            else:
                                              $t_module_view_active = 'N';
                                            endif;
                                            if (isset($_POST['t_module_add_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                              $t_module_add_active = 'Y';
                                            else:
                                              $t_module_add_active = 'N';
                                            endif;
                                            if (isset($_POST['t_module_edit_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                              $t_module_edit_active = 'Y';
                                            else:
                                              $t_module_edit_active = 'N';
                                            endif;
                                            if (isset($_POST['t_module_delete_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID])):
                                              $t_module_delete_active = 'Y';
                                            else:
                                              $t_module_delete_active = 'N';
                                            endif;
                                          elseif ($menuPerData && isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['module_id']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['parent_third_module_id'] == $TMDInfo['module_id']):
                                            $t_module_active = 'Y';
                                            if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['module_id']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['view_data'] == 'Y'):
                                              $t_module_view_active = 'Y';
                                            else:
                                              $t_module_view_active = 'N';
                                            endif;
                                            if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['module_id']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['add_data'] == 'Y'):
                                              $t_module_add_active = 'Y';
                                            else:
                                              $t_module_add_active = 'N';
                                            endif;
                                            if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['module_id']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['edit_data'] == 'Y'):
                                              $t_module_edit_active = 'Y';
                                            else:
                                              $t_module_edit_active = 'N';
                                            endif;
                                            if (isset($menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['module_id']) && $menuPerData[$MMC]['firstData'][$FMC]['secondData'][$SMC]['thirdData'][$TMC]['delete_data'] == 'Y'):
                                              $t_module_delete_active = 'Y';
                                            else:
                                              $t_module_delete_active = 'N';
                                            endif;
                                            $TMMatch = 'Y';
                                          else:
                                            $t_module_active = 'N';
                                            $t_module_view_active = 'N';
                                            $t_module_add_active = 'N';
                                            $t_module_edit_active = 'N';
                                            $t_module_delete_active = 'N';
                                          endif;
                                          ?>
                                          <div class="row inside-row third_module_div">
                                            <div class="col-md-2 col-sm-2 col-xs-12">
                                              <div class="col-md-12 ol-sm-12col-xs-12 no-boder">
                                                <p>&nbsp;</p>
                                              </div>
                                            </div>
                                            <div class="col-md-10 col-sm-10 col-xs-12">
                                              <div class="row">
                                                <div class="s_check_repeat col-md-4 col-sm-4 col-xs-12 l_padding_75">
                                                  <label
                                                    for="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>">
                                                    <input type="checkbox"
                                                      name="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      id="t_module_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      value="Y" class="third_module" <?php if ($t_module_active == 'Y'):
                                                        echo 'checked="checked"';
                                                      endif; ?> />
                                                    <?php echo ucfirst($TMDInfo['module_display_name']); ?>
                                                  </label>
                                                </div>
                                                <div class="s_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                                  <label>
                                                    <input type="checkbox"
                                                      name="t_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      id="t_module_view_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      value="Y" class="third_module_permission" <?php if ($t_module_view_active == 'Y'):
                                                        echo 'checked="checked"';
                                                      endif; ?>>
                                                  </label>
                                                </div>
                                                <div class="s_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                                  <label>
                                                    <input type="checkbox"
                                                      name="t_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      id="t_module_add_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      value="Y" class="third_module_permission" <?php if ($t_module_add_active == 'Y'):
                                                        echo 'checked="checked"';
                                                      endif; ?>>
                                                  </label>
                                                </div>
                                                <div class="s_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                                  <label>
                                                    <input type="checkbox"
                                                      name="t_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      id="t_module_edit_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      value="Y" class="third_module_permission" <?php if ($t_module_edit_active == 'Y'):
                                                        echo 'checked="checked"';
                                                      endif; ?>>
                                                  </label>
                                                </div>
                                                <div class="s_check_repeat col-md-2 col-sm-2 col-xs-12 text-aline-center">
                                                  <label>
                                                    <input type="checkbox"
                                                      name="t_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      id="t_module_delete_data_<?php echo $MMDID; ?>_<?php echo $FMDID; ?>_<?php echo $SMDID; ?>_<?php echo $TMDID; ?>"
                                                      value="Y" class="third_module_permission" <?php if ($t_module_delete_active == 'Y'):
                                                        echo 'checked="checked"';
                                                      endif; ?>>
                                                  </label>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                          <?php if ($TMMatch == 'Y'):
                                            $TMC++;
                                          endif;
                                        endforeach;
                                      endif; ?>
                                    </div>
                                    <?php if ($SMMatch == 'Y'):
                                      $SMC++;
                                    endif;
                                  endforeach;
                                endif; ?>
                              </div>
                              <?php if ($FMMatch == 'Y'):
                                $FMC++;
                              endif;
                            endif;
                          endforeach;
                        endif; ?>
                      </div>
                      <?php $i++;
                      if ($MMMatch == 'Y'):
                        $MMC++;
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
  $(document).on('change', '#currentPageForm #state', function () {
    var state = $(this).val();
    var district = '';
    getDistrictByState(state, district);
  });
  <?php if ($state): ?>
    var state = $('#currentPageForm #state').val();
    var district = '<?php echo $district; ?>';

    getDistrictByState(state, district);
  <?php endif; ?>
  function getDistrictByState(state, district) {
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>getDistrictByState',
      data: { state: state, district: district },
      success: function (response) {
        $("#currentPageForm #district").html(response);
      }
    });
  }
</script>

<!-- Permission Script -->
<script type="text/javascript">
  $(document).on('click', '#currentPageForm .main_module', function () {
    var curobj = $(this);
    if (curobj.prop("checked") == true) {
      curobj.closest('.main_module_div').find('.main_module_permission').prop('checked', true);
      curobj.closest('.main_module_div').children('.first_module_div').find('.first_module').prop('checked', true);
      curobj.closest('.main_module_div').children('.first_module_div').find('.first_module_permission').prop('checked', true);
      curobj.closest('.main_module_div').find('.second_module_div').find('.second_module').prop('checked', true);
      curobj.closest('.main_module_div').find('.second_module_div').find('.second_module_permission').prop('checked', true);
      curobj.closest('.main_module_div').find('.third_module_div').find('.third_module').prop('checked', true);
      curobj.closest('.main_module_div').find('.third_module_div').find('.third_module_permission').prop('checked', true);
    }
    else if (curobj.prop("checked") == false) {
      curobj.closest('.main_module_div').find('.main_module_permission').prop('checked', false);
      curobj.closest('.main_module_div').children('.first_module_div').find('.first_module').prop('checked', false);
      curobj.closest('.main_module_div').children('.first_module_div').find('.first_module_permission').prop('checked', false);
      curobj.closest('.main_module_div').find('.second_module_div').find('.second_module').prop('checked', false);
      curobj.closest('.main_module_div').find('.second_module_div').find('.second_module_permission').prop('checked', false);
      curobj.closest('.main_module_div').find('.third_module_div').find('.third_module').prop('checked', false);
      curobj.closest('.main_module_div').find('.third_module_div').find('.third_module_permission').prop('checked', false);
    }
  });

  $(document).on('click', '#currentPageForm .main_module_permission', function () {
    var curobj = $(this);
    var count1 = 0;
    curobj.closest('.main_module_div').find('.main_module_permission').each(function () {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .first_module', function () {
    var curobj = $(this);
    if (curobj.prop("checked") == true) {
      curobj.closest('.first_module_div').find('.first_module_permission').prop('checked', true);
      curobj.closest('.first_module_div').children('.second_module_div').find('.second_module').prop('checked', true);
      curobj.closest('.first_module_div').children('.second_module_div').find('.second_module_permission').prop('checked', true);
      curobj.closest('.first_module_div').find('.third_module_div').find('.third_module').prop('checked', true);
      curobj.closest('.first_module_div').find('.third_module_div').find('.third_module_permission').prop('checked', true);
    }
    else if (curobj.prop("checked") == false) {
      curobj.closest('.first_module_div').find('.first_module_permission').prop('checked', false);
      curobj.closest('.first_module_div').children('.second_module_div').find('.second_module').prop('checked', false);
      curobj.closest('.first_module_div').children('.second_module_div').find('.second_module_permission').prop('checked', false);
      curobj.closest('.first_module_div').find('.third_module_div').find('.third_module').prop('checked', false);
      curobj.closest('.first_module_div').find('.third_module_div').find('.third_module_permission').prop('checked', false);
    }
    var count1 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function () {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .first_module_permission', function () {
    var curobj = $(this);
    var count1 = 0;
    curobj.closest('.first_module_div').find('.first_module_permission').each(function () {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function () {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .second_module', function () {
    var curobj = $(this);
    if (curobj.prop("checked") == true) {
      curobj.closest('.second_module_div').find('.second_module_permission').prop('checked', true);
      curobj.closest('.second_module_div').children('.third_module_div').find('.third_module').prop('checked', true);
      curobj.closest('.second_module_div').children('.third_module_div').find('.third_module_permission').prop('checked', true);
    }
    else if (curobj.prop("checked") == false) {
      curobj.closest('.second_module_div').find('.second_module_permission').prop('checked', false);
      curobj.closest('.second_module_div').children('.third_module_div').find('.third_module').prop('checked', false);
      curobj.closest('.second_module_div').children('.third_module_div').find('.third_module_permission').prop('checked', false);
    }
    var count1 = 0;
    curobj.closest('.first_module_div').find('.second_module').each(function () {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function () {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .second_module_permission', function () {
    var curobj = $(this);
    var count1 = 0;
    curobj.closest('.second_module_div').find('.second_module_permission').each(function () {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.second_module_div').find('.second_module').prop('checked', true);
    else
      curobj.closest('.second_module_div').find('.second_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.first_module_div').find('.second_module').each(function () {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count3 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function () {
      if ($(this).prop("checked") == true)
        count3 = 1;
    });
    if (count3 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .third_module', function () {
    var curobj = $(this);
    if (curobj.prop("checked") == true)
      curobj.closest('.third_module_div').find('.third_module_permission').prop('checked', true);
    else if (curobj.prop("checked") == false)
      curobj.closest('.third_module_div').find('.third_module_permission').prop('checked', false);

    var count1 = 0;
    curobj.closest('.second_module_div').find('.third_module').each(function () {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.second_module_div').find('.second_module').prop('checked', true);
    else
      curobj.closest('.second_module_div').find('.second_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.first_module_div').find('.second_module').each(function () {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count3 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function () {
      if ($(this).prop("checked") == true)
        count3 = 1;
    });
    if (count3 == 1)
      curobj.closest('.main_module_div').find('.main_module').prop('checked', true);
    else
      curobj.closest('.main_module_div').find('.main_module').prop('checked', false);
  });

  $(document).on('click', '#currentPageForm .third_module_permission', function () {
    var curobj = $(this);
    var count1 = 0;
    curobj.closest('.third_module_div').find('.third_module_permission').each(function () {
      if ($(this).prop("checked") == true)
        count1 = 1;
    });
    if (count1 == 1)
      curobj.closest('.third_module_div').find('.third_module').prop('checked', true);
    else
      curobj.closest('.third_module_div').find('.third_module').prop('checked', false);

    var count2 = 0;
    curobj.closest('.second_module_div').find('.third_module').each(function () {
      if ($(this).prop("checked") == true)
        count2 = 1;
    });
    if (count2 == 1)
      curobj.closest('.second_module_div').find('.second_module').prop('checked', true);
    else
      curobj.closest('.second_module_div').find('.second_module').prop('checked', false);

    var count3 = 0;
    curobj.closest('.first_module_div').find('.second_module').each(function () {
      if ($(this).prop("checked") == true)
        count3 = 1;
    });
    if (count3 == 1)
      curobj.closest('.first_module_div').find('.first_module').prop('checked', true);
    else
      curobj.closest('.first_module_div').find('.first_module').prop('checked', false);

    var count4 = 0;
    curobj.closest('.main_module_div').find('.first_module').each(function () {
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
<?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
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
<?php $LoginModel = new \App\Models\LoginModel(); ?>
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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> <?php echo franchise_Name; ?></h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('JPSbackendFranchiesListing'); ?>" class="singbtn mb-0 btn">Back</a>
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

          <div class="form-row" id="structureLabelainDiv">

            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group">
                <label for="name"><?php echo franchise_Name; ?> Name <span class="required">*</span></label>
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
                <label for="shortName">Short Name <span class="required">*</span></label>
                <input type="text" name="shortName" id="shortName" value="<?php if (set_value('shortName')): echo set_value('shortName');
                                                                elseif (isset($editData['shortName'])):
                                                                  echo $editData['shortName'];
                                                                endif; ?>"
                  class="form-control rounded required <?php if ($validation->hasError('shortName')): ?> field_error <?php endif; ?>"
                  placeholder="Name">
                <?php if ($validation->hasError('shortName')): ?>
                  <span for="shortName" generated="true" class="error"><?php echo $validation->getError('shortName'); ?></span>
                <?php endif; ?>
              </div>
            </div>

            <!-- Company -->
            <div class="col-lg-4 col-md-6 col-12 structure-item">
              <div class="form-group">
                <label for="middle-name">Company <span class="required">*</span></label>

                <?php if (session('FRONT_USER_OWN_LABEL') == 0): $currUserType = 0; ?>
                  <?php $companyArray = array();
                  if (set_value('company')): array_push($companyArray, set_value('company'));
                  elseif (isset($editData['parentsDetails'])): if ($companyDetails): $companyArray = $companyDetails;
                    endif;

                  // print_r($companyArray); die();
                  endif; ?>
                  <select name="company" id="company" class="form-control rounded required">
                    <option value="">Select company</option>
                    <?php if (!empty($companiesData)):
                      foreach ($companiesData as $companyInfo): ?>
                        <option value="<?= $companyInfo['_id'] . '_____' . $companyInfo['ownLabel'] ?>" <?= (in_array(($companyInfo['_id'] . '_____' . $companyInfo['ownLabel']), $companyArray) ? "selected" : "") ?>> <?= $companyInfo['name'] ?> </option>
                    <?php endforeach;
                    endif; ?>
                  </select>
                <?php elseif (session('FRONT_USER_OWN_LABEL') == 1): $currUserType = 1; ?>
                  <?php $companyArray = array();
                  array_push($companyArray, session('FRONT_USER_ID') . '_____' . session('FRONT_USER_OWN_LABEL')); ?>
                  <input type="hidden" name="company" id="company" value="<?php echo session('FRONT_USER_ID') . '_____' . session('FRONT_USER_OWN_LABEL'); ?>">
                  <input type="text" name="companyName" id="companyName" value="<?php if (set_value('companyName')): echo set_value('companyName');
                                                                                else: echo session('FRONT_USER_NAME');
                                                                                endif; ?>" class="form-control rounded" placeholder="Company" disabled="disabled">
                <?php elseif (session('FRONT_USER_OWN_LABEL') == 23 && session('FRONT_USER_POSITION_LABEL') == 1): $currUserType = 1; ?>
                  <?php $companyArray = array();
                  array_push($companyArray, session('FRONT_USER_POSITION_ID') . '_____' . session('FRONT_USER_POSITION_LABEL')); ?>
                  <input type="hidden" name="company" id="company" value="<?php echo session('FRONT_USER_POSITION_ID') . '_____' . session('FRONT_USER_POSITION_LABEL'); ?>">
                  <input type="text" name="companyName" id="companyName" value="<?php if (set_value('companyName')): echo set_value('companyName');
                                                                                else: echo session('FRONT_USER_POSITION_NAME');
                                                                                endif; ?>" class="form-control rounded" placeholder="Company" disabled="disabled">
                <?php endif; ?>
                <?php if ($validation->hasError('company')): ?>
                  <span for="company" generated="true" class="error"><?php echo $validation->getError('company'); ?></span>
                <?php endif; ?>
              </div>
            </div>

            <!-- Structures  -->
            <?php if (set_value('structureLabelCount')): $structureLabelCount = set_value('structureLabelCount');
            elseif (isset($editData['parentsDetails'])): if ($parentsDetails): $structureLabelCount = count($parentsDetails);
              else: $structureLabelCount = 0;
              endif;
            else: if ($currUserType == 1): $structureLabelCount = 2;
              else: $structureLabelCount = 0;
              endif;
            endif; ?>

            <input type="hidden" name="structureLabelCount" id="structureLabelCount" value="<?php echo $structureLabelCount; ?>">

            <?php if ($structureLabelCount > 1):
              for ($parentIndex = 2; $parentIndex <= $structureLabelCount; $parentIndex++):
                if ($parentIndex == 2):
                  $currParntData  =   isset($companyArray[0]) ? $companyArray[0] : '0_____0';
                else:
                  $parentIndexCurrent            =   ($parentIndex - 1);
                  if (set_value('structure_' . $parentIndexCurrent)):
                    $currParntData = set_value('structure_' . $parentIndexCurrent);
                  elseif (isset($editData['parentsDetails'])):
                    if ($parentsDetails):
                      $currParntData  =   isset($parentsDetails[$parentIndexCurrent]) ? $parentsDetails[$parentIndexCurrent] : '0_____0';
                    else:
                      $currParntData   =   '0_____0';
                    endif;
                  else:
                    $currParntData      =   '0_____0';
                  endif;
                endif;
                if (set_value('structure_' . $parentIndex)):
                  $currLabelData = set_value('structure_' . $parentIndex);
                elseif (isset($editData['parentsDetails'])):
                  if ($parentsDetails):
                    $currLabelData  =   isset($parentsDetails[$parentIndex]) ? $parentsDetails[$parentIndex] : '0_____0';
                  else:
                    $currLabelData   =   '0_____0';
                  endif;
                else:
                  $currLabelData      =   '0_____0';
                endif;
                //echo $currParntData.' - '.$currLabelData.' - '.$editId; die;
            ?>
                <div class="col-lg-4 col-md-6 col-12 structure-item">
                  <div class="form-group">
                    <label for="middle-name">Structure <?php echo numberToString(($parentIndex - 1), 'long'); ?> <span class="required">*</span></label>
                    <select name="structure_<?php echo $parentIndex; ?>" id="structure_<?php echo $parentIndex; ?>" class="form-control rounded required structureLabelTrigger">
                      <?php if (($parentIndex - 1) == 1): ?>
                        <option value="Default_____<?php echo $parentIndex; ?>" selected="selected">Select Structure</option>
                      <?php else: ?>
                        <option value="Default_____<?php echo $parentIndex; ?>" selected="selected">Select Structure</option>
                      <?php endif; ?>
                      <?php echo $LoginModel->getStructureAddedList($currParntData, $currLabelData, $editId); ?>
                    </select>
                    <?php if ($validation->hasError('structure_' . $parentIndex)): ?>
                      <span for="structure_<?php echo $parentIndex; ?>" generated="true" class="error"><?php echo $validation->getError('structure_' . $parentIndex); ?></span>
                    <?php endif; ?>
                  </div>
                </div>
            <?php endfor;
            endif; ?>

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
                <label for="latitude">Latitude</label>
                <input type="text" name="latitude" id="latitude" value="<?php if (set_value('latitude')): echo set_value('latitude');
                                                                      elseif (isset($editData['latitude'])):
                                                                        echo $editData['latitude'];
                                                                      endif; ?>"
                  class="form-control rounded required number <?php if ($validation->hasError('latitude')): ?> field_error <?php endif; ?>"
                  placeholder="Latitude">
                <?php if ($validation->hasError('latitude')): ?>
                  <span for="latitude" generated="true" class="error"><?php echo $validation->getError('latitude'); ?></span>
                <?php endif; ?>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group">
                <label for="longitude">Longitude</label>
                <input type="text" name="longitude" id="longitude" value="<?php if (set_value('longitude')): echo set_value('longitude');
                                                                      elseif (isset($editData['longitude'])):
                                                                        echo $editData['longitude'];
                                                                      endif; ?>"
                  class="form-control rounded required number <?php if ($validation->hasError('longitude')): ?> field_error <?php endif; ?>"
                  placeholder="Longitude">
                <?php if ($validation->hasError('longitude')): ?>
                  <span for="longitude" generated="true" class="error"><?php echo $validation->getError('longitude'); ?></span>
                <?php endif; ?>
              </div>
            </div>

            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group">
                <label for="sapcode">SAP Code <!--<span class="required">*</span>--></label>
                <input type="text" name="sapcode" id="sapcode" value="<?php if (set_value('sapcode')): echo set_value('sapcode');
                                                                      elseif (isset($editData['sapcode'])):
                                                                        echo $editData['sapcode'];
                                                                      endif; ?>"
                  class="form-control rounded number <?php if ($validation->hasError('sapcode')): ?> field_error <?php endif; ?>"
                  placeholder="SAP Code">
                <?php if ($validation->hasError('sapcode')): ?>
                  <span for="sapcode" generated="true" class="error"><?php echo $validation->getError('sapcode'); ?></span>
                <?php endif; ?>
              </div>
            </div>


            <?php if (session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']): ?>
              <!-- Subscription Dates -->
              <div class="col-lg-4 col-md-6 col-12">
                <div class="form-group">
                  <label for="middle-name">Subscription Start Date <span class="required">*</span></label>
                  <input type="text" name="subscriptionFromDate" id="subscriptionFromDate" value="<?php if (set_value('subscriptionFromDate')): echo set_value('subscriptionFromDate');
                                                                                                  elseif (isset($editData['subscription']['fromDate'])): echo date("d-m-Y", strtotime($editData['subscription']['fromDate']));
                                                                                                  endif; ?>" class="form-control date-field rounded required <?php if ($validation->hasError('subscriptionFromDate')): ?> field_error <?php endif; ?>" placeholder="DD-MM-YYYY">
                  <?php if ($validation->hasError('subscriptionFromDate')): ?>
                    <span for="subscriptionFromDate" generated="true" class="error"><?php echo $validation->getError('subscriptionFromDate'); ?></span>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-12">
                <div class="item form-group">
                  <label for="middle-name">Subscription End Date <span class="required">*</span></label>
                  <input type="text" name="subscriptionToDate" id="subscriptionToDate" value="<?php if (set_value('subscriptionToDate')): echo set_value('subscriptionToDate');
                                                                                              elseif (isset($editData['subscription']['toDate'])): echo date("d-m-Y", strtotime($editData['subscription']['toDate']));
                                                                                              endif; ?>" class="form-control date-field rounded required <?php if ($validation->hasError('subscriptionToDate')): ?> field_error <?php endif; ?>" placeholder="DD-MM-YYYY">
                  <?php if ($validation->hasError('subscriptionToDate')): ?>
                    <span for="subscriptionToDate" generated="true" class="error"><?php echo $validation->getError('subscriptionToDate'); ?></span>
                  <?php endif; ?>
                </div>
              </div>

              <div class="col-lg-4 col-md-6 col-12">
                <div class="item form-group">
                  <label for="middle-name">Grace Period(in Days) <span class="required">*</span></label>
                  <input type="number" name="gracePeriod" id="gracePeriod" value="<?php if (set_value('gracePeriod')): echo set_value('gracePeriod');
                                                                                  elseif (isset($editData['subscription']['gracePeriod'])): echo $editData['subscription']['gracePeriod'];
                                                                                  endif; ?>" class="form-control rounded required <?php if ($validation->hasError('gracePeriod')): ?> field_error <?php endif; ?>" placeholder="15">
                  <?php if ($validation->hasError('gracePeriod')): ?>
                    <span for="gracePeriod" generated="true" class="error"><?php echo $validation->getError('gracePeriod'); ?></span>
                  <?php endif; ?>
                </div>
              </div>
            <?php endif; ?>

            <!-- Alerts -->
            <div class="col-lg-4 col-md-6 col-12 d-none">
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
            <div class="col-lg-4 col-md-6 col-12 d-none">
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

            <div class="col-lg-4 col-md-6 col-12 d-none">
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

            <!-- Submit Btn -->
            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group mt-2">
                <button class="singbtn btn mt-4 p-2 w-100" name="saveChanges" value="Submit">Submit</button>
              </div>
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


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js">
</script>

<script>
  $(function() {
    $(".date-field").datepicker({
      dateFormat: "dd-mm-yy"
    });
  });
</script>

<!-- State / District -->
<script type="text/javascript">
  var state = "<?= (!empty($state)) ? $state : 0 ?>";
  var district = "<?= (!empty($district)) ? $district : 0 ?>";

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


<script>
  $(document).on('change', '#currentPageForm #company', function() {
    var parentData = $(this).val();
    getStructureBYParentId(parentData);
  });

  $(document).on('change', '#currentPageForm .structureLabelTrigger', function() {
    var parentData = $(this).val();
    var currLabelId = $(this).attr('id');
    var currStructLabel = currLabelId.split('_');
    var currAddedLabel = $("#currentPageForm #structureLabelCount").val();
    for (var i = (parseInt(currStructLabel[1]) + 1); i <= parseInt(currAddedLabel); i++) {
      $("#currentPageForm #structureLabelainDiv #structure_" + i).closest('div.form-group').remove();
    }
    getStructureBYParentId(parentData);
  });

  function getStructureBYParentId(parentData) {
    var nextStructLabel = parentData.split('_____');
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>getStructureBYParentId',
      data: {
        parentData: parentData
      },
      success: function(response) {
        console.log(response);
        $("#currentPageForm #structureLabelCount").val(parseInt(nextStructLabel[1]) + 1);
        insertAfter('#currentPageForm #structureLabelainDiv', '.col-lg-4', response);
      }
    });
  }

  function insertAfter(parentSelector, selector, newElementHTML) {
    const tempContainer = document.createElement('div');
    tempContainer.innerHTML = newElementHTML.trim();
    const newElement = tempContainer.firstChild;

    const parent = document.querySelector(parentSelector);

    // Find all elements matching the selector within the parent
    const matchingElements = parent.querySelectorAll(selector);

    // Filter elements that have both the selector and the 'structure-item' class
    const filteredElements = Array.from(matchingElements).filter(element =>
      element.classList.contains('structure-item')
    );

    if (filteredElements.length > 0) {
      // Get the last matching element
      const lastElement = filteredElements[filteredElements.length - 1];

      // Insert the new element after the last matching element
      if (lastElement.nextSibling) {
        parent.insertBefore(newElement, lastElement.nextSibling);
      } else {
        parent.appendChild(newElement);
      }

    } else {
      console.warn('No matching elements found with the specified class combination.');
    }
  }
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
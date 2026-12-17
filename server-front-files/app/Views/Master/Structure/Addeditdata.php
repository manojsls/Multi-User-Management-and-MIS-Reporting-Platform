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
                  <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> Structure</h5>
                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                  <a href="<?php echo session('JPSbackendStructureListing'); ?>" class="singbtn mb-0 btn">Back</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <form action="<?php echo $forAction; ?>" method="post" name="currentPageForm" id="currentPageForm" data-parsley-validate class="" enctype="multipart/form-data">
          <input type="hidden" name="dataId" id="dataId" value="<?php echo $editId; ?>">
          <!-- <p class="error"><?php //if($error): echo $error; endif;
                                ?></p> -->
          <!-- Structure Name -->
          <div class="form-row" id="structureLabelainDiv">

            <div class="col-lg-4 col-md-6 col-12">
              <div class="form-group">
                <label>Structure Name <span class="required">*</span></label>
                <input type="text" name="name" id="name" value="<?php if (set_value('name')): echo set_value('name');
                                                                elseif (isset($editData['name'])): echo $editData['name'];
                                                                endif; ?>" class="form-control rounded required <?php if ($validation->hasError('name')): ?> field_error <?php endif; ?>" placeholder="Name">
                <?php if ($validation->hasError('name')): ?>
                  <span for="name" generated="true" class="error"><?php echo $validation->getError('name'); ?></span>
                <?php endif; ?>
              </div>
            </div>

            <!-- Contact Person Name -->
            <div class="col-lg-4 col-md-6 col-12">
              <div class="item form-group">
                <label>Contact Person Name <span class="required">*</span></label>
                <input type="text" name="contactPersonName" id="contactPersonName" value="<?php if (set_value('contactPersonName')): echo set_value('contactPersonName');
                                                                                          elseif (isset($editData['contactPersonName'])): echo $editData['contactPersonName'];
                                                                                          endif; ?>" class="form-control rounded required <?php if ($validation->hasError('contactPersonName')): ?> field_error <?php endif; ?>" placeholder="Details">
                <?php if ($validation->hasError('contactPersonName')): ?>
                  <span for="contactPersonName" generated="true" class="error"><?php echo $validation->getError('contactPersonName'); ?></span>
                <?php endif; ?>
              </div>
            </div>

            <!-- Company -->
            <div class="col-lg-4 col-md-6 col-12">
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
                        <option value="<?= $companyInfo['_id'] . '_____' . $companyInfo['ownLabel'] ?>" <?= (in_array(($companyInfo['_id'] . '_____' . $companyInfo['ownLabel']), $companyArray)? "selected": "") ?>> <?= $companyInfo['name'] ?> </option>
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
                <div class="col-lg-4 col-md-6 col-12">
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
        $("#currentPageForm #structureLabelainDiv").append(response);
      }
    });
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
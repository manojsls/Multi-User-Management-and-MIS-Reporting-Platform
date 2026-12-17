<?php echo $this->extend('Layouts/Listing') ?>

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
<?php $LoginModel = new \App\Models\LoginModel(); ?>
<?php $validation = \Config\Services::validation(); ?>



<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content pt-2 content-scroll">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="form-row">
        <div class="col-lg-12 col-12">
          <div class="mb-2">
            <div class="form-row align-items-center mb-3 circleform">
              <div class="col-lg-10 col-md-6 col-12">
                <h5 class="heading_title mb-0">Bowser Wise Detailed Report:</h5>
              </div>

            </div>

            <form action="<?php echo $forAction; ?>" method="get" name="currentPageForm" id="currentPageForm"
              data-parsley-validate class="" enctype="multipart/form-data">
              <div class="form-row align-items-center mb-3 circleform border-top pt-3" id="structureLabelainDiv">
                <input type="hidden" name="page" id="page" value="<?php echo $page; ?>">
                <input type="hidden" name="saveChanges" class="btn btn-success" value="saveChanges">
                <!-- Company -->

                <input type="hidden" name="company" value="<?php echo session('FRONT_DSM_COMPANY_ID'); ?>">
                <input type="hidden" name="franchise" value="<?php echo session('FRONT_DSM_FRANCHISE_ID'); ?>">
                <input type="hidden" name="dispenser" value="<?php echo $dispenserData['_id']; ?>">

                <div class="col-lg-2 col-md-3 col-12" id="startdateTagId">
                  <div class="form-group">
                    <label for="startDate">Start Date <span class="required">*</span></label>

                    <input type="text" name="startDate" id="startDate" value="<?php if (set_value('startDate')): echo set_value('startDate');

                    elseif (isset($_GET['startDate'])):
                      echo $_GET['startDate'];
                    else:
                      echo date("d-m-Y");
                    endif; ?>" title="Start Date"
                      class="form-control date-field rounded required border  <?php if ($validation->hasError('startDate')): ?> field_error <?php endif; ?>"
                      placeholder="Start Date">

                    <?php if ($validation->hasError('startDate')): ?>
                      <span for="startDate" generated="true"
                        class="error"><?php echo $validation->getError('startDate'); ?></span>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-lg-2 col-md-3 col-12">
                  <div class="form-group">
                    <label for="endDate">End Date <span class="required">*</span></label>

                    <input type="text" name="endDate" id="endDate" value="<?php if (set_value('endDate')): echo set_value('endDate');

                    elseif (isset($_GET['endDate'])):
                      echo $_GET['endDate'];
                    else:
                      echo date("d-m-Y");
                    endif; ?>" title="End Date"
                      class="form-control date-field rounded required border  <?php if ($validation->hasError('endDate')): ?> field_error <?php endif; ?>"
                      placeholder="Select End Date">

                    <?php if ($validation->hasError('endDate')): ?>
                      <span for="endDate" generated="true"
                        class="error"><?php echo $validation->getError('endDate'); ?></span>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="col-lg-2 col-md-6 col-12">
                  <div class="form-group">
                    <label for=""> <span class="required"></span></label>

                    <button type="submit" class="btn btnsumit w-100 rounded ">Submit</button>
                  </div>
                </div>

              </div>


              <!-- <div class="form-row align-items-center mb-3 circleform border-top pt-3">
                <div class="col-lg-2 col-md-3 col-6">
                  <div class="dataTables_length" id="datatable-responsive_length">
                    <label class="d-flex align-items-center justify-content-around">
                      Show
                      <select name="length" id="length" aria-controls="datatable-responsive"
                        class="form-control input-sm mx-2">
                        <option value="5" <?php if ($length == '5')
                          echo 'selected="selected"'; ?>>5</option>
                        <option value="10" <?php if ($length == '10')
                          echo 'selected="selected"'; ?>>10</option>
                        <option value="25" <?php if ($length == '25')
                          echo 'selected="selected"'; ?>>25</option>
                        <option value="50" <?php if ($length == '50')
                          echo 'selected="selected"'; ?>>50</option>
                        <option value="100" <?php if ($length == '100')
                          echo 'selected="selected"'; ?>>100</option>
                        <option value="All" <?php if ($length == 'All')
                          echo 'selected="selected"'; ?>>All</option>
                      </select>
                      entries
                    </label>
                  </div>
                </div>
                <div class="col-lg-8 col-md-4 col-2">

                </div>

                <?php if (isset($reportData) && count($reportData) > 0): ?>

                  <div class="col-lg-2 col-md-6 col-12 text-right">
                    <a href="<?= isset($downloadExcelURL) ? $downloadExcelURL : '' ?>" class="btn">
                      <img width="40px" src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/excel.png"
                        alt="Export Excel">
                    </a>
                    <a href="<?= isset($downloadPdfURL) ? $downloadPdfURL : '' ?>" class="btn">
                      <img width="40px" src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/pdf.png"
                        alt="Export Pdf">
                    </a>
                  </div>
                <?php endif; ?>
              </div> -->

              <div class="theme_table table-responsive bg-white border-0">
                <table id="misDataTable" class="table table-bordered" style="width:100%">
                  <thead>
                    <tr>
                      <th>SNo</th>
                      <?php
                      if (isset($templateFields)) {
                        foreach ($templateFields as $item) {
                          $field = $item['templateId'];
                          ?>
                          <th><?= $field['fieldDisplayName'] ?></th>
                          <?php
                        }
                      }
                      ?>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (isset($reportData) && $reportData):
                      $i = $first;
                      foreach ($reportData as $allDataInfo): 
                        ?>
                        <tr role="row" class="odd">
                          <td>
                            <?php echo $i; ?>
                          </td>
                          <?php if ($templateFields):
                            foreach ($templateFields as $info):
                              $templateInfo = $info['templateId'];

                              if ($templateInfo['populateType'] == 'Y'): ?>
                                <td><?= $allDataInfo[$templateInfo['populateOn']][$templateInfo['fieldName']] ?? '' ?>
                                </td>
                              <?php else:
                                if (in_array($templateInfo['fieldName'], ['fuelingStartTime', 'fuelingStopTime', 'createdDate'])):
                                  $frmt = "d-m-Y H:i:s";
                                  if ($templateInfo['fieldDisplayName'] == "Date"):
                                      $frmt = "d-m-Y";
                                  elseif ($templateInfo['fieldDisplayName'] == "Time"):
                                      $frmt = "H:i:s";
                                  endif;
                                  ?>
                                  <td><?= isset($allDataInfo[$templateInfo['fieldName']])
                                    ? date($frmt, strtotime($allDataInfo[$templateInfo['fieldName']]))
                                    : '' ?>
                                  </td>
                                <?php elseif (in_array($templateInfo['fieldName'], ['unitPrice', 'presetQuantity', 'deliveredQuantity', 'totalAmount', 'initialTotalizer', 'finalTotalizer'])): ?>
                                  <td>
                                    <?= isset($allDataInfo[$templateInfo['fieldName']])
                                      ? number_format($allDataInfo[$templateInfo['fieldName']], 2)
                                      : '' ?>
                                  </td>
                                <?php else: ?>
                                  <td><?= $allDataInfo[$templateInfo['fieldName']] ?? '' ?></td>
                                <?php endif;
                              endif;
                            endforeach;
                          endif; ?>
                          <td><a href="<?php echo getCurrentControllerPath('sendprintrequest').'/' . $allDataInfo['_id'] ?>" 
                          onclick="return confirm('Are you sure you want to print transaction?')" 
                          title="Print transaction"><i class="fa fa-print"></i></a>
                          </td>
                        </tr>
                        <?php $i++;
                      endforeach;
                    else: ?>
                      <tr role="row" class="even">
                        <td colspan="<?= !empty($templateFields) ? count($templateFields) : 10 ?>" align="center">Data not
                          found.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>


                <div class="form-row w-100 p-4 border-top">
                  <div class="col-sm-5">
                    <div class="dataTables_info" id="datatable-responsive_info" role="status" aria-live="polite">
                      <?php echo $noOfContent; ?>
                    </div>
                  </div>
                  <div class="col-sm-7">
                    <div class="dataTables_paginate paging_simple_numbers" id="datatable-responsive_paginate">
                      <?php if (isset($reportData) && $reportData):
                        echo $paginationData;
                      endif; ?>
                    </div>
                  </div>

                  <div class="col-md-12 pl-0 mt-3">
                    <h3 class="heading_title mb-0">Total Dispense Quantity:
                      <?= isset($totalDispenseQuantity) ? $totalDispenseQuantity : 0 ?>
                    </h3>
                    <h3 class="heading_title mb-0">Total Amount:
                      <?= isset($totalAmount) ? $totalAmount : 0 ?>
                    </h3>
                  </div>
                </div>
              </div>
            </form>
            <!-- /.card-body -->


          </div>
        </div>
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php echo $this->endSection() ?>
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('jsSection') ?>

<script>
  $(function () {
    $(".date-field").datepicker({
      dateFormat: "dd-mm-yy",
      maxDate: 0
    });
  });
</script>

<script>
  $(document).on('change', '#currentPageForm #company', function () {
    var parentData = $(this).val();

    var currLabelId = $(this).attr('id');
    console.log("parentData", parentData);
    console.log("currLabelId", currLabelId);

    var currStructLabel = currLabelId.split('_');
    var currAddedLabel = $("#currentPageForm #structureLabelCount").val();
    console.log("currAddedLabel company", currAddedLabel);

    for (var i = 2; i <= parseInt(currAddedLabel); i++) {
      $("#currentPageForm #structureLabelainDiv #structure_" + i).closest('div.structureTagId').remove();
    };
    $("#currentPageForm #structureLabelainDiv #franchiseTagId").remove();
    $("#currentPageForm #structureLabelainDiv #dispenserTagId").remove();

    getStructureBYParentId(parentData);
  });

  $(document).on('change', '#currentPageForm .structureLabelTrigger', function () {
    console.log("test for structureLabelTrigger")
    var parentData = $(this).val();
    var parentDataLabel = parentData.split('_____');
    var currLabelId = $(this).attr('id');

    var currStructLabel = currLabelId.split('_');
    var currAddedLabel = $("#currentPageForm #structureLabelCount").val();
    console.log("currStructLabel struct", currStructLabel);
    console.log("currAddedLabell struct", currAddedLabel);

    if (parentDataLabel[1] != 22) {
      for (var i = (parseInt(currStructLabel[1]) + 1); i <= parseInt(currAddedLabel); i++) {
        $("#currentPageForm #structureLabelainDiv #structure_" + i).closest('div.structureTagId').remove();

      }

      $("#currentPageForm #structureLabelainDiv #franchiseTagId").remove();
      $("#currentPageForm #structureLabelainDiv #dispenserTagId").remove();


      getStructureBYParentId(parentData);
    }

  });
  $(document).on('change', '#currentPageForm #franchise', function () {
    var franchiseData = $(this).val();
    var currLabelId = $(this).attr('id');
    console.log("franchiseData", franchiseData);



    $("#currentPageForm #structureLabelainDiv #dispenserTagId").remove();
    getDispenserByFranchiseId(franchiseData);
  });

  function getStructureBYParentId(parentData) {
    var nextStructLabel = parentData.split('_____');
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>getStructureBYParentId',
      data: {
        parentData: parentData
      },
      success: function (response) {
        console.log(response);
        $("#currentPageForm #structureLabelCount").val(parseInt(nextStructLabel[1]) + 1);
        // $("#currentPageForm #structureLabelainDiv").append(response);
        $('#currentPageForm  #startdateTagId').before(response);

      }
    });
  }
  function getDispenserByFranchiseId(franchiseData) {
    $.ajax({
      type: 'post',
      url: '<?php echo $PATH_TO_CONTROLLER; ?>getDispensersForFranchisee',
      data: {
        franchiseData: franchiseData
      },
      success: function (response) {
        console.log("test response", response);
        // $("#currentPageForm #structureLabelainDiv").append(response);
        $('#currentPageForm  #startdateTagId').before(response);

      }
    });
  }
</script>
<script type="text/javascript">
  $(document).ready(function () {
    <?php if ($error): ?>
      alertMessageModelPopup('<?php print_r($error); ?>', 'Error');
    <?php endif; ?>
  });
  //   $(document).ready(function() {
  //     <?php if ($error): ?>
    //       console.log('<?= $error ?>')
    //       alertMessageModelPopup('<?php echo $error; ?>', 'Error');
    //     <?php endif; ?>
  //   });
</script>
<?php echo $this->endSection() ?>
<!-- /footer content -->
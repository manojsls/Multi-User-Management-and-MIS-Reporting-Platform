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
                                <h5 class="heading_title mb-0">Project Wise Detailed Report:</h5>
                            </div>

                        </div>

                        <form action="<?php echo $forAction; ?>" method="get" name="currentPageForm"
                            id="currentPageForm" data-parsley-validate class="" enctype="multipart/form-data">
                            <div class="form-row align-items-center mb-3 circleform border-top pt-3"
                                id="structureLabelainDiv">
                                <input type="hidden" name="page" id="page" value="<?php echo $page; ?>">
                                <input type="hidden" name="saveChanges" class="btn btn-success" value="saveChanges">
                                <?php if (session('FRONT_USER_OWN_LABEL') == 0): $currUserType = 0; ?>
                                    <?php $companyArray = array();
                                    if (set_value('company')): array_push($companyArray, set_value('company'));
                                    elseif (isset($companyDetails) && $companyDetails):
                                        array_push($companyArray, $companyDetails);

                                    endif; ?>
                                    <div class="col-lg-3 col-md-4 col-12">
                                        <div class="form-group">
                                            <label for="company">Company <span class="required">*</span></label>
                                            <select name="company" id="company"
                                                class="form-control rounded required <?php if ($validation->hasError('company')): ?> field_error <?php endif; ?>">
                                                <option value="Default_____1">Select company</option>
                                                <?php if (!empty($companiesData)):
                                                    foreach ($companiesData as $companyInfo): ?>
                                                        <option
                                                            value="<?= $companyInfo['_id'] . '_____' . $companyInfo['ownLabel'] ?>"
                                                            <?= (in_array(($companyInfo['_id'] . '_____' . $companyInfo['ownLabel']), $companyArray) ? "selected" : "") ?>> <?= $companyInfo['name'] ?>
                                                        </option>
                                                    <?php endforeach;
                                                endif; ?>
                                            </select>
                                            <?php if ($validation->hasError('company')): ?>
                                                <span for="company" generated="true"
                                                    class="error"><?php echo $validation->getError('company'); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php elseif (session('FRONT_USER_OWN_LABEL') == 1): $currUserType = 1; ?>
                                    <?php $companyArray = array();
                                    array_push($companyArray, session('FRONT_USER_ID') . '_____' . session('FRONT_USER_OWN_LABEL')); ?>
                                    <div class="col-lg-3 col-md-4 col-12">
                                        <div class="form-group">
                                            <label for="company">Company <span class="required">*</span></label>
                                            <input type="hidden" name="company" id="company"
                                                value="<?php echo session('FRONT_USER_ID') . '_____' . session('FRONT_USER_OWN_LABEL'); ?>">
                                            <input type="text" name="companyName" id="companyName" value="<?php if (set_value('companyName')):
                                                echo set_value('companyName');
                                            else:
                                                echo session('FRONT_USER_NAME');
                                            endif; ?>" class="form-control rounded" placeholder="Company"
                                                disabled="disabled">
                                            <?php if ($validation->hasError('company')): ?>
                                                <span for="company" generated="true"
                                                    class="error"><?php echo $validation->getError('company'); ?></span>
                                            <?php endif; ?>

                                        </div>
                                    </div>
                                <?php elseif (session('FRONT_USER_OWN_LABEL') == 23 && session('FRONT_USER_USER_FOR') == 1): $currUserType = 1; ?>
                                    <?php $companyArray = array();

                                    array_push($companyArray, $userCompanyId . '_____' . session('FRONT_USER_USER_FOR')); ?>
                                    <div class="col-lg-3 col-md-4 col-12">
                                        <div class="form-group">
                                            <label for="company">Company <span class="required">*</span></label>
                                            <input type="hidden" name="company" id="company"
                                                value="<?php echo $userCompanyId . '_____' . session('FRONT_USER_USER_FOR'); ?>">
                                            <input type="text" name="companyName" id="companyName" value="<?php if (set_value('companyName')):
                                                echo set_value('companyName');
                                            else:
                                                echo $companieData['name'];
                                            endif; ?>" class="form-control rounded" placeholder="Company"
                                                disabled="disabled">
                                        </div>
                                    </div>

                                <?php elseif (session('FRONT_USER_OWN_LABEL') == 23 && session('FRONT_USER_USER_FOR') == 2): ?>
                                    <?php $companyArray = array();

                                    array_push($companyArray, $userCompanyId . '_____' . session('FRONT_USER_USER_FOR')); ?>
                                    <input type="hidden" name="company" id="company"
                                        value="<?php echo $userCompanyId . '_____' . session('FRONT_USER_USER_FOR'); ?>">


                                <?php elseif (session('FRONT_USER_OWN_LABEL') == 23 && session('FRONT_USER_USER_FOR') == 3):
                                    $currUserType = 0; ?>
                                    <?php $companyArray = array();

                                    array_push($companyArray, $userCompanyId . '_____' . session('FRONT_USER_USER_FOR')); ?>

                                    <div class="col-lg-3 col-md-4 col-12">
                                        <div class="form-group">
                                            <label for="Franchise ">Franchise Name <span class="required">*</span></label>
                                            <input type="hidden" name="company" id="company"
                                                value="<?php echo $userCompanyId . '_____' . session('FRONT_USER_USER_FOR'); ?>">
                                            <input type="hidden" name="franchise" id="franchise"
                                                value="<?php echo $franchiseData['_id'] . '_____' . session('FRONT_USER_USER_FOR'); ?>">
                                            <input type="text" name="franchiseName" id="franchiseName" value="<?php if (set_value('franchiseName')):
                                                echo set_value('franchiseName');
                                            else:
                                                echo $franchiseData['name'];
                                            endif; ?>" class="form-control rounded" placeholder="Franchise Name"
                                                disabled="disabled">
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <!-- Structures  -->
                                <?php if (set_value('structureLabelCount')): $structureLabelCount = set_value('structureLabelCount');
                                elseif (isset($structureLabelCountDetail) && $structureLabelCountDetail): $structureLabelCount = $structureLabelCountDetail;
                                elseif (session('FRONT_USER_OWN_LABEL') == 23 && session('FRONT_USER_USER_FOR') != 1 && session('FRONT_USER_USER_FOR') != 3 && isset($userGroupData)):
                                    if ($userGroupData['parentsDetails']):
                                        $structureLabelCount = count($userGroupData['parentsDetails']);
                                    else:
                                        $structureLabelCount = 0;
                                    endif;
                                else:
                                    if ($currUserType == 1):
                                        $structureLabelCount = 2;
                                    else:
                                        $structureLabelCount = 0;
                                    endif;
                                endif; ?>


                                <input type="hidden" name="structureLabelCount" id="structureLabelCount"
                                    value="<?php echo $structureLabelCount; ?>">
                                <?php if ($structureLabelCount > 1):
                                    for ($parentIndex = 2; $parentIndex <= $structureLabelCount; $parentIndex++):
                                        if ($parentIndex == 2):
                                            $currParntData = isset($companyArray[0]) ? $companyArray[0] : '0_____0';
                                        else:
                                            $parentIndexCurrent = ($parentIndex - 1);
                                            if (set_value('structure_' . $parentIndexCurrent)):
                                                $currParntData = set_value('structure_' . $parentIndexCurrent);
                                            elseif (isset(${'structure_' . $parentIndexCurrent}) && ${'structure_' . $parentIndexCurrent}): $currParntData = ${'structure_' . $parentIndexCurrent};
                                            elseif (isset($userGroupData)):
                                                if ($userGroupData['parentsDetails']):
                                                    $currParntData = isset($userGroupData['parentsDetails'][$parentIndexCurrent]) ? $userGroupData['parentsDetails'][$parentIndexCurrent]['parentId'] . '_____' . $userGroupData['parentsDetails'][$parentIndexCurrent]['parentLabel'] : '0_____0';
                                                else:
                                                    $currParntData = '0_____0';
                                                endif;
                                            else:
                                                $currParntData = '0_____0';
                                            endif;
                                        endif;
                                        if (set_value('structure_' . $parentIndex)):
                                            $currLabelData = set_value('structure_' . $parentIndex);
                                        elseif (isset(${'structure_' . $parentIndex}) && ${'structure_' . $parentIndex}):
                                            $currLabelData = ${'structure_' . $parentIndex};
                                        elseif (isset($userGroupData)):
                                            if ($userGroupData['parentsDetails']):
                                                $currLabelData = isset($userGroupData['parentsDetails'][$parentIndex]) ? $userGroupData['parentsDetails'][$parentIndex]['parentId'] . '_____' . $userGroupData['parentsDetails'][$parentIndex]['parentLabel'] : '0_____0';
                                            else:
                                                $currLabelData = '0_____0';
                                            endif;
                                        else:
                                            $currLabelData = '0_____0';
                                        endif;
                                        $userParentData = explode('_____', $currParntData);
                                        ?>

                                        <?php if ($LoginModel->getStructureAddedList($currParntData, $currLabelData)): ?>
                                            <div class="structureTagId col-lg-3 col-md-4 col-12">
                                                <div class="form-group">
                                                    <label for="middle-name">Structure
                                                        <?php echo numberToString(($parentIndex - 1), 'long'); ?> <span
                                                            class="required">*</span></label>
                                                    <select name="structure_<?php echo $parentIndex; ?>"
                                                        id="structure_<?php echo $parentIndex; ?>"
                                                        class="form-control rounded required structureLabelTrigger">
                                                        <?php if (($parentIndex - 1) == 1): ?>
                                                            <option value="Default_____<?php echo $parentIndex; ?>" selected="selected">
                                                                Select Structure</option>
                                                        <?php else: ?>
                                                            <option value="Default_____<?php echo $parentIndex; ?>" selected="selected">
                                                                Select Structure</option>
                                                        <?php endif; ?>
                                                        <?php echo $LoginModel->getStructureAddedList($currParntData, $currLabelData); ?>
                                                    </select>
                                                    <?php if ($validation->hasError('structure_' . $parentIndex)): ?>
                                                        <span for="structure_<?php echo $parentIndex; ?>" generated="true"
                                                            class="error"><?php echo $validation->getError('structure_' . $parentIndex); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php elseif ($userParentData[1] <= 21 && $LoginModel->getFranchiseForGroupUser($currParntData)):
                                            $currFranchiseData = array();

                                            if (set_value('franchise')):
                                                array_push($currFranchiseData, set_value('franchise'));
                                            elseif (isset($franchise) && $franchise):
                                                array_push($currFranchiseData, $franchise);
                                            else:
                                                $currFranchiseData = array();
                                            endif; ?>
                                            <div class="col-lg-3 col-md-4 col-12" id="franchiseTagId">
                                                <div class="form-group">
                                                    <label for="franchise">Project Name <span class="required">*</span></label>
                                                    <select name="franchise" id="franchise"
                                                        class="form-control rounded required structureLabelTrigger">
                                                        <option value="Default_____22" selected="selected">Select Project</option>
                                                        <?php echo $LoginModel->getFranchiseForGroupUser($currParntData, $currFranchiseData); ?>
                                                    </select>
                                                    <?php if ($validation->hasError('franchise')): ?>
                                                        <span for="franchise<?php echo $parentIndex; ?>" generated="true"
                                                            class="error"><?php echo $validation->getError('franchise'); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endfor;
                                endif; ?>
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

                            <div class="form-row align-items-center mb-3 circleform border-top pt-3">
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
                                            <img width="40px"
                                                src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/excel.png"
                                                alt="Export Excel">
                                        </a>
                                        <a href="<?= isset($downloadPdfURL) ? $downloadPdfURL : '' ?>" class="btn">
                                            <img width="40px"
                                                src="<?php echo str_replace("/index.php", "", base_url()) ?>/assets/pdf.png"
                                                alt="Export Pdf">
                                        </a>
                                    </div>

                                <?php endif; ?>
                            </div>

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
                                                </tr>
                                                <?php $i++;
                                            endforeach;
                                        else: ?>
                                            <tr role="row" class="even">
                                                <td colspan="<?= !empty($templateFields) ? count($templateFields) : 10 ?>" align="center">Data not found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>


                                <div class="form-row w-100 p-4 border-top">
                                    <div class="col-sm-5">
                                        <div class="dataTables_info" id="datatable-responsive_info" role="status"
                                            aria-live="polite">
                                            <?php echo $noOfContent; ?>
                                        </div>
                                    </div>
                                    <div class="col-sm-7">
                                        <div class="dataTables_paginate paging_simple_numbers"
                                            id="datatable-responsive_paginate">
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
        getStructureBYParentId(parentData);
    });

    $(document).on('change', '#currentPageForm .structureLabelTrigger', function () {
        var parentData = $(this).val();
        var parentDataLabel = parentData.split('_____');
        var currLabelId = $(this).attr('id');

        var currStructLabel = currLabelId.split('_');
        var currAddedLabel = $("#currentPageForm #structureLabelCount").val();
        console.log("currStructLabel struct", currStructLabel);
        console.log("currAddedLabel struct", currAddedLabel);

        if (parentDataLabel[1] != 22) {
            for (var i = (parseInt(currStructLabel[1]) + 1); i <= parseInt(currAddedLabel); i++) {
                $("#currentPageForm #structureLabelainDiv #structure_" + i).closest('div.structureTagId').remove();

            }

            $("#currentPageForm #structureLabelainDiv #franchiseTagId").remove();

            getStructureBYParentId(parentData);
        }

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
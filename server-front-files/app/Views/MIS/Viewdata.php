<div class="form-row align-items-center mb-3 circleform pt-3" id="structureLabelainDiv">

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
                    $i = 1;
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
                        <td colspan="<?= count($templateFields) ?>" align="center">Data not found.</td>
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
</div>

</div>
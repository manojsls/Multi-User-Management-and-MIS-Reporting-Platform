<div class="table-responsive">
    <table class="table table-striped table-bordered dt-responsive nowrap dataTable no-footer dtr-inline" role="grid"
        aria-describedby="datatable-responsive_info" style="width: 100%;" width="100%" cellspacing="0">
        <thead>
            <tr role="row">
                <th class="table-dark">SNo</th>
                <?php
                if (isset($templateFields)) {
                    foreach ($templateFields as $field) {
                        ?>
                        <th class="table-dark"><?= $field['field_display_name'] ?></th>
                        <?php
                    }
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php if ($allData):
                $i = 1;
                foreach ($allData as $allDataInfo):
                    ?>
                    <tr role="row" class="odd">
                        <td><?php echo $i; ?></td>

                        <?php if (isset($templateFields)) {
                            foreach ($templateFields as $field) {
                                if ($field['field_name'] == "vehicle_number"):
                                    $vehicle_number = $allDataInfo[$field['field_name']] == "0000" ? "NA" : $allDataInfo[$field['field_name']];
                                    ?>
                                    <td><?= $vehicle_number; ?></td>
                                <?php else: ?>
                                    <td><?= $allDataInfo[$field['field_name']]; ?></td>
                                    <?php
                                endif;
                            }
                        }
                        ?>

                    </tr>
                    <?php $i++;
                endforeach;
            else: ?>
                <tr role="row" class="even">
                    <td colspan="11" align="center">Data not found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="form-row">
    <div class="col-md-12 pl-0 mt-3">
        <h3 class="heading_title mb-0">Total Dispense Quantity:
            <?= isset($totalDispenseQuantity) ? $totalDispenseQuantity : 0 ?>
        </h3>
        <h3 class="heading_title mb-0">Total Amount:
            <?= isset($totalAmount) ? $totalAmount : 0 ?>
        </h3>
    </div>
</div>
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
                                    <h5 class="heading_title mb-0"><?php echo $editId ? 'Edit' : 'Add'; ?> <?php echo dispenser_Name; ?></h5>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 text-right">
                                <div class="dispbtn ">
                                    <a href="<?php echo session('JPSdispenserListing'); ?>"
                                        class="singbtn mb-0 btn">Back</a>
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
                            <label for="machineId">Machine Id <span class="required">*</span></label>
                            <input type="text" name="machineId" id="machineId" value="<?php if (set_value('machineId')): echo set_value('machineId');
                                                                                        elseif (isset($editData['machineId'])):
                                                                                            echo $editData['machineId'];
                                                                                        endif; ?>"
                                class="form-control rounded required <?php if ($validation->hasError('machineId')): ?> field_error <?php endif; ?>"
                                placeholder="Machine Id">
                            <?php if ($validation->hasError('machineId')): ?>
                                <span for="machineId" generated="true"
                                    class="error"><?php echo $validation->getError('machineId'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                            <label for="bowserNo"><?php echo dispenser_Name; ?> No. <span class="required">*</span></label>
                            <input type="text" name="bowserNo" id="bowserNo" value="<?php if (set_value('bowserNo')): echo set_value('bowserNo');
                                                                                    elseif (isset($editData['bowserNo'])):
                                                                                        echo $editData['bowserNo'];
                                                                                    endif; ?>"
                                class="form-control rounded required <?php if ($validation->hasError('bowserNo')): ?> field_error <?php endif; ?>"
                                placeholder="<?php echo dispenser_Name; ?> No.">
                            <?php if ($validation->hasError('bowserNo')): ?>
                                <span for="bowserNo" generated="true"
                                    class="error"><?php echo $validation->getError('bowserNo'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                            <label for="dispenserName"><?php echo dispenser_Name; ?> Name <span class="required">*</span></label>
                            <input type="text" name="dispenserName" id="dispenserName" value="<?php if (set_value('dispenserName')): echo set_value('dispenserName');
                                                                                                elseif (isset($editData['dispenserName'])):
                                                                                                    echo $editData['dispenserName'];
                                                                                                endif; ?>"
                                class="form-control rounded required <?php if ($validation->hasError('dispenserName')): ?> field_error <?php endif; ?>"
                                placeholder="<?php echo dispenser_Name; ?> Name">
                            <?php if ($validation->hasError('dispenserName')): ?>
                                <span for="dispenserName" generated="true"
                                    class="error"><?php echo $validation->getError('dispenserName'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                            <label for="make">Make<span class="required">*</span></label>
                            <?php if (set_value('make')): $make = set_value('make');
                            elseif (isset($editData['make'])):
                                $make = $editData['make'];
                            else:
                                $make = '';
                            endif; ?>
                            <select name="make" id="make" class="form-control rounded required">
                                <option value="">Select Make</option>
                                <?php
                                if (!empty($makeData)) {
                                    foreach ($makeData as $makeInfo) {
                                ?>
                                        <option value="<?= $makeInfo['_id'] ?>" <?= ($makeInfo['_id'] == $make ? 'selected' : '') ?>><?= $makeInfo['name'] ?></option>
                                <?php
                                    }
                                }
                                ?>
                            </select>

                            <?php if ($validation->hasError('make')): ?>
                                <span for="make" generated="true"
                                    class="error"><?php echo $validation->getError('make'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                            <label for="pumpNo">Pump No. <span class="required">*</span></label>
                            <input type="number" name="pumpNo" id="pumpNo" value="<?php if (set_value('pumpNo')): echo set_value('pumpNo');
                                                                                    elseif (isset($editData['pumpNo'])):
                                                                                        echo $editData['pumpNo'];
                                                                                    else:
                                                                                        echo 01;
                                                                                    endif; ?>"
                                class="form-control rounded required <?php if ($validation->hasError('pumpNo')): ?> field_error <?php endif; ?>"
                                placeholder="01" required readonly>
                            <?php if ($validation->hasError('pumpNo')): ?>
                                <span for="pumpNo" generated="true"
                                    class="error"><?php echo $validation->getError('pumpNo'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                            <label for="nozzleNo">Nozzle No. <span class="required">*</span></label>
                            <input type="number" name="nozzleNo" id="nozzleNo" value="<?php if (set_value('nozzleNo')): echo set_value('nozzleNo');
                                                                                        elseif (isset($editData['nozzleNo'])):
                                                                                            echo $editData['nozzleNo'];
                                                                                        else:
                                                                                            echo 01;
                                                                                        endif; ?>"
                                class="form-control rounded required <?php if ($validation->hasError('nozzleNo')): ?> field_error <?php endif; ?>"
                                placeholder="01" required readonly>
                            <?php if ($validation->hasError('nozzleNo')): ?>
                                <span for="nozzleNo" generated="true"
                                    class="error"><?php echo $validation->getError('nozzleNo'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                            <label for="volumeThreshold">Volume Threshold. <span class="required">*</span></label>
                            <input type="number" name="volumeThreshold" id="volumeThreshold" value="<?php if (set_value('volumeThreshold')): echo set_value('volumeThreshold');
                                                                                                    elseif (isset($editData['volumeThreshold'])):
                                                                                                        echo $editData['volumeThreshold'];
                                                                                                    else:
                                                                                                        echo 01;
                                                                                                    endif; ?>"
                                class="form-control rounded required <?php if ($validation->hasError('volumeThreshold')): ?> field_error <?php endif; ?>"
                                placeholder="Volume Threshold" required>
                            <?php if ($validation->hasError('volumeThreshold')): ?>
                                <span for="volumeThreshold" generated="true"
                                    class="error"><?php echo $validation->getError('volumeThreshold'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div> -->

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                        <input type="hidden" name="dsmId" id="dsmId" value="<?php echo $editData['dsmId']['_id'] ? $editData['dsmId']['_id'] : "NA" ; ?>" >
                        <label for="name">DSM Name <span class="required">*</span></label>
                        <input type="text" name="name" id="name" value="<?php if (set_value('name')): echo set_value('name');
                                                                        elseif (isset($editData['dsmId']['name'])):
                                                                            echo $editData['dsmId']['name'];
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
                        <label for="email">DSM Email <span class="required">*</span></label>
                        <input type="text" name="email" id="email" value="<?php if (set_value('email')): echo set_value('email');
                                                                            elseif (isset($editData['dsmId']['email'])):
                                                                            echo $editData['dsmId']['email'];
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
                            <input autocomplete='off' type="password" name="newPassword" id="newPassword" value="<?php if (set_value('newPassword')):
                                                                                                                    echo set_value('newPassword');
                                                                                                                endif; ?>"
                            class="form-control rounded <?php if ($validation->hasError('newPassword')): ?> field_error <?php endif; ?>"
                            placeholder="New Password">
                            <?php if ($validation->hasError('newPassword')): ?>
                            <span for="newPassword" generated="true"
                                class="error"><?php echo $validation->getError('newPassword'); ?></span>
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
                        <label for="phone">DSM Mobile <span class="required">*</span></label>
                        <input type="text" name="phone" id="phone" value="<?php if (set_value('phone')): echo set_value('phone');
                                                                            elseif (isset($editData['dsmId']['phone'])):
                                                                            echo $editData['dsmId']['phone'];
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
                        <input type="hidden"  name="volumeThreshold" id="volumeThreshold" value="500">
                        <div class="form-group mt-2">
                            <button class="singbtn btn mt-4 p-2 w-100" name="saveChanges" id="saveChanges" value="Submit">Submit</button>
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
    $(document).ready(function() {
        <?php if ($error): ?>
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
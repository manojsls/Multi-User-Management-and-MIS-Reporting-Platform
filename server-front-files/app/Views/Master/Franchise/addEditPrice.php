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
<div class="right_col" role="main">
    <div class="">
        <div class="row">
            <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                    <div class="x_title">
                        <h2><?php echo $priceId ? 'Edit' : 'Add'; ?> Price</h2>
                        <a href="<?php echo session('backendDispenserPriceSDPData'); ?>" class="btn btn-sm btn-primary pull-right">Back</a>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <br />
                        <form action="<?php echo $forAction; ?>" method="post" name="currentPageForm" id="currentPageForm" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                            <input type="hidden" name="priceId" id="priceId" value="<?php echo $priceId; ?>">
                            <div class="item form-group">
                                <label for="price" class="col-form-label col-md-3 col-sm-3 label-align">Price <span class="required">*</span></label>
                                <div class="col-md-6 col-sm-6 ">
                                    <input type="text" name="price" id="price" value="<?php if (set_value('price')) : echo set_value('price');
                                                                                                elseif (isset($editData['price'])) : echo $editData['price'];
                                                                                                endif; ?>" class="form-control required <?php if ($validation->hasError('price')) : ?> field_error <?php endif; ?>" placeholder="Enter Price">
                                    <?php if ($validation->hasError('price')) : ?>
                                        <span for="price" generated="true" class="error"><?php echo $validation->getError('price'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class='col-sm-12'>
                                <div class="ln_solid"></div>
                                <div class="item form-group">
                                    <div class="col-md-6 col-sm-6 offset-md-3">
                                        <input type="submit" name="saveChanges" class="btn btn-success" value="Submit">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        <?php if (!empty($error)) : ?>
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
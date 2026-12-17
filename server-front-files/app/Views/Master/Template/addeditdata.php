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
                                    <h5 class="heading_title mb-0"><?php echo $templateId ? 'Edit' : 'Add'; ?> Template
                                    </h5>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 text-right">
                                <div class="dispbtn ">
                                    <a href="<?= base_url('Master/Template/managedata') ?>"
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

                    <input type="hidden" name="dataId" id="dataId" value="<?php echo $templateId; ?>">

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                            <label for="name">Template Name <span class="required">*</span></label>
                            <input type="text" name="name" id="name" value="<?php if (set_value('template_name')): echo set_value('template_name');
                            elseif (isset($templateData['template_name'])):
                                echo $templateData['template_name'];
                            endif; ?>"
                                class="form-control rounded required <?php if ($validation->hasError('name')): ?> field_error <?php endif; ?>"
                                placeholder="Enter Template Name">
                            <?php if ($validation->hasError('name')): ?>
                                <span for="name" generated="true"
                                    class="error"><?php echo $validation->getError('name'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="form-group">
                            <label for="template_for">Template For <span class="required">*</span></label>
                            <select name="template_for" id="template_for"
                                class="form-control rounded form-control-select">
                                <option value="">Select</option>
                                <option value="3" <?= (isset($templateData['template_for']) && $templateData['template_for'] == 3) ? 'selected' : '' ?>>Dispenser Wise Detailed
                                </option>
                                <option value="4" <?= (isset($templateData['template_for']) && $templateData['template_for'] == 4) ? 'selected' : '' ?>>Dispenser Wise Summary
                                </option>
                            </select>

                            <?php if ($validation->hasError('template_for')): ?>
                                <span for="template_for" generated="true"
                                    class="error"><?php echo $validation->getError('template_for'); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php
                    if (session('BPCL_GROUP_ID') == 2) {
                        ?>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="form-group">
                                <label for="owner_id">Owner <span class="required">*</span></label>
                                <select name="owner_id" id="owner_id" class="form-control rounded form-control-select">
                                    <option value="0">Master</option>
                                    <?php
                                    foreach ($allOwners as $owner) {
                                        ?>
                                        <option value="<?= $owner['login_id'] ?>" <?= (isset($templateData['owner_id']) && $owner['login_id'] == $templateData['owner_id']) ? 'selected' : '' ?>>
                                            <?= $owner['name'] ?>
                                        </option>
                                        <?php
                                    }
                                    ?>
                                </select>

                                <?php if ($validation->hasError('owner_id')): ?>
                                    <span for="owner_id" generated="true"
                                        class="error"><?php echo $validation->getError('owner_id'); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    } else if (session('BPCL_GROUP_ID') == 3) {
                        ?>
                            <input type="hidden" name="owner_id" id="owner_id" value="<?= session('BPCL_LOGIN_ID') ?>">
                        <?php
                    }
                    ?>

                    <div class="theme_table table-responsive bg-white border-0 mt-4">
                        <table id="misDataTable" class="table table-bordered" style="width:100%">
                            <thead>
                                <tr role="row">
                                    <th>FIELD</th>
                                    <th>ADD FIELD</th>
                                </tr>
                            </thead>
                            <tbody id="addField">
                                <?php
                                $counter = 1;
                                $fieldsList = getFields();

                                if (isset($fields)) {
                                    foreach ($fields as $field) {
                                        ?>
                                        <tr id="row<?= $counter ?>">
                                            <td>
                                                <input type="hidden" name="id[]" value="<?= $field['field_id'] ?>">

                                                <select name="fields[]" id="fields<?= $counter ?>"
                                                    class="form-control <?= $counter == 1 ? 'required' : '' ?>">
                                                    <option value="">Select Field</option>
                                                    <?php
                                                    if (!empty($fieldsList)) {
                                                        foreach ($fieldsList as $fieldKey => $fieldValue) {
                                                            ?>
                                                            <option value="<?= $fieldKey ?>" <?= ($fieldKey == $field['field_name']) ? 'selected' : '' ?>><?= $fieldValue ?></option>
                                                            <?php
                                                        }
                                                    }
                                                    ?>

                                                </select>
                                            </td>
                                            <td>
                                                <button type="button" id="<?= $counter ?>"
                                                    class="btn btn-danger remove_pump">-</button>
                                            </td>
                                        </tr>
                                        <?php
                                        $counter++;
                                    }
                                }
                                ?>

                                <tr id="row<?= $counter ?>">
                                    <td>
                                        <input type="hidden" name="id[]" value="">
                                        <select name="fields[]" id="fields<?= $counter ?>"
                                            class="form-control <?= $counter == 1 ? 'required' : '' ?>">
                                            <option value="">Select Field</option>
                                            <?php
                                            if (!empty($fieldsList)) {
                                                foreach ($fieldsList as $fieldKey => $fieldValue) {
                                                    ?>
                                                    <option value="<?= $fieldKey ?>"><?= $fieldValue ?></option>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td>
                                        <button type="button" id="<?= $counter ?>"
                                            class="btn btn-danger remove_pump">-</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                    <div class="col-lg-8 col-md-8 col-12">
                        <div class="form-group mt-2">
                            <button class="singbtn btn" name="saveChanges" value="Submit">Submit</button>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="form-group mt-2">
                            <button type="button" id="addNewPump" class="btn btn-primary">+ Add Field</button>
                        </div>
                    </div>

            </div>


            </form>


        </div>
        <!-- /.row -->
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script type="text/javascript">
    $(document).ready(function () {
        let fieldItems = <?php echo json_encode($fieldsList); ?>;

        // console.log(fieldItems);

        var counter = "<?= count($fields) ? count($fields) : 1 ?>";

        $('#template_for').change(function () {
            let templateId = $('#templateId').val();

            if (templateId == null || templateId == '') {
                let template_for = $(this).val();
                let owner_id = $('#owner_id').val();

                console.log("Franchisee Id: ", owner_id);

                $.ajax({
                    url: "<?= base_url('Master/Template/getTemplateDataAndFields') ?>",
                    method: 'post',
                    data: {
                        'template_for': template_for,
                        'owner_id': owner_id
                    },
                    dataType: 'json',
                    success: function (response) {
                        console.log(response);

                        if (response.success) {
                            $('#addField').empty();
                            counter = 0;

                            const template = response.template;
                            let owner_id = 0;
                            if (template != null && template != undefined && template.owner_id != 0) {
                                owner_id = template.owner_id;

                                $('#templateId').val(template.template_id);
                                $('#name').val(template.template_name);
                                $('#template_for').val(template.template_for);
                            }

                            $.each(response.fields, (index, value) => {
                                // console.log("Index: ", index, " Value: ", value.field_name);
                                counter++;

                                if (owner_id != 0) {
                                    $('#addField').append('<tr id="row' + counter + '"><td> <input type="hidden" name="id[]" id="id' + counter + '" value="' + value.field_id + '"><select name="fields[]" id="fields' + counter + '" class="form-control required"><option value="">Select Field</option></select><td><button type="button" id = "' + counter + '" class="btn btn-danger remove_pump">-</button></td></tr>');

                                } else {
                                    $('#addField').append('<tr id="row' + counter + '"><td> <input type="hidden" name="id[]" id="id' + counter + '" value=""><select name="fields[]" id="fields' + counter + '" class="form-control required"><option value="">Select Field</option></select><td><button type="button" id = "' + counter + '" class="btn btn-danger remove_pump">-</button></td></tr>');
                                }

                                let options = "";
                                if (fieldItems != null) {
                                    Object.keys(fieldItems).map(function (key) {
                                        if (value.field_name === key) {
                                            options += "<option value='" + key + "' selected >" + fieldItems[key] + "</option>"
                                        } else {
                                            options += "<option value='" + key + "' >" + fieldItems[key] + "</option>"
                                        }
                                    });
                                }

                                if (options.length > 0) {
                                    $('#row' + counter + ' select').append(options);
                                }
                            });

                            counter++;

                            if (counter == 1) {
                                $('#addField').append('<tr id="row' + counter + '"><td> <input type="hidden" name="id[]" id="id' + counter + '" value=""><select name="fields[]" id="fields' + counter + '" class="form-control" required><option value="">Select Field</option></select><td><button type="button" id = "' + counter + '" class="btn btn-danger remove_pump">-</button></td></tr>');
                            } else {

                                $('#addField').append('<tr id="row' + counter + '"><td> <input type="hidden" name="id[]" id="id' + counter + '" value=""><select name="fields[]" id="fields' + counter + '" class="form-control"><option value="">Select Field</option></select><td><button type="button" id = "' + counter + '" class="btn btn-danger remove_pump">-</button></td></tr>');
                            }

                            let options = "";
                            if (fieldItems != null) {
                                Object.keys(fieldItems).map(function (key) {
                                    options += "<option value='" + key + "' >" + fieldItems[key] + "</option>";
                                });
                            }

                            if (options.length > 0) {
                                $('#row' + counter + ' select').append(options);
                            }
                        }
                    }
                });
            }
        });


        $(document).on('click', "#addNewPump", function () {
            counter++;
            $('#addField').append('<tr id="row' + counter + '"><td> <input type="hidden" name="id[]" id="id' + counter + '" value=""><select name="fields[]" id="fields' + counter + '" class="form-control "><option value="">Select Field</option></select><td><button type="button" id = "' + counter + '" class="btn btn-danger remove_pump">-</button></td></tr>');

            let options = "";
            if (fieldItems != null) {
                Object.keys(fieldItems).map(function (key) {
                    options += "<option value='" + key + "'>" + fieldItems[key] + "</option>"
                });
            }

            if (options.length > 0) {
                $('#row' + counter + ' select').append(options);
            }
        });

        $(document).on('click', '.remove_pump', function () {
            var rId = $(this).attr("id");
            $('#row' + rId).remove();
        });



        <?php if ($error): ?>
            alertMessageModelPopup('<?php echo $error; ?>', 'Error');
        <?php endif; ?>
    });
</script>
<?php echo $this->endSection() ?>
<!-- /page content -->


<!-- /footer content -->
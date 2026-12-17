<?php

use App\Models\LoginModel;

echo $this->extend('Layouts/Listing') ?>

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

<style type="text/css">
	#contentLeft {
		width: 100%;
		min-height: 80vh;
		font-size: 20px;
		background-color: #ffffff;
		padding: 1rem;
	}

	#contentLeft ul {
		padding-left: 0;
	}

	#contentLeft li {
		list-style: none;
		margin: 0 0 10px 0;
		padding: 2px 0 5px 10px;
		background-color: rgba(255, 0, 0, 0.2);
		border: red solid 1px;
		color: #000000;
		text-align: left;
		cursor: move;
	}
</style>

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
								<h5 class="heading_title mb-0">Reorder Template Fields</h5>
							</div>
							<div class="col-lg-2 col-md-6 col-12">
								<a href="<?= base_url('Master/Template/managedata') ?>"
									class="btn btnsumit w-100">Back</a>
							</div>
						</div>


						<div class="form-row">
							<div class="col-sm-12">
								<span id="AfterSaveSucessMessageId"
									style="color:#00FF00; display:none;margin: 0 0 20px 40px;">Your request has been
									saved successfully.</span>

								<div id="contentLeft">
									<?php if (isset($fields)) { ?>
										<ul>
											<?php foreach ($fields as $field) { ?>
												<li id="order_<?php echo $field['field_id']; ?>">
													<?= $field['field_display_name'] ?>
												</li>
											<?php } ?>
										</ul>
									<?php } else { ?>
										<div style="width:100%; text-align:center;"> No records in this section. </div>
									<?php } ?>
								</div>
							</div>
						</div>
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

<script src="<?= str_replace("/index.php", "", base_url()) ?>/assets/draganddrop/jquery-1.3.2.min.js"></script>
<script src="<?= str_replace("/index.php", "", base_url()) ?>/assets/draganddrop/jquery-ui-1.7.1.custom.min.js"
	type="text/javascript"></script>
<script type="text/javascript">
	$(document).ready(function () {
		$(function () {
			$("#contentLeft ul").sortable({
				opacity: 0.6,
				cursor: 'move',
				update: function () {
					// var orders = $(this).sortable("serialize");
					let orders = $(this).sortable('toArray');
					orders = orders.join(', ');

					console.log(orders);

					$.post("<?= base_url('Master/Template/updateFieldOrder') ?>", {
						orders: orders
					}, function (theResponse) {
						document.getElementById('AfterSaveSucessMessageId').style.display = 'block';
					});
				}
			});
		});
	});
</script>

<?php echo $this->endSection() ?>
<!-- /footer content -->
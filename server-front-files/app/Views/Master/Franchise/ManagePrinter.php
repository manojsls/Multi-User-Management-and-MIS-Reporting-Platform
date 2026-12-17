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

<div class="content-wrapper">
	<!-- Main content -->
	<section class="content pt-2 content-scroll">
		<div class="container-fluid">
			<!-- Small boxes (Stat box) -->
			<div class="form-row ">
				<div class="col-lg-12 col-12">
					<div class="mb-2">
						<div class="form-row align-items-center mb-3 circleform border-bottom">
							<div class="col-lg-10 col-md-6 col-12">
								<h5 class="heading_title mb-0"><?php echo franchise_Name; ?> :- <?= $frenchiseData['name']; ?></h5>
							</div>
							<div class="col-lg-2 col-md-6 col-12 text-right">
								<a class="btn btnsumit"
									href="<?= session('JPSbackendFranchiesListing'); ?>">Back</a>
							</div>
						</div>
						<div class="form-row" style="gap: .5rem;">
							<?= $this->include('Includes/FrenchiseTabMenu') ?>
						</div>

						<div class="maincardbox mt-3 pt-3">
							<div class="form-row align-items-center mb-3 circleform">
								<div class="col-lg-10 col-md-6 col-12">
									<h3 class=" mb-0">Manage Printer</h3>
								</div>
							</div>
	
							<form action="<?php echo $forAction; ?>" method="post" name="currentPageForm"
								id="currentPageForm" data-parsley-validate class="form-row" enctype="multipart/form-data">
								<input type="hidden" name="dataId" id="dataId" value="<?php echo $franchiseId; ?>">
	
								<?php if ($error): ?>
									<div class="col-md-12 text-danger mb-3 error">
										<?php echo $error ?>
									</div>
								<?php endif; ?>
	
								<div class="col-md-4 form-group">
									<label for="address_line1">Address Line 01</label>
									<input type="text" class="form-control rounded required" maxlength="30" name="address[]" id="address_line1" placeholder="Address Line 01" value="<?= !empty($frenchiseData['printerAddress']) ? $frenchiseData['printerAddress'][0] : '' ?>" required>
								</div>
	
								<div class="col-md-4 form-group">
									<label for="address_line2">Address Line 02</label>
									<input type="text" class="form-control rounded required" maxlength="30" name="address[]" id="address_line2" placeholder="Address Line 02" value="<?= !empty($frenchiseData['printerAddress'] && count($frenchiseData['printerAddress']) >= 2) ? $frenchiseData['printerAddress'][1] : '' ?>">
								</div>
	
								<div class="col-md-4 form-group">
									<label for="address_line3">Address Line 03</label>
									<input type="text" class="form-control rounded required" maxlength="30" name="address[]" id="address_line3" placeholder="Address Line 03" value="<?= !empty($frenchiseData['printerAddress'] && count($frenchiseData['printerAddress']) >= 3) ? $frenchiseData['printerAddress'][2] : '' ?>">
								</div>
	
								<div class="col-md-4 form-group">
									<label for="address_line4">Address Line 04</label>
									<input type="text" class="form-control rounded required" maxlength="30" name="address[]" id="address_line4" placeholder="Address Line 04" value="<?= !empty($frenchiseData['printerAddress'] && count($frenchiseData['printerAddress']) >= 4) ? $frenchiseData['printerAddress'][3] : '' ?>">
								</div>
	
								<div class="col-md-4 form-group">
									<label for="address_line5">Address Line 05</label>
									<input type="text" class="form-control rounded required" maxlength="30" name="address[]" id="address_line5" placeholder="Address Line 05" value="<?= !empty($frenchiseData['printerAddress'] && count($frenchiseData['printerAddress']) >= 5) ? $frenchiseData['printerAddress'][4] : '' ?>">
								</div>

								<div class="col-md-4"></div>
								
								<div class="col-md-4 form-group">
									<button class="singbtn btn mt-4 p-2 w-100" name="saveChanges" value="Submit">Submit</button>
								</div>
							</form>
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

<script>
	$(document).ready(function () {
		<?php if ($error): ?>
			alertMessageModelPopup('<?php echo $error; ?>', 'Error');
		<?php endif; ?>
	});
</script>

<?php echo $this->endSection() ?>
<!-- /footer content -->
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

						<div class="form-row align-items-center mb-3 circleform pt-4">
							<div class="col-lg-10 col-md-6 col-12">
								<h5 class="heading_title mb-0">Manage Products</h5>
							</div>
						</div>

						<form action="<?php echo $forAction; ?>" method="post" name="currentPageForm"
							id="currentPageForm" data-parsley-validate class="form-row" enctype="multipart/form-data">
							<input type="hidden" name="dataId" id="dataId" value="<?php echo $franchiseId; ?>">

							<?php if ($error): ?>
								<div class="col-md-12 text-danger mb-3 error">
									<?php echo $error; ?>
								</div>
							<?php endif; ?>

							<?php if ($frenchiseProductData):
								$TotalField = count($frenchiseProductData); else:
								$TotalField = 1; endif; ?>
							<input type="hidden" name="TotalField" id="TotalField" value="<?php echo $TotalField; ?>" />
							<input type="hidden" name="TotalFieldCount" id="TotalFieldCount" value="<?php echo $TotalField; ?>" />
							<div class="col-md-12 col-sm-12 col-xs-12 padding-none d-none d-sm-block">
								<span>
									<div class="item form-group">
										<label for="middle-name" class="col-form-label col-md-3 col-sm-3">Product<span
												class="required">*</span></label>
										<label for="middle-name" class="col-form-label col-md-2 col-sm-2">Price<span
												class="required">*</span></label>
										<label for="middle-name" class="col-form-label col-md-2 col-sm-2">Currency<span
												class="required">*</span></label>
										<label for="middle-name" class="col-form-label col-md-2 col-sm-2">Last
											Update</label>
									</div>
								</span>
							</div>
							<div class="col-md-12 col-sm-12 col-xs-12 padding-none" id="Fieldlocation">
								<?php if (!empty($frenchiseProductData)) {
									$i = 1;
									foreach ($frenchiseProductData as $frenchiseProductInfo) { ?>
										<span>
											<div class="item form-row form-group">
												<div class="col-md-3 col-sm-3">
													<div class="form-group">
														<label for="productId_<?php echo $i; ?>" class="d-block d-sm-none">Product</label>
														<input type="hidden" name="product_table_id_<?php echo $i; ?>"
															id="product_table_id_<?php echo $i; ?>"
															value="<?php echo $frenchiseProductInfo['_id']; ?>" class="form-control">
														<select name="productId_<?php echo $i; ?>" id="productId_<?php echo $i; ?>"
															class="form-control cat required">
															<?php if (!empty($productData)) {
																foreach ($productData as $productInfo) { ?>
																	<option value="<?php echo $productInfo['_id']; ?>" <?php if ($frenchiseProductInfo['product']['_id'] == $productInfo['_id']):
																															echo 'selected=""';
																														endif; ?>><?php echo $productInfo['name']; ?>
																	</option>
																<?php }
															} ?>
														</select>
													</div>
												</div>
												<div class="col-md-2 col-sm-2">
													<div class="form-group">
														<label for="productId_<?php echo $i; ?>" class="d-block d-sm-none">Price</label>
														<input type="text" name="price_<?php echo $i; ?>"
															id="price_<?php echo $i; ?>"
															value="<?php echo $frenchiseProductInfo['price']; ?>"
															class="form-control required" placeholder="Price">
													</div>
												</div>
												<div class="col-md-2 col-sm-2">
													<div class="form-group">
														<label for="currency_<?php echo $i; ?>" class="d-block d-sm-none">Currency</label>
														<input type="text" name="currency_<?php echo $i; ?>"
															id="currency_<?php echo $i; ?>"
															value="<?php echo $frenchiseProductInfo['currency']; ?>"
															class="form-control required" placeholder="Currency">
													</div>
												</div>
												<div class="col-md-2 col-sm-2">
													<?php echo date("Y-m-d H:i:s", strtotime($frenchiseProductInfo['updatedAt'])); ?>
												</div>
												<!-- <div class="col-md-3 col-sm-3">
													<?php if ($i < $TotalField) { ?>
														<a href="javascript:void(0);" class="btn btn-danger removeMoreField"
															id="RemoveField_<?php echo $i; ?>"
															style="display:inline-block;">Remove</a>
														<a href="javascript:void(0);" class="btn btn-success addMoreField"
															id="AddField_<?php echo $i; ?>" style="display:none;">Add</a>
													<?php } else { ?>
														<a href="javascript:void(0);" class="btn btn-danger removeMoreField"
															id="RemoveField_<?php echo $i; ?>" style="display:none;">Remove</a>
														<a href="javascript:void(0);" class="btn btn-success addMoreField"
															id="AddField_<?php echo $i; ?>">Add</a>
													<?php } ?>
												</div> -->
											</div>
										</span>
										<?php $i++;
									}
								} else {
									$i = 1; ?>
									<span>
										<div class="item form-row form-group">
											<div class="col-md-3 col-sm-3">
												<div class="form-group">
													<label for="productId_<?php echo $i; ?>" class="d-block d-sm-none">Product</label>
													<input type="hidden" name="product_table_id_<?php echo $i; ?>"
														id="product_table_id_<?php echo $i; ?>" value="" class="form-control">
													<select name="productId_<?php echo $i; ?>" id="productId_<?php echo $i; ?>"
														class="form-control cat required">
														<?php if (!empty($productData)) {
															foreach ($productData as $productInfo) { ?>
																<option value="<?php echo $productInfo['_id']; ?>">
																	<?php echo $productInfo['name']; ?></option>
															<?php }
														} ?>
													</select>
												</div>
											</div>
											<div class="col-md-2 col-sm-2">
												<div class="form-group">
													<label for="price_<?php echo $i; ?>" class="d-block d-sm-none">Price</label>
													<input type="text" name="price_<?php echo $i; ?>"
														id="price_<?php echo $i; ?>" value="" class="form-control required"
														placeholder="Price">
												</div>
											</div>
											<div class="col-md-2 col-sm-2">
												<div class="form-group">
													<label for="currency_<?php echo $i; ?>" class="d-block d-sm-none">Currency</label>
													<input type="text" name="currency_<?php echo $i; ?>"
														id="currency_<?php echo $i; ?>" value="INR"
														class="form-control required" placeholder="Currency">
												</div>
											</div>
											<div class="col-md-2 col-sm-2">
												&nbsp;
											</div>
											<!-- <div class="col-md-3 col-sm-3">
												<a href="javascript:void(0);" class="btn btn-danger removeMoreField"
													id="RemoveField_<?php echo $i; ?>" style="display:none;">Remove</a>
												<a href="javascript:void(0);" class="btn btn-success addMoreField"
													id="AddField_<?php echo $i; ?>">Add</a>
											</div> -->
										</div>
									</span>
								<?php } ?>
							</div>
							<div class='clearfix'></div>
							<div class="ln_solid"></div>
							<div class="item form-group">
								<div class="col-md-6 col-sm-6 offset-md-1">
									<!-- <input type="submit" name="saveChanges" class="btn btn-success" value="Submit"> -->
									<input type="submit" name="saveChanges" id="saveChanges" class="btn btn-success"
										value="Submit">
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

<script type="text/javascript">
	$(function () {
		var scntDiv = $('#currentPageForm #Fieldlocation');
		var pi = $('#currentPageForm #Fieldlocation > span').length;

		$(document).on('click', '#currentPageForm .addMoreField', function () {

			var i = parseInt($('#currentPageForm #TotalFieldCount').val());
			i++;
			pi++;
			$('<span><div class="item form-row form-group"><div class="col-md-3 col-sm-3"> <div class="form-group"> <label for="productId_' + i + '" class="d-block d-sm-none">Product</label> <input type="hidden" name="product_table_id_' + i + '" id="product_table_id_' + i + '" value="" class="form-control"><select name="productId_' + i + '" id="productId_' + i + '" class="form-control cat required"><?php if (!empty($productData)) {
				foreach ($productData as $productInfo) { ?><option value="<?php echo $productInfo['_id']; ?>"><?php echo $productInfo['name']; ?></option><?php }
			} ?></select></div></div><div class="col-md-2 col-sm-2"><div class="form-group"><label for="price_' + i + '" class="d-block d-sm-none">Price</label><input type="text" name="price_' + i + '" id="price_' + i + '" value="" class="form-control required" placeholder="Price"></div></div><div class="col-md-2 col-sm-2"><div class="form-group"><label for="currency_' + i + '" class="d-block d-sm-none">Currency</label><input type="text" name="currency_' + i + '" id="currency_' + i + '" value="INR" class="form-control required" placeholder="Currency"></div></div><div class="col-md-2 col-sm-2">&nbsp;</div><div class="col-md-3 col-sm-3"><a href="javascript:void(0);" class="btn btn-danger removeMoreField" id="RemoveField_' + i + '" style="display:none;">Remove</a><a href="javascript:void(0);" class="btn btn-success addMoreField" id="AddField_' + i + '">Add</a> </div></div></span>').appendTo(scntDiv);
			$('#currentPageForm #TotalField').val(pi);
			$('#currentPageForm #TotalFieldCount').val(i);

			$(this).closest('#Fieldlocation').find('a.removeMoreField').show();
			$(this).closest('#Fieldlocation').find('a.addMoreField').hide();
			$('#currentPageForm #RemoveField_' + i).hide();
			$('#currentPageForm #AddField_' + i).show();

			return false;
		});

		$(document).on('click', '#currentPageForm .removeMoreField', function () {
			if (pi > 1) {
				$(this).parents('span').remove();
				pi--;
				$('#currentPageForm #TotalField').val(pi);
			}
			return false;
		});
	});
</script>
<script>
	$(document).ready(function () {
		<?php if ($error): ?>
			alertMessageModelPopup('<?php echo $error; ?>', 'Error');
		<?php endif; ?>
	});
</script>
<script>
	$.fn.datepicker.defaults.format = "yyyy-mm-dd";
	$('.date-picker').datepicker({
		format: "yyyy-mm-dd",
	});
</script>

<?php echo $this->endSection() ?>
<!-- /footer content -->
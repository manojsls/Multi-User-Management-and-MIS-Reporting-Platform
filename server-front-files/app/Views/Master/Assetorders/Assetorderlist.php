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
<?php $validation = \Config\Services::validation(); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
	<!-- Main content -->
	<section class="content pt-2 content-scroll">
		<div class="container-fluid">
			<!-- Small boxes (Stat box) -->
			<div class="form-row ">
				<div class="col-lg-12 col-12">
					<div class="mb-2">
						<div class="form-row align-items-center mb-3 circleform">
							<div class="col-lg-10 col-md-6 col-12">
								<h5 class="heading_title mb-0">Asset Orders List</h5>
							</div>
							<?php if ($add_data == 'Y'): ?>
								<div class="col-lg-2 col-md-6 col-12">
									<a class="btn btnsumit w-100"
										href="<?php echo getCurrentControllerPath('addeditorder'); ?>">Add Order</a>
									<!-- <a class="btn btnsumit w-100"
										href="<?php echo getCurrentControllerPath('addeditdata'); ?>">Add Order</a> -->
								</div>
							<?php endif; ?>
						</div>

						<form action="<?php echo $forAction; ?>" method="get" id="currentPageForm" data-parsley-validate class="form-group">
							<div class="form-row align-items-center mb-3 circleform border-top pt-3">
								<div class="col-lg-2 col-md-3 col-12">
									<div class="dataTables_length" id="datatable-responsive_length">
										<label class="d-flex align-items-center justify-content-around">
											Show
											<select name="length" id="length" aria-controls="datatable-responsive"
												class="form-control input-sm mx-2">
												<option value="5" <?php if ($length == '5')
																		echo 'selected="selected"'; ?>>5
												</option>
												<option value="10" <?php if ($length == '10')
																		echo 'selected="selected"'; ?>>
													10</option>
												<option value="25" <?php if ($length == '25')
																		echo 'selected="selected"'; ?>>
													25</option>
												<option value="50" <?php if ($length == '50')
																		echo 'selected="selected"'; ?>>
													50</option>
												<option value="100" <?php if ($length == '100')
																		echo 'selected="selected"'; ?>>100</option>
												<option value="All" <?php if ($length == 'All')
																		echo 'selected="selected"'; ?>>All</option>
											</select>
											entries
										</label>
									</div>
								</div>
								<?php if (!empty($companyData)): ?>
								<div class="col-lg-2 col-md-3 col-12">
									<div class="form-group">
										<?php if (set_value('company')): $company = set_value('company');
										elseif (isset($_GET['company'])): $company = $_GET['company'];
										else:
											$company = '';
										endif; ?>

										<select name="company" id="company" class="form-control rounded">
											<option value="">Select company</option>
											
												<?php foreach ($companyData as $companyInfo): ?>
													<option value="<?php echo $companyInfo['_id']; ?>" <?php if ($company == $companyInfo['_id']):
																											echo 'selected=""';
																										endif; ?>><?php echo $companyInfo['name']; ?></option>
											<?php endforeach; ?>
										</select>
										<?php if ($validation->hasError('company')): ?>
											<span for="company" generated="true" class="error"><?php echo $validation->getError('company'); ?></span>
										<?php endif; ?>
									</div>
								</div>
								<?php elseif(!empty($companyId)): $company = $companyId; ?>
									<input type="hidden" name="company" id="company" value="<?= $company ?>">
								<?php endif; ?>
								
								<?php if (empty($franchiseId)): ?>
								<div class="col-lg-2 col-md-3 col-12">
									<div class="form-group">
										<?php if (set_value('franchise')): $franchise = set_value('franchise');
										elseif (isset($_GET['franchise'])): $franchise = $_GET['franchise'];
										elseif(!empty($franchiseData)): $franchise = $franchiseData[0]['_id'];
										else:
											$franchise = '';
										endif; ?>
										<select name="franchise" id="franchise" class="form-control rounded">
											<option value="">Select Customer</option>
											<?php if (!empty($franchiseData)): foreach($franchiseData as $franchiseInfo): ?>
												<option value="<?= $franchiseInfo['_id'] ?>" <?= $franchise == $franchiseInfo['_id'] ? 'selected': '' ?>><?= $franchiseInfo['name'] ?></option>
											<?php endforeach; endif; ?>
										</select>
										<?php if ($validation->hasError('franchise')): ?>
											<span for="franchise" generated="true"
												class="error"><?php echo $validation->getError('franchise'); ?></span>
										<?php endif; ?>
									</div>
								</div>
								<?php else: $franchise = $franchiseId; ?>
									<input type="hidden" name="franchise" id="franchise" value="<?= $franchise ?>">
								<?php endif;?>

								<div class="col-lg-2 col-md-3 col-12">
									<div class="form-group">
										<?php if (set_value('asset')): $asset = set_value('asset');
										elseif (isset($_GET['asset'])): $asset = $_GET['asset'];
										else:
											$asset = '';
										endif; ?>
										<select name="asset" id="asset" class="form-control rounded">
											<option value="">Select Asset</option>
										</select>
										<?php if ($validation->hasError('asset')): ?>
											<span for="asset" generated="true"
												class="error"><?php echo $validation->getError('asset'); ?></span>
										<?php endif; ?>
									</div>
								</div>

								<div class="col-lg-2 col-md-3 col-12">
									<button type="submit" class="btn btnsumit w-100">Submit</button>
								</div>
							</div>

							<div class="theme_table table-responsive bg-white border-0">
								<table id="ownerDatatable" class="table table-bordered" style="width:100%">
									<thead>
										<tr role="row">
											<th>Sno.</th>
											<th>Order Id</th>
											<th>Company Name</th>
											<th>Customer Name</th>
											<th>Asset No</th>
											<th>Quantity</th>
											<th>Delivery Date</th>
											<th>Status</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php if ($allData):
											$i = $first;
											foreach ($allData as $allDataInfo):
										?>
												<tr role="row" class="odd">
													<td><?= $i; ?></td>
													<td><?= $allDataInfo['orderId'] ?? 'N/A' ?></td>
													<td><?= $allDataInfo['company']['name'] ?></td>
													<td><?= $allDataInfo['franchise']['name'] ?></td>
													<td><?= $allDataInfo['asset']['assetNo'] ?></td>
													<td><?= $allDataInfo['quantity'] ?></td>
													<td><?= date('Y-m-d', strtotime($allDataInfo['deliveryDate'])) ?></td>
													<td data-toggle="tooltip" data-placement="bottom" title="<?= !empty($allDataInfo['remarks']) ? $allDataInfo['remarks'] : '' ?>"><?= getOrderStatus($allDataInfo['status']) ?></td>

													<?php if ($view_data == 'Y' || $edit_data == 'Y' || $delete_data == 'Y'): ?>
														<td class="project-actions text-center">
															<?php if ($edit_data == 'Y'): ?>
																<?php if ($allDataInfo['status'] == '1'): ?>
																	<button type="button" class="btn btnsumit" onclick="openCancelModal('<?= $allDataInfo['_id'] ?>');">Cancel</button>
																<?php endif; ?>
															<?php endif; ?>
														</td>
													<?php endif; ?>
												</tr>
											<?php $i++;
											endforeach;
										else: ?>
											<tr role="row" class="even">
												<td colspan="6" align="center">Data not found.</td>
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
											<?php if ($allData):
												echo $paginationData;
											endif; ?>
										</div>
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


<!-- Asset Order Cancel Modal -->
<div class="modal fade" id="cancelOrderModal" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="assetDetailsModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="assetDetailsModalLabel">Reason to Cancel Order</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<!-- <form action="<?= getCurrentControllerPath('cancelOrder/') ?>" method="POST"> -->
				<div class="modal-body">
					<input type="hidden" name="orderId" id="orderId">
					<div class="form-group">
						<label for="remarks">Remarks</label>
						<textarea name="remarks" id="remarks" class="form-control" rows="5"></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button class="singbtn btn" onclick="submitCancelRequest();">Submit</button>
				</div>
			<!-- </form> -->
		</div>
	</div>
</div>
<!-- Asset Order Cancel Modal Ends Here -->

<!-- /.content-wrapper -->
<?php echo $this->endSection() ?>
<!-- /page content -->


<!-- footer content -->
<?php echo $this->section('jsSection') ?>

<script>
	$(function() {
		$(".date-field").datepicker({
			dateFormat: "yy-mm-dd"
		});
	});
</script>

<!-- Frqanchise / Asset -->
<script type="text/javascript">
	var company = "<?= !empty($company) ? $company : '' ?>";
	var franchise = "<?= !empty($franchise) ? $franchise : '' ?>";
	var assetId = "<?= (!empty($_GET['asset'])) ? $_GET['asset'] : '' ?>";

	console.log('Fetching Customer On LOad.. Company: ', company, ' Customer: ', franchise);
	if (company) {
		getFranchiseByCompany(company, franchise);
	}

	getAssetByFranchise(franchise, assetId);

	$(document).on('change', '#company', function() {
		var company = $(this).val();
		var franchise = '';
		getFranchiseByCompany(company, franchise);
	});

	$(document).on('change', '#franchise', function() {
		var franchiseId = $(this).val();
		var assetId = '';
		getAssetByFranchise(franchiseId, assetId);
	});

	function getFranchiseByCompany(companyId, franchiseId) {
		$.ajax({
			type: 'post',
			url: '<?php echo $PATH_TO_CONTROLLER; ?>getFranchiseByCompany',
			data: {
				companyId: companyId,
				franchiseId: franchiseId
			},
			success: function(response) {
				$("#currentPageForm #franchise").html(response);
			}
		});
	}

	function getAssetByFranchise(franchiseId, assetId) {
		$.ajax({
			type: 'post',
			url: '<?php echo $PATH_TO_CONTROLLER; ?>getAssetByFranchise',
			data: {
				franchiseId: franchiseId,
				assetId: assetId,
			},
			success: function(response) {
				$("#currentPageForm #asset").html(response);
			}
		});
	}
</script>

<script>
	function openCancelModal(orderId) {
		$('#orderId').val(orderId);

		$('#cancelOrderModal').modal('show');
	}

	function submitCancelRequest() {
		const assetOrderId = $('#orderId').val();
		const remarks = $('#remarks').val();

		$.ajax({
			type: 'post',
			url: '<?php echo $PATH_TO_CONTROLLER; ?>cancelOrder',
			data: {
				orderId: assetOrderId,
				remarks: remarks
			},
			success: function(response) {
				const resData = JSON.parse(response);

				$('#cancelOrderModal').modal('hide');
				if (resData['success']) {
					alertMessageModelPopup(resData['message'], 'Success');
					setTimeout(function() {
						location.reload();
					}, 1000);
				} else {
					alertMessageModelPopup(resData['message'], 'Error');
				}
			}
		});
	}
</script>

<script type="text/javascript">
	$(document).ready(function() {
		<?php if ($error): ?>
			console.log('<?= $error ?>')
			alertMessageModelPopup('<?php echo $error; ?>', 'Error');
		<?php endif; ?>
	});
</script>
<?php echo $this->endSection() ?>


<!-- footer content -->
<?php echo $this->section('footerContent') ?>
<?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
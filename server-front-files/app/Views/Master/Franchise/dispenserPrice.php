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
<div class="right_col" role="main">
	<div class="">
		<div class="col-md-12 col-sm-12 ">
			<div class="x_panel">
				<div class="x_title">
					<h2>Price List</h2>

					<a href="<?php echo session('backendCompanySDPDataDispenserList'); ?>" class="btn btn-sm btn-primary pull-right">Back</a>

					<?php if (empty($allData) || count($allData) < 1) : ?>
						<a href="<?php echo base_url('/Master/RetailOutlet/AddRetailOutlet/addEditPrice/'.$dispenserData['id']); ?>" class="btn btn-sm btn-secondary pull-right">Add Price </a>
					<?php endif; ?>

					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<div class="row">
						<div class="col-sm-12">
							<div class="card-box table-responsive" style="padding-bottom:10px;">
								<div id="datatable-responsive_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap no-footer">
									<form id="Data_Form" name="Data_Form" method="get" action="<?php echo $forAction; ?>">
										<input type="hidden" name="page" id="page" value="<?php echo $page; ?>">
										<div class="row">
											<div class="col-sm-5">
												<div class="dataTables_length" id="datatable-responsive_length">
													<label>
														Show
														<select name="length" id="length" aria-controls="datatable-responsive" class="form-control input-sm">
															<option value="10" <?php if ($length == '10') echo 'selected="selected"'; ?>>10</option>
															<option value="25" <?php if ($length == '25') echo 'selected="selected"'; ?>>25</option>
															<option value="50" <?php if ($length == '50') echo 'selected="selected"'; ?>>50</option>
															<option value="100" <?php if ($length == '100') echo 'selected="selected"'; ?>>100</option>
															<option value="All" <?php if ($length == 'All') echo 'selected="selected"'; ?>>All</option>
														</select>
														entries
													</label>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-sm-12">
												<table class="table table-striped table-bordered dt-responsive nowrap dataTable no-footer dtr-inline" role="grid" aria-describedby="datatable-responsive_info" style="width: 100%;" width="100%" cellspacing="0">
													<thead>
														<tr role="row">
															<th>Sno.</th>
															<th>Franchisee Name</th>
															<th>Dispenser Name</th>
															<th>Price</th>
															<th>Created At</th>
															<th>Action</th>
														</tr>
													</thead>
													<tbody>
														<?php
														if ($allData) :
															$i = 1;
															foreach ($allData as $allDataInfo) :
														?>
																<tr role="row" class="odd">
																	<td><?= $i ?></td>
																	<td><?= $allDataInfo['franchise_name'] ?></td>
																	<td><?= $allDataInfo['dispenser_name'] ?></td>
																	<td><?= $allDataInfo['price'] ?></td>
																	<td><?= $allDataInfo['created_at']; ?></td>
																	<td>
																		<a href="<?php echo base_url('/Master/RetailOutlet/AddRetailOutlet/addEditPrice/'.$dispenserData['id'].'/'.$allDataInfo['id']) ?>" title="Change Price" class="btn btn-primary btn-sm">
																		Change Price</a>
																	</td>
																</tr>
															<?php $i++;
															endforeach;
														else : ?>
															<tr role="row" class="even">
																<td colspan="6" align="center">Data not found.</td>
															</tr>
														<?php endif; ?>
													</tbody>
												</table>
											</div>
										</div>
										<div class="row">
											<div class="col-sm-5">
												<div class="dataTables_info" id="datatable-responsive_info" role="status" aria-live="polite">
													<?php echo $noOfContent; ?>
												</div>
											</div>
											<div class="col-sm-7">
												<div class="dataTables_paginate paging_simple_numbers" id="datatable-responsive_paginate">
													<?php if ($allData) : echo $paginationData;
													endif; ?>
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
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
		<?php if ($error) : ?>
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
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('footerContent') ?>
<?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
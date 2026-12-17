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
								<h5 class="heading_title mb-0">Template List</h5>
							</div>
							<?php if ($add_data == 'Y'): ?>
								<div class="col-lg-2 col-md-6 col-12">
									<a href="<?php echo getCurrentControllerPath('addeditdata'); ?>"
										class="btn btnsumit w-100">Add Template</a>
								</div>
							<?php endif; ?>
						</div>

						<form action="<?php echo $forAction; ?>" method="get" id="Data_Form" data-parsley-validate
							enctype="multipart/form-data" class="form-group">

							<input type="hidden" name="page" id="page" value="<?php echo $page; ?>">
							<input type="hidden" name="saveFlag" class="btn btn-success" value="saveFlag">

							<div class="form-row align-items-center mb-3 circleform border-top pt-3">
								<div class="col-lg-2 col-md-3 col-12">
									<div class="dataTables_length" id="datatable-responsive_length">
										<label class="d-flex align-items-center justify-content-around">
											Show
											<select name="length" id="length" aria-controls="datatable-responsive"
												class="form-control input-sm mx-2">
												<option value="10" <?php if ($length == '10')
													echo 'selected="selected"'; ?>>10</option>
												<option value="25" <?php if ($length == '25')
													echo 'selected="selected"'; ?>>25</option>
												<option value="50" <?php if ($length == '50')
													echo 'selected="selected"'; ?>>50</option>
												<option value="100" <?php if ($length == '100')
													echo 'selected="selected"'; ?>>100</option>
												<option value="All" <?php if ($length == 'All')
													echo 'selected="selected"'; ?>>All</option>
											</select>
											entries
										</label>
									</div>
								</div>
							</div>

							<div class="theme_table table-responsive bg-white border-0">
								<table id="misDataTable" class="table table-bordered" style="width:100%">
									<thead>
										<tr role="row">
											<th>Sno.</th>
											<th>Template Name</th>
											<th>Template For</th>
											<th>Owner Name</th>
											<th>Created At</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php
										if ($allData):
											$i = 1;
											foreach ($allData as $allDataInfo):
												?>
												<tr role="row" class="odd">
													<td><?php echo $i; ?></td>
													<td><?php echo $allDataInfo['template_name']; ?></td>
													<td><?php
													if ($allDataInfo['template_for'] == LoginModel::$CUSTOMER_WISE_DETAILED) {
														echo 'Cutomer wise Detailed';
													} else if ($allDataInfo['template_for'] == LoginModel::$CUSTOMER_WISE_SUMMARY) {
														echo 'Cutomer wise Summary';
													} else if ($allDataInfo['template_for'] == LoginModel::$DISPENSER_WISE_DETAILED) {
														echo 'Dispenser wise Detailed';
													} else if ($allDataInfo['template_for'] == LoginModel::$DISPENSER_WISE_SUMMARY) {
														echo 'Dispenser wise Summary';
													}
													?></td>
													<td><?= isset($allDataInfo['owner_name']) ? $allDataInfo['owner_name'] : "Master" ?>
													</td>
													<td><?php echo "ddsddsgsd".$allDataInfo['created_at']; ?></td>

													<td class="project-actions text-right">

														<?php if ($edit_data == 'Y'): ?>
															<a href="<?php echo getCurrentControllerPath('addeditdata/' . $allDataInfo['template_id']) ?>"
																title="Edit"><i class="fas fa-pencil-alt"></i></a>

															<a href="<?php echo getCurrentControllerPath('reorderFields/' . $allDataInfo['template_id']) ?>"
																class="mx-3" title="Reorder Fileds"><i class="fas fa-sort-amount-down-alt"></i></a>

														<?php endif; ?>
														<?php if ($delete_data == 'Y'): ?>
															<a href="<?php echo getCurrentControllerPath('deletedata/' . $allDataInfo['template_id']) ?>"
																onClick="return confirm('Want to delete!');" title="Delete"><i
																	class="fa fa-trash"></i></a>
														<?php endif; ?>
													</td>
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
<!-- /.content-wrapper -->

<?php echo $this->endSection() ?>
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('jsSection') ?>


<?php echo $this->endSection() ?>
<!-- /footer content -->
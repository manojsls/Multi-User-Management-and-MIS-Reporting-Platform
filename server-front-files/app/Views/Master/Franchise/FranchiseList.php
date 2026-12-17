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
						<div class="form-row align-items-center mb-3 circleform">
							<div class="col-lg-10 col-md-6 col-12">
								<h5 class="heading_title mb-0"><?php echo franchise_Name; ?> List</h5>
							</div>
							<?php if ($add_data == 'Y'): ?>
								<div class="col-lg-2 col-md-6 col-12">
									<a class="btn btnsumit w-100"
										href="<?php echo getCurrentControllerPath('addeditdata'); ?>">Add <?php echo franchise_Name; ?></a>
								</div>
							<?php endif; ?>
						</div>
						<form id="Data_Form" name="Data_Form" method="get" action="<?php echo $forAction; ?>">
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
							</div>

							<div class="theme_table table-responsive bg-white border-0">
								<table id="ownerstatusdatatable" class="table table-bordered" style="width:100%">
									<thead>
										<tr role="row">
											<th>SNo</th>
											<th>Company</th>
											<th>Name</th>
											<th>Contact Person</th>
											<th>E-mail</th>
											<th>Contact No.</th>
											<th>Address</th>
											<th>State</th>
											<th>District</th>
											<th>City</th>
											<th>Pincode</th>
											<th>Product & Devices</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php if ($allData):
											$i = $first;
											foreach ($allData as $allDataInfo):
												?>
												<tr role="row" class="odd">
													<td><?= $i ?></td>
													<td><?= $allDataInfo['parentsDetails'][0]['parentId']['name'] ?></td>
													<td><?= $allDataInfo['name'] ?></td>
													<td><?= $allDataInfo['contactPersonName'] ?></td>
													<td><?= $allDataInfo['email'] ?></td>
													<td><?= $allDataInfo['phone'] ?></td>
													<td><?= $allDataInfo['address']['address'] ?></td>
													<td><?= $allDataInfo['address']['state']['name'] ?></td>
													<td><?= $allDataInfo['address']['district']['name'] ?></td>
													<td><?= $allDataInfo['address']['city'] ?></td>
													<td><?= $allDataInfo['address']['pincode'] ?></td>
													<td class="project-actions text-center">
														<?php if ($add_data == 'Y'): ?>
															<a href="<?php echo getCurrentControllerPath('manageproduct/' . $allDataInfo['_id']) ?>"
																title="Manage Product & Devices"><i class="fa fa-plus"></i></a>
														<?php elseif($view_data == 'Y' && in_array(session('FRONT_USER_EMAIL'), SPECIAL_USER)): ?>
															<a href="<?php echo getCurrentControllerPath('manageasset/' . $allDataInfo['_id']) ?>"
																title="Manage Asset"><i class="fa fa-plus"></i></a>
														<?php endif; ?>
													</td>

													<?php if ($view_data == 'Y' || $edit_data == 'Y' || $delete_data == 'Y'): ?>
														<td class="project-actions text-center">
															<?php if ($edit_data == 'Y'): ?>
																<a href="<?php echo getCurrentControllerPath('addeditdata/' . $allDataInfo['_id']) ?>"
																	title="Edit"><i class="fas fa-pencil-alt"></i></a>
																<?php if ($allDataInfo['status'] == '1'): ?>
																	<a href="<?php echo getCurrentControllerPath('changestatus/' . $allDataInfo['_id']) ?>"
																		title="Make Inactive"><i class="fa fa-thumbs-up"></i></a>
																<?php elseif ($allDataInfo['status'] == '0'): ?>
																	<a href="<?php echo getCurrentControllerPath('changestatus/' . $allDataInfo['_id']) ?>"
																		title="Make Active"><i class="fa fa-thumbs-down"></i></a>
																<?php endif; ?>
															<?php endif; ?>
														</td>
													<?php endif; ?>
												</tr>
												<?php $i++;
											endforeach;
										else: ?>
											<tr role="row" class="even">
												<td colspan="13" align="center">Data not found.</td>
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

<!-- /footer content -->
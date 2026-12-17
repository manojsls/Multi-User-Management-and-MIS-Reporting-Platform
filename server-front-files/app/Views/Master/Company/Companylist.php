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
								<h5 class="heading_title mb-0">Company List</h5>
							</div>
							<?php if ($add_data == 'Y'): ?>
								<div class="col-lg-2 col-md-6 col-12">
									<a class="btn btnsumit w-100"
										href="<?php echo getCurrentControllerPath('addeditdata'); ?>">Add Company</a>
								</div>
							<?php endif; ?>
						</div>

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
							<table id="ownerDatatable" class="table table-bordered" style="width:100%">
								<thead>
									<tr role="row">
										<th>Sno.</th>
										<th>Company Name</th>
										<th>Contact Person Name</th>
										<th>Email</th>
										<th>Phone</th>
										<th>Address</th>
										<th>State</th>
										<th>District</th>
										<th>City</th>
										<th>Pincode</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php if ($allData):
										$i = $first;
										foreach ($allData as $allDataInfo):
											?>
											<tr role="row" class="odd">
												<td><?php echo $i; ?></td>
												<td><?php echo $allDataInfo['name']; ?></td>
												<td><?php echo $allDataInfo['contactPersonName']; ?></td>
												<td><?php echo $allDataInfo['email']; ?></td>
												<td><?php echo $allDataInfo['phone']; ?></td>
												<td><?php echo $allDataInfo['address']['address']; ?></td>
												<td><?php echo $allDataInfo['address']['state']['name']; ?></td>
												<td><?php echo $allDataInfo['address']['district']['name']; ?></td>
												<td><?php echo $allDataInfo['address']['city']; ?></td>
												<td><?php echo $allDataInfo['address']['pincode']; ?></td>
												<?php if ($view_data == 'Y' || $edit_data == 'Y' || $delete_data == 'Y'): ?>
													<td class="project-actions text-center">
														<?php if ($edit_data == 'Y'): ?>
															<a href="<?php echo getCurrentControllerPath('addeditdata/' . $allDataInfo['_id']) ?>"
																title="Edit"><i class="fas fa-pencil-alt"></i></a>
															<?php if ($allDataInfo['status'] == '1'): ?>
																<a href="<?php echo getCurrentControllerPath('changestatus/' . $allDataInfo['_id'] . '/0') ?>"
																	title="Make Inactive"><i class="fa fa-thumbs-up"></i></a>
															<?php elseif ($allDataInfo['status'] == '0'): ?>
																<a href="<?php echo getCurrentControllerPath('changestatus/' . $allDataInfo['_id'] . '/1') ?>"
																	title="Make Active"><i class="fa fa-thumbs-down"></i></a>
															<?php endif; ?>
														<?php endif; ?>
													</td>
												<?php endif; ?>
											</tr>
											<?php $i++; endforeach; else: ?>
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
<?php echo $this->section('footerContent') ?>
<?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
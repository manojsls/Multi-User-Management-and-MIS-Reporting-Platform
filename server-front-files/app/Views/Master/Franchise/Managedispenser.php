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
<?php $LoginModel = new \App\Models\LoginModel(); ?>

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
								<a class="btn btnsumit" href="<?= session('JPSbackendFranchiesListing'); ?>">Back</a>
							</div>
						</div>
						<div class="form-row" style="gap: .5rem;">
							<?= $this->include('Includes/FrenchiseTabMenu') ?>
						</div>

						<div class="form-row align-items-center mb-3 circleform pt-4">
							<div class="col-lg-10 col-md-6 col-12">
								<h5 class="heading_title mb-0">Manage <?php echo dispenser_Name; ?></h5>
							</div>

							<?php if ($add_data == 'Y'): ?>
								<div class="col-lg-2 col-md-6 col-12 text-right">
									<?php
									//if (count($dispenserData) == 0): ?>
										<a class="btn btnsumit"
											href="<?php echo getCurrentControllerPathWithId('addEditdispenser'); ?>">Add
											<?php echo dispenser_Name; ?></a>
									<?php
									//endif; ?>

								</div>
							<?php endif; ?>
						</div>

						<form id="Data_Form" name="Data_Form" method="get" action="<?php echo $forAction; ?>">
							<input type="hidden" name="page" id="page" value="<?php echo $page; ?>">

							<?php if ($error): ?>
								<div class="col-md-12 text-danger mb-3 error">
									<?php echo $error ?>
								</div>
							<?php endif; ?>

							<div class="form-row w-100 align-items-center mb-3 circleform border-top pt-3">
								<div class="col-lg-2 col-md-3 col-12">
									<div class="dataTables_length" id="datatable-responsive_length">
										<label class="d-flex w-100 align-items-center justify-content-around">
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
											<th>Sr. No</th>
											<th>Machine Id</th>
											<th><?php echo dispenser_Name; ?> No</th>
											<th><?php echo dispenser_Name; ?> Name</th>
											<!-- <th><?php echo dispenser_Name; ?> Make</th>
											<th>Product Name</th> -->
											<th>DSM Name</th>
											<th>DSM Email</th>
											<th>DSM Phone</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php if ($dispenserData):
											$i = 1;
											foreach ($dispenserData as $dispenserInfo):
										?>
												<tr role="row" class="odd">
													<td><?= $i ?></td>
													<td><?= $dispenserInfo['machineId'] ?></td>
													<td><?= $dispenserInfo['bowserNo'] ?></td>
													<td><?= $dispenserInfo['dispenserName'] ?></td>
													<!-- <td><?= $dispenserInfo['make']['name'] ?></td>
													<td><?= $productName ?></td> -->
													<td><?= $dispenserInfo['dsmId']['name'] ?>
													<td><?= $dispenserInfo['dsmId']['email'] ?>
													<td><?= $dispenserInfo['dsmId']['phone'] ?>

													<?php if ($view_data == 'Y' || $edit_data == 'Y' || $delete_data == 'Y'): ?>
														<td class="project-actions text-center">
															<?php if ($edit_data == 'Y'): ?>
																<a href="<?php echo getCurrentControllerPathWithId('addEditdispenser/' . $dispenserInfo['_id']) ?>"
																	title="Edit"><i class="fas fa-pencil-alt"></i></a>
																<?php if ($dispenserInfo['status'] == '1'): ?>
																	<a href="<?php echo getCurrentControllerPathWithId('changeDispenserStatus/' . $dispenserInfo['_id']) ?>"
																		title="Make Inactive"><i class="fa fa-thumbs-up"></i></a>
																<?php elseif ($dispenserInfo['status'] == '0'): ?>
																	<a href="<?php echo getCurrentControllerPathWithId('changeDispenserStatus/' . $dispenserInfo['_id']) ?>"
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
											<?php if ($dispenserData):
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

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
<?php $validation = \Config\Services::validation(); ?>




  <style type="text/css">

    #contentLeft {
      width: 100%;
      min-height: 80vh;
      font-size: 20px;
    }

    #contentLeft ul {
      padding-left: 0px;
    }
    #contentLeft li {
      list-style: none;
      margin: 0 0 10px 0;
      padding: 2px 0 5px 10px;
      background-color:rgb(246, 7, 7);
      border: #CCCCCC solid 1px;
      color: #fff;
      text-align: left;
      cursor: move;
    }
  </style>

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
								<h5 class="heading_title mb-0">Manage User Template Fields Order</h5>
							</div>
								<div class="col-lg-2 col-md-6 col-12 text-right">
									<a class="btn singbtn mb-0"
										href="<?php echo session('JPSUserTemplateListing'); ?>">Back</a>
								</div>
                
						</div>
            <div class="row">
            <div class="col-lg-2 col-md-2 col-12">

            <div class="form-row align-items-center mb-3 circleform border-top pt-3">
                  <label><strong>Manage Field Order</strong></label>
                    <span id="AfterSaveSucessMessageId" style="color:#00FF00; display:none;margin: 0 0 20px 40px;">Your request has been saved successfully.</span>
                  <div id="contentLeft">
                    <?php if (isset($templateFieldsData)) { ?>
                    <ul>
                      <?php foreach ($templateFieldsData as $templateFields) { ?>
                        <li id="order_<?php echo $templateFields['_id']; ?>">
                        <?php //echo  $LoginModel->getTemplateFieldName($templateFields['templateId']); ?>                        
                        <?php echo  $templateFields['templateId']['fieldDisplayName']; ?>  </li>
                      <?php } ?>
                    </ul>
                    <?php } else { ?>
                      <div style="width:100%; text-align:center;"> No records in this section. </div>
                    <?php } ?>
                  </div>
                </div>



            </div>
            <div class="col-lg-10 col-md-10 col-12">

            <div class="form-row align-items-center mb-3 circleform border-top pt-3">
							<div class="col-lg-2 col-md-3 col-12">
								<div class="dataTables_length" id="datatable-responsive_length">
									<label class="d-flex align-items-center justify-content-around">
										Show
										<select name="length" id="length" aria-controls="datatable-responsive"
											class="form-control input-sm mx-2">
											<option value="5">5
											</option>
											<option value="10" >
												10</option>
											<option value="25" >
												25</option>
											<option value="50" >
												50</option>
											<option value="100" >100</option>
											<option value="All" >All</option>
										</select>
										entries
									</label>
								</div>
							</div>
						</div>

						<div class="theme_table table-responsive bg-white border-0">
							<table id="ownerstatusdatatable" class="table table-bordered" style="width:100%">
								<thead>
                <?php if(isset($templateFieldsData)){ ?>
                                          <tr role="row">
                                            <?php foreach ($templateFieldsData as $templateFields) { ?>
                                              <th>
                                                <?php // echo $LoginModel->getTemplateFieldName($templateFields['templateId']); ?>
                                                <?php echo  $templateFields['templateId']['fieldDisplayName']; ?>
                                              </th>
                                            <?php } ?>
                                          </tr>
                                        <?php } ?>
								</thead>
								<tbody>
									
										<tr role="row" class="even">
											<td colspan="13" align="center">Data not found.</td>
										</tr>
								</tbody>
							</table>

							<div class="form-row w-100 p-4 border-top">
								<div class="col-sm-5">
									<div class="dataTables_info" id="datatable-responsive_info" role="status"
										aria-live="polite">
                    Showing 0-0 of 0 items
									</div>
								</div>
								<div class="col-sm-7">
									<div class="dataTables_paginate paging_simple_numbers"
										id="datatable-responsive_paginate">
									  <ul class="pagination">
                                  <li class="paginate_button">
                                    <a href="javascript:void(0);">1</a>
                                  </li>
                                  <li class="paginate_button next">
                                    <a href="javascript:void(0);" aria-label="Next"><span aria-hidden="true">Next</span></a>
                                  </li>
                                  <li class="paginate_button next">
                                      <a href="javascript:void(0);" aria-label="Last"><span aria-hidden="true">Last</span></a>
                                  </li>
                                </ul>
									</div>
								</div>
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




  <script src="<?php echo base_url() ?>/assets/draganddrop/jquery-1.3.2.min.js" type="text/javascript"></script>
  <script src="<?php echo base_url() ?>/assets/draganddrop/jquery-ui-1.7.1.custom.min.js" type="text/javascript"></script>
 
  <script type="text/javascript">
    $(document).ready(function() {
      $(function() {
        $("#contentLeft ul").sortable({
          opacity: 0.6,
          cursor: 'move',
          update: function() {
            let orders = $(this).sortable('toArray');
            orders = orders.join(', ');
            console.log("orders test", "<?php echo getCurrentTabPath('updatefieldsorder')?>");
            console.log(orders);
            $.post("<?php echo getCurrentTabPath('updatefieldsorder')?>", {
              orders: orders
            }, function(theResponse) {
              document.getElementById('AfterSaveSucessMessageId').style.display = 'block';
              //setTimeout(function () { $('#AfterSaveSucessMessageId').fadeOut() }, 5000);
              window.location.href = window.location.href
            });
          }
        });
      });
    });
  </script>
  <script type="text/javascript">
    $(document).ready(function(){
      <?php if($error): ?>
        alertMessageModelPopup('<?php print_r($error); ?>','Error');
      <?php endif; ?>
    }); 
  </script>
<?php echo $this->endSection() ?>
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('footerContent') ?>
  <?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
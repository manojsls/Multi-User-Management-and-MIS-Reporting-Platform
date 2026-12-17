<?php echo $this->extend('Layouts/Addedit') ?>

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
      <div class="maincardbox mb-2">
        <div class="form-row mb-2">
          <div class="col-lg-12 col-12">
            <div class="form-row mb-2 align-items-center">
              <div class="col-lg-6 col-md-12">
                <div class="pump_dispa_main">
                 
                  <h5 class="heading_title mb-0"><?php echo $editId?'Edit':'Add'; ?> User Template</h5>


                </div>
              </div>
              <div class="col-lg-6 col-md-12 text-right">
                <div class="dispbtn ">
                 
                  <a href="<?php echo session('JPSUserTemplateListing'); ?>" class="singbtn mb-0 btn">Back</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <form class="form-row" action="<?php echo $forAction; ?>" method="post" name="currentPageForm"
          id="currentPageForm" data-parsley-validate enctype="multipart/form-data">

          <?php if ($error): ?>
            <div class="col-md-12 text-danger mb-3 error">
              <?php echo $error ?>
            </div>
          <?php endif; ?>

          <input type="hidden" name="dataId" id="dataId" value="<?php echo $editId; ?>">
          
         <?php if(session('FRONT_USER_USER_TYPE') == 0 && session('FRONT_USER_OWN_LABEL') == 0 ):?>
         
<div class="col-lg-4 col-md-3 col-12"></div>
<div class="col-lg-4 col-md-6 col-12">
  <div class="form-group">
    <label for="userId">Select User <span class="required">*</span></label>

    <?php if(set_value('userId')): $userId = set_value('userId'); elseif(isset($editData['userId'])): $userId = $editData['userId']; else: $userId = ''; endif; ?>
                    <select name="userId" id="userId" class="form-control rounded required">
                      <option value="">Select User </option>
                      <?php if($userData): foreach($userData as $userInfo): 
                      if($userInfo['userType'] == 1 || $userInfo['userType'] == 4):
                        
                        ?>

                        <option value="<?php echo $userInfo['_id']; ?>" <?php if($userId == $userInfo['_id']): echo 'selected=""'; endif; ?>><?php echo $userInfo['name']; ?></option>

                      <?php 
                      endif;
                    
                    endforeach; endif; ?>
                    </select>


    <?php if ($validation->hasError('userId')): ?>
      <span for="userId" generated="true" class="error"><?php echo $validation->getError('userId'); ?></span>
    <?php endif; ?>
  </div>
</div>
<div class="col-lg-4 col-md-3 col-12"></div>

<?php else: ?>
  <input type="hidden" name="userId" id="userId" value="<?= session('FRONT_USER_ID') ?>" class="form-control rounded required <?php if($validation->hasError('userId')): ?> field_error <?php endif; ?>" placeholder="userId">


          <?php endif;?>

          <div class="col-lg-4 col-md-3 col-12"></div>

          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="templateName">Template Name <span class="required">*</span></label>

              <input type="text" name="templateName" id="templateName" value="<?php if(set_value('templateName')): echo set_value('templateName'); elseif(isset($editData['templateName'])): echo $editData['templateName']; endif; ?>" class="form-control rounded required <?php if($validation->hasError('templateName')): ?> field_error <?php endif; ?>" placeholder="Template Name">
              <?php if ($validation->hasError('templateName')): ?>
                <span for="templateName" generated="true" class="error"><?php echo $validation->getError('templateName'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-3 col-12"></div>
          <div class="col-lg-4 col-md-3 col-12"></div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="templateType">Template Type <span class="required">*</span></label>

              <?php if(set_value('templateType')): $templateType = set_value('templateType'); elseif(isset($editData['templateType'])): $templateType = $editData['templateType']; else: $templateType = ''; endif; ?>
                    <select name="templateType" id="templateType" class="form-control rounded required">
                      <option value="">Select Template Type</option>
                      <?php if($templateTypeData): foreach($templateTypeData as $templateTypeInfo): ?>
                        <option value="<?php echo $templateTypeInfo['_id']; ?>" <?php if($templateType == $templateTypeInfo['_id']): echo 'selected=""'; endif; ?>><?php echo $templateTypeInfo['name']; ?></option>
                      <?php endforeach; endif; ?>
                    </select>
              <?php if ($validation->hasError('templateType')): ?>
                <span for="templateType" generated="true" class="error"><?php echo $validation->getError('templateType'); ?></span>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4 col-md-3 col-12"></div>
          <div class="col-lg-4 col-md-3 col-12"></div>
          <?php if(set_value('TotalFieldCount')): $TotalField =  set_value('TotalFieldCount'); elseif($editData): $TotalField = count($editData['templateFields']); else: $TotalField = 1; endif; ?>
                <input type="hidden" name="TotalField" id="TotalField" value="<?php echo $TotalField; ?>" />
                <input type="hidden" name="TotalFieldCount" id="TotalFieldCount" value="<?php echo $TotalField; ?>" />


                <div class="col-lg-4 col-md-6 col-12" id="Fieldlocation">
                  <?php if(set_value('TotalField')):
                          for($i=1; $i <= $TotalField; $i++): 
                            ?>
                    <span>
                      <div class="form-group">
                        <input type="hidden" name="templateFieldsOrder_<?php echo $i; ?>" id="templateFieldsOrder_<?php echo $i; ?>" value="<?php if(set_value('templateFieldsOrder_'.$i)): echo set_value('templateFieldsOrder_'.$i); else: echo $i;  endif; ?>" >
                        <label >Template Field <?php echo $i; ?><span class="required">*</span></label>
                          <?php if(set_value('templateFields_'.$i)): $templateFields =  set_value('templateFields_'.$i);  else: $templateFields = ''; endif; ?>
                          <select name="templateFields_<?php echo $i; ?>" id="templateFields_<?php echo $i; ?>" class="form-control rounded required">
                            <option value="">Select Fields</option>
                            <?php if($templateFieldsData): foreach($templateFieldsData as $templateFieldsInfo): ?>
                              <option value="<?php echo $templateFieldsInfo['_id']; ?>" <?php if($templateFields == $templateFieldsInfo['_id']): echo 'selected=""'; endif; ?>><?php echo $templateFieldsInfo['fieldDisplayName']; ?></option>
                            <?php endforeach; endif; ?>
                          </select>     
                          <?php if($validation->hasError('templateFields_'.$i)): ?>
                            <span for="templateFields_<?php echo $i; ?>" generated="true" class="error"><?php echo $validation->getError('templateFields_'.$i); ?></span>
                          <?php endif; ?>   
                       
                      </div>
                      <div class="col-md-3 col-sm-3"  style="margin-bottom:20px;">
                           <?php if($i < $TotalField){ ?>
                            <a href="javascript:void(0);" class="btn btn-danger removeMoreField" id="RemoveField_<?php echo $i; ?>" style="display:inline-block;">Remove</a>
                            <a href="javascript:void(0);" class="btn btn-success addMoreField" id="AddField_<?php echo $i; ?>" style="display:none;">Add</a>
                          <?php }else{ ?>
                            <a href="javascript:void(0);" class="btn btn-danger removeMoreField" id="RemoveField_<?php echo $i; ?>" style="display:none;">Remove</a>
                            <a href="javascript:void(0);" class="btn btn-success addMoreField" id="AddField_<?php echo $i; ?>">Add</a>
                          <?php } ?>            
                        </div>
                    </span>
                  <?php endfor;
                        elseif($editData):
                        $i=1; foreach($editData['templateFields'] as $templateFields): ?>
                    <span>
                      <div class="form-group">
                        <input type="hidden" name="templateFieldsOrder_<?php echo $i; ?>" id="templateFieldsOrder_<?php echo $i; ?>" value="<?php if($templateFields['order']): echo $templateFields['order']; else: echo $i;  endif; ?>" >
                        <label >Template Field <?php echo $i; ?><span class="required">*</span></label>
                          <?php if($templateFields['templateId']): $templateFields =  $templateFields['templateId']['_id'];  else: $templateFields = ''; endif; ?>
                          <select name="templateFields_<?php echo $i; ?>" id="templateFields_<?php echo $i; ?>" class="form-control rounded required">
                            <option value="">Select Template Fields</option>
                            <?php if($templateFieldsData): foreach($templateFieldsData as $templateFieldsInfo): ?>
                              <option value="<?php echo $templateFieldsInfo['_id']; ?>" <?php if($templateFields == $templateFieldsInfo['_id']): echo 'selected=""'; endif; ?>><?php echo $templateFieldsInfo['fieldDisplayName']; ?></option>
                            <?php endforeach; endif; ?>
                          </select>     
                          <?php if($validation->hasError('templateFields_'.$i)): ?>
                            <span for="templateFields_<?php echo $i; ?>" generated="true" class="error"><?php echo $validation->getError('templateFields_'.$i); ?></span>
                          <?php endif; ?>   
                       
                      </div>
                      <div class="col-md-3 col-sm-3"  style="margin-bottom:20px;">
                          <?php if($i < $TotalField){ ?>
                            <a href="javascript:void(0);" class="btn btn-danger removeMoreField" id="RemoveField_<?php echo $i; ?>" style="display:inline-block;">Remove</a>
                            <a href="javascript:void(0);" class="btn btn-success addMoreField" id="AddField_<?php echo $i; ?>" style="display:none;">Add</a>
                         <?php }else{ ?>
                            <a href="javascript:void(0);" class="btn btn-danger removeMoreField" id="RemoveField_<?php echo $i; ?>" style="display:none;">Remove</a>
                            <a href="javascript:void(0);" class="btn btn-success addMoreField" id="AddField_<?php echo $i; ?>">Add</a>
                         <?php } ?>           
                        </div>
                    </span>
                  <?php $i++; endforeach; else: $i=1;  ?>
                    <span>
                      <div class="form-group">
                        <input type="hidden" name="templateFieldsOrder_<?php echo $i; ?>" id="templateFieldsOrder_<?php echo $i; ?>" value="<?php echo $i; ?>" >
                        <label >Template Field <?php echo $i; ?><span class="required">*</span></label>
                          <select name="templateFields_<?php echo $i; ?>" id="templateFields_<?php echo $i; ?>" class="form-control rounded required">
                            <option value="">Select Fields</option>
                            <?php if($templateFieldsData): foreach($templateFieldsData as $templateFieldsInfo): ?>
                              <option value="<?php echo $templateFieldsInfo['_id']; ?>" ><?php echo $templateFieldsInfo['fieldDisplayName']; ?></option>
                            <?php endforeach; endif; ?>
                          </select>        
                       
                      </div>
                      <div class="col-md-3 col-sm-3"  style="margin-bottom:20px;">
                          <a href="javascript:void(0);" class="btn btn-danger removeMoreField" id="RemoveField_<?php echo $i; ?>" style="display:none;">Remove</a>
                          <a href="javascript:void(0);" class="btn btn-success addMoreField" id="AddField_<?php echo $i; ?>">Add</a>         
                        </div>
                    </span>
                  <?php endif; ?>
                </div>
                <div class="col-lg-4 col-md-3 col-12"></div>
                <div class="col-lg-4 col-md-3 col-12"></div>

         

        
       
         
         
         
         
                <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group mt-2">
              <button class="singbtn btn mt-4 p-2 w-100" name="saveChanges" id="saveChanges"
                value="Submit">Submit</button>
            </div>
          </div>
        </form>
      </div>

    </div>
    <!-- /.row -->
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->


  <script type="text/javascript">
    $(document).ready(function(){
      <?php if($error): ?>
        alertMessageModelPopup('<?php print_r($error); ?>','Error');
      <?php endif; ?>
    }); 
 
    $(function(){ 
      var scntDiv   =   $('#currentPageForm #Fieldlocation');
      var pi       =   $('#currentPageForm #Fieldlocation > span').length; 
      
      $(document).on('click', '#currentPageForm .addMoreField', function() { 

        var i     =   parseInt($('#currentPageForm #TotalFieldCount').val());
        i++;
        pi++;
        $('<span><div class="form-group"><input type="hidden" name="templateFieldsOrder_'+i+'" id="templateFieldsOrder_'+i+'" value="'+i+'" ><label >Template Field '+i+'<span class="required">*</span></label><select name="templateFields_'+i+'" id="templateFields_'+i+'" class="form-control rounded required"><option value="">Select Fields</option><?php if($templateFieldsData): foreach($templateFieldsData as $templateFieldsInfo): ?><option value="<?php echo $templateFieldsInfo['_id']; ?>" ><?php echo $templateFieldsInfo['fieldDisplayName']; ?></option><?php endforeach; endif; ?></select></div><div class="col-md-3 col-sm-3"  style="margin-bottom:20px;"><a href="javascript:void(0);" class="btn btn-danger removeMoreField" id="RemoveField_'+i+'" style="display:none;">Remove</a><a href="javascript:void(0);" class="btn btn-success addMoreField" id="AddField_'+i+'">Add</a></div></span>').appendTo(scntDiv);
        $('#currentPageForm #TotalField').val(pi);
        $('#currentPageForm #TotalFieldCount').val(i);
        
        $(this).closest('#Fieldlocation').find('a.removeMoreField').show();
        $(this).closest('#Fieldlocation').find('a.addMoreField').hide();
        $('#currentPageForm #RemoveField_'+i).hide();
        $('#currentPageForm #AddField_'+i).show();

        return false;
      });
      
      $(document).on('click', '#currentPageForm .removeMoreField', function() {  
        if( pi > 1 ) {
          $(this).parents('span').remove();
          pi--;
          $('#currentPageForm #TotalField').val(pi);
        }
        return false;
      });
    });
  </script>
 
<?php echo $this->endSection() ?>
<!-- /page content -->

<!-- footer content -->
<?php echo $this->section('footerContent') ?>
  <?= $this->include('Includes/Footer') ?>
<?php echo $this->endSection() ?>
<!-- /footer content -->
<?php if ($add_data == 'Y' || $edit_data == 'Y'): ?>
<a href="<?php echo getCurrentTabPath('manageproduct')?>" class="btn <?php if(strpos(current_url(),'manageproduct')): echo 'singbtn'; else: echo 'btn-secondary'; endif; ?>" title="Manage Products">Manage Product</a>
<a href="<?php echo getCurrentTabPath('managedispenser')?>" class="btn <?php if(strpos(current_url(),'managedispenser')): echo 'singbtn'; else: echo 'btn-secondary'; endif; ?>" title="Manage Dispenser">Manage <?php echo dispenser_Name; ?></a>
<a href="<?php echo getCurrentTabPath('manageasset')?>" class="btn <?php if(strpos(current_url(),'manageasset')): echo 'singbtn'; else: echo 'btn-secondary'; endif; ?>" title="Manage Asset">Manage Asset</a>
<a href="<?php echo getCurrentTabPath('manageprinter')?>" class="btn <?php if(strpos(current_url(),'manageprinter')): echo 'singbtn'; else: echo 'btn-secondary'; endif; ?>" title="Manage Printer">Manage Printer</a>
<?php elseif($view_data == 'Y' && in_array(session('FRONT_USER_EMAIL'), SPECIAL_USER)): ?>
    <a href="<?php echo getCurrentTabPath('manageasset')?>" class="btn <?php if(strpos(current_url(),'manageasset')): echo 'singbtn'; else: echo 'btn-secondary'; endif; ?>" title="Manage Asset">Manage Asset</a>
<?php endif; ?>

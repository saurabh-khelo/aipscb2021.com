

<?php
foreach ($details as $orgdtl_data){
    if(!empty($orgdtl_data->user_value)){
    	if($orgdtl_data->image_uploaded==0){
    	?>
    <div class="row">
        <label class="col-lg-6 text-right"><?php echo $orgdtl_data->form_control_label; ?></label>
        <div class="col-lg-6 text-left"><?php echo $orgdtl_data->user_value; ?></div>
    </div>
    <?php
	}
}
}?>

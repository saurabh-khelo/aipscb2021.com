<?php
foreach ($details as $orgdtl_data){
    if(!empty($orgdtl_data->user_value)){?>
    <div class="row">
        <label class="col-lg-6 text-right"><?php echo $orgdtl_data->form_control_label; ?></label>
        <?php
        if (strpos($orgdtl_data->form_control_name, 'participate_as_player') !== false) {
            $orgdtl_data->user_value = "Yes";
        }
        ?>
        <div class="col-lg-6 text-left"><?php echo $orgdtl_data->user_value; ?></div>
    </div>
    <?php
}
}?>
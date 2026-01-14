<form class="admin_form" id="updt_crnt_ctgr_set">
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <span style="color:red;font-size: 15px;">* </span> Player Name
            </label>
            <div class="col-lg-6 text-left">
             
                <input type="text" name="player_name" id="player_name" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>" />
         
            </div>
      <!--       <div class="form-group">
                <div class="row">
                    <label class="col-lg-4 text-right">
                        <span style="color:red;font-size: 15px;">* </span> Gender
                    </label>
                    <div class="col-lg-6 text-left">
                        <input type="hidden" name="player_gender_final" value="<?php //echo $p_gender; ?>">
                        <label><input <?php //if($qualify_or_participated){//echo 'disabled';} ?> type="radio" name="player_gender" value="1" <?php //if ($p_gender==1) {echo//'checked';} ?> /> Male </label>
                        <label><input <?php //if($qualify_or_participated){//echo 'disabled';} ?> type="radio" name="player_gender" value="2" <?php //if ($p_gender==2) {echo//'checked';} ?> /> Female </label>
                    </div>
                </div>
            </div> -->
        </div>
    </div>

    <?php
    $gender = $p_gender=='1' ? 'Men' : 'Women';
    $player_event = explode('|', $p_evnt_slctd);
    $player_event_qlfd = explode('|', $p_evnt_qlfd);
    ?>

    <!-- rifle -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['rifle']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[rifle][]" id="player_event_rifle" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $rifle_qlfd = '';
                    $rifle_qlfd_optn = 0;
                    if (array_key_exists('rifle',$sports_list))
                    {
                        $rifle_qlfd_optn = count($sports_list['rifle']['data']);
                        foreach ($sports_list['rifle']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $rifle_qlfd .= '<input type="hidden" name="player_event[rifle][]" value="'.$wl_key.'" />';
                                $rifle_qlfd_optn--;
                            }
                            else if (in_array($wl_key,$player_event))
                            {
                                echo '<option value="'.$wl_key.'" selected>'.$wl_txt.'</option>';
                            }
                            else
                            {
                                echo '<option value="'.$wl_key.'">'.$wl_txt.'</option>';
                            }
                        }
                    }
                    ?>
                </select>
                <?php echo $rifle_qlfd; ?>
            </div>
        </div>
    </div>

    <!-- revolver -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['revolver']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[revolver][]" id="player_event_revolver" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $revolver_qlfd = '';
                    $revolver_qlfd_optn = 0;
                    if (array_key_exists('revolver',$sports_list))
                    {
                        $revolver_qlfd_optn = count($sports_list['revolver']['data']);
                        foreach ($sports_list['revolver']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $revolver_qlfd .= '<input type="hidden" name="player_event[revolver][]" value="'.$wl_key.'" />';
                                $revolver_qlfd_optn--;
                            }
                            else if (in_array($wl_key,$player_event))
                            {
                                echo '<option value="'.$wl_key.'" selected>'.$wl_txt.'</option>';
                            }
                            else
                            {
                                echo '<option value="'.$wl_key.'">'.$wl_txt.'</option>';
                            }
                        }
                    }
                    ?>
                </select>
                <?php echo $revolver_qlfd; ?>
            </div>
        </div>
    </div>

 

    <!-- carbine -->
    
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['carbine']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[carbine][]" id="player_event_carbine" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $carbine_qlfd = '';
                    $carbine_qlfd_optn = 0;
                    if (array_key_exists('carbine',$sports_list))
                    {
                        $carbine_qlfd_optn = count($sports_list['carbine']['data']);
                        foreach ($sports_list['carbine']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $carbine_qlfd .= '<input type="hidden" name="player_event[carbine][]" value="'.$wl_key.'" />';
                                $carbine_qlfd_optn--;
                            }
                            else if (in_array($wl_key,$player_event))
                            {
                                echo '<option value="'.$wl_key.'" selected>'.$wl_txt.'</option>';
                            }
                            else
                            {
                                echo '<option value="'.$wl_key.'">'.$wl_txt.'</option>';
                            }
                        }
                    }
                    ?>
                </select>
                <?php echo $carbine_qlfd; ?>
            </div>
        </div>
    </div>

    <input type="hidden" name="param1" value="<?php echo $event_id; ?>" />
    <input type="hidden" name="param2" value="<?php echo $user_id; ?>" />
    <input type="hidden" name="param3" value="<?php echo $p_id; ?>" />
</form>
<script>
    $(function(){
        $('.mlsl').trigger('chosen:updated')
    });
    <?php if ($rifle_qlfd_optn == 0 && $revolver_qlfd_optn == 0 && $cross_country_qlfd && $water_polo_qlfd) { ?>
    setTimeout(function(){
        $('body #Label_exampleModal').html('Tournament Details')
        $('body #Footer_exampleModal_1').attr('disabled', true)
    },0)
    <?php } ?>
</script>
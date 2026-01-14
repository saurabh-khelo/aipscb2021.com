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

    <!-- kayaking -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['kayaking']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[kayaking][]" id="player_event_kayaking" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $kayaking_qlfd = '';
                    $kayaking_qlfd_optn = 0;
                    if (array_key_exists('kayaking',$sports_list))
                    {
                        $kayaking_qlfd_optn = count($sports_list['kayaking']['data']);
                        foreach ($sports_list['kayaking']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $kayaking_qlfd .= '<input type="hidden" name="player_event[kayaking][]" value="'.$wl_key.'" />';
                                $kayaking_qlfd_optn--;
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
                <?php echo $kayaking_qlfd; ?>
            </div>
        </div>
    </div>

    <!-- canoeing -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['canoeing']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[canoeing][]" id="player_event_canoeing" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $canoeing_qlfd = '';
                    $canoeing_qlfd_optn = 0;
                    if (array_key_exists('canoeing',$sports_list))
                    {
                        $canoeing_qlfd_optn = count($sports_list['canoeing']['data']);
                        foreach ($sports_list['canoeing']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $canoeing_qlfd .= '<input type="hidden" name="player_event[canoeing][]" value="'.$wl_key.'" />';
                                $canoeing_qlfd_optn--;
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
                <?php echo $canoeing_qlfd; ?>
            </div>
        </div>
    </div>

 

    <!-- rowing -->
    
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['rowing']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[rowing][]" id="player_event_rowing" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $rowing_qlfd = '';
                    $rowing_qlfd_optn = 0;
                    if (array_key_exists('rowing',$sports_list))
                    {
                        $rowing_qlfd_optn = count($sports_list['rowing']['data']);
                        foreach ($sports_list['rowing']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $rowing_qlfd .= '<input type="hidden" name="player_event[rowing][]" value="'.$wl_key.'" />';
                                $rowing_qlfd_optn--;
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
                <?php echo $rowing_qlfd; ?>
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
    <?php if ($kayaking_qlfd_optn == 0 && $canoeing_qlfd_optn == 0 && $cross_country_qlfd && $water_polo_qlfd) { ?>
    setTimeout(function(){
        $('body #Label_exampleModal').html('Tournament Details')
        $('body #Footer_exampleModal_1').attr('disabled', true)
    },0)
    <?php } ?>
</script>
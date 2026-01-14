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

    <!-- track -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['track']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[track][]" id="player_event_track" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $track_qlfd = '';
                    $track_qlfd_optn = 0;
                    if (array_key_exists('track',$sports_list))
                    {
                        $track_qlfd_optn = count($sports_list['track']['data']);
                        foreach ($sports_list['track']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $track_qlfd .= '<input type="hidden" name="player_event[track][]" value="'.$wl_key.'" />';
                                $track_qlfd_optn--;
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
                <?php echo $track_qlfd; ?>
            </div>
        </div>
    </div>


    <!-- track reserve -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo "Reserve Track Event"; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event_reserved[track_reserve][]" id="player_event_track_reserved" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $track_qlfd = '';
                    $track_qlfd_optn = 0;
                    if (array_key_exists('track_reserve',$sports_list_reserve))
                    {
                        $track_qlfd_optn = count($sports_list_reserve['track_reserve']['data']);
                        foreach ($sports_list_reserve['track_reserve']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $track_qlfd .= '<input type="hidden" name="player_event[track][]" value="'.$wl_key.'" />';
                                $track_qlfd_optn--;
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
                <?php echo $track_qlfd; ?>
            </div>
        </div>
    </div>

    <!-- field -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['field']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[field][]" id="player_event_field" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $field_qlfd = '';
                    $field_qlfd_optn = 0;
                    if (array_key_exists('field',$sports_list))
                    {
                        $field_qlfd_optn = count($sports_list['field']['data']);
                        foreach ($sports_list['field']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $field_qlfd .= '<input type="hidden" name="player_event[field][]" value="'.$wl_key.'" />';
                                $field_qlfd_optn--;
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
                <?php echo $field_qlfd; ?>
            </div>
        </div>
    </div>

    <!-- field reserve -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo "Reserve Field Event"; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event_reserved[field_reserve][]" id="player_event_field_reserved" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $field_qlfd = '';
                    $field_qlfd_optn = 0;
                    if (array_key_exists('field_reserve',$sports_list_reserve))
                    {
                        $field_qlfd_optn = count($sports_list_reserve['field_reserve']['data']);
                        foreach ($sports_list_reserve['field_reserve']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $field_qlfd .= '<input type="hidden" name="player_event[field_reserve][]" value="'.$wl_key.'" />';
                                $field_qlfd_optn--;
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
                <?php echo $field_qlfd; ?>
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
    <?php if ($track_qlfd_optn == 0 && $field_qlfd_optn == 0 && $cross_country_qlfd && $water_polo_qlfd) { ?>
    setTimeout(function(){
        $('body #Label_exampleModal').html('Tournament Details')
        $('body #Footer_exampleModal_1').attr('disabled', true)
    },0)
    <?php } ?>
</script>
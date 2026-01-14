<form class="admin_form" id="updt_crnt_ctgr_set">
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <span style="color:red;font-size: 15px;">* </span> Player Name
            </label>
            <div class="col-lg-6 text-left">
                <?php if ($qualify_or_participated) { ?>
                <input type="text" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>" disabled="" />
                <?php } else { ?>
                <input type="text" name="player_name" id="player_name" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>" />
                <?php } ?>
            </div>
        </div>
    </div>

    <?php
    $player_event = explode('|', $p_evnt_slctd);
    $player_event_qlfd = explode('|', $p_evnt_qlfd);
    ?>

    <!-- Swimming -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['swimming']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[swimming][]" id="player_event_swimming" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $swimming_qlfd = '';
                    $swimming_qlfd_optn = 0;
                    if (array_key_exists('swimming',$sports_list))
                    {
                        $swimming_qlfd_optn = count($sports_list['swimming']['data']);
                        foreach ($sports_list['swimming']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $swimming_qlfd .= '<input type="hidden" name="player_event[swimming][]" value="'.$wl_key.'" />';
                                $swimming_qlfd_optn--;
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
                <?php echo $swimming_qlfd; ?>
            </div>
        </div>
    </div>

    <!-- Diving -->
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <?php echo $sports_list['diving']['display_as']; ?> 
            </label>
            <div class="col-lg-6 text-left">
                <select name="player_event[diving][]" id="player_event_diving" class="form-control mlsl" multiple="">
                    <option value=""></option>
                    <?php
                    $diving_qlfd = '';
                    $diving_qlfd_optn = 0;
                    if (array_key_exists('diving',$sports_list))
                    {
                        $diving_qlfd_optn = count($sports_list['diving']['data']);
                        foreach ($sports_list['diving']['data'] as $wl_key => $wl_txt)
                        {
                            if (in_array($wl_key,$player_event_qlfd))
                            {
                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                $diving_qlfd .= '<input type="hidden" name="player_event[diving][]" value="'.$wl_key.'" />';
                                $diving_qlfd_optn--;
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
                <?php echo $diving_qlfd; ?>
            </div>
        </div>
    </div>

    <!-- Cross Country -->
    <?php
    $cross_country = in_array('cross_country_cls_aq18',$player_event) ? true : false;
    $cross_country_qlfd = in_array('cross_country_cls_aq18',$player_event_qlfd) ? true : false;
    ?>
    <div class="form-group">
        <div class="row">
            <div class="col-lg-4"></div>
            <div class="col-lg-6 text-left">
                <label class="pull-left">
                    <?php if ($cross_country_qlfd) { ?>
                        <input type="hidden" name="player_event[cross_country]" value="yes" />
                        <span class="glyphicon glyphicon-check"></span>
                        <span> Qualified in Cross Country</span>
                    <?php } else if ($cross_country) { ?>
                        <input type="checkbox" name="player_event[cross_country]" value="yes" checked />
                        <span> Selected in Cross Country</span>
                    <?php } else { ?>
                        <input type="checkbox" name="player_event[cross_country]" value="yes" />
                        <span> Select to Add in Cross Country</span>
                    <?php } ?>
                </label>
            </div>
        </div>
    </div>

    <!-- Cross Country -->
    <?php
    $water_polo = in_array('water_polo_cls_aq18',$player_event) ? true : false;
    $water_polo_qlfd = in_array('water_polo_cls_aq18',$player_event_qlfd) ? true : false;
    ?>
    <div class="form-group">
        <div class="row">
            <div class="col-lg-4"></div>
            <div class="col-lg-6 text-left">
                <label class="pull-left">
                    <?php if ($water_polo_qlfd) { ?>
                        <input type="hidden" name="player_event[water_polo]" value="yes" />
                        <span class="glyphicon glyphicon-check"></span>
                        <span> Qualified in Water Polo</span>
                    <?php } else if ($water_polo) { ?>
                        <input type="checkbox" name="player_event[water_polo]" value="yes" checked />
                        <span> Selected in Water Polo</span>
                    <?php } else { ?>
                        <input type="checkbox" name="player_event[water_polo]" value="yes" />
                        <span> Select to Add in Water Polo</span>
                    <?php } ?>
                </label>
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
    <?php if ($swimming_qlfd_optn == 0 && $diving_qlfd_optn == 0 && $cross_country_qlfd && $water_polo_qlfd) { ?>
    setTimeout(function(){
        $('body #Label_exampleModal').html('Tournament Details')
        $('body #Footer_exampleModal_1').attr('disabled', true)
    },0)
    <?php } ?>
</script>
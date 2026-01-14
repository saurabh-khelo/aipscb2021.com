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

    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <span style="color:red;font-size: 15px;">* </span> Gender
            </label>
            <div class="col-lg-6 text-left">
                <?php if ($qualify_or_participated) { ?>
                <label><input type="radio" <?php if ($p_gender==1) {echo'checked';} ?> disabled="" /> Male </label>
                <label><input type="radio" <?php if ($p_gender==2) {echo'checked';} ?> disabled="" /> Female </label>
                <?php } else { ?>
                <label><input type="radio" name="player_gender" value="1" <?php if ($p_gender==1) {echo'checked';} ?> /> Male </label>
                <label><input type="radio" name="player_gender" value="2" <?php if ($p_gender==2) {echo'checked';} ?> /> Female </label>
                <?php } ?>
            </div>
        </div>
    </div>

    <hr>

    <?php
    $gender = $p_gender=='1' ? 'Men' : 'Women';
    $player_event = explode('|', $p_evnt_slctd);
    $player_event_qlfd = explode('|', $p_evnt_qlfd);
    ?>

    <div style="padding-left:15px;padding-right:15px;">
        <div class="form-group">
            <div class="row">
                <!--
                    Volleyball
                -->
                <?php
                $volleyball = in_array('volleyball_cls_vb19',$player_event) ? true : false;
                $volleyball_qlfd = in_array('volleyball_cls_vb19',$player_event_qlfd) ? true : false;
                ?>
                <div class="col-xs-12 col-lg-4 text-center">
                    <label class="pull-left">
                        <?php if ($volleyball_qlfd) { ?>
                            <input type="hidden" name="player_event[volleyball]" value="yes" />
                            <span class="glyphicon glyphicon-check"></span>
                            <span> Qualified in Volleyball</span>
                        <?php } else if ($volleyball) { ?>
                            <input type="checkbox" name="player_event[volleyball]" value="yes" checked />
                            <span> Selected in Volleyball</span>
                        <?php } else { ?>
                            <input type="checkbox" name="player_event[volleyball]" value="yes" />
                            <span> Select to Add in Volleyball</span>
                        <?php } ?>
                    </label>
                </div>
                <!--
                    Basketball
                -->
                <?php
                $basketball = in_array('basketball_cls_vb19',$player_event) ? true : false;
                $basketball_qlfd = in_array('basketball_cls_vb19',$player_event_qlfd) ? true : false;
                ?>
                <div class="col-xs-12 col-lg-4 text-center">
                    <label class="pull-left">
                        <?php if ($basketball_qlfd) { ?>
                            <input type="hidden" name="player_event[basketball]" value="yes" />
                            <span class="glyphicon glyphicon-check"></span>
                            <span> Qualified in Basketball</span>
                        <?php } else if ($basketball) { ?>
                            <input type="checkbox" name="player_event[basketball]" value="yes" checked />
                            <span> Selected in Basketball</span>
                        <?php } else { ?>
                            <input type="checkbox" name="player_event[basketball]" value="yes" />
                            <span> Select to Add in Basketball</span>
                        <?php } ?>
                    </label>
                </div>
                <!--
                    Handball
                -->
                <?php
                $handball = in_array('handball_cls_vb19',$player_event) ? true : false;
                $handball_qlfd = in_array('handball_cls_vb19',$player_event_qlfd) ? true : false;
                ?>
                <div class="col-xs-12 col-lg-4 text-center">
                    <label class="pull-left">
                        <?php if ($handball_qlfd) { ?>
                            <input type="hidden" name="player_event[handball]" value="yes" />
                            <span class="glyphicon glyphicon-check"></span>
                            <span> Qualified in Handball</span>
                        <?php } else if ($handball) { ?>
                            <input type="checkbox" name="player_event[handball]" value="yes" checked />
                            <span> Selected in Handball</span>
                        <?php } else { ?>
                            <input type="checkbox" name="player_event[handball]" value="yes" />
                            <span> Select to Add in Handball</span>
                        <?php } ?>
                    </label>
                </div>
            </div>
        </div>

        <!-- Yoga -->
        <?php
        $yoga_qlfd_optn = 0;
        if (array_key_exists('yoga',$sports_list) && array_key_exists($gender,$sports_list['yoga']['data']))
        {
            $yoga_qlfd = '';
            $yoga_qlfd_optn = count($sports_list['yoga']['data'][$gender]);
            ?>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-1"><label class="text-right"><?php echo $sports_list['yoga']['display_as']; ?></label></div>
                    <div class="col-lg-11 text-left">
                        <select name="player_event[yoga][]" id="player_event_yoga" class="form-control mlsl" multiple="">
                            <option value=""></option>
                            <?php
                            foreach ($sports_list['yoga']['data'][$gender] as $wl_key => $wl_txt)
                            {
                                if (in_array($wl_key,$player_event_qlfd))
                                {
                                    echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                    $yoga_qlfd .= '<input type="hidden" name="player_event[yoga][]" value="'.$wl_key.'" />';
                                    $yoga_qlfd_optn--;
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
                            ?>
                        </select>
                        <?php echo $yoga_qlfd; ?>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>

    <input type="hidden" name="param1" value="<?php echo $event_id; ?>" />
    <input type="hidden" name="param2" value="<?php echo $user_id; ?>" />
    <input type="hidden" name="param3" value="<?php echo $p_id; ?>" />
</form>
<script>
    $(function() {
        var event = <?php echo json_encode($player_event); ?>;
        var event_qlfd = <?php echo json_encode($player_event_qlfd); ?>;
        var sports_yoga = <?php echo json_encode($sports_list['yoga']['data']); ?>;
        var changeGndr = function(vl){
            var yoga = $('form#updt_crnt_ctgr_set #player_event_yoga');
            if (vl=='1' || vl=='2') {
                var g = vl=='1'?'Men':(vl=='2'?'Women':'')
                var ar_yoga = []
                if (undefined !== typeof sports_yoga[g]) {
                    for (i in sports_yoga[g]) {
                        if (event_qlfd.indexOf(i) !== -1) {
                            ar_yoga.push('<option value="'+i+'" selected disabled>'+sports_yoga[g][i]+'</option>');
                        } else if (event.indexOf(i) !== -1) {
                            ar_yoga.push('<option value="'+i+'" selected>'+sports_yoga[g][i]+'</option>');
                        } else {
                            ar_yoga.push('<option value="'+i+'">'+sports_yoga[g][i]+'</option>');
                        }
                    }
                }
                opt_yoga = ar_yoga.join('')
                yoga.html('<option value=""></option>'+opt_yoga).trigger('chosen:updated')
            } else {
                yoga.html('<option value=""></option>').trigger('chosen:updated')
            }
        }
        $('body')
        .on('change','form#updt_crnt_ctgr_set input[type="radio"][name="player_gender"]',function(){
            changeGndr($(this).val())
        })
    });
    <?php if ($volleyball_qlfd && $basketball_qlfd && $handball_qlfd && $yoga_qlfd_optn == 0) { ?>
    setTimeout(function(){
        $('body #Label_exampleModal').html('Tournament Details')
        $('body #Footer_exampleModal_1').attr('disabled', true)
    },0)
    <?php } ?>
</script>
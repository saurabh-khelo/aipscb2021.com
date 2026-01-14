<form class="admin_form" id="updt_crnt_ctgr_set" style="padding:0px 15px">

    <div class="block_fieldset m-t10">
        <h3>Player Details</h3>
        <div class="form-group">
            <label>State/CPO</label>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <input type="text" class="form-control" value="<?php echo state_cpo_name($user_id); ?>" disabled />
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>Player Name <span style="color:red;font-size: 15px;">* </span> </label>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <?php if ($qualify_or_participated) { ?>
                        <input type="text" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>" disabled="" />
                    <?php } else { ?>
                        <input type="text" name="player_name" id="player_name" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>" />
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="block_fieldset m-t10">
        <h3>Event Entry</h3>
        <?php
        $player_event = explode('|', $p_evnt_slctd);
        $player_event_qlfd = explode('|', $p_evnt_qlfd);
        $hidden = '';
        ?>

        <!-- Scientific Aids to Investigation Competition -->
        <div class="form-group">
            <label><?php echo $sports_list['sai_compt']['display_as']; ?></label>
            <?php
            if (in_array($sports_list['sai_compt']['data']['reserve'], $player_event_qlfd))
            {
                $qlfd_siac = true;
                $hidden .= '<input type="hidden" name="player_event[sai_compt][status]" value="reserve" />';
                ?>
                <div>
                    <i class="fa fa-check-square-o" aria-hidden="true"></i>
                    <span> Qualified (Reserve)</span>
                </div>
                <?php
            }
            else
            {
                $qlfd_siac = false;
                $participate = false;
                $options = '';
                $count_opt_siac_all = 0;
                $count_opt_siac = 0;

                if (in_array($sports_list['sai_compt']['data']['reserve'], $player_event))
                {
                    $reserve = 'checked';
                    $remove = true;
                }
                else
                {
                    $reserve = '';
                    $remove = false;
                }

                foreach ($sports_list['sai_compt']['data']['normal'] as $kkvv)
                {
                    $count_opt_siac_all = count($kkvv['data']);
                }

                foreach ($sports_list['sai_compt']['data']['normal'] as $kkvv)
                {
                    $options .= '<optgroup label="'.$kkvv['title'].'">';
                    foreach ($kkvv['data'] as $kk => $vv)
                    {
                        if (in_array($kk, $player_event_qlfd))
                        {
                            $remove = true;
                            $participate = true;
                            $options .= '<option value="'.$kk.'" selected disabled>'.$vv.' - '.$kkvv['title'].'</option>';

                            $count_opt_siac++;
                            $hidden .= '<input type="hidden" name="player_event[sai_compt][data][]" value="'.$kk.'" />';
                        }
                        else if (in_array($kk, $player_event))
                        {
                            $remove = true;
                            $participate = true;
                            $options .= '<option value="'.$kk.'" selected>'.$vv.' - '.$kkvv['title'].'</option>';
                        }
                        else
                        {
                            $options .= '<option value="'.$kk.'">'.$vv.' - '.$kkvv['title'].'</option>';
                        }
                    }
                    $options .= '</optgroup>';
                }

                if ($count_opt_siac > 0)
                {
                    $hidden .= '<input type="hidden" name="player_event[sai_compt][status]" value="particp" />';
                }

                if ($remove && $count_opt_siac_all == $count_opt_siac)
                {
                    $remove_css = 'style="display:none;"';
                }
                else if ($remove || $count_opt_siac_all == $count_opt_siac)
                {
                    $remove_css = 'style=""';
                }
                else
                {
                    $remove_css = 'style="display:none;"';
                }
                ?>
                <div class="site_radio">
                    <?php
                    if ($count_opt_siac == 0)
                    {
                        ?>
                        <span class="custom_radio">
                            <input type="radio" name="player_event[sai_compt][status]" value="reserve" data-id="#player_event_sai_compt" <?php echo $reserve; ?> />
                            <label>Reserve</label>
                        </span>
                        <?php
                    }
                    ?>
                    <span class="custom_radio">
                        <input type="radio" name="player_event[sai_compt][status]" value="particp" data-id="#player_event_sai_compt" <?php echo $participate ? 'checked' : ''; ?> />
                        <label>Participating</label>
                    </span>
                </div>
                <div id="player_event_sai_compt_box" style="<?php echo $participate ? '' : 'display: none;'; ?>">
                    <select name="player_event[sai_compt][data][]" id="player_event_sai_compt" class="form-control mlsl" multiple="" <?php echo ($count_opt_siac == $count_opt_siac_all) ? 'disabled' : ''; ?>>
                        <?php echo $options; ?>
                    </select>
                    <div>
                        <small class="text-muted"><i class="fa fa-info-circle"></i> Select option either from Team A or Team B or Team C</small>
                    </div>
                </div>
                <div class="remove_selection m-t10">
                    <a href="javascript:;" class="btn btn-xs btn_text_white plain_red" id="de_select_tion1" <?php echo $remove_css ?>>Remove <i class="glyphicon glyphicon-remove btn_icon_plt" aria-hidden="true"></i></a>
                </div>
                <?php
            }
            ?>
        </div>

        <!-- Anti Sabotage Check -->
        <div class="form-group">
            <label><?php echo $sports_list['anti_sabotage_check']['display_as']; ?></label>
            <?php
            if (in_array($sports_list['anti_sabotage_check']['data']['reserve'], $player_event_qlfd))
            {
                $qlfd_asc = true;
                $hidden .= '<input type="hidden" name="player_event[anti_sabotage_check][status]" value="reserve" />';
                ?>
                <div>
                    <i class="fa fa-check-square-o" aria-hidden="true"></i>
                    <span> Qualified (Reserve)</span>
                </div>
                <?php
            }
            else
            {
                $qlfd_asc = false;
                $participate = false;
                $options = '';
                $count_opt_asc_all = count($sports_list['anti_sabotage_check']['data']['normal']);
                $count_opt_asc = 0;

                if (in_array($sports_list['anti_sabotage_check']['data']['reserve'], $player_event))
                {
                    $reserve = 'checked';
                    $remove = true;
                }
                else
                {
                    $reserve = '';
                    $remove = false;
                }

                foreach ($sports_list['anti_sabotage_check']['data']['normal'] as $kk1 => $vv1)
                {
                    if (in_array($kk1, $player_event_qlfd))
                    {
                        $remove = true;
                        $participate = true;
                        $options .= '<option value="'.$kk1.'" selected disabled>'.$vv1.'</option>';

                        $count_opt_asc++;
                        $hidden .= '<input type="hidden" name="player_event[anti_sabotage_check][data][]" value="'.$kk1.'" />';
                    }
                    else if (in_array($kk1, $player_event))
                    {
                        $remove = true;
                        $participate = true;
                        $options .= '<option value="'.$kk1.'" selected>'.$vv1.'</option>';
                    }
                    else
                    {
                        $options .= '<option value="'.$kk1.'">'.$vv1.'</option>';
                    }
                }

                if ($count_opt_asc > 0)
                {
                    $hidden .= '<input type="hidden" name="player_event[anti_sabotage_check][status]" value="particp" />';
                }

                if ($remove && $count_opt_asc_all == $count_opt_asc)
                {
                    $remove_css = 'style="display:none;"';
                }
                else if ($remove || $count_opt_asc_all == $count_opt_asc)
                {
                    $remove_css = 'style=""';
                }
                else
                {
                    $remove_css = 'style="display:none;"';
                }
                ?>
                <div class="site_radio">
                    <?php
                    if ($count_opt_asc == 0)
                    {
                        ?>
                        <span class="custom_radio">
                            <input type="radio" name="player_event[anti_sabotage_check][status]" value="reserve" data-id="#player_event_anti_sabotage_check" <?php echo $reserve; ?> />
                            <label>Reserve</label>
                        </span>
                        <?php
                    }
                    ?>
                    <span class="custom_radio">
                        <input type="radio" name="player_event[anti_sabotage_check][status]" value="particp" data-id="#player_event_anti_sabotage_check" <?php echo $participate ? 'checked' : ''; ?> />
                        <label>Participating</label>
                    </span>
                </div>
                <div class="m_bt5" id="player_event_anti_sabotage_check_box" style="<?php echo $participate ? '' : 'display: none;'; ?>">
                    <select name="player_event[anti_sabotage_check][data][]" id="player_event_anti_sabotage_check" class="form-control mlsl" multiple="" <?php echo ($count_opt_asc == $count_opt_asc_all) ? 'disabled' : ''; ?>>
                        <?php echo $options; ?>
                    </select>
                </div>
                <div class="remove_selection m-t10">
                    <a href="javascript:;" class="btn btn-xs btn_text_white plain_red" id="de_select_tion2" <?php echo $remove_css ?>>Remove <i class="glyphicon glyphicon-remove btn_icon_plt" aria-hidden="true"></i></a>
                </div>
                <?php
            }
            ?>
        </div>

        <!-- Computer Awareness Competition -->
        <div class="form-group">
            <label><?php echo $sports_list['computer_awareness_compt']['display_as']; ?></label>
            <?php
            if (in_array($sports_list['computer_awareness_compt']['data']['reserve'], $player_event_qlfd))
            {
                $qlfd_cac = true;
                $hidden .= '<input type="hidden" name="player_event[computer_awareness_compt][status]" value="reserve" />';
                ?>
                <div>
                    <i class="fa fa-check-square-o" aria-hidden="true"></i>
                    <span> Qualified (Reserve)</span>
                </div>
                <?php
            }
            else
            {
                $qlfd_cac = false;
                $participate = false;
                $options = '';
                $count_opt_cac_all = count($sports_list['computer_awareness_compt']['data']['normal']);
                $count_opt_cac = 0;

                if (in_array($sports_list['computer_awareness_compt']['data']['reserve'], $player_event))
                {
                    $reserve = 'checked';
                    $remove = true;
                }
                else
                {
                    $reserve = '';
                    $remove = false;
                }

                foreach ($sports_list['computer_awareness_compt']['data']['normal'] as $kk2 => $vv2)
                {
                    if (in_array($kk2, $player_event_qlfd))
                    {
                        $remove = true;
                        $participate = true;
                        $options .= '<option value="'.$kk2.'" selected disabled>'.$vv2.'</option>';

                        $count_opt_cac++;
                        $hidden .= '<input type="hidden" name="player_event[computer_awareness_compt][data][]" value="'.$kk2.'" />';
                    }
                    else if (in_array($kk2, $player_event))
                    {
                        $remove = true;
                        $participate = true;
                        $options .= '<option value="'.$kk2.'" selected>'.$vv2.'</option>';
                    }
                    else
                    {
                        $options .= '<option value="'.$kk2.'">'.$vv2.'</option>';
                    }
                }

                if ($count_opt_cac > 0)
                {
                    $hidden .= '<input type="hidden" name="player_event[computer_awareness_compt][status]" value="particp" />';
                }

                if ($remove && $count_opt_cac_all == $count_opt_cac)
                {
                    $remove_css = 'style="display:none;"';
                }
                else if ($remove || $count_opt_cac_all == $count_opt_cac)
                {
                    $remove_css = 'style=""';
                }
                else
                {
                    $remove_css = 'style="display:none;"';
                }
                ?>
                <div class="site_radio">
                    <?php
                    if ($count_opt_cac == 0)
                    {
                        ?>
                        <span class="custom_radio">
                            <input type="radio" name="player_event[computer_awareness_compt][status]" value="reserve" data-id="#player_event_computer_awareness_compt" <?php echo $reserve; ?> />
                            <label>Reserve</label>
                        </span>
                        <?php
                    }
                    ?>
                    <span class="custom_radio">
                        <input type="radio" name="player_event[computer_awareness_compt][status]" value="particp" data-id="#player_event_computer_awareness_compt" <?php echo $participate ? 'checked' : ''; ?> />
                        <label>Participating</label>
                    </span>
                </div>
                <div class="m_bt5" id="player_event_computer_awareness_compt_box" style="<?php echo $participate ? '' : 'display: none;'; ?>">
                    <select name="player_event[computer_awareness_compt][data][]" id="player_event_computer_awareness_compt" class="form-control mlsl" multiple="" <?php echo ($count_opt_cac == $count_opt_cac_all) ? 'disabled' : ''; ?>>
                        <?php echo $options; ?>
                    </select>
                </div>
                <div class="remove_selection m-t10">
                    <a href="javascript:;" class="btn btn-xs btn_text_white plain_red" id="de_select_tion3" <?php echo $remove_css ?>>Remove <i class="glyphicon glyphicon-remove btn_icon_plt" aria-hidden="true"></i></a>
                </div>
                <?php
            }
            ?>
        </div>

        <!-- Photography -->
        <div class="form-group">
            <label><?php echo $sports_list['photography']['display_as']; ?></label>
            <?php
            if (in_array($sports_list['photography']['data']['reserve'], $player_event_qlfd))
            {
                $qlfd_photo = true;
                $hidden .= '<input type="hidden" name="player_event[photography]" value="reserve" />';
                ?>
                <div>
                    <i class="fa fa-check-square-o" aria-hidden="true"></i>
                    <span> Qualified (Reserve)</span>
                </div>
                <?php
            }
            else if (in_array($sports_list['photography']['data']['normal'], $player_event_qlfd))
            {
                $qlfd_photo = true;
                $hidden .= '<input type="hidden" name="player_event[photography]" value="particp" />';
                ?>
                <div>
                    <i class="fa fa-check-square-o" aria-hidden="true"></i>
                    <span> Qualified (Participating)</span>
                </div>
                <?php
            }
            else
            {
                $qlfd_photo = false;
                $reserve = in_array($sports_list['photography']['data']['reserve'], $player_event)?'checked':'';
                $normal = in_array($sports_list['photography']['data']['normal'], $player_event)?'checked':'';
                $remove_css = $reserve == 'checked'||$normal == 'checked' ? '' : 'style="display:none;"';
                ?>
                <div class="site_radio">
                    <span class="custom_radio">
                        <input type="radio" name="player_event[photography]" value="reserve" <?php echo $reserve; ?> />
                        <label>Reserve</label>
                    </span>
                    <span class="custom_radio">
                        <input type="radio" name="player_event[photography]" value="particp" <?php echo $normal; ?> />
                        <label>Participating</label>
                    </span>
                </div>
                <div class="remove_selection m-t10">
                    <a href="javascript:;" class="btn btn-xs btn_text_white plain_red" id="de_select_tion4" <?php echo $remove_css ?>>Remove <i class="glyphicon glyphicon-remove btn_icon_plt" aria-hidden="true"></i></a>
                </div>
                <?php
            }
            ?>
        </div>

        <!-- Videography -->
        <div class="form-group">
            <label><?php echo $sports_list['videography']['display_as']; ?></label>
            <?php
            if (in_array($sports_list['videography']['data']['reserve'], $player_event_qlfd))
            {
                $qlfd_video = true;
                $hidden .= '<input type="hidden" name="player_event[videography]" value="reserve" />';
                ?>
                <div>
                    <i class="fa fa-check-square-o" aria-hidden="true"></i>
                    <span> Qualified (Reserve)</span>
                </div>
                <?php
            }
            else if (in_array($sports_list['videography']['data']['normal'], $player_event_qlfd))
            {
                $qlfd_video = true;
                $hidden .= '<input type="hidden" name="player_event[videography]" value="particp" />';
                ?>
                <div>
                    <i class="fa fa-check-square-o" aria-hidden="true"></i>
                    <span> Qualified (Participating)</span>
                </div>
                <?php
            }
            else
            {
                $qlfd_video = false;
                $reserve = in_array($sports_list['videography']['data']['reserve'], $player_event)?'checked':'';
                $normal = in_array($sports_list['videography']['data']['normal'], $player_event)?'checked':'';
                $remove_css = $reserve == 'checked'||$normal == 'checked' ? '' : 'style="display:none;"';
                ?>
                <div class="site_radio">
                    <span class="custom_radio">
                        <input type="radio" name="player_event[videography]" value="reserve" <?php echo $reserve; ?> />
                        <label>Reserve</label>
                    </span>
                    <span class="custom_radio">
                        <input type="radio" name="player_event[videography]" value="particp" <?php echo $normal; ?> />
                        <label>Participating</label>
                    </span>
                </div>
                <div class="remove_selection m-t10">
                    <a href="javascript:;" class="btn btn-xs btn_text_white plain_red" id="de_select_tion5" <?php echo $remove_css ?>>Remove <i class="glyphicon glyphicon-remove btn_icon_plt" aria-hidden="true"></i></a>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

    <div class="block_fieldset m-t10">
        <h3>Chest No.</h3>
        <!-- Scientific Aids to Investigation Competition -->
        <div class="form-group">
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                    <label><?php echo $sports_list['sai_compt']['display_as']; ?></label>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
                    <input type="text" class="form-control" placeholder="Enter Chest No." name="player_chest_no[sai_compt]" value="<?php echo array_key_exists('sai_compt',$p_extra) ? $p_extra['sai_compt'] : ''; ?>">
                </div>
            </div>
        </div>
        <!-- Anti Sabotage Check -->
        <div class="form-group">
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                    <label><?php echo $sports_list['anti_sabotage_check']['display_as']; ?></label>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
                    <input type="text" class="form-control" placeholder="Enter Chest No." name="player_chest_no[asc]" value="<?php echo array_key_exists('asc',$p_extra) ? $p_extra['asc'] : ''; ?>">
                </div>
            </div>
        </div>
        <!-- Computer Awareness Competition -->
        <div class="form-group">
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                    <label><?php echo $sports_list['computer_awareness_compt']['display_as']; ?></label>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
                    <input type="text" class="form-control" placeholder="Enter Chest No." name="player_chest_no[cac]" value="<?php echo array_key_exists('cac',$p_extra) ? $p_extra['cac'] : ''; ?>">
                </div>
            </div>
        </div>
        <!-- Photography -->
        <div class="form-group">
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                    <label><?php echo $sports_list['photography']['display_as']; ?></label>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
                    <input type="text" class="form-control" placeholder="Enter Chest No." name="player_chest_no[photo]" value="<?php echo array_key_exists('photo',$p_extra) ? $p_extra['photo'] : ''; ?>">
                </div>
            </div>
        </div>
        <!-- Videography -->
        <div class="form-group">
            <div class="row">
                <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
                    <label><?php echo $sports_list['videography']['display_as']; ?></label>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
                    <input type="text" class="form-control" placeholder="Enter Chest No." name="player_chest_no[video]" value="<?php echo array_key_exists('video',$p_extra) ? $p_extra['video'] : ''; ?>">
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="param1" value="<?php echo $event_id; ?>" />
    <input type="hidden" name="param2" value="<?php echo $user_id; ?>" />
    <input type="hidden" name="param3" value="<?php echo $p_id; ?>" />
    <?php echo $hidden; ?>
</form>
<script>
    <?php if ($qlfd_siac && $qlfd_asc && $qlfd_cac && $qlfd_photo && $qlfd_video) { ?>
        setTimeout(function(){
            $('body #Label_exampleModal').html('Tournament Details')
            $('body #Footer_exampleModal_1').attr('disabled', true)
        },0)
    <?php } ?>
    $('input[type="radio"]').off('change').change(function() {
        var rsrv = $(this)
        var rsrvVal = rsrv.val()
        var id = rsrv.attr('data-id')
        if (id && $(id).length) {
            $(id+'_box').hide()

            if ($(id+'_chosen.chosen-container.chosen-container-multi').length) {
                $(id).chosen('destroy')
            }
            if (rsrvVal == 'particp') {
                $(id+'_box').show()
                $(id).chosen('destroy').chosen()
            }
        }

        var rsrv_name = rsrv.attr('name')

        if (rsrv_name == 'player_event[sai_compt][status]') {
            $('#de_select_tion1').show()
        } else if (rsrv_name == 'player_event[anti_sabotage_check][status]') {
            $('#de_select_tion2').show()
        } else if (rsrv_name == 'player_event[computer_awareness_compt][status]') {
            $('#de_select_tion3').show()
        } else if (rsrv_name == 'player_event[photography]') {
            $('#de_select_tion4').show()
        } else if (rsrv_name == 'player_event[videography]') {
            $('#de_select_tion5').show()
        }
    });
    $('#player_event_sai_compt').off('change').change(function(e) {
        $('#de_select_tion1').show()
        var sia = $(this)
        var vl = sia.val()
        if (vl && vl.length) {
            var founda = false
            var foundb = false
            var foundc = false
            sia.find('option[selected][disabled]').each(function(index2, el2) {
                vl.push($(el2).val())
            });
            $.each(vl, function(index, val) {
                if (sia.find('optgroup:nth-child(1)>option[value="'+val+'"]').length) {
                    founda = true
                    return
                }
                if (sia.find('optgroup:nth-child(2)>option[value="'+val+'"]').length) {
                    foundb = true
                    return
                }
                if (sia.find('optgroup:nth-child(3)>option[value="'+val+'"]').length) {
                    foundc = true
                    return
                }
            });
            if ((founda && foundb) || (founda && foundc) || (foundb && foundc)) {
                ALSP.f.fade_msg('Select option either from Team A or Team B or Team C','error');
            }
        }
    });
    /*Show*/
    $('#player_event_anti_sabotage_check').off('change').change(function() {
        $('#de_select_tion2').show()
    });
    $('#player_event_computer_awareness_compt').off('change').change(function() {
        $('#de_select_tion3').show()
    });
    /*Hide*/
    $('#de_select_tion1').off('click').click(function() {
        $('[name="player_event[sai_compt][status]"]').attr('checked',false)
        $('#player_event_sai_compt_box').hide()
        $('#player_event_sai_compt').val('').trigger('chosen:updated')
        $(this).hide()
    });
    $('#de_select_tion2').off('click').click(function() {
        $('[name="player_event[anti_sabotage_check][status]"]').attr('checked',false)
        $('#player_event_anti_sabotage_check_box').hide()
        $('#player_event_anti_sabotage_check').val('').trigger('chosen:updated')
        $(this).hide()
    });
    $('#de_select_tion3').off('click').click(function() {
        $('[name="player_event[computer_awareness_compt][status]"]').attr('checked',false)
        $('#player_event_computer_awareness_compt_box').hide()
        $('#player_event_computer_awareness_compt').val('').trigger('chosen:updated')
        $(this).hide()
    });
    $('#de_select_tion4').off('click').click(function() {
        $('[name="player_event[photography]"]').attr('checked',false)
        $(this).hide()
    });
    $('#de_select_tion5').off('click').click(function() {
        $('[name="player_event[videography]"]').attr('checked',false)
        $(this).hide()
    });
</script>
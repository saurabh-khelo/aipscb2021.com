<form class="admin_form" id="updt_crnt_ctgr_set">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="form-group">
                <div class="row">
                    <label class="col-lg-4 text-right">
                        <span style="color:red;font-size: 15px;">* </span> Player Name
                    </label>
                    <div class="col-lg-6 text-left"><input type="text" name="player_name" id="player_name" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>"></div>
                </div>
            </div>

            <div class="form-group">
                <div class="row">
                    <label class="col-lg-4 text-right">
                        <span style="color:red;font-size: 15px;">* </span> Gender
                    </label>
                    <div class="col-lg-6 text-left">
                     <input type="hidden" name="player_gender_final" value="<?php echo $p_gender; ?>">
                     <label><input <?php if($qualify_or_participated){echo 'disabled';} ?> type="radio" name="player_gender" value="1" <?php if ($p_gender==1) {echo'checked';} ?> /> Male </label>
                     <label><input <?php if($qualify_or_participated){echo 'disabled';} ?> type="radio" name="player_gender" value="2" <?php if ($p_gender==2) {echo'checked';} ?> /> Female </label>
                 </div>
             </div>
            </div>

            <?php
            $gender = $p_gender=='1' ? 'Men' : 'Women';
            $player_event = explode('|', $p_evnt_slctd);
            $player_qualify_event = explode('|', $p_evnt_qlfd);
            ?>

            <!-- Wrestling -->
            <?php
            if (array_key_exists('wrestling',$sports_list))
            {
                if (count($sports_list['wrestling']['data'][$gender])>0)
                {
                    $wrestling = $sports_list['wrestling']['data'][$gender];

                    echo '<div id="box__wrestling_fs" style="margin-bottom: 25px;">';
                    if (isset($wrestling[0]))
                    {
                        ?>
                        <div class="form-group">
                            <div class="row">
                                <label class="col-lg-4 text-right">
                                    <?php echo $sports_list['wrestling']['display_as']; ?> <br> (Free Style)
                                </label>
                                <div class="col-lg-6 text-left">
                                    <?php 
                                    $flagwrestling=0;
                                    $textwrestling="";
                                     foreach ($wrestling[0]['description'] as $wl_key => $wl_txt)
                                     {
                                         if (in_array($wl_key,$player_qualify_event))
                                         {
                                             
                                             $flagwrestling=1;
                                             $textwrestling=$wl_txt;break;
                                         }
                                     }

                                    ?>
                                    <?php  if($flagwrestling==0){  ?>

                                    <select name="player_event[wrestling][free_style]" id="player_event_wrestling_free_style" class="form-control mlsl">
                                        <option value=""></option>
                                        <?php
                                        foreach ($wrestling[0]['description'] as $w_key => $w_txt)
                                        {
                                            if (in_array($w_key,$player_event))
                                            {
                                                echo '<option value="'.$w_key.'" selected>'.$w_txt.'</option>';
                                            }
                                            else
                                            {
                                                echo '<option value="'.$w_key.'">'.$w_txt.'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php } else { echo $textwrestling; } ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    echo '</div>';

                    echo '<div id="box__wrestling_gc" style="margin-bottom: 25px;">';
                    if (isset($wrestling[1]))
                    {
                        ?>
                        <div class="form-group">
                            <div class="row">
                                <label class="col-lg-4 text-right">
                                    <?php echo $sports_list['wrestling']['display_as']; ?> <br> (Greco Roman)
                                </label>
                                <div class="col-lg-6 text-left">
                                    <?php 
                                    $flagwrestlinggrc=0;
                                    $textwrestlinggrc="";
                                     foreach ($wrestling[1]['description'] as $wl_key => $wl_txt)
                                     {
                                         if (in_array($wl_key,$player_qualify_event))
                                         {
                                             
                                             $flagwrestlinggrc=1;
                                             $textwrestlinggrc=$wl_txt;break;
                                         }
                                     }

                                    ?>
                                    <?php  if($flagwrestlinggrc==0){  ?>
                                    <select name="player_event[wrestling][greco_roman]" id="player_event_wrestling_greco_roman" class="form-control mlsl">
                                        <option value=""></option>
                                        <?php
                                        foreach ($wrestling[1]['description'] as $w_key => $w_txt)
                                        {
                                            if (in_array($w_key,$player_event))
                                            {
                                                echo '<option value="'.$w_key.'" selected>'.$w_txt.'</option>';
                                            }
                                            else
                                            {
                                                echo '<option value="'.$w_key.'">'.$w_txt.'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                    <?php } else { echo $textwrestlinggrc; } ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    echo '</div>';
                }
            }
            ?>
            <!-- Weight Lifting -->
            <?php
            if (array_key_exists('weight_lifting',$sports_list))
            {
                if (count($sports_list['weight_lifting']['data'][$gender])>0)
                {
                    $weight_lifting = $sports_list['weight_lifting']['data'][$gender][0];
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-4 text-right">
                                <?php echo $sports_list['weight_lifting']['display_as']; ?> 
                            </label>
                            <div class="col-lg-6 text-left">

                                <?php 
                                $flagweightlifting=0;
                                $textweightlifting="";
                                 foreach ($weight_lifting['description'] as $wl_key => $wl_txt)
                                 {
                                     if (in_array($wl_key,$player_qualify_event))
                                     {
                                         
                                         $flagweightlifting=1;
                                         $textweightlifting=$wl_txt;break;
                                     }
                                 }

                                ?>
                                <?php  if($flagweightlifting==0){  ?>

                                <select name="player_event[weight_lifting]" id="player_event_weight_lifting" class="form-control mlsl">
                                    <option value=""></option>
                                    <?php
                                    foreach ($weight_lifting['description'] as $wl_key => $wl_txt)
                                    {
                                        if (in_array($wl_key,$player_event))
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
                                <?php } else { echo $textweightlifting; } ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            <!-- Boxing -->
            <?php
            if (array_key_exists('boxing',$sports_list))
            {
                if (count($sports_list['boxing']['data'][$gender])>0)
                {
                    $boxing = $sports_list['boxing']['data'][$gender][0];
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-4 text-right">
                                <?php echo $sports_list['boxing']['display_as']; ?> 
                            </label>
                            <div class="col-lg-6 text-left">
                                <?php 
                                $flagboxing=0;
                                $textboxing="";
                                 foreach ($boxing['description'] as $wl_key => $wl_txt)
                                 {
                                     if (in_array($wl_key,$player_qualify_event))
                                     {
                                         
                                         $flagboxing=1;
                                         $textboxing=$wl_txt;break;
                                     }
                                 }

                                ?>
                                <?php  if($flagboxing==0){  ?>
                                <select name="player_event[boxing]" id="player_event_boxing" class="form-control mlsl">
                                    <option value=""></option>
                                    <?php
                                    foreach ($boxing['description'] as $wl_key => $wl_txt)
                                    {
                                        if (in_array($wl_key,$player_event))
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
                                <?php } else { echo $textboxing; } ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            <!-- Kabaddi -->
            <?php
            $kabaddi = in_array('kabaddi_cls_w18',$player_event) ? true : false;
            ?>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-4"></div>
                    <div class="col-lg-6 text-left">
                        <label class="pull-left">
                            <?php 
                            $flagkabaddi=0;
                            $textkabaddi="";
                           
                            
                             if (in_array('kabaddi_cls_w18',$player_qualify_event))
                             {

                                $flagkabaddi=1;
                                $textkabaddi='Kabaddi';
                             }
                         

                            ?>
                            <?php  if($flagkabaddi==0){  ?>
                            <?php if ($kabaddi) { ?>
                                <input type="checkbox" name="player_event[kabaddi]" value="yes" checked />
                                <span> Selected in Kabaddi</span>
                            <?php } else { ?>
                                <input type="checkbox" name="player_event[kabaddi]" value="yes" />
                                <span> Select to Add in Kabaddi</span>
                            <?php } ?>
                        </label>
                        <?php } else { echo $textkabaddi; } ?>
                    </div>
                </div>
            </div>
            <!-- Body Building -->
            <div id="box__body_building" style="margin-bottom: 25px;">
            <?php
            if (array_key_exists('body_building',$sports_list))
            {
                if (count($sports_list['body_building']['data'][$gender])>0)
                {
                    $body_building = $sports_list['body_building']['data'][$gender][0];
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-4 text-right">
                                <?php echo $sports_list['body_building']['display_as']; ?> 
                            </label>
                            <div class="col-lg-6 text-left">
                                <?php 
                                $flagbody_building=0;
                                $textbody_building="";
                                 foreach ($body_building['description'] as $wl_key => $wl_txt)
                                 {
                                     if (in_array($wl_key,$player_qualify_event))
                                     {
                                         
                                         $flagbody_building=1;
                                         $textbody_building=$wl_txt;break;
                                     }
                                 }

                                ?>
                                <?php  if($flagbody_building==0){  ?>
                                <select name="player_event[body_building]" id="player_event_body_building" class="form-control mlsl">
                                    <option value=""></option>
                                    <?php
                                    foreach ($body_building['description'] as $wl_key => $wl_txt)
                                    {
                                        if (in_array($wl_key,$player_event))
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
                                <?php } else { echo $textbody_building; } ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            </div>
        </div>
    </div>
    <input type="hidden" name="param1" value="<?php echo $event_id; ?>" />
    <input type="hidden" name="param2" value="<?php echo $user_id; ?>" />
    <input type="hidden" name="param3" value="<?php echo $p_id; ?>" />
</form>
<script>
    $(function() {
        var wr_m_fs = <?php echo json_encode($sports_list['wrestling']['data']['Men'][0]['description']); ?>;
        var wr_m_gr = <?php echo json_encode($sports_list['wrestling']['data']['Men'][1]['description']); ?>;
        var wr_f_fs = <?php echo json_encode($sports_list['wrestling']['data']['Women'][0]['description']); ?>;
        var wl_m = <?php echo json_encode($sports_list['weight_lifting']['data']['Men'][0]['description']); ?>;
        var wl_f = <?php echo json_encode($sports_list['weight_lifting']['data']['Women'][0]['description']); ?>;
        var bx_m = <?php echo json_encode($sports_list['boxing']['data']['Men'][0]['description']); ?>;
        var bx_f = <?php echo json_encode($sports_list['boxing']['data']['Women'][0]['description']); ?>;
        var bb_m = <?php echo json_encode($sports_list['body_building']['data']['Men'][0]['description']); ?>;
        var makeOption = function (obj) {
            var optAry = ['<option value=""></option>']
            for (k in obj) {
                optAry.push('<option value="'+k+'">'+obj[k]+'</option>')
            }
            var opt = optAry.join('')
            return opt
        };
        var openToTop = function(id){
            var openToTop = ['player_event_body_building'];
            var config = (openToTop.indexOf(id) === -1) 
            ? { 'top': '100%', "bottom": "auto", "border-top": "0px" }
            : { 'top': 'auto', "bottom": "100%", "border-top": "1px solid #aaa" };
            $('.chosen-drop').css(config);
        }

        $('#updt_crnt_ctgr_set input[type="radio"][name="player_gender"]').change(function() {
            var val = $(this).val()
            if (val == 1) {
                $('#box__body_building').html(
                    '<div class="form-group"><div class="row"><label class="col-lg-4 text-right">Body Building</label><div class="col-lg-6 text-left"><select name="player_event[body_building]" id="player_event_body_building" class="form-control mlsl">'
                    +makeOption(bb_m)+
                    '</select></div></div></div>'
                    )
                $('#box__wrestling_gc').html(
                    '<div class="form-group"><div class="row"><label class="col-lg-4 text-right">Wrestling <br> (Greco Roman)</label><div class="col-lg-6 text-left"><select name="player_event[wrestling][greco_roman]" id="player_event_wrestling_greco_roman" class="form-control mlsl">'
                    +makeOption(wr_m_gr)+
                    '</select></div></div></div>'
                    )
                $('#player_event_body_building,#player_event_wrestling_greco_roman').chosen({allow_single_deselect: true})
                $('#player_event_boxing').html(makeOption(bx_m)).trigger('chosen:updated')
                $('#player_event_weight_lifting').html(makeOption(wl_m)).trigger('chosen:updated')
                $('#player_event_wrestling_free_style').html(makeOption(wr_m_fs)).trigger('chosen:updated')
            } else if (val == 2) {
                $('#box__body_building,#box__wrestling_gc').html('')
                $('#player_event_boxing').html(makeOption(bx_f)).trigger('chosen:updated')
                $('#player_event_weight_lifting').html(makeOption(wl_f)).trigger('chosen:updated')
                $('#player_event_wrestling_free_style').html(makeOption(wr_f_fs)).trigger('chosen:updated')
            }

            var kabaddi = $('input[type="checkbox"][name="player_event[kabaddi]"]')
            kabaddi.prop('checked', false).siblings('span').html('Select to Add in Kabaddi')
        });

        $('body').on('chosen:showing_dropdown', '#updt_crnt_ctgr_set select', function() {
            openToTop($(this).attr('id'))
        });
    });
</script>
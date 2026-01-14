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
         //  print_r($player_qualify_event);
            ?>
     
            <!-- Judo -->
            <?php
            if (array_key_exists('judo',$sports_list))
            {
                if (count($sports_list['judo']['data'][$gender])>0)
                {
                    $judo = $sports_list['judo']['data'][$gender][0];
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-4 text-right">
                                <?php echo $sports_list['judo']['display_as']; ?> 
                            </label>
                            <div class="col-lg-6 text-left">
                                <?php 
                                $flagjudo=0;
                                $textjudo="";
                                 foreach ($judo['description'] as $wl_key => $wl_txt)
                                 {
                                     if (in_array($wl_key,$player_qualify_event))
                                     {
                                         
                                         $flagjudo=1;
                                         $textjudo=$wl_txt;break;
                                     }
                                 }

                                ?>
                                <?php  if($flagjudo==0){  ?>
                                <select name="player_event[judo]" id="player_event_weight_lifting" class="form-control mlsl">
                                    <option value=""></option>
                                    <?php
                                    foreach ($judo['description'] as $wl_key => $wl_txt)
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
                            <?php } else { echo $textjudo; } ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            <!-- wushu -->
            <?php
            if (array_key_exists('wushu',$sports_list))
            {
                if (count($sports_list['wushu']['data'][$gender])>0)
                {
                    $wushu = $sports_list['wushu']['data'][$gender][0];
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-4 text-right">
                                <?php echo $sports_list['wushu']['display_as']; ?> 
                            </label>
                            <div class="col-lg-6 text-left">
                                <?php 
                                $flagwushu=0;
                                $textwushu="";
                                 foreach ($wushu['description'] as $wl_key => $wl_txt)
                                 {
                                     if (in_array($wl_key,$player_qualify_event))
                                     {
                                         
                                         $flagwushu=1;
                                         $textwushu=$wl_txt;break;
                                     }
                                 }

                                ?> 
                                <?php  if($flagwushu==0){  ?>
                                <select name="player_event[wushu]" id="player_event_boxing" class="form-control mlsl">
                                    <option value=""></option>
                                    <?php
                                    foreach ($wushu['description'] as $wl_key => $wl_txt)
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
                                <?php  }else { echo $textwushu ;} ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            <!-- taekwondo -->
            <?php
            if (array_key_exists('taekwondo',$sports_list))
            {
                if (count($sports_list['taekwondo']['data'][$gender])>0)
                {
                    $taekwondo = $sports_list['taekwondo']['data'][$gender][0];
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-4 text-right">
                                <?php echo $sports_list['taekwondo']['display_as']; ?> 
                            </label>                            
                            <div class="col-lg-6 text-left">
                               <?php 
                               $flagtaek=0;
                               $texttaek="";
                                foreach ($taekwondo['description'] as $wl_key => $wl_txt)
                                {
                                    if (in_array($wl_key,$player_qualify_event))
                                    {
                                        
                                        $flagtaek=1;
                                        $texttaek=$wl_txt;break;
                                    }
                                }

                               ?> 
                               <?php  if($flagtaek==0){  ?>

                                

                                <select  name="player_event[taekwondo]" id="player_event_taekwondo" class="form-control mlsl">
                                    <option value=""></option>
                                    <?php
                                    foreach ($taekwondo['description'] as $wl_key => $wl_txt)
                                    {
                                        if (in_array($wl_key,$player_event))
                                        {
                                            echo '<option  value="'.$wl_key.'" selected>'.$wl_txt.'</option>';
                                        }
                                        else
                                        {
                                            echo '<option value="'.$wl_key.'">'.$wl_txt.'</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            <?php  }else { echo $texttaek ;} ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
            <!-- Gymnastics -->
     
           
            <div id="box__body_building" style="margin-bottom: 25px;">
                
            <?php

            if (array_key_exists('gymnastics',$sports_list))
            {
                if (count($sports_list['gymnastics']['data'][$gender])>0)
                {
                    $gymnastics = $sports_list['gymnastics']['data'][$gender][0];
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-4 text-right">
                                <?php echo $sports_list['gymnastics']['display_as']; ?> 
                            </label>
                            <div class="col-lg-6 text-left">
                                <?php 
                                $flaggymnastics=0;
                                $textgymnastics="";
                                 // foreach ($gymnastics['description'] as $wl_key => $wl_txt)
                                 // {
                                 //     if (in_array($wl_key,$player_qualify_event))
                                 //     {
                                         
                                 //         $flaggymnastics=1;
                                 //         $textgymnastics=$wl_txt;

                                    
                                ?>

                                <select name="player_event[gymnastics][]" id="player_event_gymnastics" class="form-control mlsl" multiple="">
                                    <option value=""></option>
                                    <?php
                                    foreach ($gymnastics['description'] as $wl_key => $wl_txt)
                                    {
                                        if (in_array($wl_key,$player_event) && ! in_array($wl_key,$player_qualify_event))
                                        {
                                            echo '<option value="'.$wl_key.'" selected>'.$wl_txt.'</option>';
                                        } 
                                        else if (in_array($wl_key,$player_event) && in_array($wl_key,$player_qualify_event))
                                        {
                                          echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';  
                                        }
                                        else
                                        {
                                            echo '<option value="'.$wl_key.'">'.$wl_txt.'</option>';
                                        }
                                    }
                                    ?>
                                </select>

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
        var wr_m_fs = <?php echo json_encode($sports_list['taekwondo']['data']['Men'][0]['description']); ?>;
     
        var wr_f_fs = <?php echo json_encode($sports_list['taekwondo']['data']['Women'][0]['description']); ?>;
        var wl_m = <?php echo json_encode($sports_list['judo']['data']['Men'][0]['description']); ?>;
        var wl_f = <?php echo json_encode($sports_list['judo']['data']['Women'][0]['description']); ?>;
        var bx_m = <?php echo json_encode($sports_list['wushu']['data']['Men'][0]['description']); ?>;
        var bx_f = <?php echo json_encode($sports_list['wushu']['data']['Women'][0]['description']); ?>;
        var bb_m = <?php echo json_encode($sports_list['gymnastics']['data']['Men'][0]['description']); ?>;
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
                    '<div class="form-group"><div class="row"><label class="col-lg-4 text-right">Gymnastics</label><div class="col-lg-6 text-left"><select name="player_event[gymnastics][]" id="player_event_body_building" class="form-control mlsl" multiple="">'
                    +makeOption(bb_m)+
                    '</select></div></div></div>'
                    )
               
                $('#player_event_body_building,#player_event_wrestling_greco_roman').chosen({allow_single_deselect: true})
                $('#player_event_boxing').html(makeOption(bx_m)).trigger('chosen:updated')
                $('#player_event_weight_lifting').html(makeOption(wl_m)).trigger('chosen:updated')
                $('#player_event_taekwondo').html(makeOption(wl_f)).trigger('chosen:updated')
                $('#player_event_wrestling_free_style').html(makeOption(wr_m_fs)).trigger('chosen:updated')
            } else if (val == 2) {
                $('#box__body_building,#box__wrestling_gc').html('')
                $('#player_event_boxing').html(makeOption(bx_f)).trigger('chosen:updated')
                $('#player_event_weight_lifting').html(makeOption(wl_f)).trigger('chosen:updated')
                $('#player_event_taekwondo').html(makeOption(wl_f)).trigger('chosen:updated')
                $('#player_event_wrestling_free_style').html(makeOption(wr_f_fs)).trigger('chosen:updated')
            }

            
        });

        $('body').on('chosen:showing_dropdown', '#updt_crnt_ctgr_set select', function() {
            openToTop($(this).attr('id'))
        });
    });
</script>
<script>
    $path = '<?php echo base_url(); ?>';
    $('head')
    .append($('<link>',{
            rel:'stylesheet',
            href:$path+'assets/css/bootstrap-multiselect.css'
        }))
    .append($('<script>',{
            src:$path+'assets/js/bootstrap-multiselect.min.js'
        }))
</script>
<form class="admin_form" id="updt_crnt_ctgr_set" style="padding:0px 15px">
    <div class="form-group">
        <div class="row">
            <label class="col-lg-12">
                Player Name <span style="color:red;font-size: 15px;">* </span>
            </label>
            <div class="col-lg-12">
                <input type="text" name="player_name" id="player_name" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>" />
            </div>
        </div>
    </div>
    <div class="form-group" style="margin-bottom:12px">
        <div class="row">
            <label class="col-lg-2">
                Gender <span style="color:red;font-size: 15px;">* </span>
            </label>
            <div class="col-lg-6 text-left">
                <input type="hidden" name="player_gender_final" value="<?php echo $p_gender; ?>">
                <label><input <?php if($qualify_or_participated){echo 'disabled';} ?> type="radio" name="player_gender" value="1" <?php if ($p_gender==1) {echo'checked';} ?> /> Male </label>
                <label style="margin-left: 1rem;"><input <?php if($qualify_or_participated){echo 'disabled';} ?> type="radio" name="player_gender" value="2" <?php if ($p_gender==2) {echo'checked';} ?> /> Female </label>
            </div>
        </div>
    </div>

    <?php
    $gender = $p_gender=='1' ? 'Men' : 'Women';
    $player_event = explode('|', $p_evnt_slctd);
    $player_qualify_event = explode('|', $p_evnt_qlfd);
    /*** array type sports array **/
    $multi_categories_sports = get_multi_categories_selection_sport_list();
    $event_entryFormTemplate = get_entry_form_template_by_event_id($event_id);

    if(!empty($sports_list)){
        $sport_list_qlfd = '';
        foreach($sports_list as $sport_details){

            $this->config->load("sports/".$sport_details->sport_db_name);
            //$get_sport_category = $this->config->item($sport_details->sport_db_name);
            /** Manage shooting aipdm **/
            if($sport_details->sport_db_name=="pistol_shooting" && $event_entryFormTemplate=="shooting_aipdm_cluster"){

                $get_sport_category = $this->config->item("pistol_shooting_aipdm");
            } else {
                /***End Manage shooting aipdm **/
                $get_sport_category = $this->config->item($sport_details->sport_db_name);
            }
            if(count($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender])>0)
            {   
                $sport_pattern_type = $get_sport_category[$sport_details->sport_type]['type_0']['sport_patten'];  
  
                if($sport_pattern_type==2){ 

                $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender];

                foreach($category_list as $cat_key => $cat_value){

                    if(is_array($cat_value)){ ?>

                        <div class="form-group">
                            <div class="row">
                                <label class="col-lg-12"> <?php echo $cat_value['title']; ?></label>
                                <div class="col-lg-12">
                                    <select name="player_event[<?=$sport_details->sport_db_name?>][<?=$cat_key?>]<?php if(in_array($sport_details->sport_db_name,$multi_categories_sports)){ echo "[]"; } ?>" id="player_event_<?=$cat_key?>" class="form-control <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo 'mlsl'; } ?>" <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo "multiple"; } ?> >
                                    <?php if(!(in_array($sport_details->sport_db_name,$multi_categories_sports))){ ?> <option value=""></option> <?php } 

                                        /*** create categories array for both m/f **/
                                        $category_list_men = isset($get_sport_category[$sport_details->sport_type]['type_0']['data']['Men'][$cat_key]['description'])?$get_sport_category[$sport_details->sport_type]['type_0']['data']['Men'][$cat_key]['description']:'';

                                        $category_list_women = isset($get_sport_category[$sport_details->sport_type]['type_0']['data']['Women'][$cat_key]['description']) ? $get_sport_category[$sport_details->sport_type]['type_0']['data']['Women'][$cat_key]['description']:'';

                                        if(!empty($category_list_men)){
                                            $category_list_men_arr[$cat_key] = $category_list_men;
                                        }else {
                                            $category_list_men_arr[$cat_key] = array();
                                        }

                                        if(!empty($category_list_women)){
                                            $category_list_women_arr[$cat_key] = $category_list_women;
                                        }else {
                                            $category_list_women_arr[$cat_key] = array();
                                        }
                                        
                                         /*** get sports name ***/
                                        $sports_in_event[] = $cat_key;
                                    
                                        foreach ($cat_value['description'] as $wl_key => $wl_txt)
                                        { 
                                            if (in_array($wl_key,$player_qualify_event))
                                            { 
                                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';

                                                if(in_array($sport_details->sport_db_name,$multi_categories_sports)){
                                                    $sport_list_qlfd .= "<input type='hidden' name='player_event[".$sport_details->sport_db_name."][]' value='".$wl_key."' />";
                                                } else {
                                                    $sport_list_qlfd .= "<input type='hidden' name='player_event[".$sport_details->sport_db_name."]' value='".$wl_key."' />";
                                                }
                                                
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
                                </div>
                            </div>
                        </div>
                <?php } else { 
                        /*** create categories array for both m/f **/
                        $category_list_men = isset($get_sport_category[$sport_details->sport_type]['type_0']['data']['Men'])?$get_sport_category[$sport_details->sport_type]['type_0']['data']['Men']:'';
                        $category_list_women = isset($get_sport_category[$sport_details->sport_type]['type_0']['data']['Women'])?$get_sport_category[$sport_details->sport_type]['type_0']['data']['Women']:'';

                        if(!empty($category_list_men)){
                            $category_list_men_arr[$sport_details->sport_db_name] = $category_list_men;
                        }else{
                            $category_list_men_arr[$sport_details->sport_db_name] = array();
                        }
                        if(!empty($category_list_women)){
                        $category_list_women_arr[$sport_details->sport_db_name] = $category_list_women;
                        }else{
                            $category_list_women_arr[$sport_details->sport_db_name] = array();
                        }

                        /*** get sports name ***/
                        $sports_in_event[] = $sport_details->sport_db_name; ?>
                        <div class="form-group">
                            <div class="row">
                                <label class="col-lg-4 text-right">
                                    <?php echo $get_sport_category[$sport_details->sport_type]['type_0']['display_as']; ?>
                                </label>
                                <div class="col-lg-6 text-left">
                                    <select name="player_event[<?=$sport_details->sport_db_name?>]<?php if(in_array($sport_details->sport_db_name,$multi_categories_sports)){ echo "[]"; } ?>" id="player_event_<?= $sport_details->sport_db_name;?>" class="form-control <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo 'mlsl'; } ?>" <?php if(in_array($sport_details->sport_db_name,$multi_categories_sports)){ echo "multiple";} ?> >
                                        <?php if(!(in_array($sport_details->sport_db_name,$multi_categories_sports))){ ?><option value=""></option> <?php } ?>
                                        <?php
                                        foreach ($category_list as $wl_key => $wl_txt)
                                        { 
                                            if (in_array($wl_key,$player_qualify_event))
                                            { 
                                                echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';

                                                if(in_array($sport_details->sport_db_name,$multi_categories_sports)){
                                                    $sport_list_qlfd .= "<input type='hidden' name='player_event[".$sport_details->sport_db_name."][]' value='".$wl_key."' />";
                                                } else {
                                                    $sport_list_qlfd .= "<input type='hidden' name='player_event[".$sport_details->sport_db_name."]' value='".$wl_key."' />";
                                                }
                                                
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
                                </div>
                            </div>
                        </div>
                       <?php break;
                    }
                }
            }
        }

        echo $sport_list_qlfd;
    }
}
 ?>

    <input type="hidden" name="param1" value="<?php echo $event_id; ?>" />
    <input type="hidden" name="param2" value="<?php echo $user_id; ?>" />
    <input type="hidden" name="param3" value="<?php echo $p_id; ?>" />
</form>
<script>
    $(function(){
        $('.mlsl').trigger('chosen:updated')
    });
    <?php if(count($player_qualify_event) == get_type_2_sport_categories_list_by_EventId($event_id)) { ?>
    setTimeout(function(){
        $('body #Label_exampleModal').html('Tournament Details')
        $('body #Footer_exampleModal_1').attr('disabled', true)
    },0)
    <?php }  ?>

    $(function() {

        var data_men = <?php echo json_encode($category_list_men_arr); ?>;
        var data_women = <?php echo json_encode($category_list_women_arr); ?>;
        var sport_men_categories =[];
        var sport_women_categories =[];

        $.each(data_men, function (i,v) { 
            var ll = JSON.stringify(v);
            sport_men_categories[i] =v;
         
        });
        $.each(data_women, function (i,v) { 
            var ll = JSON.stringify(v);
            sport_women_categories[i] =v;
           
        });
        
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

            /** Reset optgroup sport type dropdown and if categories for male and female  **/
            var val = $(this).val()
            if (val == 1) {
               
               var sports_list = <?php echo json_encode($sports_in_event); ?>; 
                                   
                $.each(sports_list, function(key,val) {  
                           
                    $('#player_event_'+val).html(makeOption(sport_men_categories[val])).trigger('chosen:updated')    
                }); 

            } else if (val == 2) {
                
                var sports_list = <?php echo json_encode($sports_in_event); ?>; 
                 
                $.each(sports_list, function(key,val) { 
                       
                    $('#player_event_'+val).html(makeOption(sport_women_categories[val])).trigger('chosen:updated')        
                });
            }

        });

        $('body').on('chosen:showing_dropdown', '#updt_crnt_ctgr_set select', function() {
            openToTop($(this).attr('id'))
        });
    });
</script>
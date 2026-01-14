<style>
    #player_event_taekwondo_chosen{
        display:none !important;
    }
</style>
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
            <div class="col-lg-12 text-left">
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

    if(!empty($sports_list)){
        $sport_list_qlfd = '';
        foreach($sports_list as $sport_details){

            $this->config->load("sports/".$sport_details->sport_db_name);
            $get_sport_category = $this->config->item($sport_details->sport_db_name);
            if(count($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender])>0)
            {   
                $sport_pattern_type = $get_sport_category[$sport_details->sport_type]['type_0']['sport_patten'];  
                /*** For Fencing Sport **/
                if($sport_details->sport_db_name=="fencing"){ 
                    /*** get sports name ***/
                    $sports_in_event[] = $sport_details->sport_db_name; 
                    $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender]; ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-12"><?= $get_sport_category[$sport_details->sport_type]['type_0']['display_as']; ?></label>
                            <div class="col-lg-12">
                            <select name="player_event[<?=$sport_details->sport_db_name?>]<?php if(in_array($sport_details->sport_db_name,$multi_categories_sports)){ echo "[]"; } ?>" class="form-control <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo ''; } ?>" id="player_event_<?=$sport_details->sport_db_name?>" <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo "multiple"; } ?> >

                        <?php foreach($category_list as $cat_key => $cat_value){ 

                                echo '<optgroup label="'.$cat_value['title'].'">';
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

                                        } else if (in_array($wl_key,$player_event))
                                        {
                                            echo '<option value="'.$wl_key.'" selected>'.$wl_txt.'</option>';
                                        }
                                        else
                                        {
                                            echo '<option value="'.$wl_key.'">'.$wl_txt.'</option>';
                                        }
                                    }
                                echo '</optgroup>';

                       } ?>
                           </select>
                       </div>
                   </div>
               </div>

                <?php }
                /*** For Karate Sport **/
                else if($sport_details->sport_db_name=="karate"){ 
                    /*** get sports name ***/
                    $sports_in_event[] = $sport_details->sport_db_name; 
                    $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender]; ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-lg-12">
                                <?= $get_sport_category[$sport_details->sport_type]['type_0']['display_as']; ?></label>
                            <div class="col-lg-12">    
                            <select name="player_event[<?=$sport_details->sport_db_name?>]<?php if(in_array($sport_details->sport_db_name,$multi_categories_sports)){ echo "[]"; } ?>" class="form-control <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo ''; } ?>" id="player_event_<?=$sport_details->sport_db_name?>" <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo "multiple"; } ?> >

                        <?php $i=1; $get_class = "addremove_option_".$i;
                        foreach($category_list as $cat_key => $cat_value){ 

                                echo '<optgroup label="'.$cat_value['title'].' Individual" class="karate_individual_category_'.$i.'" >';
                                    foreach ($cat_value['description'] as $wl_key => $wl_txt)
                                    {   
                                        if($wl_key=="kumite_team_m" || $wl_key=="kumite_team_w" || $wl_key=="kata_team_m" || $wl_key=="kata_team_w"){

                                            $get_class = "";
                                            echo '<optgroup label="'.$cat_value['title'].' Team">';
                                        }else if($i==1) {

                                            $get_class = "addremove_option_".$i;
                                        }else {
                                            $get_class = "";
                                        }

                                        if (in_array($wl_key,$player_qualify_event))
                                        {
                                            echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';
                                            if(in_array($sport_details->sport_db_name,$multi_categories_sports)){
                                                    $sport_list_qlfd .= "<input type='hidden' name='player_event[".$sport_details->sport_db_name."][]' value='".$wl_key."' />";
                                            } else {
                                                $sport_list_qlfd .= "<input type='hidden' name='player_event[".$sport_details->sport_db_name."]' value='".$wl_key."' />";
                                            }

                                        } else if (in_array($wl_key,$player_event))
                                        {
                                            echo '<option value="'.$wl_key.'" selected>'.$wl_txt.'</option>';
                                        }
                                        else
                                        {
                                            echo '<option class="'.$get_class.'" value="'.$wl_key.'">'.$wl_txt.'</option>';
                                        }

                                        if($wl_key=="kumite_team_m" || $wl_key=="kumite_team_w" || $wl_key=="kata_team_m" || $wl_key=="kata_team_w"){

                                            echo '</optgroup>';
                                        }
                                    }
                        
                                echo '</optgroup>';
                            $i++;
                       } ?>
                           </select>
                       </div>
                   </div>
               </div>

                <?php }
                else if($sport_details->sport_db_name=="taekwondo"){ 
                            $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender]; 
                        ?>
                            <!-- <div class="col-xs-6 col-sm-6 col-md-6 col-lg-12"> -->
                                <div class="form-group">
                                    <div class="row">
                            <label class="col-lg-12">
                                    <!-- <label class="bmd-label-floating"> -->
                                        <?= $get_sport_category[$sport_details->sport_type]['type_0']['display_as']; ?>
                                    </label>
                                    <div class="col-lg-12">    
                           
                                    
                                    <!-- Multi-select dropdown -->
                                    <select name="player_event[<?=$sport_details->sport_db_name?>][]" 
                                            class="form-control" 
                                            id="player_event_<?=$sport_details->sport_db_name?>" 
                                            multiple="multiple">
                                        <?php 
                                        foreach($category_list as $cat_key => $cat_value){
                                            $selected = (in_array($cat_key, $player_event)) ? 'selected' : '';
                                            echo '<option value="'.$cat_key.'" '.$selected.'>'.$cat_value.'</option>';
                                        } 
                                        ?>
                                    </select>
                                </div>
                            <!-- </div> -->

                            <script>
                            $(document).ready(function() {
                                var $select = $('#player_event_<?=$sport_details->sport_db_name?>');

                                $select.multiselect({
                                    enableFiltering: true,
                                    buttonWidth: '100%',
                                    nonSelectedText: 'Select Events',
                                    onChange: function(option, checked, select) {
                                        var val = $(option).val();
                                        if(/^taekwondo_(men|women)_/.test(val)) {
                                            // If a taekwondo option is checked, uncheck all others
                                            $select.find('option').each(function() {
                                                var optionVal = $(this).val();
                                                if(optionVal !== val && /^taekwondo_(men|women)_/.test(optionVal)) {
                                                    $(this).prop('selected', false);
                                                }
                                            });
                                            $select.multiselect('refresh');
                                        }
                                    }
                                });
                            });
                            </script>
                <?php }

                /*** For Pencak Silat Sport **/
                else if($sport_details->sport_db_name=="pencak_silat"){ 
                    /*** get sports name ***/
                    $sports_in_event[] = $sport_details->sport_db_name; 
                    $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender]; ?>
                   <div class="form-group">
                        <div class="row">
                            <label class="col-lg-12">
                                <?= $get_sport_category[$sport_details->sport_type]['type_0']['display_as']; ?></label>
                            <div class="col-lg-12">
                            <select name="player_event[<?=$sport_details->sport_db_name?>]<?php if(in_array($sport_details->sport_db_name,$multi_categories_sports)){ echo "[]"; } ?>" class="form-control <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo ''; } ?>" id="player_event_<?=$sport_details->sport_db_name?>" <?php if((in_array($sport_details->sport_db_name,$multi_categories_sports))){ echo "multiple"; } ?> >

                            <?php $i=1; $get_class = "addremove_option_pencak_silat_".$i;
                            echo '<optgroup label="Tanding" class="pencak_silat_category_'.$i.'" >';
                            foreach($category_list as $cat_key => $cat_value){ 
                                    
                                if($cat_key=="tunggal_m" || $cat_key=="ganda_m" || $cat_key=="regu_m" || $cat_key=="tunggal_w" || $cat_key=="ganda_w" || $cat_key=="regu_w" || $cat_key=="solo_creative_w" || $cat_key=="solo_creative_m"){

                                    $get_class = ""; $i++;
                                    echo '</optgroup><optgroup label="'.$cat_value.'">';
                                }else if($i==1) {

                                    $get_class = "addremove_option_pencak_silat_".$i;
                                }else {
                                    $get_class = "";
                                }

                                if (in_array($cat_key,$player_qualify_event))
                                {
                                    echo '<option value="'.$cat_key.'" selected disabled>'.$cat_value.'</option>';
                                    if(in_array($sport_details->sport_db_name,$multi_categories_sports)){
                                            $sport_list_qlfd .= "<input type='hidden' name='player_event[".$sport_details->sport_db_name."][]' value='".$cat_key."' />";
                                    } else {
                                        $sport_list_qlfd .= "<input type='hidden' name='player_event[".$sport_details->sport_db_name."]' value='".$cat_key."' />";
                                    }

                                } 
                                else if (in_array($cat_key,$player_event))
                                {
                                    echo '<option value="'.$cat_key.'" selected>'.$cat_value.'</option>';
                                }
                                else
                                {
                                    echo '<option class="'.$get_class.'" value="'.$cat_key.'">'.$cat_value.'</option>';
                                }
                                
                            } ?>
                            </optgroup>
                           </select>
                       </div>
                   </div>
               </div>

                <?php } else

                if($sport_pattern_type==1){ 
                    /** For single sport (team type) **/
                    $sport_name = in_array('cluster_'.$sport_details->sport_db_name.'_'.$event_id,$player_event) ? true : false;
                    $sport_name_qlfd = in_array('cluster_'.$sport_details->sport_db_name.'_'.$event_id,$player_qualify_event) ? true : false;
                    $sport_view_name = get_single_sport_view_name_by_dbname($sport_details->sport_db_name);
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <!-- <div class="col-lg-4"></div> -->
                            <div class="col-lg-12">
                                <label class="pull-left" style="display:flex">
                                    <?php 
                                    if ($sport_name_qlfd) { ?>
                                        <input type="hidden" name="player_event[<?= $sport_details->sport_db_name ?>]" value="yes" />
                                        <span class="glyphicon glyphicon-check"></span>
                                        <span style="margin-left: 1rem;margin-top: -3px;"> Qualified in <?= $sport_view_name; ?></span>
                                    <?php } else if ($sport_name) { ?>
                                        <input type="checkbox" name="player_event[<?= $sport_details->sport_db_name ?>]" value="yes" checked />
                                        <span class="checkbox-decorator"><span class="check"></span></span>
                                        <span style="cursor: pointer; margin-left: 1rem;margin-top: 3px;"> 
                                            Selected in <?= $sport_view_name; ?>
                                        </span>
                                    <?php } else { ?>
                                        <input type="checkbox" name="player_event[<?= $sport_details->sport_db_name ?>]" value="yes" />
                                        <span class="checkbox-decorator"><span class="check"></span></span>
                                        <span style="cursor: pointer; margin-left: 1rem;margin-top: 3px;"> 
                                            Select to Add in <?= $sport_view_name; ?>
                                        </span>
                                    <?php } ?>
                                    <?php 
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
                                        $sports_in_event[] = $sport_details->sport_db_name; 
                                    ?>
                                </label>
                            </div>
                        </div>
                    </div>
                <?php } else if($sport_pattern_type==2){ 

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
                                <label class="col-lg-12">
                                    <?php echo $get_sport_category[$sport_details->sport_type]['type_0']['display_as']; ?>
                                </label>
                                <div class="col-lg-12">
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

        
    }

    echo $sport_list_qlfd;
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

            /** Reset optgroup sport(fencig,karate,pencak_silat) type dropdown options for male and female  **/
            <?php if(in_array("karate", $sports_in_event) || in_array("fencing", $sports_in_event) || in_array("pencak_silat", $sports_in_event)) {  ?>
            
            var gender_val = $(this).val();
            var event_sports_arr = '<?php echo json_encode($sports_list); ?>';

            var fencing_option_content = "";
            var karate_option_content = "";
            var pencak_silat_option_content = ""; 
            $.ajax({
                url: ALSP.f.path('admin/acitivities_mis_section/get_categories_by_gender_mis_player_profile'),
                type: 'POST',
                dataType: 'json',
                data: {param1: gender_val,param2:event_sports_arr},
                error: function(){ 
                    ALSP.f.fade_msg("Oops!!!\nSome error occurred,\nPlease try again later","warning")
                },
                success: function(jSon){
                    if (jSon.status==='success') {
                        
                        var fencing_option_content = jSon.data.fencing_option_content;
                        var karate_option_content = jSon.data.karate_option_content;
                        var pencak_silat_option_content = jSon.data.pencak_silat_option_content;

                        $('#player_event_karate').html(karate_option_content)
                        $('#player_event_karate').multiselect('rebuild')

                        $('#player_event_fencing').html(fencing_option_content)
                        $('#player_event_fencing').multiselect('rebuild')
                        
                        $('#player_event_pencak_silat').html(pencak_silat_option_content)
                        $('#player_event_pencak_silat').multiselect('rebuild')

                    } else if (jSon.status==='error') {
                        ALSP.f.fade_msg(jSon.msg,"warning")
                    }
                }
            })

         <?php } ?>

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

    /*** For manage karate sports select unselect ***/
    $("#player_event_karate").on("chosen:ready", function() {
        $("#player_event_karate_chosen").hide();
    }); 
    if($('#player_event_karate .karate_individual_category_1 option:selected').length ==0){

      $('#player_event_karate .karate_individual_category_1 option').prop('disabled', false);
      $('#player_event_karate .karate_individual_category_1 option:selected').addClass("addremove_option_1");
        
    }else {

        $('#player_event_karate .karate_individual_category_1 option:selected').removeClass("addremove_option_1");
        $('#player_event_karate .karate_individual_category_1 .addremove_option_1').prop('disabled', true);
    }

    $('#player_event_karate').multiselect({

        maxHeight: 250,
        buttonWidth: '100%',
        dropUp: true,

        onChange: function (element, checked) {

            if($('#player_event_karate .karate_individual_category_1 option:selected').length ==0){

              $('#player_event_karate .karate_individual_category_1 option').prop('disabled', false);
              $(element).addClass("addremove_option_1");
                
            }else {

                $(element).removeClass("addremove_option_1");
                $('#player_event_karate .karate_individual_category_1 .addremove_option_1').prop('disabled', true);
            }

            $('#player_event_karate').multiselect('rebuild');
       }

    });

    /*** End For manage karate sports select unselect ***/

    /*** For manage Fencing sports select unselect ***/
    $("#player_event_fencing").on("chosen:ready", function() {
        $("#player_event_fencing_chosen").hide();
    });

    $("#player_event_fencing optgroup").prop('disabled', true);
    
    if($('#player_event_fencing optgroup option:selected').length ==0){

        $("#player_event_fencing optgroup").prop('disabled', false);

    }else {

        $('#player_event_fencing optgroup option:selected').closest('optgroup').prop('disabled', false);
    }
    
    $('#player_event_fencing').multiselect({

        maxHeight: 250,
        buttonWidth: '100%',
        dropUp: true,

        onChange: function (element, checked) {
            
            $("#player_event_fencing optgroup").prop('disabled', true);
            if($('#player_event_fencing optgroup option:selected').length ==0){

                $("#player_event_fencing optgroup").prop('disabled', false);

            }else {

                 $(element).closest('optgroup').prop('disabled', false);
            }

            $('#player_event_fencing').multiselect('rebuild');

        }
    });

    /*** End For manage Fencing sports select unselect ***/

    /*** For manage Pencak Silat sports select unselect ***/
    $("#player_event_pencak_silat").on("chosen:ready", function() {
        $("#player_event_pencak_silat_chosen").hide();
    });    

    if($('#player_event_pencak_silat .pencak_silat_category_1 option:selected').length ==0){

      $('#player_event_pencak_silat .pencak_silat_category_1 option').prop('disabled', false);
      $('#player_event_pencak_silat .pencak_silat_category_1 option:selected').addClass("addremove_option_pencak_silat_1");
        
    }else {

        $('#player_event_pencak_silat .pencak_silat_category_1 option:selected').removeClass("addremove_option_pencak_silat_1");
        $('#player_event_pencak_silat .pencak_silat_category_1 .addremove_option_pencak_silat_1').prop('disabled', true);
    }

    $('#player_event_pencak_silat').multiselect({

        maxHeight: 250,
        buttonWidth: '100%',
        dropUp: true,

        onChange: function (element, checked) {

            if($('#player_event_pencak_silat .pencak_silat_category_1 option:selected').length ==0){ 

              $('#player_event_pencak_silat .pencak_silat_category_1 option').prop('disabled', false);
              $(element).addClass("addremove_option_pencak_silat_1");
                
            }else {
                
                $(element).removeClass("addremove_option_pencak_silat_1");
                $('#player_event_pencak_silat .pencak_silat_category_1 .addremove_option_pencak_silat_1').prop('disabled', true);
            }

            $('#player_event_pencak_silat').multiselect('rebuild');
       }

    });

</script>
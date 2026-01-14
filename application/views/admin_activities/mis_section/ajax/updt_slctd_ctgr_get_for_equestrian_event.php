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
<form class="admin_form" id="updt_crnt_ctgr_set">
    <div class="form-group">
        <div class="row">
            <label class="col-lg-4 text-right">
                <span style="color:red;font-size: 15px;">* </span> Player Name
            </label>
            <div class="col-lg-6 text-left">
                <input type="text" name="player_name" id="player_name" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>" />
            </div>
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
    /*** array type sports array **/
    /*$multi_categories_sports = get_multi_categories_selection_sport_list(); */
 
    if(!empty($categories_list)){
        $sport_list_qlfd = '';

        foreach($categories_list as $cat_name => $categories){ ?>

                <div class="form-group">
                    <div class="row">
                        <label class="col-lg-4 text-right"> <?= $categories['display_as']; ?></label>
                        <div class="col-lg-6 text-left">
                             <select name="player_event[<?=$cat_name?>][]" class="form-control mlsl" id="player_event_<?=$cat_name?>"  multiple >   
                            <option value=""></option>

                            <?php /*** create categories array for both m/f **/
                                $category_list_men = isset($categories['data'])?$categories['data']:'';

                                /*$category_list_women = isset($categories['data'])?$categories['data']:'';*/

                                if(!empty($category_list_men)){
                                    $category_list_men_arr[$cat_name] = $category_list_men;
                                }else {
                                    $category_list_men_arr[$cat_name] = array();
                                }

                                /*if(!empty($category_list_women)){
                                    $category_list_women_arr[$cat_name] = $category_list_women;
                                }else {
                                    $category_list_women_arr[$cat_name] = array();
                                }*/
                                

                                $sports_in_event[] = $cat_name;
                            
                                foreach ($categories['data'] as $wl_key => $wl_txt)
                                { 
                                    if (in_array($wl_key,$player_qualify_event))
                                    { 
                                        echo '<option value="'.$wl_key.'" selected disabled>'.$wl_txt.'</option>';

                                        /*if(in_array($sport_details->sport_db_name,$multi_categories_sports)){
                                            $sport_list_qlfd .= "<input type='hidden' name='player_event[".$cat_name."][]' value='".$wl_key."' />";
                                        } else {
                                            $sport_list_qlfd .= "<input type='hidden' name='player_event[".$cat_name."]' value='".$wl_key."' />";
                                        }*/

                                        $sport_list_qlfd .= "<input type='hidden' name='player_event[".$cat_name."][]' value='".$wl_key."' />";
                                        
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
        <?php 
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
        
        var sport_men_categories =[];
    
        $.each(data_men, function (i,v) { 
            var ll = JSON.stringify(v);
            sport_men_categories[i] =v;
         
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
                       
                    $('#player_event_'+val).html(makeOption(sport_men_categories[val])).trigger('chosen:updated')        
                });
            }

        });

        $('body').on('chosen:showing_dropdown', '#updt_crnt_ctgr_set select', function() {
            openToTop($(this).attr('id'))
        });
    });

</script>
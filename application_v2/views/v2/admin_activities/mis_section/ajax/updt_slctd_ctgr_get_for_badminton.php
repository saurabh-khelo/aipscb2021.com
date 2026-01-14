<form class="admin_form" id="updt_crnt_ctgr_set" style="padding:0px 15px">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="form-group">
                <div class="row">
                    <label class="col-lg-12">
                        Player Name <span style="color:red;font-size: 15px;">* </span>
                    </label>
                    <div class="col-lg-12 text-left"><input type="text" name="player_name" id="player_name" class="form-control" placeholder="Player Name" value="<?php echo $p_name; ?>"></div>
                </div>
            </div>  
            <?php 
            if(isset($extra_field_data)){
                $data_designation=json_decode($extra_field_data);
            }
            ?>         
            <div class="form-group" style="margin-bottom:12px">
                <div class="row">
                    <label class="col-lg-3 text-left">
                        Designation <span style="color:red;font-size: 15px;">* </span>
                    </label>
                    <div class="col-lg-6 text-left">
                        <input type="hidden" id="player_gender_final" name="player_gender_final" value="<?php echo $p_gender; ?>">

                        <input type="hidden" id="player_dsgn1_final" name="player_dsgn1_final" value="<?php echo $dsgn; ?>">
                        <input type="hidden" id="player_dsgn1" name="player_dsgn1" value="<?php echo $dsgn; ?>">

                        <label><input <?php if($qualify_or_participated){echo 'disabled';} ?> <?php if(isset($dsgn) && $dsgn=='go'){ echo 'checked'; } ?> type="radio" name="player_dsgn" value="go" /> GO </label>
                        <label style="margin-left: 1rem;"><input <?php if($qualify_or_participated){echo 'disabled';} ?> <?php if(isset($dsgn) && $dsgn=='ngo'){ echo 'checked'; } ?> type="radio" name="player_dsgn" value="ngo" /> NGO </label>
                    </div>
                </div>
            </div>

            <?php
            $gender = $p_gender=='1' ? 'Men' : 'Women';
            $player_event = explode('|', $p_evnt_slctd);
            $player_qualify_event = explode('|', $p_evnt_qlfd);         
            ?>
            <?php
            foreach ($evnt_ary as $evnt_key => $evnt_name) {    
            ?>
                <div class="form-group">
                    <div class="row">
                        <label class="col-lg-12">
                            <?php echo $evnt_name->sport_db_name ?> 
                        </label>
                        <label class="col-lg-12">
                            Select Event 
                        </label>
                        <div class="col-lg-12">
                            <select name="player_event[]" id="player_event_weight_lifting_<?php echo $evnt_name->sport_db_name; ?>" class="form-control" multiple="">
                            </select>
                        </div>
                    </div>
                </div>    
            <?php
            }
            ?>
        </div>
    </div>
    <input type="hidden" name="param1" value="<?php echo $event_id; ?>" />
    <input type="hidden" name="param2" value="<?php echo $user_id; ?>" />
    <input type="hidden" name="param3" value="<?php echo $p_id; ?>" />
</form>
<script>
    $(function() {
        var gender = '<?php echo $p_gender; ?>';
        var dsgn = '<?php echo $dsgn; ?>'; // Fixed quote issue here

        <?php
        $events = array();
        $designation = '';

        if (strlen($p_evnt_slctd) > 0) {
            $events = explode('|', $p_evnt_slctd);
            if(isset($extra_field_data)){
               $data = json_decode($extra_field_data);
            }

           $a = $data;
           if ($a == 'ngo') {
                $designation = 'ngo';   
            }
            if ($a == 'go'){
                $designation = 'go';        
            }
        }
        
        // Removed commented code since it might cause issues
        
        foreach ($evnt_ary as $evnt_key => $evnt_name) {
        ?>
            var go_m = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['men']['go']); ?>;
            var ngo_m = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['men']['ngo']); ?>;
            var go_w = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['women']['go']); ?>;
            var ngo_w = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['women']['ngo']); ?>;

            var makeOption<?php echo $evnt_name->sport_db_name; ?> = function (obj, selected, qualified) {
                var options = '';
                selected = selected || [];
                qualified = qualified || [];

                for (var i in obj) {
                    var tm_data = obj[i].tournament;
                    var tm_k = Object.keys(tm_data);
                    var tm_v = Object.values(tm_data);
                    options += '<optgroup label="'+obj[i].event+'">';
                    for (var j=0; j<tm_k.length; j++) {
                        options += '<option value="'+tm_k[j]+'" '+(selected.indexOf(tm_k[j]) !== -1 ? 'selected' : '')+' '+(qualified.indexOf(tm_k[j]) !== -1 ? 'disabled' : '')+'  >'+tm_v[j]+'</option>';
                    }
                    options += '</optgroup><br>';
                }

                return options;
            };

            var openToTop = function(id) {
                var openToTop = ['player_event_body_building'];
                var config = (openToTop.indexOf(id) === -1) 
                ? { 'top': '100%', "bottom": "auto", "border-top": "0px" }
                : { 'top': 'auto', "bottom": "100%", "border-top": "1px solid #aaa" };
                $('.chosen-drop').css(config);
            };
        <?php
        }
        ?>

        $('#updt_crnt_ctgr_set input[type="radio"][name="player_dsgn"]').change(function() {
            var val = $(this).val();
            var gender = document.getElementById('player_gender_final').value;
            var event = '';
            var qualifiede = '';

            <?php foreach ($evnt_ary as $evnt_key => $evnt_name) { ?>
                var sportName = '<?php echo $evnt_name->sport_db_name; ?>';
                var go_m = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['men']['go']); ?>;
                var ngo_m = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['men']['ngo']); ?>;
                var go_w = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['women']['go']); ?>;
                var ngo_w = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['women']['ngo']); ?>;

                var selectElement = $('#player_event_weight_lifting_' + sportName);

                if (val === 'go' && gender == 1) {
                    selectElement.html(makeOption<?php echo $evnt_name->sport_db_name; ?>(go_m, event, qualifiede)).trigger('chosen:updated');
                } else if (val === 'go' && gender == 2) {
                    selectElement.html(makeOption<?php echo $evnt_name->sport_db_name; ?>(go_w, event, qualifiede)).trigger('chosen:updated');
                } else if (val === 'ngo' && gender == 1) {
                    selectElement.html(makeOption<?php echo $evnt_name->sport_db_name; ?>(ngo_m, event, qualifiede)).trigger('chosen:updated');
                } else if (val === 'ngo' && gender == 2) {
                    selectElement.html(makeOption<?php echo $evnt_name->sport_db_name; ?>(ngo_w, event, qualifiede)).trigger('chosen:updated');
                }
            <?php } ?>
        });
       
        // Event binding for chosen dropdown - commented out as it might be unnecessary
        // $('body').on('chosen:showing_dropdown', '#updt_crnt_ctgr_set select', function() {
        //     openToTop($(this).attr('id'))
        // });

        <?php
        foreach ($evnt_ary as $evnt_key => $evnt_name) {
        ?>
            var go_m1 = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['men']['go']); ?>;
            var ngo_m1 = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['men']['ngo']); ?>;
            var go_w1 = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['women']['go']); ?>;
            var ngo_w1 = <?php echo json_encode($sports_list[$evnt_name->sport_db_name]['women']['ngo']); ?>;
            
            var my_dsgn = '<?php echo $designation; ?>';
            var event = <?php echo json_encode($events); ?>;      
            var dsgn1 = document.getElementById('player_dsgn1').value;    
            var qulify_event = <?php echo json_encode($player_qualify_event); ?>;
 
            if (dsgn1 == 'go' && gender == 1) {        
                $('#player_event_weight_lifting_<?php echo $evnt_name->sport_db_name; ?>').html(makeOption<?php echo $evnt_name->sport_db_name; ?>(go_m1, event, qulify_event)).trigger('chosen:updated');
            } else if (dsgn1 == 'go' && gender == 2) {
                $('#player_event_weight_lifting_<?php echo $evnt_name->sport_db_name; ?>').html(makeOption<?php echo $evnt_name->sport_db_name; ?>(go_w1, event, qulify_event)).trigger('chosen:updated');
            } else if (dsgn1 == 'ngo' && gender == 1) {
                $('#player_event_weight_lifting_<?php echo $evnt_name->sport_db_name; ?>').html(makeOption<?php echo $evnt_name->sport_db_name; ?>(ngo_m1, event, qulify_event)).trigger('chosen:updated');
            } else if (dsgn1 == 'ngo' && gender == 2) {
                $('#player_event_weight_lifting_<?php echo $evnt_name->sport_db_name; ?>').html(makeOption<?php echo $evnt_name->sport_db_name; ?>(ngo_w1, event, qulify_event)).trigger('chosen:updated');
            } 
        <?php } ?>   
    });
</script>
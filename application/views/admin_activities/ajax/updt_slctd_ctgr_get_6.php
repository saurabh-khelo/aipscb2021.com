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
                        <label><input type="radio" name="player_gender" value="1" <?php if ($p_gender==1) {echo'checked';} ?> /> Male </label>
                        <label><input type="radio" name="player_gender" value="2" <?php if ($p_gender==2) {echo'checked';} ?> /> Female </label>
                    </div>
                </div>
            </div>

            <?php
            $gender = $p_gender=='1' ? 'Men' : 'Women';
            $player_event = explode('|', $p_evnt_slctd);
            ?>

            <div class="form-group">
                <div class="row">
                    <label class="col-lg-4 text-right">
                        <span style="color:red;font-size: 15px;">* </span> Event Matches
                    </label>
                    <div class="col-lg-6 text-left">
                        <select name="player_event[]" id="player_event" class="form-control mlsl" multiple="">
                            <option value=""></option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="param1" value="<?php echo $event_id; ?>" />
    <input type="hidden" name="param2" value="<?php echo $user_id; ?>" />
    <input type="hidden" name="param3" value="<?php echo $p_id; ?>" />
</form>
<script>
    $(function() {
        var evnt = <?php echo json_encode($player_event); ?>;
        var changeGndr = function(vl){
            var ctg = $('form#updt_crnt_ctgr_set #player_event');
            if (vl=='1') {
                maleAr = []
                for (m in ALSP.v.ctg.male) {
                    if (evnt.indexOf(m) === -1) {
                        maleAr.push('<option value="'+m+'">'+ALSP.v.ctg.male[m]+'</option>');
                    } else {
                        maleAr.push('<option value="'+m+'" selected>'+ALSP.v.ctg.male[m]+'</option>');
                    }
                }
                var male = maleAr.join('')
                ctg.html('<option value=""></option>'+male).trigger('chosen:updated');
            } else if (vl=='2') {
                var femaleAr = []
                for (f in ALSP.v.ctg.female) {
                    if (evnt.indexOf(f) === -1) {
                        femaleAr.push('<option value="'+f+'">'+ALSP.v.ctg.female[f]+'</option>');
                    } else {
                        femaleAr.push('<option value="'+f+'" selected>'+ALSP.v.ctg.female[f]+'</option>');
                    }
                }
                var female = femaleAr.join('')
                ctg.html('<option value=""></option>'+female).trigger('chosen:updated');
            } else {
                ctg.html('<option value=""></option>').trigger('chosen:updated');
            }
        }
        $('body')
        .on('change','form#updt_crnt_ctgr_set input[type="radio"][name="player_gender"]',function(){
            changeGndr($(this).val())
        })
        changeGndr(<?php echo $p_gender=='1'?'1':'2'; ?>)
    });
</script>
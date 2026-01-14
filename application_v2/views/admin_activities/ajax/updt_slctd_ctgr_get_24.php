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

            <div class="form-group">
                <div class="row">
                    <label class="col-lg-4 text-right">
                        <span style="color:red;font-size: 15px;">* </span> Tournament
                    </label>
                    <div class="col-lg-6 text-left">
                        <?php 
                        $p_evnt_slctd_ary = explode('|', $p_evnt_slctd);
                        $player_event_qlfd = explode('|', $p_evnt_qlfd); 
                        ?>
                        <select class="form-control" name="player_event[]" data-placeholer="Select Tournament" multiple="">
                            <option value=""></option>
                            <option value="recurve_division" <?php if(in_array("recurve_division", $p_evnt_slctd_ary)){echo'selected';} ?> <?php if(in_array("recurve_division", $player_event_qlfd)){echo'disabled';} ?>   >Recurve Division</option>
                            <option value="compound_division" <?php if(in_array("compound_division", $p_evnt_slctd_ary)){echo'selected';} ?>  <?php if(in_array("compound_division", $player_event_qlfd)){echo'disabled';} ?>>Compound Division</option>
                            <option value="indian_round" <?php if(in_array("indian_round", $p_evnt_slctd_ary)){echo'selected';} ?>  <?php if(in_array("indian_round", $player_event_qlfd)){echo'disabled';} ?>>Indian Round</option>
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
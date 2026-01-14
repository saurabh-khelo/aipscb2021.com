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

            <div class="form-group" style="margin-bottom:12px">
                <div class="row">
                    <label class="col-lg-2 text-left">
                        Gender <span style="color:red;font-size: 15px;">* </span>
                    </label>
                    <div class="col-lg-6 text-left">
                        <label><input type="radio" name="player_gender" value="1" <?php if ($p_gender==1) {echo'checked';} ?> /> Male </label>
                        <label style="margin-left: 1rem;"><input type="radio" name="player_gender" value="2" <?php if ($p_gender==2) {echo'checked';} ?> /> Female </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <div class="row">
                    <label class="col-lg-12 text-left">
                        Tournament <span style="color:red;font-size: 15px;">* </span>
                    </label>
                    <div class="col-lg-12 text-left">
                        <?php $p_evnt_slctd_ary = explode('|', $p_evnt_slctd); ?>
                        <select class="form-control" name="player_event[]" data-placeholer="Select Tournament" >
                            <option value=""></option>
                            <option value="team_a" <?php if(in_array("team_a", $p_evnt_slctd_ary)){echo'selected';} ?>>Team A</option>
                            <option value="team_b" <?php if(in_array("team_b", $p_evnt_slctd_ary)){echo'selected';} ?>>Team B</option>
                            <option value="individual" <?php if(in_array("individual", $p_evnt_slctd_ary)){echo'selected';} ?>>Individual</option>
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
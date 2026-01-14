<style>.red_dot{color:red;font-size:16px;font-style:normal;font-weight:500;}.red_dot::after{content: '*'}</style>
<form class="admin_form" id="updt_crnt_ctgr_set">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4>Horse Details</h4>
            <div class="form-group">
                <label>State/CPO</label>
                <input type="text" class="form-control" value="<?php echo state_cpo_name($user_id); ?>" disabled />
            </div>
            <div class="form-group">
                <label>Name <i class="red_dot"></i></label>
                <input type="text" name="horse_name" class="form-control stp2" id="horse_name" placeholder="Enter Name of the Horse" value="<?php echo $horse_details->horse_name; ?>" />
                <small style="color:red;" id="err_horse_name"></small>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-group">
                        <label>Sex <i class="red_dot"></i></label>
                        <select name="horse_sex" class="form-control stp2" id="horse_sex">
                            <option value="">Select an Option</option>
                            <option value="1" <?php echo $horse_details->horse_gender ==1?'selected':'';?>>Male</option>
                            <option value="2" <?php echo $horse_details->horse_gender ==2?'selected':'';?>>Female</option>
                        </select>
                        <small style="color:red;" id="err_horse_sex"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-group">
                        <label>Date of Birth <small>(YYYY-MM-DD)</small></label>
                        <input type="text" name="horse_dob" class="form-control stp2" id="horse_dob" placeholder="Enter Date of Birth" value="<?php echo $horse_details->horse_dob; ?>" />
                        <small style="color:red;" id="err_horse_dob"></small>
                    </div>
                </div>
                <div class="row">    
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-group">
                        <label>Breed</label>
                        <input type="text" name="horse_breed" class="form-control stp2" id="horse_breed" placeholder="Enter Breed of the Horse" value="<?php echo $horse_details->horse_breed; ?>" />
                        <small style="color:red;" id="err_horse_breed"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-group">
                        <label>Color</label>
                        <input type="text" name="horse_color" class="form-control stp2" id="horse_color" placeholder="Enter Color of the Horse" value="<?php echo $horse_details->horse_color; ?>" />
                        <small style="color:red;" id="err_horse_color"></small>
                    </div>
                </div>
                <div class="row">    
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
                        <label>Mark</label>
                        <input type="text" name="horse_mark" class="form-control stp2" id="horse_mark" placeholder="Enter Marking" value="<?php echo $horse_details->horse_mark; ?>" />
                        <small style="color:red;" id="err_horse_mark"></small>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Horse ID <i class="red_dot"></i></label>
                <div>
                    <input type="text" name="horse_cert_reg_no" class="form-control stp2" id="horse_cert_reg_no" placeholder="Enter Horse ID" value="<?php echo $horse_details->horse_rc_no; ?>" />
                    <small style="color:red;" id="err_horse_cert_reg_no"></small>
                </div>
            </div>
            <div class="form-group">
                <!-- <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <label>Date of the Kennel Clubs of India as at page No. ...... to be given <small>(YYYY-MM-DD)</small></label>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="horse_knl_clb_date" class="form-control stp2" id="horse_knl_clb_date" placeholder="Enter Date" value="<?php //echo $horse_details->horse_dt_kennel; ?>" />
                        <small style="color:red;" id="err_horse_knl_clb_date"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="horse_knl_clb_pageno" class="form-control stp2" id="horse_knl_clb_pageno" placeholder="Enter Page No." value="<?php //echo $horse_details->horse_pageno_kennel; ?>" />
                        <small style="color:red;" id="err_horse_knl_clb_pageno"></small>
                    </div>
                </div> -->
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Country Name<br>from where imported</label>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="horse_import_country" class="form-control stp2" id="horse_import_country" placeholder="Enter Country Name" value="<?php echo $horse_details->horse_import_country; ?>" />
                        <small style="color:red;" id="err_horse_import_country"></small>
                    </div>
                </div>
            </div>
            <!-- <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Whether in process of pedigree papers to be produced before the competition starts</label>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <select name="horse_pedgr_posesn" class="form-control stp2" id="horse_pedgr_posesn">
                            <option value="">Select an Option</option>
                            <option value="Yes" <?php //echo $horse_details->dob_pedgr_posn=="Yes"?'selected':'';?>>Yes</option>
                            <option value="No" <?php //echo $horse_details->dob_pedgr_posn=="No"?'selected':'';?>>No</option>
                        </select>
                        <small style="color:red;" id="err_horse_pedgr_posesn"></small>
                    </div>
                </div>
            </div> -->
            <h4>Horse Handler Details</h4>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Rank <i class="red_dot"></i></label>
                        <input type="text" name="horse_hndlr_rank" class="form-control stp2" id="horse_hndlr_rank" placeholder="Enter Rank of Handler" value="<?php echo $horse_details->horse_hndlr_rank; ?>" />
                        <small style="color:red;" id="err_horse_hndlr_rank"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Name <i class="red_dot"></i></label>
                        <input type="text" name="horse_hndlr_name" class="form-control stp2" id="horse_hndlr_name" placeholder="Enter Name of Handler" value="<?php echo $horse_details->horse_hndlr_name; ?>" />
                        <small style="color:red;" id="err_horse_hndlr_name"></small>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 m-t15">
                        <label>Rank</label>
                        <input type="text" name="horse_hndlr_rank2" class="form-control stp2" id="horse_hndlr_rank2" placeholder="Enter Rank of Handler" value="<?php echo isset($horse_details->horse_hndlr_rank2)?$horse_details->horse_hndlr_rank2:''; ?>" />
                        <small style="color:red;" id="err_horse_hndlr_rank2"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 m-t15">
                        <label>Name</label>
                        <input type="text" name="horse_hndlr_name2" class="form-control stp2" id="horse_hndlr_name2" placeholder="Enter Name of Handler" value="<?php echo isset($horse_details->horse_hndlr_name2)?$horse_details->horse_hndlr_name2:''; ?>" />
                        <small style="color:red;" id="err_horse_hndlr_name2"></small>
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
    var qp = <?php if ($qualify_or_participated) { ?>true<?php } else { ?>false<?php } ?>;
    if (qp) {
        setTimeout(function () {
            $('.stp2').attr('disabled', true)
            $('body #updt_crnt_ctgr_set #horse_sex, body #updt_crnt_ctgr_set').chosen('destroy')
        },1000)
    }
    /*if (q) {
        setTimeout(function () {
            $('body #Label_exampleModal').html('Horse Details')
            $('body #Footer_exampleModal_1').attr('disabled', true)
            //$('body #updt_crnt_ctgr_set #horse_c_evnts').attr('disabled', true).chosen('destroy').chosen()
            $('body #updt_crnt_ctgr_set').wrap('<fieldset disabled>')
        },1000)
    }*/
</script>
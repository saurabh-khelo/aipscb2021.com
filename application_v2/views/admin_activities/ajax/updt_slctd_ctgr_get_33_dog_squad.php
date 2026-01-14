<style>.red_dot{color:red;font-size:16px;font-style:normal;font-weight:500;}.red_dot::after{content: '*'}</style>
<form class="admin_form" id="updt_crnt_ctgr_set">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4>Dog Details</h4>
            <div class="form-group">
                <label>State/CPO</label>
                <input type="text" class="form-control" value="<?php echo state_cpo_name($user_id); ?>" disabled />
            </div>
            <div class="form-group">
                <label>Name <i class="red_dot"></i></label>
                <input type="text" name="dog_name" class="form-control stp2" id="dog_name" placeholder="Enter Name of the Dog" value="<?php echo $dog_squad->dog_name; ?>" />
                <small style="color:red;" id="err_dog_name"></small>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-group">
                        <label>Sex <i class="red_dot"></i></label>
                        <select name="dog_sex" class="form-control stp2" id="dog_sex">
                            <option value="">Select an Option</option>
                            <option value="1" <?php echo $dog_squad->dog_gender ==1?'selected':'';?>>Male</option>
                            <option value="2" <?php echo $dog_squad->dog_gender ==2?'selected':'';?>>Female</option>
                        </select>
                        <small style="color:red;" id="err_dog_sex"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-group">
                        <label>Date of Birth <small>(YYYY-MM-DD)</small> <i class="red_dot"></i></label>
                        <input type="text" name="dog_dob" class="form-control stp2" id="dog_dob" placeholder="Enter Date of Birth" value="<?php echo $dog_squad->dog_dob; ?>" />
                        <small style="color:red;" id="err_dog_dob"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-group">
                        <label>Breed</label>
                        <input type="text" name="dog_breed" class="form-control stp2" id="dog_breed" placeholder="Enter Breed of the Dog" value="<?php echo $dog_squad->dog_breed; ?>" />
                        <small style="color:red;" id="err_dog_breed"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 form-group">
                        <label>Color</label>
                        <input type="text" name="dog_color" class="form-control stp2" id="dog_color" placeholder="Enter Color of the Dog" value="<?php echo $dog_squad->dog_color; ?>" />
                        <small style="color:red;" id="err_dog_color"></small>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 form-group">
                        <label>Mark</label>
                        <input type="text" name="dog_mark" class="form-control stp2" id="dog_mark" placeholder="Enter Marking" value="<?php echo $dog_squad->dog_mark; ?>" />
                        <small style="color:red;" id="err_dog_mark"></small>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Registration Certificate No. <i class="red_dot"></i></label>
                <div>
                    <input type="text" name="dog_cert_reg_no" class="form-control stp2" id="dog_cert_reg_no" placeholder="Enter Certificate No." value="<?php echo $dog_squad->dog_rc_no; ?>" />
                    <small style="color:red;" id="err_dog_cert_reg_no"></small>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <label>Date of the Kennel Clubs of India as at page No. ...... to be given <small>(YYYY-MM-DD)</small></label>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="dog_knl_clb_date" class="form-control stp2" id="dog_knl_clb_date" placeholder="Enter Date" value="<?php echo $dog_squad->dog_dt_kennel; ?>" />
                        <small style="color:red;" id="err_dog_knl_clb_date"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="dog_knl_clb_pageno" class="form-control stp2" id="dog_knl_clb_pageno" placeholder="Enter Page No." value="<?php echo $dog_squad->dog_pageno_kennel; ?>" />
                        <small style="color:red;" id="err_dog_knl_clb_pageno"></small>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Country Name<br>from where imported</label>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="dog_import_country" class="form-control stp2" id="dog_import_country" placeholder="Enter Country Name" value="<?php echo $dog_squad->dog_import_country; ?>" />
                        <small style="color:red;" id="err_dog_import_country"></small>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Whether in process of pedigree papers to be produced before the competition starts</label>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <select name="dog_pedgr_posesn" class="form-control stp2" id="dog_pedgr_posesn">
                            <option value="">Select an Option</option>
                            <option value="Yes" <?php echo $dog_squad->dob_pedgr_posn=="Yes"?'selected':'';?>>Yes</option>
                            <option value="No" <?php echo $dog_squad->dob_pedgr_posn=="No"?'selected':'';?>>No</option>
                        </select>
                        <small style="color:red;" id="err_dog_pedgr_posesn"></small>
                    </div>
                </div>
            </div>
            <h4>Dog Handler Details</h4>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Rank <i class="red_dot"></i></label>
                        <input type="text" name="dog_hndlr_rank" class="form-control stp2" id="dog_hndlr_rank" placeholder="Enter Rank of Handler" value="<?php echo $dog_squad->dog_hndlr_rank; ?>" />
                        <small style="color:red;" id="err_dog_hndlr_rank"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <label>Name <i class="red_dot"></i></label>
                        <input type="text" name="dog_hndlr_name" class="form-control stp2" id="dog_hndlr_name" placeholder="Enter Name of Handler" value="<?php echo $dog_squad->dog_hndlr_name; ?>" />
                        <small style="color:red;" id="err_dog_hndlr_name"></small>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 m-t15">
                        <label>Rank</label>
                        <input type="text" name="dog_hndlr_rank2" class="form-control stp2" id="dog_hndlr_rank2" placeholder="Enter Rank of Handler" value="<?php echo isset($dog_squad->dog_hndlr_rank2)?$dog_squad->dog_hndlr_rank2:''; ?>" />
                        <small style="color:red;" id="err_dog_hndlr_rank2"></small>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 m-t15">
                        <label>Name</label>
                        <input type="text" name="dog_hndlr_name2" class="form-control stp2" id="dog_hndlr_name2" placeholder="Enter Name of Handler" value="<?php echo isset($dog_squad->dog_hndlr_name2)?$dog_squad->dog_hndlr_name2:''; ?>" />
                        <small style="color:red;" id="err_dog_hndlr_name2"></small>
                    </div>
                </div>
            </div>
            <h4>Dog Competition Events</h4>
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <select name="dog_c_evnts[]" class="form-control" id="dog_c_evnts" multiple><option value=""></option>
                            <?php
                            $hidden = '';
                            $selected = 0;
                            $qualified = 0;
                            $normal = 0;
                            $whole = 0;
                            foreach ($sports_list as $list_of_sportsk => $list_of_sportsv) 
                            {
                                $whole++;
                                if (in_array($list_of_sportsk, $p_evnt_qlfd))
                                {
                                    echo '<option value="'.$list_of_sportsk.'" selected disabled>'.$list_of_sportsv.'</option>';
                                    $qualified++;
                                    $hidden .= '<input type="hidden" name="dog_c_evnts[]" value="'.$list_of_sportsk.'" />';
                                }
                                else if (in_array($list_of_sportsk, $p_evnt_slctd))
                                {
                                    echo '<option value="'.$list_of_sportsk.'" selected>'.$list_of_sportsv.'</option>';
                                }
                                else
                                {
                                    echo '<option value="'.$list_of_sportsk.'">'.$list_of_sportsv.'</option>';
                                }
                            }

                            $qlfd = ($qualified == $whole) ? true : false;
                            ?>
                        </select>
                        <small style="color:red;" id="err_dog_c_evnts"></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <input type="hidden" name="param1" value="<?php echo $event_id; ?>" />
    <input type="hidden" name="param2" value="<?php echo $user_id; ?>" />
    <input type="hidden" name="param3" value="<?php echo $p_id; ?>" />
    <?php echo $hidden; ?>
</form>
<script>
    var q = <?php if ($qlfd) { ?>true<?php } else { ?>false<?php } ?>;
    var qp = <?php if ($qualify_or_participated) { ?>true<?php } else { ?>false<?php } ?>;
    if (qp) {
        setTimeout(function () {
            $('.stp2').attr('disabled', true)
            $('body #updt_crnt_ctgr_set #dog_sex, body #updt_crnt_ctgr_set #dog_pedgr_posesn').chosen('destroy')
        },1000)
    }
    if (q) {
        setTimeout(function () {
            $('body #Label_exampleModal').html('Dog Squad Details')
            $('body #Footer_exampleModal_1').attr('disabled', true)
            $('body #updt_crnt_ctgr_set #dog_c_evnts').attr('disabled', true).chosen('destroy').chosen()
            $('body #updt_crnt_ctgr_set').wrap('<fieldset disabled>')
        },1000)
    }
</script>
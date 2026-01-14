<div class="row">
    <label class="col-lg-6 text-right">Team Manager Name</label>
    <div class="col-lg-6 text-left"><?php echo $details->team_manager_name; ?></div>
</div>
<?php
if (strlen($details->team_manager_contact)){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Team Manager Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->team_manager_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->team_doctor_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Team Doctor Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->team_doctor_name; ?></div>
    </div>
    <?php
}
if (strlen($details->team_captain_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Team Captain Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->team_captain_name; ?></div>
    </div>
    <?php
}
if (strlen($details->sport_first_aid_asst_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Sport First Aid Assistant Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->sport_first_aid_asst_name; ?></div>
    </div>
    <?php
}
if (strlen($details->gym_m_coach_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Gymnastics Male Coach Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->gym_m_coach_name; ?></div>
    </div>
    <?php
}
if (strlen($details->gym_m_coach_contact)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Gymnastics Male Coach Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->gym_m_coach_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->judo_f_coach_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Judo Female Coach Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->judo_f_coach_name; ?></div>
    </div>
    <?php
}
if (strlen($details->judo_f_coach_contact)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Judo Female Coach Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->judo_f_coach_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->judo_m_coach_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Judo Male Coach Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->judo_m_coach_name; ?></div>
    </div>
    <?php
}
if (strlen($details->judo_m_coach_contact)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Judo Male Coach Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->judo_m_coach_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->taekw_f_coach_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Taekwondo Female Coach Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->taekw_f_coach_name; ?></div>
    </div>
    <?php
}
if (strlen($details->taekw_f_coach_contact)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Taekwondo Female Coach Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->taekw_f_coach_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->taekw_m_coach_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Taekwondo Male Coach Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->taekw_m_coach_name; ?></div>
    </div>
    <?php
}
if (strlen($details->taekw_m_coach_contact)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Taekwondo Male Coach Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->taekw_m_coach_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->wushu_f_coach_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Wushu Female Coach Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->wushu_f_coach_name; ?></div>
    </div>
    <?php
}
if (strlen($details->wushu_f_coach_contact)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Wushu Female Coach Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->wushu_f_coach_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->wushu_m_coach_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Wushu Male Coach Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->wushu_m_coach_name; ?></div>
    </div>
    <?php
}
if (strlen($details->wushu_m_coach_contact)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Wushu Male Coach Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->wushu_m_coach_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->auth_sign_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Authorized Signatory Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->auth_sign_name; ?></div>
    </div>
    <?php
}
if (strlen($details->auth_sign_dsgn_name)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Authorized Signatory Designation Name</label>
        <div class="col-lg-6 text-left"><?php echo $details->auth_sign_dsgn_name; ?></div>
    </div>
    <?php
}
if (strlen($details->auth_sign_email)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Authorized Signatory Email</label>
        <div class="col-lg-6 text-left"><?php echo $details->auth_sign_email; ?></div>
    </div>
    <?php
}
if (strlen($details->auth_sign_contact)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Authorized Signatory Contact No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->auth_sign_contact; ?></div>
    </div>
    <?php
}
if (strlen($details->trans_dtl)>0 && isset($tran[$details->trans_dtl])){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Transaction Detail</label>
        <div class="col-lg-6 text-left">'.$tran[$details->trans_dtl].'</div>
    </div>
    <?php
}
if (strlen($details->trans_date)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Transaction Date</label>
        <div class="col-lg-6 text-left"><?php echo $details->trans_date; ?></div>
    </div>
    <?php
}
if (strlen($details->trans_ddno)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Transaction DD No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->trans_ddno; ?></div>
    </div>
    <?php
}
if (strlen($details->trans_refno)>0){
    ?>
    <div class="row">
        <label class="col-lg-6 text-right">Transaction Reference No.</label>
        <div class="col-lg-6 text-left"><?php echo $details->trans_refno; ?></div>
    </div>
    <?php
}
?>
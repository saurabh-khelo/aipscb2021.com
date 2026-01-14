<div class="tournament_page_container">
    <div class="">
        <div class="tournamnet_add_page_header m-t30 tmt-space">
            <h4>Event / Tournament Setup & Allocation Form Edit</h4>
            <?php
            if ($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo') //Tournament allocation for EO
            {
                ?>
                <span>
                    
                    <p class="event-txt">Event & Tourn. Allocation/ <a class="add-btn" href="/">2024 Championship</a></p>
                    <!-- <a  href="

                     <?php echo base_url('tournament-allocation'); ?>
                     
                     " class="btn btn-sm btn_text_white plain_red">
                       
                     <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                        <span>Back To Event List</span>
                    </a> -->

                </span>
                <?php
            }
            ?>
        </div>
    </div>
    
    <div class="container" >
        <div class="page_card upload-header" >
            <div class="row">
            <div class="col-md-6">
            <?php
        if(isset($get_uploaded_joining_file))
        {
            ?>
            <div class="d_flex justify_space_between align_items_center m-t30 ta_upload_div">
                <?php
                foreach ($get_uploaded_joining_file as $fdata)
                {
                    ?>
                    <span class="ta_uploaded_file">
                        <h4 class="m-b-t0">Upload Joining Instruction </h4>
                        <a target="_blank" href='<?php echo base_url($fdata->path.'/'.$fdata->name); ?>'>
                            <i class="fa fa-file-text icon_p_rt5" aria-hidden="true"></i>
                            <?php echo $fdata->caption; ?>
                        </a>
                        <h5>
                            <i class="fa fa-clock-o icon_p_rt5" aria-hidden="true"></i>
                            Last uploaded data on : <?php echo date('d-M-Y',strtotime($fdata->dt_enter)); ?></h5>
                    </span>
                    <?php
                }
                ?>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas')
                {
                    ?>
                    <span>
                        <input type="file" name="fdbk_img" id="fdbk_img" accept=".pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />    
                        <a  href="javascript:;" data-id="<?php echo $tadata->event_id; ?>" class="btn btn-sm btn_text_white plain_red delete_img f_smaller delete_red delete-icon delete-btn delete-btn-text">
                            <i class="fa fa-trash-o icon_p_rt5" aria-hidden="true"></i>
                        </a>                             
                    </span>
                    <?php
                }
                ?>
            </div>
            <?php
        }
        else
        {
            ?>

            <div class=" m-t30 ta_upload_div">
                <h4 class="m-b-t0">Upload Joining Instruction</h4>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo')
                {
                    ?>
                     <div class="row upload-box">
                    <div class="col-xs-2 icon-col">
                      <img src="<?php echo base_url('assets/v2/images/pdf_Image.svg'); ?>" alt="PDF" width="80" height="80" />
                    </div>
                    <div class="col-xs-10 file-col">
                    <span>
                        <input  type="file" name="fdbk_img" id="fdbk_img" accept=" .pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />
                        <button <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> class="btn btn-sm btn_text_white plain_blue upload_blue" type="button" id="upldimg">
                            Upload
                        </button>
                    </span>
                    <div class="upload-hint">Upload Joining Instruction (PDF, max 2MB)</div>
                </div>
                </div>
                    <?php
                }
                ?>
            </div>
            <?php
        }
        ?>
        </div>
             <div class="col-md-6">
             <?php
        if(isset($get_uploaded_result_file))
        {
            ?>
            <div class="d_flex justify_space_between align_items_center m-t30 ta_upload_div">
                <?php
                foreach ($get_uploaded_result_file as $fdata)
                {
                    ?>
                    <span class="ta_uploaded_file">
                        <h4 class="m-b-t0">Upload Final Result </h4>
                        <a target="_blank" href='<?php echo base_url($fdata->rpath.'/'.$fdata->rname); ?>'>
                            <i class="fa fa-file-text icon_p_rt5" aria-hidden="true"></i>
                            <?php echo $fdata->caption; ?>
                        </a>
                        <h5>
                            <i class="fa fa-clock-o icon_p_rt5" aria-hidden="true"></i>
                            Last uploaded data on : <?php echo date('d-M-Y',strtotime($fdata->dt_enter)); ?>
                        </h5>
                    </span>
                    <?php
                }
                ?>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas')
                {
                    ?>
                    <span>
                        <input type="file" name="fdbk_img_result" id="fdbk_img_result" accept=".pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />    
                        <a  href="javascript:;" data-id="<?php echo $tadata->event_id; ?>" class="btn btn-sm btn_text_white plain_red delete_red delete_img_result f_smaller delete-icon delete-btn delete-btn-text">
                            <i class="fa fa-trash-o icon_p_rt5" aria-hidden="true"></i>
                        </a>                             
                    </span>
                    <?php
                }
                ?>
            </div>
            <?php
        }
        else
        {
            ?>
            <div class=" m-t30 ta_upload_div">
                <h4 class="m-b-t0">Upload Final Result</h4>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo')
                {
                    ?>
                    <div class="row upload-box">
                     <div class="col-xs-2 icon-col">
                       <img src="<?php echo base_url('assets/v2/images/pdf_Image.svg'); ?>" alt="PDF" width="80" height="80" />
                     </div>
                     <div class= "col-xs-10 file-col">
                    <span>
                        <input  type="file" name="fdbk_img_result" id="fdbk_img_result" accept=" .pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />
                        <button <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> class="btn btn-sm btn_text_white plain_blue upload_blue" type="button" id="upldimg_result">
                            Choose File 
                        </button>
                        <span id="file-name" class="file-name-info">No File Chosen</span>
                    </span>
                <div class="upload-hint">Upload Final Result (PDF, max 2MB)</div>
                 </div>
                </div>
                    <?php
                }
                ?>
            </div>
            <?php
        }
        ?>
        </div>
    </div>
            <form method="post" action="#" name="tournament_allocation_edit_form" id="tournament_allocation_edit_form">
                <?php
                ?>
                <div class="feedback_admin_form">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <input type="hidden" name="eventid" id="eventid" value="<?php echo $tadata->event_id; ?>" />
                            <input type="hidden" name="backendstatus" id="backendstatus" value="<?php echo $tadata->backend_satus; ?>" />
                            <div class="form-group form_row">
                                <label for="event_name">Event Name</label>
                                <span class="has-float-label  custom-float-label">
                                    <input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?> type="text" name="event_name" id="event_name" class="form-control input-sm" placeholder="Event Name" value="<?php echo htmlspecialchars($tadata->event_name); ?>">
                                    <span id="err-event_name" class="form_error"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                <label for="event_location">Event Location</label>
                                <span class="has-float-label custom-float-label">
                                    <input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?> type="text" name="event_location" id="event_location" class="form-control input-sm" placeholder="Event Location" value="<?php echo htmlspecialchars($tadata->location); ?>">
                                    
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                    <label for="state_cpo_name">State/CPO</label>
                                <span class="has-float-label custom-float-label">
                                    <select <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> name="state_cpo_name" id="state_cpo_name" class="form-control choosen" data-placeholder="State/CPO">
                                        <option value="-">-</option>
                                        <optgroup label="Event">
                                            <?php
                                            foreach (get_state_cpo_list() as $statecpo)
                                            {
                                                ?>
                                                <option  value="<?php echo $statecpo['state_cpo_name']; ?>" <?php if($statecpo['state_cpo_name']==$tadata->state_cpo_name)  {echo "selected";} ?>><?php echo $statecpo['state_cpo_name']; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </optgroup>
                                    </select>
                                    <span id="err-state_cpo_name" class="form_error"></span>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                            <label for="event_year">Select Year</label>
                                <span class="has-float-label  custom-float-label">                                
                                    <select <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> <?php if(!($tadata->backend_satus=='Not Set')){?> disabled="false" <?php } ?>  name="event_year" id="event_year" class="form-control choosen" data-placeholder="Select Year" >
                                        <option value=""></option>
                                        <?php foreach($ref_event_year as $event_year){?>
                                            <option value="<?php echo $event_year->first_year?>" <?php if($tadata->event_year==$event_year->first_year){ ?> selected <?php } ?> ><?php echo $event_year->first_year?></option>
                                        <?php } ?>
                                    </select>
                                    <span id="err-event_year" class="form_error"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                <h5>Date of Registration</h5>
                            <div class="form_fieldset">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">
                                             <label for="reg_start_date">Start Date</label>
                                            <span class="has-float-label  custom-float-label">
                                                <input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?> type="text" name="reg_start_date" id="reg_start_date" class="form-control" placeholder="Start date" value="<?php echo isset($tadata->dt_active_reg_from)? date('Y-m-d',strtotime($tadata->dt_active_reg_from)) : ""; ?>">
                                               
                                                <span id="err-reg_start_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">
                                              <label for="reg_end_date">End Date</label>
                                            <span class="has-float-label  custom-float-label">
                                                <input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?> type="text" name="reg_end_date" id="reg_end_date" class="form-control" placeholder="End date" value="<?php echo isset($tadata->dt_active_reg_to)? date('Y-m-d',strtotime($tadata->dt_active_reg_to)) : ""; ?>">
                                                <span id="err-reg_end_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                             <h5>Event Date</h5>

                            <div class="form_fieldset">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">                                             
                                               <label for="ta_start_date">Event Start Date</label>
                                            <span class="has-float-label  custom-float-label">
                                                <input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?> type="text" name="ta_start_date" id="ta_start_date" class="form-control" placeholder="Event Start date" value="<?php echo isset($tadata->ta_start_dt)? date('Y-m-d',strtotime($tadata->ta_start_dt)) : ""; ?>">
                                                <span id="err-ta_start_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">                                        
                                                    <label for="ta_end_date">Event End Date</label>
                                                <span class="has-float-label  custom-float-label">
                                                <input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?> type="text" name="ta_end_date" id="ta_end_date" class="form-control" placeholder="Event End date" value="<?php echo isset($tadata->ta_end_dt)? date('Y-m-d',strtotime($tadata->ta_end_dt)) : ""; ?>">
                                                <span id="err-ta_end_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group form_row">
                                    <label for="sports_name">Sport</label>
                                <span class="has-float-label  custom-float-label">
                                    <select  <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> <?php if(!($tadata->backend_satus=='Not Set')){?> disabled="false" <?php } ?> multiple="true" name="sports_name[]" id="sports_name" class="form-control chsn_edit" data-placeholder="Select Sports">
                                        <option value="<?php echo $tadata->event_sports; ?>"></option>
                                        <?php $sport_id_ary = explode('|', $tadata->event_sports); ?>
                                        <?php
                                        foreach ($ref_sports as $sports)
                                        {
                                            ?>
                                            <option value="<?php echo $sports->sport_id; ?>" <?php if (in_array($sports->sport_id, $sport_id_ary)) {echo "selected";} ?>>
                                                <?php echo $sports->sport_view_name; ?>
                                            </option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <span id="err-sports_name" class="form_error"></span>
                                </span>
                            </div>
                        </div>
                    </div>
           

                        <div class="col-lg-12 col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group form_radio m-b-t0">
                                <label class="radio_label">Sports are not available, Kindly click on</label>
                                <span><input type="checkbox" name="chkother" id="chkother" value="1" <?php if(empty($tadata->event_sports)){echo "checked";} ?> onclick="showOtherField()"></span> 
                                <span id="err-chkother" class="form_error"></span>
                            </div>
                            <div class="form-group form_radio flex_wrap">
                                <input type="text" value="<?php echo htmlspecialchars($tadata->other_sport); ?>" name="event_other" id="event_other" class="form-control" placeholder="Others" <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?>> 
                                <input type="hidden"  name="event_other_hidden" id="event_other_hidden" class="form-control" placeholder="hidden" value="<?php
                                 if(isset($tadata->other_sport) && !empty($tadata->other_sport)){echo 'Other';}?>">
                                <span id="err-event_other" class="form_error"></span>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group form_radio" style="margin-bottom: -10px">
                                <label class="radio_label">Show on Portal</label>
                                <input type="hidden" value="<?php echo $tadata->show_on_web; ?>" id="stext" />
                                <span><input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> type="radio" name="show_on_web" value="1" id="showyes"> Yes</span>
                                <span><input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> type="radio" name="show_on_web" value="0" id="showno"> No</span>
                                <span id="err-show_on_web" class="form_error"></span>
                            </div>
                        </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form_row m-b-t0 form_btn_div justify_content_end">
                                <button <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> type="submit" class="btn btn-sm btn_text_white plain_green btn-m_rt0  submit-btn">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                ?>
            </form>
            <?php
    if(isset($tournament_cancel_status) && $tournament_cancel_status=='no')
    {
        ?>
        <div class="container w_m_100">
            <div class=" m-t30 m-b-t30 tournament_action_bar cancl-btn">
                <h5>Are you sure you want to cancel this event ? </h5>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas')
                {
                    ?>
                    <span>
                        
                        <button id="btncancel" type="button" class="btn btn-sm btn_text_white plain_red cancel-event">
                            Cancel Event
                        </button>
                    </span>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }
    else
    {
        ?>
        <div class="container w_m_100">
            <div class="page_header m-t30 m-b-t30 tournament_action_bar">
                <h4>This Event has been cancelled on <?php echo date('d-M-Y',strtotime($tadata->dt_update));?>. To activate this event ?</h4>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas')
                {
                    ?>
                    <span>
                        
                        <button id="btnactive" type="button" class="btn btn-sm btn_text_white plain_green btn-m_rt0">
                            <i class="fa fa-eye icon_p_rt5" aria-hidden="true"></i>
                            Click Here
                        </button>
                    </span>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }
    ?>
        </div>  
    </div>
    </div>

<script type="text/javascript">
    function showOtherField(){
        var chkother=document.getElementById('chkother').checked;
        if(chkother==true){    
            $('#sports_name').chosen('destroy');
            $("#sports_name").attr("disabled", true);
            $("#event_other").css("display", "inline-block");         
            document.getElementById("event_other_hidden").value='Other';
            $("#err-sports_name").html("");
        } else{
            $("#sports_name").attr("disabled", false);
            $('body').find('.chsn_edit').chosen({allow_single_deselect: true});           
            $("#event_other").css("display", "none");
            document.getElementById('event_other_hidden').value='';
            $("#err-event_other").html("");    
        }
    }

    $(document).ready(function() {
        if(document.getElementById('event_other').value==''){
            $('body').find('.chsn_edit').chosen({allow_single_deselect: true});
            $("#event_other").css("display", "none");
        } else {
            $('#sports_name').chosen('destroy');
            $("#sports_name").attr("disabled", true);
        }
        var x = document.getElementById('stext').value;
        if(x==1){
            $("#showyes").prop("checked", true);
        }
        else{
            $("#showno").prop("checked", true);
        }
        $('#reg_start_date,#reg_end_date,#ta_end_date,#ta_start_date,#dob_bclk .input-group.date')
        .datepicker({
            format: 'yyyy-mm-dd' 
        });

        $("#btncancel").on('click',function(event){
            var event_id=document.getElementById("eventid").value;           
            swal({
                icon: 'success',
                text: '<?php echo $this->lang->line('ta_cance_msg'); ?>',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Yes',
                cancelButtonText: "No"
            })
            .then(function(arg1){
                if (arg1.value) {
                    $.ajax({
                        type: 'POST',
                        url : ALSP.f.path('admin/tournament_allocation/tournament_allocation_cancel_activate'),
                        data: {'event_id':event_id,'isCancel':'yes'},
                        dataType : 'json',
                        success     : function (data)
                        {
                            if(data.status === 'success')
                            {
                                swal({
                                    icon: 'success',
                                    type: 'success',
                                    text: '<?php echo $this->lang->line('ta_edit_tournament_deactivate'); ?>',
                                    timer: 1000,
                                    showConfirmButton: false
                                }).then(function(){
                                    window.location.href = $path + 'tournament-allocation';
                                })
                            }
                            else if(data.status === 'error')
                            {
                                $.each(data.data,function(index,val){                              
                                    $(index).html(val)
                                })
                            } else if(data.status === 'warning')
                            {
                                alert(data.msg);
                            }
                        }
                    });
                }
            });
        });
        $("#btnactive").on('click',function(event){
            var event_id=document.getElementById("eventid").value;           
            swal({
                icon: 'success',
                text: '<?php echo $this->lang->line('ta_active_event_msg'); ?>',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6bd098',
                confirmButtonText: 'Yes',
                cancelButtonText: "No"
            })
            .then(function(arg1){
                if (arg1.value) {
                    $.ajax({
                        type: 'POST',
                        url : ALSP.f.path('admin/tournament_allocation/tournament_allocation_cancel_activate'),
                        data: {'event_id':event_id,'isCancel':'no'},
                        dataType : 'json',
                        success     : function (data)
                        {
                            if(data.status === 'success')
                            {
                                swal({
                                    icon: 'success',
                                    type: 'success',
                                    text: '<?php echo $this->lang->line('ta_edit_tournament_activate'); ?>',
                                    timer: 1000,
                                    showConfirmButton: false
                                }).then(function(){
                                    //window.location.href = $path + 'tournament-allocation';
                                    window.location.reload();
                                })                              

                            }
                            else if(data.status === 'error')
                            {
                                $.each(data.data,function(index,val){                              
                                    $(index).html(val)
                                })
                            } else if(data.status === 'warning')
                            {
                                alert(data.msg);
                            }
                        }
                    });
                }
            });
        });
        $( "#tournament_allocation_edit_form" ).on('submit',function( event ) {
            swal({
                icon: 'success',
                text: '<?php echo $this->lang->line('ta_confirm_tournament_edit'); ?>',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6bd098',
                confirmButtonText: 'Yes',
                cancelButtonText: "No"
            })
            .then(function(arg1){
                if (arg1.value) {
                    $.ajax({
                        type: 'POST',
                        url : ALSP.f.path('admin/tournament_allocation/tournament_allocation_edit/<?php echo $tadata->event_id;; ?>'),
                        data: $('#tournament_allocation_edit_form').serialize(),
                        dataType : 'json',
                        success     : function (data)
                        {
                            if(data.status === 'success')
                            {
                                swal({
                                    icon: 'success',
                                    type: 'success',
                                    text: '<?php echo $this->lang->line('ta_edit_tournament_add'); ?>',
                                    timer: 1000,
                                    showConfirmButton: false
                                }).then(function(){
                                    window.location.href = $path + 'tournament-allocation';
                                })
                            }
                            else if(data.status === 'error')
                            {
                                $.each(data.data,function(index,val){                              
                                    $(index).html(val)
                                })
                            } else if(data.status === 'warning')
                            {
                                alert(data.msg);
                            }
                        }
                    });
                }
            }
            );
            return false;
        });
        
        $('body').on('click', '#upldimg', function(){
            $('#fdbk_img').click()
        })
        .on('change', '#fdbk_img', function(e) {
            e.preventDefault();
            var fd = new FormData();
            /*set proceed flag*/
            var proceed = true;
            /*errors*/
            var error = [];
            var link = $(this);
            var file = link[0].files[0];
            fd.append('file', file);
            if (file) {
                var size = parseFloat((file.size / 1024).toFixed(2));
                var filename = file.name;
                var ext = filename.split('.').pop().toLowerCase();
                //console.log(size);
                // docx|DOCX|doc|DOC
                if ($.inArray(ext.toLowerCase(), ['pdf','doc','docx']) == -1) {
                    error.push("Please select a valid file (Only doc,docs,pdf type allowed)");
                    proceed = false;
                    /*set proceed flag to false*/
                }
                <?php $_size_kb = (int) $this->config->item('max_image_size'); ?>
                /*if (size < 20 || size > 1024) {*/
                    console.log(size);
               if (size > <?php echo $_size_kb; ?>) {
                    /*5 mb allow*/
                    console.log("error");
                    error.push("Size should be upto <?php echo $_size_kb / 1024; ?> mb");
                    proceed = false;
                    /*set proceed flag to false*/
                }
            } else {
                error.push("Please select a file for upload.");
                proceed = false;
                /*set proceed flag to false*/
            }

            if (proceed) {
                var event_id=document.getElementById("eventid").value;
                $.ajax({
                    url: ALSP.f.path('admin/tournament_allocation/joining_instruction_file_upload?event_id='+event_id),
                    /*Url to which the request is send*/
                    type: "POST",
                    /*Type of request to be send, called as method*/
                    data: fd,
                    /*Data sent to server, a set of key/value pairs (i.e. form fields and values)*/
                    contentType: false,
                    /*The content type used when sending data to the server.*/
                    cache: false,
                    /*To unable request pages to be cached*/
                    processData: false,
                    /*To send DOMDocument or non processed data file it is set to false*/
                    dataType: 'json',
                    mimeType: "multipart/form-data",
                    beforeSend: function() {
                        $('#upldimg').attr('disabled',true).html('Processing...')
                    },
                    complete: function() {
                        $('#upldimg').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
                    },
                    error: function() {
                        $('#upldimg').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
                    },
                    success: function(jSon) {
                        $('#upldimg').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
                        if (jSon.status === 'success') {
                            var imgPath='';
                            if(ext.toLowerCase()=='pdf'){
                                imgPath='assets/cluster-events/img/feedback/pdflogo.png';
                            }else if(ext.toLowerCase()=='doc' || ext.toLowerCase()=='docx'){
                                imgPath='assets/cluster-events/img/feedback/doclogo.png';
                            }else{
                                imgPath= jSon.data[1]+'/'+jSon.data[2];
                            }
                            //ALSPf.fadeMsg(jSon.msg,'success');
                           
                            swal({
                                icon: 'success',
                                type: 'success',
                                text: 'Successfully Uploaded',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(function(){
                                window.location.reload();
                            })
                            
                        } else if (jSon.status === 'error') {
                            /*link.next('.error_pass_photo').html('<div class="upload_error">' + jSon.msg + '</div>');*/
                            ALSP.f.fadeMsg(jSon.msg,'error');
                            /*output response from server*/
                        } else if (jSon.status === 'logout') {
                            ALSP.showLogin();
                        }
                    }
                });
            }
            if (error.length) {
                swal({ icon: 'error',text:error.join(''),type:'error',timer:1500,showConfirmButton:false});
                //ALSP.f.fadeMsg((error.join('')),'error');
            }
            link.val(null)
        })
        .on('click', '.delete_img', function() {
            var file = $(this)
            var postData = {
                param1: file.attr('data-id')
            }

            swal({
                icon: 'info',
                text: 'Do you really want to \n Delete this Image?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6bd098',
                confirmButtonText: 'Yes',
                cancelButtonText: "No"
            })
           
            .then(function(val){
                if (val.value) {
                    $.ajax({
                        type: 'POST',
                        url: ALSP.f.path('admin/tournament_allocation/joining_instruction_file_delete'),
                        data: postData,
                        dataType: 'json',
                        beforeSend: function() {
                            //file.text('Deleting...')
                        },
                        success: function (jSon) {
                            if (jSon.status === 'success') {
                                file.parents('.uimgbox').fadeOut()
                                swal({
                                    icon: 'success',
                                    type: 'success',
                                    text: 'Successfully Deleted',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(function(){
                                    window.location.reload();
                                })
                            } else if (jSon.status === 'error') {
                                // ALSP.fadeMsg(jSon.msg,'error')
                                // $.each(jSon.data, function(index, val) {
                                //     $(index).html(val)
                                // })
                                // file.text('Delete')
                                swal({
                                    icon: 'error',
                                    type: 'error',
                                    text: 'Invalid Request',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(function(){
                                    window.location.reload();
                                })
                            } else if (jSon.status === 'logout') {
                                //ALSP.fadeMsg(jSon.msg,'error').showLogin()
                                swal({
                                    icon: 'error',
                                    type: 'error',
                                    text: 'Your have logout this session',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(function(){
                                     window.location.reload();
                                 })
                            }
                        }
                    })
                }
            })
        });


        $('body').on('click', '#upldimg_result', function(){
            $('#fdbk_img_result').click()
        })
        .on('change', '#fdbk_img_result', function(e) {
            e.preventDefault();
            var fd = new FormData();
            /*set proceed flag*/
            var proceed = true;
            /*errors*/
            var error = [];
            var link = $(this);
            var file = link[0].files[0];
            fd.append('file', file);
            if (file) {
                var size = parseFloat((file.size / 1024).toFixed(2));
                var filename = file.name;
                var ext = filename.split('.').pop().toLowerCase();
                //console.log(size);
                // docx|DOCX|doc|DOC
                if ($.inArray(ext.toLowerCase(), ['pdf','doc','docx']) == -1) {
                    error.push("Please select a valid file (Only doc,docs,pdf type allowed)");
                    proceed = false;
                    /*set proceed flag to false*/
                }
                <?php $_size_kb = (int) $this->config->item('max_image_size'); ?>
                /*if (size < 20 || size > 1024) {*/
                    console.log(size);
               if (size > <?php echo $_size_kb; ?>) {
                    /*5 mb allow*/
                    console.log("error");
                    error.push("Size should be upto <?php echo $_size_kb / 1024; ?> mb");
                    proceed = false;
                    /*set proceed flag to false*/
                }
            } else {
                error.push("Please select a file for upload.");
                proceed = false;
                /*set proceed flag to false*/
            }

            if (proceed) {
                var event_id=document.getElementById("eventid").value;
                $.ajax({
                    url: ALSP.f.path('admin/tournament_allocation/final_result_file_upload?event_id='+event_id),
                    /*Url to which the request is send*/
                    type: "POST",
                    /*Type of request to be send, called as method*/
                    data: fd,
                    /*Data sent to server, a set of key/value pairs (i.e. form fields and values)*/
                    contentType: false,
                    /*The content type used when sending data to the server.*/
                    cache: false,
                    /*To unable request pages to be cached*/
                    processData: false,
                    /*To send DOMDocument or non processed data file it is set to false*/
                    dataType: 'json',
                    mimeType: "multipart/form-data",
                    beforeSend: function() {
                        $('#upldimg_result').attr('disabled',true).html('Processing...')
                    },
                    complete: function() {
                        $('#upldimg_result').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
                    },
                    error: function() {
                        $('#upldimg_result').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
                    },
                    success: function(jSon) {
                        $('#upldimg_result').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
                        if (jSon.status === 'success') {
                            var imgPath='';
                            if(ext.toLowerCase()=='pdf'){
                                imgPath='assets/cluster-events/img/feedback/pdflogo.png';
                            }else if(ext.toLowerCase()=='doc' || ext.toLowerCase()=='docx'){
                                imgPath='assets/cluster-events/img/feedback/doclogo.png';
                            }else{
                                imgPath= jSon.data[1]+'/'+jSon.data[2];
                            }
                            //ALSPf.fadeMsg(jSon.msg,'success');
                           
                            swal({
                                icon: 'success',
                                type: 'success',
                                text: 'Successfully Uploaded',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(function(){
                                window.location.reload();
                            })
                            
                        } else if (jSon.status === 'error') {
                            /*link.next('.error_pass_photo').html('<div class="upload_error">' + jSon.msg + '</div>');*/
                            ALSP.f.fade_msg(jSon.msg,'error');
                            /*output response from server*/
                        } else if (jSon.status === 'logout') {
                            //ALSP.showLogin();
                            ALSP.f.fade_msg(jSon.msg,'error').showLogin();
                        }
                    }
                });
            }
            if (error.length) {
                swal({ icon: 'error',text:error.join(''),type:'error',timer:1500,showConfirmButton:false});
                //ALSP.f.fadeMsg((error.join('')),'error');
            }
            link.val(null)
        })
        .on('click', '.delete_img_result', function() {
            var file = $(this)
            var postData = {
                param1: file.attr('data-id')
            }

            swal({
                icon: 'info',
                text: 'Do you really want to \n Delete this Image?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6bd098',
                confirmButtonText: 'Yes',
                cancelButtonText: "No"
            })
           
            .then(function(val){
                if (val.value) {
                    $.ajax({
                        type: 'POST',
                        url: ALSP.f.path('admin/tournament_allocation/final_result_file_delete'),
                        data: postData,
                        dataType: 'json',
                        beforeSend: function() {
                            //file.text('Deleting...')
                        },
                        success: function (jSon) {
                            if (jSon.status === 'success') {
                                file.parents('.uimgbox').fadeOut()
                                swal({
                                    icon: 'success',
                                    type: 'success',
                                    text: 'Successfully Deleted',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(function(){
                                    window.location.reload();
                                })
                            } else if (jSon.status === 'error') {
                                // ALSP.fadeMsg(jSon.msg,'error')
                                // $.each(jSon.data, function(index, val) {
                                //     $(index).html(val)
                                // })
                                // file.text('Delete')
                                swal({
                                    icon: 'error',
                                    type: 'error',
                                    text: 'Invalid Request',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(function(){
                                    window.location.reload();
                                })
                            } else if (jSon.status === 'logout') {
                                //ALSP.fadeMsg(jSon.msg,'error').showLogin()
                                swal({
                                    icon: 'error',
                                    type: 'error',
                                    text: 'Your have logout this session',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(function(){
                                     window.location.reload();
                                 })
                            }
                        }
                    })
                }
            })
        });


    });

</script>
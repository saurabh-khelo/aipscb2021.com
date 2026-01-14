<style>
    .page_card {
        width: 100%;
        margin-top: 30px;
    }

    @media all and (min-width: 768px) {
        .feedback_admin_form .chosen-container-multi .chosen-choices {
            min-height: 78px;   
        }
    }
</style>

<div class="tournament_page_container">
    <div class="container w_m_100">
        <div class="page_header m-t30">
            <h4>Event / Tournament Setup & Allocation Form Edit</h4>
            <?php
            if ($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo') //Tournament allocation for EO
            {
                ?>
                <span>
                    <a  href="<?php echo base_url('tournament-allocation'); ?>" class="btn btn-sm btn_text_white plain_red">
                        <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                        <span>Back To Event List</span>
                    </a>
                </span>
                <?php
            }
            ?>
        </div>
    </div>
    <div class="container w_m_100">
        <?php
        if(isset($get_uploaded_joining_file))
        {
            ?>
            <div class="page_card d_flex justify_space_between align_items_center m-t30 ta_upload_div">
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
                if ($this->tank_auth->get_admin_access_role() === 'eo' )
                {
                    ?>
                    <span>
                        <input type="file" name="fdbk_img" id="fdbk_img" accept=".pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />    
                        <a  href="javascript:;" data-id="<?php echo $tadata->event_id; ?>" class="btn btn-sm btn_text_white plain_red delete_img f_smaller">
                            <i class="fa fa-trash-o icon_p_rt5" aria-hidden="true"></i>Delete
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
            <div class="page_card d_flex justify_space_between align_items_center m-t30 ta_upload_div">
                <h4 class="m-b-t0">Upload Joining Instruction</h4>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo')
                {
                    ?>
                    <span>
                        <input  type="file" name="fdbk_img" id="fdbk_img" accept=" .pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />
                        <button <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> class="btn btn-sm btn_text_white plain_blue" type="button" id="upldimg">
                            <i class="fa fa-upload icon_p_rt5" aria-hidden="true"></i>Upload
                        </button>
                    </span>
                    <?php
                }
                ?>
            </div>
            <?php
        }
        ?>
    </div>
    <!-- Upload LO Officer Details -->
    <div class="container w_m_100">
        <?php
        if(isset($get_uploaded_lo_file))
        {
            ?>
            <div class="page_card d_flex justify_space_between align_items_center m-t30 ta_upload_div">
                <?php
                foreach ($get_uploaded_lo_file as $fdata)
                {
                    ?>
                    <span class="ta_uploaded_file">
                        <h4 class="m-b-t0">Upload Liaison Officers List </h4>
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
                if ($this->tank_auth->get_admin_access_role() === 'eo')
                {
                    ?>
                    <span>
                        <input type="file" name="fdbk_img" id="fdbk_img" accept=".pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />    
                        <a  href="javascript:;" data-id="<?php echo $tadata->event_id; ?>" class="btn btn-sm btn_text_white plain_red delete_lo_img f_smaller">
                            <i class="fa fa-trash-o icon_p_rt5" aria-hidden="true"></i>Delete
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
            <div class="page_card d_flex justify_space_between align_items_center m-t30 ta_upload_div">
                <h4 class="m-b-t0">Upload liaison officers List</h4>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo')
                {
                    ?>
                    <span>
                        <input  type="file" name="lo_officer_img" id="lo_officer_img" accept=" .pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />
                        <button <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> class="btn btn-sm btn_text_white plain_blue" type="button" id="upldLoOfficer">
                            <i class="fa fa-upload icon_p_rt5" aria-hidden="true"></i>Upload
                        </button>
                    </span>
                    <?php
                }
                ?>
            </div>
            <?php
        }
        ?>
    </div>
    <!-- End upload LO Officer Details -->
    <div class="container w_m_100">
        <?php
        if(isset($get_uploaded_result_file))
        {
            ?>
            <div class="page_card d_flex justify_space_between align_items_center m-t30 ta_upload_div">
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
                            Last uploaded data on : <?php echo date('d-M-Y',strtotime($fdata->dt_enter)); ?></h5>
                    </span>
                    <?php
                }
                ?>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'eo')
                {
                    ?>
                    <span>
                        <input type="file" name="fdbk_img_result" id="fdbk_img_result" accept=".pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />    
                        <a  href="javascript:;" data-id="<?php echo $tadata->event_id; ?>" class="btn btn-sm btn_text_white plain_red delete_img_result f_smaller">
                            <i class="fa fa-trash-o icon_p_rt5" aria-hidden="true"></i>Delete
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
            <div class="page_card d_flex justify_space_between align_items_center m-t30 ta_upload_div">
                <h4 class="m-b-t0">Upload Final Result</h4>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo')
                {
                    ?>
                    <span>
                        <input  type="file" name="fdbk_img_result" id="fdbk_img_result" accept=" .pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />
                        <button <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> class="btn btn-sm btn_text_white plain_blue" type="button" id="upldimg_result">
                            <i class="fa fa-upload icon_p_rt5" aria-hidden="true"></i>Upload
                        </button>
                    </span>
                    <?php
                }
                ?>
            </div>
            <?php
        }
        ?>
    </div>
    <div class="container w_m_100">
        <div class="page_card">
            <form method="post" action="#" name="tournament_allocation_edit_form" id="tournament_allocation_edit_form">
                <?php
                ?>
                <div class="feedback_admin_form">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <input type="hidden" name="eventid" id="eventid" value="<?php echo $tadata->event_id; ?>" />
                            <input type="hidden" name="backendstatus" id="backendstatus" value="<?php echo $tadata->backend_satus; ?>" />
                            <div class="form-group form_row">
                                <div class="disabled_div">
                                    <small>Event Name:&nbsp;</small>
                                    <span><?php echo htmlspecialchars($tadata->event_name); ?></span>
                                </div>   
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group form_row">

                                <div class="disabled_div">
                                    <small>Event Location:&nbsp;</small>
                                    <span><?php echo htmlspecialchars($tadata->location); ?></span>
                                </div>


                                
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group form_row">

                                <div class="disabled_div_50">
                                    <small>State/CPO:&nbsp;</small>
                                    <span><?php echo $tadata->state_cpo_name; ?></span>
                                </div>


                                
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group form_row">

                                <div class="disabled_div_50">
                                    <small>Year</small>
                                    <span><?php echo $tadata->session; ?></span>
                                </div>


                                
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form_fieldset">
                                <h3>Date of Registration</h3>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">
                                            <span class="has-float-label">
                                                <input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?> type="text" name="reg_start_date" id="reg_start_date" class="form-control" placeholder="Start date" value="<?php echo isset($tadata->dt_active_reg_from)? date('Y-m-d',strtotime($tadata->dt_active_reg_from)) : ""; ?>">
                                                <label for="reg_start_date">Start Date</label>
                                                <span id="err-reg_start_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">
                                            <span class="has-float-label">
                                                <input <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "readonly";} ?> type="text" name="reg_end_date" id="reg_end_date" class="form-control" placeholder="End date" value="<?php echo isset($tadata->dt_active_reg_to)? date('Y-m-d',strtotime($tadata->dt_active_reg_to)) : ""; ?>">
                                                <label for="reg_end_date">End Date</label>
                                                <span id="err-reg_end_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form_fieldset">
                                <h3>Event Date</h3>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">

                                            <div class="disabled_div_50">
                                                <small>Start Date: </small>
                                                <span><?php echo isset($tadata->ta_start_dt)? date('Y-m-d',strtotime($tadata->ta_start_dt)) : ""; ?></span>
                                            </div>


                                            
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">

                                            <div class="disabled_div_50">
                                                <small>End Date: </small>
                                                <span> <?php echo isset($tadata->ta_end_dt)? date('Y-m-d',strtotime($tadata->ta_end_dt)) : ""; ?></span>
                                            </div>


                                            
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group form_row">

                                <div class="disabled_div_50">
                                    <small>Sport</small>
                                    <span>
                                        
                                        <?php $sport_id_ary = explode('|', $tadata->event_sports); ?>
                                        <?php
                                        foreach ($ref_sports as $sports)
                                        {
                                            ?>
                                             <?php if (in_array($sports->sport_id, $sport_id_ary)) { ?>
                                                <?php echo $sports->sport_view_name; ?>
                                            <?php }
                                        }
                                        ?>

                                    </span>
                                </div>



                                
                            </div>
                        </div>
                        
                        
                    </div>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form_row m-b-t0 form_btn_div justify_content_end">
                                <button <?php if(isset($tournament_cancel_status) && $tournament_cancel_status=='yes') {echo "disabled";} ?> type="submit" class="btn btn-sm btn_text_white plain_green btn-m_rt0">
                                    <i class="fa fa-refresh icon_p_rt5" aria-hidden="true"></i>
                                    Update
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                ?>
            </form>
        </div>
    </div>
    <?php
    if(isset($tournament_cancel_status) && $tournament_cancel_status=='no')
    {
        
    }
    else
    {
        ?>
        <div class="container w_m_100">
            <div class="page_header m-t30 m-b-t30 tournament_action_bar">
                <h4>This Event has been cancelled on <?php echo date('d-M-Y',strtotime($tadata->dt_update));?>. ?</h4>
                
            </div>
        </div>
        <?php
    }
    ?>
</div>

<script type="text/javascript">
    

    $(document).ready(function() {
        
        
        $('#reg_start_date,#reg_end_date,#ta_end_date,#ta_start_date,#dob_bclk .input-group.date')
        .datepicker({
            format: 'yyyy-mm-dd' 
        });

        
        
        $( "#tournament_allocation_edit_form" ).on('submit',function( event ) {
            swal({
                icon: 'success',
                text: '<?php echo $this->lang->line('ta_confirm_tournament_edit_eo'); ?>',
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
                        url : ALSP.f.path('admin/tournament_allocation/tournament_allocation_edit_eo/<?php echo $tadata->event_id;; ?>'),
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
                            } else if (data.status === 'logout') {
                            //ALSP.showLogin();
                            ALSP.f.fade_msg(data.msg,'error').showLogin();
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

        /* Upload LO officer Data*/
        $('body').on('click', '#upldLoOfficer', function(){
            $('#lo_officer_img').click()
        })
        .on('change', '#lo_officer_img', function(e) {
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
                    url: ALSP.f.path('admin/tournament_allocation/liaison_officer_file_upload?event_id='+event_id),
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
                        $('#upldLoOfficer').attr('disabled',true).html('Processing...')
                    },
                    complete: function() {
                        $('#upldLoOfficer').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
                    },
                    error: function() {
                        $('#upldLoOfficer').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
                    },
                    success: function(jSon) {
                        $('#upldLoOfficer').attr('disabled',false).html('<i class="fa fa-upload" style="padding-right: 5px;" aria-hidden="true"></i> Upload<div class="ripple-container"></div>')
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
         .on('click', '.delete_lo_img', function() {
                    var file = $(this)
                    var postData = {
                        param1: file.attr('data-id')
                    }

                    swal({
                        icon: 'info',
                        text: 'Do you really want to \n Delete this file?',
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
                                url: ALSP.f.path('admin/tournament_allocation/lo_file_delete'),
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
        /* End Upload LO officer Data*/


        /* Upload Final Result */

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

        /* End Upload Final Result*/

    });

</script>

<div class="tournament_page_container ">
    <div class="">
        <div class="tournamnet_add_page_header  tmt-space">
            <h4>Event / Tournament Setup & Allocation Form</h4>
            <?php
            if ($this->tank_auth->get_admin_access_role() === 'mas')
            {
                ?>
                <span>
                    <p class="event-txt">Event & Tourn. Allocation/ <a class="add-btn" href="/">Add Event</a></p>
                    
                    <!-- <a href="<?php echo base_url('tournament-allocation'); ?>" class="btn btn-sm btn_text_white plain_red">
                        <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                        <span>Back To Event List</span>
                    </a>  -->
                </span>
                <?php
            }
            ?>
        </div>
    </div>
    <div class="">
        <div class="page_card event-page" style="padding: 30px;">
            <div class="event-header">Create Event</div>
            <form method="post" action="javascript:void();" name="tournament_allocation_form" id="tournament_allocation_form">
                <div class="feedback_admin_form">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                
                                    <label for="event_name">Event Name</label>
                                <span class="has-float-label custom-float-label">
                                    <input type="text" name="event_name" id="event_name" class="form-control" placeholder=" Enter Event Name"> 
                                    
                                    <span id="err-event_name" class="form_error"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <?php 
                    ?>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                 <label for="event_location">Event Location</label>
                                <span class="has-float-label custom-float-label">
                                    <input type="text" name="event_location" id="event_location" class="form-control" placeholder="  Enter Event Location">
                                   
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class=" stc form-group form_row">
                                
                                    <label for="state_cpo_name">State/CPO</label>
                                <span class="has-float-label custom-float-label">
                                    <select name="state_cpo_name" id="state_cpo_name" class="form-control choosen"  data-placeholder="Assign Event to">
                                        <option value="-">Select state /CPO</option>
                                        <?php
                                        foreach (get_state_cpo_list() as $statecpo)
                                        {
                                            ?>
                                            <option value="<?php echo $statecpo['state_cpo_name']; ?>"><?php echo $statecpo['state_cpo_name']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <span id="err-state_cpo_name" class="form_error"></span>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                
                                    <label for="event_year">Select Year</label>
                                <span class="has-float-label custom-float-label">
                                    <select  name="event_year" id="event_year" class="form-control choosen" data-placeholder="Select Year">
                                        <option value=""> Select event year</option>
                                       <?php foreach($ref_event_year as $event_year){?>
                                            <option value="<?php echo $event_year->first_year?>"><?php echo $event_year->first_year?></option>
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
                                        <div class="form-group form_row m-b-t20 has-icon">
                                            <label for="reg_start_date">Start Date</label>
                                            <span class="has-float-label custom-float-label ">
                                                <input type="text"  class="form-control date-input-icon"  name="reg_start_date" id="reg_start_date" autocomplete="off" >            
                                                  <i class="fa fa-calendar calendar-icon"></i>
                                                <span id="err-reg_start_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20 has-icon">
                                            <label for="reg_end_date">End Date</label>
                                            <span class="has-float-label custom-float-label">
                                                <input  autocomplete="off" type="text" name="reg_end_date" id="reg_end_date" class="form-control date-input-icon" >
                                                 <i class="fa fa-calendar calendar-icon"></i>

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
                                        <div class="form-group form_row m-b-t20 has-icon">
                                            <label for="ta_start_date">Start Date</label>
                                            <span class="has-float-label custom-float-label">
                                                <input autocomplete="off" type="text" name="ta_start_date" id="ta_start_date" class="form-control date-input-icon">
                                                     <i class="fa fa-calendar calendar-icon"></i>

                                                <span id="err-ta_start_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20 has-icon">
                                             <label for="ta_end_date">End Date</label>
                                            <span class="has-float-label custom-float-label">
                                                <input autocomplete="off" type="text" name="ta_end_date" id="ta_end_date" class="form-control date-input-icon">
                                                 <i class="fa fa-calendar calendar-icon"></i>

                                                <span id="err-ta_end_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-12 ">
                            <div class="form-group form_row">
                                    <label for="sports_name">Sport</label>
                                <span class="has-float-label custom-float-label ">
                                    <select multiple="true" name="sports_name[]" id="sports_name" class="form-control choosen"  data-placeholder="Select Sports" >
                                        <option value=""></option>
                                        <?php
                                        foreach ($ref_sports as $sports)
                                        {
                                            ?>
                                            <option value="<?php echo $sports->sport_id; ?>">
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
                                <span><input type="checkbox" name="chkother" id="chkother" value="1" onclick="showOtherField()"></span>
                                <span id="err-chkother" class="form_error"></span>
                            </div>
                            <div class="form-group form_radio flex_wrap">
                                <input type="text" name="event_other" id="event_other" class="form-control" placeholder="Others" style="display: none;"> 
                                <input type="hidden" name="event_other_hidden" id="event_other_hidden" class="form-control" placeholder="hidden">
                                <span id="err-event_other" class="form_error"></span>
                            </div>
                        </div>
                                        
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group form_radio" style="margin-bottom: -10px">
                                <label class="radio_label">Show on Portal</label>
                                <span><input type="radio" name="show_on_web" value="1"> Yes</span>
                                <span><input type="radio" name="show_on_web" value="0"> No</span>
                            </div>
                            <span id="err-show_on_web" class="form_error"></span>
                        </div> 

                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form_row m-b-t0 form_btn_div justify_content_end">
                                <button type="submit" class="btn btn-sm btn_text_white plain_green btn-m_rt0 submit-btn">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>                       
                </div>
                </div>
            </form>
        </div>
    </div>
</div>


<script type="text/javascript">
    $(document).ready(function() {
        $('#reg_start_date,#reg_end_date,#ta_end_date,#ta_start_date,#dob_bclk .input-group.date')
        .datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
         todayHighlight: true        
        });
    
        $("#tournament_allocation_form").on('submit', function(event) {
            swal({
                icon: 'success',
                text: '<?php echo $this->lang->line('ta_confirm_tournament_add'); ?>',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6bd098',
                confirmButtonText: 'Yes',
                cancelButtonText: "No"
            })
            .then(function(val) {
                if (val.value) {
                    $.ajax({
                        type: 'POST',
                        url: ALSP.f.path('admin/tournament_allocation/tournament_allocation_insert'),
                        data: $('#tournament_allocation_form').serialize(),
                        dataType: 'json',
                        success: function(data) {
                            if (data.status === 'success') {
                                swal({
                                    icon: 'success',
                                    type: 'success',
                                    text: '<?php echo $this->lang->line('ta_success_tournament_add'); ?>',
                                    timer: 1000,
                                    showConfirmButton: false
                                })
                                .then(function(){
                                      window.location.href = $path + 'tournament-allocation';
                                })
                                    
                               
                            } else if (data.status === 'error') {
                                $.each(data.data, function(index, val) {
                                  $(index).html(val);
                              })
                            }
                        }
                    });
                }
            });
            return false;
        });
    });
    
    function showOtherField(){
        var chkother=document.getElementById('chkother').checked;
        if(chkother==true){     

            $('#sports_name').chosen('destroy');
            $("#sports_name").attr("disabled", true);
            $("#event_other").css("display", "inline-block");            
            document.getElementById('event_other_hidden').value='Other';
            $("#err-sports_name").html("");

        }else{
            $("#sports_name").attr("disabled", false);
            $('#sports_name').chosen('add');           
            $("#event_other").css("display", "none");
            document.getElementById('event_other_hidden').value='Otherchange';
            $("#err-event_other").html("");
           
        }
    
    }
   
</script>
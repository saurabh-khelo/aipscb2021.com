<style>
    .page_card {
        display: inline-block;
        width: 100%;
        margin-top: 30px;
    }
</style>
<div class="page_container">
    <div class="container w_m_100">
        <div class="page_header m-t30">
            <h4>Event / Tournament Setup & Allocation Form</h4>
            <?php
            if ($this->tank_auth->get_admin_access_role() === 'mas')
            {
                ?>
                <span>
                    <a href="<?php echo base_url('tournament-allocation'); ?>" class="btn btn-sm btn_text_white plain_red">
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
        <div class="page_card">
            <form method="post" action="javascript:void();" name="tournament_allocation_form" id="tournament_allocation_form">
                <div class="feedback_admin_form">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                <span class="has-float-label">
                                    <input type="text" name="event_name" id="event_name" class="form-control" placeholder="Event Name">
                                    <label for="event_name">Event Name</label>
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
                                <span class="has-float-label">
                                    <input type="text" name="event_location" id="event_location" class="form-control" placeholder="Event Location">
                                    <label for="event_location">Event Location</label>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                <span class="has-float-label">
                                    <select name="state_cpo_name" id="state_cpo_name" class="form-control choosen" data-placeholder="Assign Event to">
                                        <option value="-">-</option>
                                        <?php
                                        foreach (get_state_cpo_list() as $statecpo)
                                        {
                                            ?>
                                            <option value="<?php echo $statecpo['state_cpo_name']; ?>"><?php echo $statecpo['state_cpo_name']; ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                    <label for="state_cpo_name">State/CPO</label>
                                    <span id="err-state_cpo_name" class="form_error"></span>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                <span class="has-float-label">
                                    <select  name="event_year" id="event_year" class="form-control choosen" data-placeholder="Select Year">
                                        <option value=""></option>
                                        <option value="2018">2018</option>
                                        <option value="2019">2019</option>
                                        <option value="2020">2020</option>
                                        <option value="2021">2021</option>
                                        <option value="2022">2022</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                    </select>
                                    <label for="event_year">Select Year</label>
                                    <span id="err-event_year" class="form_error"></span>
                                </span>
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
                                                <input  autocomplete="off" type="text" name="reg_start_date" id="reg_start_date" class="form-control" placeholder="Start Date">
                                                <label for="reg_start_date">Start Date</label>
                                                <span id="err-reg_start_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">
                                            <span class="has-float-label">
                                                <input  autocomplete="off" type="text" name="reg_end_date" id="reg_end_date" class="form-control" placeholder="End Date">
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
                                            <span class="has-float-label">
                                                <input autocomplete="off" type="text" name="ta_start_date" id="ta_start_date" class="form-control" placeholder="Event Start Date">
                                                <label for="ta_start_date">Event Start Date</label>
                                                <span id="err-ta_start_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                        <div class="form-group form_row m-b-t20">
                                            <span class="has-float-label">
                                                <input autocomplete="off" type="text" name="ta_end_date" id="ta_end_date" class="form-control" placeholder="Event End Date">
                                                <label for="ta_end_date">Event End Date</label>
                                                <span id="err-ta_end_date" class="form_error"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                <span class="has-float-label">
                                    <select multiple="true" name="sports_name[]" id="sports_name" class="form-control choosen" data-placeholder="Select Sports" >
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
                                    <label for="sports_name">Select Sports</label>
                                    <span id="err-sports_name" class="form_error"></span>
                                </span>                               
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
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
                    </div>                   
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form_row m-b-t0 form_btn_div justify_content_end">
                                <button type="submit" class="btn btn-sm btn_text_white plain_green btn-m_rt0">
                                    <i class="fa fa-sign-in icon_p_rt5" aria-hidden="true"></i>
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
            format: 'yyyy-mm-dd'           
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
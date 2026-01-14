<style>
    .form_btn_div button {
        margin-right: 0;
    }
</style>
<div class="page_container">
    <div class="block_fluid_container w_100">
        <div class="page_header m-t30">
            <h4>Feedback/Query</h4>
            <span>
                <a href="<?php echo base_url('feedback-suggestion-dashboard');?>" class="btn btn-sm header_btn plain_red">
                    <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                    <span>Go Back</span>
                </a>
                <?php
                if ($this->tank_auth->get_admin_access_role() === 'mas')
                {
                    ?>
                    <a href="<?php echo base_url('feedback-suggestion-setting'); ?>" class="btn btn-sm btn_text_white plain_blue btn_m_lt">
                        <i class="fa fa-cog icon_p_rt5" aria-hidden="true"></i>
                        <span>Setting</span>
                    </a>
                    <?php
                }
                ?>
            </span>
        </div>
    </div>
    <div class="block_fluid_container w_100">
        <div class="page_card">
            <div class="row">
                <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                    <div class="feedback_form_buttns">
                        <ul class="list-unstyled">
                            <li>
                                <a href="<?php echo base_url('feedback-suggestion?status=s_resolved'); ?>" class="big_btn_custom big_btn_success">
                                    <span text-color="green"><?php echo $fdbk_resolved; ?></span>
                                    <strong>Resolved</strong>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('feedback-suggestion?status=s_reopened'); ?>" class="big_btn_custom big_btn_warning">
                                    <span text-color="yellow"><?php echo $fdbk_reopen; ?></span>
                                    <strong>Reopened</strong>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url('feedback-suggestion?status=s_pending'); ?>" class="big_btn_custom big_btn_danger">
                                    <span text-color="red"><?php echo $fdbk_pending; ?></span>
                                    <strong>Pending</strong>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-9 col-md-12 col-sm-12 col-xs-12">
                    <form action="<?php echo current_url(); ?>" method="GET" id="f_search">
                        <div class="feedback_admin_form">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group form_row">
                                        <span class="has-float-label">
                                            <select name="event_type" id="f_event_type" class="form-control" data-placeholder="Event Type">
                                                <option value=""></option>
                                                <option value="general">General</option>
                                                <optgroup label="Event">
                                                    <?php foreach (aipscb_events_list() as $event) { ?>
                                                        <option value="<?php echo $event['event_id']; ?>"><?php echo $event['event_name']; ?></option>
                                                    <?php } ?>
                                                </optgroup>
                                            </select>
                                            <label for="f_event_type">Event Type</label>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group form_row">
                                        <span class="has-float-label">
                                            <select name="ticket_date" id="f_ticket_date" class="form-control" data-placeholder="Ticket Date">
                                                <option value=""></option>
                                                <option value="td_today">Today</option>
                                                <option value="td_7last">Last 7 Days</option>
                                                <option value="td_all">All</option>
                                            </select>
                                            <label for="f_ticket_date">Ticket Date</label>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group form_row">
                                        <span class="has-float-label">
                                            <select name="status" id="f_status" class="form-control" data-placeholder="Status">
                                                <option value=""></option>
                                                <option value="s_pending">Pending</option>
                                                <option value="s_resolved">Resolved</option>
                                                <option value="s_reopened">Reopened</option>
                                            </select>
                                            <label for="f_status">Status</label>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="form-group form_row">
                                        <span class="has-float-label">
                                            <select name="rating" id="f_rating" class="form-control" data-placeholder="Rating">
                                                <option value=""></option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                                <option value="5">5</option>
                                            </select>
                                            <label for="f_rating">Rating</label>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="form-group form_row">
                                        <span class="has-float-label">
                                            <input type="text" name="rqf_name" id="f_rqf_name" class="form-control" placeholder="Name">
                                            <label for="f_rqf_name">Name</label>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">                    
                                    <div class="form-group form_row">
                                        <span class="has-float-label">
                                            <input type="text" name="rqf_number" id="f_rqf_number" class="form-control" placeholder="Number">
                                            <label for="f_rqf_number">Number</label>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                    <div class="form-group form_row">
                                        <span class="has-float-label">
                                            <input type="text" name="rqf_ticket_id" id="f_rqf_ticket_id" class="form-control" placeholder="Ticket ID">
                                            <label for="f+f_rqf_ticket_id">Ticket ID</label>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                    <?php
                                    if ($this->tank_auth->get_admin_access_role() === 'mas')
                                    {
                                        ?>
                                        <div class="form-group form_row">
                                            <span class="has-float-label">
                                                <select name="assigned_to" id="f_assigned_to" class="form-control" data-placeholder="Assigned To">
                                                    <option value=""></option>
                                                    <?php
                                                    foreach (fh_get_assignto_db_name() as $assigntok => $assigntov)
                                                    {
                                                        if ($assigntok != 'evt_mng')
                                                        {
                                                            echo '<option value="'.$assigntok.'">';
                                                            echo $assigntov;
                                                            echo'</option>';
                                                        }
                                                        else
                                                        {
                                                            echo '<optgroup label="'.$assigntov.'">';
                                                            foreach (aipscb_events_list(true) as $event)
                                                            {
                                                                if (array_key_exists($event['event_id'], $eo_assigned))
                                                                {
                                                                    echo '<option value="'.$eo_assigned[$event['event_id']][0].'">';
                                                                    echo $event['event_name'] .' :- '. $eo_assigned[$event['event_id']][1];
                                                                    echo '</option>';
                                                                }
                                                            }
                                                            echo '</optgroup>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <label for="f_assigned_to">Assigned To</label>
                                            </span>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                    <div class="form_row m-b-t0 form_btn_div justify_content_end">
                                        <button type="submit" class="btn btn-sm btn_text_white plain_green">
                                            <i class="fa fa-filter icon_p_rt5" aria-hidden="true"></i>
                                            Apply Filter
                                        </button>
                                        <?php
                                        if ($_get && count($_get)>0)
                                        {
                                            ?>
                                            <a href="<?php echo base_url('feedback-suggestion'); ?>" class="btn btn-sm btn_text_white plain_red btn_m_lt">
                                                <i class="fa fa-undo icon_p_rt5" aria-hidden="true"></i>
                                                Reset
                                            </a>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <?php
                            if ($this->input->get('user_id',true))
                            {
                                $_f_name = allsport_profile_name(($this->input->get('user_id',true)));
                                if ($_f_name !== 'N/A')
                                {
                                    $xerox_get = $this->input->get();
                                    unset($xerox_get['user_id']);
                                    echo '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-right w_100 m-b-t0 m-t15">All Feedback of: <span class="badge badge-default"> '.$_f_name.' <a href="'.base_url('feedback-suggestion?'.http_build_query($xerox_get)).'" style="color: #fff;"><i class="glyphicon glyphicon-remove"></i></a></span></div>';
                                }
                            }
                            ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="block_fluid_container w_100">
        <div class="page_card m-b-t30">
            <div class="feedback_custom_table">
                <table class="table no-footer table-striped" id="f_table"></table>
            </div>
        </div>
    </div>
</div>
<div class="sugg_box" style="display: none;"><i class="glyphicon glyphicon-remove pull-right sugg_box_close"></i><ul class="sugg_result_ul"></ul></div>
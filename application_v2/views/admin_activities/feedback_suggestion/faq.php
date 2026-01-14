<div class="page_container">
    <div class="block_fluid_container w_100">
        <div class="page_header m-t30">
            <h4>FAQ</h4>
            <span>
                <a href="<?php echo base_url('feedback-suggestion-dashboard'); ?>" class="btn btn-sm header_btn plain_red">
                    <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                    <span>Go Back</span>
                </a>
                <a href="<?php echo base_url('feedback-suggestion-create-posts'); ?>" class="btn btn-sm btn_text_white plain_green btn_m_lt">
                    <i class="fa fa-plus icon_p_rt5" aria-hidden="true"></i>
                    <span>Create Post</span>
                </a>
            </span>
        </div>
    </div>
    <div class="block_fluid_container w_100">
        <div class="page_card">
            <form action="<?php echo current_url(); ?>" method="GET" id="f_search">
                <div class="feedback_admin_form">
                    <div class="row">
                        <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
                            <div class="form-group form_row mbl_m_bt20">
                                <span class="has-float-label">
                                    <select name="event_type" id="f_event_type" class="form-control chsn" data-placeholder="Event Type">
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
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <div class="form_row m-b-t0 form_btn_div justify_content_end mbl_height_100">
                                <button type="submit" class="btn btn-sm btn_text_white plain_green btn-m_rt0">
                                    <i class="fa fa-filter icon_p_rt5" aria-hidden="true"></i>
                                    Apply Filter
                                </button>
                                <?php
                                if ($_get && count($_get)>0)
                                {
                                    ?>
                                    <a href="<?php echo base_url('feedback-suggestion-faq'); ?>" class="btn btn-sm btn_text_white plain_red btn_m_lt mbl_m_t15">
                                        <i class="fa fa-undo icon_p_rt5" aria-hidden="true"></i>
                                        Reset
                                    </a>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="block_fluid_container w_100">
        <div class="page_card m-b-t30">
            <div class="feedback_custom_table">
                <table class="table no-footer" id="f_table"></table>
            </div>
        </div>
    </div>
</div>
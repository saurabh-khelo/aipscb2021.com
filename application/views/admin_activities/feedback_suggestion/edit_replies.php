<style>
    .page_card {
        display: inline-block;
        width: 100%;
        margin-top: 30px;
    }

    .feedback_admin_form_header h5 {
        color: #464457;
        font-size: 16px;
        font-weight: 600;
        margin: 0px 0 7px;
    }
</style>
<div class="page_container">
    <div class="container w_m_100">
        <div class="page_header m-t30">
            <h4>Edit Post</h4>
            <span>
                <a href="<?php echo base_url('feedback-suggestion-timeline/'.$feedbackid); ?>" class="btn btn-sm header_btn plain_red">
                    <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                    <span>Go Back</span>
                </a>
            </span>
        </div>
    </div>
    <div class="container w_m_100">
        <div class="page_card" style="margin-bottom: 30px;">
            <div class="feedback_admin_form">
                <?php
                if ($senderuser == 'aipscb')
                {
                    ?>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                <span class="has-float-label">
                                    <select id="fdbk_type" class="form-control">
                                        <option value="">Select Post Category</option>
                                        <?php
                                        foreach (fh_get_feedback_name_db_view() as $catg_val => $catg_txt)
                                        {
                                            if ($feedbacktype == $catg_val)
                                            {
                                                echo '<option value="'.$catg_val.'" selected>'.$catg_txt.'</option>';
                                            }
                                            else
                                            {
                                                echo '<option value="'.$catg_val.'">'.$catg_txt.'</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                    <label for="fdbk_type">Select Post Category</label>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                            <div id="fdbk_type_event_block" class="<?php echo $feedbacktype=='event'?'':'hide'; ?>">
                                <div class="form-group form_row">
                                    <span class="has-float-label">
                                        <select id="fdbk_type_event" class="form-control" <?php echo $feedbacktype=='event'?'':'disabled=""'; ?>>
                                            <option value="">Select Event</option>
                                            <?php
                                            foreach (aipscb_events_list(true) as $event)
                                            {
                                                echo '<option value="'.$event['event_id'].'" '.($event['event_id'] == $feedbacktypeid ? 'selected' : '').'>';
                                                echo $event['event_name'];
                                                echo '</option>';
                                            }
                                            ?>
                                        </select>
                                        <label for="fdbk_type_event">Select Event</label>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }

                if ( ! is_null($title))
                {
                    ?>
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                <span class="has-float-label">
                                    <input type="text" id="fdbk_title" class="form-control" placeholder="Type Post Title" value="<?php echo $title; ?>" />
                                    <label for="fdbk_title">Type Post Title</label>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>

                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group form_row">
                            <?php
                            if ($senderuser == 'aipscb')
                            {
                                ?>
                                <div class="feedback_admin_form_header">
                                    <h5>Post Description</h5>
                                </div>
                                <?php
                            }
                            ?>
                            <input type="file" id="fdbk_img" accept=".png, .jpg, .jpeg, .pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />
                            <textarea id="fdbk_html" class="click2edit" placeholder="Type Post Description...."><?php echo htmlspecialchars_decode($message); ?></textarea>
                            <div class="feedback_entry_img_upload">
                                <ul class="list-inline" id="uploaded">
                                    <?php
                                    if ( ! is_null($files))
                                    {
                                        foreach ($files as $hold_image)
                                        {
                                            ?>
                                            <li class="list-inline-item uimgbox">
                                                <?php
                                                if ($enterby == 'querier')
                                                {
                                                    if ($hold_image->type == '.doc' || $hold_image->type == '.docx')
                                                    {
                                                        ?>
                                                        <span>
                                                            <img src="<?php echo base_url('assets/feedback/img/doclogo.png'); ?>" alt=""/>
                                                        </span>
                                                        <?php
                                                    }
                                                    else if ($hold_image->type == '.pdf')
                                                    {
                                                        ?>
                                                        <span>
                                                            <img src="<?php echo base_url('assets/feedback/img/pdflogo.png'); ?>" alt=""/>
                                                        </span>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                        <span>
                                                            <img src="<?php echo $this->config->item('event_aipscb_url') . $hold_image->path . '/' . $hold_image->name; ?>" alt=""/>
                                                        </span>
                                                        <?php
                                                    }
                                                }
                                                else
                                                {
                                                    if ($hold_image->type == '.doc' || $hold_image->type == '.docx')
                                                    {
                                                        ?>
                                                        <span>
                                                            <img src="<?php echo base_url('assets/feedback/img/doclogo.png'); ?>" alt=""/>
                                                        </span>
                                                        <a href="javascript:;" class="btn btn_text_white plain_red btn-sm delete_img f_smaller" data-id="<?php echo $hold_image->file_id; ?>">Delete</a>
                                                        <?php
                                                    }
                                                    else if ($hold_image->type == '.pdf')
                                                    {
                                                        ?>
                                                        <span>
                                                            <img src="<?php echo base_url('assets/feedback/img/pdflogo.png'); ?>" alt=""/>
                                                        </span>
                                                        <a href="javascript:;" class="btn btn_text_white plain_red btn-sm delete_img f_smaller" data-id="<?php echo $hold_image->file_id; ?>">Delete</a>
                                                        <?php
                                                    }
                                                    else
                                                    {
                                                        ?>
                                                        <span>
                                                            <img src="<?php echo base_url() . $hold_image->path . '/' . $hold_image->name; ?>" alt=""/>
                                                        </span>
                                                        <a href="javascript:;" class="btn btn_text_white plain_red btn-sm delete_img f_smaller" data-id="<?php echo $hold_image->file_id; ?>">Delete</a>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </li>
                                            <?php
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <?php
                if ($senderuser == 'aipscb')
                {
                    ?>
                    <div class="row m-t30">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="form-group form_row">
                                <span class="has-float-label">
                                    <textarea id="seo_desc" class="form-control" rows="8" placeholder="SEO Description"><?php echo $seo_desc; ?></textarea>
                                    <label for="seo_desc">SEO Description</label>
                                </span>
                                <span id="seo_desc_info"></span>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>

                <div class="form_row m-b-t0 form_btn_div justify_content_end">
                    <button id="fdbk_html_reply" class="btn btn_text_white plain_green btn-width-lg btn-m_rt0">
                        <i class="fa fa-sign-in icon_p_rt5" aria-hidden="true"></i>
                        Update
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
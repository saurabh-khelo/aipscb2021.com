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
            <h4>Create Post</h4>
            <span>
                <a href="<?php echo base_url('feedback-suggestion-faq'); ?>" class="btn btn-sm header_btn plain_red">
                    <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                    <span>Go Back</span>
                </a>
            </span>
        </div>
    </div>
    <div class="container w_m_100 m-b-t30">
        <div class="page_card">
            <div class="feedback_admin_form">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                        <div class="form-group form_row">
                            <span class="has-float-label">
                                <select id="fdbk_type" class="form-control">
                                    <option value="">Select Post Category</option>
                                    <?php
                                    foreach (fh_get_feedback_name_db_view() as $catg_val => $catg_txt)
                                    {
                                        echo '<option value="'.$catg_val.'">'.$catg_txt.'</option>';
                                    }
                                    ?>
                                </select>
                                <label for="fdbk_type">Select Post Category</label>
                            </span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                        <div id="fdbk_type_event_block" class="hide">
                            <div class="form-group form_row">
                                <span class="has-float-label">
                                    <select id="fdbk_type_event" class="form-control" disabled="">
                                        <option value="">Select Event</option>
                                        <?php
                                        foreach (aipscb_events_list(true) as $event)
                                        {
                                            echo '<option value="'.$event['event_id'].'">'.$event['event_name'].'</option>';
                                        }
                                        ?>
                                    </select>
                                    <label for="fdbk_type_event">Select Event</label>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group form_row">
                            <span class="has-float-label">
                                <input type="text" id="fdbk_title" class="form-control" placeholder="Type Post Title"/>
                                <label for="fdbk_title">Type Post Title</label>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group form_row m-b-t0">
                            <div class="feedback_admin_form_header">
                                <h5>Post Description</h5>
                            </div>
                            <input type="file" id="fdbk_img" accept=".png, .jpg, .jpeg, .pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />
                            <textarea id="fdbk_html" class="click2edit" placeholder=""></textarea>
                            <div class="feedback_entry_img_upload">
                                <ul class="list-inline" id="uploaded">
                                    <?php
                                    if ( ! is_null($hold_images))
                                    {
                                        foreach ($hold_images as $hold_image)
                                        {
                                            if ($hold_image->type == '.doc' || $hold_image->type == '.docx')
                                            {
                                                $url = 'assets/feedback/img/doclogo.png';
                                            }
                                            else if ($hold_image->type == '.pdf')
                                            {
                                                $url = 'assets/feedback/img/pdflogo.png';
                                            }
                                            else
                                            {
                                                $url = $hold_image->path.'/'.$hold_image->name;
                                            }
                                            ?>
                                            <li class="list-inline-item uimgbox">
                                                <span>
                                                    <img src="<?php echo base_url($url);?>" alt=""/>
                                                </span>
                                                <a href="javascript:;" class="btn btn_text_white plain_red btn-sm delete_img f_smaller" data-id="<?php echo $hold_image->file_id; ?>">Delete</a>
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

                <div class="row m-t30">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group form_row">
                            <span class="has-float-label">
                                <textarea id="seo_desc" class="form-control" rows="8" placeholder="SEO Description"></textarea>
                                <label for="seo_desc">SEO Description</label>
                            </span>
                            <span id="seo_desc_info"></span>
                        </div>
                    </div>
                </div>

                <div class="form_row m-b-t0 form_btn_div justify_content_end">
                    <button id="fdbk_html_reply" class="btn btn_text_white plain_green btn-width-lg btn-m_rt0">
                        <i class="fa fa-sign-in icon_p_rt5" aria-hidden="true"></i>
                        Submit
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
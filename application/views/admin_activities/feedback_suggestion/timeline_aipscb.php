<section class="feedback_section">
    <div class="container">
        <div class="page_header m-b-t30">
            <div class="switch_panel">
                <ul class="list-inline">
                    <li>
                        <div class="switch_time">
                            <span class="switch switch_label" data-chkbox="checkBox21">Show Feedback</span>
                            <span class="switch-time" data-chkbox="checkBox21"><?php echo ($obj_entry->is_active == 1 && strtotime($obj_entry->is_active_date)) ? '<i class="fa fa-clock-o icon_p_rt5"></i> '.date('h:i a d.m.Y',strtotime($obj_entry->is_active_date)) : ''; ?></span>
                        </div>
                        <div class="checkbox-group-switch">
                            <label class="flpCrcleBox" for="checkBox21">
                                <input type="checkbox" id="checkBox21" <?php if ($obj_entry->is_active == 1) { ?>checked=""<?php } ?>>
                                <span class="switch"></span>
                                <span class="toggle"></span>
                            </label>
                        </div>
                    </li>
                </ul>
            </div>
            <span>
                <a href="<?php echo base_url('feedback-suggestion-timeline-reply-edit/'.$obj_reply_first->reply_id); ?>" class="btn btn-sm header_btn plain_green">
                    <i class="fa fa-pencil icon_p_rt5" aria-hidden="true"></i>
                    <span>Edit Post</span>
                </a>
                <a href="<?php echo base_url('feedback-suggestion-faq'); ?>" class="btn btn-sm header_btn plain_red btn_m_lt">
                    <i class="fa fa-reply icon_p_rt5" aria-hidden="true"></i>
                    <span>Go Back</span>
                </a>
            </span>
        </div>
        <?php

        ////////////////////////////////////////////////////////
        // query raised   - pending  | First                  //
        // query resolved - resolved | Last / Conv - editable //
        // query reopened - reopened | Last / Conv            //
        // query resolved - resolved | Last / Conv - editable //
        // query reopened - reopened | Last / Conv            //
        ////////////////////////////////////////////////////////

        if (isset($obj_reply_first))
        {
            $files = array_key_exists($obj_reply_first->reply_id, $obj_files) ? $obj_files[$obj_reply_first->reply_id] : array();
            ?>
            <div class="page_card" data-reply-id="<?php echo $obj_reply_first->reply_id; ?>">
                <div class="name_header d_flex">
                    <div class="post_user_name">
                        <span>
                            <img src="<?php echo base_url('assets/feedback/img/aipscb.png');?>" alt="">
                        </span>
                        <a href="javascript:;">
                            <span>AIPSCB</span>
                            <small>Admin</small>
                        </a>
                    </div>
                    <div class="event_name">
                        <?php
                        echo '<span>'.strtoupper($fdbk_ctg).'</span>';
                        if ($obj_entry->feedbacktype == 'event')
                        {
                            echo '<span>'.event_name($obj_entry->feedbacktypeid).'</span>';
                        }
                        ?>
                    </div>
                </div>
                <div class="date_n_rating d_flex">
                    <span>
                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                        <small><?php echo date('h:i a d.m.Y', strtotime($obj_entry->enterdt)); ?></small>
                    </span>
                </div>
                <div class="post_content">
                    <h3><?php echo $obj_entry->title; ?></h3>
                    <p><?php echo htmlspecialchars_decode(nl2br($obj_reply_first->message)); ?></p>
                </div>
                <div class="feedback_uploaded_img m-t30">
                    <ul class="list-inline">
                        <?php
                        $domain = base_url();
                        foreach ($files as $file)
                        {
                            $file_typ = $file[1];
                            if ($file_typ == '.doc' || $file_typ == '.docx')
                            {
                                ?>
                                <li class="doc_thumb_li" data-rfile_id="<?php echo $file[2]; ?>">
                                    <span class="doc_thumb_preview">
                                        <a href="javascript:;">
                                            <img src="<?php echo base_url('assets/feedback/img/doclogo.png'); ?>" alt=""/>
                                        </a>
                                    </span>
                                </li>
                                <?php
                            }
                            else if ($file_typ == '.pdf')
                            {
                                ?>
                                <li class="pdf_thumb_li" data-rfile_id="<?php echo $file[2]; ?>">
                                    <span class="pdf_thumb_preview">
                                        <a href="<?php echo $domain.$file[0]; ?>" data-fancybox data-options='{"buttons": ["fullScreen","download","close"]}'>
                                            <img src="<?php echo base_url('assets/feedback/img/pdflogo.png'); ?>" alt=""/>
                                        </a>
                                    </span>
                                </li>
                                <?php
                            }
                            else
                            {
                                $url = $domain.$file[0];
                                ?>
                                <li class="img_thumb_li" data-rfile_id="<?php echo $file[2]; ?>">
                                    <span class="img_thumb_preview">
                                        <a href="<?php echo $url; ?>" data-fancybox data-options='{"buttons": ["fullScreen","download","close"]}'>
                                            <img src="<?php echo $url; ?>" alt=""/>
                                        </a>
                                    </span>
                                </li>
                                <?php
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</section>
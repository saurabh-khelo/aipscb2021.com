<style>
    .page_card {
        display: inline-block;
        width: 100%;
        margin-top: 0px;
        padding: 20px;
        margin-bottom: 30px;
    }
</style>
<section class="feedback_section">
    <div class="container">
        <div class="page_header m-b-t30">
            <span class="hide_in_phone"></span>
            <span class="phone_align_right">
                <a href="<?php echo base_url('feedback-suggestion'); ?>" class="btn btn-sm header_btn plain_red">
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
                            <img src="<?php echo allsport_profile_image($obj_entry->senderuserid); ?>" alt="">
                        </span>
                        <a href="javascript:;">
                            <span><?php echo allsport_profile_name($obj_entry->senderuserid); ?></span>
                            <small><?php echo get_user_sub_category_type($obj_entry->senderuserid); ?></small>
                        </a>
                    </div>
                    <div class="event_name">
                        <?php
                        echo '<span>'.$fdbk_ctg.'</span>';
                        if ($obj_entry->feedbacktype == 'event')
                        {
                            echo '<span>'.(event_name($obj_entry->feedbacktypeid)).'</span>';
                        }
                        if ($obj_entry->feedbackstatus == 'pending')
                        {
                            echo '<span class="label_custom label_danger display_inline">Pending</span>';
                        }
                        else if ($obj_entry->feedbackstatus == 'resolved')
                        {
                            echo '<span class="label_custom label_success display_inline">Resolved</span>';
                        }
                        else if ($obj_entry->feedbackstatus == 'reopened')
                        {
                            echo '<span class="label_custom label_warning display_inline">Reopened</span>';
                        }
                        ?>
                    </div>
                </div>
                <div class="date_n_rating d_flex">
                    <span>
                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                        <small><?php echo date('h:i a d.m.Y', strtotime($obj_entry->enterdt)); ?></small>
                    </span>
                    <ul class="list-inline">
                        <?php
                        for ($r=1; $r <= 5; $r++)
                        {
                            if ($r <= $obj_entry->rating_avg)
                            {
                                ?><li class="is_filled"><i class="fa fa-star" aria-hidden="true"></i></li><?php
                            }
                            else
                            {
                                ?><li><i class="fa fa-star-o" aria-hidden="true"></i></li><?php
                            }
                        }
                        ?>
                    </ul>
                </div>
                <div class="post_content">
                    <h3><?php echo $obj_entry->title; ?></h3>
                    <p><?php echo nl2br($obj_reply_first->message); ?></p>
                </div>
                <div class="feedback_uploaded_img m-t30">
                    <ul class="list-inline">
                        <?php
                        $domain = $obj_entry->senderuser == 'aipscb' ? base_url() : $event_aipscb_url;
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
                                        <a href="<?php echo $domain.$file[0]; ?>" data-fancybox="thumb-gallery-<?php echo $obj_reply_first->reply_id; ?>" data-options='{"buttons": ["fullScreen","download","close"]}'>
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
                                        <a href="<?php echo $url; ?>" data-fancybox="thumb-gallery-<?php echo $obj_reply_first->reply_id; ?>" data-options='{"buttons": ["fullScreen","download","close"]}'>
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

        if (isset($obj_reply_conversation) && is_array($obj_reply_conversation))
        {
            foreach ($obj_reply_conversation as $replies_order => $replies)
            {
                $files = array_key_exists($replies->reply_id, $obj_files) ? $obj_files[$replies->reply_id] : array();
                $rating = array_key_exists($replies->reply_id, $obj_rating) ? $obj_rating[$replies->reply_id] : 0;

                if ($replies->enterby === 'querier' && $replies->enterbyid == $obj_entry->senderuserid)
                {
                    $name = $ary_names[$replies->enterbyid];
                    $image = allsport_profile_image($obj_entry->senderuserid);
                    $type = get_user_sub_category_type($obj_entry->senderuserid);
                    $domain = $event_aipscb_url;
                }
                else
                {
                    $name = (($replies->enterby === 'evt_mng') ? $ary_names[$replies->enterbyid] : $ref_replyby[$replies->enterby]);
                    $image = base_url('assets/img/profile_small.jpg');
                    $type = ($replies->enterby === 'evt_mng') ? get_user_sub_category_type($replies->enterbyid) : $ref_replyby[$replies->enterby];
                    $domain = base_url();
                }
                ?>
                <div class="page_card p_relative flow_hidden" data-reply-id="<?php echo $replies->reply_id; ?>">
                    <div class="name_header d_flex">
                        <div class="post_user_name">
                            <span>
                                <img src="<?php echo $image; ?>" alt="">
                            </span>
                            <a href="javascript:;">
                                <span><?php echo $name; ?></span>
                                <small><?php echo $type; ?></small>
                            </a>
                        </div>
                        <div class="event_name">
                            <span></span>
                        </div>
                    </div>
                    <div class="date_n_rating d_flex">
                        <span>
                            <small><?php echo $ref_status[$replies->status]; ?></small>
                            <i class="fa fa-clock-o" aria-hidden="true"></i>
                            <small><?php echo date('h:i a d.m.Y', strtotime($replies->enterdt)); ?></small>
                        </span>
                        <?php
                        if ($replies->enterby !== 'querier')
                        {
                            ?>
                            <ul class="list-inline">
                                <?php
                                for ($r=1; $r <= 5; $r++)
                                {
                                    if ($r <= $rating)
                                    {
                                        ?><li class="is_filled"><i class="fa fa-star" aria-hidden="true"></i></li><?php
                                    }
                                    else
                                    {
                                        ?><li><i class="fa fa-star-o" aria-hidden="true"></i></li><?php
                                    }
                                }
                                ?>
                            </ul>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="post_content">
                        <p><?php echo ($replies->enterby === 'querier') ? nl2br($replies->message) : htmlspecialchars_decode($replies->message); ?></p>
                    </div>
                    <div class="feedback_uploaded_img m-t30">
                        <ul class="list-inline">
                            <?php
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
                                            <a href="<?php echo $domain.$file[0]; ?>" data-fancybox="thumb-gallery-<?php echo $replies->reply_id; ?>" data-options='{"buttons": ["fullScreen","download","close"]}'>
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
                                            <a href="<?php echo $url; ?>" data-fancybox="thumb-gallery-<?php echo $replies->reply_id; ?>" data-options='{"buttons": ["fullScreen","download","close"]}'>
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
                    <?php
                    if ($replies->enterby !== 'querier')
                    {
                        ?>
                        <div class="post_edit_btn">
                            <a href="<?php echo base_url('feedback-suggestion-timeline-reply-edit/'.$replies->reply_id); ?>">Edit</a>
                        </div>
                        <?php
                    }
                    ?>
                </div>
                <?php
            }
        }

        if (isset($obj_reply_last) && is_object($obj_reply_last) && count($obj_reply_last) > 0)
        {
            $files = array_key_exists($obj_reply_last->reply_id, $obj_files) ? $obj_files[$obj_reply_last->reply_id] : array();
            $rating = array_key_exists($obj_reply_last->reply_id, $obj_rating) ? $obj_rating[$obj_reply_last->reply_id] : 0;

            if ($obj_entry->feedbackstatus == 'pending' || $obj_entry->feedbackstatus == 'reopened')
            {
                if ($obj_reply_last->enterby === 'querier' && $obj_reply_last->enterbyid == $obj_entry->senderuserid)
                {
                    $name = $ary_names[$obj_reply_last->enterbyid];
                    $image = allsport_profile_image($obj_entry->senderuserid);
                    $type = get_user_sub_category_type($obj_entry->senderuserid);
                    $domain = $event_aipscb_url;
                }
                else
                {
                    $name = (($obj_reply_last->enterby === 'evt_mng') ? $ary_names[$obj_reply_last->enterbyid] : $ref_replyby[$obj_reply_last->enterby]);
                    $image = base_url('assets/img/profile_small.jpg');
                    $type = ($obj_reply_last->enterby === 'evt_mng') ? get_user_sub_category_type($obj_reply_last->enterbyid) : $ref_replyby[$obj_reply_last->enterby];
                    $domain = base_url();
                }
            }
            else if ($obj_entry->feedbackstatus == 'resolved')
            {
                $name = ($obj_reply_last->enterby === 'evt_mng') ? $ary_names[$obj_reply_last->enterbyid] : $ref_replyby[$obj_reply_last->enterby];
                $image = base_url('assets/img/profile_small.jpg');
                $type = ($obj_reply_last->enterby === 'evt_mng') ? get_user_sub_category_type($obj_reply_last->enterbyid) : $ref_replyby[$obj_reply_last->enterby];
                $domain = base_url();
            }
            ?>
            <div class="page_card p_relative flow_hidden" data-reply-id="<?php echo $obj_reply_last->reply_id; ?>">
                <div class="name_header d_flex">
                    <div class="post_user_name">
                        <span>
                            <img src="<?php echo $image; ?>" alt="">
                        </span>
                        <a href="javascript:;">
                            <span><?php echo $name; ?></span>
                            <small><?php echo $type; ?></small>
                        </a>
                    </div>
                    <div class="event_name">
                        <span></span>
                    </div>
                </div>
                <div class="date_n_rating d_flex">
                    <span>
                        <small><?php echo $ref_status[$obj_reply_last->status]; ?></small>
                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                        <small><?php echo date('h:i a d.m.Y', strtotime($obj_reply_last->enterdt)); ?></small>
                    </span>
                    <?php
                    if ($obj_reply_last->enterby !== 'querier')
                    {
                        ?>
                        <ul class="list-inline">
                            <?php
                            for ($r=1; $r <= 5; $r++)
                            {
                                if ($r <= $rating)
                                {
                                    ?><li class="is_filled"><i class="fa fa-star" aria-hidden="true"></i></li><?php
                                }
                                else
                                {
                                    ?><li><i class="fa fa-star-o" aria-hidden="true"></i></li><?php
                                }
                            }
                            ?>
                        </ul>
                        <?php
                    }
                    ?>
                </div>
                <div class="post_content">
                    <p><?php echo ($obj_reply_last->enterby === 'querier') ? nl2br($obj_reply_last->message) : htmlspecialchars_decode($obj_reply_last->message); ?></p>
                </div>
                <div class="feedback_uploaded_img m-t30">
                    <ul class="list-inline">
                        <?php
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
                                        <a href="<?php echo $domain.$file[0]; ?>" data-fancybox="thumb-gallery-<?php echo $obj_reply_last->reply_id; ?>" data-options='{"buttons": ["fullScreen","download","close"]}'>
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
                                        <a href="<?php echo $url; ?>" data-fancybox="thumb-gallery-<?php echo $obj_reply_last->reply_id; ?>" data-options='{"buttons": ["fullScreen","download","close"]}'>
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
                <?php
                if ($obj_reply_last->enterby !== 'querier')
                {
                    ?>
                    <div class="post_edit_btn">
                        <a href="<?php echo base_url('feedback-suggestion-timeline-reply-edit/'.$obj_reply_last->reply_id); ?>">Edit</a>
                    </div>
                    <?php
                }
                ?>
            </div>
            <?php
        }

        if ($obj_entry->feedbackstatus == 'pending' || $obj_entry->feedbackstatus == 'reopened')
        {
            ?>
            <div class="tt-wrapper-inner">
                <h4 class="tt-title-separator"><span></span></h4>
            </div>
            <div id="editor_reply_box" class="editor_reply_box">
                <div class="tt-wrapper-inner">
                    <div class="pt-editor form-default">
                        <h6 class="pt-title">Post Your Reply</h6>
                        <div class="form-group">
                            <input type="file" name="fdbk_img" id="fdbk_img" accept=".png, .jpg, .jpeg, .pdf, .doc, .docx, application/msword, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display:none;" />
                            <textarea name="fdbk_html" id="fdbk_html" class="click2edit"></textarea>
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
                                                <a href="javascript:;" class="btn btn-raised btn-danger btn-sm delete_img f_smaller" data-id="<?php echo $hold_image->file_id; ?>">Delete</a>
                                            </li>
                                            <?php
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <div class="pt-row">
                            <div class="col-auto">
                            </div>
                            <div class="col-auto">
                                <button id="fdbk_html_reply" class="btn btn-raised plain_green btn_text_white btn-width-lg">Reply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</section>
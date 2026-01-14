<section class="feedback_section">
    <div class="container">
        <div class="page_card m-b-t30">
            <div class="switch_panel">
                <ul class="list-inline">
                    <li>
                        <div class="switch_time">
                            <span class="switch switch_label" data-chkbox="checkBox20">Make Feedback Public</span>
                            <span class="switch-time" data-chkbox="checkBox20"><?php echo ($obj_entry->is_public == 1 && strtotime($obj_entry->is_public_date)) ? '<svg><use xlink:href="#icon-time"></use></svg> '.date('d M Y h:i a',strtotime($obj_entry->is_public_date)) : ''; ?></span>
                        </div>
                        <div class="checkbox-group-switch">
                            <label class="flpCrcleBox" for="checkBox20">
                                <input type="checkbox" id="checkBox20" <?php if ($obj_entry->is_public == 1) { ?>checked=""<?php } ?>>
                                <span class="switch"></span>
                                <span class="toggle"></span>
                            </label>
                        </div>
                    </li>
                    <li>
                        <div class="switch_time">
                            <span class="switch switch_label" data-chkbox="checkBox21">Show Feedback</span>
                            <span class="switch-time" data-chkbox="checkBox21"><?php echo ($obj_entry->is_active == 1 && strtotime($obj_entry->is_active_date)) ? '<svg><use xlink:href="#icon-time"></use></svg> '.date('d M Y h:i a',strtotime($obj_entry->is_active_date)) : ''; ?></span>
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
        </div>
        <?php
        if (false)
        {
            ?>
            <div class="tt-wrapper-inner">
                <div class="row">
                    <div class="col-lg-offset-5 col-md-offset-5 col-sm-offset-5 col-xs-offset-4 col-lg-7 col-md-7 col-sm-7 col-xs-7">
                        <div class="row">
                            <div class="col-lg-10 col-md-10 col-sm-10 col-xs-9 text-right">
                                <span class="switch" data-chkbox="checkBox20">Make Feedback Public</span>
                                <br><small class="switch-time" data-chkbox="checkBox20"><?php echo ($obj_entry->is_public == 1 && strtotime($obj_entry->is_public_date)) ? '<svg style="width:8px;height:8px;"><use xlink:href="#icon-time"></use></svg> '.date('d M Y h:i a',strtotime($obj_entry->is_public_date)) : ''; ?></small>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-3">
                                <div class="checkbox-group-switch">
                                    <label class="flpCrcleBox" for="checkBox20">
                                        <input type="checkbox" id="checkBox20" <?php if ($obj_entry->is_public == 1) { ?>checked=""<?php } ?>>
                                        <span class="switch"></span>
                                        <span class="toggle"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 20px;margin-bottom: 20px;">
                            <div class="col-lg-10 col-md-10 col-sm-10 col-xs-9 text-right">
                                <span class="switch" data-chkbox="checkBox21">Show Feedback</span>
                                <br><small class="switch-time" data-chkbox="checkBox21"><?php echo ($obj_entry->is_active == 1 && strtotime($obj_entry->is_active_date)) ? '<svg style="width:8px;height:8px;"><use xlink:href="#icon-time"></use></svg> '.date('d M Y h:i a',strtotime($obj_entry->is_active_date)) : ''; ?></small>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-3">
                                <div class="checkbox-group-switch">
                                    <label class="flpCrcleBox" for="checkBox21">
                                        <input type="checkbox" id="checkBox21" <?php if ($obj_entry->is_active == 1) { ?>checked=""<?php } ?>>
                                        <span class="switch"></span>
                                        <span class="toggle"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>

        <?php
        $edit_post = false;

        if ($obj_entry->is_public == 1)
        {
            if ($this->tank_auth->get_admin_access_role() === 'mas')
            {
                $edit_post = true;
            }
        }

        $ref_replyby = fh_get_assignto_db_name(1);
        $ref_status = array(
            'pending' => '<span class="tt-color03 tt-badge" style="cursor: context-menu;">Pending</span>',
            'resolved' => '<span class="tt-color03 tt-badge" style="cursor: context-menu;">Resolved</span>',
            'reopened' => '<span class="tt-color03 tt-badge" style="cursor: context-menu;">Reopened</span>'
        );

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
            <div class="tt-single-topic-list" data-reply-id="<?php echo $obj_reply_first->reply_id; ?>">
                <div class="tt-item">
                    <div class="tt-single-topic">
                        <div class="tt-item-header">
                            <div class="tt-item-info info-top">
                                <div class="tt-avatar-icon">
                                    <img src="<?php
                                    echo $obj_entry->senderuser == 'aipscb' 
                                    ? base_url("assets/img/profile_small.jpg") 
                                    : allsport_profile_image($obj_entry->senderuserid);
                                    ?>" alt="" class="img-circle">
                                </div>
                                <div class="tt-avatar-title">
                                    <a href="javascript:;" style="cursor: context-menu;">
                                        <?php
                                        echo $obj_entry->senderuser == 'aipscb' ? 'AIPSCB' : 
                                        allsport_profile_name($obj_entry->senderuserid);
                                        ?>
                                    </a>
                                </div>
                                <a href="javascript:;" class="tt-info-time" style="cursor: context-menu;">
                                    <i class="tt-icon"><svg><use xlink:href="#icon-time"></use></svg></i> 
                                    <?php echo date('d M Y h:i a', strtotime($obj_entry->enterdt)); ?>
                                </a>
                            </div>
                            <h3 class="tt-item-title">
                                <a href="javascript:;" style="cursor: context-menu;"><?php echo $obj_entry->title; ?></a>
                            </h3>
                            <div class="tt-item-tag">
                                <ul class="tt-list-badge">
                                    <?php
                                    if (isset($obj_entry->feedbacktype))
                                    {
                                        ?><li><a href="javascript:;" style="cursor: context-menu;"><span class="tt-color04 tt-badge" style="cursor: context-menu;"><?php echo $obj_entry->feedbacktype; ?></span></a></li><?php
                                    }
                                    if ($edit_post)
                                    {
                                        ?><li><a href="<?php echo base_url('feedback-suggestion-timeline-reply-edit/'.$obj_reply_first->reply_id); ?>"><span class="tt-color19 tt-badge">Edit</span></a></li><?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <div class="tt-item-description">
                            <p><?php echo htmlspecialchars_decode(nl2br($obj_reply_first->message)); ?></p>
                            <div class="feedback_uploaded_img">
                                <ul class="list-inline">
                                    <?php
                                    $domain = $obj_entry->senderuser == 'aipscb' ? base_url() : $event_aipscb_url;
                                    foreach ($files as $file)
                                    {
                                        $file_typ = $file[1];
                                        ?>
                                        <li class="list-inline-item" data-rfile_id="<?php echo $file[2]; ?>">
                                            <?php
                                            if ($file_typ == '.doc' || $file_typ == '.docx')
                                            {
                                                ?>
                                                <span class="doc_thumb_preview">
                                                    <a href="javascript:;">
                                                        <img src="<?php echo base_url('assets/feedback/img/doclogo.png'); ?>" alt=""/>
                                                    </a>
                                                </span>
                                                <?php
                                            }
                                            else if ($file_typ == '.pdf')
                                            {
                                                ?>
                                                <span class="pdf_thumb_preview">
                                                    <a href="<?php echo $domain.$file[0]; ?>" data-fancybox data-options='{"buttons": ["fullScreen","download","close"]}'>
                                                        <img src="<?php echo base_url('assets/feedback/img/pdflogo.png'); ?>" alt=""/>
                                                    </a>
                                                </span>
                                                <?php
                                            }
                                            else
                                            {
                                                $url = $domain.$file[0];
                                                ?>
                                                <span class="img_thumb_preview">
                                                    <a href="<?php echo $url; ?>" data-fancybox data-options='{"buttons": ["fullScreen","download","close"]}'>
                                                        <img src="<?php echo $url; ?>" alt=""/>
                                                    </a>
                                                </span>
                                                <?php
                                            }
                                            ?>
                                        </li>
                                        <?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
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
                    $domain = $event_aipscb_url;
                }
                else
                {
                    $name = (($replies->enterby === 'evt_mng') ? $ary_names[$replies->enterbyid] : $ref_replyby[$replies->enterby]);
                    $domain = base_url();
                }
                ?>
                <div class="tt-single-topic-list" data-reply-id="<?php echo $replies->reply_id; ?>">
                    <div class="tt-item">
                        <div class="tt-single-topic">
                            <div class="tt-item-header" style="border-bottom: 0px;">
                                <div class="tt-item-info info-top">
                                    <div class="tt-avatar-icon">
                                        <img src="<?php echo base_url("assets/img/profile_small.jpg"); ?>" alt="" class="img-circle">
                                    </div>
                                    <div class="tt-avatar-title">
                                        <a href="javascript:;" style="cursor: context-menu;"><?php echo $name; ?></a>
                                    </div>
                                    <a href="javascript:;" class="tt-info-time" style="cursor: context-menu;">
                                        <i class="tt-icon">
                                            <svg>
                                                <use xlink:href="#icon-time"></use>
                                            </svg>
                                        </i>
                                        <?php echo date('d M Y h:i a', strtotime($replies->enterdt)); ?>
                                    </a>
                                </div>
                                <div class="tt-item-tag">
                                    <ul class="tt-list-badge">
                                        <li><a href="javascript:;"><?php echo $ref_status[$replies->status]; ?></a></li>
                                        <?php
                                        if ($edit_post)
                                        {
                                            ?><li><a href="<?php echo base_url('feedback-suggestion-timeline-reply-edit/'.$replies->reply_id); ?>"><span class="tt-color19 tt-badge">Edit</span></a></li><?php
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="tt-item-description">
                                <p><?php echo htmlspecialchars_decode($replies->message); ?></p>
                                <div class="feedback_uploaded_img">
                                    <ul class="list-inline">
                                        <?php
                                        foreach ($files as $file)
                                        {
                                            $file_typ = $file[1];
                                            ?>
                                            <li class="list-inline-item" data-rfile_id="<?php echo $file[2]; ?>">
                                                <?php
                                                if ($file_typ == '.doc' || $file_typ == '.docx')
                                                {
                                                    ?>
                                                    <span class="doc_thumb_preview">
                                                        <a href="javascript:;">
                                                            <img src="<?php echo base_url('assets/feedback/img/doclogo.png'); ?>" alt=""/>
                                                        </a>
                                                    </span>
                                                    <?php
                                                }
                                                else if ($file_typ == '.pdf')
                                                {
                                                    ?>
                                                    <span class="pdf_thumb_preview">
                                                        <a href="<?php echo $domain.$file[0]; ?>" data-fancybox data-options='{"buttons": ["fullScreen","download","close"]}'>
                                                            <img src="<?php echo base_url('assets/feedback/img/pdflogo.png'); ?>" alt=""/>
                                                        </a>
                                                    </span>
                                                    <?php
                                                }
                                                else
                                                {
                                                    $url = $domain.$file[0];
                                                    ?>
                                                    <span class="img_thumb_preview">
                                                        <a href="<?php echo $url; ?>" data-fancybox data-options='{"buttons": ["fullScreen","download","close"]}'>
                                                            <img src="<?php echo $url; ?>" alt=""/>
                                                        </a>
                                                    </span>
                                                    <?php
                                                }
                                                ?>
                                            </li>
                                            <?php
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                            <div class="tt-item-info info-bottom">
                                <div class="col-separator"></div>
                                <?php
                                for ($r=1; $r <= 5; $r++)
                                {
                                    if ($r <= $rating)
                                    {
                                        ?>
                                        <span class="fb_rating glyphicon glyphicon-star"></span>
                                        <?php
                                    }
                                    else
                                    {
                                        ?>
                                        <span class="fb_rating glyphicon glyphicon-star-empty"></span>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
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
                    $domain = $event_aipscb_url;
                }
                else
                {
                    $name = ($obj_reply_last->enterby === 'evt_mng') ? $ary_names[$obj_reply_last->enterbyid] : $ref_replyby[$obj_reply_last->enterby];
                    $domain = base_url();
                }
            }
            else if ($obj_entry->feedbackstatus == 'resolved')
            {
                $name = ($obj_reply_last->enterby === 'evt_mng') ? $ary_names[$obj_reply_last->enterbyid] : $ref_replyby[$obj_reply_last->enterby];
                $domain = base_url();
            }
            ?>
            <div class="tt-single-topic-list" data-reply-id="<?php echo $obj_reply_last->reply_id; ?>">
                <div class="tt-item">
                    <div class="tt-single-topic">
                        <div class="tt-item-header" style="border-bottom: 0px;">
                            <div class="tt-item-info info-top">
                                <div class="tt-avatar-icon">
                                    <img src="<?php echo base_url("assets/img/profile_small.jpg"); ?>" alt="" class="img-circle">
                                </div>
                                <div class="tt-avatar-title">
                                    <a href="javascript:;" style="cursor: context-menu;"><?php echo $name; ?></a>
                                </div>
                                <a href="javascript:;" class="tt-info-time" style="cursor: context-menu;">
                                    <i class="tt-icon"><svg><use xlink:href="#icon-time"></use></svg></i> 
                                    <?php echo date('d M Y h:i a', strtotime($obj_reply_last->enterdt)); ?>
                                </a>
                            </div>
                            <div class="tt-item-tag">
                                <ul class="tt-list-badge">
                                    <li><a href="javascript:;"><?php echo $ref_status[$obj_reply_last->status]; ?></a></li>
                                    <?php
                                    if ($edit_post)
                                    {
                                        ?><li><a href="<?php echo base_url('feedback-suggestion-timeline-reply-edit/'.$obj_reply_last->reply_id); ?>"><span class="tt-color19 tt-badge">Edit</span></a></li><?php
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                        <div class="tt-item-description">
                            <p><?php echo htmlspecialchars_decode(nl2br($obj_reply_last->message)); ?></p>
                            <div class="feedback_uploaded_img">
                                <ul class="list-inline">
                                    <?php
                                    foreach ($files as $file)
                                    {
                                        $file_typ = $file[1];
                                        ?>
                                        <li class="list-inline-item" data-rfile_id="<?php echo $file[2]; ?>">
                                           <?php
                                           if ($file_typ == '.doc' || $file_typ == '.docx')
                                           {
                                               ?>
                                                <span class="doc_thumb_preview">
                                                    <a href="javascript:;">
                                                        <img src="<?php echo base_url('assets/feedback/img/doclogo.png'); ?>" alt=""/>
                                                    </a>
                                                </span>
                                               <?php
                                           }
                                           else if ($file_typ == '.pdf')
                                           {
                                               ?>
                                                <span class="pdf_thumb_preview">
                                                    <a href="<?php echo $domain.$file[0]; ?>" data-fancybox data-options='{"buttons": ["fullScreen","download","close"]}'>
                                                        <img src="<?php echo base_url('assets/feedback/img/pdflogo.png'); ?>" alt=""/>
                                                    </a>
                                                </span>
                                               <?php
                                           }
                                           else
                                           {
                                               $url = $domain.$file[0];
                                               ?>
                                                <span class="img_thumb_preview">
                                                    <a href="<?php echo $url; ?>" data-fancybox data-options='{"buttons": ["fullScreen","download","close"]}'>
                                                        <img src="<?php echo $url; ?>" alt=""/>
                                                    </a>
                                                </span>
                                               <?php
                                           }
                                           ?>
                                       </li>
                                       <?php
                                   }
                                   ?>
                               </ul>
                            </div>
                        </div>
                        <div class="tt-item-info info-bottom">
                            <div class="col-separator"></div>
                            <?php
                            for ($r=1; $r <= 5; $r++)
                            {
                                if ($r <= $rating)
                                {
                                    ?>
                                    <span class="fb_rating glyphicon glyphicon-star"></span>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                    <span class="fb_rating glyphicon glyphicon-star-empty"></span>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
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
                                <button id="fdbk_html_reply" class="btn btn-raised btn-primary btn-width-lg">Reply</button>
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
<svg width="0" height="0" class="hidden">
    <symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 126 126" id="icon-time"><path d="M63 0C28.21 0 0 28.21 0 63s28.21 63 63 63 63-28.21 63-63S97.79 0 63 0zm31.6 94.6a6.471 6.471 0 0 1-4.6 1.9c-1.66 0-3.33-.63-4.6-1.9l-27-27a6.507 6.507 0 0 1-1.55-6.72l10-29a6.499 6.499 0 1 1 12.29 4.23l-8.67 25.16L94.6 85.4a6.525 6.525 0 0 1 0 9.2z" fill="#666f75"></path></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 126 126" id="icon-time-white"><path d="M63 0C28.21 0 0 28.21 0 63s28.21 63 63 63 63-28.21 63-63S97.79 0 63 0zm31.6 94.6a6.471 6.471 0 0 1-4.6 1.9c-1.66 0-3.33-.63-4.6-1.9l-27-27a6.507 6.507 0 0 1-1.55-6.72l10-29a6.499 6.499 0 1 1 12.29 4.23l-8.67 25.16L94.6 85.4a6.525 6.525 0 0 1 0 9.2z" fill="#fff"></path></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 81 81" id="icon-cancel"><path d="M76.5 81c-1.15 0-2.3-.44-3.18-1.32l-72-72a4.49 4.49 0 0 1 0-6.36 4.49 4.49 0 0 1 6.36 0l72 72a4.49 4.49 0 0 1 0 6.36c-.88.88-2.03 1.32-3.18 1.32z"></path><path d="M4.5 81c-1.15 0-2.3-.44-3.18-1.32a4.49 4.49 0 0 1 0-6.36l72-72a4.49 4.49 0 0 1 6.36 0 4.49 4.49 0 0 1 0 6.36l-72 72C6.8 80.56 5.65 81 4.5 81z"></path></symbol>
</svg>
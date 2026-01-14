<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Feedback_suggestion_model extends CI_model {

    /*private $tbl_sport      = 'ref_sports_activity_name';
    private $tbl_cls_bmain  = 'cluster_branch_main';
    private $tbl_cls_brel   = 'cluster_branch_rel';
    private $tbl_cls_rlist  = 'cluster_role_list';
    private $tbl_my_stud    = 'userclass_members_list';
    private $tbl_prf_indv   = 'individual_profile';
    private $tbl_prf_inst   = 'institution_profile';
    private $tbl_prf_plyr   = 'player_profile';
    private $tbl_users      = 'users';
    private $tbl_tm_main    = 'tournament_main';
    private $tbl_certif     = 'user_certificate_section';
    private $tbl_award      = 'user_award_section';
    private $tbl_notf_w     = 'web_notification';
    private $tbl_showcased  = 'aipscb_intern_medal_winers';

    private $table1 = 'aipscb_player';
    private $table2 = 'aipscb_state_cpo_list';
    private $table3 = 'aipscb_registered_players';
    private $table4 = 'aipscb_registered_state_cpo';
    private $table5 = 'aipscb_notification';
    private $table6 = 'aipscb_press_release';
    private $table7 = 'aipscb_19_registered_state_cpo';
    private $table8 = 'aipscb_19_player_list';*/

    private $tbl_19evnts = 'aipscb_19_events';
    private $tbl_19plyrs = 'aipscb_19_player_list';
    private $tbl_19scpo = 'aipscb_state_cpo_list';
    private $tbl_fb_entry = 'feedback_entry';
    private $tbl_fb_reply = 'feedback_reply';
    private $tbl_fb_fs = 'feedback_file_store';
    private $tbl_fb_rtng = 'feedback_rating_entry';
    private $tbl_fb_ref1 = 'ref_feedback_assignto';

    private $date_Ymd_his = 'Y-m-d H:i:s';

    ////////////
    // CREATE //
    ////////////

    /**
     * Sender: QUERIER
     */

    function reply_on_feedback($feedback_id,$reply_html,$replied_by,$replied_by_id)
    {
        $this->db->set('feedbackid',    $feedback_id);
        $this->db->set('status',        'resolved');
        $this->db->set('enterby',       $replied_by);
        $this->db->set('enterbyid',     $replied_by_id);
        $this->db->set('message',       $reply_html);
        $this->db->insert($this->tbl_fb_reply);

        $fb_reply_id = $this->db->insert_id();

        $this->db->where('id',          $feedback_id);
        /*$this->db->set('is_public',     $make_public);
        $this->db->set('is_public_date',  date($this->date_Ymd_his));
        $this->db->set('is_active',       $is_active);
        $this->db->set('is_active_date',  date($this->date_Ymd_his));*/
        $this->db->set('feedbackstatus','resolved');
        $this->db->update($this->tbl_fb_entry);

        $this->db->where('on_hold',         1);
        $this->db->where('section',         1);
        $this->db->where('uploadedby',      $replied_by);
        $this->db->where('uploadedby_id',   $replied_by_id);
        $this->db->set('on_hold',           0);
        $this->db->set('fb_reply_id',       $fb_reply_id);
        $this->db->set('feedbackid',        $feedback_id);
        $this->db->update($this->tbl_fb_fs);
    }

    /**
     * Sender: QUERIER
     */

    function upload_reply_attachment($path, $caption, $name, $size, $type, $uploadedby, $uploadedby_id, $section)
    {
        $this->db->set('path',          $path);
        $this->db->set('caption',       $caption);
        $this->db->set('name',          $name);
        $this->db->set('size',          $size);
        $this->db->set('type',          $type);
        $this->db->set('uploadedby',    $uploadedby);
        $this->db->set('uploadedby_id', $uploadedby_id);
        $this->db->set('section',       $section);
        $this->db->insert($this->tbl_fb_fs);

        $file_id = $this->db->insert_id();

        return $file_id;
    }

    /**
     * Sender: NOT QUERIER
     */

    function upload_reply_attachment_by_aipscb($path, $caption, $name, $size, $type, $uploadedby, $uploadedby_id, $feedback_id, $reply_id)
    {
        $this->db->set('path',          $path);
        $this->db->set('caption',       $caption);
        $this->db->set('name',          $name);
        $this->db->set('size',          $size);
        $this->db->set('type',          $type);
        $this->db->set('on_hold',       0);
        $this->db->set('uploadedby',    $uploadedby);
        $this->db->set('uploadedby_id', $uploadedby_id);
        $this->db->set('feedbackid',    $feedback_id);
        $this->db->set('fb_reply_id',   $reply_id);
        $this->db->set('section',       1);
        $this->db->insert($this->tbl_fb_fs);

        $file_id = $this->db->insert_id();

        return $file_id;
    }

    /**
     * Sender: AIPSCB
     */

    function create_feedback_aipscb($feedback_catg, $feedback_event, $feedback_title,$feedback_desc,$feedback_desc_seo)
    {
        $this->db->set('title',            $feedback_title);
        $this->db->set('feedback_message', $feedback_desc_seo);
        $this->db->set('senderuser',       'aipscb');
        $this->db->set('feedbackstatus',   'resolved');
        $this->db->set('feedbacktype',     $feedback_catg);
        $this->db->set('feedbacktypeid',   $feedback_event);
        $this->db->set('is_public',        1);
        $this->db->insert($this->tbl_fb_entry);

        $feedback_id = $this->db->insert_id();

        $this->db->set('feedbackid',    $feedback_id);
        $this->db->set('status',        'resolved');
        $this->db->set('enterby',       'aipscb');
        $this->db->set('message',       $feedback_desc);
        $this->db->insert($this->tbl_fb_reply);

        $reply_id = $this->db->insert_id();

        $this->db->where('on_hold',         1);
        $this->db->where('uploadedby',      'aipscb');
        $this->db->where('uploadedby_id',   NULL);
        $this->db->where('section',         0);
        $this->db->set('on_hold',           0);
        $this->db->set('fb_reply_id',       $reply_id);
        $this->db->set('feedbackid',        $feedback_id);
        $this->db->update($this->tbl_fb_fs);

        return $feedback_id;
    }

    //////////
    // READ //
    //////////

    function event_organizer_assigned_to_events()
    {
        $loop = array();

        $this->db->where('event_asgn_org IS NOT NULL');
        $this->db->select('event_id, event_asgn_org');
        $obj = $this->db->get($this->tbl_19evnts);

        if ($obj->num_rows() > 0) {
            $forname = array();
            foreach ($obj->result() as $result) {
                if (($result->event_asgn_org) && ( ! in_array($result->event_asgn_org, $forname))) {
                    $forname[] = $result->event_asgn_org;
                }
            }

            $allsport_profile_name_bulk = allsport_profile_name_bulk($forname);

            foreach ($obj->result() as $result) {
                $loop[$result->event_id] = array();
                $loop[$result->event_id][] = $result->event_asgn_org;

                if (array_key_exists($result->event_asgn_org, $allsport_profile_name_bulk)) {
                    $loop[$result->event_id][] = $allsport_profile_name_bulk[$result->event_asgn_org];
                }
            }
        }

        return $loop;
    }

    function get_assigned_body_for_feedback($feedback_id)
    {
        $wh = array('id'=>$feedback_id);
        $obj = $this->db->select('ticket_assignto1,ticket_assignto2')->get_where($this->tbl_fb_entry,$wh,1);
        if ($obj->num_rows() == 1) {
            $fobj = $obj->row();
            return array($fobj->ticket_assignto1,$fobj->ticket_assignto2);
        }

        return NULL;
    }

    function get_feedback_timeline($feedback_id)
    {
        $wh = array('id'=>$feedback_id);
        $obj_entry = $this->db->get_where($this->tbl_fb_entry,$wh);

        if ($obj_entry->num_rows() == 1) {
            $user_id = array();
            $reply_id = array();
            $first_last = array();
            $wh = array('feedbackid'=>$feedback_id);

            /* First Reply */
            $obj_reply_first = $this->db->order_by('reply_id','ASC')->get_where($this->tbl_fb_reply,$wh,1);

            if ($obj_reply_first->num_rows() == 1) {

                if ($obj_reply_first->row('enterbyid') && (!in_array($obj_reply_first->row('enterbyid'), $user_id))) {
                    $user_id[] = $obj_reply_first->row('enterbyid');
                }

                $reply_id[] = $obj_reply_first->row('reply_id');
                $first_last[] = $obj_reply_first->row('reply_id');

                /* Last Reply : Must Not be First  */
                $this->db->where_not_in('reply_id',$obj_reply_first->row('reply_id'));
                $obj_reply_last = $this->db->order_by('reply_id','DESC')->get_where($this->tbl_fb_reply,$wh,1);

                if ($obj_reply_last->num_rows() == 1) {

                    if ($obj_reply_last->row('enterbyid') && (!in_array($obj_reply_last->row('enterbyid'), $user_id))) {
                        $user_id[] = $obj_reply_last->row('enterbyid');
                    }

                    $reply_id[] = $obj_reply_last->row('reply_id');
                    $first_last[] = $obj_reply_last->row('reply_id');
                }

                if (count($first_last) > 0) {
                    $this->db->where_not_in('reply_id',$first_last);
                }

                /* Replies between First & Last */
                $obj_reply_inbtw = $this->db->get_where($this->tbl_fb_reply,$wh);

                foreach ($obj_reply_inbtw->result() as $replies) {

                    if ($replies->enterbyid && (!in_array($replies->enterbyid, $user_id))) {
                        $user_id[] = $replies->enterbyid;
                    }

                    $reply_id[] = $replies->reply_id;
                }

                $wh = array('feedbackid'=>$feedback_id,'on_hold'=>0);

                $this->db->where_in('fb_reply_id',$reply_id);
                $obj_files = $this->db->select('file_id,fb_reply_id,path,name,type')->get_where($this->tbl_fb_fs,$wh);

                $files = array();

                foreach ($obj_files->result() as $file) {
                    $files[$file->fb_reply_id][] = array(($file->path.'/'.$file->name),$file->type,$file->file_id);
                }

                $ratings = array();

                $wh = array('feedbackid'=>$feedback_id);
                $obj_rating = $this->db->select('replyid,rating')->get_where($this->tbl_fb_rtng,$wh);

                foreach ($obj_rating->result() as $star) {
                    $ratings[$star->replyid] = $star->rating;
                }

                return array(
                    'obj_entry' => $obj_entry->row(),
                    'obj_reply_first' => $obj_reply_first->row(),
                    'obj_reply_last' => $obj_reply_last->row(),
                    'obj_reply_conversation' => $obj_reply_inbtw->result(),
                    'obj_files' => $files,
                    'obj_rating' => $ratings,
                    'ary_user_id' => $user_id
                );
            }
        }

        return NULL;
    }

    function get_hold_images($uploaded_by,$uploaded_by_id,$section)
    {
        $wh = array('on_hold'=>1,'uploadedby'=>$uploaded_by,'uploadedby_id'=>$uploaded_by_id,'section'=>$section);
        $obj = $this->db->get_where($this->tbl_fb_fs,$wh);
        return ($obj->num_rows() > 0) ? $obj->result() : NULL;
    }

    function get_suggestion_of_name($name,$type)
    {
        $found = false;
        $loop = array();

        if ($type == 0) {
            $obj = $this->db->query('SELECT DISTINCT state_cpo_name AS suggestion FROM '.$this->tbl_19scpo.' WHERE state_cpo_name LIKE "%'.$name.'%" LIMIT 15');
            if ($obj->num_rows() > 0) {
                $found = true;
                foreach ($obj->result() as $result) {
                    $loop[] = $result->suggestion;
                }
            }
            $obj2 = $this->db->query('SELECT DISTINCT player_name AS suggestion FROM '.$this->tbl_19plyrs.' WHERE player_name LIKE "%'.$name.'%" LIMIT 15');
            if ($obj2->num_rows() > 0) {
                $found = true;
                foreach ($obj2->result() as $result2) {
                    $loop[] = $result2->suggestion;
                }
            }
        } else if ($type == 1) {
            $obj = $this->db->query('SELECT user_id, state_cpo_name AS suggestion FROM '.$this->tbl_19scpo.' WHERE state_cpo_name LIKE "%'.$name.'%" LIMIT 15');
            if ($obj->num_rows() > 0) {
                $found = true;
                foreach ($obj->result() as $result) {
                    $loop[] = array($result->user_id,$result->suggestion);
                }
            }
            $obj2 = $this->db->query('SELECT player_user_id AS user_id, player_name AS suggestion FROM '.$this->tbl_19plyrs.' WHERE player_name LIKE "%'.$name.'%" LIMIT 15');
            if ($obj2->num_rows() > 0) {
                $found = true;
                foreach ($obj2->result() as $result2) {
                    $loop[] = array($result2->user_id,$result2->suggestion);
                }
            }
        } else {
        }

        return array($found, $loop);
    }

    function get_owner_of_reply($reply_id)
    {
        $obj = $this->db->where('reply_id',$reply_id)->select('enterby,enterbyid')->get($this->tbl_fb_reply);
        return ($obj->num_rows() == 1) ? $obj->row() : NULL;
    }

    function get_feedbackid_of_reply($reply_id)
    {
        $obj = $this->db->where('reply_id',$reply_id)->select('feedbackid')->get($this->tbl_fb_reply);
        return ($obj->num_rows() == 1) ? $obj->row('feedbackid') : NULL;
    }
 
    function get_if_reply_is_first_reply($reply_id,$feedbackid=false)
    {
        $bool = false;

        if ($feedbackid) {
            $bool = true;
        } else {
            $feedbackid = $this->get_feedbackid_of_reply($reply_id);
            if ( ! is_null($feedbackid)) {
                $bool = true;
            }
        }

        if ($bool) {
            $sql = ' SELECT MIN(reply_id) AS first_reply FROM '.$this->tbl_fb_reply.' WHERE feedbackid = '.$feedbackid;
            $obj = $this->db->query($sql);
            if ($obj->num_rows() == 1) {
                if ($reply_id == $obj->row('first_reply')) {
                    return $feedbackid;
                }
            }
        }

        return false;
    }

    function get_reply_data_by_reply_id($reply_id)
    {
        /* Get the message */
        $sql  = ' SELECT a.title,a.feedback_message,a.senderuser,a.senderuserid,a.feedbacktype,a.feedbacktypeid,b.feedbackid, b.message, b.enterby FROM '.$this->tbl_fb_entry.' a ';
        $sql .= ' INNER JOIN (SELECT feedbackid, message, enterby FROM '.$this->tbl_fb_reply.' WHERE CAST(reply_id AS CHAR) = "'.$reply_id.'") b ON b.feedbackid = a.id ';
        /*$sql .= ' WHERE a.is_public = 1 ';*/
        $obj = $this->db->query($sql);

        if ($obj->num_rows() == 1) {
            $_feedbackid = $obj->row('feedbackid');
            $_message = $obj->row('message');
            $_enterby = $obj->row('enterby');
            $_senderuser = $obj->row('senderuser');
            $_senderuserid = $obj->row('senderuserid');
            $_feedbacktype = $obj->row('feedbacktype');
            $_feedbacktypeid = $obj->row('feedbacktypeid');
            $_title = NULL;
            $_seo_desc = NULL;
            $_is_first = FALSE;

            $is_first_reply = $this->get_if_reply_is_first_reply($reply_id,$_feedbackid);

            if ($is_first_reply !== false) {
                /* Get the title if First Message */
                $_title = $obj->row('title');
                $_seo_desc = $obj->row('feedback_message');
                $_is_first = TRUE;
            }

            /* Get the media */
            $wh = array('feedbackid'=>$_feedbackid,'fb_reply_id'=>$reply_id,'on_hold'=>0);
            $obj_files = $this->db->select('file_id,path,name,type')->get_where($this->tbl_fb_fs,$wh);

            /*$_files = array();

            if ($_enterby == 'querier') {
                $domain = $this->config->item('event_aipscb_url');
            } else {
                $domain = base_url();
            }

            foreach ($obj_files->result() as $file) {
                $_files[] = array(($domain.$file->path.'/'.$file->name),$file->type,$file->file_id);
            }*/

            return array(
                'reply_id'=>$reply_id,
                'feedbackid'=>$_feedbackid,
                'title'=>$_title,
                'message'=>$_message,
                'seo_desc'=>$_seo_desc,
                'enterby'=>$_enterby,
                'senderuser'=>$_senderuser,
                'senderuserid'=>$_senderuserid,
                'feedbacktype'=>$_feedbacktype,
                'feedbacktypeid'=>$_feedbacktypeid,
                'is_first'=>$_is_first,
                'files'=>$obj_files->result()
            );
        }

        return NULL;
    }

    function get_reply_feedback_publish_status($reply_id)
    {
        $sql  = 'SELECT a.*,b.enterby FROM feedback_entry a ';
        $sql .= 'INNER JOIN (SELECT feedbackid,enterby FROM feedback_reply WHERE CAST(reply_id AS CHAR) = "'.$reply_id.'") b ON b.feedbackid = a.id ';
        /*$sql .= 'WHERE a.is_public = 1 ';*/
        $obj = $this->db->query($sql);
        return $obj->num_rows() == 1 ? $obj->row() : NULL;
    }

    function get_if_reply_attachment_is_deletable($file_id)
    {
        $file_details = $this->db->select('uploadedby')->get_where($this->tbl_fb_fs,array('file_id'=>$file_id),1);
        return (($file_details->num_rows() == 1) && ($file_details->row('uploadedby') == 'querier')) 
            ? false
            : true;
    }

    function get_count_of_fdbk_status($status,$evt_mng=false)
    {
        $sql = ' SELECT COUNT(1) AS total FROM feedback_entry WHERE senderuser != "aipscb" AND feedbackstatus = "'.$status.'" ';

        if (($evt_mng) && ($evt_mng > 0)) {
            $sql .= ' AND ticket_assignto1 = "evt_mng" AND ticket_assignto2 = "'.$evt_mng.'" ';
        }

        $obj = $this->db->query($sql);

        return ($obj->num_rows() == 1) 
        ? $obj->row('total') : 0;
    }

    function get_fdbk_categories()
    {
        $sql = ' SELECT feedback_type_id, feedback_name_db, feedback_name_view, allow_all_event ';
        $sql .= ' FROM ref_feedback_master ';
        $obj = $this->db->query($sql);
        return $obj->num_rows() > 0 ? $obj->result() : NULL;
    }

    function get_if_allow_all_event($category)
    {
        $sql = ' SELECT 1 FROM ref_feedback_master WHERE feedback_name_db = "'.$category.'" AND allow_all_event = 1 ';
        $obj = $this->db->query($sql);
        return $obj->num_rows() == 1 ? true : false;
    }

    function get_feedback_entry($feedback_id)
    {
        $this->db->where('id',$feedback_id);
        $this->db->select('ticket_assignto1, ticket_assignto2, feedbackstatus');
        $obj = $this->db->get($this->tbl_fb_entry);
        return $obj->num_rows() == 1 ? $obj->row() : NULL;
    }

    ////////////
    // UPDATE //
    ////////////

    function assign_ticket($feedback_id,$assignto_x,$assignto_y,$feedbackstatus)
    {
        if ($feedbackstatus == 'pending') {
        } else if ($feedbackstatus == 'resolved') {
            $this->db->set('feedbackstatus', 'reopened');
        } else if ($feedbackstatus == 'reopened') {
        }

        $this->db->set('ticket_assignto1',  $assignto_x);
        $this->db->set('ticket_assignto2',  $assignto_y);
        $this->db->set('ticket_assigndt',   date($this->date_Ymd_his));
        $this->db->where('id',$feedback_id);
        $this->db->update($this->tbl_fb_entry);
    }

    function assign_ticket_to_general($assignto)
    {
        $this->db->where('type',1);
        $this->db->set('assigned',NULL);
        $this->db->update($this->tbl_fb_ref1);

        $this->db->where('type',1);
        $this->db->where_in('db_name',$assignto);
        $this->db->set('assigned','General');
        $this->db->update($this->tbl_fb_ref1);
    }

    function update_feedback_reply($reply_id,$feedback_id,$title,$description,$seo_desc,$post_catg,$post_c_event,$replied_by,$replied_by_id)
    {
        $this->db->where('reply_id',  $reply_id);
        $this->db->set('message',     $description);
        $this->db->set('updatedt',    date($this->date_Ymd_his));
        $this->db->update($this->tbl_fb_reply);

        if ( ! is_null($title)) {
            $this->db->set('title', $title);
        }

        if ($seo_desc!==false || $post_catg!==false || $post_c_event!==false) {
            if ($seo_desc!==false) {
                $this->db->set('feedback_message',  $seo_desc);
            }
            if ($post_catg!==false) {
                $this->db->set('feedbacktype',      $post_catg);
            }
            if ($post_c_event!==false) {
                $this->db->set('feedbacktypeid',    $post_c_event);
            }
            $this->db->set('updatedt',              date($this->date_Ymd_his));
            $this->db->where('id', $feedback_id);
            $this->db->update($this->tbl_fb_entry);
        }
    }

    function publicize_feedback($feedback_id,$make_public)
    {
        $data = array();
        $data['is_public'] = $make_public;
        $data['is_public_date'] = date($this->date_Ymd_his);

        $this->db->where('id',$feedback_id);
        $this->db->set($data);
        $this->db->update($this->tbl_fb_entry);

        return $data;
    }

    function toggle_feedback_visibility($feedback_id,$show_hide)
    {
        $data = array();
        $data['is_active'] = $show_hide;
        $data['is_active_date'] = date($this->date_Ymd_his);

        $this->db->where('id',$feedback_id);
        $this->db->set($data);
        $this->db->update($this->tbl_fb_entry);

        return $data;
    }

    ////////////
    // DELETE //
    ////////////

    function delete_reply_attachment($file_id, $uploaded_by, $uploaded_by_id)
    {
        $file_details = $this->db->select('path, name')->get_where($this->tbl_fb_fs,array('file_id'=>$file_id),1);

        if ($file_details->num_rows() == 1) {
            $file = $file_details->row();

            if (@file_exists($file->path.'/'.$file->name)) {
                @unlink($file->path.'/'.$file->name);

                $this->db->where('file_id',        $file_id);
                $this->db->where('uploadedby',     $uploaded_by);
                $this->db->where('uploadedby_id',  $uploaded_by_id);
                $this->db->delete($this->tbl_fb_fs);
            }
        }
    }
}

/*End of file feedback_suggestion_model.php*/
/*Location: ./application/models/feedback_suggestion_model.php*/
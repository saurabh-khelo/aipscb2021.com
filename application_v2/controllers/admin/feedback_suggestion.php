<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Feedback_suggestion extends CI_Controller{
    function __construct()
    {
        parent::__construct();

        if (strpos($this->input->server('REQUEST_URI'), 'feedback_suggestion')){
            $this->input->is_ajax_request() ? $this->__exit_json() : show_404();
        }

        $this->load->library('tank_auth');

        if ($this->tank_auth->is_logged_in_admin() && !($this->tank_auth->get_user_id_admin()>0)) {
            redirect('adminlogout');
        }

        $this->lang->load('admin_acitivities');

        $this->load->helper('feedback');

        $this->load->model('feedback_suggestion_model');
    }

    /* =============================================================== */

    function dashboard()
    {
        $this->input->is_ajax_request() ? outp_json($this->_dashboard_async()) : $this->_dashboard_sync();
    }
    function fdbk_n_sugg()
    {
        $this->input->is_ajax_request() ? outp_json($this->_fdbk_n_sugg_async()) : $this->_fdbk_n_sugg_sync();
    }
    function faq()
    {
        $this->input->is_ajax_request() ? outp_json($this->_faq_async()) : $this->_faq_sync();
    }
    function aipscb_create_post()
    {
        $this->input->is_ajax_request() ? outp_json($this->_aipscb_create_post_async()) : $this->_aipscb_create_post_sync();
    }
    function setting()
    {
        $this->input->is_ajax_request() ? outp_json($this->_setting_async()) : $this->_setting_sync();
    }
    function timeline($feedback_id)
    {
        $this->input->is_ajax_request() ? outp_json($this->_timeline_async()) : $this->_timeline_sync($feedback_id);
    }
    function update_reply($reply_id)
    {
        $this->input->is_ajax_request() ? outp_json($this->_update_reply_async()) : $this->_update_reply_sync($reply_id);
    }

    /* =============================================================== */

    function _dashboard_sync()
    {
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $header = $footer = $view = array();
        $header['page'] = 'fs_dashb';
        $footer['page'] = 'fs_dashb';
        $header['title'] = $this->lang->line('fs_title_dashboard');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/v2/css/admin/feedback.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js'
        );
        $view['_get'] = $footer['_get'] = $this->input->get();
        $view['eo_assigned'] = $this->feedback_suggestion_model->event_organizer_assigned_to_events();

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view('v2/admin_activities/feedback_suggestion/dashboard',$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }

    /* =============================================================== */

    function _fdbk_n_sugg_sync()
    {
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $header = $footer = $view = array();
        $header['page'] = 'fs_index';
        $footer['page'] = 'fs_index';
        $header['title'] = $this->lang->line('fs_title_index');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css',
            'assets/plugins/datatable/datatables.min.css',
            'assets/plugins/datatable/buttons.dataTables.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/v2/css/admin/feedback.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/datatable/datatables.min.js',
            'assets/plugins/datatable/dataTables.buttons.min.js',
            'assets/plugins/datatable/buttons.flash.min.js',
            'assets/plugins/datatable/jszip.min.js',
            'assets/plugins/datatable/pdfmake.min.js',
            'assets/plugins/datatable/vfs_fonts.js',
            'assets/plugins/datatable/buttons.html5.min.js',
            'assets/plugins/datatable/buttons.print.min.js'
        );
        $view['_get'] = $footer['_get'] = $this->input->get();
        $view['eo_assigned'] = $this->feedback_suggestion_model->event_organizer_assigned_to_events();

        $evt_mng = ($this->tank_auth->get_admin_access_role() === 'eo')
        ? $this->tank_auth->get_user_id_admin() : false;

        $view['fdbk_pending'] = $this->feedback_suggestion_model->get_count_of_fdbk_status('pending', $evt_mng);
        $view['fdbk_reopen'] = $this->feedback_suggestion_model->get_count_of_fdbk_status('reopened', $evt_mng);
        $view['fdbk_resolved'] = $this->feedback_suggestion_model->get_count_of_fdbk_status('resolved', $evt_mng);

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view('v2/admin_activities/feedback_suggestion/index',$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }
    function _fdbk_n_sugg_async()
    {
        $action = $this->input->get('action');
        if ($action==='list-of-assignto') {
            return $this->_fdbk_n_sugg_async_get_list_of_assignto();
        } else if ($action==='assign-ticket') {
            return $this->_fdbk_n_sugg_async_assign_ticket();
        } else if ($action==='suggest-name') {
            return $this->_fdbk_n_sugg_async_suggest_of_name();
        } else {
            return $this->_fdbk_n_sugg_async_default();
        }
    }
    function _fdbk_n_sugg_async_default()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $_post_info = $this->input->post();

        parse_str($_post_info['param1'],$_get);

        $json["draw"]=$_post_info['draw'];
        $json["recordsTotal"]=0;
        $json["recordsFiltered"]=0;

        $sender_user_id = false;
        $event_type = false;
        $ticket_date = false;
        $status = false;
        $rating = false;
        $assigned_to = false;
        $rqf_name = false;
        $rqf_number = false;
        $rqf_ticket_id = false;

        $_where = ' WHERE a.senderuser = "querier" ';

        if (array_key_exists('user_id', $_get)) {
            $sender_user_id = trim(strip_tags($_get['user_id']));
            if ($sender_user_id > 0) {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.senderuserid = "'.$sender_user_id.'" ';
            }
        }
        if (array_key_exists('event_type', $_get)) {
            $event_type = $_get['event_type'];

            if ($event_type == 'general') {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.feedbacktype = "general" ';
            } else if ($event_type > 0) {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.feedbacktype = "event" AND a.feedbacktypeid = "'.$event_type.'" ';
            }
        }
        if (array_key_exists('ticket_date', $_get) && in_array($_get['ticket_date'], array('td_today','td_7last','td_all'))) {
            $ticket_date = $_get['ticket_date'];
            if ($ticket_date=='td_today') {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' DATE_FORMAT(a.enterdt,\'%Y-%m-%d\') = CURDATE() ';
            } else if ($ticket_date=='td_7last') {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.enterdt >= (DATE(NOW()) - INTERVAL 7 DAY) ';
            } else if ($ticket_date=='td_all') {
            }
        }
        $ref_status = array('s_pending'=>'pending','s_resolved'=>'resolved','s_reopened'=>'reopened');
        if (array_key_exists('status', $_get) && array_key_exists($_get['status'], $ref_status)) {
            $status = $ref_status[$_get['status']];
            $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.feedbackstatus = "'.$status.'" ';
        }
        if (array_key_exists('rating', $_get) && in_array($_get['rating'], array('1','2','3','4','5'))) {
            $rating = $_get['rating'];
            $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.rating_avg = "'.$rating.'" ';
        }
        if (array_key_exists('assigned_to', $_get)) {
            $assigned_to = $_get['assigned_to'];
            if ((is_numeric($assigned_to) || is_string($assigned_to)) && ($assigned_to>0)) {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.ticket_assignto1 = "evt_mng" AND a.ticket_assignto2 = "'.$assigned_to.'" ';
            } else if ($assigned_to == 'ktspl' || $assigned_to == 'aipscb') {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.ticket_assignto1 = "'.$assigned_to.'" AND a.ticket_assignto2 IS NULL ';
            }
        }
        if (array_key_exists('rqf_name', $_get)) {
            $rqf_name = trim(strip_tags($_get['rqf_name']));
        }
        if (array_key_exists('rqf_number', $_get)) {
            $rqf_number = trim(strip_tags($_get['rqf_number']));
        }
        if (array_key_exists('rqf_ticket_id', $_get)) {
            $rqf_ticket_id = trim(strip_tags($_get['rqf_ticket_id']));
        }

        if ($this->tank_auth->get_admin_access_role() === 'eo') {
            $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.ticket_assignto1 = "evt_mng" AND a.ticket_assignto2 = "'.$this->tank_auth->get_user_id_admin().'" ';
        }

        $sql = ' SELECT 1 ';
        $sql .= ' FROM feedback_entry a ';
        $sql .= $_where;
        $Count = $this->db->query($sql);

        if ($Count->num_rows() > 0) {
            $_column = $_post_info['order'][0]['column'];

            $sql = ' SELECT * ';
            $sql .= ' FROM feedback_entry a ';
            $sql .= $_where;

            if ($_column == 1) {
                $sql .= ' ORDER BY a.title '.$_post_info['order'][0]['dir'];
            } else if ($_column == 3) {
                $sql .= ' ORDER BY a.enterdt '.$_post_info['order'][0]['dir'];
            } else {
                $sql .= ' ORDER BY a.enterdt DESC ';
            }

            $sql .= ' LIMIT '.$_post_info['length'];
            $sql .= ' OFFSET '.$_post_info['start'];
            $All = $this->db->query($sql);

            if ($All->num_rows() > 0) {

                $user_id = array();

                foreach ($All->result() as $result) {
                    if ( ! in_array($result->senderuserid, $user_id)) {
                        $user_id[] = $result->senderuserid;
                    }
                    if (( ! is_null($result->ticket_assignto2)) && ( ! in_array($result->ticket_assignto2, $user_id))) {
                        $user_id[] = $result->ticket_assignto2;
                    }
                }

                $name_list = allsport_profile_name_bulk($user_id);
                $image_list = allsport_profile_image_bulk($user_id);
                $subc_list = get_user_sub_category_type_bulk($user_id);
                $status_list = array('pending'=>'<span class="label_custom label_danger">Pending</span>','resolved'=>'<span class="label_custom label_success">Resolved</span>','reopened'=>'<span class="label_custom label_warning">Reopened</span>');
                $ref_at_list = fh_get_assignto_db_name(1);
                $fdbk_db_list = fh_get_feedback_name_db_view();

                $loop = array();

                    /*$SrNo = ($_post_info['start'] + ($SrNoKey + 1));*/
                foreach ($All->result() as $SrNoKey => $result) {
                    $Status = array_key_exists($result->feedbackstatus, $status_list) ? $status_list[$result->feedbackstatus] : '';

                    $Title = '<div class="dTable_title table_white_space" data-width="400">';
                    $Title .= '<a href="'.base_url('feedback-suggestion-timeline/'.$result->id).'">'.$result->title.'</a>';
                    if (array_key_exists($result->feedbacktype, $fdbk_db_list)) {
                        $Title .= '<span>'.($fdbk_db_list[$result->feedbacktype]).'</span>';
                    }
                    $Title .= '</div>';

                    $Name = '<div class="dTable_name">';
                    if ($result->senderuser=='querier') {
                        $Name .= '<span><img src="'.(array_key_exists($result->senderuserid, $image_list) ? $image_list[$result->senderuserid] : $image_list[0]).'" alt=""></span>';
                        $Name .= '<a href="javascript:;">';
                        $Name .= array_key_exists($result->senderuserid, $name_list) ? '<span data-pdtl-id="'.$result->senderuserid.'">'.$name_list[$result->senderuserid].'</span>' : '';
                        $Name .= '<small>'.(array_key_exists($result->senderuserid, $subc_list) ? $subc_list[$result->senderuserid] : '').'</small>';
                        $Name .= '</a>';
                        $Name .= '</div>';
                    }
                    $Name .= '</div>';

                    $RqDt = date('h:i a d.m.Y', strtotime($result->enterdt));

                    $AsgnTo = '<div class="dTable_assigned" data-fb="'.$result->id.'">';

                    if ($result->ticket_assignto1 == 'ktspl') {
                        $AsgnToName = $ref_at_list[$result->ticket_assignto1];

                        $AsgnTo .= '<span><img src="'.base_url('assets/feedback/img/ktspl.png').'" alt=""></span>';
                        $AsgnTo .= '<a href="javascript:;" title="'.$AsgnToName.'">';
                        $AsgnTo .= '<span>'.$AsgnToName.'</span>';
                        $AsgnTo .= '</a>';
                        $AsgnTo .= '<a href="javascript:;" class="btn btn-xs assigned_froward assgn" data-fb="'.$result->id.'"><i class="fa fa-share" aria-hidden="true"></i></a>';
                    } else if ($result->ticket_assignto1 == 'aipscb') {
                        $AsgnToName = $ref_at_list[$result->ticket_assignto1];

                        $AsgnTo .= '<span><img src="'.base_url('assets/feedback/img/aipscb.png').'" alt=""></span>';
                        $AsgnTo .= '<a href="javascript:;" title="'.$AsgnToName.'">';
                        $AsgnTo .= '<span>'.$AsgnToName.'</span>';
                        $AsgnTo .= '<small>Admin</small>';
                        $AsgnTo .= '</a>';
                        $AsgnTo .= '<a href="javascript:;" class="btn btn-xs assigned_froward assgn" data-fb="'.$result->id.'"><i class="fa fa-share" aria-hidden="true"></i></a>';
                    } else if ($result->ticket_assignto1 == 'evt_mng') {
                        $AsgnToName = array_key_exists($result->ticket_assignto2, $name_list) ? $name_list[$result->ticket_assignto2] : 'Event Manager';

                        $AsgnTo .= '<span><img src="'.(array_key_exists($result->ticket_assignto2, $image_list) ? $image_list[$result->ticket_assignto2] : $image_list[0]).'" alt=""></span>';
                        $AsgnTo .= '<a href="javascript:;" title="'.$AsgnToName.'">';
                        $AsgnTo .= '<span>'.$AsgnToName.'</span>';
                        $AsgnTo .= '<small>'.(array_key_exists($result->ticket_assignto2, $subc_list) ? $subc_list[$result->ticket_assignto2] : '').'</small>';
                        $AsgnTo .= '</a>';
                        $AsgnTo .= '<a href="javascript:;" class="btn btn-xs assigned_froward assgn" data-fb="'.$result->id.'"><i class="fa fa-share" aria-hidden="true"></i></a>';
                    } else {
                        $AsgnTo .= '<a href="javascript:;" title="Admin"><span>Admin</span></a>';
                        $AsgnTo .= '<a href="javascript:;" class="btn btn-xs assigned_froward assgn" data-fb="'.$result->id.'"><i class="fa fa-share" aria-hidden="true"></i></a>';
                    }

                    $AsgnTo .= '</div>';

                    $loop[] = array(
                        $Status,
                        $Title,
                        $Name,
                        $RqDt,
                        $AsgnTo
                    );
                }

                $json['status']='success';
                $json['msg']='Data found';
                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->num_rows();
                $json["data"]=$loop;
            }
        }

        // ...

        return $json;
    }
    function _fdbk_n_sugg_async_get_list_of_assignto()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('param1','Feedback Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');

        if ( ! $this->form_validation->run()) {
            return $json;
        }

        $feedback_id = $this->form_validation->set_value('param1');

        $json['status'] = 'success';
        $json['msg'] = 'Data Found';
        $json['data'][] = fh_get_assignto_db_name();
        $json['data'][] = aipscb_events_list(true);
        $json['data'][] = $this->feedback_suggestion_model->event_organizer_assigned_to_events();
        $json['data'][] = $this->feedback_suggestion_model->get_assigned_body_for_feedback($feedback_id);

        return $json;
    }
    function _fdbk_n_sugg_async_assign_ticket()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('feedback_id','Feedback Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('assign_to','Assigned To','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(" "," ");
            return $json;
        }

        $feedback_id = $this->form_validation->set_value('feedback_id');
        $assign_to = $this->form_validation->set_value('assign_to');
        $ref_data = fh_get_assignto_db_name();

        $feedback = $this->feedback_suggestion_model->get_feedback_entry($feedback_id);

        if (is_null($feedback)) {
            return $json;
        }

        if ($this->form_validation->is_natural_no_zero($assign_to)) {
            $assign_to_x = 'evt_mng';
            $assign_to_y = $assign_to;
            $assign_to_z = allsport_profile_name($assign_to);
            $assign_to_c = get_user_sub_category_type($assign_to);
            $assign_to_i = allsport_profile_image($assign_to);
        } else {
            if (array_key_exists($assign_to, $ref_data)) {
                $assign_to_x = $assign_to;
                $assign_to_y = NULL;
                $assign_to_z = $ref_data[$assign_to];
                if ($assign_to == 'aipscb') {
                    $assign_to_c = 'Admin';
                    $assign_to_i = base_url('assets/feedback/img/aipscb.png');
                } else if ($assign_to == 'ktspl') {
                    $assign_to_c = '';
                    $assign_to_i = base_url('assets/feedback/img/ktspl.png');
                } else {
                    return $json;
                }
            } else {
                return $json;
            }
        }

        if ($assign_to_x == $feedback->ticket_assignto1 && $assign_to_y == $feedback->ticket_assignto2) {
            $json['msg'] = "Cannot reassign to same user\nPlease choose another Assignee";
            return $json;
        }

        $feedbackstatus = $this->feedback_suggestion_model->assign_ticket($feedback_id,$assign_to_x,$assign_to_y,$feedback->feedbackstatus);

        $json['status'] = 'success';
        $json['msg'] = "Ticket Assigned to \n".$assign_to_z;
        $json['data'][] = $assign_to_i;
        $json['data'][] = $assign_to_z;
        $json['data'][] = $assign_to_c;

        if ($feedback->feedbackstatus == 'pending') {
            $json['data'][] = 'pending';
        } else if ($feedback->feedbackstatus == 'resolved') {
            $json['data'][] = 'reopened';
        } else if ($feedback->feedbackstatus == 'reopened') {
            $json['data'][] = 'reopened';
        }

        return $json;
    }
    function _fdbk_n_sugg_async_suggest_of_name()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('param1','Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('param2','Name','strip_tags|trim|required|is_natural|xss_clean');

        if ($this->form_validation->run()) {
            $response = $this->feedback_suggestion_model->get_suggestion_of_name(
                $this->form_validation->set_value('param1'),
                $this->form_validation->set_value('param2')
            );
            if ($response[0]) {
                $json['status'] = 'success';
                $json['msg'] = 'Data found';
                $json['data'][] = $response[1];
            }
        }

        return $json;
    }

    /* =============================================================== */

    function _faq_sync()
    {
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            redirect('feedback-suggestion-dashboard');
        }

        $header = $footer = $view = array();
        $header['page'] = 'fs_faq';
        $footer['page'] = 'fs_faq';
        $header['title'] = $this->lang->line('fs_title_faq');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css',
            'assets/plugins/datatable/datatables.min.css',
            'assets/plugins/datatable/buttons.dataTables.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/v2/css/admin/faq.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/datatable/datatables.min.js',
            'assets/plugins/datatable/dataTables.buttons.min.js',
            'assets/plugins/datatable/buttons.flash.min.js',
            'assets/plugins/datatable/jszip.min.js',
            'assets/plugins/datatable/pdfmake.min.js',
            'assets/plugins/datatable/vfs_fonts.js',
            'assets/plugins/datatable/buttons.html5.min.js',
            'assets/plugins/datatable/buttons.print.min.js'
        );
        $view['_get'] = $footer['_get'] = $this->input->get();
        $view['eo_assigned'] = $this->feedback_suggestion_model->event_organizer_assigned_to_events();

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view('v2/admin_activities/feedback_suggestion/faq',$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }
    function _faq_async()
    {
        $action = $this->input->get('action');
        if ($action==='') {
            return $this->_faq_async();
        } else {
            return $this->_faq_async_default();
        }
    }
    function _faq_async_default()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $_post_info = $this->input->post();

        parse_str($_post_info['param1'],$_get);

        $json["draw"]=$_post_info['draw'];
        $json["recordsTotal"]=0;
        $json["recordsFiltered"]=0;

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        $event_type = false;

        $_where = ' WHERE a.senderuser = "aipscb" ';

        if (array_key_exists('event_type', $_get)) {
            $event_type = $_get['event_type'];

            if ($event_type == 'general') {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.feedbacktype = "general" ';
            } else if ($event_type > 0) {
                $_where .= (($_where == '') ? ' WHERE ' : ' AND ') . ' a.feedbacktype = "event" AND a.feedbacktypeid = "'.$event_type.'" ';
            }
        }

        $sql = ' SELECT 1 ';
        $sql .= ' FROM feedback_entry a ';
        $sql .= $_where;
        $Count = $this->db->query($sql);

        if ($Count->num_rows() > 0) {
            if (array_key_exists('order', $_post_info)) {
                $_column = $_post_info['order'][0]['column'];
            } else {
                $_column = false;
            }

            $sql = ' SELECT a.id,a.title,a.feedbacktype,a.feedbacktypeid,a.is_active,a.senderuserid,a.enterdt ';
            $sql .= ' FROM feedback_entry a ';
            $sql .= $_where;

            if ($_column === '0') {
                $sql .= ' ORDER BY a.title '.$_post_info['order'][0]['dir'];
            } else if ($_column === '1') {
                $sql .= ' ORDER BY a.feedbacktype '.$_post_info['order'][0]['dir']. ', a.feedbacktypeid '.$_post_info['order'][0]['dir'];
            } else if ($_column === '2') {
                $sql .= ' ORDER BY a.is_active '.$_post_info['order'][0]['dir'];
            } else {
                $sql .= ' ORDER BY a.enterdt DESC ';
            }

            $sql .= ' LIMIT '.$_post_info['length'];
            $sql .= ' OFFSET '.$_post_info['start'];
            $All = $this->db->query($sql);

            if ($All->num_rows() > 0) {
                $events_list = array();

                foreach (aipscb_events_list(true) as $event) {
                    $events_list[$event['event_id']] = $event['event_name'];
                }

                $loop = array();

                    /*$SrNo = ($_post_info['start'] + ($SrNoKey + 1));*/
                foreach ($All->result() as $SrNoKey => $result) {

                    $Title  = '<a href="'.base_url('feedback-suggestion-timeline/'.$result->id).'" class="faq-question">'.$result->title.'</a>';
                    $Title .= '<small>Added by <strong>Admin</strong> <i class="fa fa-clock-o"></i> '.(date('h:i a d.m.Y', strtotime($result->enterdt))).'</small>';

                    $Catg = '<span>'.ucfirst($result->feedbacktype).'';

                    if ($result->feedbacktype == 'event') {
                        $Catg .= '<br><small class="faq-tag-item">'.$events_list[$result->feedbacktypeid].'</small>';
                    }

                    $Catg .= '</span>';

                    if ($result->is_active == 1) {
                        $Status = '<span class="faq-tag-item-active">Active</span>';
                    } else {
                        $Status = '<span class="faq-tag-item-inactive">Inactive</span>';
                    }

                    $loop[] = array(
                        $Title,
                        $Catg,
                        $Status
                    );
                }

                $json['status']='success';
                $json['msg']='Data found';
                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->num_rows();
                $json["data"]=$loop;
            }
        }

        // ...

        return $json;
    }

    /* =============================================================== */

    function _aipscb_create_post_sync()
    {
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            redirect('feedback-suggestion');
        }

        $header = $footer = $view = array();
        $header['page'] = 'fs_acreate_post';
        $footer['page'] = 'fs_acreate_post';
        $header['title'] = $this->lang->line('fs_title_acreate_post');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/summernote/summernote.css',
            'assets/feedback/css/feedback-details.css',
            'assets/feedback/css/feedback.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/v2/css/admin/faq.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/summernote/summernote.min.js'
        );
        list($uploaded_by,$uploaded_by_id) = fh_get_user_type_and_id();
        $view['hold_images'] = $this->feedback_suggestion_model->get_hold_images($uploaded_by,$uploaded_by_id,0);

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view('v2/admin_activities/feedback_suggestion/aipscb_create_post',$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }
    function _aipscb_create_post_async()
    {
        $action = $this->input->get('action');
        if ($action==='all-events-allowed') {
            return $this->_acpa_check_all_events_allowed();
        } else if ($action==='image-file-upload') {
            return $this->_acpa_image_file_upload();
        } else if ($action==='create-post') {
            return $this->_acpa_create_post();
        } else if ($action==='image-file-delete') {
            return $this->_acpa_image_file_delete();
        } else {
            return outp_json('frame');
        }
    }
    function _acpa_check_all_events_allowed()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('param1','Category Data','strip_tags|trim|required|xss_clean');

        if ($this->form_validation->run()) {
            $category = $this->form_validation->set_value('param1');

            $allowed = $this->feedback_suggestion_model->get_if_allow_all_event($category);

            $json['status'] = 'success';
            $json['msg'] = $allowed ? 'All Event allowed' : 'All Event not allowed';
            $json['data'][] = $allowed;
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'All Event not allowed';
        $json['data'][] = false;
        return $json;
    }
    function _acpa_image_file_upload()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        return $this->_timeline_async_feedback_image_file_upload();
    }
    function _acpa_create_post()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        $this->load->library('form_validation');

        $er_msg = '';

        if (( ! array_key_exists('param1', $_POST)) || ( ! $this->form_validation->required($_POST['param1'])))
        {
            $ref_catg = fh_get_feedback_name_db_view();

            if ( ! array_key_exists($_POST['param1'], $ref_catg))
            {
                $er_msg .= "\nPlease select Post Category\n";
            }
        }
        else
        {
            if ($_POST['param1'] == 'event')
            {
                if (( ! array_key_exists('param2', $_POST)) || ( ! $this->form_validation->required($_POST['param2'])))
                {
                    $er_msg .= "\nPlease select Event\n";
                }
                else
                {
                    $not_found = true;
                    foreach (aipscb_events_list(true) as $event)
                    {
                        if ($event['event_id'] == $_POST['param2'])
                        {
                            $not_found = false;
                            break;
                        }
                    }

                    if ($not_found)
                    {
                        $er_msg .= "\nPlease select Event\n";
                    }
                }
            }
        }

        if (( ! array_key_exists('param3', $_POST)) || ( ! $this->form_validation->required($_POST['param3'])))
        {
            $er_msg .= "\nPlease Enter Post Title\n";
        }

        if (( ! array_key_exists('param4', $_POST)) || ( ! $this->form_validation->required($_POST['param4'])))
        {
            $er_msg .= "\nPlease Enter Post Description\n";
        }

        if (( ! array_key_exists('param5', $_POST)) || ( ! $this->form_validation->required($_POST['param5'])))
        {
            $er_msg .= "\nPlease Enter SEO Description\n";
        }
        else
        {
            if ( ! $this->form_validation->max_length($_POST['param5'], 1000))
            {
                $er_msg .= "\nThe SEO Description field can not exceed 1000 characters in length\n";
            }
        }

        if ($er_msg != '')
        {
            $json['msg'] = $er_msg;
            return $json;
        }

        if ($_POST['param1'] == 'general')
        {
            $feedback_catg = 'general';
            $feedback_event = NULL;
        }
        else if ($_POST['param1'] == 'event')
        {
            $feedback_catg = 'event';
            $feedback_event = $_POST['param2'];
        }

        $feedback_title = $_POST['param3'];
        $feedback_desc = htmlspecialchars($_POST['param4']);
        $feedback_desc_seo = $_POST['param5'];
        $feedback_id = $this->feedback_suggestion_model->create_feedback_aipscb($feedback_catg, $feedback_event, $feedback_title, $feedback_desc, $feedback_desc_seo);

        $json['status'] = 'success';
        $json['msg'] = 'Post Created successfully';
        $json['data'][] = $feedback_id;

        return $json;
    }
    function _acpa_image_file_delete()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        return $this->_timeline_async_feedback_image_file_delete();
    }

    /* =============================================================== */

    function _setting_sync()
    {
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            redirect('feedback-suggestion');
        }

        $header = $footer = $view = array();
        $header['page'] = 'fs_setting';
        $footer['page'] = 'fs_setting';
        $header['title'] = $this->lang->line('fs_title_setting');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/v2/css/admin/feedback.css'

        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js'
        );
        $view['eo_assigned'] = $this->feedback_suggestion_model->event_organizer_assigned_to_events();
        $view['categories'] = $this->feedback_suggestion_model->get_fdbk_categories();

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view('v2/admin_activities/feedback_suggestion/setting',$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }
    function _setting_async()
    {
        $action = $this->input->get('action');
        if ($action==='assign-general-ticket') {
            return $this->_setting_async_assign_general_ticket();
        } else {
            return outp_json('frame');
        }
    }
    function _setting_async_assign_general_ticket()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        $assign_to = $this->input->post('param1');

        if (is_array($assign_to) && count($assign_to) > 0) {
            $_assign_to = array();

            foreach (fh_get_assignto_db_name(1) as $filterk => $filterv) {
                if (in_array($filterk, $assign_to)) {
                    $_assign_to[] = $filterk;
                }
            }

            if (count($assign_to) > 0) {
                $this->feedback_suggestion_model->assign_ticket_to_general($_assign_to);

                $json['status'] = 'success';
                $json['msg'] = 'Ticket assigned';
                $json['data'][] = $_assign_to;
            }
        }

        $json['msg'] = 'Minimum One Assignee is mandatory';
        $json['data'][] = fh_get_general_assignto(true);
        return $json;
    }

    /* =============================================================== */

    function _timeline_sync($feedback_id)
    {
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $header = $footer = $view = array('feedback_id'=>$feedback_id);
        $header['page'] = 'fs_timeline';
        $footer['page'] = 'fs_timeline';
        $header['title'] = $this->lang->line('fs_title_timeline');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css',
            'assets/plugins/fancybox/v3.5.7/jquery.fancybox.min.css',
            'assets/plugins/summernote/summernote.css',
            'assets/feedback/css/feedback-details.css',
            'assets/feedback/css/feedback.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/fancybox/v3.5.7/jquery.fancybox.min.js',
            'assets/plugins/summernote/summernote.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js'
        );
        $eo_assigned = $this->feedback_suggestion_model->get_feedback_timeline($feedback_id);

        if (is_null($eo_assigned)) {
            $this->session->set_flashdata('err_message','Feedback not found');
            redirect('feedback-suggestion');
        }

        if ($eo_assigned['obj_entry']->senderuser == 'aipscb' && $this->tank_auth->get_admin_access_role() !== 'mas') {
            $this->session->set_flashdata('err_message','Feedback you tried to access, is not assigned to you');
            redirect('feedback-suggestion');
        }

        if ($eo_assigned['obj_entry']->ticket_assignto1 == 'aipscb') {
            if ($this->tank_auth->get_admin_access_role() !== 'mas') {
                $this->session->set_flashdata('err_message','Feedback you tried to access, is not assigned to you');
                redirect('feedback-suggestion');
            }
        } else if ($eo_assigned['obj_entry']->ticket_assignto1 == 'evt_mng') {
            if ($this->tank_auth->get_admin_access_role() === 'eo' && $this->tank_auth->get_user_id_admin() != $eo_assigned['obj_entry']->ticket_assignto2) {
                $this->session->set_flashdata('err_message','Feedback you tried to access, is not assigned to you');
                redirect('feedback-suggestion');
            }
        } else if ($eo_assigned['obj_entry']->ticket_assignto1 == 'ktspl') {
            if ($this->tank_auth->get_admin_access_role() === 'eo') {
                $this->session->set_flashdata('err_message','Feedback you tried to access, is not assigned to you');
                redirect('feedback-suggestion');
            }
        }

        $view['obj_entry'] = $eo_assigned['obj_entry'];
        $view['obj_reply_first'] = $eo_assigned['obj_reply_first'];
        $view['obj_reply_last'] = $eo_assigned['obj_reply_last'];
        $view['obj_reply_conversation'] = $eo_assigned['obj_reply_conversation'];
        $view['obj_files'] = $eo_assigned['obj_files'];
        $view['obj_rating'] = $eo_assigned['obj_rating'];
        $view['ary_names'] = allsport_profile_name_bulk($eo_assigned['ary_user_id']);
        $view['event_aipscb_url'] = $this->config->item('event_aipscb_url');

        $view['edit_post'] = false;

        if (($view['obj_entry']->is_public == 1) && $this->tank_auth->get_admin_access_role() === 'mas')
        {
            $view['edit_post'] = true;
        }

        $view['ref_replyby'] = fh_get_assignto_db_name(1);

        $view['ref_status'] = array(
            'pending' => 'Pending',
            'resolved' => 'Resolved at &nbsp;',
            'reopened' => 'Reopened at &nbsp;'
        );

        $list_fdbk_name = fh_get_feedback_name_db_view();

        if (array_key_exists($view['obj_entry']->feedbacktype, $list_fdbk_name)) {
            $view['fdbk_ctg'] = $list_fdbk_name[$view['obj_entry']->feedbacktype];
        } else {
            $view['fdbk_ctg'] = '';
        }

        if ($view['obj_entry']->senderuser == 'aipscb') {
            $page = 'admin_activities/feedback_suggestion/timeline_aipscb';
        } else if ($view['obj_entry']->senderuser == 'querier') {
            $page = 'admin_activities/feedback_suggestion/timeline_querier';
        } else {
            redirect('feedback-suggestion-dashboard');
        }

        list($uploaded_by, $uploaded_by_id) = fh_get_user_type_and_id();

        $view['hold_images'] = $this->feedback_suggestion_model->get_hold_images($uploaded_by,$uploaded_by_id,1);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view($page,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _timeline_async()
    {
        $action = $this->input->get('action');
        if ($action==='reply-for-feedback') {
            return $this->_timeline_async_reply_for_feedback();
        } else if ($action==='feedback-image-file-upload') {
            return $this->_timeline_async_feedback_image_file_upload();
        } else if ($action==='feedback-image-file-delete') {
            return $this->_timeline_async_feedback_image_file_delete();
        } else if ($action==='feedback-reply-fetch') {
            return $this->_timeline_async_feedback_reply_fetch();
        } else if ($action==='feedback-reply-update') {
            return $this->_timeline_async_feedback_reply_update();
        } else if ($action==='feedback-publicization') {
            return $this->_timeline_async_feedback_publicization();
        } else if ($action==='feedback-toggle-visibility') {
            return $this->_timeline_async_feedback_toggle_visibility();
        } else {
            return outp_json('frame');
        }
    }
    function _timeline_async_reply_for_feedback()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if (isset($_POST) && isset($_POST['param1']) && isset($_POST['param2'])) {
            $feedback_id = $_POST['param1'];
            $reply_html = $_POST['param2'];

            $this->load->library('form_validation');

            if (
                $this->form_validation->required($feedback_id) && 
                $this->form_validation->is_natural_no_zero($feedback_id) && 
                $this->form_validation->required($reply_html) && 
                is_string($reply_html)
            ) {
                $feedback = $this->feedback_suggestion_model->get_feedback_entry($feedback_id);

                if ($feedback->ticket_assignto1 == 'aipscb') {
                    if ($this->tank_auth->get_admin_access_role() == 'mas') {
                    } else if ($this->tank_auth->get_admin_access_role() == 'eo') {
                        return $json;
                    }
                } else if ($feedback->ticket_assignto1 == 'evt_mng') {
                    if ($this->tank_auth->get_admin_access_role() == 'mas') {
                    } else if ($this->tank_auth->get_admin_access_role() == 'eo') {
                        if ($this->tank_auth->get_user_id_admin() != $feedback->ticket_assignto2) {
                            return $json;
                        }
                    }
                } else if ($feedback->ticket_assignto1 == 'ktspl') {
                    if ($this->tank_auth->get_admin_access_role() == 'mas') {
                    } else if ($this->tank_auth->get_admin_access_role() == 'eo') {
                        return $json;
                    }
                }

                if ( ! ($feedback->feedbackstatus == 'pending' || $feedback->feedbackstatus == 'reopened')) {
                    $json['msg'] = 'Reply can be sent only for Pending or Reopened requests';
                    return $json;
                }

                $reply_html = htmlspecialchars($reply_html);

                list($replied_by, $replied_by_id) = fh_get_user_type_and_id();

                $this->feedback_suggestion_model->reply_on_feedback($feedback_id, $reply_html, $replied_by, $replied_by_id);

                $json['status'] = 'success';
                $json['msg'] = 'Replied successfully';
                $json['data'][] = htmlspecialchars_decode($reply_html);
            }
        }

        return $json;
    }
    function _timeline_async_feedback_image_file_upload()
    {
        $this->load->config('lascot');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $json = outp_json('frame');
        $config = array(
            'upload_path'       => $this->config->item('fs_img_upload_path'),
            'allowed_types'     => $this->config->item('fs_img_allowed_types'),
            'max_size'          => $this->config->item('max_image_size'),
            'encrypt_name'      => TRUE
        );

        $this->load->library('form_validation');
        $this->load->library('upload', $config);

        list($replied_by, $replied_by_id) = fh_get_user_type_and_id();

        $reply_id = $this->input->post('reply',true);

        if ($this->form_validation->is_natural_no_zero($reply_id)) {
            $feedback_id = $this->feedback_suggestion_model->get_feedbackid_of_reply($reply_id);

            if (is_null($feedback_id)) {
                return $json;
            } else {
                $reply_owner = $this->feedback_suggestion_model->get_owner_of_reply($reply_id);

                if ($reply_owner->enterby == 'querier') {
                    $json['msg'] = 'Cannot Upload Files for Reply sent by Querier';
                    return $json;
                } else {
                    if ( ! $this->upload->do_upload('file')) {
                        $json['msg'] = $this->upload->display_errors(' ', ' ');
                        return $json;
                    } else {
                        $data = $this->upload->data();

                        $file_id = $this->feedback_suggestion_model->upload_reply_attachment_by_aipscb($config['upload_path'],$data['orig_name'],$data['file_name'],$data['file_size'],$data['file_ext'],$replied_by,$replied_by_id,$feedback_id,$reply_id);
                    }
                }
            }
        } else {
            if ( ! $this->upload->do_upload('file')) {
                $json['msg'] = $this->upload->display_errors(' ', ' ');
                return $json;
            } else {
                $data = $this->upload->data();

                if ($this->input->post('section',true) == 'create-post') {
                    $section = 0;
                } else {
                    $section = 1;
                }

                $file_id = $this->feedback_suggestion_model->upload_reply_attachment($config['upload_path'],$data['orig_name'],$data['file_name'],$data['file_size'],$data['file_ext'],$replied_by,$replied_by_id,$section);
            }
        }

        $json['status'] = 'success';
        $json['msg'] = 'Uploaded successfully';
        $json['data'][] = $file_id;
        $json['data'][] = $config['upload_path']; /* PATH */
        $json['data'][] = $data['file_name']; /* NAME */
        $json['data'][] = $data['file_ext']; /* EXTENTION */

        return $json;
    }
    function _timeline_async_feedback_image_file_delete()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $file_id = (int) $this->input->post('param1',true);

        if ($file_id > 0) {
            if (false === $this->feedback_suggestion_model->get_if_reply_attachment_is_deletable($file_id)) {
                $json['msg'] = 'Cannot delete files uploaded by Querier';
                return $json;
            } else {
                list($uploaded_by, $uploaded_by_id) = fh_get_user_type_and_id();
                $this->feedback_suggestion_model->delete_reply_attachment($file_id, $uploaded_by, $uploaded_by_id);
                $json['status'] = 'success';
                $json['msg'] = 'Deleted successfully';
            }
        }

        return $json;
    }
    function _timeline_async_feedback_reply_fetch()
    {
        $json = outp_json('frame');

        /*if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        $reply_id = (int) $this->input->post('param1',true);

        if ($reply_id > 0) {
            if ( ! is_null($reply_data = $this->feedback_suggestion_model->get_reply_data_by_reply_id($reply_id))) {
                $json['status'] = 'success';
                $json['msg'] = 'Data Found';
                $json['data'] = $reply_data;
            }
        }*/

        return $json;
    }
    function _timeline_async_feedback_reply_update()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        $this->load->library('form_validation');

        $reply_id = $this->input->post('param1');

        if ( ! $this->form_validation->is_natural_no_zero($reply_id)) {
            return $json;
        }

        $feedback = $this->feedback_suggestion_model->get_reply_feedback_publish_status($reply_id);

        if (is_null($feedback)) {
            $json['msg'] = "Feedback is not Published yet\nCannot Update";
            return $json;
        }

        $feedback_id = $feedback->id;
        $is_first_reply = $this->feedback_suggestion_model->get_if_reply_is_first_reply($reply_id);

        /*if (($feedback->senderuser == 'querier') && ($is_first_reply !== false)) {
            $json['msg'] = "Cannot Update Feedback\nsent by Querier";
            return $json;
        }*/

        if ($feedback->enterby == 'querier') {
            $json['msg'] = "Cannot Update Feedback\nsent by Querier";
            return $json;
        }

        if ($feedback->senderuser == 'aipscb') {
            $this->form_validation->set_rules('param2', 'Post Category','strip_tags|trim|required|xss_clean');
            if ($this->input->post('param2') == 'event') {
                $this->form_validation->set_rules('param3', 'Event','strip_tags|trim|required|is_natural_no_zero|xss_clean');
            }
        } else {
        }

        if ($is_first_reply !== false) {
            $this->form_validation->set_rules('param4', 'Title','strip_tags|trim|required|xss_clean');
        }

        $desc_no_xss_clean = $this->input->post('param5');

        /*$this->form_validation->set_rules('param5', 'Description','strip_tags|trim|required|xss_clean');*/
        $this->form_validation->set_rules('param5', 'Description','trim|required|xss_clean');

        if ($feedback->senderuser == 'aipscb') {
            $this->form_validation->set_rules('param6', 'SEO Description','strip_tags|trim|required|max_length[1000]|xss_clean');
        }

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        if ($is_first_reply !== false) {
            $title = $this->form_validation->set_value('param4');
        } else {
            $title = NULL;
        }

        $description = htmlspecialchars($desc_no_xss_clean);

        if ($feedback->senderuser == 'aipscb') {
            $post_catg = $this->form_validation->set_value('param2');
            if ($this->input->post('param2') == 'event') {
                $post_c_event = $this->form_validation->set_value('param3');
            } else {
                $post_c_event = $feedback->feedbacktypeid;
            }
            $seo_desc = $this->form_validation->set_value('param6');
        } else {
            $post_catg = false;
            $post_c_event = false;
            $seo_desc = false;
        }

        list($replied_by, $replied_by_id) = fh_get_user_type_and_id();

        $this->feedback_suggestion_model->update_feedback_reply($reply_id,$feedback_id,$title,$description,$seo_desc,$post_catg,$post_c_event,$replied_by,$replied_by_id);

        $json['status'] = 'success';
        $json['msg'] = 'Updated successfully';
        return $json;
    }
    function _timeline_async_feedback_publicization()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('param1','Feedback Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Feedback Data','strip_tags|trim|required|is_natural|xss_clean');

        if ( ! $this->form_validation->run()) {
            return $json;
        }

        $feedback_id = $this->form_validation->set_value('param1');
        $make_public = $this->form_validation->set_value('param2');
        $publicize_data = $this->feedback_suggestion_model->publicize_feedback($feedback_id,$make_public);

        $json['status'] = 'success';
        $json['msg'] = $make_public ? 'Feedback shown successfully' : 'Feedback hidden successfully';
        $json['data'][] = $publicize_data['is_public'];
        $json['data'][] = date('h:i a d.m.Y',strtotime($publicize_data['is_public_date']));

        return $json;
    }
    function _timeline_async_feedback_toggle_visibility()
    {
        $json = outp_json('frame');

        if (!($this->tank_auth->is_logged_in_admin())) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            return $json;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('param1','Feedback Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Feedback Data','strip_tags|trim|required|is_natural|xss_clean');

        if ( ! $this->form_validation->run()) {
            return $json;
        }

        $feedback_id = $this->form_validation->set_value('param1');
        $show_hide = $this->form_validation->set_value('param2');

        $toggle_data = $this->feedback_suggestion_model->toggle_feedback_visibility($feedback_id,$show_hide);

        $json['status'] = 'success';
        $json['msg'] = $show_hide ? 'Feedback shown successfully' : 'Feedback hidden successfully';
        $json['data'][] = $show_hide;
        $json['data'][] = date('h:i a d.m.Y',strtotime($toggle_data['is_active_date']));

        return $json;
    }

    /* =============================================================== */

    function _update_reply_sync($reply_id)
    {
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        if ($this->tank_auth->get_admin_access_role() !== 'mas') {
            redirect('feedback-suggestion');
        }

        $header = $footer = $view = array();
        $header['page'] = 'fs_updt_reply';
        $footer['page'] = 'fs_updt_reply';
        $header['title'] = $this->lang->line('fs_title_updt_reply');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/summernote/summernote.css',
            'assets/feedback/css/feedback-details.css',
            'assets/feedback/css/feedback.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/summernote/summernote.min.js'
        );
        $reply_data = $this->feedback_suggestion_model->get_reply_data_by_reply_id($reply_id);

        if (is_null($reply_data)) {
            redirect('feedback-suggestion-dashboard');
        }

        if ($reply_data['enterby'] == 'querier') {
            $this->session->set_flashdata('err_message','Cannot Update Feedback sent by Querier');
            redirect('feedback-suggestion-timeline/'.$reply_data['feedbackid']);
        }

        $footer['rid'] = $view['reply_id'] = $reply_data['reply_id'];
        $footer['fid'] = $view['feedbackid'] = $reply_data['feedbackid'];
        $view['title'] = $reply_data['title'];
        $view['message'] = $reply_data['message'];
        $view['seo_desc'] = $reply_data['seo_desc'];
        $view['enterby'] = $reply_data['enterby'];
        $view['senderuser'] = $reply_data['senderuser'];
        $footer['senderuser'] = $reply_data['enterby'];
        $view['senderuserid'] = $reply_data['senderuserid'];
        $view['feedbacktype'] = $reply_data['feedbacktype'];
        $view['feedbacktypeid'] = $reply_data['feedbacktypeid'];
        $view['is_first'] = $reply_data['is_first'];
        $view['files'] = $reply_data['files'];

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/feedback_suggestion/edit_replies_aipscb',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _update_reply_async()
    {
        $action = $this->input->get('action');
        if ($action==='image-file-upload') {
            return $this->_timeline_async_feedback_image_file_upload();
        } else if ($action==='image-file-delete') {
            return $this->_timeline_async_feedback_image_file_delete();
        } else if ($action==='feedback-reply-update') {
            return $this->_timeline_async_feedback_reply_update();
        } else {
            return outp_json('frame');
        }
    }

    /* =============================================================== */
}

/* End of file feedback_suggestion.php */
/* Location: ./application/controllers/admin/feedback_suggestion.php */
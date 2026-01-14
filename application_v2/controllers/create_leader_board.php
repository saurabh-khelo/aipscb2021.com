<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Create_leader_board extends CI_Controller{

    private $date_Ymd_his    = 'Y-m-d H:i:s';

    function __construct(){
        parent::__construct();

        $this->load->library('tank_auth');

        if (strpos($this->input->server('REQUEST_URI'), 'create_leader_board')){
            $this->input->is_ajax_request() ? outp_json() : show_404();
        }

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $this->input->is_ajax_request() ? outp_json('error','Please Login') : redirect('adminlogout');
        }

        $this->lang->load('admin_acitivities');

        $this->load->model('cluster_event/cluster_event_model');

        if ( ! $this->cluster_event_model->get_if_event_associated_with_eo(ce_event_id(),$this->tank_auth->get_user_id_admin())) {
            $this->input->is_ajax_request() ? outp_json() : show_404();
        }

        $this->load->helper(array('cookie','dynamic_sports'));
        $this->load->library('form_validation');
        $this->load->model('create_leader_board_model','create_lb_model');
    }

    function index(){
        $error = true;
        $event_id = ce_event_id();
        $event_entryFormTemplate = ce_event_entryFormTemplate();

        if ($event_id) {
            if ( ! $this->tank_auth->is_logged_in_admin()) {
                redirect('adminlogin');
            }
            if($event_entryFormTemplate=="generic" || $event_entryFormTemplate=="shooting_aipdm_cluster" || $event_entryFormTemplate=="band_competition" || $event_entryFormTemplate=="golf_tournament"){

                if ($this->input->is_ajax_request()) {
                    $method_name = '_index_ajax_generic_event';
                } else {
                    $method_name = '_index_sync_generic_event';
                }

            } else if($event_entryFormTemplate=="duty_meet_competition"){

                if ($this->input->is_ajax_request()) {
                    $method_name = '_index_ajax_generic_duty_meet_event';
                } else {
                    $method_name = '_index_sync_generic_duty_meet_event';
                }

            } else if($event_entryFormTemplate=="equestrian_championship"){

                if ($this->input->is_ajax_request()) {
                    $method_name = '_index_ajax_generic_equestrian_event';
                } else {
                    $method_name = '_index_sync_generic_equestrian_event';
                }

            } else {

                if ($this->input->is_ajax_request()) {
                $method_name = '_index_ajax_'.$event_id;
                } else {
                    $method_name = '_index_sync_'.$event_id;
                }
            }

            if (method_exists($this, $method_name)) {
                if ($this->input->is_ajax_request()) {
                    $outp_json = $this->$method_name($event_id);
                    outp_json($outp_json);
                } else {
                    $error = false;
                    $this->$method_name($event_id);
                }
            }
        }

        if ($error) {
            outp_json('error','Panel will be available soon to Create Leader Board');
        }
    }

    function _index_sync_19($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);

        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');

        $evnt_ary = array(
            'sai_compt' => 'Scientific Aids to Investigation Competition',
            'asc'       => 'Anti Sabotage Check',
            'cac'       => 'Computer Awareness Competition',
            'photo'     => 'Photography',
            'video'     => 'Videography'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];

        if (array_key_exists($_event, $evnt_ary)) {
            foreach (csh_event_19('type_1') as $event_c => $event_ar) {
                if ($event_ar['db'] == $_event) {
                    $event_filter[] = $event_c;
                }
            }

            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }

        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_19($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_19($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column1($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }
    function _index_sync_21($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);


        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $evnt_ary = array(
            'golf' => 'Golf'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];
        if (array_key_exists($_event, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
           
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_21($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_21($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column1($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }

    function _index_sync_27($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);


        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);
       // echo"<pre>";

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $evnt_ary = array(
            'watersports' => 'Water Sport'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];
        $_event = 'watersports';



        if (array_key_exists($_event, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
           
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_27($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_27($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column1($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }


    function _index_sync_22($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');
        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);


        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);
       // echo"<pre>";

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $view['lb_event_category'] = $this->form_validation->set_value('lb_event_category');
        $view['lb_event_gender'] = $this->form_validation->set_value('lb_event_gender');
       
        $evnt_ary = array(
            'shooting_aipdm' => 'Shooting(AIPDM)'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];
        $_event = 'shooting_aipdm';

       

        if (array_key_exists($_event, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
           
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_22($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);
       // echo "<pre>";
       // print_r( $view['table_rows']);
        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_22($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');
        $lb_event_category = $this->form_validation->set_value('lb_event_category');
        $lb_event_gender = $this->form_validation->set_value('lb_event_gender');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column_shootingaipdm($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board_shootingaipdm($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }

    function _index_sync_26($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');
        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);

        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);
       // echo"<pre>";

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $view['lb_event_category'] = $this->form_validation->set_value('lb_event_category');
        $view['lb_event_gender'] = $this->form_validation->set_value('lb_event_gender');
       
        // $evnt_ary = array(
        //     'Weight_lifting' => 'Weight_lifting',
        //     'body_building' => 'body_building',
        //     'wrestling' => 'wrestling',
        //     'boxing' => 'boxing',
        //     'kabaddi' => 'kabaddi',
        // );

        $players = array();
        $event_filter = array();        
        $_event = $view['lb_cookie']['evnt'];
        $_event=$_event[0];
        if($_event=='kabaddi_cls_w18')
        {
            $evnt_ary = array(
                'kabaddi_cls_w18' => 'Kabaddi'
            );
        }else{
            $evnt_ary=csh_event_26('type_1');
        }

       
       
       
   

        //$_event = 'Weight_lifting';


       

        if (array_key_exists($_event, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
           
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_26($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);
       
        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_26($event_id){
        $json = outp_json('frame');
      
        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');
        $lb_event_category = $this->form_validation->set_value('lb_event_category');
        $lb_event_gender = $this->form_validation->set_value('lb_event_gender');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column_wrestling_26($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board_wrestling_26($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }

    function _index_sync_23($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');
        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);


        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);
       // echo"<pre>";

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $view['lb_event_category'] = $this->form_validation->set_value('lb_event_category');
        $view['lb_event_gender'] = $this->form_validation->set_value('lb_event_gender');
       
        $evnt_ary = array(
            'athletics' => 'Athletics'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];
        $_event = 'athletics';

       

        if (array_key_exists($_event, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
           
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_23($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);
       // echo "<pre>";
       // print_r( $view['table_rows']);
        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_23($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');
        $lb_event_category = $this->form_validation->set_value('lb_event_category');
        $lb_event_gender = $this->form_validation->set_value('lb_event_gender');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column_athletics($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board_athletics($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }

   
    function _index_sync_32($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        

        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);


        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $evnt_ary = array(
            'band' => 'Band'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];
        if (array_key_exists($_event, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
           
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_21($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_32($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column1($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }
    // Leaderboard create for Yoga
    function _index_sync_30($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);


        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);
       // echo"<pre>";

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $view['lb_event_gender'] = $this->form_validation->set_value('lb_event_gender');
        $view['lb_event_category'] = $this->form_validation->set_value('lb_event_category');
       
        $evnt_ary = array(
            'yoga_1_snr_grp_a_18_21_yr'                               => 'Senior Group – A (Men 18-21 Years)',
            'yoga_1_snr_grp_b_21_25_yr'                               => 'Senior Group – B (Men 21-25 Years)',
            'yoga_1_snr_grp_c_25_30_yr'                               => 'Senior Group – C (Men 25-30 Years)',
            'yoga_1_snr_grp_d_30_35_yr'                               => 'Senior Group - D (Men 30-35 Years)',
            'yoga_1_snr_grp_e_35_45_yr'                               => 'Senior Group - E (Men 35-45 Years)',
            'yoga_1_snr_grp_f_45_above_yr'                            => 'Senior Group – F (Men 45 & above Years)',
            'yoga_1_artistic_single_yoga_competition_18_35_yr_snr'    => 'Artistic (Single) Yoga Competition 18 to 35 years (Senior Men)',
            'yoga_1_artistic_pair_yoga_competition_18_35_yr_snr'      => 'Artistic Pair Yoga Competition 18 to 35 years (Senior)',
            'yoga_1_rhythmic_yoga_competition_18_35_yr_snr'           => 'Rhythmic Yoga Competition 18 to 35 years (Senior)',
            'yoga_1_free_flow_yoga_dance_competition_18_35_yr'        => 'Free Flow Yoga Dance Competition (18 to 35 years)',
            'yoga_1_professional_yogasana_competition_under_30_year'  => 'Professional Yogasana Competition (Men) (Under 30 Year)',
            'yoga_1_professional_yogasana_competition_above_30_year'  => 'Professional Yogasana Competition (Men) (Above 30 Year)',

            'yoga_2_snr_grp_a_18_21_yr'                             => 'Senior Group - A (Women 18-21 Years)',
            'yoga_2_snr_grp_b_21_25_yr'                             => 'Senior Group - B (Women 21-25 Years)',
            'yoga_2_snr_grp_c_25_30_yr'                             => 'Senior Group - C (Women 25-30 Years)',
            'yoga_2_snr_grp_d_30_35_yr'                             => 'Senior Group - D (Women 30-35 Years)',
            'yoga_2_snr_grp_e_35_45_yr'                             => 'Senior Group - E (Women 35-45 Years)',
            'yoga_2_snr_grp_f_45_above_yr'                          => 'Senior Group – F (Women 45 & above Years)',
            'yoga_2_artistic_single_yoga_competition_18_35_yr_snr'  => 'Artistic (Single) Yoga Competition 18 to 35 years (Senior Women)',
            'yoga_2_artistic_pair_yoga_competition_18_35_yr_snr'    => 'Artistic Pair Yoga Competition 18 to 35 years (Senior)',
            'yoga_2_rhythmic_yoga_competition_18_35_yr_snr'         => 'Rhythmic Yoga Competition 18 to 35 years (Senior)',
            'yoga_2_free_flow_yoga_dance_competition_18_35_yr'      => 'Free Flow Yoga Dance Competition (18 to 35 years)'
           
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];

        
        $_event=$_event[0];
      //  print_r($_event);



        if (array_key_exists($_event, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
        
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];
              
                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_30($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_30($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');
        $lb_event_gender = $this->form_validation->set_value('lb_event_gender');
        $lb_event_category = $this->form_validation->set_value('lb_event_category');
        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column_yoga($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_event_category);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board_yoga($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_event_category);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }

    function _index_sync_34($event_id){


        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');
        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);


        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);
       // echo"<pre>";

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $view['lb_event_category'] = $this->form_validation->set_value('lb_event_category');
        $view['lb_event_gender'] = $this->form_validation->set_value('lb_event_gender');
       
        $evnt_ary = array(
            'athletics' => 'Athletics'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];
        $_event = 'athletics';

       

        if (array_key_exists($_event, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
           
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_34($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);
       // echo "<pre>";
       // print_r( $view['table_rows']);
        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_34($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');
        $lb_event_category = $this->form_validation->set_value('lb_event_category');
        $lb_event_gender = $this->form_validation->set_value('lb_event_gender');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column_aquatic($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board_aquatic($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }

    function _index_sync_33($event_id){
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);

        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page'] = $footer['page'] = 'c_lb_indx_'.$event_id;
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');

        $evnt_ary = array(
            'sai_compt' => 'Scientific Aids to Investigation Competition',
            'asc'       => 'Anti Sabotage Check',
            'cac'       => 'Computer Awareness Competition',
            'photo'     => 'Photography',
            'video'     => 'Videography'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];

        if (array_key_exists($_event, $evnt_ary)) {
            foreach (csh_event_19('type_1') as $event_c => $event_ar) {
                if ($event_ar['db'] == $_event) {
                    $event_filter[] = $event_c;
                }
            }

            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }

        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_19($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board/index_'.$event_id,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_33($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column1($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }

    function _index_sync_generic_event($event_id){


        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');
        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);


        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);
       // echo"<pre>";

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page_module'] = $footer['page_module'] = 'mis_section';
        $header['page'] = $footer['page'] = 'c_lb_indx_generic_event';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');
        $view['lb_event_category'] = $this->form_validation->set_value('lb_event_category');
        $view['lb_event_gender'] = $this->form_validation->set_value('lb_event_gender');
       
        /*$evnt_ary = array(
            'athletics' => 'Athletics'
        );*/
        //$evnt_ary = get_sport_name_array_by_EventId($event_id);
        $evnt_ary = get_type_1_sport_categories_list_by_EventId($event_id);

        $players = array();
        $event_filter = array();
        //$_event = $view['lb_cookie']['evnt'];
        $_event = $view['lb_cookie']['evnt'][0];
        $_event_with_gender = $view['lb_cookie']['evnt'][0];
        /** Manage Band and Golf Event Leaderboard Add m/f after event categories**/
        $event_template = get_entry_form_template_by_event_id($event_id);

        if($event_template=="band_competition" || $event_template=="golf_tournament"){

            if($view['lb_event_gender']==1){

                $_event_with_gender = $_event.'_m';

            } else if($view['lb_event_gender']==2){

                $_event_with_gender = $_event.'_w';
            } 

        }
        
        //$_event = 'athletics';
        //$_event = get_type_1_sport_categories_list_by_EventId($event_id);
        //echo "<pre>"; print_r($view['lb_cookie']);
        if (array_key_exists($_event_with_gender, $evnt_ary)) {
            // comment by ravi foreach (csh_event_19('type_1') as $event_c => $event_ar) {
            //     if ($event_ar['db'] == $_event) {
            //         $event_filter[] = $event_c;
            //     }
            // }
           
            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
           
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event_with_gender];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }
      
        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_generic_event($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);
       // echo "<pre>";
       // print_r( $view['table_rows']);
        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board_section/generic_event',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_generic_event($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_category','Event Category','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_event_gender','Event Gender','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');
        $lb_event_category = $this->form_validation->set_value('lb_event_category');
        $lb_event_gender = $this->form_validation->set_value('lb_event_gender');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_generic_event($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport,$event_id);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board_generic_event($lb_type, $lb_title, $lb_desc, $lb_event_category, $_columns, $_cell_data, $user_id,$lb_event_gender,$lb_sport,$event_id);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }

    /** Create leaderbord for duty meet event **/

    function _index_sync_generic_duty_meet_event($event_id){

        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);

        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page_module'] = $footer['page_module'] = 'mis_section';
        $header['page'] = $footer['page'] = 'c_lb_indx_generic_event';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');

        $evnt_ary = array(
            'sai_compt' => 'Scientific Aids to Investigation Competition',
            'asc'       => 'Anti Sabotage Check',
            'cac'       => 'Computer Awareness Competition',
            'photo'     => 'Photography',
            'video'     => 'Videography'
        );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];

        if (array_key_exists($_event, $evnt_ary)) {
            foreach (duty_meet_event_categories_list('type_1') as $event_c => $event_ar) {
                if ($event_ar['db'] == $_event) {
                    $event_filter[] = $event_c;
                }
            }

            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }

        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_generic_event($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board_section/duty_meet_generic_event',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _index_ajax_generic_duty_meet_event($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column1($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }


    /** Create leaderbord for equestrian event **/

    function _index_sync_generic_equestrian_event($event_id){

        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $lb_create = get_cookie('clb',true);

        if ( ! $lb_create) {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $view['lb_cookie'] = json_decode($lb_create,true);

        if ($view['lb_cookie']['cstyl'] == 'm') {
        } else if ($view['lb_cookie']['cstyl'] == 's') {
        } else {
            $this->session->set_flashdata('err_message','Insufficient details provided to Create Leader Board');
            redirect('mis?event='.ce_event_slug());
        }

        $this->load->helper('cluster_sports');

        $header['title'] = $this->lang->line('clb_title_index') . ' | ' . ce_event_text();
        $header['page_module'] = $footer['page_module'] = 'mis_section';
        $header['page'] = $footer['page'] = 'c_lb_indx_generic_event';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js'
        );
        $view['lb_title'] = $this->form_validation->set_value('lb_title');
        $view['lb_desc'] = $this->form_validation->set_value('lb_desc');
        $view['lb_sport'] = $this->form_validation->set_value('lb_sport');

        $evnt_ary = array(
                'one_day_event' => 'One Day Event',
                'dressage' => 'Dressage',
                'show_jumping' => 'Show Jumping',
                'tent_pegging' => 'Tent Pegging',
                'mounted_police_duty_meet' => 'Mounted Police Duty Meet',
                'hacks' => 'Hacks',
                'horses' => 'Horses'
            );

        $players = array();
        $event_filter = array();
        $_event = $view['lb_cookie']['evnt'];

        if (array_key_exists($_event, $evnt_ary)) {
            foreach (equestrian_event_categories_list('type_1') as $event_c => $event_ar) {
                if ($event_ar['s'] == $_event) {
                    $event_filter[] = $event_c;
                }
            }

            if (array_key_exists($_event, $view['lb_cookie']['plyr'])) {
                $_players = $view['lb_cookie']['plyr'][$_event];

                if ($_players) {
                    $players = explode('|', $_players);
                }
            }
            $view['lb_cookie']['evnt'] = $evnt_ary[$_event];
        } else {
            $view['lb_cookie']['evnt'] = '';
        }

        $view['table_rows'] = $this->create_lb_model->automated_column_data_for_generic_event($event_id,$players,$_event,$event_filter,$view['lb_cookie']['colm']);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/create_leader_board_section/duty_meet_generic_event',$view);
        $this->load->view('admin_activities/footer',$footer);
    }

    function _index_ajax_generic_equestrian_event($event_id){
        $json = outp_json('frame');

        $this->form_validation->set_rules('lb_type','Leader Board Type','strip_tags|trim|required|_is_in_array[individual:team]|xss_clean');
        $this->form_validation->set_rules('lb_skin','Leader Format','strip_tags|trim|required|_is_in_array[m:s]|xss_clean');
        $this->form_validation->set_rules('lb_title','Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_desc','Description','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('lb_sport','Sport','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $json['msg'] = validation_errors(' ', ' ');
            return $json;
        }

        $lb_type  = $this->form_validation->set_value('lb_type');
        $lb_skin  = $this->form_validation->set_value('lb_skin');
        $lb_title = $this->form_validation->set_value('lb_title');
        $lb_desc  = $this->form_validation->set_value('lb_desc');
        $lb_sport = $this->form_validation->set_value('lb_sport');

        $_columns   = $this->input->post('colm_ary',true);
        $rows_colm  = $this->input->post('colm_txt',true);
        $_cell_data = array();
        $_cell_data['row'] = array();

        $is_empty = true;

        foreach ($rows_colm['row'] as $row_index => $row_colm) {
            $_colm = array();

            foreach ($row_colm['colm'] as $colm_index => $colm_data) {
                if (($colm_data['nt'] == 'i') || ($colm_data['nt'] == 't')) {
                    $_colm[$colm_index]['nt'] = $colm_data['nt'];
                    $vl = trim(strip_tags($colm_data['vl']));
                    if ($vl) {
                        $_colm[$colm_index]['vl'] = $vl;
                        $is_empty = false;
                    } else {
                        $_colm[$colm_index]['vl'] = '';
                    }
                }
            }

            $_cell_data['row'][$row_index] = $_colm;
        }

        if ($is_empty) {
            $json['msg'] = 'Rows must not be completely empty';
            return $json;
        }

        $user_id = $this->tank_auth->get_user_id_admin();

        if ($lb_skin == 'm') {
            $lb_id = $this->create_lb_model->create_leader_board_groupby_column1($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else if ($lb_skin == 's') {
            $lb_id = $this->create_lb_model->create_leader_board($lb_type, $lb_title, $lb_desc, $lb_sport, $_columns, $_cell_data, $user_id);
        } else {
            return $json;
        }

        delete_cookie('clb');

        $href_success = $this->config->item('event_aipscb_url');
        if ($lb_type=='individual') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_indv';
        } else if ($lb_type=='team') {
            $href_success .= 'plugins/guest_access?resolve=case1&param1='.$user_id.'&param2='.$lb_id.'&param3=edit_lb_team';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Leader Board created successfully';
        $json['data'][] = $href_success;

        return $json;
    }





}

/* End of file create_leader_board.php */
/* Location: ./application/controllers/create_leader_board.php */
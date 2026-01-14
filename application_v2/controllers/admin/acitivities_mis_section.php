<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Acitivities_mis_section extends CI_Controller{
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    private $tbl_fcm         = 'aipscb_cls_18_fcm_user';
    private $tbl_fcm_ios     = 'aipscb_cls_18_fcm_user_ios';
    private $tbl_prs_rls     = 'app_press_release';
    private $tbl_tm_main     = 'tournament_main';
    private $tbl_tm_gr_prel  = 'tournament_group_player_rel';
    private $tbl_notf        = 'app_notification';
    private $tbl_pnotf_track = 'app_push_notf_track';
    private $tbl_certif      = 'user_certificate_section';
    private $tbl_award       = 'user_award_section';
    private $tbl_showcased   = 'aipscb_intern_medal_winers';
    private $tbl_guest_login = 'web_guest_login_register';

    private $table1 = 'aipscb_player';
    private $table2 = 'aipscb_state_cpo_list';
    private $table3 = 'aipscb_registered_players';
    private $table4 = 'aipscb_registered_state_cpo';
    private $table5 = 'aipscb_notification';
    private $table6 = 'aipscb_press_release';
    private $table7 = 'aipscb_19_registered_state_cpo';
    private $tables = array();

    private $array_chunk     = 500;
    private $date_Ymd_his    = 'Y-m-d H:i:s';
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function __construct(){
        parent::__construct();
        $this->tables[1] = 'aipscb_19_travel_plans';
        $this->tables[0] = 'aipscb_19_player_list';
        $this->load->library('tank_auth');

        if (strpos($this->input->server('REQUEST_URI'), 'admin_acitivities')){
            $this->input->is_ajax_request() ? $this->__exit_json() : show_404();
        }

        /*if ($this->tank_auth->is_logged_in_admin() && !($this->tank_auth->get_user_id_admin()>0)) {
            redirect('adminlogout');
        }*/
        $this->lang->load('admin_acitivities');
        if($this->input->is_ajax_request()){

            if ( ! $this->tank_auth->is_logged_in_admin()) {
                $this->__exit_json('logout',$this->lang->line('aa_logout'));
            }

        }else{
            if ($this->tank_auth->is_logged_in_admin() && !($this->tank_auth->get_user_id_admin()>0)) {
                redirect('adminlogout');
            }
        }

        $this->load->library(array('admin/activities_lib','admin/activities_mis_lib'));
        $this->load->model('admin_acitivities_model','_db');
    }


// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// MIS Display 
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------   


    function mng_info_sys(){
        $this->input->is_ajax_request() ? $this->_mng_info_sys_async() : $this->_mng_info_sys_sync();
    }

    function get_categories_by_gender_mis_player_profile(){

        $this->input->is_ajax_request() ? $this->_mng_info_sys_async_get_categories_by_gender() : show_404();
    }


// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Method(S) for SYNC REQUEST'S
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------   


    function _mng_info_sys_sync(){

        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();
        $event_entryFormTemplate = ce_event_entryFormTemplate();


        $header = $footer = $view = array();
        $header['title'] = $this->lang->line('aa_title_mis');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }
        $this->load->helper('dynamic_sports');
        $entry_form_template = get_entry_form_template_by_event_id($event_id);

        $this->load->model('admin_acitivities_model');
        $view['player_count'] = $this->admin_acitivities_model->get_count_by_plyer_status_based_event_id($event_id);
     
        if($event_entryFormTemplate == 'archery_championship') {

            $this->_load_by_event_templateArchery($event_id, $header, $footer, $view);

        }elseif($event_entryFormTemplate == 'badminton_championship') {
           
            $this->_load_by_event_templateBadminton($event_id, $header, $footer, $view);
           
        }elseif($event_entryFormTemplate == 'shooting_aipdm_cluster') {
           
            $this->_load_by_event_templateShooting_Aipdm($event_id, $header, $footer, $view);

        }elseif($event_entryFormTemplate == 'band_competition') {

            $this->_load_by_event_templateBand($event_id, $header, $footer, $view);

        }elseif($event_entryFormTemplate == 'golf_tournament') {

            $this->_load_by_event_templateGolf($event_id, $header, $footer, $view);

        }elseif($event_entryFormTemplate == 'duty_meet_competition') {

            $this->_load_by_event_templateDuty_Meet($event_id, $header, $footer, $view);

        }elseif($event_entryFormTemplate == 'equestrian_championship') {

            $this->_load_by_event_templateEquestrian($event_id, $header, $footer, $view);

        }elseif($event_entryFormTemplate == 'generic') {
            
            $this->_load_by_event_templateGeneric($event_id, $header, $footer, $view);
        }else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','MIS report is not available for the requested event');
                redirect('mis');
            }

            $header['page'] = $footer['page'] = 'aa_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/v2/css/admin/mis.css',
                'assets/feedback/css/feedback.admin.css',
                'assets/feedback/css/feedback.admin.responsive.css',
            );
            $header['javascript'] = array(
                'assets/js/jquery-2.1.1.js'
            );
            $footer['javascript'] = array(
                'assets/js/bootstrap.3.min.js',
                'assets/js/moment-with-locales.min.2.12.0.js',
                'assets/js/sweetalert2.min.js'
            );
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        }
    }


    function _load_by_event_templateArchery($event_id, $header, $footer, $view){

        $header['page_module'] = $footer['page_module'] = 'mis_section';
        $header['page'] = $footer['page'] = 'archery_championship_mis';
        $header['event_id'] = $footer['event_id'] = $event_id;

        //$header['page'] = $footer['page'] = 'aa_mis_ac2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
                'assets/v2/css/admin/mis.css',
                'assets/plugins/datatable/buttons.dataTables.min.css'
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
            $evnt_ary = array(
                'recurve_division' => 'Recurve Division',
                'compound_division' => 'Compound Division',
                'indian_round' => 'Indian Round'
            );
            $footer['evnt_ary'] = json_encode($evnt_ary);

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data() as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);
           
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_section/archery_championship_mis',$view);
            $this->load->view('v2/admin_activities/footer',$footer);

    }

    function _load_by_event_templateBadminton($event_id, $header, $footer, $view){

        $header['page_module'] = $footer['page_module'] = 'mis_section';
        $header['page'] = $footer['page'] = 'badminton_championship_mis';

            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
                'assets/v2/css/admin/mis.css',
                'assets/plugins/datatable/buttons.dataTables.min.css'
               // 'assets/aipscb-badminton-cluster/css/bootstrap-multiselect.css'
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
                //'assets/aipscb-badminton-cluster/js/bootstrap-multiselect.min.js',
            );
            $evnt_ary = array(
                'go' => 'GO',
                'ngo' => 'NGO'
            );
            $scategories = array(
                'go'      => array('men' => array(),'women' => array()),
                'ngo' => array('men' => array(),'women' => array())
                
            );
            $footer['evnt_ary'] = json_encode($evnt_ary);
           //echo "<pre>";
            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");
            // csh_event_20('type_0') is equivalant to get_type_1_sport_categories_list_by_EventId($event_id)
            foreach (get_type_1_sport_categories_list_by_EventId($event_id) as $sdatak => $sdatav) {

                    

                if ($sdatav['t2']) {
                    $sname = $sdatav['t2'] . ' - ' . $sdatav['cat'];
                } else {
                    $sname = $sdatav['cat'];
                }

                 $scategories[$sdatav['dsgn']][$sdatav['g']][$sdatak] = $sname;
            }

            foreach ($this->_db->state_cpo_allsport_name_data_20($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);

            /*** get badminton categories dynamic from badminton sport file **/
            $dynamic_sports_list = get_sport_list_by_EventId($event_id);
            $scategories_ary = array();
            if(!empty($dynamic_sports_list)){

                foreach($dynamic_sports_list as $sport_details){

                    $this->config->load("sports/".$sport_details->sport_db_name);
                    $get_sport_category = $this->config->item($sport_details->sport_db_name);

                    if(count($get_sport_category[$sport_details->sport_type]['type_0']['data'])>0)
                     {
                        $scategories_ary[$sport_details->sport_db_name] = $get_sport_category[$sport_details->sport_type]['type_0']['data']; 
                    } else {
                        $scategories_ary[$sport_details->sport_db_name] = array();
                    }
                }
            }
          
            $evnt_ary = get_sport_name_array_by_EventId($event_id);
            
            $view['evnt_ary'] = $evnt_ary;
            $view['scategories_ary']  = $scategories_ary;
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_section/badminton_cluster_mis',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
    }

    function _load_by_event_templateGeneric($event_id, $header, $footer, $view){

            $header['page_module'] = $footer['page_module'] = 'mis_section';
            $header['page'] = $footer['page'] = 'aa_mis_generic_event';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
                'assets/feedback/css/feedback.admin.responsive.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
                'assets/v2/css/admin/mis.css',
                'assets/plugins/datatable/buttons.dataTables.min.css'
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
                'assets/plugins/datatable/buttons.print.min.js',
                'assets/plugins/bs-wizard/VinceG.v.1.4.2/jquery.bootstrap.wizard.min.js',
                'assets/plugins/cookies.js-master/cookies.min.js',
                'assets/plugins/jQuery-UI/v1.12.1/jquery-ui.js'
            );

            $evnt_ary = get_sport_name_array_by_EventId($event_id);
            
            foreach($evnt_ary as $sport_db_name){

                $scategories[$sport_db_name] = array('men' => array(),'women' => array());
            }

            foreach (get_type_1_sport_categories_list_by_EventId($event_id) as $sdatak => $sdatav) {
                if ($sdatav['t2']) {
                    $sname = $sdatav['t2'] . ' - ' . $sdatav['t'];
                } else {
                    $sname = $sdatav['t'];
                }

                if($sdatav['s']=="shooting") {$sportname = "pistol_shooting";}else {$sportname = $sdatav['s'];}

                $scategories[$sportname][$sdatav['g']][$sdatak] = $sname;
            }
            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");
            /*** check for single sport and pattern type 1 for hide tournament categories menu ***/
            $get_sport_db_name = array_keys($evnt_ary);
            if(count($evnt_ary)==1 && get_sport_pattern_type_by_sport_db_name($get_sport_db_name[0])==1){
                $view['sport_pattern'] = 1;
                $view['sports_search'] = true;
            }else {  
                $view['sport_pattern'] = 2;
                $view['sports_search'] = true;
            }
            
            foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name) {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary'] = $evnt_ary;
            $view['scpo_html']  = $state_cpo_name_html;
            $view['scategories_ary']  = $scategories;
            $footer['evnt_ary'] = json_encode($evnt_ary);
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);
            $footer['scategories_ary'] = json_encode($scategories);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_section/mis_generic_event',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
            
    }

    function _load_by_event_templateShooting_Aipdm($event_id, $header, $footer, $view){

        $header['page_module'] = $footer['page_module'] = 'mis_section';
        $header['page'] = $footer['page'] = 'shooting_aipdm_cluster_mis';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/v2/css/admin/mis.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css',
            'assets/plugins/datatable/datatables.min.css',
            'assets/plugins/datatable/buttons.dataTables.min.css'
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
            'assets/plugins/datatable/buttons.print.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js',
            'assets/plugins/jQuery-UI/v1.12.1/jquery-ui.js',
            'assets/plugins/bs-wizard/VinceG.v.1.4.2/jquery.bootstrap.wizard.min.js',
        );
       
        $evnt_ary = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);

        foreach($evnt_ary as $sport_db_name){

            $scategories[$sport_db_name] = array('men' => array(),'women' => array());
        }

        foreach (get_type_1_sport_categories_list_by_EventId($event_id) as $sdatak => $sdatav) {
            if ($sdatav['t2']) {
                $sname = $sdatav['t2'] . ' - ' . $sdatav['t'];
            } else {
                $sname = $sdatav['t'];
            }

            $scategories[$sdatav['s']][$sdatav['g']][$sdatak] = $sname;
        }

        $state_cpo_name_html = '';
        $state_cpo_name_array = array(""=>"All");

        foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name) {
            $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
            $state_cpo_name_array[$id] = $name;
        }

        $view['evnt_ary'] = $evnt_ary;
        $view['scpo_html']  = $state_cpo_name_html;
        $view['scategories_ary']  = $scategories;
        $footer['evnt_ary'] = json_encode($evnt_ary);
        $footer['scpo_ary'] = json_encode($state_cpo_name_array);
        $footer['scategories_ary'] = json_encode($scategories);

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view('v2/admin_activities/mis_section/mis_shooting_aipdm_cluster',$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }

    function _load_by_event_templateBand($event_id, $header, $footer, $view){

        $header['page_module'] = $footer['page_module'] = 'mis_section';
        $header['page'] = $footer['page'] = 'band_competition_mis';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/feedback/css/feedback.admin.css',
            'assets/feedback/css/feedback.admin.responsive.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css',
            'assets/plugins/datatable/datatables.min.css',
            'assets/v2/css/admin/mis.css',
            'assets/plugins/datatable/buttons.dataTables.min.css'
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
            'assets/plugins/datatable/buttons.print.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js',
            'assets/plugins/jQuery-UI/v1.12.1/jquery-ui.js',
            'assets/plugins/bs-wizard/VinceG.v.1.4.2/jquery.bootstrap.wizard.min.js',
        );
        $evnt_ary = array(
            'brass_band'=>'Brass Band',
            'pipe_band'=>'Pipe Band',
            'bugler'=>'Bugler'
        );
        $footer['evnt_ary'] = json_encode($evnt_ary);

         /*$evnt_ary = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);

        $scategories = array(
                'brass_band'      => array('men' => array(),'women' => array()),
                'pipe_band' => array('men' => array(),'women' => array()),
                'bugler' => array('men' => array(),'women' => array())
            );

        foreach (get_type_1_sport_categories_list_by_EventId($event_id) as $sdatak => $sdatav) {
            if ($sdatav['t2']) {
                $sname = $sdatav['t2'] . ' - ' . $sdatav['t'];
            } else {
                $sname = $sdatav['t'];
            }

            $scategories[$sdatav['s']][$sdatav['g']][$sdatak] = $sname;
        }*/

        $dynamic_sports_list = get_sport_list_by_EventId($event_id);
        $scategories_ary = array();
        if(!empty($dynamic_sports_list)){

            foreach($dynamic_sports_list as $sport_details){

                $this->config->load("sports/".$sport_details->sport_db_name);
                $get_sport_category = $this->config->item($sport_details->sport_db_name);
                if(count($get_sport_category[$sport_details->sport_type]['type_0']['data'])>0)
                 {
                    $scategories_ary = $get_sport_category[$sport_details->sport_type]['type_0']['data']; 
                } else {
                    $scategories_ary = array();
                }
            }
        }

        //$view['scategories_ary']  = $scategories_ary;

        $state_cpo_name_html = '';
        $state_cpo_name_array = array(""=>"All");

        foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name)
        {
            $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
            $state_cpo_name_array[$id] = $name;
        }
        $view['sport_pattern'] = 1;
        $view['sports_search'] = false;
        $view['evnt_ary'] = $evnt_ary;
        $view['scpo_html']  = $state_cpo_name_html;
        $footer['scpo_ary'] = json_encode($state_cpo_name_array);
        $footer['scategories_ary'] = json_encode($scategories_ary);

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view('v2/admin_activities/mis_section/mis_band_competition',$view);
        //$this->load->view('admin_activities/mis_band_cluster_2019',$view);
        //$this->load->view('admin_activities/underprocess',$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }

    function _load_by_event_templateGolf($event_id, $header, $footer, $view){

        $header['page_module'] = $footer['page_module'] = 'mis_section';
        $header['page'] = $footer['page'] = 'golf_tournament_mis';
        $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
                'assets/feedback/css/feedback.admin.responsive.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
                'assets/v2/css/admin/mis.css',
                'assets/plugins/datatable/buttons.dataTables.min.css'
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
            'assets/plugins/datatable/buttons.print.min.js',
            'assets/plugins/bs-wizard/VinceG.v.1.4.2/jquery.bootstrap.wizard.min.js',
            'assets/plugins/cookies.js-master/cookies.min.js',
            'assets/plugins/jQuery-UI/v1.12.1/jquery-ui.js'
        );
        $evnt_ary = array(
            'team_a' => 'Team A',
            'team_b' => 'Team B',
            'individual' => 'Individual'
        );
        $footer['evnt_ary'] = json_encode($evnt_ary);

        $state_cpo_name_html = '';
        $state_cpo_name_array = array(""=>"All");

        foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name)
        {
            $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
            $state_cpo_name_array[$id] = $name;
        }

        $view['scpo_html']  = $state_cpo_name_html;
        $footer['scpo_ary'] = json_encode($state_cpo_name_array);

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view('v2/admin_activities/mis_section/mis_golf_tournament',$view);
        /*$this->load->view('admin_activities/mis_golf_tournament_2019',$view);*/
        $this->load->view('v2/admin_activities/footer',$footer);
    }

    function _load_by_event_templateDuty_Meet($event_id, $header, $footer, $view){

        $section = $this->input->get('section',true);
        $header['page_module'] = $footer['page_module'] = 'mis_section';
        if ($section==='dog-squad') {
            $header['page'] = $footer['page'] = 'duty_meet_dog_squad_competition_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
                'assets/feedback/css/feedback.admin.responsive.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
                'assets/v2/css/admin/mis.css',
                'assets/plugins/datatable/buttons.dataTables.min.css'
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
            $evnt_ary = array(
                'dc_explosive' => 'Explosive',
                'dc_narcotics' => 'Narcotics',
                'dc_tracking'  => 'Tracking'
            );

            $scategories = array();
            $scategories_team = array();
            $state_cpo_name_html = '';
            $state_cpo_name_array = array(''=>'All');

            foreach ($this->_db->state_cpo_allsport_name_data_5($event_id) as $id => $name) {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary']            = $evnt_ary;
            $view['scpo_html']           = $state_cpo_name_html;
            $view['scategories_ary']     = $scategories;
            $footer['evnt_ary']          = json_encode($evnt_ary);
            $footer['scpo_ary']          = json_encode($state_cpo_name_array);
            $footer['scategories_ary']   = json_encode($scategories);
            $footer['scategories_team']  = json_encode($scategories_team);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_section/mis_duty_meet_dog_squad_competition',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else {

            $this->load->helper('cluster_sports');
            $header['page_module'] = $footer['page_module'] = 'mis_section';
            $header['page'] = $footer['page'] = 'duty_meet_competition_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
                'assets/feedback/css/feedback.admin.responsive.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
                'assets/v2/css/admin/mis.css',
                'assets/plugins/datatable/buttons.dataTables.min.css'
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
                'assets/plugins/datatable/buttons.print.min.js',
                'assets/plugins/bs-wizard/VinceG.v.1.4.2/jquery.bootstrap.wizard.min.js',
                'assets/plugins/cookies.js-master/cookies.min.js',
                'assets/plugins/jQuery-UI/v1.12.1/jquery-ui.js'
            );
            $evnt_ary = array(
                'sai_compt' => 'Scientific Aids to Investigation Competition',
                'asc'       => 'Anti Sabotage Check',
                'cac'       => 'Computer Awareness Competition',
                'photo'     => 'Photography',
                'video'     => 'Videography'
            );

            $scategories = array(
                'sai_compt' => array('reserve'=>array(),'normal'=>array()),
                'asc'       => array('reserve'=>array(),'normal'=>array()),
                'cac'       => array('reserve'=>array(),'normal'=>array()),
                'photo'     => array('reserve'=>array(),'normal'=>array()),
                'video'     => array('reserve'=>array(),'normal'=>array())
            );

            $scategories_team = array();

            foreach (duty_meet_event_categories_list('type_1') as $sdatak => $sdatav) {
                if ($sdatav['title']) {
                    if ($sdatav['reserve']) {
                        $scategories[$sdatav['db']]['reserve'][$sdatak] = $sdatav['title'].' - '.$sdatav['t'];
                    } else {
                        $scategories[$sdatav['db']]['normal'][$sdatak] = $sdatav['title'].' - '.$sdatav['t'];
                    }
                } else {
                    if ($sdatav['reserve']) {
                        $scategories[$sdatav['db']]['reserve'][$sdatak] = $sdatav['t'];
                    } else {
                        $scategories[$sdatav['db']]['normal'][$sdatak] = $sdatav['t'];
                    }
                }
            }

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(''=>'All');

            foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name) {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary']            = $evnt_ary;
            $view['scpo_html']           = $state_cpo_name_html;
            $view['scategories_ary']     = $scategories;
            $footer['evnt_ary']          = json_encode($evnt_ary);
            $footer['scpo_ary']          = json_encode($state_cpo_name_array);
            $footer['scategories_ary']   = json_encode($scategories);
            $footer['scategories_team']  = json_encode($scategories_team);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            //$this->load->view('admin_activities/mis_dutymeet_cluster_2019',$view);
            $this->load->view('v2/admin_activities/mis_section/mis_duty_meet_competition',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        }
    }

    function _load_by_event_templateEquestrian($event_id, $header, $footer, $view){

        $section = $this->input->get('section',true);
        $header['page_module'] = $footer['page_module'] = 'mis_section';
        if ($section==='horses-list') {
            $header['page'] = $footer['page'] = 'horse_campionship_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
                'assets/feedback/css/feedback.admin.responsive.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
                'assets/v2/css/admin/mis.css',
                'assets/plugins/datatable/buttons.dataTables.min.css'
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
            /*$evnt_ary = array(
                'dc_explosive' => 'Explosive',
                'dc_narcotics' => 'Narcotics',
                'dc_tracking'  => 'Tracking'
            );*/
            $evnt_ary = array();

            $scategories = array();
            $scategories_team = array();
            $state_cpo_name_html = '';
            $state_cpo_name_array = array(''=>'All');

            foreach ($this->_db->state_cpo_allsport_name_data_5($event_id) as $id => $name) {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary']            = $evnt_ary;
            $view['scpo_html']           = $state_cpo_name_html;
            $view['scategories_ary']     = $scategories;
            $footer['evnt_ary']          = json_encode($evnt_ary);
            $footer['scpo_ary']          = json_encode($state_cpo_name_array);
            $footer['scategories_ary']   = json_encode($scategories);
            $footer['scategories_team']  = json_encode($scategories_team);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            //$this->load->view('admin_activities/mis_dutymeet_cluster_2019_dog_squad',$view);
            $this->load->view('v2/admin_activities/mis_section/mis_equestrian_horse_championship',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else {

            $this->load->helper('cluster_sports');
            $header['page_module'] = $footer['page_module'] = 'mis_section';
            $header['page'] = $footer['page'] = 'equestrian_championship_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
                'assets/feedback/css/feedback.admin.responsive.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
                'assets/v2/css/admin/mis.css',
                'assets/plugins/datatable/buttons.dataTables.min.css'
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
                'assets/plugins/datatable/buttons.print.min.js',
                'assets/plugins/bs-wizard/VinceG.v.1.4.2/jquery.bootstrap.wizard.min.js',
                'assets/plugins/cookies.js-master/cookies.min.js',
                'assets/plugins/jQuery-UI/v1.12.1/jquery-ui.js'
            );
            $evnt_ary = array(
                'one_day_event' => 'One Day Event',
                'dressage'      => 'Dressage',
                'show_jumping'  => 'Show Jumping',
                'tent_pegging'  => 'Tent Pegging',
                'mounted_police_duty_meet' => 'Mounted Police Duty Meet',
                'hacks'    => 'Hacks'
            );

            $scategories = array(
                'one_day_event' => array(),
                'dressage'       => array(),
                'show_jumping'    => array(),
                'tent_pegging'    => array(),
                'mounted_police_duty_meet' => array(),
                'hacks'     => array()
            );

            $scategories_team = array();

            foreach (equestrian_event_categories_list('type_1') as $sdatak => $sdatav) {
               
                $scategories[$sdatav['s']][$sdatak] = $sdatav['t'];    
            }

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(''=>'All');

            foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name) {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary']            = $evnt_ary;
            $view['scpo_html']           = $state_cpo_name_html;
            $view['scategories_ary']     = $scategories;
            $footer['evnt_ary']          = json_encode($evnt_ary);
            $footer['scpo_ary']          = json_encode($state_cpo_name_array);
            $footer['scategories_ary']   = json_encode($scategories);
            $footer['scategories_team']  = json_encode($scategories_team);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            //$this->load->view('admin_activities/mis_dutymeet_cluster_2019',$view);
            $this->load->view('v2/admin_activities/mis_section/equestrian_championship_mis',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        }
    }
    

    
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Method(S) FOR AJAX REQUEST(s) 
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------


    function _mng_info_sys_async(){
        
        $this->load->helper('dynamic_sports');

        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('eo_adminlogin');
        }
        
        $event_id = ce_event_id();
        $event_entryFormTemplate = ce_event_entryFormTemplate();


        if(in_array($event_entryFormTemplate, array("archery_championship"))){

            $json = $this->_mng_info_sys_async_templateArchery($event_id);
            

        }elseif($event_entryFormTemplate == 'badminton_championship') {
            // print_r($event_entryFormTemplate);die;
            $json = $this->_mng_info_sys_async_templateBadminton($event_id);

        }elseif($event_entryFormTemplate == 'shooting_aipdm_cluster') {

            $json = $this->_mng_info_sys_async_templateShooting_Aipdm($event_id);

        }elseif($event_entryFormTemplate == 'band_competition') {

            $json = $this->_mng_info_sys_async_templateBand($event_id);

        }elseif($event_entryFormTemplate == 'golf_tournament') {

            $json = $this->_mng_info_sys_async_templateGolf($event_id);

        }elseif($event_entryFormTemplate == 'duty_meet_competition') {

            $section = $this->input->get('section',true);
            if ($section==='dog-squad') {
                $json = $this->_mng_info_sys_async_templateDuty_Meet_Gog_Squad($event_id);
            } else {
                $json = $this->_mng_info_sys_async_templateDuty_Meet($event_id);
            }

        }elseif($event_entryFormTemplate == 'equestrian_championship') {

            $section = $this->input->get('section',true);
            if ($section==='horses-list') {
                $json = $this->_mng_info_sys_async_templateEquestrian_Horses($event_id);
            } else {
                $json = $this->_mng_info_sys_async_templateEquestrian($event_id);
            }

        }elseif(in_array($event_entryFormTemplate, array("generic"))){

            $json = $this->_mng_info_sys_async_generic_event($event_id);

        }else{
            $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        }

        $this->__exit_json($json);
        
    }

    function _mng_info_sys_async_templateArchery($event_id){


        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = array(
            'recurve_division' => 'Recurve Division',
            'compound_division' => 'Compound Division',
            'indian_round' => 'Indian Round'
        );

        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = ' .$event_id.' ';

        if ($show_event) {
            foreach ($this->input->post('events') as $evk => $evv) {
                if ($x=='') {
                    $x .= $evv;
                } else {
                    $x .= '|'.$evv;
                }
            }
            $x = trim($x,',');
            $x = trim($x,'|');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        }

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;

        $Count    = $this->db->query($_Q_Count);


        if ($Count->num_rows()==1 && $Count->row('players') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            }else{
                $_Q_limit = '';
                $_Q_offset = '';
            }

            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==2) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);
           
            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                /*$srno = $this->input->post('start') + ($i+1);*/

                $events_list2 = array(
                    'recurve_division' => 'Recurve Division',
                    'compound_division' => 'Compound Division',
                    'indian_round' => 'Indian Round',

                    'recurve_division|compound_division' => 'Recurve Division,<br>Compound Division',
                    'compound_division|recurve_division' => 'Recurve Division,<br>Compound Division',

                    'recurve_division|indian_round' => 'Recurve Division,<br>Indian Round',
                    'indian_round|recurve_division' => 'Recurve Division,<br>Indian Round',

                    'compound_division|indian_round' => 'Compound Division,<br>Indian Round',
                    'indian_round|compound_division' => 'Compound Division,<br>Indian Round',

                    'compound_division|indian_round|recurve_division' => 'Recurve Division,<br>Compound Division,<br>Indian Round',
                    'compound_division|recurve_division|indian_round' => 'Recurve Division,<br>Compound Division,<br>Indian Round',
                    'indian_round|compound_division|recurve_division' => 'Recurve Division,<br>Compound Division,<br>Indian Round',
                    'indian_round|recurve_division|compound_division' => 'Recurve Division,<br>Compound Division,<br>Indian Round',
                    'recurve_division|compound_division|indian_round' => 'Recurve Division,<br>Compound Division,<br>Indian Round',
                    'recurve_division|indian_round|compound_division' => 'Recurve Division,<br>Compound Division,<br>Indian Round'
                );

                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = isset($events_list2[$j->player_event]) ? $events_list2[$j->player_event] : '';
                    $player_event_qualify = isset($events_list2[$j->player_event_qualify]) ? $events_list2[$j->player_event_qualify] : '';
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    /*$qualified = '<a href="javascript:void(0);" data-key1="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary">View</a> Qualified';*/
                    /*$qualified = '<a href="javascript:void(0);" data-key1="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary btn2">Qualify</a>';*/

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        if ($player_event_qualify=='') {
                            $qualified = 'Final Submit';
                        } else {
                            $qualified = 'Participated';
                        }
                    }

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr plain_blue updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified='Final Submit';                        
                    } else {
                        $qualified = 'Participated';
                    }

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    // $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn_text_white plain_blue updt_crnt_ctgr_get">Edit Details</a>';

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_email,
                        $player_phone,
                        $player_event,
                        $player_event_qualify,
                        $organization,
                        $gender,
                        $qualified,
                        $options
                    );
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }


    function _mng_info_sys_async_templateBadminton($event_id){
      

        $badminton_cat = array(
    
            'ev__team_evnt_open_all__tm__men_go',
            'ev__open_all__tm__men_go_m_s',
            'ev__open_all__tm__men_go_m_d',
            'ev__open_all__tm__men_go_x_d',
       
            'ev__veteran_45__tm__men_go_m_s',
            'ev__veteran_45__tm__men_go_m_d',
            'ev__veteran_45__tm__men_go_x_d',
       
            'ev__veteran_50__tm__men_go_m_s',
            'ev__veteran_50__tm__men_go_m_d',
            'ev__veteran_50__tm__men_go_x_d',
       
            'ev__veteran_55__tm__men_go_m_s',
            'ev__veteran_55__tm__men_go_m_d',
            'ev__veteran_55__tm__men_go_x_d',
       
            'ev__go_all__tm__men_go_m_s',
            'ev__go_all__tm__men_go_m_d',
            'ev__go_all__tm__men_go_x_d',
       
            'ev__go_veteran_45__tm__men_go_m_s',
            'ev__go_veteran_45__tm__men_go_m_d',
            'ev__go_veteran_45__tm__men_go_x_d',
       
            'ev__go_veteran_50__tm__men_go_m_s',
            'ev__go_veteran_50__tm__men_go_m_d',
            'ev__go_veteran_50__tm__men_go_x_d',
       
            'ev__go_veteran_55__tm__men_go_m_s',
            'ev__go_veteran_55__tm__men_go_m_d',
            'ev__go_veteran_55__tm__men_go_x_d',
       
            'ev__team_evnt_open_all__tm__men_ngo',
       
            'ev__open_all__tm__men_ngo_m_s',
            'ev__open_all__tm__men_ngo_m_d',
            'ev__open_all__tm__men_ngo_x_d',
       
            'ev__veteran_45__tm__men_ngo_m_s',
            'ev__veteran_45__tm__men_ngo_m_d',
            'ev__veteran_45__tm__men_ngo_x_d',
       
            'ev__veteran_50__tm__men_ngo_m_s',
            'ev__veteran_50__tm__men_ngo_m_d',
            'ev__veteran_50__tm__men_ngo_x_d',
            'ev__veteran_55__tm__men_ngo_m_s',
            'ev__veteran_55__tm__men_ngo_m_d',
            'ev__veteran_55__tm__men_ngo_x_d',
       
         
            'ev__open_all__tm__women_go_w_s',
            'ev__open_all__tm__women_go_w_d',
            'ev__open_all__tm__women_go_x_d',
       
       
            'ev__veteran_45__tm__women_go_w_s',
            'ev__veteran_45__tm__women_go_w_d',
            'ev__veteran_45__tm__women_go_x_d',
       
            'ev__veteran_50__tm__women_go_w_s',
            'ev__veteran_50__tm__women_go_w_d',
            'ev__veteran_50__tm__women_go_x_d',
       
            'ev__veteran_55__tm__women_go_w_s',
            'ev__veteran_55__tm__women_go_w_d',
            'ev__veteran_55__tm__women_go_x_d',
       
            'ev__go_all__tm__women_go_w_s',
            'ev__go_all__tm__women_go_w_d',
            'ev__go_all__tm__women_go_x_d',
       
            'ev__go_veteran_45__tm__women_go_w_s',
            'ev__go_veteran_45__tm__women_go_w_d',
            'ev__go_veteran_45__tm__women_go_x_d',
       
            'ev__go_veteran_50__tm__women_go_w_s',
            'ev__go_veteran_50__tm__women_go_w_d',
            'ev__go_veteran_50__tm__women_go_x_d',
       
            'ev__go_veteran_55__tm__women_go_w_s',
            'ev__go_veteran_55__tm__women_go_w_d',
            'ev__go_veteran_55__tm__women_go_x_d',
       
            'ev__open_all__tm__women_ngo_w_s',
            'ev__open_all__tm__women_ngo_w_d',
            'ev__open_all__tm__women_ngo_x_d',
       
            'ev__veteran_45__tm__women_ngo_w_s',
            'ev__veteran_45__tm__women_ngo_w_d',
            'ev__veteran_45__tm__women_ngo_x_d',
       
            'ev__veteran_50__tm__women_ngo_w_s',
            'ev__veteran_50__tm__women_ngo_w_d',
            'ev__veteran_50__tm__women_ngo_x_d',
       
            'ev__veteran_55__tm__women_ngo_w_s',
            'ev__veteran_55__tm__women_ngo_w_d',
            'ev__veteran_55__tm__women_ngo_x_d'
       );

       $table_tennis_cat = array(
        
        'tt_ev__team_evnt_open_all__tm__men_go',
        'tt_ev__open_all__tm__men_go_m_s',
        'tt_ev__open_all__tm__men_go_m_d',
        'tt_ev__open_all__tm__men_go_x_d',

        'tt_ev__veteran_40__tm__men_go_m_s',
        'tt_ev__veteran_40__tm__men_go_m_d',
        'tt_ev__veteran_40__tm__men_go_x_d',

        'tt_ev__veteran_50__tm__men_go_m_s',
        'tt_ev__veteran_50__tm__men_go_m_d',
        'tt_ev__veteran_50__tm__men_go_x_d',

        'tt_ev__go_all__tm__men_go_m_s',
        'tt_ev__go_all__tm__men_go_m_d',
        'tt_ev__go_all__tm__men_go_x_d',
        'tt_ev__go_veteran_40__tm__men_go_m_s',
        'tt_ev__go_veteran_40__tm__men_go_m_d',
        'tt_ev__go_veteran_40__tm__men_go_x_d',
        'tt_ev__go_veteran_50__tm__men_go_m_s',
        'tt_ev__go_veteran_50__tm__men_go_m_d',
        'tt_ev__go_veteran_50__tm__men_go_x_d',

        'tt_ev__team_evnt_open_all__tm__men_ngo',

        'tt_ev__open_all__tm__men_ngo_m_s',
        'tt_ev__open_all__tm__men_ngo_m_d',
        'tt_ev__open_all__tm__men_ngo_x_d',
        'tt_ev__veteran_40__tm__men_ngo_m_s',
        'tt_ev__veteran_40__tm__men_ngo_m_d',
        'tt_ev__veteran_40__tm__men_ngo_x_d',
        'tt_ev__veteran_50__tm__men_ngo_m_s',
        'tt_ev__veteran_50__tm__men_ngo_m_d',
        'tt_ev__veteran_50__tm__men_ngo_x_d',

    
        'tt_ev__open_all__tm__women_go_w_s',
        'tt_ev__open_all__tm__women_go_w_d',
        'tt_ev__open_all__tm__women_go_x_d',


        'tt_ev__veteran_40__tm__women_go_w_s',
        'tt_ev__veteran_40__tm__women_go_w_d',
        'tt_ev__veteran_40__tm__women_go_x_d',

        'tt_ev__veteran_50__tm__women_go_w_s',
        'tt_ev__veteran_50__tm__women_go_w_d',
        'tt_ev__veteran_50__tm__women_go_x_d',

        'tt_ev__go_all__tm__women_go_w_s',
        'tt_ev__go_all__tm__women_go_w_d',
        'tt_ev__go_all__tm__women_go_x_d',

        'tt_ev__go_veteran_40__tm__women_go_w_s',
        'tt_ev__go_veteran_40__tm__women_go_w_d',
        'tt_ev__go_veteran_40__tm__women_go_x_d',

        'tt_ev__go_veteran_50__tm__women_go_w_s',
        'tt_ev__go_veteran_50__tm__women_go_w_d',
        'tt_ev__go_veteran_50__tm__women_go_x_d',

        'tt_ev__open_all__tm__women_ngo_w_s',
        'tt_ev__open_all__tm__women_ngo_w_d',
        'tt_ev__open_all__tm__women_ngo_x_d',

        'tt_ev__veteran_40__tm__women_ngo_w_s',
        'tt_ev__veteran_40__tm__women_ngo_w_d',
        'tt_ev__veteran_40__tm__women_ngo_x_d',

        'tt_ev__veteran_50__tm__women_ngo_w_s',
        'tt_ev__veteran_50__tm__women_ngo_w_d',
        'tt_ev__veteran_50__tm__women_ngo_x_d'
        );


        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

         // csh_event_20('type_0') is equivalant to get_type_1_sport_categories_list_by_EventId($event_id)
            //foreach (get_type_1_sport_categories_list_by_EventId($event_id) as $sdatak => $sdatav) {
            
       

        $events_list = get_type_2_sport_categories_list_by_EventId($event_id);
        $sport_list = array(
            'go' => 'GO',
            'ngo' => 'NGO'
        );
 
        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        //print_r($show_sport);
        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);

        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id. ' ';


        if ($show_event) {
            foreach ($this->input->post('events') as $evk => $evv) {
                if ($x=='') {
                    $x .= $evv;
                } else {
                    $x .= '|'.$evv;
                }
            }
            $x = trim($x,',');
            $x = trim($x,'|');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        } else {
            //echo "into else body";
            $get_db_sport_name_selected = $this->input->post('sport_name',TRUE);
            if ($show_sport) {
                $sport_name = $this->input->post('sport',TRUE);
                
                    //print_r($sport_name);
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.extra_field_data REGEXP "[[:<:]]('.$sport_name.')[[:>:]]" ';
                
            }

            if(!empty($get_db_sport_name_selected) && $get_db_sport_name_selected=="badminton"){

                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' player_event REGEXP "[[:<:]]('.(implode('|', $badminton_cat)).')[[:>:]]" ';
            }else if(!empty($get_db_sport_name_selected) && $get_db_sport_name_selected=="table_tennis"){

                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' player_event REGEXP "[[:<:]]('.(implode('|', $table_tennis_cat)).')[[:>:]]" ';
            }
        }


        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;
        $Count    = $this->db->query($_Q_Count);

        if ($Count->num_rows()==1 && $Count->row('players') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            }else{
                $_Q_limit = '';
                $_Q_offset = '';
            }
            //ORDER BY l.player_user_id
            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==2) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);
           
            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                $events_list2=array();
                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_dob=date('d-m-Y', strtotime( $j->player_dob ));
                    if($j->player_rank=='Other'){
                        $player_rank = $j->player_rank_text;
                    }else{
                        $player_rank = $j->player_rank;
                    }
                    
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_badminton_event($event_id,$j->player_event,$j->player_gender,$j->extra_field_data);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_badminton_event($event_id,$j->player_event_qualify,$j->player_gender,$j->extra_field_data);
                    //$player_event_qualify=$j->status=='qualify'?$player_event:'';

                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        if ($player_event_qualify=='') {
                            $qualified = 'Final Submit';
                        } else {
                            $qualified = 'Participated';
                        }
                    }
                    
                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr  updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified='Final Submit';                        
                    } else {
                        $qualified = 'Participated';
                    }

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    // $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn_text_white plain_blue updt_crnt_ctgr_get">Edit Details</a>';

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_email,
                        $player_phone,
                        $player_dob,
                        $player_rank,
                        $player_event,
                        $player_event_qualify,
                        $organization,
                        $gender,
                        $qualified,
                        $options
                    );
                    //break;
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    /*** dynamic functions start form here **/
    function _mng_info_sys_async_generic_event($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));
        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = get_type_2_sport_categories_list_by_EventId($event_id);

        $search_sport_name = $this->input->post('sport',TRUE);
        if($search_sport_name=="wrestling" || $search_sport_name=="fencing" ){
            $sport_list = get_sport_db_name_array_by_EventId($event_id);
        } else {
            $sport_list = array_keys(get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id));
        }
         
        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

        $qlfd = ($this->input->post('qlfd',TRUE) == 1) ? true : false;

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

        if ($show_event) {
            foreach ($this->input->post('events') as $evk => $evv) {

                /** in case of team sport we are storing event id with categories not m/w **/
                $sport_name = $this->input->post('sport',TRUE);
                if($sport_name=="track" || $sport_name=="field"){ $sname = "athletics";}else {$sname = $sport_name;} 
                if(get_sport_pattern_type_by_sport_db_name($sname)==1) {
                    
                    $evv= 'cluster_'.$sport_name.'_'.$event_id;
                }
                /** in case of team sport we are storing event id with categories **/

                if ($x=='') {
                    $x .= $evv;
                } else {
                    $x .= '|'.$evv;
                }
            }
            $x = trim($x,',');
            $x = trim($x,'|');
            if (strlen($x)>0) {

                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        } else {

            if($show_sport) {   
                $sport_name = $this->input->post('sport',TRUE);
                if($sport_name=="gymnasium"){$sport_name = "gymnastics";}
                $regexp_ar = array();
                if(is_array($sport_name)){
                    foreach (get_type_1_sport_categories_list_by_EventId($event_id) as $event_c => $event_ar) {
                            if ($event_ar['s'] == $sport_name) {
                                $regexp_ar[] = $event_c;
                            }
                    }
                    if (count($regexp_ar) > 0) {
                        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" ';
                    }
                    
                } else {

                        if($sport_name=="pistol_shooting" || $sport_name=="tennis" || $sport_name=="pencak_silat" || $sport_name=="taolu" || $sport_name=="fencing" || $sport_name=="pistol_shooting" || $sport_name=="karate" || $sport_name=="sepak_takraw" || $sport_name=="table_tennis" || $sport_name=="cycling"){

                           $get_gender = $this->input->post('gender');
                           if($get_gender=='m'){$gender_text='Men';} elseif($get_gender=='f'){$gender_text='Women';}else{$gender_text='a';}
                           
                           $single_sport_details = get_single_sport_type_details($event_id,$sport_name);
                           $this->config->load("sports/".$sport_name);
                           $entry_form_template = get_entry_form_template_by_event_id($event_id);
                           if($entry_form_template=="shooting_aipdm_cluster"){
                                $get_sport_category = $this->config->item("pistol_shooting_aipdm");
                               } else {
                                $get_sport_category = $this->config->item($sport_name);
                            }

                            if($gender_text=='a'){

                                if(count($get_sport_category[$single_sport_details->sport_type]['type_2'])>0)
                                {   $cat_arr = array();
                                    $category_list = $get_sport_category[$single_sport_details->sport_type]['type_2'];

                                    foreach($category_list as $cat_key){
                                        $cat_arr[] = $cat_key;
                                    }
                                }

                            } else {

                               if(count($get_sport_category[$single_sport_details->sport_type]['type_0']['data'][$gender_text])>0)
                                {   $cat_arr = array();
                                    $category_list = $get_sport_category[$single_sport_details->sport_type]['type_0']['data'][$gender_text];

                                    foreach($category_list as $cat_key => $cat_value){

                                        if(is_array($cat_value)){ 

                                            foreach ($cat_value['description'] as $wl_key => $wl_txt)
                                            {
                                                $cat_arr[] = $wl_key;
                                            }
                                        }else{

                                            $cat_arr[] = $cat_key;
                                        }
                                        
                                    }
                                }

                              }

                              $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.(implode('|', $cat_arr)).')[[:>:]]" ';

                        } else {

                            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
                        }
                        
                    }
                
            }
        }

        if ($qlfd) {

            $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
            if ($show_event) {
                if (strlen($x)>0) {
                    $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.$x.')[[:>:]]" AND l.status = "draft")) ';
                }
            } else {
                if ($show_sport && count($regexp_ar) > 0) {
                    $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" AND l.status = "draft")) ';
                }
            }
            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ) . $player_event_qualify;
        }

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;
        $Count    = $this->db->query($_Q_Count);
        if ($Count->num_rows()==1 && $Count->row('players') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            } else {
                $_Q_limit = '';
                $_Q_offset = '';
            }

            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==2) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);
            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                $events_list2 = array();
                
                foreach ($All->result() as $i => $j) {
                    /*if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }*/

                    if ($j->status=='qualify' && $qlfd!=1) {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else if($qlfd==1){
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_generic_event($event_id,$j->player_event);
                    
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_generic_event($event_id,$j->player_event_qualify);
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified='Final Submit';                        
                    } else {
                        $qualified = 'Participated';
                    }

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_email,
                        $player_phone,
                        $player_event,
                        $player_event_qualify,
                        $organization,
                        $gender,
                        $qualified,
                        $options
                    );
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_templateShooting_Aipdm($event_id){

        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = get_type_2_sport_categories_list_by_EventId($event_id);
        $sport_list = array_keys(get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id));
        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);

        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

                $qlfd        = ($this->input->post('qlfd',TRUE) == 1) ? true : false;             

                $x = $y = $z = $_Q_Where = '';
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

                if ($show_event) {
                    foreach ($this->input->post('events') as $evk => $evv) {
                        if ($x=='') {
                            $x .= $evv;
                        } else {
                            $x .= '|'.$evv;
                        }
                    }
                    $x = trim($x,',');
                    $x = trim($x,'|');
                    if (strlen($x)>0) {
                        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
                    }
                } else { 
                    if ($show_sport) {
                        $sport_name = $this->input->post('sport',TRUE);
                        $regexp_ar = array();
                        foreach (get_type_1_sport_categories_list_by_EventId($event_id) as $event_c => $event_ar) {
                            if ($event_ar['s'] == $sport_name) {
                                $regexp_ar[] = $event_c;
                            }
                        }
                        if (count($regexp_ar) > 0) {
                            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" ';
                        }


                        //$_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
                    }
                } 

                if ($qlfd) {

                    $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
                    if ($show_event) {
                        if (strlen($x)>0) {
                            $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.$x.')[[:>:]]" AND l.status = "draft")) ';
                        }
                    } else {
                        if ($show_sport && count($regexp_ar) > 0) {
                            $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" AND l.status = "draft")) ';
                        }
                    }
                    $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ) . $player_event_qualify;

                }


                if ($show_scpo) {
                    foreach ($this->input->post('scpo') as $spk => $spv) {
                        $y .= $spv.',';
                    }
                    $y = trim($y,',');
                    if (strlen($y)>0) {
                        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
                    }
                }

                if ($show_gender) {
                    $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
                    foreach ($gndr as $gk => $gv) {
                        if     ($gv == 'm') $z .= '1';
                        elseif ($gv == 'f') $z .= '2';
                        elseif ($gv == 'a') $z .= '1,2';
                    }
                    $z = trim($z,',');
                    if (strlen($z)>0) {
                        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
                    }
                }

                $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
                $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
                $_Q_Count .= $_Q_Where;
                
                $Count    = $this->db->query($_Q_Count);

                if ($Count->num_rows()==1 && $Count->row('players') > 0) {
                    if ($this->input->post('length',TRUE)){
                        $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                        $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
                    } else {
                        $_Q_limit = '';
                        $_Q_offset = '';
                    }

                    if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                        $colmn = $_POST['order'][0]['column'];
                        $ordr = $_POST['order'][0]['dir'];
                        if ($colmn==1) {
                            $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                        } else if ($colmn==2) {
                            $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                        } else if ($colmn==6) {
                            $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                        } else {
                            $_Q_orderby = ' ORDER BY l.player_name ';
                        }
                    } else {
                        $_Q_orderby = ' ORDER BY l.player_name ';
                    }

                    $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
                    $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
                    $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
                    $All     = $this->db->query($_Q_All);
                  //  echo $_Q_All;
                    if ($All->num_rows() > 0) {
                        $loop = array();

                        if (strlen($y)>0) {
                            $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                        } else {
                            $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                        }

                        $events_list2 = array();
                        //echo"<pre>";
                        //print_r($All->result());die;

                    
                   
                        foreach ($All->result() as $i => $j) {
                            // if ($j->status=='qualify') {
                            //     $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                            // } else {
                            //     $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                            // }
                            if ($j->status=='qualify' && $qlfd!=1) {
                                $checkbox = '<i class="fa fa-check-square-o" aria-hidden="true"></i>';
                            } else if($qlfd==1){
                                $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                            }else {
                                $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                            }

                           
                            $player_name = $j->player_name;
                            $player_email = $j->player_email;
                            $player_phone = $j->player_phone;
                            $player_event = $this->activities_mis_lib->selected_tounament_text_in_generic_event($event_id,$j->player_event);
                            $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_generic_event($event_id,$j->player_event_qualify);
                            $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                            $gender = $j->player_gender=='1'?'Male':'Female';
                            
                            // if ($j->status=='qualify') {
                            //     $qualified = 'Qualified';
                            // } else if ($player_event_qualify=='') {
                            //     $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
                            // } else {
                            //     $qualified = 'Participated';
                            // }

                            if ($j->status=='qualify') {
                                $qualified = 'Qualified';
                            } else if ($player_event_qualify=='') {
                                $qualified='Final Submit';                        
                            } else {
                                $qualified = 'Participated';
                            }
                            $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                            $loop[] = array(
                                $checkbox,
                                $player_name,
                                $player_email,
                                $player_phone,
                                $player_event,
                                $player_event_qualify,
                                $organization,
                                $gender,
                                $qualified,
                                $options
                            );
                        }

                        $json["recordsTotal"]=$All->num_rows();
                        $json["recordsFiltered"]=$Count->row('players');
                        $json["data"]=$loop;
                    }
                }

                return $json;
    }

    function _mng_info_sys_async_templateBand($event_id){

        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = array(
            'brass_band'=>'Brass Band',
            'pipe_band'=>'Pipe Band',
            'bugler'=>'Bugler'
        );

        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
        $qlfd        = ($this->input->post('qlfd',TRUE) == 1) ? true : false;
        
        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';


        if ($qlfd) {
            
            $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
            if ($show_event) {
                if (strlen($x)>0) {
                    $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.$x.')[[:>:]]" AND l.status = "draft")) ';
                }
            } 


            // else {
            //     if ($show_sport && count($regexp_ar) > 0) {
            //         $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" AND l.status = "draft")) ';
            //     }
            // }
            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ) . $player_event_qualify;

        }
        if ($show_event) {
            foreach ($this->input->post('events') as $evk => $evv) {
                if ($x=='') {
                    $x .= $evv;
                } else {
                    $x .= '|'.$evv;
                }
            }
            $x = trim($x,',');
            $x = trim($x,'|');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        }

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;
        $Count    = $this->db->query($_Q_Count);

        if ($Count->num_rows()==1 && $Count->row('players') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            }else{
                $_Q_limit = '';
                $_Q_offset = '';
            }

            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==2) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);

            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                $events_list2 = array(
                    'brass_band' => 'Brass Band',
                    'pipe_band' => 'Pipe Band',
                    'bugler' => 'Bugler',

                    'brass_band|pipe_band' => 'Brass Band,<br>Pipe Band',
                    'pipe_band|brass_band' => 'Brass Band,<br>Pipe Band',

                    'brass_band|bugler' => 'Brass Band,<br>Bugler',
                    'bugler|brass_band' => 'Brass Band,<br>Bugler',

                    'pipe_band|bugler' => 'Pipe Band,<br>Bugler',
                    'bugler|pipe_band' => 'Pipe Band,<br>Bugler',

                    'pipe_band|bugler|brass_band' => 'Brass Band,<br>Pipe Band,<br>Bugler',
                    'pipe_band|brass_band|bugler' => 'Brass Band,<br>Pipe Band,<br>Bugler',
                    'bugler|pipe_band|brass_band' => 'Brass Band,<br>Pipe Band,<br>Bugler',
                    'bugler|brass_band|pipe_band' => 'Brass Band,<br>Pipe Band,<br>Bugler',
                    'brass_band|pipe_band|bugler' => 'Brass Band,<br>Pipe Band,<br>Bugler',
                    'brass_band|bugler|pipe_band' => 'Brass Band,<br>Pipe Band,<br>Bugler'
                );

                foreach ($All->result() as $i => $j) {

                    if ($j->status=='qualify' && $qlfd!=1) {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else if($qlfd==1){
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    // if ($j->status=='qualify') {
                    //     $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    // } else {
                    //     $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    // }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = isset($events_list2[$j->player_event]) ? $events_list2[$j->player_event] : '';
                    $player_event_qualify = isset($events_list2[$j->player_event_qualify]) ? $events_list2[$j->player_event_qualify] : '';
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    /*$qualified = '<a href="javascript:void(0);" data-key1="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary">View</a> Qualified';*/
                    /*$qualified = '<a href="javascript:void(0);" data-key1="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary btn2">Qualify</a>';*/

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {

                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';
                    } else {
                        $qualified = 'Participated';
                    }

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_email,
                        $player_phone,
                        $player_event,
                        $player_event_qualify,
                        $organization,
                        $gender,
                        $qualified
                    );
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_templateGolf($event_id){

        $this->load->helper(array('dev_utility'));
        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = array(
            'team_a' => 'Team A',
            'team_b' => 'Team B',
            'individual' => 'Individual'
        );

        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));
        $show_qualified_status=$this->input->post('qualify_status');
        $qlfd        = ($this->input->post('qlfd',TRUE) == 1) ? true : false;
       
        $x = $y = $z =$svk= $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';
        // for qualified or draft for leaderboard by ravi


        if ($qlfd) {
            $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
            // if ($show_event) {
            //     if (strlen($x)>0) {
            //         $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.$x.')[[:>:]]" AND l.status = "draft")) ';
            //     }
            // } else {
            //     if ($show_sport && count($regexp_ar) > 0) {
            //         $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" AND l.status = "draft")) ';
            //     }
            // }
            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ) . $player_event_qualify;
        }

         if ($show_qualified_status) {
             $sv =$show_qualified_status;
           
            
                 if     ($sv == 'qualify') $svk .= "'qualify'";
                 elseif ($sv == 'draft') $svk .= "'draft'";
                 elseif ($sv == 'all') $svk .= "'qualify,draft'";
             
             $svk = trim($svk,',');
             if (strlen($svk)>0) {
              
                 $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.status IN ('.$svk.') ';
             }
         }


        if ($show_event) {
            foreach ($this->input->post('events') as $evk => $evv) {
                if ($x=='') {
                    $x .= $evv;
                } else {
                    $x .= '|'.$evv;
                }
            }
            $x = trim($x,',');
            $x = trim($x,'|');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        }

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }
        //echo $_Q_Where;
        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;
        $Count    = $this->db->query($_Q_Count);

        if ($Count->num_rows()==1 && $Count->row('players') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            }else{
                $_Q_limit = '';
                $_Q_offset = '';
            }

            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==2) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset; 
            $All     = $this->db->query($_Q_All);
            //echo $_Q_All;
            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                /*$srno = $this->input->post('start') + ($i+1);*/

                $events_list2 = array(
                    'team_a' => 'Team A',
                    'team_b' => 'Team B',
                    'individual' => 'Individual',

                    'team_a|team_b' => 'Team A,<br>Team B',
                    'team_b|team_a' => 'Team A,<br>Team B',

                    'team_a|individual' => 'Team A,<br>Individual',
                    'individual|team_a' => 'Team A,<br>Individual',

                    'team_b|individual' => 'Team B,<br>Individual',
                    'individual|team_b' => 'Team B,<br>Individual',

                    'team_b|individual|team_a' => 'Team A,<br>Team B,<br>Individual',
                    'team_b|team_a|individual' => 'Team A,<br>Team B,<br>Individual',
                    'individual|team_b|team_a' => 'Team A,<br>Team B,<br>Individual',
                    'individual|team_a|team_b' => 'Team A,<br>Team B,<br>Individual',
                    'team_a|team_b|individual' => 'Team A,<br>Team B,<br>Individual',
                    'team_a|individual|team_b' => 'Team A,<br>Team B,<br>Individual'
                );

                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify' && $show_qualified_status=='a' && $qlfd!=1) {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else if($show_qualified_status=='qualify' || $qlfd==1){
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = isset($events_list2[$j->player_event]) ? $events_list2[$j->player_event] : '';
                    /*$player_event_qualify = $j->player_event_qualify==1 ? $player_event : '';*/
                    $player_event_qualify = $j->player_event_qualify !="" ? $player_event : '';
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    /*$qualified = '<a href="javascript:void(0);" data-key1="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary">View</a> Qualified';*/
                    /*$qualified = '<a href="javascript:void(0);" data-key1="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary btn2">Qualify</a>';*/

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {

                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';
                    } else {
                        $qualified = 'Participated';
                    }

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_email,
                        $player_phone,
                        $player_event,
                        $player_event_qualify,
                        $organization,
                        $gender,
                        $qualified
                    );
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_templateDuty_Meet_Gog_Squad($event_id){
        
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"error","msg"=>"Data not found");
        $events_list = array('dc_reserve','dc_explosive','dc_narcotics','dc_tracking');

        $show_event  = du_array_in_array($this->input->post('sport',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

        if ($show_event) {
            $x = trim(implode('|', $this->input->post('sport')),'|');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.dog_events REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        }

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.dog_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(squad_id) AS dogs FROM aipscb_19_dutymeet_dog_squad l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;
        $Count    = $this->db->query($_Q_Count);

        if ($Count->num_rows()==1 && $Count->row('dogs') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            } else {
                $_Q_limit = '';
                $_Q_offset = '';
            }

            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.dog_name '.$ordr;
                } else if ($colmn==3) {
                    $_Q_orderby = ' ORDER BY l.dog_dob '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.dog_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.dog_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_dutymeet_dog_squad l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);

            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<span class="custom_checkbox"><input type="checkbox" data-key="'.$j->squad_id.'" class="QlfyPlyr" /><label>&nbsp;</label></span>';
                    }

                    $_name = $j->dog_name;

                    $_dog_hndlr = '';

                    if (isset($j->dog_hndlr_name)) {
                        $_dog_hndlr .= $j->dog_hndlr_name;

                        if (isset($j->dog_hndlr_rank)) {
                            $_dog_hndlr .= '('.$j->dog_hndlr_rank.')';
                        }
                    } else {
                        if (isset($j->dog_hndlr_rank)) {
                            $_dog_hndlr .= $j->dog_hndlr_rank;
                        }
                    }

                    $_dog_hndlr2 = '';

                    if (isset($j->dog_hndlr_name2)) {
                        if ($_dog_hndlr == '') {
                            $_dog_hndlr2 .= $j->dog_hndlr_name2;
                        } else {
                            $_dog_hndlr2 .= '<br>'.$j->dog_hndlr_name2;
                        }

                        if (isset($j->dog_hndlr_rank2)) {
                            $_dog_hndlr2 .= '('.$j->dog_hndlr_rank2.')';
                        }
                    } else {
                        if (isset($j->dog_hndlr_rank2)) {
                            $_dog_hndlr2 .= '<br>'.$j->dog_hndlr_rank2;
                        }
                    }

                    $_dob = date('M d, Y',strtotime($j->dog_dob));
                    $_event = $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$j->dog_events,'case1');
                    $_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$j->dog_events_qualify,'case1');
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->dog_gender=='1'?'Male':'Female';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        if ($_event_qualify=='') {
                            $qualified = 'Final Submit';
                        } else {
                            $qualified = 'Participated';
                        }
                    }

                    $options = '<a href="javascript:void(0);" data-key="'.$j->squad_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    $loop[] = array(
                        $checkbox,
                        $_name,
                        $_dog_hndlr.$_dog_hndlr2,
                        $_dob,
                        $_event,
                        $_event_qualify,
                        $organization,
                        $gender,
                        $qualified,
                        $options
                    );
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('dogs');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_templateDuty_Meet($event_id){

        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"error","msg"=>"Data not found");
        $events_list = duty_meet_event_categories_list('type_3');
        $sport_list  = array('sai_compt','asc','cac','photo','video');

        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));
        $qlfd        = ($this->input->post('qlfd',TRUE) == 1) ? true : false;

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

        if ($show_event) {
            $x = trim(implode('|', $this->input->post('events')),'|');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        } else {
            if ($show_sport) {
                $sport_name = $this->input->post('sport',TRUE);

                $regexp_ar = array();

                foreach (duty_meet_event_categories_list('type_1') as $event_c => $event_ar) {
                    if ($event_ar['db'] == $sport_name) {
                        $regexp_ar[] = $event_c;
                    }
                }

                if (count($regexp_ar) > 0) {
                    $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" ';
                }
            }
        }

        if ($qlfd) {
            $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
            if ($show_event) {
                if (strlen($x)>0) {
                    $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.$x.')[[:>:]]" AND l.status = "draft")) ';
                }
            } else {
                if ($show_sport && count($regexp_ar) > 0) {
                    $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" AND l.status = "draft")) ';
                }
            }
            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ) . $player_event_qualify;
        }

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;
        $Count    = $this->db->query($_Q_Count);

        if ($Count->num_rows()==1 && $Count->row('players') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            } else {
                $_Q_limit = '';
                $_Q_offset = '';
            }

            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==2) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);

            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                $events_list2 = array();
                $chest_no_events = array('sai_compt'=>'Scientific Aids to Investigation Competition','asc'=>'Anti Sabotage Check','cac'=>'Computer Awareness Competition','photo'=>'Photography','video'=>'Videography');
                $sport = $this->input->post('sport',TRUE);

                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                        if ($qlfd) {
                            $checkbox = '<span class="custom_checkbox"><input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" /><label>&nbsp;</label></span>';
                        }
                    } else {
                        $checkbox = '<span class="custom_checkbox"><input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" /><label>&nbsp;</label></span>';
                    }

                    $player_name = $j->player_name;
                    $player_rank = $j->player_rank=='Other'?$j->player_rank_text:$j->player_rank;

                    $extra_json = is_null($j->extra) ? array() : json_decode($j->extra,true);
                    $player_chestno = '';

                    if ($show_sport) {
                        if (array_key_exists($sport, $extra_json)) {
                            $player_chestno = $extra_json[$sport];
                        }
                    } else {
                        foreach ($extra_json as $jkey => $jval) {
                            if ($player_chestno != '') {
                                $player_chestno .= '<br>';
                            }
                            $player_chestno .= $chest_no_events[$jkey];
                            $player_chestno .= ' ('.$jval.')';
                        }
                    }

                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$j->player_event,'case2');
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$j->player_event_qualify,'case2');
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        if ($player_event_qualify=='') {
                            $qualified = 'Final Submit';
                        } else {
                            $qualified = 'Participated';
                        }
                    }

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_rank,
                        $player_chestno,
                        $player_email,
                        $player_phone,
                        $gender,
                        $organization,
                        $player_event,
                        $player_event_qualify,
                        $qualified,
                        $options
                    );
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_templateEquestrian($event_id){

        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"error","msg"=>"Data not found");
        $events_list = equestrian_event_categories_list('type_2');
        $sport_list  = array('one_day_event','dressage','show_jumping','tent_pegging','mounted_police_duty_meet','hacks');

        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));
        $qlfd        = ($this->input->post('qlfd',TRUE) == 1) ? true : false;

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

        if ($show_event) {
            $x = trim(implode('|', $this->input->post('events')),'|');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        } else {
            if ($show_sport) {
                $sport_name = $this->input->post('sport',TRUE);

                $regexp_ar = array();

                foreach (equestrian_event_categories_list('type_1') as $event_c => $event_ar) {
                    if ($event_ar['s'] == $sport_name) {
                        $regexp_ar[] = $event_c;
                    }
                }

                if (count($regexp_ar) > 0) {
                    $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" ';
                }
            }
        }

        if ($qlfd) {
            $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
            if ($show_event) {
                if (strlen($x)>0) {
                    $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.$x.')[[:>:]]" AND l.status = "draft")) ';
                }
            } else {
                if ($show_sport && count($regexp_ar) > 0) {
                    $player_event_qualify = ' (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" AND l.status = "draft")) ';
                }
            }
            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ) . $player_event_qualify;
        }

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;
        $Count    = $this->db->query($_Q_Count);

        if ($Count->num_rows()==1 && $Count->row('players') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            } else {
                $_Q_limit = '';
                $_Q_offset = '';
            }

            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==2) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);

            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                $events_list2 = array();
                /*$chest_no_events = array('sai_compt'=>'Scientific Aids to Investigation Competition','asc'=>'Anti Sabotage Check','cac'=>'Computer Awareness Competition','photo'=>'Photography','video'=>'Videography');*/
                $sport = $this->input->post('sport',TRUE);

                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                        if ($qlfd) {
                            $checkbox = '<span class="custom_checkbox"><input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" /><label>&nbsp;</label></span>';
                        }
                    } else {
                        $checkbox = '<span class="custom_checkbox"><input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" /><label>&nbsp;</label></span>';
                    }

                    $player_name = $j->player_name;
                    $player_rank = $j->player_rank=='Other'?$j->player_rank_text:$j->player_rank;

                    $extra_json = is_null($j->extra) ? array() : json_decode($j->extra,true);
                    $player_chestno = '';

                    if ($show_sport) {
                        if (array_key_exists($sport, $extra_json)) {
                            $player_chestno = $extra_json[$sport];
                        }
                    } else {
                        foreach ($extra_json as $jkey => $jval) {
                            if ($player_chestno != '') {
                                $player_chestno .= '<br>';
                            }
                            /*$player_chestno .= $chest_no_events[$jkey];
                            $player_chestno .= ' ('.$jval.')';*/
                        }
                    }

                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_equestrian_event($event_id,$j->player_event);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_equestrian_event($event_id,$j->player_event_qualify);
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        if ($player_event_qualify=='') {
                            $qualified = 'Final Submit';
                        } else {
                            $qualified = 'Participated';
                        }
                    }

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_rank,
                        /*$player_chestno,*/
                        $player_email,
                        $player_phone,
                        $gender,
                        $organization,
                        $player_event,
                        $player_event_qualify,
                        $qualified,
                        $options
                    );
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_templateEquestrian_Horses($event_id){
        
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"error","msg"=>"Data not found");
        $events_list = array(); /*array('dc_reserve','dc_explosive','dc_narcotics','dc_tracking');*/

        /*$show_event  = du_array_in_array($this->input->post('sport',TRUE), $events_list);*/
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

        /*if ($show_event) {
            $x = trim(implode('|', $this->input->post('sport')),'|');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.horse_events REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
            }
        }*/

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        if ($show_gender) {
            $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
            foreach ($gndr as $gk => $gv) {
                if     ($gv == 'm') $z .= '1';
                elseif ($gv == 'f') $z .= '2';
                elseif ($gv == 'a') $z .= '1,2';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.horse_gender IN ('.$z.') ';
            }
        }

        $_Q_Count = ' SELECT COUNT(squad_id) AS horses FROM aipscb_19_horse_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $_Q_Count .= $_Q_Where;
        $Count    = $this->db->query($_Q_Count);

        if ($Count->num_rows()==1 && $Count->row('horses') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            } else {
                $_Q_limit = '';
                $_Q_offset = '';
            }

            if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
                $colmn = $_POST['order'][0]['column'];
                $ordr = $_POST['order'][0]['dir'];
                if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.horse_name '.$ordr;
                } else if ($colmn==3) {
                    $_Q_orderby = ' ORDER BY l.horse_dob '.$ordr;
                } else if ($colmn==6) {
                    $_Q_orderby = ' ORDER BY l.user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.horse_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.horse_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_horse_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);

            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<span class="custom_checkbox"><input type="checkbox" data-key="'.$j->squad_id.'" class="QlfyPlyr" /><label>&nbsp;</label></span>';
                    }

                    $_name = $j->horse_name;

                    $_horse_hndlr = '';

                    if (isset($j->horse_hndlr_name)) {
                        $_horse_hndlr .= $j->horse_hndlr_name;

                        if (isset($j->horse_hndlr_rank)) {
                            $_horse_hndlr .= '('.$j->horse_hndlr_rank.')';
                        }
                    } else {
                        if (isset($j->horse_hndlr_rank)) {
                            $_horse_hndlr .= $j->horse_hndlr_rank;
                        }
                    }

                    $_horse_hndlr2 = '';

                    if (isset($j->horse_hndlr_name2)) {
                        if ($_horse_hndlr == '') {
                            $_horse_hndlr2 .= $j->horse_hndlr_name2;
                        } else {
                            $_horse_hndlr2 .= '<br>'.$j->horse_hndlr_name2;
                        }

                        if (isset($j->horse_hndlr_rank2)) {
                            $_horse_hndlr2 .= '('.$j->horse_hndlr_rank2.')';
                        }
                    } else {
                        if (isset($j->horse_hndlr_rank2)) {
                            $_horse_hndlr2 .= '<br>'.$j->horse_hndlr_rank2;
                        }
                    }

                    $_dob = ($j->horse_dob)?date('M d, Y',strtotime($j->horse_dob)):'';
                    /*$_event = $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$j->horse_events,'case1');
                    $_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$j->horse_events_qualify,'case1');*/
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->horse_gender=='1'?'Male':'Female';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                       
                        $qualified = 'Final Submit';
                    }

                    /*if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        if ($_event_qualify=='') {
                            $qualified = 'Final Submit';
                        } else {
                            $qualified = 'Participated';
                        }
                    }*/

                    $options = '<a href="javascript:void(0);" data-key="'.$j->squad_id.'" data-key2="'.$j->user_id.'" class="plr updt_crnt_ctgr_get mis-table-action-edit-button-font-color"><i class="far fa-edit mis-table-action-edit-button" ></i></a>';

                    $loop[] = array(
                        $checkbox,
                        $_name,
                        $_horse_hndlr.$_horse_hndlr2,
                        $_dob,
                        /*$_event,
                        $_event_qualify,*/
                        $organization,
                        $gender,
                        $qualified,
                        $options
                    );
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('horses');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    

// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// HELPER(S)
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function __exit_json($status='error',$msg=NULL,$data=array()){
        if (is_array($status)){
            exit(json_encode($status));
        } else if (is_string($status)){
            if (!($msg)) {
                $msg = $this->lang->line('aa_ivrq');
            }
            exit(json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data)));
        } else {
            exit(json_encode(array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array())));
        }
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
   
/*** Get categories listing by gender for update players on mis qualify page **/
    function _mng_info_sys_async_get_categories_by_gender(){

            $gender = $_POST['param1'];
            $sports_list = $_POST['param2'];
            $sports_list =  json_decode($sports_list);

            if(empty($gender) || empty($sports_list)){

                outp_json('error','Invalid Request!');
            }
            if($gender ==1){
                $check_gender = "Men"; 
            } else {
                $check_gender = "Women"; 
            }
             
            $fencing_option_content = "";
            $karate_option_content = "";
            $pencak_silat_option_content = "";

            foreach($sports_list as $sport_details){

                $this->config->load("sports/".$sport_details->sport_db_name);
                $get_sport_category = $this->config->item($sport_details->sport_db_name);

                if(count($get_sport_category[$sport_details->sport_type]['type_0']['data'][$check_gender])>0)
                {   
                    $sport_pattern_type = $get_sport_category[$sport_details->sport_type]['type_0']['sport_patten'];  
                    if($sport_details->sport_db_name=="fencing"){ 
                        $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$check_gender];
                        if(!empty($category_list)){

                            foreach($category_list as $cat_key => $cat_value){ 

                                $fencing_option_content .= '<optgroup label="'.$cat_value['title'].'">';
                                foreach ($cat_value['description'] as $wl_key => $wl_txt)
                                {
                                    $fencing_option_content .= '<option value="'.$wl_key.'">'.$wl_txt.'</option>'; 
                                }
                                    $fencing_option_content .= '</optgroup>';
                            }

                        }
                               
                    } else if($sport_details->sport_db_name=="karate"){ 

                        $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$check_gender];
                        $i=1; $get_class = "addremove_option_".$i;
                        if(!empty($category_list)){

                            foreach($category_list as $cat_key => $cat_value){ 

                                $karate_option_content .= '<optgroup label="'.$cat_value['title'].' Individual" class="karate_individual_category_'.$i.'" >';
                                foreach ($cat_value['description'] as $wl_key => $wl_txt)
                                {   
                                    if($wl_key=="kumite_team_m" || $wl_key=="kumite_team_w" || $wl_key=="kata_team_m" || $wl_key=="kata_team_w"){

                                        $get_class = "";
                                        $karate_option_content .= '<optgroup label="'.$cat_value['title'].' Team">';

                                    }else if($i==1) { $get_class = "addremove_option_".$i; }else { $get_class = ""; }

                                    $karate_option_content .= '<option class="'.$get_class.'" value="'.$wl_key.'">'.$wl_txt.'</option>';

                                    if($wl_key=="kumite_team_m" || $wl_key=="kumite_team_w" || $wl_key=="kata_team_m" || $wl_key=="kata_team_w"){

                                        $karate_option_content .= '</optgroup>';
                                    }
                                }
                            
                                $karate_option_content .= '</optgroup>';
                                $i++;
                           }

                        }

                    } else if($sport_details->sport_db_name=="pencak_silat"){

                        $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$check_gender];
                        $i=1; $get_class = "addremove_option_pencak_silat_".$i;
                        $pencak_silat_option_content .= '<optgroup label="Tanding" class="pencak_silat_category_'.$i.'" >';
                        if(!empty($category_list)){

                            foreach($category_list as $cat_key => $cat_value){ 
                                    
                                if($cat_key=="tunggal_m" || $cat_key=="ganda_m" || $cat_key=="regu_m" || $cat_key=="tunggal_w" || $cat_key=="ganda_w" || $cat_key=="regu_w" || $cat_key=="solo_creative_w" || $cat_key=="solo_creative_m"){

                                    $get_class = ""; $i++;
                                    $pencak_silat_option_content .= '</optgroup><optgroup label="'.$cat_value.'">';

                                }else if($i==1) { $get_class = "addremove_option_pencak_silat_".$i; } else { $get_class = ""; }

                                $pencak_silat_option_content .= '<option class="'.$get_class.'" value="'.$cat_key.'">'.$cat_value.'</option>';
                                
                            }
                        }
                    }
                } 

        }
 
        $data = array("fencing_option_content"=>$fencing_option_content,"karate_option_content"=>$karate_option_content,"pencak_silat_option_content"=>$pencak_silat_option_content);

        $array_data = json_encode($data);

        $json = array('status'=>'success','msg'=>"",'data'=>$data);

        return outp_json($json);

    }

}

/* End of file acitivities.php */
/* Location: ./application/controllers/admin/acitivities.php */
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Registration_details_section extends CI_Controller{
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    // private $tbl_fcm         = 'ssb_cls_18_fcm_user';
    // private $tbl_prs_rls     = 'app_press_release';
    // private $tbl_tm_main     = 'tournament_main';
    // private $tbl_tm_gr_prel  = 'tournament_group_player_rel';
    // private $tbl_notf        = 'app_notification';
    // private $tbl_pnotf_track = 'app_push_notf_track';
    // private $tbl_certif      = 'user_certificate_section';
    // private $tbl_award       = 'user_award_section';
    // private $tbl_showcased   = 'ssb_intern_medal_winers';
    // private $tbl_guest_login = 'web_guest_login_register';

    private $table1 = 'aipscb_player';
    private $table2 = 'aipscb_state_cpo_list';
    private $table3 = 'aipscb_registered_players';
    private $table4 = 'aipscb_registered_state_cpo';
    private $table5 = 'aipscb_notification';
    private $table6 = 'aipscb_press_release';

    private $array_chunk     = 500;
    private $date_Ymd_his    = 'Y-m-d H:i:s';
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function __construct(){
        parent::__construct();
        $this->load->library('tank_auth');

        if (strpos($this->input->server('REQUEST_URI'), 'registration_details')){
            $this->input->is_ajax_request() ? outp_json() : show_404();
        }

        if ($this->tank_auth->is_logged_in_admin() && !($this->tank_auth->get_user_id_admin()>0)) {
            redirect('adminlogout');
        }

        $this->lang->load('admin_acitivities');
        $this->load->model('admin_acitivities_model','_db');
        $this->load->helper('dynamic_sports');

         $this->load->model('registration_details_section/registration_details_section_model','_db_regis_section');

    }

// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// DISPLAY Registration Details HOME 
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------  

    function regi_dtls_section(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();
        $entry_form_template = get_entry_form_template_by_event_id($event_id);

        $event_entryFormTemplate = ce_event_entryFormTemplate();

        $header = $footer = $view = array();
        $header['page'] = $footer['page'] = 'aa_rgs_dtl';
        $header['title'] = $this->lang->line('aa_title_rg_dtl');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }

        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/admin-panel.css',
            'assets/v2/css/admin/registration.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js'
        );

        $view['event_slug'] = ce_event_slug();
        $view['event_id'] = $event_id;

        $this->load->model('admin_acitivities_model');
        $view['session_years'] = $this->admin_acitivities_model->get_session_year();
        
        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);

        // print_r($event_entryFormTemplate);die;
        if($event_entryFormTemplate == 'archery_championship') {
            

            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_for_ArcheryTemplate($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/registration_details_archery_championship';

        }elseif($event_entryFormTemplate == 'badminton_championship') {

            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_for_BadmintonTemplate($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/registration_details_badminton_championship';
        }elseif($event_entryFormTemplate == 'shooting_aipdm_cluster') {

            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_for_Shooting_AipdmTemplate($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/registration_details_shooting_aipdm_championship';
        }elseif($event_entryFormTemplate == 'band_competition') {

            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_for_BandTemplate($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/registration_details_band_competition';
        }elseif($event_entryFormTemplate == 'golf_tournament') {

            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_for_GolfTemplate($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/registration_details_golf_tournament';
            
        }elseif($event_entryFormTemplate == 'duty_meet_competition') {

            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_for_Duty_MeetTemplate($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/registration_details_duty_meet_competition';
            
        }elseif($event_entryFormTemplate == 'equestrian_championship') {

            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_for_Equestrian_Template($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/registration_details_equestrian_championship';
            
        }elseif ($event_entryFormTemplate=="generic") {
             
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_generic_event_clstr($event_id);

            $view['event_sports_list'] = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);
            
            $view_file = 'v2/admin_activities/registration_details_section/registration_details_generic_event';
        } else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','Registration details are not available for the requested event');
                redirect('registration-detail');
            }
            $view_file = 'v2/admin_activities/registration_details';
        }
        
        $this->load->view($view_file,$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }


// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Registration Details REPORT PAGE  
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------  

    function regi_dtls_report_section(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();
        $event_entryFormTemplate = ce_event_entryFormTemplate();

        $header = $footer = $view = array();
        $header['page'] = $footer['page'] = 'aa_rgs_dtl';
        $header['title'] = $this->lang->line('aa_title_rg_dtl');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }

        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/admin-panel.css',
            'assets/v2/css/admin/registration.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js'
        );

        $view['event_slug'] = ce_event_slug();
        $view['event_id'] = $event_id;

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);


        if($event_entryFormTemplate == 'archery_championship' || $event_entryFormTemplate == 'badminton_championship' || $event_entryFormTemplate == 'shooting_aipdm_cluster' || $event_entryFormTemplate == 'band_competition'|| $event_entryFormTemplate == 'golf_tournament' || $event_entryFormTemplate == 'equestrian_championship') {

            $this->load->helper('cluster_sports');
            /*$view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_dynamic_ArcheryTemplate($event_id);
            $view_file = 'admin_activities/registration_details_section/reports/registration_details_dynamic_report_archery_championship.php';*/

            $view['state_cpo'] = $this->_db_regis_section->aipscb_state_cpo_allsport_data_dynamic_report_for_staticEvent($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/reports/registration_details_static_event.php';

        } else if($event_entryFormTemplate == 'duty_meet_competition') {

            $this->load->helper('cluster_sports');

            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_dynamic_report_for_DutyMeet($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/reports/registration_details_static_event.php';

        } else if ($event_entryFormTemplate=="generic") {
             
            $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_dynamic_report($event_id);
            $view_file = 'v2/admin_activities/registration_details_section/reports/registration_details_dynamic_report_generic';

        } else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','Registration details are not available for the requested event');
                redirect('registration-detail');
            }
            $view_file = 'v2/admin_activities/registration_details';
        }

        $this->load->view($view_file,$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }


// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Registration Details CPO DETAILS (EVENT Specific DATA) 
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------  

    function regi_dtls_cpo_section(){
        
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();
        $event_entryFormTemplate = ce_event_entryFormTemplate();

        $header = $footer = $view = array();
        $header['page'] = $footer['page'] = 'aa_reg_dtl_indv';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css',
            'assets/v2/css/admin/registration.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js'
        );

        $view['event_id'] = $event_id;


        if($event_entryFormTemplate == 'archery_championship') {

            $this->load->helper('cluster_sports');
            
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'compound_division' => 'Compound Division',
                'recurve_division' => 'Recurve Division',
                'indian_round' => 'Indian Round'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );
            
            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            //if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_archery_clstr2019($event_id,$gov_org,$sport,$gender))) {
            
            if (is_null($state_cpo = $this->_db_regis_section->state_cpo_sport_gender_data_for_archeryTemplate($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail-section');
            }



            $view['state_cpo'] = $state_cpo;

            $header['title'] = 'Registration Details';
            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }
            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
            $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';
            $view['event_name'] = array(
                'recurve_division' => 'Recurve Division',
                'compound_division' => 'Compound Division',
                'indian_round' => 'Indian Round',

                'recurve_division|compound_division' => 'Recurve Division, Compound Division',
                'compound_division|recurve_division' => 'Recurve Division, Compound Division',

                'recurve_division|indian_round' => 'Recurve Division, Indian Round',
                'indian_round|recurve_division' => 'Recurve Division, Indian Round',

                'compound_division|indian_round' => 'Compound Division, Indian Round',
                'indian_round|compound_division' => 'Compound Division, Indian Round',

                'compound_division|indian_round|recurve_division' => 'Recurve Division, Compound Division, Indian Round',
                'compound_division|recurve_division|indian_round' => 'Recurve Division, Compound Division, Indian Round',
                'indian_round|compound_division|recurve_division' => 'Recurve Division, Compound Division, Indian Round',
                'indian_round|recurve_division|compound_division' => 'Recurve Division, Compound Division, Indian Round',
                'recurve_division|compound_division|indian_round' => 'Recurve Division, Compound Division, Indian Round',
                'recurve_division|indian_round|compound_division' => 'Recurve Division, Compound Division, Indian Round'
            );

            $view_file = 'v2/admin_activities/registration_details_section/reports/reg_dtls_gov_sport_gender_archery_championship';
          //  $view_file = 'admin_activities/reg_dtls_gov_sport_gender_8th_archery2019';


          //  $view['state_cpo'] = $this->_db_regis_section->state_cpo_allsport_data_dynamic_ArcheryTemplate($event_id);
          //  $view_file = 'admin_activities/registration_details_section/reports/registration_details_dynamic_report_archery_championship.php';

        }elseif($event_entryFormTemplate == 'badminton_championship') {

            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'go' => 'GO',
                'ngo' => 'NGO'
            );

            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );
            
            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail-section');
            }

            $this->load->library('cluster_event/entry_form/badminton_championship_lib',null,'entry_form_lib');
            

            if (is_null($state_cpo = $this->_db_regis_section->state_cpo_sport_gender_data_for_BadmintonTemplate($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail-section');
            }

            $view['state_cpo'] = $state_cpo;
           

            $header['title'] = 'Registration Details';
            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }
            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
            $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';
       
            $view['event_name'] = array(
             'ngo' => 'NGO',
             'go|ngo' => 'Go, NGO',
             'ngo|go' => 'GO, ngo'
            );

            //$view_file = 'admin_activities/reg_dtls_gov_sport_gender_badminton2019';
            //$view_file = 'admin_activities/reg_dtls_gov_sport_gender_badminton2019';

            $view['event_id'] = $event_id;

            $view_file = 'v2/admin_activities/registration_details_section/reports/reg_dtls_gov_sport_gender_badminton_championship';

        }else if($event_entryFormTemplate == 'generic'){

                $gov_org = (int) $this->input->get('user',true);
                $sport   = (string) $this->input->get('sport',true);
                $gender  = (int) $this->input->get('gender',true);
                $sport_name = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);
                $gender_name = array( 1 => 'Male', 2 => 'Female');
                if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) { 
                    redirect('registration-detail');
                }
                if (is_null($state_cpo = $this->_db_regis_section->state_cpo_sport_gender_data_for_GenericTemplate($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail-section');
                }

                $this->load->library('admin/activities_mis_lib');

                $view['state_cpo'] = $state_cpo;

                $header['title'] = 'Registration Details';
                if (isset($state_cpo['gov_org']->state_cpo_name)) {
                    $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
                }
                if ($event_id) {
                    $header['title'] .= ' | ' . ce_event_text();
                }

                $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
                $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';
                $view['event_name'] = array();
                $view['sports_details'] = get_type_1_sport_categories_list_by_EventId($event_id);
                $view['get_event_details_info'] = get_event_details_info_by_event_id($event_id);
                
                foreach ($state_cpo['players'] as $player) {
                    $view['event_name'][$player->player_id] =
                    $this->activities_mis_lib->selected_tounament_text_in_generic_event($event_id,$player->player_event);
                }
                
                $view_file = 'v2/admin_activities/registration_details_section/reports/reg_dtls_gov_sport_gender_generic_event';
            }elseif($event_entryFormTemplate == 'shooting_aipdm_cluster') {

                $gov_org = (int) $this->input->get('user',true);
                $sport   = (string) $this->input->get('sport',true);
                $gender  = (int) $this->input->get('gender',true);

                $sport_name = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);
                $gender_name = array(
                    1 => 'Male',
                    2 => 'Female'
                );

                if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                    redirect('registration-detail-section');
                }

                if (is_null($state_cpo = $this->_db_regis_section->state_cpo_sport_gender_data_for_Shooting_AipdmTemplate($event_id,$gov_org,$sport,$gender))) {
                    redirect('registration-detail-section');
                }

                $this->load->helper('cluster_sports');
                $this->load->library('admin/activities_mis_lib');

                $view['state_cpo'] = $state_cpo;

                $header['title'] = 'Registration Details';

                if (isset($state_cpo['gov_org']->state_cpo_name)) {
                    $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
                }

                if ($event_id) {
                    $header['title'] .= ' | ' . ce_event_text();
                }

                $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
                $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';
                $view['event_name'] = array();

                $view['sports_details'] = get_type_1_sport_categories_list_by_EventId($event_id);

                foreach ($state_cpo['players'] as $player) {
                    $view['event_name'][$player->player_id] = 
                    $this->activities_mis_lib->selected_tounament_text_in_generic_event($event_id,$player->player_event);
                }

                $view_file = 'v2/admin_activities/registration_details_section/reports/reg_dtls_gov_sport_gender_shooting_aipdm_championship';
        }elseif($event_entryFormTemplate == 'band_competition') {

            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'brass_band'=>'Brass Band',
                'pipe_band'=>'Pipe Band',
                'bugler'=>'Bugler'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail-section');
            }

            if (is_null($state_cpo = $this->_db_regis_section->state_cpo_sport_gender_data_for_BandTemplate($event_id,$gov_org,$sport,$gender))) {
                    redirect('registration-detail-section');
            }

            $view['state_cpo'] = $state_cpo;

            $header['title'] = 'Registration Details';
            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }
            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
            $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';
            $view['event_name'] = array(
                'brass_band' => 'Brass Band',
                'pipe_band' => 'Pipe Band',
                'bugler' => 'Bugler',

                'brass_band|pipe_band' => 'Brass Band, Pipe Band',
                'pipe_band|brass_band' => 'Brass Band, Pipe Band',

                'brass_band|bugler' => 'Brass Band, Bugler',
                'bugler|brass_band' => 'Brass Band, Bugler',

                'pipe_band|bugler' => 'Pipe Band, Bugler',
                'bugler|pipe_band' => 'Pipe Band, Bugler',

                'pipe_band|bugler|brass_band' => 'Brass Band, Pipe Band, Bugler',
                'pipe_band|brass_band|bugler' => 'Brass Band, Pipe Band, Bugler',
                'bugler|pipe_band|brass_band' => 'Brass Band, Pipe Band, Bugler',
                'bugler|brass_band|pipe_band' => 'Brass Band, Pipe Band, Bugler',
                'brass_band|pipe_band|bugler' => 'Brass Band, Pipe Band, Bugler',
                'brass_band|bugler|pipe_band' => 'Brass Band, Pipe Band, Bugler'
            );

            //$view_file = 'admin_activities/reg_dtls_gov_sport_gender_20th_band2019';
            $view_file = 'v2/admin_activities/registration_details_section/reports/reg_dtls_gov_sport_gender_band_competition';

        }elseif($event_entryFormTemplate == 'golf_tournament'){

            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'team_a' => 'Team A',
                'team_b' => 'Team B',
                'individual' => 'Individual'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
              
                redirect('registration-detail-section');
            }

            if (is_null($state_cpo = $this->_db_regis_section->state_cpo_sport_gender_data_for_GolfTemplate($event_id,$gov_org,$sport,$gender))) {
                //echo "test";
                //echo "event_id=".$event_id."gov_org=".$gov_org."sport=".$sport."gender=".$gender  ;
                    //die;
               // echo "abcddd";
               // print_r($state_cpo);    die;
                redirect('registration-detail-section');
            }

            $view['state_cpo'] = $state_cpo;

            $header['title'] = 'Registration Details';
            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }
            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
            $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';
            $view['event_name'] = array(
                'team_a' => 'Team A',
                'team_b' => 'Team B',
                'individual' => 'Individual',

            );

            $view_file = 'v2/admin_activities/registration_details_section/reports/reg_dtls_gov_sport_gender_golf_tournament';

        }elseif($event_entryFormTemplate == 'duty_meet_competition'){

            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'sai_compt' => 'Scientific Aids to Investigation Competition',
                'asc' => 'Anti Sabotage Check',
                'cac' => 'Computer Awareness Competition',
                'photo' => 'Photography',
                'video' => 'Videography',
                'dc' => 'Dog Competition'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                $this->session->set_flashdata('err_message','Registration details is not available for the requested criteria');
                redirect('registration-detail-section?event='.ce_event_slug());
            }

            if (is_null($state_cpo = $this->_db_regis_section->state_cpo_sport_gender_data_for_Duty_MeetTemplate($event_id,$gov_org,$sport,$gender))) {
                $this->session->set_flashdata('err_message','Registration details is not available for the requested criteria');
                redirect('registration-detail-section?event='.ce_event_slug());
            }

            $this->load->helper('cluster_sports');
            $this->load->library('admin/activities_mis_lib');

            $view['state_cpo'] = $state_cpo;

            $header['title'] = 'Registration Details';

            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }

            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
            $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';
            $view['event_name'] = array();

            if ($sport=='dc') {
                foreach ($state_cpo['players'] as $player) {
                    $view['event_name'][$player->player_id] = 
                    $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$player->player_event,'case1');
                }
            } else {
                foreach ($state_cpo['players'] as $player) {
                    $view['event_name'][$player->player_id] = 
                    $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$player->player_event);
                }
            }

            //$view_file = 'admin_activities/reg_dtls_gov_sport_gender_dutymeet2019';
            $view_file = 'v2/admin_activities/registration_details_section/reports/reg_dtls_gov_sport_gender_duty_meet_competition';
        }elseif($event_entryFormTemplate == 'equestrian_championship'){

            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'one_day_event' => 'One Day Event',
                'dressage' => 'Dressage',
                'show_jumping' => 'Show Jumping',
                'tent_pegging' => 'Tent Pegging',
                'mounted_police_duty_meet' => 'Mounted Police Duty Meet',
                'hacks' => 'Hacks',
                'horses' => 'Horses'
            );
            
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                $this->session->set_flashdata('err_message','Registration details is not available for the requested criteria');
                redirect('registration-detail-section?event='.ce_event_slug());
            }

            if (is_null($state_cpo = $this->_db_regis_section->state_cpo_sport_gender_data_for_EquestrianTemplate($event_id,$gov_org,$sport,$gender))) {
                $this->session->set_flashdata('err_message','Registration details is not available for the requested criteria');
                redirect('registration-detail-section?event='.ce_event_slug());
            }

            $this->load->helper('cluster_sports');
            $this->load->library('admin/activities_mis_lib');

            $view['state_cpo'] = $state_cpo;

            $header['title'] = 'Registration Details';

            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }

            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
            $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';
            $view['event_name'] = array();

            /*if ($sport=='horses') {
                foreach ($state_cpo['players'] as $player) {
                    $view['event_name'][$player->player_id] = 
                    $this->activities_mis_lib->selected_tounament_text_in_duty_meet_event($event_id,$player->player_event,'case1');
                }
            } else {*/
                foreach ($state_cpo['players'] as $player) {
                    $view['event_name'][$player->player_id] = 
                    $this->activities_mis_lib->selected_tounament_text_in_equestrian_event($event_id,$player->player_event);
                }
            /*}*/

            //$view_file = 'admin_activities/reg_dtls_gov_sport_gender_dutymeet2019';
            $view_file = 'v2/admin_activities/registration_details_section/reports/reg_dtls_gov_sport_gender_equestrian_championship';
        }
        else{
                redirect('registration-detail-section');
        }

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view($view_file,$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }

// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Registration Details Player DETAILS (EVENT Specific DATA) 
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------      
    function regi_dtls_players_section(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();
        $event_entryFormTemplate = ce_event_entryFormTemplate();

        $gov_org = (int) $this->input->get('user_id',true);

        $scpo = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$gov_org);

        if ( ! array_key_exists($gov_org, $scpo)) {
            $this->session->set_flashdata('err_message','Details are not available for the requested event');
            redirect('registration-detail-section?event='.ce_event_slug());
        }

        $header = $footer = $view = array();
        $header['title'] = 'Player List' . ' - ' . $scpo[$gov_org];

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
        }

        $header['page'] = $footer['page'] = 'aa_reg_dtl_plyr_list';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/datatable/datatables.min.css',
            'assets/plugins/datatable/buttons.dataTables.min.css',
            'assets/css/admin-panel.css',
            'assets/v2/css/admin/registration.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/datatable/datatables.min.js',
            'assets/plugins/datatable/dataTables.buttons.min.js',
            'assets/plugins/datatable/buttons.flash.min.js',
            'assets/plugins/datatable/jszip.min.js',
            'assets/plugins/datatable/pdfmake.min.js',
            'assets/plugins/datatable/vfs_fonts.js',
            'assets/plugins/datatable/buttons.html5.min.js',
            'assets/plugins/datatable/buttons.print.min.js',
        );
        $footer['state_cpo'] = $view['state_cpo'] = $scpo[$gov_org];
        $view['event_id'] = $event_id;
        $view['user_id'] = $gov_org;




        if($event_entryFormTemplate == 'archery_championship' || $event_entryFormTemplate == 'badminton_championship' || $event_entryFormTemplate == 'shooting_aipdm_cluster' || $event_entryFormTemplate == 'band_competition'|| $event_entryFormTemplate == 'golf_tournament' || $event_entryFormTemplate == 'duty_meet_competition' || $event_entryFormTemplate == 'equestrian_championship') {

            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            // $view_file = 'admin_activities/reg_dtls/player_list/event_24';
            //  $view_file = 'admin_activities/reg_dtls/player_list_archery_championship';

            if($event_entryFormTemplate == 'archery_championship'){
                $view_file = 'v2/admin_activities/registration_details_section/reports/player_list_archery_championship';
            }else{
                $view_file = 'v2/admin_activities/registration_details_section/reports/player_list_details_static_event';
            }
            


        } else if($event_entryFormTemplate == 'generic'){
            
                $view['players'] = $this->_db->registered_players($event_id,$gov_org);
                $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
                $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
                $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
                $view_file = 'v2/admin_activities/registration_details_section/reports/player_list_generic_event';

        }else{
            $this->session->set_flashdata('err_message','Details is not available for the requested event');
            redirect('registration-detail-section');
        }

        
        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);
        $this->load->view($view_file,$view);
        $this->load->view('v2/admin_activities/footer',$footer);


        /*$entry_form_template = get_entry_form_template_by_event_id($event_id);
        if ($entry_form_template=="generic") { 

            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event';
        }*/
       

        
    }

    // New MIS Report
    
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
}

/* End of file registration_details.php */
/* Location: ./application/controllers/admin/registration_details.php */
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Registration_details extends CI_Controller{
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
        $this->load->helper('tournament_allocation');
        $this->load->model('admin_acitivities_model','_db');
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function regi_dtls(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();
        $this->load->model('admin_acitivities_model');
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

        $this->load->view('v2/admin_activities/header',$header);
        $this->load->view('v2/admin_activities/topnavbar_admin',$header);

        $view['session_years'] = $this->admin_acitivities_model->get_session_year();

        if ($event_id==1) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data();
            $view_file = 'v2/admin_activities/registration_details_judo_cluster_2017';
        } else if ($event_id==2) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_archery_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_archery_cluster_2018';
        } else if ($event_id==3) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_football_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_football_cluster_2018';
        } else if ($event_id==4) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_band_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_band_cluster_2018';
        } else if ($event_id==5) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_wrestle_clstr2018($event_id);
            $view_file = 'v2/admin_activities/registration_details_wrestle_cluster_2018';
        } else if ($event_id==6) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_shooting_clstr2018($event_id);
            $view_file = 'v2/admin_activities/registration_details_shooting_cluster_2018';
        } else if ($event_id==7) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_aqua_cc_wp_clstr2018($event_id);
            $view_file = 'v2/admin_activities/registration_details_aqua_cc_wp_cluster_2018';
        } else if ($event_id==8) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_volleyball_clstr2018($event_id);
            $view_file = 'v2/admin_activities/registration_details_volleyball_cluster_2018';
        } else if ($event_id==19) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dutymeet_clstr2018($event_id);
            $view_file = 'v2/admin_activities/registration_details_62_duty_meet18';
        } else if ($event_id==21) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_golf_2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_golf_tournament_2019';
        }  else if ($event_id==24) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_8th_archery_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_8th_archery_tournament_2019';
        }   else if ($event_id==25) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_judo_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_judo_cluster_2019';
        }   else if ($event_id==26) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_wrestle_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_wrestle_cluster_2019';
        }   else if ($event_id==28) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_68th_football_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_68th_football_cluster_2019';
        }   else if ($event_id==29) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_hockey_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_hockey_cluster_2019';
        }   else if ($event_id==32) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_20th_band_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_band_cluster_2019';
        }   else if ($event_id==36) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_commando_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_commando_cluster_2019';
        }   else if ($event_id==34) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_aqua_cc_wp_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_aqua_cc_wp_cluster_2019';
        }   else if ($event_id==27) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_watersports_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_watersports_cluster_2019';
        }   else if ($event_id==35) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_lawn_tennis_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_lawn_tennis_tournament_2019';
        }   else if ($event_id==20) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_12th_badminton_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_badminton_2019';
        }   else if ($event_id==37) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_shooting_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_shooting_cluster_2019';
        }   else if ($event_id==30) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_volleyball_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_volleyball_cluster_2019';
        }   else if ($event_id==22) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_shooting_aipdm_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_shooting_aipdb_cluster_2019';
        }   else if ($event_id==23) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_athletics_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_athletics_cluster_2019';
        }   else if ($event_id==33) {
            $this->load->helper('cluster_sports');
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dutymeet_clstr2019($event_id);
            $view_file = 'v2/admin_activities/registration_details_63_duty_meet19';
        }   else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','Registration details are not available for the requested event');
                redirect('registration-detail');
            }
            $view_file = 'v2/admin_activities/registration_details';
        }

        $this->load->view($view_file,$view);
        $this->load->view('v2/admin_activities/footer',$footer);
    }
    function regi_dtls_cpo(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();

        $header = $footer = $view = array();
        $header['page'] = $footer['page'] = 'aa_reg_dtl_indv';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/admin-panel.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js'
        );


        if ($event_id==1) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (int) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                14 => 'Gymnastics',
                27 => 'Taekwondo',
                38 => 'Judo',
                41 => 'Wushu'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data($gov_org,$sport,$gender))) {
                redirect('registration-detail');
            }

            $this->load->helpers('judo_cluster_sports');
            
            $header['title'] = 'Registration Details';
            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }
            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['state_cpo']  = $state_cpo;
            $view['event_name'] = jcs_sports_list_indexed();

            $view['Sports'] = isset($sport_name[$sport]) ? $sport_name[$sport] : '';
            $view['Gender'] = isset($gender_name[$gender]) ? $gender_name[$gender] : '';

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender';
        } else if ($event_id==2) {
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

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_archery_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_archery2019';
        } else if ($event_id==3) {
            $gov_org = (int) $this->input->get('user',true);

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_football_clstr2018($gov_org,$event_id))) {
                redirect('registration-detail');
            }

            $view['state_cpo'] = $state_cpo;
            $header['title'] = 'Registration Details';

            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }

            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = 'Football';
            $view['Gender'] = 'Male';

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_football2018';
        } else if ($event_id==4) {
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
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_band_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_band2019';
        } else if ($event_id==5) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'wrestling'       => 'Wrestling',
                'weight_lifting'  => 'Weight Lifting',
                'boxing'          => 'Boxing',
                'kabaddi'         => 'Kabaddi',
                'body_building'   => 'Body Building'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_wrestle_clstr2018($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
            }

            $this->load->helper('cluster_sports');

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
            $view['sports_details'] = csh_event_5('type_1');

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_wrestle2018';
        } else if ($event_id==6) {
            $gov_org = (int) $this->input->get('user',true);
            $gender  = (int) $this->input->get('gender',true);
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if (!array_key_exists($gender,$gender_name)) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_shooting_clstr2018($gov_org,$event_id,$gender))) {
                redirect('registration-detail');
            }

            $this->load->helper('cluster_sports');

            $view['state_cpo'] = $state_cpo;
            $header['title'] = 'Registration Details';

            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }

            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = 'Shooting';
            $view['Gender'] = $gender == 1 ? 'Male' : 'Female';
            $view['sports_details'] = csh_event_6('type_0',$gender);

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_shooting2018';
        } else if ($event_id==7) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'swimming' => 'Swimming',
                'diving' => 'Diving',
                'cross_country' => 'Cross Country',
                'water_polo' => 'Water Polo'
            );
            $gender_name = array(
                1 => 'Male'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_aqua_cc_wp_clstr2018($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            foreach ($state_cpo['players'] as $player) {
                $view['event_name'][$player->player_id] = 
                $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
            }

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_aqua_cc_wp2018';
        } else if ($event_id==8) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'volleyball' => 'Volleyball',
                'basketball' => 'Basketball',
                'handball' => 'Handball',
                'yoga' => 'Yoga'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_volleyball_clstr2018($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            foreach ($state_cpo['players'] as $player) {
                $view['event_name'][$player->player_id] = 
                $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
            }

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_volleyball2018';
        } else if ($event_id==19) {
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
                redirect('registration-detail?event='.ce_event_slug());
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_dutymeet_clstr2018($event_id,$gov_org,$sport,$gender))) {
                $this->session->set_flashdata('err_message','Registration details is not available for the requested criteria');
                redirect('registration-detail?event='.ce_event_slug());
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
                    $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event,'case1');
                }
            } else {
                foreach ($state_cpo['players'] as $player) {
                    $view['event_name'][$player->player_id] = 
                    $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
                }
            }

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_dutymeet2018';
        } else if ($event_id==21) { // Golf 2019 Event 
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
              
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_golf_tournament_2019($event_id,$gov_org,$sport,$gender))) {
                //echo "test";
                //echo "event_id=".$event_id."gov_org=".$gov_org."sport=".$sport."gender=".$gender  ;
                    //die;
               // echo "abcddd";
               // print_r($state_cpo);    die;
                redirect('registration-detail');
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

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_golf_2019';
        } else if ($event_id==24) {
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

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_archery_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_8th_archery2019';
        } else if ($event_id==25) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'judo'       => 'Judo',
                'wushu'  => 'Wushu',
                'taekwondo'          => 'Taekwondo',
                'gymnastics'   => 'Gymnastics'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_judo_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
            }

            $this->load->helper('cluster_sports');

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
            $view['sports_details'] = csh_event_25('type_1');
            
            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_judo2019';
        } else if ($event_id==26) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'wrestling'       => 'Wrestling',
                'weight_lifting'  => 'Weight Lifting',
                'boxing'          => 'Boxing',
                'kabaddi'         => 'Kabaddi',
                'body_building'   => 'Body Building'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_wrestle_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
            }

            $this->load->helper('cluster_sports');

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
            $view['sports_details'] = csh_event_5('type_1');

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_wrestle2019';
        } else if ($event_id==28) {
            $gov_org = (int) $this->input->get('user',true);

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_68th_football_clstr2019($gov_org,$event_id))) {
                redirect('registration-detail');
            }

            $view['state_cpo'] = $state_cpo;
            $header['title'] = 'Registration Details';

            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }

            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = 'Football';
            $view['Gender'] = 'Male';

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_68th_football2019';
        } else if ($event_id==29) {
            $gov_org = (int) $this->input->get('user',true);

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_hockey_clstr2019($gov_org,$event_id))) {
                redirect('registration-detail');
            }

            $view['state_cpo'] = $state_cpo;
            $header['title'] = 'Registration Details';

            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }

            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = 'Hockey';
            $view['Gender'] = 'Male';

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_hockey2019';
        } else if ($event_id==32) {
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
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_band_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_20th_band2019';
        } else if ($event_id==36) {


           $gov_org = (int) $this->input->get('user',true);

                      if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_commando_clstr2019($gov_org,$event_id))) {
                          redirect('registration-detail');
                      }

                      $view['state_cpo'] = $state_cpo;
                      $header['title'] = 'Registration Details';

                      if (isset($state_cpo['gov_org']->state_cpo_name)) {
                          $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
                      }

                      if ($event_id) {
                          $header['title'] .= ' | ' . ce_event_text();
                      }

                      $view['Sports'] = 'Football';
                      $view['Gender'] = 'Male';

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_10th_commando2019';
        } else if ($event_id==34) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'swimming' => 'Swimming',
                'diving' => 'Diving',
                'cross_country' => 'Cross Country',
                'water_polo' => 'Water Polo'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );
            
           
            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_aqua_cc_wp_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
            }

            $this->load->helper('cluster_sports');
            $this->load->library('admin/activities_mis_lib');
            $view['sports_details'] = csh_event_34('type_3');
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

            foreach ($state_cpo['players'] as $player) {
                $view['event_name'][$player->player_id] = 
                $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
            }

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_aqua_cc_wp2019';
        } else if ($event_id==27) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);

            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'kayaking' => 'Kayaking',
                'canoeing' => 'Canoeing',
                'rowing' => 'Rowing'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_watersports_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            $view['sports_details'] = csh_event_27('type_3');

            foreach ($state_cpo['players'] as $player) {
                $view['event_name'][$player->player_id] = 
                $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
            }

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_watersports2019';
        } else if ($event_id==35) {
            $this->load->helper('cluster_sports');
            $this->load->library('admin/activities_mis_lib');
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'team_championship' => 'Team Championship',
                'open_singles' => 'Open Singles',
                'open_doubles' => 'Open Doubles',
                'veteran_singles_50_plus' => 'Veteran Singles 50+',
                'veteran_doubles_50_plus' => 'Veteran Doubles 50+'

            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );
            
            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_lawn_tennis_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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
            $view['event_name'] = array();

            $view['sports_details'] = csh_event_35('type_3');

            foreach ($state_cpo['players'] as $player) {
                $view['event_name'][$player->player_id] = 
                $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
            }
         

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_lawntennis2019';
        } else if ($event_id==20) {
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
                redirect('registration-detail');
            }
            $this->load->library('cluster_event/entry_form/event_id_20_lib',null,'entry_form_lib');
            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_badminton_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_badminton2019';
        } else if ($event_id==37) {
            $gov_org = (int) $this->input->get('user',true);
            $gender  = (int) $this->input->get('gender',true);
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if (!array_key_exists($gender,$gender_name)) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_shooting_clstr2019($gov_org,$event_id,$gender))) {
                redirect('registration-detail');
            }

            $this->load->helper('cluster_sports');

            $view['state_cpo'] = $state_cpo;
            $header['title'] = 'Registration Details';

            if (isset($state_cpo['gov_org']->state_cpo_name)) {
                $header['title'] .= ' - ' . $state_cpo['gov_org']->state_cpo_name;
            }

            if ($event_id) {
                $header['title'] .= ' | ' . ce_event_text();
            }

            $view['Sports'] = 'Shooting';
            $view['Gender'] = $gender == 1 ? 'Male' : 'Female';
            $view['sports_details'] = csh_event_6('type_0',$gender);

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_shooting2019';
        } else if ($event_id==30) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);
            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'volleyball' => 'Volleyball',
                'basketball' => 'Basketball',
                'handball' => 'Handball',
                'yoga' => 'Yoga'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_volleyball_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            foreach ($state_cpo['players'] as $player) {
                $view['event_name'][$player->player_id] = 
                $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
            }

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_volleyball2019';
        } else if ($event_id==22) {
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);

            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'rifle' => 'Rifle',
                'revolver' => 'Revolver/Pistol',
                'carbine' => 'Carbine/Stengun'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_shooting_aipdm_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            $view['sports_details'] = csh_event_22('type_1');

            foreach ($state_cpo['players'] as $player) {
                $view['event_name'][$player->player_id] = 
                $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
            }

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_shootingaipdm2019';
        } else if ($event_id==23) {

           
          
            $gov_org = (int) $this->input->get('user',true);
            $sport   = (string) $this->input->get('sport',true);

            $gender  = (int) $this->input->get('gender',true);
            $sport_name = array(
                'track' => 'Track',
                'field' => 'field'
            );
            $gender_name = array(
                1 => 'Male',
                2 => 'Female'
            );

            if ((!array_key_exists($sport,$sport_name)) || (!array_key_exists($gender,$gender_name))) {
                redirect('registration-detail');
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_athletics_clstr2019($event_id,$gov_org,$sport,$gender))) {
                redirect('registration-detail');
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

            $view['sports_details'] = csh_event_23('type_1');

            foreach ($state_cpo['players'] as $player) {
                $view['event_name'][$player->player_id] = 
                $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
            }
            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_athletics2019';
        } else if ($event_id==33) {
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
                redirect('registration-detail?event='.ce_event_slug());
            }

            if (is_null($state_cpo = $this->_db->state_cpo_sport_gender_data_dutymeet_clstr2019($event_id,$gov_org,$sport,$gender))) {
                $this->session->set_flashdata('err_message','Registration details is not available for the requested criteria');
                redirect('registration-detail?event='.ce_event_slug());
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
                    $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event,'case1');
                }
            } else {
                foreach ($state_cpo['players'] as $player) {
                    $view['event_name'][$player->player_id] = 
                    $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$player->player_event);
                }
            }

            $view_file = 'admin_activities/reg_dtls_gov_sport_gender_dutymeet2019';
        }
         else {
            redirect('registration-detail');
        }

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view($view_file,$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function regi_dtls_players(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();

        $gov_org = (int) $this->input->get('user_id',true);

        $scpo = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$gov_org);

        if ( ! array_key_exists($gov_org, $scpo)) {
            $this->session->set_flashdata('err_message','Details are not available for the requested event');
            redirect('registration-detail?event='.ce_event_slug());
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
            'assets/css/admin-panel.css'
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
            'assets/plugins/datatable/buttons.print.min.js'
        );
        $footer['state_cpo'] = $view['state_cpo'] = $scpo[$gov_org];
        $view['event_id'] = $event_id;
        $view['user_id'] = $gov_org;

        if ($event_id==19) {
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_19';
        } else if($event_id==24){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_24';
        } else if($event_id==25){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_25';
        } else if($event_id==28){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_28';
        } else if($event_id==29){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_29';
        } else if($event_id==32){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_32';
        } else if($event_id==34){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_34';
        }else if($event_id==36){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_36';
        } else if($event_id==27){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_27';
        } else if($event_id==35){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_35';
        } else if($event_id==20){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_20';
        } else if($event_id==37){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_37';
        } else if($event_id==30){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_30';
        } else if($event_id==26){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_26';
        }  else if($event_id==22){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_22';
        } else if($event_id==23){
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view['officers_ic'] = $this->_db->registered_officers_images_count($event_id,$gov_org);
            $view['officers'] = $this->_db->registered_officers($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_22';
        }  else if ($event_id==33) {
            $view['players'] = $this->_db->registered_players($event_id,$gov_org);
            $view['players_ic'] = $this->_db->registered_players_images_count($event_id,$gov_org);
            $view_file = 'admin_activities/reg_dtls/player_list/event_19';
        }else {
            $this->session->set_flashdata('err_message','Details is not available for the requested event');
            redirect('registration-detail');
        }

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view($view_file,$view);
        $this->load->view('admin_activities/footer',$footer);
    }

    // New MIS Report
    function regi_dtls_report(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $event_id = ce_event_id();

        $header = $footer = $view = array();
        $header['page'] = $footer['page'] = 'aa_rgs_dtl';
        $header['title'] = $this->lang->line('aa_title_rg_dtl');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }

        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/admin-panel.css'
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

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);

        if ($event_id==1) {
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data();
            $view_file = 'admin_activities/registration_details_judo_cluster_2017';
        } else if ($event_id==21) {//golf
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';
        } else if ($event_id==24) {//archery
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';
        } else if ($event_id==25) {// judo
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';
        } else if ($event_id==26) {// wrestling
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';
        } else if ($event_id==28) {//football
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';
        } else if ($event_id==29) {// hockey
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';
        } else if ($event_id==32) {// band
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';
        } else if ($event_id==36) {// commando
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==34) {// aquatic
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==27) {// water sports
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==35) {// Lawn Tennis
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==20) {// Badminton
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==37) {// Shooting sports
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==30) {// Volleyball cluster
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==22) {// shooting aipdm
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==23) {// athletics cluster
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else if ($event_id==33) {// Duty Meet
            $view['state_cpo'] = $this->_db->state_cpo_allsport_data_dynamic_report2019($event_id);
            $view_file = 'admin_activities/report/registration_details_dynamic_report2019';

        } else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','Registration details are not available for the requested event');
                redirect('registration-detail');
            }
            $view_file = 'admin_activities/registration_details';
        }

        $this->load->view($view_file,$view);
        $this->load->view('admin_activities/footer',$footer);
    }

    public function get_all_event_and_event_status_count(){
        $session_year = $this->input->get('session_year');

        $this->load->model('admin_acitivities_model');
        $event_count = $this->admin_acitivities_model->get_all_event_and_event_status_count($session_year);

        header('Content-Type: application/json');
        echo json_encode($event_count);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
}

/* End of file registration_details.php */
/* Location: ./application/controllers/admin/registration_details.php */
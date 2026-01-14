<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Acitivities_mis extends CI_Controller{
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


    function mng_info_sys(){
        $this->input->is_ajax_request() ? $this->_mng_info_sys_async() : $this->_mng_info_sys_sync();
    }

// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Method(S)
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------   
    function _mng_info_sys_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $event_id = ce_event_id();
        $this->load->model('admin_acitivities_model');
        $header = $footer = $view = array();
        $header['title'] = $this->lang->line('aa_title_mis');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }

        if(in_array($event_id, array("1", "2", "3", "4","5", "6", "7", "8","19","20","21","22","23","24","25","26","27","28","29","30","32","33","34","35","36","37"))){

            $this->_load_by_event_id($event_id, $header, $footer, $view);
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
            
            $view['session_years'] = $this->admin_acitivities_model->get_session_year();
            $view['player_count'] = $this->admin_acitivities_model->get_count_by_plyer_status();
           
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        }
    }

    function _load_by_event_id($event_id, $header, $footer, $view){

        if ($event_id==1) {
            $this->load->helper('judo_cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_jc2017';

            
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );

            $sports_html = array(14=>'',27=>'<option value="all">(T) All</option>',38=>'<option value="all">(J) All</option>',41=>'<option value="all">(W) All</option>');
            $evnt_ary    = array("all"=>"All");

            foreach (jcs_sports_list_indexed_detailed() as $i => $j)
            {
                if ($j['g']=='men') {
                    $g = 'M';
                } else {
                    $g = 'F';
                }

                if ($j['k']==14) $prfx = '(G - '.$g.') ';
                elseif ($j['k']==27) $prfx = '(T - '.$g.') ';
                elseif ($j['k']==38) $prfx = '(J - '.$g.') ';
                elseif ($j['k']==41) $prfx = '(W - '.$g.') ';
                else $prfx = '';

                $sports_html[$j['k']] .= '<option value="'.$i.'">'.$prfx.$j['t'].'</option>';
                $evnt_ary[$i] = $j['t'];
            }

            $footer['sports_html'] = json_encode($sports_html);

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data() as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);
            $footer['evnt_ary'] = json_encode($evnt_ary);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_judo_cluster_2017',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==2) {
            $header['page'] = $footer['page'] = 'aa_mis_ac2018';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
            $this->load->view('v2/admin_activities/mis_archery_cluster_2018',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==3) {
            $header['page'] = $footer['page'] = 'aa_mis_fc2018';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data_3($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_football_cluster_2018',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==4) {
            $header['page'] = $footer['page'] = 'aa_mis_bandc2018';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );
            $evnt_ary = array(
                'brass_band'=>'Brass Band',
                'pipe_band'=>'Pipe Band',
                'bugler'=>'Bugler'
            );
            $footer['evnt_ary'] = json_encode($evnt_ary);

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary'] = $evnt_ary;
            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_band_cluster_2018',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==5) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_wrestlec2018';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );
            $evnt_ary = array(
                'wrestling'     =>'Wrestling',
                'weight_lifting'=>'Weight Lifting',
                'boxing'        =>'Boxing',
                'kabaddi'       =>'Kabaddi',
                'body_building' =>'Body Building'
            );

            $scategories = array(
                'wrestling'      => array('men' => array(),'women' => array()),
                'weight_lifting' => array('men' => array(),'women' => array()),
                'boxing'         => array('men' => array(),'women' => array()),
                'kabaddi'        => array('men' => array('kabaddi_cls_w18'=>'Kabaddi'),'women' => array('kabaddi_cls_w18'=>'Kabaddi')),
                'body_building'  => array('men' => array(),'women' => array())
            );

            foreach (csh_event_5('type_1') as $sdatak => $sdatav) {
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
            $this->load->view('v2/admin_activities/mis_wrestle_cluster_2018',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==6) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_shootingc2018';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );
            $evnt_ary = csh_event_6('type_1');
            $footer['evnt_ary'] = json_encode($evnt_ary);

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary'] = $evnt_ary;
            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);
            $footer['event_catg'] = json_encode(csh_event_6('type_0'));
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_band_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==7) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_aqua_cc_wp_c2018';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );
            $evnt_ary = array(
                'swimming'      => 'Swimming',
                'water_polo'    => 'Water Polo',
                'cross_country' => 'Cross Country',
                'diving'        => 'Diving'
            );

            $scategories = array(
                'swimming'      => array(),
                'water_polo'    => array(),
                'cross_country' => array(),
                'diving'        => array()
            );

            foreach (csh_event_7('type_3') as $sdatak => $sdatav) {
                if ($sdatav['t2']) {
                    $sname = $sdatav['t2'] . ' - ' . $sdatav['t'];
                } else {
                    $sname = $sdatav['t'];
                }

                $scategories[$sdatav['s']][$sdatak] = $sname;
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
            $this->load->view('v2/admin_activities/mis_aqua_cc_wp_cluster_2018',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==8) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_voly_c2018';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );
            $evnt_ary = array(
                'volleyball' => 'Volleyball',
                'basketball' => 'Basketball',
                'handball'   => 'Handball',
                'yoga'       => 'Yoga'
            );

            $scategories = array(
                'volleyball'  => array(),
                'basketball'  => array(),
                'handball'    => array(),
                'yoga'        => array('men'=>array(),'women'=>array(),'all'=>array())
            );

            $scategories_team = array();

            foreach (csh_event_8('type_3') as $sdatak => $sdatav) {
                $scategories[ $sdatav['s'] ][ $sdatav['g'] ][$sdatak] = $sdatav['t'];
                $scategories[ $sdatav['s'] ][ 'all' ][$sdatak] = '('.$sdatav['g_t'].') '.$sdatav['t'];

                if ($sdatav['tgm'] === 'T' && !in_array($sdatak,$scategories_team)) {
                    $scategories_team[] = $sdatak;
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
            $this->load->view('v2/admin_activities/mis_volleyball_cluster_2018',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==19) {
            $section = $this->input->get('section',true);
            if ($section==='dog-squad') {
                $header['page'] = $footer['page'] = 'aa_mis_dutymeet_c2018_dog_squad';
                $header['stylesheet'] = array(
                    'assets/css/bootstrap.3.min.css',
                    'assets/css/font-awesome.min.css',
                    'assets/css/admin-panel.css',
                    'assets/feedback/css/feedback.admin.css',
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
                $this->load->view('v2/admin_activities/mis_dutymeet_cluster_2018_dog_squad',$view);
                $this->load->view('v2/admin_activities/footer',$footer);
            } else {
                $this->load->helper('cluster_sports');

                $header['page'] = $footer['page'] = 'aa_mis_dutymeet_c2018';
                $header['stylesheet'] = array(
                    'assets/css/bootstrap.3.min.css',
                    'assets/css/font-awesome.min.css',
                    'assets/css/admin-panel.css',
                    'assets/feedback/css/feedback.admin.css',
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

                foreach (csh_event_19('type_1') as $sdatak => $sdatav) {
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
                $this->load->view('v2/admin_activities/mis_dutymeet_cluster_2018',$view);
                $this->load->view('v2/admin_activities/footer',$footer);
            }
        } else if ($event_id==21) {
            $header['page'] = $footer['page'] = 'aa_mis_golf2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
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

            foreach ($this->_db->state_cpo_allsport_name_data() as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_golf_tournament_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==24) {
            $header['page'] = $footer['page'] = 'aa_mis_ac2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
            $this->load->view('v2/admin_activities/mis_archery_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==25) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_jc2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );
            $evnt_ary = array(
                'judo'     =>'Judo',
                'wushu'=>'Wushu',
                'taekwondo'        =>'Taekwondo',
                'gymnastics' =>'Gymnastics'
            );

            $scategories = array(
                'judo'      => array('men' => array(),'women' => array()),
                'wushu' => array('men' => array(),'women' => array()),
                'taekwondo'         => array('men' => array(),'women' => array()),               
                'gymnastics'  => array('men' => array(),'women' => array())
            );

            foreach (csh_event_25('type_1') as $sdatak => $sdatav) {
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
            $this->load->view('v2/admin_activities/mis_judo_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==26) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_wrestlec2019';
            $header['stylesheet'] = array(

                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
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
            $evnt_ary = array(
                'wrestling'     =>'Wrestling',
                'weight_lifting'=>'Weight Lifting',
                'boxing'        =>'Boxing',
                'kabaddi'       =>'Kabaddi',
                'body_building' =>'Body Building'
            );

            $scategories = array(
                'wrestling'      => array('men' => array(),'women' => array()),
                'weight_lifting' => array('men' => array(),'women' => array()),
                'boxing'         => array('men' => array(),'women' => array()),
                'kabaddi'        => array('men' => array('kabaddi_cls_w18'=>'Kabaddi'),'women' => array('kabaddi_cls_w18'=>'Kabaddi')),
                'body_building'  => array('men' => array(),'women' => array())
            );

            foreach (csh_event_5('type_1') as $sdatak => $sdatav) {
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
            $this->load->view('v2/admin_activities/mis_wrestle_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==28) {
            $header['page'] = $footer['page'] = 'aa_mis_fc2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data_28($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_football_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==29) {
            $header['page'] = $footer['page'] = 'aa_mis_hc2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data_29($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_hockey_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==32) {

            $header['page'] = $footer['page'] = 'aa_mis_bandc2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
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
            $evnt_ary = array(
                'brass_band'=>'Brass Band',
                'pipe_band'=>'Pipe Band',
                'bugler'=>'Bugler'
            );
            $footer['evnt_ary'] = json_encode($evnt_ary);

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary'] = $evnt_ary;
            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_band_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==36) {
            $header['page'] = $footer['page'] = 'aa_mis_commando2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );

            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data_36($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);

            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_commando_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==27) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_ws2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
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
            $evnt_ary = array(
                'kayaking'     =>'kayaking',
                'canoeing'=>'canoeing',
                'rowing'        =>'rowing'
            );

            $scategories = array(
                'kayaking'      => array('men' => array(),'women' => array()),
                'canoeing' => array('men' => array(),'women' => array()),
                'rowing'         => array('men' => array(),'women' => array())
            );

            foreach (csh_event_27('type_3') as $sdatak => $sdatav) {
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
            $this->load->view('v2/admin_activities/mis_watersports_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==35) {
            $header['page'] = $footer['page'] = 'aa_mis_lt2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );
            $evnt_ary = array(
             'team_championship'=>'Team Championship',
             'open_singles'=>'Open Singles',
             'open_doubles'=>'Open Doubles',
             'veteran_singles_50_plus'=>'Veteran Singles 50+',
             'veteran_doubles_50_plus'=>'Veteran Doubles 50+'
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
            $this->load->view('v2/admin_activities/mis_lawntennis_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==20) {

            $header['page'] = $footer['page'] = 'aa_mis_badminton2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
                'assets/plugins/chosen/_v1.8.3/chosen.min.css',
                'assets/plugins/datatable/datatables.min.css',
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

            foreach (csh_event_20('type_0') as $sdatak => $sdatav) {

                    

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

            $view['scategories_ary']  = get_crpf_event_list_gender_designation();
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_badminton_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==37) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_shootingc2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/admin-panel.css',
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
                'assets/plugins/datatable/buttons.print.min.js'
            );
            $evnt_ary = csh_event_6('type_1');
            $footer['evnt_ary'] = json_encode($evnt_ary);


            $scategories = array(
                'shooting'      => array('men' => array(),'women' => array())
            );

            foreach (csh_event_6('type_5') as $sdatak => $sdatav) {
                if ($sdatav['t2']) {
                    $sname = $sdatav['t2'] . ' - ' . $sdatav['t'];
                } else {
                    $sname = $sdatav['t'];
                }

                $scategories[$sdatav['s']][$sdatav['g']][$sdatak] = $sname;
            }




            $state_cpo_name_html = '';
            $state_cpo_name_array = array(""=>"All");

            foreach ($this->_db->state_cpo_allsport_name_data_4($event_id) as $id => $name)
            {
                $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                $state_cpo_name_array[$id] = $name;
            }

            $view['evnt_ary'] = $evnt_ary;
            $view['scpo_html']  = $state_cpo_name_html;
            $footer['scpo_ary'] = json_encode($state_cpo_name_array);
            $footer['event_catg'] = json_encode(csh_event_6('type_0'));
            $view['scategories_ary']  = $scategories;
            $this->load->view('v2/admin_activities/header',$header);
            $this->load->view('v2/admin_activities/topnavbar_admin',$header);
            $this->load->view('v2/admin_activities/mis_shooting_cluster_2019',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==30) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_voly_c2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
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
            $evnt_ary = array(
                'volleyball' => 'Volleyball',
                'basketball' => 'Basketball',
                'handball'   => 'Handball',
                'yoga'       => 'Yoga'
            );

            $scategories = array(
                'volleyball'  => array(),
                'basketball'  => array(),
                'handball'    => array(),
                'yoga'        => array('men'=>array(),'women'=>array(),'all'=>array())
            );

            $scategories_team = array();

            foreach (csh_event_30('type_3') as $sdatak => $sdatav) {
                $scategories[ $sdatav['s'] ][ $sdatav['g'] ][$sdatak] = $sdatav['t'];
                $scategories[ $sdatav['s'] ][ 'all' ][$sdatak] = '('.$sdatav['g_t'].') '.$sdatav['t'];

                if ($sdatav['tgm'] === 'T' && !in_array($sdatak,$scategories_team)) {
                    $scategories_team[] = $sdatak;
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
            $this->load->view('v2/admin_activities/mis_volleyball_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==34) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_aqua_cc_wp_c2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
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
            $evnt_ary = array(
             'swimming'      => 'Swimming',
             'diving'        => 'Diving',
             'water_polo'    => 'Water Polo',
             'cross_country' => 'Cross Country'
            
         );

            $scategories = array(
                'swimming'      => array('men' => array(),'women' => array()),
                'diving' => array('men' => array(),'women' => array()),
                'water_polo' => array('men' => array(),'women' => array()),
                'cross_country' => array('men' => array())
            );

            foreach (csh_event_34('type_3') as $sdatak => $sdatav) {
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
            $this->load->view('v2/admin_activities/mis_aqua_cc_wp_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==22 ) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_shootingaipdm2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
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
            $evnt_ary = array(
                'rifle'     =>'rifle',
                'revolver'=>'revolver',
                'carbine'        =>'carbine'
            );

            $scategories = array(
                'rifle'      => array('men' => array(),'women' => array()),
                'revolver' => array('men' => array(),'women' => array()),
                'carbine'         => array('men' => array(),'women' => array())
            );

            foreach (csh_event_22('type_1') as $sdatak => $sdatav) {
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
            $this->load->view('v2/admin_activities/mis_shooting_aipdm_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('v2/admin_activities/footer',$footer);
        } else if ($event_id==23 ) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_athletics2019';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
                'assets/feedback/css/feedback.admin.css',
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
            $evnt_ary = array(
                'track'     =>'track',
                'field'=>'field'
            );

            $scategories = array(
                'track'      => array('men' => array(),'women' => array()),
                'field' => array('men' => array(),'women' => array())
            );

            foreach (csh_event_23('type_1') as $sdatak => $sdatav) {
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_athletics_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('admin_activities/footer',$footer);
        } else if ($event_id==33) {
            $section = $this->input->get('section',true);
            if ($section==='dog-squad') {
                $header['page'] = $footer['page'] = 'aa_mis_dutymeet_c2018_dog_squad';
                $header['stylesheet'] = array(
                    'assets/css/bootstrap.3.min.css',
                    'assets/css/font-awesome.min.css',
                    'assets/css/admin-panel.css',
                    'assets/feedback/css/feedback.admin.css',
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
                $this->load->view('v2/admin_activities/mis_dutymeet_cluster_2019_dog_squad',$view);
                //$this->load->view('admin_activities/underprocess',$view);
                $this->load->view('v2/admin_activities/footer',$footer);
            } else {
                $this->load->helper('cluster_sports');

                $header['page'] = $footer['page'] = 'aa_mis_dutymeet_c2018';
                $header['stylesheet'] = array(
                    'assets/css/bootstrap.3.min.css',
                    'assets/css/font-awesome.min.css',
                    'assets/css/admin-panel.css',
                    'assets/feedback/css/feedback.admin.css',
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

                foreach (csh_event_33('type_1') as $sdatak => $sdatav) {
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
                $this->load->view('v2/admin_activities/mis_dutymeet_cluster_2019',$view);
                //$this->load->view('admin_activities/underprocess',$view);
                $this->load->view('v2/admin_activities/footer',$footer);
            }
        }else{
            
        } 

    }

    function _mng_info_sys_async(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('eo_adminlogin');
        }
        $event_id = ce_event_id();
        if ($event_id==1) {
            $json = $this->_mng_info_sys_async_jc2017();
        } else if ($event_id==2) {
            $json = $this->_mng_info_sys_async_ac2018();
        } else if ($event_id==3) {
            $json = $this->_mng_info_sys_async_fc2018();
        } else if ($event_id==4) {
            $json = $this->_mng_info_sys_async_bandc2018($event_id);
        } else if ($event_id==5) {
            $json = $this->_mng_info_sys_async_wrestlec2018($event_id);
        } else if ($event_id==6) {
            $json = $this->_mng_info_sys_async_shootingc2018($event_id);
        } else if ($event_id==7) {
            $json = $this->_mng_info_sys_async_aqua_cc_wpc2018($event_id);
        } else if ($event_id==8) {
            $json = $this->_mng_info_sys_async_volleyballc2018($event_id);
        } else if ($event_id==19) {
            $section = $this->input->get('section',true);
            if ($section==='dog-squad') {
                $json = $this->_mng_info_sys_async_dutymeetc2018_dog_squad($event_id);
            } else {
                $json = $this->_mng_info_sys_async_dutymeetc2018($event_id);
            }
        } else if ($event_id==21) {
           
            $json = $this->_mng_info_sys_async_golf_2019();
        } else if ($event_id==24) {
            $json = $this->_mng_info_sys_async_ac2019($event_id);
        } else if ($event_id==25) {
            $json = $this->_mng_info_sys_async_jc2019($event_id);
        } else if ($event_id==26) {
            $json = $this->_mng_info_sys_async_wrestlec2019($event_id);
        } else if ($event_id==28) {
            $json = $this->_mng_info_sys_async_fc2019($event_id);
        } else if ($event_id==29) {
            $json = $this->_mng_info_sys_async_hc2019($event_id);
        } else if ($event_id==32) {
            $json = $this->_mng_info_sys_async_bandc2019($event_id);
        } else if ($event_id==36) {
            $json = $this->_mng_info_sys_async_commando2019($event_id);
        } else if ($event_id==27) {
            $json = $this->_mng_info_sys_async_watersports2019($event_id);
        } else if ($event_id==35) {
            $json = $this->_mng_info_sys_async_lt2019($event_id);
        } else if ($event_id==20) {
            $json = $this->_mng_info_sys_async_badminton2019($event_id);
        } else if ($event_id==37) {
            $json = $this->_mng_info_sys_async_shootingc2019($event_id);
        } else if ($event_id==30) {
            $json = $this->_mng_info_sys_async_volleyballc2019($event_id);
        } else if ($event_id==34) {
            $json = $this->_mng_info_sys_async_aqua_cc_wpc2019($event_id);
        } else if ($event_id==22) {
            $json = $this->_mng_info_sys_async_shooting_aipdm2019($event_id);
        } else if ($event_id==23) {
            $json = $this->_mng_info_sys_async_athletics_cluster2019($event_id);
        } else if ($event_id==33) {
            $section = $this->input->get('section',true);
            if ($section==='dog-squad') {
                $json = $this->_mng_info_sys_async_dutymeetc2019_dog_squad($event_id);
            } else {
                $json = $this->_mng_info_sys_async_dutymeetc2019($event_id);
            }
        }

        else {
            $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        }
        $this->__exit_json($json);
    }


// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Support Methods(S)
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function _mng_info_sys_async_jc2017(){
        $this->load->helper(array('judo_cluster_sports','dev_utility'));
        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        $events_list = jcs_sports_list_indexed();
        $show_sports = du_array_in_array($this->input->post('sport'), array(14,27,38,41));
        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));
        $include_sports = (strlen($this->input->post('sport')) > 0);

        $w = $x = $y = $z = '';
        $_Q_Where = '';

        if ($show_sports) {
            $sprt = is_string($this->input->post('sport')) ? array($this->input->post('sport')) : $this->input->post('sport');
            foreach ($sprt as $ssk => $ssv) {
                if     ($ssv == 14) $w .= '"gymnastics",';
                elseif ($ssv == 27) $w .= '"taekwondo",';
                elseif ($ssv == 41) $w .= '"wushu",';
                elseif ($ssv == 38) $w .= '"judo",';
            }
            $w = trim($w,',');
            if (strlen($w)>0) {
                $_Q_Where = ' WHERE l.sport_name IN ('.$w.') ';
            }
        }

        if ($show_event) {
            foreach ($this->input->post('events') as $evk => $evv) {
                $x .= '"'.$evv.'",';
            }
            $x = trim($x,',');
            if (strlen($x)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event IN ('.$x.') ';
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
                if     ($gv == 'm') $z .= '"men",';
                elseif ($gv == 'f') $z .= '"women",';
                elseif ($gv == 'a') $z .= '"men","women",';
            }
            $z = trim($z,',');
            if (strlen($z)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.gender IN ('.$z.') ';
            }
        }

        $_Q_Count = 'SELECT COUNT(id) AS players FROM '.$this->table3.' l '.$_Q_Where;
        $Count    = $this->db->query($_Q_Count);

        if ($Count->num_rows()==1 && $Count->row('players') > 0) {
            if ($this->input->post('length',TRUE)){
                $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            }else{
                $_Q_limit = '';
                $_Q_offset = '';
            }

            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). " l.sport_name IN ('judo','gymnastics','wushu','taekwondo') ";

            $_Q_orderby = ' ORDER BY i.first_name ';

            $_Q_All  = 'SELECT l.id,l.player_id,l.sport_name,l.gender,l.user_id,l.player_event, i.first_name,i.middle_name,i.last_name,l.status ,u.email,c.contact_no_1 ';
            $_Q_All .= 'FROM '.$this->table3.' l ';
            $_Q_All .= 'INNER JOIN (SELECT memberlist_child_id, first_name, middle_name, last_name FROM '.$this->table1.') i ON i.memberlist_child_id = l.player_id ';
            $_Q_All .= 'INNER JOIN (SELECT id,email FROM users) u ON u.id = l.player_id ';
            $_Q_All .= 'INNER JOIN (SELECT user_id,contact_no_1 FROM individual_profile) c ON c.user_id = l.player_id ';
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
                    $loop[$i] = array();

                    if ($j->status=='qualify') {
                        $loop[$i][] = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $loop[$i][] = '<input type="checkbox" data-key1="'.$j->id.'" data-key2="'.$j->player_id.'" data-key3="'.$j->user_id.'" class="QlfyPlyr" />';
                    }

                    $loop[$i][] = $j->first_name. (isset($j->middle_name)?' '.$j->middle_name:'') . (isset($j->last_name)?' '.$j->last_name:'');
                    $loop[$i][] = $j->email;
                    $loop[$i][] = $j->contact_no_1;
                    /*if ($show_sports && $include_sports) {*/
                    $loop[$i][] = ucfirst($j->sport_name);
                    /*}*/
                    /*if ($show_event) {*/
                    $loop[$i][] = isset($events_list[$j->player_event]) ? $events_list[$j->player_event] : '';
                    /*}*/
                    /*if ($show_scpo) {*/
                    $loop[$i][] = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    /*}*/
                    /*if ($show_gender) {*/
                    $loop[$i][] = ucfirst($j->gender);
                    /*}*/

                    if ($j->status=='qualify') {
                        /*$loop[$i][] = '<a href="javascript:void(0);" data-key1="'.$j->id.'" data-key2="'.$j->player_id.'" data-key3="'.$j->user_id.'" class="plr btn btn-xs btn-primary">View</a> Qualified';*/
                        $loop[$i][] = 'Qualified';
                    } else {
                        if (is_null($this->_db->player_data_to_edit_judo_cluster_2017($j->id,$j->player_id,$j->user_id))) {
                            $loop[$i][] = '-';
                        } else {
                            $loop[$i][] = '<a href="javascript:void(0);" data-key1="'.$j->id.'" data-key2="'.$j->player_id.'" data-key3="'.$j->user_id.'" class="plr btn btn-xs btn-primary"><i class="glyphicon glyphicon-pencil"></i> Edit</a>';
                        }
                    }
                }

                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_ac2018(){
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

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 2 ';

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
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 2 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 2 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                    } else if ($player_event_qualify=='') {
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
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

    function _mng_info_sys_async_fc2018(){
        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 3 ';

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender = 1 ';

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 3 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                if ($colmn==0) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==3) {
                    $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 3 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);

            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                $events_list2 = array('cluster_football_2018'=>'Participated');

                foreach ($All->result() as $i => $j) {
                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
                    }

                    $loop[] = array(
                        $player_name,
                        $player_email,
                        $player_phone,
                        $organization,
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

    function _mng_info_sys_async_bandc2018($event_id){
        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = array(
            'brass_band'=>'Brass Band',
            'pipe_band'=>'Pipe Band',
            'bugler'=>'Bugler'
        );

        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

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
                    } else if ($player_event_qualify=='') {
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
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

    function _mng_info_sys_async_wrestlec2018($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        $events_list = csh_event_5('type_2');
        $sport_list  = array("wrestling","weight_lifting","boxing","kabaddi","body_building");
        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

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
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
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
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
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
    function _mng_info_sys_async_shootingc2018($event_id){
        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = csh_event_6('type_1');

        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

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

                foreach ($All->result() as $i => $j) {
                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
                    }

                    $loop[] = array(
                        $player_name,
                        $player_email,
                        $player_phone,
                        $player_event,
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
    function _mng_info_sys_async_aqua_cc_wpc2018($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        $events_list = csh_event_7('type_2');
        $sport_list  = array('swimming','water_polo','cross_country','diving');
        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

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
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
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

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender = 1 ';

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
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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
    function _mng_info_sys_async_volleyballc2018($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"error","msg"=>"Data not found");
        $events_list = csh_event_8('type_2');
        $sport_list  = array('volleyball','basketball','handball','yoga');
        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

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
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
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
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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
    function _mng_info_sys_async_dutymeetc2018($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"error","msg"=>"Data not found");
        $events_list = csh_event_19('type_3');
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

                foreach (csh_event_19('type_1') as $event_c => $event_ar) {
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
                        $checkbox = '<i class="fa fa-check-square-o" aria-hidden="true"></i>';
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
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event,'case2');
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify,'case2');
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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn_text_white plain_blue updt_crnt_ctgr_get">Edit Details</a>';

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
    function _mng_info_sys_async_dutymeetc2018_dog_squad($event_id){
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
                        $checkbox = '<i class="fa fa-check-square-o" aria-hidden="true"></i>';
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
                    $_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->dog_events,'case1');
                    $_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->dog_events_qualify,'case1');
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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->squad_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn_text_white plain_blue updt_crnt_ctgr_get">Edit Details</a>';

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

    // --------------- Mis for Golf_tournament 2019 by ravi
    function _mng_info_sys_async_golf_2019(){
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

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 21 ';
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
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 21 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 21 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                        $checkbox = '<i class="fa fa-check-square-o" aria-hidden="true"></i>';
                    } else if($show_qualified_status=='qualify' || $qlfd==1){
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $player_event = isset($events_list2[$j->player_event]) ? $events_list2[$j->player_event] : '';
                    $player_event_qualify = $j->player_event_qualify==1 ? $player_event : '';
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';

                    /*$qualified = '<a href="javascript:void(0);" data-key1="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary">View</a> Qualified';*/
                    /*$qualified = '<a href="javascript:void(0);" data-key1="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary btn2">Qualify</a>';*/

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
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

    function _mng_info_sys_async_ac2019(){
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

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 24 ';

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
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 24 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 24 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn_text_white plain_blue updt_crnt_ctgr_get">Edit Details</a>';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified='Final Submit';                        
                    } else {
                        $qualified = 'Participated';
                    }

                     $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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

    function _mng_info_sys_async_jc2019($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

                $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
                $events_list = csh_event_25('type_2');
                $sport_list  = array("judo","wushu","taekwondo","gymnastics");
                $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
                $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
                $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
                $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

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
                        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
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
                   // echo $_Q_All;
                    if ($All->num_rows() > 0) {
                        $loop = array();

                        if (strlen($y)>0) {
                            $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                        } else {
                            $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                        }

                        $events_list2 = array();
                        
                        foreach ($All->result() as $i => $j) {
                            if ($j->status=='qualify') {
                                $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                            } else {
                                $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                            }

                            $player_name = $j->player_name;
                            $player_email = $j->player_email;
                            $player_phone = $j->player_phone;
                            $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                            $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
                            $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                            $gender = $j->player_gender=='1'?'Male':'Female';

                            if ($j->status=='qualify') {
                                $qualified = 'Qualified';
                            } else if ($player_event_qualify=='') {
                                $qualified='Final Submit';                        
                            } else {
                                $qualified = 'Participated';
                            }

                             $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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

    function _mng_info_sys_async_wrestlec2019($event_id){
        
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        $events_list = csh_event_26('type_2');
        $sport_list  = array("wrestling","weight_lifting","boxing","kabaddi","body_building");
        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        //print_r($this->input->post('sport',TRUE));
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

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

                if ($show_sport) {
                    $sport_name = $this->input->post('sport',TRUE);
                    //print_r($sport_name);
                    $regexp_ar = array();
                    if($sport_name=='kabaddi'){
                        $regexp_ar[] = 'kabaddi';
                    }else{
                        foreach (csh_event_26('type_1') as $event_c => $event_ar) {
                            if ($event_ar['s'] == $sport_name) {
                                $regexp_ar[] = $event_c;
                            }
                        }
                    }
                    
                   if($sport_name=='kabaddi'){
                    if (count($regexp_ar) > 0) {
                        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). 'l.player_event LIKE "%'.$sport_name.'_%" ';
                    }
                   }else{
                    if (count($regexp_ar) > 0) {
                        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" ';
                    }
                   }
                   


                    //$_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
                }


                // $sport_name = $this->input->post('sport',TRUE);
                // $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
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

                $events_list2 = array();

                foreach ($All->result() as $i => $j) {

                    if ($j->status=='qualify' && $qlfd!=1) {
                        $checkbox = '<i class="fa fa-check-square-o" aria-hidden="true"></i>';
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
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
                    $gender = $j->player_gender=='1'?'Male':'Female';



                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified='Final Submit';                        
                    } else {
                        $qualified = 'Participated';
                    }

                     $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

                     

                    // if ($j->status=='qualify') {
                    //     $qualified = 'Qualified';
                    // } else if ($player_event_qualify=='') {
                    //     $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
                    // } else {
                    //     $qualified = 'Participated';
                    // }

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

    function _mng_info_sys_async_fc2019($event_id){
        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 28 ';

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender = 1 ';

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 28 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                if ($colmn==0) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==3) {
                    $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 28 AND STATUS = "final_submit" ) e ON l.user_id = e.user_id and l.player_event="cluster_football_2019" ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);

            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                $events_list2 = array('cluster_football_2019'=>'Participated');

                foreach ($All->result() as $i => $j) {

                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
                    }

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_email,
                        $player_phone,
                        $organization,
                        $qualified
                    );
                }
               // print_r($loop);
                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_hc2019($event_id){
        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 29 ';

        if ($show_scpo) {
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }
            $y = trim($y,',');
            if (strlen($y)>0) {
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
            }
        }

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender = 1 ';

        $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 29 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                if ($colmn==0) {
                    $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                } else if ($colmn==1) {
                    $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                } else if ($colmn==3) {
                    $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                } else {
                    $_Q_orderby = ' ORDER BY l.player_name ';
                }
            } else {
                $_Q_orderby = ' ORDER BY l.player_name ';
            }

            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 29 AND STATUS = "final_submit" ) e ON l.user_id = e.user_id and l.player_event="cluster_hockey_2019" ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            $All     = $this->db->query($_Q_All);

            if ($All->num_rows() > 0) {
                $loop = array();

                if (strlen($y)>0) {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                } else {
                    $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                }

                $events_list2 = array('cluster_hockey_2019'=>'Participated');

                foreach ($All->result() as $i => $j) {

                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else {
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
                    }

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_email,
                        $player_phone,
                        $organization,
                        $qualified
                    );
                }
               // print_r($loop);
                $json["recordsTotal"]=$All->num_rows();
                $json["recordsFiltered"]=$Count->row('players');
                $json["data"]=$loop;
            }
        }

        return $json;
    }

    function _mng_info_sys_async_bandc2019($event_id){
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
                        $checkbox = '<i class="fa fa-check-square-o" aria-hidden="true"></i>';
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
                        $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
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

    function _mng_info_sys_async_commando2019($event_id){
       $this->load->helper(array('dev_utility'));

               $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

               $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);

               $x = $y = $z = $_Q_Where = '';

               $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 36 ';

               if ($show_scpo) {
                   foreach ($this->input->post('scpo') as $spk => $spv) {
                       $y .= $spv.',';
                   }
                   $y = trim($y,',');
                   if (strlen($y)>0) {
                       $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
                   }
               }

               $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender = 1 ';

               $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
               $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 36 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                       if ($colmn==0) {
                           $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
                       } else if ($colmn==1) {
                           $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
                       } else if ($colmn==3) {
                           $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
                       } else {
                           $_Q_orderby = ' ORDER BY l.player_name ';
                       }
                   } else {
                       $_Q_orderby = ' ORDER BY l.player_name ';
                   }

                   $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
                   $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 36 AND STATUS = "final_submit" ) e ON l.user_id = e.user_id and l.player_event="cluster_commando_2019" ';
                   $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
                   $All     = $this->db->query($_Q_All);

                   if ($All->num_rows() > 0) {
                       $loop = array();

                       if (strlen($y)>0) {
                           $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
                       } else {
                           $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
                       }

                       $events_list2 = array('cluster_commando_2019'=>'Participated');

                       foreach ($All->result() as $i => $j) {

                           if ($j->status=='qualify') {
                               $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                           } else {
                               $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                           }

                           $player_name = $j->player_name;
                           $player_email = $j->player_email;
                           $player_phone = $j->player_phone;
                           $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';

                           if ($j->status=='qualify') {
                               $qualified = 'Qualified';
                           } else {
                               $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
                           }

                           $loop[] = array(
                               $checkbox,
                               $player_name,
                               $player_email,
                               $player_phone,
                               $organization,
                               $qualified
                           );
                       }
                      // print_r($loop);
                       $json["recordsTotal"]=$All->num_rows();
                       $json["recordsFiltered"]=$Count->row('players');
                       $json["data"]=$loop;
                   }
               }

               return $json;
    }

    function _mng_info_sys_async_watersports2019($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

                $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
                $events_list = csh_event_27('type_4');
                $sport_list  = array("kayaking","canoeing","rowing");
                $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
                $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
                $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
                $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

              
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
                        foreach (csh_event_27('type_3') as $event_c => $event_ar) {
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
                            $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                            $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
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

                             $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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

    function _mng_info_sys_async_lt2019($event_id){
        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = array(
         'team_championship'=>'Team Championship',
         'open_singles'=>'Open Singles',
         'open_doubles'=>'Open Doubles',
         'veteran_singles_50_plus'=>'Veteran Singles 50+',
         'veteran_doubles_50_plus'=>'Veteran Doubles 50+'
        );

        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 35 ';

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
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 35 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 35 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                    'team_championship' => 'Team Championship',
                    'open_singles' => 'Open Singles',
                    'open_doubles' => 'Open Doubles',

                    'team_championship|open_singles' => 'Team Championship,<br>Open Singles',
                    'open_singles|team_championship' => 'Team Championship,<br>Open Singles',

                    'team_championship|open_doubles' => 'Team Championship,<br>Open Doubles',
                    'open_doubles|team_championship' => 'Team Championship,<br>Open Doubles',

                    'open_singles|open_doubles' => 'Open Singles,<br>Open Doubles',
                    'open_doubles|open_singles' => 'Open Singles,<br>Open Doubles',

                    'open_singles|open_doubles|team_championship' => 'Team Championship,<br>Open Singles,<br>Open Doubles',
                    'open_singles|team_championship|open_doubles' => 'Team Championship,<br>Open Singles,<br>Open Doubles',
                    'open_doubles|open_singles|team_championship' => 'Team Championship,<br>Open Singles,<br>Open Doubles',
                    'open_doubles|team_championship|open_singles' => 'Team Championship,<br>Open Singles,<br>Open Doubles',
                    'team_championship|open_singles|open_doubles' => 'Team Championship,<br>Open Singles,<br>Open Doubles',
                    'team_championship|open_doubles|open_singles' => 'Team Championship,<br>Open Singles,<br>Open Doubles'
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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn_text_white plain_blue updt_crnt_ctgr_get">Edit Details</a>';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified='Final Submit';                        
                    } else {
                        $qualified = 'Participated';
                    }

                     $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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

    function _mng_info_sys_async_badminton2019($event_id){
        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
       
        $events_list = csh_event_20('type_1');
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

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 20 ';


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
            if ($show_sport) {
                $sport_name = $this->input->post('sport',TRUE);
                    //print_r($sport_name);
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.extra_field_data REGEXP "[[:<:]]('.$sport_name.')[[:>:]]" ';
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
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 20 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 20 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                    
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event,$j->player_gender,$j->extra_field_data);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify,$j->player_gender,$j->extra_field_data);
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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn_text_white plain_blue updt_crnt_ctgr_get">Edit Details</a>';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified='Final Submit';                        
                    } else {
                        $qualified = 'Participated';
                    }

                     $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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

    function _mng_info_sys_async_shootingc2019($event_id){

        $this->load->helper(array('dev_utility'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $events_list = csh_event_6('type_1');
        // $events_list = array(
        //     'recurve_division' => 'Recurve Division',
        //     'compound_division' => 'Compound Division',
        //     'indian_round' => 'Indian Round'
        // );

        $show_event  = du_array_in_array($this->input->post('events'), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
        $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

        $x = $y = $z = $_Q_Where = '';

        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = 37 ';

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
        $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 37 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = 37 AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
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
                
                $events_list2 = array();

                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    //$player_event = isset($events_list2[$j->player_event]) ? $events_list2[$j->player_event] : '';
                    //$player_event_qualify = isset($events_list2[$j->player_event_qualify]) ? $events_list2[$j->player_event_qualify] : '';
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);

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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn_text_white plain_blue updt_crnt_ctgr_get">Edit Details</a>';

                    if ($j->status=='qualify') {
                        $qualified = 'Qualified';
                    } else if ($player_event_qualify=='') {
                        $qualified='Final Submit';                        
                    } else {
                        $qualified = 'Participated';
                    }

                     $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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

    function _mng_info_sys_async_volleyballc2019($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"error","msg"=>"Data not found");
        $events_list = csh_event_30('type_2');
        $sport_list  = array('volleyball','basketball','handball','yoga');
        $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
        $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));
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
                foreach (csh_event_30('type_3') as $event_c => $event_ar) {
                    if ($event_ar['s'] == $sport_name) {
                        $regexp_ar[] = $event_c;
                    }
                }
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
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
                //echo $colmn;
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
            //echo $_Q_orderby;
            $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
            $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
            $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
            //echo $_Q_All;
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
                    $player_dob=date('d-m-Y', strtotime( $j->player_dob ));
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                    $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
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

                    $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

                    $loop[] = array(
                        $checkbox,
                        $player_name,
                        $player_email,
                        $player_phone,
                        $player_dob,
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

    function _mng_info_sys_async_aqua_cc_wpc2019($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

                $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
                $events_list = csh_event_34('type_2');
                $sport_list  = array("track","field");
                $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
                $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
                $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
                $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));
                $gen=$this->input->post('gender',TRUE);
              
                $qlfd        = ($this->input->post('qlfd',TRUE) == 1) ? true : false;             

                $x = $y = $z = $_Q_Where = '';
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

                if ($show_event) {
                    foreach ($this->input->post('events') as $evk => $evv) {
                        if ($x=='') {

                            $res = substr($evv,0,strlen($evv)-1);
                            // if($gen=='m'){
                            //     $res=$res.'reserve_m';
                            //     $x .= $res.'|';
                            // }
                            // if($gen=='f'){
                            //     $res=$res.'reserve_w';
                            //     $x .= $res.'|';
                            // }
                            
                            $x .= $evv;
                           

                        } else {
                            $res = substr($evv,0,strlen($evv)-1);
                            // if($gen=='m'){
                            //     $res=$res.'reserve_m';
                            //     $x .= '|'.$res;
                            // }
                            // if($gen=='f'){
                            //     $res=$res.'reserve_w';
                            //     $x .= '|'.$res;
                            // }
                           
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
                        foreach (csh_event_34('type_3') as $event_c => $event_ar) {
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
                            $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                            $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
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

                             $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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

    function _mng_info_sys_async_shooting_aipdm2019($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

                $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
                $events_list = csh_event_22('type_2');
                $sport_list  = array("rifle","revolver","carbine");
                $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
                $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
                $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
                $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

              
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
                        foreach (csh_event_27('type_3') as $event_c => $event_ar) {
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
                            $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                            $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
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

                             $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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

    function _mng_info_sys_async_athletics_cluster2019($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

                $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
                $events_list = csh_event_23('type_2');
                $sport_list  = array("track","field");
                $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
                $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
                $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
                $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));
                $gen=$this->input->post('gender',TRUE);
              
                $qlfd        = ($this->input->post('qlfd',TRUE) == 1) ? true : false;             

                $x = $y = $z = $_Q_Where = '';
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

                if ($show_event) {
                    foreach ($this->input->post('events') as $evk => $evv) {
                        if ($x=='') {

                            $res = substr($evv,0,strlen($evv)-1);
                            // if($gen=='m'){
                            //     $res=$res.'reserve_m';
                            //     $x .= $res.'|';
                            // }
                            // if($gen=='f'){
                            //     $res=$res.'reserve_w';
                            //     $x .= $res.'|';
                            // }
                            
                            $x .= $evv;
                           

                        } else {
                            $res = substr($evv,0,strlen($evv)-1);
                            // if($gen=='m'){
                            //     $res=$res.'reserve_m';
                            //     $x .= '|'.$res;
                            // }
                            // if($gen=='f'){
                            //     $res=$res.'reserve_w';
                            //     $x .= '|'.$res;
                            // }
                           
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
                        foreach (csh_event_23('type_1') as $event_c => $event_ar) {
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
                            $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                            $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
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

                             $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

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
   




}

/* End of file acitivities.php */
/* Location: ./application/controllers/admin/acitivities.php */
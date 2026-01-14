<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Acitivities extends CI_Controller{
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
    function index(){
        $this->input->is_ajax_request() ? $this->__exit_json() : $this->_index_sync();
    }
    function mng_info_sys(){
        $this->input->is_ajax_request() ? $this->_mng_info_sys_async() : $this->_mng_info_sys_sync();
    }
    function notification_fcm(){
        $this->input->is_ajax_request() ? $this->_notification_fcm_async() : $this->_notification_fcm_sync();
    }
    function press_releases(){
        $this->input->is_ajax_request() ? $this->_press_releases_async() : $this->_press_releases_sync();
    }
    function notification_general(){
        $this->input->is_ajax_request() ? $this->_notification_general_async() : $this->_notification_general_sync();
    }
    function verify_player_certificates(){
        $this->input->is_ajax_request() ? $this->__exit_json() : show_404();
        /*$this->input->is_ajax_request() ? $this->_verify_player_certificates_async() : $this->_verify_player_certificates_sync();*/
    }
    function certificate_edit(){
        $this->input->is_ajax_request() ? $this->_certificate_edit_async() : show_404();
    }
    function award_edit(){
        $this->input->is_ajax_request() ? $this->_award_edit_async() : show_404();
    }
    function intrnatnl_medal_winrs(){
        $this->input->is_ajax_request() ? $this->_intrnatnl_medal_winrs_async() : $this->_intrnatnl_medal_winrs_sync();
    }
    function edit_player($player=0){
        $this->input->is_ajax_request() ? $this->__exit_json() : $this->_edit_player_sync($player);
    }
    function winner_certificates(){
        $this->input->is_ajax_request() ? $this->_winner_certificates_async() : show_404();
    }
    function player_qualify_jc2017(){
        $this->input->is_ajax_request() ? $this->_player_qualify_jc2017_async() : show_404();
    }
    function details_nodal_ofcr(){
        $this->input->is_ajax_request() ? $this->_details_nodal_ofcr_async() : show_404();
    }
    function details_organization(){
        $this->input->is_ajax_request() ? $this->_details_organization_async() : show_404();
    }
    function details_player_jc2017(){
        $this->input->is_ajax_request() ? $this->_details_player_jc2017_async() : show_404();
    }
    function pdtl_to_edit_ac2018(){
        $this->input->is_ajax_request() ? $this->_pdtl_to_edit_ac2018_async() : show_404();
    }
    function manage_cluster(){
        $this->input->is_ajax_request() ? $this->__exit_json() : $this->_manage_cluster_sync();
    }
    function mng_report_info_sys(){
        $this->input->is_ajax_request() ? $this->_mng_report_info_sys_async() : $this->_mng_report_info_sys_sync();
    }
    function travel_dtls_report(){
        $this->input->is_ajax_request() ? $this->_travel_plan_report_info_sys_async() : $this->_travel_plan_report_info_sys_sync();
    }  
    function event_wise_dtls_report(){
        $this->input->is_ajax_request() ? $this->_event_wise_report_info_sys_async() : $this->_event_wise_report_info_sys_sync();
    }
  

    function remove_final_submit_by_admin(){
        $this->input->is_ajax_request() ? $this->_remove_final_submit_by_admin_async() : show_404();
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _index_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $header = $footer = $view = array();
        $header['page'] = 'aa_index';
        $footer['page'] = 'aa_index';
        $header['title'] = $this->lang->line('aa_title_index');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/admin-panel.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js'
        );

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);


        if($this->tank_auth->get_admin_access_role()=='mas'){
            $this->load->view('admin_activities/index',$view);
        }else{
            $this->load->view('admin_activities/index',$view);
        }

        

        $this->load->view('admin_activities/footer',$footer);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _mng_info_sys_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $event_id = ce_event_id();

        $header = $footer = $view = array();
        $header['title'] = $this->lang->line('aa_title_mis');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }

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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_judo_cluster_2017',$view);
            $this->load->view('admin_activities/footer',$footer);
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_archery_cluster_2018',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_football_cluster_2018',$view);
            $this->load->view('admin_activities/footer',$footer);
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_band_cluster_2018',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_wrestle_cluster_2018',$view);
            $this->load->view('admin_activities/footer',$footer);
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_band_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_aqua_cc_wp_cluster_2018',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_volleyball_cluster_2018',$view);
            $this->load->view('admin_activities/footer',$footer);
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

                $this->load->view('admin_activities/header',$header);
                $this->load->view('admin_activities/topnavbar_admin',$header);
                $this->load->view('admin_activities/mis_dutymeet_cluster_2018_dog_squad',$view);
                $this->load->view('admin_activities/footer',$footer);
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

                $this->load->view('admin_activities/header',$header);
                $this->load->view('admin_activities/topnavbar_admin',$header);
                $this->load->view('admin_activities/mis_dutymeet_cluster_2018',$view);
                $this->load->view('admin_activities/footer',$footer);
            }
        }else if ($event_id==21) {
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_golf_tournament_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_archery_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_judo_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_wrestle_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_football_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_hockey_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_band_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_commando_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_watersports_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_lawntennis_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_badminton_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_shooting_cluster_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_volleyball_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_aqua_cc_wp_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('admin_activities/footer',$footer);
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_shooting_aipdm_cluster_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('admin_activities/footer',$footer);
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

                $this->load->view('admin_activities/header',$header);
                $this->load->view('admin_activities/topnavbar_admin',$header);
                $this->load->view('admin_activities/mis_dutymeet_cluster_2019_dog_squad',$view);
                //$this->load->view('admin_activities/underprocess',$view);
                $this->load->view('admin_activities/footer',$footer);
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

                $this->load->view('admin_activities/header',$header);
                $this->load->view('admin_activities/topnavbar_admin',$header);
                $this->load->view('admin_activities/mis_dutymeet_cluster_2019',$view);
                //$this->load->view('admin_activities/underprocess',$view);
                $this->load->view('admin_activities/footer',$footer);
            }
        } 
         else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','MIS report is not available for the requested event');
                redirect('mis');
            }

            $header['page'] = $footer['page'] = 'aa_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis',$view);
            $this->load->view('admin_activities/footer',$footer);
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
    /*function _mis_(){
        $json = array("draw"=>$this->input->post('draw'),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"success","msg"=>"Data not available");
        if ($this->tank_auth->is_logged_in_admin()) {
            if (!is_null($parents_str = $this->_db->get_parents())) {
                $students = $this->_db->get_students($parents_str);

                if (count($students['s'])>0) {
                    $ngc_indv  = $this->_db->name_gender_phone_indv($students['s1']);
                    $name_inst = $this->_db->name_inst($students['o1']);
                    $my_sports = $this->_db->my_sports($students['s1']);
                    $email_pwd = $this->_db->emails($students['s1']);

                    $crtf = $this->_db->get_player_verified_certificates_mis($students['s1']);

                    $awrd = $this->_db->get_player_verified_awards_mis($students['s1']);

                    $loop = array();

                    foreach ($students['s'] as $srno => $student) {
                        $SrNo = $this->input->post('start') + $srno + 1;

                        if (!array_key_exists($student,$ngc_indv)) {
                            continue;
                        } else {
                            $s_ngc = $ngc_indv[$student];
                        }

                        $Name    = $s_ngc['n'];

                        $Email   = $email_pwd[$student];

                        $Contact = $s_ngc['c'];

                        if (array_key_exists($student,$my_sports)){
                            $Sport = $my_sports[$student];
                        } else {
                            $Sport = '-';
                        }

                        $Owner   = '';
                        foreach (explode(',', $students['so'][$student]) as $owners) {
                            if (array_key_exists($owners,$name_inst)) {
                                if ($Owner == '') {
                                    $Owner = $name_inst[$owners];
                                } else {
                                    $Owner .= ', '.$name_inst[$owners];
                                }
                            }
                        }

                        $Gender = $s_ngc['g'];

                        if (array_key_exists($student,$crtf)){
                            $Certificates = $crtf[$student];
                        } else {
                            $Certificates = '-';
                        }

                        if (array_key_exists($student,$awrd)){
                            $Awards = $awrd[$student];
                        } else {
                            $Awards = '-';
                        }

                        $Options  =
                        '<div class="dropdown">'
                        .'    <button class="btn btn-default btn-xs dropdown-toggle" type="button" id="MIS_dropdownMenu'.$student.'" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">'
                        .'        Select Option <span class="caret"></span>'
                        .'    </button>'
                        .'    <ul class="dropdown-menu" aria-labelledby="MIS_dropdownMenu'.$student.'">'
                        .'        <li><a target="_blank" href="'.base_url('edit-details/'.$student).'" style="font-size:12px">Edit Profile Details</a></li>'
                        .'        <li role="separator" class="divider"></li>'
                        .'        <li><a href="javascript:void(0);" data-id="'.$student.'" class="add_admin_sprt_crtf" style="font-size:12px">Add Sports Certificate</a></li>'
                        .'        <li><a href="javascript:void(0);" data-id="'.$student.'" class="add_admin_awrd_acld" style="font-size:12px">Add Award</a></li>'
                        .'    </ul>'
                        .'</div>';

                        $loop[] = array(
                            $SrNo,
                            $Name,
                            $Email,
                            $Contact,
                            $Sport,
                            $Owner,
                            $Gender,
                            $Certificates,
                            $Awards,
                            $Options
                        );
                    }

                    $json["draw"] = $this->input->post('draw');
                    $json["recordsTotal"] = $students["recordsTotal"];
                    $json["recordsFiltered"] = $students["recordsFiltered"];
                    $json["data"] = $loop;
                    $json["msg"] = "Data available";
                }
            }
        } else {
            $json["status"] = 'logout';
            $json["msg"] = $this->lang->line('aa_logout');
        }
        $this->__exit_json($json);
    }
    function _mis_add_sports_certificate(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            $this->__exit_json($json);
        }

        $this->load->library('form_validation',null,'fv');

        $this->fv->set_message('required','Enter %s');

        $this->fv->set_rules('plyr_crtf_year','Issuing Year','strip_tags|trim|required|is_natural_no_zero|exact_length[4]|chk_awrd_and_crtf_year_range[add_c]|xss_clean');
        $this->fv->set_rules('plyr_crtf_name','Certificate Name','strip_tags|trim|required|xss_clean');
        $this->fv->set_rules('plyr_crtf_isug_auth_name','Issuing Authority Name','strip_tags|trim|required|xss_clean');
        $this->fv->set_rules('plyr_id','Certificate Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');

        if ( ! $this->fv->run()) {
            $errors = array();
            foreach (array('plyr_crtf_year','plyr_crtf_name','plyr_crtf_isug_auth_name') AS $k => $v) {
                $err = form_error($v,' ',' ');
                if ($v=='plyr_crtf_year' && $err==' Enter Issuing Year ') {
                    $errors['#er_plyr_crtf_year'] = 'Select Issuing Year';
                } else {
                    $errors['#er_'.$v] = $err;
                }
            }
            $json['msg'] = $this->lang->line('aa_fill_corctly');
            $json['data'] = $errors;
            $this->__exit_json($json);
        }

        $this->load->library('user_certificate_verification_lib');

        $player_id = $this->fv->set_value('plyr_id');
        $crtf_year = $this->fv->set_value('plyr_crtf_year');
        $crtf_name = $this->fv->set_value('plyr_crtf_name');
        $crtf_isug_auth_name = $this->fv->set_value('plyr_crtf_isug_auth_name');

        if (is_null($this->_db->get_player_my_parent_in_cluster($player_id,ch_cluster_id()))) {
            $json['msg'] = $this->lang->line('aa_mis_0');
            $this->__exit_json($json);
        }

        $certificate_id = $this->_db->s_certificate_direct_add($player_id,$crtf_year,$crtf_name,$crtf_isug_auth_name);

        $this->_db->s_certificate_verify($certificate_id);

        $this->user_certificate_verification_lib->notify_verifiers($certificate_id,$player_id,ch_cluster_id(),'certificate');

        $data = $this->_db->get_player_verified_certificates_mis($player_id);

        $json['status'] = 'success';
        $json['msg']    = $this->lang->line('aa_mis_1');
        $json['data']   = array_key_exists($player_id,$data) ? $data[$player_id] : '-';

        $this->__exit_json($json);
    }
    function _mis_add_awards_accolades(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            $this->__exit_json($json);
        }

        $this->load->library('form_validation',null,'fv');

        $this->fv->set_message('required','Enter %s');

        $this->fv->set_rules('yr','Issuing Year','strip_tags|trim|required|is_natural_no_zero|exact_length[4]|chk_awrd_and_crtf_year_range[add_a]|xss_clean');
        $this->fv->set_rules('nm','Name of Award','strip_tags|trim|required|xss_clean');
        $this->fv->set_rules('rp','Represented to','strip_tags|trim|required|xss_clean');
        $this->fv->set_rules('ev','Name of the Event','strip_tags|trim|required|xss_clean');
        $this->fv->set_rules('de','Details','strip_tags|trim|required|xss_clean');
        $this->fv->set_rules('plyr_id','Award Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');

        if ( ! $this->fv->run()) {
            $errors = array();
            foreach (array('yr','nm','rp','ev','de') AS $k => $v) {
                $err = form_error($v,' ',' ');
                if ($v=='yr' && $err==' Enter Issuing Year ') {
                    $errors['#er_yr'] = 'Select Issuing Year';
                } else {
                    $errors['#er_'.$v] = $err;
                }
            }
            $json['msg'] = $this->lang->line('aa_fill_corctly');
            $json['data'] = $errors;
            $this->__exit_json($json);
        }

        $this->load->library('user_certificate_verification_lib');

        $player_id = $this->fv->set_value('plyr_id');
        $yr = $this->fv->set_value('yr');
        $nm = $this->fv->set_value('nm');
        $rp = $this->fv->set_value('rp');
        $ev = $this->fv->set_value('ev');
        $de = $this->fv->set_value('de');

        if (is_null($this->_db->get_player_my_parent_in_cluster($player_id,ch_cluster_id()))) {
            $json['msg'] = $this->lang->line('aa_mis_0');
            $this->__exit_json($json);
        }

        $award_id = $this->_db->a_accolades_direct_add($player_id,$yr,$nm,$rp,$ev,$de);

        $this->_db->a_accolades_verify($award_id);

        $this->user_certificate_verification_lib->notify_verifiers($award_id,$player_id,ch_cluster_id(),'award');

        $data = $this->_db->get_player_verified_awards_mis($player_id);

        $json['status'] = 'success';
        $json['msg']    = $this->lang->line('aa_mis_2');
        $json['data']   = array_key_exists($player_id,$data) ? $data[$player_id] : '-';

        $this->__exit_json($json);
    }*/
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _notification_fcm_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $header = $footer = $view = array();
        $header['page'] = 'aa_fcm';
        $footer['page'] = 'aa_fcm';
        $header['title'] = $this->lang->line('aa_title_fcm');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/admin-panel.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/sweetalert2.min.js'
        );

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/fcm',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _notification_fcm_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $this->__exit_json('logout',$this->lang->line('aa_logout'));
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('param1','Notification Title','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('param2','Notification Message','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('param3','Image URL','strip_tags|trim|xss_clean');
        $this->form_validation->set_rules('param4','Webview URL or Second option','strip_tags|trim|xss_clean');
        if ($this->input->post('param4') == 'param4_1') {
            $this->form_validation->set_rules('param5','URL to open','strip_tags|trim|xss_clean');
        } else if ($this->input->post('param4') == 'param4_2') {
            $this->form_validation->set_rules('param6','Browser url','strip_tags|trim|xss_clean');
        }

        $errors = array();

        if (!$this->form_validation->run())
        {
            foreach (array('param1','param2','param3','param4','param5','param6') as $key => $value)
            {
                $errors['#error_'.$value] = form_error($value,' ',' ');
            }

            $this->__exit_json(array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'errors'=>$errors));
        }

        $this->load->helpers('dev_utility_helper');

        $v3 = $this->input->post('param3',TRUE);

        if ($v3 && !valid_image_url($v3)) {
            $errors = array('#error_param1'=>'','#error_param2'=>'','#error_param3'=>$this->lang->line('aa_fcm_0'),'#error_param4'=>'','#error_param5'=>'','#error_param6'=>'');
            $this->__exit_json(array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'errors'=>$errors));
        }

        $v5 = $this->input->post('param5',TRUE);

        if ($v5 && !valid_url($v5)) {
            $errors = array('#error_param1'=>'','#error_param2'=>'','#error_param3'=>'','#error_param4'=>'','#error_param5'=>$this->lang->line('aa_fcm_0'),'#error_param6'=>'');
            $this->__exit_json(array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'errors'=>$errors));
        }

        $title_text   = $this->form_validation->set_value('param1');
        $push_message = $this->form_validation->set_value('param2');
        $image_url    = $this->form_validation->set_value('param3')?$this->form_validation->set_value('param3'):''; //image URL

        $ntype_array  = array();
        $ntype = '';

        if ($this->form_validation->set_value('param4') == 'param4_1') {
            $ntype = 'wv';
            $third_option = $this->form_validation->set_value('param5')?$this->form_validation->set_value('param5'):'';
        } else if ($this->form_validation->set_value('param4') == 'param4_2') {
            $ntype = 'br';
            $third_option = $this->form_validation->set_value('param6')?$this->form_validation->set_value('param6'):'';
        }

        if($this->form_validation->set_value('param5') != "")
        {
            $ntype = 'wv';
        }else{
            $ntype = 'nt';
        }


        $this->db->insert($this->tbl_notf,array(
            'msg_title'          => $title_text,
            'msg_text'           => $push_message,
            'msg_url_image'      => $this->input->post('param3',TRUE),
            'msg_url_clickon'    => $this->input->post('param5',TRUE),
            'msg_type_push'      => '1',
            'sender_user_id'     => $this->tank_auth->get_user_id_admin(),
            'entry_by_user_id'   => $this->tank_auth->get_user_id_admin(),
            'entry_by_user_type' => 'aipscb',
            'recipient_user'     => 0,
            'object_type'        => 'fcm',
            'client'             => 'aipscb'
        ));

        $query = $this->db->query("SELECT fcm_regid FROM ".$this->tbl_fcm." ORDER BY fcm_regid");

        $androidFCM = $this->activities_lib->fcm_template('android',$query->result(), $title_text, $push_message, $ntype, 0, $image_url,  $third_option);

        $query = $this->db->query("SELECT fcm_regid FROM ".$this->tbl_fcm_ios." ORDER BY fcm_regid");

        $iosFCM = $this->activities_lib->fcm_template('ios', $query->result(), $title_text, $push_message, $ntype, 0, $image_url,  $third_option);



        if($androidFCM['processDone'] == 'yes' || $iosFCM['processDone'] == 'yes') {

            $this->__exit_json(array('status'=>'success','msg'=>$this->lang->line('aa_fcm_1'),'extras'=>array_merge($androidFCM['xtra'],$iosFCM['xtra']),'er' => array_merge($androidFCM['eror'],$iosFCM['eror'])));

        } else {
            $this->__exit_json(array('status'=>'error_au','msg'=>$this->lang->line('aa_fcm_2')));            
        }



        
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _press_releases_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $this->load->config('lascot');

        $header = $footer = $view = array();
        $header['page'] = 'aa_prs_rls';
        $footer['page'] = 'aa_prs_rls';
        $header['title'] = $this->lang->line('aa_title_pr');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/plugins/dropzone/4.3.0/dropzone.min.css',
            'assets/css/admin-panel.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/es6-promise.auto.js',
            'assets/js/bootstrap.3.min.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/dropzone/4.3.0/dropzone.min.js'
        );

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/press_releases',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _press_releases_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $this->__exit_json('logout',$this->lang->line('aa_logout'));
        }

        if ('true'===$this->input->get('get',TRUE))               $this->_p_release_file_get();
        else if ('true'===$this->input->get('upload',TRUE))       $this->_p_release_file_upload();
        else if ('true'===$this->input->get('delete',TRUE))       $this->_p_release_file_delete();
        else if ('true'===$this->input->get('inactive',TRUE))     $this->_p_release_file_inactivate();
        else                                                      $this->__exit_json();
    }
    function _p_release_file_get(){
        $Files = $this->db->order_by('file_id','DESC')->get_where($this->tbl_prs_rls,array('for'=>'aipscb'));
        if ($Files->num_rows() > 0) {
            $echo = '';

            foreach ($Files->result() as $table_serial => $doc) {
                $echo .= 
                '<tr class="savedtr" id="savedtr'.$doc->file_id.'">
                <td>'.($table_serial+1).'.</td>
                <td>'.$doc->title.'</td>
                <td><a href="'.base_url('pressdoc?for='.base64_encode($doc->file_id)).'" class="saved" id="saved'.$doc->file_id.'">'.$doc->caption.'</a></td>
                <td>
                <a href="'.base_url('pressdoc?for='.base64_encode($doc->file_id)).'" class="saved_dwld btn btn-xs custom_xs plain_blue" id="saveddwld'.$doc->file_id.'" data-id="'.$doc->file_id.'">Download</a>
                <a href="javascript:void(0)" class="saved_act_inact btn btn-xs custom_xs '.($doc->is_enable == '1' ? 'plain_yellow' : 'plain_green').'" id="savedactinact'.$doc->file_id.'" data-id="'.$doc->file_id.'">'.($doc->is_enable == '1' ? 'Deactivate' : 'Activate').'</a>
                <a href="javascript:void(0)" class="btn btn-xs custom_xs plain_red del_me" data-id="'.$doc->file_id.'">Delete</a>
                </td>
                </tr>';
            }

            $this->__exit_json('success',$echo);
        } else {
            $this->__exit_json('success','<tr><td colspan="4" align="center">'.$this->lang->line('aa_pr_0').'</td></tr>');
        }
    }
    function _p_release_file_upload(){
        $this->load->library('form_validation', NULL, 'FV');

        $title = trim(strip_tags($this->input->post('title',TRUE)));

        if ( ! $this->FV->required($title)) {
            $this->__exit_json('error',$this->lang->line('aa_pr_1'));
        }

        $this->load->config('lascot');

        $this->load->library('upload', array(
            'upload_path'       => 'media/press_release',
            'allowed_types'     => 'pdf|PDF',
            'max_size'          => $this->config->item('max_image_size_for_doc'),
            'encrypt_name'      => TRUE
        ));

        if ( ! $this->upload->do_upload('file'))
        {
            $this->__exit_json('error',$this->upload->display_errors('', ''));
        }

        $data = $this->upload->data();

        $this->db->insert($this->tbl_prs_rls, array(
            'title'      => $title,     
            'path'       => 'media/press_release/',
            'name'       => $data['file_name'],
            'size'       => $data['file_size'],
            'caption'    => $data['orig_name'],
            'type'       => $data['file_ext'],
            'for'        => 'aipscb'
        ));

        $file_id = $this->db->insert_id();
        $doc     = $this->db->where(array('file_id'=>$file_id))->get($this->tbl_prs_rls);

        $view  = '<tr class="savedtr" id="savedtr'.$doc->row('file_id').'">';
        $view .= '<td></td>';
        $view .= '<td>'.$doc->row('title').'</td>';
        $view .= '<td><a href="'.base_url('pressdoc?for='.base64_encode($doc->row('file_id'))).'" class="saved" id="saved'.$doc->row('file_id').'">'.$doc->row('caption').'</a></td>';
        $view .= '<td>';
        $view .= '<a href="'.base_url('pressdoc?for='.base64_encode($doc->row('file_id'))).'" class="saved_dwld btn btn-xs custom_xs plain_blue" id="saveddwld'.$doc->row('file_id').'" data-id="'.$doc->row('file_id').'">Download</a>';
        $view .= '<a href="javascript:void(0)" class="btn btn-xs custom_xs plain_green saved_act_inact" id="savedactinact'.$doc->row('file_id').'" data-id="'.$doc->row('file_id').'"> Activate</a>';
        $view .= '<a href="javascript:void(0)" class="btn btn-xs custom_xs plain_red del_me" data-id="'.$doc->row('file_id').'">Delete</a>';
        $view .= '</td>';
        $view .= '</tr>';

        $this->__exit_json('success',$view);
    }
    function _p_release_file_delete(){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('param1','Document Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');

        if ( ! $this->form_validation->run()) {
            $this->__exit_json();
        }

        /* Deactivated only */
        $where = array('file_id'=>$this->form_validation->set_value('param1'),'for'=>'aipscb','is_enable'=>0);
        $file  = $this->db->select('name,path')->where($where)->get($this->tbl_prs_rls,1);

        if ($file->num_rows() != 1) {
            $this->__exit_json('error','Deactivate the Basic Announcements to delete it.');
        }

        $this->db->where($where)->delete($this->tbl_prs_rls);

        @unlink($file->row('path').'/'.$file->row('name'));

        $this->__exit_json('success',$this->lang->line('aa_pr_4'));
    }
    function _p_release_file_inactivate(){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('param1','Document Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');

        if ( ! $this->form_validation->run()) {
            $this->__exit_json('error',validation_errors(' ',' '));
        }
        $where = array('file_id'=>$this->form_validation->set_value('param1'),'for'=>'aipscb');
        $file  = $this->db->select('file_id,is_enable,title')->where($where)->get($this->tbl_prs_rls,1);

        if ($file->num_rows() == 1) {
            $activate = ($file->row('is_enable') == '1');
            $this->db->where($where)->update($this->tbl_prs_rls,array(
                'is_enable'       => (($activate) ? '0' : '1'),
                'update_datetime' => date($this->date_Ymd_his)
            ));
            if (!$activate) {


               // $Reg = $this->db->query("SELECT fcm_regid FROM ".$this->tbl_fcm." ORDER BY fcm_regid");


                $query = $this->db->query("SELECT fcm_regid FROM ".$this->tbl_fcm." ORDER BY fcm_regid");

                $androidFCM = $this->activities_lib->fcm_template('android',$query->result(), "New Notification", $file->row("title"), "br", 0, "",  base_url('pressdoc?for='.base64_encode($file->row('file_id'))));

                $query = $this->db->query("SELECT fcm_regid FROM ".$this->tbl_fcm_ios." ORDER BY fcm_regid");

                $iosFCM = $this->activities_lib->fcm_template('ios', $query->result(), "New Notification", $file->row("title"), "br", 0, "",  base_url('pressdoc?for='.base64_encode($file->row('file_id'))));



                /*if ($Reg->num_rows() > 0)
                {
                    $data_curl = array(
                        'nid'        => 0,
                        'ntype'      => "br",
                        'title'      => "New Notification",
                        'message'    => $file->row("title"),
                        'imageUrl'   => "",
                        'clickonurl' => base_url('pressdoc?for='.base64_encode($file->row('file_id')))
                    );
                }*/
            }
        }

        $this->__exit_json('success',$this->lang->line($file->row('is_enable') == '1' ? 'aa_pr_2' : 'aa_pr_3'));
    }
    function download_prelease_doc(){
        if ( ! $this->input->get('for')) {
            show_404();
        }

        $id = (int) base64_decode($this->input->get('for'));

        if ( ! ($id && $id>0)) {
            show_404();
        }

        $pDF = $this->db->select('path,name,caption')->where('CAST(file_id as CHAR)=',$id)->get($this->tbl_prs_rls);

        if (!(
            $pDF->num_rows() == 1 && 
            strlen($pDF->row('path')) > 0 && 
            strlen($pDF->row('name')) > 0 && 
            file_exists($pDF->row('path').$pDF->row('name'))
        )) {
            show_404();
        }

        $file_contents = @file_get_contents($pDF->row('path').$pDF->row('name'));

        if ( ! $file_contents) {
            show_404();
        }

        $this->load->helper('download');

        force_download($pDF->row('caption'), $file_contents);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _notification_general_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $header = $footer = $view = array();
        $header['page'] = 'aa_notf_gnrl';
        $footer['page'] = 'aa_notf_gnrl';
        $header['title'] = $this->lang->line('aa_title_ntfgn');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css',
            'assets/plugins/datatable/datatables.min.css',
            'assets/css/admin-panel.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
            'assets/plugins/datatable/datatables.min.js'
        );

        $options_tournament_team = '';
        $options_tournament_indv = '';
        $count_tournament_team = 0;
        $count_tournament_indv = 0;
        $loop = array();

        if (!is_null($parents_str = $this->_db->get_parents())) {
            $name_inst = $this->_db->name_inst($parents_str);

            $_Q_tour = 'SELECT tm_id,tm_name,tm_owner_id,tm_game_type FROM '.$this->tbl_tm_main.' WHERE is_demo = 0 AND CAST(tm_owner_id as CHAR) IN ('.$parents_str.')';
            $tour    = $this->db->query($_Q_tour);

            if ($tour->num_rows() > 0) {
                foreach ($tour->result() as $key_tour => $value_tour) {
                    if ($value_tour->tm_game_type=='team') {
                        $count_tournament_team++;
                        $options_tournament_team .= '<option value="'.$value_tour->tm_id.'">'.$name_inst[$value_tour->tm_owner_id].' - '.$value_tour->tm_name.'</option>';
                    } else {
                        $count_tournament_indv++;
                        $options_tournament_indv .= '<option value="'.$value_tour->tm_id.'">'.$name_inst[$value_tour->tm_owner_id].' - '.$value_tour->tm_name.'</option>';
                    }
                }
            }

            $venues_data  = $this->_db->get_cluster_user();
            $venues_names = $this->_db->name_inst($venues_data['string']);

            foreach ($venues_data['array'] as $pk => $pv) {
                if ($this->tank_auth->is_logged_in_admin() && $this->tank_auth->get_user_id_admin() == $pv) {
                    continue;
                }
                $loop[] = array(
                    "<input type=\"checkbox\" class=\"cList\" value=\"$pv\" />",
                    $venues_names[$pv]
                );
            }
        }

        $view['ref_sports'] = $this->_db->get_sport_list();
        $footer['options_tournament_team'] = $options_tournament_team;
        $footer['options_tournament_indv'] = $options_tournament_indv;
        $view['count_tournament_team'] = $count_tournament_team;
        $view['count_tournament_indv'] = $count_tournament_indv;
        $footer['options_state_cpo'] = json_encode($loop);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/notification_general',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _notification_general_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $this->__exit_json('logout',$this->lang->line('aa_logout'));
        }

        $this->load->library('form_validation', NULL, 'FV');

        $fl = array(
            'PrimaryPLAYER'     => 'Sport',
            'PrimaryTOURNAMENT' => 'Tournament',
            'SendNotification'  => NULL
        );

        $p1 = trim(strip_tags($this->input->post('param1',TRUE)));

        if (!$this->FV->required($p1) || !array_key_exists($p1,$fl)) {
            $this->__exit_json('error',$this->lang->line('aa_ntfgn_0'));
        }

        $p2 = $this->input->post('param2',TRUE);
        $p3 = $this->input->post('param3',TRUE);

        if ($p1 == 'PrimaryPLAYER' && (is_string($p2) || is_string($p3))) {
            $this->__exit_json($this->_get_ng_player_by_sport_v2());
        } else if ($p1 == 'PrimaryTOURNAMENT' && is_array($p2) && count($p2)>0) {
            $this->__exit_json($this->_get_ng_player_by_tournament_v3($p2));
        } else if ($p1 == 'SendNotification') {
            $this->__exit_json($this->_SendNotification_async());
        }

        $this->__exit_json();
    }
    function _get_ng_player_by_sport($sport_id,$gender,$parents=NULL){
        if (!$this->FV->required('param2') && !$this->FV->required('param3')) {
            return array('status'=>'error','msg'=>$this->lang->line('aa_ntfgn_1'));
        }

        if ($sport_id > 0) {
            $Sport_slct = true;
        } else {
            $Sport_slct = false;
            $ref_sports = $this->_db->get_sport_list();
        }

        if ($gender=="male" || $gender=="female") {
            $Gender_slct = true;
        } else {
            $Gender_slct = false;
        }

        $all_data    = $this->_db->get_cluster_player_by_sport($sport_id,$gender,$parents);
        $names_ind   = $this->_db->name_indv($all_data[0]);
        $names_ins   = $this->_db->name_inst($all_data[1]);
        $plyr_par_ar = $all_data[2];
        $plyr_msport = $all_data[3];
        $plyr_gender = $all_data[4];
        $loop        = array();

        if ($Sport_slct && $Gender_slct) {
            foreach ($plyr_par_ar as $player => $parents) {
                $name = '';
                foreach (explode(',', $parents) as $parent) {
                    if ($name == '') {
                        $name = $names_ins[$parent];
                    } else {
                        $name .= ', '.$names_ins[$parent];
                    }
                }
                $loop[] = array(
                    "<input type=\"checkbox\" class=\"cList\" value=\"$player\" />",
                    isset($names_ind[$player]) ? trim($names_ind[$player]) : '-',
                    $name
                );
            }
        } else if (!$Gender_slct && $Sport_slct) {
            foreach ($plyr_par_ar as $player => $parents) {
                $name = '';
                foreach (explode(',', $parents) as $parent) {
                    if ($name == '') {
                        $name = $names_ins[$parent];
                    } else {
                        $name .= ', '.$names_ins[$parent];
                    }
                }
                if (isset($plyr_gender[$player])) {
                    $gender = $plyr_gender[$player] == 1 ? 'Male' : 'Female';
                } else {
                    $gender = "-";
                }
                $loop[] = array(
                    "<input type=\"checkbox\" class=\"cList\" value=\"$player\" />",
                    isset($names_ind[$player]) ? trim($names_ind[$player]) : '-',
                    $gender,
                    $name
                );
            }
        } else if ($Gender_slct && !$Sport_slct) {
            foreach ($plyr_par_ar as $player => $parents) {
                $name = '';
                foreach (explode(',', $parents) as $parent) {
                    if ($name == '') {
                        $name = $names_ins[$parent];
                    } else {
                        $name .= ', '.$names_ins[$parent];
                    }
                }
                if (isset($plyr_msport[$player]) && $plyr_msport[$player] != "") {
                    $sports = "";
                    foreach (explode('|', $plyr_msport[$player]) as $sk => $sv) {
                        if ($sports == "") {
                            $sports = $ref_sports[$sv];
                        } else {
                            $sports .= ", ".$ref_sports[$sv];
                        }
                    }
                } else {
                    $sports = "-";
                }
                $loop[] = array(
                    "<input type=\"checkbox\" class=\"cList\" value=\"$player\" />",
                    isset($names_ind[$player]) ? trim($names_ind[$player]) : '-',
                    $sports,
                    $name
                );
            }
        } else {
            foreach ($plyr_par_ar as $player => $parents) {
                $name = '';
                foreach (explode(',', $parents) as $parent) {
                    if ($name == '') {
                        $name = $names_ins[$parent];
                    } else {
                        $name .= ', '.$names_ins[$parent];
                    }
                }
                if (isset($plyr_gender[$player])) {
                    $gender = $plyr_gender[$player] == 1 ? 'Male' : 'Female';
                } else {
                    $gender = "-";
                }
                if (isset($plyr_msport[$player]) && $plyr_msport[$player] != "") {
                    $sports = "";
                    foreach (explode('|', $plyr_msport[$player]) as $sk => $sv) {
                        if ($sports == "") {
                            $sports = $ref_sports[$sv];
                        } else {
                            $sports .= ", ".$ref_sports[$sv];
                        }
                    }
                } else {
                    $sports = "-";
                }
                $loop[] = array(
                    "<input type=\"checkbox\" class=\"cList\" value=\"$player\" />",
                    isset($names_ind[$player]) ? trim($names_ind[$player]) : '-',
                    $gender,
                    $sports,
                    $name
                );
            }
        }

        if (count($loop) > 0) {
            return array('status'=>'success','msg'=>$loop);
        }

        return array('status'=>'error','msg'=>$this->lang->line('aa_ntfgn_2'));
    }
    function _get_ng_player_by_tournament($tournaments_ids){
        /*
        $this->FV->set_rules('param2[]','Tournament','strip_tags|trim|required|xss_clean');
        if (!$this->FV->run()) {
            return array('status'=>'error','msg'=>validation_errors(' ',' '));
        }
        */

        $tm = array();
        foreach ($tournaments_ids as $key => $value) {
            if ($this->FV->is_natural_no_zero($value) && !in_array($value, $tm)) {
                $tm[] = $value;
            }
        }

        $parents = $this->_db->get_parents(false);

        if (count($tm)>0 && !is_null($parents) && count($parents)>0) {
            $this->db->select('player_id,tm_id,tm_owner_id')->where_in('tm_id',$tm);
            $Players = $this->db->get($this->tbl_tm_gr_prel);

            if ($Players->num_rows() > 0) {

                $player_owner_tournament = $player = $owner = array();
                $break = false;

                foreach ($Players->result() as $kk => $vv) {
                    if (!in_array($vv->tm_owner_id, $parents)) {
                        $break = true;
                        break;
                    }

                    $player_owner_tournament[$vv->player_id][$vv->tm_owner_id][] = $vv->tm_id;

                    if (!in_array($vv->player_id,$player)){
                        $player[]     = $vv->player_id;
                    }
                    if (!in_array($vv->tm_owner_id,$owner)){
                        $owner[]      = $vv->tm_owner_id;
                    }
                }

                if ($break) {
                    return array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'));
                }

                $name_tournmt = $this->_db->name_tm($tm);
                $name_tm_ownr = $this->_db->name_inst($owner);
                $name_tm_plry = $this->_db->name_indv($player);
                $loop         = array();

                foreach ($player_owner_tournament as $p => $ot) {

                    $loop_tm_owner_wise = '';

                    foreach ($ot as $o => $t) {

                        $l_tm = '';

                        foreach ($t as $tm_id) {

                            if ($l_tm == '') {
                                $l_tm = $name_tournmt[$tm_id];
                            } else {
                                $l_tm .= ', '.$name_tournmt[$tm_id];
                            }
                        }

                        if ($loop_tm_owner_wise == '') {
                            $loop_tm_owner_wise  = $name_tm_ownr[$o].' ('.$l_tm.')';
                        } else {
                            $loop_tm_owner_wise .= ', '.$name_tm_ownr[$o].' ('.$l_tm.')';
                        }
                    }

                    $loop[] = array(
                        "<input type=\"checkbox\" class=\"cList\" value=\"$p\" />",
                        $name_tm_plry[$p],
                        $loop_tm_owner_wise
                    );
                }

                if (count($loop) > 0) {
                    return array('status'=>'success','msg'=>$loop);
                }
            }
        }
        return array('status'=>'error','msg'=>$this->lang->line('aa_ntfgn_2'));
    }
    function _SendNotification_async(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        /*
        param1    : Of No Use
        param2    : Notification for Type
        param3[]  : Receiver user List
        param4    : Notification Title
        param4    : Notification Message
        */

        $a = trim(strip_tags($this->input->post('param1',TRUE)));
        $b = trim(strip_tags($this->input->post('param2',TRUE)));
        $c = $this->input->post('param3',TRUE);
        $d = trim(strip_tags($this->input->post('param4',TRUE)));
        $e = trim(strip_tags($this->input->post('param5',TRUE)));
        $fl = array(
            'PrimaryPLAYER'      => '',
            'PrimaryTOURNAMENT'  => '',
            'PrimarySTATE_CPO'   => ''
        );

        if (!$this->FV->required($a) || !$this->FV->required($b) || $a != 'SendNotification' || !array_key_exists($b,$fl)) {
            return $json;
        }

        $not_validated = array();

        if (!$this->FV->required($d)) {
            $not_validated['#er_param4'] = $this->lang->line('aa_ntfgn_3');
        }

        if (!$this->FV->required($e)) {
            $not_validated['#er_param5'] = $this->lang->line('aa_ntfgn_4');
        }

        $_exit = 0;

        foreach (array('#er_param4','#er_param5') as $keyF => $valueF) {
            if ( ! array_key_exists($valueF, $not_validated)) {
                $not_validated[$valueF] = '';
            } else {
                $_exit++;
            }
        }

        $json['data'] = $not_validated;

        if ($_exit) {
            $json['msg'] = $this->lang->line('aa_fill_corctly');
            return $json;
        }

        if (is_array($c) && count($c)>0) {
            $id = array();

            foreach ($c as $kc => $vc) {
                if ($this->FV->is_natural_no_zero($vc) && !in_array($vc,$id)) {
                    $id[] = trim($vc);
                }
            }

            if (count($id)===0) {
                $json['msg'] = $this->lang->line('aa_ntfgn_5');
                return $json;
            }

            $id = trim(implode(',', $id),',');

            $this->db->insert($this->tbl_notf,array(
                'msg_title'          => $d,
                'msg_text'           => $e,
                'msg_type_push'      => '1',
                'sender_user_id'     => $this->tank_auth->get_user_id_admin(),
                'entry_by_user_id'   => $this->tank_auth->get_user_id_admin(),
                'entry_by_user_type' => 'aipscb',
                'recipient_user'     => $id,
                'object_type'        => 'anouncmnt',
                'client'             => 'aipscb'
            ));

            $Reg_Slctd = $this->db->query("SELECT id,fcm_regid FROM ".$this->tbl_fcm." WHERE user_id IN (".$id.") ORDER BY fcm_regid");

            if ($Reg_Slctd->num_rows() > 0) {

                // 'ntype'      => "po",
                /*$data_curl = array(
                    'nid'        => 0,
                    'ntype'      => "nt",
                    'title'      => $d,
                    'message'    => $e,
                    'imageUrl'   => "",
                    'clickonurl' => ""
                );*/

                $this->load->config('cloud',TRUE);
                $this->load->helpers('dev_utility_helper');

                list($chunk_devices, $chunk_ids) = for_fcm_array_assoc_in_chunks($Reg_Slctd->result(),$this->array_chunk,'_');

                foreach ($chunk_devices as $k => $registration_ids) {

                    if (array_key_exists($k,$chunk_ids)) {
                        $dev_userid_str  = implode('|', $chunk_ids[$k]);
                        $tbl_pnotf_track = array('notif_receivers' => $dev_userid_str, 'notf_for' => 'aipscb_cluster');

                        if ($this->db->insert($this->tbl_pnotf_track,$tbl_pnotf_track)) {
                            $nid = $this->db->insert_id();
                        }
                    }

                    //...
                    $androidFCM = $this->activities_lib->fcm_template_direct('android',$registration_ids, $d, $e, "nt", $nid, "",  "");
                    //$this->_fcm($registration_ids,$data_curl);
                }
            }

            /* IOS */

            $Reg_SlctdIos = $this->db->query("SELECT id,fcm_regid FROM ".$this->tbl_fcm_ios." WHERE user_id IN (".$id.") ORDER BY fcm_regid");

            if ($Reg_SlctdIos->num_rows() > 0) {

                $this->load->config('cloud',TRUE);
                $this->load->helpers('dev_utility_helper');

                list($chunk_devicesIos, $chunk_idsIos) = for_fcm_array_assoc_in_chunks($Reg_SlctdIos->result(),$this->array_chunk,'_');

                foreach ($chunk_devicesIos as $kIos => $registration_idsIos) {

                    if (array_key_exists($kIos,$chunk_idsIos)) {
                        $dev_userid_str  = implode('|', $chunk_idsIos[$kIos]);
                        $tbl_pnotf_track = array('notif_receivers' => $dev_userid_str, 'notf_for' => 'aipscb_cluster');

                        if ($this->db->insert($this->tbl_pnotf_track,$tbl_pnotf_track)) {
                            $nid = $this->db->insert_id();
                        }
                    }

                    //...
                    $androidFCM = $this->activities_lib->fcm_template_direct('ios',$registration_idsIos, $d, $e, "nt", $nid, "",  "");
                }
            }
            /* END IOS */ 




            $json['status'] = 'success';
            $json['msg'] = $this->lang->line('aa_ntfgn_6');
            return $json;
        }

        return $json;
    }
    function _get_ng_player_by_sport_v2(){
        $json = array("draw"=>$this->input->post('draw'),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $_POST['sport'] = $this->input->post('param2',true);
        $gender = $this->input->post('param3',true);
        $_POST['gender'] = ($gender=='male'?'m':($gender=='female'?'f':''));
        $_POST['name'] = $this->input->post('param4',true);

        $parents_str = $this->_db->get_parents();

        if ($parents_str) {
            $students = $this->_db->get_students($parents_str);

            if (count($students['s'])>0) {
                $ngc_indv  = $this->_db->name_gender_phone_indv($students['s1']);
                $name_inst = $this->_db->name_inst($students['o1']);
                $my_sports = $this->_db->my_sports($students['s1']);

                $loop = array();

                foreach ($students['s'] as $srno => $student) {
                    $cBox = "<input type=\"checkbox\" class=\"cList\" value=\"$student\" />";

                    if (!array_key_exists($student,$ngc_indv)) {
                        continue;
                    } else {
                        $s_ngc = $ngc_indv[$student];
                    }

                    $Name    = $s_ngc['n'];

                    if (array_key_exists($student,$my_sports)){
                        $Sport = $my_sports[$student];
                    } else {
                        $Sport = '-';
                    }

                    $Owner   = '';
                    foreach (explode(',', $students['so'][$student]) as $owners) {
                        if (array_key_exists($owners,$name_inst)) {
                            if ($Owner == '') {
                                $Owner = $name_inst[$owners];
                            } else {
                                $Owner .= ', '.$name_inst[$owners];
                            }
                        }
                    }

                    $Gender = $s_ngc['g'];

                    $loop[] = array(
                        $cBox,
                        $Name,
                        $Gender,
                        $Sport,
                        $Owner
                    );
                }

                $json["recordsTotal"] = $students["recordsTotal"];
                $json["recordsFiltered"] = $students["recordsFiltered"];
                $json["data"] = $loop;
            }
        }

        return $json;
    }
    function _get_ng_player_by_tournament_v2($tournaments_ids){
        $json = array("draw"=>$this->input->post('draw'),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $tm = array();
        foreach ($tournaments_ids as $key => $value) {
            if ($this->FV->is_natural_no_zero($value) && !in_array($value, $tm)) {
                $tm[] = $value;
            }
        }

        $parents = $this->_db->get_parents(false);

        if ((count($tm)>0) && (!is_null($parents)) && (count($parents)>0)) {
            $this->db->select('1',false)->where_in('tm_id',$tm)->where_in('tm_owner_id',$parents)->group_by('player_id');
            $PlayersAll = $this->db->get($this->tbl_tm_gr_prel);

            if ($PlayersAll->num_rows() > 0) {
                $this->db->select('player_id,GROUP_CONCAT(tm_id,"-",tm_owner_id) as tm_data',false)->where_in('tm_id',$tm)->where_in('tm_owner_id',$parents)->group_by('player_id');
                $Players = $this->db->get($this->tbl_tm_gr_prel,$this->input->post('length'),$this->input->post('start'));
                if ($Players->num_rows() > 0) {
                    $owner = array();
                    $player = array();
                    $tournament = array();
                    $assoc = array();
                    foreach ($Players->result() as $_player) {
                        if (!in_array($_player->player_id,$player)) {
                            $player[] = $_player->player_id;
                        }
                        if (!in_array($_player->player_id,$assoc)) {
                            $assoc[$_player->player_id] = array();
                        }
                        foreach (explode(',', $_player->tm_data) as $tm_owner) {
                            list($tm_id,$tm_owner) = explode('-', $tm_owner);
                            if (!in_array($tm_owner,$owner)) {
                                $owner[] = $tm_owner;
                            }
                            if (!in_array($tm_id,$tournament)) {
                                $tournament[] = $tm_id;
                            }
                            if (!array_key_exists($_player->player_id,$assoc)) {
                                $assoc[$_player->player_id] = array();  
                            }
                            if (!array_key_exists($tm_owner,$assoc[$_player->player_id])) {
                                $assoc[$_player->player_id][$tm_owner] = array();
                            }
                            if (!array_key_exists($tm_id, $assoc[$_player->player_id][$tm_owner])) {
                                $assoc[$_player->player_id][$tm_owner][] = $tm_id;
                            }
                        }
                    }

                    $owners = $this->_db->name_inst($owner);
                    $players = $this->_db->name_indv($player);
                    $tournaments = $this->_db->name_tm($tournament);

                    $loop = array();
                    foreach ($assoc as $key => $value) {
                        $name = array_key_exists($key,$players) ? $players[$key] : '';
                        $owner = '';
                        foreach ($value as $key1 => $value1) {
                            $owner .= array_key_exists($key1,$owners) ? $owners[$key1] : '';
                            $owner .= " (";
                            $tournament = '';
                            foreach ($value1 as $key2 => $value2) {
                                if ($tournament != '') {
                                    $tournament .= ", ";
                                }
                                $tournament .= array_key_exists($value2,$tournaments) ? $tournaments[$value2] : '';
                            }
                            $owner .= $tournament;
                            $owner .= ")";
                        }
                        $loop[] = array(
                            "<input type=\"checkbox\" class=\"cList\" value=\"$key\" />",
                            $name,
                            $owner
                        );
                    }

                    $json["recordsTotal"]=$Players->num_rows();
                    $json["recordsFiltered"]=$PlayersAll->num_rows();
                    $json["data"]=$loop;
                }
            }
        }

        return $json;
    }
    function _get_ng_player_by_tournament_v3($tournaments_ids){
        $json = array("draw"=>$this->input->post('draw'),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

        $game_type = $this->input->post('param3');

        if (!($game_type==='team'||$game_type==='individual')) {
            return $json;
        }

        $tm = array();
        foreach ($tournaments_ids as $key => $value) {
            if ($this->FV->is_natural_no_zero($value) && !in_array($value, $tm)) {
                $tm[] = $value;
            }
        }

        $parents = $this->_db->get_parents(false);

        if ((count($tm)>0) && (!is_null($parents)) && (count($parents)>0)) {
            if ($game_type==='individual') {
                $this->db->select('1',false)->where_in('tm_id',$tm)->where_in('tm_owner_id',$parents)->group_by('player_id');
                $PlayersAll = $this->db->get($this->tbl_tm_gr_prel);

                if ($PlayersAll->num_rows() > 0) {
                    $this->db->select('player_id,GROUP_CONCAT(tm_id,"-",tm_owner_id) as tm_data',false)->where_in('tm_id',$tm)->where_in('tm_owner_id',$parents)->group_by('player_id');
                    $Players = $this->db->get($this->tbl_tm_gr_prel,$this->input->post('length'),$this->input->post('start'));

                    if ($Players->num_rows() > 0) {
                        $players_collection = $Players->result();
                    }
                }
            } else if ($game_type==='team') {
                $this->db->select('1',false)->where_in('a.tm_id',$tm)->where_in('a.tm_owner_id',$parents)->group_by('b.player_userid');
                $this->db->join('(SELECT team_id, player_userid FROM ei_team_player_list) b','a.team_id = b.team_id','INNER');
                $PlayersAll = $this->db->get('tournament_team_rel a');

                if ($PlayersAll->num_rows() > 0) {
                    $this->db->select('b.player_userid as player_id, GROUP_CONCAT(a.tm_id,"-",a.tm_owner_id) AS tm_data',false)->where_in('a.tm_id',$tm)->where_in('a.tm_owner_id',$parents)->group_by('b.player_userid');
                    $this->db->join('(SELECT team_id, player_userid FROM ei_team_player_list) b','a.team_id = b.team_id','INNER');
                    $Players = $this->db->get('tournament_team_rel a',$this->input->post('length'),$this->input->post('start'));

                    if ($Players->num_rows() > 0) {
                        $players_collection = $Players->result();
                    }
                }
            }
        }

        if (isset($players_collection)) {
            $owner = array();
            $player = array();
            $tournament = array();
            $assoc = array();
            foreach ($players_collection as $_player) {
                if (!in_array($_player->player_id,$player)) {
                    $player[] = $_player->player_id;
                }
                if (!in_array($_player->player_id,$assoc)) {
                    $assoc[$_player->player_id] = array();
                }
                foreach (explode(',', $_player->tm_data) as $tm_owner) {
                    list($tm_id,$tm_owner) = explode('-', $tm_owner);
                    if (!in_array($tm_owner,$owner)) {
                        $owner[] = $tm_owner;
                    }
                    if (!in_array($tm_id,$tournament)) {
                        $tournament[] = $tm_id;
                    }
                    if (!array_key_exists($_player->player_id,$assoc)) {
                        $assoc[$_player->player_id] = array();  
                    }
                    if (!array_key_exists($tm_owner,$assoc[$_player->player_id])) {
                        $assoc[$_player->player_id][$tm_owner] = array();
                    }
                    if (!array_key_exists($tm_id, $assoc[$_player->player_id][$tm_owner])) {
                        $assoc[$_player->player_id][$tm_owner][] = $tm_id;
                    }
                }
            }

            $owners = $this->_db->name_inst($owner);
            $players = $this->_db->name_indv($player);
            $tournaments = $this->_db->name_tm($tournament);

            $loop = array();
            foreach ($assoc as $key => $value) {
                $name = array_key_exists($key,$players) ? $players[$key] : '';
                $owner = '';
                foreach ($value as $key1 => $value1) {
                    $owner .= array_key_exists($key1,$owners) ? $owners[$key1] : '';
                    $owner .= " (";
                    $tournament = '';
                    foreach ($value1 as $key2 => $value2) {
                        if ($tournament != '') {
                            $tournament .= ", ";
                        }
                        $tournament .= array_key_exists($value2,$tournaments) ? $tournaments[$value2] : '';
                    }
                    $owner .= $tournament;
                    $owner .= ")";
                }
                $loop[] = array(
                    "<input type=\"checkbox\" class=\"cList\" value=\"$key\" />",
                    $name,
                    $owner
                );
            }

            $json["recordsTotal"]=$Players->num_rows();
            $json["recordsFiltered"]=$PlayersAll->num_rows();
            $json["data"]=$loop;
        }

        return $json;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    /*function _verify_player_certificates_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $header = $footer = $view = array();
        $header['page'] = 'aa_vrf_crtf';
        $footer['page'] = 'aa_vrf_crtf';
        $header['title'] = $this->lang->line('aa_title_cvrf');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/datatable/datatables.min.css',
            'assets/css/admin-panel.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
        );
        $footer['javascript'] = array(
            'assets/js/es6-promise.auto.js',
            'assets/js/bootstrap.3.min.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/datatable/datatables.min.js'
        );

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/verify_certificate',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _verify_player_certificates_async(){
        $action = $this->input->get('action');

        if ($action==='fetch-certificate') {
            $json = $this->_vcrtf_fetch_certificate();
        } else if ($action==='verify-certificate') {
            $json = $this->_vcrtf_verify_certificate();
        } else if ($action==='fetch-award') {
            $json = $this->_vcrtf_fetch_award();
        } else if ($action==='verify-award') {
            $json = $this->_vcrtf_verify_award();
        } else {
            $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());
        }

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
        }

        $this->__exit_json($json);
    }

    function _vcrtf_fetch_certificate(){
        $requests = $this->_db->get_certf_verifc_req_list();
        if (is_array($requests['data'])) {
            $players = array();
            foreach ($requests['data'] as $req) {
                if (!in_array($req->user_id,$players)) {
                    $players[] = $req->user_id;
                }
            }
            $venues_data = $this->_db->get_cluster_user();

            $players_name = $this->_db->name_indv($players);
            $venues_names = $this->_db->name_inst($venues_data['string']);

            $loop = array();
            foreach ($requests['data'] as $req_no => $req) {
                $SrNo = $this->input->post('start') + $req_no + 1;
                $Name = isset($players_name[$req->user_id]) ? '<a href="javascript:void(0)" data-pdtl-id="'.$req->user_id.'">'.$players_name[$req->user_id].'</a>' : '';
                $C_year = '<div id="tr_c_yr_'.$req->certificate_id.'">'.$req->certificate_year.'</div>';
                $C_name = '<div id="tr_c_nm_'.$req->certificate_id.'">'.$req->certificate_name.'</div>';
                $C_name_auth = '<div id="tr_c_ia_'.$req->certificate_id.'">'.$req->issuing_authority_name.'</div>';
                if ($req->verified==2) {
                    if ($this->tank_auth->get_user_id_admin() == $req->verified_by_user_id) {
                        $Notf  = 'Verified by You on';
                    } else {
                        $Notf  = 'Verified by ';
                        $Notf .= isset($venues_names[$req->verified_by_user_id])?$venues_names[$req->verified_by_user_id]:'Other Member';
                        $Notf .= ' on';
                    }
                    $Notf .= strtotime($req->update_datetime)?'<br/>'.date('d M, Y h:i a',strtotime($req->update_datetime)):'';
                } else if ($req->verified==1) {
                    $Notf = '-';
                }
                $Action  = '<button class="btn btn-xs custom_xs plain_blue edit" data-id="'.$req->certificate_id.'"> Edit Certificate </button>';
                if ($req->verified==1) {
                    $Action .= '<button class="btn btn-xs custom_xs plain_yellow verify" data-id="'.$req->certificate_id.'"> Verify Certificate </button>';
                }
                $loop[] = array(
                    $SrNo,
                    $Name,
                    $C_year,
                    $C_name,
                    $C_name_auth,
                    $Notf,
                    $Action
                );
            }
            return array("draw"=>$this->input->post('draw'),"recordsTotal"=>$requests["recordsTotal"],"recordsFiltered"=>$requests["recordsFiltered"],"data"=>$loop);
        }
        return array("draw"=>$this->input->post('draw'),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
    }
    function _vcrtf_verify_certificate(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        $this->load->library('form_validation',null,'fv');

        $certificate_id = $this->input->post('param1',TRUE);

        if (!$this->fv->required($certificate_id) || !$this->fv->is_natural_no_zero($certificate_id)) {
            return $json;
        }

        if (is_null($certificate = $this->_db->get_certificate_data($certificate_id,'verified'))) {
            return $json;
        }

        if ($certificate->verified == 2) {
            $json['msg'] = $this->lang->line('aa_cvrf_0');
            return $json;
        } else if ($certificate->verified == 0) {
            $json['msg'] = $this->lang->line('aa_cvrf_2');
            return $json;
        }

        $verify = $this->_db->s_certificate_verify($certificate_id);

        $return_data = array(date('d M, Y h:i a',strtotime($verify['update_datetime'])));

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('aa_cvrf_1');
        $json['data'] = $return_data;
        return $json;
    }
    function _vcrtf_fetch_award(){
        $requests = $this->_db->get_award_verifc_req_list();
        if (is_array($requests['data'])) {
            $players = array();
            foreach ($requests['data'] as $req) {
                if (!in_array($req->user_id,$players)) {
                    $players[] = $req->user_id;
                }
            }
            $venues_data = $this->_db->get_cluster_user();

            $players_name = $this->_db->name_indv($players);
            $venues_names = $this->_db->name_inst($venues_data['string']);

            $loop = array();
            foreach ($requests['data'] as $req_no => $req) {
                $SrNo = $this->input->post('start') + $req_no + 1;
                $Name = isset($players_name[$req->user_id]) ? '<a href="javascript:void(0)" data-pdtl-id="'.$req->user_id.'">'.$players_name[$req->user_id].'</a>' : '';
                $C_year = '<div id="tr_a_yr_'.$req->award_id.'">'.$req->award_year.'</div>';
                $C_name = '<div id="tr_a_nm_'.$req->award_id.'">'.$req->award_name.'</div>';
                $C_represented = '<div id="tr_a_rp_'.$req->award_id.'">'.$req->award_represented.'</div>';
                $C_name_event = '<div id="tr_a_ne_'.$req->award_id.'">'.$req->award_event_name.'</div>';
                $C_desc = '<div id="tr_a_de_'.$req->award_id.'">'.$req->award_desc.'</div>';
                if ($req->verified==2) {
                    if ($this->tank_auth->get_user_id_admin() == $req->verified_by_user_id) {
                        $Notf  = 'Verified by You on';
                    } else {
                        $Notf  = 'Verified by ';
                        $Notf .= isset($venues_names[$req->verified_by_user_id])?$venues_names[$req->verified_by_user_id]:'Other Member';
                        $Notf .= ' on';
                    }
                    $Notf .= strtotime($req->update_datetime)?'<br/>'.date('d M, Y h:i a',strtotime($req->update_datetime)):'';
                } else if ($req->verified==1) {
                    $Notf = '-';
                }
                $Action  = '<button class="btn btn-xs custom_xs plain_blue edit_award" data-id="'.$req->award_id.'"> Edit Award </button>';
                if ($req->verified==1) {
                    $Action .= '<button class="btn btn-xs custom_xs plain_yellow verify_award" data-id="'.$req->award_id.'"> Verify Award </button>';
                }
                $loop[] = array(
                    $SrNo,
                    $Name,
                    $C_year,
                    $C_name,
                    $C_represented,
                    $C_name_event,
                    $C_desc,
                    $Notf,
                    $Action
                );
            }
            return array("draw"=>$this->input->post('draw'),"recordsTotal"=>$requests["recordsTotal"],"recordsFiltered"=>$requests["recordsFiltered"],"data"=>$loop);
        }
        return array("draw"=>$this->input->post('draw'),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
    }
    function _vcrtf_verify_award(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        $this->load->library('form_validation',null,'fv');

        $award_id = $this->input->post('param1',TRUE);

        if (!$this->fv->required($award_id) || !$this->fv->is_natural_no_zero($award_id)) {
            return $json;
        }

        if (is_null($award = $this->_db->get_award_data($award_id,'verified'))) {
            return $json;
        }

        if ($award->verified == 2) {
            $json['msg'] = $this->lang->line('aa_cvrf_3');
            return $json;
        } else if ($award->verified == 0) {
            $json['msg'] = $this->lang->line('aa_cvrf_2');
            return $json;
        }

        $verify = $this->_db->a_accolades_verify($award_id);

        $return_data = array(date('d M, Y h:i a',strtotime($verify['update_datetime'])));

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('aa_cvrf_4');
        $json['data'] = $return_data;
        return $json;
    }*/
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _certificate_edit_async(){
        if ($this->tank_auth->is_logged_in_admin()) {
            $action = $this->input->get('action');

            if ($action==='fetch') {
                $json = $this->_edit_crtf_fetch();
            } else if ($action==='update') {
                $json = $this->_edit_crtf_update();
            } else {
                $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());
            }
            $this->__exit_json($json);
        } else {
            $this->__exit_json('logout',$this->lang->line('aa_logout'));
        }
        $this->__exit_json();
    }

    function _edit_crtf_fetch(){
        $this->load->library('form_validation');

        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());
        $certificate_id = $this->input->post('param1',TRUE);

        if ($this->form_validation->required($certificate_id) && $this->form_validation->is_natural_no_zero($certificate_id)) {
            if (!is_null($data = $this->_db->get_certificate_data($certificate_id,'certificate_year,certificate_name,issuing_authority_name,user_id'))) {
                if (!is_null($this->_db->get_player_my_parent_in_cluster($data->user_id,ch_cluster_id()))) {
                    $json['status'] = 'success';
                    $json['msg'] = '';
                    $json['data'] = array(
                        $data->certificate_year,
                        $data->certificate_name,
                        $data->issuing_authority_name
                    );
                } else {
                    $json['msg'] = $this->lang->line('aa_ce_f_0');
                }
            }
        }

        return $json;
    }
    function _edit_crtf_update(){
        $this->load->library('form_validation');

        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        $this->form_validation->set_message('required','Enter %s');

        $this->form_validation->set_rules('edit_crtf','Certificate data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('edit_crtf_year','Issuing Year','strip_tags|trim|required|is_natural_no_zero|exact_length[4]|chk_awrd_and_crtf_year_range[edit_c]|xss_clean');
        $this->form_validation->set_rules('edit_crtf_name','Certificate Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('edit_crtf_name_auth','Issuing Authority Name','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $errors = array();
            foreach (array('edit_crtf_year','edit_crtf_name','edit_crtf_name_auth') AS $k => $v) {
                $err = form_error($v,' ',' ');
                if ($k=='edit_crtf_year'&&$err==' Enter Issuing Year ') {
                    $errors['#er_edit_crtf_year'] = ' Select Issuing Year ';
                } else {
                    $errors['#er_'.$v] = $err;
                }
            }
            $json['msg'] = $this->lang->line('aa_fill_corctly');
            $json['data'] = $errors;
            return $json;
        }

        $certificate_id = $this->form_validation->set_value('edit_crtf');
        $certificate_year = $this->form_validation->set_value('edit_crtf_year');
        $certificate_name = $this->form_validation->set_value('edit_crtf_name');
        $certificate_name_auth = $this->form_validation->set_value('edit_crtf_name_auth');

        if (is_null($data = $this->_db->get_certificate_data($certificate_id,'user_id'))) {
            return $json;
        }

        if (is_null($this->_db->get_player_my_parent_in_cluster($data->user_id,ch_cluster_id()))) {
            $json['msg'] = $this->lang->line('aa_ce_f_0');
            return $json;
        }

        $data_wh = array('certificate_id'=>$certificate_id,'user_id'=>$data->user_id);
        $data_ar = array(
            'certificate_year'=>$certificate_year,
            'certificate_name'=>$certificate_name,
            'issuing_authority_name'=>$certificate_name_auth,
            'update_datetime'=>date($this->date_Ymd_his)
        );

        $this->db->where($data_wh)->update($this->tbl_certif,$data_ar);

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('aa_ce_f_1');
        $json['data'] = array(
            $certificate_id,
            $certificate_year,
            $certificate_name,
            $certificate_name_auth
        );

        return $json;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _award_edit_async(){
        if ($this->tank_auth->is_logged_in_admin()) {
            $action = $this->input->get('action');

            if ($action==='fetch') {
                $json = $this->_edit_awrd_fetch();
            } else if ($action==='update') {
                $json = $this->_edit_awrd_update();
            } else {
                $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());
            }
            $this->__exit_json($json);
        } else {
            $this->__exit_json('logout',$this->lang->line('aa_logout'));
        }
        $this->__exit_json();
    }

    function _edit_awrd_fetch(){
        $this->load->library('form_validation');

        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());
        $award_id = $this->input->post('param1',TRUE);

        if ($this->form_validation->required($award_id) && $this->form_validation->is_natural_no_zero($award_id)) {
            if (!is_null($data = $this->_db->get_award_data($award_id,'award_year,award_name,award_represented,award_event_name,award_desc,user_id'))) {
                if (!is_null($this->_db->get_player_my_parent_in_cluster($data->user_id,ch_cluster_id()))) {
                    $json['status'] = 'success';
                    $json['msg'] = '';
                    $json['data'] = array(
                        $data->award_year,
                        $data->award_name,
                        $data->award_represented,
                        $data->award_event_name,
                        $data->award_desc
                    );
                } else {
                    $json['msg'] = $this->lang->line('aa_ce_f_0');
                }
            }
        }

        return $json;
    }
    function _edit_awrd_update(){
        $this->load->library('form_validation');

        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        $this->form_validation->set_message('required','Enter %s');

        $this->form_validation->set_rules('edit_awrd_id','Award data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('edit_awrd_year','Issuing Year','strip_tags|trim|required|is_natural_no_zero|exact_length[4]|chk_awrd_and_crtf_year_range[edit_a]|xss_clean');
        $this->form_validation->set_rules('edit_awrd_name','Name of Award','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('edit_awrd_represented','Represented','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('edit_awrd_name_of_event','Name of Event','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('edit_awrd_description','Details','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()) {
            $errors = array();
            foreach (array('edit_awrd_year','edit_awrd_name','edit_awrd_represented','edit_awrd_name_of_event','edit_awrd_description') AS $k => $v) {
                $err = form_error($v,' ',' ');
                if ($k=='edit_awrd_year'&&$err==' Enter Issuing Year ') {
                    $errors['#er_edit_awrd_year'] = ' Select Issuing Year ';
                } else {
                    $errors['#er_'.$v] = $err;
                }
            }
            $json['msg'] = $this->lang->line('aa_fill_corctly');
            $json['data'] = $errors;
            return $json;
        }

        $awrd_id = $this->form_validation->set_value('edit_awrd_id');
        $awrd_year = $this->form_validation->set_value('edit_awrd_year');
        $awrd_name = $this->form_validation->set_value('edit_awrd_name');
        $awrd_represented = $this->form_validation->set_value('edit_awrd_represented');
        $awrd_name_of_event = $this->form_validation->set_value('edit_awrd_name_of_event');
        $awrd_description = $this->form_validation->set_value('edit_awrd_description');

        if (is_null($data = $this->_db->get_award_data($awrd_id,'user_id'))) {
            return $json;
        }

        if (is_null($this->_db->get_player_my_parent_in_cluster($data->user_id,ch_cluster_id()))) {
            $json['msg'] = $this->lang->line('aa_ae_f_1');
            return $json;
        }

        $data_wh = array('award_id'=>$awrd_id,'user_id'=>$data->user_id);
        $data_ar = array(
            'award_year'=>$awrd_year,
            'award_name'=>$awrd_name,
            'award_represented'=>$awrd_represented,
            'award_event_name'=>$awrd_name_of_event,
            'award_desc'=>$awrd_description,
            'update_datetime'=>date($this->date_Ymd_his)
        );

        $this->db->where($data_wh)->update($this->tbl_award,$data_ar);

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('aa_ae_f_2');
        $json['data'] = array(
            $awrd_id,
            $awrd_year,
            $awrd_name,
            $awrd_represented,
            $awrd_name_of_event,
            $awrd_description
        );

        return $json;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _intrnatnl_medal_winrs_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $this->load->helpers('dev_utility_helper');
        $header = $footer = $view = array();
        $header['page'] = 'i_medal_w';
        $footer['page'] = 'i_medal_w';
        $header['title'] = $this->lang->line('aa_title_imw');
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/css/font-awesome.min.css',
            'assets/plugins/chosen/_v1.8.3/chosen.min.css',
            'assets/plugins/datatable/datatables.min.css',
            'assets/plugins/datatable/buttons.dataTables.min.css',
            'assets/plugins/dropzone/4.3.0/dropzone.min.css',
            'assets/plugins/fancybox-2.1.7/source/jquery.fancybox.css',
            'assets/plugins/summernote/summernote.css',
            'assets/plugins/cropper/2.3.4/cropper.css',
            'assets/css/admin-panel.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
        );
        $footer['javascript'] = array(
            'assets/js/es6-promise.auto.js',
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
            'assets/plugins/dropzone/4.3.0/dropzone.min.js',
            'assets/plugins/fancybox-2.1.7/source/jquery.fancybox.js',
            'assets/plugins/summernote/summernote.min.js',
            'assets/plugins/cropper/2.3.4/cropper.js',
            'assets/js/pages/imw_dsp_img.js'
        );
        $view['sports'] = $this->_db->get_sport_list();

        $owners_htm = '';
        $owners_ary = array();

        if (!is_null($parents = $this->_db->get_cluster_user())) {
            $cluster_role = $this->_db->get_cluster_user_role_name();
            foreach ($this->_db->name_inst($parents['string']) as $id => $name) {
                if (isset($cluster_role[$id])) {
                    $owners_htm .= '<option value="'.$id.'">'.$name.' ('.$cluster_role[$id].')</option>';
                } else {
                    $owners_htm .= '<option value="'.$id.'">'.$name.'</option>';
                }
                $owners_ary[$id] = $name;
            }
        }

        $imw_list = $this->_db->imw_showcased_admin();

        $student = implode(',', $imw_list['players']);
        $students = trim($student,',');

        $venues = $students=='' ? array() : $this->_db->get_player_my_parent_in_cluster_only($students,ch_cluster_id());
        $sports = $students=='' ? array() : $this->_db->my_sports($students);
        $emails = $students=='' ? array() : $this->_db->emails($students);
        $phones = $students=='' ? array() : $this->_db->phone_indv($students);
        $genders= $students=='' ? array() : $this->_db->genders($students);

        $loop  = array();
        $loops = 0;

        foreach ($imw_list['data'] as $imw_user => $imw_udata) {
            $loop[] = array(
                (++$loops),
                ($imw_udata[0]),
                ($imw_user),
                ($imw_udata[1]),
                ($imw_udata[2]),
                ($imw_udata[3]),
                (isset($emails[$imw_udata[0]]) ? $emails[$imw_udata[0]] : ''),
                (isset($phones[$imw_udata[0]]) ? $phones[$imw_udata[0]] : ''),
                (isset($genders[$imw_udata[0]]) ? $genders[$imw_udata[0]] : ''),
                (isset($sports[$imw_udata[0]]) ? $sports[$imw_udata[0]] : ''),
                (isset($venues[$imw_udata[0]]) ? $venues[$imw_udata[0]] : ''),
                htmlspecialchars_decode_for_d_table_print($imw_udata[4]),
                ($imw_udata[5]==1)
            );
        }

        $view['owners_htm']     = $owners_htm;
        $footer['owners_ary']   = json_encode($owners_ary);
        $footer['sports_ary']   = json_encode($view['sports']);
        $footer['imw_list_ary'] = json_encode($loop);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/intrnatnl_medal_winrs',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
    function _intrnatnl_medal_winrs_async(){
        $action = $this->input->get('action',TRUE);

        if ($action==='enlist') {
            $json = $this->_imw_enlist();
        } else if ($action==='fetch') {
            $json = $this->_imw_fetch();
        } else if ($action==='update-name') {
            $json = $this->_imw_update_name();
        } else if ($action==='update-picture') {
            $json = $this->_imw_update_picture();
        } else if ($action==='certificate-fetch') {
            $json = $this->_imw_certificate_fetch();
        } else if ($action==='certificate-save') {
            $json = $this->_imw_certificate_save();
        } else if ($action==='update-sport') {
            $json = $this->_imw_update_sport();
        } else if ($action==='showcase') {
            $json = $this->_imw_showcase();
        } else if ($action==='my-certificates') {
            $json = $this->_imw_my_certificates();
        } else if ($action==='custom-entry') {
            $json = $this->_imw_custom_entry();
        } else if ($action==='pick-allsport-picture') {
            $json = $this->_imw_pick_allsport_picture();
        } else {
            $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());
        }
        $this->__exit_json($json);
    }

    function _imw_enlist(){
        $json   = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation');

        $player = $this->input->post('param1',TRUE);

        if ($this->form_validation->required($player) && $this->form_validation->is_natural_no_zero($player)) {
            $winner = $this->db->select('winner_id,disp_sport')->get_where($this->tbl_showcased,array('user_id'=>$player),1);
            $disp_name = allsport_profile_name($player);

            if ($winner->num_rows() == 0) {
                $disp_sport = $this->_db->get_player_main_sport($player);

                $data = array(
                    'user_id' => $player,
                    'actor_id' => $this->tank_auth->get_user_id_admin(),
                    'disp_name' => $disp_name,
                    'disp_sport' => $disp_sport
                );

                $this->db->insert($this->tbl_showcased,$data);
                /* ??? */
                $winner_id = $this->db->insert_id();
            } else {
                /* ??? */
                $winner_id = $winner->row('winner_id');
                $disp_sport = $winner->row('disp_sport');
            }

            $email = $this->_db->emails($player);
            $my_email = isset($email[$player]) ? $email[$player] : '-';
            $phone = $this->_db->phone_indv($player);
            $my_phone = isset($phone[$player]) ? $phone[$player] : '-';
            $gender = $this->_db->genders($player);
            $my_gender = isset($gender[$player]) ? $gender[$player] : '-';

            $sports = $this->_db->my_sports($player);
            $my_sports = isset($sports[$player]) ? $sports[$player] : '-';

            $venues = $this->_db->get_player_my_parent_in_cluster_only($player,ch_cluster_id());
            $my_venue = isset($venues[$player]) ? $venues[$player] : '-';

            $json['status'] = 'success';
            $json['msg'] = $this->lang->line('aa_imw_1');
            $json['data'][] = $player;
            $json['data'][] = $winner_id;
            $json['data'][] = $disp_name;
            $json['data'][] = (!is_null($disp_sport) && strlen($disp_sport) > 0 ? $disp_sport : '');
            $json['data'][] = $my_email;
            $json['data'][] = $my_phone;
            $json['data'][] = $my_gender;
            $json['data'][] = $my_sports;
            $json['data'][] = $my_venue;
        }

        return $json;
    }
    function _imw_fetch(){
        $json = array("draw"=>$this->input->post('draw'),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"success","msg"=>"Data not available");
        if ($this->tank_auth->is_logged_in_admin()) {
            $parents  = $this->_db->get_parents();
            $students = $this->_db->get_students($parents,',',TRUE);

            if (count($students['s'])>0) {
                $ngc_indv   = $this->_db->name_gender_phone_indv($students['s1']);
                $name_inst  = $this->_db->name_inst($students['o1']);
                $my_sports  = $this->_db->my_sports($students['s1']);
                $email_only = $this->_db->emails($students['s1']);
                $alsp_url   = $this->config->item('alsprt_url');

                $loop = array();

                foreach ($students['s'] as $student) {
                    if (!array_key_exists($student,$ngc_indv)) {
                        continue;
                    } else {
                        $s_ngc = $ngc_indv[$student];
                    }

                    $Name = $s_ngc['n'];

                    $checkbox = '<input type="checkbox" class="drop_in_list" value="'.$student.'" />';

                    $Email = $email_only[$student];

                    $Contact = $s_ngc['c'];

                    if (array_key_exists($student,$my_sports)){
                        $Sport = $my_sports[$student];
                    } else {
                        $Sport = '-';
                    }

                    $Owner   = '';
                    foreach (explode(',', $students['so'][$student]) as $owners) {
                        if (array_key_exists($owners,$name_inst)) {
                            if ($Owner == '') {
                                $Owner = $name_inst[$owners];
                            } else {
                                $Owner .= ', <br/>'.$name_inst[$owners];
                            }
                        }
                    }

                    $Gender = $s_ngc['g'];

                    $loop[] = array(
                        $checkbox,
                        $Name,
                        $Email,
                        $Contact,
                        $Sport,
                        $Owner,
                        $Gender
                    );
                }

                $json["recordsTotal"]=$students["recordsTotal"];
                $json["recordsFiltered"]=$students["recordsFiltered"];
                $json["data"]=$loop;
                $json["msg"]="Data available";
            }
        } else {
            $json["status"]="logout";
            $json["msg"]=$this->lang->line('aa_logout');
        }
        return $json;
    }
    function _imw_update_name(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation',null,'fv');

        $this->fv->set_message('required','Enter %s.');
        $this->fv->set_rules('plyr_id','Player Name Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->fv->set_rules('plyr_name','Player Name','strip_tags|trim|required|xss_clean');

        if ( ! $this->fv->run()) {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $winr_id = $this->fv->set_value('plyr_id');
        $plyr_name = $this->fv->set_value('plyr_name');

        $wh = array('winner_id'=>$winr_id);

        $uid = $this->db->select('1',false)->get_where($this->tbl_showcased,$wh,1);

        if ($uid->num_rows() != 1) {
            return $json;
        }

        $this->db->where($wh)->update($this->tbl_showcased,array('disp_name'=>$plyr_name));

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('aa_imw_5');
        $json['data'][] = $winr_id;
        $json['data'][] = $plyr_name;

        return $json;
    }
    function _imw_update_picture(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $winner_id = $this->input->post('for');

        if ($winner_id && $winner_id > 0) {
            $config['upload_path']   = $this->config->item('imw_img_upload_path');
            $config['allowed_types'] = $this->config->item('imw_img_allowed_types');
            $config['max_size']      = $this->config->item('max_image_size');
            $config['max_width']     = $this->config->item('imw_img_max_width');
            $config['max_height']    = $this->config->item('imw_img_max_height');

            $config['file_name']     = 'Student_'.$winner_id;
            $config['overwrite']     = TRUE;

            $this->load->library('upload', $config);

            if ( ! $this->upload->do_upload('file')) {
                $json['msg'] = $this->upload->display_errors();
            } else {
                $data = $this->upload->data();

                $this->_db->imw_update_display_image($winner_id,$data['file_name']);

                $virtual = $this->db->select('1',false)->get_where($this->tbl_showcased,array('winner_id'=>$winner_id,'user_id'=>0),1);

                $json['status'] = 'success';
                $json['msg'] = $this->lang->line('aa_imw_0');
                $json['data'] = array();
                $json['data'][] = $winner_id;
                $json['data'][] = base_url($this->config->item('imw_img_upload_path').'/'.$data['file_name']);
                $json['data'][] = ($virtual->num_rows()==1) ? 'v' : 'n';
            }
        }

        return $json;
    }
    function _imw_certificate_fetch(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>'');

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation',null,'fv');

        $player = $this->input->post('param1',TRUE);

        if ((!$this->fv->required($player)) || (!$this->fv->is_natural_no_zero($player))) {
            return $json;
        }

        $wh_u = array('winner_id'=>$player);
        $winr = $this->db->select('user_id,certif_loaded,certif_content')->get_where($this->tbl_showcased,$wh_u,1);

        if ($winr->num_rows() != 1) {
            return $json;
        }

        if (($winr->row('certif_loaded') == 0)) {
            $winner_user_id = $winr->row('user_id');
            if (!is_null($list = $this->_db->get_player_verified_certificates($winner_user_id))) {
                $certificates = '';
                foreach ($list as $certificate) {
                    $certificates .= '<p>'.$certificate->certificate_name.', '.$certificate->certificate_year.' - '.$certificate->issuing_authority_name.'.</p>';
                }
                $json['data'] = $certificates;
            }
        } else {
            $json['data'] = $winr->row('certif_content');
        }

        $json['msg'] = '';
        $json['status'] = 'success';

        return $json;
    }
    function _imw_certificate_save(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        if (isset($_POST) && isset($_POST['param1']) && isset($_POST['param2'])) {
            $player = $_POST['param1'];
            $c_html = $_POST['param2'];

            $this->load->library('form_validation',null,'fv');

            if ($this->fv->required($player) && $this->fv->is_natural_no_zero($player) && $this->fv->required($c_html) && is_string($c_html)) {
                $c_html = trim($c_html);
                $c_html = htmlspecialchars($c_html);

                $imw_data = $this->db->select('user_id')->get_where($this->tbl_showcased,array('winner_id'=>$player),1);

                if ($imw_data->num_rows() != 1) {
                    return $json;
                }

                if (($imw_data->row('user_id')>0) && (is_null($this->_db->get_player_my_parent_in_cluster($imw_data->row('user_id'),ch_cluster_id())))) {
                    return $json;
                }

                $cetf_wh = array('winner_id' => $player);
                $cetf_data = array('certif_loaded' => 1,'certif_content' => $c_html);

                $this->db->where($cetf_wh)->update($this->tbl_showcased,$cetf_data);

                $json['status'] = 'success';
                $json['msg'] = $this->lang->line('aa_imw_5');
                $json['data'] = htmlspecialchars_decode($c_html);
            }
        }

        return $json;
    }
    function _imw_update_sport(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation',null,'fv');

        $this->fv->set_message('required','Enter a %s.');
        $this->fv->set_rules('plyr_id','Player Sport Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->fv->set_rules('plyr_sport','Sport Name','strip_tags|trim|required|xss_clean');

        if ( ! $this->fv->run()) {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $winr_id = $this->fv->set_value('plyr_id');
        $plyr_sport = $this->fv->set_value('plyr_sport');

        $wh = array('winner_id'=>$winr_id);

        $uid = $this->db->select('1',false)->get_where($this->tbl_showcased,$wh,1);

        if ($uid->num_rows() != 1) {
            return $json;
        }

        $this->db->where($wh)->update($this->tbl_showcased,array('disp_sport'=>$plyr_sport));

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('aa_imw_5');
        $json['data'][] = $winr_id;
        $json['data'][] = $plyr_sport;

        return $json;
    }
    function _imw_showcase(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $winner = $this->input->post('param1',TRUE);

        if ($winner) {
            $winner = (int) $winner;
            if ($winner>0) {
                $status = $this->_db->imw_showcase($winner);
                $json['status'] = $status[0];
                $json['msg'] = $this->lang->line($status[1]);
                $json['data']['text'] = $status[1]=='aa_imw_8'?'Showcase Player':'Hide Player';
            }
        }

        return $json;
    }
    function _imw_my_certificates(){
        $Certificates = $this->lang->line('aa_wc_0');
        $winner_id = (int) $this->input->post('param1',TRUE);

        if ($winner_id > 0) {
            $Rows = $this->db->select('certif_content')->get_where($this->tbl_showcased,array('winner_id' => $winner_id,'status' => 1,'certif_loaded' => 1),1);

            if ($Rows->num_rows() == 1) {
                $Certificates = htmlspecialchars_decode($Rows->row('certif_content'));
            }
        }

        exit($Certificates);
    }
    function _imw_custom_entry(){
        $json = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation',null,'fv');

        $this->fv->set_message('required','Enter %s.');
        $this->fv->set_rules('data_name_player','Player Name','strip_tags|trim|required|xss_clean');
        $this->fv->set_rules('data_name_sport','Sport Name to show','strip_tags|trim|required|xss_clean');

        if ( ! $this->fv->run()) {
            $errors = array();
            foreach (array('data_name_player','data_name_sport') AS $k => $v) {
                $errors['#er_'.$v] = form_error($v,' ',' ');
            }
            $json['msg'] = $this->lang->line('aa_fill_corctly');
            $json['data'] = $errors;
            $this->__exit_json($json);
        }

        $data = array(
            'user_id' => 0,
            'actor_id' => $this->tank_auth->get_user_id_admin(),
            'disp_name' => $this->fv->set_value('data_name_player'),
            'disp_sport' => $this->fv->set_value('data_name_sport')
        );

        $this->db->insert($this->tbl_showcased,$data);

        $winner_id = $this->db->insert_id();

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('aa_imw_14');
        $json['data'][] = $winner_id;
        $json['data'][] = $data['disp_name'];
        $json['data'][] = $data['disp_sport'];

        return $json;
    }
    function _imw_pick_allsport_picture(){
        $json   = array('status'=>'error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'logout';
            $json['msg'] = $this->lang->line('aa_logout');
            return $json;
        }

        $this->load->library('form_validation');

        $winner_id = $this->input->post('param1',TRUE);

        if ($this->form_validation->required($winner_id) && $this->form_validation->is_natural_no_zero($winner_id)) {
            $virtual = $this->db->select('user_id',false)->get_where($this->tbl_showcased,array('winner_id'=>$winner_id),1);
            if ($virtual->num_rows()!=1) {
                return $json;
            }
            $player = $virtual->row('user_id');
            if ($player==0) {
                $json['msg'] = $this->lang->line('aa_imw_12');
                return $json;
            }
            if ( ! is_null($path = $this->_db->imw_alsp_image_path($player))) {
                $extension = end(explode('.', $path));
                $image_in_alsp = $this->config->item('imw_img_in_alsp').$path;
                if (@file_exists($image_in_alsp)) {
                    $file_name = 'Student_'.$winner_id.'.'.$extension;
                    $image_in_ssb = 'media/imw/'.$file_name;
                    if (@copy($image_in_alsp, $image_in_ssb)) {
                        if (@file_exists($image_in_ssb)) {
                            $this->_db->imw_update_display_image($winner_id,$file_name);
                            $json['status'] = 'success';
                            $json['msg'] = $this->lang->line('aa_imw_0');
                            $json['data'] = array(
                                $winner_id,
                                base_url($this->config->item('imw_img_upload_path').'/'.$file_name)
                            );
                            return $json;
                        }
                    }
                }
            }
            $json['msg'] = $this->lang->line('aa_imw_13');
        }

        return $json;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _edit_player_sync($player_id=0){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }

        $email = allsport_email($player_id);
        $password = allsport_password($player_id);

        if ((!$email) || (!$password)) {
            redirect('adminlogin');
        }

        $b64_email = base64_encode($email);
        $b64_password = base64_encode($password);
        $b64_email_venue = base64_encode($this->tank_auth->get_email_admin());

        $token_wh = array(
            'login_by' => $this->tank_auth->get_user_id_admin(),
            'panel' => 'aipscb_cluster',
            'pending' => 1
        );

        $this->db->where($token_wh)->delete($this->tbl_guest_login);

        $token_ar = array(
            'user_id' => $player_id,
            'login_by' => $this->tank_auth->get_user_id_admin(),
            'panel' => 'aipscb_cluster'
        );

        $this->db->insert($this->tbl_guest_login,$token_ar);

        $form='<!DOCTYPE html>';
        $form.='<html>';
        $form.='<head>';
        $form.='<title>Processing...</title>';
        $form.='<script type="text/javascript">window.onload=function(){window.setTimeout(function(){document.forwardedit.submit()},0);};</script>';
        $form.='</head>';
        $form.='<body>';
        $form.='<form action="'.$this->config->item('alsprt_url').'aipscb_clstr_plyr_login" method="post" name="forwardedit">';
        $form.='<input type="hidden" name="a" value="'.$b64_email.'" />';
        $form.='<input type="hidden" name="b" value="'.$b64_password.'" />';
        $form.='<input type="hidden" name="c" value="'.$b64_email_venue.'" />';
        $form.='</form>';
        $form.='</body>';
        $form.='</html>';

        echo $form;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _player_qualify_jc2017_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()){
            $this->__exit_json();
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('param1[]','Players','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run()){
            $this->__exit_json();
        }

        $wh_in_user_id = array();
        $wh_in_plyr_id = array();
        $wh_in_aipscb_ = array();

        foreach ($this->input->post('param1') as $k => $v){
            if (substr_count($v, '-') != 2){
                continue;
            }

            list($player_id_aipscb,$player_id,$gov_org_id) = explode('-', $v);

            if (!$this->form_validation->is_natural_no_zero($player_id_aipscb) ||
                !$this->form_validation->is_natural_no_zero($gov_org_id) ||
                !$this->form_validation->is_natural_no_zero($player_id))
            {
                continue;
            }

            if ($k == 11) {
                log_message('error'," \n ".($k)." \n ");
                log_message('debug'," \n ".($k)." \n ");

                $this->__exit_json('error','In an effort, please select upto 10 players to qualify');
            }

            if (!in_array($gov_org_id, $wh_in_user_id))       $wh_in_user_id[] = $gov_org_id;
            if (!in_array($player_id, $wh_in_plyr_id))        $wh_in_plyr_id[] = $player_id;
            if (!in_array($player_id_aipscb, $wh_in_aipscb_)) $wh_in_aipscb_[] = $player_id_aipscb;
        }

        $this->db->select('id,player_id,player_event,user_id');
        /*$this->db->where('status','final_submit');*/
        $this->db->where_in('id',$wh_in_aipscb_);
        $this->db->where_in('user_id',$wh_in_user_id);
        $this->db->where_in('player_id',$wh_in_plyr_id);
        $player_to_qualify = $this->db->get($this->table3);

        if ($player_to_qualify->num_rows() > 0) {
            $this->load->library('qualify_lib', NULL, 'Qlfy');

            $this->Qlfy->qualify($player_to_qualify->result());

            if ($this->Qlfy->qualify) {
                $this->__exit_json('success',$this->Qlfy->message);
            }
        }

        $this->__exit_json('error','Some players were not qualified due to whether respective State/CPO have not submitted final entry or respective tournaments were not available');
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _details_nodal_ofcr_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()){
            $this->__exit_json();
        }

        $event_id = ce_event_id();
        $user_id = (int) $this->input->post('param1',true);

        if ($event_id == 1) {
            $select = 'nod_ofcr_name,nod_ofcr_contact,nod_ofcr_email';
            $where = array('user_id'=>$user_id);
            $table = $this->table4;
        } else if ($event_id == 2) {
            $select = 'nodl_ofcr_f1,nodl_ofcr_f3,nodl_ofcr_f2';
            $where = array('user_id'=>$user_id,'event_id'=>$event_id,'nodl_ofcr_f1 IS NOT NULL'=>'','nodl_ofcr_f3 IS NOT NULL'=>'','nodl_ofcr_f2 IS NOT NULL'=>'');
            $table = $this->table7;
        } else {
            $this->__exit_json();
        }

        $this->db->select($select);
        $Obj = $this->db->where($where,NULL,false)->get($table);

        if ($Obj->num_rows() !== 1){
            $this->__exit_json('error','Nodal Officer details not available');
        }

        $details = $Obj->row();

        if ($event_id == 1) {
            $nod_ofcr_name = $details->nod_ofcr_name;
            $nod_ofcr_contact = $details->nod_ofcr_contact;
            $nod_ofcr_email = $details->nod_ofcr_email;
        } else if ($event_id == 2) {
            $nod_ofcr_name = $details->nodl_ofcr_f1;
            $nod_ofcr_contact = $details->nodl_ofcr_f3;
            $nod_ofcr_email = $details->nodl_ofcr_f2;
        }
        else if ($event_id == 24) {
            $nod_ofcr_name = $details->nodl_ofcr_f1;
            $nod_ofcr_contact = $details->nodl_ofcr_f3;
            $nod_ofcr_email = $details->nodl_ofcr_f2;
        }

        $view =
        '<div class="row">
        <label class="col-lg-6 text-right">Nodal Officer Name</label>
        <div class="col-lg-6 text-left">'.$nod_ofcr_name.'</div>
        </div><div class="row">
        <label class="col-lg-6 text-right">Nodal Officer Email</label>
        <div class="col-lg-6 text-left">'.$nod_ofcr_email.'</div>
        </div><div class="row">
        <label class="col-lg-6 text-right">Nodal Officer Contact No.</label>
        <div class="col-lg-6 text-left">'.$nod_ofcr_contact.'</div>
        </div>';

        $this->__exit_json('success',$view);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _details_organization_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()){
            $this->__exit_json();
        }

        $event_id = ce_event_id();
        $user_id = (int) $this->input->post('param1',true);

        if ($event_id == 1) {
            $select  = 'team_manager_name,team_manager_contact,team_doctor_name,team_captain_name,';
            $select .= 'sport_first_aid_asst_name,gym_m_coach_contact,gym_m_coach_name,';
            $select .= 'judo_f_coach_contact,judo_f_coach_name,judo_m_coach_contact,judo_m_coach_name,';
            $select .= 'taekw_f_coach_contact,taekw_f_coach_name,taekw_m_coach_contact,taekw_m_coach_name,';
            $select .= 'wushu_f_coach_contact,wushu_f_coach_name,wushu_m_coach_contact,wushu_m_coach_name,';
            $select .= 'auth_sign_name,auth_sign_dsgn_name,auth_sign_email,auth_sign_contact,';
            $select .= 'trans_dtl,trans_date,trans_ddno,trans_refno';
            $where = array('user_id'=>$user_id);
            $table = $this->table4;
        } else if ($event_id == 2 || $event_id == 3 || $event_id == 4 || $event_id == 6) {
            $select = 'team_mngr_f1,team_mngr_f5,team_mngr_f4,team_mngr_f3,team_mngr_f2,';
            $select .= 'team_captain_f1,team_captain_f5,team_captain_f4,team_captain_f3,team_captain_f2,';
            $select .= 'nodl_ofcr_f1,nodl_ofcr_f3,nodl_ofcr_f2,';
            $select .= 'team_doc_f1,team_doc_f3,team_doc_f2,';
            $select .= 'coach_a_f1,coach_a_f2,coach_b_f1,coach_b_f2';
            $where = array('user_id'=>$user_id,'event_id'=>$event_id,'team_mngr_f1 IS NOT NULL'=>'');
            $table = $this->table7;
        } else if ($event_id == 5 || $event_id == 8) {
            $select = 'team_mngr_f1,team_mngr_f5,team_mngr_f4,team_mngr_f3,team_mngr_f2,';
            $select .= 'team_captain_f1,team_captain_f5,team_captain_f4,team_captain_f3,team_captain_f2,';
            $select .= 'nodl_ofcr_f1,nodl_ofcr_f3,nodl_ofcr_f2,';
            $select .= 'team_doc_f1,team_doc_f3,team_doc_f2,';
            $select .= 'coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8,coach_a_f9,coach_a_f10,';
            $select .= 'coach_b_f1,coach_b_f2,coach_b_f3,coach_b_f4,coach_b_f5,coach_b_f6,coach_b_f7,coach_b_f8';
            $where = array('user_id'=>$user_id,'event_id'=>$event_id,'team_mngr_f1 IS NOT NULL'=>'');
            $table = $this->table7;
        } else if ($event_id == 7) {
            $select = 'team_mngr_f1,team_mngr_f5,team_mngr_f4,team_mngr_f3,team_mngr_f2,';
            $select .= 'team_captain_f1,team_captain_f5,team_captain_f4,team_captain_f3,team_captain_f2,';
            $select .= 'nodl_ofcr_f1,nodl_ofcr_f3,nodl_ofcr_f2,';
            $select .= 'team_doc_f1,team_doc_f3,team_doc_f2,';
            $select .= 'coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8';
            $where = array('user_id'=>$user_id,'event_id'=>$event_id,'team_mngr_f1 IS NOT NULL'=>'');
            $table = $this->table7;
        } else if ($event_id == 19 || $event_id == 33) {
            $select = 'coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8,coach_a_f9,';
            $select .= 'coach_b_f1,coach_b_f2,coach_b_f3,coach_b_f4,coach_b_f5,';
            $select .= 'coach_a_f10, coach_a_f11, coach_a_f12, coach_a_f13, coach_a_f14, coach_a_f15, ';
            $select .= 'coach_a_f16, coach_a_f17, coach_a_f18, coach_b_f24, coach_a_f19, coach_a_f20, ';
            $select .= 'coach_b_f6, coach_b_f7, coach_b_f8, coach_b_f9, coach_b_f10, coach_b_f11, ';
            $select .= 'coach_b_f12, coach_b_f13, coach_b_f14, coach_b_f15, coach_b_f16, coach_b_f17, ';
            $select .= 'coach_b_f18, coach_b_f19, coach_b_f20, coach_b_f21, coach_b_f22, coach_b_f23, ';
            $select .= 'nodl_ofcr_f1,nodl_ofcr_f2,nodl_ofcr_f3,';
            $select .= 'team_captain_f1,team_captain_f2,team_captain_f3,team_captain_f4,team_captain_f5,';
            $select .= 'team_doc_f1,team_doc_f2,team_doc_f3,';
            $select .= 'team_mngr_f1,team_mngr_f2,team_mngr_f3,team_mngr_f4,team_mngr_f5,extras';
            $where = array('user_id'=>$user_id,'event_id'=>$event_id,'team_mngr_f1 IS NOT NULL'=>'');
            $table = $this->table7;
        }
        else if ($event_id == 21 || $event_id == 24 || $event_id == 25 || $event_id == 26 || $event_id == 28 || $event_id == 29 || $event_id == 32 || $event_id == 36 || $event_id == 34 || $event_id == 27|| $event_id == 35 || $event_id == 20 || $event_id == 37 || $event_id == 30 || $event_id == 22 || $event_id == 23){
 
            $select = 'data_id,formfield_id,dyfield_id,event_id,user_value,state_cpo_id,form_control_name,form_control_label,image_uploaded';
            $where = array('state_cpo_id'=>$user_id,'event_id'=>$event_id);
            $table = 'aipscb_19_orgdtl_data';
        } else {
            $this->__exit_json();
        }

        $this->db->select($select);
        $Obj = $this->db->where($where,NULL,false)->get($table);


        if($event_id!=21 && $event_id!=24 && $event_id!=25 && $event_id!=26 && $event_id!=28 && $event_id!=29 && $event_id!=32 && $event_id!=36 && $event_id!= 34 && $event_id!= 27 && $event_id!= 35 && $event_id!= 20 && $event_id!= 37 && $event_id!= 30 && $event_id!= 22 && $event_id!= 23){

            if ($Obj->num_rows() != 1){
                $this->__exit_json('error','Organization details not available');
            }

        }else {
            if ($Obj->num_rows() == 0){
                $this->__exit_json('error','Organization details not available');
            }
        }
        
        if($event_id==21 || $event_id == 24 || $event_id == 25 || $event_id == 26 || $event_id == 28 || $event_id == 29 || $event_id == 32|| $event_id == 36 || $event_id == 34 || $event_id == 27 || $event_id == 35 || $event_id == 20 || $event_id == 37 || $event_id == 30 || $event_id == 22 || $event_id == 23){
            $rgdtl['details'] =$Obj->result();
        }else{
            $rgdtl['details'] = $Obj->row();
        }

        $rgdtl['tran'] = array(
            'cash'           => 'Cash',
            'demand_draft'   => 'Demand Draft',
            'imps_neft_rtjs' => 'IMPS/NEFT/RTGS'
        );
        if($event_id==33){
            $view = $this->load->view('admin_activities/ajax/registration_detail_organization_details_event_'.$event_id,$rgdtl,true); 
        }
        else if($event_id>=20){
            $view = $this->load->view('admin_activities/ajax/registration_detail_organization_details_event_dynamic',$rgdtl,true);
        }else{
          $view = $this->load->view('admin_activities/ajax/registration_detail_organization_details_event_'.$event_id,$rgdtl,true);  
        }
        

        $this->__exit_json('success',$view);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _details_player_jc2017_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()){
            $this->__exit_json();
        }

        $this->load->library('form_validation');
        $this->form_validation->set_rules('param1','Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');

        if ( ! $this->form_validation->run()){
            $this->__exit_json();
        }

        if (is_null($player = $this->_db->player_data_to_edit_judo_cluster_2017(
            $this->form_validation->set_value('param1'),
            $this->form_validation->set_value('param2'),
            $this->form_validation->set_value('param3')
        ))) {
            $this->__exit_json('error','Details not available!');
        }

        $sports =
        array(
            "gymnastics" => 14,
            "taekwondo"  => 27,
            "wushu"      => 41,
            "judo"       => 38
        );

        $p = 
        array(
            'NAME_F'   => $player->first_name,
            'NAME_M'   => (isset($player->middle_name)?' '.$player->middle_name:''),
            'NAME_L'   => (isset($player->last_name)?' '.$player->last_name:''),
            'GENDER'   => $player->gender,
            'ORG_NAME' => $player->state_cpo_name,
            'SPORT'    => $player->sport_name,
            'SPORT_ID' => $sports[$player->sport_name],
            'EVENT'    => $player->player_event,
            'STATUS'    => $player->status
        );

        $event = '';
        $eventName = '';

        $this->load->helpers('judo_cluster_sports');

        if ($p['STATUS'] == 'qualify') {
            $sl = jcs_sports_list_indexed();
            if (isset($sl[$p['EVENT']])) {
                $eventName = $sl[$p['EVENT']];
            }
        } else {
            $sl = jcs_sports_list();

            if (isset($sl[$p['SPORT']])) {
                $sportM = $sl[$p['SPORT']]['data']['Men'];
                $sportW = $sl[$p['SPORT']]['data']['Women'];

                foreach ($sportM as $keyM => $valueM) {
                    $event .= '<option value="'.$keyM.'" '.($keyM == $p['EVENT']?'selected':'').'>(Men) '.$valueM.'</option>';
                }
                foreach ($sportW as $keyW => $valueW) {
                    $event .= '<option value="'.$keyW.'" '.($keyW == $p['EVENT']?'selected':'').'>(Women) '.$valueW.'</option>';
                }

                $event = 
                '<select name="player_event" id="player_event" class="form-control">
                <option value="">Select Event</option>'.$event.'
                </select>';
            }
        }

        $view =
        '<form id="player_details_edit" class="form-horizontal">
        <div class="form-group">
        <label class="col-lg-4 text-right">Organization Name</label>
        <div class="col-lg-6 text-left">'.$p['ORG_NAME'].'</div>
        </div>
        <div class="form-group">
        <label class="col-lg-4 text-right">
        <span style="color:red;font-size: 15px;">* </span> Player First Name
        </label>
        <div class="col-lg-6 text-left"><input type="text" name="player_name_f" id="player_name_f" class="form-control" value="'.$p['NAME_F'].'" /></div>
        </div>
        <div class="form-group">
        <label class="col-lg-4 text-right">Player Middle Name</label>
        <div class="col-lg-6 text-left"><input type="text" name="player_name_m" id="player_name_m" class="form-control" value="'.$p['NAME_M'].'" /></div>
        </div>
        <div class="form-group">
        <label class="col-lg-4 text-right">Player Last Name</label>
        <div class="col-lg-6 text-left"><input type="text" name="player_name_l" id="player_name_l" class="form-control" value="'.$p['NAME_L'].'" /></div>
        </div>
        <div class="form-group">
        <label class="col-lg-4 text-right">Sport</label>
        <div class="col-lg-6 text-left">'.ucfirst($p['SPORT']).'</div>
        </div>
        <div class="form-group">
        <label class="col-lg-4 text-right">Gender</label>
        <div class="col-lg-6 text-left">'.(
            $p['STATUS'] == 'qualify' ? ($p['GENDER']==1?'Men':'Women') :
            '<label> <input type="radio" name="player_gender" value="1" '.($p['GENDER']==1?'checked':'').' /> Men </label>
            <label> <input type="radio" name="player_gender" value="2" '.($p['GENDER']==2?'checked':'').' /> Women </label>'
            ).'</div>
        </div>
        <div class="form-group">
        <label class="col-lg-4 text-right">'.($p['STATUS'] == 'qualify' ? 'Event' : '<span style="color:red;font-size: 15px;">* </span> Event').'</label>
        <div class="col-lg-6 text-left">'.($p['STATUS'] == 'qualify' ? $eventName : $event).'</div>
        </div>
        <div class="form-group">
        <label class="col-lg-4 text-right"></label>
        <div class="col-lg-6 text-right">
        <input type="hidden" name="param1" value="'.$this->form_validation->set_value('param1').'" />
        <input type="hidden" name="param2" value="'.$this->form_validation->set_value('param2').'" />
        <input type="hidden" name="param3" value="'.$this->form_validation->set_value('param3').'" />
        <button type="submit" id="player_edit" class="btn btn-xs btn-primary">Update</button>
        </div>
        </div>
        <div class="form-group"><div class="col-lg-12 text-left" style="color:red">* Mandatory Fields</div></div>
        </form>';

        $this->__exit_json('success',$view);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _pdtl_to_edit_ac2018_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()){
            $this->__exit_json();
        }
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _manage_cluster_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $this->load->library('cluster_lib');
        $header = $footer = $view = array();
        $header['title'] = $this->lang->line('aa_title_cluster');
        $header['page'] = $footer['page'] = 'aa_mng_clst';
        $header['stylesheet'] = array(
            'assets/css/bootstrap.3.min.css',
            'assets/plugins/jsTree/themes/default/style.min.css',
            'assets/css/admin-panel.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.1.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.3.min.js',
            'assets/js/moment-with-locales.min.2.12.0.js',
            'assets/js/sweetalert2.min.js',
            'assets/plugins/jsTree/jstree.min.js'
        );

        $descendants = $this->cluster_lib->descendants($this->tank_auth->get_user_id_admin(),ch_cluster_id());
        $final_data = array(
            'core' => array(
                'data' => $descendants['self']
            )
        );
        $final_data['core']['data'][0]['state'] = array('opened'=>true);
        $footer['cluster_tree'] = json_encode($final_data);

        $this->load->view('admin_activities/header',$header);
        $this->load->view('admin_activities/topnavbar_admin',$header);
        $this->load->view('admin_activities/manage_cluster',$view);
        $this->load->view('admin_activities/footer',$footer);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function download_pdf_entryform(){
        $event_id = ce_event_id();

        if ($event_id == 1) {
            $scpo_table = $this->table4;
        } else if ($event_id > 1) {
            $scpo_table = $this->table7;
        } else {
            show_404();
        }

        if ( ! $this->input->get('for')) {
            show_404();
        }

        $id = (int) base64_decode($this->input->get('for'));

        if ( ! ($id && $id>0)) {
            show_404();
        }

        $where = array('user_id'=>$id,'status'=>'final_submit');
        if ($event_id > 1) {
            $where['event_id'] = $event_id;
        }
        $pDF = $this->db->select('pdf_path,pdf_name')->get_where($scpo_table,$where,1);

        if (!(
            $pDF->num_rows() == 1 && 
            strlen($pDF->row('pdf_path')) > 0 && 
            strlen($pDF->row('pdf_name')) > 0 && 
            file_exists($pDF->row('pdf_path').$pDF->row('pdf_name'))
        )) {
            show_404();
        }

        $file_contents = @file_get_contents($pDF->row('pdf_path').$pDF->row('pdf_name'));

        if ( ! $file_contents) {
            show_404();
        }

        $this->load->helper('download');

        force_download($pDF->row('pdf_name'), $file_contents);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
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
//echo"<pore>";
//print_r($events_list2);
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
//print_r($json);die;
        return $json;
    }


    // -------------------- MIS Golf Report 2019  

    function _mng_report_info_sys_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $event_id = ce_event_id();
       //echo ">>>> event id".$event_id;
        $header = $footer = $view = array();
        $header['title'] = $this->lang->line('aa_title_mis');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }

       if ($event_id==2) {
            $header['page'] = $footer['page'] = 'aa_mis_report_ac2018';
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_archery_cluster_report_2018',$view);
            $this->load->view('admin_activities/footer',$footer);
        } else if ($event_id==21) {
           
            $header['page'] = $footer['page'] = 'aa_mis_report_golf2019';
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

            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis_golf_tournament_cluster_report_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
        
        } else if ($event_id==24) {
            $header['page'] = $footer['page'] = 'aa_mis_report_ac2019';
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/report/mis_archery_cluster_report_2019',$view);
            $this->load->view('admin_activities/footer',$footer);
        } else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','MIS report is not available for the requested event');
                redirect('mis');
            }

            $header['page'] = $footer['page'] = 'aa_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis',$view);
            $this->load->view('admin_activities/footer',$footer);
        }
    }
    function _mng_report_info_sys_async(){
        $event_id = ce_event_id();
        $gender=$_GET['gender'];
        $sports=$_GET['sports'];
        $statecpo=$_GET['statecpo'];
        //echo">>>>>abcd";
        //echo $statecpo;die;
        if ($event_id==1) {
            $json = $this->_mng_info_sys_async_jc2017();
        } else if ($event_id==2) {
            $json = $this->_mng_info_sys_async_ac2018();
        } else if ($event_id==21) {
            $json = $this->_mng_info_sys_async_report_golf2019();
        } else if ($event_id==4) {
            $json = $this->_mng_info_sys_async_bandc2018($event_id);
        } else if ($event_id==5) {
            $json = $this->_mng_info_sys_async_report_wrestlec2018($event_id,$gender,$sports,$statecpo);
        } else if ($event_id==6) {
            $json = $this->_mng_info_sys_async_shootingc2018($event_id);
        } else if ($event_id==7) {
            $json = $this->_mng_info_sys_async_aqua_cc_wpc2018($event_id);
        } else if ($event_id==8) {
            $json = $this->_mng_info_sys_async_volleyballc2018($event_id);
        } else if ($event_id==24) {
            $json = $this->_mng_info_sys_async_report_archery2019();
        } else if ($event_id==19) {
            $section = $this->input->get('section',true);
            if ($section==='dog-squad') {
                $json = $this->_mng_info_sys_async_dutymeetc2018_dog_squad($event_id);
            } else {
                $json = $this->_mng_info_sys_async_dutymeetc2018($event_id);
            }
        } else {
            $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        }
        $this->__exit_json($json);
    }

    function _mng_info_sys_async_report_golf2019($event_id,$gender,$sports=null,$statecpo=null){

        $return = array();
        $pgender=$gender;
        $sportsId='';
        //echo">>>>>>>>>>>>>>>sports";die;
        //echo $sports;die;
        if($sports=='golf' || $sports=='Golf'){
            $sportsId=10;
        }


        if($gender=='a'){
         $gender='All';
        }if($gender=='m'){
         $gender='Male';
        }if($gender=='f'){
         $gender='Female';
        }
        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            
            $state_cpo_entries = $this->state_cpo_added_player_stats_wrestle_report_clstr2018($event_id,$gender,$sports,$statecpo);
      // print_r($state_cpo_entries);
      // echo count($state_cpo_entries['']);die;
            $enteriesArray=array();
            foreach ($state_cpo_entries as $enterValue) {
                array_push($enteriesArray, $enterValue->user_id);
                  
            }
            // $noOfParticipants=5;
            $psports=$sports;
            if(empty($sports)){
                $sports  = array("wrestling","weight_lifting","boxing","kabaddi","body_building");
            }
           
            foreach ($obj->result() as $scpo) {


                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }
               
                if (in_array($scpo->user_id,$enteriesArray)) {
                  
                    $noOfParticipants=$this->state_cpo_count_participant($event_id,$pgender,$psports,$scpo->user_id);

                    $loop[] = array(
                       
                        $sports,                      
                        $scpo->state_cpo_name,
                        $gender,
                        $noOfParticipants
                       
                     );

                } 
              
            }
        }
      
        $json["data"]=$loop;
    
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

    function _mng_info_sys_async_report_archery2019(){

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
         $checkGender='';   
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
            $z=$checkGender;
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
               // echo $_Q_All;
                $totIndex=0;
                foreach ($All->result() as $i => $j) {
                    if ($j->status=='qualify') {
                        $checkbox = '<span class="glyphicon glyphicon-check"></span>';
                    } else {
                        $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
                    }

                    $player_name = $j->player_name;
                    $player_email = $j->player_email;
                    $player_phone = $j->player_phone;
                    //echo "event=$j->player_event";
                    $player_event = isset($events_list2[$j->player_event]) ? $events_list2[$j->player_event] : '';
                    $player_event_qualify = isset($events_list2[$j->player_event_qualify]) ? $events_list2[$j->player_event_qualify] : '';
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

                    $noOfParticipants=2;
                   
                    $loop[] = array(
                       
                        $gender,
                        $player_event,
                        $organization,
                        $noOfParticipants,
                       
                    );
                }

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

    // function _mng_info_sys_async_shootingc2019($event_id){
    //     $this->load->helper(array('dev_utility'));

    //     $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());

    //     $events_list = csh_event_6('type_1');

    //     $show_event  = du_array_in_array($this->input->post('events'), $events_list);
    //     $show_scpo   = (is_array($this->input->post('scpo')) && count($this->input->post('scpo')) > 0);
    //     $show_gender = du_array_in_array($this->input->post('gender'), array('m','f','a'));

    //     $x = $y = $z = $_Q_Where = '';

    //     $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

    //     if ($show_event) {
    //         foreach ($this->input->post('events') as $evk => $evv) {
    //             if ($x=='') {
    //                 $x .= $evv;
    //             } else {
    //                 $x .= '|'.$evv;
    //             }
    //         }
    //         $x = trim($x,',');
    //         $x = trim($x,'|');
    //         if (strlen($x)>0) {
    //             $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
    //         }
    //     }

    //     if ($show_scpo) {
    //         foreach ($this->input->post('scpo') as $spk => $spv) {
    //             $y .= $spv.',';
    //         }
    //         $y = trim($y,',');
    //         if (strlen($y)>0) {
    //             $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
    //         }
    //     }

    //     if ($show_gender) {
    //         $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
    //         foreach ($gndr as $gk => $gv) {
    //             if     ($gv == 'm') $z .= '1';
    //             elseif ($gv == 'f') $z .= '2';
    //             elseif ($gv == 'a') $z .= '1,2';
    //         }
    //         $z = trim($z,',');
    //         if (strlen($z)>0) {
    //             $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
    //         }
    //     }

    //     $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
    //     $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
    //     $_Q_Count .= $_Q_Where;
    //     $Count    = $this->db->query($_Q_Count);

    //     if ($Count->num_rows()==1 && $Count->row('players') > 0) {
    //         if ($this->input->post('length',TRUE)){
    //             $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
    //             $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
    //         }else{
    //             $_Q_limit = '';
    //             $_Q_offset = '';
    //         }

    //         if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
    //             $colmn = $_POST['order'][0]['column'];
    //             $ordr = $_POST['order'][0]['dir'];
    //             if ($colmn==1) {
    //                 $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
    //             } else if ($colmn==2) {
    //                 $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
    //             } else if ($colmn==6) {
    //                 $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
    //             } else {
    //                 $_Q_orderby = ' ORDER BY l.player_name ';
    //             }
    //         } else {
    //             $_Q_orderby = ' ORDER BY l.player_name ';
    //         }

    //         $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
    //         $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
    //         $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
    //         $All     = $this->db->query($_Q_All);

    //         if ($All->num_rows() > 0) {
    //             $loop = array();

    //             if (strlen($y)>0) {
    //                 $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
    //             } else {
    //                 $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
    //             }

    //             foreach ($All->result() as $i => $j) {
    //                 $player_name = $j->player_name;
    //                 $player_email = $j->player_email;
    //                 $player_phone = $j->player_phone;
    //                 $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
    //                 $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
    //                 $gender = $j->player_gender=='1'?'Male':'Female';

    //                 if ($j->status=='qualify') {
    //                     $qualified = 'Qualified';
    //                 } else {
    //                     $qualified = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';
    //                 }

    //                 $loop[] = array(
    //                     $player_name,
    //                     $player_email,
    //                     $player_phone,
    //                     $player_event,
    //                     $organization,
    //                     $gender,
    //                     $qualified
    //                 );
    //             }

    //             $json["recordsTotal"]=$All->num_rows();
    //             $json["recordsFiltered"]=$Count->row('players');
    //             $json["data"]=$loop;
    //         }
    //     }

    //     return $json;
    // }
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

    // function _mng_info_sys_async_aqua_cc_wpc2019($event_id){
    //     $this->load->helper(array('dev_utility','cluster_sports'));

    //     $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
    //     $events_list = csh_event_7('type_2');
    //     $sport_list  = array('swimming','water_polo','cross_country','diving');
    //     $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
    //     $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
    //     $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
    //     $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));

    //     $x = $y = $z = $_Q_Where = '';

    //     $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';

    //     if ($show_event) {
    //         foreach ($this->input->post('events') as $evk => $evv) {
    //             if ($x=='') {
    //                 $x .= $evv;
    //             } else {
    //                 $x .= '|'.$evv;
    //             }
    //         }
    //         $x = trim($x,',');
    //         $x = trim($x,'|');
    //         if (strlen($x)>0) {
    //             $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.$x.')[[:>:]]" ';
    //         }
    //     } else {
    //         if ($show_sport) {
    //             $sport_name = $this->input->post('sport',TRUE);
    //             $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$sport_name.'_%" ';
    //         }
    //     }

    //     if ($show_scpo) {
    //         foreach ($this->input->post('scpo') as $spk => $spv) {
    //             $y .= $spv.',';
    //         }
    //         $y = trim($y,',');
    //         if (strlen($y)>0) {
    //             $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.user_id IN ('.$y.') ';
    //         }
    //     }

    //     $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender = 1 ';

    //     $_Q_Count = ' SELECT COUNT(player_id) AS players FROM aipscb_19_player_list l ';
    //     $_Q_Count .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
    //     $_Q_Count .= $_Q_Where;
    //     $Count    = $this->db->query($_Q_Count);

    //     if ($Count->num_rows()==1 && $Count->row('players') > 0) {
    //         if ($this->input->post('length',TRUE)){
    //             $_Q_limit = ' LIMIT '.$this->input->post('length',TRUE);
    //             $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
    //         } else {
    //             $_Q_limit = '';
    //             $_Q_offset = '';
    //         }

    //         if ((array_key_exists('order', $_POST)) && (isset($_POST['order'][0])) && (array_key_exists('column', $_POST['order'][0]))) {
    //             $colmn = $_POST['order'][0]['column'];
    //             $ordr = $_POST['order'][0]['dir'];
    //             if ($colmn==1) {
    //                 $_Q_orderby = ' ORDER BY l.player_name '.$ordr;
    //             } else if ($colmn==2) {
    //                 $_Q_orderby = ' ORDER BY l.player_email '.$ordr;
    //             } else if ($colmn==6) {
    //                 $_Q_orderby = ' ORDER BY l.player_user_id '.$ordr;
    //             } else {
    //                 $_Q_orderby = ' ORDER BY l.player_name ';
    //             }
    //         } else {
    //             $_Q_orderby = ' ORDER BY l.player_name ';
    //         }

    //         $_Q_All  = ' SELECT * FROM aipscb_19_player_list l ';
    //         $_Q_All .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
    //         $_Q_All .= $_Q_Where . $_Q_orderby . $_Q_limit . $_Q_offset;
    //         $All     = $this->db->query($_Q_All);

    //         if ($All->num_rows() > 0) {
    //             $loop = array();

    //             if (strlen($y)>0) {
    //                 $Gov_Orgs = $this->_db->state_cpo_allsport_name_data('WHEREIN','user_id',$y);
    //             } else {
    //                 $Gov_Orgs = $this->_db->state_cpo_allsport_name_data();
    //             }

    //             $events_list2 = array();

    //             foreach ($All->result() as $i => $j) {
    //                 if ($j->status=='qualify') {
    //                     $checkbox = '<span class="glyphicon glyphicon-check"></span>';
    //                 } else {
    //                     $checkbox = '<input type="checkbox" data-key="'.$j->player_id.'" class="QlfyPlyr" />';
    //                 }

    //                 $player_name = $j->player_name;
    //                 $player_email = $j->player_email;
    //                 $player_phone = $j->player_phone;
    //                 $player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
    //                 $player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
    //                 $organization = isset($Gov_Orgs[$j->user_id]) ? $Gov_Orgs[$j->user_id] : '';
    //                 $gender = $j->player_gender=='1'?'Male':'Female';

    //                 if ($j->status=='qualify') {
    //                     $qualified = 'Qualified';
    //                 } else {
    //                     if ($player_event_qualify=='') {
    //                         $qualified = 'Final Submit';
    //                     } else {
    //                         $qualified = 'Participated';
    //                     }
    //                 }

    //                 $options = '<a href="javascript:void(0);" data-key="'.$j->player_id.'" data-key2="'.$j->user_id.'" class="plr btn btn-xs btn-primary updt_crnt_ctgr_get">Edit Details</a>';

    //                 $loop[] = array(
    //                     $checkbox,
    //                     $player_name,
    //                     $player_email,
    //                     $player_phone,
    //                     $player_event,
    //                     $player_event_qualify,
    //                     $organization,
    //                     $gender,
    //                     $qualified,
    //                     $options
    //                 );
    //             }

    //             $json["recordsTotal"]=$All->num_rows();
    //             $json["recordsFiltered"]=$Count->row('players');
    //             $json["data"]=$loop;
    //         }
    //     }

    //     return $json;
    // }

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

    function _remove_final_submit_by_admin_async(){
            $json   = array('status'=>'error','msg'=>'','data'=>array());
            if ( ! $this->tank_auth->is_logged_in_admin()){
                $this->__exit_json();
            }

            $event_id = ce_event_id();
            $user_id = (int) $this->input->post('param1',true);
            $activeEventStatus = $this->_db->get_event_if_tournament_active($event_id);

            if($activeEventStatus==1){
             $query = $this->db->query("SELECT event_id,user_id,status,mail_sent,pdf_path,pdf_name FROM aipscb_19_registered_state_cpo where event_id=".$event_id." and user_id=".$user_id);
             $myData=array();
             foreach ($query->result() as $key => $value) {             
                 $myData=$value;
             }
             $query_del = $this->db->query("delete FROM aipscb_19_removed_final_submit_backup where event_id=".$event_id." and user_id=".$user_id);
             $this->db->insert('aipscb_19_removed_final_submit_backup',array(
                 'event_id'          => $myData->event_id,
                 'user_id'           => $myData->user_id,
                 'status'      => $myData->status,
                 'mail_sent'     => $myData->mail_sent,
                 'pdf_path'   => $myData->pdf_path,
                 'pdf_name' => $myData->pdf_name

             ));
             $query = $this->db->query("update aipscb_19_registered_state_cpo set status='draft' ,mail_sent=0,pdf_path='NULL',pdf_name='NULL'where event_id=".$event_id." and user_id=".$user_id);
             $msg='Final Submit has been removed successfully';
             $this->__exit_json('success',$msg); 
         }else{
            $msg='Not Active Tournament';
            $this->__exit_json('error',$msg);
        }  
       
    }

    function download_pdf_travel_plan(){
        $event_id = ce_event_id();

        if ($event_id == 1) {
            $scpo_table = $this->table4;
        } else if ($event_id > 1) {
            $scpo_table = $this->table7;
        } else {
            show_404();
        }

        if ( ! $this->input->get('for')) {
            show_404();
        }

        $id = (int) base64_decode($this->input->get('for'));

        if ( ! ($id && $id>0)) {
            show_404();
        }

        $where = array('user_id'=>$id,'status'=>'final_submit');
        if ($event_id > 1) {
            $where['event_id'] = $event_id;
        }
        $pDF = $this->db->select('pdf_path,pdf_name')->get_where($scpo_table,$where,1);

        if (!(
            $pDF->num_rows() == 1 && 
            strlen($pDF->row('pdf_path')) > 0 && 
            strlen($pDF->row('pdf_name')) > 0 && 
            file_exists($pDF->row('pdf_path').$pDF->row('pdf_name'))
        )) {
            show_404();
        }

        $file_contents = @file_get_contents($pDF->row('pdf_path').$pDF->row('pdf_name'));

        if ( ! $file_contents) {
            show_404();
        }

        $this->load->helper('download');

        force_download($pDF->row('pdf_name'), $file_contents);
    }

    function _travel_plan_report_info_sys_async(){
        $event_id = ce_event_id();
       
      
        if ($event_id==20 || $event_id==22 || $event_id==26 || $event_id==30 || $event_id==32 || $event_id==23) { // badminton
            $json = $this->_travel_plan_info_sys_async_dynamic2019($event_id);
        
        } else {
            $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        }
        $this->__exit_json($json);
    }

    function _travel_plan_report_info_sys_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $event_id = ce_event_id();
       //echo ">>>> event id".$event_id;
        $header = $footer = $view = array();
        $header['title'] = $this->lang->line('aa_title_mis');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }

        if ($event_id==20 || $event_id==22 || $event_id==26 || $event_id==30 || $event_id==32 || $event_id==23) {


             $header['page'] = $footer['page'] = 'aa_mis_travel_plan_dynamic2019';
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
          
             $state_cpo_name_html = '';
             $state_cpo_name_array = array(""=>"All");

          

             foreach ($this->_db->state_cpo_allsport_name_data_20($event_id) as $id => $name)
             {
                 $state_cpo_name_html .= '<option value="'.$id.'">'.$name.'</option>';
                 $state_cpo_name_array[$id] = $name;
             }

             $view['scpo_html']  = $state_cpo_name_html;
             $footer['scpo_ary'] = json_encode($state_cpo_name_array);

             $view['scategories_ary']  = get_crpf_event_list_gender_designation();
             $this->load->view('admin_activities/header',$header);
             $this->load->view('admin_activities/topnavbar_admin',$header);
             $this->load->view('admin_activities/travel_plan_dynamic_for_all_event_2019.php',$view);
             $this->load->view('admin_activities/footer',$footer);
            
        } else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','MIS report is not available for the requested event');
                redirect('mis');
            }

            $header['page'] = $footer['page'] = 'aa_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis',$view);
            $this->load->view('admin_activities/footer',$footer);
        }
    }

    function _travel_plan_info_sys_async_dynamic2019($event_id){
        $this->load->helper(array('dev_utility'));
        $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        //print_r($show_scpo);

        $req = $_POST;
        //echo "<pre>";
        //print_r($req);
        $data = array(
            'total_rows' => 0,
            'filtered_rows' => 0,
            'data' => array()
        );

        $x = $y = '';
        $module_id = $event_id;
      
        if ( ! $module_id)
        {
            return $data;
        }
        if($show_scpo){
            //print_r($this->input->post('scpo'));
            foreach ($this->input->post('scpo') as $spk => $spv) {
                $y .= $spv.',';
            }


            $y = trim($y,',');           

            if(strlen($y)>0){
               $sql='SELECT 1 FROM '.$this->tables[1].' p ';
               $sql.=' WHERE p.user_id IN ('.$y.') AND p.event_id = ' . $module_id; 
           }else{
            $sql='SELECT 1 FROM '.$this->tables[1].' p ';
            $sql.=' WHERE p.event_id = ' . $module_id;

           }           

           
        }else{
            $sql='SELECT 1 FROM '.$this->tables[1].' p ';
            $sql.=' WHERE p.event_id = ' . $module_id;

        }
       

        $all = $this->db->query($sql);

        if ($all->num_rows() == 0)
        {
            return $data;
        }

        $column_orders = array(
            3 => 'p.tplan_date',
            4 => 'p.tplan_mot',
            6 => 'p.tplan_date2',
            7 => 'p.tplan_mot2'
        );
        $orderby = (!array_key_exists($req['order'][0]['column'], $column_orders)) 
        ? ' ORDER BY tplan_date IS NULL DESC, tplan_id DESC ' 
        : ' ORDER BY ' . $column_orders[$req['order'][0]['column']] . ' ' . $req['order'][0]['dir'];

        $limit = $req['length'];
        $offset = $req['start'];
       
       if($show_scpo){

            foreach ($this->input->post('scpo') as $spk => $spv) {
                $x .= $spv.',';
            }
            $x = trim($x,','); 
            if(strlen($x)>0){

                $sql='SELECT * FROM '.$this->tables[1].' p ';
                $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM '.$this->tables[0].' WHERE user_id IN ('.$x.') AND event_id = ' . $module_id . ') l ON p.player_id = l.player_id2 ';
                $sql.=' WHERE p.user_id IN ('.$x.') AND p.event_id = ' . $module_id;
                $sql.=' AND ((p.`player_id` > 0 AND l.player_id2 > 0) OR (p.`player_id` IS NULL AND l.player_id2 IS NULL)) ';
                $sql.=$orderby.' LIMIT ' . $limit . ' OFFSET ' . $offset;
            }else{
                $sql='SELECT * FROM '.$this->tables[1].' p ';
                $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM '.$this->tables[0].' WHERE event_id = ' . $module_id . ') l ON p.player_id = l.player_id2 ';
                $sql.=' WHERE p.event_id = ' . $module_id;
                $sql.=' AND ((p.`player_id` > 0 AND l.player_id2 > 0) OR (p.`player_id` IS NULL AND l.player_id2 IS NULL)) ';
                $sql.=$orderby.' LIMIT ' . $limit . ' OFFSET ' . $offset;
            }
           
       }else{
            $sql='SELECT * FROM '.$this->tables[1].' p ';
            $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM '.$this->tables[0].' WHERE event_id = ' . $module_id . ') l ON p.player_id = l.player_id2 ';
            $sql.=' WHERE p.event_id = ' . $module_id;
            $sql.=' AND ((p.`player_id` > 0 AND l.player_id2 > 0) OR (p.`player_id` IS NULL AND l.player_id2 IS NULL)) ';
            $sql.=$orderby.' LIMIT ' . $limit . ' OFFSET ' . $offset;
       }
       

        $limited = $this->db->query($sql);

        if ($limited->num_rows() == 0)
        {
            return $data;
        }

        $data['total_rows'] = $all->num_rows();

        $data['filtered_rows'] = $limited->num_rows();

        $tplan_mot = array(
            'bus' => 'Bus',
            'train' => 'Train',
            'air' => 'Air',
            'personal_vehicle' => 'Personal Vehicle'
        );

        $loop = array();

        foreach ($limited->result() as $sr_no => $result)
        {
            $SrNo = $sr_no + $offset + 1;
            $Name = is_null($result->player_id2) ? $result->player_name : $result->player_name2;
            $Rank = is_null($result->player_rank_text) ? $result->player_rank : $result->player_rank_text;
            /**
             * Arrival
             */
            $t = strtotime($result->tplan_date);
            $Date = $t ? date('d M, Y',$t) : '';
            $MoT = array_key_exists($result->tplan_mot,$tplan_mot) ? $tplan_mot[$result->tplan_mot] : '';
            $Details = nl2br($result->tplan_dtl);
            /**
             * Departure
             */
            $t2 = strtotime($result->tplan_date2);
            $Date2 = $t2 ? date('d M, Y',$t2) : '';
            $MoT2 = array_key_exists($result->tplan_mot2,$tplan_mot) ? $tplan_mot[$result->tplan_mot2] : '';
            $Details2 = nl2br($result->tplan_dtl2);

            

            $loop[] = array(
                $SrNo,
                $Name,
                $Rank,
                $Date,
                $MoT,
                $Details,
                $Date2,
                $MoT2,
                $Details2,
                
            );
        }

        //print_r($data);

        $data['data'] = $loop;

       // return $data;
       $json["recordsTotal"]=$all->num_rows();
       $json["recordsFiltered"]=$all->num_rows();
       $json["data"]=$loop;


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

    function _mng_info_sys_async_dutymeetc2019($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array(),"status"=>"error","msg"=>"Data not found");
        $events_list = csh_event_33('type_3');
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

                foreach (csh_event_33('type_1') as $event_c => $event_ar) {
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
    function _mng_info_sys_async_dutymeetc2019_dog_squad($event_id){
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

    // event wise mis report new requirement from athletics events
    function _event_wise_report_info_sys_sync(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('adminlogin');
        }
        $event_id = ce_event_id();

        $header = $footer = $view = array();
        $header['title'] = $this->lang->line('aa_title_mis');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }

        if ($event_id==23 ) {
            $this->load->helper('cluster_sports');

            $header['page'] = $footer['page'] = 'aa_mis_event_wise_athletics2019';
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

            foreach (csh_event_23('type_event_wise_all') as $sdatak => $sdatav) {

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
            $this->load->view('admin_activities/mis_athletics_cluster_event_wise_2019',$view);
            //$this->load->view('admin_activities/underprocess',$view);
            $this->load->view('admin_activities/footer',$footer);
        } else {
            if ($event_id > 0) {
                $this->session->set_flashdata('err_message','MIS report is not available for the requested event');
                redirect('mis');
            }

            $header['page'] = $footer['page'] = 'aa_mis';
            $header['stylesheet'] = array(
                'assets/css/bootstrap.3.min.css',
                'assets/css/font-awesome.min.css',
                'assets/css/admin-panel.css',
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
            $this->load->view('admin_activities/header',$header);
            $this->load->view('admin_activities/topnavbar_admin',$header);
            $this->load->view('admin_activities/mis',$view);
            $this->load->view('admin_activities/footer',$footer);
        }
    }
    function _event_wise_report_info_sys_async(){
        if (!($this->tank_auth->is_logged_in_admin())) {
            redirect('eo_adminlogin');
        }
        $event_id = ce_event_id();
        
        if ($event_id==23) {
            $json = $this->_mng_info_sys_async_athletics_event_wise_cluster2019($event_id);
        } 
        else {
            $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        }
        $this->__exit_json($json);
    }

    function _mng_info_sys_async_athletics_event_wise_cluster2019($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));

                $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
                $events_list = csh_event_23('type_2_event_wise_all');
                $sport_list  = array("track","field");
                $show_sport  = du_array_in_array($this->input->post('sport',TRUE), $sport_list);
                $show_event  = du_array_in_array($this->input->post('events',TRUE), $events_list);
                $show_scpo   = (is_array($this->input->post('scpo',TRUE)) && count($this->input->post('scpo',TRUE)) > 0);
                // $show_gender = du_array_in_array($this->input->post('gender',TRUE), array('m','f','a'));
                // $gen=$this->input->post('gender',TRUE);
              
                $qlfd        = ($this->input->post('qlfd',TRUE) == 1) ? true : false;             

                $x = $y = $z = $_Q_Where = '';
                $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.event_id = '.$event_id.' ';
                $player_event_selected='';
                if ($show_event) {
                    $event_name=$this->input->post('events');
                    $player_event_selected=$event_name;
                    //print_r($event_name);
                    // foreach ($this->input->post('events') as $evk => $evv) {
                    //     if ($x=='') {
                    //         $res = substr($evv,0,strlen($evv)-1);
                    //         $x .= $evv;                           

                    //     } else {
                    //         $res = substr($evv,0,strlen($evv)-1);
                    //         $x .= '|'.$evv;
                           
                    //     }
                    // }
                    // $x = trim($x,',');
                    // $x = trim($x,'|');
                    // if (strlen($x)>0) {
                        $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event LIKE "%'.$event_name.'_%" ';
                    //}
                } else {


                    if ($show_sport) {
                        //echo "into else of if body";
                        $sport_name = $this->input->post('sport',TRUE);

                        // $regexp_ar = array();
                        // foreach (csh_event_23('type_event_wise_all') as $event_c => $event_ar) {
                        //     if ($event_ar['s'] == $sport_name) {
                        //         $regexp_ar[] = $event_c;
                        //     }
                        // }
                        // print_r($regexp_ar);
                        // if (count($regexp_ar) > 0) {
                        //     $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ar)).')[[:>:]]" ';
                        // }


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

                // if ($show_gender) {
                //     $gndr = is_string($this->input->post('gender')) ? array($this->input->post('gender')) : $this->input->post('gender');
                //     foreach ($gndr as $gk => $gv) {
                //         if     ($gv == 'm') $z .= '1';
                //         elseif ($gv == 'f') $z .= '2';
                //         elseif ($gv == 'a') $z .= '1,2';
                //     }
                //     $z = trim($z,',');
                //     if (strlen($z)>0) {
                //         $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_gender IN ('.$z.') ';
                //     }
                // }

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

                    
                        $slno=0;
                        foreach ($All->result() as $i => $j) {
                            $slno++;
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
                            $player_event = $player_event_selected;
                            $player_event_qualify = $player_event_selected;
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
                                $slno,
                                $player_name,
                                $player_email,
                                $player_phone,                               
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




}

/* End of file acitivities.php */
/* Location: ./application/controllers/admin/acitivities.php */
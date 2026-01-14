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
        $event_entryFormTemplate = ce_event_entryFormTemplate();


        $header = $footer = $view = array();
        $header['title'] = $this->lang->line('aa_title_mis');

        if ($event_id) {
            $header['title'] .= ' | ' . ce_event_text();
            $header['title'] = ltrim($header['title'],'AIPSCB | ');
        }
        $this->load->helper('dynamic_sports');
        $entry_form_template = get_entry_form_template_by_event_id($event_id);



        if($event_entryFormTemplate == 'archery_championship') {

            $this->_load_by_event_templateArchery($event_id, $header, $footer, $view);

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
            $this->load->view('admin_activities/mis_section/archery_championship_mis',$view);
            $this->load->view('admin_activities/footer',$footer);

    }

    function _load_by_event_templateGeneric($event_id, $header, $footer, $view){

        $header['page_module'] = $footer['page_module'] = 'mis_section';
            $header['page'] = $footer['page'] = 'aa_mis_generic_event';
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
            /*$evnt_ary = array(
                'judo'     =>'Judo',
                'wushu'=>'Wushu',
                'taekwondo'        =>'Taekwondo',
                'gymnastics' =>'Gymnastics'
            );*/
            $evnt_ary = get_sport_name_array_by_EventId($event_id);
            /*$scategories = array(
                'judo'      => array('men' => array(),'women' => array()),
                'wushu' => array('men' => array(),'women' => array()),
                'taekwondo'         => array('men' => array(),'women' => array()),               
                'gymnastics'  => array('men' => array(),'women' => array())
            );*/
            $SportsNameList = get_sport_db_name_array_by_EventId($event_id);
            foreach($SportsNameList as $sport_db_name){

                $scategories[$sport_db_name] = array('men' => array(),'women' => array());
            }

            /*foreach (csh_event_25('type_1') as $sdatak => $sdatav) {*/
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
            $view['sports_search'] = true;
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
            //$this->load->view('admin_activities/mis_judo_cluster_2019',$view);
            $this->load->view('admin_activities/mis_section/mis_generic_event',$view);
            $this->load->view('admin_activities/footer',$footer);
            
    }
    

    

    


// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Support Methods(S)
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


    /*** dynamic functions start form here **/
    function _mng_info_sys_async_generic_event($event_id){
        $this->load->helper(array('dev_utility','cluster_sports'));
        $json = array("draw"=>$this->input->post('draw',TRUE),"recordsTotal"=>0,"recordsFiltered"=>0,"data"=>array());
        //$events_list = csh_event_25('type_2');
        $events_list = get_type_2_sport_categories_list_by_EventId($event_id);
        //$sport_list  = array("judo","wushu","taekwondo","gymnastics");
        $sport_list = get_sport_db_name_array_by_EventId($event_id);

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

                        if($sport_name=="pistol_shooting" || $sport_name=="tennis"){

                            $sport_cat_list = get_type_2_sport_categories_list_by_EventId($event_id);
                            $_Q_Where .= (strlen($_Q_Where)==0 ? ' WHERE ' : ' AND ' ). ' l.player_event REGEXP "[[:<:]]('.(implode('|', $sport_cat_list)).')[[:>:]]" ';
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
        //echo $this->db->last_query(); die;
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
            //echo $this->db->last_query(); die;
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
                    //$player_event = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event);
                    $player_event = $this->activities_mis_lib->selected_tounament_text_in_generic_event($event_id,$j->player_event);
                    //$player_event_qualify = $this->activities_mis_lib->selected_tounament_text_in_event($event_id,$j->player_event_qualify);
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
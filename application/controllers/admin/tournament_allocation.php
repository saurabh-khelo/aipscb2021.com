<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Tournament_allocation extends CI_Controller{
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

    $this->load->helper('tournament_allocation');
    $this->load->library(array('security','form_validation'));
    $this->load->model('tournament_allocation_model', '_db_tournamentAllot');
    $this->load->model('admin_acitivities_model','_db');
  }

  /* =============================================================== */


  function index()
  {
    if (!($this->tank_auth->is_logged_in_admin())) {
      redirect('adminlogin');
    }

    if (!($this->tank_auth->get_admin_access_role() == 'mas' || $this->tank_auth->get_admin_access_role() == 'eo')){
      $this->session->set_flashdata('err_message', $this->lang->line('unauthorizes_url'));
      redirect('admin-panel');
    }

    $header = $footer = $view = array();
    $header['page'] = 'ta_index';
    $footer['page'] = 'ta_index';
    $header['title'] = $this->lang->line('ta_title_index');
    $header['stylesheet'] = array(
      'assets/css/bootstrap.3.min.css',
      'assets/css/font-awesome.min.css',
      'assets/plugins/chosen/_v1.8.3/chosen.min.css',
      'assets/plugins/datatable/datatables.min.css',
      'assets/plugins/datatable/buttons.dataTables.min.css',
      'assets/css/admin-panel.css',
      'assets/feedback/css/feedback.admin.css',
      'assets/feedback/css/feedback.admin.responsive.css'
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
   
    $view['ref_sports'] = $this->_db_tournamentAllot->get_sport_lists();
    if(isset($_GET['session'])){
      $sessionyear=$_GET['session'];
      $view['allocated_tournament_list'] = $this->_db_tournamentAllot->get_allocated_tournament_list($sessionyear);
    }else{
      $view['allocated_tournament_list'] = $this->_db_tournamentAllot->get_allocated_tournament_list();
    }
   
    
    $this->load->view('admin_activities/header',$header);
    $this->load->view('admin_activities/topnavbar_admin',$header);
    $this->load->view('admin_activities/tournament_allocation/index',$view);
    $this->load->view('admin_activities/footer',$footer);
  }

  /* ======================== Start Tournament Add ======================================= */
  function tournament_add(){

    if (!($this->tank_auth->is_logged_in_admin())) {
      redirect('adminlogin');
    }

    if ($this->tank_auth->get_admin_access_role() != 'mas'){
      $this->session->set_flashdata('err_message', $this->lang->line('unauthorizes_url'));
      redirect('admin-panel');
    }

    $header = $footer = $view = array();
    $header['page'] = 'ta_add';
    $footer['page'] = 'ta_add';
    $header['title'] = $this->lang->line('ta_title_add');
    $header['stylesheet'] = array(
      'assets/css/bootstrap.3.min.css',
      'assets/css/font-awesome.min.css',
      'assets/plugins/chosen/_v1.8.3/chosen.min.css',
      'assets/css/admin-panel.css',
      'assets/feedback/css/feedback.admin.css',
      'assets/feedback/css/feedback.admin.responsive.css',
      'assets/plugins/date-picker/bootstrap-datepicker.min.css'
    );
    $header['javascript'] = array(
      'assets/js/jquery-2.1.1.js'
    );
    $footer['javascript'] = array(
      'assets/js/bootstrap.3.min.js',
      'assets/js/sweetalert2.min.js',
      'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
      'assets/plugins/date-picker/bootstrap-datepicker.min.js'
    );

    $view['ref_sports'] = $this->_db_tournamentAllot->get_sport_lists();
    $this->load->view('admin_activities/header',$header);
    $this->load->view('admin_activities/topnavbar_admin',$header);
    $this->load->view('admin_activities/tournament_allocation/tournament_add',$view);
    $this->load->view('admin_activities/footer',$footer);
  }

  function tournament_allocation_insert()
  {
    $status = '';
    $msg = '';
    $act = '';
    $data=array();


    if (!($this->tank_auth->is_logged_in_admin())) {
              
      $status = 'logout';
      $msg = "Your session is expired!\n Please Login to continue.";

      echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
      die;      
    }

    if ($this->tank_auth->get_admin_access_role() != 'mas'){

      $status = 'warning';
      $msg = $this->lang->line('unauthorizes_url');

      echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
       
    }


    if ($this->tank_auth->is_logged_in_admin()) {

      
      //$this->form_validation->set_rules('event_name','Event Name','strip_tags|trim|required|xss_clean');
      $this->form_validation->set_rules('state_cpo_name','Event assign to','strip_tags|trim|required|xss_clean');
      $this->form_validation->set_rules('event_year','Event Year','strip_tags|trim|required|xss_clean');
      
      $this->form_validation->set_rules('event_name','Event Name','strip_tags|trim|required|xss_clean|callback__validate_unique_event_name');

      $this->form_validation->set_rules('reg_start_date','Start Date','strip_tags|trim|valid_date_with_allowBlank|callback__check_enddate_exists[reg_end_date]|xss_clean');
      $this->form_validation->set_rules('reg_end_date','End Date','strip_tags|trim|xss_clean|valid_date_with_allowBlank|callback__check_startdate_exists[reg_start_date]|callback__validate_registration_dates');

      $this->form_validation->set_rules('ta_start_date','Tournament Start Date','strip_tags|trim|valid_date_with_allowBlank|callback__check_enddate_exists[ta_end_date]|xss_clean');
      $this->form_validation->set_rules('ta_end_date','Tournament End Date','strip_tags|trim|xss_clean|valid_date_with_allowBlank|callback__check_startdate_exists[ta_start_date]|callback__validate_tournament_dates');

      //$this->form_validation->set_rules('sports_name[]','Sports Name','strip_tags|trim|callback__check_sports_name|xss_clean');
     
      $this->form_validation->set_rules('show_on_web','Show On Portal','strip_tags|trim|required|xss_clean');
      $this->form_validation->set_rules('event_location','Location','strip_tags|trim|xss_clean');

      $this->form_validation->set_rules('event_other_hidden','Others','strip_tags|trim|xss_clean');
     $other_fields_hidden= $this->input->post('event_other_hidden');
    

     $other_fields_value='';
     $sports_name=array();

     if(isset($other_fields_hidden) && $other_fields_hidden=='Other'){
     $this->form_validation->set_rules('event_other','Others','strip_tags|trim|xss_clean|required');
      $other_fields_value= $this->input->post('event_other');
     }else{
      $this->form_validation->set_rules('sports_name[]','Sports Name','strip_tags|trim|callback__check_sports_name|xss_clean');
      $sports_name=$this->input->post('sports_name'); 
     }
    
      if ($this->form_validation->run()) {

        $str=explode(" ", $this->form_validation->set_value('event_name'));
        $event_year=$this->form_validation->set_value('event_year');

        /*$slug=implode("-",$str).'-'.$event_year;*/

        $slug = url_title($this->form_validation->set_value('event_name'),'-',true);

        if($event_year=='2018') {
          $session='2018-2019'; 
        }else if($event_year=='2019') {
          $session='2019-2020';
        }else if($event_year=='2020') {
          $session='2020-2021';
        }else if($event_year=='2021') {
          $session='2021-2022';
        } else if($event_year=='2022') {
          $session='2022-2023';
        } else if($event_year=='2023') {
          $session='2023-2024';
        }  else if($event_year=='2024') {
          $session='2024-2025';
        } else {
          $session='2024-2025';
        }


       
       

        
            

        if($sports_name){ 
          $final_sports_name=implode("|",$sports_name);
        }
        else{
          $final_sports_name=NULL;
        }               

        $statcpo=$this->form_validation->set_value('state_cpo_name');
        if($statcpo=='-'){
          $statcpo=NULL;
        }
        
        $tournament_data = array(
          'event_slug' => $slug,
          'event_name' => $this->form_validation->set_value('event_name'),
          'state_cpo_name' => $statcpo,
          'session' => $session,
          'dt_active_reg_from' => $this->form_validation->set_value('reg_start_date'),
          'dt_active_reg_to' => $this->form_validation->set_value('reg_end_date'),
          'ta_start_dt' => $this->form_validation->set_value('ta_start_date'),
          'ta_end_dt' => $this->form_validation->set_value('ta_end_date'),
          'event_sports' => $final_sports_name,
          'show_on_web' => $this->form_validation->set_value('show_on_web'),
          'location' => $this->form_validation->set_value('event_location'),
          'other_sport'=>$other_fields_value,
          'event_year'=>$event_year

        );
       // print_r($tournament_data);die();

        $insertId=$this->_db_tournamentAllot->_tournament_allocation_insert($tournament_data);
        if (isset($insertId))
        {
          $status = 'success';
          $msg = 'Successfully Insert Tournament allocation data.';
        }
        else
        {
          $status = 'warning';
          $msg = 'Unable to add tournament.';
        }
      }
      else
      {
        $validationArray=array();
        if(isset($other_fields_hidden)&& $other_fields_hidden=='Other'){
          $validationArray=array('event_name','event_year','state_cpo_name','reg_start_date','reg_end_date','ta_start_date','ta_end_date','show_on_web','event_other');
        }else{
          $validationArray=array('event_name','event_year','sports_name[]','state_cpo_name','reg_start_date','reg_end_date','ta_start_date','ta_end_date','show_on_web');

        }
        
        foreach ($validationArray as $order => $field_name) {

          if($field_name == 'sports_name[]') {

            $data['#err-'.'sports_name'] = form_error($field_name,' ',' ');

          } else {
            $data['#err-'.$field_name] = form_error($field_name,' ',' ');
          }

        }

        $status = 'error';
        $msg = 'Invalid request!';
      }
    }
    
    

    echo json_encode(array('status'=>$status,'msg'=>$msg, 'data'=>$data));
  }

  function _validate_unique_event_name($event_name = '') {


    $event_year=$this->input->post('event_year');

    $countRows = $this->_db_tournamentAllot->get_count_tournament_by_name($event_name, 'event_id',$event_year);

    if($countRows != 0 ) {

      $this->form_validation->set_message('_validate_unique_event_name', 'Event Name should be unique for a session year');
      return false;

    } else {

      return true;
    }

  }

  function _check_enddate_exists($start_date="", $compare_with){

   $end_date = $this->input->post($compare_with);

     if($start_date != "") {

      if($end_date == NULL || $end_date == ""){

        $this->form_validation->set_message('_check_enddate_exists', 'please enter End Date or enter blank in start date');
        return false;

      } else {
        return true;
      }
    } else {
      return true;
    }
  }

  function _check_startdate_exists($end_date="", $compare_with){

    $start_date = $this->input->post($compare_with);

    if($end_date != "") {

      if($start_date == NULL || $start_date == " "){

        $this->form_validation->set_message('_check_startdate_exists', 'please enter Start Date or enter blank in End date');
        return false;

      } else {
        return true;
      }
    } else {
      return true;
    }
  }

  function _validate_registration_dates($end_date = '') {

    $start_date = $this->input->post('reg_start_date');

    if($start_date != NULL && $end_date != NULL) {

      if(strtotime($start_date) > strtotime($end_date)) {
        $this->form_validation->set_message('_validate_registration_dates', 'Registration End date should be greater than Start Date');
        return false;
      } else {
        return true;
      }
    } else {
     return true;
   }
  }

  function _validate_tournament_dates($str = '') {
    $start_date = $this->input->post('ta_start_date');
    if($start_date != NULL && $str != NULL) {
      if(strtotime($start_date) > strtotime($str)) {
        $this->form_validation->set_message('_validate_tournament_dates', 'Tournament End date should be greater than Start Date');
        return false;
      } else {
        return true;
      }

    } else {
      return true;
    }
  }

  function _check_sports_name($sports_name =""){

    $sports_name=$this->input->post('sports_name');  
    if(!is_array($sports_name)){

      $this->form_validation->set_message('_check_sports_name', 'Select at-least 1 sport');
      return false;
    } else {

      return true;
    }
  }

/* =========================== END Tournament Add ==================================== */

/* ======================== Start Tournament Edit ======================================= */

  function tournament_edit($event_id = NULL) {

    if (!($this->tank_auth->is_logged_in_admin())) {
      redirect('adminlogin');
    }


    if (!($this->tank_auth->get_admin_access_role() == 'mas' || $this->tank_auth->get_admin_access_role() == 'eo')){
      $this->session->set_flashdata('err_message', $this->lang->line('unauthorizes_url'));
      redirect('admin-panel');
    }

    $header = $footer = $view = array();

    //validate tournament_id 

    if(is_null($tournament_detail_by_id = $this->_db_tournamentAllot->get_tournament_detail_by_id($event_id))) {

      //Flash Message 
      $this->session->set_flashdata('err_message', "Request Tournament is not exists in system");
      redirect('tournament-allocation');

    } else {

      if($this->tank_auth->get_admin_access_role() != 'mas'){
        if(!(isset($tournament_detail_by_id->event_asgn_org)  && ($tournament_detail_by_id->event_asgn_org == $this->tank_auth->get_user_id_admin()))){
          //Flash Message 
          $this->session->set_flashdata('err_message', "Unauthorize access!!");
          redirect('tournament-allocation');
        }
      }
      $view['tadata'] = $tournament_detail_by_id;
    }
    
    $header['page'] = 'ta_edit';
    $footer['page'] = 'ta_edit';
    $header['title'] = $this->lang->line('ta_title_edit');
   /* $header['stylesheet'] = array(
      'assets/css/bootstrap.3.min.css',
      'assets/css/font-awesome.min.css',
      'assets/plugins/chosen/_v1.8.3/chosen.min.css',
      'assets/plugins/datatable/datatables.min.css',
      'assets/plugins/datatable/buttons.dataTables.min.css',
      'assets/css/datetime-picker/bootstrap-datetimepicker.min.css',
      'assets/css/sweetalert2.min.css',
      'assets/css/admin-panel.css',
      'assets/feedback/css/feedback.admin.css',
      'assets/feedback/css/feedback.admin.responsive.css'
    );
    $header['javascript'] = array(
      'assets/js/jquery-2.1.1.js'
    );
    $footer['javascript'] = array(
      'assets/js/bootstrap.3.min.js',
      'assets/js/datetime-picker/moment-2.4.0.js',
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
      'assets/js/datetime-picker/bootstrap-datetimepicker.js'
    );*/

    $header['stylesheet'] = array(
      'assets/css/bootstrap.3.min.css',
      'assets/css/font-awesome.min.css',
      'assets/plugins/chosen/_v1.8.3/chosen.min.css',
      'assets/css/admin-panel.css',
      'assets/feedback/css/feedback.admin.css',
      'assets/feedback/css/feedback.admin.responsive.css',
      'assets/plugins/date-picker/bootstrap-datepicker.min.css'
    );
    $header['javascript'] = array(
      'assets/js/jquery-2.1.1.js'
    );
    $footer['javascript'] = array(
      'assets/js/bootstrap.3.min.js',
      'assets/js/sweetalert2.min.js',
      'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
      'assets/plugins/date-picker/bootstrap-datepicker.min.js'
    );

    $view['ref_sports'] = $this->_db_tournamentAllot->get_sport_lists();
    $view['tournament_cancel_status'] = $this->_db_tournamentAllot->_check_tournament_cancel_activate_status($event_id);
    $view['get_uploaded_joining_file'] = $this->_db_tournamentAllot->_get_uploaded_file($event_id);
    $view['get_uploaded_lo_file'] = $this->_db_tournamentAllot->_get_uploaded_lo_file($event_id);
    $view['get_uploaded_result_file'] = $this->_db_tournamentAllot->_get_uploaded_result_file($event_id);
    //print_r($view['get_uploaded_joining_file']);
    //die();

    
    $this->load->view('admin_activities/header',$header);
    $this->load->view('admin_activities/topnavbar_admin',$header);

    if($this->tank_auth->get_admin_access_role() === 'mas'){
      $this->load->view('admin_activities/tournament_allocation/tournament_edit',$view);  
    }else{
      $this->load->view('admin_activities/tournament_allocation/tournament_edit_eo',$view);  
    }
    
    $this->load->view('admin_activities/footer',$footer);
  }

/* =========================== END Tournament Edit ==================================== */




  function tournament_allocation_edit($event_id = NULL) {

   $status = '';
   $msg = '';
   $act = '';
   $data=array();


   if (!($this->tank_auth->is_logged_in_admin())) {
              
      $status = 'logout';
      $msg = "Your session is expired!\n Please Login to continue.";

      echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
      die;      
    }

    if ($this->tank_auth->get_admin_access_role() != 'mas'){

      $status = 'warning';
      $msg = $this->lang->line('unauthorizes_url');

      echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
      die;  
    }


    if(is_null($tournament_detail_by_id = $this->_db_tournamentAllot->get_tournament_detail_by_id($event_id))) {

      $status = 'warning';
      $msg = "Request Tournament is not exists in system";

      echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
      die;   
    }   



    $backendstatus = $tournament_detail_by_id->backend_satus;


   

    $this->form_validation->set_rules('event_name','Event name','strip_tags|trim|required|xss_clean|callback__validate_unique_event_nameForUpdate['.$event_id.']');

    
   // $this->form_validation->set_rules('event_name','Event name','strip_tags|trim|required|xss_clean');



    $this->form_validation->set_rules('reg_start_date','Start Date','strip_tags|trim|valid_date_with_allowBlank|callback__check_enddate_exists[reg_end_date]|xss_clean');
      $this->form_validation->set_rules('reg_end_date','End Date','strip_tags|trim|xss_clean|valid_date_with_allowBlank|callback__check_startdate_exists[reg_start_date]|callback__validate_registration_dates');

      $this->form_validation->set_rules('ta_start_date','Tournament Start Date','strip_tags|trim|valid_date_with_allowBlank|callback__check_enddate_exists[ta_end_date]|xss_clean');
      $this->form_validation->set_rules('ta_end_date','Tournament End Date','strip_tags|trim|xss_clean|valid_date_with_allowBlank|callback__check_startdate_exists[ta_start_date]|callback__validate_tournament_dates');

    $this->form_validation->set_rules('show_on_web','show on Portal','strip_tags|trim|required|xss_clean');
    $this->form_validation->set_rules('event_location','Location','strip_tags|trim|xss_clean');
    

    


    if($backendstatus == 'Not Set') {
     
      $this->form_validation->set_rules('state_cpo_name','state cpo name','strip_tags|trim|required|xss_clean');
     $this->form_validation->set_rules('event_year','event year','strip_tags|trim|required|xss_clean');
      //$this->form_validation->set_rules('sports_name[]','Sports Name','strip_tags|trim|callback__check_sports_name|xss_clean');

       $this->form_validation->set_rules('event_other_hidden','Others','strip_tags|trim|xss_clean');
      $other_fields_hidden= $this->input->post('event_other_hidden');
      

      $other_fields_value='';
      $sports_name=array();

      if(isset($other_fields_hidden) && $other_fields_hidden=='Other'){
       
      $this->form_validation->set_rules('event_other','Others','strip_tags|trim|xss_clean|required');
       $other_fields_value= $this->input->post('event_other');
      }else{
        
       $this->form_validation->set_rules('sports_name[]','Sports Name','strip_tags|trim|callback__check_sports_name|xss_clean');
       $sports_name=$this->input->post('sports_name'); 
      }
      

    }


    if ($this->form_validation->run()) {

      $tournament_data = array(
          'event_name' => $this->form_validation->set_value('event_name'),
          'dt_active_reg_from' => $this->form_validation->set_value('reg_start_date'),
          'dt_active_reg_to' => $this->form_validation->set_value('reg_end_date'),
          'ta_start_dt' => $this->form_validation->set_value('ta_start_date'),
          'ta_end_dt' => $this->form_validation->set_value('ta_end_date'),
          'show_on_web' => $this->form_validation->set_value('show_on_web'),
          'location' => $this->form_validation->set_value('event_location'),
          
        );



      if($backendstatus == 'Not Set') {

         $event_year=$this->form_validation->set_value('event_year');

        if($event_year=='2018') {
          $session='2018-2019'; 
        }else if($event_year=='2019') {
          $session='2019-2020';
        }else if($event_year=='2020') {
          $session='2020-2021';
        }else if($event_year=='2021') {
          $session='2021-2022';
        } else if($event_year=='2022') {
          $session='2022-2023';
        } else if($event_year=='2023') {
          $session='2023-2024';
        } else if($event_year=='2024') {
          $session='2024-2025';
        } else {
          $session='2024-2025';
        }

        $str=explode(" ", $this->form_validation->set_value('event_name'));
        $event_year=$this->form_validation->set_value('event_year');
        /*$slug=implode("-",$str).'-'.$event_year;*/


        
           
        if($sports_name){ 
          $final_sports_name=implode("|",$sports_name);
        }
        else{
          $final_sports_name=NULL;
        }


        /*$tournament_data['event_slug'] = $slug;*/
        $statcpo=$this->form_validation->set_value('state_cpo_name');
        if($statcpo=='-'){
          $statcpo=NULL;
        }
        $tournament_data['state_cpo_name'] = $statcpo;
       // $tournament_data['state_cpo_name'] = $this->form_validation->set_value('state_cpo_name');
        $tournament_data['event_sports'] = $final_sports_name;
        $tournament_data['session'] = $session;
        $tournament_data['other_sport'] = $other_fields_value;
        $tournament_data['event_year'] = $event_year;

      }

      $insertId=$this->_db_tournamentAllot->_tournament_allocation_update($tournament_data, $tournament_detail_by_id->event_id);

      $status = 'success';
      $msg = 'Successfully Insert Tournament allocation data';

    } else {

      $validationArray=array();
      if(isset($other_fields_hidden)&& $other_fields_hidden=='Other'){
        $validationArray=array('event_name','event_year','state_cpo_name','reg_start_date','reg_end_date','ta_start_date','ta_end_date','show_on_web','event_other');
      }else{
        $validationArray=array('event_name','event_year','sports_name[]','state_cpo_name','reg_start_date','reg_end_date','ta_start_date','ta_end_date','show_on_web');

      }
      
      foreach ($validationArray as $order => $field_name) {
   
        
        if($field_name == 'sports_name[]') {

          $data['#err-'.'sports_name'] = form_error($field_name,' ',' ');

        } else {
          $data['#err-'.$field_name] = form_error($field_name,' ',' ');
        }

      }
      $status = 'error';
      $msg = 'Invalid request!';
    }



    echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));  
  } 


  function _validate_unique_event_nameForUpdate($event_name = '', $eventid) {
    $event_year= $this->input->post('event_year');
    $countRows = $this->_db_tournamentAllot->get_count_tournament_by_nameForUpdate($event_name, 'event_id', $eventid,$event_year);

    if($countRows != 0 ) {

      $this->form_validation->set_message('_validate_unique_event_nameForUpdate', 'Event Name should be unique for a session year');
      return false;

    } else {

      return true;
    }

  }


/* =========================== Tournament Edit Event HOST  ==================================== */
  function tournament_allocation_edit_eo($event_id = NULL) {

   $status = '';
   $msg = '';
   $act = '';
   $data=array();


   if (!($this->tank_auth->is_logged_in_admin())) {
              
      $status = 'logout';
      $msg = "Your session is expired!\n Please Login to continue.";

      echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
      die;      
    }

    if ($this->tank_auth->get_admin_access_role() != 'eo'){

      $status = 'warning';
      $msg = $this->lang->line('unauthorizes_url');

      echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
      die;  
    }


    if(is_null($tournament_detail_by_id = $this->_db_tournamentAllot->get_tournament_detail_by_id($event_id))) {

      $status = 'warning';
      $msg = "Request Tournament is not exists in system";

      echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
      die;   
    }else {

      if($this->tank_auth->get_admin_access_role() != 'mas'){
        if(!(isset($tournament_detail_by_id->event_asgn_org)  && ($tournament_detail_by_id->event_asgn_org == $this->tank_auth->get_user_id_admin()))){
          //Flash Message 
          $status = 'warning';
          $msg = $this->lang->line('unauthorizes_url');

          echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
          die; 

        }
      }
    }   



    $backendstatus = $tournament_detail_by_id->backend_satus;


   
    



    $this->form_validation->set_rules('reg_start_date','Start Date','strip_tags|trim|valid_date_with_allowBlank|callback__check_enddate_exists[reg_end_date]|xss_clean');
      $this->form_validation->set_rules('reg_end_date','End Date','strip_tags|trim|xss_clean|valid_date_with_allowBlank|callback__check_startdate_exists[reg_start_date]|callback__validate_registration_dates');


    


    if ($this->form_validation->run()) {

      $tournament_data = array(
          'dt_active_reg_from' => $this->form_validation->set_value('reg_start_date'),
          'dt_active_reg_to' => $this->form_validation->set_value('reg_end_date'),          
        );




      $insertId=$this->_db_tournamentAllot->_tournament_allocation_update($tournament_data, $tournament_detail_by_id->event_id);

      $status = 'success';
      $msg = 'Successfully Insert Tournament allocation data';

    } else {

      $validationArray=array();
      if(isset($other_fields_hidden)&& $other_fields_hidden=='Other'){
        $validationArray=array('event_name','event_year','state_cpo_name','reg_start_date','reg_end_date','ta_start_date','ta_end_date','show_on_web','event_other');
      }else{
        $validationArray=array('event_name','event_year','sports_name[]','state_cpo_name','reg_start_date','reg_end_date','ta_start_date','ta_end_date','show_on_web');

      }
      
      foreach ($validationArray as $order => $field_name) {
   
        
        if($field_name == 'sports_name[]') {

          $data['#err-'.'sports_name'] = form_error($field_name,' ',' ');

        } else {
          $data['#err-'.$field_name] = form_error($field_name,' ',' ');
        }

      }
      $status = 'error';
      $msg = 'Invalid request!';
    }



    echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));  
  }
/* =========================== END Tournament Event HOST ==================================== */
// Event Cancel
  function tournament_allocation_cancel_activate()
  {
    $msg='';
    $status='';
    $data=array();
    $data='';
    $event_id = $this->input->post('event_id'); 
    $isCancel = $this->input->post('isCancel'); 
    if ($this->tank_auth->is_logged_in_admin()) {
         $this->_db_tournamentAllot->_tournament_allocation_cancel_activate($event_id,$isCancel);
         $msg=$isCancel=='yes'?'Successfully Canceled your event':'Successfully Activate your event';
         $status='success';
         echo json_encode(array('status'=>$status,'msg'=>$msg, 'data'=>$data));
      }else{
        $status = 'logout';
        $msg = "Your session is expired!\n Please Login to continue.";
        echo json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data));
      }
    
  }

  // upload joining instruction
  
  function joining_instruction_file_upload()
  {

      $this->load->config('lascot');

      if (!($this->tank_auth->is_logged_in_admin())) {
          $json['status'] = 'logout';
          $json['msg'] = $this->lang->line('aa_logout');
          outp_json($json);
      }      
      $json = outp_json('frame');
      $config = array(
          'upload_path'       => $this->config->item('ji_file_upload_path'),
         'allowed_types'     => $this->config->item('ji_file_allowed_types'),
       // 'upload_path'       => 'media/joining_instruction',
       //   'allowed_types'     => 'pdf|PDF|docx|DOCX|doc|DOC',
          'max_size'          => $this->config->item('max_image_size','lascot'),
          'encrypt_name'      => TRUE
      );

        $config['ji_file_upload_path']   = 'media/joining_instruction';
        $config['ji_file_allowed_types'] = 'pdf|PDF|docx|DOCX|doc|DOC';
      $this->load->library('upload', $config);

      if ( ! $this->upload->do_upload('file')) {
          $json['msg'] = $this->upload->display_errors(' ', ' ');
          outp_json($json);
      }

      $data = $this->upload->data();


      $userId = $this->tank_auth->get_user_id_admin();
      $event_id = $_GET['event_id'];
      $file_id = $this->_db_tournamentAllot->upload_joining_instruction_attachment($config['upload_path'],$data['orig_name'],$data['file_name'],$data['file_size'],$data['file_ext'],$userId,$event_id);

      if($file_id){

        $json['data'][] = $file_id;
        $json['data'][] = $config['upload_path']; /* PATH */
        $json['data'][] = $data['file_name']; /* NAME */

        $json['status'] = 'success';
        $json['msg'] = 'Uploaded successfully';

      }else{
        $json['status'] = 'error';
        $json['msg'] = 'You are not authorized to upload the data.';
      }

      /* SAMPLE 
      $json['status'] = 'error';
        $json['msg'] = 'You are not authorized to upload the data.';

      outp_json($json);
      die;
      */
     
      

      outp_json($json);
  }

  function joining_instruction_file_delete()
  {
      $json = outp_json('frame');

      if (!($this->tank_auth->is_logged_in_admin())) {
          $json['status'] = 'logout';
          $json['msg'] = $this->lang->line('aa_logout');
          //echo "logged in admin";
          outp_json($json);
      }

      $event_id = (int) $this->input->post('param1',true);
      $user_id = $this->tank_auth->get_user_id_admin();  

      if($this->tank_auth->get_admin_access_role() === 'mas'){
        //echo "Into Mas body";     
          $this->_db_tournamentAllot->delete_reply_attachment_admin_mas($event_id,$user_id);
          $json['status'] = 'success';
          $json['msg'] = 'Deleted successfully';
          //die();
      }else {        
            //echo "Into user";
        if(is_null($this->_db_tournamentAllot->delete_reply_attachment($event_id,$user_id))){
          $json['status'] = 'error';
          $json['msg'] = 'Invalid Request';
        }else{
          $json['status'] = 'success';
          $json['msg'] = 'Deleted successfully';
        }
       
        
      }   

      outp_json($json);
  }

  // upload Liaison Officers
  
  function liaison_officer_file_upload()
  {

      $this->load->config('lascot');

      if (!($this->tank_auth->is_logged_in_admin())) {
          $json['status'] = 'logout';
          $json['msg'] = $this->lang->line('aa_logout');
          outp_json($json);
      }      
      $json = outp_json('frame');
      $config = array(
          'upload_path'       => $this->config->item('ji_file_upload_path_lo'),
         'allowed_types'     => $this->config->item('ji_file_allowed_types_lo'),
       // 'upload_path'       => 'media/joining_instruction',
       //   'allowed_types'     => 'pdf|PDF|docx|DOCX|doc|DOC',
          'max_size'          => $this->config->item('max_image_size','lascot'),
          'encrypt_name'      => TRUE
      );

        $config['ji_file_upload_path']   = 'media/lo_details';
        $config['ji_file_allowed_types'] = 'pdf|PDF|docx|DOCX|doc|DOC';
      $this->load->library('upload', $config);

      if ( ! $this->upload->do_upload('file')) {
          $json['msg'] = $this->upload->display_errors(' ', ' ');
          outp_json($json);
      }

      $data = $this->upload->data();


      $userId = $this->tank_auth->get_user_id_admin();
      $event_id = $_GET['event_id'];
      $file_id = $this->_db_tournamentAllot->upload_liaison_officers_attachment($config['upload_path'],$data['orig_name'],$data['file_name'],$data['file_size'],$data['file_ext'],$userId,$event_id);

      if($file_id){

        $json['data'][] = $file_id;
        $json['data'][] = $config['upload_path']; /* PATH */
        $json['data'][] = $data['file_name']; /* NAME */

        $json['status'] = 'success';
        $json['msg'] = 'Uploaded successfully';

      }else{
        $json['status'] = 'error';
        $json['msg'] = 'You are not authorized to upload the data.';
      }

      /* SAMPLE 
      $json['status'] = 'error';
        $json['msg'] = 'You are not authorized to upload the data.';

      outp_json($json);
      die;
      */
     
      

      outp_json($json);
  }

  function lo_file_delete()
  {
      $json = outp_json('frame');

      if (!($this->tank_auth->is_logged_in_admin())) {
          $json['status'] = 'logout';
          $json['msg'] = $this->lang->line('aa_logout');
          //echo "logged in admin";
          outp_json($json);
      }

      $event_id = (int) $this->input->post('param1',true);
      $user_id = $this->tank_auth->get_user_id_admin();  

      if($this->tank_auth->get_admin_access_role() === 'mas'){
        //echo "Into Mas body";     
         // $this->_db_tournamentAllot->delete_reply_attachment_admin_mas($event_id,$user_id);
          $json['status'] = 'success';
          $json['msg'] = 'Deleted successfully';
          //die();
      }else {        
            //echo "Into user";
        if(is_null($this->_db_tournamentAllot->delete_reply_attachment_lo($event_id,$user_id))){
          $json['status'] = 'error';
          $json['msg'] = 'Invalid Request';
        }else{
          $json['status'] = 'success';
          $json['msg'] = 'Deleted successfully';
        }
       
        
      }   

      outp_json($json);
  }

  // upload final result
  
  function final_result_file_upload()
  {

      $this->load->config('lascot');

      if (!($this->tank_auth->is_logged_in_admin())) {
          $json['status'] = 'logout';
          $json['msg'] = $this->lang->line('aa_logout');
          outp_json($json);
      }      
      $json = outp_json('frame');
      $config = array(
          'upload_path'       => $this->config->item('ji_file_upload_path_result'),
         'allowed_types'     => $this->config->item('ji_file_allowed_types_result'),
       // 'upload_path'       => 'media/joining_instruction',
       //   'allowed_types'     => 'pdf|PDF|docx|DOCX|doc|DOC',
          'max_size'          => $this->config->item('max_image_size','lascot'),
          'encrypt_name'      => TRUE
      );

        $config['ji_file_upload_path_result']   = 'media/final_result';
        $config['ji_file_allowed_types_result'] = 'pdf|PDF|docx|DOCX|doc|DOC';
      $this->load->library('upload', $config);

      if ( ! $this->upload->do_upload('file')) {
          $json['msg'] = $this->upload->display_errors(' ', ' ');
          outp_json($json);
      }

      $data = $this->upload->data();


      $userId = $this->tank_auth->get_user_id_admin();
      $event_id = $_GET['event_id'];
      $file_id = $this->_db_tournamentAllot->upload_final_result_attachment($config['upload_path'],$data['orig_name'],$data['file_name'],$data['file_size'],$data['file_ext'],$userId,$event_id);

      if($file_id){

        $json['data'][] = $file_id;
        $json['data'][] = $config['upload_path']; /* PATH */
        $json['data'][] = $data['file_name']; /* NAME */

        $json['status'] = 'success';
        $json['msg'] = 'Uploaded successfully';

      }else{
        $json['status'] = 'error';
        $json['msg'] = 'You are not authorized to upload the data.';
      }

      /* SAMPLE 
      $json['status'] = 'error';
        $json['msg'] = 'You are not authorized to upload the data.';

      outp_json($json);
      die;
      */
     
      

      outp_json($json);
  }

  function final_result_file_delete()
  {
      $json = outp_json('frame');

      if (!($this->tank_auth->is_logged_in_admin())) {
          $json['status'] = 'logout';
          $json['msg'] = $this->lang->line('aa_logout');
          //echo "logged in admin";
          outp_json($json);
      }

      $event_id = (int) $this->input->post('param1',true);
      $user_id = $this->tank_auth->get_user_id_admin();  

      if($this->tank_auth->get_admin_access_role() === 'mas'){
        //echo "Into Mas body";     
          $this->_db_tournamentAllot->delete_reply_result_admin_mas($event_id,$user_id);
          $json['status'] = 'success';
          $json['msg'] = 'Deleted successfully';
          //die();
      }else {        
            //echo "Into user";
        if(is_null($this->_db_tournamentAllot->delete_reply_attachment_result($event_id,$user_id))){
          $json['status'] = 'error';
          $json['msg'] = 'Invalid Request';
        }else{
          $json['status'] = 'success';
          $json['msg'] = 'Deleted successfully';
        }
       
        
      }   

      outp_json($json);
  }


  /* ======================== Start Tournament Edit ======================================= */

/* UNUSED CODE
  function joining_instruction_event_list_page($event_id = NULL) {

    if (!($this->tank_auth->is_logged_in_admin())) {
      redirect('adminlogin');
    }
   
   
    $header = $footer = $view = array();   

    $header['page'] = 'ta_joining_instruction_event_list';
    $footer['page'] = 'ta_joining_instruction_event_list';
    $header['title'] = $this->lang->line('ta_title_joining_instruction');
    $header['stylesheet'] = array(
      'assets/css/bootstrap.3.min.css',
      'assets/css/font-awesome.min.css',
      'assets/plugins/chosen/_v1.8.3/chosen.min.css',
      'assets/css/admin-panel.css',
      'assets/feedback/css/feedback.admin.css',
      'assets/feedback/css/feedback.admin.responsive.css',
      'assets/plugins/date-picker/bootstrap-datepicker.min.css'
    );
    $header['javascript'] = array(
      'assets/js/jquery-2.1.1.js'
    );
    $footer['javascript'] = array(
      'assets/js/bootstrap.3.min.js',
      'assets/js/sweetalert2.min.js',
      'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
      'assets/plugins/date-picker/bootstrap-datepicker.min.js'
    );
   // $view['eo_assigned'] = $this->_db_tournamentAllot->event_organizer_assigned_to_events_for_upload();

    $this->load->view('admin_activities/header',$header);
    $this->load->view('admin_activities/topnavbar_admin',$header);
    $this->load->view('admin_activities/joining_instruction/joining_instruction_event_listing',$view);
    $this->load->view('admin_activities/footer',$footer);
  }

  function joining_instruction_upload_page($event_id = NULL) {



      if (!($this->tank_auth->is_logged_in_admin())) {
        redirect('adminlogin');
      }
     
     
      $header = $footer = $view = array();

      $header['page'] = 'ta_joining_instruction';
      $footer['page'] = 'ta_joining_instruction';
      $header['title'] = $this->lang->line('ta_title_joining_instruction');
      $header['stylesheet'] = array(
        'assets/css/bootstrap.3.min.css',
        'assets/css/font-awesome.min.css',
        'assets/plugins/chosen/_v1.8.3/chosen.min.css',
        'assets/css/admin-panel.css',
        'assets/feedback/css/feedback.admin.css',
        'assets/feedback/css/feedback.admin.responsive.css',
        'assets/plugins/date-picker/bootstrap-datepicker.min.css'
      );
      $header['javascript'] = array(
        'assets/js/jquery-2.1.1.js'
      );
      $footer['javascript'] = array(
        'assets/js/bootstrap.3.min.js',
        'assets/js/sweetalert2.min.js',
        'assets/plugins/chosen/_v1.8.3/chosen.jquery.min.js',
        'assets/plugins/date-picker/bootstrap-datepicker.min.js'
      );
      $view['ref_sports'] = $this->_db_tournamentAllot->get_sport_lists();
      $view['event_id']=$event_id;      
      if(is_null($tournament_detail_by_id = $this->_db_tournamentAllot->get_tournament_detail_by_id($event_id))) {
        //Flash Message 
        $this->session->set_flashdata('err_message', "Request Tournament is not exists in system");
        redirect('joining_instructions');

      } else {
        $view['tadata'] = $tournament_detail_by_id;
      }
      
      $view['tournament_cancel_status'] = $this->_db_tournamentAllot->_check_tournament_cancel_activate_status($event_id);
      $view['get_uploaded_joining_file'] = $this->_db_tournamentAllot->_get_uploaded_file($event_id);     

      $this->load->view('admin_activities/header',$header);
      $this->load->view('admin_activities/topnavbar_admin',$header);
      $this->load->view('admin_activities/joining_instruction/joining_instruction',$view);
      $this->load->view('admin_activities/footer',$footer);
  }

  */

}
/* End of file feedback_suggestion.php */
/* Location: ./application/controllers/admin/feedback_suggestion.php */
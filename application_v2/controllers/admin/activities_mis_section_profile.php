<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Activities_mis_section_profile extends CI_Controller
{
    private $array_chunk     = 500;
    private $date_Ymd_his    = 'Y-m-d H:i:s';

    function __construct()
    {
        parent::__construct();

        $this->load->library('tank_auth');

        if (strpos($this->input->server('REQUEST_URI'), 'acitivities_v2'))
        {
            $this->input->is_ajax_request() ? outp_json() : show_404();
        }

        // if (($this->tank_auth->is_logged_in_admin()) && (!($this->tank_auth->get_user_id_admin()>0)))
        // {
        //     $this->input->is_ajax_request() ? outp_json('error','Please Login') : redirect('adminlogout');
        // }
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


        $this->lang->load('admin_acitivities');
        $this->load->model('aipscb_19_events_model','db_aipscb19');
        $this->load->model('mis_section/activities_mis_section_profile_model','db_Act_MIS_Profile');
        $this->load->library(array('form_validation'));
        $this->load->helper('dynamic_sports');
    }



// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// DISPLAY Player Details Overlay For EDIT Profile 
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------   

    function updt_slctd_ctgr_get_section()
    {
        $event_id = ce_event_id();
        $entry_form_template = get_entry_form_template_by_event_id($event_id);
// print_r($entry_form_template);die;
        $event_entryFormTemplate = ce_event_entryFormTemplate();

        if ($event_id)
        {
            if($event_entryFormTemplate == 'archery_championship') {
                $method_name = '_ajax_updt_slctd_ctgr_get__archery_championship';
            }elseif($event_entryFormTemplate == 'badminton_championship') {
                $method_name = '_ajax_updt_slctd_ctgr_get__badminton_championship';
            }elseif($event_entryFormTemplate == 'shooting_aipdm_cluster') {
                $method_name = '_ajax_updt_slctd_ctgr_get__shooting_aipdm_cluster';
            }elseif($event_entryFormTemplate == 'golf_tournament') {
                $method_name = '_ajax_updt_slctd_ctgr_get__golf_event';
            }elseif($event_entryFormTemplate == 'duty_meet_competition') {
                $method_name = '_ajax_updt_slctd_ctgr_get__duty_meet_event';
            }elseif($event_entryFormTemplate == 'equestrian_championship') {
                $method_name = '_ajax_updt_slctd_ctgr_get__equestrian_event';
            }elseif($event_entryFormTemplate == 'generic') {

                $method_name = '_ajax_updt_slctd_ctgr_get_for_generic_event';
            }else{

            }

            if (method_exists($this, $method_name))
            {
                $outp_json = $this->$method_name($event_id);
                outp_json($outp_json);
            }else{
                die();
            }

            if($entry_form_template=="generic") {

                    $method_name = '_ajax_updt_slctd_ctgr_get_generic_event';
            } else {    
                $method_name = '_ajax_updt_slctd_ctgr_get_'.$event_id;
            }
            
        }

        outp_json('error','Form will be available soon to update details');
    }



    function _ajax_updt_slctd_ctgr_get__archery_championship($event_id)
    {
        $json = outp_json('frame');

        $form_data = array();

        $player_aid = (int) $this->input->post('param1',true);
        $user_id = (int) $this->input->post('param2',true);

        $scpo_reg_data = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

        if (is_null($scpo_reg_data))
        {
            $json['msg'] = 'Organization must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $scpo_name_data = $this->db_aipscb19->get_scpo_dtl($user_id,'state_cpo_name');

        $scpo_name = is_null($scpo_name_data) ? 'Organization' : $scpo_name_data->state_cpo_name;

        if ($scpo_reg_data->status != 'final_submit')
        {
            $json['msg'] = $scpo_name . ' must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,player_gender,player_event,player_event_qualify,status');

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        // if ($player_data->status == 'qualify')
        // {
        //     $json['msg'] = "Player has qualified, \ndetails cannot be updated";
        //     return $json;
        // }
        $qualify = ($player_data->status == 'qualify') ? true : false;
        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);
        $participated = (strlen($q) > 0) ? true : false;

        // if (strlen($q) > 0)
        // {
        //     $json['msg'] = "Player has participated, \ndetails cannot be updated";
        //     return $json;
        // }

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        $form_data['qualify_or_participated'] = ($qualify || $participated);
       
        $form_data['p_evnt_qlfd'] = $q;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';

        $json['data'] = $this->load->view('v2/admin_activities/mis_section/ajax/updt_slctd_ctgr_get_for_archery',$form_data,true);
        return $json;
    }


    function _ajax_updt_slctd_ctgr_get__badminton_championship($event_id)
    {
        $json = outp_json('frame');

        $form_data = array();

        $player_aid = (int) $this->input->post('param1',true);
        $user_id = (int) $this->input->post('param2',true);

        $scpo_reg_data = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

        if (is_null($scpo_reg_data))
        {
            $json['msg'] = 'Organization must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $scpo_name_data = $this->db_aipscb19->get_scpo_dtl($user_id,'state_cpo_name');

        $scpo_name = is_null($scpo_name_data) ? 'Organization' : $scpo_name_data->state_cpo_name;

        if ($scpo_reg_data->status != 'final_submit')
        {
            $json['msg'] = $scpo_name . ' must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,player_gender,player_event,extra_field_data,player_event_qualify,status');

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);
        $participated = (strlen($q) > 0) ? true : false;
        $qualify = ($player_data->status == 'qualify') ? true : false;

        $this->load->helper('cluster_sports');
        //echo "<pre>";
        //print_r($player_data);
        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        $form_data['extra_field_data'] = $player_data->extra_field_data;
        $form_data['dsgn']=json_decode($player_data->extra_field_data);
        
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
        $form_data['evnt_ary'] = $dynamic_sports_list;
        $form_data['sports_list'] = $scategories_ary;
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('v2/admin_activities/ajax/updt_slctd_ctgr_get_20',$form_data,true);

        $json['data'] = $this->load->view('v2/admin_activities/mis_section/ajax/updt_slctd_ctgr_get_for_badminton',$form_data,true);

        return $json;
    }

    /** start dynamic code from here by kamal**/
    function _ajax_updt_slctd_ctgr_get_for_generic_event($event_id)
    {
        $json = outp_json('frame');

        $form_data = array();

        $player_aid = (int) $this->input->post('param1',true);
        $user_id = (int) $this->input->post('param2',true);

        $scpo_reg_data = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

        if (is_null($scpo_reg_data))
        {
            $json['msg'] = 'Organization must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $scpo_name_data = $this->db_aipscb19->get_scpo_dtl($user_id,'state_cpo_name');

        $scpo_name = is_null($scpo_name_data) ? 'Organization' : $scpo_name_data->state_cpo_name;

        if ($scpo_reg_data->status != 'final_submit')
        {
            $json['msg'] = $scpo_name . ' must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,player_gender,player_event,player_event_qualify,status');

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);
        $participated = (strlen($q) > 0) ? true : false;
        $qualify = ($player_data->status == 'qualify') ? true : false;

        //$this->load->helper('cluster_sports');

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
 
        $form_data['sports_list'] = get_sport_list_by_EventId($event_id);   
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('v2/admin_activities/ajax/updt_slctd_ctgr_get_generic_event',$form_data,true);
        return $json;
    }


    function _ajax_updt_slctd_ctgr_set_for_generic_event($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_gender_final','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');
     

        if ( ! $this->form_validation->run())
        {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $event_id = $this->form_validation->set_value('param1');
        $user_id = $this->form_validation->set_value('param2');
        $player_aid = $this->form_validation->set_value('param3');

        $player_name = $this->form_validation->set_value('player_name');
        //$player_gender = $this->form_validation->set_value('player_gender_final');
        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_event_qualify,status,player_user_id');

       if ($player_data->status == 'qualify'){
        $player_gender = $this->form_validation->set_value('player_gender_final');
         }else{
        $player_gender = $this->form_validation->set_value('player_gender');
         }

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ( ! ($player_data->player_user_id > 0))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ($player_data->status == 'qualify')
        {
            $qualify = true;
        }
        else
        {
            $qualify = false;
        }

        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);
        if (strlen($q) > 0)
        {
            $participated = true;
            $qualify_event_of_player = explode('|', $q);
        }
        else
        {
            $participated = false;
        }

        if ( ! ($qualify || $participated))
        {
            $err_msg = '';

            if ( ! $this->form_validation->required($player_name))
            {
                $err_msg .= "\n Please enter Player Name \n";
            }

            if ($err_msg != '')
            {
                $json['msg'] = $err_msg;
                return $json;
            }
        }

        $event_sport_list = get_sport_db_name_array_by_EventId($event_id);
        $entry_form_template = get_entry_form_template_by_event_id($event_id);
        $sports_male = array();
        $sports_female = array();

        if (array_key_exists('player_event',$_POST)) {
            
            foreach($event_sport_list as $sport_name){

                $this->config->load("sports/".$sport_name);
                /** Manage shooting aipdm **/
                if($sport_name=="pistol_shooting" && $entry_form_template=="shooting_aipdm_cluster"){

                    $get_sport_category = $this->config->item("pistol_shooting_aipdm");
                } else {
                    /***End Manage shooting aipdm **/
                    $get_sport_category = $this->config->item($sport_name);
                }
                $get_sport_type = get_single_sport_type_details($event_id,$sport_name);
                $index_ary = $get_sport_category[$get_sport_type->sport_type]['type_2'];
                $sport_pattern_type = $get_sport_category[$get_sport_type->sport_type]['type_0']['sport_patten'];
                $get_multi_categories_sports = get_multi_categories_selection_sport_list();

                if($sport_pattern_type==1){

                    if (array_key_exists($sport_name,$_POST['player_event'])) {
                        if ($_POST['player_event'][$sport_name] == 'yes') {
                            $sport_name_list[] = 'cluster_'.$sport_name.'_'.$event_id;
                            $sports_male[] = $get_sport_type->sport_id;
                            $sports_female[] = $get_sport_type->sport_id;
                        }
                    }

                }  
                else if($sport_pattern_type==2) {

                    if(!empty($_POST['player_event'][$sport_name])){

                        if(is_array($_POST['player_event'][$sport_name]) && !empty($_POST['player_event'][$sport_name])){ 

                            foreach ($_POST['player_event'][$sport_name] as $event_name => $event_categories_array) { 

                                if(is_array($event_categories_array) && !empty($event_categories_array)){ 
                        
                                      $sport_name_list[] = implode('|', $event_categories_array);
                                      $sports_male[] = $get_sport_type->sport_id;
                                      $sports_female[] = $get_sport_type->sport_id;

                                      /** check no of players **/
                                      foreach($event_categories_array as $single_cat){
                                            $total_players = get_players_count_by_category_slug_during_update($event_id,$single_cat,$user_id,$player_aid);
                                            $categories_max_players = isset($get_sport_category[$get_sport_type->sport_type]['setting'][$single_cat]['max_players']) ? $get_sport_category[$get_sport_type->sport_type]['setting'][$single_cat]['max_players']:'';
                                            if($categories_max_players){
                                                $sport_view_text = $get_sport_category[$get_sport_type->sport_type]['type_1'][$single_cat];
                                                if($total_players >= $categories_max_players){

                                                    $json['msg'] = "Can not add more than ".$categories_max_players." Players in ".$sport_view_text['s_t']." ".$sport_view_text['t'];
                                                    return $json;
                                                }
                                           }
                                        }
                                        /** check no of players **/
                                    
                                }  else {

                                    if (in_array($event_categories_array, $index_ary)) { 
                                      $sport_name_list[] = $event_categories_array;
                                      $sports_male[] = $get_sport_type->sport_id;
                                      $sports_female[] = $get_sport_type->sport_id;

                                        /** check max no of players **/
                                        $total_players =get_players_count_by_category_slug_during_update($event_id,$event_categories_array,$user_id,$player_aid);

                                        $categories_max_players = isset($get_sport_category[$get_sport_type->sport_type]['setting'][$event_categories_array]['max_players']) ? $get_sport_category[$get_sport_type->sport_type]['setting'][$event_categories_array]['max_players']:'';
                                        if($categories_max_players){
                                            $sport_view_text = $get_sport_category[$get_sport_type->sport_type]['type_1'][$event_categories_array];

                                            if($total_players >= $categories_max_players){

                                                $json['msg'] = "Can not add more than ".$categories_max_players." Players in ".$sport_view_text['s_t']." ".$sport_view_text['t'];
                                                return $json;
                                            }
                                        }
                                       /** check no of players **/
                                    }

                                }
                            }

                        } else if (!empty($_POST['player_event'][$sport_name])){

                            if(!empty($_POST['player_event'][$sport_name])){ 
                                
                                if (in_array($_POST['player_event'][$sport_name], $index_ary)) { 
                                      $sport_name_list[] = $_POST['player_event'][$sport_name];
                                      $sports_male[] = $get_sport_type->sport_id;
                                      $sports_female[] = $get_sport_type->sport_id;
                                }
                        
                            }

                        }
                    }
                }
                    
            }      

        }
           
        if(empty($sport_name_list))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

        $player_event_str = implode('|', $sport_name_list);
     
        $player_event_str = trim($player_event_str,'|');
        
        //echo"<pre>";
        //print_r($player_event_str);
       // die;
      // if(isset($qualify_event_of_player)){
      //  $qualify_event_of_player = implode('|', $qualify_event_of_player);
      //  $qualify_event_of_player = trim($qualify_event_of_player,'|');
      
      
      //   $player_event_str=$player_event_str.'|'.$qualify_event_of_player;
      //  }
        $qualifyStatus='draft';
        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournament Categories';
            return $json;
        }
       if(isset($qualify_event_of_player)){
        sort($qualify_event_of_player);       
        
        }
        if(isset($player_event_str)){
            $selected_event = explode('|', $player_event_str);
            sort($selected_event);
        }
        if(isset($qualify_event_of_player) && isset($player_event_str)){
        if($qualify_event_of_player==$selected_event){
            $qualifyStatus='qualify';
        }else{
           $qualifyStatus='draft'; 
        }
    }

        if ($qualify || $participated)
        {
            //$this->load->library('qualify_generic_lib');


           // $qualifyStatus='draft';

            $this->db_Act_MIS_Profile->update_player_details_after_qualify_for_generic_event($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
            $this->db_Act_MIS_Profile->update_player_details_for_generic_event($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
            
        }

       

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// UPDATE PLAYER PROFILE 
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------   

    function updt_crnt_ctgr_set_section()
    {
        $event_id = ce_event_id();

        $event_entryFormTemplate = ce_event_entryFormTemplate();

        if ($event_id)
        {

            if($event_entryFormTemplate == 'archery_championship') {
                $method_name = '_ajax_updt_slctd_ctgr_set_archery_championship';
            }elseif($event_entryFormTemplate == 'badminton_championship') {
                $method_name = '_ajax_updt_slctd_ctgr_set_badminton_championship';
            }elseif($event_entryFormTemplate == 'shooting_aipdm_cluster') {
                $method_name = '_ajax_updt_slctd_ctgr_set__shooting_aipdm_cluster';
            }elseif($event_entryFormTemplate == 'golf_tournament') {
                $method_name = '_ajax_updt_slctd_ctgr_set__golf_event';
            }elseif($event_entryFormTemplate == 'duty_meet_competition') {
                $method_name = '_ajax_updt_slctd_ctgr_set__duty_meet_event';
            }elseif($event_entryFormTemplate == 'equestrian_championship') {
                $method_name = '_ajax_updt_slctd_ctgr_set__equestrian_event';
            }elseif($event_entryFormTemplate == 'generic') {
                $method_name = '_ajax_updt_slctd_ctgr_set_for_generic_event';
            }


           // $method_name = '_ajax_updt_slctd_ctgr_set_'.$event_id;

            if (method_exists($this, $method_name))
            {
                $outp_json = $this->$method_name($event_id);
                outp_json($outp_json);
            }
        }

        outp_json('error','Form details could not be updated');
    }



    function _ajax_updt_slctd_ctgr_set_archery_championship($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_event[]','Tournament','strip_tags|trim|xss_clean');

        if ( ! $this->form_validation->run())
        {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $event_id = $this->form_validation->set_value('param1');
        $user_id = $this->form_validation->set_value('param2');
        $player_aid = $this->form_validation->set_value('param3');

        $player_name = $this->form_validation->set_value('player_name');
        $player_gender = $this->form_validation->set_value('player_gender');
        $player_event = $this->input->post('player_event',true);

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_event_qualify,status,player_user_id');

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if(!empty($player_event)){
        $_events = $_POST['player_event'];

        }
        // if ( ! ($player_data->player_user_id > 0))
        // {
        //     $json['msg'] = 'Details of Players not available';
        //     return $json;
        // }

        // if ($player_data->status == 'qualify')
        // {
        //     $json['msg'] = "Player has qualified, \ndetails cannot be updated";
        //     return $json;
        // }
        if ($player_data->status == 'qualify')
        {
            $qualify = true;
        }
        else
        {
            $qualify = false;
        }

        $player_event_qualify = (string) $player_data->player_event_qualify;
        $player_event_qualify = trim($player_event_qualify);

        if (strlen($player_event_qualify) > 0)
        {
            $participated = true;
            $qualify_event_of_player = explode('|', $player_event_qualify);
        }
        else
        {
            $participated = false;
        }

        if ( ! ($qualify || $participated))
        {
            $err_msg = '';

            if ( ! $this->form_validation->required($player_name))
            {
                $err_msg .= "\n Please enter Player Name \n";
            }

            if ($err_msg != '')
            {
                $json['msg'] = $err_msg;
                return $json;
            }
        }
        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);
        $player_event_qlfd = explode('|', $q);
        // if (strlen($q) > 0)
        // {
        //     $json['msg'] = "Player has participated, \ndetails cannot be updated";
        //     return $json;
        // }

        $e = array(
            'recurve_division',
            'compound_division',
            'indian_round'
        );
   
        $player_event_ary = array();
   
        $qualifyStatus='qualify';
        if(!empty($player_event)){
        foreach ($player_event as $event_slctd)
        {
            //if (in_array($event_slctd,$e))
               $qualifyStatus='draft';
                $player_event_ary[] = $event_slctd;
            //}
        }
        }
        foreach ($player_event_qlfd as $event_qualified)
        {
            
            $player_event_ary[] = $event_qualified;
            
        }
   
        if (count($player_event_ary) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournaments';
            return $json;
        }

        $player_event_str = implode('|', $player_event_ary);

        $player_event_str = trim($player_event_str,'|');

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournaments';
            return $json;
        }


        if ($qualify || $participated)
        {
            //$this->load->library('qualify_generic_lib');

         

            $this->db_Act_MIS_Profile->update_player_details_after_qualify_for_ArcheryTepmplate($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
           // $this->db_aipscb19->update_player_details_for_event_19($event_id,$user_id,$player_aid,$player_name,false,$player_event_str,$player_data->player_user_id,$extra_json);
           
            $this->db_Act_MIS_Profile->update_player_details_for_ArcheryTepmplate($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
        }
        


        

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    

    function _ajax_updt_slctd_ctgr_set_badminton_championship($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('player_dsgn','Designation','strip_tags|trim|xss_clean');
        $this->form_validation->set_rules('player_dsgn1','Designation','strip_tags|trim|xss_clean');
        $this->form_validation->set_rules('player_dsgn1_final','Designation final','strip_tags|trim|xss_clean');
        $this->form_validation->set_rules('player_gender_final','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');


        if ( ! $this->form_validation->run())
        {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $event_id = $this->form_validation->set_value('param1');
        $user_id = $this->form_validation->set_value('param2');
        $player_aid = $this->form_validation->set_value('param3');

        $player_name = $this->form_validation->set_value('player_name');
        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_event_qualify,status,player_user_id');

        
       
        $player_gender = $this->form_validation->set_value('player_gender_final');
        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);
        $participated1 = (strlen($q) > 0) ? true : false;
        $qualify1 = ($player_data->status == 'qualify') ? true : false;
        if ($qualify1 || $participated1){
         $player_event_dsgn = $this->form_validation->set_value('player_dsgn1_final');
         $extra_field_data=json_encode($player_event_dsgn,true);
          }else{
         $player_event_dsgn = $this->form_validation->set_value('player_dsgn');
         $extra_field_data=json_encode($player_event_dsgn,true);
          }
        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ( ! ($player_data->player_user_id > 0))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ($player_data->status == 'qualify')
        {
            $qualify = true;
        }
        else
        {
            $qualify = false;
        }

       
        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);

       
        if (strlen($q) > 0)
        {
            $participated = true;
            $qualify_event_of_player = explode('|', $q);
        }
        else
        {
            $participated = false;
        }

         $flag =  false;

        if (array_key_exists('player_event', $_POST))
        {
            $this->load->helper('cluster_sports');

            $index_ary = get_type_1_sport_categories_list_by_EventId($event_id);
            $flag=count($_POST['player_event']);
      
        }

        if (!($flag ))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

        $player_event_ary = array();


        if ($flag)
        {
            $player_event_ary = $_POST['player_event'];
            $player_event_str = implode('|', $player_event_ary);
        }  
        
      if(isset($qualify_event_of_player)){

        $selectedEvent_arr=$_POST['player_event'];       
        $final_event_array=array();

        $final_event_array=array_unique(array_merge($qualify_event_of_player,$selectedEvent_arr));
        $qualify_event_of_player = implode('|', $final_event_array);
        $player_event_str=$qualify_event_of_player;
       }

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournament Categories';
            return $json;
        }
        
        if ($qualify || $participated)
        {
                      
         $qualifyStatus='draft';

            $this->db_aipscb19->update_player_details_after_qualify_event_20($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id,$qualifyStatus,$extra_field_data);
        }
        else
        {

            $this->db_aipscb19->update_player_details_for_event_20($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id,$extra_field_data);
        }

       

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }


    // Shooting(AIPDM) edit details
    function _ajax_updt_slctd_ctgr_get__shooting_aipdm_cluster($event_id)
    {
        $json = outp_json('frame');

        $form_data = array();

        $player_aid = (int) $this->input->post('param1',true);
        $user_id = (int) $this->input->post('param2',true);

        $scpo_reg_data = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

        if (is_null($scpo_reg_data))
        {
            $json['msg'] = 'Organization must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $scpo_name_data = $this->db_aipscb19->get_scpo_dtl($user_id,'state_cpo_name');

        $scpo_name = is_null($scpo_name_data) ? 'Organization' : $scpo_name_data->state_cpo_name;

        if ($scpo_reg_data->status != 'final_submit')
        {
            $json['msg'] = $scpo_name . ' must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,player_gender,player_event,player_event_qualify,status');

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);
        $participated = (strlen($q) > 0) ? true : false;
        $qualify = ($player_data->status == 'qualify') ? true : false;

        $this->load->helper('cluster_sports');

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;

        $form_data['sports_list'] = get_sport_list_by_EventId($event_id);  
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('v2/admin_activities/mis_section/ajax/updt_slctd_ctgr_get_for_shooting_aipdm',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set__shooting_aipdm_cluster($event_id)
    {
        $json = outp_json('frame');
        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_gender_final','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');
     

        if ( ! $this->form_validation->run())
        {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $event_id = $this->form_validation->set_value('param1');
        $user_id = $this->form_validation->set_value('param2');
        $player_aid = $this->form_validation->set_value('param3');

        $player_name = $this->form_validation->set_value('player_name');
        //$player_gender = $this->form_validation->set_value('player_gender_final');
        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_event_qualify,status,player_user_id');

       if ($player_data->status == 'qualify'){
        $player_gender = $this->form_validation->set_value('player_gender_final');
         }else{
        $player_gender = $this->form_validation->set_value('player_gender');
         }

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ( ! ($player_data->player_user_id > 0))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ($player_data->status == 'qualify')
        {
            $qualify = true;
        }
        else
        {
            $qualify = false;
        }

        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);
        if (strlen($q) > 0)
        {
            $participated = true;
            $qualify_event_of_player = explode('|', $q);
        }
        else
        {
            $participated = false;
        }

        if ( ! ($qualify || $participated))
        {
            $err_msg = '';

            if ( ! $this->form_validation->required($player_name))
            {
                $err_msg .= "\n Please enter Player Name \n";
            }

            if ($err_msg != '')
            {
                $json['msg'] = $err_msg;
                return $json;
            }
        }

        $event_sport_list = get_sport_db_name_array_by_EventId($event_id);
        $entry_form_template = get_entry_form_template_by_event_id($event_id);
        $sports_male = array();
        $sports_female = array();

        if (array_key_exists('player_event',$_POST)) {
            
            foreach($event_sport_list as $sport_name){

                $this->config->load("sports/".$sport_name);
                /** Manage shooting aipdm **/
                if($sport_name=="pistol_shooting" && $entry_form_template=="shooting_aipdm_cluster"){

                    $get_sport_category = $this->config->item("pistol_shooting_aipdm");
                } else {
                    /***End Manage shooting aipdm **/
                    $get_sport_category = $this->config->item($sport_name);
                }
                $get_sport_type = get_single_sport_type_details($event_id,$sport_name);
                $index_ary = $get_sport_category[$get_sport_type->sport_type]['type_2'];
                $sport_pattern_type = $get_sport_category[$get_sport_type->sport_type]['type_0']['sport_patten'];
                $get_multi_categories_sports = get_multi_categories_selection_sport_list();

                if($sport_pattern_type==2) {

                    if(!empty($_POST['player_event'][$sport_name])){

                        if(is_array($_POST['player_event'][$sport_name]) && !empty($_POST['player_event'][$sport_name])){ 

                            foreach ($_POST['player_event'][$sport_name] as $event_name => $event_categories_array) { 

                                if(is_array($event_categories_array) && !empty($event_categories_array)){ 
                        
                                      $sport_name_list[] = implode('|', $event_categories_array);
                                      $sports_male[] = $get_sport_type->sport_id;
                                      $sports_female[] = $get_sport_type->sport_id;
                                    
                                }  else {

                                    if (in_array($event_categories_array, $index_ary)) { 
                                      $sport_name_list[] = $event_categories_array;
                                      $sports_male[] = $get_sport_type->sport_id;
                                      $sports_female[] = $get_sport_type->sport_id;
                                    }

                                }
                            }

                        } else if (!empty($_POST['player_event'][$sport_name])){

                            if(!empty($_POST['player_event'][$sport_name])){ 
                                
                                if (in_array($_POST['player_event'][$sport_name], $index_ary)) { 
                                      $sport_name_list[] = $_POST['player_event'][$sport_name];
                                      $sports_male[] = $get_sport_type->sport_id;
                                      $sports_female[] = $get_sport_type->sport_id;
                                }
                        
                            }

                        }
                    }
                }
                    
            }      

        }
           
        if(empty($sport_name_list))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

        $player_event_str = implode('|', $sport_name_list);
     
        $player_event_str = trim($player_event_str,'|');
        
        $qualifyStatus='draft';
        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournament Categories';
            return $json;
        }
       if(isset($qualify_event_of_player)){
        sort($qualify_event_of_player);       
        
        }
        if(isset($player_event_str)){
            $selected_event = explode('|', $player_event_str);
            sort($selected_event);
        }
        if(isset($qualify_event_of_player) && isset($player_event_str)){
        if($qualify_event_of_player==$selected_event){
            $qualifyStatus='qualify';
        }else{
           $qualifyStatus='draft'; 
        }
    }

        if ($qualify || $participated)
        {
            $this->db_Act_MIS_Profile->update_player_details_after_qualify_for_shooting_aipdm_event($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
            $this->db_Act_MIS_Profile->update_player_details_for_shooting_aipdm_event($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
            
        }

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    // Golf Event edit details
    function _ajax_updt_slctd_ctgr_get__golf_event($event_id)
    {
        $json = outp_json('frame');

        $form_data = array();

        $player_aid = (int) $this->input->post('param1',true);
        $user_id = (int) $this->input->post('param2',true);

        $scpo_reg_data = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

        if (is_null($scpo_reg_data))
        {
            $json['msg'] = 'Organization must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $scpo_name_data = $this->db_aipscb19->get_scpo_dtl($user_id,'state_cpo_name');

        $scpo_name = is_null($scpo_name_data) ? 'Organization' : $scpo_name_data->state_cpo_name;

        if ($scpo_reg_data->status != 'final_submit')
        {
            $json['msg'] = $scpo_name . ' must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,player_gender,player_event,player_event_qualify,status');

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ($player_data->status == 'qualify')
        {
            $json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;
        }

        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);

        if (strlen($q) > 0)
        {
            $json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;
        }

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        
        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('v2/admin_activities/mis_section/ajax/updt_slctd_ctgr_get_for_golf_event',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set__golf_event()
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_event[]','Tournament','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run())
        {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $event_id = $this->form_validation->set_value('param1');
        $user_id = $this->form_validation->set_value('param2');
        $player_aid = $this->form_validation->set_value('param3');

        $player_name = $this->form_validation->set_value('player_name');
        $player_gender = $this->form_validation->set_value('player_gender');
        $player_event = $this->input->post('player_event',true);

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_event_qualify,status,player_user_id');

        if (is_null($player_data))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ( ! ($player_data->player_user_id > 0))
        {
            $json['msg'] = 'Details of Players not available';
            return $json;
        }

        if ($player_data->status == 'qualify')
        {
            $json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;
        }

        $q = (string) $player_data->player_event_qualify;
        $q = trim($q);

        if (strlen($q) > 0)
        {
            $json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;
        }

        $e = array(
            'team_a',
            'team_b',
            'individual'
        );

        $player_event_ary = array();

        foreach ($player_event as $event_slctd)
        {
            if (in_array($event_slctd,$e))
            {
                $player_event_ary[] = $event_slctd;
            }
        }

        if (count($player_event_ary) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournaments';
            return $json;
        }

        $player_event_str = implode('|', $player_event_ary);

        $player_event_str = trim($player_event_str,'|');

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournaments';
            return $json;
        }

        $this->db_Act_MIS_Profile->update_player_details_after_qualify_for_golf_event($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    /*** Update profile for Duty Meet Generic Event ***/

    function _ajax_updt_slctd_ctgr_get__duty_meet_event($event_id)
    {
        $json = outp_json('frame');
        $section = $this->input->get('section',true);
        $form_data = array();

        $prtcp_id = (int) $this->input->post('param1',true);
        $user_id = (int) $this->input->post('param2',true);

        $scpo_reg_data = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

        if (is_null($scpo_reg_data))
        {
            $json['msg'] = 'Organization must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $scpo_name_data = $this->db_aipscb19->get_scpo_dtl($user_id,'state_cpo_name');

        $scpo_name = is_null($scpo_name_data) ? 'Organization' : $scpo_name_data->state_cpo_name;

        if ($scpo_reg_data->status != 'final_submit')
        {
            $json['msg'] = $scpo_name . ' must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        if ($section==='dog-squad')
        {
            $dog_squad = $this->db_aipscb19->get_dog_squad_data($prtcp_id,$event_id,$user_id,'dog_name,dog_gender,dog_dob,dog_breed,dog_color,dog_mark,dog_rc_no,dog_dt_kennel,dog_pageno_kennel,dog_import_country,dob_pedgr_posn,dog_hndlr_rank,dog_hndlr_name,dog_hndlr_rank2,dog_hndlr_name2,dog_events,dog_events_qualify,status');

            if (is_null($dog_squad))
            {
                $json['msg'] = 'Details not available';
                return $json;
            }

            $qualify = ($dog_squad->status == 'qualify') ? true : false;

            $q = (string) $dog_squad->dog_events_qualify;
            $q = trim($q);

            $participated = (strlen($q) > 0) ? true : false;

            $this->load->helper('cluster_sports');

            $form_data['event_id'] = $event_id;
            $form_data['user_id'] = $user_id;
            $form_data['p_id'] = $prtcp_id;
            $form_data['dog_squad'] = $dog_squad;
            $form_data['p_evnt_slctd'] = explode('|',$dog_squad->dog_events);
            $form_data['p_evnt_qlfd'] = explode('|',$q);
            $sports_list = duty_meet_event_categories_list('type_0');
            $form_data['sports_list'] = $sports_list['dog_compt']['data']['normal'];
            $form_data['qualify_or_participated'] = ($qualify || $participated);
            //$filename = 'admin_activities/ajax/updt_slctd_ctgr_get_19_dog_squad';
            $filename = 'v2/admin_activities/mis_section/ajax/updt_slctd_ctgr_get_for_dog_squad_duty_meet';
        }
        else
        {
            $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$prtcp_id,'player_name,player_gender,player_event,player_event_qualify,status,extra');

            if (is_null($player_data))
            {
                $json['msg'] = 'Details of Players not available';
                return $json;
            }

            $qualify = ($player_data->status == 'qualify') ? true : false;

            $q = (string) $player_data->player_event_qualify;
            $q = trim($q);

            $participated = (strlen($q) > 0) ? true : false;

            $this->load->helper('cluster_sports');

            $form_data['p_id'] = $prtcp_id;
            $form_data['p_name'] = $player_data->player_name;
            $form_data['p_gender'] = $player_data->player_gender;
            $form_data['p_extra'] = is_null($player_data->extra) ? array() : json_decode($player_data->extra, true);
            $form_data['p_evnt_slctd'] = $player_data->player_event;
            $form_data['p_evnt_qlfd'] = $q;
            $form_data['event_id'] = $event_id;
            $form_data['user_id'] = $user_id;
            $form_data['sports_list'] = duty_meet_event_categories_list('type_0');
            $form_data['qualify_or_participated'] = ($qualify || $participated);
            //$filename = 'admin_activities/ajax/updt_slctd_ctgr_get_19';
            $filename = 'v2/admin_activities/mis_section/ajax/updt_slctd_ctgr_get_for_duty_meet';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view($filename,$form_data,true);
        return $json;
    }
    function _ajax_updt_slctd_ctgr_set__duty_meet_event($event_id)
    {
        $json = outp_json('frame');
        $section = $this->input->get('section',true);

        if ($section==='dog-squad')
        {
            $this->form_validation->set_rules('param1','Squad Data','strip_tags|trim|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('param2','Squad Data','strip_tags|trim|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('param3','Squad Data','strip_tags|trim|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('dog_name','Name','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_sex','Sex','strip_tags|trim|_is_in_array[1|2]|xss_clean');
            $this->form_validation->set_rules('dog_dob','Date of Birth','strip_tags|trim|_greater_than_months[Y-m-d:gt:true:18]|xss_clean');
            $this->form_validation->set_rules('dog_breed','Breed','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_color','Color','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_mark','Mark','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_cert_reg_no','Registration Certificate No.','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_knl_clb_date','Date of the Kennel Clubs','strip_tags|trim|valid_dob[Y-m-d]|xss_clean');
            $this->form_validation->set_rules('dog_knl_clb_pageno','Page No.','strip_tags|trim|is_natural|xss_clean');
            $this->form_validation->set_rules('dog_import_country','Country Name','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_pedgr_posesn','Whether in Possession of pedigree papers','strip_tags|trim|_is_in_array[Yes|No]|xss_clean');
            $this->form_validation->set_rules('dog_hndlr_rank','Dog Handler Rank','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_hndlr_name','Dog Handler Name','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_hndlr_rank2','Dog Handler Rank','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_hndlr_name2','Dog Handler Name','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('dog_c_evnts[]','Dog Competition Events','strip_tags|trim|xss_clean');

            if ( ! $this->form_validation->run())
            {
                $json['msg'] = validation_errors(' ',' ');
                return $json;
            }

            $json = outp_json('frame');

            $event_id = $this->form_validation->set_value('param1');
            $user_id = $this->form_validation->set_value('param2');
            $squad_id = $this->form_validation->set_value('param3');

            $this->load->helper('cluster_sports');

            $dog_compt_evnts = array();

            $ref1 = duty_meet_event_categories_list('type_0');

            $dog_compt = $ref1['dog_compt']['data']['normal'];

            foreach ($this->input->post('dog_c_evnts') as $event)
            {
                if (array_key_exists($event, $dog_compt))
                {
                    $dog_compt_evnts[] = $event;
                }
            }

            if (count($dog_compt_evnts) == 0)
            {
                return $json;
            }

            $dog_compt_evnts_str = implode('|', $dog_compt_evnts);

            $dog_squad = $this->db_aipscb19->get_dog_squad_data($squad_id,$event_id,$user_id,'dog_name,dog_gender,dog_dob,dog_breed,dog_color,dog_mark,dog_rc_no,dog_dt_kennel,dog_pageno_kennel,dog_import_country,dob_pedgr_posn,dog_hndlr_rank,dog_hndlr_name,dog_events,dog_events_qualify,status');

            if (is_null($dog_squad))
            {
                $json['msg'] = 'Details not available';
                return $json;
            }

            $dog_name           = $this->form_validation->set_value('dog_name');
            $dog_sex            = $this->form_validation->set_value('dog_sex');
            $dog_dob            = $this->form_validation->set_value('dog_dob');
            $dog_breed          = $this->form_validation->set_value('dog_breed');
            $dog_color          = $this->form_validation->set_value('dog_color');
            $dog_mark           = $this->form_validation->set_value('dog_mark');
            $dog_cert_reg_no    = $this->form_validation->set_value('dog_cert_reg_no');
            $dog_knl_clb_date   = $this->form_validation->set_value('dog_knl_clb_date');
            $dog_knl_clb_pageno = $this->form_validation->set_value('dog_knl_clb_pageno');
            $dog_import_country = $this->form_validation->set_value('dog_import_country');
            $dog_pedgr_posesn   = $this->form_validation->set_value('dog_pedgr_posesn');
            $dog_hndlr_rank     = $this->form_validation->set_value('dog_hndlr_rank');
            $dog_hndlr_name     = $this->form_validation->set_value('dog_hndlr_name');
            $dog_hndlr_rank2    = $this->form_validation->set_value('dog_hndlr_rank2');
            $dog_hndlr_name2    = $this->form_validation->set_value('dog_hndlr_name2');

            if ($dog_squad->status == 'qualify')
            {
                $qualify = true;
            }
            else
            {
                $qualify = false;
            }

            $dog_events_qualify = (string) $dog_squad->dog_events_qualify;
            $dog_events_qualify = trim($dog_events_qualify);

            if (strlen($dog_events_qualify) > 0)
            {
                $participated = true;
                $qualify_event_of_dog = explode('|', $dog_events_qualify);
            }
            else
            {
                $participated = false;
            }

            if ( ! ($qualify || $participated))
            {
                $err_msg = '';

                if ( ! $this->form_validation->required($dog_name))
                {
                    $err_msg .= "\n Please enter Name of Dog \n";
                }
                if ( ! $this->form_validation->required($dog_sex))
                {
                    $err_msg .= "\n Dog Sex field is required \n";
                }
                if ( ! $this->form_validation->required($dog_dob))
                {
                    $err_msg .= "\n Please enter Date of Birth \n";
                }
                if ( ! $this->form_validation->required($dog_cert_reg_no))
                {
                    $err_msg .= "\n Please enter Registration Certificate No.\n";
                }
                if ( ! $this->form_validation->required($dog_hndlr_rank))
                {
                    $err_msg .= "\n Please enter Dog Handler Rank\n";
                }
                if ( ! $this->form_validation->required($dog_hndlr_name))
                {
                    $err_msg .= "\n Please enter Dog Handler Name\n";
                }
                if ($err_msg != '')
                {
                    $json['msg'] = $err_msg;
                    return $json;
                }
            }

            if ($qualify || $participated)
            {
                $this->load->library('qualify_generic_lib');

                $_filter_categories_from = duty_meet_event_categories_list('type_3');

                $_data = $this->qualify_generic_lib->after_qualify_update_player_event($dog_compt_evnts,$qualify_event_of_dog,$_filter_categories_from);

                $this->db_aipscb19->update_dog_squad_details_after_qualify($squad_id,$event_id,$user_id,$_data['player_event'],$_data['player_event_qualify'],$_data['qualify']);
            }
            else
            {
                $this->db_aipscb19->update_dog_squad_details($squad_id,$event_id,$user_id,$dog_name,$dog_sex,$dog_dob,$dog_breed,$dog_color,$dog_mark,$dog_cert_reg_no,$dog_knl_clb_date,$dog_knl_clb_pageno,$dog_import_country,$dog_pedgr_posesn,$dog_hndlr_rank,$dog_hndlr_name,$dog_hndlr_rank2,$dog_hndlr_name2,$dog_compt_evnts_str);
            }
        }
        else
        {
            $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|xss_clean');

            if ( ! $this->form_validation->run())
            {
                $json['msg'] = validation_errors(' ',' ');
                return $json;
            }

            $json = outp_json('frame');

            $event_id = $this->form_validation->set_value('param1');
            $user_id = $this->form_validation->set_value('param2');
            $player_aid = $this->form_validation->set_value('param3');

            $player_name = $this->form_validation->set_value('player_name');
            $player_gender = $this->form_validation->set_value('player_gender');
            $player_event = $this->input->post('player_event',true);

            $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_event_qualify,status,player_user_id,player_gender');

            if (is_null($player_data))
            {
                $json['msg'] = 'Details of Players not available';
                return $json;
            }

            if ( ! ($player_data->player_user_id > 0))
            {
                $json['msg'] = 'Details of Players not available';
                return $json;
            }

            if ($player_data->status == 'qualify')
            {
                $qualify = true;
            }
            else
            {
                $qualify = false;
            }

            $player_event_qualify = (string) $player_data->player_event_qualify;
            $player_event_qualify = trim($player_event_qualify);

            if (strlen($player_event_qualify) > 0)
            {
                $participated = true;
                $qualify_event_of_player = explode('|', $player_event_qualify);
            }
            else
            {
                $participated = false;
            }

            if ( ! ($qualify || $participated))
            {
                $err_msg = '';

                if ( ! $this->form_validation->required($player_name))
                {
                    $err_msg .= "\n Please enter Player Name \n";
                }

                if ($err_msg != '')
                {
                    $json['msg'] = $err_msg;
                    return $json;
                }
            }

            $this->load->helper('cluster_sports');

            $player_event_ary = array();

            /* SHAME ON ME, 351 LINE OF VALIDATION */

            if (array_key_exists('player_event',$_POST))
            {
                $_events = $_POST['player_event'];

                $filters = duty_meet_event_categories_list('type_0');

                /* Scientific Aids to Investigation Competition */
                if (array_key_exists('sai_compt', $_events) && array_key_exists('status', $_events['sai_compt']))
                {
                    $reserve_saic  = $filters['sai_compt']['data']['reserve'];
                    $normal_saic_a = $filters['sai_compt']['data']['normal'][0]['data'];
                    $normal_saic_b = $filters['sai_compt']['data']['normal'][1]['data'];
                    $normal_saic_c = $filters['sai_compt']['data']['normal'][2]['data'];

                    if ($participated)
                    {
                        if (in_array($reserve_saic, $qualify_event_of_player))
                        {
                            if ($_events['sai_compt']['status'] != 'reserve')
                            {
                                $json['msg'] = "Already qualified (Reserve) in \n".$filters['sai_compt']['display_as'];
                                return $json;
                            }
                            $_events['sai_compt']['status'] = 'reserve';
                        }
                        else
                        {
                            if (array_key_exists('data', $_events['sai_compt']))
                            {
                                $found_in_a = false;
                                $found_in_b = false;
                                $found_in_c = false;

                                foreach ($normal_saic_a as $kteam_a => $vteam_a)
                                {
                                    if (in_array($kteam_a, $_events['sai_compt']['data']))
                                    {
                                        $found_in_a = true;
                                        break;
                                    }
                                }
                                foreach ($normal_saic_b as $kteam_b => $vteam_b)
                                {
                                    if (in_array($kteam_b, $_events['sai_compt']['data']))
                                    {
                                        $found_in_b = true;
                                        break;
                                    }
                                }
                                foreach ($normal_saic_c as $kteam_c => $vteam_c)
                                {
                                    if (in_array($kteam_c, $_events['sai_compt']['data']))
                                    {
                                        $found_in_c = true;
                                        break;
                                    }
                                }

                                if ($found_in_a || $found_in_b || $found_in_c)
                                {
                                    if ($_events['sai_compt']['status'] == 'reserve')
                                    {
                                        $json['msg'] = "Already qualified (Participating) in \n".$filters['sai_compt']['display_as'];
                                        return $json;
                                    }

                                    $_events['sai_compt']['status'] = 'particp';
                                }
                            }
                        }
                    }

                    if ($_events['sai_compt']['status'] == 'reserve')
                    {
                        $player_event_ary[] = $reserve_saic;
                    }
                    else
                    {
                        if (array_key_exists('data', $_events['sai_compt']))
                        {
                            $found_in_a = false;
                            $found_in_b = false;
                            $found_in_c = false;

                            foreach ($normal_saic_a as $kteam_a => $vteam_a)
                            {
                                if (in_array($kteam_a, $_events['sai_compt']['data']))
                                {
                                    $player_event_ary[] = $kteam_a;
                                    $found_in_a = true;
                                }
                            }
                            foreach ($normal_saic_b as $kteam_b => $vteam_b)
                            {
                                if (in_array($kteam_b, $_events['sai_compt']['data']))
                                {
                                    $player_event_ary[] = $kteam_b;
                                    $found_in_b = true;
                                }
                            }
                            foreach ($normal_saic_c as $kteam_c => $vteam_c)
                            {
                                if (in_array($kteam_c, $_events['sai_compt']['data']))
                                {
                                    $player_event_ary[] = $kteam_c;
                                    $found_in_c = true;
                                }
                            }

                            if (($found_in_a && $found_in_b) || ($found_in_a && $found_in_c) || ($found_in_b && $found_in_c))
                            {
                                $json['msg'] = "Select option either from Team A or Team B or Team C \nfor ".$filters['sai_compt']['display_as'];
                                return $json;
                            }
                            else if (!$found_in_a && !$found_in_b && !$found_in_c)
                            {
                                $json['msg'] = $filters['sai_compt']['display_as']."\n participating categories are required.";
                                return $json;
                            }
                        }
                        else
                        {
                            $json['msg'] = $filters['sai_compt']['display_as']."\n participating categories are required.";
                            return $json;
                        }
                    }
                }

                /* Anti Sabotage Check */
                if (array_key_exists('anti_sabotage_check', $_events) && array_key_exists('status', $_events['anti_sabotage_check']))
                {
                    $reserve_asc = $filters['anti_sabotage_check']['data']['reserve'];
                    $normal_asc = $filters['anti_sabotage_check']['data']['normal'];

                    if ($participated)
                    {
                        if ($participated)
                        {
                            if (in_array($reserve_asc, $qualify_event_of_player))
                            {
                                if ($_events['anti_sabotage_check']['status'] != 'reserve')
                                {
                                    $json['msg'] = "Already qualified (Reserve) in \n".$filters['anti_sabotage_check']['display_as'];
                                    return $json;
                                }

                                $_events['anti_sabotage_check']['status'] = 'reserve';
                            }
                            else
                            {
                                if (array_key_exists('data', $_events['anti_sabotage_check']))
                                {
                                    $found_in = false;

                                    foreach ($normal_asc as $kasc => $vasc)
                                    {
                                        if (in_array($kasc, $_events['anti_sabotage_check']['data']))
                                        {
                                            $found_in = true;
                                            break;
                                        }
                                    }

                                    if ($found_in)
                                    {
                                        if ($_events['anti_sabotage_check']['status'] == 'reserve')
                                        {
                                            $json['msg'] = "Already qualified (Participating) in \n".$filters['anti_sabotage_check']['display_as'];
                                            return $json;
                                        }

                                        $_events['anti_sabotage_check']['status'] = 'particp';
                                    }
                                }
                            }
                        }
                    }

                    if ($_events['anti_sabotage_check']['status'] == 'reserve')
                    {
                        $player_event_ary[] = $reserve_asc;
                    }
                    else
                    {
                        if (array_key_exists('data', $_events['anti_sabotage_check']))
                        {
                            $found_in = false;

                            foreach ($normal_asc as $kasc => $vasc)
                            {
                                if (in_array($kasc, $_events['anti_sabotage_check']['data']))
                                {
                                    $player_event_ary[] = $kasc;
                                    $found_in = true;
                                }
                            }

                            if ( ! $found_in)
                            {
                                $json['msg'] = $filters['anti_sabotage_check']['display_as']."\n participating categories are required.";
                                return $json;
                            }
                        }
                        else
                        {
                            $json['msg'] = $filters['anti_sabotage_check']['display_as']."\n participating categories are required.";
                            return $json;
                        }
                    }
                }

                /* Computer Awareness Competition */
                if (array_key_exists('computer_awareness_compt', $_events) && array_key_exists('status', $_events['computer_awareness_compt']))
                {
                    $reserve_cac = $filters['computer_awareness_compt']['data']['reserve'];
                    $normal_cac = $filters['computer_awareness_compt']['data']['normal'];

                    if ($participated)
                    {
                        if (in_array($reserve_cac, $qualify_event_of_player))
                        {
                            if ($_events['computer_awareness_compt']['status'] != 'reserve')
                            {
                                $json['msg'] = "Already qualified (Reserve) in \n".$filters['computer_awareness_compt']['display_as'];
                                return $json;
                            }

                            $_events['computer_awareness_compt']['status'] = 'reserve';
                        }
                        else
                        {
                            if (array_key_exists('data', $_events['computer_awareness_compt']))
                            {
                                $found_in = false;

                                foreach ($normal_cac as $kasc => $vasc)
                                {
                                    if (in_array($kasc, $_events['computer_awareness_compt']['data']))
                                    {
                                        $found_in = true;
                                        break;
                                    }
                                }

                                if ($found_in)
                                {
                                    if ($_events['computer_awareness_compt']['status'] == 'reserve')
                                    {
                                        $json['msg'] = "Already qualified (Participating) in \n".$filters['computer_awareness_compt']['display_as'];
                                        return $json;
                                    }

                                    $_events['computer_awareness_compt']['status'] = 'particp';
                                }
                            }
                        }
                    }

                    if ($_events['computer_awareness_compt']['status'] == 'reserve')
                    {
                        $player_event_ary[] = $reserve_cac;
                    }
                    else
                    {
                        if (array_key_exists('data', $_events['computer_awareness_compt']))
                        {
                            $found_in = false;

                            foreach ($normal_cac as $kasc => $vasc)
                            {
                                if (in_array($kasc, $_events['computer_awareness_compt']['data']))
                                {
                                    $player_event_ary[] = $kasc;
                                    $found_in = true;
                                }
                            }

                            if ( ! $found_in)
                            {
                                $json['msg'] = $filters['computer_awareness_compt']['display_as']."\n participating categories are required.";
                                return $json;
                            }
                        }
                        else
                        {
                            $json['msg'] = $filters['computer_awareness_compt']['display_as']."\n participating categories are required.";
                            return $json;
                        }
                    }
                }

                /* Photography */
                if (array_key_exists('photography', $_events))
                {
                    $reserve_photo = $filters['photography']['data']['reserve'];
                    $normal_photo = $filters['photography']['data']['normal'];

                    if ($participated)
                    {
                        if (in_array($reserve_photo, $qualify_event_of_player) && $_events['photography'] != 'reserve')
                        {
                            $json['msg'] = "Already qualified (Reserve) in \n".$filters['photography']['display_as'];
                            return $json;
                        }
                        if (in_array($normal_photo, $qualify_event_of_player) && $_events['photography'] == 'reserve')
                        {
                            $json['msg'] = "Already qualified (Participating) in \n".$filters['photography']['display_as'];
                            return $json;
                        }
                    }

                    if ($_events['photography'] == 'reserve')
                    {
                        $player_event_ary[] = $reserve_photo;
                    }
                    else
                    {
                        $player_event_ary[] = $normal_photo;
                    }
                }

                /* Videography */
                if (array_key_exists('videography', $_events))
                {
                    $reserve_video = $filters['videography']['data']['reserve'];
                    $normal_video = $filters['videography']['data']['normal'];

                    if ($participated)
                    {
                        if (in_array($reserve_video, $qualify_event_of_player) && $_events['videography'] != 'reserve')
                        {
                            $json['msg'] = "Already qualified (Reserve) in \n".$filters['videography']['display_as'];
                            return $json;
                        }
                        if (in_array($normal_video, $qualify_event_of_player) && $_events['videography'] == 'reserve')
                        {
                            $json['msg'] = "Already qualified (Participating) in \n".$filters['videography']['display_as'];
                            return $json;
                        }
                    }

                    if ($_events['videography'] == 'reserve')
                    {
                        $player_event_ary[] = $reserve_video;
                    }
                    else
                    {
                        $player_event_ary[] = $normal_video;
                    }
                }
            }

            if (count($player_event_ary)==0)
            {
                $json['msg'] = 'Please select at least One event!';
                return $json;
            }

            $player_event_str = trim(implode('|', $player_event_ary),'|');

            if (strlen($player_event_str) == 0)
            {
                $json['msg'] = 'Please select at least One event!';
                return $json;
            }

            $chest_no_events  = array('sai_compt'=>'Scientific Aids to Investigation Competition','asc'=>'Anti Sabotage Check','cac'=>'Computer Awareness Competition','photo'=>'Photography','video'=>'Videography');
            $player_chest_no  = $this->input->post('player_chest_no', true);
            $_player_chest_no = array();

            if ($player_chest_no && is_array($player_chest_no)) {
                foreach ($player_chest_no as $pc_sport => $pc_chest_no) {
                    if ( ! array_key_exists($pc_sport, $chest_no_events)) {
                        continue;
                    }
                    $_pc_chest_no = trim(strip_tags($pc_chest_no));
                    if ($this->form_validation->required($_pc_chest_no)/* && $this->form_validation->is_natural_no_zero($_pc_chest_no)*/) {
                        $_player_chest_no[$pc_sport] = $_pc_chest_no;
                    }
                }
            }

            $non_unique = $this->db_aipscb19->check_chest_no_unique_in_event($event_id,$player_aid,$_player_chest_no,$chest_no_events);

            if (count($non_unique) > 0) {
                $json['msg'] = "Enter Unique Chest No. for :- \n\n".implode("\n", $non_unique);
                return $json;
            }

            $extra_json = count($_player_chest_no) == 0 ? NULL : json_encode($_player_chest_no);

            if ($qualify || $participated)
            {
                $this->load->library('qualify_generic_lib');

                $_filter_categories_from = duty_meet_event_categories_list('type_3');

                $player_data = $this->qualify_generic_lib->after_qualify_update_player_event($player_event_ary,$player_event_qualify,$_filter_categories_from);

                $this->db_aipscb19->update_player_details_extra_after_qualify($event_id,$user_id,$player_aid,$player_data['player_event'],$player_data['player_event_qualify'],$player_data['qualify'],$extra_json);
            }
            else
            {    
                $this->db_Act_MIS_Profile->update_player_details_for_generic_duty_meet_event($event_id,$user_id,$player_aid,$player_name,false,$player_event_str,$player_data->player_user_id,$extra_json);
            }
        }

        ///////////////////////////////////////
        // CURL to regenerate entry form pdf //
        ///////////////////////////////////////

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, (base_url('final_submit/'.$event_id.'/'.$user_id.'?action=regenerate')));
        curl_setopt($ch, CURLOPT_HEADER, TRUE);
        curl_setopt($ch, CURLOPT_NOBODY, TRUE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        $head = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    /*** Update profile for Equestrian Event ***/

    function _ajax_updt_slctd_ctgr_get__equestrian_event($event_id)
    {
        $json = outp_json('frame');
        $section = $this->input->get('section',true);
        $form_data = array();

        $prtcp_id = (int) $this->input->post('param1',true);
        $user_id = (int) $this->input->post('param2',true);

        $scpo_reg_data = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

        if (is_null($scpo_reg_data))
        {
            $json['msg'] = 'Organization must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        $scpo_name_data = $this->db_aipscb19->get_scpo_dtl($user_id,'state_cpo_name');

        $scpo_name = is_null($scpo_name_data) ? 'Organization' : $scpo_name_data->state_cpo_name;

        if ($scpo_reg_data->status != 'final_submit')
        {
            $json['msg'] = $scpo_name . ' must do Final Submit to enlist players in Admin Panel Qualify process';
            return $json;
        }

        if ($section==='horses-list')
        {
            $horse_details = $this->db_aipscb19->get_horse_data($prtcp_id,$event_id,$user_id,'horse_name,horse_gender,horse_dob,horse_breed,horse_color,horse_mark,horse_rc_no,horse_import_country,horse_hndlr_rank,horse_hndlr_name,horse_hndlr_rank2,horse_hndlr_name2,status');

            if (is_null($horse_details))
            {
                $json['msg'] = 'Details not available';
                return $json;
            }

            $qualify = ($horse_details->status == 'qualify') ? true : false;

            /*$q = (string) $horse_details->horse_events_qualify;
            $q = trim($q);

            $participated = (strlen($q) > 0) ? true : false;

            $this->load->helper('cluster_sports');*/

            $form_data['event_id'] = $event_id;
            $form_data['user_id'] = $user_id;
            $form_data['p_id'] = $prtcp_id;
            $form_data['horse_details'] = $horse_details;
            /*$form_data['p_evnt_slctd'] = explode('|',$dog_squad->dog_events);
            $form_data['p_evnt_qlfd'] = explode('|',$q);
            $sports_list = duty_meet_event_categories_list('type_0');
            $form_data['sports_list'] = $sports_list['dog_compt']['data']['normal'];*/
            $form_data['qualify_or_participated'] = ($qualify); //|| $participated
            //$filename = 'admin_activities/ajax/updt_slctd_ctgr_get_19_dog_squad';
            $filename = 'admin_activities/mis_section/ajax/updt_slctd_ctgr_get_for_horse_equestrian_event';
        }
        else
        {
            $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$prtcp_id,'player_name,player_gender,player_event,player_event_qualify,status,extra');

            if (is_null($player_data))
            {
                $json['msg'] = 'Details of Players not available';
                return $json;
            }

            $qualify = ($player_data->status == 'qualify') ? true : false;

            $q = (string) $player_data->player_event_qualify;
            $q = trim($q);

            $participated = (strlen($q) > 0) ? true : false;

            $this->load->helper('cluster_sports');

            $form_data['p_id'] = $prtcp_id;
            $form_data['p_name'] = $player_data->player_name;
            $form_data['p_gender'] = $player_data->player_gender;
            $form_data['p_extra'] = is_null($player_data->extra) ? array() : json_decode($player_data->extra, true);
            $form_data['p_evnt_slctd'] = $player_data->player_event;
            $form_data['p_evnt_qlfd'] = $q;
            $form_data['event_id'] = $event_id;
            $form_data['user_id'] = $user_id;
            $form_data['categories_list'] = equestrian_event_categories_list('type_0');
            $form_data['qualify_or_participated'] = ($qualify || $participated);
            //$filename = 'admin_activities/ajax/updt_slctd_ctgr_get_19';
            $filename = 'v2/admin_activities/mis_section/ajax/updt_slctd_ctgr_get_for_equestrian_event';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view($filename,$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set__equestrian_event($event_id)
    {
        $json = outp_json('frame');
        $section = $this->input->get('section',true);

        if ($section==='horses-list')
        {
            $this->form_validation->set_rules('param1','Horse Data','strip_tags|trim|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('param2','Horse Data','strip_tags|trim|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('param3','Horse Data','strip_tags|trim|is_natural_no_zero|xss_clean');

            $this->form_validation->set_rules('horse_name','Name','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('horse_sex','Sex','strip_tags|trim|_is_in_array[1|2]|xss_clean');
            $this->form_validation->set_rules('horse_dob','Date of Birth','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('horse_breed','Breed','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('horse_color','Color','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('horse_mark','Mark','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('horse_cert_reg_no','Horse ID','strip_tags|trim|xss_clean');
            /*$this->form_validation->set_rules('horse_knl_clb_date','Date of the Kennel Clubs','strip_tags|trim|valid_dob[Y-m-d]|xss_clean');
            $this->form_validation->set_rules('horse_knl_clb_pageno','Page No.','strip_tags|trim|is_natural|xss_clean');*/
            $this->form_validation->set_rules('horse_import_country','Country Name','strip_tags|trim|xss_clean');
            /*$this->form_validation->set_rules('horse_pedgr_posesn','Whether in Possession of pedigree papers','strip_tags|trim|_is_in_array[Yes|No]|xss_clean');*/
            $this->form_validation->set_rules('horse_hndlr_rank','Horse Handler Rank','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('horse_hndlr_name','Horse Handler Name','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('horse_hndlr_rank2','Horse Handler Rank','strip_tags|trim|xss_clean');
            $this->form_validation->set_rules('horse_hndlr_name2','Horse Handler Name','strip_tags|trim|xss_clean');
            /*$this->form_validation->set_rules('horse_c_evnts[]','Dog Competition Events','strip_tags|trim|xss_clean');*/

            if ( ! $this->form_validation->run())
            {
                $json['msg'] = validation_errors(' ',' ');
                return $json;
            }

            $json = outp_json('frame');

            $event_id = $this->form_validation->set_value('param1');
            $user_id = $this->form_validation->set_value('param2');
            $squad_id = $this->form_validation->set_value('param3');

            $this->load->helper('cluster_sports');

            /*$dog_compt_evnts = array();

            $ref1 = duty_meet_event_categories_list('type_0');

            $dog_compt = $ref1['dog_compt']['data']['normal'];

            foreach ($this->input->post('dog_c_evnts') as $event)
            {
                if (array_key_exists($event, $dog_compt))
                {
                    $dog_compt_evnts[] = $event;
                }
            }

            if (count($dog_compt_evnts) == 0)
            {
                return $json;
            }

            $dog_compt_evnts_str = implode('|', $dog_compt_evnts);*/

            $horse_squad = $this->db_aipscb19->get_horse_data($squad_id,$event_id,$user_id,'horse_name,horse_gender,horse_dob,horse_breed,horse_color,horse_mark,horse_rc_no,horse_import_country,horse_hndlr_rank,horse_hndlr_name,horse_events,horse_events_qualify,status');



            if (is_null($horse_squad))
            {
                $json['msg'] = 'Details not available';
                return $json;
            }

            $horse_name           = $this->form_validation->set_value('horse_name');
            $horse_sex            = $this->form_validation->set_value('horse_sex');
            $horse_dob            = $this->form_validation->set_value('horse_dob');
            $horse_breed          = $this->form_validation->set_value('horse_breed');
            $horse_color          = $this->form_validation->set_value('horse_color');
            $horse_mark           = $this->form_validation->set_value('horse_mark');
            $horse_cert_reg_no    = $this->form_validation->set_value('horse_cert_reg_no');
            /*$horse_knl_clb_date   = $this->form_validation->set_value('horse_knl_clb_date');
            $horse_knl_clb_pageno = $this->form_validation->set_value('horse_knl_clb_pageno');*/
            $horse_import_country = $this->form_validation->set_value('horse_import_country');
            /*$horse_pedgr_posesn   = $this->form_validation->set_value('horse_pedgr_posesn');*/
            $horse_hndlr_rank     = $this->form_validation->set_value('horse_hndlr_rank');
            $horse_hndlr_name     = $this->form_validation->set_value('horse_hndlr_name');
            $horse_hndlr_rank2    = $this->form_validation->set_value('horse_hndlr_rank2');
            $horse_hndlr_name2    = $this->form_validation->set_value('horse_hndlr_name2');

            if ($horse_squad->status == 'qualify')
            {
                $qualify = true;
            }
            else
            {
                $qualify = false;
            }

            /*$horse_events_qualify = (string) $horse_squad->horse_events_qualify;
            $horse_events_qualify = trim($horse_events_qualify);

            if (strlen($horse_events_qualify) > 0)
            {
                $participated = true;
                $qualify_event_of_horse = explode('|', $dog_events_qualify);
            }
            else
            {
                $participated = false;
            }*/
            //|| $participated

            if (!($qualify))
            {
                $err_msg = '';

                if ( ! $this->form_validation->required($horse_name))
                {
                    $err_msg .= "\n Please enter Name of Horse \n";
                }
                if ( ! $this->form_validation->required($horse_sex))
                {
                    $err_msg .= "\n Horse Sex field is required \n";
                }
                /*if ( ! $this->form_validation->required($horse_dob))
                {
                    $err_msg .= "\n Please enter Date of Birth \n";
                }*/
                if ( ! $this->form_validation->required($horse_cert_reg_no))
                {
                    $err_msg .= "\n Please enter Horse ID\n";
                } else {

                    $horse_number = strtolower(trim($horse_cert_reg_no));
                    if (strlen($horse_number)==0)
                    {
                        $err_msg .= $err_msg .= "\n Please enter Horse ID\n";
                    }   

                    $obj = $this->db->select('horse_rc_no')->limit(1)->get_where('aipscb_19_horse_list', array('squad_id !=' => $squad_id, 'horse_rc_no' => $horse_number));

                    if ($obj->num_rows() == 1)
                    {
                        $err_msg .= "\n This Horse ID is already exists\n";
                    }

                }

                if ( ! $this->form_validation->required($horse_hndlr_rank))
                {
                    $err_msg .= "\n Please enter Horse Handler Rank\n";
                }
                if ( ! $this->form_validation->required($horse_hndlr_name))
                {
                    $err_msg .= "\n Please enter Horse Handler Name\n";
                }

                if ($err_msg != '')
                {
                    $json['msg'] = $err_msg;
                    return $json;
                }
            }

            //|| $participated
            if ($qualify)
            {
                /*$this->load->library('qualify_generic_lib');

                $_filter_categories_from = duty_meet_event_categories_list('type_3');

                $_data = $this->qualify_generic_lib->after_qualify_update_player_event($dog_compt_evnts,$qualify_event_of_dog,$_filter_categories_from);
                */
                /*$this->db_aipscb19->update_dog_squad_details_after_qualify($squad_id,$event_id,$user_id,$_data['player_event'],$_data['player_event_qualify'],$_data['qualify']);*/
                $this->db_aipscb19->update_horse_details_after_qualify($squad_id,$event_id,$user_id,$qualify);
            }
            else
            {
                $this->db_aipscb19->update_horse_details($squad_id,$event_id,$user_id,$horse_name,$horse_sex,$horse_dob,$horse_breed,$horse_color,$horse_mark,$horse_cert_reg_no,$horse_import_country,$horse_hndlr_rank,$horse_hndlr_name,$horse_hndlr_rank2,$horse_hndlr_name2);
            }
        }
        else
        {
            $this->form_validation->set_message('required'," %s is required. \n");

            $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
            $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|is_natural_no_zero|xss_clean');
            $this->form_validation->set_rules('player_gender_final','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');
         

            if ( ! $this->form_validation->run())
            {
                $json['msg'] = validation_errors(' ',' ');
                return $json;
            }

            $event_id = $this->form_validation->set_value('param1');
            $user_id = $this->form_validation->set_value('param2');
            $player_aid = $this->form_validation->set_value('param3');

            $player_name = $this->form_validation->set_value('player_name');
            //$player_gender = $this->form_validation->set_value('player_gender_final');
            $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_event_qualify,status,player_user_id');

           if ($player_data->status == 'qualify'){
            $player_gender = $this->form_validation->set_value('player_gender_final');
             }else{
            $player_gender = $this->form_validation->set_value('player_gender');
             }

            if (is_null($player_data))
            {
                $json['msg'] = 'Details of Players not available';
                return $json;
            }

            if ( ! ($player_data->player_user_id > 0))
            {
                $json['msg'] = 'Details of Players not available';
                return $json;
            }

            if ($player_data->status == 'qualify')
            {
                $qualify = true;
            }
            else
            {
                $qualify = false;
            }

            $q = (string) $player_data->player_event_qualify;
            $q = trim($q);
            if (strlen($q) > 0)
            {
                $participated = true;
                $qualify_event_of_player = explode('|', $q);
            }
            else
            {
                $participated = false;
            }

            if ( ! ($qualify || $participated))
            {
                $err_msg = '';

                if ( ! $this->form_validation->required($player_name))
                {
                    $err_msg .= "\n Please enter Player Name \n";
                }

                if ($err_msg != '')
                {
                    $json['msg'] = $err_msg;
                    return $json;
                }
            }

            $this->load->helper('cluster_sports');
            $event_categories_list = equestrian_event_categories_list('type_2');

            $players_cat_arr = array();

            $categories_arr = array();

            if (array_key_exists('player_event',$_POST)) {

                foreach($_POST['player_event'] as $cat_data){ 

                    if(!empty($cat_data)){

                        foreach($cat_data as $cat_key){ 

                            $players_cat_arr[] = $cat_key;

                        }
                    }

                }
            }
        
            if(!empty($event_categories_list)){

                foreach($event_categories_list as $cat_key){ 

                    if(in_array($cat_key, $players_cat_arr)){

                        $categories_arr[] =  $cat_key;   
                    } 
                     
                }

            }

            $entry_form_template = get_entry_form_template_by_event_id($event_id);
               
            if(empty($categories_arr))
            {
                $json['msg'] = 'Please select at least One category!';
                return $json;
            }

            $player_event_str = implode('|', $categories_arr);
         
            $player_event_str = trim($player_event_str,'|');
 


            $qualifyStatus='draft';
            if (strlen($player_event_str) == 0)
            {
                $json['msg'] = 'Invalid selection of Tournament Categories';
                return $json;
            }
           if(isset($qualify_event_of_player)){
            sort($qualify_event_of_player);       
            
            }
            if(isset($player_event_str)){
                $selected_event = explode('|', $player_event_str);
                sort($selected_event);
            }
            if(isset($qualify_event_of_player) && isset($player_event_str)){

                if($qualify_event_of_player==$selected_event){
                    $qualifyStatus='qualify';
                }else{
                   $qualifyStatus='draft'; 
                }
            }

            if ($qualify || $participated)
            {
                
                $this->db_Act_MIS_Profile->update_player_details_after_qualify_for_generic_event($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
            }
            else
            {
                $this->db_Act_MIS_Profile->update_player_details_for_generic_event($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
                
            }

        }

        ///////////////////////////////////////
        // CURL to regenerate entry form pdf //
        ///////////////////////////////////////

        /*$ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, (base_url('final_submit/'.$event_id.'/'.$user_id.'?action=regenerate')));
        curl_setopt($ch, CURLOPT_HEADER, TRUE);
        curl_setopt($ch, CURLOPT_NOBODY, TRUE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        $head = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);*/

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    //////////////////////////////
    // update selected category //
    //////////////////////////////

    /**
     * Get HTML form
     */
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
   
}   
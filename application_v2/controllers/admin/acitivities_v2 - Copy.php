<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Acitivities_v2 extends CI_Controller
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

        $this->load->library(array('form_validation'));
        $this->load->helper('dynamic_sports');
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
    function updt_slctd_ctgr_get()
    {
        $event_id = ce_event_id();
        $entry_form_template = get_entry_form_template_by_event_id($event_id);

        if ($event_id)
        {
            if($entry_form_template=="generic") {

                    $method_name = '_ajax_updt_slctd_ctgr_get_generic_event';
            } else {    
                $method_name = '_ajax_updt_slctd_ctgr_get_'.$event_id;
            }

            if (method_exists($this, $method_name))
            {
                $outp_json = $this->$method_name($event_id);
                outp_json($outp_json);
            }
        }

        outp_json('error','Form will be available soon to update details');
    }

    function _ajax_updt_slctd_ctgr_get_2($event_id)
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
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_2',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_3($event_id)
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

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,status');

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

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_3',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_4($event_id)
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
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_4',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_5($event_id)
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

        $this->load->helper('cluster_sports');

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        $form_data['sports_list'] = csh_event_5('type_0');

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_5',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_6($event_id)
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

        $this->load->helper('cluster_sports');

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        $form_data['sports_list'] = csh_event_6('type_0');

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_6',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_7($event_id)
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
            /*$json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;*/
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
            /*$json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;*/
            $participated = true;
        }
        else
        {
            $participated = false;
        }

        $this->load->helper('cluster_sports');

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        $form_data['sports_list'] = csh_event_7('type_0');
        $form_data['qualify_or_participated'] = ($qualify || $participated);

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_7',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_8($event_id)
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
            /*$json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;*/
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
            /*$json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;*/
            $participated = true;
        }
        else
        {
            $participated = false;
        }

        $this->load->helper('cluster_sports');

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        $form_data['sports_list'] = csh_event_8('type_0');
        $form_data['qualify_or_participated'] = ($qualify || $participated);

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_8',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_19($event_id)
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
            $sports_list = csh_event_19('type_0');
            $form_data['sports_list'] = $sports_list['dog_compt']['data']['normal'];
            $form_data['qualify_or_participated'] = ($qualify || $participated);
            $filename = 'admin_activities/ajax/updt_slctd_ctgr_get_19_dog_squad';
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
            $form_data['sports_list'] = csh_event_19('type_0');
            $form_data['qualify_or_participated'] = ($qualify || $participated);
            $filename = 'admin_activities/ajax/updt_slctd_ctgr_get_19';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view($filename,$form_data,true);
        return $json;
    }

    /**
     * Save form details
     */

    function updt_slctd_ctgr_set()
    {
        $event_id = ce_event_id();

        if ($event_id)
        {
            $method_name = '_ajax_updt_slctd_ctgr_set_'.$event_id;

            if (method_exists($this, $method_name))
            {
                $outp_json = $this->$method_name($event_id);
                outp_json($outp_json);
            }
        }

        outp_json('error','Form details could not be updated');
    }

    function _ajax_updt_slctd_ctgr_set_2()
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
            'recurve_division',
            'compound_division',
            'indian_round'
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

        $this->db_aipscb19->update_player_details_for_event_2($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_3()
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run())
        {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $event_id = $this->form_validation->set_value('param1');
        $user_id = $this->form_validation->set_value('param2');
        $player_aid = $this->form_validation->set_value('param3');
        $player_name = $this->form_validation->set_value('player_name');
        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'status,player_user_id');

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

        $this->db_aipscb19->update_player_details_for_event_3($event_id,$user_id,$player_aid,$player_name,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_4($event_id)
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
            'brass_band',
            'pipe_band',
            'bugler'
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

        $this->db_aipscb19->update_player_details_for_event_4($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_5($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');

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

        $wrestling_free_style = $wrestling_greco_roman = $weight_lifting = $boxing = $kabaddi = $body_building = false;

        if (array_key_exists('player_event', $_POST))
        {
            $this->load->helper('cluster_sports');

            $index_ary = csh_event_5('type_2');

            if (array_key_exists('wrestling', $_POST['player_event']))
            {
                if (array_key_exists('free_style', $_POST['player_event']['wrestling']))
                {
                    if (in_array($_POST['player_event']['wrestling']['free_style'],$index_ary))
                    {
                        $wrestling_free_style = $_POST['player_event']['wrestling']['free_style'];
                    }
                }

                if (array_key_exists('greco_roman', $_POST['player_event']['wrestling']))
                {
                    if (in_array($_POST['player_event']['wrestling']['greco_roman'],$index_ary))
                    {
                        $wrestling_greco_roman = $_POST['player_event']['wrestling']['greco_roman'];
                    }
                }
            }

            if (array_key_exists('weight_lifting', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['weight_lifting'], $index_ary))
                {
                    $weight_lifting = $_POST['player_event']['weight_lifting'];
                }
            }

            if (array_key_exists('boxing', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['boxing'], $index_ary))
                {
                    $boxing = $_POST['player_event']['boxing'];
                }
            }

            if (array_key_exists('kabaddi', $_POST['player_event']))
            {
                if ($_POST['player_event']['kabaddi'] == 'yes')
                {
                    $kabaddi = true;
                }
            }

            if (array_key_exists('body_building', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['body_building'], $index_ary))
                {
                    $body_building = $_POST['player_event']['body_building'];
                }
            }
        }

        if (!($wrestling_free_style || $wrestling_greco_roman || $weight_lifting || $boxing || $kabaddi || $body_building))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

        $player_event_ary = array();

        if ($wrestling_free_style)
        {
            $player_event_ary[] = $wrestling_free_style;
        }
        if ($wrestling_greco_roman)
        {
            $player_event_ary[] = $wrestling_greco_roman;
        }
        if ($weight_lifting)
        {
            $player_event_ary[] = $weight_lifting;
        }
        if ($boxing)
        {
            $player_event_ary[] = $boxing;
        }
        if ($kabaddi)
        {
            $player_event_ary[] = 'kabaddi_cls_w18';
        }
        if ($body_building)
        {
            $player_event_ary[] = $body_building;
        }

        $player_event_str = implode('|', $player_event_ary);

        $player_event_str = trim($player_event_str,'|');

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournament Categories';
            return $json;
        }

        $this->db_aipscb19->update_player_details_for_event_5($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_6($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," Please enter %s. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
        $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_event[]','Event Matches','strip_tags|trim|required|xss_clean');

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

        $this->load->helper('cluster_sports');

        $e = csh_event_6('type_2');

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

        $this->db_aipscb19->update_player_details_for_event_6($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_7($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|xss_clean');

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
            /*$json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;*/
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
            /*$json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;*/
            $participated = true;
        }
        else
        {
            $participated = false;
        }

        if ( ! ($qualify || $participated))
        {
            if ( ! $this->form_validation->required($player_name))
            {
                $json['msg'] = "\n Please enter Player Name \n";
                return $json;
            }
        }

        $this->load->helper('cluster_sports');

        $swimming = $diving = $cross_country = $water_polo = false;
        $player_event_ary = array();

        if (array_key_exists('player_event',$_POST))
        {
            $index_ary = csh_event_7('type_0');

            if (array_key_exists('swimming',$_POST['player_event']))
            {
                foreach ($_POST['player_event']['swimming'] as $event_name)
                {
                    if (array_key_exists($event_name, $index_ary['swimming']['data']))
                    {
                        $player_event_ary[] = $event_name;
                        $swimming = true;
                    }
                }
            }

            if (array_key_exists('diving',$_POST['player_event']))
            {
                foreach ($_POST['player_event']['diving'] as $event_name)
                {
                    if (array_key_exists($event_name, $index_ary['diving']['data']))
                    {
                        $player_event_ary[] = $event_name;
                        $diving = true;
                    }
                }
            }

            if (array_key_exists('cross_country',$_POST['player_event']))
            {
                if ($_POST['player_event']['cross_country'] == 'yes')
                {
                    $cross_country = true;
                    $player_event_ary[] = 'cross_country_cls_aq18';
                }
            }

            if (array_key_exists('water_polo',$_POST['player_event']))
            {
                if ($_POST['player_event']['water_polo'] == 'yes')
                {
                    $water_polo = true;
                    $player_event_ary[] = 'water_polo_cls_aq18';
                }
            }
        }

        if (!($swimming || $diving || $cross_country || $water_polo))
        {
            $json['msg'] = 'Please select at least One event!';
            return $json;
        }

        $player_event_str = implode('|', $player_event_ary);
        $player_event_str = trim($player_event_str,'|');

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournament Categories';
            return $json;
        }

        if ($qualify || $participated)
        {
            $this->load->library('qualify_generic_lib');

            $_filter_categories_from = csh_event_7('type_2');

            $player_data = $this->qualify_generic_lib->after_qualify_update_player_event($player_event_ary,$player_event_qualify,$_filter_categories_from);

            $this->db_aipscb19->update_player_details_after_qualify($event_id,$user_id,$player_aid,$player_data['player_event'],$player_data['player_event_qualify'],$player_data['qualify']);
        }
        else
        {
            $player_gender = 1;
            $this->db_aipscb19->update_player_details_for_event_5($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
        }

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_8($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|xss_clean');
        $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|xss_clean');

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
            /*$json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;*/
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
            /*$json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;*/
            $participated = true;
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

            if ( ! $this->form_validation->required($player_gender))
            {
                $err_msg .= "\n Please select Gender \n";
            }
            else if ( ! $this->form_validation->is_natural_no_zero($player_gender))
            {
                $err_msg .= "\n Gender must be Male or Female \n";
            }
            else if (!($player_gender == 1 || $player_gender == 2))
            {
                $err_msg .= "\n Gender must be Male or Female \n";
            }

            if ($err_msg != '')
            {
                $json['msg'] = $err_msg;
                return $json;
            }
        }

        $this->load->helper('cluster_sports');

        $volleyball = $basketball = $handball = $yoga = false;
        $player_event_ary = array();

        if (array_key_exists('player_event',$_POST))
        {
            if (array_key_exists('volleyball',$_POST['player_event']))
            {
                if ($_POST['player_event']['volleyball'] == 'yes')
                {
                    $volleyball = true;
                    $player_event_ary[] = 'volleyball_cls_vb18';
                }
            }

            if (array_key_exists('basketball',$_POST['player_event']))
            {
                if ($_POST['player_event']['basketball'] == 'yes')
                {
                    $basketball = true;
                    $player_event_ary[] = 'basketball_cls_vb18';
                }
            }

            if (array_key_exists('handball',$_POST['player_event']))
            {
                if ($_POST['player_event']['handball'] == 'yes')
                {
                    $handball = true;
                    $player_event_ary[] = 'handball_cls_vb18';
                }
            }

            if (array_key_exists('yoga',$_POST['player_event']))
            {

                if ($player_gender == 1)
                {
                    $g = 'Men';
                }
                else if ($player_gender == 2)
                {
                    $g = 'Women';
                }
                else
                {
                    if ($player_data->player_gender == 1)
                    {
                        $g = 'Men';
                    }
                    else if ($player_data->player_gender == 2)
                    {
                        $g = 'Women';
                    }
                    else
                    {
                        $g = '';
                    }
                }

                $assoc_ary = csh_event_8('type_0');

                if (array_key_exists($g,$assoc_ary['yoga']['data']))
                {
                    foreach ($_POST['player_event']['yoga'] as $event_name)
                    {
                        if (array_key_exists($event_name, $assoc_ary['yoga']['data'][$g]))
                        {
                            $player_event_ary[] = $event_name;
                            $yoga = true;
                        }
                    }
                }
            }
        }

        if ( ! ($volleyball || $basketball || $handball || $yoga))
        {
            $json['msg'] = 'Please select at least One event!';
            return $json;
        }

        $player_event_str = implode('|', $player_event_ary);
        $player_event_str = trim($player_event_str,'|');

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Events';
            return $json;
        }

        if ($qualify || $participated)
        {
            $this->load->library('qualify_generic_lib');

            $_filter_categories_from = csh_event_8('type_2');

            $player_data = $this->qualify_generic_lib->after_qualify_update_player_event($player_event_ary,$player_event_qualify,$_filter_categories_from);

            $this->db_aipscb19->update_player_details_after_qualify($event_id,$user_id,$player_aid,$player_data['player_event'],$player_data['player_event_qualify'],$player_data['qualify']);
        }
        else
        {
            $this->db_aipscb19->update_player_details_for_event_6($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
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

    function _ajax_updt_slctd_ctgr_set_19($event_id)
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

            $ref1 = csh_event_19('type_0');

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

                $_filter_categories_from = csh_event_19('type_3');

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

                $filters = csh_event_19('type_0');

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

                $_filter_categories_from = csh_event_19('type_3');

                $player_data = $this->qualify_generic_lib->after_qualify_update_player_event($player_event_ary,$player_event_qualify,$_filter_categories_from);

                $this->db_aipscb19->update_player_details_extra_after_qualify($event_id,$user_id,$player_aid,$player_data['player_event'],$player_data['player_event_qualify'],$player_data['qualify'],$extra_json);
            }
            else
            {
                $this->db_aipscb19->update_player_details_for_event_19($event_id,$user_id,$player_aid,$player_name,false,$player_event_str,$player_data->player_user_id,$extra_json);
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

    /////////////
    // qualify //
    /////////////

    function qualify()
    {
        $event_id = ce_event_id();
        $entry_form_template = get_entry_form_template_by_event_id($event_id);

        if ($event_id)
        {   
            if($entry_form_template=="generic"){
                $method_name = '_ajax_qualify_generic_event';
            } else {
                $method_name = '_ajax_qualify_'.$event_id;
             }
            
            if (method_exists($this, $method_name))
            {
                $outp_json = $this->$method_name($event_id);
            }
        }

        isset($outp_json) ? outp_json($outp_json) : outp_json();
    }

    /**
     * 7th All India Police Archery Championship - 2018
     */

    function _ajax_qualify_2()
    {
        $json = outp_json('frame');

        $players = $this->input->post('param1',true);

        $tournmnt = $this->input->post('param2',true);

        $gender = $this->input->post('param3',true);

        if ( ! ($gender == 1 || $gender == 2))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        $tournaments = array('recurve_division','compound_division','indian_round');

        if ((!isset($tournmnt)) || (!is_string($tournmnt)) || (!in_array($tournmnt,$tournaments)))
        {
            $json['msg'] = 'Select Tournament type to qualify';
            return $json;
        }

        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (count($filtered_data) == 0)
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        $this->load->library('qualify_lib_event_2');

        $qualified = $this->qualify_lib_event_2->qualify($filtered_data,$tournmnt,$gender);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }

    /**
     * 67th B.N. Mullik Memorial All India Police Football Championship 2018
     */

    function _ajax_qualify_3($event_id)
    {
        $json = outp_json('frame');
        $user_id = $this->input->post('param1',true);

        if ( ! $this->form_validation->is_natural_no_zero($user_id))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

        if (is_null($scpo_dtl))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        if ($scpo_dtl->status != 'final_submit')
        {
            $json['msg'] = "Final Submit is pending";
            return $json;
        }

        $this->load->library('qualify_lib_event_3');

        $qualified = $this->qualify_lib_event_3->qualify($event_id,$user_id,$scpo_dtl->team_id);

        if ( ! $qualified)
        {
            $json['msg'] = "Team was not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Team & Players qualified';
        return $json;
    }

    /**
     * 19th All India Police Band Competition 2018
     */

    function _ajax_qualify_4($event_id)
    {
        $json = outp_json('frame');
        $user_id = $this->input->post('param1',true);

        if ( ! $this->form_validation->is_natural_no_zero($user_id))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

        if (is_null($scpo_dtl))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        if ($scpo_dtl->status != 'final_submit')
        {
            $json['msg'] = "Final Submit is pending";
            return $json;
        }

        $this->load->library('qualify_lib_event_4');

        $qualified = $this->qualify_lib_event_4->qualify($event_id,$user_id);

        if ( ! $qualified)
        {
            $json['msg'] = "Team was not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Team & Players qualified';
        return $json;
    }

    /**
     * 67th All India Police Wrestling Cluster 2018
     */

    function _ajax_qualify_5($event_id)
    {
        $json = outp_json('frame');

        $_players = $this->input->post('param1',true);
        $players = is_array($_players) && count($_players) > 0 ? $_players : array();

        $gender = $this->input->post('param2',true);

        $sport = $this->input->post('param3',true);

        $category = $this->input->post('param4',true);

        $user_id = $this->input->post('param5',true);
        $user_id = $user_id > 0 ? $user_id : 0;

        if ( ! ($gender == 1 || $gender == 2))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        $sports = array('wrestling','weight_lifting','boxing','kabaddi','body_building');

        if ((!isset($sport)) || (!is_string($sport)) || (!in_array($sport,$sports)))
        {
            $json['msg'] = 'Select Sport to qualify';
            return $json;
        }

        $this->load->helper('cluster_sports');

        $tournaments = csh_event_5('type_2');

        if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
        {
            $json['msg'] = 'Select Tournament Category to qualify';
            return $json;
        }

        $sports_type_team = array('kabaddi');
        $sports_type_indv = array('wrestling','boxing');
        $sports_type_ldrb = array('weight_lifting','body_building');

        if (in_array($sport, $sports_type_team))
        {
            /**
             * Make Team
             * Add in Tournament
             */
            $game_type = 'tour_add_team';
        }
        else if (in_array($sport,$sports_type_indv))
        {
            /**
             * Add Players in Tournament
             */
            $game_type = 'tour_add_player';
        }
        else if (in_array($sport,$sports_type_ldrb))
        {
            /**
             * Add in Connection only
             */
            $game_type = 'tour_add_conn';
        }
        else
        {
            return $json;
        }

        if (($game_type == 'tour_add_team') && ($user_id == 0))
        {
            $json['msg'] = 'Select Team to qualify';
            return $json;
        }

        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (($game_type != 'tour_add_team') && (count($filtered_data) == 0))
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        if ($game_type == 'tour_add_team')
        {
            $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

            if (is_null($scpo_dtl))
            {
                $json['msg'] = "Team does not exists";
                return $json;
            }

            if ($scpo_dtl->status != 'final_submit')
            {
                $json['msg'] = "Final Submit is pending of Team";
                return $json;
            }

            $team_ids = (string) $scpo_dtl->team_id;
            $teams_ary = explode('|', $team_ids);
            $teams = array();

            foreach ($teams_ary as $team)
            {
                if ($team>0)
                {
                    $teams[] = $team;
                }
            }
        }
        else
        {
            $teams = array();
        }

        $this->load->library('qualify_lib_event_5');

        $qualified = $this->qualify_lib_event_5->qualify($game_type,$sport,$gender,$category,$filtered_data,$user_id,$teams);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }

    /**
     * 12th All India Police Shooting Sports Championship-2018
     */

    function _ajax_qualify_6($event_id)
    {
        $json = outp_json('frame');
        $user_id = $this->input->post('param1',true);

        if ( ! $this->form_validation->is_natural_no_zero($user_id))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

        if (is_null($scpo_dtl))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        if ($scpo_dtl->status != 'final_submit')
        {
            $json['msg'] = "Final Submit is pending";
            return $json;
        }

        $this->load->library('qualify_lib_event_6');

        $qualified = $this->qualify_lib_event_6->qualify($event_id,$user_id);

        if ( ! $qualified)
        {
            $json['msg'] = "Team was not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Team & Players qualified';
        return $json;
    }

    /**
     * 67th All India Police Aquatic & Cross Country Championship-2018
     */

    function _ajax_qualify_7($event_id)
    {
        $this->load->helper('cluster_sports');

        $json     = outp_json('frame');
        $_sport   = $this->input->post('param1',true);
        $_players = $this->input->post('param2',true);
        $_event   = $this->input->post('param3',true);
        $_user_id = $this->input->post('param4',true);

        if ($_sport=='swimming')
        {
            $sport   = 'swimming';
            $players = array();
            $user_id = 0;
            $event   = '';
            $teams   = array();
        }
        else if ($_sport=='water_polo')
        {
            $sport   = 'water_polo';
            $players = array();
            $user_id = 0;
            $event   = '';
            $teams   = array();
        }
        else if ($_sport=='cross_country')
        {
            $sport   = 'cross_country';
            $players = array();
            $user_id = 0;
            $event   = '';
            $teams   = array();
        }
        else if ($_sport=='diving')
        {
            $sport   = 'diving';
            $players = array();
            $user_id = 0;
            $event   = '';
            $teams   = array();
        }
        else
        {
            $json['msg'] = 'Select Sport to qualify';
            return $json;
        }

        if ($_sport=='swimming' || $_sport=='diving')
        {
            $tournaments = csh_event_7('type_2');

            if (is_string($_event) && in_array($_event, $tournaments))
            {
                $event = $_event;
            }
            else
            {
                $json['msg'] = 'Select Event Category to qualify';
                return $json;
            }
        }

        if ($_sport=='swimming' || $_sport=='cross_country' || $_sport=='diving')
        {
            if (is_array($_players))
            {
                foreach ($_players as $_player)
                {
                    if ($this->form_validation->is_natural_no_zero($_player))
                    {
                        $players[] = $_player;
                    }
                }
            }

            if (count($players) == 0)
            {
                $json['msg'] = 'Select Players to qualify';
                return $json;
            }
        }

        if ($_sport=='water_polo')
        {
            if ($this->form_validation->is_natural_no_zero($_user_id))
            {
                $user_id = $_user_id;
            }
            else
            {
                $json['msg'] = 'Select Team to qualify';
                return $json;
            }

            $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

            if (is_null($scpo_dtl))
            {
                $json['msg'] = "Team does not exists";
                return $json;
            }

            if ($scpo_dtl->status != 'final_submit')
            {
                $json['msg'] = "Final Submit is pending of Team";
                return $json;
            }

            $team_ids = (string) $scpo_dtl->team_id;
            $teams_ary = explode('|', $team_ids);
            $teams = array();

            foreach ($teams_ary as $team)
            {
                if ($team>0)
                {
                    $teams[] = $team;
                }
            }
        }

        $gender = 1;

        $this->load->library('qualify_lib_event_7');

        $qualified = $this->qualify_lib_event_7->qualify($event_id,$sport,$gender,$players,$user_id,$event,$teams);

        if ( ! $qualified)
        {
            $json['msg'] = "Some entries were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Successfully qualified';
        return $json;
    }

    /**
     * 67th All India Police Volleyball Cluster – 2018
     */

    function _ajax_qualify_8($event_id)
    {
        $this->load->helper('cluster_sports');

        $json     = outp_json('frame');
        $_sport   = $this->input->post('param1',true);
        $_players = $this->input->post('param2',true);
        $_event   = $this->input->post('param3',true);
        $_user_id = $this->input->post('param4',true);
        $_gender  = $this->input->post('param5',true);

        if ($_gender == 1 || $_gender == 2)
        {
            $gender = $_gender;
        }
        else
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        if ($_sport=='volleyball' || $_sport=='basketball' || $_sport=='handball' || $_sport=='yoga')
        {
            $sport = $_sport;
        }
        else
        {
            $json['msg'] = 'Select Sport to qualify';
            return $json;
        }

        $players = array();
        $user_id = 0;
        $event   = '';
        $teams   = array();

        $check_for_players = false;
        $check_for_team = false;

        if ($sport=='volleyball' || $sport=='basketball' || $sport=='handball')
        {
            $check_for_team = true;
        }

        if ($sport=='yoga')
        {
            $filters = csh_event_8('type_3');

            if (is_string($_event) && array_key_exists($_event, $filters))
            {
                if ($filters[$_event]['tgm'] === 'I') {
                    $check_for_players = true;
                } else if ($filters[$_event]['tgm'] === 'T') {
                    $check_for_team = true;
                } else {
                    return $json;
                }
            }
            else
            {
                $json['msg'] = 'Select Sport Category to qualify';
                return $json;
            }
        }

        if ($check_for_players)
        {
            if (is_array($_players))
            {
                foreach ($_players as $_player)
                {
                    if ($this->form_validation->is_natural_no_zero($_player))
                    {
                        $players[] = $_player;
                    }
                }
            }

            if (count($players) == 0)
            {
                $json['msg'] = 'Select Players to qualify';
                return $json;
            }
        }

        if ($check_for_team)
        {
            if ($this->form_validation->is_natural_no_zero($_user_id))
            {
                $user_id = $_user_id;
            }
            else
            {
                $json['msg'] = 'Select Team to qualify';
                return $json;
            }

            $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

            if (is_null($scpo_dtl))
            {
                $json['msg'] = "Team does not exists";
                return $json;
            }

            if ($scpo_dtl->status != 'final_submit')
            {
                $json['msg'] = "Final Submit is pending of Team";
                return $json;
            }

            $team_ids = (string) $scpo_dtl->team_id;
            $teams_ary = explode('|', $team_ids);
            $teams = array();

            foreach ($teams_ary as $team)
            {
                if ($team>0)
                {
                    $teams[] = $team;
                }
            }
        }

        $this->lang->load('qualifying');
        $this->load->library('qualify_lib_event_8');

        $this->qualify_lib_event_8->qualify($event_id,$sport,$gender,$players,$user_id,$event,$teams);

        if ($this->qualify_lib_event_8->qualified())
        {
            $json['status'] = 'success';
            $json['msg'] = $this->lang->line('3_QLF_DONE');
        }
        else
        {
            $json['msg'] = $this->lang->line('1_QLF_FAIL');
        }

        $json['data'] = $this->qualify_lib_event_8->get_report(true);

        if (count($json['data']) > 0)
        {
            $report = '';

            foreach ($json['data'] as $key)
            {
                $line = $this->lang->line($key);

                if ($line)
                {
                    $report .= $line;
                }
            }

            if ($report != '')
            {
                $json['msg'] = $report;
            }
        }

        return $json;
    }

    /**
     * 62nd All India Police Duty Meet - 2018
     */

    function _ajax_qualify_19($event_id)
    {
        $this->load->helper('cluster_sports');

        $json = outp_json('frame');
        $section = $this->input->get('section',true);

        if ($section == 'dog-squad')
        {
            $_dogs = $this->input->post('param1',true);
            $_events = $this->input->post('param2',true);

            $ref = csh_event_19('type_0');
            $dog_squad = $ref['dog_compt']['data']['normal'];

            $event = array();

            if (is_array($_events) && count($_events)>0)
            {
                foreach ($dog_squad as $dog_squadk => $dog_squadv)
                {
                    if (in_array($dog_squadk, $_events))
                    {
                        $event[] = $dog_squadk;
                    }
                }
            }

            $c_event = count($event);

            if ($c_event == 0)
            {
                $json['msg'] = 'Please select Event in Search Criteria';
                return $json;
            }
            else if ($c_event > 1)
            {
                $json['msg'] = 'Select only One Event at each time, in Search Criteria';
                return $json;
            }

            $event_regexp = implode('|', $event);

            $dogs = array();

            if (is_array($_dogs))
            {
                foreach ($_dogs as $_dog)
                {
                    if ($this->form_validation->is_natural_no_zero($_dog))
                    {
                        $dogs[] = $_dog;
                    }
                }
            }

            if (count($dogs) == 0)
            {
                $json['msg'] = 'Select Participants to qualify';
                return $json;
            }

            $lib = 'qualify_event_19_dog_squad_lib';

            $this->lang->load('qualifying');
            $this->load->library($lib);

            $this->$lib->qualify($event_id,$dogs,$event_regexp);
        }
        else
        {
            $_players = $this->input->post('param1',true);
            $_events1 = $this->input->post('param2',true);
            $_events2 = $this->input->post('param3',true);

            $ref_events = array();

            foreach (csh_event_19('type_1') as $ref_k => $ref_v)
            {
                $ref_data[$ref_v['db']][] = $ref_k;
            }

            if (array_key_exists($_events1, $ref_data))
            {
                $event = $_events1;

                $sub_event = array();

                if (is_array($_events2) && count($_events2)>0)
                {
                    foreach ($ref_data[$_events1] as $s_event)
                    {
                        if (in_array($s_event, $_events2))
                        {
                            $sub_event[] = $s_event;
                        }
                    }
                }

                $c_event = count($sub_event);

                if ($c_event == 0)
                {
                    $json['msg'] = 'Please select Sub Event in Search Criteria';
                    return $json;
                }
                else if ($c_event > 1)
                {
                    $json['msg'] = 'Select only One Sub Event at each time, in Search Criteria';
                    return $json;
                }
            }
            else
            {
                $json['msg'] = 'Please select Event in Search Criteria';
                return $json;
            }

            $players = array();

            if (is_array($_players))
            {
                foreach ($_players as $_player)
                {
                    if ($this->form_validation->is_natural_no_zero($_player))
                    {
                        $players[] = $_player;
                    }
                }
            }

            if (count($players) == 0)
            {
                $json['msg'] = 'Select Players to qualify';
                return $json;
            }

            $event_regexp = implode('|', $sub_event);

            $lib = 'qualify_event_19_lib';

            $this->lang->load('qualifying');
            $this->load->library($lib);

            $this->$lib->qualify($event_id,$players,$event_regexp);
        }

        if ($this->$lib->qualified())
        {
            $json['status'] = 'success';
            $json['msg'] = $this->lang->line('3_QLF_DONE');
        }
        else
        {
            $json['msg'] = $this->lang->line('1_QLF_FAIL');
        }

        $json['data'] = $this->$lib->get_report(true);

        if (count($json['data']) > 0)
        {
            $report = '';

            foreach ($json['data'] as $key)
            {
                $line = $this->lang->line($key);

                if ($line)
                {
                    $report .= $line;
                }
            }

            if ($report != '')
            {
                $json['msg'] = $report;
            }
        }

        return $json;
    }

    // Golf Tournament Qualify Process -2019 by ravi

    function _ajax_qualify_21($event_id)
    {   
        $json = outp_json('frame');
       
    
        $players = $this->input->post('param1',true);

 
        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (count($filtered_data) == 0)
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        $this->load->library('qualify_lib_event_21');

        $qualified = $this->qualify_lib_event_21->qualify($filtered_data,$event_id);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_21($event_id)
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
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_21',$form_data,true);
        return $json;
    }
    function _ajax_updt_slctd_ctgr_set_21()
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

        $this->db_aipscb19->update_player_details_for_event_2($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }


    function _ajax_updt_slctd_ctgr_get_24($event_id)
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

        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_24',$form_data,true);
        return $json;
    }


    function _ajax_updt_slctd_ctgr_set_24()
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
      //  print_r($player_data);die;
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
       // print_r($e);
       // echo"qualified::";
        //print_r($player_event_qlfd);
        $player_event_ary = array();
        //echo"<br> selected event";
       // print_r($player_event);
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

         

            $this->db_aipscb19->update_player_details_after_qualify_event_24($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
           // $this->db_aipscb19->update_player_details_for_event_19($event_id,$user_id,$player_aid,$player_name,false,$player_event_str,$player_data->player_user_id,$extra_json);
           
            $this->db_aipscb19->update_player_details_for_event_24($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
        }
        


        

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    // Qualify Process OF Archert-2019 by ravi for event id 24

    function _ajax_qualify_24()
    {
        $json = outp_json('frame');

        $players = $this->input->post('param1',true);

        $tournmnt = $this->input->post('param2',true);

        $gender = $this->input->post('param3',true);

        if ( ! ($gender == 1 || $gender == 2))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        $tournaments = array('recurve_division','compound_division','indian_round');

        if ((!isset($tournmnt)) || (!is_string($tournmnt)) || (!in_array($tournmnt,$tournaments)))
        {
            $json['msg'] = 'Select Tournament type to qualify';
            return $json;
        }

        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (count($filtered_data) == 0)
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        $this->load->library('qualify_lib_event_24');

        $qualified = $this->qualify_lib_event_24->qualify($filtered_data,$tournmnt,$gender);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }

    // Wrestling cluster 2019 edit details

    function _ajax_updt_slctd_ctgr_get_26($event_id)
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
      $form_data['sports_list'] = csh_event_5('type_0');
      $form_data['qualify_or_participated'] = ($qualify || $participated); 
      $form_data['p_evnt_qlfd'] = $q;
      $form_data['qualify_flag']=$qualify;

      $json['status'] = 'success';
      $json['msg'] = 'Form available';
      $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_26',$form_data,true);
      return $json;
    }

    function _ajax_updt_slctd_ctgr_set_26($event_id)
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
       // $player_gender = $this->form_validation->set_value('player_gender');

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

        $wrestling_free_style = $wrestling_greco_roman = $weight_lifting = $boxing = $kabaddi = $body_building = false;

        if (array_key_exists('player_event', $_POST))
        {
            $this->load->helper('cluster_sports');

            $index_ary = csh_event_5('type_2');

            if (array_key_exists('wrestling', $_POST['player_event']))
            {
                if (array_key_exists('free_style', $_POST['player_event']['wrestling']))
                {
                    if (in_array($_POST['player_event']['wrestling']['free_style'],$index_ary))
                    {
                        $wrestling_free_style = $_POST['player_event']['wrestling']['free_style'];
                    }
                }

                if (array_key_exists('greco_roman', $_POST['player_event']['wrestling']))
                {
                    if (in_array($_POST['player_event']['wrestling']['greco_roman'],$index_ary))
                    {
                        $wrestling_greco_roman = $_POST['player_event']['wrestling']['greco_roman'];
                    }
                }
            }

            if (array_key_exists('weight_lifting', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['weight_lifting'], $index_ary))
                {
                    $weight_lifting = $_POST['player_event']['weight_lifting'];
                }
            }

            if (array_key_exists('boxing', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['boxing'], $index_ary))
                {
                    $boxing = $_POST['player_event']['boxing'];
                }
            }

            if (array_key_exists('kabaddi', $_POST['player_event']))
            {
                if ($_POST['player_event']['kabaddi'] == 'yes')
                {
                    $kabaddi = true;
                }
            }

            if (array_key_exists('body_building', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['body_building'], $index_ary))
                {
                    $body_building = $_POST['player_event']['body_building'];
                }
            }
        }

        if (!($wrestling_free_style || $wrestling_greco_roman || $weight_lifting || $boxing || $kabaddi || $body_building))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

        $player_event_ary = array();

        if ($wrestling_free_style)
        {
            $player_event_ary[] = $wrestling_free_style;
        }
        if ($wrestling_greco_roman)
        {
            $player_event_ary[] = $wrestling_greco_roman;
        }
        if ($weight_lifting)
        {
            $player_event_ary[] = $weight_lifting;
        }
        if ($boxing)
        {
            $player_event_ary[] = $boxing;
        }
        if ($kabaddi)
        {
            $player_event_ary[] = 'kabaddi_cls_w18';
        }
        if ($body_building)
        {
            $player_event_ary[] = $body_building;
        }

        $player_event_str = implode('|', $player_event_ary);

        $player_event_str = trim($player_event_str,'|');
        if(isset($qualify_event_of_player)){
         $qualify_event_of_player = implode('|', $qualify_event_of_player);
         $qualify_event_of_player = trim($qualify_event_of_player,'|');        
        
          $player_event_str=$player_event_str.'|'.$qualify_event_of_player;
         }

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournament Categories';
            return $json;
        }

        if ($qualify || $participated)
        {
           
           $qualifyStatus='draft';

           $this->db_aipscb19->update_player_details_after_qualify_event_26($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
       }
        else
        {
            $this->db_aipscb19->update_player_details_for_event_26($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
        }

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    /**
     * 68th All India Police Wrestling Cluster 2019
     */

    function _ajax_qualify_26($event_id)
    {
        $json = outp_json('frame');

        $_players = $this->input->post('param1',true);
        $players = is_array($_players) && count($_players) > 0 ? $_players : array();

        $gender = $this->input->post('param2',true);

        $sport = $this->input->post('param3',true);

        $category = $this->input->post('param4',true);

        $user_id = $this->input->post('param5',true);
        $user_id = $user_id > 0 ? $user_id : 0;

        if ( ! ($gender == 1 || $gender == 2))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        $sports = array('wrestling','weight_lifting','boxing','kabaddi','body_building');

        if ((!isset($sport)) || (!is_string($sport)) || (!in_array($sport,$sports)))
        {
            $json['msg'] = 'Select Sport to qualify';
            return $json;
        }

        $this->load->helper('cluster_sports');

        $tournaments = csh_event_5('type_2');

        if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
        {
            $json['msg'] = 'Select Tournament Category to qualify';
            return $json;
        }

        $sports_type_team = array('kabaddi');
        $sports_type_indv = array('wrestling','boxing');
        $sports_type_ldrb = array('weight_lifting','body_building');

        if (in_array($sport, $sports_type_team))
        {
            /**
             * Make Team
             * Add in Tournament
             */
            $game_type = 'tour_add_team';
        }
        else if (in_array($sport,$sports_type_indv))
        {
            /**
             * Add Players in Tournament
             */
            $game_type = 'tour_add_player';
        }
        else if (in_array($sport,$sports_type_ldrb))
        {
            /**
             * Add in Connection only
             */
            $game_type = 'tour_add_conn';
        }
        else
        {
            return $json;
        }

        if (($game_type == 'tour_add_team') && ($user_id == 0))
        {
            $json['msg'] = 'Select Team to qualify';
            return $json;
        }

        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (($game_type != 'tour_add_team') && (count($filtered_data) == 0))
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        if ($game_type == 'tour_add_team')
        {
            $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

            if (is_null($scpo_dtl))
            {
                $json['msg'] = "Team does not exists";
                return $json;
            }

            if ($scpo_dtl->status != 'final_submit')
            {
                $json['msg'] = "Final Submit is pending of Team";
                return $json;
            }

            $team_ids = (string) $scpo_dtl->team_id;
            $teams_ary = explode('|', $team_ids);
            $teams = array();

            foreach ($teams_ary as $team)
            {
                if ($team>0)
                {
                    $teams[] = $team;
                }
            }
        }
        else
        {
            $teams = array();
        }

        $this->load->library('qualify_lib_event_26');

        $qualified = $this->qualify_lib_event_26->qualify($game_type,$sport,$gender,$category,$filtered_data,$user_id,$teams);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }


    // Judo cluster 2019 edit details

    function _ajax_updt_slctd_ctgr_get_25($event_id)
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
        $form_data['sports_list'] = csh_event_25('type_0');
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_25',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_25($event_id)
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

         $judo = $wushu = $taekwondo = $gymnastics = false;

        if (array_key_exists('player_event', $_POST))
        {
            $this->load->helper('cluster_sports');

            $index_ary = csh_event_25('type_2');

    

            if (array_key_exists('judo', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['judo'], $index_ary))
                {
                    $judo = $_POST['player_event']['judo'];
                }
            }

            if (array_key_exists('wushu', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['wushu'], $index_ary))
                {
                    $wushu = $_POST['player_event']['wushu'];
                }
            }
            if (array_key_exists('taekwondo', $_POST['player_event']))
            {
                if (in_array($_POST['player_event']['taekwondo'], $index_ary))
                {
                    $taekwondo = $_POST['player_event']['taekwondo'];
                }
            }

       

            if (array_key_exists('gymnastics', $_POST['player_event']))
            {
                if (isset($_POST['player_event']['gymnastics']))
                {
                    $gymnastics = $_POST['player_event']['gymnastics'];
                    $gymnastics=implode('|', $gymnastics); 
                }
            }
        }

        if (!($judo || $wushu || $taekwondo || $gymnastics))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

        $player_event_ary = array();


        if ($judo)
        {
            $player_event_ary[] = $judo;
        }
        if ($wushu)
        {
            $player_event_ary[] = $wushu;
        }
        if ($taekwondo)
        {
            $player_event_ary[] = $taekwondo;
        }
        
   
        if ($gymnastics)
        {
            $player_event_ary[] = $gymnastics;
        }

        $player_event_str = implode('|', $player_event_ary);

        $player_event_str = trim($player_event_str,'|');
        
      if(isset($qualify_event_of_player)){
       $qualify_event_of_player = implode('|', $qualify_event_of_player);
       $qualify_event_of_player = trim($qualify_event_of_player,'|');
      
      
        $player_event_str=$player_event_str.'|'.$qualify_event_of_player;
       }

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournament Categories';
            return $json;
        }
        // echo "<pre>";
        // print_r($player_event_str);
        // die;
        if ($qualify || $participated)
        {
            //$this->load->library('qualify_generic_lib');

         $qualifyStatus='draft';

            $this->db_aipscb19->update_player_details_after_qualify_event_25($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
            $this->db_aipscb19->update_player_details_for_event_25($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
        }

       

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }


    /**
     * 67th All India Police Wrestling Cluster 2018
     */

    function _ajax_qualify_25($event_id)
    {
        $json = outp_json('frame');

        $_players = $this->input->post('param1',true);
        $players = is_array($_players) && count($_players) > 0 ? $_players : array();

        $gender = $this->input->post('param2',true);

        $sport = $this->input->post('param3',true);

        $category = $this->input->post('param4',true);

        $user_id = $this->input->post('param5',true);
        $user_id = $user_id > 0 ? $user_id : 0;

        if ( ! ($gender == 1 || $gender == 2))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        $sports = array('judo','wushu','taekwondo','gymnastics');

        if ((!isset($sport)) || (!is_string($sport)) || (!in_array($sport,$sports)))
        {
            $json['msg'] = 'Select Sport to qualify';
            return $json;
        }

        $this->load->helper('cluster_sports');

        $tournaments = csh_event_25('type_2');

        if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
        {
            $json['msg'] = 'Select Tournament Category to qualify';
            return $json;
        }

        //$sports_type_team = array('kabaddi');
        $sports_type_indv = array('judo','wushu');
        $sports_type_ldrb = array('taekwondo','gymnastics');

       // if (in_array($sport, $sports_type_team))
        //{
            /**
             * Make Team
             * Add in Tournament
             */
           // $game_type = 'tour_add_team';
        //}
       if (in_array($sport,$sports_type_indv))
        {
            /**
             * Add Players in Tournament
             */
            $game_type = 'tour_add_player';
        }
        else if (in_array($sport,$sports_type_ldrb))
        {
            /**
             * Add in Connection only
             */
            $game_type = 'tour_add_conn';
        }
        else
        {
            return $json;
        }

        if (($game_type == 'tour_add_team') && ($user_id == 0))
        {
            $json['msg'] = 'Select Team to qualify';
            return $json;
        }

        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (($game_type != 'tour_add_team') && (count($filtered_data) == 0))
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        if ($game_type == 'tour_add_team')
        {
            $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

            if (is_null($scpo_dtl))
            {
                $json['msg'] = "Team does not exists";
                return $json;
            }

            if ($scpo_dtl->status != 'final_submit')
            {
                $json['msg'] = "Final Submit is pending of Team";
                return $json;
            }

            $team_ids = (string) $scpo_dtl->team_id;
            $teams_ary = explode('|', $team_ids);
            $teams = array();

            foreach ($teams_ary as $team)
            {
                if ($team>0)
                {
                    $teams[] = $team;
                }
            }
        }
        else
        {
            $teams = array();
        }

        $this->load->library('qualify_lib_event_25');

        $qualified = $this->qualify_lib_event_25->qualify($game_type,$sport,$gender,$category,$filtered_data,$user_id,$teams);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }
    
    /**
     * 68th All India Police Foodball Cluster 2019
     */

    function _ajax_updt_slctd_ctgr_get_28($event_id)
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

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,status');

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

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_3',$form_data,true);
        return $json;
    }
    function _ajax_updt_slctd_ctgr_set_28()
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run())
        {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $event_id = $this->form_validation->set_value('param1');
        $user_id = $this->form_validation->set_value('param2');
        $player_aid = $this->form_validation->set_value('param3');
        $player_name = $this->form_validation->set_value('player_name');
        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'status,player_user_id');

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

        $this->db_aipscb19->update_player_details_for_event_3($event_id,$user_id,$player_aid,$player_name,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }
    /**
     * 68th  All India Police Football Championship 2019
     */

    function _ajax_qualify_28($event_id)
    {
        $json = outp_json('frame');
        $user_id = $this->input->post('param1',true);

        if ( ! $this->form_validation->is_natural_no_zero($user_id))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

        if (is_null($scpo_dtl))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        if ($scpo_dtl->status != 'final_submit')
        {
            $json['msg'] = "Final Submit is pending";
            return $json;
        }

        $this->load->library('qualify_lib_event_28');

        $qualified = $this->qualify_lib_event_28->qualify($event_id,$user_id,$scpo_dtl->team_id);

        if ( ! $qualified)
        {
            $json['msg'] = "Team was not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Team & Players qualified';
        return $json;
    }

    /**
     * 68th All India Police Hockey Cluster 2019
     */

    function _ajax_updt_slctd_ctgr_get_29($event_id)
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

        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,status');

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

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_3',$form_data,true);
        return $json;
    }
    function _ajax_updt_slctd_ctgr_set_29()
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');

        if ( ! $this->form_validation->run())
        {
            $json['msg'] = validation_errors(' ',' ');
            return $json;
        }

        $event_id = $this->form_validation->set_value('param1');
        $user_id = $this->form_validation->set_value('param2');
        $player_aid = $this->form_validation->set_value('param3');
        $player_name = $this->form_validation->set_value('player_name');
        $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'status,player_user_id');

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

        $this->db_aipscb19->update_player_details_for_event_3($event_id,$user_id,$player_aid,$player_name,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    /**
     * 67th  All India Police Hockey Championship 2019
     */

    function _ajax_qualify_29($event_id)
    {
        $json = outp_json('frame');
        $user_id = $this->input->post('param1',true);

        if ( ! $this->form_validation->is_natural_no_zero($user_id))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

        if (is_null($scpo_dtl))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        if ($scpo_dtl->status != 'final_submit')
        {
            $json['msg'] = "Final Submit is pending";
            return $json;
        }

        $this->load->library('qualify_lib_event_29');

        $qualified = $this->qualify_lib_event_29->qualify($event_id,$user_id,$scpo_dtl->team_id);

        if ( ! $qualified)
        {
            $json['msg'] = "Team was not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Team & Players qualified';
        return $json;
    }
    function _ajax_updt_slctd_ctgr_get_32($event_id)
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
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_4',$form_data,true);
        return $json;
    }
    function _ajax_updt_slctd_ctgr_set_32($event_id)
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
            'brass_band',
            'pipe_band',
            'bugler'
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

        $this->db_aipscb19->update_player_details_for_event_4($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    /**
     * 20th All India Police Band Competition 2018
     */

    function _ajax_qualify_32($event_id)
    {
        $json = outp_json('frame');
        $user_id = $this->input->post('param1',true);

        if ( ! $this->form_validation->is_natural_no_zero($user_id))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

        if (is_null($scpo_dtl))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        if ($scpo_dtl->status != 'final_submit')
        {
            $json['msg'] = "Final Submit is pending";
            return $json;
        }

        $this->load->library('qualify_lib_event_32');

        $qualified = $this->qualify_lib_event_32->qualify($event_id,$user_id);

        if ( ! $qualified)
        {
            $json['msg'] = "Team was not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Team & Players qualified';
        return $json;


      
    }

   /**
    * 10th Commando AIPSCB 2019
    */

   function _ajax_updt_slctd_ctgr_get_36($event_id)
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

       $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,status,player_gender');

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

       $form_data['p_id'] = $player_aid;
       $form_data['p_name'] = $player_data->player_name;
     

       $form_data['event_id'] = $event_id;
       $form_data['user_id'] = $user_id;

       $json['status'] = 'success';
       $json['msg'] = 'Form available';
       $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_36',$form_data,true);
       return $json;
   }
   function _ajax_updt_slctd_ctgr_set_36()
   {
       $json = outp_json('frame');

       $this->form_validation->set_message('required'," %s is required. \n");

       $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
       $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
       $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
       $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
      
       if ( ! $this->form_validation->run())
       {
           $json['msg'] = validation_errors(' ',' ');
           return $json;
       }

       $event_id = $this->form_validation->set_value('param1');
       $user_id = $this->form_validation->set_value('param2');
       $player_aid = $this->form_validation->set_value('param3');
       $player_name = $this->form_validation->set_value('player_name');
       

       $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'status,player_user_id');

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

       $this->db_aipscb19->update_player_details_for_event_36($event_id,$user_id,$player_aid,$player_name,$player_data->player_user_id);

       $json['status'] = 'success';
       $json['msg'] = 'Details updated';
       return $json;
   }

    function _ajax_qualify_36($event_id)
    {
        $json = outp_json('frame');
        $user_id = $this->input->post('param1',true);

        if ( ! $this->form_validation->is_natural_no_zero($user_id))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

        if (is_null($scpo_dtl))
        {
            $json['msg'] = "Team does not exists";
            return $json;
        }

        if ($scpo_dtl->status != 'final_submit')
        {
            $json['msg'] = "Final Submit is pending";
            return $json;
        }

        $this->load->library('qualify_lib_event_36');

        $qualified = $this->qualify_lib_event_36->qualify($event_id,$user_id,$scpo_dtl->team_id);

        if ( ! $qualified)
        {
            $json['msg'] = "Team was not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Team & Players qualified';
        return $json;
    }

    function _ajax_updt_slctd_ctgr_get_34($event_id)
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
            /*$json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;*/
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
            /*$json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;*/
            $participated = true;
        }
        else
        {
            $participated = false;
        }

        $this->load->helper('cluster_sports');

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        $form_data['sports_list'] = csh_event_7('type_0');
        $form_data['qualify_or_participated'] = ($qualify || $participated);

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_34',$form_data,true);
        return $json;
    }


    function _ajax_updt_slctd_ctgr_set_34($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|xss_clean');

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
            /*$json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;*/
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
            /*$json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;*/
            $participated = true;
        }
        else
        {
            $participated = false;
        }

        if ( ! ($qualify || $participated))
        {
            if ( ! $this->form_validation->required($player_name))
            {
                $json['msg'] = "\n Please enter Player Name \n";
                return $json;
            }
        }

        $this->load->helper('cluster_sports');

        $swimming = $diving = $cross_country = $water_polo = false;
        $player_event_ary = array();

        if (array_key_exists('player_event',$_POST))
        {
            $index_ary = csh_event_34('type_0');

            if (array_key_exists('swimming',$_POST['player_event']))
            {
                foreach ($_POST['player_event']['swimming'] as $event_name)
                {
                    if (array_key_exists($event_name, $index_ary['swimming']['data']))
                    {
                        $player_event_ary[] = $event_name;
                        $swimming = true;
                    }
                }
            }

            if (array_key_exists('diving',$_POST['player_event']))
            {
                foreach ($_POST['player_event']['diving'] as $event_name)
                {
                    if (array_key_exists($event_name, $index_ary['diving']['data']))
                    {
                        $player_event_ary[] = $event_name;
                        $diving = true;
                    }
                }
            }

            if (array_key_exists('cross_country',$_POST['player_event']))
            {
                if ($_POST['player_event']['cross_country'] == 'yes')
                {
                    $cross_country = true;
                    $player_event_ary[] = 'cross_country_cls_aq18';
                }
            }

            if (array_key_exists('water_polo',$_POST['player_event']))
            {
                if ($_POST['player_event']['water_polo'] == 'yes')
                {
                    $water_polo = true;
                    $player_event_ary[] = 'water_polo_cls_aq18';
                }
            }
        }

        if (!($swimming || $diving || $cross_country || $water_polo))
        {
            $json['msg'] = 'Please select at least One event!';
            return $json;
        }

        $player_event_str = implode('|', $player_event_ary);
        $player_event_str = trim($player_event_str,'|');

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Tournament Categories';
            return $json;
        }

        if ($qualify || $participated)
        {
            $this->load->library('qualify_generic_lib');

            $_filter_categories_from = csh_event_7('type_2');

            $player_data = $this->qualify_generic_lib->after_qualify_update_player_event($player_event_ary,$player_event_qualify,$_filter_categories_from);

            $this->db_aipscb19->update_player_details_after_qualify($event_id,$user_id,$player_aid,$player_data['player_event'],$player_data['player_event_qualify'],$player_data['qualify']);
        }
        else
        {
            $player_gender = 1;
            $this->db_aipscb19->update_player_details_for_event_5($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
        }

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    // Water sports 2019 edit details

    function _ajax_updt_slctd_ctgr_get_27($event_id)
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
        if($player_data->player_gender==1){
            $form_data['sports_list'] = csh_event_27('type_m');
        }else{
            $form_data['sports_list'] = csh_event_27('type_w');   
        }
        
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_27',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_27($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
     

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

        

       if ($player_data->status == 'qualify'){
       // $player_gender = $this->form_validation->set_value('player_gender_final');
         }else{
       // $player_gender = $this->form_validation->set_value('player_gender');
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

         $kayaking = $canoeing = $rowing = false;



         if (array_key_exists('player_event',$_POST))
         {
            $this->load->helper('cluster_sports');
             $index_ary = csh_event_27('type_all');





             if (array_key_exists('kayaking',$_POST['player_event']))
             {
              
                 foreach ($_POST['player_event']['kayaking'] as $event_name)
                 {
                   
                     if (array_key_exists($event_name, $index_ary['kayaking']['data']))
                     { 
                         $player_event_ary[] = $event_name;
                         $kayaking = true;
                     }
                 }
             }

             if (array_key_exists('canoeing',$_POST['player_event']))
             {
                 foreach ($_POST['player_event']['canoeing'] as $event_name)
                 {
                     if (array_key_exists($event_name, $index_ary['canoeing']['data']))
                     {
                         $player_event_ary[] = $event_name;
                         $canoeing = true;
                     }
                 }
             }
            
             if (array_key_exists('rowing',$_POST['player_event']))
             {
                 foreach ($_POST['player_event']['rowing'] as $event_name)
                 {
                     if (array_key_exists($event_name, $index_ary['rowing']['data']))
                     {
                         $player_event_ary[] = $event_name;
                         $rowing = true;
                     }
                 }
             }

         
         }
      

        if (!($kayaking || $canoeing || $rowing ))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

     
        $player_event_str = implode('|', $player_event_ary);
     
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

            $this->db_aipscb19->update_player_details_after_qualify_event_27($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
            $this->db_aipscb19->update_player_details_for_event_27($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id);
        }

       

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }


    /**
     * 67th All India Police water sports 2019
     */

    function _ajax_qualify_27($event_id)
    {   
        $json = outp_json('frame');
       
    
        $players = $this->input->post('param1',true);
        $gender = $this->input->post('param2',true);
        $category = $this->input->post('param4',true);
        $this->load->helper('cluster_sports');

        $tournaments = csh_event_27('type_4');

        if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
        {
            $json['msg'] = 'Select Tournament Category to qualify';
            return $json;
        }
    
        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (count($filtered_data) == 0)
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        $this->load->library('qualify_lib_event_27');

        $qualified = $this->qualify_lib_event_27->qualify($filtered_data,$event_id,$gender,$category);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }


// lawn tennis
    function _ajax_updt_slctd_ctgr_get_35($event_id)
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

        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_35',$form_data,true);
        return $json;
    }


    function _ajax_updt_slctd_ctgr_set_35()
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
      //  print_r($player_data);die;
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
            'team_championship',
            'open_singles',
            'open_doubles',
            'veteran_singles_50_plus',
            'veteran_doubles_50_plus'
        );
       // print_r($e);
       // echo"qualified::";
        //print_r($player_event_qlfd);
        $player_event_ary = array();
        //echo"<br> selected event";
       // print_r($player_event);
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

         

            $this->db_aipscb19->update_player_details_after_qualify_event_35($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
           // $this->db_aipscb19->update_player_details_for_event_19($event_id,$user_id,$player_aid,$player_name,false,$player_event_str,$player_data->player_user_id,$extra_json);
           
            $this->db_aipscb19->update_player_details_for_event_35($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
        }
        


        

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }

    // Qualify Process OF lawntennis-2019 by ravi for event id 24

    function _ajax_qualify_35()
    {
        $json = outp_json('frame');

        $players = $this->input->post('param1',true);

        $tournmnt = $this->input->post('param2',true);

        $gender = $this->input->post('param3',true);

        if ( ! ($gender == 1 || $gender == 2))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        $tournaments = array('team_championship','open_singles','open_doubles','veteran_singles_50_plus','veteran_doubles_50_plus');

        if ((!isset($tournmnt)) || (!is_string($tournmnt)) || (!in_array($tournmnt,$tournaments)))
        {
            $json['msg'] = 'Select Tournament type to qualify';
            return $json;
        }

        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (count($filtered_data) == 0)
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        $this->load->library('qualify_lib_event_35');

        $qualified = $this->qualify_lib_event_35->qualify($filtered_data,$tournmnt,$gender);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }

 // badminton 2019



    function _ajax_updt_slctd_ctgr_get_20($event_id)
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
        //echo "dddd";
        //print_r($form_data['dsgn']);die;
        $form_data['sports_list'] = get_crpf_event_list_gender_designation();
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_20',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_20($event_id)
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

            $index_ary = csh_event_20('type_0');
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

     function _ajax_qualify_20($event_id)
     {
       $json = outp_json('frame');

       $_players = $this->input->post('param1',true);
       $players = is_array($_players) && count($_players) > 0 ? $_players : array();

       $gender = $this->input->post('param2',true);

       $sport = $this->input->post('param3',true);

       $category = $this->input->post('param4',true);

       $user_id = $this->input->post('param5',true);
       $user_id = $user_id > 0 ? $user_id : 0;

       if ( ! ($gender == 1 || $gender == 2))
       {
           $json['msg'] = 'Select Gender to qualify';
           return $json;
       }

       $sports = array('go','ngo');

       if ((!isset($sport)) || (!is_string($sport)) || (!in_array($sport,$sports)))
       {
           $json['msg'] = 'Select Sport to qualify';
           return $json;
       }

       $this->load->helper('cluster_sports');

       $tournaments = csh_event_20('type_1');

       if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
       {
           $json['msg'] = 'Select Tournament Category to qualify';
           return $json;
       }


       $filtered_data = array();

       foreach ($players as $player)
       {
        if ($this->form_validation->is_natural_no_zero($player))
        {
            $filtered_data[] = $player;
        }
    }

    if (count($filtered_data) == 0)
    {
        $json['msg'] = 'Select Players to qualify';
        return $json;
    }

    $this->load->library('qualify_lib_event_20');

    $qualified = $this->qualify_lib_event_20->qualify($filtered_data,$category,$gender);


    if ( ! $qualified)
    {
        $json['msg'] = "Some Players were not qualified";
        $json['msg'] .= "\nTournaments might not be available";
        return $json;
    }

    $json['status'] = 'success';
    $json['msg'] = 'Selected Players qualified';
    return $json;


         
     }
    // Qualify Process OF Shooting-2019 by ravi for event id 37

    // function _ajax_updt_slctd_ctgr_get_37($event_id)
    // {
    //     $json = outp_json('frame');

    //     $form_data = array();

    //     $player_aid = (int) $this->input->post('param1',true);
    //     $user_id = (int) $this->input->post('param2',true);

    //     $scpo_reg_data = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

    //     if (is_null($scpo_reg_data))
    //     {
    //         $json['msg'] = 'Organization must do Final Submit to enlist players in Admin Panel Qualify process';
    //         return $json;
    //     }

    //     $scpo_name_data = $this->db_aipscb19->get_scpo_dtl($user_id,'state_cpo_name');

    //     $scpo_name = is_null($scpo_name_data) ? 'Organization' : $scpo_name_data->state_cpo_name;

    //     if ($scpo_reg_data->status != 'final_submit')
    //     {
    //         $json['msg'] = $scpo_name . ' must do Final Submit to enlist players in Admin Panel Qualify process';
    //         return $json;
    //     }

    //     $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_name,player_gender,player_event,player_event_qualify,status');

    //     if (is_null($player_data))
    //     {
    //         $json['msg'] = 'Details of Players not available';
    //         return $json;
    //     }

    //     if ($player_data->status == 'qualify')
    //     {
    //         $json['msg'] = "Player has qualified, \ndetails cannot be updated";
    //         return $json;
    //     }

    //     $q = (string) $player_data->player_event_qualify;
    //     $q = trim($q);

    //     if (strlen($q) > 0)
    //     {
    //         $json['msg'] = "Player has participated, \ndetails cannot be updated";
    //         return $json;
    //     }

    //     $this->load->helper('cluster_sports');

    //     $form_data['p_id'] = $player_aid;
    //     $form_data['p_name'] = $player_data->player_name;
    //     $form_data['p_gender'] = $player_data->player_gender;
    //     $form_data['p_evnt_slctd'] = $player_data->player_event;
    //     $form_data['event_id'] = $event_id;
    //     $form_data['user_id'] = $user_id;
    //     $form_data['sports_list'] = csh_event_6('type_0');

    //     $json['status'] = 'success';
    //     $json['msg'] = 'Form available';
    //     $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_37',$form_data,true);
    //     return $json;
    // }
    // function _ajax_updt_slctd_ctgr_set_37($event_id)
    // {
    //     $json = outp_json('frame');

    //     $this->form_validation->set_message('required'," Please enter %s. \n");

    //     $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
    //     $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
    //     $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
    //     $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
    //     $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|required|is_natural_no_zero|xss_clean');
    //     $this->form_validation->set_rules('player_event[]','Event Matches','strip_tags|trim|required|xss_clean');

    //     if ( ! $this->form_validation->run())
    //     {
    //         $json['msg'] = validation_errors(' ',' ');
    //         return $json;
    //     }

    //     $event_id = $this->form_validation->set_value('param1');
    //     $user_id = $this->form_validation->set_value('param2');
    //     $player_aid = $this->form_validation->set_value('param3');

    //     $player_name = $this->form_validation->set_value('player_name');
    //     $player_gender = $this->form_validation->set_value('player_gender');
    //     $player_event = $this->input->post('player_event',true);

    //     $player_data = $this->db_aipscb19->get_player_data_in_event($event_id,$user_id,$player_aid,'player_event_qualify,status,player_user_id');

    //     if (is_null($player_data))
    //     {
    //         $json['msg'] = 'Details of Players not available';
    //         return $json;
    //     }

    //     if ( ! ($player_data->player_user_id > 0))
    //     {
    //         $json['msg'] = 'Details of Players not available';
    //         return $json;
    //     }

    //     if ($player_data->status == 'qualify')
    //     {
    //         $json['msg'] = "Player has qualified, \ndetails cannot be updated";
    //         return $json;
    //     }

    //     $q = (string) $player_data->player_event_qualify;
    //     $q = trim($q);

    //     if (strlen($q) > 0)
    //     {
    //         $json['msg'] = "Player has participated, \ndetails cannot be updated";
    //         return $json;
    //     }

    //     $this->load->helper('cluster_sports');

    //     $e = csh_event_6('type_2');

    //     $player_event_ary = array();

    //     foreach ($player_event as $event_slctd)
    //     {
    //         if (in_array($event_slctd,$e))
    //         {
    //             $player_event_ary[] = $event_slctd;
    //         }
    //     }

    //     if (count($player_event_ary) == 0)
    //     {
    //         $json['msg'] = 'Invalid selection of Tournaments';
    //         return $json;
    //     }

    //     $player_event_str = implode('|', $player_event_ary);

    //     $player_event_str = trim($player_event_str,'|');

    //     if (strlen($player_event_str) == 0)
    //     {
    //         $json['msg'] = 'Invalid selection of Tournaments';
    //         return $json;
    //     }

    //     $this->db_aipscb19->update_player_details_for_event_6($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);

    //     $json['status'] = 'success';
    //     $json['msg'] = 'Details updated';
    //     return $json;
    // }

    // /**
    //  * 13th All India Police Shooting Sports Championship-2019
    //  */

    // function _ajax_qualify_37($event_id)
    // {
    //     $json = outp_json('frame');
    //     $user_id = $this->input->post('param1',true);

    //     if ( ! $this->form_validation->is_natural_no_zero($user_id))
    //     {
    //         $json['msg'] = "Team does not exists";
    //         return $json;
    //     }

    //     $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status');

    //     if (is_null($scpo_dtl))
    //     {
    //         $json['msg'] = "Team does not exists";
    //         return $json;
    //     }

    //     if ($scpo_dtl->status != 'final_submit')
    //     {
    //         $json['msg'] = "Final Submit is pending";
    //         return $json;
    //     }

    //     $this->load->library('qualify_lib_event_37');

    //     $qualified = $this->qualify_lib_event_37->qualify($event_id,$user_id);

    //     if ( ! $qualified)
    //     {
    //         $json['msg'] = "Team was not qualified";
    //         $json['msg'] .= "\nTournaments might not be available";
    //         return $json;
    //     }

    //     $json['status'] = 'success';
    //     $json['msg'] = 'Team & Players qualified';
    //     return $json;
    // }


     function _ajax_updt_slctd_ctgr_get_37($event_id)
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
         $this->load->helper('cluster_sports');
         $form_data['p_id'] = $player_aid;
         $form_data['p_name'] = $player_data->player_name;
         $form_data['p_gender'] = $player_data->player_gender;
         $form_data['p_evnt_slctd'] = $player_data->player_event;
         $form_data['event_id'] = $event_id;
         $form_data['user_id'] = $user_id;
         $form_data['qualify_or_participated'] = ($qualify || $participated);
         $form_data['sports_list'] = csh_event_6('type_3');
      
         $form_data['p_evnt_qlfd'] = $q;

         $json['status'] = 'success';
         $json['msg'] = 'Form available';

         $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_37',$form_data,true);
         return $json;
     }


     function _ajax_updt_slctd_ctgr_set_37($event_id)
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

          $shooting = false;

         if (array_key_exists('player_event', $_POST))
         {
             $this->load->helper('cluster_sports');

             $index_ary = csh_event_6('type_4');

     
        

             if (array_key_exists('shooting', $_POST['player_event']))
             {
                 if (isset($_POST['player_event']['shooting']))
                 {
                     $shooting = $_POST['player_event']['shooting'];
                     $shooting=implode('|', $shooting); 
                 }
             }
         }

         if (!($shooting))
         {
             $json['msg'] = 'Please select at least One category!';
             return $json;
         }

         $player_event_ary = array();


         
     
         if ($shooting)
         {
             $player_event_ary[] = $shooting;
         }

         $player_event_str = implode('|', $player_event_ary);

         $player_event_str = trim($player_event_str,'|');
         
       if(isset($qualify_event_of_player)){
        $qualify_event_of_player = implode('|', $qualify_event_of_player);
        $qualify_event_of_player = trim($qualify_event_of_player,'|');
       
       
         $player_event_str=$player_event_str.'|'.$qualify_event_of_player;
        }

         if (strlen($player_event_str) == 0)
         {
             $json['msg'] = 'Invalid selection of Tournament Categories';
             return $json;
         }
         // echo "<pre>";
         // print_r($player_event_str);
         // die;
         if ($qualify || $participated)
         {
             //$this->load->library('qualify_generic_lib');

          $qualifyStatus='draft';

             $this->db_aipscb19->update_player_details_after_qualify_event_37($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
         }
         else
         {
             $this->db_aipscb19->update_player_details_for_event_37($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
         }

        

         $json['status'] = 'success';
         $json['msg'] = 'Details updated';
         return $json;
     }

     // Qualify Process OF Archert-2019 by ravi for event id 24

     function _ajax_qualify_37()
     {
         $json = outp_json('frame');

         $players = $this->input->post('param1',true);

         $tournmnt = $this->input->post('param2',true);

         $gender = $this->input->post('param3',true);

         if ( ! ($gender == 1 || $gender == 2))
         {
             $json['msg'] = 'Select Gender to qualify';
             return $json;
         }

         $tournaments = array('177_air_rifle_10m_1_int','22_free_std_rifle_prone_50m_1_int','22_free_std_rifle_3_position_50m_1_int','big_bore_free_rifle_prone_300m_1_int','big_bore_free_rifle_3_position_300m_1_int','177_air_pistol_10m_1_int','22_std_pistol_25m_1_int','22_rapid_fire_pistol_25m_1_int','center_fire_pistol_25m_1_int','22_free_pistol_50m_1_int','177_air_rifle_10m_2_int','22_free_std_rifle_prone_50m_2_int','22_free_std_rifle_3_position_50m_2_int','big_bore_free_rifle_prone_300m_2_int','big_bore_free_rifle_3_position_300m_2_int','177_air_pistol_10m_2_int','22_sports_pistol_25m_2_int');

         if ((!isset($tournmnt)) || (!is_string($tournmnt)) || (!in_array($tournmnt,$tournaments)))
         {
             $json['msg'] = 'Select Tournament type to qualify';
             return $json;
         }

         $filtered_data = array();

         foreach ($players as $player)
         {
             if ($this->form_validation->is_natural_no_zero($player))
             {
                 $filtered_data[] = $player;
             }
         }

         if (count($filtered_data) == 0)
         {
             $json['msg'] = 'Select Players to qualify';
             return $json;
         }

         $this->load->library('qualify_lib_event_37');

         $qualified = $this->qualify_lib_event_37->qualify($filtered_data,$tournmnt,$gender);

         if ( ! $qualified)
         {
             $json['msg'] = "Some Players were not qualified";
             $json['msg'] .= "\nTournaments might not be available";
             return $json;
         }

         $json['status'] = 'success';
         $json['msg'] = 'Selected Players qualified';
         return $json;
     }


    /**
       * 68th All India Police Volleyball Cluster – 2019
       */

    function _ajax_updt_slctd_ctgr_get_30($event_id)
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
            /*$json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;*/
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
            /*$json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;*/
            $participated = true;
        }
        else
        {
            $participated = false;
        }

        $this->load->helper('cluster_sports');

        $form_data['p_id'] = $player_aid;
        $form_data['p_name'] = $player_data->player_name;
        $form_data['p_gender'] = $player_data->player_gender;
        $form_data['p_evnt_slctd'] = $player_data->player_event;
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['event_id'] = $event_id;
        $form_data['user_id'] = $user_id;
        $form_data['sports_list'] = csh_event_30('type_0');
        $form_data['qualify_or_participated'] = ($qualify || $participated);

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_30',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_30($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|xss_clean');
        $this->form_validation->set_rules('player_gender','Gender','strip_tags|trim|xss_clean');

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
            /*$json['msg'] = "Player has qualified, \ndetails cannot be updated";
            return $json;*/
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
            /*$json['msg'] = "Player has participated, \ndetails cannot be updated";
            return $json;*/
            $participated = true;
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

            if ( ! $this->form_validation->required($player_gender))
            {
                $err_msg .= "\n Please select Gender \n";
            }
            else if ( ! $this->form_validation->is_natural_no_zero($player_gender))
            {
                $err_msg .= "\n Gender must be Male or Female \n";
            }
            else if (!($player_gender == 1 || $player_gender == 2))
            {
                $err_msg .= "\n Gender must be Male or Female \n";
            }

            if ($err_msg != '')
            {
                $json['msg'] = $err_msg;
                return $json;
            }
        }

        $this->load->helper('cluster_sports');

        $volleyball = $basketball = $handball = $yoga = false;
        $player_event_ary = array();

        if (array_key_exists('player_event',$_POST))
        {
            if (array_key_exists('volleyball',$_POST['player_event']))
            {
                if ($_POST['player_event']['volleyball'] == 'yes')
                {
                    $volleyball = true;
                    $player_event_ary[] = 'volleyball_cls_vb19';
                }
            }

            if (array_key_exists('basketball',$_POST['player_event']))
            {
                if ($_POST['player_event']['basketball'] == 'yes')
                {
                    $basketball = true;
                    $player_event_ary[] = 'basketball_cls_vb19';
                }
            }

            if (array_key_exists('handball',$_POST['player_event']))
            {
                if ($_POST['player_event']['handball'] == 'yes')
                {
                    $handball = true;
                    $player_event_ary[] = 'handball_cls_vb19';
                }
            }

            if (array_key_exists('yoga',$_POST['player_event']))
            {

                if ($player_gender == 1)
                {
                    $g = 'Men';
                }
                else if ($player_gender == 2)
                {
                    $g = 'Women';
                }
                else
                {
                    if ($player_data->player_gender == 1)
                    {
                        $g = 'Men';
                    }
                    else if ($player_data->player_gender == 2)
                    {
                        $g = 'Women';
                    }
                    else
                    {
                        $g = '';
                    }
                }

                $assoc_ary = csh_event_30('type_0');

                if (array_key_exists($g,$assoc_ary['yoga']['data']))
                {
                    foreach ($_POST['player_event']['yoga'] as $event_name)
                    {
                        if (array_key_exists($event_name, $assoc_ary['yoga']['data'][$g]))
                        {
                            $player_event_ary[] = $event_name;
                            $yoga = true;
                        }
                    }
                }
            }
        }

        if ( ! ($volleyball || $basketball || $handball || $yoga))
        {
            $json['msg'] = 'Please select at least One event!';
            return $json;
        }

        $player_event_str = implode('|', $player_event_ary);
        $player_event_str = trim($player_event_str,'|');

        if (strlen($player_event_str) == 0)
        {
            $json['msg'] = 'Invalid selection of Events';
            return $json;
        }

        if ($qualify || $participated)
        {
            $this->load->library('qualify_generic_lib');

            $_filter_categories_from = csh_event_30('type_2');

            $player_data = $this->qualify_generic_lib->after_qualify_update_player_event($player_event_ary,$player_event_qualify,$_filter_categories_from);

            $this->db_aipscb19->update_player_details_after_qualify($event_id,$user_id,$player_aid,$player_data['player_event'],$player_data['player_event_qualify'],$player_data['qualify']);
        }
        else
        {
            $this->db_aipscb19->update_player_details_for_event_6($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event_str,$player_data->player_user_id);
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



    function _ajax_qualify_30($event_id)
    {
        $this->load->helper('cluster_sports');

        $json     = outp_json('frame');
        $_sport   = $this->input->post('param1',true);
        $_players = $this->input->post('param2',true);
        $_event   = $this->input->post('param3',true);
        $_user_id = $this->input->post('param4',true);
        $_gender  = $this->input->post('param5',true);

        if ($_gender == 1 || $_gender == 2)
        {
            $gender = $_gender;
        }
        else
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        if ($_sport=='volleyball' || $_sport=='basketball' || $_sport=='handball' || $_sport=='yoga')
        {
            $sport = $_sport;
        }
        else
        {
            $json['msg'] = 'Select Sport to qualify';
            return $json;
        }

        $players = array();
        $user_id = 0;
        $event   = '';
        $teams   = array();

        $check_for_players = false;
        $check_for_team = false;

        if ($sport=='volleyball' || $sport=='basketball' || $sport=='handball')
        {
            $check_for_team = true;
        }

        if ($sport=='yoga')
        {
            $filters = csh_event_30('type_3');

            if (is_string($_event) && array_key_exists($_event, $filters))
            {
                if ($filters[$_event]['tgm'] === 'I') {
                    $check_for_players = true;
                } else if ($filters[$_event]['tgm'] === 'T') {
                    $check_for_team = true;
                } else {
                    return $json;
                }
            }
            else
            {
                $json['msg'] = 'Select Sport Category to qualify';
                return $json;
            }
        }

        if ($check_for_players)
        {
            if (is_array($_players))
            {
                foreach ($_players as $_player)
                {
                    if ($this->form_validation->is_natural_no_zero($_player))
                    {
                        $players[] = $_player;
                    }
                }
            }

            if (count($players) == 0)
            {
                $json['msg'] = 'Select Players to qualify';
                return $json;
            }
        }

        if ($check_for_team)
        {
            if ($this->form_validation->is_natural_no_zero($_user_id))
            {
                $user_id = $_user_id;
            }
            else
            {
                $json['msg'] = 'Select Team to qualify';
                return $json;
            }

            $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

            if (is_null($scpo_dtl))
            {
                $json['msg'] = "Team does not exists";
                return $json;
            }

            if ($scpo_dtl->status != 'final_submit')
            {
                $json['msg'] = "Final Submit is pending of Team";
                return $json;
            }

            $team_ids = (string) $scpo_dtl->team_id;
            $teams_ary = explode('|', $team_ids);
            $teams = array();

            foreach ($teams_ary as $team)
            {
                if ($team>0)
                {
                    $teams[] = $team;
                }
            }
        }

        $this->lang->load('qualifying');
        $this->load->library('qualify_lib_event_30');

        $this->qualify_lib_event_30->qualify($event_id,$sport,$gender,$players,$user_id,$_event,$teams);

        if ($this->qualify_lib_event_30->qualified())
        {
            $json['status'] = 'success';
            $json['msg'] = $this->lang->line('3_QLF_DONE');
        }
        else
        {
            $json['msg'] = $this->lang->line('1_QLF_FAIL');
        }

        $json['data'] = $this->qualify_lib_event_30->get_report(true);

        if (count($json['data']) > 0)
        {
            $report = '';

            foreach ($json['data'] as $key)
            {
                $line = $this->lang->line($key);

                if ($line)
                {
                    $report .= $line;
                }
            }

            if ($report != '')
            {
                $json['msg'] = $report;
            }
        }

        return $json;
    }

    // Shooting(AIPDM) 2019 edit details

    function _ajax_updt_slctd_ctgr_get_22($event_id)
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
        if($player_data->player_gender==1){
            $form_data['sports_list'] = csh_event_22('type_m');
        }else{
            $form_data['sports_list'] = csh_event_22('type_w');   
        }
        
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_22',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_22($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
     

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

        

       if ($player_data->status == 'qualify'){
       // $player_gender = $this->form_validation->set_value('player_gender_final');
         }else{
       // $player_gender = $this->form_validation->set_value('player_gender');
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

         $rifle = $revolver = $carbine = false;



         if (array_key_exists('player_event',$_POST))
         {
            $this->load->helper('cluster_sports');
             $index_ary = csh_event_22('type_all');

             if (array_key_exists('rifle',$_POST['player_event']))
             {
              
                 foreach ($_POST['player_event']['rifle'] as $event_name)
                 {
                   
                     if (array_key_exists($event_name, $index_ary['rifle']['data']))
                     { 
                         $player_event_ary[] = $event_name;
                         $rifle = true;
                     }
                 }
             }

             if (array_key_exists('revolver',$_POST['player_event']))
             {
                 foreach ($_POST['player_event']['revolver'] as $event_name)
                 {
                     if (array_key_exists($event_name, $index_ary['revolver']['data']))
                     {
                         $player_event_ary[] = $event_name;
                         $revolver = true;
                     }
                 }
             }
            
             if (array_key_exists('carbine',$_POST['player_event']))
             {
                 foreach ($_POST['player_event']['carbine'] as $event_name)
                 {
                     if (array_key_exists($event_name, $index_ary['carbine']['data']))
                     {
                         $player_event_ary[] = $event_name;
                         $carbine = true;
                     }
                 }
             }

         
         }
      

        if (!($rifle || $revolver || $carbine ))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

     
        $player_event_str = implode('|', $player_event_ary);
     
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
            //$this->load->library('qualify_generic_lib');



        // $qualifyStatus='draft';

            $this->db_aipscb19->update_player_details_after_qualify_event_22($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
            $this->db_aipscb19->update_player_details_for_event_22($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id);
        }

       

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }


    /**
     * 67th All India Police water sports 2019
     */

    function _ajax_qualify_22($event_id)
    {   


         $json = outp_json('frame');

                $_players = $this->input->post('param1',true);
                $players = is_array($_players) && count($_players) > 0 ? $_players : array();

                $gender = $this->input->post('param2',true);

                $sport = $this->input->post('param3',true);

                $category = $this->input->post('param4',true);

                $user_id = $this->input->post('param5',true);
                $user_id = $user_id > 0 ? $user_id : 0;

                if ( ! ($gender == 1 || $gender == 2))
                {
                    $json['msg'] = 'Select Gender to qualify';
                    return $json;
                }

                $sports = array('rifle','revolver','carbine');

                if ((!isset($sport)) || (!is_string($sport)) || (!in_array($sport,$sports)))
                {
                    $json['msg'] = 'Select Sport to qualify';
                    return $json;
                }

                $this->load->helper('cluster_sports');

                $tournaments = csh_event_22('type_2');

                if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
                {
                    $json['msg'] = 'Select Tournament Category to qualify';
                    return $json;
                }



                $filtered_data = array();

                foreach ($players as $player)
                {
                 if ($this->form_validation->is_natural_no_zero($player))
                 {
                     $filtered_data[] = $player;
                 }
             }

             if (count($filtered_data) == 0)
             {
                 $json['msg'] = 'Select Players to qualify';
                 return $json;
             }

             $this->load->library('qualify_lib_event_22');

             $qualified = $this->qualify_lib_event_22->qualify($filtered_data,$category,$gender);


             if ( ! $qualified)
             {
                 $json['msg'] = "Some Players were not qualified";
                 $json['msg'] .= "\nTournaments might not be available";
                 return $json;
             }

             $json['status'] = 'success';
             $json['msg'] = 'Selected Players qualified';
             return $json;        
      
    }



    // Athletics 2019 edit details

    function _ajax_updt_slctd_ctgr_get_23($event_id)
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
        if($player_data->player_gender==1){
            $form_data['sports_list'] = csh_event_23('type_m_p');
        }else{
            $form_data['sports_list'] = csh_event_23('type_w_p');   
        }
        if($player_data->player_gender==1){
            $form_data['sports_list_reserve'] = csh_event_23('type_m_r');
        }else{
            $form_data['sports_list_reserve'] = csh_event_23('type_w_r');   
        }
        
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_23',$form_data,true);
        return $json;
    }

    function _ajax_updt_slctd_ctgr_set_23($event_id)
    {
        $json = outp_json('frame');

        $this->form_validation->set_message('required'," %s is required. \n");

        $this->form_validation->set_rules('param1','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param2','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('param3','Form Data','strip_tags|trim|required|is_natural_no_zero|xss_clean');
        $this->form_validation->set_rules('player_name','Player Name','strip_tags|trim|required|xss_clean');
     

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

        

       if ($player_data->status == 'qualify'){
       // $player_gender = $this->form_validation->set_value('player_gender_final');
         }else{
       // $player_gender = $this->form_validation->set_value('player_gender');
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

         $track = $field  = $track_reserved=$field_reserved= false;



         if (array_key_exists('player_event',$_POST))
         {
            $this->load->helper('cluster_sports');
             $index_ary = csh_event_23('type_all');

             if (array_key_exists('track',$_POST['player_event']))
             {
              
                 foreach ($_POST['player_event']['track'] as $event_name)
                 {
                   
                     if (array_key_exists($event_name, $index_ary['track']['data']))
                     { 
                         $player_event_ary[] = $event_name;
                         $track = true;
                     }
                 }
             }

             if (array_key_exists('field',$_POST['player_event']))
             {
                 foreach ($_POST['player_event']['field'] as $event_name)
                 {
                     if (array_key_exists($event_name, $index_ary['field']['data']))
                     {
                         $player_event_ary[] = $event_name;
                         $field = true;
                     }
                 }
             }
            
             

         
         }


         if (array_key_exists('player_event_reserved',$_POST))
         {
            $this->load->helper('cluster_sports');
             $index_ary = csh_event_23('type_all');

             if (array_key_exists('track_reserve',$_POST['player_event_reserved']))
             {
              
                 foreach ($_POST['player_event_reserved']['track_reserve'] as $event_name)
                 {
                   
                     if (array_key_exists($event_name, $index_ary['track_reserve']['data']))
                     { 
                         $player_event_ary[] = $event_name;
                         $track_reserved = true;
                     }
                 }
             }

             if (array_key_exists('field_reserve',$_POST['player_event_reserved']))
             {
                 foreach ($_POST['player_event_reserved']['field_reserve'] as $event_name)
                 {
                     if (array_key_exists($event_name, $index_ary['field_reserve']['data']))
                     {
                         $player_event_ary[] = $event_name;
                         $field_reserved = true;
                     }
                 }
             }
            
             

         
         }

      

        if (!($track || $field || $track_reserved || $field_reserved  ))
        {
            $json['msg'] = 'Please select at least One category!';
            return $json;
        }

     
        $player_event_str = implode('|', $player_event_ary);
     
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
           

            $this->db_aipscb19->update_player_details_after_qualify_event_23($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id,$qualifyStatus);
        }
        else
        {
            $this->db_aipscb19->update_player_details_for_event_23($event_id,$user_id,$player_aid,$player_name,$player_event_str,$player_data->player_user_id);
        }

       

        $json['status'] = 'success';
        $json['msg'] = 'Details updated';
        return $json;
    }


    /**
     * 68th All India Police athletics 2019
     */

    function _ajax_qualify_23($event_id)
    {   


         $json = outp_json('frame');

                $_players = $this->input->post('param1',true);
                $players = is_array($_players) && count($_players) > 0 ? $_players : array();

                $gender = $this->input->post('param2',true);

                $sport = $this->input->post('param3',true);

                $category = $this->input->post('param4',true);

                $user_id = $this->input->post('param5',true);
                $user_id = $user_id > 0 ? $user_id : 0;

                if ( ! ($gender == 1 || $gender == 2))
                {
                    $json['msg'] = 'Select Gender to qualify';
                    return $json;
                }

                $sports = array('track','field');

                if ((!isset($sport)) || (!is_string($sport)) || (!in_array($sport,$sports)))
                {
                    $json['msg'] = 'Select Sport to qualify';
                    return $json;
                }

                $this->load->helper('cluster_sports');

                $tournaments = csh_event_23('type_2');

                if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
                {
                    $json['msg'] = 'Select Tournament Category to qualify';
                    return $json;
                }



                $filtered_data = array();

                foreach ($players as $player)
                {
                 if ($this->form_validation->is_natural_no_zero($player))
                 {
                     $filtered_data[] = $player;
                 }
             }

             if (count($filtered_data) == 0)
             {
                 $json['msg'] = 'Select Players to qualify';
                 return $json;
             }
             
             $this->load->library('qualify_lib_event_23');
            

             $qualified = $this->qualify_lib_event_23->qualify($filtered_data,$category,$gender);


             if ( ! $qualified)
             {
                 $json['msg'] = "Some Players were not qualified";
                 $json['msg'] .= "\nTournaments might not be available";
                 return $json;
             }

             $json['status'] = 'success';
             $json['msg'] = 'Selected Players qualified';
             return $json;        
      
    }

    function _ajax_updt_slctd_ctgr_get_33($event_id)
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
            $sports_list = csh_event_19('type_0');
            $form_data['sports_list'] = $sports_list['dog_compt']['data']['normal'];
            $form_data['qualify_or_participated'] = ($qualify || $participated);
            $filename = 'admin_activities/ajax/updt_slctd_ctgr_get_19_dog_squad';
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
            $form_data['sports_list'] = csh_event_19('type_0');
            $form_data['qualify_or_participated'] = ($qualify || $participated);
            $filename = 'admin_activities/ajax/updt_slctd_ctgr_get_19';
        }

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view($filename,$form_data,true);
        return $json;
    }
    function _ajax_updt_slctd_ctgr_set_33($event_id)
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

            $ref1 = csh_event_33('type_0');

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

                $_filter_categories_from = csh_event_33('type_3');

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

                $filters = csh_event_33('type_0');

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

                $_filter_categories_from = csh_event_33('type_3');

                $player_data = $this->qualify_generic_lib->after_qualify_update_player_event($player_event_ary,$player_event_qualify,$_filter_categories_from);

                $this->db_aipscb19->update_player_details_extra_after_qualify($event_id,$user_id,$player_aid,$player_data['player_event'],$player_data['player_event_qualify'],$player_data['qualify'],$extra_json);
            }
            else
            {
                $this->db_aipscb19->update_player_details_for_event_33($event_id,$user_id,$player_aid,$player_name,false,$player_event_str,$player_data->player_user_id,$extra_json);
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

    /**
     * 63rd All India Police Duty Meet - 2019
     */

    function _ajax_qualify_33($event_id)
    {
        $this->load->helper('cluster_sports');

        $json = outp_json('frame');
        $section = $this->input->get('section',true);

        if ($section == 'dog-squad')
        {
            $_dogs = $this->input->post('param1',true);
            $_events = $this->input->post('param2',true);

            $ref = csh_event_33('type_0');
            $dog_squad = $ref['dog_compt']['data']['normal'];

            $event = array();

            if (is_array($_events) && count($_events)>0)
            {
                foreach ($dog_squad as $dog_squadk => $dog_squadv)
                {
                    if (in_array($dog_squadk, $_events))
                    {
                        $event[] = $dog_squadk;
                    }
                }
            }

            $c_event = count($event);

            if ($c_event == 0)
            {
                $json['msg'] = 'Please select Event in Search Criteria';
                return $json;
            }
            else if ($c_event > 1)
            {
                $json['msg'] = 'Select only One Event at each time, in Search Criteria';
                return $json;
            }

            $event_regexp = implode('|', $event);

            $dogs = array();

            if (is_array($_dogs))
            {
                foreach ($_dogs as $_dog)
                {
                    if ($this->form_validation->is_natural_no_zero($_dog))
                    {
                        $dogs[] = $_dog;
                    }
                }
            }

            if (count($dogs) == 0)
            {
                $json['msg'] = 'Select Participants to qualify';
                return $json;
            }

            $lib = 'qualify_event_33_dog_squad_lib';

            $this->lang->load('qualifying');
            $this->load->library($lib);

            $this->$lib->qualify($event_id,$dogs,$event_regexp);
        }
        else
        {
            $_players = $this->input->post('param1',true);
            $_events1 = $this->input->post('param2',true);
            $_events2 = $this->input->post('param3',true);

            $ref_events = array();

            foreach (csh_event_33('type_1') as $ref_k => $ref_v)
            {
                $ref_data[$ref_v['db']][] = $ref_k;
            }

            if (array_key_exists($_events1, $ref_data))
            {
                $event = $_events1;

                $sub_event = array();

                if (is_array($_events2) && count($_events2)>0)
                {
                    foreach ($ref_data[$_events1] as $s_event)
                    {
                        if (in_array($s_event, $_events2))
                        {
                            $sub_event[] = $s_event;
                        }
                    }
                }

                $c_event = count($sub_event);

                if ($c_event == 0)
                {
                    $json['msg'] = 'Please select Sub Event in Search Criteria';
                    return $json;
                }
                else if ($c_event > 1)
                {
                    $json['msg'] = 'Select only One Sub Event at each time, in Search Criteria';
                    return $json;
                }
            }
            else
            {
                $json['msg'] = 'Please select Event in Search Criteria';
                return $json;
            }

            $players = array();

            if (is_array($_players))
            {
                foreach ($_players as $_player)
                {
                    if ($this->form_validation->is_natural_no_zero($_player))
                    {
                        $players[] = $_player;
                    }
                }
            }

            if (count($players) == 0)
            {
                $json['msg'] = 'Select Players to qualify';
                return $json;
            }

            $event_regexp = implode('|', $sub_event);

            $lib = 'qualify_event_33_lib';

            $this->lang->load('qualifying');
            $this->load->library($lib);

            $this->$lib->qualify($event_id,$players,$event_regexp);
        }

        if ($this->$lib->qualified())
        {
            $json['status'] = 'success';
            $json['msg'] = $this->lang->line('3_QLF_DONE');
        }
        else
        {
            $json['msg'] = $this->lang->line('1_QLF_FAIL');
        }

        $json['data'] = $this->$lib->get_report(true);

        if (count($json['data']) > 0)
        {
            $report = '';

            foreach ($json['data'] as $key)
            {
                $line = $this->lang->line($key);

                if ($line)
                {
                    $report .= $line;
                }
            }

            if ($report != '')
            {
                $json['msg'] = $report;
            }
        }

        return $json;
    }

    /** Generic Code Start From here **/
    function _ajax_updt_slctd_ctgr_get_genric_event($event_id)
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
        /*if($player_data->player_gender==1){
            $form_data['sports_list'] = csh_event_39('type_m');
        }else{
            $form_data['sports_list'] = csh_event_39('type_w');   
        }*/
        $form_data['sports_list'] = get_sport_list_by_EventId($event_id);   
        $form_data['qualify_or_participated'] = ($qualify || $participated);        
        $form_data['p_evnt_qlfd'] = $q;
        $form_data['qualify_flag']=$qualify;

        $json['status'] = 'success';
        $json['msg'] = 'Form available';
        $json['data'] = $this->load->view('admin_activities/ajax/updt_slctd_ctgr_get_generic_event',$form_data,true);
        return $json;
    }

    function _ajax_qualify_generic_event($event_id)
    {
        $json = outp_json('frame');

        $_players = $this->input->post('param1',true);
        $players = is_array($_players) && count($_players) > 0 ? $_players : array();

        $gender = $this->input->post('param2',true);

        $sport = $this->input->post('param3',true);

        $category = $this->input->post('param4',true);

        $user_id = $this->input->post('param5',true);
        $user_id = $user_id > 0 ? $user_id : 0;

        if ( ! ($gender == 1 || $gender == 2))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }


        $players = array();
        $user_id = 0;
        $event   = '';
        $teams   = array();

        $check_for_players = false;
        $check_for_team = false;

        if ($sport=='volleyball' || $sport=='basketball' || $sport=='handball' || $sport=='football' || $sport=='hockey' || $sport=='kabaddi')
        {
            $check_for_team = true;
        }

        $sports = get_sport_db_name_array_by_EventId($event_id);
                  //array('judo','wushu','taekwondo','gymnastics');

        if ((!isset($sport)) || (!is_string($sport)) || (!in_array($sport,$sports)))
        {
            $json['msg'] = 'Select Sport to qualify';
            return $json;
        }

        $this->load->helper('cluster_sports');

        $tournaments = get_type_2_sport_categories_list_by_EventId($event_id);
                       //csh_event_25('type_2');

        if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
        {
            $json['msg'] = 'Select Tournament Category to qualify';
            return $json;
        }


        if ($check_for_team)
        {
            if (!$this->form_validation->is_natural_no_zero($user_id))
            {
                $json['msg'] = 'Select Team to qualify';
                return $json;
            }

            $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

            if (is_null($scpo_dtl))
            {
                $json['msg'] = "Team does not exists";
                return $json;
            }

            if ($scpo_dtl->status != 'final_submit')
            {
                $json['msg'] = "Final Submit is pending of Team";
                return $json;
            }

            $team_ids = (string) $scpo_dtl->team_id;
            $teams_ary = explode('|', $team_ids);
            $teams = array();

            foreach ($teams_ary as $team)
            {
                if ($team>0)
                {
                    $teams[] = $team;
                }
            }
        }

        //$sports_type_team = array('kabaddi');
        //$sports_type_indv = array('judo','wushu','wrestling','boxing','kayaking','rowing','canoeing');
        $sports_type_indv = get_sport_pattern_type_by_sport_db_name($sport);
        $sports_type_ldrb = array('taekwondo','gymnastics','weight_lifting','body_building');

       // if (in_array($sport, $sports_type_team))
        //{
            /**
             * Make Team
             * Add in Tournament
             */
           // $game_type = 'tour_add_team';
        //}


       if ($sports_type_indv==2)
        {
            /**
             * Add Players in Tournament
             */
            $game_type = 'tour_add_player';
        }
        else if (in_array($sport,$sports_type_ldrb))
        {
            /**
             * Add in Connection only
             */
            $game_type = 'tour_add_conn';
        }
        else if($check_for_team)
        {
            $game_type = 'tour_add_team';

        } else {

            return $json;
        }

        if (($game_type == 'tour_add_team') && ($user_id == 0))
        {
            $json['msg'] = 'Select Team to qualify';
            return $json;
        }

        $filtered_data = array();

        foreach ($players as $player)
        {
            if ($this->form_validation->is_natural_no_zero($player))
            {
                $filtered_data[] = $player;
            }
        }

        if (($game_type != 'tour_add_team') && (count($filtered_data) == 0))
        {
            $json['msg'] = 'Select Players to qualify';
            return $json;
        }

        if ($game_type == 'tour_add_team')
        {
            $scpo_dtl = $this->db_aipscb19->get_scpo_dtl_in_event($event_id,$user_id,'status,team_id');

            if (is_null($scpo_dtl))
            {
                $json['msg'] = "Team does not exists";
                return $json;
            }

            if ($scpo_dtl->status != 'final_submit')
            {
                $json['msg'] = "Final Submit is pending of Team";
                return $json;
            }

            $team_ids = (string) $scpo_dtl->team_id;
            $teams_ary = explode('|', $team_ids);
            $teams = array();

            foreach ($teams_ary as $team)
            {
                if ($team>0)
                {
                    $teams[] = $team;
                }
            }
        }
        else
        {
            $teams = array();
        }

        $this->load->library('qualify_lib_generic_event');

        $qualified = $this->qualify_lib_generic_event->qualify($event_id,$game_type,$sport,$gender,$category,$filtered_data,$user_id,$teams);

        if ( ! $qualified)
        {
            $json['msg'] = "Some Players were not qualified";
            $json['msg'] .= "\nTournaments might not be available";
            return $json;
        }

        $json['status'] = 'success';
        $json['msg'] = 'Selected Players qualified';
        return $json;
    }

    ///////////////////
    // something new //
    ///////////////////
}   
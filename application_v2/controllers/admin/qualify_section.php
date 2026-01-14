<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_section extends CI_Controller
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



// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// qualify(S)
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------   

    function qualify()
    {
        $event_id = ce_event_id();
        $entry_form_template = get_entry_form_template_by_event_id($event_id);

        $event_entryFormTemplate = ce_event_entryFormTemplate();

        if ($event_id)
        {   

            if($event_entryFormTemplate == 'archery_championship') {
                $method_name = '_ajax_qualify_archery_championship';
            } elseif($event_entryFormTemplate == 'badminton_championship') {
                $method_name = '_ajax_qualify_badminton_championship';
            } elseif($event_entryFormTemplate == 'shooting_aipdm_cluster') {
                $method_name = '_ajax_qualify_shooting_aipdm_cluster';
            } elseif($event_entryFormTemplate == 'band_competition') {
                $method_name = '_ajax_qualify_band_competition';
            } elseif($event_entryFormTemplate == 'golf_tournament') {
                $method_name = '_ajax_qualify_golf_event';
            } elseif($event_entryFormTemplate == 'duty_meet_competition') {
                $method_name = '_ajax_qualify_duty_meet_competition';
            }  elseif($event_entryFormTemplate == 'equestrian_championship') {
                $method_name = '_ajax_qualify_equestrian_championship';
            } else if($entry_form_template=="generic"){
                $method_name = '_ajax_qualify_generic_event';
            }

            
            if (method_exists($this, $method_name))
            {
                $outp_json = $this->$method_name($event_id);
            }
        }

        isset($outp_json) ? outp_json($outp_json) : outp_json();
    }


    // Qualify Process Of Archery Events

    function _ajax_qualify_archery_championship($event_id)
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

        $this->load->library('qualify_section/qualify_lib_archery_championship');

        $qualified = $this->qualify_lib_archery_championship->_start_qualify($event_id, $filtered_data,$tournmnt,$gender);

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

    /*** Generic Events Qualify Process **/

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


        /*$players = array();
        $user_id = 0;*/
        $event   = '';
        $teams   = array();

        $check_for_players = false;
        $check_for_team = false;

        if ($sport=='volleyball' || $sport=='cricket' || $sport=='basketball' || $sport=='handball' || $sport=='football' || $sport=='hockey' || $sport=='kabaddi' || $sport=='kho_kho' || $sport=='commando' || $category=='kumite_team_m' || $category=='kumite_team_w' || $category=='kata_team_m' || $category=='kata_team_w' || $category=='foil_team_m' || $category=='foil_team_w' || $category=='sabre_team_m' || $category=='sabre_team_w' || $category=='epee_team_m' || $category=='epee_team_w' || $category=='ganda_m' || $category=='ganda_w' || $category=='regu_m' || $category=='regu_w' || $sport=='water_polo' || $sport=='sepak_takraw' || $category=='yoga_1_artistic_pair_yoga_competition_18_35_yr_snr' || $category=='yoga_1_rhythmic_yoga_competition_18_35_yr_snr' || $category=='yoga_1_free_flow_yoga_dance_competition_18_35_yr' || $category=='yoga_2_artistic_pair_yoga_competition_18_35_yr_snr' || $category=='yoga_2_rhythmic_yoga_competition_18_35_yr_snr' || $category=='yoga_2_free_flow_yoga_dance_competition_18_35_yr' || $category=='men_team' || $category=='women_team' || $category=='team_championship' || $category=='women_team_championship' || $category=='yoga_1_artistic_pair_yoga_competition_36_55_yr_snr' || $category=='yoga_1_rhythmic_yoga_competition_36_55_yr_snr' || $category=='yoga_1_artistic_yoga_competition_18_35_yr_snr' || $category=='yoga_1_artistic_yoga_competition_36_55_yr_snr' || $category=='yoga_2_artistic_pair_yoga_competition_36_55_yr_snr' || $category=='yoga_2_rhythmic_yoga_competition_36_55_yr_snr' || $category=='yoga_2_artistic_yoga_competition_18_35_yr_snr' || $category=='yoga_2_artistic_yoga_competition_36_55_yr_snr')
        {
            $check_for_team = true;
        }

        $sports = get_sport_db_name_array_by_EventId($event_id);
        /** For athletics we will qualify players by track and field sub sports **/
        if(in_array("athletics",$sports)){

            if (($key = array_search("athletics", $sports)) !== false) {
                unset($sports[$key]);
                array_push($sports,"track","field");
            }
            
        }

        if ((!isset($sport)) || (!is_string($sport)) || (!in_array($sport,$sports)))
        {
            $json['msg'] = 'Select Sport to qualify';
            return $json;
        }

        $this->load->helper('cluster_sports');

        $tournaments = get_type_2_sport_categories_list_by_EventId($event_id);
                       
        if($check_for_team==false){

            if ((!isset($category)) || (!is_string($category)) || (!in_array($category,$tournaments)))
            {
                $json['msg'] = 'Select Tournament Category to qualify';
                return $json;
            }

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
        }else {

            $teams = array();
        }

        //$sports_type_team = array('kabaddi');
        //$sports_type_indv = array('judo','wushu','wrestling','boxing','kayaking','rowing','canoeing');
        if($sport=="track" || $sport=="field"){ $sport = "athletics";}
        $sports_type_indv = get_sport_pattern_type_by_sport_db_name($sport);
        $sports_type_ldrb = array('pencak_silat','taolu','yoga','karate','swimming','commando','cycling','shooting','taekwondo','gymnastics','weight_lifting','body_building','athletics','kayaking','rowing','canoeing','tennis');

       // if (in_array($sport, $sports_type_team))
        //{
            /**
             * Make Team
             * Add in Tournament
             */
           // $game_type = 'tour_add_team';
        //}

       if($check_for_team)
        {
            $game_type = 'tour_add_team';

        }      
        else if ($sports_type_indv==2)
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
        else {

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

        /* if ($game_type == 'tour_add_team')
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
        }*/
        
        $this->load->library('qualify_section/qualify_lib_generic_event');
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

    // Qualify Process for Badminton

    function _ajax_qualify_badminton_championship($event_id)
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

        $tournaments = get_type_2_sport_categories_list_by_EventId($event_id);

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

        $this->load->library('qualify_section/qualify_lib_badminton_championship');

        $qualified = $this->qualify_lib_badminton_championship->_start_qualify($event_id, $filtered_data,$category,$gender);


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

    // Qualify process for shooting aipdm
    function _ajax_qualify_shooting_aipdm_cluster($event_id)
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

        $tournaments = get_type_2_sport_categories_list_by_EventId($event_id);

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

        $this->load->library('qualify_section/qualify_lib_shooting_aipdm');

        $qualified = $this->qualify_lib_shooting_aipdm->_start_qualify($event_id,$filtered_data,$category,$gender);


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

    // Qualify Process for Band Event   
    function _ajax_qualify_band_competition($event_id)
    {
        $json = outp_json('frame');

        $_players = $this->input->post('param1',true);
        $players = is_array($_players) && count($_players) > 0 ? $_players : array();

        $gender = $this->input->post('param2',true);
        $category = $this->input->post('param3',true);
        $user_id = $this->input->post('param4',true);
        $user_id = $user_id > 0 ? $user_id : 0;
        $sport = "band";

        if ( ! ($gender == 1 || $gender == 2))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        $teams   = array();
        $this->load->helper('cluster_sports');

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
    
        if ($user_id == 0)
        {
            $json['msg'] = 'Select Team to qualify';
            return $json;
        }
       
        $this->load->library('qualify_section/qualify_lib_band_competition');
        $qualified = $this->qualify_lib_band_competition->_start_qualify($event_id,$sport,$gender,$category,$user_id,$teams);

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

    // Qualify process for Golf Event
    function _ajax_qualify_golf_event($event_id)
    {   
        $json = outp_json('frame');

        $players = $this->input->post('param1',true);
        $gender = $this->input->post('param2',true);
        $tournament = $this->input->post('param3',true);

        if($gender=="m"){
            $gender = 1;
        }elseif($gender=="f"){
            $gender = 2;
        }else{
            $gender=="";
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

        if ( ! ($gender == "1" || $gender == "2"))
        {
            $json['msg'] = 'Select Gender to qualify';
            return $json;
        }

        if (empty($tournament))
        {
            $json['msg'] = 'Select Tournament Category to qualify';
            return $json;
        }

        //$this->load->library('qualify_lib_event_21');

        //$qualified = $this->qualify_lib_event_21->qualify($filtered_data,$event_id);
        $this->load->library('qualify_section/qualify_lib_golf_event');
        $qualified = $this->qualify_lib_golf_event->_start_qualify($filtered_data,$event_id,$tournament,$gender);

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

    // Qualify process for Duty Meet
    function _ajax_qualify_duty_meet_competition($event_id)
    {
        $this->load->helper('cluster_sports');

        $json = outp_json('frame');
        $section = $this->input->get('section',true);

        if ($section == 'dog-squad')
        {
            $_dogs = $this->input->post('param1',true);
            $_events = $this->input->post('param2',true);

            $ref = duty_meet_event_categories_list('type_0');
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

            /*$lib = 'qualify_event_33_dog_squad_lib';
            $this->lang->load('qualifying');
            $this->load->library($lib);
            $this->$lib->qualify($event_id,$dogs,$event_regexp);*/
            $lib = 'qualify_lib_dog_squad_duty_meet_competition';
            $this->lang->load('qualifying');
            $this->load->library('qualify_section/qualify_lib_dog_squad_duty_meet_competition');
            $qualified = $this->qualify_lib_dog_squad_duty_meet_competition->_start_qualify($event_id,$dogs,$event_regexp);
        }
        else
        {
            $_players = $this->input->post('param1',true);
            $_events1 = $this->input->post('param2',true);
            $_events2 = $this->input->post('param3',true);

            $ref_events = array();

            foreach (duty_meet_event_categories_list('type_1') as $ref_k => $ref_v)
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

            /*$lib = 'qualify_event_33_lib';
            $this->lang->load('qualifying');
            $this->load->library($lib);
            $this->$lib->qualify($event_id,$players,$event_regexp);*/
            $lib = 'qualify_lib_duty_meet_competition';
            $this->lang->load('qualifying');
            $this->load->library('qualify_section/qualify_lib_duty_meet_competition');
            $qualified = $this->qualify_lib_duty_meet_competition->_start_qualify($event_id,$players,$event_regexp);
        }

        if ( ! $qualified)
        {
            $json['msg'] = $this->lang->line('1_QLF_FAIL');
        }

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('3_QLF_DONE');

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


    // Qualify process for Equestrian Event
    function _ajax_qualify_equestrian_championship($event_id)
    {
        $this->load->helper('cluster_sports');

        $json = outp_json('frame');
        $section = $this->input->get('section',true);

        if ($section == 'horses-list')
        {
            $_horses = $this->input->post('param1',true);
            /*$_events = $this->input->post('param2',true);

            $ref = duty_meet_event_categories_list('type_0');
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
            */
            $horses = array();

            if (is_array($_horses))
            {
                foreach ($_horses as $_horse)
                {
                    if ($this->form_validation->is_natural_no_zero($_horse))
                    {
                        $horses[] = $_horse;
                    }
                }
            }

            if (count($horses) == 0)
            {
                $json['msg'] = 'Select Participants to qualify';
                return $json;
            }


            $lib = 'qualify_lib_equestrian_horse_championship';
            $this->lang->load('qualifying');
            $this->load->library('qualify_section/qualify_lib_equestrian_horse_championship');
            $qualified = $this->qualify_lib_equestrian_horse_championship->_start_qualify($event_id,$horses);
        }
        else
        {
            $_players = $this->input->post('param1',true);
            $_events1 = $this->input->post('param2',true);
            $_events2 = $this->input->post('param3',true);

            $ref_events = array();

            foreach (equestrian_event_categories_list('type_1') as $ref_k => $ref_v)
            {
                $ref_data[$ref_v['s']][] = $ref_k;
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

            /*$lib = 'qualify_event_33_lib';
            $this->lang->load('qualifying');
            $this->load->library($lib);
            $this->$lib->qualify($event_id,$players,$event_regexp);*/
            $lib = 'qualify_lib_equestrian_championship';
            $this->lang->load('qualifying');
            $this->load->library('qualify_section/qualify_lib_equestrian_championship');
            $qualified = $this->qualify_lib_equestrian_championship->_start_qualify($event_id,$players,$event_regexp);
        }

        if ( ! $qualified)
        {
            $json['msg'] = $this->lang->line('1_QLF_FAIL');
        }

        $json['status'] = 'success';
        $json['msg'] = $this->lang->line('3_QLF_DONE');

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
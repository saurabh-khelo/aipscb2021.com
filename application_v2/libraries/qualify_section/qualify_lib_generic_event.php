<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_generic_event{
    private $ci;
    private $date_YmdHis = 'Y-m-d H:i:s';
    /**
     * Error Messages for Tournament Id
     * @var string
     */
    public $errors = array();

    /**
     * Inside loop We do not need to fetch 
     * same `db`.`tournament_main` data twice
     */
    private $tm_ary = array();

    /**
     * Inside loop We do not need to fetch 
     * same tournament notification data twice
     */
    private $tm_plry_n_ary = array();

    /**
     * State CPO
     */
    private $scpo_names = array();
    private $qualified = false;

    function __construct(){
        $this->ci =& get_instance();
        $this->ci->load->database();
        $this->ci->load->helpers(array('cluster_events','dynamic_sports'));
        $this->ci->load->library('qualify_generic_lib');
        $this->ci->load->model('cluster_event/qualify_model');
    }

    public function qualified()
    {
        return $this->qualified;
    }

    private function set_qualified($boolean)
    {
        $this->qualified = $boolean;
    }

    public function get_report($remove_first_key = false)
    {
        if ($remove_first_key)
        {
            array_shift($this->errors);
        }

        return $this->errors;
    }

    private function set_report($data)
    {
        $this->errors[] = $data;
    }

    function qualify($event_id,$game_type,$sport,$gender,$tournament,$players,$user_id,$teams)
    { 
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $qualify = false;

        if ($game_type == 'tour_add_player')
        {
            
            $sports_type_indv = get_sport_pattern_type_by_sport_db_name($sport);
            if ($sports_type_indv==2)
            {
                $qualify = $this->do_qualify_multiple($event_id,$sport,$gender,$tournament,$players);
            }
        }
        else if ($game_type == 'tour_add_conn')
        {   
            $sports_type_ldrb = array('taekwondo','gymnastics','weight_lifting','body_building','athletics','kayaking','rowing','canoeing','tennis');
            if ($sport == 'gymnastics')
            {   
                $qualify = $this->do_qualify_single($event_id,$sport,$gender,$tournament,$players);
            } else if (in_array($sport, $sports_type_ldrb))
            {   
                $qualify = $this->do_qualify_multiple($event_id,$sport,$gender,$tournament,$players);
            }
            
        } else if($game_type == 'tour_add_team'){
            $get_sport_id = get_single_sport_type_details($event_id,$sport);

            if($sport=="yoga"){

                $filters = get_type_1_sport_categories_list_by_EventId($event_id);
                if ($filters[$tournament]['tgm'] === 'T')
                {
                    if ($filters[$tournament]['tgn'] == 3)
                    {
                        $append_in_team = true;
                        $team_gender_mix = true;
                        $sport_id = $get_sport_id->sport_id;
                    }
                    else
                    {
                        $append_in_team = false;
                        $team_gender_mix = false;
                        $sport_id = $get_sport_id->sport_id;
                    }

                    /*$this->do_qualify_team($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams, $append_in_team, $team_gender_mix);*/
                }

            } else if($sport=="karate" || $sport=="fencing" || $sport=="pencak_silat" || $sport=="water_polo" || $sport=="sepak_takraw" || $sport=="table_tennis" || $sport=="tennis" ){
                $sport_id = $get_sport_id->sport_id; $team_gender_mix = false; $append_in_team = false;
            } else {
                $tournament = 'cluster_'.$sport.'_'.$event_id; $sport_id = $get_sport_id->sport_id; $team_gender_mix = false; $append_in_team = false;
            }
              $qualify = $this->do_qualify_team($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams,  $append_in_team, $team_gender_mix);

        }

        log_message('error', "\n\n ".print_r($this->errors,1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");

        return $qualify;
    }

    ////////////////
    // processing //
    ////////////////

    function do_qualify_multiple($event_id,$sport,$gender,$tournament,$players)
    {  
        log_message("error",__line__);
        log_message("error",print_r(func_get_args(),1));
        $boolean = false;
        $tm_data        = $this->get_available_tm_id($event_id,$tournament,$gender);
        $tm_id          = $tm_data['tm'];
        $tm_owner_id    = $tm_data['to'];
        $aipscb_user_id = ch_cluster_master_id();

        if ( ! $tm_id)
        {
            log_message("error",__line__.'_ID_MISSING_TM');
        }
        else if ( ! $tm_owner_id)
        {
            log_message("error",__line__.'_ID_MISSING_TM_OWNER');
        }
        else if ( ! $aipscb_user_id)
        {
            log_message("error",__line__.'_ID_MISSING_AIPSCB');
        }
        else
        {
            $tournament_catg = get_type_1_sport_categories_list_by_EventId($event_id); //csh_event_25('type_1');

            if (array_key_exists($tournament,$tournament_catg))
            {
                $tm_sport_id = $tournament_catg[$tournament]['s_i'];

                $filter_categories_from = get_type_2_sport_categories_list_by_EventId($event_id);//csh_event_25('type_2');
                /*** For Table tennis, Lawn Tennis single and double categories player qualify and some categories of swimming sport ***/

                $swimming_sports_mixed_categories = array(
                'swimming_mixed_relay_free_style_4x50_mtr_m',
                'swimming_mixed_relay_medley_4x50_mtr_m',
                'swimming_mixed_relay_free_style_4x50_mtr_w',
                'swimming_mixed_relay_medley_4x50_mtr_w',
                'swimming_mixed_relay_free_style_4x50_mtr_reserve_m',
                'swimming_mixed_relay_medley_4x50_mtr_reserve_m',
                'swimming_mixed_relay_free_style_4x50_mtr_reserve_w',
                'swimming_mixed_relay_medley_4x50_mtr_reserve_w');

                if($tm_sport_id==3 || $tm_sport_id==4 || ($tm_sport_id==26 && in_array($tournament,$swimming_sports_mixed_categories))){

                    $boolean = $this->ci->qualify_generic_lib->do_qualify_individual_double_or_mixed($event_id,$tm_id,$tm_owner_id,$tm_sport_id,$aipscb_user_id,$players,$tournament,$gender,$filter_categories_from);

                }else{

                    $boolean = $this->ci->qualify_generic_lib->do_qualify_individual_single($event_id,$tm_id,$tm_owner_id,$tm_sport_id,$aipscb_user_id,$players,$tournament,$gender,$filter_categories_from);
                }
                
                return $boolean;
            }
            else
            {
                log_message("error",__line__.'_CATEGORY_UNKNOWN');
            }
        }

        

        log_message("error",__line__.($boolean?'true':'false'));

        return $boolean;
    }

    function do_qualify_single($event_id,$sport,$gender,$tournament,$players)
    {
        log_message("error",__line__);
        log_message("error",print_r(func_get_args(),1));
        $boolean = false;
        $tm_data        = $this->get_available_tm_id($event_id,$tournament,$gender);
        $tm_id          = $tm_data['tm'];
        $tm_owner_id    = $tm_data['to'];
        $aipscb_user_id = ch_cluster_master_id();

        if ( ! $tm_id)
        {
            log_message("error",__line__.'_ID_MISSING_TM');
        }
        else if ( ! $tm_owner_id)
        {
            log_message("error",__line__.'_ID_MISSING_TM_OWNER');
        }
        else if ( ! $aipscb_user_id)
        {
            log_message("error",__line__.'_ID_MISSING_AIPSCB');
        }
        else
        {
            $tournament_catg = get_type_1_sport_categories_list_by_EventId($event_id); //csh_event_25('type_1');

            if (array_key_exists($tournament,$tournament_catg))
            {
                $tm_sport_id = $tournament_catg[$tournament]['s_i'];

                $filter_categories_from = get_type_2_sport_categories_list_by_EventId($event_id);//csh_event_25('type_2');

                $boolean = $this->ci->qualify_generic_lib->do_qualify_individual_single($event_id,$tm_id,$tm_owner_id,$tm_sport_id,$aipscb_user_id,$players,$tournament,$gender,$filter_categories_from);
            }
            else
            {
                log_message("error",__line__.'_CATEGORY_UNKNOWN');
            }
        }

        

        log_message("error",__line__.($boolean?'true':'false'));

        return $boolean;
    }

    private function do_qualify_team($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams,  $append_in_team, $team_gender_mix)
    { 
       
        $this->set_report(func_get_args());

        $player_list    = $this->ci->qualify_model->get_events_players_with_selected_tournament_gender($event_id,array(),$tournament,$gender,$user_id);
        $continue       = $player_list['qualify'];

        $tm_data        = $this->get_available_tm_id($event_id, $tournament, $gender);
        $tm_id          = $tm_data['tm'];
        $tm_owner_id    = $tm_data['to'];
        $aipscb_user_id = ch_cluster_master_id();

        if ( ! $continue)
        {
            $this->set_report('1_PLAYERS_0');
        }
        else if ( ! $tm_id)
        {
            $this->set_report('1_ID_MISSING_TM');
        }
        else if ( ! $tm_owner_id)
        {
            $this->set_report('1_ID_MISSING_TM_OWNER');
        }
        else if ( ! $aipscb_user_id)
        {
            $this->set_report('1_ID_MISSING_AIPSCB');
        }
        else if ( ! ($this->ci->qualify_model->_is_tm_owner_of_tm_id($tm_owner_id,$tm_id)))
        {    
            $this->set_report('1_ID_MISMATCH_TM_OWNER_AND_TM');
        }
        else
        {
            $team_available = false;
            $teams_data     = $this->ci->qualify_model->get_ei_team_main_details_bulk($teams);

            if ($sport == 'yoga')
            {
                $team_name = $this->team_name($user_id,$sport,$tournament,$event_id);
                $_gender   = $team_gender_mix ? 3 : $gender;

                foreach ($teams_data as $each_team)
                {
                    if ($each_team->user_id == $user_id && $each_team->team_sport_id == $sport_id && $each_team->team_gender == $_gender && $each_team->team_name == $team_name)
                    {
                        $available_team = $each_team->team_id;
                        $is_direct = $each_team->is_direct;
                        $team_available = true;
                        break;
                    }
                }
            }
            else
            {   $team_name = $this->team_name($user_id,$sport,$tournament,$event_id);
                foreach ($teams_data as $each_team)
                {  
                    if ($each_team->user_id == $user_id && $each_team->team_sport_id == $sport_id && $each_team->team_gender == $gender && $each_team->team_name == $team_name)
                    {   
                        $available_team = $each_team->team_id;
                        $is_direct = $each_team->is_direct;
                        $team_available = true;
                        break;
                    }
                }
            }

            if ($team_available)
            {
                if ($append_in_team)
                {
                    $vteam_id = $available_team;

                } else if($this->ci->qualify_model->_is_team_exist_in_tm($tm_id, $available_team)){

                    log_message("error",__line__.'_TEAM_EXISTS');
                    return;

                } else{

                    $vteam_id = $available_team;

                }

                /*if($this->ci->qualify_model->_is_team_exist_in_tm($tm_id, $available_team)){

                    log_message("error",__line__.'_TEAM_EXISTS');
                    return;

                }else{

                    $vteam_id = $available_team;

                }*/

            }
            else
            {
                if ($team_gender_mix)
                {
                    $gender = 3;
                }

                $age_ctgr        = '0';
                $show_on_public  = 'yes';
                $dob             = false;
                $session_year    = $this->ci->qualify_model->event_session_year($event_id);
                $team_name       = isset($team_name) ? $team_name : $this->team_name($user_id,$sport,$tournament,$event_id);
                $vteam_id        = $this->ci->qualify_model->_create_virtual_team($team_name, $sport_id, $age_ctgr, $gender, $show_on_public, $user_id, $dob, $session_year);
                $append_in_team = false;
            }

            /**
             * 0 player_id
             * 1 player_user_id
             * 2 user_id
             * 3 player_event
             * 4 player_event_qualify
             */

            $team_players         = array();
            $to_add_in_connection = array();

            foreach ($player_list['overall'] as $player)
            {
                if ( ! in_array($player[1], $to_add_in_connection))
                {
                    $to_add_in_connection[] = $player[1];
                }

                $team_players[] = array(
                    'team_id'        => $vteam_id,
                    'player_userid'  => $player[1],
                    'user_id'        => $user_id,
                    'team_is_direct' => 'yes',
                    'player_type'    => 'real',
                    'enter_datetime' => date($this->date_YmdHis)
                );
            }

            $team_type = 'direct';

            /*** Insert team players and team setup for yoga,karate,sepaktakraw and fencing and for other team sports team is creating during final submit by member ****/
            if ($sport == 'yoga' || $sport == 'fencing' || $sport == 'karate' || $sport == 'pencak_silat' || $sport == 'sepak_takraw' || $sport == 'tennis'){

                $this->ci->qualify_model->insert_team_player_user_bulk($team_players);
                $this->ci->qualify_model->team_setup($event_id,$user_id,$vteam_id);
            }

            /*** During append mixed players in yoga team skip duplicate entry in tournament_team_rel if first time insert entry**/

            if(!$append_in_team){

                $this->ci->qualify_model->_add_team_in_tournament($tm_id,$vteam_id,$sport_id,$tm_owner_id,$user_id,$team_type);
                $this->ci->qualify_model->add_in_connection($tm_owner_id,array($user_id));
            }
            
            $this->ci->qualify_model->add_in_connection($tm_owner_id,$to_add_in_connection);
            $this->ci->qualify_model->add_in_connection($aipscb_user_id,$to_add_in_connection);
            
            /**
             * $filter_event_from
             *
             * This must contain every category
             * available in tournament
             */

            $filter_event_from = $filter_categories_from = get_type_2_sport_categories_list_by_EventId($event_id);

            foreach ($player_list['overall'] as $player)
            {
                $player_qualified = $this->ci->qualify_generic_lib->player_qualified_generic($tournament,$player[3],$player[4],$filter_event_from,$event_id);
               
                $player_status = array();
                $player_status['player_event_qualify'] = $player_qualified['player_event_qualify'];
                $player_status['update_dt'] = date($this->date_YmdHis);

                if ($player_qualified['qualify'])
                {
                    $player_status['status'] = 'qualify';
                }

                $this->ci->qualify_model->update_player_status($player[0],$player_status);

            }
           
            $this->set_report(count($team_players));
            $this->set_qualified(true);
        }
        return $this->qualified();
       //log_message("error",__line__.($this->qualified()?'true':'false'));
    }

    /////////////
    // helpers //
    /////////////

    private function team_name($user_id,$sport,$event_catg,$event_id)
    {   $sport_name = get_single_sport_view_name_by_dbname($sport);
        $scpo_name = $this->ci->qualify_model->get_scpo_name($user_id);

        if ($sport != 'yoga' &&  $sport != "karate" && $sport != "fencing" && $sport != "pencak_silat" && $sport != "sepak_takraw")
        {
            return $scpo_name;
        }

        $ref_data = get_type_1_sport_categories_list_by_EventId($event_id);

        $team_name  = $scpo_name;
        $team_name .= ' ('.$sport_name.') ';
        $team_name .= $ref_data[$event_catg]['t'];

        return $team_name;
    }

    /* function get_available_tm_id($event_id,$tournament,$gender)
    {
       
        $available_tournaments = ceh_tm_list_categories_type_event($event_id);
                                 
        if (array_key_exists($tournament, $available_tournaments))
        {
            $tournament = $available_tournaments[$tournament];

            return $tournament;
        }

        return false;
    }
    */
    function get_available_tm_id($event_id,$tournament,$gender)
    {   
        //$available_tournaments = ceh_tm_list_event_39();
        $available_tournaments = ceh_tm_list_with_gender_categories_type_event($event_id);
        if (array_key_exists($tournament, $available_tournaments) && array_key_exists($gender, $available_tournaments[$tournament]))
        {
            $tournament = $available_tournaments[$tournament][$gender];
            return $tournament;
        }

        return false;
    }

    function get_all_available_tm_id($event_id)
    {
        $tm_id = array();
        $all_tournament_list = ceh_tm_list_categories_type_event($event_id);
        if(!empty($all_tournament_list)){

            foreach ($all_tournament_list as $key => $value) {
                if(!empty($value['tm'])){

                    $tm_id[] = $value['tm'];
                }
            
            }

        }
       
        return $tm_id;
    }

}

<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_band_competition{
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

    function _start_qualify($event_id,$sport,$gender,$tournament,$user_id,$teams)
    { 
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $qualify = false;
        $get_sport_id = get_single_sport_type_details($event_id,$sport);

        $sport_id = $get_sport_id->sport_id;
        $qualify = $this->do_qualify($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams);

        log_message('error', "\n\n ".print_r($this->errors,1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");

        return $qualify;
    }

    ////////////////
    // processing //
    ////////////////

    private function do_qualify($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams)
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
            /** create team slug with gender **/
            if($gender==1){$tournament_slug = $tournament.'_m';}else{$tournament_slug = $tournament.'_w';}
            /** end create team slug with gender **/
            $team_name = $this->team_name($user_id,$sport,$tournament_slug,$event_id);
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
          

            if ($team_available)
            {
                if($this->ci->qualify_model->_is_team_exist_in_tm($tm_id, $available_team)){

                    log_message("error",__line__.'_TEAM_EXISTS');
                    return;

                } else{

                    $vteam_id = $available_team;

                }

            }
            else
            {  
                $age_ctgr        = '0';
                $show_on_public  = 'yes';
                $dob             = false;
                $session_year    = $this->ci->qualify_model->event_session_year($event_id);
                $team_name       = isset($team_name) ? $team_name : $this->team_name($user_id,$sport,$tournament_slug,$event_id);
                $vteam_id        = $this->ci->qualify_model->_create_virtual_team($team_name, $sport_id, $age_ctgr, $gender, $show_on_public, $user_id, $dob, $session_year);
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

            /*** Insert team players and team setup for band for other team sports team is creating during final submit by member ****/
            
            $this->ci->qualify_model->insert_team_player_user_bulk($team_players);
            $this->ci->qualify_model->team_setup($event_id,$user_id,$vteam_id);
           
            $this->ci->qualify_model->_add_team_in_tournament($tm_id,$vteam_id,$sport_id,$tm_owner_id,$user_id,$team_type);
            $this->ci->qualify_model->add_in_connection($tm_owner_id,$to_add_in_connection);
            $this->ci->qualify_model->add_in_connection($aipscb_user_id,$to_add_in_connection);
            $this->ci->qualify_model->add_in_connection($tm_owner_id,array($user_id));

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

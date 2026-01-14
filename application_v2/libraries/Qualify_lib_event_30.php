<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_event_30{
    private $ci;
    private $date_YmdHis = 'Y-m-d H:i:s';
    /**
     * Error Messages for Tournament Id
     * @var string
     */
    public $errors = array();
    /**
     * Status whether Qualify(ing)
     * process succeeded or failed
     * @var boolean
     */
    private $qualified = false;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->database();
        $this->ci->load->helpers(array('cluster_events','cluster_sports'));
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

    public function qualify($event_id,$sport,$gender,$players,$user_id,$event,$teams)
    {
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        if ($sport == 'volleyball')
        {
            $this->do_qualify_volleyball($event_id,$sport,$gender,$user_id,$teams);
        }

        else if ($sport == 'basketball')
        {
            $this->do_qualify_basketball($event_id,$sport,$gender,$user_id,$teams);
        }

        else if ($sport == 'handball')
        {
            $this->do_qualify_handball($event_id,$sport,$gender,$user_id,$teams);
        }

        else if ($sport == 'yoga')
        {
            $this->do_qualify_yoga($event_id,$sport,$gender,$players,$event,$user_id,$teams);
        }

        log_message('error', "\n\n ".print_r($this->get_report(),1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");
    }

    ////////////////
    // processing //
    ////////////////

    private function do_qualify_team($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams, $append_in_team, $team_gender_mix)
    {
       
        $this->set_report(func_get_args());

        $player_list    = $this->ci->qualify_model->get_events_players_with_selected_tournament_gender($event_id,array(),$tournament,$gender,$user_id);
        $continue       = $player_list['qualify'];

        $tm_data        = $this->get_available_tm_id($tournament, $gender);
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
                $team_name = $this->team_name($user_id,$sport,$tournament);
                $_gender   = $team_gender_mix ? 3 : $gender;

                foreach ($teams_data as $each_team)
                {
                    if ($each_team->user_id == $user_id && $each_team->team_sport_id == $sport_id && $each_team->team_gender == $_gender && $each_team->team_name == $team_name)
                    {
                        $available_team = $each_team->team_id;
                        $team_available = true;
                        break;
                    }
                }
            }
            else
            {
                foreach ($teams_data as $each_team)
                {
                    if ($each_team->user_id == $user_id && $each_team->team_sport_id == $sport_id && $each_team->team_gender == $gender)
                    {
                        $available_team = $each_team->team_id;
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
                }
                else
                {
                    $this->set_report('1_TEAM_EXISTS');
                    return;
                }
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
                $team_name       = isset($team_name) ? $team_name : $this->team_name($user_id,$sport,$tournament);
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

            /*
            when :
            function Qualify_model::_create_virtual_team()
            {
                $data['is_direct'] = '1'
                $this->db->insert('ei_team_main', $data)
            }
            then :
            $team_type = 'direct'
            */

            $team_type = 'direct';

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

            $filter_event_from = csh_event_30('type_2');

            foreach ($player_list['overall'] as $player)
            {
                $player_qualified = $this->ci->qualify_generic_lib->player_qualified($tournament,$player[3],$player[4],$filter_event_from);
               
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

        log_message("error",__line__.($this->qualified()?'true':'false'));
    }

    private function do_qualify_volleyball($event_id,$sport,$gender,$user_id,$teams)
    {
        $tournament = 'volleyball_cls_vb19'; $sport_id = 7; $append_in_team = false; $team_gender_mix = false;
        $this->do_qualify_team($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams, $append_in_team, $team_gender_mix);
    }

    private function do_qualify_basketball($event_id,$sport,$gender,$user_id,$teams)
    {
        $tournament = 'basketball_cls_vb19'; $sport_id = 8; $append_in_team = false; $team_gender_mix = false;
        $this->do_qualify_team($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams, $append_in_team, $team_gender_mix);
    }

    private function do_qualify_handball($event_id,$sport,$gender,$user_id,$teams)
    {
        $tournament = 'handball_cls_vb19'; $sport_id = 15; $append_in_team = false; $team_gender_mix = false;
        $this->do_qualify_team($event_id, $sport, $tournament, $sport_id, $gender, $user_id, $teams, $append_in_team, $team_gender_mix);
    }

    private function do_qualify_yoga($event_id,$sport,$gender,$players,$event,$user_id,$teams)
    {
        $this->set_report(func_get_args());

        $tm_data        = $this->get_available_tm_id($event, $gender);
        $tm_id          = $tm_data['tm'];
        $tm_owner_id    = $tm_data['to'];
        $aipscb_user_id = ch_cluster_master_id();

        if ( ! $tm_id)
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
            $filter_categories_from = csh_event_30('type_2');
            $filters = csh_event_30('type_3');
            $tm_sport_id = $filters[$event]['s_i'];

            if ($filters[$event]['tgm'] === 'I')
            {
                $boolean = $this->ci->qualify_generic_lib->do_qualify_individual_single($event_id,$tm_id,$tm_owner_id,$tm_sport_id,$aipscb_user_id,$players,$event,$gender,$filter_categories_from);

                $this->set_qualified($boolean);
            }
            else if ($filters[$event]['tgm'] === 'T')
            {
                if ($filters[$event]['tgn'] == 3)
                {
                    $append_in_team = true;
                    $team_gender_mix = true;
                }
                else
                {
                    $append_in_team = false;
                    $team_gender_mix = false;
                }

                $this->do_qualify_team($event_id, $sport, $event, $tm_sport_id, $gender, $user_id, $teams, $append_in_team, $team_gender_mix);
            }
        }

        log_message("error",__line__.($this->qualified()?'true':'false'));
    }

    /////////////
    // helpers //
    /////////////

    private function team_name($user_id,$sport,$event_catg)
    {
        $scpo_name = $this->ci->qualify_model->get_scpo_name($user_id);

        if ($sport != 'yoga')
        {
            return $scpo_name;
        }

        $ref_data = csh_event_30('type_1');

        $team_name  = $scpo_name;
        $team_name .= ' (Yoga) ';
        $team_name .= $ref_data[$event_catg];

        return $team_name;
    }

    private function get_available_tm_id($tournament,$gender)
    {
        $available_tournaments = ceh_tm_list_event_30();
       
        if ($tournament == 'volleyball_cls_vb19' || $tournament == 'basketball_cls_vb19' || $tournament == 'handball_cls_vb19')
        {
            $tournament .= '_' . $gender;
        }

        if ($available_tournaments && array_key_exists($tournament, $available_tournaments))
        {
            $tournament = $available_tournaments[$tournament];
          
            return $tournament;
        }

        return false;
    }
}

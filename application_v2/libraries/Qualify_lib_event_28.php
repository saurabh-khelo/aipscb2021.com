<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_event_28{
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

    function __construct(){
        $this->ci =& get_instance();
        $this->ci->load->database();
        $this->ci->load->helpers('cluster_events');
        $this->ci->load->model('cluster_event/qualify_model');
    }

    function qualify($event_id,$user_id,$team_id)
    {
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $qualify = $this->do_qualify($event_id,$user_id,$team_id);

        log_message('error', "\n\n ".print_r($this->errors,1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");

        return $qualify;
    }

    ////////////////
    // processing //
    ////////////////

    function do_qualify($event_id,$user_id,$team_id)
    {
        $gender = 1;
        $tm_id = $this->get_available_tm_id();

        if ( ! $tm_id)
        {
            //echo"A";
            $this->errors[] = __line__;
            $this->errors[] = "\n\n TOURNAMENT_NOT_AVAILABLE!\n\n [";
            $this->errors[] = $event_id.'|'.$user_id.'|'.$team_id."]\n\n ";
            return false;
        }

        $this->errors[$tm_id] = array();

        if ( ! array_key_exists($tm_id,$this->tm_ary))
        {
            if (is_null($data_tm = $this->ci->qualify_model->tm_get_event_tm_format_details($tm_id)))
            {   //echo "B";
                $this->errors[$tm_id][] = __line__;
                $this->errors[$tm_id][] = "\n\n TOURNAMENT_DOES_NOT_EXISTS \n\n [";
                $this->errors[$tm_id][] = $event_id.'|'.$user_id.'|'.$team_id."]\n\n ";
                return false;
            }

            $this->tm_ary[$tm_id] = $data_tm;
        }

        $tm_data = $this->tm_ary[$tm_id];

        // if ($tm_data->tm_publish != 'tournament_publish')
        // {   echo "C";
        //     $this->errors[$tm_id][] = __line__;
        //     $this->errors[$tm_id][] = "\n\n TOURNAMENT_PUBLISH_FALSE!\n\n [";
        //     $this->errors[$tm_id][] = $event_id.'|'.$user_id.'|'.$team_id."]\n\n ";
        //     return false;
        // }

        // if ($gender != $tm_data->tm_gender)
        // {  echo "D";
        //     $this->errors[$tm_id][] = __line__;
        //     $this->errors[$tm_id][] = "\n\n PLYR_TM_GENDER_MISMATCH!\n\n [";
        //     $this->errors[$tm_id][] = $event_id.'|'.$user_id.'|'.$team_id."]\n\n ";
        //     return false;
        // }

        // if ($tm_data->tm_game_type != 'team')
        // {
        //     $this->errors[$tm_id][] = __line__;
        //     $this->errors[$tm_id][] = "\n\n WORKS_ONLY_FOR_TOURNAMENT_GAME_TYPE_TEAM!\n\n [";
        //     $this->errors[$tm_id][] = $event_id.'|'.$user_id.'|'.$team_id."]\n\n ";
        //     return false;
        // }

        // if ($tm_data->is_position_set == 1)
        // { //echo "F";
        //     $this->errors[$tm_id][] = __line__;
        //     $this->errors[$tm_id][] = "\n\n TOURNAMENT_DRAW_CREATED_YOU_CAN_NOT_ADD_MORE_PARTICIPANTS!\n\n [";
        //     $this->errors[$tm_id][] = $event_id.'|'.$user_id.'|'.$team_id."]\n\n ";
        //     return false;
        // }

        $count_team_list = $this->ci->qualify_model->get_count_all_teams_in_tournament($tm_id);

        if ($count_team_list >= $tm_data->max_no_of_team)
        {   //echo "G";
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n ".$count_team_list."_MAX_PARTICIPANTS_".$tm_data->max_no_of_team."_FULL!\n\n [";
            $this->errors[$tm_id][] = $event_id.'|'.$user_id.'|'.$team_id."]\n\n ";
            return false;
        }

        $tm_owner_id = $tm_data->tm_owner_id;
        //comment by ravi
        if ($this->ci->qualify_model->_is_team_exist_in_tm($tm_id, $team_id))
        {   //echo"H";
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n TEAM_ADDED \n\n [";
            $this->errors[$tm_id][] = $event_id.'|'.$user_id.'|'.$team_id."]\n\n ";
            return false;
        }

        $team_details = $this->ci->qualify_model->get_ei_team_main_details($team_id);

        if ($team_details->is_direct == 1)
        {
            /*when team add direct*/
            $team_type = 'direct';
        }
        else
        {
            $team_type = 'ei_team';
        }

        $this->ci->qualify_model->_add_team_in_tournament($tm_id,$team_id,2,$tm_owner_id,$user_id,$team_type);

        $this->ci->qualify_model->update_player_status2_qualify_footabal_2019($event_id,$user_id);

        $plyrs = $this->ci->qualify_model->get_team_players_user_id($team_id);
        $aipscb_user_id = ch_cluster_master_id();
        $this->ci->qualify_model->add_in_connection($aipscb_user_id,$plyrs);// for admin
        $this->ci->qualify_model->add_in_connection($tm_owner_id,$plyrs);// for event host

        return true;
    }

    /////////////
    // helpers //
    /////////////

    function get_available_tm_id()
    {
        $tournament = ceh_tm_list_event_28();
        return ($tournament && $tournament > 0) ? $tournament : false;
    }
}

<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_event_32{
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

    function qualify($event_id,$user_id)
    {
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $qualify = $this->do_qualify($event_id,$user_id);

        log_message('error', "\n\n ".print_r($this->errors,1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");

        return $qualify;
    }

    ////////////////
    // processing //
    ////////////////

    function do_qualify_old($event_id,$user_id)
    {
        $gender = 1;
        $tm_id = $this->get_available_tm_id();

        if ( ! $tm_id)
        {
            $this->errors[] = __line__;
            $this->errors[] = "\n\n TOURNAMENT_NOT_AVAILABLE!\n\n [";
            $this->errors[] = $event_id.'|'.$user_id."]\n\n ";
            return false;
        }

        $tm_owner_id = $tm_id;

        $this->ci->qualify_model->update_player_status2_qualify2($event_id,$user_id);

        $plyrs = $this->ci->qualify_model->player_list($event_id,$user_id,'player_user_id');

        $this->ci->qualify_model->add_in_connection($tm_owner_id,$plyrs);

        $aipscb_user_id = ch_cluster_master_id();

        $this->ci->qualify_model->add_in_connection($aipscb_user_id,$plyrs);

        return true;
    }

    function do_qualify($event_id,$user_id)
    {
        $gender = 1;
        $tm_id = $this->get_available_tm_id();

        // if ( ! $tm_id)
        // {
        //     $this->errors[] = __line__;
        //     $this->errors[] = "\n\n TOURNAMENT_NOT_AVAILABLE!\n\n [";
        //     $this->errors[] = $event_id.'|'.$user_id."]\n\n ";
        //     return false;
        // }

        $tm_owner_id = $tm_id;

        $player_list = $this->ci->qualify_model->player_list_event_4($event_id,$user_id,'player_user_id');

        if ( ! array_key_exists('all', $player_list))
        {
            $this->errors[] = __line__;
            $this->errors[] = "\n\n PLAYERS_COUNT_0!\n\n [";
            $this->errors[] = $event_id.'|'.$user_id."]\n\n ";
            return false;
        }

        $sport_id        = '49';
        $age_ctgr        = '0';
        $gender          = '1';
        $show_on_public  = 'yes';
        $dob             = false;
        $session_year    = $this->ci->qualify_model->event_session_year($event_id);
        $team_players    = array();

        if (array_key_exists('brass_band', $player_list))
        {
            $team_name = $this->team_name($user_id,'brass_band');
            $vteam_id  = $this->ci->qualify_model->_create_virtual_team($team_name, $sport_id, $age_ctgr, $gender, $show_on_public, $tm_owner_id, $dob, $session_year);

            foreach ($player_list['brass_band'] as $key_bb => $player_userid_bb)
            {
                $team_players[] = array(
                    'team_id'        => $vteam_id,
                    'player_userid'  => $player_userid_bb,
                    'user_id'        => $user_id,
                    'team_is_direct' => 'yes',
                    'player_type'    => 'real',
                    'enter_datetime' => date($this->date_YmdHis)
                );
            }
        }

        if (array_key_exists('pipe_band', $player_list))
        {
            $team_name = $this->team_name($user_id,'pipe_band');
            $vteam_id  = $this->ci->qualify_model->_create_virtual_team($team_name, $sport_id, $age_ctgr, $gender, $show_on_public, $tm_owner_id, $dob, $session_year);

            foreach ($player_list['pipe_band'] as $key_pb => $player_userid_pb)
            {
                $team_players[] = array(
                    'team_id'        => $vteam_id,
                    'player_userid'  => $player_userid_pb,
                    'user_id'        => $user_id,
                    'team_is_direct' => 'yes',
                    'player_type'    => 'real',
                    'enter_datetime' => date($this->date_YmdHis)
                );
            }
        }

        if (array_key_exists('bugler', $player_list))
        {
            $team_name = $this->team_name($user_id,'bugler');
            $vteam_id  = $this->ci->qualify_model->_create_virtual_team($team_name, $sport_id, $age_ctgr, $gender, $show_on_public, $tm_owner_id, $dob, $session_year);

            foreach ($player_list['bugler'] as $key_b => $player_userid_b)
            {
                $team_players[] = array(
                    'team_id'        => $vteam_id,
                    'player_userid'  => $player_userid_b,
                    'user_id'        => $user_id,
                    'team_is_direct' => 'yes',
                    'player_type'    => 'real',
                    'enter_datetime' => date($this->date_YmdHis)
                );
            }
        }

        if (count($team_players)==0)
        {
            $this->errors[] = __line__;
            $this->errors[] = "\n\n TEAM_PLAYERS_COUNT_0!\n\n [";
            $this->errors[] = $event_id.'|'.$user_id."]\n\n ";
            return false;
        }

        $this->ci->qualify_model->insert_team_player_user_bulk($team_players);

        $plyrs = $player_list['all'];

        $this->ci->qualify_model->add_in_connection($tm_owner_id,$plyrs);

        $aipscb_user_id = ch_cluster_master_id();

        $this->ci->qualify_model->add_in_connection($aipscb_user_id,$plyrs);

        $this->ci->qualify_model->update_player_status2_qualify2($event_id,$user_id);

        return true;
    }

    /////////////
    // helpers //
    /////////////

    function get_available_tm_id()
    {
        $tournament = ceh_tm_list_event_32();
        return ($tournament && $tournament > 0) ? $tournament : false;
    }

    function team_name($user_id,$band_type)
    {
        $type_of_band = array();
        $type_of_band['brass_band'] = 'Brass Band';
        $type_of_band['pipe_band']  = 'Pipe Band';
        $type_of_band['bugler']     = 'Buglers';
        $scpo_name = $this->ci->qualify_model->get_scpo_name($user_id);
        $band_name = $type_of_band[$band_type];
        $team_name = $scpo_name .' ('. $band_name .')';

        return $team_name;
    }
}

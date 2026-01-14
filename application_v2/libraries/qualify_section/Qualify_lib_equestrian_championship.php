<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_equestrian_championship{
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

    public function _start_qualify($event_id,$players,$event)
    {
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $this->set_report(func_get_args());

        $gender = array(1,2);

        $player_list    = $this->ci->qualify_model->get_events_players_with_selected_tournament_gender($event_id,$players,$event,$gender);
        $continue       = $player_list['qualify'];

        $tm_owner_id    = $this->get_available_tm_id($event_id);
        $aipscb_user_id = ch_cluster_master_id();

        if ( ! $continue)
        {
            $this->set_report('1_PLAYERS_0');
        }
        else if ( ! $tm_owner_id)
        {
            $this->set_report('1_ID_MISSING_TM_OWNER');
        }
        else if ( ! $aipscb_user_id)
        {
            $this->set_report('1_ID_MISSING_AIPSCB');
        }
        else
        {
            /**
             * 0 player_id
             * 1 player_user_id
             * 2 user_id
             * 3 player_event
             * 4 player_event_qualify
             */

            $to_add_in_connection = array();

            foreach ($player_list['overall'] as $player)
            {
                if ( ! in_array($player[1], $to_add_in_connection))
                {
                    $to_add_in_connection[] = $player[1];
                }
            }

            $this->ci->qualify_model->add_in_connection($tm_owner_id,$to_add_in_connection);
            $this->ci->qualify_model->add_in_connection($aipscb_user_id,$to_add_in_connection);

            /**
             * $filter_event_from
             *
             * This must contain every category
             * available in tournament
             */

            $filter_event_from = equestrian_event_categories_list('type_2');

            foreach ($player_list['overall'] as $player)
            {
                $player_qualified = $this->ci->qualify_generic_lib->player_qualified($event,$player[3],$player[4],$filter_event_from);
                $player_status = array();
                $player_status['player_event_qualify'] = $player_qualified['player_event_qualify'];
                $player_status['update_dt'] = date($this->date_YmdHis);

                if ($player_qualified['qualify'])
                {
                    $player_status['status'] = 'qualify';
                }

                $this->ci->qualify_model->update_player_status($player[0],$player_status);
            }

            $this->set_qualified(true);
        }

        log_message("error", "\n\n ".($this->qualified()?'q_true':'q_false')."\n\n ");
        log_message('error', "\n\n ".print_r($this->get_report(),1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");
    }

    private function get_available_tm_id($event_id)
    {
        $assigned_host = tm_list_equestrian_event();

        if ($assigned_host)
        {
            if ($assigned_host == 'default')
            {
                $host_assigned = $this->ci->qualify_model->get_assigned_event_org($event_id);

                if ( ! is_null($host_assigned))
                {
                    return $host_assigned;
                }
            }
            else
            {
                return $assigned_host;
            }
        }

        return false;
    }
}

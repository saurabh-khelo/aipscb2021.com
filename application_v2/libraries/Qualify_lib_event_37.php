<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_event_37{
    private $ci;
    private $date_YmdHis = 'Y-m-d H:i:s';

    /**
     * Error Messages for Tournament Id
     * @var string
     */
    public $errors = array();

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

    function do_qualify($event_id,$user_id)
    {
        $tm_owner_id = ceh_tm_list_event_37();

        if ((!$tm_owner_id) || ($tm_owner_id < 1))
        {
            $this->errors[] = __line__;
            $this->errors[] = "\n\n TOURNAMENT_OWNER_NOT_AVAILABLE!\n\n [";
            $this->errors[] = $event_id.'|'.$user_id."]\n\n ";
            return false;
        }

        $aipscb_user_id = ch_cluster_master_id();

        $player_list = $this->ci->qualify_model->player_list_ie_draft($event_id,$user_id);

        if (count($player_list) == 0)
        {
            $this->errors[] = __line__;
            $this->errors[] = "\n\n 0_PLAYERS!\n\n [";
            $this->errors[] = $event_id.'|'.$user_id."]\n\n ";
            return false;
        }

        $this->ci->qualify_model->add_in_connection($tm_owner_id,$player_list);

        $this->ci->qualify_model->add_in_connection($aipscb_user_id,$player_list);

        $this->ci->qualify_model->update_player_status2_qualify2($event_id,$user_id);

        return true;
    }

    /////////////
    // helpers //
    /////////////

}

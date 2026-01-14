<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_equestrian_horse_championship{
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

    public function _start_qualify($event_id,$horses_list)
    {  
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $this->set_report(func_get_args());

        /*$gender    = array(1,2);
        $dogs_list = $this->ci->qualify_model->get_dogs_with_selected_event_gender($event_id,$dogs,$event,$gender);
        $continue  = $dogs_list['qualify'];*/

        if (empty($horses_list))
        {
            $this->set_report('1_PRTCPNT_0');
        }
        else
        {
            /**
             *
             * 0 squad_id
             * 1 user_id
             * 2 horse_events
             * 3 horse_events_qualify
             *
             * $filter_event_from   [Must contain every category
             *                       available in event]
             */

            /*$filter_event_from = duty_meet_event_categories_list('type_3');*/
            
            foreach ($horses_list as $horses)
            {
                /* $_qualified = $this->ci->qualify_generic_lib->player_qualified($event,$horses[2],$horses[3],$filter_event_from);

                $_status = array();
                $_status['horse_events_qualify'] = $_qualified['player_event_qualify'];
                

                if ($_qualified['qualify'])
                {
                    $_status['status'] = 'qualify';
                } */

                $_status['dt_update'] = date($this->date_YmdHis);

                $_status['status'] = 'qualify';

                $this->ci->qualify_model->update_horse_status($horses,$_status);
            }

            $this->set_qualified(true);
        }

        log_message("error", "\n\n ".($this->qualified()?'q_true':'q_false')."\n\n ");
        log_message('error', "\n\n ".print_r($this->get_report(),1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");
    }
}

<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_event_25{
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

    function __construct(){
        $this->ci =& get_instance();
        $this->ci->load->database();
        $this->ci->load->helpers(array('cluster_events','cluster_sports'));
        $this->ci->load->library('qualify_generic_lib');
        $this->ci->load->model('cluster_event/qualify_model');
    }

    function qualify($game_type,$sport,$gender,$tournament,$players,$user_id,$teams)
    {
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $qualify = false;

      
         if ($game_type == 'tour_add_player')
        {
            if ($sport == 'judo')
            {
                $qualify = $this->do_qualify_judo($sport,$gender,$tournament,$players);
            }
            else if ($sport == 'wushu')
            {
                $qualify = $this->do_qualify_wushu($sport,$gender,$tournament,$players);
            }
        }
        else if ($game_type == 'tour_add_conn')
        {
            if ($sport == 'taekwondo')
            {
                $qualify = $this->do_qualify_taekwondo($sport,$gender,$tournament,$players);
            }
            else if ($sport == 'gymnastics')
            {
                $qualify = $this->do_qualify_gymnastics($sport,$gender,$tournament,$players);
            }
        }

        log_message('error', "\n\n ".print_r($this->errors,1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");

        return $qualify;
    }

    ////////////////
    // processing //
    ////////////////

    function do_qualify_judo($sport,$gender,$tournament,$players)
    {
        log_message("error",__line__);
        log_message("error",print_r(func_get_args(),1));
        $boolean = false;
        $event_id       = 25;
        $tm_data        = $this->get_available_tm_id($tournament,$gender);
       // echo">>>>>";
       // print_r($tm_data);die;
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
            $tournament_catg = csh_event_25('type_1');

            if (array_key_exists($tournament,$tournament_catg))
            {
                $tm_sport_id = $tournament_catg[$tournament]['s_i'];

                $filter_categories_from = csh_event_25('type_2');

                $boolean = $this->ci->qualify_generic_lib->do_qualify_individual_single($event_id,$tm_id,$tm_owner_id,$tm_sport_id,$aipscb_user_id,$players,$tournament,$gender,$filter_categories_from);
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

    function do_qualify_taekwondo($sport,$gender,$tournament,$players)
    {
     
        return $this->do_qualify_judo($sport,$gender,$tournament,$players);
        // log_message("error",__line__);
        // log_message("error",print_r(func_get_args(),1));
        // $boolean = false;
        // $event_id = 25;
        // $player_list = $this->ci->qualify_model->get_events_players_with_selected_tournament_gender($event_id,$players,$tournament,$gender);
        // $continue = $player_list['qualify'];

        // $tm_data = $this->get_available_tm_id($tournament,$gender);
        // $tm_owner_id = $tm_data['to'];
        // $aipscb_user_id = ch_cluster_master_id();

        // if ( ! $continue)
        // {
        //     log_message("error",__line__.'_0_PLAYERS');
        // }
        // else if ( ! $tm_owner_id)
        // {
        //     log_message("error",__line__.'_ID_MISSING_TM_OWNER');
        // }
        // else if ( ! $aipscb_user_id)
        // {
        //     log_message("error",__line__.'_ID_MISSING_AIPSCB');
        // }
        // else
        // {
        //     $filter_event_from = csh_event_25('type_2');
        //     $to_add_in_connection = array();

        //     /**
        //      * 0 player_id
        //      * 1 player_user_id
        //      * 2 user_id
        //      * 3 player_event
        //      * 4 player_event_qualify
        //      */
  
        //     foreach ($player_list['overall'] as $player)
        //     {
        //         $player_qualified = $this->ci->qualify_generic_lib->player_qualified($tournament,$player[3],$player[4],$filter_event_from);
        //         $player_status = array();
        //         $player_status['player_event_qualify'] = $player_qualified['player_event_qualify'];
        //         $player_status['update_dt'] = date($this->date_YmdHis);

        //         if ($player_qualified['qualify'])
        //         {
        //             $player_status['status'] = 'qualify';
        //         }

        //         $this->ci->qualify_model->update_player_status($player[0],$player_status);

        //         if ( ! in_array($player[1], $to_add_in_connection))
        //         {
        //             $to_add_in_connection[] = $player[1];
        //         }
        //     }

        //     $this->ci->qualify_model->add_in_connection($tm_owner_id,$to_add_in_connection);
        //     $this->ci->qualify_model->add_in_connection($aipscb_user_id,$to_add_in_connection);

        //     $boolean = true;
        // }

       

        // log_message("error",__line__.($boolean?'true':'false'));

        // return $boolean;
    }

    function do_qualify_wushu($sport,$gender,$tournament,$players)
    {
        return $this->do_qualify_judo($sport,$gender,$tournament,$players);
    }
    /////////////
    // helpers //
    /////////////
    function get_available_tm_id($tournament,$gender)
    {
        // if ($tournament == 'kabaddi_cls_w18')
        // {
        //     $tournament = 'kabaddi_cls_w18_' . $gender;
        // }

        $available_tournaments = ceh_tm_list_event_25();

        if (array_key_exists($tournament, $available_tournaments))
        {
            $tournament = $available_tournaments[$tournament];

            return $tournament;
        }

        return false;
    }
    function do_qualify_gymnastics($sport,$gender,$tournament,$players)
    {
        log_message("error",__line__);
        log_message("error",print_r(func_get_args(),1));
        $boolean = false;
        $event_id       = 25;
        $tm_data        = $this->get_available_tm_id($tournament,$gender);
        $tm_id          = $tm_data['tm'];
        $tm_owner_id    = $tm_data['to'];
        $aipscb_user_id = ch_cluster_master_id();
        //echo $tm_id;
        if ( ! $tm_id)
        {
            //echo "A";
            log_message("error",__line__.'_ID_MISSING_TM');
        }
        else if ( ! $tm_owner_id)
        {   
            //echo "B";
            log_message("error",__line__.'_ID_MISSING_TM_OWNER');
        }
        else if ( ! $aipscb_user_id)
        {
            //echo "C";
            log_message("error",__line__.'_ID_MISSING_AIPSCB');
        }
        else
        {
            //echo "D";
            $tournament_catg = csh_event_25('type_1');

            if (array_key_exists($tournament,$tournament_catg))
            {
                $tm_sport_id = $tournament_catg[$tournament]['s_i'];
                $filter_categories_from = csh_event_25('type_2');                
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


}

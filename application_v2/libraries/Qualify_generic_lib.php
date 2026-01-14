<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_generic_lib{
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

    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->database();
        $this->ci->load->helpers('cluster_events');
        $this->ci->load->model('cluster_event/qualify_model');
    }

    function do_qualify_individual_single($event_id,$tm_id,$tm_owner_id,$tm_sport_id,$aipscb_user_id,$players,$tournament_catg,$gender,$filter_categories_from)
    {
        $player_list = $this->ci->qualify_model->get_events_players_with_selected_tournament_gender($event_id,$players,$tournament_catg,$gender);
        $continue    = $player_list['qualify'];

        if ( ! $continue)
        {
            log_message("error",__line__.'_0_PLAYERS');
            return false;
        }

        if (is_null($tm_data = $this->ci->qualify_model->tm_get_event_tm_format_details($tm_id)))
        {
            log_message("error",__line__.'_TOURNAMENT_DOES_NOT_EXISTS_');
            return false;
        }

        if ($tm_data->tm_game_type != 'in_single')
        {
            log_message("error",__line__.'_WORKS_ONLY_FOR_TOURNAMENT_WITH_SINGLE_GAME_TYPE_');
            return false;
        }

        if ($tm_data->tm_sport_id != $tm_sport_id)
        {
            log_message("error",__line__.'_TOURNAMENT_SPORT_ID_MISMATCH_');
            return false;
        }

        if ($tm_data->tm_gender != $gender)
        {
            log_message("error",__line__.'_PLYR_TM_GENDER_MISMATCH_');
            return false;
        }

        if ($tm_data->is_position_set == 1)
        {
            log_message("error",__line__.'_TOURNAMENT_DRAW_CREATED_YOU_CAN_NOT_ADD_MORE_PLAYERS_');
            return false;
        }

        /**
         * 0 player_id
         * 1 player_user_id
         * 2 user_id
         * 3 player_event
         * 4 player_event_qualify
         */

        $to_add_in_connection = array();

        $this->ci->qualify_model->set_tm_notification_id(array($tm_id),$this->tm_plry_n_ary);

        foreach ($player_list['overall'] as $player)
        {
            log_message("error",print_r($player,1));

            if ($tm_data->tm_main_format == 9)
            {
                $count_tm_player_list = $this->ci->qualify_model->get_count_all_player_in_leaderboard_based_tournament($tm_id);
            }
            else if ($tm_data->tm_main_format == 7)
            {
                $count_tm_player_list = $this->ci->qualify_model->get_count_player_in_judgement_base_tournament($tm_id);
            }
            else if ($tm_data->tm_main_format == 5)
            {
                $count_tm_player_list = $this->ci->qualify_model->get_count_player_in_timebase_tournament($tm_id);
            }
            else
            {
                $count_tm_player_list = $this->ci->qualify_model->get_count_player_in_tournament($tm_id);
            }

            if ($count_tm_player_list >= $tm_data->max_no_of_team)
            {
                log_message("error",__line__.'_'.$count_tm_player_list."_MAX_PLAYERS_FULL_".$tm_data->max_no_of_team.'_');
                break;
            }

            $player_id            = $player[0];
            $player_user_id       = $player[1];
            $user_id              = $player[2];
            $player_event         = $player[3];
            $player_event_qualify = $player[4];

            if ( ! is_null($this->ci->qualify_model->tm_notification($tm_id,$player_user_id,$tm_owner_id,$this->tm_plry_n_ary)))
            {
                log_message("error",__line__.'_NOTIFICATION_WAS_SENT_ALREADY_');
                continue;
            }

            if ( ! is_null($this->ci->qualify_model->check_player_exists_in_tournament($tm_id, $player_user_id, $tm_owner_id)))
            {
                log_message("error",__line__.'_COULD_NOT_QUALIFY_ADDED_ALREADY_');
                continue;
            }

            $ary_tournament_pgroup_main = array(
                'group_name'  => 'group_pid_' . $player_user_id,
                'tm_id'       => $tm_id,
                'tm_user_id'  => $tm_owner_id,
                'tm_owner_id' => $tm_owner_id,
                'group_type'  => 'real'
            );

            $group_id = $this->ci->qualify_model->entry_tournament_pgroup_main($ary_tournament_pgroup_main);

            if ( ! $group_id)
            {
                log_message("error",__line__.'_COULD_NOT_CREATE_GROUP_ID_');
                continue;
            }

            $team_name = $this->ci->qualify_model->state_cpo_name($user_id,$this->scpo_names);

            $ary_tournament_pgroup_rel = array(
                'tm_id'       => $tm_id,
                'group_id'    => $group_id,
                'tm_sport_id' => $tm_data->tm_sport_id,
                'tm_user_id'  => $tm_owner_id,
                'tm_owner_id' => $tm_owner_id,
                'group_type'  => 'real'
            );

            $tm_pgroup_id = $this->ci->qualify_model->entry_tournament_pgroup_rel($ary_tournament_pgroup_rel);

            if ($tm_pgroup_id)
            {
                $ary_tournament_group_player_rel = array(
                    'tm_id'        => $tm_id,
                    'player_id'    => $player_user_id,
                    'group_id'     => $group_id,
                    'tm_user_id'   => $tm_owner_id,
                    'tm_owner_id'  => $tm_owner_id,
                    'tm_pgroup_id' => $tm_pgroup_id,
                    'vwteamname'   => $team_name
                );
                $this->ci->qualify_model->entry_tournament_group_player_rel($ary_tournament_group_player_rel);
            }

            if ($tm_data->tm_main_format == 9)
            {
                if (is_null($this->ci->qualify_model->check_player_already_add_in_tournament_leaderboard_based($tm_id, $player_user_id, $tm_owner_id)))
                {
                    $ary_tournament_leaderboard_based_participant_list = array(
                        'ptype'       => 'ind',
                        'tm_id'       => $tm_id,
                        'p_userid'    => $player_user_id,
                        'tm_user_id'  => $tm_owner_id,
                        'tm_owner_id' => $tm_owner_id,
                        'team_id'     => $user_id,
                        'team_name'   => $team_name,
                        'is_team'     => '1'
                    );
                    $this->ci->qualify_model->entry_tournament_leaderboard_based_participant_list($ary_tournament_leaderboard_based_participant_list);
                }
            }
            else if ($tm_data->tm_main_format == 7)
            {
                if (is_null($this->ci->qualify_model->check_player_exists_in_tournament_judgement_base($tm_id,$player_user_id,$tm_owner_id)))
                {
                    $ary_tournament_judgment_based_participant_list = array(
                        'ptype'          => 'group',
                        'p_userid'       => $player_user_id,
                        'is_team'        => '1',
                        'team_id'        => $user_id,
                        'team_name'      => $team_name,
                        'tm_id'          => $tm_id,
                        'tm_owner_id'    => $tm_owner_id,
                        'tm_user_id'     => $tm_owner_id,
                        'allow_for_play' => '0'
                    );
                    $this->ci->qualify_model->entry_tournament_judgment_based_participant_list($ary_tournament_judgment_based_participant_list);
                }
            }
            else if ($tm_data->tm_main_format == 5)
            {
                if (is_null($this->ci->qualify_model->check_player_exists_in_tournament_timebase($tm_id,$player_user_id,$tm_owner_id)))
                {
                    $ary_tournament_timebase_participant_list = array(
                        'ptype'       => 'ind',
                        'tm_id'       => $tm_id,
                        'p_userid'    => $player_user_id,
                        'tm_user_id'  => $tm_owner_id,
                        'tm_owner_id' => $tm_owner_id,
                        'round_no'    => 1
                    );
                    $this->ci->qualify_model->entry_tournament_timebase_participant_list($ary_tournament_timebase_participant_list);
                }
            }

            /*
            Notify Player that he/she is
            "Successfully listed in tournament { Tournament Name }"
            */

            if (array_key_exists($tm_id,$this->tm_plry_n_ary))
            {
                $notification_id = $this->tm_plry_n_ary[$tm_id];
            }
            else
            {
                $ary_tournament_notification_main = array(
                    'initiator_id'        => $tm_owner_id,
                    'object_type'         => 'tournament_indv_invite',
                    'object_id'           => $tm_id,
                    'create_datetime'     => date($this->date_YmdHis),
                    'create_datetime_gmt' => gm_to_local_datetime(date($this->date_YmdHis), 'UTC'),
                    'notification_for'    => 'tournament_invite'
                );

                $notification_id = $this->ci->qualify_model->entry_tournament_notification_main($ary_tournament_notification_main);

                if ( ! array_key_exists($tm_id,$this->tm_plry_n_ary))
                {
                    $this->tm_plry_n_ary[$tm_id] = $notification_id;
                }
            }

            if ($notification_id)
            {
                $ary_tournament_notification_data = array(
                    'notification_id'          => $notification_id,
                    'actor_user_id'            => $tm_owner_id,
                    'subject_user_id'          => $player_user_id,
                    'actor_reminder_status'    => 0,
                    'subject_reminder_status'  => 0,
                    'subject_nit'              => 'info'
                );

                $data_id = $this->ci->qualify_model->entry_tournament_notification_data($ary_tournament_notification_data);

                if ($data_id)
                {
                    $ary_tournament_notification_schedule_reminder = array(
                        'reminder_schedule_status' => 'request',
                        'reminder_schedule_type'   => 'update',
                        'data_id'                  => $data_id
                    );
                    $this->ci->qualify_model->entry_tournament_notification_schedule_reminder($ary_tournament_notification_schedule_reminder);
                }
            }
            
            $player_qualified = $this->player_qualified_generic($tournament_catg,$player_event,$player_event_qualify,$filter_categories_from,$event_id);
            $player_status = array();
            $player_status['player_event_qualify'] = $player_qualified['player_event_qualify'];
            $player_status['update_dt'] = date($this->date_YmdHis);

            if ($player_qualified['qualify'])
            {
                $player_status['status'] = 'qualify';
            }

            $this->ci->qualify_model->update_player_status($player_id,$player_status);

            if ( ! in_array($player_user_id,$to_add_in_connection))
            {
                $to_add_in_connection[] = $player_user_id;
            }
        }

        $this->ci->qualify_model->add_in_connection($tm_owner_id,$to_add_in_connection);
        $this->ci->qualify_model->add_in_connection($aipscb_user_id,$to_add_in_connection);

        return true;
    }

    function player_qualified($tournament,$event_selected,$event_qualified,$filter_categories_from)
    {
        $event_selected = (string)$event_selected;
        $event_qualified = (string)$event_qualified;
        $tournament = (string)$tournament;

        if (strlen(trim($event_selected))==0)
        {
            $event_ary_selected = array();
        }
        else
        {
            $event_ary_selected = explode('|', $event_selected);
            sort($event_ary_selected);
        }

        if (strlen(trim($event_qualified))==0)
        {
            $event_ary_qualified = array();
            $event_ary_qualified[] = $tournament;
        }
        else
        {
            $event_ary_qualified = explode('|', $event_qualified);
            $event_ary_qualified[] = $tournament;
            sort($event_ary_qualified);
        }

        $x = array();
        $y = array();
        $z = $filter_categories_from;

        foreach ($event_ary_selected as $a)
        {
            if ((in_array($a, $z)) && (!in_array($a, $x)))
            {
                $x[] = $a;
            }
        }

        foreach ($event_ary_qualified as $b)
        {
            if ((in_array($b, $z)) && (!in_array($b, $y)))
            {
                $y[] = $b;
            }
        }

        $event_str_selected = implode('|', $x);
        $event_str_selected = trim($event_str_selected,'|');
        
        $event_str_qualified = implode('|', $y);
        $event_str_qualified = trim($event_str_qualified,'|');

        log_message('error','event_str_selected'.$event_str_selected);
        log_message('error','event_str_qualified'.$event_str_qualified);

        $qualify = ($event_str_selected == $event_str_qualified);

        return array('qualify'=>$qualify,'player_event'=>$event_str_selected,'player_event_qualify'=>$event_str_qualified);
    }

    function after_qualify_update_player_event($_form_input,$_player_event_qualify,$_filter_categories_from)
    {
        $form_input             = is_array($_form_input)             ? $_form_input             : explode('|', $_form_input);
        $player_event_qualify   = is_array($_player_event_qualify)   ? $_player_event_qualify   : explode('|', $_player_event_qualify);
        $filter_categories_from = is_array($_filter_categories_from) ? $_filter_categories_from : explode('|', $_filter_categories_from);

        sort($form_input);
        sort($player_event_qualify);
        sort($filter_categories_from);

        $player_event = array();

        /**
         * Keep Qualified 
         * categories
         *
         * cannot remove them
         * while Updating
         */

        $player_event_qualify = array_unique($player_event_qualify,SORT_STRING);

        foreach ($player_event_qualify as $peq)
        {
            if (in_array($peq, $filter_categories_from) && ( ! in_array($peq, $player_event)))
            {
                $player_event[] = $peq;
            }
        }

        /**
         * Whole data passed
         * in form submit
         */

        foreach ($form_input as $selected_catg)
        {
            if ((in_array($selected_catg, $filter_categories_from)) && ( ! in_array($selected_catg, $player_event)))
            {
                $player_event[] = $selected_catg;
            }
        }

        $_player_event         = trim((implode('|', $player_event)), '|');
        $_player_event_qualify = trim((implode('|', $player_event_qualify)), '|');

        $data = array();

        $data['qualify']              = ($_player_event == $_player_event_qualify);
        $data['player_event']         = $_player_event;
        $data['player_event_qualify'] = strlen($_player_event_qualify) == 0 ? NULL : $_player_event_qualify;

        return $data;
    }

    function player_qualified_generic($tournament,$event_selected,$event_qualified,$filter_categories_from,$event_id)
    {
        $event_selected = (string)$event_selected;
        $event_qualified = (string)$event_qualified;
        $tournament = (string)$tournament;

        if (strlen(trim($event_selected))==0)
        {
            $event_ary_selected = array();
        }
        else
        {
            $event_ary_selected = explode('|', $event_selected);
            sort($event_ary_selected);
        }

        if (strlen(trim($event_qualified))==0)
        {
            $event_ary_qualified = array();
            $event_ary_qualified[] = $tournament;
        }
        else
        {
            $event_ary_qualified = explode('|', $event_qualified);
            $event_ary_qualified[] = $tournament;
            sort($event_ary_qualified);
        }

        /*** Change team event categories slug for make event wise dynamic slug**/
        if(!empty($filter_categories_from)){
            $updated_categories_with_event_id = array();
            foreach($filter_categories_from as $single_cat){
                if (strpos($single_cat, 'cluster_') !== false){ 
                    $event_string = '_'.$event_id;
                    $updated_categories_with_event_id[] = str_replace("_m", $event_string, $single_cat);
                } else {
                    $updated_categories_with_event_id[] = $single_cat;
                }
            }
        } else {
            $updated_categories_with_event_id = array();
        }

        /*** End change team event categories slug for make event wise dynamic slug**/
        $x = array();
        $y = array();
        $z = $updated_categories_with_event_id;

        foreach ($event_ary_selected as $a)
        {   
            if ((in_array($a, $z)) && (!in_array($a, $x)))
            {
                $x[] = $a;
            }
        }

        foreach ($event_ary_qualified as $b)
        {
            if ((in_array($b, $z)) && (!in_array($b, $y)))
            {
                $y[] = $b;
            }
        }

        $event_str_selected = implode('|', $x);
        $event_str_selected = trim($event_str_selected,'|');
        
        $event_str_qualified = implode('|', $y);
        $event_str_qualified = trim($event_str_qualified,'|');

        log_message('error','event_str_selected'.$event_str_selected);
        log_message('error','event_str_qualified'.$event_str_qualified);

        $qualify = ($event_str_selected == $event_str_qualified);

        return array('qualify'=>$qualify,'player_event'=>$event_str_selected,'player_event_qualify'=>$event_str_qualified);
    }

    /*** Table Tennis and Lawn Tennis Qualify players in double and mixed categories ***/
    function do_qualify_individual_double_or_mixed($event_id,$tm_id,$tm_owner_id,$tm_sport_id,$aipscb_user_id,$players,$tournament_catg,$gender,$filter_categories_from)
    {
        $player_list = $this->ci->qualify_model->get_events_players_with_selected_tournament_gender($event_id,$players,$tournament_catg,$gender);
        $continue    = $player_list['qualify'];

        if ( ! $continue)
        {
            log_message("error",__line__.'_0_PLAYERS');
            return false;
        }

        if (is_null($tm_data = $this->ci->qualify_model->tm_get_event_tm_format_details($tm_id)))
        {
            log_message("error",__line__.'_TOURNAMENT_DOES_NOT_EXISTS_');
            return false;
        }

        /*if ($tm_data->tm_game_type != 'in_single')
        {
            log_message("error",__line__.'_WORKS_ONLY_FOR_TOURNAMENT_WITH_SINGLE_GAME_TYPE_');
            return false;
        }*/

        if ($tm_data->tm_sport_id != $tm_sport_id)
        {
            log_message("error",__line__.'_TOURNAMENT_SPORT_ID_MISMATCH_');
            return false;
        }

        if($tm_data->tm_gender!=3){

            if ($gender != $tm_data->tm_gender )
            {     
            
                 log_message("error",__line__.'_PLYR_TM_GENDER_MISMATCH_');
                return false;
            }
        }

        if ($tm_data->is_position_set == 1)
        {
            log_message("error",__line__.'_TOURNAMENT_DRAW_CREATED_YOU_CAN_NOT_ADD_MORE_PLAYERS_');
            return false;
        }

        /**
         * 0 player_id
         * 1 player_user_id
         * 2 user_id
         * 3 player_event
         * 4 player_event_qualify
         */

        $to_add_in_connection = array();

        $this->ci->qualify_model->set_tm_notification_id(array($tm_id),$this->tm_plry_n_ary);

        foreach ($player_list['overall'] as $player)
        {   
            $player_id            = $player[0];
            $player_user_id       = $player[1];
            $user_id              = $player[2];
            $player_event         = $player[3];
            $player_event_qualify = $player[4];


            if ( ! is_null($this->ci->qualify_model->tm_notification($tm_id,$player_user_id,$tm_owner_id,$this->tm_plry_n_ary)))
            {
                log_message("error",__line__.'_NOTIFICATION_WAS_SENT_ALREADY_');
                continue;
            }

            if ( ! is_null($this->ci->qualify_model->check_player_exists_in_tournament($tm_id, $player_user_id, $tm_owner_id)))
            {
                log_message("error",__line__.'_COULD_NOT_QUALIFY_ADDED_ALREADY_');
                continue;
            }

            $team_name = $this->ci->qualify_model->state_cpo_name($user_id,$this->scpo_names);

            log_message("error",print_r($player,1));

            if($tm_data->tm_game_type == 'in_single'){
                            
                $ary_tournament_pgroup_main = array(
                    'group_name'  => 'group_pid_' . $player_user_id,
                    'tm_id'       => $tm_id,
                    'tm_user_id'  => $tm_owner_id,
                    'tm_owner_id' => $tm_owner_id,
                    'group_type'  => 'real'
                );

                $group_id = $this->ci->qualify_model->entry_tournament_pgroup_main($ary_tournament_pgroup_main);

                if ($group_id)
                {


                    $ary_tournament_pgroup_rel = array(
                        'tm_id'       => $tm_id,
                        'group_id'    => $group_id,
                        'tm_sport_id' => $tm_data->tm_sport_id,
                        'tm_user_id'  => $tm_owner_id,
                        'tm_owner_id' => $tm_owner_id,
                        'group_type'  => 'real'
                    );

                    $tm_pgroup_id = $this->ci->qualify_model->entry_tournament_pgroup_rel($ary_tournament_pgroup_rel);

                    if ($tm_pgroup_id)
                    {
                        $ary_tournament_group_player_rel = array(
                            'tm_id'        => $tm_id,
                            'player_id'    => $player_user_id,
                            'group_id'     => $group_id,
                            'tm_user_id'   => $tm_owner_id,
                            'tm_owner_id'  => $tm_owner_id,
                            'tm_pgroup_id' => $tm_pgroup_id,
                            'vwteamname'   => $team_name
                        );
                        $this->ci->qualify_model->entry_tournament_group_player_rel($ary_tournament_group_player_rel);
                    }

                    if (is_null($this->ci->qualify_model->check_player_already_add_in_tournament_leaderboard_based($tm_id, $player_user_id, $tm_owner_id)))
                    {
                        $ary_tournament_leaderboard_based_participant_list = array(
                            'ptype'       => 'ind',
                            'tm_id'       => $tm_id,
                            'p_userid'    => $player_user_id,
                            'tm_user_id'  => $tm_owner_id,
                            'tm_owner_id' => $tm_owner_id,
                            'team_id'     => $user_id,
                            'team_name'   => $team_name,
                            'is_team'     => '1'
                        );
                        $this->ci->qualify_model->entry_tournament_leaderboard_based_participant_list($ary_tournament_leaderboard_based_participant_list);
                    }

                    $player_qualified = $this->player_qualified_generic($tournament_catg,$player_event,$player_event_qualify,$filter_categories_from,$event_id);
                    $player_status = array();
                    $player_status['player_event_qualify'] = $player_qualified['player_event_qualify'];
                    $player_status['update_dt'] = date($this->date_YmdHis);

                    if ($player_qualified['qualify'])
                    {
                        $player_status['status'] = 'qualify';
                    }

                    $this->ci->qualify_model->update_player_status($player_id,$player_status);

                    if ( ! in_array($player_user_id,$to_add_in_connection))
                    {
                        $to_add_in_connection[] = $player_user_id;
                    }

                }

            } else if($tm_data->tm_game_type == 'in_double' || $tm_data->tm_game_type == 'in_mix_double'){

                // echo "into doubles";

                $group_id = $this->_check_group_create_for_this_tournament($tm_id,$tm_owner_id); 
                
                // check for p_group_rel is insert or not for tm_id and group id
                if(is_null($tm_pgroup_id = $this->ci->qualify_model->check_pgroup_rel_id_exits_or_not_for_tm_with_pgroup($group_id,$tm_id)))
                {
                  
                 $ary_tournament_pgroup_rel = array(
                   'tm_id'       => $tm_id,
                   'group_id'    => $group_id,
                   'tm_sport_id' => $tm_data->tm_sport_id,
                   'tm_user_id'  => $tm_owner_id,
                   'tm_owner_id' => $tm_owner_id,
                   'group_type'  => 'real'
                );

                 $tm_pgroup_id = $this->ci->qualify_model->entry_tournament_pgroup_rel($ary_tournament_pgroup_rel);

                }

                if ($tm_pgroup_id)
                {
                    $ary_tournament_group_player_rel = array(
                        'tm_id'        => $tm_id,
                        'player_id'    => $player_user_id,
                        'group_id'     => $group_id,
                        'tm_user_id'   => $tm_owner_id,
                        'tm_owner_id'  => $tm_owner_id,
                        'tm_pgroup_id' => $tm_pgroup_id,
                        'vwteamname'   => $team_name
                    );
                    $this->ci->qualify_model->entry_tournament_group_player_rel($ary_tournament_group_player_rel);
                }

                if (is_null($this->ci->qualify_model->check_player_already_add_in_tournament_leaderboard_based($tm_id, $player_user_id, $tm_owner_id)))
                {
                    $ary_tournament_leaderboard_based_participant_list = array(
                        'ptype'       => 'ind',
                        'tm_id'       => $tm_id,
                        'p_userid'    => $player_user_id,
                        'tm_user_id'  => $tm_owner_id,
                        'tm_owner_id' => $tm_owner_id,
                        'team_id'     => $user_id,
                        'team_name'   => $team_name,
                        'is_team'     => '1'
                    );
                    $this->ci->qualify_model->entry_tournament_leaderboard_based_participant_list($ary_tournament_leaderboard_based_participant_list);
                }

                $player_qualified = $this->player_qualified_generic($tournament_catg,$player_event,$player_event_qualify,$filter_categories_from,$event_id);
                $player_status = array();
                $player_status['player_event_qualify'] = $player_qualified['player_event_qualify'];
                $player_status['update_dt'] = date($this->date_YmdHis);

                if ($player_qualified['qualify'])
                {
                    $player_status['status'] = 'qualify';
                }

                $this->ci->qualify_model->update_player_status($player_id,$player_status);

                if ( ! in_array($player_user_id,$to_add_in_connection))
                {
                    $to_add_in_connection[] = $player_user_id;
                }

            }

        }

        $this->ci->qualify_model->add_in_connection($tm_owner_id,$to_add_in_connection);
        $this->ci->qualify_model->add_in_connection($aipscb_user_id,$to_add_in_connection);

        return true;
    }

    function _check_group_create_for_this_tournament($tm,$tm_user_id)
    {
        if(!is_null($group_list_tm = $this->ci->qualify_model->_get_pgroup_for_tournament($tm,$tm_user_id)))
        {
            foreach($group_list_tm as $group_list)
            {
                $group_id = NULL;
                
                $player_count = $this->ci->qualify_model->_get_all_player_count_for_pgroup_main_with_tournament($group_list->group_id,$tm,$tm_user_id);
                
                if($player_count < 2)
                {
                    $group_id = $group_list->group_id;
                    break;
                }
                
            } // end foreach 
            
            if($group_id == NULL)
            {
                
                //insert in group main for tournament
                $tournament_pgroup_main = array(
                                            'group_name' => 'group_for_double',
                                            'tm_id' => $tm,
                                            'tm_user_id' => $tm_user_id,
                                            'tm_owner_id' => $tm_user_id,
                                            'group_type' => 'real'
                                        );
                
                $group_id = $this->ci->qualify_model->entry_tournament_pgroup_main($tournament_pgroup_main);
            }
            
            return $group_id;
        }
        else
        {
            //insert in group main for tournament
            $tournament_pgroup_main = array(
                                        'group_name' => 'group_for_double',
                                        'tm_id' => $tm,
                                        'tm_user_id' => $tm_user_id,
                                        'tm_owner_id' => $tm_user_id,
                                        'group_type' => 'real'
                                    );
            
            $group_id = $this->ci->qualify_model->entry_tournament_pgroup_main($tournament_pgroup_main);
            
            return $group_id;
        }
        
    }
}

<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class qualify_lib_event_21{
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
        $this->ci->load->helpers('cluster_events');
        $this->ci->load->model('cluster_event/qualify_model');
    }

    function qualify($players,$event_id)
    {
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $qualify = false;

        $players_list = $this->ci->qualify_model->get_players_with_selected_tournament_gender_golf($players,$event_id);
     
        $continue = $players_list['qualify'];

        if ($continue)
        {

            $collection = $players_list['overall'];
            $add_in_connection = array();
            $add_in_connection_of_aipscb = array();

            $tm_owner_id    = $this->get_available_tm_id($event_id);
            $aipscb_user_id = ch_cluster_master_id();

          $to_add_in_connection = array();
          $player_id_for_qualify=array();
          foreach ($players_list['overall'] as $player)
          {
           
              if ( ! in_array($player[1], $to_add_in_connection))
              {
                  $player_id_for_qualify[]=$player[0];
                  $to_add_in_connection[] = $player[1];
              }
          }
       
          $this->ci->qualify_model->add_in_connection($tm_owner_id,$to_add_in_connection);
          $this->ci->qualify_model->add_in_connection($aipscb_user_id,$to_add_in_connection);

          $player_status = array();
          $player_status['player_event_qualify'] = 1;
          $player_status['update_dt'] = date($this->date_YmdHis);
          $player_status['status'] = 'qualify';
         
          foreach ($player_id_for_qualify as  $player_id) {
           
            $this->ci->qualify_model->update_player_status_golf($player_id,$player_status);
            
          }
         

          $qualify = true;


            // foreach ($collection as $player)
            // {
            //     if ($this->do_qualify($player[0],$player[1],$player[2],$player[3],$player[4],$tournament,$gender,$add_in_connection))
            //     {
            //         echo"into if";
            //         if ( ! in_array($player[1],$add_in_connection_of_aipscb))
            //         {
            //             $add_in_connection_of_aipscb[] = $player[1];
            //         }
            //     }
            // }

            // if (count($add_in_connection_of_aipscb) > 0)
            // {
            //     $aipscb_user_id = ch_cluster_master_id();

            //     $add_in_connection[$aipscb_user_id] = $add_in_connection_of_aipscb;
            // }

            // if (count($add_in_connection) > 0)
            // {
            //     foreach ($add_in_connection as $ac_user_id => $ac_players)
            //     {
            //         $this->ci->qualify_model->add_in_connection($ac_user_id,$ac_players);
            //     }

            //     $qualify = true;
            // }
        }

        log_message('error', "\n\n ".print_r($this->errors,1)."\n\n ");
        log_message('error', "\n\n ... ... Qualify ends !!! \n\n ");

        return $qualify;
    }

    ////////////////
    // processing //
    ////////////////

    function do_qualify($player_aipscb_id,$player_user_id,$scpo_user_id,$event_selected,$event_qualified,$tournament,$gender,&$to_add_in_connection)
    {

        //$tm_id = $this->get_available_tm_id_test(34);
        $tm_id = $this->get_available_tm_id(21);
       // echo $tm_id;
        if ( ! $tm_id)
        {
            $this->errors[] = __line__;
            $this->errors[] = "\n\n TOURNAMENT_NOT_AVAILABLE!\n\n [";
            $this->errors[] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
            return false;
        }

        $this->errors[$tm_id] = array();

        if ( ! array_key_exists($tm_id,$this->tm_ary))
        {
            if (is_null($data_tm = $this->ci->qualify_model->tm_get_event_tm_format_details($tm_id)))
            {
                $this->errors[$tm_id][] = __line__;
                $this->errors[$tm_id][] = "\n\n TOURNAMENT_DOES_NOT_EXISTS \n\n [";
                $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
                return false;
            }

            $this->tm_ary[$tm_id] = $data_tm;
        }

        $tm_data = $this->tm_ary[$tm_id];

        if ($tm_data->tm_publish != 'tournament_publish')
        {
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n TOURNAMENT_PUBLISH_FALSE!\n\n [";
            $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
            return false;
        }

        if ($gender != $tm_data->tm_gender)
        {
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n PLYR_TM_GENDER_MISMATCH!\n\n [";
            $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
            return false;
        }

        if ($tm_data->tm_main_format_name != 'leaderboard_based')
        {
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n WORKS_ONLY_FOR_TOURNAMENT_WITH_LEADERBOARD_BASED_FORMAT!\n\n [";
            $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
            return false;
        }

        if ($tm_data->tm_game_type != 'in_single')
        {
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n WORKS_ONLY_FOR_TOURNAMENT_WITH_SINGLE_GAME_TYPE!\n\n [";
            $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
            return false;
        }

        if ($tm_data->is_position_set == 1)
        {
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n TOURNAMENT_DRAW_CREATED_YOU_CAN_NOT_ADD_MORE_PLAYERS!\n\n [";
            $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
            return false;
        }

        $count_tm_player_list = $this->ci->qualify_model->get_count_all_player_in_leaderboard_based_tournament($tm_id);

        if ($count_tm_player_list >= $tm_data->max_no_of_team)
        {
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n ".$count_tm_player_list."_MAX_PLAYERS_".$tm_data->max_no_of_team."_FULL!\n\n [";
            $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
            return false;
        }

        $tm_owner_id = $tm_data->tm_owner_id;

        $team_name = $this->ci->qualify_model->state_cpo_name($scpo_user_id,$this->scpo_names);

        if (is_null($this->ci->qualify_model->tm_notification($tm_id,$player_user_id,$tm_owner_id,$this->tm_plry_n_ary)))
        {
            if (is_null($this->ci->qualify_model->check_player_exists_in_tournament($tm_id, $player_user_id, $tm_owner_id)))
            {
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
                            'team_id'     => $scpo_user_id,
                            'team_name'   => $team_name,
                            'is_team'     => '1'
                        );
                        $this->ci->qualify_model->entry_tournament_leaderboard_based_participant_list($ary_tournament_leaderboard_based_participant_list);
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

                    $event_selected = (string)$event_selected;
                    $event_qualified = (string)$event_qualified;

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
                    $z = array('team_a','team_b','individual');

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

                    $player_status = array();
                    $player_status['player_event_qualify'] = $event_str_qualified;
                    $player_status['update_dt'] = date($this->date_YmdHis);

                    log_message('error','event_str_selected'.$event_str_selected);
                    log_message('error','event_str_qualified'.$event_str_qualified);

                    if ($event_str_selected == $event_str_qualified)
                    {
                        $player_status['status'] = 'qualify';
                    }

                    $this->ci->qualify_model->update_player_status($player_aipscb_id,$player_status);

                    if ( ! array_key_exists($tm_owner_id,$to_add_in_connection))
                    {
                        $to_add_in_connection[$tm_owner_id] = array();
                    }

                    if ( ! in_array($player_user_id,$to_add_in_connection[$tm_owner_id]))
                    {
                        $to_add_in_connection[$tm_owner_id][] = $player_user_id;
                    }

                    return true;
                }
            }
            else
            {
                $this->errors[$tm_id][] = __line__;
                $this->errors[$tm_id][] = "\n\n COULD_NOT_QUALIFY_ADDED_ALREADY!\n\n [";
                $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
                return false;
            }
        }
        else
        {
            $this->errors[$tm_id][] = __line__;
            $this->errors[$tm_id][] = "\n\n NOTIFICATION_WAS_SENT_ALREADY!\n\n [";
            $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
            return false;
        }

        $this->errors[$tm_id][] = __line__;
        $this->errors[$tm_id][] = "\n\n COULD_NOT_QUALIFY!\n\n [";
        $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
        return false;
    }

    /////////////
    // helpers //
    /////////////


    private function get_available_tm_id($event_id)
    {
        $assigned_host = ceh_tm_list_event_21();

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

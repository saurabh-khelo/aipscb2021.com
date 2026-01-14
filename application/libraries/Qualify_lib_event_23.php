<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Qualify_lib_event_23{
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

    function qualify($players,$tournament,$gender)
    {
        log_message('error', "\n\n !!! Qualify begins ...... !!!\n\n ");

        $qualify = false;    

        $players_list = $this->ci->qualify_model->get_players_with_selected_tournament_gender_athletics($players,$tournament,$gender);
        
        $continue = $players_list['qualify'];

        // $res = substr($tournament,0,strlen($tournament)-1);
        // if($gender=='1'){
        //     $res=$res.'reserve_m';
        //     $tournament .= '|'.$res;
        // }
        // if($gender=='2'){
        //     $res=$res.'reserve_w';
        //     $tournament .= '|'.$res;
        // }
        if ($continue)
        {
            $this->ci->qualify_model->set_tm_notification_id($this->get_all_available_tm_id(),$this->tm_plry_n_ary);

            $collection = $players_list['overall'];
            $add_in_connection = array();
            $add_in_connection_of_aipscb = array();

            foreach ($collection as $player)
            {
                //echo "aaaaa";

                if ($this->do_qualify($player[0],$player[1],$player[2],$player[3],$player[4],$tournament,$gender,$add_in_connection))
                {
                //echo"bbbbb";   
                    if ( ! in_array($player[1],$add_in_connection_of_aipscb))
                    {
                        //echo "cccc";
                        $add_in_connection_of_aipscb[] = $player[1];
                    }
                }
            }

            if (count($add_in_connection_of_aipscb) > 0)
            {
                $aipscb_user_id = ch_cluster_master_id();

                $add_in_connection[$aipscb_user_id] = $add_in_connection_of_aipscb;
            }

            if (count($add_in_connection) > 0)
            {
                foreach ($add_in_connection as $ac_user_id => $ac_players)
                {
                    $this->ci->qualify_model->add_in_connection($ac_user_id,$ac_players);
                }

                $qualify = true;
            }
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
        $tm_data1 = $this->get_available_tm_id($tournament,$gender);
      
        $tm_id          = $tm_data1['tm'];
        $tm_owner_id    = $tm_data1['to'];
        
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


        if ($tm_data->is_position_set == 1)
        {  
            //echo "G";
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
                    $z = array(
                        'track_100_mtr_run_m',
                        'track_200_mtr_run_m',
                        'track_400_mtr_run_m',
                        'track_800_mtr_run_m',
                        'track_1500_mtr_run_m',
                        'track_5000_mtr_run_m',
                        'track_10000_mtr_run_m',
                        'track_110_mtr_hurdles_m',
                        'track_400_mtr_hurdles_m',
                        'track_3000_mtr_steeple_chase_m',
                        'track_marathon_m',
                        'track_20km_walk_m',
                        'track_decathlon_m',
                        'track_4x100_mtr_relay_m',
                        'track_4x400_mtr_relay_m',
                        'track_100_mtr_run_w',
                        'track_200_mtr_run_w',
                        'track_400_mtr_run_w',
                        'track_800_mtr_run_w',
                        'track_1500_mtr_run_w',
                        'track_5000_mtr_run_w',
                        'track_10000_mtr_run_w',
                        'track_100_mtr_hurdles_w',
                        'track_400_mtr_hurdles_w',
                        'track_3000_mtr_steeple_chase_w',
                        'track_10km_walk_w',
                        'track_4x100_mtr_relay_w',
                        'track_4x400_mtr_relay_w',
                        'field_long_jump_m',    
                        'field_high_jump_m',    
                        'field_triple_jump_m',  
                        'field_pole_vault_m',   
                        'field_shot_put_m',     
                        'field_discus_throw_m',
                        'field_hammer_throw_m', 
                        'field_jeevlin_throw_m',
                        'field_long_jump_w' ,   
                        'field_high_jump_w' ,   
                        'field_triple_jump_w', 
                        'field_pole_vault_w',   
                        'field_shot_put_w',     
                        'field_discus_throw_w', 
                        'field_hammer_throw_w', 
                        'field_jeevlin_throw_w',
                        'track_100_mtr_run_reserve_m',
                        'track_200_mtr_run_reserve_m',
                        'track_400_mtr_run_reserve_m',
                        'track_800_mtr_run_reserve_m',
                        'track_1500_mtr_run_reserve_m',
                        'track_5000_mtr_run_reserve_m',
                        'track_10000_mtr_run_reserve_m',
                        'track_110_mtr_hurdles_reserve_m',
                        'track_400_mtr_hurdles_reserve_m',
                        'track_3000_mtr_steeple_chase_reserve_m',
                        'track_marathon_reserve_m',
                        'track_20km_walk_reserve_m',
                        'track_decathlon_reserve_m',
                        'track_4x100_mtr_relay_reserve_m',
                        'track_4x400_mtr_relay_reserve_m',
                        'track_100_mtr_run_reserve_w',
                        'track_200_mtr_run_reserve_w',
                        'track_400_mtr_run_reserve_w',
                        'track_800_mtr_run_reserve_w',
                        'track_1500_mtr_run_reserve_w',
                        'track_5000_mtr_run_reserve_w',
                        'track_10000_mtr_run_reserve_w',
                        'track_100_mtr_hurdles_reserve_w',
                        'track_400_mtr_hurdles_reserve_w',
                        'track_3000_mtr_steeple_chase_reserve_w',
                        'track_10km_walk_reserve_w',
                        'track_4x100_mtr_relay_reserve_w',
                        'track_4x400_mtr_relay_reserve_w',
                        'field_long_jump_reserve_m',    
                        'field_high_jump_reserve_m',    
                        'field_triple_jump_reserve_m',  
                        'field_pole_vault_reserve_m',   
                        'field_shot_put_reserve_m',     
                        'field_discus_throw_reserve_m',
                        'field_hammer_throw_reserve_m', 
                        'field_jeevlin_throw_reserve_m',
                        'field_long_jump_reserve_w' ,   
                        'field_high_jump_reserve_w' ,   
                        'field_triple_jump_reserve_w', 
                        'field_pole_vault_reserve_w',   
                        'field_shot_put_reserve_w',     
                        'field_discus_throw_reserve_w', 
                        'field_hammer_throw_reserve_w', 
                        'field_jeevlin_throw_reserve_w',
                       

                    );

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
                //echo "fff";
                $this->errors[$tm_id][] = __line__;
                $this->errors[$tm_id][] = "\n\n COULD_NOT_QUALIFY_ADDED_ALREADY!\n\n [";
                $this->errors[$tm_id][] = $player_aipscb_id.'|'.$player_user_id.'|'.$tournament.'|'.$gender."]\n\n ";
                return false;
            }
        }
        else
        {
            //echo "ggg";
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

    function get_available_tm_id($tournament,$gender)
    {
        $available_tournaments = ceh_tm_list_event_23();
       // echo "<pre>";
        //print_r($available_tournaments);
        if (array_key_exists($tournament, $available_tournaments) && array_key_exists($gender, $available_tournaments[$tournament]))
        {
            $tournament = $available_tournaments[$tournament][$gender];

            return $tournament;
        }

        return false;
    }

    function get_all_available_tm_id()
    {
        $tm_ids = array();
        $tm_id = array();
        $available_tournaments = ceh_tm_list_event_23();  
       $tm_ids[] = $available_tournaments['track_100_mtr_run_m'][1];
       $tm_ids[] = $available_tournaments['track_200_mtr_run_m'][1];
       $tm_ids[] = $available_tournaments['track_400_mtr_run_m'][1];
       $tm_ids[] = $available_tournaments['track_800_mtr_run_m'][1];
       $tm_ids[] = $available_tournaments['track_1500_mtr_run_m'][1];
       $tm_ids[] = $available_tournaments['track_5000_mtr_run_m'][1];
       $tm_ids[] = $available_tournaments['track_10000_mtr_run_m'][1];
       $tm_ids[] = $available_tournaments['track_110_mtr_hurdles_m'][1];
       $tm_ids[] = $available_tournaments['track_400_mtr_hurdles_m'][1];
       $tm_ids[] = $available_tournaments['track_3000_mtr_steeple_chase_m'][1];
       $tm_ids[] = $available_tournaments['track_marathon_m'][1];
       $tm_ids[] = $available_tournaments['track_20km_walk_m'][1];
       $tm_ids[] = $available_tournaments['track_decathlon_m'][1];
       $tm_ids[] = $available_tournaments['track_4x100_mtr_relay_m'][1];
       $tm_ids[] = $available_tournaments['track_4x400_mtr_relay_m'][1];
       $tm_ids[] = $available_tournaments['track_100_mtr_run_w'][2];
       $tm_ids[] = $available_tournaments['track_200_mtr_run_w'][2];
       $tm_ids[] = $available_tournaments['track_400_mtr_run_w'][2];
       $tm_ids[] = $available_tournaments['track_800_mtr_run_w'][2];
       $tm_ids[] = $available_tournaments['track_1500_mtr_run_w'][2];
       $tm_ids[] = $available_tournaments['track_5000_mtr_run_w'][2];
       $tm_ids[] = $available_tournaments['track_10000_mtr_run_w'][2];
       $tm_ids[] = $available_tournaments['track_100_mtr_hurdles_w'][2];
       $tm_ids[] = $available_tournaments['track_400_mtr_hurdles_w'][2];
       $tm_ids[] = $available_tournaments['track_3000_mtr_steeple_chase_w'][2];
       $tm_ids[] = $available_tournaments['track_10km_walk_w'][2];
       $tm_ids[] = $available_tournaments['track_4x100_mtr_relay_w'][2];
       $tm_ids[] = $available_tournaments['track_4x400_mtr_relay_w'][2];
       $tm_ids[] = $available_tournaments['field_long_jump_m'][1];    
       $tm_ids[] = $available_tournaments['field_high_jump_m'][1];    
       $tm_ids[] = $available_tournaments['field_triple_jump_m'][1];    
       $tm_ids[] = $available_tournaments['field_pole_vault_m'][1];    
       $tm_ids[] = $available_tournaments['field_shot_put_m'][1];    
       $tm_ids[] = $available_tournaments['field_discus_throw_m'][1];    
       $tm_ids[] = $available_tournaments['field_hammer_throw_m'][1];    
       $tm_ids[] = $available_tournaments['field_jeevlin_throw_m'][1];
       $tm_ids[] = $available_tournaments['field_long_jump_w'][2];    
       $tm_ids[] = $available_tournaments['field_high_jump_w'][2];    
       $tm_ids[] = $available_tournaments['field_triple_jump_w'][2];    
       $tm_ids[] = $available_tournaments['field_pole_vault_w'][2];    
       $tm_ids[] = $available_tournaments['field_shot_put_w'][2];    
       $tm_ids[] = $available_tournaments['field_discus_throw_w'][2];    
       $tm_ids[] = $available_tournaments['field_hammer_throw_w'][2];    
       $tm_ids[] = $available_tournaments['field_jeevlin_throw_w'][2]; 

       $tm_ids[] = $available_tournaments['track_100_mtr_run_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_200_mtr_run_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_400_mtr_run_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_800_mtr_run_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_1500_mtr_run_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_5000_mtr_run_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_10000_mtr_run_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_110_mtr_hurdles_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_400_mtr_hurdles_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_3000_mtr_steeple_chase_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_marathon_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_20km_walk_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_decathlon_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_4x100_mtr_relay_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_4x400_mtr_relay_reserve_m'][1];
       $tm_ids[] = $available_tournaments['track_100_mtr_run_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_200_mtr_run_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_400_mtr_run_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_800_mtr_run_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_1500_mtr_run_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_5000_mtr_run_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_10000_mtr_run_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_100_mtr_hurdles_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_400_mtr_hurdles_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_3000_mtr_steeple_chase_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_10km_walk_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_4x100_mtr_relay_reserve_w'][2];
       $tm_ids[] = $available_tournaments['track_4x400_mtr_relay_reserve_w'][2];
       $tm_ids[] = $available_tournaments['field_long_jump_reserve_m'][1];    
       $tm_ids[] = $available_tournaments['field_high_jump_reserve_m'][1];    
       $tm_ids[] = $available_tournaments['field_triple_jump_reserve_m'][1];    
       $tm_ids[] = $available_tournaments['field_pole_vault_reserve_m'][1];    
       $tm_ids[] = $available_tournaments['field_shot_put_reserve_m'][1];    
       $tm_ids[] = $available_tournaments['field_discus_throw_reserve_m'][1];    
       $tm_ids[] = $available_tournaments['field_hammer_throw_reserve_m'][1];    
       $tm_ids[] = $available_tournaments['field_jeevlin_throw_reserve_m'][1];
       $tm_ids[] = $available_tournaments['field_long_jump_reserve_w'][2];    
       $tm_ids[] = $available_tournaments['field_high_jump_reserve_w'][2];    
       $tm_ids[] = $available_tournaments['field_triple_jump_reserve_w'][2];    
       $tm_ids[] = $available_tournaments['field_pole_vault_reserve_w'][2];    
       $tm_ids[] = $available_tournaments['field_shot_put_reserve_w'][2];    
       $tm_ids[] = $available_tournaments['field_discus_throw_reserve_w'][2];    
       $tm_ids[] = $available_tournaments['field_hammer_throw_reserve_w'][2];    
       $tm_ids[] = $available_tournaments['field_jeevlin_throw_reserve_w'][2];

        foreach ($tm_ids as $key => $value) {
            $tm_id[]=$value['tm'];
        }
     
        return $tm_id;
    }

}

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Qualify_model extends CI_model {
    private $date_YmdHis = 'Y-m-d H:i:s';

    function __construct()
    {
        parent::__construct();
        $this->load->database();

        $this->tbl_ai_19_plyr = 'aipscb_19_player_list';
        $this->tbl_ai_19_scpo = 'aipscb_19_registered_state_cpo';
        $this->tbl_ai_19_dogsquad = 'aipscb_19_dutymeet_dog_squad';
        $this->tbl_ai_scpo = 'aipscb_state_cpo_list';
        $this->tbl_conn = 'user_connection_relation';
        $this->tbl_tme = 'tournament_event_main';
        $this->tbl_tm = 'tournament_main';
        $this->tbl_tm_nm = 'tournament_notification_main';
        $this->tbl_tm_nd = 'tournament_notification_data';
        $this->tbl_tm_ns = 'tournament_notification_schedule_reminder';
        $this->tbl_tm_fl = 'tournament_format_leaderboard_based';
        $this->tbl_tm_lp = 'tournament_leaderboard_based_participant_list';
        $this->tbl_tm_g1 = 'tournament_pgroup_main';
        $this->tbl_tm_g2 = 'tournament_pgroup_rel';
        $this->tbl_tm_g3 = 'tournament_group_player_rel';
        $this->tbl_ai_19_horses_list = 'aipscb_19_horse_list';
    }

    //////////////////////////
    // qualify process only //
    //////////////////////////

    function mark_as_qualify_bulk($players)
    {
        if (count($players) > 0)
        {
            $update_data = array('update_dt'=>date($this->date_YmdHis),'status'=>'qualify');

            $this->db->where_in('player_id',$players);
            $this->db->update('aipscb_19_player_list',$update_data);
        }
    }

    function get_players_with_selected_tournament_gender($player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();

        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',2);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }
    function get_players_with_selected_tournament_gender_golf($player_ids,$event_id)
    {
        $players = array();
        $players['overall'] = array();

       

        $this->db->where('event_id',$event_id);
        $this->db->where('status','draft');
        $this->db->where_in('player_id',$player_ids);
       
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }

    function get_events_players_with_selected_tournament_gender($event_id,$player_ids,$tournament,$gender,$user_id=NULL)
    {
        $players = array();
        $players['overall'] = array();

        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',$event_id);
        $this->db->where('status','draft');
        $this->db->where_in('player_gender',$gender);

        if (is_array($player_ids) && count($player_ids)>0)
        {
            $this->db->where_in('player_id',$player_ids);
        }

        if ($user_id>0)
        {
            $this->db->where('user_id',$user_id);
        }

        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }

    function tm_get_event_tm_format_details($tm_id)
    {
        $sql=' SELECT t.tm_id,t.tm_main_format_name,t.is_position_set,t.tm_main_format,t.tm_game_type,t.tm_sport_id,t.tm_payment_type,t.tm_owner_id,t.tm_gender,t.tm_publish ';
        $sql.=' FROM tournament_main t ';
        $sql.=' INNER JOIN (SELECT tevnt_id FROM tournament_event_main) e ON t.tevnt_id = e.tevnt_id ';
        $sql.=' WHERE CAST(t.tm_id AS CHAR) = "'.$tm_id.'" ';

        $Tm = $this->db->query($sql);

        if ($Tm->num_rows() == 1)
        {
            $Format = $this->db->query('SELECT max_no_of_team FROM tournament_format_'.$Tm->row('tm_main_format_name').' WHERE CAST(tm_id As CHAR) = "'.$tm_id.'"');

            if ($Format->num_rows() == 1)
            {
                return (object) array(
                    'tm_id'               => $Tm->row('tm_id'),
                    'tm_main_format_name' => $Tm->row('tm_main_format_name'),
                    'is_position_set'     => $Tm->row('is_position_set'),
                    'tm_main_format'      => $Tm->row('tm_main_format'),
                    'tm_game_type'        => $Tm->row('tm_game_type'),
                    'tm_sport_id'         => $Tm->row('tm_sport_id'),
                    'tm_payment_type'     => $Tm->row('tm_payment_type'),
                    'tm_owner_id'         => $Tm->row('tm_owner_id'),
                    'tm_gender'           => $Tm->row('tm_gender'),
                    'tm_publish'          => $Tm->row('tm_publish'),
                    'max_no_of_team'      => $Format->row('max_no_of_team')
                );
            }
        }

        return NULL;
    }

    function tm_notification($tm_id,$player_id,$user_id,&$tm_plry_n_ary)
    {
        $sql = 'SELECT nd.notification_id FROM tournament_notification_data nd ';
        $sql .= ' INNER JOIN (SELECT notification_id,object_id FROM tournament_notification_main WHERE object_id = "'.$tm_id.'" AND object_type = "tournament_indv_invite") nm ON nd.notification_id = nm.notification_id ';
        $sql .= ' INNER JOIN (SELECT data_id FROM tournament_notification_schedule_reminder) nsr ON nd.data_id = nsr.data_id ';
        $sql .= ' WHERE CAST(nd.actor_user_id as CHAR) = "'.$user_id.'" AND CAST(nd.subject_user_id as CHAR) = "'.$player_id.'"';
        $Status = $this->db->query($sql);

        if ($Status->num_rows() == 1)
        {
            $tm_plry_n_ary[$tm_id] = $Status->row('notification_id');
        }

        return NULL;
    }

    function check_player_exists_in_tournament($tm_id,$player_id,$user_id)
    {
        $sql = 'SELECT tm_id FROM tournament_group_player_rel ';
        $sql .= ' WHERE CAST(tm_id as CHAR) = "'.$tm_id.'" AND CAST(player_id as CHAR) = "'.$player_id.'" AND CAST(tm_user_id as CHAR) = "'.$user_id.'"';
        $Status = $this->db->query($sql);

        return ($Status->num_rows() == 1) ? $Status->row('tm_id') : NULL;
    }

    function state_cpo_name($scpo_id,&$scpo_names)
    {
        if (count($scpo_names) === 0)
        {
            $wh=array('is_active'=>1);
            $scpo=$this->db->select('user_id,state_cpo_name')->get_where('aipscb_state_cpo_list',$wh);

            if ($scpo->num_rows() > 0)
            {
                foreach ($scpo->result() as $scK => $scV)
                {
                    if ( ! array_key_exists($scV->user_id,$scpo_names))
                    {
                        $scpo_names[$scV->user_id] = $scV->state_cpo_name;
                    }
                }
            }
        }

        return (array_key_exists($scpo_id,$scpo_names)) ? $scpo_names[$scpo_id] : NULL;
    }

    function get_scpo_name($user_id)
    {
        $obj = $this->db->select('state_cpo_name')->get_where('aipscb_state_cpo_list',array('user_id'=>$user_id),1);
        return $obj->num_rows()==1 ? $obj->row('state_cpo_name') : NULL;
    }

    function event_session_year($event_id)
    {
        $sql = " SELECT session FROM aipscb_19_events WHERE event_id = " . $event_id;
        $obj = $this->db->query($sql);
        return $obj->num_rows() == 1 ? $obj->row('session') : NULL;
    }

    function set_tm_notification_id($tm_id_array,&$tm_notf_ary)
    {
        if (count($tm_id_array) > 0)
        {
            $where = array('object_type' => 'tournament_indv_invite','notification_for' => 'tournament_invite');
            $this->db->select('notification_id,object_id');
            $this->db->where_in('object_id',$tm_id_array);
            $Notf = $this->db->get_where('tournament_notification_main',$where);

            if ($Notf->num_rows() > 0)
            {
                $loop = array();

                foreach ($Notf->result() as $kT => $vT)
                {
                    if ( ! array_key_exists($vT->object_id,$tm_notf_ary))
                    {
                        $tm_notf_ary[$vT->object_id] = $vT->notification_id;
                    }
                }
            }
        }
    }

    function add_in_connection($user_id,$plyrs)
    {
        log_message("error",'add_in_connection ......');
        log_message("error",print_r(func_get_args(),1));

        if (count($plyrs) > 0)
        {
            $PlayersIn = '';
            $if_al_ok = array();

            foreach ($plyrs as $key => $value)
            {
                $PlayersIn .= $value.',';
                $if_al_ok[] = array(
                    'user_id'             => $user_id,
                    'friend_id'           => $value,
                    'user_ack_datetime'   => time(),
                    'req_type'            => 1,
                    'req_status'          => 1,
                    'update_datetime'     => time(),
                    'friend_ack_datetime' => time()
                );
            }

            $PlayersIn = trim($PlayersIn,',');

            if (strlen($PlayersIn) > 0)
            {
                $ConctdAlready = $this->db->query('SELECT user_id,friend_id FROM user_connection_relation 
                    WHERE req_status = "1" AND ((CAST(user_id AS CHAR) = "'.$user_id.'" AND friend_id IN ('.$PlayersIn.'))
                    OR (CAST(friend_id AS CHAR) = "'.$user_id.'" AND user_id IN ('.$PlayersIn.')))');

                if ($ConctdAlready->num_rows() > 0)
                {
                    $user = array();
                    $friend = array();

                    foreach ($ConctdAlready->result() AS $Kc => $Vc)
                    {
                        if ($Vc->user_id != $user_id)
                        {
                            if ( ! in_array($Vc->user_id,$user))
                            {
                                $user[] = $Vc->user_id;
                            }
                        }
                        else
                        {
                            if ( ! in_array($Vc->friend_id,$friend))
                            {
                                $friend[] = $Vc->friend_id;
                            }
                        }
                    }

                    $bulk = array();

                    foreach ($plyrs as $kk => $vv)
                    {
                        if ( ! in_array($vv,$user) && !in_array($vv,$friend))
                        {
                            $bulk[] = 
                            array(
                                'user_id'             => $user_id,
                                'friend_id'           => $vv,
                                'user_ack_datetime'   => time(),
                                'req_type'            => 1,
                                'req_status'          => 1,
                                'update_datetime'     => time(),
                                'friend_ack_datetime' => time()
                            );
                        }
                    }

                    if (count($bulk) > 0)
                    {
                        $this->db->insert_batch('user_connection_relation',$bulk);

                        log_message("error",'filtered');
                    }
                }
                else
                {
                    if (count($if_al_ok) > 0)
                    {
                        $this->db->insert_batch('user_connection_relation',$if_al_ok);

                        log_message("error",'all');
                    }
                }
            }
        }

        log_message("error",'...... add_in_connection');

        /*
        ALL THIS DRAMA ONLY BECAUSE OF BULK INSERTION
        AND LESS DATABASE CONNECTIVITY (AS MUCH POSSIBLE)
        */
    }

    function player_list($event_id,$user_id,$select='player_id')
    {
        $loop = array();
        $where = array('event_id'=>$event_id,'user_id'=>$user_id);
        $obj = $this->db->select($select)->get_where('aipscb_19_player_list',$where);
        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $result)
            {
                $loop[] = $result->$select;
            }
        }
        return $loop;
    }

    function player_list_ie_draft($event_id,$user_id)
    {
        $loop = array();
        $where = array('event_id'=>$event_id,'user_id'=>$user_id,'status'=>'draft');
        $obj = $this->db->select('player_user_id')->get_where('aipscb_19_player_list',$where);
        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $result)
            {
                $loop[] = $result->player_user_id;
            }
        }
        return $loop;
    }
    function player_list_event_4($event_id,$user_id)
    {
        $data = array();
        $loop = array();
        $brass_band = array();
        $pipe_band = array();
        $bugler = array();

        $sql  = ' SELECT player_user_id FROM aipscb_19_player_list WHERE status = "draft" AND event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](brass_band)[[:>:]]" ';
        $sql1 = ' SELECT player_user_id FROM aipscb_19_player_list WHERE status = "draft" AND event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](pipe_band)[[:>:]]" ';
        $sql2 = ' SELECT player_user_id FROM aipscb_19_player_list WHERE status = "draft" AND event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](bugler)[[:>:]]" ';

        $obj  = $this->db->query($sql);
        $obj1 = $this->db->query($sql1);
        $obj2 = $this->db->query($sql2);

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $result)
            {
                if ( ! in_array($result->player_user_id,$brass_band))
                {
                    $brass_band[] = $result->player_user_id;
                }
                if ( ! in_array($result->player_user_id,$loop))
                {
                    $loop[] = $result->player_user_id;
                }
            }
        }

        if ($obj1->num_rows() > 0)
        {
            foreach ($obj1->result() as $result1)
            {
                if ( ! in_array($result1->player_user_id,$pipe_band))
                {
                    $pipe_band[] = $result1->player_user_id;
                }
                if ( ! in_array($result1->player_user_id,$loop))
                {
                    $loop[] = $result1->player_user_id;
                }
            }
        }

        if ($obj2->num_rows() > 0)
        {
            foreach ($obj2->result() as $result2)
            {
                if ( ! in_array($result2->player_user_id,$bugler))
                {
                    $bugler[] = $result2->player_user_id;
                }
                if ( ! in_array($result2->player_user_id,$loop))
                {
                    $loop[] = $result2->player_user_id;
                }
            }
        }

        if (count($loop)>0)
        {
            $data['all'] = $loop;
        }

        if (count($brass_band)>0)
        {
            $data['brass_band'] = $brass_band;
        }

        if (count($pipe_band)>0)
        {
            $data['pipe_band'] = $pipe_band;
        }

        if (count($bugler)>0)
        {
            $data['bugler'] = $bugler;
        }

        return $data;
    }

    function get_assigned_event_org($event_id)
    {
        $sql = ' SELECT event_asgn_org ';
        $sql .= ' FROM aipscb_19_events ';
        $sql .= ' WHERE event_id = "'.$event_id.'" ';
        $sql .= ' AND event_asgn_org IS NOT NULL ';
        $obj = $this->db->query($sql);
        return ($obj->num_rows() == 1) ? $obj->row('event_asgn_org') : NULL;
    }

    function get_dogs_with_selected_event_gender($event_id,$dogs_ids,$event,$gender,$user_id=NULL)
    {
        $players = array();
        $players['overall'] = array();

        $regexp = ' AND dog_events REGEXP "[[:<:]]('.$event.')[[:>:]]" ';

        if (is_array($dogs_ids) && count($dogs_ids)>0)
        {
            $this->db->where_in('squad_id',$dogs_ids);
        }

        if ($user_id>0)
        {
            $this->db->where('user_id',$user_id);
        }

        $this->db->where('event_id',$event_id);
        $this->db->where_in('dog_gender',$gender);
        $this->db->where('(status IS NULL OR status = "draft")' . $regexp,NULL,false);
        $this->db->select('squad_id,user_id,dog_events,dog_events_qualify');

        $obj = $this->db->get($this->tbl_ai_19_dogsquad);

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->squad_id,$player->user_id,$player->dog_events,$player->dog_events_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }

    ////////////////
    // tournament //
    ////////////////

    function entry_tournament_pgroup_main($ary_tournament_pgroup_main)
    {
        $this->db->insert('tournament_pgroup_main', $ary_tournament_pgroup_main);
        return $this->db->insert_id();
    }

    function entry_tournament_pgroup_rel($ary_tournament_pgroup_rel)
    {
        $this->db->insert('tournament_pgroup_rel', $ary_tournament_pgroup_rel);
        return $this->db->insert_id();
    }

    function entry_tournament_group_player_rel($ary_tournament_group_player_rel)
    {
        $this->db->insert('tournament_group_player_rel', $ary_tournament_group_player_rel);
        return $this->db->insert_id();
    }

    function entry_tournament_leaderboard_based_participant_list($ary_tournament_leaderboard_based_participant_list)
    {
        $this->db->insert('tournament_leaderboard_based_participant_list', $ary_tournament_leaderboard_based_participant_list);
        return $this->db->insert_id();
    }

    function entry_tournament_timebase_participant_list($ary_tournament_timebase_participant_list)
    {
        $this->db->insert('tournament_timebase_participant_list', $ary_tournament_timebase_participant_list);
        return $this->db->insert_id();}

    function entry_tournament_judgment_based_participant_list($ary_tournament_judgment_based_participant_list)
    {
        $this->db->insert('tournament_judgment_based_participant_list', $ary_tournament_judgment_based_participant_list);
        return $this->db->insert_id();}

    function entry_tournament_notification_main($ary_tournament_notification_main)
    {
        $this->db->insert('tournament_notification_main', $ary_tournament_notification_main);
        return $this->db->insert_id();
    }

    function entry_tournament_notification_data($ary_tournament_notification_data)
    {
        $this->db->insert('tournament_notification_data',$ary_tournament_notification_data);
        return $this->db->insert_id();
    }

    function entry_tournament_notification_schedule_reminder($ary_tournament_notification_schedule_reminder)
    {
        $this->db->insert('tournament_notification_schedule_reminder',$ary_tournament_notification_schedule_reminder);
        return $this->db->insert_id();
    }

    function entry_aipscb_19_player_list($ary_aipscb_19_player_list)
    {
        $this->db->insert('aipscb_19_player_list',$ary_aipscb_19_player_list);
        return $this->db->insert_id();
    }

    function update_player_status($player_id,$player_data)
    {
        $this->db->where('player_id',$player_id);
        $this->db->update('aipscb_19_player_list',$player_data);
    }
    function update_player_status_golf($player_id,$player_data)
    {
        $this->db->where('player_id',$player_id);
        $this->db->update('aipscb_19_player_list',$player_data);
    }

    function update_player_status2_qualify1($event_id,$user_id)
    {
        $where = array('event_id'=>$event_id,'user_id'=>$user_id,'player_gender'=>1,'player_event'=>'cluster_football_2018');
        $data = array('status'=>'qualify','player_event_qualify'=>'cluster_football_2018');
        $this->db->where($where)->update('aipscb_19_player_list',$data);
    }

    function update_player_status2_qualify2($event_id,$user_id)
    {
        $sql=' UPDATE aipscb_19_player_list AS t ';
        $sql.=' INNER JOIN (SELECT player_id, player_event FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.') AS l ON t.player_id = l.player_id ';
        $sql.=' SET t.player_event_qualify = l.player_event, t.status = "qualify" ';
        $sql.=' WHERE t.event_id = '.$event_id.' AND t.user_id = '.$user_id;
        $obj=$this->db->query($sql);
    }

    function update_dogs_status($squad_id,$dog_squad_data)
    {
        $this->db->where('squad_id',$squad_id);
        $this->db->update($this->tbl_ai_19_dogsquad,$dog_squad_data);
    }

    /////////////////
    // leaderboard //
    /////////////////

    function get_count_all_player_in_leaderboard_based_tournament($tm_id)
    {
        $query = $this->db->select('1',false)->get_where('tournament_leaderboard_based_participant_list',array('tm_id'=>$tm_id),1);
        return $query->num_rows();
    }

    function check_player_already_add_in_tournament_leaderboard_based($tm_id, $receiver_id, $sender_id)
    {
        $sql = "SELECT tm_id FROM tournament_leaderboard_based_participant_list ";
        $sql .= "WHERE tm_id = ".$tm_id." AND p_userid =".$receiver_id." AND tm_user_id = ".$sender_id;
        $obj = $this->db->query($sql);

        return ($obj->num_rows() == 1) ? $obj->row() : NULL;
    }

    ////////////
    // league //
    ////////////

    //////////////
    // timebase //
    //////////////

    function get_count_player_in_timebase_tournament($tm_id)
    {
        $sql = 'SELECT COUNT(tm_id) as all_player 
            FROM tournament_timebase_participant_list 
            WHERE CAST(tm_id As CHAR) = "'.$tm_id.'" AND round_no="1"';
        $Count = $this->db->query($sql);
        return 
        ($Count->num_rows() == 1 && $Count->row('all_player') > 0)
        ? $Count->row('all_player') : 0;
    }

    function check_player_exists_in_tournament_timebase($tm_id,$player_id,$tm_user_id)
    {
        $sql = 'SELECT tm_id FROM tournament_timebase_participant_list 
            WHERE CAST(tm_id as CHAR) = "'.$tm_id.'" 
            AND CAST(p_userid as CHAR) = "'.$player_id.'" 
            AND CAST(tm_user_id as CHAR) = "'.$tm_user_id.'"';
        $Status = $this->db->query($sql);
        return ($Status->num_rows() == 1) ? $Status->row('tm_id') : NULL;
    }

    ////////////////////
    // judgement_base //
    ////////////////////

    function get_count_player_in_judgement_base_tournament($tm_id)
    {
        $sql = 'SELECT COUNT(tm_id) as all_player 
            FROM tournament_judgment_based_participant_list 
            WHERE CAST(tm_id As CHAR) = "'.$tm_id.'"';
        $Count = $this->db->query($sql);
        return 
        ($Count->num_rows() == 1 && $Count->row('all_player') > 0)
        ? $Count->row('all_player') : 0;
    }

    function check_player_exists_in_tournament_judgement_base($tm_id,$player_id,$tm_user_id)
    {
        $sql = 'SELECT tm_id FROM tournament_judgment_based_participant_list 
            WHERE CAST(tm_id as CHAR) = "'.$tm_id.'" 
            AND CAST(p_userid as CHAR) = "'.$player_id.'" 
            AND CAST(tm_user_id as CHAR) = "'.$tm_user_id.'"';
        $Status = $this->db->query($sql);
        return ($Status->num_rows() == 1) ? $Status->row('tm_id') : NULL;
    }

    ////////////////
    // individual //
    ////////////////

    function get_count_player_in_tournament($tm_id)
    {
        $sql = 'SELECT COUNT(tm_id) as all_player 
            FROM tournament_group_player_rel 
            WHERE CAST(tm_id As CHAR) = "'.$tm_id.'"';
        $Count = $this->db->query($sql);
        return 
        ($Count->num_rows() == 1 && $Count->row('all_player') > 0)
        ? $Count->row('all_player') : 0;
    }

    //////////
    // team //
    //////////

    /**
     * Create
     */

    function _add_team_in_tournament($tm_id,$team_id,$sport_id,$tm_owner_id,$team_owner_id,$team_type)
    {
        $team_array = array(
            'tm_id'          => $tm_id,
            'team_id'        => $team_id,
            'tm_sport_id'    => $sport_id,
            'tm_user_id'     => $tm_owner_id,
            'tm_owner_id'    => $tm_owner_id,
            'team_user_id'   => $team_owner_id,
            'team_type'      => $team_type,
            'enter_datetime' => date($this->date_YmdHis)
        );

        $this->db->insert('tournament_team_rel', $team_array);
    }

    function insert_team_player_user_bulk($data)
    {
        $this->db->insert_batch('ei_team_player_list',$data);
    }

    function _create_virtual_team($team_name, $team_sport, $age_select, $gender_select, $show_on_public, $user_id, $dob, $session_year)
    {
        $data = array(
            'team_name'       => $team_name,
            'trial_id'        => 0,
            'team_sport_id'   => $team_sport,
            'show_on_public'  => $show_on_public,
            'user_id'         => $user_id,
            'owner_id'        => $user_id,
            'publish_status'  => 'un_published',
            'enter_datetime'  => date($this->date_YmdHis),
            'is_root_level'   => 1,
            'parentgroup_id'  => 0,
            'childgroup_id'   => 0,
            'team_age_group'  => $age_select,
            'team_gender'     => $gender_select,
            'team_cutof_dob'  => date('Y-m-d', strtotime($dob)),
            'is_main_team'    => '0',
            'cl_level_type'   => 'normal',
            'is_virtual'      => '1',
            'is_direct'       => '1',
            'session_year'    => $session_year
        );

        $this->db->insert('ei_team_main', $data);

        $team_id = $this->db->insert_id();

        return $team_id;
    }

    /**
     * Read
     */

    function get_count_all_teams_in_tournament($tm_id)
    {
        $where = array('tm_id' => $tm_id);
        $query = $this->db->select('1',false)->get_where('tournament_team_rel',$where);
        return $query->num_rows();
    }

    function get_ei_team_main_details($team_id)
    {
        $where = array('team_id'=>$team_id);
        $obj = $this->db->get_where('ei_team_main',$where,1);
        return ($obj->num_rows() == 1) ? $obj->row() : NULL;
    }

    function get_ei_team_main_details_bulk($team_id)
    {
        if (count($team_id)==0)
        {
            return array();
        }

        $this->db->where_in('team_id',$team_id);
        $obj = $this->db->get('ei_team_main');

        return $obj->result();
    }

    function get_team_players_user_id($team_id)
    {
        $where = array('team_id'=>$team_id);
        $obj = $this->db->select('player_userid')->get_where('ei_team_player_list',$where);
        $loop = array();
        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $result) {
                if ( ! in_array($result->player_userid,$loop)) {
                    $loop[] = $result->player_userid;
                }
            }
        }
        return $loop;
    }

    function _is_team_exist_in_tm($tm_id, $team_id)
    {
        $where = array('tm_id' => $tm_id, 'team_id' => $team_id);
        $obj = $this->db->select('1',false)->get_where('tournament_team_rel', $where);
        return ($obj->num_rows() > 0);
    }
    function _is_team_exist_in_tm_football68($tm_id)
    {   
        
        $where = array('tm_id' => $tm_id);
        $obj = $this->db->select('1',false)->get_where('tournament_team_rel', $where);
        return ($obj->num_rows() > 0);
    }

    function _is_tm_owner_of_tm_id($tm_owner_id,$tm_id)
    {
        $where = array('tm_id'=>$tm_id,'tm_user_id'=>$tm_owner_id,'tm_owner_id'=>$tm_owner_id);
        $obj = $this->db->select('1',false)->get_where($this->tbl_tm,$where,1);
        return ($obj->num_rows() == 1) ? true : false;
    }

    /**
     * Update
     */

    function team_setup($event_id,$user_id,$team_id)
    {
        $where = array('event_id'=>$event_id,'user_id'=>$user_id);
        $obj = $this->db->select('team_id')->get_where($this->tbl_ai_19_scpo,$where,1);

        if ($obj->num_rows() == 1)
        {
            $str_team_id = $obj->row('team_id');
            $ary_team_id = explode('|', $str_team_id);
            $loop = array();

            foreach ($ary_team_id as $team)
            {
                if (($team>0) && (!in_array($team, $loop)))
                {
                    $loop[] = $team;
                }
            }

            if (($team_id>0) && (!in_array($team_id, $loop)))
            {
                $loop[] = $team_id;
            }

            $new_event_id = implode('|', $loop);
            $new_event_id = trim($new_event_id,'|');

            if (strlen($new_event_id)>0)
            {
                $this->db->set('team_id',$new_event_id)->where($where)->update($this->tbl_ai_19_scpo);
            }
        }
    }

    /**
     * Delete
     */


    // Archery 2019 by ravi
    function get_players_with_selected_tournament_gender_archery($player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();

        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',24);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }
    function update_player_status2_qualify_footabal_2019($event_id,$user_id)
    {
        $where = array('event_id'=>$event_id,'user_id'=>$user_id,'player_gender'=>1,'player_event'=>'cluster_football_2019');
        $data = array('status'=>'qualify','player_event_qualify'=>'cluster_football_2019');
        $this->db->where($where)->update('aipscb_19_player_list',$data);
    }
    function update_player_status2_qualify_hockey_2019($event_id,$user_id)
    {
        $where = array('event_id'=>$event_id,'user_id'=>$user_id,'player_gender'=>1,'player_event'=>'cluster_hockey_2019');
        $data = array('status'=>'qualify','player_event_qualify'=>'cluster_hockey_2019');
        $this->db->where($where)->update('aipscb_19_player_list',$data);
    }
    function get_players_with_selected_tournament_gender_band($player_ids,$event_id)
    {
        $players = array();
        $players['overall'] = array();

       

        $this->db->where('event_id',$event_id);
        $this->db->where('status','draft');
        $this->db->where_in('player_id',$player_ids);
       
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }
    function update_player_status_band($player_id,$player_data)
    {
        $this->db->where('player_id',$player_id);
        $this->db->update('aipscb_19_player_list',$player_data);
    }
    function update_player_status2_qualify_commando_2019($event_id,$user_id)
    {
        $where = array('event_id'=>$event_id,'user_id'=>$user_id,'player_gender'=>1,'player_event'=>'cluster_commando_2019');
        $data = array('status'=>'qualify','player_event_qualify'=>'cluster_commando_2019');
        $this->db->where($where)->update('aipscb_19_player_list',$data);
    }

    function get_players_with_selected_tournament_gender_watersports($player_ids,$event_id,$gender,$tournament)
    {
        $players = array();
        $players['overall'] = array();




        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',27);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
       
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }
    function update_player_status_watersports($player_id,$player_data)
    {
        $this->db->where('player_id',$player_id);
        $this->db->update('aipscb_19_player_list',$player_data);
    }

    // lawntennis 2019 by ravi
    function get_players_with_selected_tournament_gender_lawntennis($player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();

        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',35);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }

    // Badminton 2019 by ravi
    function get_players_with_selected_tournament_gender_badminton($player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();
        

        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',20);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify,extra_field_data');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify,$player->extra_field_data);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }

    // shooting 2019 by ravi
    function get_players_with_selected_tournament_gender_shooting($player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();

        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',37);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }
    function get_players_with_selected_tournament_gender_shootingaipdm($player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();


        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',22);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify,extra_field_data');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
         foreach ($obj->result() as $player)
         {
             $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify,$player->extra_field_data);
         }
     }

     $players['qualify'] = (count($players['overall'])!=0);

     return $players;
    }

    function get_players_with_selected_tournament_gender_wrestling_26($player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();


        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',26);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify,extra_field_data');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
         foreach ($obj->result() as $player)
         {
             $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify,$player->extra_field_data);
         }
     }

     $players['qualify'] = (count($players['overall'])!=0);

     return $players;
    }

    function get_players_with_selected_tournament_gender_athletics($player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();


        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',23);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify,extra_field_data');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
         foreach ($obj->result() as $player)
         {
             $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify,$player->extra_field_data);
         }
     }

     $players['qualify'] = (count($players['overall'])!=0);

     return $players;
    }


    function player_list_event_band($event_id,$user_id,$player_id,$tournament)
    {
        $data = array();
        $loop = array();
        $brass_band = array();
        $pipe_band = array();
        $bugler = array();

        $sql  = ' SELECT player_user_id FROM aipscb_19_player_list WHERE status = "draft" AND event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_id IN ('.$player_id.') AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';
       

        $obj  = $this->db->query($sql);
      
        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $result)
            {
                if ( ! in_array($result->player_user_id,$brass_band))
                {
                    $brass_band[] = $result->player_user_id;
                }
                if ( ! in_array($result->player_user_id,$loop))
                {
                    $loop[] = $result->player_user_id;
                }
            }
        }

      

      

        if (count($loop)>0)
        {
            $data = $loop;
        }

       

        return $data;
    }

    function get_players_with_selected_tournament_gender_band_2019($player_ids,$event_id,$gender,$tournament)
    {
        $players = array();
        $players['overall'] = array();
        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',32);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
       
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');

        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }

    function check_virtual_team($team_name,$sport,$user_id)
    {
        // $where = "team_name ='".$team_name."'  and team_sport_id=".$sport." and user_id=".$user_id;
        // echo $where;
        // $query = $this->db->select('1',false)->get_where('ei_team_main',$where);
        // return $query->num_rows();

        $data = array();
        $loop = array();

        $sql  = " SELECT team_id FROM ei_team_main WHERE team_name ='".$team_name."'  and team_sport_id=".$sport." and user_id=".$user_id;
        

        $obj  = $this->db->query($sql);
        
        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $result)
            {
                
                if ( ! in_array($result->team_id,$loop))
                {
                    $loop[] = $result->team_id;
                }
            }
        }      

        

        if (count($loop)>0)
        {
            $data = $loop;
        }

        

        return $data;




    }


    function _get_tournament_data($tm_id)
    {
        $where = "CAST(tm_id As CHAR) = '".$tm_id."'";
        $this->db->where($where);

        $query = $this->db->get('tournament_main');

        if($query->num_rows() == 1)
        {
            return $query->row();
        }
        else
        {
            return NULL;
        }
    }

    function check_pgroup_rel_id_exits_or_not_for_tm_with_pgroup($group_id,$tm_id)
    {
        $q = "SELECT tm_pgroup_id FROM `tournament_pgroup_rel` WHERE group_id = ".$group_id." AND tm_id =".$tm_id;

        $query = $this->db->query($q);
        if ($query->num_rows() == 1)
        {
            return $query->row()->tm_pgroup_id;
        }
        else
        {
            return NULL;
        }
    }

    function _get_pgroup_for_tournament($tm_id,$tm_user_id)
    {
        $q = "SELECT * FROM tournament_pgroup_main WHERE tm_id =".$tm_id." AND tm_user_id = ".$tm_user_id." AND group_type = 'real'";

        $query = $this->db->query($q);
        if ($query->num_rows() > 0)
        {
            return $query->result();
        }
        else
        {
            return NULL;
        }
    }
    
    function _get_all_player_count_for_pgroup_main_with_tournament($group_id,$tm_id,$tm_user_id)
    {
        $q = "SELECT COUNT(player_id) as total_player FROM `tournament_group_player_rel` WHERE group_id = ".$group_id." AND tm_user_id =".$tm_user_id." AND tm_id =".$tm_id;

        $query = $this->db->query($q);
        if ($query->num_rows() == 1)
        {
            return $query->row()->total_player;
        }
        else
        {
            return NULL;
        }
    }

    function get_players_with_selected_tournament_gender_generic_event($player_ids,$event_id,$gender,$tournament)
    {
        $players = array();
        $players['overall'] = array();
        
        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',$event_id);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
        $this->db->where_in('player_id',$player_ids);
        $this->db->where($regexp,NULL,false);
       
        $this->db->select('player_id,player_user_id,user_id,player_event,player_event_qualify');

        $obj = $this->db->get('aipscb_19_player_list');
        /*echo $this->db->last_query(); die;*/
        if ($obj->num_rows() > 0)
        {
            foreach ($obj->result() as $player)
            {
                $players['overall'][] = array($player->player_id,$player->player_user_id,$player->user_id,$player->player_event,$player->player_event_qualify);
            }
        }

        $players['qualify'] = (count($players['overall'])!=0);

        return $players;
    }  


    function update_horse_status($squad_id,$horse_data)
    {
        $this->db->where('squad_id',$squad_id);
        $this->db->update($this->tbl_ai_19_horses_list,$horse_data);
        
    }

}

/*End of file qualify_model.php*/
/*Location: ./application/models/cluster_event/qualify_model.php*/
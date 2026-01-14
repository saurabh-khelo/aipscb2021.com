<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Qualify_lib{
	// -------------- -------------- -------------- -------------- -------------- --------------
    private $table1 = 'aipscb_player';
    private $table2 = 'aipscb_state_cpo_list';
    private $table3 = 'aipscb_registered_players';
    private $table4 = 'aipscb_registered_state_cpo';

    private $date_Y_m_d_h_i_s = 'Y-m-d h:i:s';

    /**
     * Codeigniter object
     * @var object
     */
    private $ci;

    /**
     * AIPSCB User Id - The Tournament owner
     * @var int
     */
    private $AIPSCB;

    /**
     * Event per User
     * @var array
     */
    private $AIPSCB_events;

    /**
     * Inside loop We do not need to fetch 
     * same tournament main data twice
     */
    private $tm_ary = array();

    /**
     * Inside loop We do not need to fetch 
     * same tournament round data twice
     */
    private $tm_r_ary = array();

    /**
     * Inside loop We do not need to fetch 
     * same tournament notification data twice
     */
    private $tm_plry_n_ary = array();

    /**
     * Players to Add in Connection
     */
    private $tm_conn_plr = array();

    /**
     * State CPO
     */

    private $scpo_names = array();

    /**
     * Players to Qualify
     */
    private $qlfy_plr = array();

    /**
     * Messages where Class is being used
     * @var string
     */
    public $message = '';

    /**
     * Error Messages for Tournament Id
     * @var string
     */
    public $errors = array();

    /**
     * Final Status whether Qualify process was successful
     * @var bool
     */
    public $qualify = FALSE;

    // -------------- -------------- -------------- -------------- -------------- --------------
    function __construct(){
        $this->ci =& get_instance();
        $this->ci->load->database();

        $this->ci->load->helpers('judo_cluster_sports_helper');

        $this->AIPSCB = jcs_admin_id();
        $this->AIPSCB_events = jcs_event_state_cpo_tournament();

        $this->_db_set_notification_id();
    }
    // -------------- -------------- -------------- -------------- -------------- --------------
    function qualify($players=array()){
        log_message('error', "\n\n!!! Qualify begins ...... !!!".date($this->date_Y_m_d_h_i_s)."\n\n");

        if (is_array($players) && count($players) > 0) {
            $affected = 0;
            $un_affected = 0;
            foreach ($players as $player) {
                    $un_affected++;
                if ($this->_qualify_player($player->player_id,$player->player_event,$player->id,$player->user_id)) {
                    $affected++;
                }
            }

            if ($affected > 0) {
                $this->add_in_connection();
                $this->player_qualify();
            }

            $this->qualify = $affected !== 0;

            if ($this->qualify) {
                $this->message = 'Selected players qualified successfully.';
            } else {
                $this->message = 'It seems that tournaments for some categories of selected players are yet to be created, so selected players cannot be qualified this time!';
            }
        }

        log_message('error', "\n\n".json_encode($this->errors)."\n\n");
        log_message('error', "\n\n!!! ...... Qualify ends !!!".date($this->date_Y_m_d_h_i_s)."\n\n");
    }
    // -------------- -------------- -------------- -------------- -------------- --------------
    function get_tm_id($event='',$get='tmid'){
        if (
            isset($this->AIPSCB_events[$event]) && 
            isset($this->AIPSCB_events[$event][$this->AIPSCB])  &&
            count($this->AIPSCB_events[$event][$this->AIPSCB]) == 2
        ) {
            if ($get=='tmid') {
                return $this->AIPSCB_events[$event][$this->AIPSCB][0];
            } else if ($get=='eventid') {
                return $this->AIPSCB_events[$event][$this->AIPSCB][1];
            } else if ($get=='all') {
                return $this->AIPSCB_events[$event][$this->AIPSCB];
            } else {
                return FALSE;
            }
        } else {
            return FALSE;
        }
    }
    // -------------- -------------- -------------- -------------- -------------- --------------
    function _qualify_player($player=0,$player_event=0,$aipscb_id=0,$scpo_id=0){
        $tm_id = $this->get_tm_id($player_event);
        if ( ! $tm_id) {
            $this->errors[] = "\n\nTournament not available for Event [".$this->event_name($player_event).'['.$player_event.']['.$player."]]!\n\n";
            return FALSE;
        }

        if ( ! array_key_exists($tm_id,$this->tm_ary)) {
            if (is_null($data_tm = $this->_db_tm_get_event_tm_format_details($tm_id))) {
                $this->errors[] = 'Tournament does not exists!';
                return FALSE;
            }

            $this->tm_ary[$tm_id] = $data_tm;
        }

        $tm_data = $this->tm_ary[$tm_id];
        $this->errors[$tm_id] = array();

        if ($tm_data->tm_game_type != 'in_single') {
            $this->errors[$tm_id][] = 'This activity works only for Tournament with Single game type!';
            return FALSE;
        }

        if ($tm_data->is_position_set == 1) {
            $this->errors[$tm_id][] = 'Tournament Draw Created, you can not add more players!';
            return FALSE;
        }

        /*
        if ($tm_data->tm_main_format == 5) {
            if ( ! array_key_exists($tm_id,$tm_r_ary)) {
                $tm_r_ary[$tm_id] = $this->_db_tm_check_all_round_status($tm_id);
            }
            if ( ! is_null($tm_r_ary[$tm_id])) {
                $this->errors[$tm_id][] = 'Tournament Round schedule is published, you can not add more players!';
                return FALSE;
            }
        } else if ($tm_data->is_position_set == 0) { 
        } else { 
            $this->errors[$tm_id][] = 'After Tournament event\'s Last Date of Withdrawal, you can not add more players!';
            return FALSE;
        }
        */

        if ($tm_data->tm_main_format == 7) {
            $count_tm_player_list = $this->_db_get_count_player_in_judgement_base_tournament($tm_id);
        } else if ($tm_data->tm_main_format == 5) {
            $count_tm_player_list = $this->_db_get_count_player_in_timebase_tournament($tm_id);
        } else {
            $count_tm_player_list = $this->_db_get_count_player_in_tournament($tm_id);
        }

        if ($count_tm_player_list >= $tm_data->max_no_of_team) {
            $this->errors[$tm_id][] = $count_tm_player_list. 'Maximum entries of players (i.e. '.$tm_data->max_no_of_team.') is already full, you can not add more players!';
            return FALSE;
        }

        if (is_null($this->_db_tm_notification($tm_id,$player))) {
            if (is_null($this->_db_check_player_exists_in_tournament($tm_id, $player))) {
                $this->ci->db->insert('tournament_pgroup_main', array(
                    'group_name'  => 'group_pid_' . $player,
                    'tm_id'       => $tm_id,
                    'tm_user_id'  => $this->AIPSCB,
                    'tm_owner_id' => $this->AIPSCB,
                    'group_type'  => 'real'
                ));

                if ($group_id = $this->ci->db->insert_id()) {
                    $this->ci->db->insert('tournament_pgroup_rel', array(
                        'tm_id'       => $tm_id,
                        'group_id'    => $group_id,
                        'tm_sport_id' => $tm_data->tm_sport_id,
                        'tm_user_id'  => $this->AIPSCB,
                        'tm_owner_id' => $this->AIPSCB,
                        'group_type'  => 'real'
                    ));

                    if ($tm_pgroup_id = $this->ci->db->insert_id()) {
                        if ($tm_data->tm_payment_type == 'paid' && $tm_data->tm_main_format_name == 'elimination') {
                            $pay_mode = 'offline';
                        } else {
                            $pay_mode = NULL;
                        }

                        $this->ci->db->insert('tournament_group_player_rel', array(
                            'tm_id'        => $tm_id,
                            'player_id'    => $player,
                            'group_id'     => $group_id,
                            'tm_user_id'   => $this->AIPSCB,
                            'tm_owner_id'  => $this->AIPSCB,
                            'tm_pgroup_id' => $tm_pgroup_id,
                            'pay_mode'     => $pay_mode
                        ));
                    }

                    if ($tm_data->tm_main_format == 5) {
                        if (is_null($this->_db_check_player_exists_in_tournament_timebase($tm_id, $player))) {
                            $this->ci->db->insert('tournament_timebase_participant_list', array(
                                'ptype'       => 'ind',
                                'tm_id'       => $tm_id,
                                'p_userid'    => $player, 
                                'tm_user_id'  => $this->AIPSCB,
                                'tm_owner_id' => $this->AIPSCB,
                                'round_no'    => 1
                            ));
                        }
                    } else if ($tm_data->tm_main_format == 7) {
                        if (is_null($this->_db_check_player_exists_in_tournament_judgement_base($tm_id, $player))) {
                            $this->ci->db->insert('tournament_judgment_based_participant_list', array(
                                'ptype'          => 'group',
                                'p_userid'       => $player,
                                'is_team'        => '1',
                                'team_id'        => $scpo_id,
                                'team_name'      => $this->_db_state_cpo_name($scpo_id),
                                'tm_id'          => $tm_id,
                                'tm_owner_id'    => $this->AIPSCB,
                                'tm_user_id'     => $this->AIPSCB,
                                'allow_for_play' => '0'
                            ));
                        }
                    }

                    /*
                    Notify Player that he/she is
                    "Successfully listed in tournament { Tournament Name }"
                     */

                    if (array_key_exists($tm_id,$this->tm_plry_n_ary)) {
                        $notification_id = $this->tm_plry_n_ary[$tm_id];
                    } else {
                        $this->ci->db->insert('tournament_notification_main',array(
                            'initiator_id'        => $this->AIPSCB,
                            'object_type'         => 'tournament_indv_invite',
                            'object_id'           => $tm_id,
                            'create_datetime'     => date($this->date_Y_m_d_h_i_s),
                            'create_datetime_gmt' => $this->gm_to_local_datetime(date($this->date_Y_m_d_h_i_s), 'UTC'),
                            'notification_for'    => 'tournament_invite'
                        ));
                        $notification_id = $this->ci->db->insert_id();

                        if (!array_key_exists($tm_id,$this->tm_plry_n_ary)) {
                            $this->tm_plry_n_ary[$tm_id] = $notification_id;
                        }
                    }

                    if ($notification_id) {
                        $this->ci->db->insert('tournament_notification_data',array(
                            'notification_id'          => $notification_id,
                            'actor_user_id'            => $this->AIPSCB,
                            'subject_user_id'          => $player,
                            'actor_reminder_status'    => 0,
                            'subject_reminder_status'  => 0,
                            'subject_nit'              => 'info'
                        ));

                        if ($data_id = $this->ci->db->insert_id()) {
                            $this->ci->db->insert('tournament_notification_schedule_reminder',array(
                                'reminder_schedule_status' => 'request',
                                'reminder_schedule_type'   => 'update',
                                'data_id'                  => $data_id
                            ));
                        }
                    }

                    if ( ! in_array($aipscb_id,$this->qlfy_plr)) {
                        $this->qlfy_plr[] = $aipscb_id;
                    }

                    if ( ! in_array($player,$this->tm_conn_plr)) {
                        $this->tm_conn_plr[] = $player;
                    }

                    return TRUE;
                }
            } else {
                $this->errors[$tm_id][] = 'Could not qualify ['.$player.'] Added already';
                return FALSE;
            }
        } else {
            $this->errors[$tm_id][] = 'Could not qualify ['.$player.'] Notification was sent already';
            return FALSE;
        }

        $this->errors[$tm_id][] = 'Could not qualify ['.$player.']';
        return FALSE;
    }
    // -------------- -------------- -------------- -------------- -------------- --------------
    function add_in_connection(){
        if (count($this->tm_conn_plr)>0) {
            $PlayersIn = '';
            $if_al_ok = array();
            foreach ($this->tm_conn_plr as $key => $value) {
                $PlayersIn .= $value.',';
                $if_al_ok[] = array(
                    'user_id'             => $this->AIPSCB,
                    'friend_id'           => $value,
                    'user_ack_datetime'   => time(),
                    'req_type'            => 1,
                    'req_status'          => 1,
                    'update_datetime'     => time(),
                    'friend_ack_datetime' => time()
                );
            }
            $PlayersIn = trim($PlayersIn,',');
            if (strlen($PlayersIn)>0) {
                $ConctdAlready = $this->ci->db->query('SELECT user_id,friend_id FROM user_connection_relation 
                    WHERE req_status = "1" AND ((CAST(user_id AS CHAR) = "'.$this->AIPSCB.'" AND friend_id IN ('.$PlayersIn.'))
                    OR (CAST(friend_id AS CHAR) = "'.$this->AIPSCB.'" AND user_id IN ('.$PlayersIn.')))');
                $ConctdAlready->num_rows();
                if ($ConctdAlready->num_rows() > 0) {
                    $user = array();
                    $friend = array();
                    foreach ($ConctdAlready->result() AS $Kc => $Vc) {
                        if ($Vc->user_id != $this->AIPSCB) {
                            if (!in_array($Vc->userid,$user)) {
                                $user[] = $Vc->user_id;
                            }
                        } else {
                            if (!in_array($Vc->friend_id,$friend)) {
                                $friend[] = $Vc->friend_id;
                            }
                        }
                    }
                    $bulk = array();
                    foreach ($this->tm_conn_plr as $kk => $vv) {
                        if (!in_array($vv,$user) && !in_array($vv,$friend)) {
                            $bulk[] = 
                            array(
                                'user_id'             => $this->AIPSCB,
                                'friend_id'           => $vv,
                                'user_ack_datetime'   => time(),
                                'req_type'            => 1,
                                'req_status'          => 1,
                                'update_datetime'     => time(),
                                'friend_ack_datetime' => time()
                            );
                        }
                    }
                    if (count($bulk) > 0) {
                        $this->ci->db->insert_batch('user_connection_relation',$bulk);
                    }
                } else {
                    if (count($if_al_ok) > 0) {
                        $this->ci->db->insert_batch('user_connection_relation',$if_al_ok);
                    }
                }
            }
        }

        /*
        ALL THIS DRAMA ONLY BECAUSE OF BULK INSERTION
        AND LESS DATABASE CONNECTIVITY (AS MUCH POSSIBLE)
         */
    }
    // -------------- -------------- -------------- -------------- -------------- --------------
    function player_qualify(){
        if (count($this->qlfy_plr)>0) {
            $this->ci->db->where_in('id',$this->qlfy_plr)->update($this->table3,array('update_dt'=>date($this->date_Y_m_d_h_i_s),'status'=>'qualify'));
        }
    }
    // -------------- -------------- -------------- -------------- -------------- --------------
    function event_name($category=''){
        $events = jcs_sports_list_indexed();
        return array_key_exists($category,$events)
        ? $events[$category] : '';
    }
    // -------------- -------------- -------------- -------------- -------------- --------------
    // DATABASE
    // -------------- -------------- -------------- -------------- -------------- --------------
    function _db_tm_get_event_tm_format_details($tm_id=0){
        $Tm = $this->ci->db->query('SELECT t.tm_id,t.tm_main_format_name,t.is_position_set,t.tm_main_format,t.tm_game_type,t.tm_sport_id,t.tm_payment_type FROM tournament_main t
            INNER JOIN (SELECT tevnt_id FROM tournament_event_main) e ON t.tevnt_id = e.tevnt_id
            WHERE CAST(t.tm_id AS CHAR) = "'.$tm_id.'"');

        if ($Tm->num_rows() == 1) {
            $Format = $this->ci->db->query('SELECT max_no_of_team FROM tournament_format_'.$Tm->row('tm_main_format_name').' WHERE CAST(tm_id As CHAR) = "'.$tm_id.'"');
            if ($Format->num_rows() == 1) {
                return (object) array(
                    'tm_id'               => $Tm->row('tm_id'),
                    'tm_main_format_name' => $Tm->row('tm_main_format_name'),
                    'is_position_set'     => $Tm->row('is_position_set'),
                    'tm_main_format'      => $Tm->row('tm_main_format'),
                    'tm_game_type'        => $Tm->row('tm_game_type'),
                    'tm_sport_id'         => $Tm->row('tm_sport_id'),
                    'tm_payment_type'     => $Tm->row('tm_payment_type'),
                    'max_no_of_team'      => $Format->row('max_no_of_team')
                );
            }
        }

        return NULL;
    }
    function _db_tm_check_all_round_status($tm_id=0){
        $Status = $this->ci->db->query('SELECT tm_id FROM tournament_round_timebase 
            WHERE CAST(tm_id As CHAR) = "'.$tm_id.'" 
            AND round_status IN ("player_published","result_declare","schedule_publish")');
        return ($Status->num_rows() > 0) ? $Status->result() : NULL;
    }
    function _db_get_count_player_in_tournament($tm_id=0){
        $Count = $this->ci->db->query('SELECT COUNT(tm_id) as all_player 
            FROM tournament_group_player_rel 
            WHERE CAST(tm_id As CHAR) = "'.$tm_id.'"');
        return 
        ($Count->num_rows() == 1 && $Count->row('all_player') > 0)
        ? $Count->row('all_player') : 0;
    }
    function _db_get_count_player_in_timebase_tournament($tm_id=0){
        $Count = $this->ci->db->query('SELECT COUNT(tm_id) as all_player 
            FROM tournament_timebase_participant_list 
            WHERE CAST(tm_id As CHAR) = "'.$tm_id.'" AND round_no="1"');
        return 
        ($Count->num_rows() == 1 && $Count->row('all_player') > 0)
        ? $Count->row('all_player') : 0;
    }
    function _db_get_count_player_in_judgement_base_tournament($tm_id=0){
        $Count = $this->ci->db->query('SELECT COUNT(tm_id) as all_player 
            FROM tournament_judgment_based_participant_list 
            WHERE CAST(tm_id As CHAR) = "'.$tm_id.'"');
        return 
        ($Count->num_rows() == 1 && $Count->row('all_player') > 0)
        ? $Count->row('all_player') : 0;
    }
    function _db_tm_notification($tm_id=0,$player_id=0){
        /* INNER JOIN (SELECT data_id FROM tournament_notification_schedule_reminder WHERE reminder_schedule_type = "invite" AND reminder_schedule_status = "accept") nsr ON nd.data_id = nsr.data_id  */
        $Status = $this->ci->db->query('SELECT nd.notification_id FROM tournament_notification_data nd 
            INNER JOIN (SELECT notification_id,object_id FROM tournament_notification_main WHERE object_id = "'.$tm_id.'" AND object_type = "tournament_indv_invite") nm ON nd.notification_id = nm.notification_id 
            INNER JOIN (SELECT data_id FROM tournament_notification_schedule_reminder) nsr ON nd.data_id = nsr.data_id 
            WHERE CAST(nd.actor_user_id as CHAR) = "'.$this->AIPSCB.'" AND CAST(nd.subject_user_id as CHAR) = "'.$player_id.'"');
        if ($Status->num_rows() == 1) {
            $this->tm_plry_n_ary[$tm_id] = $Status->row('notification_id');
        }
        return NULL;
    }
    function _db_check_player_exists_in_tournament($tm_id=0,$player_id=0){
        $Status = $this->ci->db->query('SELECT tm_id FROM tournament_group_player_rel 
            WHERE CAST(tm_id as CHAR) = "'.$tm_id.'" AND CAST(player_id as CHAR) = "'.$player_id.'" AND CAST(tm_user_id as CHAR) = "'.$this->AIPSCB.'"');
        return ($Status->num_rows() == 1) ? $Status->row('tm_id') : NULL;
    }
    function _db_check_player_exists_in_tournament_timebase($tm_id=0,$player_id=0){
        $Status = $this->ci->db->query('SELECT tm_id FROM tournament_timebase_participant_list 
            WHERE CAST(tm_id as CHAR) = "'.$tm_id.'" AND CAST(p_userid as CHAR) = "'.$player_id.'" AND CAST(tm_user_id as CHAR) = "'.$this->AIPSCB.'"');
        return ($Status->num_rows() == 1) ? $Status->row('tm_id') : NULL;
    }
    function _db_check_player_exists_in_tournament_judgement_base($tm_id=0,$player_id=0){
        $Status = $this->ci->db->query('SELECT tm_id FROM tournament_judgment_based_participant_list 
            WHERE CAST(tm_id as CHAR) = "'.$tm_id.'" AND CAST(p_userid as CHAR) = "'.$player_id.'" AND CAST(tm_user_id as CHAR) = "'.$this->AIPSCB.'"');
        return ($Status->num_rows() == 1) ? $Status->row('tm_id') : NULL;
    }
    function _db_state_cpo_name($scpo_id=0){
        if (count($this->scpo_names) === 0) {
            $wh=array('is_active'=>1);
            $scpo=$this->ci->db->select('user_id,state_cpo_name')->get_where($this->table2,$wh);
            if ($scpo->num_rows() > 0) {
                foreach ($scpo->result() as $scK => $scV) {
                    if ( ! array_key_exists($scV->user_id,$this->scpo_names)) {
                        $this->scpo_names[$scV->user_id] = $scV->state_cpo_name;
                    }
                }
            }
        }

        return (array_key_exists($scpo_id,$this->scpo_names)) ? $this->scpo_names[$scpo_id] : NULL;
    }
    function _db_set_notification_id(){
        $tm_array = array();
        foreach (jcs_sports_list_indexed() as $index => $text) {
            $tm_id = $this->get_tm_id($index);
            if ($tm_id && !in_array($tm_id,$tm_array)){
                $tm_array[] = $tm_id;
            }
        }
        if (count($tm_array) > 0) {
            $where = array('initiator_id' => $this->AIPSCB,'object_type' => 'tournament_indv_invite','notification_for' => 'tournament_invite');
            $Notf = $this->ci->db->select('notification_id,object_id')->where($where)->where_in('object_id',$tm_array)->get('tournament_notification_main');
            if ($Notf->num_rows() > 0) {
                $loop = array();
                foreach ($Notf->result() as $kT => $vT) {
                    if (!array_key_exists($vT->object_id,$this->tm_plry_n_ary)) {
                        $this->tm_plry_n_ary[$vT->object_id] = $vT->notification_id;
                    }
                }
            }
        }
    }
    // -------------- -------------- -------------- -------------- -------------- --------------
    // HELPER
    // -------------- -------------- -------------- -------------- -------------- --------------
    function gm_to_local_datetime($date, $time_zone){
        $date1 = new DateTime($date);
        $date1->setTimezone(new DateTimeZone($time_zone));
        return $date1->format('Y-m-d H:i:s');
    }
	// -------------- -------------- -------------- -------------- -------------- --------------
}
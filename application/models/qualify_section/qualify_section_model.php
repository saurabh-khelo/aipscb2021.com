<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Qualify_section_model extends CI_model {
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
    }

    function get_players_with_selected_tournament_gender_archeryTemplate($event_id, $player_ids,$tournament,$gender)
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


    /*$config['tm_list_archery2019'] = array();
    $config['tm_list_archery2019']['recurve_division'][1] = 1205;
    $config['tm_list_archery2019']['recurve_division'][2] = 1206;
    $config['tm_list_archery2019']['compound_division'][1] = 1208;
    $config['tm_list_archery2019']['compound_division'][2] = 1207;
    $config['tm_list_archery2019']['indian_round'][1] = 1210;
    $config['tm_list_archery2019']['indian_round'][2] = 1209;*/

    function get_tmList_archeryTemplate($event_id)
    {
        $CI = & get_instance();
        $result_list = $CI->db->query("SELECT `category`,`category_view_name`,`player_gender`,`sport`,`tm`,`to` from  ref_aipcb_21_event_tournament_category_allocation where event_id = '".$event_id."'");
        if($result_list->num_rows() > 0){
            
            foreach($result_list->result() as $value){

                $tm_list[$value->category][$value->player_gender] = $value->tm;
               // $tm_list['tm_list_archeryTemplate'][$value->category][$value->player_gender] = $value->tm;
            }
            return $tm_list;
        }
        else{
            return  NULL;
        }
    }

    /*** Badminton Event ***/
    function get_players_with_selected_tournament_gender_badmintonTemplate($event_id,$player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();
        

        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',$event_id);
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

    /*** Shooting Aipdm Event ***/
    function get_players_with_selected_tournament_gender_shooting_aipdmTemplate($event_id,$player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();

        $regexp = ' player_user_id IS NOT NULL AND player_event REGEXP "[[:<:]]('.$tournament.')[[:>:]]" ';

        $this->db->where('event_id',$event_id);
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

    /*** Golf Event ***/
    function get_players_with_selected_tournament_gender_golf_event_Template($event_id,$player_ids,$tournament,$gender)
    {
        $players = array();
        $players['overall'] = array();

       

        $this->db->where('event_id',$event_id);
        $this->db->where('status','draft');
        $this->db->where('player_gender',$gender);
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
    

}

/*End of file qualify_model.php*/
/*Location: ./application/models/cluster_event/qualify_model.php*/
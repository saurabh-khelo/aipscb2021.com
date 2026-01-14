<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_8_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helpers('cluster_sports');
    }
    function index($event_id,$user_id)
    {
        $bulk = array();

        $event_id= (int) $event_id;
        $user_id= (int) $user_id;

        $sql='SELECT b.*, a.inst_name, c.state_cpo_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_mngr_f3,';
        $sql.='coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8,';
        $sql.='coach_b_f1,coach_b_f2,coach_b_f3,coach_b_f4,coach_b_f5,coach_b_f6,coach_b_f7,coach_b_f8,';
        $sql.='team_captain_f1,team_captain_f3,auth_sign_name,auth_sign_dsgn_text FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
        $sql.='INNER JOIN (SELECT user_id, state_cpo_name FROM aipscb_state_cpo_list) c ON  a.user_id = c.user_id ';
        $obj=$this->ci->db->query($sql);

        $scpo_data = $obj->row(0,'array');
        $bulk['scpo_data'] = $scpo_data;

        $scpo_signature_html = '';

        if (isset($scpo_data) && isset($scpo_data['auth_sign_name']))
        {
            $scpo_signature_html .= '<span>';
            $scpo_signature_html .= $scpo_data['auth_sign_name'];
            $scpo_signature_html .= '</span>';
        }

        if (isset($scpo_data) && isset($scpo_data['auth_sign_dsgn_text']))
        {
            $scpo_signature_html .= '<span>';
            $scpo_signature_html .= $scpo_data['auth_sign_dsgn_text'];
            $scpo_signature_html .= '</span>';

            $scpo_signature_dsgn = ucwords(strtolower($scpo_data['auth_sign_dsgn_text']));
        }
        else
        {
            $scpo_signature_dsgn = '';
        }

        $scpo_signature_html .= '<span>';
        $scpo_signature_html .= $scpo_data['state_cpo_name'];
        $scpo_signature_html .= '</span>';

        $scpo_signature_pdf = '';

        if (isset($scpo_data) && isset($scpo_data['auth_sign_name']))
        {
            $scpo_signature_pdf .= $scpo_data['auth_sign_name'];
            $scpo_signature_pdf .= '<br>';
        }

        if (isset($scpo_data) && isset($scpo_data['auth_sign_dsgn_text']))
        {
            $scpo_signature_pdf .= $scpo_data['auth_sign_dsgn_text'];
        }

        if ($scpo_signature_pdf != '')
        {
            $scpo_signature_pdf .= '<br>';
        }

        $scpo_signature_pdf .= $scpo_data['state_cpo_name'];

        $bulk['scpo_signature_dsgn'] = $scpo_signature_dsgn;
        $bulk['scpo_signature_html'] = $scpo_signature_html;
        $bulk['scpo_signature_pdf'] = $scpo_signature_pdf;

        $sql=' SELECT player_id,player_name,player_gender,player_rank,player_rank_text FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]](volleyball_cls_vb18)[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_vb']=$obj->result();
        $bulk['count_vb']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_gender,player_rank,player_rank_text FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]](basketball_cls_vb18)[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_bb']=$obj->result();
        $bulk['count_bb']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_gender,player_rank,player_rank_text FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]](handball_cls_vb18)[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_hb']=$obj->result();
        $bulk['count_hb']=$obj->num_rows();

        $ref_data = csh_event_8('type_0');
        $ref_data_yoga_men = $ref_data['yoga']['data']['Men'];
        $ref_data_yoga_women = $ref_data['yoga']['data']['Women'];

        $filter_yoga = array();
        $collection_yoga = array();

        foreach ($ref_data_yoga_men as $key_ym => $value_ym)
        {
            if ( ! array_key_exists($key_ym, $collection_yoga))
            {
                $collection_yoga[$key_ym] = array('title'=>$value_ym,'data'=>array(),'count'=>0);
            }

            if ( ! in_array($key_ym, $filter_yoga))
            {
                $filter_yoga[] = $key_ym;
            }
        }

        foreach ($ref_data_yoga_women as $key_yw => $value_yw)
        {
            if ( ! array_key_exists($key_yw, $collection_yoga))
            {
                $collection_yoga[$key_yw] = array('title'=>$value_yw,'data'=>array(),'count'=>0);
            }

            if ( ! in_array($key_yw, $filter_yoga))
            {
                $filter_yoga[] = $key_yw;
            }
        }

        $filter_yoga_regexp = implode('|', $filter_yoga);

        $sql=' SELECT player_id,player_name,player_gender,player_rank,player_rank_text,player_event,player_dob FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$filter_yoga_regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_yg=$obj->result();
        $bulk['count_yg']=$obj->num_rows();

        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $sql.=' AND ((p.`player_id` > 0 AND l.player_id2 > 0) OR (p.`player_id` IS NULL AND l.player_id2 IS NULL)) ';
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $bulk['tplan_mot']=array(
            'bus' => 'Bus',
            'train' => 'Train',
            'air' => 'Air',
            'personal_vehicle' => 'Personal Vehicle'
        );

        $bulk['composition_of_party'] = array(
            'volleyball'=>array(
                1 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                2 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'basketball'=>array(
                1 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                2 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'handball'=>array(
                1 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                2 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'yoga'=>array(
                1 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                2 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'grand_total'=>array(
                1 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                2 => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            )
        );

        foreach ($bulk['bulk_players_vb'] as $players_vb)
        {
            $bulk['composition_of_party']['volleyball'][$players_vb->player_gender][$players_vb->player_rank]++;
            $bulk['composition_of_party']['volleyball'][$players_vb->player_gender]['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_vb->player_gender][$players_vb->player_rank]++;
            $bulk['composition_of_party']['grand_total'][$players_vb->player_gender]['Total']++;
        }

        foreach ($bulk['bulk_players_bb'] as $players_bb)
        {
            $bulk['composition_of_party']['basketball'][$players_bb->player_gender][$players_bb->player_rank]++;
            $bulk['composition_of_party']['basketball'][$players_bb->player_gender]['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_bb->player_gender][$players_bb->player_rank]++;
            $bulk['composition_of_party']['grand_total'][$players_bb->player_gender]['Total']++;
        }

        foreach ($bulk['bulk_players_hb'] as $players_hb)
        {
            $bulk['composition_of_party']['handball'][$players_hb->player_gender][$players_hb->player_rank]++;
            $bulk['composition_of_party']['handball'][$players_hb->player_gender]['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_hb->player_gender][$players_hb->player_rank]++;
            $bulk['composition_of_party']['grand_total'][$players_hb->player_gender]['Total']++;
        }

        foreach ($bulk_players_yg as $players_yg)
        {
            foreach ($collection_yoga as $key_yoga_c => $value_yoga_v)
            {
                if (false === strpos($players_yg->player_event, $key_yoga_c))
                {
                    continue;
                }

                $collection_yoga[$key_yoga_c]['count']++;
                $collection_yoga[$key_yoga_c]['data'][] = $players_yg;
            }

            $bulk['composition_of_party']['yoga'][$players_yg->player_gender][$players_yg->player_rank]++;
            $bulk['composition_of_party']['yoga'][$players_yg->player_gender]['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_yg->player_gender][$players_yg->player_rank]++;
            $bulk['composition_of_party']['grand_total'][$players_yg->player_gender]['Total']++;
        }

        $bulk['gender_ary'] = array(1=>'Male',2=>'Female');

        $bulk['collection_yoga'] = $collection_yoga;

        return $bulk;
    }
}
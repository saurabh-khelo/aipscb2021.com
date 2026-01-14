<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_7_lib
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
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_mngr_f3,coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8,auth_sign_name,auth_sign_dsgn_text FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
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

        $gender = 1;

        $sql=' SELECT player_id,player_name,player_rank,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](swimming_free_style_50_mtr|swimming_free_style_100_mtr|swimming_free_style_200_mtr|swimming_free_style_400_mtr|swimming_free_style_800_mtr|swimming_free_style_1500_mtr|swimming_breast_stroke_50_mtr|swimming_breast_stroke_100_mtr|swimming_breast_stroke_200_mtr|swimming_butterfly_50_mtr|swimming_butterfly_100_mtr|swimming_butterfly_200_mtr|swimming_back_stroke_50_mtr|swimming_back_stroke_100_mtr|swimming_back_stroke_200_mtr|swimming_individual_medley_200_mtr|swimming_individual_medley_400_mtr|swimming_relay_free_style_4x100_mtr|swimming_relay_free_style_4x200_mtr|swimming_relay_medley_4x100_mtr)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_sw=$obj->result();
        $bulk['count_sw']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](diving_spring_board_01_mtr|diving_spring_board_03_mtr|diving_high_board_10_mtr)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_dv=$obj->result();
        $bulk['count_dv']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](cross_country_cls_aq18)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_cc']=$obj->result();
        $bulk['count_cc']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](water_polo_cls_aq18)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_wp']=$obj->result();
        $bulk['count_wp']=$obj->num_rows();

        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ' AND player_gender = 1) l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $sports_ref = csh_event_7('type_0');
        $bulk['swimming_ref_data'] = $sports_ref['swimming']['data'];
        $bulk['diving_ref_data'] = $sports_ref['diving']['data'];

        $bulk['bulk_players_sw'] = array();
        $bulk['bulk_players_dv'] = array();

        $bulk['composition_of_party'] = array(
            'swimming'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'diving'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'water_polo'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'cross_country'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'grand_total'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
        );

        $bulk['nominal_roll'] = array();

        foreach ($bulk_players_sw as $players_sw)
        {
            foreach ($bulk['swimming_ref_data'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_sw']))
                {
                    $bulk['bulk_players_sw'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_sw'][$k_category_s]['count']++;
                $bulk['bulk_players_sw'][$k_category_s]['data'][] = $players_sw;
            }

            $bulk['composition_of_party']['swimming'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['swimming']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $bulk['nominal_roll'][$players_sw->player_id] = array(
                $players_sw->player_rank,
                $players_sw->player_name
            );
        }

        foreach ($bulk_players_dv as $players_dv)
        {
            foreach ($bulk['diving_ref_data'] as $k_category_d => $v_category_d)
            {
                if (false === strpos($players_dv->player_event, $k_category_d))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_d,$bulk['bulk_players_dv']))
                {
                    $bulk['bulk_players_dv'][$k_category_d] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_dv'][$k_category_d]['count']++;
                $bulk['bulk_players_dv'][$k_category_d]['data'][] = $players_dv;
            }

            $bulk['composition_of_party']['diving'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['diving']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $bulk['nominal_roll'][$players_dv->player_id] = array(
                $players_dv->player_rank,
                $players_dv->player_name
            );
        }

        foreach ($bulk['bulk_players_cc'] as $players_cc)
        {
            $bulk['composition_of_party']['cross_country'][$players_cc->player_rank]++;
            $bulk['composition_of_party']['cross_country']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_cc->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $bulk['nominal_roll'][$players_cc->player_id] = array(
                $players_cc->player_rank,
                $players_cc->player_name
            );
        }

        foreach ($bulk['bulk_players_wp'] as $players_wp)
        {
            $bulk['composition_of_party']['water_polo'][$players_wp->player_rank]++;
            $bulk['composition_of_party']['water_polo']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_wp->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $bulk['nominal_roll'][$players_wp->player_id] = array(
                $players_wp->player_rank,
                $players_wp->player_name
            );
        }

        return $bulk;
    }
}
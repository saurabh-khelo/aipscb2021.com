<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class duty_meet_event_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helper(array('cluster_sports','tournament_allocation_helper'));
    }
    function index($event_id,$user_id,$event_data)
    {
        $bulk = array();

        $event_id= (int) $event_id;
        $user_id= (int) $user_id;
        $bulk['event_full_name'] = $event_data->event_name;
        $bulk['event_location'] = $event_data->location;
        $bulk['event_from_to_date'] = get_date_str_for_listing($event_data->ta_start_dt,$event_data->ta_end_dt, 'tour');
        $bulk['state_cpo_name'] = $event_data->state_cpo_name;

        $sql='SELECT b.*, a.inst_name, c.state_cpo_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,auth_sign_name,auth_sign_dsgn_text, ';
        $sql.='team_mngr_f1,team_mngr_f3, ';
        $sql.='coach_b_f1,coach_b_f3, ';
        $sql.='team_captain_f1,team_captain_f3, ';
        $sql.='coach_a_f1,coach_a_f2,coach_a_f4,coach_a_f5,coach_a_f7,coach_a_f8, ';
        $sql.='coach_a_f10,coach_a_f11, ';
        $sql.='coach_a_f13,coach_a_f14, ';
        $sql.='coach_a_f16,coach_a_f17, ';
        $sql.='coach_b_f24,coach_a_f19, ';
        $sql.='coach_b_f6,coach_b_f7, ';
        $sql.='coach_b_f9,coach_b_f10, ';
        $sql.='coach_b_f12,coach_b_f13, ';
        $sql.='coach_b_f15,coach_b_f16, ';
        $sql.='coach_b_f18,coach_b_f19, ';
        $sql.='coach_b_f21,coach_b_f22, ';
        $sql.='extras ';
        $sql.='FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
        $sql.='INNER JOIN (SELECT user_id, state_cpo_name FROM aipscb_state_cpo_list) c ON  a.user_id = c.user_id ';
        $obj=$this->ci->db->query($sql);

        $scpo_data = $obj->row(0,'array');

        $bulk['scpo_data_inst_name']       = array_key_exists('inst_name',$scpo_data)    ? $scpo_data['inst_name'] : '';
        $bulk['name_of_team_manager']      = array_key_exists('team_mngr_f1',$scpo_data) ? $scpo_data['team_mngr_f1'] : '';
        $bulk['mobile_no_of_team_manager'] = array_key_exists('team_mngr_f3',$scpo_data) ? $scpo_data['team_mngr_f3'] : '';
        $bulk['name_of_asst_team_manager'] = array_key_exists('coach_b_f1',$scpo_data)   ? $scpo_data['coach_b_f1'] : '';
        $bulk['asst_team_number']          = array_key_exists('coach_b_f3',$scpo_data)   ? $scpo_data['coach_b_f3'] : '';
        $bulk['name_of_team_captain']      = array_key_exists('team_captain_f1',$scpo_data) ? $scpo_data['team_captain_f1'] : '';
        $bulk['mobile_no_of_team_captain'] = array_key_exists('team_captain_f3',$scpo_data) ? $scpo_data['team_captain_f3'] : '';
        $bulk['name_of_chief_coach']       = array_key_exists('coach_a_f1',$scpo_data) ? $scpo_data['coach_a_f1'] : '';
        $bulk['mobile_no_of_chief_coach']  = array_key_exists('coach_a_f2',$scpo_data) ? $scpo_data['coach_a_f2'] : '';
        $bulk['name_of_asst_coach']        = array_key_exists('coach_a_f4',$scpo_data) ? $scpo_data['coach_a_f4'] : '';
        $bulk['mobile_no_of_asst_coach']   = array_key_exists('coach_a_f5',$scpo_data) ? $scpo_data['coach_a_f5'] : '';
        $bulk['name_of_photo_coach']       = array_key_exists('coach_a_f7',$scpo_data) ? $scpo_data['coach_a_f7'] : '';
        $bulk['mobile_no_of_photo_coach']  = array_key_exists('coach_a_f8',$scpo_data) ? $scpo_data['coach_a_f8'] : '';

        $bulk['name_coach_chief_asc']   = array_key_exists('coach_a_f10',$scpo_data) ? $scpo_data['coach_a_f10'] : '';
        $bulk['number_coach_chief_asc'] = array_key_exists('coach_a_f11',$scpo_data) ? $scpo_data['coach_a_f11'] : '';

        $bulk['name_coach_asst_asc']   = array_key_exists('coach_a_f13',$scpo_data) ? $scpo_data['coach_a_f13'] : '';
        $bulk['number_coach_asst_asc'] = array_key_exists('coach_a_f14',$scpo_data) ? $scpo_data['coach_a_f14'] : '';

        $bulk['name_coach_chief_cac']   = array_key_exists('coach_a_f16',$scpo_data) ? $scpo_data['coach_a_f16'] : '';
        $bulk['number_coach_chief_cac'] = array_key_exists('coach_a_f17',$scpo_data) ? $scpo_data['coach_a_f17'] : '';

        $bulk['name_coach_asst_cac']   = array_key_exists('coach_b_f24',$scpo_data) ? $scpo_data['coach_b_f24'] : '';
        $bulk['number_coach_asst_cac'] = array_key_exists('coach_a_f19',$scpo_data) ? $scpo_data['coach_a_f19'] : '';

        $bulk['name_coach_chief_ph']   = array_key_exists('coach_b_f6',$scpo_data) ? $scpo_data['coach_b_f6'] : '';
        $bulk['number_coach_chief_ph'] = array_key_exists('coach_b_f7',$scpo_data) ? $scpo_data['coach_b_f7'] : '';

        $bulk['name_coach_asst_ph']   = array_key_exists('coach_b_f9',$scpo_data) ? $scpo_data['coach_b_f9'] : '';
        $bulk['number_coach_asst_ph'] = array_key_exists('coach_b_f10',$scpo_data) ? $scpo_data['coach_b_f10'] : '';

        $bulk['name_coach_chief_vid']   = array_key_exists('coach_b_f12',$scpo_data) ? $scpo_data['coach_b_f12'] : '';
        $bulk['number_coach_chief_vid'] = array_key_exists('coach_b_f13',$scpo_data) ? $scpo_data['coach_b_f13'] : '';

        $bulk['name_coach_asst_vid']   = array_key_exists('coach_b_f15',$scpo_data) ? $scpo_data['coach_b_f15'] : '';
        $bulk['number_coach_asst_vid'] = array_key_exists('coach_b_f16',$scpo_data) ? $scpo_data['coach_b_f16'] : '';

        $bulk['name_coach_chief_dc']   = array_key_exists('coach_b_f18',$scpo_data) ? $scpo_data['coach_b_f18'] : '';
        $bulk['number_coach_chief_dc'] = array_key_exists('coach_b_f19',$scpo_data) ? $scpo_data['coach_b_f19'] : '';

        $bulk['name_coach_chief_dc'] = array_key_exists('coach_b_f18', $scpo_data) ? $scpo_data['coach_b_f18'] : '';
        $bulk['number_coach_chief_dc'] = array_key_exists('coach_b_f19', $scpo_data) ? $scpo_data['coach_b_f19'] : '';

        $bulk['name_coach_asst_dc'] = array_key_exists('coach_b_f21', $scpo_data) ? $scpo_data['coach_b_f21'] : '';
        $bulk['number_coach_asst_dc'] = array_key_exists('coach_b_f22', $scpo_data) ? $scpo_data['coach_b_f22'] : '';

        $scpo_signature_html = '';

        if (array_key_exists('auth_sign_name',$scpo_data))
        {
            $scpo_signature_html .= '<span>';
            $scpo_signature_html .= $scpo_data['auth_sign_name'];
            $scpo_signature_html .= '</span>';
        }

        if (array_key_exists('auth_sign_dsgn_text',$scpo_data))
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


        if (array_key_exists('state_cpo_name',$scpo_data))
        {
            $scpo_signature_html .= '<span>';
            $scpo_signature_html .= $scpo_data['state_cpo_name'];
            $scpo_signature_html .= '</span>';
        }

        $scpo_signature_pdf = '<table align="right">';

        if (array_key_exists('auth_sign_name',$scpo_data))
        {
            $scpo_signature_pdf .= '<tr><td align="center"><strong>'.$scpo_data['auth_sign_name'].'</strong></td></tr>';
        }

        if (array_key_exists('auth_sign_dsgn_text',$scpo_data))
        {
            $scpo_signature_pdf .= '<tr><td align="center"><strong>'.$scpo_data['auth_sign_dsgn_text'].'</strong></td></tr>';
        }

        if (array_key_exists('state_cpo_name',$scpo_data))
        {
            $scpo_signature_pdf .= '<tr><td align="center"><strong>'.$scpo_data['state_cpo_name'].'</strong></td></tr>';
        }

        $scpo_signature_pdf .= '</table>';

        $bulk['scpo_signature_dsgn'] = $scpo_signature_dsgn;
        $bulk['scpo_signature_html'] = $scpo_signature_html;
        $bulk['scpo_signature_pdf'] = $scpo_signature_pdf;

        $bulk['no_of_assistant'] = 0;
        $bulk['no_of_ofcl_staff'] = 0;
        $bulk['assistants'] = array();
        $bulk['official_staff'] = array();
        $extras = array_key_exists('extras',$scpo_data) ? json_decode($scpo_data['extras'],true) : array();
        
        if(isset($extras)){
            if (array_key_exists('assistants', $extras))
            {
                if (array_key_exists('count',$extras['assistants']))
                {
                    $bulk['no_of_assistant'] = $extras['assistants']['count'];
                }

                if (array_key_exists('data',$extras['assistants']))
                {
                    $bulk['assistants'] = $extras['assistants']['data'];
                }
            }

            if (array_key_exists('ofc_staff', $extras))
            {
                if (array_key_exists('count',$extras['ofc_staff']))
                {
                    $bulk['no_of_ofcl_staff'] = $extras['ofc_staff']['count'];
                }

                if (array_key_exists('data',$extras['ofc_staff']))
                {
                    $bulk['official_staff'] = $extras['ofc_staff']['data'];
                }
            }

        }

        $ref_data = csh_event_19('type_0');

        $regexp = $ref_data['sai_compt']['data']['reserve'];

        $sql=' SELECT player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_saic_r']=$obj->result();
        $bulk['count_players_saic_r']=$obj->num_rows();

        $regexp_ary = array();

        foreach ($ref_data['sai_compt']['data']['normal'][0]['data'] as $saic_a_k => $saic_a_v)
        {
            $regexp_ary[] = $saic_a_k;
        }

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ary)).')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_saic_a']=$obj->result();
        $bulk['count_players_saic_a']=$obj->num_rows();

        $regexp_ary = array();

        foreach ($ref_data['sai_compt']['data']['normal'][1]['data'] as $saic_b_k => $saic_b_v)
        {
            $regexp_ary[] = $saic_b_k;
        }

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ary)).')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_saic_b']=$obj->result();
        $bulk['count_players_saic_b']=$obj->num_rows();

        $regexp_ary = array();

        foreach ($ref_data['sai_compt']['data']['normal'][2]['data'] as $saic_c_k => $saic_c_v)
        {
            $regexp_ary[] = $saic_c_k;
        }

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ary)).')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_saic_c']=$obj->result();
        $bulk['count_players_saic_c']=$obj->num_rows();

        $regexp = $ref_data['anti_sabotage_check']['data']['reserve'];

        $sql=' SELECT player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_asc_r']=$obj->result();
        $bulk['count_players_asc_r']=$obj->num_rows();

        $regexp_ary = array();

        foreach ($ref_data['anti_sabotage_check']['data']['normal'] as $asc_k => $asc_v)
        {
            $regexp_ary[] = $asc_k;
        }

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ary)).')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_asc']=$obj->result();
        $bulk['count_players_asc']=$obj->num_rows();

        $regexp = $ref_data['computer_awareness_compt']['data']['reserve'];

        $sql=' SELECT player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_cac_r']=$obj->result();
        $bulk['count_players_cac_r']=$obj->num_rows();

        $regexp_ary = array();

        foreach ($ref_data['computer_awareness_compt']['data']['normal'] as $cac_k => $cac_v)
        {
            $regexp_ary[] = $cac_k;
        }

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ary)).')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_cac']=$obj->result();
        $bulk['count_players_cac']=$obj->num_rows();

        $regexp = $ref_data['dog_compt']['data']['reserve'];

        /*$sql=' SELECT player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_dc_r']=$obj->result();
        $bulk['count_players_dc_r']=$obj->num_rows();

        $regexp_ary = array();

        foreach ($ref_data['dog_compt']['data']['normal'] as $dc_k => $dc_v)
        {
            $regexp_ary[] = $dc_k;
        }

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ary)).')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_dc']=$obj->result();
        $bulk['count_players_dc']=$obj->num_rows();*/

        $regexp = $ref_data['photography']['data']['reserve'];

        $sql=' SELECT player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_photo_r']=$obj->result();
        $bulk['count_players_photo_r']=$obj->num_rows();

        $regexp = $ref_data['photography']['data']['normal'];

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_photo']=$obj->result();
        $bulk['count_players_photo']=$obj->num_rows();

        $regexp = $ref_data['videography']['data']['reserve'];

        $sql=' SELECT player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_video_r']=$obj->result();
        $bulk['count_players_video_r']=$obj->num_rows();

        $regexp = $ref_data['videography']['data']['normal'];

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.$regexp.')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_video']=$obj->result();
        $bulk['count_players_video']=$obj->num_rows();

        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $sql.=' AND ((p.`player_id` > 0 AND l.player_id2 > 0) OR (p.`player_id` IS NULL AND l.player_id2 IS NULL)) ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $bulk['tplan_mot']=array(
            'bus' => 'Bus',
            'train' => 'Train',
            'air' => 'Air',
            'personal_vehicle' => 'Personal Vehicle'
        );

        $sql='SELECT squad_id,dog_name,dog_gender,dog_dob,dog_breed,dog_color,dog_mark,dog_rc_no,dog_dt_kennel,dog_pageno_kennel,dog_import_country,dob_pedgr_posn,dog_hndlr_rank,dog_hndlr_name,dog_hndlr_rank2,dog_hndlr_name2,dog_events FROM aipscb_19_dutymeet_dog_squad ';
        $sql.=' WHERE user_id = ' . $user_id . ' AND event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['entry_of_dogs']=$obj->result();

        $sub_categories_ref = csh_event_19('type_2');
        $bulk['sub_categories'] = array();

        foreach ($bulk['bulk_players_saic_a'] as $result1)
        {
            $player_event = array();
            foreach (explode('|', $result1->player_event) as $event)
            {
                if (array_key_exists($event, $sub_categories_ref['sai_compt']))
                {
                    $player_event[] = $sub_categories_ref['sai_compt'][$event];
                }
            }
            $bulk['sub_categories']['sai_compt'][$result1->player_id] = implode('<br>', $player_event);
        }
        foreach ($bulk['bulk_players_saic_b'] as $result2)
        {
            $player_event = array();
            foreach (explode('|', $result2->player_event) as $event)
            {
                if (array_key_exists($event, $sub_categories_ref['sai_compt']))
                {
                    $player_event[] = $sub_categories_ref['sai_compt'][$event];
                }
            }
            $bulk['sub_categories']['sai_compt'][$result2->player_id] = implode('<br>', $player_event);
        }
        foreach ($bulk['bulk_players_saic_c'] as $result6)
        {
            $player_event = array();
            foreach (explode('|', $result6->player_event) as $event)
            {
                if (array_key_exists($event, $sub_categories_ref['sai_compt']))
                {
                    $player_event[] = $sub_categories_ref['sai_compt'][$event];
                }
            }
            $bulk['sub_categories']['sai_compt'][$result6->player_id] = implode('<br>', $player_event);
        }
        foreach ($bulk['bulk_players_asc'] as $result3)
        {
            $player_event = array();
            foreach (explode('|', $result3->player_event) as $event)
            {
                if (array_key_exists($event, $sub_categories_ref['anti_sabotage_check']))
                {
                    $player_event[] = $sub_categories_ref['anti_sabotage_check'][$event];
                }
            }
            $bulk['sub_categories']['anti_sabotage_check'][$result3->player_id] = implode('<br>', $player_event);
        }
        foreach ($bulk['bulk_players_cac'] as $result4)
        {
            $player_event = array();
            foreach (explode('|', $result4->player_event) as $event)
            {
                if (array_key_exists($event, $sub_categories_ref['computer_awareness_compt']))
                {
                    $player_event[] = $sub_categories_ref['computer_awareness_compt'][$event];
                }
            }
            $bulk['sub_categories']['computer_awareness_compt'][$result4->player_id] = implode('<br>', $player_event);
        }

        $bulk['dog_events'] = array();

        foreach ($bulk['entry_of_dogs'] as $result5)
        {
            $dog_events = array();
            foreach (explode('|', $result5->dog_events) as $event)
            {
                if (array_key_exists($event, $sub_categories_ref['dog_compt']))
                {
                    $dog_events[] = $sub_categories_ref['dog_compt'][$event];
                }
            }
            $bulk['dog_events'][$result5->squad_id] = implode('<br>', $dog_events);
        }

        $bulk['gender_ary'] = array(1=>'M',2=>'F');

        return $bulk;
    }
}
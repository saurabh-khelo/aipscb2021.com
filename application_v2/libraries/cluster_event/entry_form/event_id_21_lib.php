<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class event_id_21_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
    }
    function index($event_id,$user_id)
    {
        $bulk = array();
        $event_id= (int) $event_id;
       // $event_id= 34;
        $user_id= (int) $user_id;

         $sql='SELECT b.*, a.inst_name FROM institution_profile a ';
         $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_doc_f1,team_captain_f1,coach_a_f1,coach_b_f1,auth_sign_name,auth_sign_dsgn_text FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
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
        }
        if (isset($scpo_data) && isset($scpo_data['inst_name']))
        {
            $scpo_signature_html .= '<span>';
            $scpo_signature_html .= $scpo_data['inst_name'];
            $scpo_signature_html .= '</span>';
        }

        $scpo_signature_pdf = '';

        if (isset($scpo_data) && isset($scpo_data['auth_sign_name']))
        {
            $scpo_signature_pdf .= '<span>';
            $scpo_signature_pdf .= $scpo_data['auth_sign_name'];
            $scpo_signature_pdf .= '</span><br>';
        }

        if (isset($scpo_data) && isset($scpo_data['auth_sign_dsgn_text']))
        {
            $scpo_signature_pdf .= '<span>';
            $scpo_signature_pdf .= $scpo_data['auth_sign_dsgn_text'];
            $scpo_signature_pdf .= '</span><br>';
        }
        if (isset($scpo_data) && isset($scpo_data['inst_name']))
        {
            $scpo_signature_pdf .= '<span>';
            $scpo_signature_pdf .= $scpo_data['inst_name'];
            $scpo_signature_pdf .= '</span>';
        }


        $bulk['scpo_signature_html'] = $scpo_signature_html;
        $bulk['scpo_signature_pdf'] = $scpo_signature_pdf;

        // $sql='SELECT player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" AND player_gender = "1"';
        // $obj=$this->ci->db->query($sql);
        // $bulk['players_recurve_division_men']=$obj->result();
        // $bulk['count_rdm']=$obj->num_rows();

        // $sql='SELECT player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" AND player_gender = "2"';
        // $obj=$this->ci->db->query($sql);
        // $bulk['players_recurve_division_women']=$obj->result();
        // $bulk['count_rdw']=$obj->num_rows();

        // $sql='SELECT player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](compound_division)[[:>:]]" AND player_gender = "1"';
        // $obj=$this->ci->db->query($sql);
        // $bulk['players_compound_division_men']=$obj->result();
        // $bulk['count_cdm']=$obj->num_rows();

        // $sql='SELECT player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](compound_division)[[:>:]]" AND player_gender = "2"';
        // $obj=$this->ci->db->query($sql);
        // $bulk['players_compound_division_women']=$obj->result();
        // $bulk['count_cdw']=$obj->num_rows();

        // $sql='SELECT player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](indian_round)[[:>:]]" AND player_gender = "1"';
        // $obj=$this->ci->db->query($sql);
        // $bulk['players_indian_round_men']=$obj->result();
        // $bulk['count_irm']=$obj->num_rows();

        // $sql='SELECT player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](indian_round)[[:>:]]" AND player_gender = "2"';
        // $obj=$this->ci->db->query($sql);
        // $bulk['players_indian_round_women']=$obj->result();
        // $bulk['count_irw']=$obj->num_rows();

        $sql='SELECT auth_sign_name,auth_sign_dsgn_text FROM aipscb_19_registered_state_cpo WHERE user_id = ' . $user_id .' and event_id='.$event_id;
        //echo $sql;
        $obj=$this->ci->db->query($sql);

        $bulk['reg_state_cpo']=$obj->row();
       // print_r($bulk['reg_state_cpo']);


        $sql='SELECT inst_name FROM institution_profile WHERE user_id = ' . $user_id;
        //echo $sql;
        $obj=$this->ci->db->query($sql);

        $bulk['state_cpo_dtl']=$obj->row();


      
        $sql='SELECT aipscb_19_player_list.player_name,aipscb_19_player_list.player_rank,aipscb_19_player_list.player_rank_text,aipscb_19_player_list.player_event,aipscb_19_player_list.player_phone,aipscb_19_player_list.player_email,aipscb_19_player_list.extra_field_data,aipscb_19_travel_plans.tplan_date,aipscb_19_travel_plans.tplan_date2,aipscb_19_travel_plans.player_name as player_name2
        FROM aipscb_19_player_list
        LEFT JOIN aipscb_19_travel_plans ON ( aipscb_19_player_list.player_id = aipscb_19_travel_plans.player_id )
        WHERE aipscb_19_player_list.user_id ='.$user_id.'
        AND aipscb_19_player_list.event_id ='.$event_id.'
        UNION SELECT aipscb_19_player_list.player_name,aipscb_19_player_list.player_rank,aipscb_19_player_list.player_rank_text,aipscb_19_player_list.player_event,aipscb_19_player_list.player_phone,aipscb_19_player_list.player_email,aipscb_19_player_list.extra_field_data,aipscb_19_travel_plans.tplan_date,aipscb_19_travel_plans.tplan_date2,aipscb_19_travel_plans.player_name as player_name2
        FROM aipscb_19_player_list
        RIGHT JOIN aipscb_19_travel_plans ON ( aipscb_19_player_list.player_id = aipscb_19_travel_plans.player_id )
        WHERE aipscb_19_travel_plans.user_id ='.$user_id.'
        AND aipscb_19_travel_plans.event_id ='.$event_id;
        $obj=$this->ci->db->query($sql);

        $bulk['entry_form']=$obj->result();
        $bulk['count_ef']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_phone,player_email,player_event,extra_field_data FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id;
        //echo $sql;
        $obj=$this->ci->db->query($sql);

        $bulk['player_list']=$obj->result();
        $bulk['count_players']=$obj->num_rows();
        //echo "<pre>";
        //print_r($bulk['player_list']);

        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        //echo $sql;
        $obj=$this->ci->db->query($sql);

        $bulk['travel_plan']=$obj->result();
        $bulk['count_tr']=$obj->num_rows();



        return $bulk;

     
    }
}
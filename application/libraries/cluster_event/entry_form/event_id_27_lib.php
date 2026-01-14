<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_27_lib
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


         $dynamicFieldIdIndexedArray=array();
         $dataIndexedArray=array();

         $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
         FROM aipscb_19_orgdtl_data a 
         INNER JOIN (
         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 27 AND c.`title_db` = "name" GROUP BY b.dyfield_id
         ) d  ON a.formfield_id = d.formfield_id 
         WHERE a.event_id = 27 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();
         //echo"<pre>";
         //print_r($rgdtl['details']);         
        $x=0;
        $dataIndexedArray=array(0,1,2,3,4,5,6,7,8);
        foreach ($rgdtl['details'] as $key => $value_df) {
            $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

            if($value_df->field_title== 'team_manager_details') {

                $dataIndexedArray[]=0;

            } elseif($value_df->field_title== 'team_captain_details') {

                $dataIndexedArray[]=1;

            } elseif($value_df->field_title== 'doctor_details') {

                $dataIndexedArray[]=2;

            } elseif($value_df->field_title== 'kayaking_coach_details') {

                $dataIndexedArray[]=3;

            } elseif($value_df->field_title== 'kayaking_coach_details_women') {

                $dataIndexedArray[]=4;

            } elseif($value_df->field_title== 'canoeing_coach_details') {

                $dataIndexedArray[]=5;
                
            } elseif($value_df->field_title== 'canoeing_coach_details_women') {

                $dataIndexedArray[]=6;

            } elseif($value_df->field_title== 'rowing_coach_details') {

                $dataIndexedArray[]=7;

            } elseif($value_df->field_title== 'rowing_coach_details_women') {

                $dataIndexedArray[]=8;

            }

        }       

        $bulk['team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
        $bulk['team_captain_details']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';
        $bulk['doctor_details']=isset($rgdtl['details'][$dataIndexedArray[2]]->user_value)?$rgdtl['details'][$dataIndexedArray[2]]->user_value:'-';
        $bulk['kayaking_coach_details']=isset($rgdtl['details'][$dataIndexedArray[3]]->user_value)?$rgdtl['details'][$dataIndexedArray[3]]->user_value:'-';
        $bulk['canoeing_coach_details']=isset($rgdtl['details'][$dataIndexedArray[5]]->user_value)?$rgdtl['details'][$dataIndexedArray[5]]->user_value:'-';
        $bulk['rowing_coach_details']=isset($rgdtl['details'][$dataIndexedArray[7]]->user_value)?$rgdtl['details'][$dataIndexedArray[7]]->user_value:'-';

        $bulk['kayaking_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[4]]->user_value)?$rgdtl['details'][$dataIndexedArray[4]]->user_value:'-';
        $bulk['canoeing_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[6]]->user_value)?$rgdtl['details'][$dataIndexedArray[6]]->user_value:'-';
        $bulk['rowing_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[8]]->user_value)?$rgdtl['details'][$dataIndexedArray[8]]->user_value:'-';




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

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](kayaking_k_m-1-200-mtr|kayaking_k_m-2-200-mtr|kayaking_k_m-4-200-mtr|kayaking_k_m-1-500-mtr|kayaking_k_m-2-500-mtr|kayaking_k_m-4-500-mtr|kayaking_k_m-1-1000-mtr|kayaking_k_m-2-1000-mtr|kayaking_k_m-4-1000-mtr)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_kayaking=$obj->result();
        $bulk['count_kayaking']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](kayaking_k_w-1-200-mtr|kayaking_k_w-2-200-mtr|kayaking_k_w-4-200-mtr|kayaking_k_w-1-500-mtr|kayaking_k_w-2-500-mtr|kayaking_k_w-4-500-mtr|kayaking_k_w-1-1000-mtr|kayaking_k_w-2-1000-mtr|kayaking_k_w-4-1000-mtr)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_kayaking_wm=$obj->result();
        $bulk['count_kayaking_wm']=$obj->num_rows();
     

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](canoeing_c_m-1-200-mtr|canoeing_c_m-2-200-mtr|canoeing_c_m-4-200-mtr|canoeing_c_m-1-500-mtr|canoeing_c_m-2-500-mtr|canoeing_c_m-4-500-mtr|canoeing_c_m-1-1000-mtr|canoeing_c_m-2-1000-mtr|canoeing_c_m-4-1000-mtr)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_canoeing=$obj->result();
        $bulk['count_canoeing']=$obj->num_rows();
       
       $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event FROM aipscb_19_player_list ';
       $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](canoeing_c_w-1-200-mtr|canoeing_c_w-2-200-mtr|canoeing_c_w-4-200-mtr|canoeing_c_w-1-500-mtr|canoeing_c_w-2-500-mtr|canoeing_c_w-4-500-mtr|canoeing_c_w-1-1000-mtr|canoeing_c_w-2-1000-mtr|canoeing_c_w-4-1000-mtr)[[:>:]]") ';
       $obj=$this->ci->db->query($sql);
       $bulk_players_canoeing_wm=$obj->result();
       $bulk['count_canoeing_wm']=$obj->num_rows();



        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](rowing_single_m-scull-500-mtr|rowing_double_m-scull-500-mtr|rowing_coxless_m-pair-500-mtr|rowing_coxless_m-four-500-mtr|rowing_single_m-scull-2000-mtr|rowing_double_m-scull-2000-mtr|rowing_coxless_m-pair-2000-mtr|rowing_coxless_m-four-2000-mtr)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_rowing=$obj->result();
        $bulk['count_rowing']=$obj->num_rows();
        
        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](rowing_single_w-scull-500-mtr|rowing_double_w-scull-500-mtr|rowing_coxless_w-pair-500-mtr|rowing_coxless_w-four-500-mtr|rowing_single_w-scull-2000-mtr|rowing_double_w-scull-2000-mtr|rowing_coxless_w-pair-2000-mtr|rowing_coxless_w-four-2000-mtr)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_rowing_wm=$obj->result();
        $bulk['count_rowing_wm']=$obj->num_rows();


        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ' ) l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

       // $sports_ref = csh_event_27('type_all');

        $sports_ref = csh_event_27('type_m');
        $sports_ref_wm = csh_event_27('type_w');
       // echo "<pre>";
        //print_r($sports_ref);die;
        $bulk['kayaking_ref_data'] = $sports_ref['kayaking']['data'];
        $bulk['kayaking_ref_data_wm'] = $sports_ref_wm['kayaking']['data'];
        $bulk['canoeing_ref_data'] = $sports_ref['canoeing']['data'];
        $bulk['canoeing_ref_data_wm'] = $sports_ref_wm['canoeing']['data'];
        $bulk['rowing_ref_data'] = $sports_ref['rowing']['data'];
        $bulk['rowing_ref_data_wm'] = $sports_ref_wm['rowing']['data'];


        $bulk['bulk_players_kayaking'] = array();
        $bulk['bulk_players_kayaking_wm'] = array();
        $bulk['bulk_players_canoeing'] = array();
        $bulk['bulk_players_canoeing_wm'] = array();
        $bulk['bulk_players_rowing'] = array();
        $bulk['bulk_players_rowing_wm'] = array();

        $bulk['composition_of_party'] = array(
            'kayaking'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),

            'canoeing'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),

            'rowing'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),         

            'grand_total'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
        );

        $bulk['nominal_roll'] = array();

        foreach ($bulk_players_kayaking as $players_sw)
        {
            foreach ($bulk['kayaking_ref_data'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_kayaking']))
                {
                    $bulk['bulk_players_kayaking'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_kayaking'][$k_category_s]['count']++;
                $bulk['bulk_players_kayaking'][$k_category_s]['data'][] = $players_sw;
            }

            $bulk['composition_of_party']['kayaking'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['kayaking']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $prank_k_m="";
            if($players_sw->player_rank=='Other')
                $prank_k_m=ucfirst($players_sw->player_rank_text);
            else
                $prank_k_m=ucfirst($players_sw->player_rank);

            $bulk['nominal_roll'][$players_sw->player_id] = array(
                $prank_k_m,
                $players_sw->player_name
            );
        }

        foreach ($bulk_players_kayaking_wm as $players_sw)
        {
            foreach ($bulk['kayaking_ref_data_wm'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_kayaking_wm']))
                {
                    $bulk['bulk_players_kayaking_wm'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_kayaking_wm'][$k_category_s]['count']++;
                $bulk['bulk_players_kayaking_wm'][$k_category_s]['data'][] = $players_sw;
            }

            $bulk['composition_of_party']['kayaking'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['kayaking']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $prank_k_w="";
            if($players_sw->player_rank=='Other')
             $prank_k_w=ucfirst($players_sw->player_rank_text);
            else
             $prank_k_w=ucfirst($players_sw->player_rank);

            $bulk['nominal_roll'][$players_sw->player_id] = array(
                $prank_k_w,
                $players_sw->player_name
            );
        }


        foreach ($bulk_players_canoeing as $players_dv)
        {
            foreach ($bulk['canoeing_ref_data'] as $k_category_d => $v_category_d)
            {
                if (false === strpos($players_dv->player_event, $k_category_d))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_d,$bulk['bulk_players_canoeing']))
                {
                    $bulk['bulk_players_canoeing'][$k_category_d] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_canoeing'][$k_category_d]['count']++;
                $bulk['bulk_players_canoeing'][$k_category_d]['data'][] = $players_dv;
            }

            $bulk['composition_of_party']['canoeing'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['canoeing']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $prank_c_m="";
            if($players_dv->player_rank=='Other')
             $prank_c_m=ucfirst($players_dv->player_rank_text);
            else
             $prank_c_m=ucfirst($players_dv->player_rank);

            $bulk['nominal_roll'][$players_dv->player_id] = array(
                $prank_c_m,
                $players_dv->player_name
            );
        }

        foreach ($bulk_players_canoeing_wm as $players_dv)
        {
            foreach ($bulk['canoeing_ref_data_wm'] as $k_category_d => $v_category_d)
            {
                if (false === strpos($players_dv->player_event, $k_category_d))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_d,$bulk['bulk_players_canoeing_wm']))
                {
                    $bulk['bulk_players_canoeing_wm'][$k_category_d] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_canoeing_wm'][$k_category_d]['count']++;
                $bulk['bulk_players_canoeing_wm'][$k_category_d]['data'][] = $players_dv;
            }

            $bulk['composition_of_party']['canoeing'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['canoeing']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $prank_c_w="";
            if($players_dv->player_rank=='Other')
             $prank_c_w=ucfirst($players_dv->player_rank_text);
            else
             $prank_c_w=ucfirst($players_dv->player_rank);

            $bulk['nominal_roll'][$players_dv->player_id] = array(
                $prank_c_w,
                $players_dv->player_name
            );
        }


        foreach ($bulk_players_rowing as $players_dv)
        {
            foreach ($bulk['rowing_ref_data'] as $k_category_d => $v_category_d)
            {
                if (false === strpos($players_dv->player_event, $k_category_d))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_d,$bulk['bulk_players_rowing']))
                {
                    $bulk['bulk_players_rowing'][$k_category_d] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_rowing'][$k_category_d]['count']++;
                $bulk['bulk_players_rowing'][$k_category_d]['data'][] = $players_dv;
            }

            $bulk['composition_of_party']['rowing'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['rowing']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $prank_r_m="";
            if($players_dv->player_rank=='Other')
             $prank_r_m=ucfirst($players_dv->player_rank_text);
            else
             $prank_r_m=ucfirst($players_dv->player_rank);


            $bulk['nominal_roll'][$players_dv->player_id] = array(
                $prank_r_m,
                $players_dv->player_name
            );
        }

        foreach ($bulk_players_rowing_wm as $players_dv)
        {
            foreach ($bulk['rowing_ref_data_wm'] as $k_category_d => $v_category_d)
            {
                if (false === strpos($players_dv->player_event, $k_category_d))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_d,$bulk['bulk_players_rowing_wm']))
                {
                    $bulk['bulk_players_rowing_wm'][$k_category_d] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_rowing_wm'][$k_category_d]['count']++;
                $bulk['bulk_players_rowing_wm'][$k_category_d]['data'][] = $players_dv;
            }

            $bulk['composition_of_party']['rowing'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['rowing']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_dv->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $prank_r_w="";
            if($players_dv->player_rank=='Other')
             $prank_r_w=ucfirst($players_dv->player_rank_text);
            else
             $prank_r_w=ucfirst($players_dv->player_rank);

            $bulk['nominal_roll'][$players_dv->player_id] = array(
                $prank_r_w,
                $players_dv->player_name
            );
        }



        return $bulk;
    }
}
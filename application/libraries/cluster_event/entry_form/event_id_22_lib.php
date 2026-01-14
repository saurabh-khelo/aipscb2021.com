<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_22_lib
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
         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 22 AND c.`title_db` = "name" GROUP BY b.dyfield_id
         ) d  ON a.formfield_id = d.formfield_id 
         WHERE a.event_id = 22 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();
         //echo"<pre>";
         //print_r($rgdtl['details']);         
        $x=0;
        $dataIndexedArray=array(0,1);
        foreach ($rgdtl['details'] as $key => $value_df) {
            $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

            if($value_df->field_title== 'team_manager_details') {

                $dataIndexedArray[]=0;

            } elseif($value_df->field_title== 'team_captain_details') {

                $dataIndexedArray[]=1;

            } 
        }       

        $bulk['team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
        $bulk['team_captain_details']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';
        


        // Mobile No 

        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
        FROM aipscb_19_orgdtl_data a 
        INNER JOIN (
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 22 AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = 22 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "mobile_no"';
        
        $obj=$this->ci->db->query($sql);
        $rgdtl['details_mobile']=$obj->result();
        //echo "<pre>";
        //print_r($rgdtl['details_mobile']);
        $x=0;
        foreach ($rgdtl['details_mobile'] as $key => $value_df) {
          $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

          if($value_df->field_title== 'team_manager_details_mobile') {

            $dataIndexedArray[]=0;

          } elseif($value_df->field_title== 'team_captain_details_mobile') {

            $dataIndexedArray[]=1;

          } 



        }

        $bulk['team_manager_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value:'-';
        $bulk['team_captain_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value:'-';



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

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](rifle_100_standing_m|rifle_200_kneeling_m|rifle_300_prone_position_m|rifle_300_snap_shooting_m|rifle_300_mtr3_positions_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_rifle=$obj->result();
        $bulk['count_rifle']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](rifle_100_standing_w|rifle_200_kneeling_w|rifle_300_prone_position_w|rifle_300_snap_shooting_w|rifle_300_mtr3_positions_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_rifle_wm=$obj->result();
        $bulk['count_rifle_wm']=$obj->num_rows();



        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](revolver_15_yards_squating_m|revolver_25_yards_quick_reflex_m|revolver_40_to_30_yards_run_shot_m|revolver_50_yards_snap_shooting_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_revolver=$obj->result();
        $bulk['count_revolver']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](revolver_15_yards_squating_w|revolver_25_yards_quick_reflex_w|revolver_40_to_30_yards_run_shot_w|revolver_50_yards_snap_shooting_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_revolver_wm=$obj->result();
        $bulk['count_revolver_wm']=$obj->num_rows();



        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](carbine_25_yards_batle_crouch_m|carbine_40_yards_standing_m|carbine_50_yards_kneeling_m|carbine_50_yards_snap_shooting_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_carbine=$obj->result();
        $bulk['count_carbine']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](carbine_25_yards_batle_crouch_w|carbine_40_yards_standing_w|carbine_50_yards_kneeling_w|carbine_50_yards_snap_shooting_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_carbine_wm=$obj->result();
        $bulk['count_carbine_wm']=$obj->num_rows();


        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ' ) l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $sports_ref = csh_event_22('type_m');
        $sports_ref_wm = csh_event_22('type_w');
        $bulk['rifle_ref_data'] = $sports_ref['rifle']['data'];
        $bulk['rifle_ref_data_wm'] = $sports_ref_wm['rifle']['data'];
        $bulk['revolver_ref_data'] = $sports_ref['revolver']['data'];
        $bulk['revolver_ref_data_wm'] = $sports_ref_wm['revolver']['data'];
        $bulk['carbine_ref_data'] = $sports_ref['carbine']['data'];
        $bulk['carbine_ref_data_wm'] = $sports_ref_wm['carbine']['data'];


        $bulk['bulk_players_rifle'] = array();
        $bulk['bulk_players_rifle_wm'] = array();
        $bulk['bulk_players_revolver'] = array();
        $bulk['bulk_players_revolver_wm'] = array();
        $bulk['bulk_players_carbine'] = array();
        $bulk['bulk_players_carbine_wm'] = array();

        $bulk['composition_of_party'] = array(
            'rifle'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),

            'revolver'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),

            'carbine'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),         

            'grand_total'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
        );

        $bulk['nominal_roll'] = array();

        foreach ($bulk_players_rifle as $players_sw)
        {
            foreach ($bulk['rifle_ref_data'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_rifle']))
                {
                    $bulk['bulk_players_rifle'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_rifle'][$k_category_s]['count']++;
                $bulk['bulk_players_rifle'][$k_category_s]['data'][] = $players_sw;
            }

            $p_rank = (string) $players_sw->player_rank;
            $p_rank = $p_rank==""?"Other":$p_rank;
          

            $bulk['composition_of_party']['rifle'][$p_rank]++;
            $bulk['composition_of_party']['rifle']['Total']++;
            $bulk['composition_of_party']['grand_total'][$p_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $prank_k_m="";
            if($players_sw->player_rank=='Other')
                $prank_k_m=ucfirst($players_sw->player_rank_text);
            else
                $prank_k_m=ucfirst($players_sw->player_rank);

            $bulk['nominal_roll'][$players_sw->player_id] = array(
                $prank_k_m,
                $players_sw->player_name,
                $players_sw->extra_field_data
            );
        }

        foreach ($bulk_players_rifle_wm as $players_sw)
        {
            foreach ($bulk['rifle_ref_data_wm'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_rifle_wm']))
                {
                    $bulk['bulk_players_rifle_wm'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_rifle_wm'][$k_category_s]['count']++;
                $bulk['bulk_players_rifle_wm'][$k_category_s]['data'][] = $players_sw;
            }
            $p_rank = (string) $players_sw->player_rank;
            $p_rank = $p_rank==""?"Other":$p_rank;
            $bulk['composition_of_party']['rifle'][$p_rank]++;
            $bulk['composition_of_party']['rifle']['Total']++;
            $bulk['composition_of_party']['grand_total'][$p_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $prank_k_w="";
            if($players_sw->player_rank=='Other')
               $prank_k_w=ucfirst($players_sw->player_rank_text);
           else
               $prank_k_w=ucfirst($players_sw->player_rank);

           $bulk['nominal_roll'][$players_sw->player_id] = array(
            $prank_k_w,
            $players_sw->player_name,
            $players_sw->extra_field_data
        );
       }


       foreach ($bulk_players_revolver as $players_dv)
       {
        foreach ($bulk['revolver_ref_data'] as $k_category_d => $v_category_d)
        {
            if (false === strpos($players_dv->player_event, $k_category_d))
            {
                continue;
            }

            if ( ! array_key_exists($k_category_d,$bulk['bulk_players_revolver']))
            {
                $bulk['bulk_players_revolver'][$k_category_d] = array('count'=>0,'data'=>array());
            }

            $bulk['bulk_players_revolver'][$k_category_d]['count']++;
            $bulk['bulk_players_revolver'][$k_category_d]['data'][] = $players_dv;
        }
        $p_rank = (string) $players_dv->player_rank;
        $p_rank = $p_rank==""?"Other":$p_rank;
        $bulk['composition_of_party']['revolver'][$p_rank]++;
        $bulk['composition_of_party']['revolver']['Total']++;
        $bulk['composition_of_party']['grand_total'][$p_rank]++;
        $bulk['composition_of_party']['grand_total']['Total']++;

        $prank_c_m="";
        if($players_dv->player_rank=='Other')
           $prank_c_m=ucfirst($players_dv->player_rank_text);
       else
           $prank_c_m=ucfirst($players_dv->player_rank);

       $bulk['nominal_roll'][$players_dv->player_id] = array(
        $prank_c_m,
        $players_dv->player_name,
        $players_dv->extra_field_data
    );
   }

   foreach ($bulk_players_revolver_wm as $players_dv)
   {
    foreach ($bulk['revolver_ref_data_wm'] as $k_category_d => $v_category_d)
    {
        if (false === strpos($players_dv->player_event, $k_category_d))
        {
            continue;
        }

        if ( ! array_key_exists($k_category_d,$bulk['bulk_players_revolver_wm']))
        {
            $bulk['bulk_players_revolver_wm'][$k_category_d] = array('count'=>0,'data'=>array());
        }

        $bulk['bulk_players_revolver_wm'][$k_category_d]['count']++;
        $bulk['bulk_players_revolver_wm'][$k_category_d]['data'][] = $players_dv;
    }
    $p_rank = (string) $players_dv->player_rank;
    $p_rank = $p_rank==""?"Other":$p_rank;
    $bulk['composition_of_party']['revolver'][$p_rank]++;
    $bulk['composition_of_party']['revolver']['Total']++;
    $bulk['composition_of_party']['grand_total'][$p_rank]++;
    $bulk['composition_of_party']['grand_total']['Total']++;

    $prank_c_w="";
    if($players_dv->player_rank=='Other')
       $prank_c_w=ucfirst($players_dv->player_rank_text);
   else
       $prank_c_w=ucfirst($players_dv->player_rank);

   $bulk['nominal_roll'][$players_dv->player_id] = array(
    $prank_c_w,
    $players_dv->player_name,
    $players_dv->extra_field_data
);
}


foreach ($bulk_players_carbine as $players_dv)
{
    foreach ($bulk['carbine_ref_data'] as $k_category_d => $v_category_d)
    {
        if (false === strpos($players_dv->player_event, $k_category_d))
        {
            continue;
        }

        if ( ! array_key_exists($k_category_d,$bulk['bulk_players_carbine']))
        {
            $bulk['bulk_players_carbine'][$k_category_d] = array('count'=>0,'data'=>array());
        }

        $bulk['bulk_players_carbine'][$k_category_d]['count']++;
        $bulk['bulk_players_carbine'][$k_category_d]['data'][] = $players_dv;
    }
    $p_rank = (string) $players_dv->player_rank;
    $p_rank = $p_rank==""?"Other":$p_rank;
    $bulk['composition_of_party']['carbine'][$p_rank]++;
    $bulk['composition_of_party']['carbine']['Total']++;
    $bulk['composition_of_party']['grand_total'][$p_rank]++;
    $bulk['composition_of_party']['grand_total']['Total']++;

    $prank_r_m="";
    if($players_dv->player_rank=='Other')
       $prank_r_m=ucfirst($players_dv->player_rank_text);
   else
       $prank_r_m=ucfirst($players_dv->player_rank);


   $bulk['nominal_roll'][$players_dv->player_id] = array(
    $prank_r_m,
    $players_dv->player_name,
    $players_dv->extra_field_data
);
}

foreach ($bulk_players_carbine_wm as $players_dv)
{
    foreach ($bulk['carbine_ref_data_wm'] as $k_category_d => $v_category_d)
    {
        if (false === strpos($players_dv->player_event, $k_category_d))
        {
            continue;
        }

        if ( ! array_key_exists($k_category_d,$bulk['bulk_players_carbine_wm']))
        {
            $bulk['bulk_players_carbine_wm'][$k_category_d] = array('count'=>0,'data'=>array());
        }

        $bulk['bulk_players_carbine_wm'][$k_category_d]['count']++;
        $bulk['bulk_players_carbine_wm'][$k_category_d]['data'][] = $players_dv;
    }
    $p_rank = (string) $players_dv->player_rank;
    $p_rank = $p_rank==""?"Other":$p_rank;
    $bulk['composition_of_party']['carbine'][$p_rank]++;
    $bulk['composition_of_party']['carbine']['Total']++;
    $bulk['composition_of_party']['grand_total'][$p_rank]++;
    $bulk['composition_of_party']['grand_total']['Total']++;

    $prank_r_w="";
    if($players_dv->player_rank=='Other')
       $prank_r_w=ucfirst($players_dv->player_rank_text);
   else
       $prank_r_w=ucfirst($players_dv->player_rank);

   $bulk['nominal_roll'][$players_dv->player_id] = array(
    $prank_r_w,
    $players_dv->player_name,
    $players_dv->extra_field_data,
);
}



return $bulk;
}
}
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_30_lib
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
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 30 GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = 30 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();
        //echo "<pre>";
       // print_r($rgdtl['details']);
        
        $x=0;
        $dataIndexedArray=array(0,1,2,3,4,5,6,7,8,9);
        foreach ($rgdtl['details'] as $key => $value_df) {
          $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

          if($value_df->field_title== 'team_manager_details_volleyball') {

            $dataIndexedArray[]=0;

          } elseif($value_df->field_title== 'team_captain_details_volleyball') {

            $dataIndexedArray[]=1;

          } elseif($value_df->field_title== 'volleyball_coach_details_men') {

            $dataIndexedArray[]=2;

          } elseif($value_df->field_title== 'volleyball_coach_details_women') {

            $dataIndexedArray[]=3;

          } elseif($value_df->field_title== 'basketball_coach_details_men') {

            $dataIndexedArray[]=4;

          } elseif($value_df->field_title== 'basketball_coach_details_women') {

            $dataIndexedArray[]=5;

          } elseif($value_df->field_title== 'handball_coach_details_men') {

            $dataIndexedArray[]=6;

          } elseif($value_df->field_title== 'handball_coach_details_women') {

            $dataIndexedArray[]=7;

          } elseif($value_df->field_title== 'yoga_coach_details_men') {

            $dataIndexedArray[]=8;

          } elseif($value_df->field_title== 'yoga_coach_details_women') {

            $dataIndexedArray[]=9;

          }  



        }


        $bulk['team_manager_details_volleyball']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
        $bulk['team_captain_details_volleyball']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';
        $bulk['volleyball_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[2]]->user_value)?$rgdtl['details'][$dataIndexedArray[2]]->user_value:'-';
        $bulk['volleyball_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[3]]->user_value)?$rgdtl['details'][$dataIndexedArray[3]]->user_value:'-';

     
        $bulk['basketball_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[4]]->user_value)?$rgdtl['details'][$dataIndexedArray[4]]->user_value:'-';
        $bulk['basketball_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[5]]->user_value)?$rgdtl['details'][$dataIndexedArray[5]]->user_value:'-';


       
        $bulk['handball_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[6]]->user_value)?$rgdtl['details'][$dataIndexedArray[6]]->user_value:'-';
        $bulk['handball_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[7]]->user_value)?$rgdtl['details'][$dataIndexedArray[7]]->user_value:'-';

      

        $bulk['yoga_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[8]]->user_value)?$rgdtl['details'][$dataIndexedArray[8]]->user_value:'-';

        $bulk['yoga_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[9]]->user_value)?$rgdtl['details'][$dataIndexedArray[9]]->user_value:'-';


        // Mobile No 

        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
        FROM aipscb_19_orgdtl_data a 
        INNER JOIN (
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 30 AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = 30 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "mobile_no"';
        
        $obj=$this->ci->db->query($sql);
        $rgdtl['details_mobile']=$obj->result();
        //echo "<pre>";
        //print_r($rgdtl['details_mobile']);
        $x=0;
        foreach ($rgdtl['details_mobile'] as $key => $value_df) {
          $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

          if($value_df->field_title== 'team_manager_details_volleyball_mobile') {

            $dataIndexedArray[]=0;

          } elseif($value_df->field_title== 'team_captain_details_volleyball_mobile') {

            $dataIndexedArray[]=1;

          } elseif($value_df->field_title== 'volleyball_coach_details_men_mobile') {

            $dataIndexedArray[]=2;

          } elseif($value_df->field_title== 'volleyball_coach_details_women_mobile') {

            $dataIndexedArray[]=3;

          } elseif($value_df->field_title== 'basketball_coach_details_men_mobile') {

            $dataIndexedArray[]=4;

          } elseif($value_df->field_title== 'basketball_coach_details_women_mobile') {

            $dataIndexedArray[]=5;

          } elseif($value_df->field_title== 'handball_coach_details_men_mobile') {

            $dataIndexedArray[]=6;

          } elseif($value_df->field_title== 'handball_coach_details_women_mobile') {

            $dataIndexedArray[]=7;

          }  elseif($value_df->field_title== 'yoga_coach_details_men_mobile') {

            $dataIndexedArray[]=8;

          } elseif($value_df->field_title== 'yoga_coach_details_women_mobile') {

            $dataIndexedArray[]=9;

          }



        }

        $bulk['team_manager_details_volleyball_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value:'-';
        $bulk['team_captain_details_volleyball_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value:'-';
        $bulk['volleyball_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[2]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[2]]->user_value:'-';
        $bulk['volleyball_coach_details_women_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[3]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[3]]->user_value:'-';


        $bulk['basketball_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[4]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[4]]->user_value:'-';
        $bulk['basketball_coach_details_women_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[5]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[5]]->user_value:'-';


        $bulk['handball_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[6]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[6]]->user_value:'-';
        $bulk['handball_coach_details_women_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[7]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[7]]->user_value:'-';


       
        $bulk['yoga_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[8]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[8]]->user_value:'-';
        $bulk['yoga_coach_details_women_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[9]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[9]]->user_value:'-';












        $sql='SELECT b.*, a.inst_name, c.state_cpo_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_mngr_f3,';
        $sql.='coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8,';
        $sql.='coach_b_f1,coach_b_f2,coach_b_f3,coach_b_f4,coach_b_f5,coach_b_f6,coach_b_f7,coach_b_f8,';
        $sql.='team_captain_f1,team_captain_f3,auth_sign_name,auth_sign_dsgn_text,extras FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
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


         $bulk['no_of_ofcl_staff'] = 0;        
         $bulk['official_staff'] = array();
         $bulk['no_of_ofcl_staff_men'] = 0;
         $bulk['no_of_ofcl_staff_women'] = 0;
         $extras = array_key_exists('extras',$scpo_data) ? json_decode($scpo_data['extras'],true) : array();
         
         if(isset($extras)){
        
        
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
            if (array_key_exists('data',$extras['ofc_staff']))
            {
                $bulk['official_staff'] = $extras['ofc_staff']['data'];

            foreach ($bulk['official_staff'] as $srno => $ofcl_staf){

              
                if($ofcl_staf['gender']==1){
                    $bulk['no_of_ofcl_staff_men']=$bulk['no_of_ofcl_staff_men']+1;
                }else{
                    $bulk['no_of_ofcl_staff_women']=$bulk['no_of_ofcl_staff_women']+1;
                }
            }

            }
        }
        }

        $sql=' SELECT player_id,player_name,player_gender,player_rank,player_rank_text FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]](volleyball_cls_vb19)[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_vb']=$obj->result();
        $bulk['count_vb']=$obj->num_rows();
        //echo "<pre>";
        //print_r($bulk['bulk_players_vb']);
        $sql=' SELECT player_id,player_name,player_gender,player_rank,player_rank_text FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]](basketball_cls_vb19)[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_bb']=$obj->result();
        $bulk['count_bb']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_gender,player_rank,player_rank_text FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]](handball_cls_vb19)[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['bulk_players_hb']=$obj->result();
        $bulk['count_hb']=$obj->num_rows();

        $ref_data = csh_event_30('type_0');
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
           
            $rank=$players_vb->player_rank;
            if(!isset($players_vb->player_rank)){
                $rank='Other';
            }
            $bulk['composition_of_party']['volleyball'][$players_vb->player_gender][$rank]++;
            $bulk['composition_of_party']['volleyball'][$players_vb->player_gender]['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_vb->player_gender][$rank]++;
            $bulk['composition_of_party']['grand_total'][$players_vb->player_gender]['Total']++;
        }

        foreach ($bulk['bulk_players_bb'] as $players_bb)
        {
            $rankb=$players_bb->player_rank;
            if(!isset($players_bb->player_rank)){
                $rankb='Other';
            }
            $bulk['composition_of_party']['basketball'][$players_bb->player_gender][$rankb]++;
            $bulk['composition_of_party']['basketball'][$players_bb->player_gender]['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_bb->player_gender][$rankb]++;
            $bulk['composition_of_party']['grand_total'][$players_bb->player_gender]['Total']++;
        }

        foreach ($bulk['bulk_players_hb'] as $players_hb)
        {
            $rankhb=$players_hb->player_rank;
            if(!isset($players_hb->player_rank)){
                $rankhb='Other';
            }
            $bulk['composition_of_party']['handball'][$players_hb->player_gender][$rankhb]++;
            $bulk['composition_of_party']['handball'][$players_hb->player_gender]['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_hb->player_gender][$rankhb]++;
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
            $rankyg=$players_yg->player_rank;
            if(!isset($players_yg->player_rank)){
                $rankyg='Other';
            }
            $bulk['composition_of_party']['yoga'][$players_yg->player_gender][$rankyg]++;
            $bulk['composition_of_party']['yoga'][$players_yg->player_gender]['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_yg->player_gender][$rankyg]++;
            $bulk['composition_of_party']['grand_total'][$players_yg->player_gender]['Total']++;
        }

        $bulk['gender_ary'] = array(1=>'Male',2=>'Female');

        $bulk['collection_yoga'] = $collection_yoga;




        $sql='SELECT player_gender, ';
        $sql.=' COUNT(CASE WHEN player_rank = "GO" THEN player_rank END) GO, ';
        $sql.=' COUNT(CASE WHEN player_rank = "INSP" THEN player_rank END) INSP, ';
        $sql.=' COUNT(CASE WHEN player_rank = "SI" THEN player_rank END) SI, ';
        $sql.=' COUNT(CASE WHEN player_rank = "ASI" THEN player_rank END) ASI, ';
        $sql.=' COUNT(CASE WHEN player_rank = "Head Constable" THEN player_rank END) "Head Constable", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Constable" THEN player_rank END) "Constable", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Class IV" THEN player_rank END) "Class IV", ';      
        $sql.=' COUNT(CASE WHEN player_rank = "Other" THEN player_rank END) "Other" ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id ;
        $sql.=' GROUP BY player_gender ';
        $obj=$this->ci->db->query($sql);
        $party_composition = $obj->result('array');
        $bulk['party_composition'] = array(
            'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
        );

        
        foreach ($party_composition as $nrrw_k => $nrrw_v)
        {
            if ($nrrw_v['player_gender'] == 1)
            {
                $bulk['party_composition']['men']['GO']             = $nrrw_v['GO'];
                $bulk['party_composition']['men']['INSP']           = $nrrw_v['INSP'];
                $bulk['party_composition']['men']['SI']             = $nrrw_v['SI'];
                $bulk['party_composition']['men']['ASI']            = $nrrw_v['ASI'];
                $bulk['party_composition']['men']['Head Constable'] = $nrrw_v['Head Constable'];
                $bulk['party_composition']['men']['Constable']      = $nrrw_v['Constable'];
                $bulk['party_composition']['men']['Class IV']       = $nrrw_v['Class IV'];              
                $bulk['party_composition']['men']['Other']          = $nrrw_v['Other'];
                //$bulk['party_composition']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];*/
                $bulk['party_composition']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];
            }
            else if ($nrrw_v['player_gender'] == 2)
            {
                $bulk['party_composition']['women']['GO']             = $nrrw_v['GO'];
                $bulk['party_composition']['women']['INSP']           = $nrrw_v['INSP'];
                $bulk['party_composition']['women']['SI']             = $nrrw_v['SI'];
                $bulk['party_composition']['women']['ASI']            = $nrrw_v['ASI'];
                $bulk['party_composition']['women']['Head Constable'] = $nrrw_v['Head Constable'];
                $bulk['party_composition']['women']['Constable']      = $nrrw_v['Constable'];
                $bulk['party_composition']['women']['Class IV']       = $nrrw_v['Class IV'];
               
                $bulk['party_composition']['women']['Other']          = $nrrw_v['Other'];
                //$bulk['party_composition']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];*/
                $bulk['party_composition']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];
            }
        }


        return $bulk;
    }
}
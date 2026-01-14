<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_23_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helpers('cluster_sports');
    }
    function get_event_text($result){


      if($result){
        $tournament_name=$result;
        $sports_list = csh_event_23('type_1');
        $added_tournament = explode('|', $tournament_name);

        $name_of_tournament = '';

        $f1=1;
        $f2=1;
        $count=0;
                
        $x=0;
        foreach ($added_tournament as $tournament)
        {

           
            $ref_data_category = $sports_list[$tournament];            
           

            if (array_key_exists($tournament,$sports_list))
            {
                $tm_data = $sports_list[$tournament];

                if ($name_of_tournament == '')
                {
                    //$name_of_tournament .= $tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' <br>'.$tm_data['t2'].' - '.$tm_data['t'].'<br>';
                    }
                    else
                    {
                        $name_of_tournament .= ''.$tm_data['t'].'<br>';
                    }
                }
                else
                {
                    //$name_of_tournament .= '<br>'.$tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ''.$tm_data['t2'].' - '.$tm_data['t'].'<br>';
                    }
                    else
                    {
                        $name_of_tournament .= ''.$tm_data['t'].'<br>';
                    }
                }
            }
          
        }

        
        return $name_of_tournament;
      }
      return '';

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
         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 23 AND c.`title_db` = "name" GROUP BY b.dyfield_id
         ) d  ON a.formfield_id = d.formfield_id 
         WHERE a.event_id = 23 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();
        // echo"<pre>";
         //print_r($rgdtl['details']);         
        $x=0;
        $dataIndexedArray=array(0,1,2,3,4,5,6,7);
        foreach ($rgdtl['details'] as $key => $value_df) {
            $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

            if($value_df->field_title== 'team_manager_details') {

                $dataIndexedArray[]=0;

            } elseif($value_df->field_title== 'asst_team_manager_details') {

                $dataIndexedArray[]=1;

            
            } elseif($value_df->field_title== 'team_captain_details') {

                $dataIndexedArray[]=2;

            
            } elseif($value_df->field_title== 'coach_details') {

                $dataIndexedArray[]=3;

            
            } elseif($value_df->field_title== 'asst_coach_details') {

                $dataIndexedArray[]=4;

            } elseif($value_df->field_title== 'visiting_officers_details') {

                $dataIndexedArray[]=5;

            }elseif($value_df->field_title== 'coach_details_women') {

                $dataIndexedArray[]=6;

            }elseif($value_df->field_title== 'asst_coach_details_women') {

                $dataIndexedArray[]=7;

            }  
        }       

        $bulk['team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'';
        $bulk['asst_team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'';
        $bulk['team_captain_details']=isset($rgdtl['details'][$dataIndexedArray[2]]->user_value)?$rgdtl['details'][$dataIndexedArray[2]]->user_value:'';
        $bulk['coach_details']=isset($rgdtl['details'][$dataIndexedArray[3]]->user_value)?$rgdtl['details'][$dataIndexedArray[3]]->user_value:'';
        $bulk['asst_coach_details']=isset($rgdtl['details'][$dataIndexedArray[4]]->user_value)?$rgdtl['details'][$dataIndexedArray[4]]->user_value:'';
        $bulk['visiting_officers_details']=isset($rgdtl['details'][$dataIndexedArray[5]]->user_value)?$rgdtl['details'][$dataIndexedArray[5]]->user_value:'';
        $bulk['coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[6]]->user_value)?$rgdtl['details'][$dataIndexedArray[6]]->user_value:'';
        $bulk['asst_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[7]]->user_value)?$rgdtl['details'][$dataIndexedArray[7]]->user_value:'';


        //designation

         $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
         FROM aipscb_19_orgdtl_data a 
         INNER JOIN (
         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 23 AND c.`title_db` = "designation" GROUP BY b.dyfield_id
         ) d  ON a.formfield_id = d.formfield_id 
         WHERE a.event_id = 23 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "designation"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();               
        $x=0;
        $dataIndexedArrays=array(0,1,2,3,4,5,6,7);
        foreach ($rgdtl['details'] as $key => $value_df) {
            $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

            if($value_df->field_title== 'visiting_officers_details') {

                $dataIndexedArrays[]=5;

            }
        } 
 
        $bulk['visiting_officers_details_designation']=isset($rgdtl['details'][$dataIndexedArrays[5]]->user_value)?$rgdtl['details'][$dataIndexedArrays[5]]->user_value:'-';




        $sql='SELECT b.*, a.inst_name, c.state_cpo_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_mngr_f3,coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8,auth_sign_name,auth_sign_dsgn_text,extras FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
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

        $gender = 1;

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](track_100_mtr_run_m|track_200_mtr_run_m|track_400_mtr_run_m|track_800_mtr_run_m|track_1500_mtr_run_m|track_5000_mtr_run_m|track_10000_mtr_run_m|track_110_mtr_hurdles_m|track_400_mtr_hurdles_m|track_3000_mtr_steeple_chase_m|track_marathon_m|track_20km_walk_m|track_decathlon_m|track_4x100_mtr_relay_m|track_4x400_mtr_relay_m|track_100_mtr_run_reserve_m|track_200_mtr_run_reserve_m|track_400_mtr_run_reserve_m|track_800_mtr_run_reserve_m|track_1500_mtr_run_reserve_m|track_5000_mtr_run_reserve_m|track_10000_mtr_run_reserve_m|track_110_mtr_hurdles_reserve_m|track_400_mtr_hurdles_reserve_m|track_3000_mtr_steeple_chase_reserve_m|track_marathon_reserve_m|track_20km_walk_reserve_m|track_decathlon_reserve_m|track_4x100_mtr_relay_reserve_m|track_4x400_mtr_relay_reserve_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_track=$obj->result();
        $bulk_players_track_reserve=$obj->result();
        $bulk['count_track']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](track_100_mtr_run_w|track_200_mtr_run_w|track_400_mtr_run_w|track_800_mtr_run_w|track_1500_mtr_run_w|track_5000_mtr_run_w|track_10000_mtr_run_w|track_100_mtr_hurdles_w|track_400_mtr_hurdles_w|track_3000_mtr_steeple_chase_w|track_marathon_w|track_10km_walk_w|track_decathlon_w|track_4x100_mtr_relay_w|track_4x400_mtr_relay_w|track_100_mtr_run_reserve_w|track_200_mtr_run_reserve_w|track_400_mtr_run_reserve_w|track_800_mtr_run_reserve_w|track_1500_mtr_run_reserve_w|track_5000_mtr_run_reserve_w|track_10000_mtr_run_reserve_w|track_100_mtr_hurdles_reserve_w|track_400_mtr_hurdles_reserve_w|track_3000_mtr_steeple_chase_reserve_w|track_marathon_reserve_w|track_10km_walk_reserve_w|track_decathlon_reserve_w|track_4x100_mtr_relay_reserve_w|track_4x400_mtr_relay_reserve_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_track_wm=$obj->result();
        $bulk['count_track_wm']=$obj->num_rows();


        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](field_long_jump_m|field_high_jump_m|field_triple_jump_m|field_pole_vault_m|field_shot_put_m|field_discus_throw_m|field_hammer_throw_m|field_jeevlin_throw_m|field_long_jump_reserve_m|field_high_jump_reserve_m|field_triple_jump_reserve_m|field_pole_vault_reserve_m|field_shot_put_reserve_m|field_discus_throw_reserve_m|field_hammer_throw_reserve_m|field_jeevlin_throw_reserve_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_field=$obj->result();
        $bulk['count_field']=$obj->num_rows();
      
        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](field_long_jump_w|field_high_jump_w|field_triple_jump_w|field_pole_vault_w|field_shot_put_w|field_discus_throw_w|field_hammer_throw_w|field_jeevlin_throw_w|field_long_jump_reserve_w|field_high_jump_reserve_w|field_triple_jump_reserve_w|field_pole_vault_reserve_w|field_shot_put_reserve_w|field_discus_throw_reserve_w|field_hammer_throw_reserve_w|field_jeevlin_throw_reserve_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_field_wm=$obj->result();
        $bulk['count_field_wm']=$obj->num_rows();



        


        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ' ) l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $sports_ref = csh_event_23('type_m');
        $sports_ref_wm = csh_event_23('type_w');
       // echo "<pre>";
        //print_r($sports_ref_wm);
        $bulk['track_ref_data'] = $sports_ref['track']['data'];
        $bulk['track_ref_data_wm'] = $sports_ref_wm['track']['data'];
        $bulk['field_ref_data'] = $sports_ref['field']['data'];
        $bulk['field_ref_data_wm'] = $sports_ref_wm['field']['data'];
       


        $bulk['bulk_players_track'] = array();
        $bulk['bulk_players_track_wm'] = array();
        $bulk['bulk_players_field'] = array();
        $bulk['bulk_players_field_wm'] = array();
       

        $bulk['composition_of_party'] = array(
            'track'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),

            'field'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
                 

            'grand_total'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'track_m'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'track_w'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'field_m'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'field_w'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'marathon_m'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'decathlo_m'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0)
        );

        $bulk['nominal_roll'] = array();
        $trackM=0;
        $trackW=0;
        $fieldM=0;
        $fieldW=0;
        //echo "<pre>";
        //print_r($bulk_players_track);
        $officersmes=0;
        $orsmes=0;
        $sosmes=0;
        $gosmes=0;
        $othmes=0;
        $officersbed=0;
        $orsbed=0;
        $sosbed=0;
        $gosbed=0;
        $othbed=0;

        foreach ($bulk_players_track as $players_sw)
        {
           
            $data=json_decode($players_sw->extra_field_data);
            if($players_sw->player_rank=='Subedar' || $players_sw->player_rank=='Major' ){  
                if($data->messing=='yes'){
                   $officersmes=$officersmes+1; 
                }
                if($data->bedding=='yes'){
                   $officersbed=$officersbed+1;
                }
            } else if($players_sw->player_rank=='Constable' || $players_sw->player_rank=='Head Constable' ){ 
               if($data->messing=='yes'){
                    $orsmes=$orsmes+1; 
                }
                if($data->bedding=='yes'){
                   $orsbed=$orsbed+1;
                }
            } else if($players_sw->player_rank=='SI' || $players_sw->player_rank=='ASI' || $players_sw->player_rank=='INSP' ||$players_sw->player_rank=='Class IV' ){  
                if($data->messing=='yes'){
                    $sosmes=$sosmes+1; 
                 }
                 if($data->bedding=='yes'){
                    $sosbed=$sosbed+1; 
                 }
            } else if($players_sw->player_rank=='GO'){  
                if($data->messing=='yes'){
                     $gosmes=$gosmes+1; 
                }
                if($data->bedding=='yes'){
                   $gosbed=$gosbed+1; 
                }
            } else{
                if($data->messing=='yes'){
                     $othmes=$othmes+1; 
                }
                if($data->bedding=='yes'){
                   $othbed=$othbed+1;
                }  
            }

            
           
            foreach ($bulk['track_ref_data'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }
                
             
                $mevent_m[]=substr($k_category_s, 6,8);              
               

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_track']))
                {
                    $bulk['bulk_players_track'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_track'][$k_category_s]['count']++;
                $bulk['bulk_players_track'][$k_category_s]['data'][] = $players_sw;
                $trackM++;
            }
            $p_rank = (string) $players_sw->player_rank;
            $p_rank = $p_rank==""?"Other":$p_rank;
         

            $bulk['composition_of_party']['track'][$p_rank]++;
            $bulk['composition_of_party']['track']['Total']++;
            $bulk['composition_of_party']['grand_total'][$p_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            if(in_array('marathon',$mevent_m)){
                $bulk['composition_of_party']['marathon_m'][$p_rank]++;
                $bulk['composition_of_party']['marathon_m']['Total']++;
            }else if(in_array('decathlo',$mevent_m)){
                $bulk['composition_of_party']['decathlo_m'][$p_rank]++;
                $bulk['composition_of_party']['decathlo_m']['Total']++;
            }else{
                $bulk['composition_of_party']['track_m'][$p_rank]++;
                $bulk['composition_of_party']['track_m']['Total']++;
            }
              

           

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
        

        foreach ($bulk_players_track_wm as $players_sw)
        {

            $data=json_decode($players_sw->extra_field_data);
            if($players_sw->player_rank=='Subedar' || $players_sw->player_rank=='Major' ){  
                if($data->messing=='yes'){
                   $officersmes=$officersmes+1; 
                }
                if($data->bedding=='yes'){
                   $officersbed=$officersbed+1;
                }
            } else if($players_sw->player_rank=='Constable' || $players_sw->player_rank=='Head Constable' ){ 
               if($data->messing=='yes'){
                    $orsmes=$orsmes+1; 
                }
                if($data->bedding=='yes'){
                   $orsbed=$orsbed+1;
                }
            } else if($players_sw->player_rank=='SI' || $players_sw->player_rank=='ASI' || $players_sw->player_rank=='INSP' ||$players_sw->player_rank=='Class IV' ){  
                if($data->messing=='yes'){
                    $sosmes=$sosmes+1; 
                 }
                 if($data->bedding=='yes'){
                    $sosbed=$sosbed+1; 
                 }
            } else if($players_sw->player_rank=='GO'){  
                if($data->messing=='yes'){
                     $gosmes=$gosmes+1; 
                }
                if($data->bedding=='yes'){
                   $gosbed=$gosbed+1; 
                }
            } else{
                if($data->messing=='yes'){
                     $othmes=$othmes+1; 
                }
                if($data->bedding=='yes'){
                   $othbed=$othbed+1;
                }  
            }

            foreach ($bulk['track_ref_data_wm'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_track_wm']))
                {
                    $bulk['bulk_players_track_wm'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_track_wm'][$k_category_s]['count']++;
                $bulk['bulk_players_track_wm'][$k_category_s]['data'][] = $players_sw;
                $trackW++;
            }
            $p_rank = (string) $players_sw->player_rank;
            $p_rank = $p_rank==""?"Other":$p_rank;
            $bulk['composition_of_party']['track'][$p_rank]++;
            $bulk['composition_of_party']['track']['Total']++;
            $bulk['composition_of_party']['grand_total'][$p_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;
            $bulk['composition_of_party']['track_w'][$p_rank]++;
            $bulk['composition_of_party']['track_w']['Total']++;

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


       foreach ($bulk_players_field as $players_dv)
       {

        $data=json_decode($players_dv->extra_field_data);
        if($players_dv->player_rank=='Subedar' || $players_dv->player_rank=='Major' ){  
            if($data->messing=='yes'){
               $officersmes=$officersmes+1; 
            }
            if($data->bedding=='yes'){
               $officersbed=$officersbed+1;
            }
        } else if($players_dv->player_rank=='Constable' || $players_dv->player_rank=='Head Constable' ){ 
           if($data->messing=='yes'){
                $orsmes=$orsmes+1; 
            }
            if($data->bedding=='yes'){
               $orsbed=$orsbed+1;
            }
        } else if($players_dv->player_rank=='SI' || $players_dv->player_rank=='ASI' || $players_dv->player_rank=='INSP' ||$players_dv->player_rank=='Class IV' ){  
            if($data->messing=='yes'){
                $sosmes=$sosmes+1; 
             }
             if($data->bedding=='yes'){
                $sosbed=$sosbed+1; 
             }
        } else if($players_dv->player_rank=='GO'){  
            if($data->messing=='yes'){
                 $gosmes=$gosmes+1; 
            }
            if($data->bedding=='yes'){
               $gosbed=$gosbed+1; 
            }
        } else{
            if($data->messing=='yes'){
                 $othmes=$othmes+1; 
            }
            if($data->bedding=='yes'){
               $othbed=$othbed+1;
            }  
        }
        foreach ($bulk['field_ref_data'] as $k_category_d => $v_category_d)
        {
            if (false === strpos($players_dv->player_event, $k_category_d))
            {
                continue;
            }

            if ( ! array_key_exists($k_category_d,$bulk['bulk_players_field']))
            {
                $bulk['bulk_players_field'][$k_category_d] = array('count'=>0,'data'=>array());
            }

            $bulk['bulk_players_field'][$k_category_d]['count']++;
            $bulk['bulk_players_field'][$k_category_d]['data'][] = $players_dv;
            $fieldM++;
        }
        $p_rank = (string) $players_dv->player_rank;
        $p_rank = $p_rank==""?"Other":$p_rank;
        $bulk['composition_of_party']['field'][$p_rank]++;
        $bulk['composition_of_party']['field']['Total']++;
        $bulk['composition_of_party']['grand_total'][$p_rank]++;
        $bulk['composition_of_party']['grand_total']['Total']++;
        $bulk['composition_of_party']['field_m'][$p_rank]++;
        $bulk['composition_of_party']['field_m']['Total']++;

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

   foreach ($bulk_players_field_wm as $players_dv)
   {

    $data=json_decode($players_dv->extra_field_data);
    if($players_dv->player_rank=='Subedar' || $players_dv->player_rank=='Major' ){  
        if($data->messing=='yes'){
           $officersmes=$officersmes+1; 
        }
        if($data->bedding=='yes'){
           $officersbed=$officersbed+1;
        }
    } else if($players_dv->player_rank=='Constable' || $players_dv->player_rank=='Head Constable' ){ 
       if($data->messing=='yes'){
            $orsmes=$orsmes+1; 
        }
        if($data->bedding=='yes'){
           $orsbed=$orsbed+1;
        }
    } else if($players_dv->player_rank=='SI' || $players_dv->player_rank=='ASI' || $players_dv->player_rank=='INSP' ||$players_dv->player_rank=='Class IV' ){  
        if($data->messing=='yes'){
            $sosmes=$sosmes+1; 
         }
         if($data->bedding=='yes'){
            $sosbed=$sosbed+1; 
         }
    } else if($players_dv->player_rank=='GO'){  
        if($data->messing=='yes'){
             $gosmes=$gosmes+1; 
        }
        if($data->bedding=='yes'){
           $gosbed=$gosbed+1; 
        }
    } else{
        if($data->messing=='yes'){
             $othmes=$othmes+1; 
        }
        if($data->bedding=='yes'){
           $othbed=$othbed+1;
        }  
    }

    foreach ($bulk['field_ref_data_wm'] as $k_category_d => $v_category_d)
    {
        if (false === strpos($players_dv->player_event, $k_category_d))
        {
            continue;
        }

        if ( ! array_key_exists($k_category_d,$bulk['bulk_players_field_wm']))
        {
            $bulk['bulk_players_field_wm'][$k_category_d] = array('count'=>0,'data'=>array());
        }

        $bulk['bulk_players_field_wm'][$k_category_d]['count']++;
        $bulk['bulk_players_field_wm'][$k_category_d]['data'][] = $players_dv;
        $fieldW++;
    }
    $p_rank = (string) $players_dv->player_rank;
    $p_rank = $p_rank==""?"Other":$p_rank;
    $bulk['composition_of_party']['field'][$p_rank]++;
    $bulk['composition_of_party']['field']['Total']++;
    $bulk['composition_of_party']['grand_total'][$p_rank]++;
    $bulk['composition_of_party']['grand_total']['Total']++;
    $bulk['composition_of_party']['field_w'][$p_rank]++;
    $bulk['composition_of_party']['field_w']['Total']++;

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
$bulk['trackM']=$trackM;
$bulk['trackW']=$trackW;
$bulk['fieldM']=$fieldM;
$bulk['fieldW']=$fieldW;
$bulk['bulk_players_track_reserve']=$bulk_players_track_reserve;
$bulk['officersmes']=$officersmes;
$bulk['orsmes']=$orsmes;
$bulk['sosmes']=$sosmes;
$bulk['gosmes']=$gosmes;
$bulk['othmes']=$othmes;
$bulk['officersbed']=$officersbed;
$bulk['orsbed']=$orsbed;
$bulk['sosbed']=$sosbed;
$bulk['gosbed']=$gosbed;
$bulk['othbed']=$othbed;
// echo "<pre>";
// //print_r($bulk_players_track_reserve);
// $reserve_track_event=array();
// $reserve_track_event_all=array();
// $bulk_players_track_reserve_player = array();
// foreach ($bulk_players_track_reserve as $exkey => $exvalue) {
    
//     $data=json_decode($exvalue->extra_field_data);
    
//     $reserve_track_event[]=explode('|', $data->event_list_track_reserved);
// }

// //print_r($reserve_track_event);

// for($i=0;$i<count($reserve_track_event);$i++){

//     for($j=0;$j<count($reserve_track_event[$i]);$j++){       
//         $reserve_track_event_all[]=$reserve_track_event[$i][$j];
//     }
// }
// $bulk['reserve_track_event_alls']=$reserve_track_event_all;
// print_r($reserve_track_event_all);

// foreach ($bulk['track_ref_data'] as $k_category_s => $v_category_s)
// {
//     echo $k_category_s;

//     if (in_array($k_category_s,$reserve_track_event_all))
//     {

// foreach ($bulk_players_track_reserve as $players_sw)
// {
   
  
       
//         if (false === strpos($players_sw->player_event, $k_category_s))
//         {
//             continue;
//         }
        
     
//         $mevent_m[]=substr($k_category_s, 6,8);              
       

//         if ( ! in_array($k_category_s,$reserve_track_event_all))
//         {

            
//             $bulk['bulk_players_track_reserve_player'][$k_category_s] = array('count'=>0,'data'=>array());
//         }else{

//        // $bulk['bulk_players_track_reserve_player'][$k_category_s]['count']++;
//         $bulk['bulk_players_track_reserve_player'][$k_category_s]['data'][] = $players_sw;

//         }
//         //$trackM++;
// }
// }
  

// }
// print_r($bulk['bulk_players_track_reserve_player']);

return $bulk;
}
}
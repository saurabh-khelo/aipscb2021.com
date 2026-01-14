<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Archery_championship_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helpers(array('cluster_sports','dynamic_sports','tournament_allocation_helper'));
    }
    function index($event_id,$user_id,$event_data)
    {
        $bulk = array();

        $user_id= (int) $user_id;
        $event_id= (int) $event_id;
        $bulk['event_id'] = $event_id;
        $bulk['event_full_name'] = $event_data->event_name;
        $bulk['event_location'] = $event_data->location;
        $bulk['event_from_to_date'] = get_date_str_for_listing($event_data->ta_start_dt,$event_data->ta_end_dt, 'tour');
        $bulk['state_cpo_name'] = $event_data->state_cpo_name;
           
         $dynamicFieldIdIndexedArray=array();
         $dataIndexedArray=array();

         
      $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
          FROM aipscb_19_orgdtl_data a 
          INNER JOIN ( SELECT  b.field_title, c.title_db, c.formfield_id,c.event_sport_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = "'.$event_id.'" GROUP BY b.dyfield_id
              ) d  ON a.formfield_id = d.formfield_id 
          WHERE a.event_id = "'.$event_id.'" AND a.state_cpo_id = "'.$user_id.'" AND (d.title_db = "name" OR d.title_db = "mobile_no")';

          
      $obj=$this->ci->db->query($sql);
      $rgdtl['details']=$obj->result();

      $bulk['og_member_details'] = array();
      $bulk['member_full_details'] = array();
      $get_sport_name_arr = array();
      $coach_count = array();
      $x=0;
      foreach ($rgdtl['details'] as $key => $value_df) {
          $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

          $bulk['og_member_details'][$value_df->dyfield_id] = array(
            "member_label"=>$value_df->form_control_label,
            "name_of_member"=> isset($value_df->user_value)?$value_df->user_value:"-",
            "field_title"=>$value_df->field_title,
            "is_other_staff"=> isset($value_df->user_value)?check_is_other_staff($value_df->dyfield_id):""
        );

          $pattern = '/_coach_details_male|_coach_details_female|_coach_details_men|_coach_details_women/i';
          $rem_sport_name = preg_replace($pattern,'',$value_df->field_title);

          $coach_string = explode("_",$value_df->field_title);
          $last_element = end($coach_string);

            if ((end($coach_string)== 'men' || end($coach_string)== 'male') && !empty($value_df->user_value)) { $coach_count[$rem_sport_name]['male'] = 1;
            } else if((end($coach_string)== 'female' || end($coach_string)== 'women') && !empty($value_df->user_value)){
            $coach_count[$rem_sport_name]['female'] = 1; 
            }    
            
            if (end($coach_string)== 'men' || end($coach_string)== 'male' || end($coach_string)== 'female' || end($coach_string)== 'women') {
                if($rem_sport_name=="gymnastics"){$rem_sport_name="gymnasium";}
                $get_sport_name_arr[$value_df->field_title] = get_single_sport_view_name_by_dbname($rem_sport_name);
            }
            
      } 
      $bulk['coach_count_details'] = $coach_count;

      $bulk['sport_name_list'] = array_unique($get_sport_name_arr);

      // Get Mobile No
      $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
          FROM aipscb_19_orgdtl_data a 
          INNER JOIN (
              SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = "'.$event_id.'" AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
              ) d  ON a.formfield_id = d.formfield_id 
          WHERE a.event_id = "'.$event_id.'" AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "mobile_no"';

          $obj=$this->ci->db->query($sql);
          $rgdtl['details_mobile']=$obj->result();
         
          $x=0;
          foreach ($rgdtl['details_mobile'] as $key => $value_df) {
              $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

              $mobile_no_arr = array("mobile_no"=>isset($value_df->user_value)?$value_df->user_value:"-");
              $bulk['member_full_details'][$value_df->dyfield_id] = array_merge($bulk['og_member_details'][$value_df->dyfield_id], $mobile_no_arr);
          }

        /*** Get Participate As Player ***/
        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
        FROM aipscb_19_orgdtl_data a 
        INNER JOIN (
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = "'.$event_id.'" AND c.`title_db` = "participate_as_player" GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = "'.$event_id.'" AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "participate_as_player"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['participate_as_player']=$obj->result();

        $bulk['participate_as_player_list'] = array();
       
        $x=0;
        if(!empty($rgdtl['participate_as_player'])){

            foreach ($rgdtl['participate_as_player'] as $key => $value_df) {
                $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;
                $participate_as_player = array("participate_as_player"=>isset($value_df->user_value)?$value_df->user_value:"");
                $bulk['participate_as_player_list'][$value_df->dyfield_id] = $participate_as_player;
            }
        }          

        /*** Get team manager rank **/
        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id 
            FROM aipscb_19_orgdtl_data a INNER JOIN ( SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.field_title="team_manager_details" and  b.event_id = "'.$event_id.'" and c.title_db="designation" ) d  ON a.formfield_id = d.formfield_id WHERE a.event_id = "'.$event_id.'" AND a.state_cpo_id = "'.$user_id.'"';

        $obj=$this->ci->db->query($sql);
        $team_manager_obj = $obj->row('user_value');
        $bulk['team_manager_designation'] = $team_manager_obj;


        $sql='SELECT b.*, a.inst_name, c.state_cpo_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_mngr_f3,team_doc_f1,team_captain_f1,coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8,coach_a_f9,coach_a_f10,coach_b_f1,coach_b_f2,coach_b_f3,coach_b_f4,coach_b_f5,coach_b_f6,coach_b_f7,coach_b_f8,auth_sign_name,auth_sign_dsgn_text,extras FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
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
        { //echo 111; die;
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

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_recurve_division_men']=$obj->result();
        $bulk['count_rdm']=$obj->num_rows();


        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_recurve_division_women']=$obj->result();
        $bulk['count_rdw']=$obj->num_rows();


        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" and extra_field_data REGEXP "[[:<:]](recurve_division_mixed)[[:>:]]"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_recurve_division_mixed']=$obj->result();
        $bulk['count_rd_mixed']=$obj->num_rows();



        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](compound_division)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_compound_division_men']=$obj->result();
        $bulk['count_cdm']=$obj->num_rows();



        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](compound_division)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_compound_division_women']=$obj->result();
        $bulk['count_cdw']=$obj->num_rows();


        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](compound_division)[[:>:]]" and extra_field_data REGEXP "[[:<:]](compound_division_mixed)[[:>:]]"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_compound_division_mixed']=$obj->result();
        $bulk['count_cd_mixed']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](indian_round)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_indian_round_men']=$obj->result();
        $bulk['count_irm']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](indian_round)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_indian_round_women']=$obj->result();
        $bulk['count_irw']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](indian_round)[[:>:]]" and extra_field_data REGEXP "[[:<:]](indian_round_mixed)[[:>:]]"';
        $obj=$this->ci->db->query($sql);
        $bulk['players_indian_round_mixed']=$obj->result();
        $bulk['count_ir_mixed']=$obj->num_rows();

        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        //echo $sql;
        $obj=$this->ci->db->query($sql);

        $bulk['travel_plan']=$obj->result();
        $bulk['count_tr']=$obj->num_rows();


        $certified_that_index = 0;

        if ($bulk['count_rdm']>0)
        {
            $certified_that_index = 1;
        }

        if ($bulk['count_rdw']>0)
        {
            $certified_that_index = 2;
        }

        if ($bulk['count_cdm']>0)
        {
            $certified_that_index = 3;
        }

        if ($bulk['count_cdw']>0)
        {
            $certified_that_index = 4;
        }

        if ($bulk['count_irm']>0)
        {
            $certified_that_index = 5;
        }

        if ($bulk['count_irw']>0)
        {
            $certified_that_index = 6;
        }
        if ($bulk['count_rd_mixed']>0)
        {
            $certified_that_index = 7;
        }
        if ($bulk['count_cd_mixed']>0)
        {
            $certified_that_index = 8;
        }
        if ($bulk['count_ir_mixed']>0)
        {
            $certified_that_index = 9;
        }


        $bulk['certified_that_index'] = $certified_that_index;

        /**
         * @see  [https://data.stackexchange.com/stackoverflow/query/497434]
         */

        $sql='SELECT player_gender, ';
        $sql.=' COUNT(CASE WHEN player_rank = "GO" THEN player_rank END) GO, ';
        $sql.=' COUNT(CASE WHEN player_rank = "INSP" THEN player_rank END) INSP, ';
        $sql.=' COUNT(CASE WHEN player_rank = "SI" THEN player_rank END) SI, ';
        $sql.=' COUNT(CASE WHEN player_rank = "ASI" THEN player_rank END) ASI, ';
        $sql.=' COUNT(CASE WHEN player_rank = "Head Constable" THEN player_rank END) "Head Constable", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Constable" THEN player_rank END) "Constable", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Class IV" THEN player_rank END) "Class IV", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Subedar" THEN player_rank END) "Subedar", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Major" THEN player_rank END) "Major", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Other" THEN player_rank END) Other ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id ;
        $sql.=' GROUP BY player_gender ';
        $obj=$this->ci->db->query($sql);
        $nominal_roll_rankwise = $obj->result('array');
        $bulk['nominal_roll_rankwise'] = array(
            'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0)
        );
      
        foreach ($nominal_roll_rankwise as $nrrw_k => $nrrw_v)
        {
            if ($nrrw_v['player_gender'] == 1)
            {   
                $bulk['nominal_roll_rankwise']['men']['GO']             = $nrrw_v['GO'];
                $bulk['nominal_roll_rankwise']['men']['INSP']           = $nrrw_v['INSP'];
                $bulk['nominal_roll_rankwise']['men']['SI']             = $nrrw_v['SI'];
                $bulk['nominal_roll_rankwise']['men']['ASI']            = $nrrw_v['ASI'];
                $bulk['nominal_roll_rankwise']['men']['Head Constable'] = $nrrw_v['Head Constable'];
                $bulk['nominal_roll_rankwise']['men']['Constable'] = $nrrw_v['Constable'];
                $bulk['nominal_roll_rankwise']['men']['Class IV']       = $nrrw_v['Class IV'];
                $bulk['nominal_roll_rankwise']['men']['Subedar']       = $nrrw_v['Subedar'];
                $bulk['nominal_roll_rankwise']['men']['Major']       = $nrrw_v['Major'];
                $bulk['nominal_roll_rankwise']['men']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Class IV']+$nrrw_v['Other']+$nrrw_v['Constable']+$nrrw_v['Subedar']+$nrrw_v['Major'];
            }
            else if ($nrrw_v['player_gender'] == 2)
            {
                $bulk['nominal_roll_rankwise']['women']['GO']             = $nrrw_v['GO'];
                $bulk['nominal_roll_rankwise']['women']['INSP']           = $nrrw_v['INSP'];
                $bulk['nominal_roll_rankwise']['women']['SI']             = $nrrw_v['SI'];
                $bulk['nominal_roll_rankwise']['women']['ASI']            = $nrrw_v['ASI'];
                $bulk['nominal_roll_rankwise']['women']['Head Constable'] = $nrrw_v['Head Constable'];
                $bulk['nominal_roll_rankwise']['women']['Constable']      = $nrrw_v['Constable'];
                $bulk['nominal_roll_rankwise']['women']['Class IV']       = $nrrw_v['Class IV'];
                $bulk['nominal_roll_rankwise']['women']['Subedar']       = $nrrw_v['Subedar'];
                $bulk['nominal_roll_rankwise']['women']['Major']       = $nrrw_v['Major'];
                $bulk['nominal_roll_rankwise']['women']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Class IV']+$nrrw_v['Other']+$nrrw_v['Constable']+$nrrw_v['Subedar']+$nrrw_v['Major'];
            }
        }

        $bulk['men'] = array();

        $bulk['women'] = array();

        return $bulk;
    }
}
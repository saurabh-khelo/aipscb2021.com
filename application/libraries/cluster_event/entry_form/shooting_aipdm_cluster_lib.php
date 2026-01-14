<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Shooting_aipdm_cluster_lib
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

        $event_id= (int) $event_id;
        $user_id= (int) $user_id;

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

        $gender = 1;

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data,force_number FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](rifle_100_standing_m|rifle_200_kneeling_m|rifle_300_prone_position_m|rifle_300_snap_shooting_m|rifle_300_mtr3_positions_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_rifle=$obj->result();
        $bulk['count_rifle']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data,force_number FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](rifle_100_standing_w|rifle_200_kneeling_w|rifle_300_prone_position_w|rifle_300_snap_shooting_w|rifle_300_mtr3_positions_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_rifle_wm=$obj->result();
        $bulk['count_rifle_wm']=$obj->num_rows();



        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data,force_number FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](revolver_15_yards_squating_m|revolver_25_yards_quick_reflex_m|revolver_40_to_30_yards_run_shot_m|revolver_50_yards_snap_shooting_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_revolver=$obj->result();
        $bulk['count_revolver']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data,force_number FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](revolver_15_yards_squating_w|revolver_25_yards_quick_reflex_w|revolver_40_to_30_yards_run_shot_w|revolver_50_yards_snap_shooting_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_revolver_wm=$obj->result();
        $bulk['count_revolver_wm']=$obj->num_rows();



        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data,force_number FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](carbine_25_yards_batle_crouch_m|carbine_40_yards_standing_m|carbine_50_yards_kneeling_m|carbine_50_yards_snap_shooting_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_carbine=$obj->result();
        $bulk['count_carbine']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,extra_field_data,force_number FROM aipscb_19_player_list ';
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

        /**
         * @see [https://data.stackexchange.com/stackoverflow/query/497434]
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
        $sql.=' COUNT(CASE WHEN player_rank = "Major" THEN player_rank END) "Major" ';
        /*$sql.=' COUNT(CASE WHEN player_rank = "Other" THEN player_rank END) Other ';*/
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id ;
        $sql.=' GROUP BY player_gender ';
        $obj=$this->ci->db->query($sql);
        $party_composition = $obj->result('array');
        $bulk['party_composition'] = array(
            'men' => array('GO'=>0,'SO'=>0,'INSP'=>0,'other_rank'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'women' => array('GO'=>0,'SO'=>0,'INSP'=>0,'other_rank'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0)
        );

        foreach ($party_composition as $nrrw_k => $nrrw_v)
        {
            if ($nrrw_v['player_gender'] == 1)
            {
                $bulk['party_composition']['men']['GO']             = $nrrw_v['GO'];
                $bulk['party_composition']['men']['SO']             = $nrrw_v['INSP'] + $nrrw_v['SI'] + $nrrw_v['ASI'];
                $bulk['party_composition']['men']['other_rank']     = $nrrw_v['Head Constable'] + $nrrw_v['Constable'] + $nrrw_v['Class IV'] + $nrrw_v['Subedar'] + $nrrw_v['Major'];

                /*$bulk['party_composition']['men']['Other']        = $nrrw_v['Other'];
                $bulk['party_composition']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];*/
                $bulk['party_composition']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Subedar']+$nrrw_v['Major'];
            }
            else if ($nrrw_v['player_gender'] == 2)
            {
                $bulk['party_composition']['women']['GO']             = $nrrw_v['GO'];
                $bulk['party_composition']['women']['SO']             = $nrrw_v['INSP'] + $nrrw_v['SI'] + $nrrw_v['ASI'];
                $bulk['party_composition']['women']['other_rank']     = $nrrw_v['Head Constable'] + $nrrw_v['Constable'] + $nrrw_v['Class IV'] + $nrrw_v['Subedar'] + $nrrw_v['Major'];
                /*$bulk['party_composition']['women']['Other']        = $nrrw_v['Other'];
                $bulk['party_composition']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];*/
                $bulk['party_composition']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Subedar']+$nrrw_v['Major'];
            }
        }

        $sql=" SELECT player_gender, COUNT(player_gender) AS other ";
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ' AND (player_rank IS NULL OR player_rank = "Other")  ';
        $sql.=' GROUP BY player_gender ';
        $obj=$this->ci->db->query($sql);
        $party_composition2 = $obj->result('array');

        foreach ($party_composition2 as $pc2k => $pc2v)
        {
            if ($pc2v['player_gender'] == 1)
            {
                $bulk['party_composition']['men']['other_rank']   +=  $pc2v['other'];
                $bulk['party_composition']['men']['Total']   += $pc2v['other'];
            }
            else if ($pc2v['player_gender'] == 2)
            {
                $bulk['party_composition']['women']['other_rank'] +=  $pc2v['other'];
                $bulk['party_composition']['women']['Total'] += $pc2v['other'];
            }
        }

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

            $prank_k_m="";
            if($players_sw->player_rank=='Other')
                $prank_k_m=ucfirst($players_sw->player_rank_text);
            else
                $prank_k_m=ucfirst($players_sw->player_rank);

            $bulk['nominal_roll'][$players_sw->player_id] = array(
                $prank_k_m,
                $players_sw->player_name,
                $players_sw->force_number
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

            $prank_k_w="";
            if($players_sw->player_rank=='Other')
               $prank_k_w=ucfirst($players_sw->player_rank_text);
           else
               $prank_k_w=ucfirst($players_sw->player_rank);

           $bulk['nominal_roll'][$players_sw->player_id] = array(
            $prank_k_w,
            $players_sw->player_name,
            $players_sw->force_number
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

            $prank_c_m="";
            if($players_dv->player_rank=='Other')
               $prank_c_m=ucfirst($players_dv->player_rank_text);
           else
               $prank_c_m=ucfirst($players_dv->player_rank);

           $bulk['nominal_roll'][$players_dv->player_id] = array(
            $prank_c_m,
            $players_dv->player_name,
            $players_dv->force_number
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

        $prank_c_w="";
        if($players_dv->player_rank=='Other')
           $prank_c_w=ucfirst($players_dv->player_rank_text);
       else
           $prank_c_w=ucfirst($players_dv->player_rank);

       $bulk['nominal_roll'][$players_dv->player_id] = array(
        $prank_c_w,
        $players_dv->player_name,
        $players_dv->force_number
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

        $prank_r_m="";
        if($players_dv->player_rank=='Other')
           $prank_r_m=ucfirst($players_dv->player_rank_text);
       else
           $prank_r_m=ucfirst($players_dv->player_rank);


       $bulk['nominal_roll'][$players_dv->player_id] = array(
        $prank_r_m,
        $players_dv->player_name,
        $players_dv->force_number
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

        $prank_r_w="";
        if($players_dv->player_rank=='Other')
           $prank_r_w=ucfirst($players_dv->player_rank_text);
       else
           $prank_r_w=ucfirst($players_dv->player_rank);

       $bulk['nominal_roll'][$players_dv->player_id] = array(
        $prank_r_w,
        $players_dv->player_name,
        $players_dv->force_number,
    );
    }

    return $bulk;
    }

    /**** Get categories list by category name and gender for shooting aipdm ***/
    public function get_sport_categories_list($category,$gender){

        $dynamic_sports_list = get_sport_list_by_EventId($event_id);
        $categories_arr = array();
        if(!empty($dynamic_sports_list)){

            foreach($dynamic_sports_list as $sport_details){

                $sport_db_name = $sport_details->sport_db_name;
                $this->ci->config->load("sports/".$sport_db_name);
                $get_sport_category = $this->config->item("pistol_shooting_aipdm");
                
                if(count($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender])>0)
                {    
                    $categories_arr = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender][$category]['description'];
                }

                return $categories_arr;
            }
        }

        return $categories_arr;
    }
}
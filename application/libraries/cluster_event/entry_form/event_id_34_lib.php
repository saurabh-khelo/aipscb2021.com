<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_34_lib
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
        $sports_list = csh_event_34('type_3');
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

        if (in_array('cross_country_cls_aq19',$added_tournament))
        {
            if ($name_of_tournament == '')
            {
                $name_of_tournament .= 'Cross Country';
            }
            else
            {
                $name_of_tournament .= '<br> Cross Country';
            }
        }
        if (in_array('water_polo_cls_aq19',$added_tournament))
        {
            if ($name_of_tournament == '')
            {
                $name_of_tournament .= 'Water Polo';
            }
            else
            {
                $name_of_tournament .= '<br> Water Polo';
            }
        }
        if (in_array('cross_country_cls_aq19_reserve',$added_tournament))
        {
            if ($name_of_tournament == '')
            {
                $name_of_tournament .= 'Reserve-Cross Country';
            }
            else
            {
                $name_of_tournament .= '<br> Reserve-Cross Country';
            }
        }
        if (in_array('water_polo_cls_aq19_reserve',$added_tournament))
        {
            if ($name_of_tournament == '')
            {
                $name_of_tournament .= 'Reserve-Wate Polo';
            }
            else
            {
                $name_of_tournament .= '<br> Reserve-Water Polo';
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
         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 34 AND c.`title_db` = "name" GROUP BY b.dyfield_id
         ) d  ON a.formfield_id = d.formfield_id 
         WHERE a.event_id = 34 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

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

            } elseif($value_df->field_title== 'swimming_coach_details') {

                $dataIndexedArray[]=2;

            } elseif($value_df->field_title== 'diving_coach_details') {

                $dataIndexedArray[]=3;

            } elseif($value_df->field_title== 'cross_country_coach_details') {

                $dataIndexedArray[]=4;

            } elseif($value_df->field_title== 'water_polo_coach') {

                $dataIndexedArray[]=5;
                
            } elseif($value_df->field_title== 'swimming_coach_details_women') {

                $dataIndexedArray[]=6;

            } elseif($value_df->field_title== 'diving_coach_details_women') {

                $dataIndexedArray[]=7;

            } elseif($value_df->field_title== 'water_polo_coach_details_women') {

                $dataIndexedArray[]=8;
                
            }

        }       

        $bulk['team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'';
        $bulk['team_captain_details']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'';
        $bulk['swimming_coach_details']=isset($rgdtl['details'][$dataIndexedArray[2]]->user_value)?$rgdtl['details'][$dataIndexedArray[2]]->user_value:'';
        $bulk['diving_coach_details']=isset($rgdtl['details'][$dataIndexedArray[3]]->user_value)?$rgdtl['details'][$dataIndexedArray[3]]->user_value:'';
        $bulk['cross_country_coach_details']=isset($rgdtl['details'][$dataIndexedArray[4]]->user_value)?$rgdtl['details'][$dataIndexedArray[4]]->user_value:'';
        $bulk['water_polo_coach']=isset($rgdtl['details'][$dataIndexedArray[5]]->user_value)?$rgdtl['details'][$dataIndexedArray[5]]->user_value:''; 

        $bulk['swimming_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[6]]->user_value)?$rgdtl['details'][$dataIndexedArray[6]]->user_value:'';
        $bulk['diving_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[7]]->user_value)?$rgdtl['details'][$dataIndexedArray[7]]->user_value:'';  
        $bulk['water_polo_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[8]]->user_value)?$rgdtl['details'][$dataIndexedArray[8]]->user_value:'';    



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

        $sql=' SELECT player_id,player_name,player_rank,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](swimming_free_style_50_mtr_m|swimming_free_style_100_mtr_m|swimming_free_style_200_mtr_m|swimming_free_style_400_mtr_m|swimming_free_style_800_mtr_m|swimming_free_style_1500_mtr_m|swimming_breast_stroke_50_mtr_m|swimming_breast_stroke_100_mtr_m|swimming_breast_stroke_200_mtr_m|swimming_butterfly_50_mtr_m|swimming_butterfly_100_mtr_m|swimming_butterfly_200_mtr_m|swimming_back_stroke_50_mtr_m|swimming_back_stroke_100_mtr_m|swimming_back_stroke_200_mtr_m|swimming_individual_medley_200_mtr_m|swimming_individual_medley_400_mtr_m|swimming_relay_free_style_4x100_mtr_m|swimming_relay_free_style_4x200_mtr_m|swimming_relay_medley_4x100_mtr_m|swimming_free_style_50_mtr_reserve_m|swimming_free_style_100_mtr_reserve_m|swimming_free_style_200_mtr_reserve_m|swimming_free_style_400_mtr_reserve_m|swimming_free_style_800_mtr_reserve_m|swimming_free_style_1500_mtr_reserve_m|swimming_breast_stroke_50_mtr_reserve_m|swimming_breast_stroke_100_mtr_reserve_m|swimming_breast_stroke_200_mtr_reserve_m|swimming_butterfly_50_mtr_reserve_m|swimming_butterfly_100_mtr_reserve_m|swimming_butterfly_200_mtr_reserve_m|swimming_back_stroke_50_mtr_reserve_m|swimming_back_stroke_100_mtr_reserve_m|swimming_back_stroke_200_mtr_reserve_m|swimming_individual_medley_200_mtr_reserve_m|swimming_individual_medley_400_mtr_reserve_m|swimming_relay_free_style_4x100_mtr_reserve_m|swimming_relay_free_style_4x200_mtr_reserve_m|swimming_relay_medley_4x100_mtr_reserve_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_sw_m=$obj->result();
        $bulk['count_sw_m']=$obj->num_rows();



        $sql=' SELECT player_id,player_name,player_rank,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](swimming_free_style_50_mtr_w|swimming_free_style_100_mtr_w|swimming_free_style_200_mtr_w|swimming_free_style_400_mtr_w|swimming_free_style_800_mtr_w|swimming_free_style_1500_mtr_w|swimming_breast_stroke_50_mtr_w|swimming_breast_stroke_100_mtr_w|swimming_breast_stroke_200_mtr_w|swimming_butterfly_50_mtr_w|swimming_butterfly_100_mtr_w|swimming_butterfly_200_mtr_w|swimming_back_stroke_50_mtr_w|swimming_back_stroke_100_mtr_w|swimming_back_stroke_200_mtr_w|swimming_individual_medley_200_mtr_w|swimming_individual_medley_400_mtr_w|swimming_relay_free_style_4x100_mtr_w|swimming_relay_free_style_4x200_mtr_w|swimming_relay_medley_4x100_mtr_w|swimming_free_style_50_mtr_reserve_w|swimming_free_style_100_mtr_reserve_w|swimming_free_style_200_mtr_reserve_w|swimming_free_style_400_mtr_reserve_w|swimming_free_style_800_mtr_reserve_w|swimming_free_style_1500_mtr_reserve_w|swimming_breast_stroke_50_mtr_reserve_w|swimming_breast_stroke_100_mtr_reserve_w|swimming_breast_stroke_200_mtr_reserve_w|swimming_butterfly_50_mtr_reserve_w|swimming_butterfly_100_mtr_reserve_w|swimming_butterfly_200_mtr_reserve_w|swimming_back_stroke_50_mtr_reserve_w|swimming_back_stroke_100_mtr_reserve_w|swimming_back_stroke_200_mtr_reserve_w|swimming_individual_medley_200_mtr_reserve_w|swimming_individual_medley_400_mtr_reserve_w|swimming_relay_free_style_4x100_mtr_reserve_w|swimming_relay_free_style_4x200_mtr_reserve_w|swimming_relay_medley_4x100_mtr_reserve_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_sw_f=$obj->result();
        $bulk['count_sw_f']=$obj->num_rows();


        $sql=' SELECT player_id,player_name,player_rank,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](diving_spring_board_01_mtr_m|diving_spring_board_03_mtr_m|diving_high_board_10_mtr_m|diving_spring_board_01_mtr_reserve_m|diving_spring_board_03_mtr_reserve_m|diving_high_board_10_mtr_reserve_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_dv_m=$obj->result();
        $bulk['count_dv_m']=$obj->num_rows();


        $sql=' SELECT player_id,player_name,player_rank,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](diving_spring_board_01_mtr_w|diving_spring_board_03_mtr_w|diving_high_board_10_mtr_w|diving_spring_board_01_mtr_reserve_w|diving_spring_board_03_mtr_reserve_w|diving_high_board_10_mtr_reserve_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_dv_f=$obj->result();
        $bulk['count_dv_f']=$obj->num_rows();


        $sql=' SELECT player_id,player_name,player_rank,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](cross_country_cls_aq19_m|cross_country_cls_aq19_reserve_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_cc_m=$obj->result();
        $bulk['count_cc_m']=$obj->num_rows();




        $sql=' SELECT player_id,player_name,player_rank,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]](water_polo_cls_aq19_m|water_polo_cls_aq19_reserve_m)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_wp_m=$obj->result();
        $bulk['count_wp_m']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_event,extra_field_data FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]](water_polo_cls_aq19_w|water_polo_cls_aq19_reserve_w)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players_wp_f=$obj->result();
        $bulk['count_wp_f']=$obj->num_rows();

        

        // $sql='SELECT * FROM aipscb_19_travel_plans p ';
        // $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ' AND player_gender = 1) l ON p.player_id = l.player_id2 ';
        // $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id ;
        // $obj=$this->ci->db->query($sql);
        // $bulk['travel_plan']=$obj->result();
        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $sql.=' AND ((p.`player_id` > 0 AND l.player_id2 > 0) OR (p.`player_id` IS NULL AND l.player_id2 IS NULL)) ';
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();



        $sports_ref = csh_event_34('type_m');
        $sports_ref_wm = csh_event_34('type_w');

        $bulk['swimming_ref_data_m'] = $sports_ref['swimming']['data'];
        $bulk['diving_ref_data_m'] = $sports_ref['diving']['data'];
        $bulk['swimming_ref_data_f'] = $sports_ref_wm['swimming']['data'];
        $bulk['diving_ref_data_f'] = $sports_ref_wm['diving']['data'];

        $bulk['cross_country_ref_data_m'] = $sports_ref['cross_country']['data'];
        $bulk['water_polo_ref_data_m'] = $sports_ref['water_polo']['data'];
        $bulk['water_polo_ref_data_f'] = $sports_ref_wm['water_polo']['data'];
       

        $bulk['bulk_players_sw_m'] = array();
        $bulk['bulk_players_cc_m'] = array();
        $bulk['bulk_players_dv_m'] = array();

        $bulk['bulk_players_sw_f'] = array();
        $bulk['bulk_players_dv_f'] = array();

        $bulk['bulk_players_wp_m'] = array();
        $bulk['bulk_players_wp_f'] = array();

 


        $bulk['composition_of_party'] = array(
            'swimming'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'diving'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'water_polo'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'cross_country'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'grand_total'=>array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
        );

        $bulk['nominal_roll'] = array();
        // swimming male
        foreach ($bulk_players_sw_m as $players_sw)
        {
            foreach ($bulk['swimming_ref_data_m'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_sw_m']))
                {
                    $bulk['bulk_players_sw_m'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_sw_m'][$k_category_s]['count']++;
                $bulk['bulk_players_sw_m'][$k_category_s]['data'][] = $players_sw;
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
        // swimming female
        foreach ($bulk_players_sw_f as $players_sw)
        {
            foreach ($bulk['swimming_ref_data_f'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_sw_f']))
                {
                    $bulk['bulk_players_sw_f'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_sw_f'][$k_category_s]['count']++;
                $bulk['bulk_players_sw_f'][$k_category_s]['data'][] = $players_sw;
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
        // diving male
        foreach ($bulk_players_dv_m as $players_dv)
        {
            foreach ($bulk['diving_ref_data_m'] as $k_category_d => $v_category_d)
            {
                if (false === strpos($players_dv->player_event, $k_category_d))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_d,$bulk['bulk_players_dv_m']))
                {
                    $bulk['bulk_players_dv_m'][$k_category_d] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_dv_m'][$k_category_d]['count']++;
                $bulk['bulk_players_dv_m'][$k_category_d]['data'][] = $players_dv;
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
        // diving female
        foreach ($bulk_players_dv_f as $players_dv)
        {
            foreach ($bulk['diving_ref_data_f'] as $k_category_d => $v_category_d)
            {
                if (false === strpos($players_dv->player_event, $k_category_d))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_d,$bulk['bulk_players_dv_f']))
                {
                    $bulk['bulk_players_dv_f'][$k_category_d] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_dv_f'][$k_category_d]['count']++;
                $bulk['bulk_players_dv_f'][$k_category_d]['data'][] = $players_dv;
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


        // cross country male
       // print_r($bulk_players_cc_m);
        $forceno='';
        foreach ($bulk_players_cc_m as $players_sw)
        {
            $data=json_decode($players_sw->extra_field_data);            
            if(isset($data->forceno)){
                $forceno=$data->forceno;
            }else{
                $forceno="-";
            } 
            foreach ($bulk['cross_country_ref_data_m'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_cc_m']))
                {
                    $bulk['bulk_players_cc_m'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_cc_m'][$k_category_s]['count']++;
                $bulk['bulk_players_cc_m'][$k_category_s]['data'][] = $players_sw;
            }

            $bulk['composition_of_party']['cross_country'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['cross_country']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $bulk['nominal_roll'][$players_sw->player_id] = array(
                $players_sw->player_rank,
                $players_sw->player_name,
                $forceno
            );
        }


        // water polo male
        
        foreach ($bulk_players_wp_m as $players_sw)
        {
            $data=json_decode($players_sw->extra_field_data);            
            if(isset($data->forceno)){
                $forceno=$data->forceno;
            }else{
                $forceno="-";
            } 
            
            foreach ($bulk['water_polo_ref_data_m'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_wp_m']))
                {
                    $bulk['bulk_players_wp_m'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_wp_m'][$k_category_s]['count']++;
                $bulk['bulk_players_wp_m'][$k_category_s]['data'][] = $players_sw;
            }

            $bulk['composition_of_party']['water_polo'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['water_polo']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $bulk['nominal_roll'][$players_sw->player_id] = array(
                $players_sw->player_rank,
                $players_sw->player_name,
                $forceno
            );
        }

        // water polo female  

        foreach ($bulk_players_wp_f as $players_sw)
        {
            $data=json_decode($players_sw->extra_field_data);            
            if(isset($data->forceno)){
                $forceno=$data->forceno;
            }else{
                $forceno="-";
            } 
            foreach ($bulk['water_polo_ref_data_f'] as $k_category_s => $v_category_s)
            {
                if (false === strpos($players_sw->player_event, $k_category_s))
                {
                    continue;
                }

                if ( ! array_key_exists($k_category_s,$bulk['bulk_players_wp_f']))
                {
                    $bulk['bulk_players_wp_f'][$k_category_s] = array('count'=>0,'data'=>array());
                }

                $bulk['bulk_players_wp_f'][$k_category_s]['count']++;
                $bulk['bulk_players_wp_f'][$k_category_s]['data'][] = $players_sw;
            }

            $bulk['composition_of_party']['water_polo'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['water_polo']['Total']++;
            $bulk['composition_of_party']['grand_total'][$players_sw->player_rank]++;
            $bulk['composition_of_party']['grand_total']['Total']++;

            $bulk['nominal_roll'][$players_sw->player_id] = array(
                $players_sw->player_rank,
                $players_sw->player_name,
                $forceno
            );
        }

        return $bulk;
    }
}
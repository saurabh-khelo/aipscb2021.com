<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_25_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helpers('cluster_sports');
        //$this->ci->load->helper('cluster_sports');
    }
    function get_event_text($result){

      if($result){
        $tournament_name=$result;
        $sports_list = csh_event_25('type_1');
        $added_tournament = explode('|', $tournament_name);

        $name_of_tournament = '';

        $f1=1;
        $f2=1;
        $count=0;
                foreach ($added_tournament as $tournament)
                {

                    $ref_data_category = $sports_list[$tournament];
        
                    if($ref_data_category['s_t']=='Gymnastics'){ 
                        $count++;
                    }
                }
        $x=0;
        foreach ($added_tournament as $tournament)
        {

           
            $ref_data_category = $sports_list[$tournament];

            if($ref_data_category['s_t']=='Gymnastics'){ 
              $x++; 
                if ($f1==1 && $ref_data_category['s_t']=='Gymnastics') {
                    $name_of_tournament .= '<br>Gymnastics(';
                  
                    $f1=0;
                }
                

                if ($ref_data_category['t2'])
                {
                    $name_of_tournament .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {    
                        if($count==$x)
                        {
                            $name_of_tournament .= ''.$ref_data_category['t'].')';
                        }else{
                            $name_of_tournament .= ''.$ref_data_category['t'].', ';
                        }
                                               
                   
                   
                }


            }

            else{

            if (array_key_exists($tournament,$sports_list))
            {
                $tm_data = $sports_list[$tournament];

                if ($name_of_tournament == '')
                {
                    $name_of_tournament .= $tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                    }
                    else
                    {
                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                    }
                }
                else
                {
                    $name_of_tournament .= '<br>'.$tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                    }
                    else
                    {
                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                    }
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
                      SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 25 GROUP BY b.dyfield_id
                      ) d  ON a.formfield_id = d.formfield_id 
                  WHERE a.event_id = 25 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

              $obj=$this->ci->db->query($sql);
              $rgdtl['details']=$obj->result();
              
              $x=0;
              foreach ($rgdtl['details'] as $key => $value_df) {
                  $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

                  if($value_df->field_title== 'team_manager_details') {

                      $dataIndexedArray[]=0;

                  } elseif($value_df->field_title== 'team_captain_details') {

                      $dataIndexedArray[]=1;

                  } elseif($value_df->field_title== 'wushu_coach_details_male') {

                      $dataIndexedArray[]=2;

                  } elseif($value_df->field_title== 'wushu_coach_details_female') {

                      $dataIndexedArray[]=3;

                  } elseif($value_df->field_title== 'taekwondo_coach_details_male') {

                      $dataIndexedArray[]=4;

                  } elseif($value_df->field_title== 'taekwondo_coach_details_female') {

                      $dataIndexedArray[]=5;

                  } elseif($value_df->field_title== 'judo_coach_details_male') {

                      $dataIndexedArray[]=6;

                  } elseif($value_df->field_title== 'judo_coach_details_female') {

                      $dataIndexedArray[]=7;

                  } elseif($value_df->field_title== 'gymnastics_coach_details_male') {

                      $dataIndexedArray[]=8;

                  } elseif($value_df->field_title== 'sports_first_aid_assistant') {

                      $dataIndexedArray[]=9;

                  } 



              }



              $bulk['team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
              $bulk['team_captain_details']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';

              $bulk['wushu_coach_details_male']=isset($rgdtl['details'][$dataIndexedArray[2]]->user_value)?$rgdtl['details'][$dataIndexedArray[2]]->user_value:'-';

              $bulk['wushu_coach_details_female']=isset($rgdtl['details'][$dataIndexedArray[3]]->user_value)?$rgdtl['details'][$dataIndexedArray[3]]->user_value:'-';

              $bulk['taekwondo_coach_details_male']=isset($rgdtl['details'][$dataIndexedArray[4]]->user_value)?$rgdtl['details'][$dataIndexedArray[4]]->user_value:'-';

              $bulk['taekwondo_coach_details_female']=isset($rgdtl['details'][$dataIndexedArray[5]]->user_value)?$rgdtl['details'][$dataIndexedArray[5]]->user_value:'-';

              $bulk['judo_coach_details_male']=isset($rgdtl['details'][$dataIndexedArray[6]]->user_value)?$rgdtl['details'][$dataIndexedArray[6]]->user_value:'-';

              $bulk['judo_coach_details_female']=isset($rgdtl['details'][$dataIndexedArray[7]]->user_value)?$rgdtl['details'][$dataIndexedArray[7]]->user_value:'-';

              $bulk['gymnastics_coach_details_male']=isset($rgdtl['details'][$dataIndexedArray[8]]->user_value)?$rgdtl['details'][$dataIndexedArray[8]]->user_value:'-';

              $bulk['sports_first_aid_assistant']=isset($rgdtl['details'][$dataIndexedArray[9]]->user_value)?$rgdtl['details'][$dataIndexedArray[9]]->user_value:'-';
             

        // Mobile No 

              $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
                  FROM aipscb_19_orgdtl_data a 
                  INNER JOIN (
                      SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 25 AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
                      ) d  ON a.formfield_id = d.formfield_id 
                  WHERE a.event_id = 25 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "mobile_no"';
            
                  $obj=$this->ci->db->query($sql);
                  $rgdtl['details_mobile']=$obj->result();
                  
                  $x=0;
                  foreach ($rgdtl['details_mobile'] as $key => $value_df) {
                      $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

                      if($value_df->field_title== 'team_manager_details_mobile') {

                          $dataIndexedArray[]=0;

                      } elseif($value_df->field_title== 'team_captain_details_mobile') {

                          $dataIndexedArray[]=1;

                      } elseif($value_df->field_title== 'wushu_coach_details_male_mobile') {

                          $dataIndexedArray[]=2;

                      } elseif($value_df->field_title== 'wushu_coach_details_female_mobile') {

                          $dataIndexedArray[]=3;

                      } elseif($value_df->field_title== 'taekwondo_coach_details_male_mobile') {

                          $dataIndexedArray[]=4;

                      } elseif($value_df->field_title== 'taekwondo_coach_details_female_mobile') {

                          $dataIndexedArray[]=5;

                      } elseif($value_df->field_title== 'judo_coach_details_male_mobile') {

                          $dataIndexedArray[]=6;

                      } elseif($value_df->field_title== 'judo_coach_details_female_mobile') {

                          $dataIndexedArray[]=7;

                      } elseif($value_df->field_title== 'gymnastics_coach_details_male_mobile') {

                          $dataIndexedArray[]=8;

                      } elseif($value_df->field_title== 'sports_first_aid_assistant_mobile') {

                          $dataIndexedArray[]=9;

                      } 



                  }



                  $bulk['team_manager_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value:'-';
                  $bulk['team_captain_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value:'-';

                  $bulk['wushu_coach_details_male_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[2]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[2]]->user_value:'-';

                  $bulk['wushu_coach_details_female_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[3]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[3]]->user_value:'-';

                  $bulk['taekwondo_coach_details_male_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[4]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[4]]->user_value:'-';

                  $bulk['taekwondo_coach_details_female_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[5]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[5]]->user_value:'-';

                  $bulk['judo_coach_details_male_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[6]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[6]]->user_value:'-';

                  $bulk['judo_coach_details_female_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[7]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[7]]->user_value:'-';

                  $bulk['gymnastics_coach_details_male_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[8]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[8]]->user_value:'-';

                  $bulk['sports_first_aid_assistant_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[9]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[9]]->user_value:'-';


                  // end mobile no



        $sql='SELECT b.*, a.inst_name, c.state_cpo_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_mngr_f3,team_doc_f1,team_captain_f1,coach_a_f1,coach_a_f2,coach_a_f3,coach_a_f4,coach_a_f5,coach_a_f6,coach_a_f7,coach_a_f8,coach_a_f9,coach_a_f10,coach_b_f1,coach_b_f2,coach_b_f3,coach_b_f4,coach_b_f5,coach_b_f6,coach_b_f7,coach_b_f8,auth_sign_name,auth_sign_dsgn_text FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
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

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event LIKE "%judo_%" OR player_event LIKE "%wushu_%" OR player_event LIKE "%taekwondo_%" OR player_event LIKE "%gymnastics_%" OR player_event LIKE "%body_building_%") ';
        $obj=$this->ci->db->query($sql);
        $bulk['players']=$obj->result();
        $bulk['count']=$obj->num_rows();

        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $certified_that_index = 0;

        if ($bulk['count']>0)
        {
            $certified_that_index = 1;
        }

        $bulk['certified_that_index'] = $certified_that_index;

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
        $sql.=' COUNT(CASE WHEN player_rank = "Class IV" THEN player_rank END) "Class IV" ';
        /*$sql.=' COUNT(CASE WHEN player_rank = "Other" THEN player_rank END) Other ';*/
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
                /*$bulk['party_composition']['men']['Other']        = $nrrw_v['Other'];
                $bulk['party_composition']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];*/
                $bulk['party_composition']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV'];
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
                /*$bulk['party_composition']['women']['Other']        = $nrrw_v['Other'];
                $bulk['party_composition']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];*/
                $bulk['party_composition']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV'];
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
                $bulk['party_composition']['men']['Other']   =  $pc2v['other'];
                $bulk['party_composition']['men']['Total']   += $pc2v['other'];
            }
            else if ($pc2v['player_gender'] == 2)
            {
                $bulk['party_composition']['women']['Other'] =  $pc2v['other'];
                $bulk['party_composition']['women']['Total'] += $pc2v['other'];
            }
        }

        $bulk['men'] = array();

        $bulk['women'] = array();

        $event_name = array();

        $bulk['nominal_roll_rankwise'] = array(
        
            'judo'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'wushu'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'taekwondo'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'gymnastics'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'grand_total' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
        );
       
        foreach ($bulk['players'] as $player)
        {
            $data = $this->event_tournament_name_for_cluster_judo_2019($player->player_event);

            $p_rank = (string) $player->player_rank;
            $p_rank = $p_rank==""?"Other":$p_rank;
            $p_gender = $player->player_gender == 1 ? 'men' : 'women';
           
            foreach ($data['sports'] as $keyss => $valuess)
            {
                if ($valuess == 1)
                {  
                    if(isset($bulk['nominal_roll_rankwise'][$keyss][$p_gender])){
                    $bulk['nominal_roll_rankwise'][$keyss][$p_gender][$p_rank]++;
                    $bulk['nominal_roll_rankwise'][$keyss][$p_gender]['Total']++;
                    }
                    $bulk['nominal_roll_rankwise']['grand_total'][$p_rank]++;
                    $bulk['nominal_roll_rankwise']['grand_total']['Total']++;
                }
            }

            $event_name[$player->player_id] = $data['name_of_tournament'];
        }

        $bulk['event_name'] = $event_name;

        return $bulk;
    }
    function event_tournament_name_for_cluster_judo_2019($tournament_name)
    {
        $sports_list = csh_event_25('type_1');
        $added_tournament = explode('|', $tournament_name);
        $name_of_tournament = '';
        $sports = array('judo'=>0,'wushu'=>0,'taekwondo'=>0,'gymnastics'=>0);

        foreach ($added_tournament as $tournament)
        {
            if (array_key_exists($tournament,$sports_list))
            {
                $tm_data = $sports_list[$tournament];

                if ($name_of_tournament == '')
                {
                    $name_of_tournament .= $tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                    }
                    else
                    {
                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                    }
                }
                else
                {
                    $name_of_tournament .= '<br>'.$tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                    }
                    else
                    {
                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                    }
                }

                if ($tm_data['s'] == 'judo')
                {
                    $sports['judo'] = 1;
                }
                else if ($tm_data['s'] == 'wushu')
                {
                    $sports['wushu'] = 1;
                }
                else if ($tm_data['s'] == 'taekwondo')
                {
                    $sports['taekwondo'] = 1;
                }
                else if ($tm_data['s'] == 'gymnastics')
                {
                    $sports['gymnastics'] = 1;
                }
            }
        }



        return array('name_of_tournament' => $name_of_tournament,'sports' => $sports);
    }
}
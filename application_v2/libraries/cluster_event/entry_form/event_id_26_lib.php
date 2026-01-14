<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_26_lib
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
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 26 GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = 26 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();
        //echo "<pre>";
        // print_r($rgdtl['details']);
        $x=0;
        foreach ($rgdtl['details'] as $key => $value_df) {
          $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

          if($value_df->field_title== 'team_manager_details') {

            $dataIndexedArray[]=0;

          } elseif($value_df->field_title== 'team_captain_details') {

            $dataIndexedArray[]=1;

          } elseif($value_df->field_title== 'wrestling_coach_details_men') {

            $dataIndexedArray[]=2;

          } elseif($value_df->field_title== 'wrestling_coach_details_women') {

            $dataIndexedArray[]=3;

          } elseif($value_df->field_title== 'weight_lifting_coach_details_men') {

            $dataIndexedArray[]=4;

          } elseif($value_df->field_title== 'weight_lifting_coach_details_women') {

            $dataIndexedArray[]=5;

          } elseif($value_df->field_title== 'boxing_coach_details_men') {

            $dataIndexedArray[]=6;

          } elseif($value_df->field_title== 'boxing_coach_details_women') {

            $dataIndexedArray[]=7;
           
          } elseif($value_df->field_title== 'kabaddi_coach_details_men') {

            $dataIndexedArray[]=8;

          } elseif($value_df->field_title== 'kabaddi_coach_details_women') {

            $dataIndexedArray[]=9;

          }elseif($value_df->field_title== 'body_building_coach_details_men') {

            $dataIndexedArray[]=10;

          } elseif($value_df->field_title== 'doctor_details') {

            $dataIndexedArray[]=11;

          } 



        }



        $bulk['team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'';
        $bulk['team_captain_details']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'';

        $bulk['wrestling_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[2]]->user_value)?$rgdtl['details'][$dataIndexedArray[2]]->user_value:'';

        $bulk['wrestling_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[3]]->user_value)?$rgdtl['details'][$dataIndexedArray[3]]->user_value:'';

        $bulk['weight_lifting_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[4]]->user_value)?$rgdtl['details'][$dataIndexedArray[4]]->user_value:'';

        $bulk['weight_lifting_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[5]]->user_value)?$rgdtl['details'][$dataIndexedArray[5]]->user_value:'';

        $bulk['boxing_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[6]]->user_value)?$rgdtl['details'][$dataIndexedArray[6]]->user_value:'';

        $bulk['boxing_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[7]]->user_value)?$rgdtl['details'][$dataIndexedArray[7]]->user_value:'';

        $bulk['kabaddi_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[8]]->user_value)?$rgdtl['details'][$dataIndexedArray[8]]->user_value:'';

        $bulk['kabaddi_coach_details_women']=isset($rgdtl['details'][$dataIndexedArray[9]]->user_value)?$rgdtl['details'][$dataIndexedArray[9]]->user_value:'';


        $bulk['body_building_coach_details_men']=isset($rgdtl['details'][$dataIndexedArray[10]]->user_value)?$rgdtl['details'][$dataIndexedArray[10]]->user_value:'';


        $bulk['doctor_details']=isset($rgdtl['details'][$dataIndexedArray[11]]->user_value)?$rgdtl['details'][$dataIndexedArray[11]]->user_value:'';

     

        // Mobile No 

        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
        FROM aipscb_19_orgdtl_data a 
        INNER JOIN (
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 26 AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = 26 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "mobile_no"';
        
        $obj=$this->ci->db->query($sql);
        $rgdtl['details_mobile']=$obj->result();
        
        $x=0;
        foreach ($rgdtl['details_mobile'] as $key => $value_df) {
          $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

          if($value_df->field_title== 'team_manager_details_mobile') {

            $dataIndexedArray[]=0;

          } elseif($value_df->field_title== 'team_captain_details_mobile') {

            $dataIndexedArray[]=1;

          } elseif($value_df->field_title== 'wrestling_coach_details_men_mobile') {

            $dataIndexedArray[]=2;

          } elseif($value_df->field_title== 'wrestling_coach_details_women_mobile') {

            $dataIndexedArray[]=3;

          } elseif($value_df->field_title== 'weight_lifting_coach_details_men_mobile') {

            $dataIndexedArray[]=4;

          } elseif($value_df->field_title== 'weight_lifting_coach_details_women_mobile') {

            $dataIndexedArray[]=5;

          } elseif($value_df->field_title== 'boxing_coach_details_men_mobile') {

            $dataIndexedArray[]=6;

          } elseif($value_df->field_title== 'boxing_coach_details_women_mobile') {

            $dataIndexedArray[]=7;

          } elseif($value_df->field_title== 'kabaddi_details_men_mobile') {

            $dataIndexedArray[]=8;

          } elseif($value_df->field_title== 'kabaddi_details_women_mobile') {

            $dataIndexedArray[]=9;

          } elseif($value_df->field_title== 'body_building_coach_details_men_mobile') {

            $dataIndexedArray[]=10;

          } 



        }



        $bulk['team_manager_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value:'-';
        $bulk['team_captain_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value:'-';

        $bulk['wrestling_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[2]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[2]]->user_value:'-';

        $bulk['wrestling_coach_details_women_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[3]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[3]]->user_value:'-';

        $bulk['weight_lifting_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[4]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[4]]->user_value:'-';

        $bulk['weight_lifting_coach_details_women_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[5]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[5]]->user_value:'-';

        $bulk['boxing_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[6]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[6]]->user_value:'-';

        $bulk['boxing_coach_details_women_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[7]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[7]]->user_value:'-';

        $bulk['kabaddi_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[8]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[8]]->user_value:'-';

        $bulk['kabaddi_coach_details_women_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[9]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[9]]->user_value:'-';

        $bulk['body_building_coach_details_men_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[10]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[10]]->user_value:'-';

        




        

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


        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event LIKE "%wrestling_%" OR player_event LIKE "%weight_lifting_%" OR player_event LIKE "%boxing_%" OR player_event LIKE "%kabaddi_%" OR player_event LIKE "%body_building_%") ';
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
            'wrestling'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'weight_lifting'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'boxing'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'kabaddi'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
                'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'body_building'=>array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
            ),
            'grand_total' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
        );

        foreach ($bulk['players'] as $player)
        {
            $data = $this->event_tournament_name_for_cluster_wrestle_2018($player->player_event);

            $p_rank = (string) $player->player_rank;
            $p_rank = $p_rank==""?"Other":$p_rank;
            $p_gender = $player->player_gender == 1 ? 'men' : 'women';

            foreach ($data['sports'] as $keyss => $valuess)
            {
                if ($valuess == 1)
                {
                    $bulk['nominal_roll_rankwise'][$keyss][$p_gender][$p_rank]++;
                    $bulk['nominal_roll_rankwise'][$keyss][$p_gender]['Total']++;
                    $bulk['nominal_roll_rankwise']['grand_total'][$p_rank]++;
                    $bulk['nominal_roll_rankwise']['grand_total']['Total']++;
                }
            }

            $event_name[$player->player_id] = $data['name_of_tournament'];
        }

        $bulk['event_name'] = $event_name;

        return $bulk;
    }
    function event_tournament_name_for_cluster_wrestle_2018($tournament_name)
    {
        $sports_list = csh_event_5('type_1');
        $added_tournament = explode('|', $tournament_name);
        $name_of_tournament = '';
        $sports = array('wrestling'=>0,'weight_lifting'=>0,'boxing'=>0,'kabaddi'=>0,'body_building'=>0);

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

                if ($tm_data['s'] == 'wrestling')
                {
                    $sports['wrestling'] = 1;
                }
                else if ($tm_data['s'] == 'weight_lifting')
                {
                    $sports['weight_lifting'] = 1;
                }
                else if ($tm_data['s'] == 'boxing')
                {
                    $sports['boxing'] = 1;
                }
                else if ($tm_data['s'] == 'body_building')
                {
                    $sports['body_building'] = 1;
                }
            }
        }

        if (in_array('kabaddi_cls_w18',$added_tournament))
        {
            if ($name_of_tournament == '')
            {
                $name_of_tournament .= 'Kabaddi';
            }
            else
            {
                $name_of_tournament .= '<br> Kabaddi';
            }

            $sports['kabaddi'] = 1;
        }

        return array('name_of_tournament' => $name_of_tournament,'sports' => $sports);
    }
}
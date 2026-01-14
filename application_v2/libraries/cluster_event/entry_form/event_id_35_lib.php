<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class event_id_35_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
    }
    function index($event_id,$user_id)
    {
        $bulk = array();

        /*$event_id= (int) $event_id;*/
       // $event_id= 24;
        $user_id= (int) $user_id;
           
         $dynamicFieldIdIndexedArray=array();
         $dataIndexedArray=array();


        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
            FROM aipscb_19_orgdtl_data a 
            INNER JOIN (
                SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 35 GROUP BY b.dyfield_id
                ) d  ON a.formfield_id = d.formfield_id 
            WHERE a.event_id = 35 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

      
        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();
        
        $x=0;
        foreach ($rgdtl['details'] as $key => $value_df) {
            # code...
         // print_r($value_df->dyfield_id);

            $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

            if($value_df->field_title== 'team_manager_details') {

                $dataIndexedArray[]=0;

            } elseif($value_df->field_title== 'team_captain_details') {

                $dataIndexedArray[]=1;

            } elseif($value_df->field_title== 'coach_details') {

                $dataIndexedArray[]=1;

            } elseif($value_df->field_title== 'doctor_details') {

                $dataIndexedArray[]=1;

            } elseif($value_df->field_title== 'assistant_coach_details') {

                $dataIndexedArray[]=1;

            } 


        }


        $bulk['tm_manager_name']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
        $bulk['doctor_name']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';
        $bulk['coach_name']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';
        $bulk['asst_coach_name']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';
        $bulk['tm_captain_name']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';
      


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

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](team_championship)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
        $bulk['team_championship_men']=$obj->result();
        $bulk['count_tcm']=$obj->num_rows();


      

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](team_championship)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
        $bulk['team_championship_women']=$obj->result();
        $bulk['count_tcw']=$obj->num_rows();


        // $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" and extra_field_data REGEXP "[[:<:]](recurve_division_mixed)[[:>:]]"';
        // $obj=$this->ci->db->query($sql);
        // $bulk['players_recurve_division_mixed']=$obj->result();
        // $bulk['count_rd_mixed']=$obj->num_rows();



        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](open_singles)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
        $bulk['open_singles_men']=$obj->result();
        $bulk['count_osm']=$obj->num_rows();



        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](open_singles)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
        $bulk['open_singles_women']=$obj->result();
        $bulk['count_osw']=$obj->num_rows();



        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](open_doubles)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
        $bulk['open_doubles_men']=$obj->result();
        $bulk['count_odm']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](open_doubles)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
        $bulk['open_doubles_women']=$obj->result();
        $bulk['count_odw']=$obj->num_rows();


        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](veteran_singles_50_plus)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
        $bulk['veteran_singles_50_plus_men']=$obj->result();
        $bulk['count_vsm']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](veteran_singles_50_plus)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
        $bulk['veteran_singles_50_plus_women']=$obj->result();
        $bulk['count_vsw']=$obj->num_rows();



        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](veteran_doubles_50_plus)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
        $bulk['veteran_doubles_50_plus_men']=$obj->result();
        $bulk['count_vdm']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](veteran_doubles_50_plus)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
        $bulk['veteran_doubles_50_plus_women']=$obj->result();
        $bulk['count_vdw']=$obj->num_rows();

        // $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](indian_round)[[:>:]]" and extra_field_data REGEXP "[[:<:]](indian_round_mixed)[[:>:]]"';
        // $obj=$this->ci->db->query($sql);
        // $bulk['players_indian_round_mixed']=$obj->result();
        // $bulk['count_ir_mixed']=$obj->num_rows();

        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        //echo $sql;
        $obj=$this->ci->db->query($sql);

        $bulk['travel_plan']=$obj->result();
        $bulk['count_tr']=$obj->num_rows();



        $certified_that_index = 0;

        if ($bulk['count_tcm']>0)
        {
            $certified_that_index = 1;
        }

        if ($bulk['count_tcw']>0)
        {
            $certified_that_index = 2;
        }

        if ($bulk['count_osm']>0)
        {
            $certified_that_index = 3;
        }

        if ($bulk['count_osw']>0)
        {
            $certified_that_index = 4;
        }

        if ($bulk['count_odm']>0)
        {
            $certified_that_index = 5;
        }

        if ($bulk['count_odw']>0)
        {
            $certified_that_index = 6;
        }
        if ($bulk['count_vsm']>0)
        {
            $certified_that_index = 7;
        }
        if ($bulk['count_vsw']>0)
        {
            $certified_that_index = 8;
        }
        if ($bulk['count_vdm']>0)
        {
            $certified_that_index = 9;
        }
        if ($bulk['count_vdw']>0)
        {
            $certified_that_index = 10;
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
        $sql.=' COUNT(CASE WHEN player_rank = "Other" THEN player_rank END) Other ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id ;
        $sql.=' GROUP BY player_gender ';
        $obj=$this->ci->db->query($sql);
        $nominal_roll_rankwise = $obj->result('array');
        $bulk['nominal_roll_rankwise'] = array(
            'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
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
                $bulk['nominal_roll_rankwise']['men']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Class IV']+$nrrw_v['Other']+$nrrw_v['Constable'];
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
                $bulk['nominal_roll_rankwise']['women']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Class IV']+$nrrw_v['Other']+$nrrw_v['Constable'];
            }
        }

        $bulk['men'] = array();

        $bulk['women'] = array();

        return $bulk;
    }
}
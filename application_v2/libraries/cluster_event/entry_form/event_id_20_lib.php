<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class event_id_20_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helper('cluster_sports');
    }
    function get_event_text($result){

            if($result){
            
                $text=$result;
            
          
            $added_text = explode('|', $text);
            $ref_data = csh_event_20('type_0');            
            $new_text = '';
            $i=0;
            $a='';
            $f1=1;$f2=1;$f3=1;$f4=1;$f5=1;$f6=1;$f7=1;$f8=1;
            $f9=1;$f10=1;$f11=1;$f12=1;$f13=1;$f14=1;
            foreach ($added_text as $category)
            {
                        
                if (array_key_exists($category, $ref_data))
                { 

                    $ref_data_category = $ref_data[$category];
                   
                    if ($f1==1 && $ref_data_category['cat']=='Team Event Open to all ranks GO') {
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        $f1=0;
                    }else if ( $f2==1 && $ref_data_category['cat']=='Open Category – Open to all ranks GO') {
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        $f2=0;
                    }else if ( $f3==1 &&  $ref_data_category['cat']=='Veteran Category Only 45+Open to all ranks GO') {
                        
                       $f3=0;
                      
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f4==1 && $ref_data_category['cat']=='Gazetted Officers only – Open Category') {
                        
                        $f4=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f5==1 && $ref_data_category['cat']=='Gazetted Officers only – Veteran Category 45+') {
                        
                        $f5=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f6==1 && $ref_data_category['cat']=='Team Event Open to all ranks NGO') {
                        
                       $f6=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f7==1 && $ref_data_category['showtxt']== 'Open Category – Open to all ranks NGO') {
                        
                       $f7=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f8==1 && $ref_data_category['cat']=='Veteran Category Only 45+Open to all ranks NGO') {
                        
                        $f8=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f9==1 && $ref_data_category['cat']=='Open Category Women GO – Open to all ranks') {
                        
                        $f9=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f10==1 && $ref_data_category['cat']=='Veteran Category Women GO Only 45+Open to all ranks') {
                        
                        $f10=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f11==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Open Category') {
                        
                        $f11=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f12==1 && $ref_data_category['cat']=='Open Category Women NGO – Open to all ranks') {
                        
                        $f12=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f13==1 && $ref_data_category['cat']=='Veteran Category Women NGO Only 45+Open to all ranks') {
                        
                        $f13=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f14==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Veteran Category 45+') {
                        
                        $f14=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }


                    if ($ref_data_category['t2'])
                    {
                        $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                    }
                    else
                    {
                        $new_text .= ''.$ref_data_category['t'].',<br>';
                    }

                }

            }
            //print_r($new_text);
        
        return $new_text;
    }
    return '';
    }
    function index($event_id,$user_id)
    {
        $bulk = array();

        $event_id= (int) $event_id;
        $user_id= (int) $user_id;

        
        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
        FROM aipscb_19_orgdtl_data a 
        INNER JOIN (
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 20 AND c.`title_db` = "name" GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = 20 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();
 // echo"<pre>";
 // print_r($rgdtl['details']);

        $x=0;
        $dataIndexedArray=array(0,1,2);
        foreach ($rgdtl['details'] as $key => $value_df) {
         $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

         if($value_df->field_title== 'team_manager_details') {

             $dataIndexedArray[]=0;

         } elseif($value_df->field_title== 'team_captain_details') {

             $dataIndexedArray[]=1;

         }  elseif($value_df->field_title== 'coach_details') {

             $dataIndexedArray[]=3;

         } 



     }
     

     $bulk['team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
     $bulk['team_captain_details']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';

     $bulk['coach_details']=isset($rgdtl['details'][$dataIndexedArray[2]]->user_value)?$rgdtl['details'][$dataIndexedArray[2]]->user_value:'-';




     // Mobile No 

     $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
     FROM aipscb_19_orgdtl_data a 
     INNER JOIN (
     SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 20 AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
     ) d  ON a.formfield_id = d.formfield_id 
     WHERE a.event_id = 20 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "mobile_no"';
     
     $obj=$this->ci->db->query($sql);
     $rgdtl['details_mobile']=$obj->result();
     
     $x=0;
     foreach ($rgdtl['details_mobile'] as $key => $value_df) {
       $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

       if($value_df->field_title== 'team_manager_details_mobile') {

         $dataIndexedArray[]=0;

       } elseif($value_df->field_title== 'team_captain_details_mobile') {

         $dataIndexedArray[]=1;

       } elseif($value_df->field_title== 'coach_details_mobile') {

         $dataIndexedArray[]=2;

       } 



     }



     $bulk['team_manager_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[0]]->user_value:'-';
     $bulk['team_captain_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[1]]->user_value:'-';

     $bulk['coach_details_mobile']=isset($rgdtl['details_mobile'][$dataIndexedArray[2]]->user_value)?$rgdtl['details_mobile'][$dataIndexedArray[2]]->user_value:'-';

   


   
         //$bulk['count_rdm']=$obj->num_rows();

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

        

     $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](go)[[:>:]]" AND player_gender = "1"';
     $obj=$this->ci->db->query($sql);
     $bulk['players_gom']=$obj->result();
     $bulk['count_gom']=$obj->num_rows();

    // $bulk['event_text_gom']=$this->get_event_text($obj->result());


     $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](go)[[:>:]]" AND player_gender = "2"';
     $obj=$this->ci->db->query($sql);
     $bulk['players_gow']=$obj->result();
     $bulk['count_gow']=$obj->num_rows();
   //  $bulk['event_text_gow']="";

     $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" AND player_gender = "1"';
     $obj=$this->ci->db->query($sql);
     $bulk['players_ngom']=$obj->result();
     $bulk['count_ngom']=$obj->num_rows();
     //$bulk['event_text_ngom']="";

     $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" AND player_gender = "2"';
     $obj=$this->ci->db->query($sql);
     $bulk['players_ngow']=$obj->result();
     $bulk['count_ngow']=$obj->num_rows();
     //$bulk['event_text_ngow']="";




        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $certified_that_index = 0;

        if ($bulk['count_gom']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count_ngom']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count_gow']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count_ngow']>0)
        {
            $certified_that_index = 1;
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
                $bulk['nominal_roll_rankwise']['men']['Constable']      = $nrrw_v['Constable'];
                $bulk['nominal_roll_rankwise']['men']['Class IV']       = $nrrw_v['Class IV'];
                $bulk['nominal_roll_rankwise']['men']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];
            }
            if ($nrrw_v['player_gender'] == 2)
            {
                $bulk['nominal_roll_rankwise']['women']['GO']             = $nrrw_v['GO'];
                $bulk['nominal_roll_rankwise']['women']['INSP']           = $nrrw_v['INSP'];
                $bulk['nominal_roll_rankwise']['women']['SI']             = $nrrw_v['SI'];
                $bulk['nominal_roll_rankwise']['women']['ASI']            = $nrrw_v['ASI'];
                $bulk['nominal_roll_rankwise']['women']['Head Constable'] = $nrrw_v['Head Constable'];
                $bulk['nominal_roll_rankwise']['women']['Constable']      = $nrrw_v['Constable'];
                $bulk['nominal_roll_rankwise']['women']['Class IV']       = $nrrw_v['Class IV'];
                $bulk['nominal_roll_rankwise']['women']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];
            }
        }

        $bulk['men'] = array();

        $bulk['women'] = array();

        return $bulk;
    }
}
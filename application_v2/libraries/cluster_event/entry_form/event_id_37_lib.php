<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_37_lib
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

               $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
               FROM aipscb_19_orgdtl_data a 
               INNER JOIN (
               SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 37 AND c.`title_db` = "name" GROUP BY b.dyfield_id
               ) d  ON a.formfield_id = d.formfield_id 
               WHERE a.event_id = 37 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

               $obj=$this->ci->db->query($sql);
               $rgdtl['details']=$obj->result();
     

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




            // Designation No 

                  $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
                      FROM aipscb_19_orgdtl_data a 
                      INNER JOIN (
                          SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 37 AND c.`title_db` = "designation" GROUP BY b.dyfield_id
                          ) d  ON a.formfield_id = d.formfield_id 
                      WHERE a.event_id = 37 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "designation"';
                
                      $obj=$this->ci->db->query($sql);
                      $rgdtl['details_designation']=$obj->result();
                    //  echo "<pre>";
                     // print_r($rgdtl['details_designation']);die;

                      $x=0;
                      foreach ($rgdtl['details_designation'] as $key => $value_df) {
                          $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

                          if($value_df->field_title== 'team_manager_details_designation') {

                              $dataIndexedArray[]=0;

                          } elseif($value_df->field_title== 'team_captain_details_designation') {

                              $dataIndexedArray[]=1;

                          } 



                      }



                      $bulk['team_manager_details_designation']=isset($rgdtl['details_designation'][$dataIndexedArray[0]]->user_value)?$rgdtl['details_designation'][$dataIndexedArray[0]]->user_value:'-';
                      $bulk['team_captain_details_designation']=isset($rgdtl['details_designation'][$dataIndexedArray[1]]->user_value)?$rgdtl['details_designation'][$dataIndexedArray[1]]->user_value:'-';


           // $bulk['coach_details']=isset($rgdtl['details'][$dataIndexedArray[2]]->user_value)?$rgdtl['details'][$dataIndexedArray[2]]->user_value:'-';


        $sql='SELECT b.*, a.inst_name, c.state_cpo_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_mngr_f3,team_captain_f1,team_captain_f3,team_doc_f1,team_doc_f3,auth_sign_name,auth_sign_dsgn_text FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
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
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]](177_air_rifle_10m_1_int|177_air_rifle_10m_2_int|22_free_std_rifle_prone_50m_1_int|22_free_std_rifle_prone_50m_2_int|22_free_std_rifle_3_position_50m_1_int|22_free_std_rifle_3_position_50m_2_int|big_bore_free_rifle_prone_300m_1_int|big_bore_free_rifle_prone_300m_2_int|big_bore_free_rifle_3_position_300m_1_int|big_bore_free_rifle_3_position_300m_2_int|177_air_pistol_10m_1_int|177_air_pistol_10m_2_int|22_std_pistol_25m_1_int|22_rapid_fire_pistol_25m_1_int|center_fire_pistol_25m_1_int|22_sports_pistol_25m_2_int|22_free_pistol_50m_1_int)[[:>:]]") ';
        $obj=$this->ci->db->query($sql);
        $bulk_players=$obj->result();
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

        $bulk['men'] = array();

        $bulk['women'] = array();

        $event_name = array();

        $categories = csh_event_6('type_2');

        $players = array();

        foreach ($bulk_players as $player)
        {
            foreach ($categories as $category)
            {
                if (false === strpos($player->player_event, $category))
                {
                    continue;
                }

                if ( ! array_key_exists($category,$players))
                {
                    $players[$category] = array();
                }

                $players[$category][] = $player;
            }
        }

        $bulk['players'] = $players;

        $bulk['categories'] = csh_event_6('type_1');

        return $bulk;
    }
}
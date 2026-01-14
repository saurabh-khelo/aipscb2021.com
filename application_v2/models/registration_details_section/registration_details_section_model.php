<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Registration_details_section_model extends CI_model {
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    private $tbl_sport      = 'ref_sports_activity_name';
    private $tbl_event      = 'aipscb_19_events';
    private $tbl_cls_bmain  = 'cluster_branch_main';
    private $tbl_cls_brel   = 'cluster_branch_rel';
    private $tbl_cls_rlist  = 'cluster_role_list';
    private $tbl_my_stud    = 'userclass_members_list';
    private $tbl_prf_indv   = 'individual_profile';
    private $tbl_prf_inst   = 'institution_profile';
    private $tbl_prf_plyr   = 'player_profile';
    private $tbl_users      = 'users';
    private $tbl_tm_main    = 'tournament_main';
    private $tbl_certif     = 'user_certificate_section';
    private $tbl_award      = 'user_award_section';
    private $tbl_notf_w     = 'web_notification';
    private $tbl_showcased  = 'aipscb_intern_medal_winers';

    private $table1 = 'aipscb_player';
    private $table2 = 'aipscb_state_cpo_list';
    private $table3 = 'aipscb_registered_players';
    private $table4 = 'aipscb_registered_state_cpo';
    private $table5 = 'aipscb_notification';
    private $table6 = 'aipscb_press_release';
    private $table7 = 'aipscb_19_registered_state_cpo';
    private $table8 = 'aipscb_19_player_list';
    private $table9 = 'aipscb_19_dutymeet_dog_squad';
    private $table10 = 'aipscb_19_horse_list';

    private $date_Ymd_his = 'Y-m-d H:i:s';


// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// State CPO ALLSPORT DATA DYNAMIC REPORT - 
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- 

    function aipscb_state_cpo_allsport_data_dynamic_report_for_staticEvent($event_id){

        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' RIGHT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            foreach ($obj->result() as $scpo) {

                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }
                
                ///////////////////////////Get Team Manager for all cpo///////////////

                $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
                FROM aipscb_19_orgdtl_data a 
                INNER JOIN (
                SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "name" GROUP BY b.dyfield_id
                ) d  ON a.formfield_id = d.formfield_id 
                WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "name"';

                $obj=$this->db->query($sql);
                $rgdtl['details']=$obj->result();                    
                $x=0;
                $dataIndexedArray=array(0);

                foreach ($rgdtl['details'] as $key => $value_df) {

                    $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;
                    if($value_df->field_title== 'team_manager_details') {
                        $dataIndexedArray[]=0;
                    }
                }


                $bulk['team_manager_name']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';


                ///////////////////////////Get Rank of Team Manager for all cpo///////////////


                $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
                FROM aipscb_19_orgdtl_data a 
                INNER JOIN (
                SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "designation" GROUP BY b.dyfield_id
                ) d  ON a.formfield_id = d.formfield_id 
                WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "designation"';

                $obj=$this->db->query($sql);
                $rgdtl['details']=$obj->result();
                $x=0;
                $dataIndexedArray=array(0);


                foreach ($rgdtl['details'] as $key => $value_df) {

                    $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

                    if($value_df->field_title== 'team_manager_details') {
                        $dataIndexedArray[]=0;
                    }
                }  


                $bulk['team_manager_designation']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';

                ///////////////////////////Get Mobile No of Team Manager for all cpo///////////////


                $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
                FROM aipscb_19_orgdtl_data a 
                INNER JOIN (
                SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
                ) d  ON a.formfield_id = d.formfield_id 
                WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "mobile_no"';



                $obj=$this->db->query($sql);
                $rgdtl['details']=$obj->result();
                $x=0;
                $dataIndexedArray=array(0);

                foreach ($rgdtl['details'] as $key => $value_df) {
                    $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

                    if($value_df->field_title== 'team_manager_details') {
                        $dataIndexedArray[]=0;
                    }
                }     

                $bulk['team_manager_mobile']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                 $return[$scpo->user_id]['team_manager_name'] = $bulk['team_manager_name'];
                 $return[$scpo->user_id]['team_manager_designation'] = $bulk['team_manager_designation'];
                 $return[$scpo->user_id]['team_manager_mobile'] = $bulk['team_manager_mobile'];
                 $return[$scpo->user_id]['name'] =  $scpo->state_cpo_name;
            }
        }

        return $return;
    }

// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    
    //  Admin_acitivities_model - state_cpo_allsport_data_8th_archery_clstr2019
    function state_cpo_allsport_data_for_ArcheryTemplate($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        /*$sql .= ' WHERE a.is_active = 1 ';*/
        $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';


        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_for_ArcheryTemplate($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }


    function state_cpo_added_player_stats_for_ArcheryTemplate($event_id){
        $events = array();

        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" THEN player_event END) recurve_division, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](compound_division)[[:>:]]" THEN player_event END) compound_division, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](indian_round)[[:>:]]" THEN player_event END) indian_round, ';
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }

                $events[$scpo->user_id]['rd'.$kw_g]  = $scpo->recurve_division;
                $events[$scpo->user_id]['cd'.$kw_g]  = $scpo->compound_division;
                $events[$scpo->user_id]['ir'.$kw_g]  = $scpo->indian_round;
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }

        return $events;
    }



    // Admin_acitivities_model - state_cpo_allsport_data_dynamic_report2019
    function state_cpo_allsport_data_dynamic_ArcheryTemplate($event_id){
         $return = array();

         $sql = ' SELECT a.user_id, a.state_cpo_name, ';
         $sql .= ' p.cpo_id, p.status, p.mail_sent ';
         $sql .= ' FROM '.$this->table2.' a ';
         $sql .= ' RIGHT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
         /*$sql .= ' WHERE a.is_active = 1 ';*/
         $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';

         $obj = $this->db->query($sql);

         if ($obj->num_rows() > 0) {


         foreach ($obj->result() as $scpo) {
          
             if ( ! in_array($scpo->user_id, $return)) {
                 $return[$scpo->user_id] = array();
             }
            ///////////////////////////Get Team Manager for all cpo///////////////

             $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
             FROM aipscb_19_orgdtl_data a 
             INNER JOIN (
             SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "name" GROUP BY b.dyfield_id
             ) d  ON a.formfield_id = d.formfield_id 
             WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "name"';

             $obj=$this->db->query($sql);
             $rgdtl['details']=$obj->result();                    
             $x=0;
             $dataIndexedArray=array(0);
             foreach ($rgdtl['details'] as $key => $value_df) {
              $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

              if($value_df->field_title== 'team_manager_details') {

                  $dataIndexedArray[]=0;

              } 

          }                      

          $bulk['team_manager_name']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';


            ///////////////////////////Get Rank of Team Manager for all cpo///////////////
          $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
          FROM aipscb_19_orgdtl_data a 
          INNER JOIN (
          SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "designation" GROUP BY b.dyfield_id
          ) d  ON a.formfield_id = d.formfield_id 
          WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "designation"';

          $obj=$this->db->query($sql);
          $rgdtl['details']=$obj->result();
          $x=0;
          $dataIndexedArray=array(0);
          foreach ($rgdtl['details'] as $key => $value_df) {
             $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

             if($value_df->field_title== 'team_manager_details') {

                 $dataIndexedArray[]=0;

             } 

         }                      

         $bulk['team_manager_designation']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';


         ///////////////////////////Get Mobile No of Team Manager for all cpo///////////////
         $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
         FROM aipscb_19_orgdtl_data a 
         INNER JOIN (
         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
         ) d  ON a.formfield_id = d.formfield_id 
         WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "mobile_no"';

         $obj=$this->db->query($sql);
         $rgdtl['details']=$obj->result();
         $x=0;
         $dataIndexedArray=array(0);
         foreach ($rgdtl['details'] as $key => $value_df) {
             $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

             if($value_df->field_title== 'team_manager_details') {

                 $dataIndexedArray[]=0;

             } 

         }                      

         $bulk['team_manager_mobile']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
             
         $return[$scpo->user_id]['user_id'] = $scpo->user_id;
         $return[$scpo->user_id]['team_manager_name'] = $bulk['team_manager_name'];
         $return[$scpo->user_id]['team_manager_designation'] = $bulk['team_manager_designation'];
         $return[$scpo->user_id]['team_manager_mobile'] = $bulk['team_manager_mobile'];
         $return[$scpo->user_id]['name'] =  $scpo->state_cpo_name;


            }
        }

        return $return;
    }



    function state_cpo_sport_gender_data_for_archeryTemplate($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'compound_division' => 'Compound Division',
            'recurve_division' => 'Recurve Division',
            'indian_round' => 'Indian Round'
        );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id ='.$event_id.' AND a.player_event REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }


// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// Badminton Championship
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- 
    
    // OLD state_cpo_allsport_data_12th_badminton_clstr2019
    function state_cpo_allsport_data_for_BadmintonTemplate($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        /*$sql .= ' WHERE a.is_active = 1 ';*/
        $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_for_BadmintonTemplate($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('go_men'=>0,'go_women'=>0,'ngo_men'=>0,'ngo_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    //OLD - state_cpo_added_player_stats_12th_badminton_clstr2019
    function state_cpo_added_player_stats_for_BadmintonTemplate($event_id){
        $events = array();

        $badminton_cat = array(
    
            'ev__team_evnt_open_all__tm__men_go',
            'ev__open_all__tm__men_go_m_s',
            'ev__open_all__tm__men_go_m_d',
            'ev__open_all__tm__men_go_x_d',
       
            'ev__veteran_45__tm__men_go_m_s',
            'ev__veteran_45__tm__men_go_m_d',
            'ev__veteran_45__tm__men_go_x_d',
       
            'ev__veteran_50__tm__men_go_m_s',
            'ev__veteran_50__tm__men_go_m_d',
            'ev__veteran_50__tm__men_go_x_d',
       
            'ev__veteran_55__tm__men_go_m_s',
            'ev__veteran_55__tm__men_go_m_d',
            'ev__veteran_55__tm__men_go_x_d',
       
            'ev__go_all__tm__men_go_m_s',
            'ev__go_all__tm__men_go_m_d',
            'ev__go_all__tm__men_go_x_d',
       
            'ev__go_veteran_45__tm__men_go_m_s',
            'ev__go_veteran_45__tm__men_go_m_d',
            'ev__go_veteran_45__tm__men_go_x_d',
       
            'ev__go_veteran_50__tm__men_go_m_s',
            'ev__go_veteran_50__tm__men_go_m_d',
            'ev__go_veteran_50__tm__men_go_x_d',
       
            'ev__go_veteran_55__tm__men_go_m_s',
            'ev__go_veteran_55__tm__men_go_m_d',
            'ev__go_veteran_55__tm__men_go_x_d',
       
            'ev__team_evnt_open_all__tm__men_ngo',
       
            'ev__open_all__tm__men_ngo_m_s',
            'ev__open_all__tm__men_ngo_m_d',
            'ev__open_all__tm__men_ngo_x_d',
       
            'ev__veteran_45__tm__men_ngo_m_s',
            'ev__veteran_45__tm__men_ngo_m_d',
            'ev__veteran_45__tm__men_ngo_x_d',
       
            'ev__veteran_50__tm__men_ngo_m_s',
            'ev__veteran_50__tm__men_ngo_m_d',
            'ev__veteran_50__tm__men_ngo_x_d',
            'ev__veteran_55__tm__men_ngo_m_s',
            'ev__veteran_55__tm__men_ngo_m_d',
            'ev__veteran_55__tm__men_ngo_x_d',
       
         
            'ev__open_all__tm__women_go_w_s',
            'ev__open_all__tm__women_go_w_d',
            'ev__open_all__tm__women_go_x_d',
       
       
            'ev__veteran_45__tm__women_go_w_s',
            'ev__veteran_45__tm__women_go_w_d',
            'ev__veteran_45__tm__women_go_x_d',
       
            'ev__veteran_50__tm__women_go_w_s',
            'ev__veteran_50__tm__women_go_w_d',
            'ev__veteran_50__tm__women_go_x_d',
       
            'ev__veteran_55__tm__women_go_w_s',
            'ev__veteran_55__tm__women_go_w_d',
            'ev__veteran_55__tm__women_go_x_d',
       
            'ev__go_all__tm__women_go_w_s',
            'ev__go_all__tm__women_go_w_d',
            'ev__go_all__tm__women_go_x_d',
       
            'ev__go_veteran_45__tm__women_go_w_s',
            'ev__go_veteran_45__tm__women_go_w_d',
            'ev__go_veteran_45__tm__women_go_x_d',
       
            'ev__go_veteran_50__tm__women_go_w_s',
            'ev__go_veteran_50__tm__women_go_w_d',
            'ev__go_veteran_50__tm__women_go_x_d',
       
            'ev__go_veteran_55__tm__women_go_w_s',
            'ev__go_veteran_55__tm__women_go_w_d',
            'ev__go_veteran_55__tm__women_go_x_d',
       
            'ev__open_all__tm__women_ngo_w_s',
            'ev__open_all__tm__women_ngo_w_d',
            'ev__open_all__tm__women_ngo_x_d',
       
            'ev__veteran_45__tm__women_ngo_w_s',
            'ev__veteran_45__tm__women_ngo_w_d',
            'ev__veteran_45__tm__women_ngo_x_d',
       
            'ev__veteran_50__tm__women_ngo_w_s',
            'ev__veteran_50__tm__women_ngo_w_d',
            'ev__veteran_50__tm__women_ngo_x_d',
       
            'ev__veteran_55__tm__women_ngo_w_s',
            'ev__veteran_55__tm__women_ngo_w_d',
            'ev__veteran_55__tm__women_ngo_x_d'
       );

       $table_tennis_cat = array(
        
            'tt_ev__team_evnt_open_all__tm__men_go',
            'tt_ev__open_all__tm__men_go_m_s',
            'tt_ev__open_all__tm__men_go_m_d',
            'tt_ev__open_all__tm__men_go_x_d',
    
            'tt_ev__veteran_40__tm__men_go_m_s',
            'tt_ev__veteran_40__tm__men_go_m_d',
            'tt_ev__veteran_40__tm__men_go_x_d',
    
            'tt_ev__veteran_50__tm__men_go_m_s',
            'tt_ev__veteran_50__tm__men_go_m_d',
            'tt_ev__veteran_50__tm__men_go_x_d',
    
            'tt_ev__go_all__tm__men_go_m_s',
            'tt_ev__go_all__tm__men_go_m_d',
            'tt_ev__go_all__tm__men_go_x_d',
            'tt_ev__go_veteran_40__tm__men_go_m_s',
            'tt_ev__go_veteran_40__tm__men_go_m_d',
            'tt_ev__go_veteran_40__tm__men_go_x_d',
            'tt_ev__go_veteran_50__tm__men_go_m_s',
            'tt_ev__go_veteran_50__tm__men_go_m_d',
            'tt_ev__go_veteran_50__tm__men_go_x_d',
    
            'tt_ev__team_evnt_open_all__tm__men_ngo',
    
            'tt_ev__open_all__tm__men_ngo_m_s',
            'tt_ev__open_all__tm__men_ngo_m_d',
            'tt_ev__open_all__tm__men_ngo_x_d',
            'tt_ev__veteran_40__tm__men_ngo_m_s',
            'tt_ev__veteran_40__tm__men_ngo_m_d',
            'tt_ev__veteran_40__tm__men_ngo_x_d',
            'tt_ev__veteran_50__tm__men_ngo_m_s',
            'tt_ev__veteran_50__tm__men_ngo_m_d',
            'tt_ev__veteran_50__tm__men_ngo_x_d',
    
        
            'tt_ev__open_all__tm__women_go_w_s',
            'tt_ev__open_all__tm__women_go_w_d',
            'tt_ev__open_all__tm__women_go_x_d',
    
    
            'tt_ev__veteran_40__tm__women_go_w_s',
            'tt_ev__veteran_40__tm__women_go_w_d',
            'tt_ev__veteran_40__tm__women_go_x_d',
    
            'tt_ev__veteran_50__tm__women_go_w_s',
            'tt_ev__veteran_50__tm__women_go_w_d',
            'tt_ev__veteran_50__tm__women_go_x_d',
    
            'tt_ev__go_all__tm__women_go_w_s',
            'tt_ev__go_all__tm__women_go_w_d',
            'tt_ev__go_all__tm__women_go_x_d',
    
            'tt_ev__go_veteran_40__tm__women_go_w_s',
            'tt_ev__go_veteran_40__tm__women_go_w_d',
            'tt_ev__go_veteran_40__tm__women_go_x_d',
    
            'tt_ev__go_veteran_50__tm__women_go_w_s',
            'tt_ev__go_veteran_50__tm__women_go_w_d',
            'tt_ev__go_veteran_50__tm__women_go_x_d',
    
            'tt_ev__open_all__tm__women_ngo_w_s',
            'tt_ev__open_all__tm__women_ngo_w_d',
            'tt_ev__open_all__tm__women_ngo_x_d',
    
            'tt_ev__veteran_40__tm__women_ngo_w_s',
            'tt_ev__veteran_40__tm__women_ngo_w_d',
            'tt_ev__veteran_40__tm__women_ngo_x_d',
    
            'tt_ev__veteran_50__tm__women_ngo_w_s',
            'tt_ev__veteran_50__tm__women_ngo_w_d',
            'tt_ev__veteran_50__tm__women_ngo_x_d'
    );

        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN extra_field_data REGEXP "[[:<:]](go)[[:>:]]" THEN extra_field_data END) go, ';
        $sql.=' COUNT(CASE WHEN extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" THEN extra_field_data END) ngo, ';
     
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
    
        $sql.=' and player_event REGEXP "[[:<:]]('.(implode('|', $badminton_cat)).')[[:>:]]"';
        $sql.=' GROUP BY user_id, player_gender ';


        $sql_table_tennis=' SELECT user_id, player_gender, ';
        $sql_table_tennis.=' COUNT(CASE WHEN extra_field_data REGEXP "[[:<:]](go)[[:>:]]" THEN extra_field_data END) go, ';
        $sql_table_tennis.=' COUNT(CASE WHEN extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" THEN extra_field_data END) ngo, ';
        $sql_table_tennis.=' COUNT(player_id) AS all_plyrs ';
        $sql_table_tennis.=' FROM aipscb_19_player_list ';
        $sql_table_tennis.=' WHERE event_id = '.$event_id;
        $sql_table_tennis.=' and player_event REGEXP "[[:<:]]('.(implode('|', $table_tennis_cat)).')[[:>:]]"';
        $sql_table_tennis.=' GROUP BY user_id, player_gender ';
        //echo $sql_table_tennis; die;
        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id]['badminton'] = array('go_men'=>0,'go_women'=>0,'ngo_men'=>0,'ngo_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }
              //  echo"<pre>";
                //print_r($scpo);
                $events[$scpo->user_id]['badminton']['go'.$kw_g]  = $scpo->go;
                $events[$scpo->user_id]['badminton']['ngo'.$kw_g]  = $scpo->ngo;
            
                //$events[$scpo->user_id]['badminton']['all'.$kw_g] = $scpo->all_plyrs;
            }
        }


        /** Get all players count */

       // $events = array();

        $sql_all_player=' SELECT user_id, player_gender, ';
       // $sql_all_player.=' COUNT(CASE WHEN player_event LIKE "%_go%"  ';
        $sql_all_player.=' COUNT(CASE WHEN extra_field_data REGEXP "[[:<:]](go)[[:>:]]" THEN extra_field_data END) go, ';
        $sql_all_player.=' COUNT(CASE WHEN extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" THEN extra_field_data END) ngo, ';
      //  $sql_all_player.=' COUNT(CASE WHEN extra_field_data like "%go1%" THEN extra_field_data END) go, ';
       // $sql_all_player.=' COUNT(CASE WHEN extra_field_data like "%ngo1%" THEN extra_field_data END) ngo, ';
        $sql_all_player.=' COUNT(player_id) AS all_plyrs ';
        $sql_all_player.=' FROM aipscb_19_player_list ';
        $sql_all_player.=' WHERE event_id = '.$event_id;
        $sql_all_player.=' GROUP BY user_id, player_gender ';


        $obj_all_player = $this->db->query($sql_all_player);

        if ($obj_all_player->num_rows() > 0) {
            foreach ($obj_all_player->result() as $scpo_all) {

                if ($scpo_all->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }
            
                $events[$scpo_all->user_id]['all'.$kw_g] = $scpo_all->all_plyrs;
            }
        }

        /** Get table tennis */

        $obj_tt = $this->db->query($sql_table_tennis);

        if ($obj_tt->num_rows() > 0) {
            foreach ($obj_tt->result() as $scpo_tt) {
                if ( ! array_key_exists($scpo_tt->user_id,$events)) {
                    $events[$scpo_tt->user_id]['table_tennis'] = array('go_men'=>0,'go_women'=>0,'ngo_men'=>0,'ngo_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo_tt->player_gender == 1) {
                    $kw_g_tt = '_men';
                } else {
                    $kw_g_tt = '_women';
                }
              //  echo"<pre>";
                //print_r($scpo_tt);
                $events[$scpo_tt->user_id]['table_tennis']['go'.$kw_g_tt]  = $scpo_tt->go;
                $events[$scpo_tt->user_id]['table_tennis']['ngo'.$kw_g_tt]  = $scpo_tt->ngo;
            
                //$events[$scpo_tt->user_id]['table_tennis']['all'.$kw_g_tt] = $scpo_tt->all_plyrs;
            }
        }
      // echo "<pre>"; print_r($events); die;
        return $events;
    }
    
    //OLD - state_cpo_sport_gender_data_badminton_clstr2019
    function state_cpo_sport_gender_data_for_BadmintonTemplate($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'go' => 'GO',
            'ngo' => 'NGO'
        );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id ='.$event_id.' AND a.extra_field_data REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

    //For Duty Meet Event Only
    function state_cpo_allsport_data_dynamic_report_for_DutyMeet($event_id){

        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent,p.team_mngr_f1,p.team_mngr_f3,p.team_mngr_f5 ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' RIGHT JOIN (SELECT user_id as cpo_id, status, mail_sent,team_mngr_f1,team_mngr_f3,team_mngr_f5 FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);
      
        if ($obj->num_rows() > 0) {


            foreach ($obj->result() as $scpo) {
             
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

              $return[$scpo->user_id]['user_id'] = $scpo->user_id;
              $return[$scpo->user_id]['team_manager_name'] = $scpo->team_mngr_f1;
              $return[$scpo->user_id]['team_manager_designation'] = $scpo->team_mngr_f5;
              $return[$scpo->user_id]['team_manager_mobile'] = $scpo->team_mngr_f3;
              $return[$scpo->user_id]['name'] =  $scpo->state_cpo_name;

            }
        }
        return $return;
    }

    function state_cpo_allsport_data_dynamic_report($event_id){
         $return = array();
         $event_id_array=array(19,33);// for dutymeet
         if(!in_array($event_id, $event_id_array)){

                 $sql = ' SELECT a.user_id, a.state_cpo_name, ';
                 $sql .= ' p.cpo_id, p.status, p.mail_sent ';
                 $sql .= ' FROM '.$this->table2.' a ';
                 $sql .= ' RIGHT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
                 $sql .= ' WHERE a.is_active = 1 ';

                 $obj = $this->db->query($sql);

                 if ($obj->num_rows() > 0) {


                     foreach ($obj->result() as $scpo) {
                      
                         if ( ! in_array($scpo->user_id, $return)) {
                             $return[$scpo->user_id] = array();
                         }
                        ///////////////////////////Get Team Manager for all cpo///////////////

                         $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
                         FROM aipscb_19_orgdtl_data a 
                         INNER JOIN (
                         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "name" GROUP BY b.dyfield_id
                         ) d  ON a.formfield_id = d.formfield_id 
                         WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "name"';

                         $obj=$this->db->query($sql);
                         $rgdtl['details']=$obj->result();                    
                         $x=0;
                         $dataIndexedArray=array(0);
                         foreach ($rgdtl['details'] as $key => $value_df) {
                          $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

                          if($value_df->field_title== 'team_manager_details') {

                              $dataIndexedArray[]=0;

                          } 

                      }                      

                      $bulk['team_manager_name']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';


                        ///////////////////////////Get Rank of Team Manager for all cpo///////////////
                      $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
                      FROM aipscb_19_orgdtl_data a 
                      INNER JOIN (
                      SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "designation" GROUP BY b.dyfield_id
                      ) d  ON a.formfield_id = d.formfield_id 
                      WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "designation"';

                      $obj=$this->db->query($sql);
                      $rgdtl['details']=$obj->result();
                      $x=0;
                      $dataIndexedArray=array(0);
                      foreach ($rgdtl['details'] as $key => $value_df) {
                         $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

                         if($value_df->field_title== 'team_manager_details') {

                             $dataIndexedArray[]=0;

                         } 

                     }                      

                     $bulk['team_manager_designation']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';


                     ///////////////////////////Get Mobile No of Team Manager for all cpo///////////////
                     $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
                     FROM aipscb_19_orgdtl_data a 
                     INNER JOIN (
                     SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
                     ) d  ON a.formfield_id = d.formfield_id 
                     WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "mobile_no"';

                     $obj=$this->db->query($sql);
                     $rgdtl['details']=$obj->result();
                     $x=0;
                     $dataIndexedArray=array(0);
                     foreach ($rgdtl['details'] as $key => $value_df) {
                         $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

                         if($value_df->field_title== 'team_manager_details') {

                             $dataIndexedArray[]=0;

                         } 

                     }                      

                     $bulk['team_manager_mobile']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
                         
                     $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                     $return[$scpo->user_id]['team_manager_name'] = $bulk['team_manager_name'];
                     $return[$scpo->user_id]['team_manager_designation'] = $bulk['team_manager_designation'];
                     $return[$scpo->user_id]['team_manager_mobile'] = $bulk['team_manager_mobile'];
                     $return[$scpo->user_id]['name'] =  $scpo->state_cpo_name;
                 }
             }

            return $return;
        }else{

            $sql = ' SELECT a.user_id, a.state_cpo_name, ';
            $sql .= ' p.cpo_id, p.status, p.mail_sent,p.team_mngr_f1,p.team_mngr_f3,p.team_mngr_f5 ';
            $sql .= ' FROM '.$this->table2.' a ';
            $sql .= ' RIGHT JOIN (SELECT user_id as cpo_id, status, mail_sent,team_mngr_f1,team_mngr_f3,team_mngr_f5 FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
            $sql .= ' WHERE a.is_active = 1 ';

            $obj = $this->db->query($sql);
          
            if ($obj->num_rows() > 0) {


                foreach ($obj->result() as $scpo) {
                 
                    if ( ! in_array($scpo->user_id, $return)) {
                        $return[$scpo->user_id] = array();
                    }

                  $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                  $return[$scpo->user_id]['team_manager_name'] = $scpo->team_mngr_f1;
                  $return[$scpo->user_id]['team_manager_designation'] = $scpo->team_mngr_f5;
                  $return[$scpo->user_id]['team_manager_mobile'] = $scpo->team_mngr_f3;
                  $return[$scpo->user_id]['name'] =  $scpo->state_cpo_name;

                }
            }
            return $return;
        }
    }

    function state_cpo_sport_gender_data_for_GenericTemplate($event_id,$gov_org_id=0,$sport=0,$gender=0){
       $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
       $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
       $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
       $Data = $this->db->query($_Q_Data);

       if ($Data->num_rows() != 1) {
           return NULL;
       }

       $sport_name = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);
       $gender_name = array(
           1 => 'Male',
           2 => 'Female'
       );

       if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
           return NULL;
       }

       $sport_name  = $sport_name[$sport];
       $gender_name = $gender_name[$gender];

       if($sport=="free_style"){$sport = "wrestling_".$gender."_fs";}else if($sport =="greco_roman_style"){$sport = "wrestling_".$gender."_grs"; }else if($sport=="gymnasium"){$sport="gymnastics";}

        if($sport=="taolu" || $sport=="pencak_silat" || $sport=="pistol_shooting" || $sport=="tennis" || $sport=="sepak_takraw" || $sport=="table_tennis" || $sport=="cycling") {

           $single_sport_details = get_single_sport_type_details($event_id,$sport);
           $this->config->load("sports/".$sport);
           $entry_form_template = get_entry_form_template_by_event_id($event_id);
           if($entry_form_template=="shooting_aipdm_cluster"){
                $get_sport_category = $this->config->item("pistol_shooting_aipdm");
               } else {
                $get_sport_category = $this->config->item($sport);
            }
            $gender_text = $gender=='1'?'Men':'Women';
           if(count($get_sport_category[$single_sport_details->sport_type]['type_0']['data'][$gender_text])>0)
            {   $cat_arr = array();
                $category_list = $get_sport_category[$single_sport_details->sport_type]['type_0']['data'][$gender_text];

                    foreach($category_list as $cat_key => $cat_value){

                        if(is_array($cat_value)){

                            if(!empty($cat_value['description'])){

                                foreach ($cat_value['description'] as $wl_key => $wl_txt)
                                { 
                                    $cat_arr[] = $wl_key;
                                }
                            } else {

                                $cat_arr[] = "";
                            }

                        }else{

                            $cat_arr[] = $cat_key;
                        }
                        
                    }
                $Q_Players_sport_where = 'WHERE a.event_id = '.$event_id.' AND a.player_event REGEXP "[[:<:]]('.(implode('|', $cat_arr)).')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
             }

       }else {

            $Q_Players_sport_where = 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
       }

       $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
       $_Q_Players .= $Q_Players_sport_where;
       $Players = $this->db->query($_Q_Players);

       if ($Players->num_rows() == 0) {
           return NULL;
       }

       return array(
           'gov_org' => $Data->row(),
           'players' => $Players->result()
       );
   }

    function state_cpo_allsport_data_generic_event_clstr($event_id){

        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        /*$sql .= ' WHERE a.is_active = 1 ';*/
        $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_generic_event_clstr($event_id);
            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    //$entries = array('men_judo'=>0,'women_judo'=>0,'men_wushu'=>0,'women_wushu'=>0,'men_taekwondo'=>0,'women_taekwondo'=>0,'men_gymnastics'=>0,'women_gymnastics'=>0,'all_men'=>0,'all_women'=>0);

                    $sport_array = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);
                    
                    if(!empty($sport_array)){

                        foreach($sport_array as $sport_db_name => $sport_name){

                            $entries[$sport_name]['men'] = 0;
                            $entries[$sport_name]['women'] = 0;
                        }

                        $entries['all']['men'] = 0;
                        $entries['all']['women'] = 0;
                    }
                    
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;

            }
        }

        return $return;
    }

    function state_cpo_added_player_stats_generic_event_clstr($event_id){
        //$sports_list = csh_event_25('type_1');
        $dynamic_sports_list = get_sport_list_by_EventId($event_id);

        if(!empty($dynamic_sports_list)){

            $sports_list = array(); $team_sports_list = array(); $search_player_cat_array = array();

            foreach($dynamic_sports_list as $sport_details){ 

                $sport_db_name = $sport_details->sport_db_name;
                $this->config->load("sports/".$sport_db_name);
                $get_sport_category = $this->config->item($sport_db_name);

                $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_1'];
                
                foreach($get_single_sport_cat_array as $cat_slug => $cat_value){

                    if($cat_slug=="cluster_".$sport_db_name."_m" || $cat_slug=="cluster_".$sport_db_name."_w"){
                            $cat_slug = 'cluster_'.$sport_details->sport_db_name.'_'.$event_id;
                            $team_sports_list[$cat_slug] =  $cat_value['s'];
                            $search_player_cat_array[] = $cat_slug;
                            
                        } else {

                            $sports_list[$cat_slug] =  $cat_value;
                            $search_player_cat_array[] = $cat_slug;
                        }
                        
                }
            }
 
        }     
            //$sports_cat_slug_array = get_type_2_sport_categories_list_by_EventId($event_id); 
            $sports_cat_slug_list = implode("|", $search_player_cat_array);

            $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
            $sql .= ' WHERE event_id = '.$event_id.' and player_event REGEXP "[[:<:]]('.$sports_cat_slug_list.')[[:>:]]" ';

            $obj  = $this->db->query($sql);
            $loop = array();
        
           $sports_list_arr = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);
 
           foreach ($obj->result() as $player)
            {
                foreach($sports_list_arr as $sport_db_name => $sport_name ){

                    $loop[$player->user_id][$sport_db_name] = array('men'=>array(),'women'=>array());
                }

                /*if($sport_name=="gymnastics"){
                    $loop[$player->user_id][$sport_name] = array('men'=>array(),'women'=>array());
                }*/
                $loop[$player->user_id]["all"] = array('men'=>0,'women'=>0);
            }

            foreach ($obj->result() as $player)
            {
                $g = $player->player_gender == 1 ? 'men' : 'women';

                $added_tournament = explode('|', ($player->player_event));
                
                foreach ($added_tournament as $tournament)
                {
                    if (array_key_exists($tournament,$sports_list))
                    {   
                        $tm_data = $sports_list[$tournament];

                        if($tm_data['s']=="shooting"){ $tm_data['s']="pistol_shooting";}
                        elseif($tm_data['s']=="wrestling" && $tm_data['t2']=="Free Style"){ 
                         $tm_data['s']= "free_style";}
                        elseif($tm_data['s']=="wrestling" && $tm_data['t2']=="Greco Roman"){
                         $tm_data['s']= "greco_roman_style";}
                         elseif($tm_data['s']=="karate"){
                            $get_cat_value = explode("_", $tournament);
                            $tm_data['s']= $get_cat_value[0];}
                        elseif($tm_data['s']=="fencing"){
                            $get_cat_value = explode("_", $tournament);
                            $tm_data['s']= $get_cat_value[0];}

                        if(in_array($tm_data['s'], array_keys($sports_list_arr)))
                            {   
                                if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                                {
                                   $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                                }
                        }

                    } else if(array_key_exists($tournament,$team_sports_list)){

                        if ( ! in_array($player->player_id,$loop[$player->user_id][$team_sports_list[$tournament]][$g]))
                                {
                                   $loop[$player->user_id][$team_sports_list[$tournament]][$g][] = $player->player_id;
                                }

                    }

                }

                $loop[$player->user_id]['all'][$g]++;
            }

            foreach ($loop as $user_id => $players)
            {
                foreach($sports_list_arr as $sport_db_name => $sport_name ){

                    $loop[$user_id][$sport_db_name]['men'] = count($players[$sport_db_name]['men']);
                    /*if($sport_db_name!="gymnasium"){*/

                        $loop[$user_id][$sport_db_name]['women'] = count($players[$sport_db_name]['women']);
                    /*}*/
                    
                }

            }
            
            return $loop;

    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    // Shooting Aipdm
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- 
    
    // OLD state_cpo_allsport_data_shooting_aipdm_clstr2019
    function state_cpo_allsport_data_for_Shooting_AipdmTemplate($event_id){

        $return = array();
        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        /*$sql .= ' WHERE a.is_active = 1 ';*/
        $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_for_Shooting_AipdmTemplate($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                           // $entries = array('kayaking'=>0,'canoeing'=>0,'rowing'=>0,'all'=>0);
                    $entries = array('men_rifle'=>0,'women_rifle'=>0,'men_revolver'=>0,'women_revolver'=>0,'men_carbine'=>0,'women_carbine'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;

    }

    //Dynamic function for get shooting aipdm event players count by categories

    function state_cpo_added_player_stats_for_Shooting_AipdmTemplate($event_id){

        $dynamic_sports_list = get_sport_list_by_EventId($event_id);
        $entry_form_template = get_entry_form_template_by_event_id($event_id);

        if(!empty($dynamic_sports_list)){

            $sports_list = array(); $team_sports_list = array(); $search_player_cat_array = array();

            foreach($dynamic_sports_list as $sport_details){ 

                $sport_db_name = $sport_details->sport_db_name;
                $this->config->load("sports/".$sport_db_name);
                
                if($entry_form_template=="shooting_aipdm_cluster"){
                    $get_sport_category = $this->config->item("pistol_shooting_aipdm");
                   } else {
                    $get_sport_category = $this->config->item($sport_db_name);
                }

                $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_1'];
                
                foreach($get_single_sport_cat_array as $cat_slug => $cat_value){

                    $sports_list[$cat_slug] =  $cat_value;
                    $search_player_cat_array[] = $cat_slug;
                }
            }
 
        }     
            //$sports_cat_slug_array = get_type_2_sport_categories_list_by_EventId($event_id); 
            $sports_cat_slug_list = implode("|", $search_player_cat_array);
            
            $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
            $sql .= ' WHERE event_id = '.$event_id.' and player_event REGEXP "[[:<:]]('.$sports_cat_slug_list.')[[:>:]]" ';

            $obj  = $this->db->query($sql);
            $loop = array();
        
           $sports_list_arr = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);
           foreach ($obj->result() as $player)
            {
                foreach($sports_list_arr as $sport_db_name => $sport_name ){

                    $loop[$player->user_id][$sport_db_name] = array('men'=>array(),'women'=>array());
                }

                /*if($sport_name=="gymnastics"){
                    $loop[$player->user_id][$sport_name] = array('men'=>array(),'women'=>array());
                }*/
                $loop[$player->user_id]["all"] = array('men'=>0,'women'=>0);
            }

            foreach ($obj->result() as $player)
            {
                $g = $player->player_gender == 1 ? 'men' : 'women';

                $added_tournament = explode('|', ($player->player_event));
                
                foreach ($added_tournament as $tournament)
                {
                    if (array_key_exists($tournament,$sports_list))
                    {   
                        $tm_data = $sports_list[$tournament];

                        if($tm_data['s']=="shooting"){ $tm_data['s']="pistol_shooting_aipdm";}

                        if(in_array($tm_data['s'], array_keys($sports_list_arr)))
                            {   
                                if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                                {
                                   $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                                }
                        }

                    } else if(array_key_exists($tournament,$team_sports_list)){

                        if ( ! in_array($player->player_id,$loop[$player->user_id][$team_sports_list[$tournament]][$g]))
                                {
                                   $loop[$player->user_id][$team_sports_list[$tournament]][$g][] = $player->player_id;
                                }

                    }

                }

                $loop[$player->user_id]['all'][$g]++;
            }

            foreach ($loop as $user_id => $players)
            {
                foreach($sports_list_arr as $sport_db_name => $sport_name ){

                    $loop[$user_id][$sport_db_name]['men'] = count($players[$sport_db_name]['men']);
                    /*if($sport_db_name!="gymnasium"){*/

                        $loop[$user_id][$sport_db_name]['women'] = count($players[$sport_db_name]['women']);
                    /*}*/
                    
                }

            }

        return $loop;

    }

    // Old state_cpo_sport_gender_data_shooting_aipdm_clstr2019
    function state_cpo_sport_gender_data_for_Shooting_AipdmTemplate($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }
        
        $sport_name = get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id);

        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    // Band Event
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- 

    //old state_cpo_allsport_data_band_clstr2019 
    function state_cpo_allsport_data_for_BandTemplate($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        /*$sql .= ' WHERE a.is_active = 1 ';*/
        $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_for_BandTemplate($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    //old state_cpo_added_player_stats_band_clstr2019
    function state_cpo_added_player_stats_for_BandTemplate($event_id){
        $events = array();

        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](brass_band)[[:>:]]" THEN player_event END) brass_band, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](pipe_band)[[:>:]]" THEN player_event END) pipe_band, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](bugler)[[:>:]]" THEN player_event END) bugler, ';
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }

                $events[$scpo->user_id]['rd'.$kw_g]  = $scpo->brass_band;
                $events[$scpo->user_id]['cd'.$kw_g]  = $scpo->pipe_band;
                $events[$scpo->user_id]['ir'.$kw_g]  = $scpo->bugler;
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }

        return $events;
    }

    //old state_cpo_sport_gender_data_band_clstr2019
    function state_cpo_sport_gender_data_for_BandTemplate($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
                'brass_band'=>'Brass Band',
                'pipe_band'=>'Pipe Band',
                'bugler'=>'Bugler'
        );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    // Golf Event
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- 

    //old state_cpo_allsport_data_golf_2019
    function state_cpo_allsport_data_for_GolfTemplate($event_id){
        
        $return = array();
        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        /*$sql .= ' WHERE a.is_active = 1 ';*/
        $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_for_GolfTemplate($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    // old state_cpo_added_player_stats_golf_tournament_2019
    function state_cpo_added_player_stats_for_GolfTemplate($event_id){

        $events = array();
        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](team_a)[[:>:]]" THEN player_event END) team_a, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](team_b)[[:>:]]" THEN player_event END) team_b, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](individual)[[:>:]]" THEN player_event END) individual, ';
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }

                $events[$scpo->user_id]['rd'.$kw_g]  = $scpo->team_a;
                $events[$scpo->user_id]['cd'.$kw_g]  = $scpo->team_b;
                $events[$scpo->user_id]['ir'.$kw_g]  = $scpo->individual;
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }

        return $events;
    }

    //old state_cpo_sport_gender_data_golf_tournament_2019
    function state_cpo_sport_gender_data_for_GolfTemplate($event_id,$gov_org_id=0,$sport=0,$gender=0){

        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
                        'team_a' => 'Team A',
                        'team_b' => 'Team B',
                        'individual' => 'Individual'
                    );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id ='.$event_id.' AND a.player_event REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

            //echo $_Q_Players;
            //print_r($Players->result());
        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

    //state_cpo_allsport_data_dutymeet_clstr2019
    function state_cpo_allsport_data_for_Duty_MeetTemplate($event_id){

        $return = array();
        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent, p.preceipt_upld, p.signed_doc_upld ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent, preceipt_upld, signed_doc_upld FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' LEFT JOIN (SELECT branch_user_id FROM '.$this->tbl_cls_bmain.' WHERE cluster_id = "'.ch_cluster_id().'" AND is_activated = 1 AND is_master = 1) c ON a.user_id = c.branch_user_id ';
        /*$sql .= ' WHERE a.is_active = 1 ';*/
        $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';
        $sql .= ' AND c.branch_user_id IS NULL ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_for_Duty_MeetTemplate($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! $scpo->user_id) {
                    continue;
                }

                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array(
                        'sai_compt'=> array('men'=>0,'women'=>0),
                        'cac'   => array('men'=>0,'women'=>0),
                        'asc'   => array('men'=>0,'women'=>0),
                        'photo' => array('men'=>0,'women'=>0),
                        'video' => array('men'=>0,'women'=>0),
                        'dc'    => array('men'=>0,'women'=>0),
                        'all'   => array('men'=>0,'women'=>0)
                    );
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['preceipt_upld'] = $scpo->preceipt_upld;
                $return[$scpo->user_id]['signed_doc_upld'] = $scpo->signed_doc_upld;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    //old state_cpo_added_player_stats_dutymeet_clstr2019
    function state_cpo_added_player_stats_for_Duty_MeetTemplate($event_id){
        $sports_list = duty_meet_event_categories_list('type_1'); //csh_event_33('type_1');

        unset($sports_list['dc_reserve']);
        unset($sports_list['dc_explosive']);
        unset($sports_list['dc_narcotics']);
        unset($sports_list['dc_tracking']);

        $sports_regexp = implode('|', array_keys($sports_list));

        $sql  = ' SELECT user_id,player_id,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND (player_event REGEXP "[[:<:]]('.$sports_regexp.')[[:>:]]") ';
        $obj  = $this->db->query($sql);

        $loop = array();

        foreach ($obj->result() as $player)
        {
           $loop[$player->user_id] = array(
               'sai_compt'=> array('men'=>array(),'women'=>array()),
               'cac'   => array('men'=>array(),'women'=>array()),
               'asc'   => array('men'=>array(),'women'=>array()),
               'photo' => array('men'=>array(),'women'=>array()),
               'video' => array('men'=>array(),'women'=>array()),
               'dc'    => array('men'=>0,'women'=>0),
               'all'   => array('men'=>0,'women'=>0)
           );
       }

        foreach ($obj->result() as $player)
        {
            $added_tournament = explode('|', ($player->player_event));

            $g = $player->player_gender == 1 ? 'men' : 'women';

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['db']][$g]))
                    {
                        $loop[$player->user_id][$tm_data['db']][$g][] = $player->player_id;
                    }
                }
            }

            $loop[$player->user_id]['all'][$g]++;
        }

        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['sai_compt']['men']    = count($players['sai_compt']['men']);
            $loop[$user_id]['sai_compt']['women']  = count($players['sai_compt']['women']);
            $loop[$user_id]['cac']['men']     = count($players['cac']['men']);
            $loop[$user_id]['cac']['women']   = count($players['cac']['women']);
            $loop[$user_id]['asc']['men']     = count($players['asc']['men']);
            $loop[$user_id]['asc']['women']   = count($players['asc']['women']);
            $loop[$user_id]['photo']['men']   = count($players['photo']['men']);
            $loop[$user_id]['photo']['women'] = count($players['photo']['women']);
            $loop[$user_id]['video']['men']   = count($players['video']['men']);
            $loop[$user_id]['video']['women'] = count($players['video']['women']);
        }

        $sql2   = ' SELECT user_id, dog_gender, COUNT(1) AS dogs ';
        $sql2  .= ' FROM aipscb_19_dutymeet_dog_squad ';
        $sql2  .= ' WHERE event_id = '.$event_id;
        $sql2  .= ' GROUP BY user_id, dog_gender ';
        $obj2  = $this->db->query($sql2);

        foreach ($obj2->result() as $dog)
        {
            $g = $dog->dog_gender == 1 ? 'men' : 'women';

            $loop[$dog->user_id]['dc'][$g] = $dog->dogs;
        }

        $sql3 = ' SELECT user_id, dog_gender, dog_hndlr_rank, dog_hndlr_name, dog_hndlr_rank2, dog_hndlr_name2 ';
        $sql3 .= ' FROM aipscb_19_dutymeet_dog_squad WHERE event_id = '.$event_id;
        $obj3  = $this->db->query($sql3);

        foreach ($obj3->result() as $handler)
        {
            $count = 0;
            $g = $handler->dog_gender == 1 ? 'men' : 'women';

            if (isset($handler->dog_hndlr_rank) || isset($handler->dog_hndlr_name))
            {
                $count++;
            }

            if (isset($handler->dog_hndlr_rank2) || isset($handler->dog_hndlr_name2))
            {
                $count++;
            }

            $loop[$handler->user_id]['all'][$g] += $count;
        }

        return $loop;
    }
    
    //old state_cpo_sport_gender_data_dutymeet_clstr2019
    function state_cpo_sport_gender_data_for_Duty_MeetTemplate($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        if ($sport == 'dc') {
            $_Q_Players = 'SELECT CONCAT("dg",a.squad_id) AS player_id, a.dog_name as player_name, a.dog_events as player_event, a.dog_hndlr_rank, a.dog_hndlr_name, a.dog_hndlr_rank2, a.dog_hndlr_name2, a.status FROM ' . $this->table9 . ' a ';
            $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.dog_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        } else {
            $_Q_Players = 'SELECT a.player_id,a.player_name,a.image_uploaded,a.image_path,a.image_name,a.player_event,a.status FROM '.$this->table8.' a ';
            $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        }

        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

    /** Equestrian event generic functions **/

    function state_cpo_allsport_data_for_Equestrian_Template($event_id){

        $return = array();
        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent, p.preceipt_upld, p.signed_doc_upld ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent, preceipt_upld, signed_doc_upld FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' LEFT JOIN (SELECT branch_user_id FROM '.$this->tbl_cls_bmain.' WHERE cluster_id = "'.ch_cluster_id().'" AND is_activated = 1 AND is_master = 1) c ON a.user_id = c.branch_user_id ';
        /*$sql .= ' WHERE a.is_active = 1 ';*/
        $sql .= ' WHERE a.is_active = 1 and a.user_id != 43480 ';
        $sql .= ' AND c.branch_user_id IS NULL ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_for_EquestrianTemplate($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! $scpo->user_id) {
                    continue;
                }

                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array(
                        'one_day_event'=> array('men'=>0,'women'=>0),
                        'dressage'   => array('men'=>0,'women'=>0),
                        'show_jumping'   => array('men'=>0,'women'=>0),
                        'tent_pegging' => array('men'=>0,'women'=>0),
                        'mounted_police_duty_meet' => array('men'=>0,'women'=>0),
                        'hacks'    => array('men'=>0,'women'=>0),
                        'all'   => array('men'=>0,'women'=>0)
                    );
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['preceipt_upld'] = $scpo->preceipt_upld;
                $return[$scpo->user_id]['signed_doc_upld'] = $scpo->signed_doc_upld;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    function state_cpo_added_player_stats_for_EquestrianTemplate($event_id){

        $sports_list = equestrian_event_categories_list('type_1');

        $sports_regexp = implode('|', array_keys($sports_list));

        $sql  = ' SELECT user_id,player_id,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND (player_event REGEXP "[[:<:]]('.$sports_regexp.')[[:>:]]") ';
        $obj  = $this->db->query($sql);

        $loop = array();

        foreach ($obj->result() as $player)
        {
           $loop[$player->user_id] = array(
               'one_day_event'=> array('men'=>array(),'women'=>array()),
               'dressage'   => array('men'=>array(),'women'=>array()),
               'show_jumping'   => array('men'=>array(),'women'=>array()),
               'tent_pegging' => array('men'=>array(),'women'=>array()),
               'mounted_police_duty_meet' => array('men'=>array(),'women'=>array()),
               'hacks'    => array('men'=>array(),'women'=>array()),
               'horses'    => array('men'=>0,'women'=>0),
               'all'   => array('men'=>0,'women'=>0)
           );
       }
          
        foreach ($obj->result() as $player)
        {
            $added_tournament = explode('|', ($player->player_event));

            $g = $player->player_gender == 1 ? 'men' : 'women';

            foreach ($added_tournament as $tournament)
            {   
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament]['s'];
                    
                    if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data][$g]))
                    {
                        $loop[$player->user_id][$tm_data][$g][] = $player->player_id;
                    }
                }

            }

            $loop[$player->user_id]['all'][$g]++;
        }
       // echo "<pre>"; print_r($loop[$player->user_id]);
        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['one_day_event']['men']    = count($players['one_day_event']['men']);
            $loop[$user_id]['one_day_event']['women']  = count($players['one_day_event']['women']);
            $loop[$user_id]['dressage']['men']     = count($players['dressage']['men']);
            $loop[$user_id]['dressage']['women']   = count($players['dressage']['women']);
            $loop[$user_id]['show_jumping']['men']     = count($players['show_jumping']['men']);
            $loop[$user_id]['show_jumping']['women']   = count($players['show_jumping']['women']);
            $loop[$user_id]['tent_pegging']['men']   = count($players['tent_pegging']['men']);
            $loop[$user_id]['tent_pegging']['women'] = count($players['tent_pegging']['women']);
            $loop[$user_id]['mounted_police_duty_meet']['men']   = count($players['mounted_police_duty_meet']['men']);
            $loop[$user_id]['mounted_police_duty_meet']['women'] = count($players['mounted_police_duty_meet']['women']);
            $loop[$user_id]['hacks']['men']   = count($players['hacks']['men']);
            $loop[$user_id]['hacks']['women'] = count($players['hacks']['women']);
        }

        $sql2   = ' SELECT user_id, horse_gender, COUNT(1) AS horses ';
        $sql2  .= ' FROM aipscb_19_horse_list ';
        $sql2  .= ' WHERE event_id = '.$event_id;
        $sql2  .= ' GROUP BY user_id, horse_gender ';
        $obj2  = $this->db->query($sql2);

        foreach ($obj2->result() as $horse)
        {
            $g = $horse->horse_gender == 1 ? 'men' : 'women';

            $loop[$horse->user_id]['horses'][$g] = $horse->horses;
            $loop[$horse->user_id]['handler'] = array('men'=>0,'women'=>0);
        }

        $sql3 = ' SELECT user_id, horse_gender, horse_hndlr_rank, horse_hndlr_name, horse_hndlr_rank2, horse_hndlr_name2 ';
        $sql3 .= ' FROM aipscb_19_horse_list WHERE event_id = '.$event_id;
        $obj3  = $this->db->query($sql3);

        foreach ($obj3->result() as $handler)
        {   
            $loop[$handler->user_id]['handler'] = array('men'=>0,'women'=>0);

        }

       
        $sql3 = ' SELECT user_id, horse_gender, horse_hndlr_rank, horse_hndlr_name, horse_hndlr_rank2, horse_hndlr_name2 ';
        $sql3 .= ' FROM aipscb_19_horse_list WHERE event_id = '.$event_id;
        $obj3  = $this->db->query($sql3);

        foreach ($obj3->result() as $handler)
        {   
            
            $count = 0;
            $g = $handler->horse_gender == 1 ? 'men' : 'women';
            

            if (isset($handler->horse_hndlr_rank) || isset($handler->horse_hndlr_name))
            {
                $count++;
            }

            if (isset($handler->horse_hndlr_rank2) || isset($handler->horse_hndlr_name2))
            {
                $count++;
            }

            $loop[$handler->user_id]['handler'][$g] += $count;
            
        }

        return $loop;
    }


    function state_cpo_sport_gender_data_for_EquestrianTemplate($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }


        $sport_name_short = array(
                
                'one_day_event' => 'ode',
                'dressage' => 'd',
                'show_jumping' => 'sj',
                'tent_pegging' => 'tp',
                'mounted_police_duty_meet' => 'mpdm',
                'hacks' => 'h'
            );

        if ($sport == 'horses') {
            $_Q_Players = 'SELECT CONCAT("dg",a.squad_id) AS player_id, a.horse_name as player_name, a.horse_events as player_event, a.horse_hndlr_rank, a.horse_hndlr_name, a.horse_hndlr_rank2, a.horse_hndlr_name2, a.status FROM ' . $this->table10 . ' a ';
            $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.horse_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        } else {
            $_Q_Players = 'SELECT a.player_id,a.player_name,a.image_uploaded,a.image_path,a.image_name,a.player_event,a.status FROM '.$this->table8.' a ';
            $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport_name_short[$sport].'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
            
        }

        $Players = $this->db->query($_Q_Players);
       
        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

}
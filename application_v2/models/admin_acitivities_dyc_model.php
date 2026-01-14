<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Admin_acitivities_dyc_model extends CI_model {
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

    private $date_Ymd_his = 'Y-m-d H:i:s';
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------

    /*** dynamic code start form here **/
    function state_cpo_allsport_data_generic_event_clstr($event_id){

        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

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
                    if($sport_db_name!="gymnasium"){

                        $loop[$user_id][$sport_db_name]['women'] = count($players[$sport_db_name]['women']);
                    }
                    
                }

            }
            
            return $loop;

    }

    function state_cpo_allsport_data_pattern_type_1_event_clstr($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_pattern_type_1_event_clstr($event_id);
            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    //$entries = array('men_judo'=>0,'women_judo'=>0,'men_wushu'=>0,'women_wushu'=>0,'men_taekwondo'=>0,'women_taekwondo'=>0,'men_gymnastics'=>0,'women_gymnastics'=>0,'all_men'=>0,'all_women'=>0);

                    $sport_array = get_sport_db_name_array_by_EventId($event_id);
                    foreach($sport_array as $sport_name){

                        if($sport_name=="gymnasium"){
                            $entries['men_'.$sport_name] = 0;
                        } else{
                            $entries['men_'.$sport_name] = 0;
                            $entries['women_'.$sport_name] = 0;
                        } 
                    }
                        $entries['all_men'] = 0;
                        $entries['all_women'] = 0;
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
    function state_cpo_added_player_stats_pattern_type_1_event_clstr($event_id){
        //$sports_list = csh_event_25('type_1');

        $dynamic_sports_list = get_sport_list_by_EventId($event_id);
        if(!empty($dynamic_sports_list)){
            $sport_where = ' AND ( ';
            $sno=1;
            foreach($dynamic_sports_list as $sport_details){

                $this->config->load("sports/".$sport_details->sport_db_name);
                /*** sports array **/
                $sport_array[] = $sport_details->sport_db_name;
                /*** end sports array **/
                $sport_where .= "player_event LIKE '%".$sport_details->sport_db_name."_%' ";
                if(count($dynamic_sports_list)>$sno){$sport_where .= " OR ";} $sno++; 
                  
                $get_sport_category = $this->config->item($sport_details->sport_db_name);
                $get_sport_type = get_single_sport_type_details($event_id,$sport_details->sport_db_name);

                $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_1'];
                    foreach($get_single_sport_cat_array as $cat_slug => $cat_value){

                            $sports_list[$cat_slug] =  $cat_value;
                    }
            }

            $sport_where .= ' ) ';
            
        }

        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        //$sql .= ' WHERE event_id = '.$event_id.' AND (player_event LIKE "%judo_%" OR player_event LIKE "%wushu_%" OR player_event LIKE "%taekwondo_%" OR player_event LIKE "%gymnastics_%" ) ';

        $sql .= ' WHERE event_id = '.$event_id.$sport_where;
        $obj  = $this->db->query($sql);

        $loop = array();
    
        /*foreach ($obj->result() as $player)
        {
           $loop[$player->user_id] = array(
               'judo'      => array('men'=>array(),'women'=>array()),
               'wushu' => array('men'=>array(),'women'=>array()),
               'taekwondo'         => array('men'=>array(),'women'=>array()),              
               'gymnastics'  => array('men'=>array()),
               'all'            => array('men'=>0,'women'=>0)
           );
       }
       */

       foreach ($obj->result() as $player)
        {
            foreach($sport_array as $sport_name){
                /** in case of gymnasium get only men **/
                if($sport_name=="gymnasium"){ $loop[$player->user_id][$sport_name] = array('men'=>array()); }else{ $loop[$player->user_id][$sport_name] = array('men'=>array(),'women'=>array()); }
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

                    /*if ($tm_data['s'] == 'judo' || $tm_data['s'] == 'wushu' || $tm_data['s'] == 'taekwondo' || $tm_data['s'] == 'gymnastics')*/
                    if(in_array($tm_data['s'], $sport_array))
                    {   
                        if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                        {
                           $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                        }
                    }
                }
            }

            $loop[$player->user_id]['all'][$g]++;
        }

        foreach ($loop as $user_id => $players)
        {
            /*$loop[$user_id]['judo']['men']        = count($players['judo']['men']);
            $loop[$user_id]['judo']['women']      = count($players['judo']['women']);
            $loop[$user_id]['wushu']['men']   = count($players['wushu']['men']);
            $loop[$user_id]['wushu']['women'] = count($players['wushu']['women']);
            $loop[$user_id]['taekwondo']['men']           = count($players['taekwondo']['men']);
            $loop[$user_id]['taekwondo']['women']         = count($players['taekwondo']['women']);           
            $loop[$user_id]['gymnastics']['men']    = count($players['gymnastics']['men']);*/

            foreach($sport_array as $sport_name){

                $loop[$user_id][$sport_name]['men'] = count($players[$sport_name]['men']);
                if($sport_name!="gymnasium"){

                    $loop[$user_id][$sport_name]['women'] = count($players[$sport_name]['women']);
                }
                
            }

        }

        return $loop;
    }
    /** same as pattern 1 ***/
   function state_cpo_sport_gender_data_pattern_type_1_event_clstr($event_id,$gov_org_id=0,$sport=0,$gender=0){
       $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
       $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
       $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
       $Data = $this->db->query($_Q_Data);

       if ($Data->num_rows() != 1) {
           return NULL;
       }

       /*$sport_name = array(
           'judo'       => 'Judo',
           'wushu'  => 'Wushu',
           'taekwondo'          => 'Taekwondo',
           'gymnastics'         => 'Gymnastics'
       );*/
       $sport_name = get_sport_name_array_by_EventId($event_id);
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
      /*** code same as pattern type 1 ***/  
      function state_cpo_sport_gender_data_pattern_type_2_event_clstr($event_id,$gov_org_id=0,$sport=0,$gender=0){
       $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
       $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
       $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
       $Data = $this->db->query($_Q_Data);

       if ($Data->num_rows() != 1) {
           return NULL;
       }

       /*$sport_name = array(
           'judo'       => 'Judo',
           'wushu'  => 'Wushu',
           'taekwondo'          => 'Taekwondo',
           'gymnastics'         => 'Gymnastics'
       );*/
       $sport_name = get_sport_or_sport_categories_name_array_by_EventId($event_id);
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
       $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
       $Players = $this->db->query($_Q_Players);

       if ($Players->num_rows() == 0) {
           return NULL;
       }

       return array(
           'gov_org' => $Data->row(),
           'players' => $Players->result()
       );
   }

    // Mis Report New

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
}

/*End of file admin_acitivities_model.php*/
/*Location: ./application/models/admin_acitivities_model.php*/
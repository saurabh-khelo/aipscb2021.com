<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class generic_entry_form_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helpers(array('cluster_sports','dynamic_sports','tournament_allocation_helper'));
    }
    function get_event_text($result,$event_id,$sport_db_name){

      if($result){
        $tournament_name=$result;
        $main_cat = $sport_db_name;
        if($sport_db_name=="track" || $sport_db_name=="field"){ $sport_db_name = "athletics";} else if($sport_db_name=="gymnastics"){$sport_db_name="gymnasium";} else if($sport_db_name=="free_style" || $sport_db_name=="greco_roman_style"){ $sport_db_name = "wrestling";} else if($sport_db_name=="foil" || $sport_db_name=="epee" || $sport_db_name=="sabre"){ $sport_db_name = "fencing";} else if($sport_db_name=="kumite" || $sport_db_name=="kata"){ $sport_db_name = "karate";}
        $sport_details = get_single_sport_type_details($event_id,$sport_db_name);
        if(!empty($sport_details)){

                $sports_list = array(); $team_sports_list = array();
                
                $this->ci->config->load("sports/".$sport_details->sport_db_name);
                $get_sport_category = $this->ci->config->item($sport_details->sport_db_name);
                if(count($get_sport_category[$sport_details->sport_type]['type_1'])>0)
                {
                    $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_1'];

                    foreach($get_single_sport_cat_array as $cat_slug => $cat_value){
                        /*** manage team sports sports **/
                        if($cat_slug=="cluster_".$sport_details->sport_db_name."_m" || $cat_slug=="cluster_".$sport_details->sport_db_name."_w"){
                            $cat_slug = 'cluster_'.$sport_details->sport_db_name.'_'.$event_id;
                            $team_sports_list[$cat_slug] =  $cat_value['s_t'];
            
                        } else if($sport_details->sport_db_name=="band" || $sport_details->sport_db_name=="archery" || $sport_details->sport_db_name=="golf"){
                            $pattern = '/_m|_w/i';
                            $cat_slug = preg_replace($pattern,'',$cat_slug);
                            $team_sports_list[$cat_slug] =  $cat_value['s_t'];

                        }else {

                            $sports_list[$cat_slug] =  $cat_value;
                        }

                    }

                }

        }

        $added_tournament = explode('|', $tournament_name);
        $name_of_tournament = '';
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

            } else if(array_key_exists($tournament,$team_sports_list)){

                if ($name_of_tournament == '')
                {
                    $name_of_tournament .= $team_sports_list[$tournament];
                }
                else
                {
                    $name_of_tournament .= '<br>'.$team_sports_list[$tournament];
                }

            }
          
        }

        return $name_of_tournament;
      }
      return '';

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
        INNER JOIN (
        SELECT  b.field_title, c.title_db, c.formfield_id,c.event_sport_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = "'.$event_id.'" GROUP BY b.dyfield_id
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
            "name_of_member"=> !empty($value_df->user_value)?$value_df->user_value:"",
            "field_title"=>$value_df->field_title,
            "is_other_staff"=> isset($value_df->user_value)?check_is_other_staff($value_df->dyfield_id):""
            );

            $pattern = '/_coach_details_male|_coach_details_female|_coach_details_men|_coach_details_women/i';
            $rem_sport_name = preg_replace($pattern,'',$value_df->field_title);
            if($rem_sport_name=="gymnastics"){$rem_sport_name="gymnasium";}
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
        /*** Get Mobile No ***/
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

        /*** Get Players List **/
        $dynamic_sports_list = get_sport_list_by_EventId($event_id);

        if(!empty($dynamic_sports_list)){
            $gender = "Men"; 
            foreach($dynamic_sports_list as $sport_details){
                $sport_db_name = $sport_details->sport_db_name;
                $this->ci->config->load("sports/".$sport_db_name);
              
                $get_sport_category = $this->ci->config->item($sport_db_name);
                
                if(count($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender])>0)
                {    
                    $sport_pattern_type = $get_sport_category[$sport_details->sport_type]['type_0']['sport_patten'];
                    if($sport_pattern_type==1){

                        $sports_list_arr[$sport_db_name] = $get_sport_category[$sport_details->sport_type]['type_0']['display_as'];
            
                        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id." AND player_gender = 1 AND player_event LIKE '%".$sport_db_name."_%' ";

                        $obj=$this->ci->db->query($sql); 
                        $bulk['players'][$sport_db_name]['male']=$obj->result(); 
                        $bulk['count'][$sport_db_name]['male']=$obj->num_rows();

                    }  else if($sport_pattern_type==2){ 

                        $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender];

                        foreach($category_list as $cat_key => $cat_value){ 
                            
                            if(is_array($cat_value) && strpos($cat_key,"reserve") == false){ 

                                $sports_list_arr[$cat_key] = $cat_value['title'];

                                $sports_cat_slug_list = implode('|',array_keys($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender][$cat_key]['description']));

                                /** Get Reserve categories for show resolve players in listing **/
                                if($cat_key=="swimming" || $cat_key=="diving" || $cat_key=="track" || $cat_key=="field" || $cat_key=="sepak_takraw"){

                                    $reserve_category_key = $cat_key."_reserve";
                                    $sports_cat_slug_array = array_keys($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender][$cat_key]['description']);
                                    
                                    $sports_reserve_cat_slug_array = array_keys($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender][$reserve_category_key]['description']);

                                    $cat_slug_with_reserve_cat = array_merge($sports_cat_slug_array, $sports_reserve_cat_slug_array);

                                    $sports_cat_slug_list = implode('|',$cat_slug_with_reserve_cat);
                                }
                                /** End Get Reserve categories for show resolve players in listing **/


                               $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                               $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]]('.$sports_cat_slug_list.')[[:>:]]") ';
                                
                                //$sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                                //$sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id." AND player_gender = 1 AND player_event LIKE '%".$cat_key."_%' ";

                                $obj=$this->ci->db->query($sql); 
                                $bulk['players'][$cat_key]['male']=$obj->result(); 
                                $bulk['count'][$cat_key]['male']=$obj->num_rows();

                            } else if(strpos($cat_key,"reserve") == false ) { 

                                $sports_list_arr[$sport_db_name] = $get_sport_category[$sport_details->sport_type]['type_0']['display_as'];
                                /*$sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                                $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id." AND player_gender = 1 AND player_event LIKE '%".$sport_db_name."_%' ";*/

                                $sports_cat_slug_list = implode('|',array_keys($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender]));

                               $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                               $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 1 AND (player_event REGEXP "[[:<:]]('.$sports_cat_slug_list.')[[:>:]]") ';

                                $obj=$this->ci->db->query($sql); 
                                $bulk['players'][$sport_db_name]['male']=$obj->result(); 
                                $bulk['count'][$sport_db_name]['male']=$obj->num_rows();
                                break;

                            }

                        }

                    }

                }
            }
        }
        /** Get Women Players **/
        $dynamic_sports_list = get_sport_list_by_EventId($event_id);

        if(!empty($dynamic_sports_list)){
            $gender = "Women"; 
            foreach($dynamic_sports_list as $sport_details){
                $sport_db_name = $sport_details->sport_db_name;
                $this->ci->config->load("sports/".$sport_db_name);
              
                $get_sport_category = $this->ci->config->item($sport_db_name);
                
                if(count($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender])>0)
                {    
                    $sport_pattern_type = $get_sport_category[$sport_details->sport_type]['type_0']['sport_patten'];
                    if($sport_pattern_type==1){

                        $sports_list_arr[$sport_db_name] = $get_sport_category[$sport_details->sport_type]['type_0']['display_as'];
            
                        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id." AND player_gender = 2 AND player_event LIKE '%".$sport_db_name."_%' ";

                        $obj=$this->ci->db->query($sql); 
                        $bulk['players'][$sport_db_name]['female']=$obj->result(); 
                        $bulk['count'][$sport_db_name]['female']=$obj->num_rows();

                    }  else if($sport_pattern_type==2){ 

                        $category_list = $get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender];

                        foreach($category_list as $cat_key => $cat_value){ 
                            
                            if(is_array($cat_value) && strpos($cat_key,"reserve") == false){ 

                                $sports_list_arr[$cat_key] = $cat_value['title'];

                                $sports_cat_slug_list = implode('|',array_keys($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender][$cat_key]['description']));
                                /** Get Reserve categories for show resolve players in listing **/
                                if($cat_key=="swimming" || $cat_key=="diving" || $cat_key=="track" || $cat_key=="field" || $cat_key=="sepak_takraw"){

                                    $reserve_category_key = $cat_key."_reserve";

                                    $sports_cat_slug_array = array_keys($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender][$cat_key]['description']);

                                    $sports_reserve_cat_slug_array = array_keys($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender][$reserve_category_key]['description']);

                                    $cat_slug_with_reserve_cat = array_merge($sports_cat_slug_array, $sports_reserve_cat_slug_array);

                                    $sports_cat_slug_list = implode('|',$cat_slug_with_reserve_cat);
                                }
                                /** End Get Reserve categories for show resolve players in listing **/

                               $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                               $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]]('.$sports_cat_slug_list.')[[:>:]]") ';
                                
                                /*$sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                                $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id." AND player_gender = 2 AND player_event LIKE '%".$cat_key."_%' ";*/

                                $obj=$this->ci->db->query($sql); 
                                $bulk['players'][$cat_key]['female']=$obj->result(); 
                                $bulk['count'][$cat_key]['female']=$obj->num_rows();

                            } else if(strpos($cat_key,"reserve") == false ) { 

                                $sports_list_arr[$sport_db_name] = $get_sport_category[$sport_details->sport_type]['type_0']['display_as'];

                                /*$sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                                $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id." AND player_gender = 1 AND player_event LIKE '%".$sport_db_name."_%' ";*/

                                $sports_cat_slug_list = implode('|',array_keys($get_sport_category[$sport_details->sport_type]['type_0']['data'][$gender]));

                               $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
                               $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_gender = 2 AND (player_event REGEXP "[[:<:]]('.$sports_cat_slug_list.')[[:>:]]") ';

                                $obj=$this->ci->db->query($sql); 
                                $bulk['players'][$sport_db_name]['female']=$obj->result(); 
                                $bulk['count'][$sport_db_name]['female']=$obj->num_rows();
                                break;

                            }

                        }

                    }

                }
            }
        }

        $available_sports_list_in_event = $sports_list_arr;
        $bulk['available_sports_list_in_event'] = $sports_list_arr;
        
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

        $bulk['men'] = array();
        $bulk['women'] = array();
        $event_name = array();

        foreach($available_sports_list_in_event as $sport_db_name => $sport_name){

           
                $bulk['nominal_roll_rankwise'][$sport_db_name] = array(
                    'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
                    'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0)
                );

        }

        $bulk['nominal_roll_rankwise']['grand_total'] = array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0);

            foreach ($bulk['players'] as $sport_db_name => $playes_list_gender_wise)
            {  
                
                foreach($playes_list_gender_wise as $player_gender => $player_details){

                    foreach($player_details as $player){
                        $data = $this->event_tournament_name_for_generic_event($player->player_event,$event_id,$sport_db_name);
                       // echo "<pre>"; print_r($data); 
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
                }

             } 
        $bulk['event_name'] = $event_name;
        return $bulk;
    }
    function event_tournament_name_for_generic_event($tournament_name,$event_id,$sport_db_name)
    {  
        
        $main_cat = $sport_db_name;
        if($sport_db_name=="gymnastics"){$sport_db_name="gymnasium";}else if($sport_db_name=="track" || $sport_db_name=="field"){ $sport_db_name = "athletics";} else if($sport_db_name=="free_style" || $sport_db_name=="greco_roman_style"){ $sport_db_name = "wrestling";} else if($sport_db_name=="foil" || $sport_db_name=="epee" || $sport_db_name=="sabre"){ $sport_db_name = "fencing";}else if($sport_db_name=="kumite" || $sport_db_name=="kata"){ $sport_db_name = "karate";}

        $sport_details = get_single_sport_type_details($event_id,$sport_db_name);
        
        $this->ci->config->load("sports/".$sport_db_name);
        $get_sport_category = $this->ci->config->item($sport_db_name); 
        $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_1'];

        $sports_list = array();
        $team_sports_list = array();
        if(!empty($get_single_sport_cat_array)){

            foreach($get_single_sport_cat_array as $cat_slug => $cat_value){
                /*** manage team sports sports **/
                if($cat_slug=="cluster_".$sport_details->sport_db_name."_m" || $cat_slug=="cluster_".$sport_details->sport_db_name."_w"){
                    $cat_slug = 'cluster_'.$sport_details->sport_db_name.'_'.$event_id;
                    $team_sports_list[$cat_slug] =  $cat_value['s_t'];
                } else if($sport_details->sport_db_name=="band" || $sport_details->sport_db_name=="archery" || $sport_details->sport_db_name=="golf"){

                    $pattern = '/_m|_w/i';
                    $cat_slug = preg_replace($pattern,'',$cat_slug);
                    $team_sports_list[$cat_slug] =  $cat_value['s_t'];

                }else {

                    $sports_list[$cat_slug] =  $cat_value;
                    
                }
                    
            } 

        } 
        $added_tournament = explode('|', $tournament_name);
        $name_of_tournament = '';
        
        $sports[$sport_db_name] = 0;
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
                /*** Setting for sub categories need to return sub categories not sport name **/
                if($tm_data['s'] == "wrestling"){ 
                    $sports[$main_cat]=1;
                } else if($tm_data['s'] == "karate"){ 
                    $sports[$main_cat]=1;
                } else if($tm_data['s'] == "fencing"){ 
                    $sports[$main_cat]=1;
                } else if($tm_data['s'] == $sport_db_name){
                    $sports[$sport_db_name]=1; 
                } else if($tm_data['s'] == $main_cat){ 
                    $sports[$main_cat]=1;
                } else if($tm_data['s'] == "shooting"){ $sports[$sport_db_name]=1;
                }
                /*** Setting for sub categories need to return sub categories not sport name **/
                

            }  else if(array_key_exists($tournament,$team_sports_list)){
                
                if ($name_of_tournament == '')
                {
                    $name_of_tournament .= $team_sports_list[$tournament];
                }
                else
                {
                    $name_of_tournament .= '<br>'.$team_sports_list[$tournament];
                }

                    $sports[$sport_db_name]=1;
        
            }
        } 
        return array('name_of_tournament' => $name_of_tournament,'sports' => $sports);
    }
}
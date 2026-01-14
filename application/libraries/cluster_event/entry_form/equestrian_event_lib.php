<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class equestrian_event_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helper(array('cluster_sports','tournament_allocation_helper'));
    }
    function index($event_id,$user_id,$event_data)
    {
        $bulk = array();

        $event_id= (int) $event_id;
        $user_id= (int) $user_id;
        $bulk['event_full_name'] = $event_data->event_name;
        $bulk['event_location'] = $event_data->location;
        $bulk['event_from_to_date'] = get_date_str_for_listing($event_data->ta_start_dt,$event_data->ta_end_dt, 'tour');
        $bulk['state_cpo_name'] = $event_data->state_cpo_name;
        $bulk['covid_declaration'] = $event_data->covid_declaration;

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

        $bulk['no_of_assistant'] = 0;
        $bulk['no_of_ofcl_staff'] = 0;
        $bulk['assistants'] = array();
        $bulk['official_staff'] = array();
        $extras = array_key_exists('extras',$scpo_data) ? json_decode($scpo_data['extras'],true) : array();

        if(isset($extras)){

            if (array_key_exists('assistants', $extras))
            {
                if (array_key_exists('count',$extras['assistants']))
                {
                    $bulk['no_of_assistant'] = $extras['assistants']['count'];
                }

                if (array_key_exists('data',$extras['assistants']))
                {
                    $bulk['assistants'] = $extras['assistants']['data'];
                }
            }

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
            }

        }
        

        $regexp_ary_all = array();

        $regexp_ary_all = equestrian_event_categories_list('type_2');

        $sql_all=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql_all.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $regexp_ary_all)).')[[:>:]]") ';
        $sql_all.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql_all);
        $bulk['bulk_players_all']=$obj->result();

        $bulk['count_players_all']=$obj->num_rows();

        $regexp_ary = array();
        $regexp_ary = equestrian_event_categories_list('type_0');
        $reg_one_day_event = array_keys($regexp_ary['one_day_event']['data']);
        
        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $reg_one_day_event)).')[[:>:]]") ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        
        $bulk['bulk_players_all_one_day_event']=$obj->result();
        $bulk['count_players_all_one_day_event']=$obj->num_rows();


        $reg_dressage = array_keys($regexp_ary['dressage']['data']);

        $sql1=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql1.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $reg_dressage)).')[[:>:]]") ';
        $sql1.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql1);
        $bulk['bulk_players_all_dressage']=$obj->result();
        $bulk['count_players_all_dressage']=$obj->num_rows();

        $reg_show_jumping = array_keys($regexp_ary['show_jumping']['data']);

        $sql2=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql2.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $reg_show_jumping)).')[[:>:]]") ';
        $sql2.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql2);
        $bulk['bulk_players_all_show_jumping']=$obj->result();
        $bulk['count_players_all_show_jumping']=$obj->num_rows();


        $reg_tent_pegging = array_keys($regexp_ary['tent_pegging']['data']);

        $sql3=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql3.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $reg_tent_pegging)).')[[:>:]]") ';
        $sql3.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql3);
        $bulk['bulk_players_all_tent_pegging']=$obj->result();
        $bulk['count_players_all_tent_pegging']=$obj->num_rows();

        $reg_mounted_police_duty_meet = array_keys($regexp_ary['mounted_police_duty_meet']['data']);

        $sql4=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql4.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $reg_mounted_police_duty_meet)).')[[:>:]]") ';
        $sql4.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql4);
        $bulk['bulk_players_all_mounted_police_duty_meet']=$obj->result();
        $bulk['count_players_all_mounted_police_duty_meet']=$obj->num_rows();


        $reg_hacks = array_keys($regexp_ary['hacks']['data']);

        $sql5=' SELECT player_id,player_name,player_rank,player_rank_text,player_gender,player_event FROM aipscb_19_player_list ';
        $sql5.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND (player_event REGEXP "[[:<:]]('.(implode('|', $reg_hacks)).')[[:>:]]") ';
        $sql5.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql5);
        $bulk['bulk_players_all_hacks']=$obj->result();
        $bulk['count_players_all_hacks']=$obj->num_rows();




        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $sql.=' AND ((p.`player_id` > 0 AND l.player_id2 > 0) OR (p.`player_id` IS NULL AND l.player_id2 IS NULL)) ';
        $sql.=' ORDER BY player_rank ';
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();
        $bulk['count_travel_plan']=$obj->num_rows();

        $bulk['tplan_mot']=array(
            'bus' => 'Bus',
            'train' => 'Train',
            'air' => 'Air',
            'personal_vehicle' => 'Personal Vehicle'
        );

        $certified_that_index = 0;

        if ($bulk['count_travel_plan']>0)
        {
            $certified_that_index = 1;
        }

        $bulk['certified_that_index'] = $certified_that_index;

        //horse_events
        $sql='SELECT squad_id,horse_name,horse_gender,horse_dob,horse_breed,horse_color,horse_mark,horse_rc_no,horse_import_country,horse_hndlr_rank,horse_hndlr_name,horse_hndlr_rank2,horse_hndlr_name2 FROM aipscb_19_horse_list ';
        $sql.=' WHERE user_id = ' . $user_id . ' AND event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['entry_of_horses']=$obj->result();

        $sub_categories_ref = equestrian_event_categories_list('type_1');
        $bulk['sub_categories'] = array();

        $get_all_categories_list = array_keys(equestrian_event_categories_list('type_0'));
        
        foreach ($bulk['bulk_players_all'] as $result1)
        { 

            foreach($get_all_categories_list as $single_cat_name){

                $player_event = array();
                foreach (explode('|', $result1->player_event) as $event)
                {   
                    if (in_array($event, $regexp_ary_all) && $sub_categories_ref[$event]['s']==$single_cat_name)
                    {   
                        $player_event[] = $sub_categories_ref[$event]['t'];
                    }

                }

            $bulk['sub_categories'][$single_cat_name][$result1->player_id] = implode('<br>', $player_event);  

        }
            
            
        }

        $bulk['gender_ary'] = array(1=>'M',2=>'F');

        return $bulk;
    }
}
<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*** get event manger type ***/
if ( ! function_exists('aceh_get_event_manager_by_id')){
    function aceh_get_event_manager_by_id($event_id)
    {
        $CI = & get_instance();
        $_whr = array('event_id'=>$event_id);
        $_obj = $CI->db->select('event_manager,event_manager_pattern')->get_where('aipscb_19_events',$_whr,1);
        return $_obj->num_rows()==1 ? array('event_manager'=>$_obj->row('event_manager'),'event_manager_pattern'=>$_obj->row('event_manager_pattern')) : false;
    }
}

if ( ! function_exists('get_entry_form_template_by_event_id')){
    function get_entry_form_template_by_event_id($event_id)
    {
        $CI = & get_instance();
        $_whr = array('event_id'=>$event_id);
        $_obj = $CI->db->select('entry_form_template')->get_where('aipscb_19_events',$_whr,1);

        if($_obj->num_rows() > 0){
	        return $_obj->row('entry_form_template'); 
	    }
	    else{
	        return  NULL;
	    }
    }
}

if ( ! function_exists('get_sport_list_by_EventId'))
{	
	function get_sport_list_by_EventId($event_id)
	{
		$CI = & get_instance();
		$sports_list = $CI->db->query("SELECT sport_db_name,sport_id,sport_type FROM ref_aipscb_21_event_sports_type_details where event_id = '".$event_id."'");

		if($sports_list->num_rows() > 0){
	        return $sports_list->result();
	    }
	    else{
	        return  NULL;
	    }
	}
}

if ( ! function_exists('get_type_1_sport_categories_list_by_EventId'))
{	
	function get_type_1_sport_categories_list_by_EventId($event_id)
	{
		$CI = & get_instance();
		$sports_data = $CI->db->query("SELECT sport_db_name,sport_id,sport_type FROM ref_aipscb_21_event_sports_type_details where event_id = '".$event_id."'");
		$entry_form_template = get_entry_form_template_by_event_id($event_id);
		if($sports_data->num_rows() > 0){
	        $dynamic_sports_list = $sports_data->result();
            foreach($dynamic_sports_list as $sport_details){
            	$CI->config->load("sports/".$sport_details->sport_db_name);
                
                if($entry_form_template=="shooting_aipdm_cluster"){
                    $get_sport_category = $CI->config->item("pistol_shooting_aipdm");
                   } else {
                    $get_sport_category = $CI->config->item($sport_details->sport_db_name);
                }

                $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_1'];

	            foreach($get_single_sport_cat_array as $cat_slug => $cat_value){

	                    $sports_list[$cat_slug] =  $cat_value;
	                }
            }

            return $sports_list;
	    }
	    else{
	        return  NULL;
	    }
	}
}

if ( ! function_exists('get_type_2_sport_categories_list_by_EventId'))
{	
	function get_type_2_sport_categories_list_by_EventId($event_id)
	{
		$CI = & get_instance();
		$sports_data = $CI->db->query("SELECT sport_db_name,sport_id,sport_type FROM ref_aipscb_21_event_sports_type_details where event_id = '".$event_id."'");
		$entry_form_template = get_entry_form_template_by_event_id($event_id);
		if($sports_data->num_rows() > 0){
	        $dynamic_sports_list = $sports_data->result();
            foreach($dynamic_sports_list as $sport_details){
            	$CI->config->load("sports/".$sport_details->sport_db_name);
                
                if($entry_form_template=="shooting_aipdm_cluster"){
                    $get_sport_category = $CI->config->item("pistol_shooting_aipdm");
                   } else {
                    $get_sport_category = $CI->config->item($sport_details->sport_db_name);
                }
                $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_2'];

            	foreach($get_single_sport_cat_array as $cat_value){

                    $sports_list[] =  $cat_value;
                }
            }

            return $sports_list;
	    }
	    else{
	        return  NULL;
	    }
	}
}

/** get sport type by event and sport id */
if ( ! function_exists('get_single_sport_type_details'))
{
	function get_single_sport_type_details($event_id,$sport_db_name)
	{
		$CI = & get_instance();
		$CI = & get_instance();
		$sports_list = $CI->db->query("SELECT sport_type,sport_id,sport_db_name FROM ref_aipscb_21_event_sports_type_details where event_id = '".$event_id."' and sport_db_name = '".$sport_db_name."'");

		if($sports_list->num_rows() > 0){
	        return $sports_list->row(); 
	    }
	    else{
	        return  NULL;
	    }
	}
}

/** get Sport view name by db name */
if ( ! function_exists('get_single_sport_view_name_by_dbname'))
{
	function get_single_sport_view_name_by_dbname($sport_db_name)
	{
		$CI = & get_instance();
		$CI = & get_instance();
		$sports_list = $CI->db->query("SELECT sport_name FROM ref_sports_name where rf_sport_db_name = '".$sport_db_name."'");

		if($sports_list->num_rows() > 0){
	        return $sports_list->row()->sport_name; 
	    }
	    else{
	        return  NULL;
	    }
	}
}

if ( ! function_exists('get_sport_db_name_array_by_EventId'))
{	
	function get_sport_db_name_array_by_EventId($event_id)
	{
		$CI = & get_instance();
		$sports_list = $CI->db->query("SELECT sport_db_name FROM ref_aipscb_21_event_sports_type_details where event_id = '".$event_id."'");

		if($sports_list->num_rows() > 0){
			
	        foreach($sports_list->result() as $sport){

	        	$sport_name_list[] = $sport->sport_db_name;
	        }
	        return $sport_name_list;
	    }
	    else{
	        return  NULL;
	    }
	}
}
/*** Get only Sport db and view name array **/
if ( ! function_exists('get_sport_name_array_by_EventId'))
{	
	function get_sport_name_array_by_EventId($event_id)
	{
		$CI = & get_instance();
		$sports_list = $CI->db->query("SELECT ref.sport_name,ref.rf_sport_db_name FROM ref_sports_name as ref INNER JOIN ref_aipscb_21_event_sports_type_details as es on es.sport_id = ref.sport_id  where es.event_id = '".$event_id."'");
		if($sports_list->num_rows() > 0){
			
	        foreach($sports_list->result() as $sport){

	        	$sport_name_list[$sport->rf_sport_db_name] = $sport->sport_name;
	        }
	        return $sport_name_list;
	    }
	    else{
	        return  NULL;
	    }
	}
}

/*** Get only Sport db and view name array **/
if ( ! function_exists('get_sport_name_and_categories_db_and_view_name_array_by_EventId'))
{	
	function get_sport_name_and_categories_db_and_view_name_array_by_EventId($event_id)
	{
		$CI = & get_instance();
		$sports_list = $CI->db->query("SELECT ref.sport_name,ref.rf_sport_db_name,es.sport_type FROM ref_sports_name as ref INNER JOIN ref_aipscb_21_event_sports_type_details as es on es.sport_id = ref.sport_id  where es.event_id = '".$event_id."'"); 
		$entry_form_template = get_entry_form_template_by_event_id($event_id);
		if($sports_list->num_rows() > 0){
			
	        foreach($sports_list->result() as $sport){

	        	$sport_db_name = $sport->rf_sport_db_name;
                $CI->config->load("sports/".$sport_db_name);
                
                if($entry_form_template=="shooting_aipdm_cluster"){
                    $get_sport_category = $CI->config->item("pistol_shooting_aipdm");
                   } else {
                    $get_sport_category = $CI->config->item($sport_db_name);
                }
   
                $sport_pattern_type = $get_sport_category[$sport->sport_type]['type_0']['sport_patten'];
                if($sport_pattern_type==1){

                    $sports_list_arr[$sport_db_name] = $get_sport_category[$sport->sport_type]['type_0']['display_as'];

                }  else if($sport_pattern_type==2){ 

                    $category_list = $get_sport_category[$sport->sport_type]['type_0']['data']['Men'];

                    foreach($category_list as $cat_key => $cat_value){ 
                        
                        if(is_array($cat_value) && strpos($cat_key,"reserve") == false){ 

                            $sports_list_arr[$cat_key] = $cat_value['title'];

                        }  else if(strpos($cat_key,"reserve") == false ) { 

                                $sports_list_arr[$sport_db_name] = $get_sport_category[$sport->sport_type]['type_0']['display_as'];
                                break;
                        } 

                    }
                }

	        }
	        return $sports_list_arr;
	    }
	    else{
	        return  NULL;
	    }
	}
}

if ( ! function_exists('ceh_tm_list_categories_type_event'))
{
	function ceh_tm_list_categories_type_event($event_id)
	{
		$CI = & get_instance();
		$result_list = $CI->db->query("SELECT `category`,`category_view_name`,`player_gender`,`sport`,`tm`,`to` from  ref_aipcb_21_event_tournament_category_allocation where event_id = '".$event_id."'");
		if($result_list->num_rows() > 0){
			
	        foreach($result_list->result() as $value){

	        	$tm_list[$value->category] = array('tm'=>$value->tm,'to'=>$value->to);
	        }
	        return $tm_list;
	    }
	    else{
	        return  NULL;
	    }
	}
}

if ( ! function_exists('ceh_tm_list_with_gender_categories_type_event'))
{
	function ceh_tm_list_with_gender_categories_type_event($event_id)
	{
		$CI = & get_instance();
		$result_list = $CI->db->query("SELECT `category`,`category_view_name`,`player_gender`,`sport`,`tm`,`to` from  ref_aipcb_21_event_tournament_category_allocation where event_id = '".$event_id."'");
		if($result_list->num_rows() > 0){
			
	        foreach($result_list->result() as $value){

	        	$tm_list[$value->category][$value->player_gender] = array('tm'=>$value->tm,'to'=>$value->to);
	        }
	        return $tm_list;
	    }
	    else{
	        return  NULL;
	    }
	}
}


/** allow multi categories selection sports ***/
if ( ! function_exists('get_multi_categories_selection_sport_list'))
{	
	function get_multi_categories_selection_sport_list()
	{
		return array('gymnasium','kayaking','canoeing','rowing','swimming','swimming_reserve','diving','diving_reserve','yoga','band','tennis','pistol_shooting','athletics','archery','taolu','fencing','karate','pencak_silat','sepak_takraw','sepak_takraw_reserve','table_tennis','cycling');
	}
}

/*** Get event Name, Venue and Start, End Date **/
if ( ! function_exists('get_event_details_info_by_event_id')){
    function get_event_details_info_by_event_id($event_id)
    {
        $CI = & get_instance();
        $_whr = array('event_id'=>$event_id);
        $_obj = $CI->db->select('event_name,location,ta_start_dt,ta_end_dt')->get_where('aipscb_19_events',$_whr,1);
        $text = "";
        if($_obj->num_rows()==1) {
        	$data = $_obj->row();
	        $text.= '<small>'.$data->event_name.'</small>';
	        $text.= '<small>'.get_date_str_for_view_title($data->ta_start_dt,$data->ta_end_dt, 'tour').', '.$data->location.'</small>';

        }

        return $text;
    }
}

if ( ! function_exists('get_date_str_for_view_title'))
{
    function get_date_str_for_view_title($startDt = "", $endDt = "", $type = '')
    {

        if(($startDt == "" || $startDt == NULL) OR ($endDt == "" || $endDt == NULL) ) {
            if($type=="tour"){
                    $finalDate = "Yet to be decided";
            }else{
                    $finalDate = "-";
            }
           
        } else {

            $start_d =  date("d",strtotime($startDt));
            $start_m =  date("M",strtotime($startDt));
            $start_y =  date("Y",strtotime($startDt)); 

            $end_d =  date("d",strtotime($endDt));
            $end_m =  date("M",strtotime($endDt));
            $end_y =  date("Y",strtotime($endDt)); 

            if($start_m == $end_m && $start_y == $end_y) {

                $finalDate= $start_m. " ".$start_d." to ".$end_d. ", ".$end_y; 

            } else if(($start_m == $end_m && $start_y != $end_y) OR ($start_m != $end_m && $start_y != $end_y)) {

               $finalDate= $start_m. " ".$start_d.", ".$start_y." to ".$end_d. " ".$end_m.", ".$end_y; 

            } else if($start_m != $end_m && $start_y == $end_y){

                $finalDate= $start_m. " ".$start_d." to ".$end_d. " ".$end_m.", ".$end_y; 
            } else {
                $finalDate= $start_m. " ".$start_d.", ".$start_y." to ".$end_d. " ".$end_m.", ".$end_y;
            }


        }
            
        return $finalDate;
    }
}

if ( ! function_exists('get_sport_pattern_type_by_sport_db_name'))
{	
	function get_sport_pattern_type_by_sport_db_name($sport_db_name)
	{
		$CI = & get_instance();
		
    	$CI->config->load("sports/".$sport_db_name);
        $get_sport_data = $CI->config->item($sport_db_name);
        $get_sport_pattern = $get_sport_data['type_1']['type_0']['sport_patten'];
        if($get_sport_pattern){
        	return $get_sport_pattern;
        }else{
        	return NULL;
        }
	            
    }
  
}

if ( ! function_exists('check_is_other_staff'))
{
        function check_is_other_staff($dyfield_id){

        $CI = & get_instance();	
        $sql=' SELECT is_other_staff FROM aipscb_19_dy_orgdtl_fieldsetup_main WHERE dyfield_id = "'.$dyfield_id.'" ';
        $obj=$CI->db->query($sql);
        return $obj->row('is_other_staff');
        
    }
}

/*** Get total no of players by slug and event_id **/
if ( ! function_exists('get_players_count_by_category_slug')){
    function get_players_count_by_category_slug($event_id,$category_slug,$user_id)
    {
        $CI = & get_instance();
        $_obj = $CI->db->query('SELECT player_id FROM aipscb_19_player_list where event_id = "'.$event_id.'" and player_event REGEXP "[[:<:]]('.$category_slug.')[[:>:]]" and user_id = "'.$user_id.'" ');
        return $_obj->num_rows();
    }
}

/*** Get max min players details by categories ***/
if ( ! function_exists('get_setting_categories_list_by_EventId'))
{	
	function get_setting_categories_list_by_EventId($event_id)
	{
		$CI = & get_instance();
		$sports_data = $CI->db->query("SELECT sport_db_name,sport_id,sport_type FROM ref_aipscb_21_event_sports_type_details where event_id = '".$event_id."'");

		if($sports_data->num_rows() > 0){
			$setting_array = array();
	        $dynamic_sports_list = $sports_data->result();
            foreach($dynamic_sports_list as $sport_details){
            	$CI->config->load("sports/".$sport_details->sport_db_name);
                $get_sport_category = $CI->config->item($sport_details->sport_db_name);
                $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_1'];

                $get_single_sport_cat_array = isset($get_sport_category[$sport_details->sport_type]['setting']) ? $get_sport_category[$sport_details->sport_type]['setting']:'';

                if(!empty($get_single_sport_cat_array)){

                	foreach($get_single_sport_cat_array as $cat_slug => $cat_value){

	                    $setting_array[$cat_slug] =  $cat_value;
	                }
                }
	            
            }

            return $setting_array;
	    }
	    else{
	        return  NULL;
	    }
	}
}

/*** Get total no of players by slug and event_id during update player details**/
if ( ! function_exists('get_players_count_by_category_slug_during_update')){
    function get_players_count_by_category_slug_during_update($event_id,$category_slug,$user_id,$player_id)
    {
        $CI = & get_instance();
        $_obj = $CI->db->query('SELECT player_id FROM aipscb_19_player_list where event_id = "'.$event_id.'" and player_event REGEXP "[[:<:]]('.$category_slug.')[[:>:]]" and user_id = "'.$user_id.'" and player_id !="'.$player_id.'" ');
        return $_obj->num_rows();
    }
}



<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('ch_cluster_id'))
{
	function ch_cluster_id()
	{
		$CI = & get_instance();
		return $CI->config->item('cluster_id');
	}
}

if ( ! function_exists('ch_cluster_master_id'))
{
	function ch_cluster_master_id()
	{
		$cluster_id = ch_cluster_id();

		if ($cluster_id) {
			$CI = & get_instance();

			$sql = ' SELECT branch_user_id ';
			$sql .= ' FROM cluster_branch_main ';
			$sql .= ' WHERE cluster_id = '.$cluster_id.' AND is_master = 1 ';

			$obj = $CI->db->query($sql);

			if ($obj->num_rows() == 1) {
				return $obj->row('branch_user_id');
			}
		}

		return 0;
	}
}

if ( ! function_exists('allsport_email'))
{
	function allsport_email($userid=0)
	{
		$CI = & get_instance();
		$type = $CI->db->query("SELECT email FROM users WHERE CAST(id as CHAR) = '".$userid."' LIMIT 1");
		return ($type->num_rows() == 1) ? $type->row()->email : '';
	}
}

/*if ( ! function_exists('allsport_profile_name'))
{
	function allsport_profile_name($userid=0)
	{
		$CI = & get_instance();
		$type = $CI->db->query("SELECT main_category FROM users WHERE CAST(id as CHAR) = '".$userid."' LIMIT 1");
		if ($type->num_rows() == 1 && $type->row()->main_category == '1') {
			$table = $CI->db->query("SELECT first_name,middle_name,last_name FROM individual_profile WHERE CAST(user_id as CHAR) = '".$userid."' LIMIT 1");
			if ($table->num_rows() == 1) {
				return 
				$table->row()->first_name.
				(isset($table->row()->middle_name) ? ' '.$table->row()->middle_name : '').
				(isset($table->row()->last_name) ? ' '.$table->row()->last_name : '');
			}
		} else if ($type->num_rows() == 1 && $type->row()->main_category == '2') {
			$table = $CI->db->query("SELECT inst_name FROM institution_profile WHERE CAST(user_id as CHAR) = '".$userid."' LIMIT 1");
			if ($table->num_rows() == 1) {
				return $table->row()->inst_name;
			}
		}
		return 'N/A';
	}
}*/

/*if ( ! function_exists('allsport_profile_image'))
{
	function allsport_profile_image($userid=0)
	{
		$CI = & get_instance();
		$default = ("assets/img/profile_pic.jpg");
		$image = 
		$CI->db->query("
			SELECT `name`,`path` FROM `user_profiles` u 
			LEFT JOIN file_store f ON u.`file_id` = f.`file_id` 
			WHERE CAST(u.user_id AS CHAR) = '".$userid."'"
		);
		if ($image->num_rows() == 1 && isset($image->row()->path) && isset($image->row()->name)) {
			$alsp_url = $image->row()->path . '/' . $image->row()->name;
			$headers = @get_headers($CI->config->item('alsprt_url') . $alsp_url);
			if (isset($headers[0]) && $headers[0] === "HTTP/1.1 200 OK") {
				return $alsp_url;
			}
		}
		return $default;
	}
}*/

if ( ! function_exists('allsport_contact_number'))
{
	function allsport_contact_number($userid=0)
	{
		$CI = & get_instance();
		$type = $CI->db->query("SELECT main_category FROM users WHERE CAST(id as CHAR) = '".$userid."' LIMIT 1");
		if ($type->num_rows() == 1 && ($type->row()->main_category == '1' || $type->row()->main_category == '2')) {
			$FROM = $type->row()->main_category == '1' ? 'individual_profile' : 'institution_profile';
			$table = $CI->db->query("SELECT contact_no_1 FROM ".$FROM." WHERE CAST(user_id as CHAR) = '".$userid."' LIMIT 1");
			if ($table->num_rows() == 1) {
				return $table->row()->contact_no_1;
			}
		}
		return 'N/A';
	}
}

if ( ! function_exists('allsport_last_login'))
{
	function allsport_last_login($userid=0,$else='')
	{
		$CI = & get_instance();
		$O = $CI->db->query("SELECT last_login FROM users WHERE CAST(id AS CHAR) = '".$userid."' LIMIT 1");
		return ($O->num_rows() == 1 && strtotime($O->row()->last_login))
		? date('d M Y h:i:s a',strtotime($O->row()->last_login)) : $else;
	}
}

if ( ! function_exists('allsport_public_page_url'))
{
	function allsport_public_page_url($userid=0,$full_url=TRUE)
	{
		$CI = & get_instance();
		$O = $CI->db->query('SELECT seo_name,sub_category_type FROM `pp_users` WHERE CAST(user_id AS CHAR) = "'.$userid.'"');
		if ($O->num_rows() == 1 && ! $full_url) {
			return $O->row()->seo_name;
		} else if ($O->num_rows() == 1 && $full_url) {
			$sc_ary = array(
				'1' => 'player/',
				'24'=> 'academy/',
				'28'=> 'virtual_sports_club/',
				'29'=> 'sports_club/',
				'30'=> 'school/',
				'31'=> 'college/',
				'32'=> 'university/',
				'34'=> 'event_manager/',
				'36'=> 'corporate/',
				'37'=> 'public_sector_unit/',
				'38'=> 'government_organization/',
				'39'=> 'embassy/',
				'40'=> 'fitness_center/',
				'41'=> 'government_aided_organization/',
				'46'=> 'sports_spa/',
				'47'=> 'sports_playing_venue/',
				'48'=> 'poker_venue/'
			);
			$in_btw = isset($sc_ary[$O->row()->sub_category_type]) ? $sc_ary[$O->row()->sub_category_type] : '';
			return $CI->config->item('event_aipscb_url').$in_btw.$O->row()->seo_name;
		}
		return '';
	}
}

if ( ! function_exists('allsport_profile_dob'))
{
	function allsport_profile_dob($userid=0)
	{
		$CI = & get_instance();
		$type = $CI->db->query(
			"SELECT dob FROM individual_profile a
			INNER JOIN (SELECT id,main_category FROM users WHERE CAST(id AS CHAR) = '".$userid."' AND main_category = '1' LIMIT 1) b ON b.id = a.user_id
			WHERE CAST(user_id AS CHAR) = '".$userid."' LIMIT 1"
		);
		return ($type->num_rows() == 1) ? $type->row()->dob : '';
	}
}

if ( ! function_exists('allsport_profile_gender'))
{
	function allsport_profile_gender($userid=0)
	{
		$CI = & get_instance();
		
		$table = $CI->db->query(
			"SELECT gender_name FROM individual_profile i
			INNER JOIN ref_gender rg ON rg.gander_id = i.gender
			INNER JOIN (SELECT id,main_category FROM users WHERE CAST(id AS CHAR) = '".$userid."' AND main_category = '1' LIMIT 1) b ON b.id = i.user_id
			WHERE CAST(user_id as CHAR) = '".$userid."' LIMIT 1"
		);
		return ($table->num_rows() == 1) ? $table->row()->gender_name : '';
	}
}

if ( ! function_exists('allsport_password'))
{
	function allsport_password($userid=0)
	{
		$CI = & get_instance();
		$type = $CI->db->query("SELECT password FROM users WHERE CAST(id as CHAR) = '".$userid."' LIMIT 1");
		return ($type->num_rows() == 1) ? $type->row()->password : '';
	}
}

if ( ! function_exists('imw_display_image'))
{
	function imw_display_image($userid=0)
	{
		$CI = & get_instance();
		$image = 
		$CI->db->query("
			SELECT `name`,`path` FROM `aipscb_intern_medal_winers` u 
			WHERE CAST(u.user_id AS CHAR) = '".$userid."'"
		);
		if ($image->num_rows() == 1 && isset($image->row()->path) && isset($image->row()->name)) {
			$url = $image->row()->path . '/' . $image->row()->name;
			if (@file_exists($url)) {
				return $url;
			}
		}
		return false;
	}
}

if ( ! function_exists('aipscb_events_list'))
{
	function aipscb_events_list($all_events=false)
	{
		$CI = & get_instance();

		if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events");
		} else {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events WHERE event_asgn_org = ".$CI->tank_auth->get_user_id_admin());
		}
		
		return $events->result('array');
	}
}



if ( ! function_exists('outp_json'))
{
	function outp_json($status='error',$msg=NULL,$data=array())
	{
		if ($status==='frame') {
			return array('status'=>'error','msg'=>'Invalid request','data'=>array());
		}

		if (is_array($status)){
			$outp_json = $status;
		} else if (is_string($status)){
			if (!($msg)) {
				$msg = 'Invalid request';
			}
			$outp_json = array('status'=>$status,'msg'=>$msg,'data'=>$data);
		} else {
			$outp_json = array('status'=>'error','msg'=>'Invalid request','data'=>array());
		}

		echo json_encode($outp_json);
		exit;
	}
}

if ( ! function_exists('ce_event_slug'))
{
	/**
	 * @return string
	 */
	function ce_event_slug()
	{
		$CI = & get_instance();
		$event = $CI->input->get_post('event',true);

		if (($event) && (strlen($event)>0)) {
			return $event;
		}

		return false;
	}
}

if ( ! function_exists('ce_event_id'))
{
	/**
	 * @return int
	 */
	function ce_event_id()
	{
		$CI = & get_instance();
		$event = ce_event_slug();

		if (($event) && (strlen($event)>0)) {
			$sql = "SELECT event_id FROM aipscb_19_events WHERE event_slug = '".$event."'";
			$obj = $CI->db->query($sql);

			if ($obj->num_rows() == 1) {
				return $obj->row('event_id');
			}
		}

		return false;
	}
}


if ( ! function_exists('ce_event_entryFormTemplate'))
{
	/**
	 * @return int
	 */
	function ce_event_entryFormTemplate()
	{
		$CI = & get_instance();
		$event = ce_event_slug();

		if (($event) && (strlen($event)>0)) {
			$sql = "SELECT entry_form_template FROM aipscb_19_events WHERE event_slug = '".$event."'";
			$obj = $CI->db->query($sql);

			if ($obj->num_rows() == 1) {
				return $obj->row('entry_form_template');
			}
		}

		return false;
	}
}

if ( ! function_exists('ce_Slug_byId'))
{
	/**
	 * @return int
	 */
	function ce_Slug_byId($event_id)
	{
		$CI = & get_instance();
		

		if (($event_id) && (strlen($event_id)>0)) {
			$sql = "SELECT event_slug FROM aipscb_19_events WHERE event_id = '".$event_id."'";
			$obj = $CI->db->query($sql);

			if ($obj->num_rows() == 1) {
				return $obj->row('event_slug');
			}
		}

		return false;
	}
}

if ( ! function_exists('ce_event_text'))
{
	/**
	 * @return string
	 */
	function ce_event_text()
	{
		$CI = & get_instance();
		$event_id = ce_event_id();

		if (($event_id) && ($event_id>0)) {
			$sql = "SELECT event_name FROM aipscb_19_events WHERE event_id = '".$event_id."'";
			$obj = $CI->db->query($sql);

			if ($obj->num_rows() == 1) {
				return $obj->row('event_name');
			}
		}

		return false;
	}
}

if ( ! function_exists('gm_to_local_datetime'))
{
	function gm_to_local_datetime($date, $time_zone)
	{
		$date1 = new DateTime($date);
		$date1->setTimezone(new DateTimeZone($time_zone));
		return $date1->format('Y-m-d H:i:s');
	}
}

if ( ! function_exists('allsport_profile_name'))
{
	/**
	 * Either way we had to run 2 queries
	 * knowing exactly the case of 1 or 2
	 * 
	 * So not using `db`.`users`
	 * i will look for both 
	 * individual and 
	 * institution
	 */
	function allsport_profile_name($userid=0)
	{
		$CI = & get_instance();
		$type = $CI->db->query("SELECT main_category FROM users WHERE CAST(id as CHAR) = '".$userid."' LIMIT 1");
		if ($type->num_rows() == 1 && $type->row('main_category') == '1') {
			$user_id = array($userid);
			$name = array();
			allsport_profile_name_indv_bulk($user_id,$name);
			if (array_key_exists($userid,$name)) {
				return $name[$userid];
			}
		} else if ($type->num_rows() == 1 && $type->row('main_category') == '2') {
			$user_id = array($userid);
			$name = array();
			allsport_profile_name_inst_bulk($user_id,$name);
			if (array_key_exists($userid,$name)) {
				return $name[$userid];
			}
		}
		return 'N/A';
	}
}

if ( ! function_exists('allsport_profile_name_bulk'))
{
	/**
	 * @param  array $user_id
	 * @return void
	 */
	function allsport_profile_name_bulk($user_id)
	{
		$loop = array();

		allsport_profile_name_indv_bulk($user_id,$loop);
		allsport_profile_name_inst_bulk($user_id,$loop);

		return $loop;
	}
}

if ( ! function_exists('allsport_profile_name_indv_bulk'))
{
	/**
	 * @param  array $user_id
	 * @param  array &$loop
	 * @return void
	 */
	function allsport_profile_name_indv_bulk($user_id,&$loop)
	{
		if (count($user_id)==0) {
			return;
		}
		$CI = & get_instance();
		$names = $CI->db->select('user_id,first_name,middle_name,last_name')->where_in('user_id',$user_id)->get('individual_profile');
		if ($names->num_rows() > 0) {
			foreach ($names->result() as $result) {
				$name = $result->first_name;
				if (isset($result->middle_name)) {
					$name .= ' '.$result->middle_name;
				}
				if (isset($result->last_name)) {
					$name .= ' '.$result->last_name;
				}
				$loop[$result->user_id] = $name;
			}
		}
	}
}

if ( ! function_exists('allsport_profile_name_inst_bulk'))
{
	/**
	 * @param  array $user_id
	 * @param  array &$loop
	 * @return void
	 */
	function allsport_profile_name_inst_bulk($user_id,&$loop)
	{
		if (count($user_id)==0) {
			return;
		}
		$CI = & get_instance();
		$names = $CI->db->select('user_id,inst_name')->where_in('user_id',$user_id)->get('institution_profile');
		if ($names->num_rows() > 0) {
			foreach ($names->result() as $result) {
				$loop[$result->user_id] = $result->inst_name;
			}
		}
	}
}

if ( ! function_exists('get_user_sub_category_type'))
{
	function get_user_sub_category_type($user_id)
	{
		$sub_category = get_user_sub_category_type_bulk(array($user_id));
		return array_key_exists($user_id,$sub_category) ? $sub_category[$user_id] : NULL;
	}
}

if ( ! function_exists('get_user_sub_category_type_bulk'))
{
	function get_user_sub_category_type_bulk($user_id)
	{
		$loop = array();

		if (count($user_id)==0) {
			return $loop;
		}

		$CI = & get_instance();	
		$CI->db->select('a.id,b.sub_category_name_view');
		$CI->db->join('(SELECT sub_category_id,sub_category_name_view FROM user_category_sub_type) b','a.sub_category_type = b.sub_category_id','INNER');
		$obj = $CI->db->where_in('a.id',$user_id)->get('users a');

		$alternatives = array(
			'Government Organization' => 'Member',
			'Event Manager' => 'Event/Host Manager',
			'Player' => 'Athlete'
		);

		if ($obj->num_rows() > 0) {
			foreach ($obj->result() as $result) {
				$loop[$result->id] = array_key_exists($result->sub_category_name_view, $alternatives) 
				? $alternatives[$result->sub_category_name_view] : $result->sub_category_name_view;
			}
		}

		return $loop;
	}
}

if ( ! function_exists('allsport_profile_image'))
{
	function allsport_profile_image($userid=0,$full_url=true)
	{
		$images = allsport_profile_image_bulk(array($userid),$full_url);

		return array_key_exists($userid,$images) ? $images[$userid] : $images[0];
	}
}

if ( ! function_exists('allsport_profile_image_bulk'))
{
	function allsport_profile_image_bulk($userid)
	{
		$loop = array();

		$default = base_url("assets/img/profile_small.jpg");

		/**
		 * If nothing then default is available always
		 */

		$loop[0] = $default;

		if (count($userid)==0) {
			return $loop;
		}

		$CI = & get_instance();
		$CI->db->select('user_id,name,path')->where_in('user_id',$userid);
		$CI->db->join('file_store', 'user_profiles.file_id = file_store.file_id', 'LEFT');
		$images = $CI->db->get('user_profiles');

		if ($images->num_rows() > 0) {
			foreach ($images->result() as $result) {
				if ($result->path && $result->name) {
					$alsp_url = $CI->config->item('event_aipscb_url') . $result->path . '/' . $result->name;
					$headers = @get_headers($alsp_url);

					if (isset($headers[0]) && $headers[0] === "HTTP/1.1 200 OK") {
						$loop[$result->user_id] = $alsp_url;
					}
				}
			}
		}

		return $loop;
	}
}

if ( ! function_exists('state_cpo_name'))
{
    function state_cpo_name($user_id)
    {
        $CI = & get_instance();
        $sql = 'SELECT state_cpo_name FROM aipscb_state_cpo_list WHERE user_id = '.$user_id;
        $obj = $CI->db->query($sql);
        return $obj->num_rows() == 1 ? $obj->row('state_cpo_name') : NULL;
    }
}
if ( ! function_exists('aipscb_events_list_2018'))
{
	function aipscb_events_list_2018($all_events=false)
	{
		$CI = & get_instance();

		if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events where session='2018-2019'");
		} else {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events WHERE session='2018-2019' and event_asgn_org = ".$CI->tank_auth->get_user_id_admin());
		}
		
		return $events->result('array');
	}
}

if ( ! function_exists('aipscb_events_list_2019'))
{
	function aipscb_events_list_2019($all_events=false)
	{
		$CI = & get_instance();

		if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events where session='2019-2020'");
		} else {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events WHERE session='2019-2020' and event_asgn_org = ".$CI->tank_auth->get_user_id_admin());
		}
		
		return $events->result('array');
	}
}

if ( ! function_exists('aipscb_events_list_host'))
{
	function aipscb_events_list_host($event_id)
	{
		$sql=' SELECT a.user_id, a.state_cpo_name ';
		        $sql.=' FROM aipscb_state_cpo_list a ';
		        $sql.=' INNER JOIN ( ';
		        $sql.=' SELECT user_id FROM aipscb_19_registered_state_cpo ';
		        $sql.=' WHERE event_id = "'.$event_id.'" AND STATUS = "final_submit" AND team_id IS NOT NULL ';
		        $sql.=' ) b ON a.user_id = b.user_id ';
		        $obj = $this->db->query($sql);
		        $s_cpo_data = array();
		        if ($obj->num_rows() > 0){
		            foreach ($obj->result() as $k => $v){
		                $s_cpo_data[$v->user_id] = $v->state_cpo_name;
		            }
		        }
		        return $s_cpo_data;
	}
}


if ( ! function_exists('aipscb_events_list_2021'))
{
	function aipscb_events_list_2021($all_events=false)
	{
		$CI = & get_instance();

		if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events where session='2021-2022'");
		} else {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events WHERE session='2021-2022' and event_asgn_org = ".$CI->tank_auth->get_user_id_admin());
		}
		
		return $events->result('array');
	}
}

if ( ! function_exists('aipscb_events_list_2022'))
{
	function aipscb_events_list_2022($all_events=false)
	{
		$CI = & get_instance();

		if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events where session='2022-2023'");
		} else {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events WHERE session='2022-2023' and event_asgn_org = ".$CI->tank_auth->get_user_id_admin());
		}
		
		return $events->result('array');
	}
}

if ( ! function_exists('aipscb_events_list_2023'))
{
	function aipscb_events_list_2023($all_events=false)
	{
		$CI = & get_instance();

		if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events where session='2023-2024'");
		} else {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events WHERE session='2023-2024' and event_asgn_org = ".$CI->tank_auth->get_user_id_admin());
		}
		
		return $events->result('array');
	}
}

if ( ! function_exists('aipscb_events_list_2024'))
{
	function aipscb_events_list_2024($all_events=false)
	{
		$CI = & get_instance();

		if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events where session='2024-2025'");
		} else {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events WHERE session='2024-2025' and event_asgn_org = ".$CI->tank_auth->get_user_id_admin());
		}
		
		return $events->result('array');
	}
}

if ( ! function_exists('isValidImageUrl'))
{
	function isValidImageUrl($url) {
		if (empty($url)) return false;

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_NOBODY, true); // Don't download body
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_TIMEOUT, 5);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow redirects
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable SSL verification
		curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0'); // Mimic browser

		curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
		curl_close($ch);

		if ($httpCode != 200) return false;
		if (strpos($contentType, 'image/') === 0) return true;

		return false;
	}

}

if ( ! function_exists('aipscb_events_list_2025'))
{
	function aipscb_events_list_2025($all_events=false)
	{
		$CI = & get_instance();

		if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events where session='2025-2026'");
		} else {
			$events = $CI->db->query("SELECT event_id, event_slug, event_name FROM aipscb_19_events WHERE session='2025-2026' and event_asgn_org = ".$CI->tank_auth->get_user_id_admin());
		}
		
		return $events->result('array');
	}
}
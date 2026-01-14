<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('load_footer_file'))
{
	function load_footer_file($event_id, $page, $page_module='_not_identify')
	{
		$CI = & get_instance();
		
		

		if (@file_exists(APPPATH."views/v2/admin_activities/_footer_parts/".$page_module."/".$page.".php"))
		{
			
			$p['event_id'] = $event_id;
			$CI->load->view("v2/admin_activities/_footer_parts/".$page_module."/".$page, $p);
		}
		
	}
}


if ( ! function_exists('load_css_js_byEID'))
{
	function load_css_js_byEID($eventId, $page_module='_not_identify')
	{
		$CI = & get_instance();
		
		
		
		
	}
}



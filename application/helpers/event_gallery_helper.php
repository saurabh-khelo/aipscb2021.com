<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Event_gallery
{
	function __construct()
	{
		// $this->ci = & get_instance();
		// $this->ci->load->config('tank_auth', TRUE);
		// $this->ci->load->library('session');
		// $this->ci->load->database();
		// $this->ci->load->model('tank_auth/users');
	}

	function view_event_gallery($data=array())
	{
		$CI = & get_instance();
		$CI->load->view('event_gallery',$data);
	}
}
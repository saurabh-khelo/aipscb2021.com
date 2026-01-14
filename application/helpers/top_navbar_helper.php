<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Top_navbar
{
	function __construct()
	{
		// $this->ci = & get_instance();
		// $this->ci->load->config('tank_auth', TRUE);
		// $this->ci->load->library('session');
		// $this->ci->load->database();
		// $this->ci->load->model('tank_auth/users');
	}

	function view_top_nav_bar($data=array())
	{
		$CI = & get_instance();
		$CI->load->view('parts/top_navbar',$data);
	}
}
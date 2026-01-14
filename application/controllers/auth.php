<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Auth extends CI_Controller{
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function __construct(){
        parent::__construct();
        $this->load->helper(array('form'));
        $this->load->library(array('security','tank_auth'));
        $this->lang->load('tank_auth');
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function index(){
        if ($message = $this->session->flashdata('message')) {
            $this->load->view('auth/general_message', array('message' => $message));
        } else {
            redirect('adminlogin');
        }
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    /**
     * Login Admin user on the site
     *
     * @return void
     */
    function adminlogin(){
        $this->input->is_ajax_request()

        ? $this->_admin_login_async()

        : $this->_admin_login_sync();
    }

    function _admin_login_sync(){
        if ($this->tank_auth->is_logged_in_admin()) {


             if ($this->tank_auth->get_admin_access_role() == 'eo') {

                //Flash Message 
                //You are already Logged In as an Event Organizer Please Logout to acccess Event Organizer Features. 

                     redirect('admin-panel');


            }else{
                
                redirect('admin-panel');
            }


            
        }

        $view['stylesheet'] = array(
            'assets/css/mdb.css',
            'assets/css/style.css'
        );
        $view['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
            'assets/js/mdb.min.js'
        );
        $this->load->view('auth/login_admin_form',$view);
    }
    function _admin_login_async(){
        $_POST['email'] = $this->input->post('alf_email',true);
        $_POST['password'] = $this->input->post('alf_password',true);
        $_POST['error_delimiter'] = $this->input->post('alf_er_dlm',true);

        if (is_string($_POST['email'])) {
            $_POST['email'] = trim($_POST['email']);
        }
        if (is_string($_POST['password'])) {
            $_POST['password'] = trim($_POST['password']);
        }

        $json = array('status'=>'login_error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ($this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'already_login';
            echo json_encode($json);
            exit;
        }

        $this->load->library('form_validation',null,'fv');

        if ( ! $this->fv->valid_email($this->input->post('email',true))) {
            $_POST['email'] = $this->input->post('email',true).'@aipscb.com';
        }

        $this->fv->set_message('required', "Please enter your %s");
        $this->fv->set_message('valid_email', "Please enter a valid %s");

        $this->fv->set_rules('email', 'Email Id', 'strip_tags|trim|required|valid_email|xss_clean');
        $this->fv->set_rules('password', 'Password', 'strip_tags|trim|required|xss_clean');
        if(SER_ENV == 'live'){
            $this->fv->set_rules('g-recaptcha-response', "I'm not a robot", 'trim|required|xss_clean','Select i am not a Robot.');
        }

        $error_delimiter = $this->input->post('error_delimiter',true);

        if ($error_delimiter == 1) {
            $pre_fix = '<small style="color:red;display:block;">';
            $post_fix = '</small>';
        } else if ($error_delimiter == 2) {
            $pre_fix = '<p style="color:red;display:block;">';
            $post_fix = '</p>';
        } else {
            $pre_fix = ' ';
            $post_fix = ' ';
        }

        if ( ! $this->fv->run()) {
            $json['msg'] = validation_errors($pre_fix,$post_fix);
            echo json_encode($json);
            exit;
        }

        if ( ! $this->tank_auth->login_admin($this->fv->set_value('email'),$this->fv->set_value('password'))) {
            $json['msg'] = $pre_fix.$this->lang->line($this->tank_auth->get_error_message()).$post_fix;
            echo json_encode($json);
            exit;
        }

        $json['status'] = 'login_success';
        $json['msg'] = $this->lang->line('auth_message_logged_in');
        echo json_encode($json);
        exit;
    }


    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    /**
     * Login Admin user on the site
     *
     * @return void
     */
    function eo_adminlogin(){

        
        $this->input->is_ajax_request()

        ? $this->_eo_admin_login_async()

        : $this->_eo_admin_login_sync();
    }

    function _eo_admin_login_sync(){
        if ($this->tank_auth->is_logged_in_admin()) {

            if ($this->tank_auth->get_admin_access_role() == 'mas') {
                     redirect('admin-panel');


            }else{
                //Flash Message 
                //You are already Logged In as AIPSCB Admin Please Logout to acccess Event Organizer Features. 
                redirect('admin-panel');
            }


           
        }

        $view['stylesheet'] = array(
            'assets/css/mdb.css',
            'assets/css/style.css'
        );
        $view['javascript'] = array(
            'assets/js/jquery-2.1.1.js',
            'assets/js/mdb.min.js'
        );
        $this->load->view('auth/login_eo_adminlogin_form',$view);
    }
    function _eo_admin_login_async(){


        $_POST['email'] = $this->input->post('alf_email',true);
        $_POST['password'] = $this->input->post('alf_password',true);
        $_POST['error_delimiter'] = $this->input->post('alf_er_dlm',true);

        if (is_string($_POST['email'])) {
            $_POST['email'] = trim($_POST['email']);
        }
        if (is_string($_POST['password'])) {
            $_POST['password'] = trim($_POST['password']);
        }

        $json = array('status'=>'login_error','msg'=>$this->lang->line('aa_ivrq'),'data'=>array());

        if ($this->tank_auth->is_logged_in_admin()) {
            $json['status'] = 'already_login';
            echo json_encode($json);
            exit;
        }

        $this->load->library('form_validation',null,'fv');

        if ( ! $this->fv->valid_email($this->input->post('email',true))) {
            $_POST['email'] = $this->input->post('email',true).'@aipscb.com';
        }

        $this->fv->set_message('required', "Please enter your %s");
        $this->fv->set_message('valid_email', "Please enter a valid %s");

        $this->fv->set_rules('email', 'Email Id', 'strip_tags|trim|required|valid_email|xss_clean');
        $this->fv->set_rules('password', 'Password', 'strip_tags|trim|required|xss_clean');

        if(SER_ENV == 'live'){
            $this->fv->set_rules('g-recaptcha-response', "I'm not a robot", 'trim|required|xss_clean','Select i am not a Robot.');
        }

        $error_delimiter = $this->input->post('error_delimiter',true);

        if ($error_delimiter == 1) {
            $pre_fix = '<small style="color:red;display:block;">';
            $post_fix = '</small>';
        } else if ($error_delimiter == 2) {
            $pre_fix = '<p style="color:red;display:block;">';
            $post_fix = '</p>';
        } else {
            $pre_fix = ' ';
            $post_fix = ' ';
        }

        if ( ! $this->fv->run()) {
            $json['msg'] = validation_errors($pre_fix,$post_fix);
            echo json_encode($json);
            exit;
        }

        if ( ! $this->tank_auth->login_eoadmin($this->fv->set_value('email'),$this->fv->set_value('password'))) {
            $json['msg'] = $pre_fix.$this->lang->line($this->tank_auth->get_error_message()).$post_fix;
            echo json_encode($json);
            exit;
        }

        $json['status'] = 'login_success';
        $json['msg'] = $this->lang->line('auth_message_logged_in');
        echo json_encode($json);
        exit;
    }


    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    /**
     * Logout user
     *
     * @return void
     */
    function adminlogout(){       
       

      $access_role = $this->tank_auth->get_admin_access_role();
       $this->tank_auth->logout_admin();
      

        if($access_role == 'mas'){
          
            $this->input->is_ajax_request() ? exit() : redirect('adminlogin');
        } else {
            
            $this->input->is_ajax_request() ? exit() : redirect('eo_adminlogin');
        }

        
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    /**
     * Show info message
     *
     * @param   string
     * @return  void
     */
    function _show_message($message){
        $this->session->set_flashdata('message', $message);
        redirect('auth');
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
}

/* End of file auth.php */
/* Location: ./application/controllers/auth.php */
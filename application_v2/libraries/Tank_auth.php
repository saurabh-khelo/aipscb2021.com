<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

require_once('phpass-0.1/PasswordHash.php');

define('STATUS_ACTIVATED', '1');
define('STATUS_NOT_ACTIVATED', '0');

/**
 * Tank_auth
 *
 * Authentication library for Code Igniter.
 *
 * @package     Tank_auth
 * @author      Ilya Konyukhov (http://konyukhov.com/soft/)
 * @version     1.0.9
 * @based on    DX Auth by Dexcell (http://dexcell.shinsengumiteam.com/dx_auth)
 * @license     MIT License Copyright (c) 2008 Erick Hartanto
 */
class Tank_auth
{
    private $error = array();

    function __construct()
    {
        $this->ci =& get_instance();

        $this->ci->load->library('session');
        $this->ci->load->database();
        $this->ci->load->model('tank_auth/users');
    }

    /**
     * Login user on the site. Return TRUE if login is successful
     * (user exists and activated, password is correct), otherwise FALSE.
     *
     * @param   string  (username or email or both depending on settings in config file)
     * @param   string
     * @param   bool
     * @return  bool
     */
    function login_admin($login='', $password='')
    {
        if (strlen($login) == 0) {
            $this->error = 'req_email';
        } else if (strlen($password) == 0) {
            $this->error = 'req_pswd';
        } else {
            if (is_null($user = $this->ci->users->get_login_details_for_cluster($login,ch_cluster_id()))) {
                $this->error = 'auth_incorrect_email';
            } else {


                $hasher = new PasswordHash(
                    $this->ci->config->item('phpass_hash_strength', 'tank_auth'),
                    $this->ci->config->item('phpass_hash_portable', 'tank_auth')
                );

                if (!$hasher->CheckPassword($password, $user->password)) {
                    $this->error = 'auth_incorrect_password';
                } else if (!($user->branch_id > 0)) {
                    $this->error = 'auth_unkwn_clstr';
                } else if ($user->b_step_1 == 0) {
                    $this->error = 'req_bstep0';
                } else if ($user->b_step_1 == 1) {
                    $this->error = 'req_bstep1';
                } else if ($user->banned == 1) {
                    $this->error = 'auth_message_banned';
                } else if ($user->activated == 0) {
                    $this->error = 'acc_inactv';
                } else if($user->is_master == 1){

                    
                        $this->ci->session->set_userdata(array(
                            'user_id'        => ($user->id),
                            'username'      => ($user->admin_username),
                            'email'          => ($login),
                            'status'         => ($user->activated == 1 ? STATUS_ACTIVATED : STATUS_NOT_ACTIVATED),
                            'cluster_master' => ((bool)($user->is_master == 1)),
                            'cluster_slave'  => ((bool)($user->is_addon == 1)),
                            'cluster_role'  => ($user->branch_role_id),
                            'access_role'          => 'mas'
                        ));

                        return TRUE;
                } else{
                     $this->error = 'auth_not_admn_clstr';
                }
        
                
            }
        }
        return FALSE;
    }


    /**
     * Login user on the site. Return TRUE if login is successful
     * (user exists and activated, password is correct), otherwise FALSE.
     *
     * @param   string  (username or email or both depending on settings in config file)
     * @param   string
     * @param   bool
     * @return  bool
     */
    function login_eoadmin($login='', $password='')
    {
        if (strlen($login) == 0) {
            $this->error = 'req_email';
        } else if (strlen($password) == 0) {
            $this->error = 'req_pswd';
        } else {
            if (is_null($user = $this->ci->users->get_login_details_for_cluster($login,ch_cluster_id()))) {
                $this->error = 'auth_incorrect_email';
            } else {


                $hasher = new PasswordHash(
                    $this->ci->config->item('phpass_hash_strength', 'tank_auth'),
                    $this->ci->config->item('phpass_hash_portable', 'tank_auth')
                );

                if (!$hasher->CheckPassword($password, $user->password)) {
                    $this->error = 'auth_incorrect_password';
                } else if (!($user->branch_id > 0)) {
                    $this->error = 'auth_unkwn_clstr';
                } else if ($user->b_step_1 == 0) {
                    $this->error = 'req_bstep0';
                } else if ($user->b_step_1 == 1) {
                    $this->error = 'req_bstep1';
                } else if ($user->banned == 1) {
                    $this->error = 'auth_message_banned';
                } else if ($user->activated == 0) {
                    $this->error = 'acc_inactv';
                } else if($user->is_master == 1){

                    
                        $this->error = 'auth_admin_is_master';

                       
                } else if( ($user->is_master == 0 || $user->is_master == NULL) && $user->category_type == 10){
                    $this->ci->session->set_userdata(array(
                            'user_id'        => ($user->id),
                            'username'      => ($user->admin_username),
                            'email'          => ($login),
                            'status'         => ($user->activated == 1 ? STATUS_ACTIVATED : STATUS_NOT_ACTIVATED),
                            'cluster_master' => ((bool)($user->is_master == 1)),
                            'cluster_slave'  => ((bool)($user->is_addon == 1)),
                            'cluster_role'  => ($user->branch_role_id),
                            'access_role'          => 'eo'
                        ));

                        return TRUE;


                }else{
                     $this->error = 'auth_not_admn_clstr';
                }
        
                
            }
        }
        return FALSE;
    }

    

    /**
     * Logout user from the site
     *
     * @return  void
     */
    function logout_admin()
    {

        


        $this->delete_autologin();

        // See http://codeigniter.com/forums/viewreply/662369/ as the reason for the next line

        $this->ci->session->set_userdata(array(
            'user_id'=>'',
            'email'=>'',
            'status'=>'',
            'cluster_master'=>'',
            'cluster_slave'=>'',
            'cluster_role' => '',
            'access_role' => ''

        ));

        $this->ci->session->sess_destroy();
    }

    /**
     * Check if user logged in. Also test if user is activated or not.
     *
     * @param   bool
     * @return  bool
     */
    function is_logged_in_admin($activated = TRUE)
    {
        return $this->ci->session->userdata('status') === ($activated ? STATUS_ACTIVATED : STATUS_NOT_ACTIVATED);
    }

    /**
     * Get user_id
     *
     * @return  string
     */
    function get_user_id_admin()
    {
        return $this->ci->session->userdata('user_id');
    }


    /**
     * Get access_role
     *
     * @return  string
     */
    function get_admin_access_role()
    {
        return $this->ci->session->userdata('access_role');
    }

    


    /**
     * Get email
     *
     * @return  string
     */
    function get_email_admin()
    {
        return $this->ci->session->userdata('email');
    }

    /**
     * Get cluster role
     *
     * @return  string
     */
    function get_cluster_role_admin()
    {
        return $this->ci->session->userdata('cluster_role');
    }

    /**
     * Get is Master
     *
     * @return  string
     */
    function is_master_admin()
    {
        return $this->ci->session->userdata('cluster_master');
    }

    /**
     * Get is Slave
     *
     * @return  string
     */
    function is_slave_admin()
    {
        return $this->ci->session->userdata('cluster_slave');
    }

    /**
     * Get error message.
     * Can be invoked after any failed operation such as login or register.
     *
     * @return  string
     */
    function get_error_message()
    {
        return $this->error;
    }

    /**
     * Save data for user's autologin
     *
     * @param   int
     * @return  bool
     */
    private function create_autologin($user_id)
    {
        $this->ci->load->helper('cookie');
        $key = substr(md5(uniqid(rand().get_cookie($this->ci->config->item('sess_cookie_name')))), 0, 16);

        $this->ci->load->model('tank_auth/user_autologin');
        $this->ci->user_autologin->purge($user_id);

        if ($this->ci->user_autologin->set($user_id, md5($key))) {
            set_cookie(array(
                'name'      => $this->ci->config->item('autologin_cookie_name', 'tank_auth'),
                'value'     => serialize(array('user_id' => $user_id, 'key' => $key)),
                'expire'    => $this->ci->config->item('autologin_cookie_life', 'tank_auth'),
            ));
            return TRUE;
        }
        return FALSE;
    }

    /**
     * Clear user's autologin data
     *
     * @return  void
     */
    private function delete_autologin()
    {
        $this->ci->load->helper('cookie');
        if ($cookie = get_cookie($this->ci->config->item('autologin_cookie_name', 'tank_auth'), TRUE)) {

            $data = unserialize($cookie);

            $this->ci->load->model('tank_auth/user_autologin');
            $this->ci->user_autologin->delete($data['user_id'], md5($data['key']));

            delete_cookie($this->ci->config->item('autologin_cookie_name', 'tank_auth'));
        }
    }

    /**
     * Check if login attempts exceeded max login attempts (specified in config)
     *
     * @param   string
     * @return  bool
     */
    function is_max_login_attempts_exceeded($login)
    {
        if ($this->ci->config->item('login_count_attempts', 'tank_auth')) {
            $this->ci->load->model('tank_auth/login_attempts');
            return $this->ci->login_attempts->get_attempts_num($this->ci->input->ip_address(), $login)
            >= $this->ci->config->item('login_max_attempts', 'tank_auth');
        }
        return FALSE;
    }

    /**
     * Increase number of attempts for given IP-address and login
     * (if attempts to login is being counted)
     *
     * @param   string
     * @return  void
     */
    private function increase_login_attempt($login)
    {
        if ($this->ci->config->item('login_count_attempts', 'tank_auth')) {
            if (!$this->is_max_login_attempts_exceeded($login)) {
                $this->ci->load->model('tank_auth/login_attempts');
                $this->ci->login_attempts->increase_attempt($this->ci->input->ip_address(), $login);
            }
        }
    }

    /**
     * Clear all attempt records for given IP-address and login
     * (if attempts to login is being counted)
     *
     * @param   string
     * @return  void
     */
    private function clear_login_attempts($login)
    {
        if ($this->ci->config->item('login_count_attempts', 'tank_auth')) {
            $this->ci->load->model('tank_auth/login_attempts');
            $this->ci->login_attempts->clear_attempts(
                $this->ci->input->ip_address(),
                $login,
                $this->ci->config->item('login_attempt_expire', 'tank_auth'));
        }
    }
}

/* End of file Tank_auth.php */
/* Location: ./application/libraries/Tank_auth.php */
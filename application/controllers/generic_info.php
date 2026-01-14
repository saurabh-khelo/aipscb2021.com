<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Generic_info extends CI_Controller{
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function __construct(){
        parent::__construct();
        $this->load->library('tank_auth');

        if (strpos($this->input->server('REQUEST_URI'), 'generic_info')){
            $this->input->is_ajax_request() ? $this->__exit_json() : show_404();
        }
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
// HELPER(S)
// --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function __exit_json($status='error',$msg='Invalid request!',$data=array()){
        if (is_array($status)){
            exit(json_encode($status));
        } else if (is_string($status)){
            exit(json_encode(array('status'=>$status,'msg'=>$msg,'data'=>$data)));
        } else {
            exit(json_encode(array('status'=>'error','msg'=>'Invalid request!','data'=>array())));
        }
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function index(){
        $this->input->is_ajax_request() ? $this->__exit_json() : $this->_index_sync();
    }
    function user_details(){
        $this->input->is_ajax_request() ? $this->_user_details_async() : show_404();
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function _user_details_async(){
        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $this->__exit_json('logout',"Session expired!\nPlease Login");
        }

        $user = $this->input->post('param1',true);

        $this->load->library('form_validation',null,'fv');
        $this->load->model('admin_acitivities_model');

        if ( ! ($user && $this->fv->required($user))) {
            $this->__exit_json('error','User details not available.');
        }

        if ( ! $this->fv->is_natural_no_zero($user)) {
            if ($user == 'aipscb') {
                $data = array();
                $data[0] = '';
                $data[1] = 'AIPSCB';
                $data[2] = NULL;
                $data[3] = NULL;
                $data[4] = NULL;
                $data[5] = base_url('assets/feedback/img/aipscb.png');
                $data[6] = NULL;
                $data[7] = NULL;
                $data[8] = NULL;
                $this->__exit_json('success','Details found.',$data);
            } else if ($user == 'ktspl') {
                $data = array();
                $data[0] = '';
                $data[1] = 'Tech Support';
                $data[2] = NULL;
                $data[3] = NULL;
                $data[4] = NULL;
                $data[5] = base_url('assets/feedback/img/ktspl.png');
                $data[6] = NULL;
                $data[7] = NULL;
                $data[8] = NULL;
                $this->__exit_json('success','Details found.',$data);
            } else {
                $this->__exit_json('error','User details not available.');
            }
        }

        $data = array();

        $data[0] = allsport_email($user);

        if ($data[0] == '') {
            $this->__exit_json('error','User details not available.');
        }

        $data[1] = allsport_profile_name($user);
        $data[2] = allsport_profile_dob($user);
        $data[3] = allsport_profile_gender($user);
        $data[4] = allsport_contact_number($user);
        $data[5] = allsport_profile_image($user);
        $data[6] = allsport_public_page_url($user);

        if (strtotime($data[2])) {
            $data[2] = date('d M Y',strtotime($data[2]));
        }

        $venues_list = $this->admin_acitivities_model->get_player_my_parent_in_cluster_only($user,ch_cluster_id());
        $venues = array_key_exists($user,$venues_list) ? $venues_list[$user] : '';

        $data[7] = $venues;
        $data[8] = imw_display_image($user);

        $this->__exit_json('success','Details found.',$data);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
}

/* End of file generic_info.php */
/* Location: ./application/controllers/generic_info.php */
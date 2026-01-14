<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Cluster_event_model extends CI_model {
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    private $date_Ymd_his = 'Y-m-d H:i:s';
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function event_data($event_id)
    {
        if (!is_integer($event_id))
        {
            $event_id = (int) $event_id;
        }

        $data = $this->db->get_where('aipscb_19_events',array('event_id'=>$event_id),1);

        return $data->num_rows() == 1
        ? $data->row()
        : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function mail_sent_to_scpo_for_event($event_id,$user_id)
    {
        if (!is_integer($event_id))
        {
            $event_id = (int) $event_id;
        }
        if (!is_integer($user_id))
        {
            $event_id = (int) $user_id;
        }

        $whr = array(
            'event_id'=>$event_id,
            'user_id'=>$user_id,
            'mail_sent'=>'1'
        );

        $data = $this->db->select('1',false)->get_where('aipscb_19_registered_state_cpo',$whr,1);

        return ($data->num_rows() == 1);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function scpo_data_in_event($event_id,$user_id)
    {
        if (!is_integer($event_id))
        {
            $event_id = (int) $event_id;
        }
        if (!is_integer($user_id))
        {
            $user_id = (int) $user_id;
        }

        $whr = array(
            'event_id'=>$event_id,
            'user_id'=>$user_id
        );

        $data = $this->db->get_where('aipscb_19_registered_state_cpo',$whr,1);

        return $data->num_rows() == 1
        ? $data->row()
        : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function scpo_profile_name($user_id)
    {
        if (!is_integer($user_id))
        {
            $user_id = (int) $user_id;
        }
        $whr = array(
            'user_id'=>$user_id
        );

        $data = $this->db->select('inst_name')->get_where('institution_profile',$whr,1);

        return $data->num_rows() == 1
        ? $data->row('inst_name')
        : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function state_cpo_name_and_event_slug($user_id,$event_id)
    {
        $list = array('','');

        $state_cpo_name = $this->db->select('state_cpo_name')->get_where('aipscb_state_cpo_list',array('user_id'=>$user_id),1);

        if ($state_cpo_name->num_rows() == 1)
        {
            $list[0] = $state_cpo_name->row('state_cpo_name');
        }

        $event_slug = $this->db->select('event_slug')->get_where('aipscb_19_events',array('event_id'=>$event_id),1);

        if ($event_slug->num_rows() == 1)
        {
            $list[1] = $event_slug->row('event_slug');
        }

        return $list;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_event_slug($event_id)
    {
        if (!is_integer($event_id))
        {
            $event_id = (int) $event_id;
        }

        $data = $this->db->select('event_slug')->get_where('aipscb_19_events',array('event_id'=>$event_id),1);

        return $data->num_rows() == 1 ? $data->row('event_slug') : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_if_event_associated_with_eo($event_id,$user_id)
    {
        $sql = " SELECT 1 FROM aipscb_19_events WHERE event_id = '".$event_id."' AND event_asgn_org = '".$user_id."' ";
        $obj = $this->db->query($sql);
        return $obj->num_rows() == 1 ? true : false;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_if_user_id_is_listed_scpo($user_id)
    {
        $sql = " SELECT 1 FROM aipscb_state_cpo_list WHERE user_id = '".$user_id."' AND is_active = 1 ";
        $obj = $this->db->query($sql);
        return $obj->num_rows() == 1 ? true : false;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
}

/*End of file admin_acitivities_model.php*/
/*Location: ./application/models/admin_acitivities_model.php*/
<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('fh_get_user_type_and_id'))
{
    function fh_get_user_type_and_id()
    {
        $CI = & get_instance();

        if ($CI->tank_auth->is_logged_in_admin()) {
            if ($CI->tank_auth->get_admin_access_role() == 'mas') {
                return array('aipscb',NULL);
            } else if ($CI->tank_auth->get_admin_access_role() == 'eo') {
                return array('evt_mng',$CI->tank_auth->get_user_id_admin());
            }
        } else {
            return array(NULL,NULL);
        }
    }
}

/*if ( ! function_exists('fh_get_my_feedback_role'))
{
    function fh_get_my_feedback_role()
    {
        list($role,$role_id) = fh_get_user_type_and_id();
        return $role;
    }
}*/

if ( ! function_exists('fh_get_assignto_db_name'))
{
    function fh_get_assignto_db_name($type=false)
    {
        $loop = array();
        $CI = & get_instance();

        if ($type) {
            $CI->db->where('type',$type);
        }

        $CI->db->select('db_name,name');
        $obj = $CI->db->get('ref_feedback_assignto');

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $result) {
                $loop[$result->db_name] = $result->name;
            }
        }

        return $loop;
    }
}

if ( ! function_exists('fh_get_feedback_name_db_view'))
{
    function fh_get_feedback_name_db_view()
    {
        $loop = array();
        $CI = & get_instance();

        $CI->db->select('feedback_name_db, feedback_name_view');
        $obj = $CI->db->get('ref_feedback_master');

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $result) {
                $loop[$result->feedback_name_db] = $result->feedback_name_view;
            }
        }

        return $loop;
    }
}

if ( ! function_exists('fh_get_general_assignto'))
{
    function fh_get_general_assignto($key_only=false)
    {
        $loop = array();
        $CI = & get_instance();

        $CI->db->select($key_only ? 'db_name' : 'db_name,name');
        $CI->db->where('assigned','General');
        $obj = $CI->db->get('ref_feedback_assignto');

        if ($obj->num_rows() > 0) {
            if ($key_only) {
                foreach ($obj->result() as $result) {
                    $loop[] = $result->db_name;
                }
            } else {
                foreach ($obj->result() as $result) {
                    $loop[$result->db_name] = $result->name;
                }
            }
        }

        return $loop;
    }
}

if ( ! function_exists('fh_get_catg_assignto'))
{
    function fh_get_catg_assignto($category=false)
    {
        $CI = & get_instance();

        $sql = ' SELECT a.name ';
        $sql .= ' FROM ref_feedback_assignto a ';
        $sql .= ' WHERE a.assigned = "'.$category.'" ';

        $obj = $CI->db->query($sql);

        if ($obj->num_rows() == 1) {
            return $obj->row('name');
        }

        return NULL;
    }
}

if ( ! function_exists('event_name'))
{
    function event_name($event_id)
    {
        $CI = & get_instance();

        $wh = array('event_id'=>$event_id);
        $obj = $CI->db->select('event_name')->get_where('aipscb_19_events',$wh,1);

        return ($obj->num_rows() == 1)
        ? $obj->row('event_name') : false;
    }
}

/* End of file feedback_helper.php */
/* Location: ./application/helpers/feedback_helper.php */
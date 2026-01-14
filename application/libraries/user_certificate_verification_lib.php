<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * COPIED EXACTLY (99%) FROM MANOMAYA
 * 
 * Sports Certifications - Verification
 *
 * It operates the following tables:
 *
 */
class User_certificate_verification_lib
{
    /**
     * Messages for Inheritor
     * @var string
     */

    public $msg = '';

    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->model(array('admin_acitivities_model','user_certificate_verification_model'));
    }

    /* ============*============*============*============*============*============ */

    /**
     * Check if User needs to undergo
     * Verification Process
     * @return boolean
     */

    function verification_required()
    {
        return ($this->ci->tank_auth->get_user_sub_category_type() == 1);
    }

    /**
     * List of Player's Parent's Cluster Names
     * @param  integer $player_id
     * @return mixed
     */

    function get_vefiriers_list($player_id=0,$cluster_id=0)
    {
        return $this->ci->user_certificate_verification_model->get_vefiriers_list($player_id,$cluster_id);
    }

    /**
     * Send Notification of verification to Verifiers
     * @param  integer $object_id    {Certificate ID or Award ID}
     * @param  integer $player_id
     * @param  integer $cluster_id
     * @return mixed
     */

    function notify_verifiers($object_id=0,$player_id=0,$cluster_id=0,$object_type='')
    {
        if (!($object_type=='certificate'||$object_type=='award')) {
            return;
        }

        if (is_null($my_parents = $this->ci->user_certificate_verification_model->get_player_my_parent_in_cluster($player_id,$cluster_id)))
        {
            return;
        }

        $child_parent_branches = $this->ci->user_certificate_verification_model->get_child_parent_branches($cluster_id);

        if (count($child_parent_branches)==0)
        {
            return;
        }

        $ancestors_branches = array();
        $ancestors_userid = array();

        foreach ($my_parents as $my_parent)
        {
            if (!in_array($my_parent->memberlist_parent_id,$ancestors_userid))
            {
                $ancestors_userid[] = $my_parent->memberlist_parent_id;
            }

            $this->_collect_Parent($ancestors_branches,$my_parent->branch_id,$child_parent_branches);
        }

        $ancestors = $this->ci->user_certificate_verification_model->get_userid_by_cluster_branches($ancestors_branches,$cluster_id);

        $parent_chain   = array_merge($ancestors,$ancestors_userid);
        $recipient_user = implode(',', $parent_chain);
        $recipient_user = trim($recipient_user,',');

        if (strlen($recipient_user)==0)
        {
            return;
        }

        $sender_name = allsport_profile_name($player_id);

        $notification = array(
            'sender_user_id'     => $player_id,
            'entry_by_user_type' => 'admin_aipscb',
            'recipient_user'     => $recipient_user,
            'object_id'          => $object_id
        );

        if ($object_type=='certificate') {
            $notification['msg_title']   = ('You have a new request to verify the Sports Certificate').($sender_name?(' of '.$sender_name):'');
            $notification['object_type'] = 'certificate_verification';
        } else if ($object_type=='award') {
            $notification['msg_title']   = ('You have a new request to verify the Award & Accolades').($sender_name?(' of '.$sender_name):'');
            $notification['object_type'] = 'award_verification';
        }

        $this->ci->user_certificate_verification_model->notify($notification);
    }

    /**
     * Recursively find and collect the value of parameter in a given array
     * and then repeat if the value has a value in the given array
     * 
     * @param  array   &$x
     * @param  integer $key
     * @param  array   $value
     * @return void
     */

    function _collect_Parent(&$x,$key,$value)
    {
        if (array_key_exists($key,$value))
        {
            $y = $value[$key];

            if (!in_array($y, $x))
            {
                $x[] = $y;
            }

            $this->_collect_Parent($x,$y,$value);
        }
    }

    /* ============*============*============*============*============*============ */

    /**
     * @param  integer $object_id    {Certificate ID or Award ID}
     * @param  string  $object_type  {Certificate or Award}
     */

    function is_modifiable($object_id,$object_type)
    {
        if ($this->verification_required())
        {
            if ($object_type=='certificate')
            {
                $verified = $this->ci->admin_acitivities_model->get_certificate_data($object_id,'verified');
            }
            else if ($object_type=='award')
            {
                $verified = $this->ci->admin_acitivities_model->get_award_data($object_id,'verified');
            }
            else
            {
                $verified = NULL;
            }

            if (!is_null($verified))
            {
                if ($verified->verified == 1)
                {
                    $this->msg = 'Please cancel verification request to update details.';
                    return false;
                }
                else if ($verified->verified == 2)
                {
                    if ($object_type=='certificate')
                    {
                        $this->msg = 'Certificate is verified, cannot be updated or deleted.';
                    }
                    else if ($object_type=='award')
                    {
                        $this->msg = 'Award is verified, cannot be updated or deleted.';
                    }
                    else
                    {
                        $this->msg = 'Verified already, cannot be updated or deleted.';
                    }
                    return false;
                }
            }
        }
        return true;
    }

    /* ============*============*============*============*============*============ */

    function get_cluster_name($cluster_id)
    {
        return $this->ci->user_certificate_verification_model->get_cluster_name($cluster_id);
    }

    /* ============*============*============*============*============*============ */
}
/* End of file */
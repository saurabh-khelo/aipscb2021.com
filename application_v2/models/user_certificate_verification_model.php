<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * COPIED EXACTLY (99%) FROM MANOMAYA
 * 
 * Sports Certifications - Verification
 *
 * It operates the following tables:
 *
 * - user_certificate_section
 * - cluster_main
 * - cluster_branch_main
 * - userclass_members_list
 */
class User_certificate_verification_model extends CI_Model
{
    private $tbl_certificate = 'user_certificate_section';
    private $tbl_cls_main    = 'cluster_main';
    private $tbl_cls_bmain   = 'cluster_branch_main';
    private $tbl_cls_r_list  = 'cluster_str_role_list';
    private $tbl_cls_brel    = 'cluster_branch_rel';
    private $tbl_ucls_mlist  = 'userclass_members_list';
    private $tbl_web_notf    = 'web_notification';
    function __construct()
    {
        parent::__construct();
    }
    /**
     * List of Player's Parent's Cluster Names
     * @param  integer $player_id
     * @param  integer $cluster_id
     * @return mixed
     */
    function get_vefiriers_list($player_id=0,$cluster_id=0)
    {
        if ($cluster_id>0) {
            $wh_cluster_id = ' AND CAST(cluster_id AS CHAR) = "'.$cluster_id.'"';
        } else {
            $wh_cluster_id = '';
        }

        $q_users = 
        "SELECT t2.cluster_id,t1.cluster_name FROM ".$this->tbl_cls_main." t1 
        INNER JOIN ( 
            SELECT DISTINCT b.cluster_id 
            FROM ".$this->tbl_ucls_mlist." a 
            INNER JOIN (SELECT cluster_id, branch_user_id FROM ".$this->tbl_cls_bmain." WHERE CAST(is_activated AS CHAR) = '1' ".$wh_cluster_id.") b ON a.memberlist_parent_id = b.branch_user_id 
            WHERE a.classrel_id = '1' AND CAST(a.memberlist_child_id AS CHAR) = '".$player_id."' 
        ) t2 ON t1.cluster_id = t2.cluster_id ";
        $o_users = $this->db->query($q_users);

        return $o_users->num_rows()>0 ? $o_users->result() : NULL;
    }
    /**
     * Get My-Parent in Cluster
     * @param  integer $player_id
     * @param  integer $cluster_id
     * @return object
     */
    function get_player_my_parent_in_cluster($player_id=0,$cluster_id=0)
    {
        $q_parent = 
        "SELECT memberlist_parent_id,branch_id FROM ".$this->tbl_ucls_mlist." a 
        INNER JOIN (SELECT branch_user_id,branch_id 
            FROM ".$this->tbl_cls_bmain." 
            WHERE cluster_id = '".$cluster_id."' AND is_activated = '1') b ON a.memberlist_parent_id = b.branch_user_id 
        WHERE a.classrel_id = '1' AND a.memberlist_child_id = '".$player_id."'";
        $o_parent = $this->db->query($q_parent);

        return $o_parent->num_rows()>0 ? $o_parent->result() : NULL;
    }
    function get_child_parent_branches($cluster_id=0)
    {
        $x = array();
        $q_roles = 
        "SELECT child_branch_id,master_branch_id 
        FROM ".$this->tbl_cls_brel." 
        WHERE cluster_id = '".$cluster_id."'";
        $o_roles = $this->db->query($q_roles);

        if ($o_roles->num_rows()>0) {
            foreach ($o_roles->result() as $result) {
                $x[$result->child_branch_id] = $result->master_branch_id;
            }
        }

        return $x;
    }
    function get_userid_by_cluster_branches($ancestors_branches,$cluster_id)
    {
        $x = array();

        if (!is_array($ancestors_branches) || count($ancestors_branches) == 0) {
            return $x;
        }

        $this->db->where('is_activated',1);
        $this->db->where('cluster_id',$cluster_id);
        $this->db->where_in('branch_id',$ancestors_branches);
        $this->db->select('branch_user_id');
        $uids = $this->db->get($this->tbl_cls_bmain);

        if ($uids->num_rows()>0) {
            foreach ($uids->result() as $result) {
                if (!in_array($result->branch_user_id,$x)) {
                    $x[] = $result->branch_user_id;
                }
            }
        }

        return $x;
    }
    /**
     * 
     */
    function notify($data)
    {
        $this->db->insert($this->tbl_web_notf,$data);
    }
    /**
     * 
     */
    function get_cluster_name($cluster_id)
    {
        $Cluster = $this->db->select('cluster_name')->get_where($this->tbl_cls_main,array('cluster_id'=>$cluster_id),1);
        return $Cluster->num_rows() == 1 ? $Cluster->row('cluster_name') : NULL;
    }
}
/* End of file */
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Cluster_lib
{
    function __construct()
    {
        $this->ci =& get_instance();
    }

    /**
     * Recursive
     */

    function get_branch_child($cluster_id,$master_branch,$name_list,$lookup=false){
        $roles = array();
        $sql = 'SELECT child_branch_id FROM cluster_branch_rel WHERE cluster_id = '.$cluster_id.' AND master_branch_id = '.$master_branch;
        $child = $this->ci->db->query($sql);

        if (isset($name_list[$master_branch]))
        {
            $name = $name_list[$master_branch][0];
            $user_id = $name_list[$master_branch][1];
        }
        else
        {
            $name = 'N/A';
            $user_id = 0;
        }

        $data = array('id'=>$master_branch, 'user_id'=>$user_id, 'text'=>$name);

        if ($child->num_rows() > 0)
        {
            $children = array();

            foreach ($child->result() as $result)
            {
                $role_child = $this->get_branch_child($cluster_id,$result->child_branch_id,$name_list,true);
                $children[] = $role_child;
            }

            $data['children'] = $children;
        }

        if ($lookup)
        {
            return $data;
        }

        $roles[] = $data;

        return $roles;
    }

    /**
     * Version 2
     * will include cluster child
     * where State/CPO has active status
     */

    function get_branch_child_v2($cluster_id,$master_branch,$name_list,$lookup=false){
        $roles = array();
        $sql = "SELECT c.child_branch_id FROM aipscb_state_cpo_list a 
        INNER JOIN (SELECT branch_id, branch_user_id FROM cluster_branch_main WHERE cluster_id = '".$cluster_id."' AND is_activated = '1') b ON a.user_id = b.branch_user_id 
        INNER JOIN (SELECT child_branch_id FROM cluster_branch_rel WHERE cluster_id = '".$cluster_id."' AND master_branch_id = '".$master_branch."') c ON c.child_branch_id = b.branch_id 
        WHERE a.is_active = '1' ";
        $child = $this->ci->db->query($sql);

        if (isset($name_list[$master_branch]))
        {
            $name = $name_list[$master_branch][0];
            $user_id = $name_list[$master_branch][1];
        }
        else
        {
            $name = 'N/A';
            $user_id = 0;
        }

        $data = array('id'=>$master_branch, 'user_id'=>$user_id, 'text'=>$name);

        if ($child->num_rows() > 0)
        {
            $children = array();

            foreach ($child->result() as $result)
            {
                $role_child = $this->get_branch_child_v2($cluster_id,$result->child_branch_id,$name_list,true);
                $children[] = $role_child;
            }

            $data['children'] = $children;
        }

        if ($lookup)
        {
            return $data;
        }

        $roles[] = $data;

        return $roles;
    }

    function get_user_id_collection(&$basket,$tree,$child_only=false){
        if ($child_only) {
            foreach ($tree as $node) {
                if (array_key_exists('children',$node)) {
                    foreach ($node['children'] as $child) {
                        $plant = array($child);
                        $this->get_user_id_collection($basket,$plant,$child_only);
                    }
                } else {
                    if (array_key_exists('user_id',$node)) {
                        $basket[] = $node['user_id'];
                    }
                }
            }
        } else {
            foreach ($tree as $node) {
                if (array_key_exists('user_id',$node)) {
                    $basket[] = $node['user_id'];
                }
                if (array_key_exists('children',$node)) {
                    foreach ($node['children'] as $child) {
                        $plant = array($child);
                        $this->get_user_id_collection($basket,$plant,$child_only);
                    }
                }
            }
        }
    }

    /**
     * Recursive Leechers
     */

    function descendants($user_id=null,$cluster_id){
        $sql  = 'SELECT branch_role_id, branch_id FROM cluster_branch_main ';
        $sql .= 'WHERE is_activated = 1 AND cluster_id = '.$cluster_id.' AND branch_user_id = '.$user_id;

        $sql  = 'SELECT branch_role_id, branch_id FROM aipscb_state_cpo_list a ';
        $sql .= 'INNER JOIN (SELECT branch_user_id, branch_role_id, branch_id FROM cluster_branch_main ';
        $sql .= 'WHERE is_activated = 1 AND cluster_id = '.$cluster_id.' AND branch_user_id = '.$user_id;
        $sql .= ') b ON b.branch_user_id = a.user_id ';
        $sql .= 'WHERE a.is_active = 1';


        $branch_role    = $this->ci->db->query($sql);
        $branch_role_id = $branch_role->row('branch_role_id');
        $branch_id      = $branch_role->row('branch_id');


/*
  SELECT branch_user_id, branch_role_id, branch_id FROM cluster_branch_main c INNER JOIN users u ON c.branch_user_id = u.id ';
        $sql .= 'WHERE u.category_type = 38 AND is_activated = 1 AND cluster_id = '.$cluster_id.' AND branch_user_id = '.$user_id;

        */



        $sql  = 'SELECT branch_id, user_id, inst_name FROM institution_profile a ';
        $sql .= 'INNER JOIN (SELECT branch_user_id, branch_id FROM cluster_branch_main  c INNER JOIN users u ON c.branch_user_id = u.id  ';
        $sql .= 'WHERE u.`category_type`=14 AND is_activated = 1 AND cluster_id = '.$cluster_id.') b ON a.user_id = b.branch_user_id';

       
        $names = $this->ci->db->query($sql);
        $user_names = array();

        foreach ($names->result() as $result)
        {
            $user_names[$result->branch_id] = array($result->inst_name,$result->user_id);
        }

        $children_output = $this->get_branch_child_v2($cluster_id,$branch_id,$user_names);
        if (array_key_exists('children',$children_output[0]))
        {
            if (array_key_exists($branch_id, $user_names))
            {
                $branch_name = $user_names[$branch_id][0];
                $user_id = $user_names[$branch_id][1];
            }
            else
            {
                $branch_name = 'N/A';
                $user_id = 0;
            }
            $tree = array(
                array(
                    'id' => $branch_id,
                    'user_id' => $user_id,
                    'text' => $branch_name,
                    'children' => $children_output[0]['children']
                )
            );
            $selected = array();
        }
        else
        {
            $tree = array($children_output[0]);
            $selected = array($user_id);
        }

        $data = array();
        $data['self'] = $tree;
        $data['branches'] = $selected;

        return $data;
    }

    function descendants_assoc($user_id=null){
        $descendants = $this->descendants($user_id);
        $pot = array();

        $this->get_user_id_collection($pot,$descendants['self']);

        $parcel = array(
            'tree' => $descendants,
            'array' => $pot,
            'string' => ''
        );

        foreach ($pot as $number) {
            if ($parcel['string'] == '') {
                $parcel['string'] = $number;
            } else {
                $parcel['string'] .= ',' . $number;
            }
        }

        return $parcel;
    }
}

<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Admin_acitivities_model extends CI_model {
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    private $tbl_sport      = 'ref_sports_activity_name';
    private $tbl_event      = 'aipscb_19_events';
    private $tbl_cls_bmain  = 'cluster_branch_main';
    private $tbl_cls_brel   = 'cluster_branch_rel';
    private $tbl_cls_rlist  = 'cluster_role_list';
    private $tbl_my_stud    = 'userclass_members_list';
    private $tbl_prf_indv   = 'individual_profile';
    private $tbl_prf_inst   = 'institution_profile';
    private $tbl_prf_plyr   = 'player_profile';
    private $tbl_users      = 'users';
    private $tbl_tm_main    = 'tournament_main';
    private $tbl_certif     = 'user_certificate_section';
    private $tbl_award      = 'user_award_section';
    private $tbl_notf_w     = 'web_notification';
    private $tbl_showcased  = 'aipscb_intern_medal_winers';

    private $table1 = 'aipscb_player';
    private $table2 = 'aipscb_state_cpo_list';
    private $table3 = 'aipscb_registered_players';
    private $table4 = 'aipscb_registered_state_cpo';
    private $table5 = 'aipscb_notification';
    private $table6 = 'aipscb_press_release';
    private $table7 = 'aipscb_19_registered_state_cpo';
    private $table8 = 'aipscb_19_player_list';
    private $table9 = 'aipscb_19_dutymeet_dog_squad';

    private $date_Ymd_his = 'Y-m-d H:i:s';
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_sport_list(){
        $x = array();
        $sport = $this->db->query('SELECT sport_id,sport_view_name FROM '.$this->tbl_sport);
        if ($sport->num_rows()>0){
            foreach($sport->result() as $result){
                $x[$result->sport_id] = $result->sport_view_name;
            }
        }
        return $x;
    }
    
   
    
    
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_cluster_user($seprtr=','){
        $x = array(
            'array'  => array(),
            'string' => ''
        );
        $slaves = $this->db->query('SELECT branch_user_id FROM '.$this->tbl_cls_bmain.' WHERE cluster_id = '.ch_cluster_id().' AND is_activated = 1');
        if ($slaves->num_rows()>0){
            foreach($slaves->result() as $result){
                $x['array'][] = $result->branch_user_id;
            }
            $x['string'] = implode($seprtr, $x['array']);
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_slaves($seprtr=','){
        $x = array(
            'array'  => array(),
            'string' => ''
        );
        $slaves = $this->db->query('SELECT branch_user_id FROM '.$this->tbl_cls_bmain.' WHERE cluster_id = '.ch_cluster_id().' AND is_activated = 1 AND is_master = 0 AND is_addon = 1');
        if ($slaves->num_rows()>0){
            foreach($slaves->result() as $result){
                $x['array'][] = $result->branch_user_id;
            }
            $x['string'] = implode($seprtr, $x['array']);
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_students($owner,$separator = ',',$exclude_imw=false){
        $x = array('o'=>array(),'o1'=>'','s'=>array(),'s1'=>'','os'=>array(),'so'=>array(),'recordsTotal'=>0,'recordsFiltered'=>0);

        /* ******* */
        /* Filter  */
        /* ******* */

        $sprt = (int)$this->input->post('sport');
        if ($sprt>0) {
            $_join_sport = ' INNER JOIN (SELECT user_id FROM '.$this->tbl_prf_plyr.' WHERE my_sports REGEXP "[[:<:]]('.$sprt.')[[:>:]]") b ON a.memberlist_child_id = b.user_id ';
        } else {
            $_join_sport = '';
        }

        $scpo = $this->input->post('scpo');

        if ($this->tank_auth->is_master_admin() && is_array($scpo) && count($scpo) > 0) {
            $o = '';
            foreach ($scpo as $spk => $spv) {
                $o .= $spv.',';
            }
            $o = trim($o,',');
            if (strlen($o)>0) {
                $owner = $o;
            }
        }

        $p_name = (string)$this->input->post('name');
        $p_name = trim(strip_tags($p_name));
        if (strlen($p_name)>0) {
            $apply_name = true;
            $n = '';
            foreach (explode(' ', $p_name) as $part) {
                if (strlen($part)>0) {
                    if ($n == '') {
                        $n = '(first_name LIKE "%'.$part.'%" OR middle_name LIKE "%'.$part.'%" OR last_name LIKE "%'.$part.'%")';
                    } else {
                        $n .= ' OR (first_name LIKE "%'.$part.'%" OR middle_name LIKE "%'.$part.'%" OR last_name LIKE "%'.$part.'%")';
                    }
                }
            }
            $p_name = '('.$n.')';
        } else {
            $apply_name = false;
        }

        $gndr = (string)$this->input->post('gender');
        if ($gndr=='m') {
            $_join_gender = ($apply_name)
            ? ' INNER JOIN (SELECT user_id FROM '.$this->tbl_prf_indv.' WHERE gender = "1" AND '.$p_name.') c ON a.memberlist_child_id = c.user_id ' 
            : ' INNER JOIN (SELECT user_id FROM '.$this->tbl_prf_indv.' WHERE gender = "1") c ON a.memberlist_child_id = c.user_id ';
        } else if ($gndr=='f') {
            $_join_gender = ($apply_name)
            ? ' INNER JOIN (SELECT user_id FROM '.$this->tbl_prf_indv.' WHERE gender = "2" AND '.$p_name.') c ON a.memberlist_child_id = c.user_id ' 
            : ' INNER JOIN (SELECT user_id FROM '.$this->tbl_prf_indv.' WHERE gender = "2") c ON a.memberlist_child_id = c.user_id ';
        } else {
            $_join_gender = ($apply_name) ? ' INNER JOIN (SELECT user_id FROM '.$this->tbl_prf_indv.' WHERE '.$p_name.') c ON a.memberlist_child_id = c.user_id ' : '';
        }

        if ($exclude_imw) {
            $_join_other = 'LEFT JOIN (SELECT user_id FROM '.$this->tbl_showcased.') e ON a.memberlist_child_id = e.user_id ';
            $_wh_other = ' AND e.user_id IS NULL ';
        }else{
            $_join_other = '';
            $_wh_other = '';
        }

        $q_count  = 'SELECT "1" FROM '.$this->tbl_my_stud.' a ';
        $q_count .= $_join_sport . $_join_gender . $_join_other;
        $q_count .= 'WHERE a.classrel_id = 1 AND a.memberlist_parent_id IN ('.$owner.') '.$_wh_other.' GROUP BY a.memberlist_child_id';
        $students_count = $this->db->query($q_count);

        if ($students_count->num_rows() > 0) {
            /* ******* */
            /* Order   */
            /* ******* */

            $_Q_orderby_join = '';
            $_Q_orderby_ordr = '';

            if (isset($_POST['order'][0]['column']) && isset($_POST['order'][0]['dir'])) {
                $order_col = $_POST['order'][0]['column'];
                $order_dir = strtoupper($_POST['order'][0]['dir']);
                if ($order_dir === 'ASC' || $order_dir === 'DESC') {
                    /* Name */
                    if ($order_col == 1) {
                        if ($apply_name) {
                            $_Q_orderby_ordr = ' ORDER BY LOWER(c.first_name) '.$order_dir;
                        } else {
                            $_Q_orderby_join = ' INNER JOIN (SELECT user_id, first_name FROM '.$this->tbl_prf_indv.') d ON a.memberlist_child_id = d.user_id ';
                            $_Q_orderby_ordr = ' ORDER BY LOWER(d.first_name) '.$order_dir;
                        }
                    /* Email */
                    } else if ($order_col == 2) {
                        $_Q_orderby_join = ' INNER JOIN (SELECT id, email FROM '.$this->tbl_users.') d ON a.memberlist_child_id = d.id ';
                        $_Q_orderby_ordr = ' ORDER BY LOWER(d.email) '.$order_dir;
                    }
                }
            }

            if ($this->input->post('length',TRUE)){
                $_Q_limit  = ' LIMIT '.$this->input->post('length',TRUE);
                $_Q_offset = ' OFFSET '.$this->input->post('start',TRUE);
            }else{
                $_Q_limit  = '';
                $_Q_offset = '';
            }

            $q_all  = 'SELECT GROUP_CONCAT(DISTINCT a.memberlist_parent_id) as memberlist_parent_id,a.memberlist_child_id FROM '.$this->tbl_my_stud.' a ';
            $q_all .= $_join_sport . $_join_gender . $_join_other . $_Q_orderby_join;
            $q_all .= 'WHERE a.classrel_id = 1 AND a.memberlist_parent_id IN ('.$owner.') ' . $_wh_other;
            $q_all .= 'GROUP BY a.memberlist_child_id ';
            $q_all .= $_Q_orderby_ordr;
            $q_all .= $_Q_limit . $_Q_offset;

            $students_all = $this->db->query($q_all);

            if ($students_all->num_rows() > 0) {
                foreach ($students_all->result() as $studnet) {
                    if (!in_array($studnet->memberlist_parent_id,$x['o'])) {
                        $x['o'][]  = $studnet->memberlist_parent_id;
                    }
                    if (!in_array($studnet->memberlist_child_id,$x['s'])) {
                        $x['s'][]  = $studnet->memberlist_child_id;
                    }
                    /*$x['os'][$studnet->memberlist_parent_id][] = $studnet->memberlist_child_id;*/
                    $x['so'][$studnet->memberlist_child_id]  = $studnet->memberlist_parent_id;
                }
                $x['o1'] = trim(implode($separator, $x['o']),$separator);
                $x['s1'] = trim(implode($separator, $x['s']),$separator);

                $x['recordsFiltered'] = $students_count->num_rows();
                $x['recordsTotal']    = $students_all->num_rows();
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function name_indv($userid){
        $x = array();

        if (is_array($userid)) {
            $userid = trim(implode(',', $userid),',');
        }

        if (trim($userid)=='') {
            return $x;
        }

        $names = $this->db->query('SELECT user_id, first_name, middle_name, last_name FROM '.$this->tbl_prf_indv.' WHERE user_id IN ('.$userid.')');

        if ($names->num_rows()>0) {
            foreach ($names->result() as $name) {
                $y = $name->first_name;
                if (isset($name->middle_name)) {
                    $y .= ' '.$name->middle_name;
                }
                if (isset($name->last_name)) {
                    $y .= ' '.$name->last_name;
                }
                $x[$name->user_id] = $y;
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function name_gender_phone_indv($userid){
        if (is_array($userid)) {
            $userid = trim(implode(',', $userid),',');
        }
        $x = array();
        $names = $this->db->query('SELECT user_id, first_name, middle_name, last_name, gender, contact_no_1 FROM '.$this->tbl_prf_indv.' WHERE user_id IN ('.$userid.')');
        if ($names->num_rows()>0) {
            foreach ($names->result() as $name) {
                $y = $name->first_name;
                if (isset($name->middle_name)) {
                    $y .= ' '.$name->middle_name;
                }
                if (isset($name->last_name)) {
                    $y .= ' '.$name->last_name;
                }
                $x[$name->user_id]['n'] = trim($y);
                $x[$name->user_id]['g'] = $name->gender=='1'?'Male':'Female';
                $x[$name->user_id]['c'] = $name->contact_no_1;
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function name_inst($userid){
        $x = array();

        if (is_array($userid)) {
            $userid = trim(implode(',', $userid),',');
        }

        if (trim($userid)=='') {
            return $x;
        }

        $names = $this->db->query('SELECT user_id, inst_name FROM '.$this->tbl_prf_inst.' WHERE user_id IN ('.$userid.')');
        if ($names->num_rows()>0) {
            foreach ($names->result() as $name) {
                $x[$name->user_id] = $name->inst_name;
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function phone_indv($userid){
        $x = array();

        if (is_array($userid)) {
            $userid = trim(implode(',', $userid),',');
        }

        if (trim($userid)=='') {
            return $x;
        }

        $names = $this->db->query('SELECT user_id, contact_no_1 FROM '.$this->tbl_prf_indv.' WHERE user_id IN ('.$userid.')');

        if ($names->num_rows()>0) {
            foreach ($names->result() as $name) {
                $x[$name->user_id] = $name->contact_no_1;
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function phone_inst($userid){
        $x = array();

        if (is_array($userid)) {
            $userid = trim(implode(',', $userid),',');
        }

        if (trim($userid)=='') {
            return $x;
        }

        $names = $this->db->query('SELECT user_id, contact_no_1 FROM '.$this->tbl_prf_inst.' WHERE user_id IN ('.$userid.')');
        if ($names->num_rows()>0) {
            foreach ($names->result() as $name) {
                $x[$name->user_id] = $name->contact_no_1;
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function genders($userid,$text=true){
        $x = array();
        $names = $this->db->query('SELECT user_id, gender FROM '.$this->tbl_prf_indv.' WHERE user_id IN ('.$userid.')');
        if ($names->num_rows()>0) {
            if ($text) {
                foreach ($names->result() as $name) {
                    $x[$name->user_id] = $name->gender == 1 ? 'Male' : 'Female';
                }
            } else {
                foreach ($names->result() as $name) {
                    $x[$name->user_id] = $name->gender;
                }
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function emails($userid){
        $x = array();
        $names = $this->db->query('SELECT id, email FROM '.$this->tbl_users.' WHERE id IN ('.$userid.')');
        if ($names->num_rows()>0) {
            foreach ($names->result() as $name) {
                $x[$name->id] = $name->email;
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function emails_password($userid){
        $x = array();
        $names = $this->db->query('SELECT id, email, password FROM '.$this->tbl_users.' WHERE id IN ('.$userid.')');
        if ($names->num_rows()>0) {
            foreach ($names->result() as $name) {
                $x[$name->id] = array($name->email,$name->password);
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function my_sports($userid){
        $x = array();
        $sports = $this->db->query('SELECT user_id, my_sports FROM '.$this->tbl_prf_plyr.' WHERE user_id IN ('.$userid.')');
        if ($sports->num_rows()>0) {
            $s = $this->get_sport_list();
            foreach ($sports->result() as $sport) {
                if (isset($sport->my_sports)) {
                    $y = '';
                    foreach(explode('|', ((string)$sport->my_sports)) as $s_k => $s_v) {
                        if (isset($s[$s_v])) {
                            $y .= $s[$s_v] . ', ';
                        }
                    }
                    $x[$sport->user_id] = rtrim($y,', ');
                }
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function name_tm($tm){
        $x = array();
        $NameTm = $this->db->select('tm_id,tm_name')->where_in('tm_id',$tm)->get($this->tbl_tm_main);
        if ($NameTm->num_rows() > 0) {
            foreach ($NameTm->result() as $kT => $vT) {
                $x[$vT->tm_id] = $vT->tm_name;
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------

// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
// Mostly / Commonly Used
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_parents($string=true){
        if ($this->tank_auth->is_master_admin()) {
            $all_parents = $this->get_cluster_user();
            if (count($all_parents['array'])>0) {
                return $string ? $all_parents['string'] : $all_parents['array'];
            }
        } else {
            return $this->tank_auth->get_user_id_admin();
        }
        return NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------

// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_cluster_player_by_sport($sport_id,$gender,$parent_ids=NULL){
        $a=$b=$c=$d=$e=array();

        if ($this->tank_auth->is_master_admin()) {
            if ((is_string($parent_ids) && strlen($parent_ids)>0) || (is_integer($parent_ids) && $parent_ids>0)) {
                $user_filter  = ' AND branch_user_id IN ('.$parent_ids.')';
                $user_filter2 = ' AND a.memberlist_parent_id IN ('.$parent_ids.')';
            } else if (is_array($parent_ids) && count($parent_ids)>0) {
                $parents_id   = trim(implode(',', $parent_ids),',');
                $user_filter  = ' AND branch_user_id IN ('.$parents_id.')';
                $user_filter2 = ' AND a.memberlist_parent_id IN ('.$parents_id.')';
            } else if (!is_null($parents = $this->get_parents())) {
                $user_filter  = ' AND branch_user_id IN ('.$parents.')';
                $user_filter2 = ' AND a.memberlist_parent_id IN ('.$parents.')';
            } else {
                $user_filter ='';
                $user_filter2='';
            }
        } else {
            $user_filter  = ' AND branch_user_id = "'.$this->tank_auth->get_user_id_admin().'"';
            $user_filter2 = ' AND a.memberlist_parent_id = "'.$this->tank_auth->get_user_id_admin().'"';
        }

        $Sport_wh    = '';
        $Gender_join = '';

        if ($sport_id > 0) {
            $Sport_wh = 'WHERE s.my_sports REGEXP "[[:<:]]('.$sport_id.')[[:>:]]"';
            $Sport_slctd = true;
        } else {
            $Sport_slctd = false;
        }

        if ($gender=='male') {
            $Gender_join = 'INNER JOIN (SELECT user_id FROM '.$this->tbl_prf_indv.' WHERE gender = 1) g ON p.memberlist_child_id = g.user_id ';
            $Gender_slctd = true;
        } else if ($gender=='female') {
            $Gender_join = 'INNER JOIN (SELECT user_id FROM '.$this->tbl_prf_indv.' WHERE gender = 2) g ON p.memberlist_child_id = g.user_id ';
            $Gender_slctd = true;
        } else {
            $Gender_join = 'INNER JOIN (SELECT user_id,gender FROM '.$this->tbl_prf_indv.' ) g ON p.memberlist_child_id = g.user_id ';
            $Gender_slctd = false;
        }

        if ($Sport_slctd && $Gender_slctd) {
            $q_Players  = 'SELECT memberlist_child_id,memberlist_parent_id FROM '.$this->tbl_prf_plyr.' s ';
        } else if (!$Gender_slctd && $Sport_slctd) {
            $q_Players  = 'SELECT memberlist_child_id,memberlist_parent_id,gender FROM '.$this->tbl_prf_plyr.' s ';
        } else if ($Gender_slctd && !$Sport_slctd) {
            $q_Players  = 'SELECT memberlist_child_id,memberlist_parent_id,my_sports FROM '.$this->tbl_prf_plyr.' s ';
        } else {
            $q_Players  = 'SELECT memberlist_child_id,memberlist_parent_id,my_sports,gender FROM '.$this->tbl_prf_plyr.' s ';
        }

        $q_Players .= 'INNER JOIN ( ';
        $q_Players .= 'SELECT a.memberlist_child_id,GROUP_CONCAT(a.memberlist_parent_id) as memberlist_parent_id FROM '.$this->tbl_my_stud.' a ';
        $q_Players .= 'INNER JOIN (SELECT branch_user_id FROM '.$this->tbl_cls_bmain.' WHERE cluster_id = "'.ch_cluster_id().'" AND is_activated = 1 '.$user_filter.') b ON a.memberlist_parent_id = b.branch_user_id ';
        $q_Players .= 'WHERE a.classrel_id = 1 '.$user_filter2.' GROUP BY a.memberlist_child_id ';
        $q_Players .= ') p ON s.user_id = p.memberlist_child_id ';
        $q_Players .= $Gender_join;
        $q_Players .= $Sport_wh;
        $Players    = $this->db->query($q_Players);

        if ($Players->num_rows()>0) {
            if ($Sport_slctd && $Gender_slctd) {
                foreach ($Players->result() as $player) {
                    if (!in_array($player->memberlist_child_id,$a))  $a[] = $player->memberlist_child_id;
                    if (!in_array($player->memberlist_parent_id,$b)) $b[] = $player->memberlist_parent_id;
                    if (!in_array($player->memberlist_child_id,$c))  $c[$player->memberlist_child_id] = $player->memberlist_parent_id;
                }
            } else if (!$Gender_slctd && $Sport_slctd) {
                foreach ($Players->result() as $player) {
                    if (!in_array($player->memberlist_child_id,$a))  $a[] = $player->memberlist_child_id;
                    if (!in_array($player->memberlist_parent_id,$b)) $b[] = $player->memberlist_parent_id;
                    if (!in_array($player->memberlist_child_id,$c))  $c[$player->memberlist_child_id] = $player->memberlist_parent_id;
                    if (!in_array($player->memberlist_child_id,$e))  $e[$player->memberlist_child_id] = $player->gender;
                }
            } else if ($Gender_slctd && !$Sport_slctd) {
                foreach ($Players->result() as $player) {
                    if (!in_array($player->memberlist_child_id,$a))  $a[] = $player->memberlist_child_id;
                    if (!in_array($player->memberlist_parent_id,$b)) $b[] = $player->memberlist_parent_id;
                    if (!in_array($player->memberlist_child_id,$c))  $c[$player->memberlist_child_id] = $player->memberlist_parent_id;
                    if (!in_array($player->memberlist_child_id,$d))  $d[$player->memberlist_child_id] = ((string) $player->my_sports);
                }
            } else {
                foreach ($Players->result() as $player) {
                    if (!in_array($player->memberlist_child_id,$a))  $a[] = $player->memberlist_child_id;
                    if (!in_array($player->memberlist_parent_id,$b)) $b[] = $player->memberlist_parent_id;
                    if (!in_array($player->memberlist_child_id,$c))  $c[$player->memberlist_child_id] = $player->memberlist_parent_id;
                    if (!in_array($player->memberlist_child_id,$d))  $d[$player->memberlist_child_id] = ((string) $player->my_sports);
                    if (!in_array($player->memberlist_child_id,$e))  $e[$player->memberlist_child_id] = $player->gender;
                }
            }
        }

        return array($a,$b,$c,$d,$e);
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_cluster_user_role_name(){
        $x = array();
        $Names = $this->db->query("SELECT a.branch_user_id,b.role_name FROM ".$this->tbl_cls_bmain." a 
                INNER JOIN (SELECT cl_role_id,role_name FROM ".$this->tbl_cls_rlist." WHERE cluster_id = '".ch_cluster_id()."') b ON a.branch_role_id = b.cl_role_id 
                WHERE cluster_id = '".ch_cluster_id()."' AND is_activated = '1'");
        if ($Names->num_rows() > 0) {
            foreach ($Names->result() as $name) {
                $x[$name->branch_user_id] = $name->role_name;
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    /**
     * Get My-Parent in Cluster
     * @param  integer $player_id
     * @param  integer $cluster_id
     * @return object
     */
    function get_player_my_parent_in_cluster($player_id=0,$cluster_id=0){
        $q_parent = 
        "SELECT memberlist_child_id,memberlist_parent_id,branch_role_id FROM ".$this->tbl_my_stud." a 
        INNER JOIN (SELECT branch_user_id,branch_role_id 
            FROM ".$this->tbl_cls_bmain." 
            WHERE cluster_id = '".$cluster_id."' AND is_activated = '1') b ON a.memberlist_parent_id = b.branch_user_id 
        WHERE a.classrel_id = '1' AND a.memberlist_child_id IN (".$player_id.")";
        $o_parent = $this->db->query($q_parent);
        return $o_parent->num_rows()>0 ? $o_parent->result() : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    /**
     * Get My-Parent's Name in Cluster
     * @param  integer $player_id
     * @param  integer $cluster_id
     * @return mixed
     */
    function get_player_my_parent_in_cluster_only($player_id=0,$cluster_id=0){
        $x = array();
        $q_parent = 
        "SELECT memberlist_child_id,memberlist_parent_id FROM ".$this->tbl_my_stud." a 
        INNER JOIN (SELECT branch_user_id 
            FROM ".$this->tbl_cls_bmain." 
            WHERE cluster_id = '".$cluster_id."' AND is_activated = '1') b ON a.memberlist_parent_id = b.branch_user_id 
        WHERE a.classrel_id = '1' AND a.memberlist_child_id IN (".$player_id.")";
        $o_parent = $this->db->query($q_parent);
        if ($o_parent->num_rows()>0) {
            $parents_id = array();
            foreach ($o_parent->result() as $parent) {
                if ( ! in_array($parent->memberlist_parent_id,$parents_id)) {
                    $parents_id[] = $parent->memberlist_parent_id;
                }
            }
            $parents_names = $this->name_inst($parents_id);

            foreach ($o_parent->result() as $parent) {
                if (isset($parents_names[$parent->memberlist_parent_id])) {
                    if (!isset($x[$parent->memberlist_child_id])) {
                        $x[$parent->memberlist_child_id] = $parents_names[$parent->memberlist_parent_id];
                    } else {
                        $x[$parent->memberlist_child_id] .= ', ' . $parents_names[$parent->memberlist_parent_id];
                    }
                }
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_player_main_sport($player){
        $Sport = $this->db->query('SELECT sport_view_name FROM '.$this->tbl_sport.' a 
        INNER JOIN (SELECT IFNULL(main_sport,0) AS main_sport FROM '.$this->tbl_prf_plyr.' WHERE CAST(user_id AS CHAR) = "'.$player.'") b ON a.sport_id = b.main_sport ');
        if ($Sport->num_rows() == 1) {
            $sport_view_name = trim($Sport->row('sport_view_name'));
            if (strlen($sport_view_name)>0) {
                return $sport_view_name;
            }
        }
        return NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_certf_verifc_req_list(){
        $x = array('data' => array(),'recordsTotal' => 0,'recordsFiltered' => 0);

        $pname = $this->input->post('txt_pname',TRUE);
        if ($pname && strlen(trim($pname))>0) {
            $_wh = '';
            foreach (explode(' ', $this->input->post('txt_pname')) as $name) {
                if ($_wh == '') {
                    $_wh  = ' WHERE (first_name LIKE "%'.$name.'%" OR middle_name LIKE "%'.$name.'%" OR last_name LIKE "%'.$name.'%") ';
                } else {
                    $_wh .= ' OR (first_name LIKE "%'.$name.'%" OR middle_name LIKE "%'.$name.'%" OR last_name LIKE "%'.$name.'%") ';
                }
            }
            $_join_namep = 'INNER JOIN (SELECT user_id, first_name FROM '.$this->tbl_prf_indv.$_wh.') d ON a.user_id = d.user_id ';
        } else {
            $_join_namep = '';
        }

        $year = $this->input->post('txt_cyear',TRUE);
        if ($year && strlen(trim($year)) == 4 && $year>0) {
            $_wh_year = ' a.certificate_year = "'.$year.'" ';
        } else {
            $_wh_year = '';
        }

        $_join_webnotf = 'INNER JOIN (SELECT object_id FROM '.$this->tbl_notf_w.' WHERE object_type = "certificate_verification" AND recipient_user REGEXP "[[:<:]]('.$this->tank_auth->get_user_id_admin().')[[:>:]]") b ON b.object_id = a.certificate_id ';

        $Certificate_c_q  = 'SELECT "1" FROM '.$this->tbl_certif.' a ';
        $Certificate_c_q .= $_join_webnotf . $_join_namep;
        if ($_wh_year != '') {
            $Certificate_c_q .= ' WHERE ' . $_wh_year;
        }
        $Certificate_c_o = $this->db->query($Certificate_c_q);

        if ($Certificate_c_o->num_rows() > 0) {
            $_join_orderby = '';
            $_order_by = 'ORDER BY a.certificate_id DESC';

            if (isset($_POST['order'][0]['column']) && isset($_POST['order'][0]['dir'])) {
                $order_col = $_POST['order'][0]['column'];
                $order_dir = strtoupper($_POST['order'][0]['dir']);
                if ($order_dir === 'ASC' || $order_dir === 'DESC') {
                    if ($order_col == 1) {        /* Player Name */
                        if ($_join_namep == '') {
                            $_join_orderby = ' INNER JOIN (SELECT user_id, first_name FROM '.$this->tbl_prf_indv.') d ON a.user_id = d.user_id ';
                        }
                        $_order_by = ' ORDER BY LOWER(d.first_name) '.$order_dir;
                    } else if ($order_col == 2) { /* Year */
                        $_order_by = ' ORDER BY LOWER(a.certificate_year) '.$order_dir;
                    }
                }
            }

            if ($this->input->post('length',TRUE)){
                $_limit  = ' LIMIT '.$this->input->post('length',TRUE);
                $_offset = ' OFFSET '.$this->input->post('start',TRUE);
            }else{
                $_limit  = '';
                $_offset = '';
            }

            $Certificate_al_q  = 'SELECT a.certificate_id, a.certificate_year, a.certificate_name, a.issuing_authority_name, a.user_id, a.verified, a.verified_by_user_id, a.update_datetime ';
            $Certificate_al_q .= 'FROM '.$this->tbl_certif.' a ';
            $Certificate_al_q .= $_join_webnotf . $_join_namep . $_join_orderby;
            if ($_wh_year != '') {
                $Certificate_al_q .= ' WHERE ' . $_wh_year;
            }
            $Certificate_al_q .= $_order_by;
            $Certificate_al_q .= $_limit . $_offset;
            $Certificate_al_o  = $this->db->query($Certificate_al_q);

            if ($Certificate_al_o->num_rows() > 0) {
                $x['recordsFiltered'] = $Certificate_c_o->num_rows();
                $x['recordsTotal'] = $Certificate_al_o->num_rows();
                $x['data'] = $Certificate_al_o->result();
            }
        }

        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_certificate_data($certificate_id,$select='*'){
        $Certificate = $this->db->query('SELECT '.$select.' 
            FROM '.$this->tbl_certif.' 
            WHERE certificate_id = '.$certificate_id);
        return $Certificate->num_rows() == 1 ? $Certificate->row() : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_player_verified_certificates($player){
        if (is_array($player)) {
            $player = trim(implode(',', $player),',');
        }
        if (trim($player)=='') {
            return array();
        }
        $certificates = $this->db->query('SELECT user_id,certificate_year,certificate_name,issuing_authority_name 
            FROM '.$this->tbl_certif.' 
            WHERE user_id IN ('.$player.') AND verified = "2"');
        return ($certificates->num_rows() > 0) ? ($certificates->result()) : array();
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_player_verified_certificates_mis($player){
        $crtf = array();
        foreach ($this->get_player_verified_certificates($player) as $c) {
            $txt = $c->certificate_name.", Issued by ".$c->issuing_authority_name." - ".$c->certificate_year;
            if (array_key_exists($c->user_id,$crtf)) {
                $crtf[$c->user_id] .= " <br/><br/>\n\n " . $txt;
            } else {
                $crtf[$c->user_id] = $txt;
            }
        }
        return $crtf;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function s_certificate_direct_add($player_id,$c_year,$c_name,$c_ia_name){
        $direct_add = array(
            'certificate_year'       => $c_year,
            'certificate_name'       => $c_name,
            'issuing_authority_name' => $c_ia_name,
            'user_id'                => $player_id,
            'verified'               => 1,
            'verified_by_clstr_id'   => ch_cluster_id(),
            'entry_by_user_type'     => 'admin_aipscb',
            'enter_datetime'         => date($this->date_Ymd_his)
        );
        $this->db->insert($this->tbl_certif,$direct_add);
        return $this->db->insert_id();
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function s_certificate_verify($certificate_id){
        $certificate_data = array(
            'verified' => 2,
            'verified_by_user_id' => $this->tank_auth->get_user_id_admin(),
            'verified_by_clstr_role_id' => $this->tank_auth->get_cluster_role_admin(),
            'update_datetime' => date($this->date_Ymd_his)
        );

        $this->db->where('certificate_id',$certificate_id);
        $this->db->update($this->tbl_certif,$certificate_data);

        $web_notification_data = array(
            'read_user' => $certificate_data['verified_by_user_id']
        );
        
        $this->db->where('object_type','certificate_verification');
        $this->db->where('object_id',$certificate_id);
        $this->db->update($this->tbl_notf_w,$web_notification_data);

        $return_data = $certificate_data;
        $return_data['read_user'] = $web_notification_data['read_user'];

        return $return_data;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_award_verifc_req_list(){
        $x = array('data' => array(),'recordsTotal' => 0,'recordsFiltered' => 0);

        $pname = $this->input->post('txt_pname',TRUE);
        if ($pname && strlen(trim($pname))>0) {
            $_wh = '';
            foreach (explode(' ', $this->input->post('txt_pname')) as $name) {
                if ($_wh == '') {
                    $_wh  = ' WHERE (first_name LIKE "%'.$name.'%" OR middle_name LIKE "%'.$name.'%" OR last_name LIKE "%'.$name.'%") ';
                } else {
                    $_wh .= ' OR (first_name LIKE "%'.$name.'%" OR middle_name LIKE "%'.$name.'%" OR last_name LIKE "%'.$name.'%") ';
                }
            }
            $_join_namep = 'INNER JOIN (SELECT user_id, first_name FROM '.$this->tbl_prf_indv.$_wh.') d ON a.user_id = d.user_id ';
        } else {
            $_join_namep = '';
        }

        $year = $this->input->post('txt_cyear',TRUE);
        if ($year && strlen(trim($year)) == 4 && $year>0) {
            $_wh_year = ' a.award_year = "'.$year.'" ';
        } else {
            $_wh_year = '';
        }

        $_join_webnotf = 'INNER JOIN (SELECT object_id FROM '.$this->tbl_notf_w.' WHERE object_type = "award_verification" AND recipient_user REGEXP "[[:<:]]('.$this->tank_auth->get_user_id_admin().')[[:>:]]") b ON b.object_id = a.award_id ';

        $Award_c_q  = 'SELECT "1" FROM '.$this->tbl_award.' a ';
        $Award_c_q .= $_join_webnotf . $_join_namep;
        if ($_wh_year != '') {
            $Award_c_q .= ' WHERE ' . $_wh_year;
        }
        $Award_c_o = $this->db->query($Award_c_q);

        if ($Award_c_o->num_rows() > 0) {
            $_join_orderby = '';
            $_order_by = 'ORDER BY a.award_id DESC';

            if (isset($_POST['order'][0]['column']) && isset($_POST['order'][0]['dir'])) {
                $order_col = $_POST['order'][0]['column'];
                $order_dir = strtoupper($_POST['order'][0]['dir']);
                if ($order_dir === 'ASC' || $order_dir === 'DESC') {
                    if ($order_col == 1) {        /* Player Name */
                        if ($_join_namep == '') {
                            $_join_orderby = ' INNER JOIN (SELECT user_id, first_name FROM '.$this->tbl_prf_indv.') d ON a.user_id = d.user_id ';
                        }
                        $_order_by = ' ORDER BY LOWER(d.first_name) '.$order_dir;
                    } else if ($order_col == 2) { /* Year */
                        $_order_by = ' ORDER BY LOWER(a.award_year) '.$order_dir;
                    }
                }
            }

            if ($this->input->post('length',TRUE)){
                $_limit  = ' LIMIT '.$this->input->post('length',TRUE);
                $_offset = ' OFFSET '.$this->input->post('start',TRUE);
            }else{
                $_limit  = '';
                $_offset = '';
            }

            $Award_al_q  = 'SELECT a.award_id, a.award_year, a.award_name, a.award_represented, a.award_event_name, a.award_desc, a.user_id, a.verified, a.verified_by_user_id, a.update_datetime ';
            $Award_al_q .= 'FROM '.$this->tbl_award.' a ';
            $Award_al_q .= $_join_webnotf . $_join_namep . $_join_orderby;
            if ($_wh_year != '') {
                $Award_al_q .= ' WHERE ' . $_wh_year;
            }
            $Award_al_q .= $_order_by;
            $Award_al_q .= $_limit . $_offset;
            $Award_al_o  = $this->db->query($Award_al_q);

            if ($Award_al_o->num_rows() > 0) {
                $x['recordsFiltered'] = $Award_c_o->num_rows();
                $x['recordsTotal'] = $Award_al_o->num_rows();
                $x['data'] = $Award_al_o->result();
            }
        }

        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_award_data($award_id,$select='*'){
        $award = $this->db->query('SELECT '.$select.' 
            FROM '.$this->tbl_award.' 
            WHERE award_id = '.$award_id);
        return $award->num_rows() == 1 ? $award->row() : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_player_verified_awards($player){
        if (is_array($player)) {
            $player = trim(implode(',', $player),',');
        }
        if (trim($player)=='') {
            return array();
        }
        $Awards = $this->db->query('SELECT user_id,award_year,award_name,award_represented,award_event_name,award_desc 
        FROM '.$this->tbl_award.' 
        WHERE CAST(user_id as CHAR) IN ('.$player.') AND verified = "2"');
        return $Awards->num_rows() > 0 ? $Awards->result() : array();
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function get_player_verified_awards_mis($player){
        $awrd = array();
        foreach ($this->get_player_verified_awards($player) as $a) {
            $txt = $a->award_name." Represented to ".$a->award_represented." in ".$a->award_event_name." (".$a->award_year.") ".$a->award_desc;
            if (array_key_exists($a->user_id,$awrd)) {
                $awrd[$a->user_id] .= " <br/><br/>\n\n " . $txt;
            } else {
                $awrd[$a->user_id] = $txt;
            }
        }
        return $awrd;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function a_accolades_direct_add($player_id,$a_yr,$a_nm,$a_rp,$a_ev,$a_de){
        $direct_add = array(
            'award_year'            => $a_yr,
            'award_name'            => $a_nm,
            'award_represented'     => $a_rp,
            'award_event_name'      => $a_ev,
            'award_desc'            => $a_de,
            'user_id'               => $player_id,
            'verified'              => 1,
            'verified_by_clstr_id'  => ch_cluster_id(),
            'entry_by_user_type'    => 'admin_aipscb',
            'enter_datetime'        => date($this->date_Ymd_his)
        );
        $this->db->insert($this->tbl_award,$direct_add);
        return $this->db->insert_id();
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function a_accolades_verify($award_id){
        $award_data = array(
            'verified' => 2,
            'verified_by_user_id' => $this->tank_auth->get_user_id_admin(),
            'verified_by_clstr_role_id' => $this->tank_auth->get_cluster_role_admin(),
            'update_datetime' => date($this->date_Ymd_his)
        );

        $this->db->where('award_id',$award_id);
        $this->db->update($this->tbl_award,$award_data);

        $web_notification_data = array(
            'read_user' => $award_data['verified_by_user_id']
        );
        
        $this->db->where('object_type','award_verification');
        $this->db->where('object_id',$award_id);
        $this->db->update($this->tbl_notf_w,$web_notification_data);

        $return_data = $award_data;
        $return_data['read_user'] = $web_notification_data['read_user'];

        return $return_data;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    /**
     * Getter (Admin panel only)
     * @param  integer $userid
     * @return array
     */
    function imw_showcased_admin(){
        $x = array();
        $x['players'] = $x['data'] = array();
        $qnames = 'SELECT winner_id,user_id,path,name,disp_name,disp_sport,status,certif_loaded,certif_content FROM '.$this->tbl_showcased;/*.' ORDER BY winner_id DESC';*/
        $names = $this->db->query($qnames);
        if ($names->num_rows()>0) {
            $burl = base_url();
            foreach ($names->result() as $name) {
                if (!in_array($name->user_id, $x['players'])) {
                    $x['players'][] = $name->user_id;
                }
                if (isset($name->path) && isset($name->name) && (file_exists($name->path.'/'.$name->name))) {
                    $img = $burl.$name->path.'/'.$name->name;
                } else {
                    $img = false;
                }
                $x['data'][$name->winner_id] = array(
                    $name->user_id,
                    $name->disp_name,
                    $img,
                    (isset($name->disp_sport) ? $name->disp_sport : ''),
                    ($name->certif_loaded==1?$name->certif_content:''),
                    $name->status
                );
            }
        }
        return $x;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    /**
     * International Medal Winners
     */
    function imw_showcased(){
        $Imw = $this->db->query('SELECT winner_id, disp_name, disp_sport, path, name FROM '.$this->tbl_showcased.' WHERE status = "1"');
        return ($Imw->num_rows() > 0) ? $Imw->result() : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    /**
     * Setter (on Success) and Getter (Always)
     * @param  integer $userid
     * @return array
     */
    function imw_showcase($winner_id=0){
        $wh = array('winner_id'=>$winner_id);
        $img = $this->db->select('status,path,name,disp_sport,certif_loaded')->get_where($this->tbl_showcased,$wh,1);
        if ($img->num_rows()==1) {

            if (!(is_string($img->row('path')) && is_string($img->row('name')) && file_exists($img->row('path').'/'.$img->row('name')))) {
                return array('error','aa_imw_6');
            }

            if (strlen(trim($img->row('disp_sport')))==0) {
                return array('error','aa_imw_9');
            }

            if ($img->row('certif_loaded')==0) {
                return array('error','aa_imw_10');
            }

            $data = array('status'=>($img->row('status') == '1'  ? '0' : '1'));
            $this->db->where($wh)->update($this->tbl_showcased,$data);

            return array('success',(($data['status'] == 1) ? ('aa_imw_7') : ('aa_imw_8')));
        }
        return array('error','aa_ivrq');
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function imw_update_display_image($player=0,$img_name=''){
        $wh = array('winner_id'=>$player);
        $Image = $this->db->select('1',false)->get_where($this->tbl_showcased,$wh,1);
        if ($Image->num_rows() == 1) {
            $Image_data = array(
                'actor_id' => $this->tank_auth->get_user_id_admin(),
                'path' => $this->config->item('imw_img_upload_path'),
                'name' => $img_name,
                'update_datetime' => date($this->date_Ymd_his)
            );
            $this->db->where($wh)->update($this->tbl_showcased,$Image_data);
        }
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function imw_alsp_image_path($player=0){
        $img = 
        'SELECT CONCAT(a.path,"/",a.name) AS file_path FROM file_store a 
        INNER JOIN ( 
            SELECT IFNULL(file_id,0) AS file_id FROM user_profiles WHERE user_id = '.$player.' 
        ) b ON a.file_id = b.file_id ';
        $path = $this->db->query($img);
        if ($path->num_rows() == 1 && strlen($path->row('file_path'))>0) {
            return $path->row('file_path');
        }
        return NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
// AIPSCB
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function state_cpo_added_player_stats(){
        $_Q_Players = "SELECT user_id,gender,sport_name,player_id FROM ".$this->table3;
        $Players = $this->db->query($_Q_Players);
        $x = array();
        if ($Players->num_rows() > 0){
            foreach ($Players->result() as $k => $v){
                if (in_array($v->gender, array('men','women')) && in_array($v->sport_name, array('judo','wushu','taekwondo','gymnastics'))){
                    if ( ! isset($x[$v->user_id])){
                        $x[$v->user_id] = array(
                            'men_judo' => 0,
                            'women_judo' => 0,
                            'men_wushu' => 0,
                            'women_wushu' => 0,
                            'men_taekwondo' => 0,
                            'women_taekwondo' => 0,
                            'men_gymnastics' => 0,
                            'women_gymnastics' => 0,
                            'common_players' => array()
                        );
                    }
                    $x[$v->user_id][$v->gender.'_'.$v->sport_name]++;
                    if (!in_array($v->player_id,$x[$v->user_id]['common_players'])){
                        $x[$v->user_id]['common_players'][] = $v->player_id;
                    }
                }
            }
        }
        return $x;
    }
    function state_cpo_added_player_stats_archery_clstr2019($event_id){
        $events = array();

        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" THEN player_event END) recurve_division, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](compound_division)[[:>:]]" THEN player_event END) compound_division, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](indian_round)[[:>:]]" THEN player_event END) indian_round, ';
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }

                $events[$scpo->user_id]['rd'.$kw_g]  = $scpo->recurve_division;
                $events[$scpo->user_id]['cd'.$kw_g]  = $scpo->compound_division;
                $events[$scpo->user_id]['ir'.$kw_g]  = $scpo->indian_round;
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }

        return $events;
    }
    function state_cpo_added_player_stats_football_clstr2019($event_id){
        $events = array();

        $sql=' SELECT user_id, COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND player_gender = 1 AND player_event = "cluster_football_2018" ';
        $sql.=' GROUP BY user_id ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = $scpo->all_plyrs;
                }
            }
        }

        return $events;
    }
    function state_cpo_added_player_stats_band_clstr2019($event_id){
        $events = array();

        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](brass_band)[[:>:]]" THEN player_event END) brass_band, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](pipe_band)[[:>:]]" THEN player_event END) pipe_band, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](bugler)[[:>:]]" THEN player_event END) bugler, ';
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }

                $events[$scpo->user_id]['rd'.$kw_g]  = $scpo->brass_band;
                $events[$scpo->user_id]['cd'.$kw_g]  = $scpo->pipe_band;
                $events[$scpo->user_id]['ir'.$kw_g]  = $scpo->bugler;
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }

        return $events;
    }
    function state_cpo_added_player_stats_wrestle_clstr2018($event_id){
        $sports_list = csh_event_5('type_1');

        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND (player_event LIKE "%wrestling_%" OR player_event LIKE "%weight_lifting_%" OR player_event LIKE "%boxing_%" OR player_event LIKE "%kabaddi_%" OR player_event LIKE "%body_building_%") ';
        $obj  = $this->db->query($sql);

        $loop = array();
 
        foreach ($obj->result() as $player)
        {
           $loop[$player->user_id] = array(
               'wrestling'      => array('men'=>array(),'women'=>array()),
               'weight_lifting' => array('men'=>array(),'women'=>array()),
               'boxing'         => array('men'=>array(),'women'=>array()),
               'kabaddi'        => array('men'=>array(),'women'=>array()),
               'body_building'  => array('men'=>array()),
               'all'            => array('men'=>0,'women'=>0)
           );
       }

        foreach ($obj->result() as $player)
        {
            $g = $player->player_gender == 1 ? 'men' : 'women';

            $added_tournament = explode('|', ($player->player_event));

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ($tm_data['s'] == 'wrestling' || $tm_data['s'] == 'weight_lifting' || $tm_data['s'] == 'boxing' || $tm_data['s'] == 'body_building')
                    {
                        if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                        {
                           $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                        }
                    }
                }
            }

            if (in_array('kabaddi_cls_w18',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['kabaddi'][$g]))
                {
                    $loop[$player->user_id]['kabaddi'][$g][] = $player->player_id;
                }
            }

            $loop[$player->user_id]['all'][$g]++;
        }

        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['wrestling']['men']        = count($players['wrestling']['men']);
            $loop[$user_id]['wrestling']['women']      = count($players['wrestling']['women']);
            $loop[$user_id]['weight_lifting']['men']   = count($players['weight_lifting']['men']);
            $loop[$user_id]['weight_lifting']['women'] = count($players['weight_lifting']['women']);
            $loop[$user_id]['boxing']['men']           = count($players['boxing']['men']);
            $loop[$user_id]['boxing']['women']         = count($players['boxing']['women']);
            $loop[$user_id]['kabaddi']['men']          = count($players['kabaddi']['men']);
            $loop[$user_id]['kabaddi']['women']        = count($players['kabaddi']['women']);
            $loop[$user_id]['body_building']['men']    = count($players['body_building']['men']);
        }

        return $loop;
    }
    function state_cpo_added_player_stats_shooting_clstr2018($event_id){
        $sql  = ' SELECT user_id, player_gender, COUNT(player_id) AS all_plyrs ';
        $sql .= ' FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id;
        $sql .= ' AND player_event REGEXP "[[:<:]](177_air_rifle_10m_1_int|177_air_rifle_10m_2_int|22_free_std_rifle_prone_50m_1_int|22_free_std_rifle_prone_50m_2_int|22_free_std_rifle_3_position_50m_1_int|22_free_std_rifle_3_position_50m_2_int|big_bore_free_rifle_prone_300m_1_int|big_bore_free_rifle_prone_300m_2_int|big_bore_free_rifle_3_position_300m_1_int|big_bore_free_rifle_3_position_300m_2_int|177_air_pistol_10m_1_int|177_air_pistol_10m_2_int|22_std_pistol_25m_1_int|22_rapid_fire_pistol_25m_1_int|center_fire_pistol_25m_1_int|22_sports_pistol_25m_2_int|22_free_pistol_50m_1_int)[[:>:]]" ';
        $sql .= ' GROUP BY user_id, player_gender ';

        $obj  = $this->db->query($sql);

        $loop = array();
 
        foreach ($obj->result() as $player)
        {
            if ( ! array_key_exists($player->user_id,$loop))
            {
                $loop[$player->user_id] = array('men'=>0,'women'=>0);
            }

            if ($player->player_gender == 1)
            {
                $loop[$player->user_id]['men'] = $player->all_plyrs;
            }
            else if ($player->player_gender == 2)
            {
                $loop[$player->user_id]['women'] = $player->all_plyrs;
            }
        }

        return $loop;
    }
    function state_cpo_added_player_stats_aqua_cc_wp_clstr2018($event_id){
        $sports_list = csh_event_7('type_3');
        $sports_regexp = implode('|', csh_event_7('type_2'));

        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND player_gender = 1 AND player_event REGEXP "[[:<:]]('.$sports_regexp.')[[:>:]]" ';
        $obj  = $this->db->query($sql);

        $loop = array();

        foreach ($obj->result() as $player)
        {
            $loop[$player->user_id] = array('swimming'=>array(),'diving'=>array(),'cross_country'=>array(),'water_polo'=>array(),'all'=>0);
        }

        foreach ($obj->result() as $player)
        {
            $added_tournament = explode('|', ($player->player_event));

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ($tm_data['s'] == 'swimming' || $tm_data['s'] == 'diving')
                    {
                        if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']]))
                        {
                            $loop[$player->user_id][$tm_data['s']][] = $player->player_id;
                        }
                    }
                }
            }

            if (in_array('cross_country_cls_aq18',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['cross_country']))
                {
                    $loop[$player->user_id]['cross_country'][] = $player->player_id;
                }
            }

            if (in_array('water_polo_cls_aq18',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['water_polo']))
                {
                    $loop[$player->user_id]['water_polo'][] = $player->player_id;
                }
            }

            $loop[$player->user_id]['all']++;
        }

        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['swimming']      = count($players['swimming']);
            $loop[$user_id]['diving']        = count($players['diving']);
            $loop[$user_id]['cross_country'] = count($players['cross_country']);
            $loop[$user_id]['water_polo']    = count($players['water_polo']);
        }

        return $loop;
    }
    function state_cpo_added_player_stats_volleyball_clstr2018($event_id){
        $sports_list = csh_event_8('type_3');
        $sports_regexp = implode('|', csh_event_8('type_2'));

        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND (player_event REGEXP "[[:<:]]('.$sports_regexp.')[[:>:]]") ';
        $obj  = $this->db->query($sql);

        $loop = array();
    
        foreach ($obj->result() as $player)
        {
           $loop[$player->user_id] = array(
               'volleyball' => array('men'=>array(),'women'=>array()),
               'basketball' => array('men'=>array(),'women'=>array()),
               'handball'   => array('men'=>array(),'women'=>array()),
               'yoga'       => array('men'=>array(),'women'=>array()),
               'all'        => array('men'=>0,'women'=>0)
           );
       }

        foreach ($obj->result() as $player)
        {
            $added_tournament = explode('|', ($player->player_event));

            $g = $player->player_gender == 1 ? 'men' : 'women';

            if (in_array('volleyball_cls_vb18',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['volleyball'][$g]))
                {
                    $loop[$player->user_id]['volleyball'][$g][] = $player->player_id;
                }
            }

            if (in_array('basketball_cls_vb18',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['basketball'][$g]))
                {
                    $loop[$player->user_id]['basketball'][$g][] = $player->player_id;
                }
            }

            if (in_array('handball_cls_vb18',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['handball'][$g]))
                {
                    $loop[$player->user_id]['handball'][$g][] = $player->player_id;
                }
            }

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                    {
                        $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                    }
                }
            }

            $loop[$player->user_id]['all'][$g]++;
        }

        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['volleyball']['men']   = count($players['volleyball']['men']);
            $loop[$user_id]['volleyball']['women'] = count($players['volleyball']['women']);
            $loop[$user_id]['basketball']['men']   = count($players['basketball']['men']);
            $loop[$user_id]['basketball']['women'] = count($players['basketball']['women']);
            $loop[$user_id]['handball']['men']     = count($players['handball']['men']);
            $loop[$user_id]['handball']['women']   = count($players['handball']['women']);
            $loop[$user_id]['yoga']['men']         = count($players['yoga']['men']);
            $loop[$user_id]['yoga']['women']       = count($players['yoga']['women']);
        }

        return $loop;
    }
    function state_cpo_added_player_stats_dutymeet_clstr2018($event_id){
        $sports_list = csh_event_19('type_1');

        unset($sports_list['dc_reserve']);
        unset($sports_list['dc_explosive']);
        unset($sports_list['dc_narcotics']);
        unset($sports_list['dc_tracking']);

        $sports_regexp = implode('|', array_keys($sports_list));

        $sql  = ' SELECT user_id,player_id,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND (player_event REGEXP "[[:<:]]('.$sports_regexp.')[[:>:]]") ';
        $obj  = $this->db->query($sql);

        $loop = array();
    
        foreach ($obj->result() as $player)
        {
           $loop[$player->user_id] = array(
               'sai_compt'=> array('men'=>array(),'women'=>array()),
               'cac'   => array('men'=>array(),'women'=>array()),
               'asc'   => array('men'=>array(),'women'=>array()),
               'photo' => array('men'=>array(),'women'=>array()),
               'video' => array('men'=>array(),'women'=>array()),
               'dc'    => array('men'=>0,'women'=>0),
               'all'   => array('men'=>0,'women'=>0)
           );
       }

        foreach ($obj->result() as $player)
        {
            $added_tournament = explode('|', ($player->player_event));

            $g = $player->player_gender == 1 ? 'men' : 'women';

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['db']][$g]))
                    {
                        $loop[$player->user_id][$tm_data['db']][$g][] = $player->player_id;
                    }
                }
            }

            $loop[$player->user_id]['all'][$g]++;
        }

        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['sai_compt']['men']    = count($players['sai_compt']['men']);
            $loop[$user_id]['sai_compt']['women']  = count($players['sai_compt']['women']);
            $loop[$user_id]['cac']['men']     = count($players['cac']['men']);
            $loop[$user_id]['cac']['women']   = count($players['cac']['women']);
            $loop[$user_id]['asc']['men']     = count($players['asc']['men']);
            $loop[$user_id]['asc']['women']   = count($players['asc']['women']);
            $loop[$user_id]['photo']['men']   = count($players['photo']['men']);
            $loop[$user_id]['photo']['women'] = count($players['photo']['women']);
            $loop[$user_id]['video']['men']   = count($players['video']['men']);
            $loop[$user_id]['video']['women'] = count($players['video']['women']);
        }

        $sql2   = ' SELECT user_id, dog_gender, COUNT(1) AS dogs ';
        $sql2  .= ' FROM aipscb_19_dutymeet_dog_squad ';
        $sql2  .= ' WHERE event_id = '.$event_id;
        $sql2  .= ' GROUP BY user_id, dog_gender ';
        $obj2  = $this->db->query($sql2);

        foreach ($obj2->result() as $dog)
        {
            $g = $dog->dog_gender == 1 ? 'men' : 'women';

            $loop[$dog->user_id]['dc'][$g] = $dog->dogs;
        }

        $sql3 = ' SELECT user_id, dog_gender, dog_hndlr_rank, dog_hndlr_name, dog_hndlr_rank2, dog_hndlr_name2 ';
        $sql3 .= ' FROM aipscb_19_dutymeet_dog_squad WHERE event_id = '.$event_id;
        $obj3  = $this->db->query($sql3);

        foreach ($obj3->result() as $handler)
        {
            $count = 0;
            $g = $handler->dog_gender == 1 ? 'men' : 'women';

            if (isset($handler->dog_hndlr_rank) || isset($handler->dog_hndlr_name))
            {
                $count++;
            }

            if (isset($handler->dog_hndlr_rank2) || isset($handler->dog_hndlr_name2))
            {
                $count++;
            }

            $loop[$handler->user_id]['all'][$g] += $count;
        }

        return $loop;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function state_cpo_allsport_data(){
        $s_cpo_data = array();

        $_Q_Data = 'SELECT a.user_id,a.state_cpo_name as inst_name,p.memberlist_child_id,p.gender,p.my_sports,c.cpo_id,c.status,c.mail_sent FROM '.$this->table2.' a 
                    LEFT JOIN (SELECT user_id as cpo_id,status,mail_sent FROM '.$this->table4.') c ON c.cpo_id = a.user_id 
                    LEFT JOIN (SELECT user_id,inst_name FROM institution_profile) i ON i.user_id = a.user_id 
                    LEFT JOIN (SELECT memberlist_parent_id,memberlist_child_id,gender,my_sports FROM '.$this->table1.' WHERE my_sports REGEXP "[[:<:]](38|14|41|27)[[:>:]]") p ON p.memberlist_parent_id = a.user_id 
                    WHERE a.is_active = 1 
                    ORDER BY a.state_cpo_name ASC';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() > 0){
            $entries = $this->state_cpo_added_player_stats();
            foreach ($Data->result() as $k => $v){
                $x = array();
                $x['men_judo'] = array();
                $x['men_judo_count'] = 0;
                $x['women_judo'] = array();
                $x['women_judo_count'] = 0;
                $x['men_wushu'] = array();
                $x['men_wushu_count'] = 0;
                $x['women_wushu'] = array();
                $x['women_wushu_count'] = 0;
                $x['men_taekwondo'] = array();
                $x['men_taekwondo_count'] = 0;
                $x['women_taekwondo'] = array();
                $x['women_taekwondo_count'] = 0;
                $x['men_gymnastics'] = array();
                $x['men_gymnastics_count'] = 0;
                $x['women_gymnastics'] = array();
                $x['women_gymnastics_count'] = 0;
                $g = $v->gender == '1' ? 'men' : 'women';

                if (strlen($v->my_sports) > 0){
                    foreach (explode('|', $v->my_sports) as $kS => $vS) {
                        if     ($vS == 38){
                            if (isset($s_cpo_data[$v->user_id])){
                                $s_cpo_data[$v->user_id]['all'][$g.'_judo'][] = $v->memberlist_child_id;
                                $s_cpo_data[$v->user_id]['all'][$g.'_judo_count']++;
                            }else{
                                $x[$g.'_judo'][] = $v->memberlist_child_id;
                                $x[$g.'_judo_count']++;
                            }
                        }elseif ($vS == 41){
                            if (isset($s_cpo_data[$v->user_id])){
                                $s_cpo_data[$v->user_id]['all'][$g.'_wushu'][] = $v->memberlist_child_id;
                                $s_cpo_data[$v->user_id]['all'][$g.'_wushu_count']++;
                            }else{
                                $x[$g.'_wushu'][] = $v->memberlist_child_id;
                                $x[$g.'_wushu_count']++;
                            }
                        }elseif ($vS == 27){
                            if (isset($s_cpo_data[$v->user_id])){
                                $s_cpo_data[$v->user_id]['all'][$g.'_taekwondo'][] = $v->memberlist_child_id;
                                $s_cpo_data[$v->user_id]['all'][$g.'_taekwondo_count']++;
                            }else{
                                $x[$g.'_taekwondo'][] = $v->memberlist_child_id;
                                $x[$g.'_taekwondo_count']++;
                            }
                        }elseif ($vS == 14){
                            if (isset($s_cpo_data[$v->user_id])){
                                $s_cpo_data[$v->user_id]['all'][$g.'_gymnastics'][] = $v->memberlist_child_id;
                                $s_cpo_data[$v->user_id]['all'][$g.'_gymnastics_count']++;
                            }else{
                                $x[$g.'_gymnastics'][] = $v->memberlist_child_id;
                                $x[$g.'_gymnastics_count']++;
                            }
                        }
                    }
                }

                if ( ! isset($s_cpo_data[$v->user_id])){
                    $s_cpo_data[$v->user_id] = array();
                    $s_cpo_data[$v->user_id]['user_id'] = $v->user_id;
                    $s_cpo_data[$v->user_id]['cpo_id'] = $v->cpo_id;
                    $s_cpo_data[$v->user_id]['name'] = $v->inst_name;
                    $s_cpo_data[$v->user_id]['all'] = $x;
                    $s_cpo_data[$v->user_id]['status'] = $v->status;
                    $s_cpo_data[$v->user_id]['mail_sent'] = $v->mail_sent;
                    $s_cpo_data[$v->user_id]['entries'] = isset($entries[$v->user_id]) ? $entries[$v->user_id] : array(
                        'men_judo' => 0,
                        'women_judo' => 0,
                        'men_wushu' => 0,
                        'women_wushu' => 0,
                        'men_taekwondo' => 0,
                        'women_taekwondo' => 0,
                        'men_gymnastics' => 0,
                        'women_gymnastics' => 0,
                        'common_players' => array()
                    );
                }
            }
        }
        return $s_cpo_data;
    }
    function state_cpo_allsport_data_archery_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_archery_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_allsport_data_football_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_football_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = 0;
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_allsport_data_band_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_band_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_allsport_data_wrestle_clstr2018($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_wrestle_clstr2018($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('wr_men'=>0,'wr_women'=>0,'wl_men'=>0,'wl_women'=>0,'bx_men'=>0,'bx_women'=>0,'kb_men'=>0,'kb_women'=>0,'bb_men'=>0,'bb_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_allsport_data_shooting_clstr2018($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_shooting_clstr2018($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('men'=>0,'women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_allsport_data_aqua_cc_wp_clstr2018($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_aqua_cc_wp_clstr2018($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('swimming'=>0,'diving'=>0,'cross_country'=>0,'water_polo'=>0,'all'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_allsport_data_volleyball_clstr2018($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_volleyball_clstr2018($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array(
                        'volleyball' => array('men'=>0,'women'=>0),
                        'basketball' => array('men'=>0,'women'=>0),
                        'handball'   => array('men'=>0,'women'=>0),
                        'yoga'       => array('men'=>0,'women'=>0),
                        'all'        => array('men'=>0,'women'=>0)
                 );
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_allsport_data_dutymeet_clstr2018($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent, p.preceipt_upld, p.signed_doc_upld ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent, preceipt_upld, signed_doc_upld FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' LEFT JOIN (SELECT branch_user_id FROM '.$this->tbl_cls_bmain.' WHERE cluster_id = "'.ch_cluster_id().'" AND is_activated = 1 AND is_master = 1) c ON a.user_id = c.branch_user_id ';
        $sql .= ' WHERE a.is_active = 1 ';
        $sql .= ' AND c.branch_user_id IS NULL ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_dutymeet_clstr2018($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! $scpo->user_id) {
                    continue;
                }

                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array(
                        'sai_compt'=> array('men'=>0,'women'=>0),
                        'cac'   => array('men'=>0,'women'=>0),
                        'asc'   => array('men'=>0,'women'=>0),
                        'photo' => array('men'=>0,'women'=>0),
                        'video' => array('men'=>0,'women'=>0),
                        'dc'    => array('men'=>0,'women'=>0),
                        'all'   => array('men'=>0,'women'=>0)
                    );
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['preceipt_upld'] = $scpo->preceipt_upld;
                $return[$scpo->user_id]['signed_doc_upld'] = $scpo->signed_doc_upld;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function state_cpo_sport_gender_data($gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table4.' a
        INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id
        WHERE CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);
        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            14 => 'gymnastics',
            27 => 'taekwondo',
            38 => 'judo',
            41 => 'wushu'
        );
        $gender_name = array(
            1 => 'men',
            2 => 'women'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_event,a.status, 
        b.first_name,b.middle_name,b.last_name FROM '.$this->table3.' a 
        INNER JOIN (SELECT memberlist_child_id,first_name,middle_name,last_name FROM '.$this->table1.' WHERE CAST(memberlist_parent_id AS CHAR) = "'.$gov_org_id.'" AND my_sports REGEXP "[[:<:]]('.$sport.')[[:>:]]" AND gender = "'.$gender.'") b ON a.player_id = b.memberlist_child_id
        WHERE sport_name = "'.$sport_name.'" AND gender = "'.$gender_name.'" AND CAST(user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);
        if ($Players->num_rows() == 0) {
            return NULL;
        }
        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_sport_gender_data_archery_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'compound_division' => 'Compound Division',
            'recurve_division' => 'Recurve Division',
            'indian_round' => 'Indian Round'
        );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id ='.$event_id.' AND a.player_event REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_sport_gender_data_football_clstr2018($gov_org_id=0,$event_id=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE CAST(a.user_id as CHAR) = "'.$gov_org_id.'" AND event_id = "'.$event_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event = "cluster_football_2018" AND a.player_gender = "1" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_sport_gender_data_band_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'brass_band'=>'Brass Band',
            'pipe_band'=>'Pipe Band',
            'bugler'=>'Bugler'
        );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_sport_gender_data_wrestle_clstr2018($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'wrestling'       => 'Wrestling',
            'weight_lifting'  => 'Weight Lifting',
            'boxing'          => 'Boxing',
            'kabaddi'         => 'Kabaddi',
            'body_building'   => 'Body Building'
        );

        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_sport_gender_data_shooting_clstr2018($gov_org_id=0,$event_id=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE CAST(a.user_id as CHAR) = "'.$gov_org_id.'" AND event_id = "'.$event_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event REGEXP "[[:<:]](177_air_rifle_10m_1_int|177_air_rifle_10m_2_int|22_free_std_rifle_prone_50m_1_int|22_free_std_rifle_prone_50m_2_int|22_free_std_rifle_3_position_50m_1_int|22_free_std_rifle_3_position_50m_2_int|big_bore_free_rifle_prone_300m_1_int|big_bore_free_rifle_prone_300m_2_int|big_bore_free_rifle_3_position_300m_1_int|big_bore_free_rifle_3_position_300m_2_int|177_air_pistol_10m_1_int|177_air_pistol_10m_2_int|22_std_pistol_25m_1_int|22_rapid_fire_pistol_25m_1_int|center_fire_pistol_25m_1_int|22_sports_pistol_25m_2_int|22_free_pistol_50m_1_int)[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_sport_gender_data_aqua_cc_wp_clstr2018($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'swimming' => 'Swimming',
            'diving' => 'Diving',
            'cross_country' => 'Cross Country',
            'water_polo' => 'Water Polo'
        );

        $gender_name = array(
            1 => 'Male'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_sport_gender_data_volleyball_clstr2018($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'volleyball' => 'Volleyball',
            'basketball' => 'Basketball',
            'handball' => 'Handball',
            'yoga' => 'Yoga'
        );

        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_sport_gender_data_dutymeet_clstr2018($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        if ($sport == 'dc') {
            $_Q_Players = 'SELECT CONCAT("dg",a.squad_id) AS player_id, a.dog_name as player_name, a.dog_events as player_event, a.dog_hndlr_rank, a.dog_hndlr_name, a.dog_hndlr_rank2, a.dog_hndlr_name2, a.status FROM ' . $this->table9 . ' a ';
            $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.dog_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        } else {
            $_Q_Players = 'SELECT a.player_id,a.player_name,a.image_uploaded,a.image_path,a.image_name,a.player_event,a.status FROM '.$this->table8.' a ';
            $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        }

        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
    function state_cpo_allsport_name_data($clause='',$field='',$field_value=''){
        $s_cpo_data = array();

        $_Q_Where1 = '';
        $_Q_Where2 = '';
        if (strlen($clause) > 0) {
            if ($clause == 'WHEREIN') {
                $_Q_Where1 = ' WHERE is_active = 1 AND ' . $field . ' IN ('.$field_value.')';
                $_Q_Where2 = ' WHERE a.is_active = 1 AND i.' . $field . ' IN ('.$field_value.')';
            }
        }

        $_Q_Data  = 'SELECT a.user_id,i.state_cpo_name FROM '.$this->table2.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' '.$_Q_Where1.') i ON i.user_id = a.user_id';
        $_Q_Data .= $_Q_Where2;
        $Data    = $this->db->query($_Q_Data);

        if ($Data->num_rows() > 0){
            foreach ($Data->result() as $k => $v){
                $s_cpo_data[$v->user_id] = $v->state_cpo_name;
            }
        }
        return $s_cpo_data;
    }
    function state_cpo_allsport_name_data_3($event_id){
        $sql=' SELECT a.user_id, a.state_cpo_name ';
        $sql.=' FROM aipscb_state_cpo_list a ';
        $sql.=' INNER JOIN ( ';
        $sql.=' SELECT user_id FROM aipscb_19_registered_state_cpo ';
        $sql.=' WHERE event_id = "'.$event_id.'" AND STATUS = "final_submit" AND team_id IS NOT NULL ';
        $sql.=' ) b ON a.user_id = b.user_id ';
        $obj = $this->db->query($sql);
        $s_cpo_data = array();
        if ($obj->num_rows() > 0){
            foreach ($obj->result() as $k => $v){
                $s_cpo_data[$v->user_id] = $v->state_cpo_name;
            }
        }
        return $s_cpo_data;
    }
    function state_cpo_allsport_name_data_4($event_id){
        $sql=' SELECT a.user_id, a.state_cpo_name ';
        $sql.=' FROM aipscb_state_cpo_list a ';
        $sql.=' INNER JOIN ( ';
        $sql.=' SELECT user_id FROM aipscb_19_registered_state_cpo ';
        $sql.=' WHERE event_id = "'.$event_id.'" AND STATUS = "final_submit" ';
        $sql.=' ) b ON a.user_id = b.user_id ';
        $obj = $this->db->query($sql);
        $s_cpo_data = array();
        if ($obj->num_rows() > 0){
            foreach ($obj->result() as $k => $v){
                $s_cpo_data[$v->user_id] = $v->state_cpo_name;
            }
        }
        return $s_cpo_data;
    }
    function state_cpo_allsport_name_data_5($event_id){
        $sql=' SELECT a.user_id, a.state_cpo_name ';
        $sql.=' FROM aipscb_state_cpo_list a ';
        $sql.=' INNER JOIN ( ';
        $sql.=' SELECT user_id FROM aipscb_19_registered_state_cpo ';
        $sql.=' WHERE event_id = "'.$event_id.'" AND STATUS = "final_submit" ';
        $sql.=' ) b ON a.user_id = b.user_id ';
        $sql.=' INNER JOIN ( ';
        $sql.=' SELECT DISTINCT user_id FROM aipscb_19_dutymeet_dog_squad WHERE event_id = "'.$event_id.'" ';
        $sql.=' ) c ON c.user_id = b.user_id ';

        $obj = $this->db->query($sql);
        $s_cpo_data = array();
        if ($obj->num_rows() > 0){
            foreach ($obj->result() as $k => $v){
                $s_cpo_data[$v->user_id] = $v->state_cpo_name;
            }
        }
        return $s_cpo_data;
    }
    function player_data_to_edit_judo_cluster_2017($player_aipscb_id=0,$player_id=0,$gov_org_id=0){
        $_Q_Data = 'SELECT p.sport_name,p.player_event,p.status,
                a.first_name,a.middle_name,a.last_name,a.gender,
                o.state_cpo_name
                FROM '.$this->table3.' p 
                INNER JOIN (SELECT memberlist_child_id,first_name,middle_name,last_name,gender FROM '.$this->table1.' WHERE memberlist_parent_id = "'.$gov_org_id.'" AND memberlist_child_id = "'.$player_id.'") a ON p.player_id = a.memberlist_child_id
                INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE user_id = "'.$gov_org_id.'") o ON p.user_id = o.user_id
                WHERE p.`id` = "'.$player_aipscb_id.'" AND p.player_id = "'.$player_id.'" AND p.user_id = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);
        return $Data->num_rows() == 1 ? $Data->row() : NULL;
    }
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------
// AIPSCB
// --------- --------- --------- --------- --------- --------- --------- --------- --------- --------

 //--------- --------- --------- ---------
 // Ravi- Find allocated tournament list
 // --------------------------------------
     function get_allocated_tournament_list_2019($session = ''){
        
        if($session == ''){

            $session='2024-2025';
        }

/*        $sql="select aipe.event_id,aipe.event_name,aipe.dt_active_reg_from,aipe.dt_active_reg_to,aipe.ta_start_dt,aipe.ta_end_dt,aipe.state_cpo_name,aipe.show_on_web,aipe.event_sports,aipe.isCancel,aipe.backend_satus,aipe.event_slug, aipe.event_asgn_org,aipej.f_id,aipej.path,aipej.name,aipej.caption,aipej.dt_enter from aipscb_19_events aipe 
        left join  aipscb_19_joining_instruction aipej on aipe.event_id=aipej.event_id where aipe.show_on_web=1 and session='".$session."' order by aipe.ta_start_dt ASC";
*/
 
         $sql="select aipe.event_id,aipe.event_name,aipe.dt_active_reg_from,aipe.dt_active_reg_to,aipe.ta_start_dt,aipe.ta_end_dt,aipe.state_cpo_name,aipe.show_on_web,aipe.event_sports,aipe.isCancel,aipe.backend_satus,aipe.event_slug, aipe.event_asgn_org,aipej.f_id,aipej.path,aipej.name,aipej.caption,aipej.dt_enter, lo.f_id as lo_f_id,lo.path as lo_path,lo.name as lo_name,lo.caption as lo_caption,lo.dt_enter as lo_dt_enter,aipefresult.f_id,aipefresult.rpath,aipefresult.rname,aipefresult.caption,aipefresult.dt_enter from aipscb_19_events aipe 
        left join  aipscb_19_joining_instruction aipej on aipe.event_id=aipej.event_id
        left join  aipscb_19_final_result_file aipefresult on aipe.event_id=aipefresult.event_id
        left join  aipscb_19_lo_details lo on aipe.event_id=lo.event_id where aipe.show_on_web=1 and session='".$session."' order by aipe.ta_start_dt ASC";
        
        // $this->db->select('event_id,event_name,dt_active_reg_from,dt_active_reg_to,ta_start_dt,ta_end_dt,state_cpo_name,show_on_web,event_sports,isCancel,backend_satus,event_slug, event_asgn_org');
        // $this->db->from("aipscb_19_events");
        // $this->db->where('show_on_web',1);
        // $this->db->order_by("ta_start_dt ASC");
        //  $query = $this->db->get();
        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            return $result =  $query->result(); 
        }
        else{
            return  NULL;
        }


    }

    function get_event_list($session_year = "2024-2025", $month = null) {
        $sql = "SELECT
                    aipe.event_id,
                    aipe.event_name,
                    aipe.dt_active_reg_from,
                    aipe.dt_active_reg_to,
                    aipe.ta_start_dt,
                    aipe.ta_end_dt,
                    aipe.state_cpo_name,
                    aipe.show_on_web,
                    aipe.event_sports,
                    aipe.isCancel,
                    aipe.backend_satus,
                    aipe.event_slug, 
                    aipe.event_asgn_org
                FROM aipscb_19_events aipe 
                WHERE aipe.show_on_web = 1 
                AND session = '" . $session_year . "'";

        // Month filtering (only if month is provided)
        if (!empty($month)) {
            
            $years = explode('-', $session_year);
            $year = isset($years[0]) ? $years[0] : date('Y');

            // Pad month with leading zero if needed
            $month = str_pad($month, 2, "0", STR_PAD_LEFT);

            // Start and end date for that month
            $startDate = "$year-$month-01";

            $endDate = date("Y-m-t", strtotime($startDate)); // Last day of the month

            $sql .= " AND (
                        (aipe.ta_start_dt >= '$startDate' AND aipe.ta_start_dt <= '$endDate') OR
                        (aipe.ta_end_dt >= '$startDate' AND aipe.ta_end_dt <= '$endDate')
                    )";
        }

        $sql .= " ORDER BY aipe.ta_start_dt ASC";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return NULL;
        }
    }

    function get_event_details($eventId) {
        $sql = "SELECT 
                    aipe.event_id,
                    aipe.event_name,
                    aipe.dt_active_reg_from,
                    aipe.dt_active_reg_to,
                    aipe.ta_start_dt,
                    aipe.ta_end_dt,
                    aipe.state_cpo_name,
                    aipe.show_on_web,
                    aipe.event_sports,
                    aipe.isCancel,
                    aipe.location,
                    aipe.remarks,
                    aipe.backend_satus,
                    aipe.event_slug, 
                    aipe.event_asgn_org,
                    aipej.f_id as join_f_id,
                    aipej.path as join_file_path,
                    aipej.name as join_file_name, 
                    lo.f_id AS lo_f_id ,
                    lo.path AS lo_path,
                    lo.name AS lo_name,
                    lo.caption AS lo_caption,
                    lo.dt_enter AS lo_dt_enter,
                    aipefresult.f_id as result_id,
                    aipefresult.rpath as result_file_path,
                    aipefresult.rname as result_file_name,
                    GROUP_CONCAT(
                        CONCAT(
                            '{\"sport_id\":\"', s.sport_id, '\",',
                            '\"sport_image\":\"', IFNULL(s.sport_image, ''), '\",',
                            '\"sport_name\":\"', s.sport_name, '\"}'
                        ) SEPARATOR ','
                    ) AS sport_details
                FROM aipscb_19_events aipe 
                LEFT JOIN aipscb_19_joining_instruction aipej ON aipe.event_id = aipej.event_id
                LEFT JOIN aipscb_19_final_result_file aipefresult ON aipe.event_id = aipefresult.event_id
                LEFT JOIN aipscb_19_lo_details lo ON aipe.event_id = lo.event_id 
                LEFT JOIN ref_sports_name s 
                    ON FIND_IN_SET(s.sport_id, REPLACE(aipe.event_sports, '|', ',')) > 0
                WHERE aipe.event_id = ?
                GROUP BY aipe.event_id;
                ";
    
        $query = $this->db->query($sql, array($eventId));
    
        if ($query->num_rows() > 0) {
            return $query->row(); 
        } else {
            return NULL;
        }
    }

     function download_event_file($eventId) {
        $sql = "SELECT 
                    aipe.event_id,
                    aipe.event_name,
                    aipe.event_asgn_org,
                    aipej.f_id as join_f_id,
                    aipej.path as join_file_path,
                    aipej.name as join_file_name, 
                    lo.f_id AS lo_f_id ,
                    lo.path AS lo_path,
                    lo.name AS lo_name,
                    lo.caption AS lo_caption,
                    lo.dt_enter AS lo_dt_enter,
                    aipefresult.f_id as result_id,
                    aipefresult.rpath as result_file_path,
                    aipefresult.rname as result_file_name
                    
                FROM aipscb_19_events aipe 
                LEFT JOIN aipscb_19_joining_instruction aipej ON aipe.event_id = aipej.event_id
                LEFT JOIN aipscb_19_final_result_file aipefresult ON aipe.event_id = aipefresult.event_id
                LEFT JOIN aipscb_19_lo_details lo ON aipe.event_id = lo.event_id 
                WHERE aipe.event_id = ?
                GROUP BY aipe.event_id;
                ";
    
        $query = $this->db->query($sql, array($eventId));
    
        if ($query->num_rows() > 0) {
            return $query->row(); 
        } else {
            return NULL;
        }
    }

    public function sport_image(){
         $sql="
            SELECT 
                id,
                image AS image_name
            FROM media_images 
            ORDER BY id DESC 
            LIMIT 10;";
  
         $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            return $result =  $query->result(); 
        }
        else{
            return  NULL;
        }
    }

    public function get_session_year(){
        $sql="select 
                id,
                session_year_db as sessionYearDb,
                session_year as sessionYear,
                is_active as isActive,
                is_default as isDefault,
                session_val as sessionVal
            from ref_session_year 
            where is_active = 1
            order by id DESC";
  
         $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            return $result =  $query->result(); 
        }
        else{
            return  NULL;
        }
    }

    public function sport_legacy() {
        $sql = "
            SELECT 
            ae.*, 
            GROUP_CONCAT(s.sport_name ORDER BY s.sport_name SEPARATOR ', ') AS sport_names
            FROM aipscb_19_events ae
            LEFT JOIN ref_sports_name s 
                ON FIND_IN_SET(s.sport_id, REPLACE(ae.event_sports, '|', ',')) > 0
            WHERE ae.session = '2024-2025'
            GROUP BY ae.event_id
        ";
      
        $query = $this->db->query($sql);
    
        if ($query->num_rows() > 0) {
            return $query->result(); 
        } else {
            return null;
        }
    }


    public function get_gallery_items($sessionYear, $eventId, $limit, $offset){
       
          $sql="
            SELECT 
                m.event_id,
                m.session_year,
                mi.image AS media_image_name,
                aipe.event_name
            FROM media m 
            LEFT JOIN media_images mi ON m.id = mi.mediaId
            LEFT JOIN aipscb_19_events aipe ON m.event_id = aipe.event_id
            WHERE m.session_year = '".$sessionYear."'
              AND m.event_id = '".$eventId."'
            LIMIT $offset, $limit";

        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            return $query->result(); 
        }
        else{
            return  [];
        }
    }

    public function get_gallery_count($sessionYear, $eventId){
        $sql="
           SELECT 
                COUNT(*) AS total_count
            FROM media m 
            LEFT JOIN media_images mi ON m.id = mi.mediaId
            LEFT JOIN aipscb_19_events aipe ON m.event_id = aipe.event_id
            WHERE m.session_year = '".$sessionYear."'
            AND m.event_id = '".$eventId."'";;

        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            return $query->row()->total_count; 
        }
        else{
            return  NULL;
        }
    }

    public function get_notification_and_announcement($filter) {
        $data = [];

        if ($filter == 'all' || $filter == 'announcement') {
            $announcement_sql = "
                SELECT 
                    file_id as id,
                    is_enable,
                    NAME,
                    path,
                    caption,
                    size,
                    TYPE,
                    title,
                    insert_datetime AS insert_date,
                    'announcement' AS type
                FROM app_press_release
                ORDER BY insert_date ASC
            ";

            $announcement_query = $this->db->query($announcement_sql);
            $data['announcement'] = $announcement_query->result();
        }

        if ($filter == 'all' || $filter == 'notification') {
            $notification_sql = "
                SELECT 
                    msg_id as id,
                    msg_title AS title,
                    msg_url_image,
                    msg_type_sms,
                    msg_type_push,
                    sender_user_id,
                    enter_datetime AS insert_date,
                    client,
                    'notification' AS type
                FROM app_notification
                ORDER BY insert_date ASC
            ";

            $notification_query = $this->db->query($notification_sql);
            $data['notification'] = $notification_query->result();
        }

        // Merge both and sort by insert_date DESC
        if ($filter == 'all') {
            $merged = array_merge($data['announcement'], $data['notification']);

            usort($merged, function($a, $b) {
                return strtotime($b->insert_date) - strtotime($a->insert_date); // Descending order
            });

            return $merged;
        }

        return isset($data[$filter]) ? $data[$filter] : null;
    }

    public function get_announcement($notify_id){
        $sql = "
            SELECT 
                file_id as id,
                is_enable,
                name,
                path,
                caption,
                size,
                type as file_type,
                title,
                insert_datetime AS insert_date,
                'announcement' AS type
            FROM app_press_release
            where file_id = '" . $notify_id . "'
        ";
    
        $query = $this->db->query($sql);
    
        if ($query->num_rows() > 0) {
           return $query->row(); 
        } else {
            return null;
        }
    }

    public function get_notification($notify_id){
        $sql = "
            SELECT 
                msg_id as id,
                msg_title AS title,
                msg_text,
                msg_url_image,
                msg_type_sms,
                msg_type_push,
                msg_url_clickon,
                sender_user_id,
                enter_datetime AS insert_date,
                client,
                'notification' AS type
            FROM app_notification
            where msg_id = '" . $notify_id . "'
        ";
        $query = $this->db->query($sql);
    
        if ($query->num_rows() > 0) {
             $row = $query->row();

            if (!empty($row->msg_url_image) && isValidImageUrl($row->msg_url_image)) {
                $row->msg_url_image = '<img id="notificationImage" src="'.$row->msg_url_image.'" class="me-3" alt="event" style="height: 402px; width:100%">';
            } else {
                $row->msg_url_image = '';
            }
            return $row;
        } else {
            return null;
        }
    }

    

    function get_allocated_tournament_list(){
        
        $sql="select aipe.event_id,aipe.event_name,aipe.dt_active_reg_from,aipe.dt_active_reg_to,aipe.ta_start_dt,aipe.ta_end_dt,aipe.state_cpo_name,aipe.show_on_web,aipe.event_sports,aipe.isCancel,aipe.backend_satus,aipe.event_slug, aipe.event_asgn_org,aipej.f_id,aipej.path,aipej.name,aipej.caption,aipej.dt_enter,aipefresult.f_id,aipefresult.path,aipefresult.name,aipefresult.caption,aipefresult.dt_enter from aipscb_19_events aipe left join  aipscb_19_joining_instruction aipej on
            aipscb_19_events aipe left join  aipscb_19_final_result_file aipefresult on
         aipe.event_id=aipej.event_id where aipe.show_on_web=1 order by aipe.ta_start_dt ASC";
        
        // $this->db->select('event_id,event_name,dt_active_reg_from,dt_active_reg_to,ta_start_dt,ta_end_dt,state_cpo_name,show_on_web,event_sports,isCancel,backend_satus,event_slug, event_asgn_org');
        // $this->db->from("aipscb_19_events");
        // $this->db->where('show_on_web',1);
        // $this->db->order_by("ta_start_dt ASC");
        //  $query = $this->db->get();
        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            return $result =  $query->result(); 
        }
        else{
            return  NULL;
        }


    }

    function registered_players($event_id,$user_id){
        $this->db->select('player_name,image_uploaded,image_path,image_name,player_rank,player_rank_text');
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $obj = $this->db->get($this->table8);
        if($obj->num_rows() > 0){
            return $obj->result(); 
        }else{
            return NULL;
        }
    }

    function registered_players_images($event_id,$user_id){
        $this->db->select('player_name,image_path,image_name');
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('image_uploaded','1');
        $obj = $this->db->get($this->table8);
        if($obj->num_rows() > 0){
            return $obj->result(); 
        }else{
            return NULL;
        }
    }

    function registered_players_images_count($event_id,$user_id){
        $this->db->select('1',false);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('image_uploaded','1');
        $obj = $this->db->get($this->table8);
        return $obj->num_rows();
    }

    // Golf Tournament 2019  by ravi
    //CHECKED 
    function state_cpo_allsport_data_golf_2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_golf_tournament_2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    function state_cpo_added_player_stats_golf_tournament_2019($event_id){
        $events = array();

        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](team_a)[[:>:]]" THEN player_event END) team_a, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](team_b)[[:>:]]" THEN player_event END) team_b, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](individual)[[:>:]]" THEN player_event END) individual, ';
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }

                $events[$scpo->user_id]['rd'.$kw_g]  = $scpo->team_a;
                $events[$scpo->user_id]['cd'.$kw_g]  = $scpo->team_b;
                $events[$scpo->user_id]['ir'.$kw_g]  = $scpo->individual;
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }

        return $events;
    }
    function state_cpo_sport_gender_data_golf_tournament_2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
                        'team_a' => 'Team A',
                        'team_b' => 'Team B',
                        'individual' => 'Individual'
                    );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id ='.$event_id.' AND a.player_event REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

            //echo $_Q_Players;
            //print_r($Players->result());
        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

    // 8th Archery Tournament 2019 by ravi
    function state_cpo_allsport_data_8th_archery_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_8th_archery_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_added_player_stats_8th_archery_clstr2019($event_id){
        $events = array();

        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](recurve_division)[[:>:]]" THEN player_event END) recurve_division, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](compound_division)[[:>:]]" THEN player_event END) compound_division, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](indian_round)[[:>:]]" THEN player_event END) indian_round, ';
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }

                $events[$scpo->user_id]['rd'.$kw_g]  = $scpo->recurve_division;
                $events[$scpo->user_id]['cd'.$kw_g]  = $scpo->compound_division;
                $events[$scpo->user_id]['ir'.$kw_g]  = $scpo->indian_round;
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }

        return $events;
    }
    function state_cpo_allsport_data_wrestle_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_wrestle_clstr2018($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('wr_men'=>0,'wr_women'=>0,'wl_men'=>0,'wl_women'=>0,'bx_men'=>0,'bx_women'=>0,'kb_men'=>0,'kb_women'=>0,'bb_men'=>0,'bb_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_sport_gender_data_wrestle_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'wrestling'       => 'Wrestling',
            'weight_lifting'  => 'Weight Lifting',
            'boxing'          => 'Boxing',
            'kabaddi'         => 'Kabaddi',
            'body_building'   => 'Body Building'
        );

        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }


    function state_cpo_allsport_data_judo_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_judo_clstr2019($event_id);

            //echo"<pre>";
           // print_r($state_cpo_entries);die;
            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('men_judo'=>0,'women_judo'=>0,'men_wushu'=>0,'women_wushu'=>0,'men_taekwondo'=>0,'women_taekwondo'=>0,'men_gymnastics'=>0,'women_gymnastics'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_added_player_stats_judo_clstr2019($event_id){
        $sports_list = csh_event_25('type_1');
       // echo"<pre>";
       // print_r($sports_list);

        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND (player_event LIKE "%judo_%" OR player_event LIKE "%wushu_%" OR player_event LIKE "%taekwondo_%" OR player_event LIKE "%gymnastics_%" ) ';
        $obj  = $this->db->query($sql);

        $loop = array();
    
        foreach ($obj->result() as $player)
        {
           $loop[$player->user_id] = array(
               'judo'      => array('men'=>array(),'women'=>array()),
               'wushu' => array('men'=>array(),'women'=>array()),
               'taekwondo'         => array('men'=>array(),'women'=>array()),              
               'gymnastics'  => array('men'=>array()),
               'all'            => array('men'=>0,'women'=>0)
           );
       }

        foreach ($obj->result() as $player)
        {
            $g = $player->player_gender == 1 ? 'men' : 'women';

            $added_tournament = explode('|', ($player->player_event));

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ($tm_data['s'] == 'judo' || $tm_data['s'] == 'wushu' || $tm_data['s'] == 'taekwondo' || $tm_data['s'] == 'gymnastics')
                    {
                        if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                        {
                           $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                        }
                    }
                }
            }

            $loop[$player->user_id]['all'][$g]++;
        }

        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['judo']['men']        = count($players['judo']['men']);
            $loop[$user_id]['judo']['women']      = count($players['judo']['women']);
            $loop[$user_id]['wushu']['men']   = count($players['wushu']['men']);
            $loop[$user_id]['wushu']['women'] = count($players['wushu']['women']);
            $loop[$user_id]['taekwondo']['men']           = count($players['taekwondo']['men']);
            $loop[$user_id]['taekwondo']['women']         = count($players['taekwondo']['women']);           
            $loop[$user_id]['gymnastics']['men']    = count($players['gymnastics']['men']);
        }

        return $loop;
    }

   function state_cpo_sport_gender_data_judo_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
       $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
       $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
       $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
       $Data = $this->db->query($_Q_Data);

       if ($Data->num_rows() != 1) {
           return NULL;
       }

       $sport_name = array(
           'judo'       => 'Judo',
           'wushu'  => 'Wushu',
           'taekwondo'          => 'Taekwondo',
           'gymnastics'         => 'Gymnastics'
       );

       $gender_name = array(
           1 => 'Male',
           2 => 'Female'
       );

       if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
           return NULL;
       }

       $sport_name  = $sport_name[$sport];
       $gender_name = $gender_name[$gender];

       $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
       $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
       $Players = $this->db->query($_Q_Players);

       if ($Players->num_rows() == 0) {
           return NULL;
       }

       return array(
           'gov_org' => $Data->row(),
           'players' => $Players->result()
       );
   }
   function state_cpo_allsport_data_68th_football_clstr2019($event_id){
       $return = array();

       $sql = ' SELECT a.user_id, a.state_cpo_name, ';
       $sql .= ' p.cpo_id, p.status, p.mail_sent ';
       $sql .= ' FROM '.$this->table2.' a ';
       $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
       $sql .= ' WHERE a.is_active = 1 ';

       $obj = $this->db->query($sql);

       if ($obj->num_rows() > 0) {

           $state_cpo_entries = $this->state_cpo_added_player_stats_68th_football_clstr2019($event_id);

           foreach ($obj->result() as $scpo) {
               if ( ! in_array($scpo->user_id, $return)) {
                   $return[$scpo->user_id] = array();
               }

               if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                   $entries = $state_cpo_entries[$scpo->user_id];
               } else {
                   $entries = 0;
               }

               $return[$scpo->user_id]['user_id'] = $scpo->user_id;
               $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
               $return[$scpo->user_id]['status'] = $scpo->status;
               $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
               $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
               $return[$scpo->user_id]['entries'] = $entries;
           }
       }

       return $return;
   }
   function state_cpo_added_player_stats_68th_football_clstr2019($event_id){
       $events = array();

       $sql=' SELECT user_id, COUNT(player_id) AS all_plyrs ';
       $sql.=' FROM aipscb_19_player_list ';
       $sql.=' WHERE event_id = '.$event_id.' AND player_gender = 1 AND player_event = "cluster_football_2019" ';
       $sql.=' GROUP BY user_id ';

       $obj = $this->db->query($sql);

       if ($obj->num_rows() > 0) {
           foreach ($obj->result() as $scpo) {
               if ( ! array_key_exists($scpo->user_id,$events)) {
                   $events[$scpo->user_id] = $scpo->all_plyrs;
               }
           }
       }

       return $events;
   }

   function state_cpo_sport_gender_data_68th_football_clstr2019($gov_org_id=0,$event_id=0){
       $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
       $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
       $_Q_Data .= 'WHERE CAST(a.user_id as CHAR) = "'.$gov_org_id.'" AND event_id = "'.$event_id.'"';
       $Data = $this->db->query($_Q_Data);

       if ($Data->num_rows() != 1) {
           return NULL;
       }

       $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
       $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event = "cluster_football_2019" AND a.player_gender = "1" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
       $Players = $this->db->query($_Q_Players);

       if ($Players->num_rows() == 0) {
           return NULL;
       }

       return array(
           'gov_org' => $Data->row(),
           'players' => $Players->result()
       );
   }

   function state_cpo_allsport_data_hockey_clstr2019($event_id){
       $return = array();

       $sql = ' SELECT a.user_id, a.state_cpo_name, ';
       $sql .= ' p.cpo_id, p.status, p.mail_sent ';
       $sql .= ' FROM '.$this->table2.' a ';
       $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
       $sql .= ' WHERE a.is_active = 1 ';

       $obj = $this->db->query($sql);

       if ($obj->num_rows() > 0) {

           $state_cpo_entries = $this->state_cpo_added_player_stats_hockey_clstr2019($event_id);

           foreach ($obj->result() as $scpo) {
               if ( ! in_array($scpo->user_id, $return)) {
                   $return[$scpo->user_id] = array();
               }

               if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                   $entries = $state_cpo_entries[$scpo->user_id];
               } else {
                   $entries = 0;
               }

               $return[$scpo->user_id]['user_id'] = $scpo->user_id;
               $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
               $return[$scpo->user_id]['status'] = $scpo->status;
               $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
               $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
               $return[$scpo->user_id]['entries'] = $entries;
           }
       }

       return $return;
   }
   function state_cpo_added_player_stats_hockey_clstr2019($event_id){
       $events = array();

       $sql=' SELECT user_id, COUNT(player_id) AS all_plyrs ';
       $sql.=' FROM aipscb_19_player_list ';
       $sql.=' WHERE event_id = '.$event_id.' AND player_gender = 1 AND player_event = "cluster_hockey_2019" ';
       $sql.=' GROUP BY user_id ';

       $obj = $this->db->query($sql);

       if ($obj->num_rows() > 0) {
           foreach ($obj->result() as $scpo) {
               if ( ! array_key_exists($scpo->user_id,$events)) {
                   $events[$scpo->user_id] = $scpo->all_plyrs;
               }
           }
       }

       return $events;
   }
   function state_cpo_sport_gender_data_hockey_clstr2019($gov_org_id=0,$event_id=0){
       $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
       $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
       $_Q_Data .= 'WHERE CAST(a.user_id as CHAR) = "'.$gov_org_id.'" AND event_id = "'.$event_id.'"';
       $Data = $this->db->query($_Q_Data);

       if ($Data->num_rows() != 1) {
           return NULL;
       }

       $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
       $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event = "cluster_hockey_2019" AND a.player_gender = "1" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
       $Players = $this->db->query($_Q_Players);

       if ($Players->num_rows() == 0) {
           return NULL;
       }

       return array(
           'gov_org' => $Data->row(),
           'players' => $Players->result()
       );
   }
   function state_cpo_allsport_name_data_28($event_id){
       $sql=' SELECT a.user_id, a.state_cpo_name ';
       $sql.=' FROM aipscb_state_cpo_list a ';
       $sql.=' INNER JOIN ( ';
       $sql.=' SELECT user_id FROM aipscb_19_registered_state_cpo ';
       $sql.=' WHERE event_id = "'.$event_id.'" AND STATUS = "final_submit" ';
       $sql.=' ) b ON a.user_id = b.user_id ';
       $obj = $this->db->query($sql);
       $s_cpo_data = array();
       if ($obj->num_rows() > 0){
           foreach ($obj->result() as $k => $v){
               $s_cpo_data[$v->user_id] = $v->state_cpo_name;
           }
       }
       return $s_cpo_data;
   }
   function state_cpo_allsport_name_data_29($event_id){
       $sql=' SELECT a.user_id, a.state_cpo_name ';
       $sql.=' FROM aipscb_state_cpo_list a ';
       $sql.=' INNER JOIN ( ';
       $sql.=' SELECT user_id FROM aipscb_19_registered_state_cpo ';
       $sql.=' WHERE event_id = "'.$event_id.'" AND STATUS = "final_submit" ';
       $sql.=' ) b ON a.user_id = b.user_id ';
       $obj = $this->db->query($sql);
       $s_cpo_data = array();
       if ($obj->num_rows() > 0){
           foreach ($obj->result() as $k => $v){
               $s_cpo_data[$v->user_id] = $v->state_cpo_name;
           }
       }
       return $s_cpo_data;
   }

   function registered_officers_images_count($event_id,$user_id){
       $this->db->select('1',false);
       $this->db->where('event_id',$event_id);
       $this->db->where('state_cpo_id',$user_id);
       $this->db->where('image_uploaded','1');
       $obj = $this->db->get('aipscb_19_orgdtl_data');
       //print_r($obj->num_rows());
       return $obj->num_rows();

   }
   function registered_officers($event_id,$user_id){
       $this->db->select('data_id,formfield_id,dyfield_id,event_id,user_value,state_cpo_id,form_control_name,form_control_label,image_uploaded');
       $this->db->where('event_id',$event_id);
       $this->db->where('state_cpo_id',$user_id);
       $this->db->where('image_uploaded','1');
       $obj = $this->db->get('aipscb_19_orgdtl_data');
       if($obj->num_rows() > 0){
           return $obj->result(); 
       }else{
           return NULL;
       }
   }
   function registered_officers_images($event_id,$user_id){
     $this->db->select('data_id,formfield_id,dyfield_id,event_id,user_value,state_cpo_id,form_control_name,form_control_label,image_uploaded');
     $this->db->where('event_id',$event_id);
     $this->db->where('state_cpo_id',$user_id);
     $this->db->where('image_uploaded','1');
     $this->db->order_by("dyfield_id", "asc");
     $obj = $this->db->get('aipscb_19_orgdtl_data');
     if($obj->num_rows() > 0){
       return $obj->result(); 
    }else{
       return NULL;
    }
   }
   function registered_officers_name($event_id,$user_id){



    $sql="SELECT *FROM aipscb_19_orgdtl_data WHERE dyfield_id IN 
    (SELECT `dyfield_id` FROM `aipscb_19_orgdtl_data` WHERE `event_id` = '".$event_id."' AND `state_cpo_id` = '".$user_id."' AND `image_uploaded` = '1' order by dyfield_id asc) 
    AND 
    state_cpo_id='".$user_id."' AND formfield_id IN (SELECT formfield_id FROM `aipscb_19_dy_orgdtl_form_fieldsetup` WHERE dyfield_id IN (SELECT dyfield_id FROM `aipscb_19_dy_orgdtl_fieldsetup_main` WHERE event_id='".$event_id."') AND title_db='name')";
    $obj=$this->db->query($sql);   

    if($obj->num_rows() > 0){
     return $obj->result(); 
 }else{
     return NULL;
 }

}
   function state_cpo_allsport_data_20th_band_clstr2019($event_id){
       $return = array();

       $sql = ' SELECT a.user_id, a.state_cpo_name, ';
       $sql .= ' p.cpo_id, p.status, p.mail_sent ';
       $sql .= ' FROM '.$this->table2.' a ';
       $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
       $sql .= ' WHERE a.is_active = 1 ';

       $obj = $this->db->query($sql);

       if ($obj->num_rows() > 0) {

           $state_cpo_entries = $this->state_cpo_added_player_stats_20th_band_clstr2019($event_id);

           foreach ($obj->result() as $scpo) {
               if ( ! in_array($scpo->user_id, $return)) {
                   $return[$scpo->user_id] = array();
               }

               if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                   $entries = $state_cpo_entries[$scpo->user_id];
               } else {
                   $entries = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
               }

               $return[$scpo->user_id]['user_id'] = $scpo->user_id;
               $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
               $return[$scpo->user_id]['status'] = $scpo->status;
               $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
               $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
               $return[$scpo->user_id]['entries'] = $entries;
           }
       }

       return $return;
   }
   function state_cpo_added_player_stats_20th_band_clstr2019($event_id){
       $events = array();

       $sql=' SELECT user_id, player_gender, ';
       $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](brass_band)[[:>:]]" THEN player_event END) brass_band, ';
       $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](pipe_band)[[:>:]]" THEN player_event END) pipe_band, ';
       $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](bugler)[[:>:]]" THEN player_event END) bugler, ';
       $sql.=' COUNT(player_id) AS all_plyrs ';
       $sql.=' FROM aipscb_19_player_list ';
       $sql.=' WHERE event_id = '.$event_id;
       $sql.=' GROUP BY user_id, player_gender ';

       $obj = $this->db->query($sql);

       if ($obj->num_rows() > 0) {
           foreach ($obj->result() as $scpo) {
               if ( ! array_key_exists($scpo->user_id,$events)) {
                   $events[$scpo->user_id] = array('rd_men'=>0,'rd_women'=>0,'cd_men'=>0,'cd_women'=>0,'ir_men'=>0,'ir_women'=>0,'all_men'=>0,'all_women'=>0);
               }

               if ($scpo->player_gender == 1) {
                   $kw_g = '_men';
               } else {
                   $kw_g = '_women';
               }

               $events[$scpo->user_id]['rd'.$kw_g]  = $scpo->brass_band;
               $events[$scpo->user_id]['cd'.$kw_g]  = $scpo->pipe_band;
               $events[$scpo->user_id]['ir'.$kw_g]  = $scpo->bugler;
               $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
           }
       }

       return $events;
   }

   function state_cpo_allsport_data_commando_clstr2019($event_id){
   $return = array();

   $sql = ' SELECT a.user_id, a.state_cpo_name, ';
   $sql .= ' p.cpo_id, p.status, p.mail_sent ';
   $sql .= ' FROM '.$this->table2.' a ';
   $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
   $sql .= ' WHERE a.is_active = 1 ';

   $obj = $this->db->query($sql);

   if ($obj->num_rows() > 0) {

       $state_cpo_entries = $this->state_cpo_added_player_stats_commando_clstr2019($event_id);

       foreach ($obj->result() as $scpo) {
           if ( ! in_array($scpo->user_id, $return)) {
               $return[$scpo->user_id] = array();
           }

           if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
               $entries = $state_cpo_entries[$scpo->user_id];
           } else {
               $entries = 0;
           }

           $return[$scpo->user_id]['user_id'] = $scpo->user_id;
           $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
           $return[$scpo->user_id]['status'] = $scpo->status;
           $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
           $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
           $return[$scpo->user_id]['entries'] = $entries;
       }
   }

   return $return;
   }

   function state_cpo_added_player_stats_commando_clstr2019($event_id){
       $events = array();

       $events = array();

       $sql=' SELECT user_id, COUNT(player_id) AS all_plyrs ';
       $sql.=' FROM aipscb_19_player_list ';
       $sql.=' WHERE event_id = '.$event_id.' AND player_gender = 1 AND player_event = "cluster_commando_2019" ';
       $sql.=' GROUP BY user_id ';

       $obj = $this->db->query($sql);

       if ($obj->num_rows() > 0) {
           foreach ($obj->result() as $scpo) {
               if ( ! array_key_exists($scpo->user_id,$events)) {
                   $events[$scpo->user_id] = $scpo->all_plyrs;
               }
           }
       }

       return $events;
   }
   function state_cpo_sport_gender_data_commando_clstr2019($gov_org_id=0,$event_id=0){

    $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
    $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
    $_Q_Data .= 'WHERE CAST(a.user_id as CHAR) = "'.$gov_org_id.'" AND event_id = "'.$event_id.'"';
    $Data = $this->db->query($_Q_Data);

    if ($Data->num_rows() != 1) {
        return NULL;
    }

    $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
    $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event = "cluster_commando_2019" AND a.player_gender = "1" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
    $Players = $this->db->query($_Q_Players);

    if ($Players->num_rows() == 0) {
        return NULL;
    }

    return array(
        'gov_org' => $Data->row(),
        'players' => $Players->result()
    );
   }

   function state_cpo_allsport_name_data_36($event_id){
       $sql=' SELECT a.user_id, a.state_cpo_name ';
       $sql.=' FROM aipscb_state_cpo_list a ';
       $sql.=' INNER JOIN ( ';
       $sql.=' SELECT user_id FROM aipscb_19_registered_state_cpo ';
       $sql.=' WHERE event_id = "'.$event_id.'" AND STATUS = "final_submit" ';
       $sql.=' ) b ON a.user_id = b.user_id ';
       $obj = $this->db->query($sql);
       $s_cpo_data = array();
       if ($obj->num_rows() > 0){
           foreach ($obj->result() as $k => $v){
               $s_cpo_data[$v->user_id] = $v->state_cpo_name;
           }
       }
       return $s_cpo_data;
   }

   // Mis Report New

   function state_cpo_allsport_data_dynamic_report2019($event_id){
     $return = array();

     $sql = ' SELECT a.user_id, a.state_cpo_name, ';
     $sql .= ' p.cpo_id, p.status, p.mail_sent ';
     $sql .= ' FROM '.$this->table2.' a ';
     $sql .= ' RIGHT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
     $sql .= ' WHERE a.is_active = 1 ';

     $obj = $this->db->query($sql);

     if ($obj->num_rows() > 0) {


         foreach ($obj->result() as $scpo) {
          
             if ( ! in_array($scpo->user_id, $return)) {
                 $return[$scpo->user_id] = array();
             }
            ///////////////////////////Get Team Manager for all cpo///////////////

             $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
             FROM aipscb_19_orgdtl_data a 
             INNER JOIN (
             SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "name" GROUP BY b.dyfield_id
             ) d  ON a.formfield_id = d.formfield_id 
             WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "name"';

             $obj=$this->db->query($sql);
             $rgdtl['details']=$obj->result();                    
             $x=0;
             $dataIndexedArray=array(0);
             foreach ($rgdtl['details'] as $key => $value_df) {
              $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

              if($value_df->field_title== 'team_manager_details') {

                  $dataIndexedArray[]=0;

              } 

          }                      

          $bulk['team_manager_name']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';


            ///////////////////////////Get Rank of Team Manager for all cpo///////////////
          $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
          FROM aipscb_19_orgdtl_data a 
          INNER JOIN (
          SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "designation" GROUP BY b.dyfield_id
          ) d  ON a.formfield_id = d.formfield_id 
          WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "designation"';

          $obj=$this->db->query($sql);
          $rgdtl['details']=$obj->result();
          $x=0;
          $dataIndexedArray=array(0);
          foreach ($rgdtl['details'] as $key => $value_df) {
             $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

             if($value_df->field_title== 'team_manager_details') {

                 $dataIndexedArray[]=0;

             } 

         }                      

         $bulk['team_manager_designation']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';


         ///////////////////////////Get Mobile No of Team Manager for all cpo///////////////
         $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
         FROM aipscb_19_orgdtl_data a 
         INNER JOIN (
         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = '.$event_id.' AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
         ) d  ON a.formfield_id = d.formfield_id 
         WHERE a.event_id = '.$event_id.' AND a.state_cpo_id = "'.$scpo->user_id.'" AND d.title_db = "mobile_no"';

         $obj=$this->db->query($sql);
         $rgdtl['details']=$obj->result();
         $x=0;
         $dataIndexedArray=array(0);
         foreach ($rgdtl['details'] as $key => $value_df) {
             $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

             if($value_df->field_title== 'team_manager_details') {

                 $dataIndexedArray[]=0;

             } 

         }                      

         $bulk['team_manager_mobile']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
             
         $return[$scpo->user_id]['user_id'] = $scpo->user_id;
         $return[$scpo->user_id]['team_manager_name'] = $bulk['team_manager_name'];
         $return[$scpo->user_id]['team_manager_designation'] = $bulk['team_manager_designation'];
         $return[$scpo->user_id]['team_manager_mobile'] = $bulk['team_manager_mobile'];
         $return[$scpo->user_id]['name'] =  $scpo->state_cpo_name;





     }
 }

 

 return $return;
}

function state_cpo_allsport_data_aqua_cc_wp_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_aqua_cc_wp_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('men_swimming'=>0,'women_swimming'=>0,'men_diving'=>0,'women_diving'=>0,'men_cross_country'=>0,'women_cross_country'=>0,'men_water_polo'=>0,'women_water_polo'=>0,'all_men'=>0,'all_women'=>0);
                   
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

function state_cpo_added_player_stats_aqua_cc_wp_clstr2019($event_id){
        $sports_list = csh_event_34('type_3');
        $sports_regexp = implode('|', csh_event_34('type_2'));

        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        //$sql .= ' WHERE event_id = '.$event_id.' AND player_event REGEXP "[[:<:]]('.$sports_regexp.')[[:>:]]" ';
        $sql .= ' WHERE event_id = '.$event_id.' AND player_event REGEXP "[[:<:]](swimming_free_style_50_mtr_m|swimming_free_style_100_mtr_m|swimming_free_style_200_mtr_m|swimming_free_style_400_mtr_m|swimming_free_style_800_mtr_m|swimming_free_style_1500_mtr_m|swimming_breast_stroke_50_mtr_m|swimming_breast_stroke_100_mtr_m|swimming_breast_stroke_200_mtr_m|swimming_butterfly_50_mtr_m|swimming_butterfly_100_mtr_m|swimming_butterfly_200_mtr_m|swimming_back_stroke_50_mtr_m|swimming_back_stroke_100_mtr_m|swimming_back_stroke_200_mtr_m|swimming_individual_medley_200_mtr_m|swimming_individual_medley_400_mtr_m|swimming_relay_free_style_4x100_mtr_m|swimming_relay_free_style_4x200_mtr_m|swimming_relay_medley_4x100_mtr_m|swimming_free_style_50_mtr_reserve_m|swimming_free_style_100_mtr_reserve_m|swimming_free_style_200_mtr_reserve_m|swimming_free_style_400_mtr_reserve_m|swimming_free_style_800_mtr_reserve_m|swimming_free_style_1500_mtr_reserve_m|swimming_breast_stroke_50_mtr_reserve_m|swimming_breast_stroke_100_mtr_reserve_m|swimming_breast_stroke_200_mtr_reserve_m|swimming_butterfly_50_mtr_reserve_m|swimming_butterfly_100_mtr_reserve_m|swimming_butterfly_200_mtr_reserve_m|swimming_back_stroke_50_mtr_reserve_m|swimming_back_stroke_100_mtr_reserve_m|swimming_back_stroke_200_mtr_reserve_m|swimming_individual_medley_200_mtr_reserve_m|swimming_individual_medley_400_mtr_reserve_m|swimming_relay_free_style_4x100_mtr_reserve_m|swimming_relay_free_style_4x200_mtr_reserve_m|swimming_relay_medley_4x100_mtr_reserve_m|swimming_free_style_50_mtr_w|swimming_free_style_100_mtr_w|swimming_free_style_200_mtr_w|swimming_free_style_400_mtr_w|swimming_free_style_800_mtr_w|swimming_free_style_1500_mtr_w|swimming_breast_stroke_50_mtr_w|swimming_breast_stroke_100_mtr_w|swimming_breast_stroke_200_mtr_w|swimming_butterfly_50_mtr_w|swimming_butterfly_100_mtr_w|swimming_butterfly_200_mtr_w|swimming_back_stroke_50_mtr_w|swimming_back_stroke_100_mtr_w|swimming_back_stroke_200_mtr_w|swimming_individual_medley_200_mtr_w|swimming_individual_medley_400_mtr_w|swimming_relay_free_style_4x100_mtr_w|swimming_relay_free_style_4x200_mtr_w|
        swimming_relay_medley_4x100_mtr_w|swimming_free_style_100_mtr_reserve_w|swimming_free_style_200_mtr_reserve_w|swimming_free_style_400_mtr_reserve_w|swimming_free_style_800_mtr_reserve_w|swimming_free_style_1500_mtr_reserve_w|swimming_breast_stroke_50_mtr_reserve_w|swimming_breast_stroke_100_mtr_reserve_w|swimming_breast_stroke_200_mtr_reserve_w|swimming_butterfly_50_mtr_reserve_w|swimming_butterfly_100_mtr_reserve_w|swimming_butterfly_200_mtr_reserve_w|swimming_back_stroke_50_mtr_reserve_w|swimming_back_stroke_100_mtr_reserve_w|swimming_back_stroke_200_mtr_reserve_w|swimming_individual_medley_200_mtr_reserve_w|swimming_individual_medley_400_mtr_reserve_w|swimming_relay_free_style_4x100_mtr_reserve_w|swimming_relay_free_style_4x200_mtr_reserve_w|swimming_relay_medley_4x100_mtr_reserve_w|diving_spring_board_01_mtr_m|diving_spring_board_03_mtr_m|diving_high_board_10_mtr_m|diving_spring_board_01_mtr_reserve_m|diving_spring_board_03_mtr_reserve_m|diving_high_board_10_mtr_reserve_m|diving_spring_board_01_mtr_w|
        diving_spring_board_03_mtr_w|diving_high_board_10_mtr_w|diving_spring_board_01_mtr_reserve_w|diving_spring_board_03_mtr_reserve_w|diving_high_board_10_mtr_reserve_w|cross_country_cls_aq19_m|cross_country_cls_aq19_reserve_m|water_polo_cls_aq19_m|water_polo_cls_aq19_reserve_m|water_polo_cls_aq19_w|
        water_polo_cls_aq19_reserve_w)[[:>:]]" ';
        $obj  = $this->db->query($sql);

        $loop = array();

        foreach ($obj->result() as $player)
        {

            $loop[$player->user_id] = array(
                'swimming'      => array('men'=>array(),'women'=>array()),
                'diving' => array('men'=>array(),'women'=>array()),
                'cross_country' => array('men'=>array(),'women'=>array()), 
                'water_polo' => array('men'=>array(),'women'=>array()),
                'all'            => array('men'=>0,'women'=>0)
            );

            //$loop[$player->user_id] = array('swimming'=>array(),'diving'=>array(),'cross_country'=>array(),'water_polo'=>array(),'all'=>0);
        }


        foreach ($obj->result() as $player)
        {
            $g = $player->player_gender == 1 ? 'men' : 'women';

            $added_tournament = explode('|', ($player->player_event));
          
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ($tm_data['s'] == 'swimming' || $tm_data['s'] == 'diving' || $tm_data['s'] == 'cross_country' || $tm_data['s'] == 'water_polo' )
                    {
                        if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                        {
                           
                           $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                        }
                    }
                }
            }


            // if (in_array('cross_country_cls_aq19',$added_tournament))
            // {
            //     if ( ! in_array($player->player_id,$loop[$player->user_id]['cross_country']))
            //     {
            //         $loop[$player->user_id]['cross_country'][$tm_data['g']][] = $player->player_id;
            //     }
            // }

            // if (in_array('water_polo_cls_aq19',$added_tournament))
            // {
            //     if ( ! in_array($player->player_id,$loop[$player->user_id]['water_polo']))
            //     {
            //         $loop[$player->user_id]['water_polo'][$tm_data['g']][] = $player->player_id;
            //     }
            // }

            $loop[$player->user_id]['all'][$g]++;
        }

       


        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['swimming']['men']      = count($players['swimming']['men']);
            $loop[$user_id]['swimming']['women']      = count($players['swimming']['women']);
            $loop[$user_id]['diving']['men']        = count($players['diving']['men']);
            $loop[$user_id]['diving']['women']        = count($players['diving']['women']);
            $loop[$user_id]['cross_country']['men'] = count($players['cross_country']['men']);
            $loop[$user_id]['cross_country']['women'] = count($players['cross_country']['women']);
            $loop[$user_id]['water_polo']['men']    = count($players['water_polo']['men']);
            $loop[$user_id]['water_polo']['women']    = count($players['water_polo']['women']);
        }

//echo "<pre>";
       //print_r($loop);

        return $loop;
    }

function state_cpo_sport_gender_data_aqua_cc_wp_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'swimming' => 'Swimming',
            'diving' => 'Diving',
            'cross_country' => 'Cross Country',
            'water_polo' => 'Water Polo'
        );

        $gender_name = array(
         1 => 'Male',
         2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        
        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

function state_cpo_allsport_data_watersports_clstr2019($event_id){


    $return = array();

    $sql = ' SELECT a.user_id, a.state_cpo_name, ';
    $sql .= ' p.cpo_id, p.status, p.mail_sent ';
    $sql .= ' FROM '.$this->table2.' a ';
    $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
    $sql .= ' WHERE a.is_active = 1 ';

    $obj = $this->db->query($sql);

    if ($obj->num_rows() > 0) {

        $state_cpo_entries = $this->state_cpo_added_player_stats_watersports_clstr2019($event_id);

        foreach ($obj->result() as $scpo) {
            if ( ! in_array($scpo->user_id, $return)) {
                $return[$scpo->user_id] = array();
            }

            if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                $entries = $state_cpo_entries[$scpo->user_id];
            } else {
               // $entries = array('kayaking'=>0,'canoeing'=>0,'rowing'=>0,'all'=>0);
                $entries = array('men_kayaking'=>0,'women_kayaking'=>0,'men_canoeing'=>0,'women_canoeing'=>0,'men_rowing'=>0,'women_rowing'=>0,'all_men'=>0,'all_women'=>0);
            }

            $return[$scpo->user_id]['user_id'] = $scpo->user_id;
            $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
            $return[$scpo->user_id]['status'] = $scpo->status;
            $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
            $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
            $return[$scpo->user_id]['entries'] = $entries;
        }
    }

    return $return;

    }

function state_cpo_added_player_stats_watersports_clstr2019($event_id){

            $sports_list = csh_event_27('type_3');
            $sports_regexp = implode('|', csh_event_27('type_2'));
    
            $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
                $sql .= ' WHERE event_id = '.$event_id.' AND player_event REGEXP "[[:<:]](kayaking_k_m-1-200-mtr|kayaking_k_m-2-200-mtr|kayaking_k_m-4-200-mtr|kayaking_k_m-1-500-mtr|kayaking_k_m-2-500-mtr|kayaking_k_m-4-500-mtr|kayaking_k_m-1-1000-mtr|kayaking_k_m-2-1000-mtr|kayaking_k_m-4-1000-mtr|canoeing_c_m-1-200-mtr|canoeing_c_m-2-200-mtr|canoeing_c_m-4-200-mtr|canoeing_c_m-1-500-mtr|canoeing_c_m-2-500-mtr|canoeing_c_m-4-500-mtr|canoeing_c_m-1-1000-mtr|canoeing_c_m-2-1000-mtr|canoeing_c_m-4-1000-mtr|rowing_single_m-scull-500-mtr|rowing_double_m-scull-500-mtr|rowing_coxless_m-pair-500-mtr|rowing_coxless_m-four-500-mtr|rowing_single_m-scull-2000-mtr|rowing_double_m-scull-2000-mtr|rowing_coxless_m-pair-2000-mtr|rowing_coxless_m-four-2000-mtr | kayaking_k_w-1-200-mtr|kayaking_k_w-2-200-mtr|kayaking_k_w-4-200-mtr|kayaking_k_w-1-500-mtr|kayaking_k_w-2-500-mtr|kayaking_k_w-4-500-mtr|kayaking_k_w-1-1000-mtr|kayaking_k_w-2-1000-mtr|kayaking_k_w-4-1000-mtr|canoeing_c_w-1-200-mtr|canoeing_c_w-2-200-mtr|canoeing_c_w-4-200-mtr|canoeing_c_w-1-500-mtr|canoeing_c_w-2-500-mtr|canoeing_c_w-4-500-mtr|canoeing_c_w-1-1000-mtr|canoeing_c_w-2-1000-mtr|canoeing_c_w-4-1000-mtr|rowing_single_w-scull-500-mtr|rowing_double_w-scull-500-mtr|rowing_coxless_w-pair-500-mtr|rowing_coxless_w-four-500-mtr|rowing_single_w-scull-2000-mtr|rowing_double_w-scull-2000-mtr|rowing_coxless_w-pair-2000-mtr|rowing_coxless_w-four-2000-mtr)[[:>:]]" ';

                

            $obj  = $this->db->query($sql);

            $loop = array();
           
            foreach ($obj->result() as $player)
            {
               
                $loop[$player->user_id] = array(
                    'kayaking'      => array('men'=>array(),'women'=>array()),
                    'canoeing' => array('men'=>array(),'women'=>array()),
                    'rowing'         => array('men'=>array(),'women'=>array()), 
                    'all'            => array('men'=>0,'women'=>0)
                );
            }

            foreach ($obj->result() as $player)
            {
                $g = $player->player_gender == 1 ? 'men' : 'women';

                $added_tournament = explode('|', ($player->player_event));
              
                foreach ($added_tournament as $tournament)
                {
                    if (array_key_exists($tournament,$sports_list))
                    {
                        $tm_data = $sports_list[$tournament];
                     
                        if ($tm_data['s'] == 'kayaking' || $tm_data['s'] == 'canoeing' || $tm_data['s'] == 'rowing' )
                        {
                            if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                            {
                               
                               $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                            }
                        }
                    }
                }

                $loop[$player->user_id]['all'][$g]++;
            }

            foreach ($loop as $user_id => $players)
            {
                $loop[$user_id]['kayaking']['men']        = count($players['kayaking']['men']);
                $loop[$user_id]['kayaking']['women']      = count($players['kayaking']['women']);
                $loop[$user_id]['canoeing']['men']   = count($players['canoeing']['men']);
                $loop[$user_id]['canoeing']['women'] = count($players['canoeing']['women']);
                $loop[$user_id]['rowing']['men']           = count($players['rowing']['men']);
                $loop[$user_id]['rowing']['women']         = count($players['rowing']['women']);           
                
            }

            return $loop;

    }

    function state_cpo_sport_gender_data_watersports_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
    $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
    $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
    $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
    $Data = $this->db->query($_Q_Data);

    if ($Data->num_rows() != 1) {
        return NULL;
    }

    $sport_name = array(
        'kayaking'       => 'Kayaking',
        'canoeing'  => 'canoeing',
        'rowing'          => 'Rowing'
    );

    $gender_name = array(
        1 => 'Male',
        2 => 'Female'
    );

    if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
        return NULL;
    }

    $sport_name  = $sport_name[$sport];
    $gender_name = $gender_name[$gender];

    $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
    $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
    $Players = $this->db->query($_Q_Players);

    if ($Players->num_rows() == 0) {
        return NULL;
    }

    return array(
        'gov_org' => $Data->row(),
        'players' => $Players->result()
    );
    }

    // 20th Lawn Tennis Tournament 2019 by ravi
    function state_cpo_allsport_data_lawn_tennis_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_lawn_tennis_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('tc_men'=>0,'tc_women'=>0,'os_men'=>0,'os_women'=>0,'od_men'=>0,'od_women'=>0,'vs_men'=>0,'vs_women'=>0,'vd_men'=>0,'vd_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    function state_cpo_added_player_stats_lawn_tennis_clstr2019($event_id){
        $events = array();

        $sql=' SELECT user_id, player_gender, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](team_championship)[[:>:]]" THEN player_event END) team_championship, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](open_singles)[[:>:]]" THEN player_event END) open_singles, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](open_doubles)[[:>:]]" THEN player_event END) open_doubles, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](veteran_singles_50_plus)[[:>:]]" THEN player_event END) veteran_singles_50_plus, ';
        $sql.=' COUNT(CASE WHEN player_event REGEXP "[[:<:]](veteran_doubles_50_plus)[[:>:]]" THEN player_event END) veteran_doubles_50_plus, ';

        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('tc_men'=>0,'tc_women'=>0,'os_men'=>0,'os_women'=>0,'od_men'=>0,'od_women'=>0,'vs_men'=>0,'vs_women'=>0,'vd_men'=>0,'vd_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }

                $events[$scpo->user_id]['tc'.$kw_g]  = $scpo->team_championship;
                $events[$scpo->user_id]['os'.$kw_g]  = $scpo->open_singles;
                $events[$scpo->user_id]['od'.$kw_g]  = $scpo->open_doubles;
                $events[$scpo->user_id]['vs'.$kw_g]  = $scpo->veteran_singles_50_plus;
                $events[$scpo->user_id]['vd'.$kw_g]  = $scpo->veteran_doubles_50_plus;               
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }

        return $events;
    }
    function state_cpo_sport_gender_data_lawn_tennis_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

      $sport_name = array(
                     'team_championship' => 'Team Championship',
                     'open_singles' => 'Open Singles',
                     'open_doubles' => 'Open Doubles',
                     'veteran_singles_50_plus' => 'Veteran Singles 50+',
                     'veteran_doubles_50_plus' => 'Veteran Doubles 50+'

                 );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id ='.$event_id.' AND a.player_event REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

    // 12th Badminton Tournament 2019 by ravi
    function state_cpo_allsport_data_12th_badminton_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_12th_badminton_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('go_men'=>0,'go_women'=>0,'ngo_men'=>0,'ngo_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    function state_cpo_added_player_stats_12th_badminton_clstr2019($event_id){
        $events = array();

        $sql=' SELECT user_id, player_gender, ';
       // $sql.=' COUNT(CASE WHEN player_event LIKE "%_go%"  ';
        $sql.=' COUNT(CASE WHEN extra_field_data REGEXP "[[:<:]](go)[[:>:]]" THEN extra_field_data END) go, ';
        $sql.=' COUNT(CASE WHEN extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" THEN extra_field_data END) ngo, ';
      //  $sql.=' COUNT(CASE WHEN extra_field_data like "%go1%" THEN extra_field_data END) go, ';
       // $sql.=' COUNT(CASE WHEN extra_field_data like "%ngo1%" THEN extra_field_data END) ngo, ';
        $sql.=' COUNT(player_id) AS all_plyrs ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id;
        $sql.=' GROUP BY user_id, player_gender ';





        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            foreach ($obj->result() as $scpo) {
                if ( ! array_key_exists($scpo->user_id,$events)) {
                    $events[$scpo->user_id] = array('go_men'=>0,'go_women'=>0,'ngo_men'=>0,'ngo_women'=>0,'all_men'=>0,'all_women'=>0);
                }

                if ($scpo->player_gender == 1) {
                    $kw_g = '_men';
                } else {
                    $kw_g = '_women';
                }
              //  echo"<pre>";
                //print_r($scpo);
                $events[$scpo->user_id]['go'.$kw_g]  = $scpo->go;
                $events[$scpo->user_id]['ngo'.$kw_g]  = $scpo->ngo;
            
                $events[$scpo->user_id]['all'.$kw_g] = $scpo->all_plyrs;
            }
        }
    
        return $events;
    }

    function state_cpo_sport_gender_data_badminton_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'go' => 'GO',
            'ngo' => 'NGO'
        );
        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id ='.$event_id.' AND a.extra_field_data REGEXP  "[[:<:]]('.$sport.')[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function convert_event_text($text){

    }
    function state_cpo_allsport_data_shooting_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_shooting_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array('men'=>0,'women'=>0);
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }
    function state_cpo_added_player_stats_shooting_clstr2019($event_id){
        $sql  = ' SELECT user_id, player_gender, COUNT(player_id) AS all_plyrs ';
        $sql .= ' FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id;
        $sql .= ' AND player_event REGEXP "[[:<:]](177_air_rifle_10m_1_int|177_air_rifle_10m_2_int|22_free_std_rifle_prone_50m_1_int|22_free_std_rifle_prone_50m_2_int|22_free_std_rifle_3_position_50m_1_int|22_free_std_rifle_3_position_50m_2_int|big_bore_free_rifle_prone_300m_1_int|big_bore_free_rifle_prone_300m_2_int|big_bore_free_rifle_3_position_300m_1_int|big_bore_free_rifle_3_position_300m_2_int|177_air_pistol_10m_1_int|177_air_pistol_10m_2_int|22_std_pistol_25m_1_int|22_rapid_fire_pistol_25m_1_int|center_fire_pistol_25m_1_int|22_sports_pistol_25m_2_int|22_free_pistol_50m_1_int)[[:>:]]" ';
        $sql .= ' GROUP BY user_id, player_gender ';

        $obj  = $this->db->query($sql);

        $loop = array();
    
        foreach ($obj->result() as $player)
        {
            if ( ! array_key_exists($player->user_id,$loop))
            {
                $loop[$player->user_id] = array('men'=>0,'women'=>0);
            }

            if ($player->player_gender == 1)
            {
                $loop[$player->user_id]['men'] = $player->all_plyrs;
            }
            else if ($player->player_gender == 2)
            {
                $loop[$player->user_id]['women'] = $player->all_plyrs;
            }
        }

        return $loop;
    }

    function state_cpo_sport_gender_data_shooting_clstr2019($gov_org_id=0,$event_id=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE CAST(a.user_id as CHAR) = "'.$gov_org_id.'" AND event_id = "'.$event_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event REGEXP "[[:<:]](177_air_rifle_10m_1_int|177_air_rifle_10m_2_int|22_free_std_rifle_prone_50m_1_int|22_free_std_rifle_prone_50m_2_int|22_free_std_rifle_3_position_50m_1_int|22_free_std_rifle_3_position_50m_2_int|big_bore_free_rifle_prone_300m_1_int|big_bore_free_rifle_prone_300m_2_int|big_bore_free_rifle_3_position_300m_1_int|big_bore_free_rifle_3_position_300m_2_int|177_air_pistol_10m_1_int|177_air_pistol_10m_2_int|22_std_pistol_25m_1_int|22_rapid_fire_pistol_25m_1_int|center_fire_pistol_25m_1_int|22_sports_pistol_25m_2_int|22_free_pistol_50m_1_int)[[:>:]]" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }

    function state_cpo_allsport_data_volleyball_clstr2019($event_id){
        $return = array();

        $sql = ' SELECT a.user_id, a.state_cpo_name, ';
        $sql .= ' p.cpo_id, p.status, p.mail_sent ';
        $sql .= ' FROM '.$this->table2.' a ';
        $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
        $sql .= ' WHERE a.is_active = 1 ';

        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {

            $state_cpo_entries = $this->state_cpo_added_player_stats_volleyball_clstr2019($event_id);

            foreach ($obj->result() as $scpo) {
                if ( ! in_array($scpo->user_id, $return)) {
                    $return[$scpo->user_id] = array();
                }

                if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                    $entries = $state_cpo_entries[$scpo->user_id];
                } else {
                    $entries = array(
                        'volleyball' => array('men'=>0,'women'=>0),
                        'basketball' => array('men'=>0,'women'=>0),
                        'handball'   => array('men'=>0,'women'=>0),
                        'yoga'       => array('men'=>0,'women'=>0),
                        'all'        => array('men'=>0,'women'=>0)
                 );
                }

                $return[$scpo->user_id]['user_id'] = $scpo->user_id;
                $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
                $return[$scpo->user_id]['status'] = $scpo->status;
                $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
                $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
                $return[$scpo->user_id]['entries'] = $entries;
            }
        }

        return $return;
    }

    function state_cpo_added_player_stats_volleyball_clstr2019($event_id){
        $sports_list = csh_event_30('type_3');
        $sports_regexp = implode('|', csh_event_30('type_2'));

        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND (player_event REGEXP "[[:<:]]('.$sports_regexp.')[[:>:]]") ';
        $obj  = $this->db->query($sql);

        $loop = array();
    
        foreach ($obj->result() as $player)
        {
           $loop[$player->user_id] = array(
               'volleyball' => array('men'=>array(),'women'=>array()),
               'basketball' => array('men'=>array(),'women'=>array()),
               'handball'   => array('men'=>array(),'women'=>array()),
               'yoga'       => array('men'=>array(),'women'=>array()),
               'all'        => array('men'=>0,'women'=>0)
           );
       }

        foreach ($obj->result() as $player)
        {
            $added_tournament = explode('|', ($player->player_event));

            $g = $player->player_gender == 1 ? 'men' : 'women';

            if (in_array('volleyball_cls_vb19',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['volleyball'][$g]))
                {
                    $loop[$player->user_id]['volleyball'][$g][] = $player->player_id;
                }
            }

            if (in_array('basketball_cls_vb19',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['basketball'][$g]))
                {
                    $loop[$player->user_id]['basketball'][$g][] = $player->player_id;
                }
            }

            if (in_array('handball_cls_vb19',$added_tournament))
            {
                if ( ! in_array($player->player_id,$loop[$player->user_id]['handball'][$g]))
                {
                    $loop[$player->user_id]['handball'][$g][] = $player->player_id;
                }
            }

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                    {
                        $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                    }
                }
            }

            $loop[$player->user_id]['all'][$g]++;
        }

        foreach ($loop as $user_id => $players)
        {
            $loop[$user_id]['volleyball']['men']   = count($players['volleyball']['men']);
            $loop[$user_id]['volleyball']['women'] = count($players['volleyball']['women']);
            $loop[$user_id]['basketball']['men']   = count($players['basketball']['men']);
            $loop[$user_id]['basketball']['women'] = count($players['basketball']['women']);
            $loop[$user_id]['handball']['men']     = count($players['handball']['men']);
            $loop[$user_id]['handball']['women']   = count($players['handball']['women']);
            $loop[$user_id]['yoga']['men']         = count($players['yoga']['men']);
            $loop[$user_id]['yoga']['women']       = count($players['yoga']['women']);
        }

        return $loop;
    }

    function state_cpo_sport_gender_data_volleyball_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
        $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
        $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
        $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
        $Data = $this->db->query($_Q_Data);

        if ($Data->num_rows() != 1) {
            return NULL;
        }

        $sport_name = array(
            'volleyball' => 'Volleyball',
            'basketball' => 'Basketball',
            'handball' => 'Handball',
            'yoga' => 'Yoga'
        );

        $gender_name = array(
            1 => 'Male',
            2 => 'Female'
        );

        if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
            return NULL;
        }

        $sport_name  = $sport_name[$sport];
        $gender_name = $gender_name[$gender];

        $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
        $Players = $this->db->query($_Q_Players);

        if ($Players->num_rows() == 0) {
            return NULL;
        }

        return array(
            'gov_org' => $Data->row(),
            'players' => $Players->result()
        );
    }
    function state_cpo_allsport_name_data_20($event_id){
        $sql=' SELECT a.user_id, a.state_cpo_name ';
        $sql.=' FROM aipscb_state_cpo_list a ';
        $sql.=' INNER JOIN ( ';
        $sql.=' SELECT user_id FROM aipscb_19_registered_state_cpo ';
        $sql.=' WHERE event_id = "'.$event_id.'" AND STATUS = "final_submit" ';
        $sql.=' ) b ON a.user_id = b.user_id ';
        $obj = $this->db->query($sql);
        $s_cpo_data = array();
        if ($obj->num_rows() > 0){
            foreach ($obj->result() as $k => $v){
                $s_cpo_data[$v->user_id] = $v->state_cpo_name;
            }
        }
        return $s_cpo_data;
    }

function state_cpo_allsport_data_shooting_aipdm_clstr2019($event_id){
    $return = array();
    $sql = ' SELECT a.user_id, a.state_cpo_name, ';
    $sql .= ' p.cpo_id, p.status, p.mail_sent ';
    $sql .= ' FROM '.$this->table2.' a ';
    $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
    $sql .= ' WHERE a.is_active = 1 ';

    $obj = $this->db->query($sql);

    if ($obj->num_rows() > 0) {

        $state_cpo_entries = $this->state_cpo_added_player_stats_shooting_aipdm_clstr2019($event_id);

        foreach ($obj->result() as $scpo) {
            if ( ! in_array($scpo->user_id, $return)) {
                $return[$scpo->user_id] = array();
            }

            if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                $entries = $state_cpo_entries[$scpo->user_id];
            } else {
                       // $entries = array('kayaking'=>0,'canoeing'=>0,'rowing'=>0,'all'=>0);
                $entries = array('men_rifle'=>0,'women_rifle'=>0,'men_revolver'=>0,'women_revolver'=>0,'men_carbine'=>0,'women_carbine'=>0,'all_men'=>0,'all_women'=>0);
            }

            $return[$scpo->user_id]['user_id'] = $scpo->user_id;
            $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
            $return[$scpo->user_id]['status'] = $scpo->status;
            $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
            $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
            $return[$scpo->user_id]['entries'] = $entries;
        }
    }

    return $return;

            }
function state_cpo_added_player_stats_shooting_aipdm_clstr2019($event_id){

        $sports_list = csh_event_22('type_1');
        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND player_event REGEXP "[[:<:]](rifle_100_standing_m|rifle_200_kneeling_m|rifle_300_prone_position_m|rifle_300_snap_shooting_m|rifle_300_mtr3_positions_m|revolver_15_yards_squating_m|revolver_25_yards_quick_reflex_m|revolver_40_to_30_yards_run_shot_m|revolver_50_yards_snap_shooting_m|carbine_25_yards_batle_crouch_m|carbine_40_yards_standing_m|carbine_50_yards_kneeling_m|carbine_50_yards_snap_shooting_m|
        rifle_100_standing_w|rifle_200_kneeling_w|rifle_300_prone_position_w|rifle_300_snap_shooting_w|rifle_300_mtr3_positions_w|revolver_15_yards_squating_w|revolver_25_yards_quick_reflex_w|revolver_40_to_30_yards_run_shot_w|revolver_50_yards_snap_shooting_w|carbine_25_yards_batle_crouch_w|carbine_40_yards_standing_w|carbine_50_yards_kneeling_w|carbine_50_yards_snap_shooting_w)[[:>:]]" ';



        $obj  = $this->db->query($sql);

        $loop = array();

        foreach ($obj->result() as $player)
        {

            $loop[$player->user_id] = array(
                'rifle'      => array('men'=>array(),'women'=>array()),
                'revolver' => array('men'=>array(),'women'=>array()),
                'carbine'         => array('men'=>array(),'women'=>array()), 
                'all'            => array('men'=>0,'women'=>0)
            );
        }

        foreach ($obj->result() as $player)
        {
            $g = $player->player_gender == 1 ? 'men' : 'women';

            $added_tournament = explode('|', ($player->player_event));

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ($tm_data['s'] == 'rifle' || $tm_data['s'] == 'revolver' || $tm_data['s'] == 'carbine' )
                    {
                        if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                        {

                           $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                       }
                   }
               }
           }

           $loop[$player->user_id]['all'][$g]++;
       }

       foreach ($loop as $user_id => $players){
            $loop[$user_id]['rifle']['men']        = count($players['rifle']['men']);
            $loop[$user_id]['rifle']['women']      = count($players['rifle']['women']);
            $loop[$user_id]['revolver']['men']   = count($players['revolver']['men']);
            $loop[$user_id]['revolver']['women'] = count($players['revolver']['women']);
            $loop[$user_id]['carbine']['men']           = count($players['carbine']['men']);
            $loop[$user_id]['carbine']['women']         = count($players['carbine']['women']);     
        }

    return $loop;

}
function state_cpo_sport_gender_data_shooting_aipdm_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
    $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
    $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
    $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
    $Data = $this->db->query($_Q_Data);

    if ($Data->num_rows() != 1) {
        return NULL;
    }

    $sport_name = array(
        'rifle'       => 'Rifle',
        'revolver'  => 'Revolver/Pistol',
        'carbine'          => 'Carbine/Stengun'
    );

    $gender_name = array(
        1 => 'Male',
        2 => 'Female'
    );

    if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
        return NULL;
    }

    $sport_name  = $sport_name[$sport];
    $gender_name = $gender_name[$gender];

    $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
    $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
    $Players = $this->db->query($_Q_Players);

    if ($Players->num_rows() == 0) {
        return NULL;
    }

    return array(
        'gov_org' => $Data->row(),
        'players' => $Players->result()
    );
}

function get_event_if_tournament_active($event_id)
{
    $sql=' SELECT 1 FROM aipscb_19_events';
    $sql.=' WHERE event_id = "'.$event_id.'" AND status = "1" ';
    $sql.=' AND dt_active_reg_from <= CURDATE() ';
    $sql.=' AND ta_end_dt >= CURDATE() ';
    $obj = $this->db->query($sql);
    return $obj->num_rows() == 1 ? true : false;
}


function state_cpo_allsport_data_athletics_clstr2019($event_id){
    $return = array();
    $sql = ' SELECT a.user_id, a.state_cpo_name, ';
    $sql .= ' p.cpo_id, p.status, p.mail_sent ';
    $sql .= ' FROM '.$this->table2.' a ';
    $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
    $sql .= ' WHERE a.is_active = 1 ';

    $obj = $this->db->query($sql);

    if ($obj->num_rows() > 0) {

        $state_cpo_entries = $this->state_cpo_added_player_stats_athletics_clstr2019($event_id);

        foreach ($obj->result() as $scpo) {
            if ( ! in_array($scpo->user_id, $return)) {
                $return[$scpo->user_id] = array();
            }

            if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                $entries = $state_cpo_entries[$scpo->user_id];
            } else {
                       // $entries = array('kayaking'=>0,'canoeing'=>0,'rowing'=>0,'all'=>0);
                $entries = array('men_track'=>0,'women_track'=>0,'men_field'=>0,'women_field'=>0,'all_men'=>0,'all_women'=>0);
            }

            $return[$scpo->user_id]['user_id'] = $scpo->user_id;
            $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
            $return[$scpo->user_id]['status'] = $scpo->status;
            $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
            $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
            $return[$scpo->user_id]['entries'] = $entries;
        }
    }

    return $return;

            }
function state_cpo_added_player_stats_athletics_clstr2019($event_id){

        $sports_list = csh_event_23('type_1');
        $sql  = ' SELECT user_id,player_id,player_name,player_rank,player_event,player_gender FROM aipscb_19_player_list ';
        $sql .= ' WHERE event_id = '.$event_id.' AND player_event REGEXP "[[:<:]](track_100_mtr_run_m|track_200_mtr_run_m|track_400_mtr_run_m|track_800_mtr_run_m|track_1500_mtr_run_m|track_5000_mtr_run_m|track_10000_mtr_run_m|track_110_mtr_hurdles_m|track_400_mtr_hurdles_m|track_3000_mtr_steeple_chase_m|track_marathon_m|track_20km_walk_m|track_decathlon_m|track_4x100_mtr_relay_m|track_4x400_mtr_relay_m|track_100_mtr_run_reserve_m|track_200_mtr_run_reserve_m|track_400_mtr_run_reserve_m|track_800_mtr_run_reserve_m|track_1500_mtr_run_reserve_m|track_5000_mtr_run_reserve_m|track_10000_mtr_run_reserve_m|track_110_mtr_hurdles_reserve_m|track_400_mtr_hurdles_reserve_m|track_3000_mtr_steeple_chase_reserve_m|track_marathon_reserve_m|track_20km_walk_reserve_m|track_decathlon_reserve_m|track_4x100_mtr_relay_reserve_m|track_4x400_mtr_relay_reserve_m|track_100_mtr_run_reserve_w|track_200_mtr_run_reserve_w|track_400_mtr_run_reserve_w|track_800_mtr_run_reserve_w|track_1500_mtr_run_reserve_w|track_5000_mtr_run_reserve_w|track_10000_mtr_run_reserve_w|track_100_mtr_hurdles_reserve_w|track_400_mtr_hurdles_reserve_w|track_3000_mtr_steeple_chase_reserve_w|track_marathon_reserve_w|track_10km_walk_reserve_w|track_decathlon_reserve_w|track_4x100_mtr_relay_reserve_w|track_4x400_mtr_relay_reserve_w|field_long_jump_reserve_m|field_high_jump_reserve_m|field_triple_jump_reserve_m|field_pole_vault_reserve_m|field_shot_put_reserve_m|field_discus_throw_reserve_m|field_hammer_throw_reserve_m|field_jeevlin_throw_reserve_m|field_long_jump_reserve_w|field_high_jump_reserve_w|field_triple_jump_reserve_w|field_pole_vault_reserve_w|field_shot_put_reserve_w|field_discus_throw_reserve_w|field_hammer_throw_reserve_w|field_jeevlin_throw_reserve_w|track_100_mtr_run_w|track_200_mtr_run_w|track_400_mtr_run_w|track_800_mtr_run_w|track_1500_mtr_run_w|track_5000_mtr_run_w|track_10000_mtr_run_w|track_100_mtr_hurdles_w|track_400_mtr_hurdles_w|track_3000_mtr_steeple_chase_w|track_marathon_w|track_10km_walk_w|track_decathlon_w|track_4x100_mtr_relay_w|track_4x400_mtr_relay_w|field_long_jump_m|field_high_jump_m|field_triple_jump_m|field_pole_vault_m|field_shot_put_m|field_discus_throw_m|field_hammer_throw_m|field_jeevlin_throw_m|field_long_jump_w|field_high_jump_w|field_triple_jump_w|field_pole_vault_w|field_shot_put_w|field_discus_throw_w|field_hammer_throw_w|field_jeevlin_throw_w)[[:>:]]" ';



        $obj  = $this->db->query($sql);

        $loop = array();

        foreach ($obj->result() as $player)
        {

            $loop[$player->user_id] = array(
                'track'      => array('men'=>array(),'women'=>array()),
                'field' => array('men'=>array(),'women'=>array()), 
                'all'            => array('men'=>0,'women'=>0)
            );
        }

        foreach ($obj->result() as $player)
        {
            $g = $player->player_gender == 1 ? 'men' : 'women';

            $added_tournament = explode('|', ($player->player_event));

            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$sports_list))
                {
                    $tm_data = $sports_list[$tournament];

                    if ($tm_data['s'] == 'track' || $tm_data['s'] == 'field' )
                    {
                        if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['s']][$tm_data['g']]))
                        {

                           $loop[$player->user_id][$tm_data['s']][$tm_data['g']][] = $player->player_id;
                       }
                   }
               }
           }

           $loop[$player->user_id]['all'][$g]++;
       }

       foreach ($loop as $user_id => $players){
            $loop[$user_id]['track']['men']        = count($players['track']['men']);
            $loop[$user_id]['track']['women']      = count($players['track']['women']);
            $loop[$user_id]['field']['men']   = count($players['field']['men']);
            $loop[$user_id]['field']['women'] = count($players['field']['women']);
                
        }

    return $loop;

}

function state_cpo_sport_gender_data_athletics_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
    $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
    $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
    $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
    $Data = $this->db->query($_Q_Data);

    if ($Data->num_rows() != 1) {
        return NULL;
    }

    $sport_name = array(
        'track'       => 'Track',
        'field'  => 'field'
    );

    $gender_name = array(
        1 => 'Male',
        2 => 'Female'
    );

    if (!isset($sport_name[$sport]) || !isset($gender_name[$gender])) {
        return NULL;
    }

    $sport_name  = $sport_name[$sport];
    $gender_name = $gender_name[$gender];

    $_Q_Players = 'SELECT a.player_id,a.player_name,a.player_event,a.status,a.image_uploaded,a.image_path,a.image_name FROM '.$this->table8.' a ';
    $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
    $Players = $this->db->query($_Q_Players);

    if ($Players->num_rows() == 0) {
        return NULL;
    }

    return array(
        'gov_org' => $Data->row(),
        'players' => $Players->result()
    );
}

function state_cpo_allsport_data_dutymeet_clstr2019($event_id){
    $return = array();

    $sql = ' SELECT a.user_id, a.state_cpo_name, ';
    $sql .= ' p.cpo_id, p.status, p.mail_sent, p.preceipt_upld, p.signed_doc_upld ';
    $sql .= ' FROM '.$this->table2.' a ';
    $sql .= ' LEFT JOIN (SELECT user_id as cpo_id, status, mail_sent, preceipt_upld, signed_doc_upld FROM '.$this->table7.' WHERE event_id = '.$event_id.') p ON a.user_id = p.cpo_id ';
    $sql .= ' LEFT JOIN (SELECT branch_user_id FROM '.$this->tbl_cls_bmain.' WHERE cluster_id = "'.ch_cluster_id().'" AND is_activated = 1 AND is_master = 1) c ON a.user_id = c.branch_user_id ';
    $sql .= ' WHERE a.is_active = 1 ';
    $sql .= ' AND c.branch_user_id IS NULL ';

    $obj = $this->db->query($sql);

    if ($obj->num_rows() > 0) {

        $state_cpo_entries = $this->state_cpo_added_player_stats_dutymeet_clstr2019($event_id);

        foreach ($obj->result() as $scpo) {
            if ( ! $scpo->user_id) {
                continue;
            }

            if ( ! in_array($scpo->user_id, $return)) {
                $return[$scpo->user_id] = array();
            }

            if (array_key_exists($scpo->user_id,$state_cpo_entries)) {
                $entries = $state_cpo_entries[$scpo->user_id];
            } else {
                $entries = array(
                    'sai_compt'=> array('men'=>0,'women'=>0),
                    'cac'   => array('men'=>0,'women'=>0),
                    'asc'   => array('men'=>0,'women'=>0),
                    'photo' => array('men'=>0,'women'=>0),
                    'video' => array('men'=>0,'women'=>0),
                    'dc'    => array('men'=>0,'women'=>0),
                    'all'   => array('men'=>0,'women'=>0)
                );
            }

            $return[$scpo->user_id]['user_id'] = $scpo->user_id;
            $return[$scpo->user_id]['name'] = $scpo->state_cpo_name;
            $return[$scpo->user_id]['status'] = $scpo->status;
            $return[$scpo->user_id]['mail_sent'] = $scpo->mail_sent;
            $return[$scpo->user_id]['preceipt_upld'] = $scpo->preceipt_upld;
            $return[$scpo->user_id]['signed_doc_upld'] = $scpo->signed_doc_upld;
            $return[$scpo->user_id]['cpo_id'] = $scpo->cpo_id;
            $return[$scpo->user_id]['entries'] = $entries;
        }
    }

    return $return;
}

function state_cpo_added_player_stats_dutymeet_clstr2019($event_id){
    $sports_list = csh_event_33('type_1');

    unset($sports_list['dc_reserve']);
    unset($sports_list['dc_explosive']);
    unset($sports_list['dc_narcotics']);
    unset($sports_list['dc_tracking']);

    $sports_regexp = implode('|', array_keys($sports_list));

    $sql  = ' SELECT user_id,player_id,player_event,player_gender FROM aipscb_19_player_list ';
    $sql .= ' WHERE event_id = '.$event_id.' AND (player_event REGEXP "[[:<:]]('.$sports_regexp.')[[:>:]]") ';
    $obj  = $this->db->query($sql);

    $loop = array();

    foreach ($obj->result() as $player)
    {
       $loop[$player->user_id] = array(
           'sai_compt'=> array('men'=>array(),'women'=>array()),
           'cac'   => array('men'=>array(),'women'=>array()),
           'asc'   => array('men'=>array(),'women'=>array()),
           'photo' => array('men'=>array(),'women'=>array()),
           'video' => array('men'=>array(),'women'=>array()),
           'dc'    => array('men'=>0,'women'=>0),
           'all'   => array('men'=>0,'women'=>0)
       );
   }

    foreach ($obj->result() as $player)
    {
        $added_tournament = explode('|', ($player->player_event));

        $g = $player->player_gender == 1 ? 'men' : 'women';

        foreach ($added_tournament as $tournament)
        {
            if (array_key_exists($tournament,$sports_list))
            {
                $tm_data = $sports_list[$tournament];

                if ( ! in_array($player->player_id,$loop[$player->user_id][$tm_data['db']][$g]))
                {
                    $loop[$player->user_id][$tm_data['db']][$g][] = $player->player_id;
                }
            }
        }

        $loop[$player->user_id]['all'][$g]++;
    }

    foreach ($loop as $user_id => $players)
    {
        $loop[$user_id]['sai_compt']['men']    = count($players['sai_compt']['men']);
        $loop[$user_id]['sai_compt']['women']  = count($players['sai_compt']['women']);
        $loop[$user_id]['cac']['men']     = count($players['cac']['men']);
        $loop[$user_id]['cac']['women']   = count($players['cac']['women']);
        $loop[$user_id]['asc']['men']     = count($players['asc']['men']);
        $loop[$user_id]['asc']['women']   = count($players['asc']['women']);
        $loop[$user_id]['photo']['men']   = count($players['photo']['men']);
        $loop[$user_id]['photo']['women'] = count($players['photo']['women']);
        $loop[$user_id]['video']['men']   = count($players['video']['men']);
        $loop[$user_id]['video']['women'] = count($players['video']['women']);
    }

    $sql2   = ' SELECT user_id, dog_gender, COUNT(1) AS dogs ';
    $sql2  .= ' FROM aipscb_19_dutymeet_dog_squad ';
    $sql2  .= ' WHERE event_id = '.$event_id;
    $sql2  .= ' GROUP BY user_id, dog_gender ';
    $obj2  = $this->db->query($sql2);

    foreach ($obj2->result() as $dog)
    {
        $g = $dog->dog_gender == 1 ? 'men' : 'women';

        $loop[$dog->user_id]['dc'][$g] = $dog->dogs;
    }

    $sql3 = ' SELECT user_id, dog_gender, dog_hndlr_rank, dog_hndlr_name, dog_hndlr_rank2, dog_hndlr_name2 ';
    $sql3 .= ' FROM aipscb_19_dutymeet_dog_squad WHERE event_id = '.$event_id;
    $obj3  = $this->db->query($sql3);

    foreach ($obj3->result() as $handler)
    {
        $count = 0;
        $g = $handler->dog_gender == 1 ? 'men' : 'women';

        if (isset($handler->dog_hndlr_rank) || isset($handler->dog_hndlr_name))
        {
            $count++;
        }

        if (isset($handler->dog_hndlr_rank2) || isset($handler->dog_hndlr_name2))
        {
            $count++;
        }

        $loop[$handler->user_id]['all'][$g] += $count;
    }

    return $loop;
}

function state_cpo_sport_gender_data_dutymeet_clstr2019($event_id,$gov_org_id=0,$sport=0,$gender=0){
    $_Q_Data = 'SELECT a.*,i.state_cpo_name FROM '.$this->table7.' a ';
    $_Q_Data .= 'INNER JOIN (SELECT user_id,state_cpo_name FROM '.$this->table2.' WHERE is_active = 1 AND CAST(user_id as CHAR) = "'.$gov_org_id.'") i ON i.user_id = a.user_id ';
    $_Q_Data .= 'WHERE event_id = "'.$event_id.'" AND CAST(a.user_id as CHAR) = "'.$gov_org_id.'"';
    $Data = $this->db->query($_Q_Data);

    if ($Data->num_rows() != 1) {
        return NULL;
    }

    if ($sport == 'dc') {
        $_Q_Players = 'SELECT CONCAT("dg",a.squad_id) AS player_id, a.dog_name as player_name, a.dog_events as player_event, a.dog_hndlr_rank, a.dog_hndlr_name, a.dog_hndlr_rank2, a.dog_hndlr_name2, a.status FROM ' . $this->table9 . ' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.dog_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
    } else {
        $_Q_Players = 'SELECT a.player_id,a.player_name,a.image_uploaded,a.image_path,a.image_name,a.player_event,a.status FROM '.$this->table8.' a ';
        $_Q_Players .= 'WHERE a.event_id = '.$event_id.' AND a.player_event LIKE "%'.$sport.'_%" AND a.player_gender = "'.$gender.'" AND CAST(a.user_id AS CHAR) = "'.$gov_org_id.'"';
    }

    $Players = $this->db->query($_Q_Players);

    if ($Players->num_rows() == 0) {
        return NULL;
    }

    return array(
        'gov_org' => $Data->row(),
        'players' => $Players->result()
    );
}

    function registered_players_count($event_id,$user_id){
        $this->db->select('player_name,image_uploaded,image_path,image_name,player_rank,player_rank_text');
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $obj = $this->db->get($this->table8);
        if($obj->num_rows() > 0){
            return $obj->num_rows(); 
        }else{
            return 0;
        }
    }

    function registered_officers_count($event_id,$user_id){
       $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
        FROM aipscb_19_orgdtl_data a 
        INNER JOIN (
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 26 GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = 26 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name" AND user_value IS NOT NULL';
        $obj  = $this->db->query($sql);
        if($obj->num_rows() > 0){
            return $obj->num_rows(); 
        }else{
            return 0;
        }
        

    }

    function get_qualify_player_count_in_tournament($event_id,$user_id)
    {
        $sql=' SELECT 1 FROM aipscb_19_player_list';
        $sql.=' WHERE event_id = "'.$event_id.'" AND user_id = "'.$user_id.'" AND player_event_qualify != "" ';
        $obj = $this->db->query($sql);
        return $obj->num_rows() >= 1 ? true : false;
    }

    /* ------- get event count and event status count (complate and other) ------ */
    public function get_all_event_and_event_status_count($session_year){
        $sql = "SELECT
                    aipe.event_id,
                    aipe.event_name,
                    aipe.dt_active_reg_from,
                    aipe.dt_active_reg_to,
                    aipe.ta_start_dt,
                    aipe.ta_end_dt,
                    aipe.state_cpo_name,
                    aipe.show_on_web,
                    aipe.event_sports,
                    aipe.isCancel,
                    aipe.backend_satus,
                    aipe.event_slug, 
                    aipe.event_asgn_org
                FROM aipscb_19_events aipe 
                WHERE aipe.show_on_web = 1 
                AND session = '" . $session_year . "'";

        $sql .= " ORDER BY aipe.ta_start_dt ASC";

        $query = $this->db->query($sql);
       

        if ($query->num_rows() > 0) {
            $total_count = 0;
            $complete_event=0;
            $other_event=0;

            $events = $query->result();

            $total_count = count($events);
            if (!empty($events)) {
                foreach ($events as &$event) {
                    $event->status= get_status_for_listing(
                        $event->ta_start_dt,
                        $event->ta_end_dt,
                        $event->dt_active_reg_from,
                        $event->dt_active_reg_to,
                        $event->backend_satus,
                        $event->isCancel,
                        $event->event_slug,
                        $event->event_asgn_org
                    );

                    if(isset($event->status['remarks']) && $event->status['remarks'] =='Completed'){
                        $complete_event++;
                    }else{
                        $other_event++;
                    }
                    
                }
            }

            return [
                'total_event_count'=>$total_count,
                'complete_event_count'=>$complete_event,
                'other_event'=>$other_event
            ];
           
        } else {
            return [
                'total_event_count'=>0,
                'complete_event_count'=>0,
                'other_event'=>0
            ];;
        }
    }

    public function get_count_by_plyer_status(){
      
        $sql = "SELECT
                    count(*) as total_participated,
                    COUNT(CASE WHEN status = 'qualify' THEN 1 END) AS total_submitted,
                    COUNT(CASE WHEN status = 'draft' THEN 1 END) AS total_pending
                FROM aipscb_19_player_list";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $events = $query->result();
            return (array) $events[0];
        } else {
            return [
            "total_participated" => 0,
            "total_submitted"    => 0,
            "total_pending"      =>0
            ];
        }
    }

    public function get_count_by_plyer_status_based_event_id($event_id){
        $sql = "SELECT
                    COUNT(user_id) as total_participated,
                    COUNT(CASE WHEN status = 'qualify' THEN 1 END) AS total_submitted,
                    COUNT(CASE WHEN status = 'draft' THEN 1 END) AS total_pending
                FROM aipscb_19_player_list
                where event_id = '" . $event_id . "'";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            $events = $query->result();
          
            return (array) $events[0];
        } else {
            return [
            "total_participated" => 0,
            "total_submitted"    => 0,
            "total_pending"      =>0
            ];
        }
    }

    /* ------------------------------ get cop list with player count ------------------------------ */
    public function get_cpo_list(){
        $sql = "SELECT
                    cpo.user_id,
                    cpo.state_cpo_name,
                    cpo.is_active,
                    cpo.icon_name,
                    count(pl.player_name) AS player_count

                FROM aipscb_state_cpo_list AS cpo
                JOIN aipscb_19_player_list pl
                ON cpo.user_id = pl.user_id
                WHERE cpo.is_active = '1'
                GROUP BY cpo.user_id";

        $query = $this->db->query($sql);
        if($query->num_rows() > 0){

            return $query->result(); 
        }else{
            return 0;
        }
    }

    /* ----------------------- get count overall data cpo based on gender ----------------------- */
    public function get_count_all_player($cpo_id=null){
        $sql = "SELECT
                    COUNT(user_id) as total_player_count,
                    COUNT(CASE WHEN player_gender = '1' THEN 1 END) AS male_player_count,
                    COUNT(CASE WHEN player_gender = '2' THEN 1 END) AS female_player_count,
                    ROUND((COUNT(CASE WHEN player_gender = '1' THEN 1 END) / COUNT(user_id) * 100), 2) AS male_percentage,
                    ROUND((COUNT(CASE WHEN player_gender = '2' THEN 1 END) / COUNT(user_id) * 100), 2) AS female_percentage
                FROM aipscb_19_player_list";

                if(!empty($cpo_id)){
                    $sql.= ' WHERE user_id ="'.$cpo_id.'"';  
                }

        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $events = $query->result();
          
            return (array) $events[0];
        } else {
            return [
            "total_player_count"   => 0,
            "male_player_count"    => 0,
            "female_player_count"  => 0,
            "male_percentage"      => 0,
            "female_percentage"    =>0
            ];
        }
    }

    public function get_count_cpo_player($cpo_id=null){
        $sql = "SELECT
            cpo.state_cpo_name,
            COUNT(pl.user_id) as total_player_count,
            COUNT(CASE WHEN pl.player_gender = '1' THEN 1 END) AS male_player_count,
            COUNT(CASE WHEN pl.player_gender = '2' THEN 1 END) AS female_player_count,
            ROUND((COUNT(CASE WHEN pl.player_gender = '1' THEN 1 END) / COUNT(pl.user_id) * 100), 2) AS male_percentage,
            ROUND((COUNT(CASE WHEN pl.player_gender = '2' THEN 1 END) / COUNT(pl.user_id) * 100), 2) AS female_percentage
        FROM aipscb_state_cpo_list AS cpo
        JOIN aipscb_19_player_list pl
            ON cpo.user_id = pl.user_id
        WHERE cpo.is_active = '1'";

        if (!empty($cpo_id)) {
            $sql .= " AND pl.user_id = '".$cpo_id."'";
        }

        $sql .= " GROUP BY cpo.user_id";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $events = $query->result();
       
            return (array) $events[0];
        } else {
            return [
            "state_cpo_name"       =>'',
            "total_player_count"   => 0,
            "male_player_count"    => 0,
            "female_player_count"  => 0,
            "male_percentage"      => 0,
            "female_percentage"    => 0
            ];
        }
    }

    public function get_cpo_player_list($cpo_id,$gender=null,$session=null,$sport_id=null,$event_id=null){
    
        $sql = "SELECT
            cpo.state_cpo_name,
            pl.player_rank,
            pl.player_name,
            REPLACE(REPLACE(pl.player_event, '|', ','), '_', ' ') AS player_event,
            pl.player_sports,
            GROUP_CONCAT(DISTINCT s.sport_name ORDER BY s.sport_name ASC SEPARATOR ', ') AS sport_details,
            IF(pl.player_gender = '1', 'Male', 'Female') AS player_gender
        FROM aipscb_state_cpo_list AS cpo
        JOIN aipscb_19_player_list pl
            ON cpo.user_id = pl.user_id
        JOIN aipscb_19_events ev
            ON pl.event_id = ev.event_id
        LEFT JOIN ref_sports_name s 
            ON FIND_IN_SET(s.sport_id, REPLACE(pl.player_sports, '|', ',')) > 0
        WHERE cpo.is_active = '1'";

        if (!empty($cpo_id)) {
            $sql .= " AND pl.user_id = '".$cpo_id."'";
        }

        if (!empty($gender)) {
            $sql .= " AND pl.player_gender = '".$gender."'";
        }

        if (!empty($session)) {
            $sql .= " AND ev.session = '".$session."'";
        }

        if (!empty($sport_id)) {
            $sql .= " AND pl.player_sports REGEXP '(^|\\\\|)" . $sport_id . "(\\\\||$)'";
        }

        if (!empty($event_id)) {
            $sql .= " AND pl.event_id = '".$event_id."'";
        }

        $sql .= " GROUP BY pl.player_id";

        $query = $this->db->query($sql);
       
        
        if ($query->num_rows() > 0) {
            $events = $query->result();
       
            return $events;
        } else {
             return 0;
        }
    }
}   

/*End of file admin_acitivities_model.php*/
/*Location: ./application/models/admin_acitivities_model.php*/
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Create_leader_board_model extends CI_model {

    private $date_Ymd_his = 'Y-m-d H:i:s';

    function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helpers('cluster_events');
        $this->load->model('admin_acitivities_model');
    }

    ////////////
    // CREATE //
    ////////////

    function create_leader_board($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id)
    {
        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $total_rows = count($cell_data['row']);

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;
        if($sport_text=='kayaking'){            
            $tm_id = $this->get_available_tm_id('kayaking',1);
        }elseif ($sport_text=='canoeing') {
            $tm_id = $this->get_available_tm_id('canoeing',1);
        }elseif ($sport_text=='rowing') {
            $tm_id = $this->get_available_tm_id('rowing',1);
        }

        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);


        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sport_text,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank <= $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data['row'] as $key_r => $val_r) {
            foreach ($val_r as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$key_r];
                $key_colm = $all_columns[$colm_index];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        // $this->tournament_post_relation_model->make_tournament_post_relation(
        //     $this->tank_auth->get_user_id(),
        //     $_tm_id,
        //     $hof_id,
        //     $this->form_validation->set_value('tpr_tm_txt')
        // );





        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    /**
     * Group By State/CPO
     * Rows reduced to number of State/CPO
     */

    function create_leader_board_groupby_column1($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id)
    {

       
        $cell_data_group = array();
        $_row = 0;

        foreach ($cell_data['row'] as $rkey => $rval) {
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk == 0) {
                    $key = url_title($rvalv['vl'],'_',true);
                    if ( ! array_key_exists($key, $cell_data_group)) {
                        $cell_data_group[$key] = array(
                            'r'    => $_row,
                            'c'    => 0,
                            'nt'   => $rvalv['nt'],
                            'vl'   => $rvalv['vl'],
                            'data' => array()
                        );
                        $_row++;
                    }
                }
            }
        }

        $total_rows = ($_row + 1);

        foreach ($cell_data['row'] as $rkey => $rval) {
            $key = url_title($rval[0]['vl'],'_',true);
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk > 0 && $rvalk > 0) {
                    $cell_data_group[$key]['data'][] = array(
                        'c'  => $rvalk,
                        'nt' => $rvalv['nt'],
                        'vl' => $rvalv['vl']
                    );
                }
            }
        }


        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        //Canoeing Tournament (Men)- 1322
       // Canoeing Tournament (Women)- 1323
       // Rowing Tournament (Men)- 1324
       // Rowing Tournament (Women)- 1325
       // KayakingTournament (Women)- 1326


        $tm_id=0;
        if($sport_text=='kayaking'){            
            $tm_id = $this->get_available_tm_id('kayaking',1);
        }elseif ($sport_text=='canoeing') {
            $tm_id = $this->get_available_tm_id('canoeing',1);
        }elseif ($sport_text=='rowing') {
            $tm_id = $this->get_available_tm_id('rowing',1);
        }


        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);

        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sport_text,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank < $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data_group as $group_name => $group_data) {
            if ($group_data['nt'] == 'i') {
                $_name_type = $lb_k_conn;
                $_name_val_text = NULL;
                $_name_user_id = $group_data['vl'];
            } else if ($group_data['nt'] == 't') {
                $_name_type = 'm';
                $_name_val_text = $group_data['vl'];
                $_name_user_id = NULL;
            }
            $key_row = $all_rows[$group_data['r']];
            $key_colm = $all_columns[$group_data['c']];
            $_row_column_array[] = array(
                'hof_id'         => $post_id,
                'hof_row_id'     => $key_row,
                'column_head_id' => $key_colm,
                'name_type'      => $_name_type,
                'name_val_text'  => $_name_val_text,
                'name_user_id'   => $_name_user_id,
                'user_id'        => $user_id
            );
            foreach ($group_data['data'] as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$group_data['r']];
                $key_colm = $all_columns[$colm_data['c']];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        
       
        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    //////////
    // READ //
    //////////

    function automated_column_data_for_19($event_id,$players,$event,$event_filter,$columns)
    {
        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;

        if (count($event_filter) > 0) {
            $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
        } else {
            $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
        }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }

    function get_id_of_colm_lvl2_gallery($post_id,$user_id)
    {
        $sql  = ' SELECT column_head_id FROM hof_at_column_frame ';
        $sql .= ' WHERE hof_id = '.$post_id.' AND column_level = "2" AND user_id = '.$user_id;
        $obj  = $this->db->query($sql);
        return $obj->num_rows() == 1 ? $obj->row('column_head_id') : NULL;
    }

    function get_id_of_colms_lvl1($post_id,$user_id)
    {
        $sql  = ' SELECT column_head_id FROM hof_at_column_frame ';
        $sql .= ' WHERE hof_id = '.$post_id.' AND column_level = "1" AND user_id = '.$user_id;
        $sql .= ' ORDER BY column_order_no ';
        $obj  = $this->db->query($sql);
        if ($obj->num_rows() > 0) {
            $loop = array();
            foreach ($obj->result() as $result) {
                $loop[] = $result->column_head_id;
            }
            return $loop;
        }
        return NULL;
    }

    function get_id_of_rows($post_id,$user_id)
    {
        $sql  = ' SELECT hof_row_id FROM hof_at_row_frame ';
        $sql .= ' WHERE hof_id = '.$post_id.' AND user_id = '.$user_id;
        $sql .= ' ORDER BY rank ';
        $obj  = $this->db->query($sql);
        if ($obj->num_rows() > 0) {
            $loop = array();
            foreach ($obj->result() as $result) {
                $loop[] = $result->hof_row_id;
            }
            return $loop;
        }
        return NULL;
    }

    ////////////
    // UPDATE //
    ////////////

    ////////////
    // DELETE //
    ////////////


    //////////////
    // GOLF Ravi//
    //////////////
    function automated_column_data_for_21($event_id,$players,$event,$event_filter,$columns)
    {


        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;

        if (count($event_filter) > 0) {
            $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
        } else {
            $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
        }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }


        $frame['highest_index'] = $_index;

        return $frame;
    }

    //////////////
    // WAter sports Ravi//
    //////////////
    function automated_column_data_for_27($event_id,$players,$event,$event_filter,$columns)
    {


        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;

        if (count($event_filter) > 0) {
            $sql .= ' AND (l.status = "qualify") ';
        } else {
            $sql .= ' AND (l.status = "draft" ) ';
        }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }


    function get_available_tm_id($tournament,$gender)
    {
        $available_tournaments = ceh_tm_list_event_leaderboard27();

        if (array_key_exists($tournament, $available_tournaments) && array_key_exists($gender, $available_tournaments[$tournament]))
        {
            $tournament = $available_tournaments[$tournament][$gender];

            return $tournament;
        }

        return false;
    }
    function get_available_tm_id_shootingaipdm($tournament,$gender)
    {
        $available_tournaments = ceh_tm_list_event_22();
             
               if (array_key_exists($tournament, $available_tournaments) && array_key_exists($gender, $available_tournaments[$tournament]))
               {
                   $tournament = $available_tournaments[$tournament][$gender];
                  
                   return $tournament['tm'];
               }

               return false;
    }

    //////////////
    // Shooting(AIPDM) Ravi//
    //////////////
    function automated_column_data_for_22($event_id,$players,$event,$event_filter,$columns)
    {


        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;

        if (count($event_filter) > 0) {
            $sql .= ' AND (l.status = "qualify") ';
        } else {
            $sql .= ' AND (l.status = "draft" ) ';
        }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);
      
        $_index = 0;
        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }



    function create_leader_board_groupby_column_shootingaipdm($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports)
    {

       
        $cell_data_group = array();
        $_row = 0;

        foreach ($cell_data['row'] as $rkey => $rval) {
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk == 0) {
                    $key = url_title($rvalv['vl'],'_',true);
                    if ( ! array_key_exists($key, $cell_data_group)) {
                        $cell_data_group[$key] = array(
                            'r'    => $_row,
                            'c'    => 0,
                            'nt'   => $rvalv['nt'],
                            'vl'   => $rvalv['vl'],
                            'data' => array()
                        );
                        $_row++;
                    }
                }
            }
        }

        $total_rows = ($_row + 1);

        foreach ($cell_data['row'] as $rkey => $rval) {
            $key = url_title($rval[0]['vl'],'_',true);
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk > 0 && $rvalk > 0) {
                    $cell_data_group[$key]['data'][] = array(
                        'c'  => $rvalk,
                        'nt' => $rvalv['nt'],
                        'vl' => $rvalv['vl']
                    );
                }
            }
        }


        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        //Canoeing Tournament (Men)- 1322
       // Canoeing Tournament (Women)- 1323
       // Rowing Tournament (Men)- 1324
       // Rowing Tournament (Women)- 1325
       // KayakingTournament (Women)- 1326


        $tm_id=0;
        if($sport_text=='kayaking'){            
            $tm_id = $this->get_available_tm_id('kayaking',1);
        }elseif ($sport_text=='canoeing') {
            $tm_id = $this->get_available_tm_id('canoeing',1);
        }elseif ($sport_text=='rowing') {
            $tm_id = $this->get_available_tm_id('rowing',1);
        } else{
           $tm_id = $this->get_available_tm_id_shootingaipdm($sport_text,$gender); 
          
        }
       


        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);

        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank < $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data_group as $group_name => $group_data) {
            if ($group_data['nt'] == 'i') {
                $_name_type = $lb_k_conn;
                $_name_val_text = NULL;
                $_name_user_id = $group_data['vl'];
            } else if ($group_data['nt'] == 't') {
                $_name_type = 'm';
                $_name_val_text = $group_data['vl'];
                $_name_user_id = NULL;
            }
            $key_row = $all_rows[$group_data['r']];
            $key_colm = $all_columns[$group_data['c']];
            $_row_column_array[] = array(
                'hof_id'         => $post_id,
                'hof_row_id'     => $key_row,
                'column_head_id' => $key_colm,
                'name_type'      => $_name_type,
                'name_val_text'  => $_name_val_text,
                'name_user_id'   => $_name_user_id,
                'user_id'        => $user_id
            );
            foreach ($group_data['data'] as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$group_data['r']];
                $key_colm = $all_columns[$colm_data['c']];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        
       
        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    function create_leader_board_shootingaipdm($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports)
    {

       

        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $total_rows = count($cell_data['row']);

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;
        if($sport_text=='kayaking'){            
            $tm_id = $this->get_available_tm_id('kayaking',1);
        }elseif ($sport_text=='canoeing') {
            $tm_id = $this->get_available_tm_id('canoeing',1);
        }elseif ($sport_text=='rowing') {
            $tm_id = $this->get_available_tm_id('rowing',1);
        }else {
            $tm_id = $this->get_available_tm_id_shootingaipdm($sport_text,$gender);  
        }
      

        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);


        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank <= $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data['row'] as $key_r => $val_r) {
            foreach ($val_r as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$key_r];
                $key_colm = $all_columns[$colm_index];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        // $this->tournament_post_relation_model->make_tournament_post_relation(
        //     $this->tank_auth->get_user_id(),
        //     $_tm_id,
        //     $hof_id,
        //     $this->form_validation->set_value('tpr_tm_txt')
        // );





        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }
    //////////////
    // Wrestling -2019 Ravi//
    //////////////
    function automated_column_data_for_26($event_id,$players,$event,$event_filter,$columns)
    {


        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;

      
      if (count($event_filter) > 0) {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
      } else {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
      }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);
      
        $_index = 0;
        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }


    function create_leader_board_groupby_column_wrestling_26($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports)
    {

       
        $cell_data_group = array();
        $_row = 0;

        foreach ($cell_data['row'] as $rkey => $rval) {
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk == 0) {
                    $key = url_title($rvalv['vl'],'_',true);
                    if ( ! array_key_exists($key, $cell_data_group)) {
                        $cell_data_group[$key] = array(
                            'r'    => $_row,
                            'c'    => 0,
                            'nt'   => $rvalv['nt'],
                            'vl'   => $rvalv['vl'],
                            'data' => array()
                        );
                        $_row++;
                    }
                }
            }
        }

        $total_rows = ($_row + 1);

        foreach ($cell_data['row'] as $rkey => $rval) {
            $key = url_title($rval[0]['vl'],'_',true);
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk > 0 && $rvalk > 0) {
                    $cell_data_group[$key]['data'][] = array(
                        'c'  => $rvalk,
                        'nt' => $rvalv['nt'],
                        'vl' => $rvalv['vl']
                    );
                }
            }
        }


        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        //Canoeing Tournament (Men)- 1322
       // Canoeing Tournament (Women)- 1323
       // Rowing Tournament (Men)- 1324
       // Rowing Tournament (Women)- 1325
       // KayakingTournament (Women)- 1326


        $tm_id=0;
        if($sport_text=='kayaking'){            
            $tm_id = $this->get_available_tm_id('kayaking',1);
        }elseif ($sport_text=='canoeing') {
            $tm_id = $this->get_available_tm_id('canoeing',1);
        }elseif ($sport_text=='rowing') {
            $tm_id = $this->get_available_tm_id('rowing',1);
        } else{
           $tm_id = $this->get_available_tm_id_wrestling_26($sport_text,$gender); 
          
        }
       


        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);

        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank < $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data_group as $group_name => $group_data) {
            if ($group_data['nt'] == 'i') {
                $_name_type = $lb_k_conn;
                $_name_val_text = NULL;
                $_name_user_id = $group_data['vl'];
            } else if ($group_data['nt'] == 't') {
                $_name_type = 'm';
                $_name_val_text = $group_data['vl'];
                $_name_user_id = NULL;
            }
            $key_row = $all_rows[$group_data['r']];
            $key_colm = $all_columns[$group_data['c']];
            $_row_column_array[] = array(
                'hof_id'         => $post_id,
                'hof_row_id'     => $key_row,
                'column_head_id' => $key_colm,
                'name_type'      => $_name_type,
                'name_val_text'  => $_name_val_text,
                'name_user_id'   => $_name_user_id,
                'user_id'        => $user_id
            );
            foreach ($group_data['data'] as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$group_data['r']];
                $key_colm = $all_columns[$colm_data['c']];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        
       
        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    function create_leader_board_wrestling_26($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports)
    {

      

        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $total_rows = count($cell_data['row']);

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;
        if($sport_text=='kayaking'){            
            $tm_id = $this->get_available_tm_id('kayaking',1);
        }elseif ($sport_text=='canoeing') {
            $tm_id = $this->get_available_tm_id('canoeing',1);
        }elseif ($sport_text=='rowing') {
            $tm_id = $this->get_available_tm_id('rowing',1);
        }else {
            $tm_id = $this->get_available_tm_id_wrestling_26($sport_text,$gender);  
        }
      

        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);


        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank <= $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data['row'] as $key_r => $val_r) {
            foreach ($val_r as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$key_r];
                $key_colm = $all_columns[$colm_index];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        // $this->tournament_post_relation_model->make_tournament_post_relation(
        //     $this->tank_auth->get_user_id(),
        //     $_tm_id,
        //     $hof_id,
        //     $this->form_validation->set_value('tpr_tm_txt')
        // );





        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    function get_available_tm_id_wrestling_26($tournament,$gender)
    {
        if ($tournament == 'kabaddi_cls_w18')
        {
            $tournament = 'kabaddi_cls_w18_' . $gender;
        }

        $available_tournaments = ceh_tm_list_event_26();

        if (array_key_exists($tournament, $available_tournaments))
        {
            $tournament = $available_tournaments[$tournament];

            return $tournament['tm'];
        }

        return false;
    }

    //////////////
    // Athletics //
    //////////////
    function automated_column_data_for_23($event_id,$players,$event,$event_filter,$columns)
    {


        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;
      
      if (count($event_filter) > 0) {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
      } else {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
      }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);
      
        $_index = 0;
        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }

    function create_leader_board_groupby_column_athletics($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports)
    {

       
        $cell_data_group = array();
        $_row = 0;

        foreach ($cell_data['row'] as $rkey => $rval) {
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk == 0) {
                    $key = url_title($rvalv['vl'],'_',true);
                    if ( ! array_key_exists($key, $cell_data_group)) {
                        $cell_data_group[$key] = array(
                            'r'    => $_row,
                            'c'    => 0,
                            'nt'   => $rvalv['nt'],
                            'vl'   => $rvalv['vl'],
                            'data' => array()
                        );
                        $_row++;
                    }
                }
            }
        }

        $total_rows = ($_row + 1);

        foreach ($cell_data['row'] as $rkey => $rval) {
            $key = url_title($rval[0]['vl'],'_',true);
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk > 0 && $rvalk > 0) {
                    $cell_data_group[$key]['data'][] = array(
                        'c'  => $rvalk,
                        'nt' => $rvalv['nt'],
                        'vl' => $rvalv['vl']
                    );
                }
            }
        }


        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;

        $tm_id = $this->get_available_tm_id_athletics($sport_text,$gender); 


        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);

        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank < $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data_group as $group_name => $group_data) {
            if ($group_data['nt'] == 'i') {
                $_name_type = $lb_k_conn;
                $_name_val_text = NULL;
                $_name_user_id = $group_data['vl'];
            } else if ($group_data['nt'] == 't') {
                $_name_type = 'm';
                $_name_val_text = $group_data['vl'];
                $_name_user_id = NULL;
            }
            $key_row = $all_rows[$group_data['r']];
            $key_colm = $all_columns[$group_data['c']];
            $_row_column_array[] = array(
                'hof_id'         => $post_id,
                'hof_row_id'     => $key_row,
                'column_head_id' => $key_colm,
                'name_type'      => $_name_type,
                'name_val_text'  => $_name_val_text,
                'name_user_id'   => $_name_user_id,
                'user_id'        => $user_id
            );
            foreach ($group_data['data'] as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$group_data['r']];
                $key_colm = $all_columns[$colm_data['c']];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        
       
        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    function create_leader_board_athletics($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports)
    {

       

        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $total_rows = count($cell_data['row']);

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;
  
        $tm_id = $this->get_available_tm_id_athletics($sport_text,$gender);  

        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);


        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank <= $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data['row'] as $key_r => $val_r) {
            foreach ($val_r as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$key_r];
                $key_colm = $all_columns[$colm_index];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }




        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    function get_available_tm_id_athletics($tournament,$gender)
    {
        $available_tournaments = ceh_tm_list_event_23();
             
               if (array_key_exists($tournament, $available_tournaments) && array_key_exists($gender, $available_tournaments[$tournament]))
               {
                   $tournament = $available_tournaments[$tournament][$gender];
                  
                   return $tournament['tm'];
               }

               return false;
    }

    function automated_column_data_for_32($event_id,$players,$event,$event_filter,$columns)
    {


        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;
        
        if (count($event_filter) > 0) {          
            $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
        } else {          
            $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
        }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }


    function create_leader_board_groupby_column_band($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id)
    {

       
        $cell_data_group = array();
        $_row = 0;

        foreach ($cell_data['row'] as $rkey => $rval) {
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk == 0) {
                    $key = url_title($rvalv['vl'],'_',true);
                    if ( ! array_key_exists($key, $cell_data_group)) {
                        $cell_data_group[$key] = array(
                            'r'    => $_row,
                            'c'    => 0,
                            'nt'   => $rvalv['nt'],
                            'vl'   => $rvalv['vl'],
                            'data' => array()
                        );
                        $_row++;
                    }
                }
            }
        }

        $total_rows = ($_row + 1);

        foreach ($cell_data['row'] as $rkey => $rval) {
            $key = url_title($rval[0]['vl'],'_',true);
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk > 0 && $rvalk > 0) {
                    $cell_data_group[$key]['data'][] = array(
                        'c'  => $rvalk,
                        'nt' => $rvalv['nt'],
                        'vl' => $rvalv['vl']
                    );
                }
            }
        }


        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        //Canoeing Tournament (Men)- 1322
       // Canoeing Tournament (Women)- 1323
       // Rowing Tournament (Men)- 1324
       // Rowing Tournament (Women)- 1325
       // KayakingTournament (Women)- 1326


        $tm_id=0;
        if($sport_text=='kayaking'){            
            $tm_id = $this->get_available_tm_id('kayaking',1);
        }elseif ($sport_text=='canoeing') {
            $tm_id = $this->get_available_tm_id('canoeing',1);
        }elseif ($sport_text=='rowing') {
            $tm_id = $this->get_available_tm_id('rowing',1);
        }


        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);

        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sport_text,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank < $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data_group as $group_name => $group_data) {
            if ($group_data['nt'] == 'i') {
                $_name_type = $lb_k_conn;
                $_name_val_text = NULL;
                $_name_user_id = $group_data['vl'];
            } else if ($group_data['nt'] == 't') {
                $_name_type = 'm';
                $_name_val_text = $group_data['vl'];
                $_name_user_id = NULL;
            }
            $key_row = $all_rows[$group_data['r']];
            $key_colm = $all_columns[$group_data['c']];
            $_row_column_array[] = array(
                'hof_id'         => $post_id,
                'hof_row_id'     => $key_row,
                'column_head_id' => $key_colm,
                'name_type'      => $_name_type,
                'name_val_text'  => $_name_val_text,
                'name_user_id'   => $_name_user_id,
                'user_id'        => $user_id
            );
            foreach ($group_data['data'] as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$group_data['r']];
                $key_colm = $all_columns[$colm_data['c']];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        
       
        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }
    function create_leader_board_band($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id)
    {
        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $total_rows = count($cell_data['row']);

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;
        if($sport_text=='kayaking'){            
            $tm_id = $this->get_available_tm_id('kayaking',1);
        }elseif ($sport_text=='canoeing') {
            $tm_id = $this->get_available_tm_id('canoeing',1);
        }elseif ($sport_text=='rowing') {
            $tm_id = $this->get_available_tm_id('rowing',1);
        }

        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);


        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sport_text,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank <= $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data['row'] as $key_r => $val_r) {
            foreach ($val_r as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$key_r];
                $key_colm = $all_columns[$colm_index];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        // $this->tournament_post_relation_model->make_tournament_post_relation(
        //     $this->tank_auth->get_user_id(),
        //     $_tm_id,
        //     $hof_id,
        //     $this->form_validation->set_value('tpr_tm_txt')
        // );





        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    //////////////
    // Yoga Ravi//
    //////////////
    function automated_column_data_for_30($event_id,$players,$event,$event_filter,$columns)
    {


        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;
      
      if (count($event_filter) > 0) {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
      } else {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
      }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }


    function create_leader_board_groupby_column_yoga($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sport_event)
    {

       
        $cell_data_group = array();
        $_row = 0;

        foreach ($cell_data['row'] as $rkey => $rval) {
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk == 0) {
                    $key = url_title($rvalv['vl'],'_',true);
                    if ( ! array_key_exists($key, $cell_data_group)) {
                        $cell_data_group[$key] = array(
                            'r'    => $_row,
                            'c'    => 0,
                            'nt'   => $rvalv['nt'],
                            'vl'   => $rvalv['vl'],
                            'data' => array()
                        );
                        $_row++;
                    }
                }
            }
        }

        $total_rows = ($_row + 1);

        foreach ($cell_data['row'] as $rkey => $rval) {
            $key = url_title($rval[0]['vl'],'_',true);
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk > 0 && $rvalk > 0) {
                    $cell_data_group[$key]['data'][] = array(
                        'c'  => $rvalk,
                        'nt' => $rvalv['nt'],
                        'vl' => $rvalv['vl']
                    );
                }
            }
        }


        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);
        $post_id = $this->db->insert_id();
        $tm_id = $this->get_available_tm_id_yoga($sport_event,$gender);
        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);

        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sport_text,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank < $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data_group as $group_name => $group_data) {
            if ($group_data['nt'] == 'i') {
                $_name_type = $lb_k_conn;
                $_name_val_text = NULL;
                $_name_user_id = $group_data['vl'];
            } else if ($group_data['nt'] == 't') {
                $_name_type = 'm';
                $_name_val_text = $group_data['vl'];
                $_name_user_id = NULL;
            }
            $key_row = $all_rows[$group_data['r']];
            $key_colm = $all_columns[$group_data['c']];
            $_row_column_array[] = array(
                'hof_id'         => $post_id,
                'hof_row_id'     => $key_row,
                'column_head_id' => $key_colm,
                'name_type'      => $_name_type,
                'name_val_text'  => $_name_val_text,
                'name_user_id'   => $_name_user_id,
                'user_id'        => $user_id
            );
            foreach ($group_data['data'] as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$group_data['r']];
                $key_colm = $all_columns[$colm_data['c']];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        
       
        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }


    private function get_available_tm_id_yoga($tournament,$gender)
    {
        $available_tournaments = ceh_tm_list_event_30();      
       

        if ($available_tournaments && array_key_exists($tournament, $available_tournaments))
        {
            $tournament = $available_tournaments[$tournament];
          
            return $tournament['tm'];
        }

        return false;
    }

    function create_leader_board_yoga($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sport_event)
    {
        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $total_rows = count($cell_data['row']);

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);
        $post_id = $this->db->insert_id();
        $tm_id = $this->get_available_tm_id_yoga($sport_event,$gender);
        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);


        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sport_text,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank <= $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data['row'] as $key_r => $val_r) {
            foreach ($val_r as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$key_r];
                $key_colm = $all_columns[$colm_index];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        // $this->tournament_post_relation_model->make_tournament_post_relation(
        //     $this->tank_auth->get_user_id(),
        //     $_tm_id,
        //     $hof_id,
        //     $this->form_validation->set_value('tpr_tm_txt')
        // );





        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    //////////////
    // Aquatic //
    //////////////
    function automated_column_data_for_34($event_id,$players,$event,$event_filter,$columns)
    {


        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;
      
      if (count($event_filter) > 0) {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
      } else {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
      }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);
      
        $_index = 0;
        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }

    function create_leader_board_groupby_column_aquatic($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports)
    {

       
        $cell_data_group = array();
        $_row = 0;

        foreach ($cell_data['row'] as $rkey => $rval) {
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk == 0) {
                    $key = url_title($rvalv['vl'],'_',true);
                    if ( ! array_key_exists($key, $cell_data_group)) {
                        $cell_data_group[$key] = array(
                            'r'    => $_row,
                            'c'    => 0,
                            'nt'   => $rvalv['nt'],
                            'vl'   => $rvalv['vl'],
                            'data' => array()
                        );
                        $_row++;
                    }
                }
            }
        }

        $total_rows = ($_row + 1);

        foreach ($cell_data['row'] as $rkey => $rval) {
            $key = url_title($rval[0]['vl'],'_',true);
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk > 0 && $rvalk > 0) {
                    $cell_data_group[$key]['data'][] = array(
                        'c'  => $rvalk,
                        'nt' => $rvalv['nt'],
                        'vl' => $rvalv['vl']
                    );
                }
            }
        }


        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;

        $tm_id = $this->get_available_tm_id_athletics($sport_text,$gender); 


        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);

        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank < $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data_group as $group_name => $group_data) {
            if ($group_data['nt'] == 'i') {
                $_name_type = $lb_k_conn;
                $_name_val_text = NULL;
                $_name_user_id = $group_data['vl'];
            } else if ($group_data['nt'] == 't') {
                $_name_type = 'm';
                $_name_val_text = $group_data['vl'];
                $_name_user_id = NULL;
            }
            $key_row = $all_rows[$group_data['r']];
            $key_colm = $all_columns[$group_data['c']];
            $_row_column_array[] = array(
                'hof_id'         => $post_id,
                'hof_row_id'     => $key_row,
                'column_head_id' => $key_colm,
                'name_type'      => $_name_type,
                'name_val_text'  => $_name_val_text,
                'name_user_id'   => $_name_user_id,
                'user_id'        => $user_id
            );
            foreach ($group_data['data'] as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$group_data['r']];
                $key_colm = $all_columns[$colm_data['c']];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        
       
        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    function create_leader_board_aquatic($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports)
    {

       

        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $total_rows = count($cell_data['row']);

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;
    
        $tm_id = $this->get_available_tm_id_athletics($sport_text,$gender);  

        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);


        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank <= $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data['row'] as $key_r => $val_r) {
            foreach ($val_r as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$key_r];
                $key_colm = $all_columns[$colm_index];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }




        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    //////////
    // READ //
    //////////

    function automated_column_data_for_33($event_id,$players,$event,$event_filter,$columns)
    {
        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;

        if (count($event_filter) > 0) {
            $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
        } else {
            $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
        }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);

        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }

    /**
     * Group By State/CPO
     * Rows reduced to number of State/CPO
     */

    function create_leader_board_groupby_generic_event($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$lb_event_gender,$lb_sport,$event_id)
    {
        $cell_data_group = array();
        $_row = 0;

        foreach ($cell_data['row'] as $rkey => $rval) {
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk == 0) {
                    $key = url_title($rvalv['vl'],'_',true);
                    if ( ! array_key_exists($key, $cell_data_group)) {
                        $cell_data_group[$key] = array(
                            'r'    => $_row,
                            'c'    => 0,
                            'nt'   => $rvalv['nt'],
                            'vl'   => $rvalv['vl'],
                            'data' => array()
                        );
                        $_row++;
                    }
                }
            }
        }

        $total_rows = ($_row + 1);

        foreach ($cell_data['row'] as $rkey => $rval) {
            $key = url_title($rval[0]['vl'],'_',true);
            foreach ($rval as $rvalk => $rvalv) {
                if ($rvalk > 0 && $rvalk > 0) {
                    $cell_data_group[$key]['data'][] = array(
                        'c'  => $rvalk,
                        'nt' => $rvalv['nt'],
                        'vl' => $rvalv['vl']
                    );
                }
            }
        }


        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        //Canoeing Tournament (Men)- 1322
       // Canoeing Tournament (Women)- 1323
       // Rowing Tournament (Men)- 1324
       // Rowing Tournament (Women)- 1325
       // KayakingTournament (Women)- 1326


        $tm_id=0;
        $get_tm_id = $this->get_available_tm_id_in_generic_event($event_id,$sport_text,$lb_event_gender);

        if($get_tm_id){

              $tm_id= $get_tm_id;
        }

        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);

        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $lb_sport,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank < $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data_group as $group_name => $group_data) {
            if ($group_data['nt'] == 'i') {
                $_name_type = $lb_k_conn;
                $_name_val_text = NULL;
                $_name_user_id = $group_data['vl'];
            } else if ($group_data['nt'] == 't') {
                $_name_type = 'm';
                $_name_val_text = $group_data['vl'];
                $_name_user_id = NULL;
            }
            $key_row = $all_rows[$group_data['r']];
            $key_colm = $all_columns[$group_data['c']];
            $_row_column_array[] = array(
                'hof_id'         => $post_id,
                'hof_row_id'     => $key_row,
                'column_head_id' => $key_colm,
                'name_type'      => $_name_type,
                'name_val_text'  => $_name_val_text,
                'name_user_id'   => $_name_user_id,
                'user_id'        => $user_id
            );
            foreach ($group_data['data'] as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$group_data['r']];
                $key_colm = $all_columns[$colm_data['c']];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    function create_leader_board_generic_event($post_type, $post_title, $post_content, $sport_text, $columns, $cell_data, $user_id,$gender,$sports,$event_id)
    {
        if ($post_type=='individual') {
            $_post_type = 7;
            $lb_k_conn = 'c';
        } else if ($post_type=='team') {
            $_post_type = 8;
            $lb_k_conn = 'tm_user';
        } else {
            $lb_k_conn = 'm'; /* Set All Other as Manual Entry/Plain Text */
        }

        $total_rows = count($cell_data['row']);

        $_post_table = array(
            'post_title'        => $post_title,
            'post_content'      => $post_content,
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_modified'     => date($this->date_Ymd_his),
            'post_modified_gmt' => date($this->date_Ymd_his),
            'post_date'         => date($this->date_Ymd_his),
            'post_date_gmt'     => date($this->date_Ymd_his),
            'post_status'       => 0,
            'post_type'         => $_post_type,
            'post_author'       => $user_id,
            'user_id'           => $user_id
        );

        $this->db->insert('post_table', $_post_table);

        $post_id = $this->db->insert_id();

        $tm_id=0;
    
        $get_tm_id = $this->get_available_tm_id_in_generic_event($event_id,$sport_text,$gender);

        if($get_tm_id){

            $tm_id= $get_tm_id;

        }

        $_tournament_rel = array(
            'user_id'     => $user_id,
            'tm_id' => $tm_id,
            'post_text'    => $post_content,
            'post_id'    => $post_id
        );
        
        $this->db->insert('tournament_post_rel',$_tournament_rel);


        $_hof_at_main = array(
            'hof_id'     => $post_id,
            'sport_text' => $sports,
            'user_id'    => $user_id
        );

        $this->db->insert('hof_at_main', $_hof_at_main);

        $_hof_at_column_frame = array();

        $column_order_no = 1;
        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'S.No',
            'column_permission' => 'r',
            'column_level'      => '0',
            'column_order_no'   => $column_order_no,
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        foreach ($columns as $column) {
            $_hof_at_column_frame[] = array(
                'hof_id'            => $post_id,
                'column_name'       => $column,
                'column_permission' => 'w',
                'column_level'      => '1',
                'column_order_no'   => (++$column_order_no),
                'enter_datetime'    => date($this->date_Ymd_his),
                'user_id'           => $user_id
            );
        }

        $_hof_at_column_frame[] = array(
            'hof_id'            => $post_id,
            'column_name'       => 'Image',
            'column_permission' => 'r',
            'column_level'      => '2',
            'column_order_no'   => (++$column_order_no),
            'enter_datetime'    => date($this->date_Ymd_his),
            'user_id'           => $user_id
        );

        $this->db->insert_batch('hof_at_column_frame',$_hof_at_column_frame);

        $gallery_colm_id = $this->get_id_of_colm_lvl2_gallery($post_id,$user_id);

        $_hof_at_row_frame = array();

        for ($rank = 1; $rank <= $total_rows; $rank++) {
            $_hof_at_row_frame[] = array(
                'hof_id'              => $post_id,
                'gallery_col_head_id' => $gallery_colm_id,
                'gallery_id'          => 0,
                'status'              => 'active',
                'enter_datetime'      => date($this->date_Ymd_his),
                'user_id'             => $user_id,
                'rank'                => $rank
            );
        }

        $this->db->insert_batch('hof_at_row_frame',$_hof_at_row_frame);

        $_all_columns = $this->get_id_of_colms_lvl1($post_id,$user_id);
        $_all_rows = $this->get_id_of_rows($post_id,$user_id);

        $all_columns = is_null($_all_columns) ? array() : $_all_columns;
        $all_rows = is_null($_all_rows) ? array() : $_all_rows;

        $_row_column_array = array();

        foreach ($cell_data['row'] as $key_r => $val_r) {
            foreach ($val_r as $colm_index => $colm_data) {
                if ( ! $colm_data['vl']) {
                    continue;
                }
                if ($colm_data['nt'] == 'i') {
                    $_name_type = $lb_k_conn;
                    $_name_val_text = NULL;
                    $_name_user_id = $colm_data['vl'];
                } else if ($colm_data['nt'] == 't') {
                    $_name_type = 'm';
                    $_name_val_text = $colm_data['vl'];
                    $_name_user_id = NULL;
                }
                $key_row = $all_rows[$key_r];
                $key_colm = $all_columns[$colm_index];
                $_row_column_array[] = array(
                    'hof_id'         => $post_id,
                    'hof_row_id'     => $key_row,
                    'column_head_id' => $key_colm,
                    'name_type'      => $_name_type,
                    'name_val_text'  => $_name_val_text,
                    'name_user_id'   => $_name_user_id,
                    'user_id'        => $user_id
                );
            }
        }

        $this->db->insert_batch('hof_at_subjectuser',$_row_column_array);

        return $post_id;
    }

    function get_available_tm_id_in_generic_event($event_id,$tournament,$gender)
    {   
        $available_tournaments = ceh_tm_list_with_gender_categories_type_event($event_id);
        if (array_key_exists($tournament, $available_tournaments) && array_key_exists($gender, $available_tournaments[$tournament]))
        {
            $tournament = $available_tournaments[$tournament][$gender]['tm'];
            return $tournament;
        }

        return false;
    }

    function automated_column_data_for_generic_event($event_id,$players,$event,$event_filter,$columns)
    { 
       
        $_user_id = array();

        foreach ($players as $player) {
            if ($this->db->escape($player)) {
                $_user_id[] = $player;
            }
        }

        if (count($_user_id) == 0) {
            return array();
        }

        $user_id = implode(',', $_user_id);

        $frame = array();

        foreach ($columns as $key => $column) {
            if ($column[1]) {
                $frame[$column[1]] = array('index'=>$key,'data'=>array());
            }
        }

        $select_column = array();
        $select_column[] = 'l.player_id';

        if (array_key_exists('player_rank', $frame)) {
            $select_column[] = 'l.player_rank, l.player_rank_text';
        }

        if (array_key_exists('player_name', $frame)) {
            $select_column[] = 'l.player_user_id, l.player_name';
        }

        if (array_key_exists('player_chst', $frame)) {
            $select_column[] = 'l.extra';
        }

        if (array_key_exists('scpo_name', $frame)) {
            $select_column[] = 'l.user_id';
        }

        $_select_column = implode(',', $select_column);

        $sql  = ' SELECT '.$_select_column.' FROM aipscb_19_player_list l ';
        $sql .= ' INNER JOIN (SELECT user_id FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND STATUS = "final_submit") e ON l.user_id = e.user_id ';
        $sql .= ' WHERE l.event_id = '.$event_id;
      
      if (count($event_filter) > 0) {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify REGEXP "[[:<:]]('.(implode('|', $event_filter)).')[[:>:]]" AND l.status = "draft")) ';
      } else {          
          $sql .= ' AND (l.status = "qualify" OR (l.player_event_qualify IS NOT NULL AND l.status = "draft")) ';
      }

        $sql .= ' AND l.player_id IN ('.$user_id.') ';
        $sql .= ' ORDER BY l.user_id ';
        $obj = $this->db->query($sql);
        
        $_index = 0;
        if ($obj->num_rows() > 0) {
            if (array_key_exists('scpo_name', $frame)) {
                $Gov_Orgs = $this->admin_acitivities_model->state_cpo_allsport_name_data();
            }

            $_index = 0;

            foreach ($obj->result() as $item) {
                if (array_key_exists('player_rank', $frame)) {
                    $frame['player_rank']['data'][$_index] = 
                    array(0, $item->player_rank=='Other'?$item->player_rank_text:$item->player_rank);
                }

                if (array_key_exists('player_name', $frame)) {
                    $frame['player_name']['data'][$_index] = 
                    array($item->player_user_id, $item->player_name);
                }

                if (array_key_exists('player_chst', $frame)) {
                    $extra = is_null($item->extra) ? array() : json_decode($item->extra, true);
                    $frame['player_chst']['data'][$_index] = 
                    array(0, (array_key_exists($event, $extra) ? $extra[$event] : ''));
                }

                if (array_key_exists('scpo_name', $frame)) {
                    $frame['scpo_name']['data'][$_index] = 
                    array(0, (isset($Gov_Orgs[$item->user_id]) ? $Gov_Orgs[$item->user_id] : ''));
                }

                $_index++;
            }
        }

        $frame['highest_index'] = $_index;

        return $frame;
    }

}

/*End of file create_leader_board_model.php*/
/*Location: ./application/models/create_leader_board_model.php*/
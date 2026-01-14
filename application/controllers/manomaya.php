<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manomaya extends CI_Controller{
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function __construct(){
        parent::__construct();
    }
    function _index(){
        $this->load->database();


        ///////////////////////////////////////////////////////////////////////////
        // qualified players in                                                  //
        // 67th B.N. Mullik Memorial All India Police Football Championship 2018 //
        ///////////////////////////////////////////////////////////////////////////

        $sql = " SELECT player_user_id FROM aipscb_19_player_list ";
        $sql .= " WHERE event_id = 3 AND STATUS = 'qualify' ";
        $obj = $this->db->query($sql);

        $loop = array();

        foreach ($obj->result() as $result)
        {
            if ( ! array_key_exists($result->player_user_id,$loop))
            {
                $loop[] = $result->player_user_id;
            }
        }

        $aipscb = ch_cluster_master_id();
        
        $this->load->model('cluster_event/qualify_model');

        $this->qualify_model->add_in_connection($aipscb,$loop);
    }
}

/* End of file manomaya.php */
/* Location: ./application/controllers/manomaya.php */
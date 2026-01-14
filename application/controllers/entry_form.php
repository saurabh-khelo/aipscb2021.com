<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Entry_form extends CI_Controller{
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    function __construct(){
        parent::__construct();
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    function index($event_id,$user_id){
        $this->load->model(array('cluster_event/cluster_event_model'));

        if (is_null($event_data = $this->cluster_event_model->event_data($event_id))) {
            show_404();
        }

        $this->load->library('tank_auth');
        $this->load->helper('dynamic_sports');

        if ($this->tank_auth->is_logged_in_admin()) {
            if ($this->tank_auth->get_admin_access_role()==='mas') {
            } else if ($this->tank_auth->get_admin_access_role()==='eo') {
                if ( ! $this->cluster_event_model->get_if_event_associated_with_eo($event_id,$this->tank_auth->get_user_id_admin())) {
                    show_404();
                }
            }
        } else {
            $_http_referer = $this->input->server('HTTP_REFERER');

            if ( ! $_http_referer) {
                show_404();
            }

            $b64_user_id = ($this->input->get('a',true));
            $user_id = base64_decode($b64_user_id);
            $user_id = (int) $user_id;

            if ( ! $this->cluster_event_model->get_if_user_id_is_listed_scpo($user_id)) {
                show_404();
            }

            $slug = (string) $this->cluster_event_model->get_event_slug($event_id);

            $_referer = $this->config->item('event_aipscb_url').'plugins/cluster_events?action=final-submit&event='.$slug;

            if ($_referer !== $_http_referer) {
                //show_404();
            }
        }

        $get_event_manager = aceh_get_event_manager_by_id($event_id);
        if($get_event_manager['event_manager']=="dyc") {

               $method = ('_view_dynamic_data');
            
        }else{
               $method = ('_view_').($event_id);
        }  

        if ( ! method_exists($this, $method)) {
            show_404();
        }

        $this->$method($user_id,$event_id,$event_data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 7th All India Police Archery Championship - 2018
     */
    function _view_2($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_2_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/7th_All_India_Police_Archery_Championship_2018',$data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 67th B.N. Mullik Memorial All India Police Football Championship 2018
     */
    function _view_3($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_3_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/67th_BN_Mullik_Memorial_All_India_Police_Football_Championship_2018',$data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 19th All India Police Band Competition 2018
     */
    function _view_4($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_4_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/19th_all_india_police_band_competition_2018',$data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 67th All India Police Wrestling Cluster 2018
     */
    function _view_5($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_5_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/67th_all_india_police_wrestling_cluster_2018',$data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 12th All India Police Shooting Sports Championship-2018
     */
    function _view_6($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_6_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/12th_all_india_police_shooting_sports_championship_2018',$data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 67th All India Police Aquatic & Cross Country Championship-2018
     */
    function _view_7($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_7_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/67th_all_india_police_aquatic_cross_country_championship_2018',$data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 67th All India Police Volleyball Cluster – 2018
     */
    function _view_8($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_8_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/67th_all_india_police_volleyball_cluster_championship_2018',$data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 62nd All India Police Duty Meet - 2018
     */
    function _view_19($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_19_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/62nd_All_India_Police_Duty_Meet_2018',$data);
    }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
        /**
         * Golf Tournament 2019 by Ravi
         */
        function _view_21($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_21_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/23rd_all_india_police_golf_tournament-2019',$data);
        }

    /**
     * 8th All India Police Archery Championship - 2019
     */
    function _view_24($user_id,$event_id,$event_data){

           
        $this->load->library('cluster_event/entry_form/event_id_24_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);
       
        $this->load->view('cluster_event/entry_form/8th_All_India_Police_Archery_Championship_2019',$data);
    }

    /**
     * 
        4th ALL India Police Judo Cluster Championship - 2019
     */
    function _view_25($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_25_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/4th_all_india_police_judo_cluster_2019',$data);
        }
      
    /**
     * 68th All India Police Wrestling Cluster 2019
     */
    function _view_26($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_26_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/68th_all_india_police_wrestling_cluster_2019',$data);
        }
/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */

/* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
    /**
     * 68th  All India Police Football Championship 2018
     */
    function _view_28($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_28_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/68th_All_India_Police_Football_Championship_2019',$data);
    }

     /**
     * 68th  All India Police Hockey Championship 2018
     */
    function _view_29($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_29_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        $this->load->view('cluster_event/entry_form/68th_All_India_Police_Hockey_Championship_2019',$data);
    }

    /* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
        /**
         * 20th All India Police Band Competition 2019
         */
        function _view_32($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_32_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/20th_all_india_police_band_competition_2019',$data);
        }
    /* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
        /**
         * 68th All India Police Aquatic & Cross Country Championship-2019
         */
        function _view_34($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_34_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/68th_all_india_police_aquatic_cross_country_championship_2019',$data);
        }

    /* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
        /**
         * 10th  All India Police commando Championship 2019
         */
        function _view_36($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_36_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/10th_All_India_Police_Commando_Championship_2019',$data);
        }

    /* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
        /**
         * 68th All India Police Water Sports Championship-2019
         */
        function _view_27($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_27_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/19th_all_india_police_water_sports_championship_2019',$data);
        }

    /**
     * 20th All India Police Lawn Tennis Championship - 2019
     */
    function _view_35($user_id,$event_id,$event_data){

           
        $this->load->library('cluster_event/entry_form/event_id_35_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);
       
        $this->load->view('cluster_event/entry_form/20th_All_India_Police_Lawn_Tennis_Championship_2019',$data);
    }


    /**
     * 12th All India Police Badminton Championship - 2019
     */
    function _view_20($user_id,$event_id,$event_data){

           
        $this->load->library('cluster_event/entry_form/event_id_20_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);
       
        $this->load->view('cluster_event/entry_form/12th_All_India_Police_Badminton_Championship_2019',$data);
    }

    /* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
        /**
         * 13th All India Police Shooting Sports Championship-2019
         */
        function _view_37($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_37_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/13th_all_india_police_shooting_sports_championship_2019',$data);
        }


    /* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
        /**
         * 68th All India Police Volleyball Cluster – 2019
         */
        function _view_30($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_30_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/68th_all_india_police_volleyball_cluster_championship_2019',$data);
        }
    /* --------- --------- --------- --------- --------- --------- --------- --------- --------- --------- */
        /**
         * 63rd All India Police Duty Meet - 2019
         */
        function _view_33($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_33_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/63rd_All_India_Police_Duty_Meet_2019',$data);
        }

    /**
     * 
        20th ALL India Police Shooting(AIPDM) Championship - 2019
     */
    function _view_22($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_22_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/20th_all_india_police_shooting_aipdm_cluster_2019',$data);
        }

    /**
     * 
        68th ALL India Police Athletics Championship - 2019
     */
    function _view_23($user_id,$event_id,$event_data){
            $this->load->library('cluster_event/entry_form/event_id_23_lib',null,'entry_form_lib');

            $data = $this->entry_form_lib->index($event_id,$user_id);

            $this->load->view('cluster_event/entry_form/68th_all_india_police_athletics_cluster_2019',$data);
        }

    /*** DYNAMIC ENTRY FORM TEMPLATES **/
    function _view_dynamic_data($user_id,$event_id,$event_data){

        $entry_form_template = get_entry_form_template_by_event_id($event_id);
        if($entry_form_template=="equestrian_championship"){

            $this->load->library('cluster_event/entry_form/equestrian_event_lib',null,'entry_form_lib');
        } else if($entry_form_template=="duty_meet_competition"){

            $this->load->library('cluster_event/entry_form/duty_meet_event_lib',null,'entry_form_lib');
        } else if($entry_form_template=="generic" && $event_data->event_sports==52){
            $entry_form_template = "commando_competition";
            $this->load->library('cluster_event/entry_form/commando_event_lib',null,'entry_form_lib');
        } else if($entry_form_template=="band_competition"){

            $this->load->library('cluster_event/entry_form/band_event_lib',null,'entry_form_lib');
        } else if($entry_form_template=="shooting_aipdm_cluster"){

            $this->load->library('cluster_event/entry_form/shooting_aipdm_cluster_lib',null,'entry_form_lib');
        } else if($entry_form_template=="golf_tournament"){

            $this->load->library('cluster_event/entry_form/golf_tournament_lib',null,'entry_form_lib');
        } else if($entry_form_template=="badminton_championship"){

            $this->load->library('cluster_event/entry_form/badminton_championship_lib',null,'entry_form_lib');
        } else if($entry_form_template=="archery_championship"){

            $this->load->library('cluster_event/entry_form/archery_championship_lib',null,'entry_form_lib');
        }  else {

            $this->load->library('cluster_event/entry_form/generic_entry_form_lib',null,'entry_form_lib');
        }

        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        $this->load->view('cluster_event/entry_form/'.$entry_form_template,$data);
    }     







}

/* End of file entry_form.php */
/* Location: ./application/controllers/entry_form.php */
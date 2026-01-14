<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Download_report extends CI_Controller{

    private $date_Ymd_his    = 'Y-m-d H:i:s';

    function __construct(){
        parent::__construct();
        $this->load->library('tank_auth');

        if (strpos($this->input->server('REQUEST_URI'), 'download_report')){
            $this->input->is_ajax_request() ? outp_json() : show_404();
        }

        if ( ! $this->tank_auth->is_logged_in_admin()) {
            $this->input->is_ajax_request() ? outp_json('error','Please Login') : redirect('adminlogin');
        }

        $this->load->model('admin_acitivities_model');
    }

    function registered_players_images_zip(){
        $event_id = ce_event_id();
        $event_entryFormTemplate = ce_event_entryFormTemplate();

        $gov_org = (int) $this->input->get('user_id',true);

        $scpo = $this->admin_acitivities_model->state_cpo_allsport_name_data('WHEREIN','user_id',$gov_org);

        if ( ! array_key_exists($gov_org, $scpo)) {
            show_404();
        }

        $state_cpo = $scpo[$gov_org];
        $event_slug_lcase = url_title(str_replace('-', '_', ce_event_slug()),'_',true);
        $state_cpo_lcase = url_title($scpo[$gov_org],'_',true);



        if($event_entryFormTemplate == 'archery_championship' || $event_entryFormTemplate == 'badminton_championship' || $event_entryFormTemplate == 'generic' || $event_entryFormTemplate == 'shooting_aipdm_cluster' || $event_entryFormTemplate == 'band_competition' || $event_entryFormTemplate == 'golf_tournament' || $event_entryFormTemplate == 'duty_meet_competition' || $event_entryFormTemplate == 'equestrian_championship') {

            $player_images = $this->admin_acitivities_model->registered_players_images($event_id,$gov_org);
            
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');

                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($player->player_name,'_',true);
                    $path = $absolute.$player->image_path.$player->image_name;
                    $this->zip->read_file($path,$filename_lcase);
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase);

        }else{
            if ($event_id==19) {
                $player_images = $this->admin_acitivities_model->registered_players_images($event_id,$gov_org);

                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');

                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($player->player_name,'_',true);
                    $path = $absolute.$player->image_path.$player->image_name;
                    $this->zip->read_file($path,$filename_lcase);
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase);
            } else if ($event_id==24) {
                $player_images = $this->admin_acitivities_model->registered_players_images($event_id,$gov_org);
                //print_r($player_images);die;
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');

                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($player->player_name,'_',true);
                    $path = $absolute.$player->image_path.$player->image_name;
                    $this->zip->read_file($path,$filename_lcase);
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase);
            } else if ($event_id==25) {
                $player_images = $this->admin_acitivities_model->registered_players_images($event_id,$gov_org);
               
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');

                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($player->player_name,'_',true);
                    $path = $absolute.$player->image_path.$player->image_name;
                    $this->zip->read_file($path,$filename_lcase);
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase);
            } else if ($event_id==28 || $event_id==29) {
                $player_images = $this->admin_acitivities_model->registered_players_images($event_id,$gov_org);
               
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');

                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($player->player_name,'_',true);
                    $path = $absolute.$player->image_path.$player->image_name;
                    $this->zip->read_file($path,$filename_lcase);
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase);
            } else if ($event_id==36 || $event_id==34 || $event_id==32 || $event_id==27 || $event_id==20 || $event_id==37 || $event_id==30 || $event_id==26 || $event_id==22 || $event_id==23) {
                $player_images = $this->admin_acitivities_model->registered_players_images($event_id,$gov_org);
               
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');

                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($player->player_name,'_',true);
                    $path = $absolute.$player->image_path.$player->image_name;
                    $this->zip->read_file($path,$filename_lcase);
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase);
            } else {
                show_404();
            }
        }

            
    }
    function registered_officers_images_zip(){
        $event_id = ce_event_id();
        $event_entryFormTemplate = ce_event_entryFormTemplate();


        $gov_org = (int) $this->input->get('user_id',true);

        $scpo = $this->admin_acitivities_model->state_cpo_allsport_name_data('WHEREIN','user_id',$gov_org);

        if ( ! array_key_exists($gov_org, $scpo)) {
            show_404();
        }

        $state_cpo = $scpo[$gov_org];
        $event_slug_lcase = url_title(str_replace('-', '_', ce_event_slug()),'_',true);
        $state_cpo_lcase = url_title($scpo[$gov_org],'_',true);


        if($event_entryFormTemplate == 'archery_championship') {


            $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
            $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
      
            if (is_null($player_images)) {
                show_404();
            }

            $this->config->load('domain');
            $this->load->library('zip');

           $absolute = $this->config->item('srvr_doc_root');
            $officers_details=array();
                foreach ($officers_name as $key => $value) {
                  $officers_details[]=$value->user_value;
                }
               
                $index=0;
            foreach ($player_images as $player) {
                $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$index],'_',true);
                $path = $absolute.$player->user_value;
                $this->zip->read_file($path,$filename_lcase);
                $index++;
            }

            $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');

        }elseif($event_entryFormTemplate == 'badminton_championship') {

            $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
            $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
           
            if (is_null($player_images)) {
                show_404();
            }

            $this->config->load('domain');
            $this->load->library('zip');

           $absolute = $this->config->item('srvr_doc_root');
            $officers_details=array();
                foreach ($officers_name as $key => $value) {
                  $officers_details[]=$value->user_value;
                }
              
                $index=0;
               
            foreach ($player_images as $player) {             

                for ($i=0; $i < count($officers_name); $i++) { 
                    if($player->dyfield_id==$officers_name[$i]->dyfield_id){
                     $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$i],'_',true);
                     $path = $absolute.$player->user_value;
                     $this->zip->read_file($path,$filename_lcase);
                     $index++;   
                    }
                }                
            }

            $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            
        }elseif($event_entryFormTemplate == 'shooting_aipdm_cluster') {

            $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
            $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
           
            if (is_null($player_images)) {
                show_404();
            }

            $this->config->load('domain');
            $this->load->library('zip');

           $absolute = $this->config->item('srvr_doc_root');
            $officers_details=array();
            if(!empty($officers_name)){

                foreach ($officers_name as $key => $value) {
                  $officers_details[]=$value->user_value;
                }
            }
              
                $index=0;
               
            foreach ($player_images as $player) {             

                for ($i=0; $i < count($officers_name); $i++) { 
                    if($player->dyfield_id==$officers_name[$i]->dyfield_id){
                     $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$i],'_',true);
                     $path = $absolute.$player->user_value;
                     $this->zip->read_file($path,$filename_lcase);
                     $index++;   
                    }
                }                
            }

            $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            
        }elseif($event_entryFormTemplate == 'band_competition') {

            $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
            $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
           
            if (is_null($player_images)) {
                show_404();
            }

            $this->config->load('domain');
            $this->load->library('zip');

           $absolute = $this->config->item('srvr_doc_root');
            $officers_details=array();
            if(!empty($officers_name)){

                foreach ($officers_name as $key => $value) {
                  $officers_details[]=$value->user_value;
                }
            }
              
                $index=0;
               
            foreach ($player_images as $player) {             

                for ($i=0; $i < count($officers_name); $i++) { 
                    if($player->dyfield_id==$officers_name[$i]->dyfield_id){
                     $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$i],'_',true);
                     $path = $absolute.$player->user_value;
                     $this->zip->read_file($path,$filename_lcase);
                     $index++;   
                    }
                }                
            }

            $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            
        }elseif($event_entryFormTemplate == 'golf_tournament') {

            $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
            $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
           
            if (is_null($player_images)) {
                show_404();
            }

            $this->config->load('domain');
            $this->load->library('zip');

           $absolute = $this->config->item('srvr_doc_root');
            $officers_details=array();
            if(!empty($officers_name)){

                foreach ($officers_name as $key => $value) {
                  $officers_details[]=$value->user_value;
                }
            }
              
                $index=0;
               
            foreach ($player_images as $player) {             

                for ($i=0; $i < count($officers_name); $i++) { 
                    if($player->dyfield_id==$officers_name[$i]->dyfield_id){
                     $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$i],'_',true);
                     $path = $absolute.$player->user_value;
                     $this->zip->read_file($path,$filename_lcase);
                     $index++;   
                    }
                }                
            }

            $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            
        }elseif($event_entryFormTemplate == 'generic') {

            $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
            $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
           
            if (is_null($player_images)) {
                show_404();
            }

            $this->config->load('domain');
            $this->load->library('zip');

           $absolute = $this->config->item('srvr_doc_root');
            $officers_details=array();
            if(!empty($officers_name)){

                foreach ($officers_name as $key => $value) {
                  $officers_details[]=$value->user_value;
                }
            }
              
                $index=0;
               
            foreach ($player_images as $player) {             

                for ($i=0; $i < count($officers_name); $i++) { 
                    if($player->dyfield_id==$officers_name[$i]->dyfield_id){
                     $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$i],'_',true);
                     $path = $absolute.$player->user_value;
                     $this->zip->read_file($path,$filename_lcase);
                     $index++;   
                    }
                }                
            }

            $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            
        }else{

            if ($event_id==24) {
                $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
                $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
          
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');
                $officers_details=array();
                    foreach ($officers_name as $key => $value) {
                      $officers_details[]=$value->user_value;
                    }
                   
                    $index=0;
                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$index],'_',true);
                    $path = $absolute.$player->user_value;
                    $this->zip->read_file($path,$filename_lcase);
                    $index++;
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            } else if ($event_id==25) {
                $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
                $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
           
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');
                $officers_details=array();
                    foreach ($officers_name as $key => $value) {
                      $officers_details[]=$value->user_value;
                    }
                  
                    $index=0;
                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$index],'_',true);
                    $path = $absolute.$player->user_value;
                    $this->zip->read_file($path,$filename_lcase);
                    $index++;
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            } else if ($event_id==28 || $event_id==29) {
                $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
                $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
               
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');
                $officers_details=array();
                    foreach ($officers_name as $key => $value) {
                      $officers_details[]=$value->user_value;
                    }
                  
                    $index=0;
                    
                foreach ($player_images as $player) {
                    $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$index],'_',true);
                    $path = $absolute.$player->user_value;
                    $this->zip->read_file($path,$filename_lcase);
                    $index++;
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            } else if ($event_id==36 || $event_id==32 || $event_id==34 || $event_id==27 || $event_id==20|| $event_id==37 || $event_id==30 || $event_id==26 || $event_id==22|| $event_id==23) {
                $player_images = $this->admin_acitivities_model->registered_officers_images($event_id,$gov_org);
                $officers_name = $this->admin_acitivities_model->registered_officers_name($event_id,$gov_org);
               
                if (is_null($player_images)) {
                    show_404();
                }

                $this->config->load('domain');
                $this->load->library('zip');

               $absolute = $this->config->item('srvr_doc_root');
                $officers_details=array();
                    foreach ($officers_name as $key => $value) {
                      $officers_details[]=$value->user_value;
                    }
                  
                    $index=0;
                   
                foreach ($player_images as $player) {             

                    for ($i=0; $i < count($officers_name); $i++) { 
                        if($player->dyfield_id==$officers_name[$i]->dyfield_id){
                         $filename_lcase = $state_cpo_lcase.'_'.url_title($officers_details[$i],'_',true);
                         $path = $absolute.$player->user_value;
                         $this->zip->read_file($path,$filename_lcase);
                         $index++;   
                        }
                    }                
                }

                $this->zip->download($event_slug_lcase.'_'.$state_cpo_lcase.'_officers');
            } else {
                show_404();
            }

        }


        
    }
}

/* End of file download_report.php */
/* Location: ./application/controllers/plugins/download_report.php */
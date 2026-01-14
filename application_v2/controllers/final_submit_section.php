<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// final_submit(event_id,user_id)                                                                                   //
// {                                                                                                                //
//     IF (mail_sent == 0)                                                                                          //
//     {                                                                                                            //
//         generate_pdf()                                                                                           //
//         {                                                                                                        //
//             (string) filepath_name = pdf_file_path_for_email_attachment() . pdf_file_name_for_email_attachment() //
//             save_pdf_in_directory(filepath_name)                                                                 //
//             (boolean) mail_sent =                                                                                //
//             send_mail()                                                                                          //
//             {                                                                                                    //
//                 to_(first_person,team_manager,authorized_signatory)                                              //
//                 from_(website_admin)                                                                             //
//                 reply_to_(team_manager)                                                                          //
//                 attachment(filepath_name)                                                                        //
//             }                                                                                                    //
//             IF (mail_sent)                                                                                       //
//             {                                                                                                    //
//                 WHERE (                                                                                          //
//                 event_id = event_id                                                                              //
//                 user_id = user_id                                                                                //
//                 mail_sent = 0                                                                                    //
//                 )                                                                                                //
//                 UPDATE (                                                                                         //
//                 mail_sent = 1                                                                                    //
//                 pdf_path  = PATH_file_pdf                                                                        //
//                 pdf_name  = NAME_file_pdf                                                                        //
//                 update_dt = date('Y-m-d h:i:s')                                                                  //
//                 )                                                                                                //
//             }                                                                                                    //
//             ELSE                                                                                                 //
//             {                                                                                                    //
//                 delete_file(filepath_name)                                                                       //
//             }                                                                                                    //
//         }                                                                                                        //
//     }                                                                                                            //
// }                                                                                                                //
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// final_submit(event_id,user_id)                                                                                   //
// {                                                                                                                //
//     IF (mail_sent == 0)                                                                                          //
//     {                                                                                                            //
//         generate_pdf()                                                                                           //
//         {                                                                                                        //
// (-)         (string) filepath_name = e_ . EVENT_ID . _U_ . USER_ID . time()                                      //
// (+)         (string) filepath_name = SCPO_NAME . _ . EVENT_SLUG                                                  //
//             save_pdf_in_directory(filepath_name)                                                                 //
//         }                                                                                                        //
//                                                                                                                  //
//         (boolean) mail_sent =                                                                                    //
//         send_mail()                                                                                              //
//         {                                                                                                        //
//             to_(first_person,team_manager,authorized_signatory)                                                  //
//             from_(website_admin)                                                                                 //
//             reply_to_(team_manager)                                                                              //
//             attachment(filepath_name)                                                                            //
//         }                                                                                                        //
//                                                                                                                  //
//         WHERE (                                                                                                  //
//         event_id = event_id                                                                                      //
//         user_id = user_id                                                                                        //
//         mail_sent = 0                                                                                            //
//         )                                                                                                        //
//         UPDATE (                                                                                                 //
//         mail_sent = 1                                                                                            //
//         pdf_path  = PATH_file_pdf                                                                                //
//         pdf_name  = NAME_file_pdf                                                                                //
//         update_dt = date('Y-m-d h:i:s')                                                                          //
//         )                                                                                                        //
//     }                                                                                                            //
// }                                                                                                                //
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

include_once APPPATH.'/third_party/mpdf/mpdf.php';

class Final_submit_section extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('dynamic_sports');
    }
    function _pdf_name($event_id=0,$user_id=0,$include_name=false){
        if ($event_id>0 && $user_id>0)
        {
            if ($include_name)
            {
                $this->load->model(array('cluster_event/cluster_event_model'));

                list($state_cpo_name,$event_slug) = $this->cluster_event_model->state_cpo_name_and_event_slug($user_id,$event_id);

                $filename  = '';

                if ($state_cpo_name != '')
                {
                    $filename .= url_title($state_cpo_name,'_',true);
                }

                if ($event_slug != '')
                {
                    $filename .= ($filename == '' ? '' : '_') . str_replace('-', '_', $event_slug);
                }

                if ($filename == '')
                {
                    $filename = 'e_' . $event_id . '_u_' . $user_id . '_' . time();
                }
            }
            else
            {
                $filename = 'e_' . $event_id . '_u_' . $user_id . '_' . time();
            }
        }
        else
        {
            $filename = date('Y_m_d_h_i_s_a',time()) . '_' . rand() . time();
        }

        $filename .= '.pdf';

        return $filename;
    }
    function _pdf_location(){
        return 'media/pdf/fs/';
    }


    function index($event_id,$user_id){

        
        log_message("error","user_id : ".$user_id);
        log_message("error","event_id : ".$event_id);

        ////////////////////////////
        // PERFORMING VALIDATIONS //
        ////////////////////////////

        $action = $this->input->get('action',true);

        if ( ! ($event_id > 0 && $user_id > 0))
        {
            log_message("error","CASE_0");
            show_404();
        }

        $this->load->model(array('cluster_event/cluster_event_model'));

        $event_data = $this->cluster_event_model->event_data($event_id);

        if (is_null($event_data))
        {
            log_message("error","CASE_1");
            show_404();
        }

        $event_entryFormTemplate = $event_data->entry_form_template;

        $scpo_data = $this->cluster_event_model->scpo_data_in_event($event_id,$user_id);

        if (is_null($scpo_data))
        {
            log_message("error","CASE_2");
            show_404();
        }

        $final_submit = $scpo_data->status == 'final_submit' ? true : false;

        if ( ! $final_submit)
        {
            log_message("error","CASE_3");
            show_404();
        }

        if (is_null($event_data->event_asgn_org_email) || strlen($event_data->event_asgn_org_email) == 0)
        {
            log_message("error","CASE_4");
            /*show_404();*/
            $event_asgn_org_email = false;
        }
        else
        {
            $event_asgn_org_email = $event_data->event_asgn_org_email;
        }

        $mail_sent = $scpo_data->mail_sent == '1' ? true : false;

        if ($mail_sent)
        {
            log_message("error","CASE_5");

            if ($action!=='regenerate')
            {
                show_404();
            }
        }

        if($event_entryFormTemplate == 'archery_championship'){

            $method_html = ('_view_html_archery_championship');

            $method_header = ('_view_header_').('archery_championship');
            $method_footer = ('_view_footer_').('archery_championship');
            
        } else if($event_entryFormTemplate == 'badminton_championship'){

            $method_html = ('_view_html_badminton_championship');

            $method_header = ('_view_header_').('badminton_championship');
            $method_footer = ('_view_footer_').('badminton_championship');
            
        } else if($event_entryFormTemplate == 'generic' && $event_data->event_sports==52){
            /** For Commando sports **/
            $method_html = ('_view_html_commando_event');

            $method_header = ('_view_header_').('commando_event');
            $method_footer = ('_view_footer_').('commando_event');
            
        } else if($event_entryFormTemplate == 'generic'){

            $method_html = ('_view_html_generic_event');

            $method_header = ('_view_header_').('generic_event');
            $method_footer = ('_view_footer_').('generic_event');
            
        } else if($event_entryFormTemplate == 'shooting_aipdm_cluster'){

            $method_html = ('_view_html_shooting_aipdm_cluster');

            $method_header = ('_view_header_').('shooting_aipdm_cluster');
            $method_footer = ('_view_footer_').('shooting_aipdm_cluster');
            
        } else if($event_entryFormTemplate == 'band_competition'){

            $method_html = ('_view_html_band_event');

            $method_header = ('_view_header_').('band_event');
            $method_footer = ('_view_footer_').('band_event');
            
        } else if($event_entryFormTemplate == 'golf_tournament'){

            $method_html = ('_view_html_golf_tournament');

            $method_header = ('_view_header_').('golf_tournament');
            $method_footer = ('_view_footer_').('golf_tournament');
            
        } else if($event_entryFormTemplate == 'duty_meet_competition'){

            $method_html = ('_view_html_duty_meet_competition');

            $method_header = ('_view_header_').('duty_meet_competition');
            $method_footer = ('_view_footer_').('duty_meet_competition');
            
        } else if($event_entryFormTemplate == 'equestrian_championship'){

            $method_html = ('_view_html_equestrian_championship');

            $method_header = ('_view_header_').('equestrian_championship');
            $method_footer = ('_view_footer_').('equestrian_championship');
            
        } else{

            $method_html = ('_view_html_').($event_id);
            $method_header = ('_view_header_').($event_id);
            $method_footer = ('_view_footer_').($event_id);
        }
        

        if ( ! method_exists($this, $method_html))
        {
            log_message("error","CASE_6");
            show_404();
        }

        $scpo_name           = $this->cluster_event_model->scpo_profile_name($user_id);
        $event_name          = (!is_null($event_data->event_name) && strlen($event_data->event_name)>0) ? $event_data->event_name : false;
        $email_team_manager  = (!is_null($scpo_data->team_mngr_f2) && strlen($scpo_data->team_mngr_f2)>0) ? ($scpo_data->team_mngr_f2) : false;
        $email_auth_sign     = (!is_null($scpo_data->auth_sign_email) && strlen($scpo_data->auth_sign_email)>0) ? ($scpo_data->auth_sign_email) : false;
        $team_manager_name   = (!is_null($scpo_data->team_mngr_f1) && strlen($scpo_data->team_mngr_f1)>0) ? ($scpo_data->team_mngr_f1) : false;
        $team_manager_number = (!is_null($scpo_data->team_mngr_f3) && strlen($scpo_data->team_mngr_f3)>0) ? ($scpo_data->team_mngr_f3) : false;

        ////////////////////
        // GENERATING PDF //
        ////////////////////

        

        $header = $this->$method_header();
        $html = $this->$method_html($user_id,$event_id,$event_data);
        $footer = $this->$method_footer();

        $mpdf = new mPDF("en-GB-x","A4-L","","",10,10,10,10,6,3); // New PDF object with encoding & page size
        $mpdf->setAutoTopMargin = 'stretch'; // Set pdf top margin to stretch to avoid content overlapping
        $mpdf->setAutoBottomMargin = 'stretch'; // Set pdf bottom margin to stretch to avoid content overlapping
        $mpdf->SetHTMLHeader($header); // PDF header content
        $mpdf->SetHTMLFooter($footer); // PDF footer content
        // $mpdf->WriteHTML($stylesheet,1); // Writing stylesheet to pdf
        $mpdf->WriteHTML($html); // Writing html to pdf

        /* For Email
        $content = $mpdf->Output('', 'S'); // Saving pdf to attach to email
        $content = chunk_split(base64_encode($content)); */

        /* For sending Output to browser
        $mpdf->Output(); */

        /* For Download
        $mpdf->Output('lubus_mdpf_demo.pdf','D');*/

        /* For Saving in Directory */
        $file__pdf_location = $this->_pdf_location();
        $file__pdf_name = $this->_pdf_name($event_id,$user_id,true);
        $file_path_name = $file__pdf_location.'/'.$file__pdf_name;

        $mpdf->Output($file_path_name,'F');

        ///////////
        // EMAIL //
        ///////////

        $_to_email = '';

        if ($event_asgn_org_email)
        {
            $_to_email .= $event_asgn_org_email;
        }

        if ($email_team_manager)
        {
            $_to_email .= ','.$email_team_manager;
        }

        if ($email_auth_sign)
        {
            $_to_email .= ','.$email_auth_sign;
        }

        $_send_mail = strlen($_to_email)==0 ? false : true;

        if ($action==='regenerate')
        {
            $_send_mail = false;
        }

        if ($_send_mail)
        {
            $_from_email = $this->config->item('webmaster_email');
            $_from_name  = $this->config->item('website_name');

            if ($email_team_manager)
            {
                $_replyto_email = $email_team_manager;
            }

            if ($team_manager_name)
            {
                $_replyto_name  = $team_manager_name;
            }

            $_subject = $event_name ? 'AIPSCB - Entry submitted for '.$event_name.'!!!' : 'AIPSCB - ENTRY submitted!!!';

            $fs_data = array();
            $fs_data['scpo_name']           = $scpo_name;
            $fs_data['event_name']          = $event_name;
            $fs_data['email_team_manager']  = $email_team_manager;
            $fs_data['email_auth_sign']     = $email_auth_sign;
            $fs_data['team_manager_name']   = $team_manager_name;
            $fs_data['team_manager_number'] = $team_manager_number;

            $_message = $this->load->view('email/final_submit-html', $fs_data, TRUE);
            $_alt_msg = $this->load->view('email/final_submit-txt', $fs_data, TRUE);

            $this->load->library('email');
            $this->email->from($_from_email,$_from_name);
            $this->email->reply_to($_replyto_email,$_replyto_name);
            $this->email->to($_to_email);
            $this->email->subject($_subject);
            $this->email->message($_message);
            $this->email->set_alt_message($_alt_msg);
            $this->email->attach($file_path_name);

            if(ALLOW_SENT_MAIL == 'YES'){

                if ($this->email->send())
                {
                    $keep_file = true;
                }
                else
                {
                    $keep_file = false;
                    log_message("error","email : print_debugger");
                    log_message("error",$this->email->print_debugger());
                }

            }else{
                $keep_file = true;
            }
                
        }

        ///////////////////
        // UPDATE STATUS //
        ///////////////////

        $keep_file = ((@file_exists($file_path_name)));

        if ($keep_file)
        {
            $data = array();
            $data['mail_sent'] = 1;
            $data['pdf_path']  = $file__pdf_location;
            $data['pdf_name']  = $file__pdf_name;
            $data['dt_update'] = date('Y-m-d H:i:s');

            $wh = array();
            $wh['escpo_id']  = $scpo_data->escpo_id;
            $wh['event_id']  = $event_id;
            $wh['user_id']   = $user_id;

            if ($action!=='regenerate')
            {
                $wh['mail_sent'] = 0;
            }

            $this->db->where($wh)->update('aipscb_19_registered_state_cpo',$data);
        }
        else
        {
            if ((@file_exists($file_path_name)))
            {
                (@unlink($file_path_name));
            }
        }
    }

   

   //////////////////////////////////////////////////////
    // 8th All India Police Archery Championship - 2019 //
    //////////////////////////////////////////////////////
    function _view_header_archery_championship(){
        return '';
    }
    function _view_footer_archery_championship(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_archery_championship($user_id,$event_id,$event_data){
        
        $this->load->library('cluster_event/entry_form/archery_championship_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/archery_championship',$data, true); 


      /*  $this->load->library('cluster_event/entry_form/event_id_24_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);*/

       // return $this->load->view('cluster_event/final_submit/8th_All_India_Police_Archery_Championship_2019',$data,true);
    }

    /** Generate entry form pdf file for badminton event **/
    function _view_header_badminton_championship(){
        return '';
    }
    function _view_footer_badminton_championship(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_badminton_championship($user_id,$event_id,$event_data){

        $this->load->library('cluster_event/entry_form/badminton_championship_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/badminton_championship',$data, true); 
    }

    /*** Code For Generate PDF  File For Generic Events **/
    function _view_header_generic_event(){
        return '';
    }
    function _view_footer_generic_event(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_generic_event($user_id,$event_id,$event_data){ 
        
        $this->load->library('cluster_event/entry_form/generic_entry_form_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/generic',$data, true); 
    }

    /*** Code For Generate PDF  File For Commando Event Events **/
    function _view_header_commando_event(){
        return '';
    }
    function _view_footer_commando_event(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_commando_event($user_id,$event_id,$event_data){ 
        
        $this->load->library('cluster_event/entry_form/commando_event_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/commando_competition',$data, true); 
    }

    /*** Code For Generate PDF File For Shooting Aipdm Event **/
    function _view_header_shooting_aipdm_cluster(){
        return '';
    }
    function _view_footer_shooting_aipdm_cluster(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_shooting_aipdm_cluster($user_id,$event_id,$event_data){ 
        
        $this->load->library('cluster_event/entry_form/shooting_aipdm_cluster_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/shooting_aipdm_cluster',$data, true); 
    }

    /*** Code For Generate PDF File For Band Event **/
    function _view_header_band_event(){
        return '';
    }
    function _view_footer_band_event(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_band_event($user_id,$event_id,$event_data){ 
        
        $this->load->library('cluster_event/entry_form/band_event_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/band_competition',$data, true); 
    }

    /*** Code For Generate PDF File For Gold Tournament **/
    function _view_header_golf_tournament(){
        return '';
    }
    function _view_footer_golf_tournament(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_golf_tournament($user_id,$event_id,$event_data){ 
        
        $this->load->library('cluster_event/entry_form/golf_tournament_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/golf_tournament',$data, true); 
    }

    /*** Code For Generate PDF File For Duty Meet Competition **/
    function _view_header_duty_meet_competition(){
        return '';
    }
    function _view_footer_duty_meet_competition(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_duty_meet_competition($user_id,$event_id,$event_data){ 
        
        $this->load->library('cluster_event/entry_form/duty_meet_event_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/duty_meet_competition',$data, true); 
    }

    /*** Code For Generate PDF File For Equestrian Event **/
    function _view_header_equestrian_championship(){
        return '';
    }
    function _view_footer_equestrian_championship(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_equestrian_championship($user_id,$event_id,$event_data){ 
        
        $this->load->library('cluster_event/entry_form/equestrian_event_lib',null,'entry_form_lib');        
        $data = $this->entry_form_lib->index($event_id,$user_id,$event_data);
        
        return $this->load->view('cluster_event/final_submit/equestrian_championship',$data, true); 
    }
    
}

/* End of file entry_form.php */
/* Location: ./application/controllers/entry_form.php */
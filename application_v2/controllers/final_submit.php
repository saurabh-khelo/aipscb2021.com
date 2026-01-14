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

class Final_submit extends CI_Controller{
    function __construct(){
        parent::__construct();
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

        $method_html = ('_view_html_').($event_id);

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

        $method_header = ('_view_header_').($event_id);
        $method_footer = ('_view_header_').($event_id);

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
    // 7th All India Police Archery Championship - 2018 //
    //////////////////////////////////////////////////////

    function _view_header_2(){
        return '';
    }
    function _view_footer_2(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_2($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_2_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/7th_All_India_Police_Archery_Championship_2018',$data,true);
    }

    ///////////////////////////////////////////////////////////////////////////
    // 67th B.N. Mullik Memorial All India Police Football Championship 2018 //
    ///////////////////////////////////////////////////////////////////////////

    function _view_header_3(){
        return '';
    }
    function _view_footer_3(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_3($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_3_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/67th_BN_Mullik_Memorial_All_India_Police_Football_Championship_2018',$data,true);
    }

    /////////////////////////////////////////////////
    // 19th All India Police Band Competition 2018 //
    /////////////////////////////////////////////////

    function _view_header_4(){
        return '';
    }
    function _view_footer_4(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_4($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_4_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/19th_all_india_police_band_competition_2018',$data,true);
    }

    //////////////////////////////////////////////////
    // 67th All India Police Wrestling Cluster-2018 //
    //////////////////////////////////////////////////

    function _view_header_5(){
        return '';
    }
    function _view_footer_5(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_5($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_5_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/67th_all_india_police_wrestling_cluster_2018',$data,true);
    }

    /////////////////////////////////////////////////////////////
    // 12th All India Police Shooting Sports Championship-2018 //
    /////////////////////////////////////////////////////////////

    function _view_header_6(){
        return '';
    }
    function _view_footer_6(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_6($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_6_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/12th_all_india_police_shooting_sports_championship_2018',$data,true);
    }

    /////////////////////////////////////////////////////////////////////
    // 67th All India Police Aquatic & Cross Country Championship-2018 //
    /////////////////////////////////////////////////////////////////////

    function _view_header_7(){
        return '';
    }
    function _view_footer_7(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_7($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_7_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/67th_all_india_police_aquatic_cross_country_championship_2018',$data,true);
    }

    /////////////////////////////////////////////////////
    // 67th All India Police Volleyball Cluster – 2018 //
    /////////////////////////////////////////////////////

    function _view_header_8(){
        return '';
    }
    function _view_footer_8(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_8($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_8_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/67th_all_india_police_volleyball_cluster_championship_2018',$data,true);
    }

    ////////////////////////////////////////////
    // 62nd All India Police Duty Meet - 2018 //
    ////////////////////////////////////////////

    function _view_header_19(){
        return '';
    }
    function _view_footer_19(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_19($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_19_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/62nd_all_india_police_duty_meet_2018',$data,true);
    }

    //////////////////////////////////////////////////////
    // Golf tournament -2019                            //
    //////////////////////////////////////////////////////

    function _view_html_21($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_21_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/23rd_all_india_police_golf_tournament-2019',$data,true);
    }

    function _view_header_21(){
        return '';
    }
    function _view_footer_21(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }

    //////////////////////////////////////////////////////
    // 8th All India Police Archery Championship - 2019 //
    //////////////////////////////////////////////////////
    function _view_header_24(){
        return '';
    }
    function _view_footer_24(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_24($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_24_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/8th_All_India_Police_Archery_Championship_2019',$data,true);
    }

    //////////////////////////////////////////////////
    // 4th All India Police Judo Cluster-2018 //
    //////////////////////////////////////////////////

    function _view_header_25(){
        return '';
    }
    function _view_footer_25(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_25($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_25_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/4th_all_india_police_judo_cluster_2019',$data,true);
    }

    //////////////////////////////////////////////////
    // 68th All India Police Wrestling Cluster-2019 //
    //////////////////////////////////////////////////

    function _view_header_26(){
        return '';
    }
    function _view_footer_26(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_26($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_26_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/68th_all_india_police_wrestling_cluster_2019',$data,true);
    }

    ///////////////////////////////////////////////////////////////////////////
    // 68th All India Police Football Championship 2018 //
    ///////////////////////////////////////////////////////////////////////////

    function _view_header_28(){
        return '';
    }
    function _view_footer_28(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_28($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_28_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/68th_All_India_Police_Football_Championship_2019',$data,true);
    }
///////////////////////////////////////////////////////////////////////////
    // 68th All India Police Hockey Championship 2018 //
    ///////////////////////////////////////////////////////////////////////////

    function _view_header_29(){
        return '';
    }
    function _view_footer_29(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_29($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_29_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/68th_All_India_Police_Hockey_Championship_2019',$data,true);
    }
    /////////////////////////////////////////////////
    // 20th All India Police Band Competition 2018 //
    /////////////////////////////////////////////////

    function _view_header_32(){
        return '';
    }
    function _view_footer_32(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_32($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_32_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/20th_all_india_police_band_competition_2019',$data,true);
    }

    ///////////////////////////////////////////////////////////////////////////
    // 10th All India Police Commando Championship 2019 //
    ///////////////////////////////////////////////////////////////////////////

    function _view_header_36(){
        return '';
    }
    function _view_footer_36(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_36($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_36_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/10th_All_India_Police_Commando_Championship_2019',$data,true);
    }



    /////////////////////////////////////////////////////////////////////
    // 19th All India Police Water Sports Championship-2018 //
    /////////////////////////////////////////////////////////////////////

    function _view_header_27(){
        return '';
    }
    function _view_footer_27(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_27($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_27_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/19th_all_india_police_watersports_championship_2019',$data,true);
    }


    /////////////////////////////////////////////////
    // 12th All India Police Badminton Competition 2019 //
    /////////////////////////////////////////////////

    function _view_header_20(){
        return '';
    }
    function _view_footer_20(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_20($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_20_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/12th_All_India_Police_Badminton_Championship_2019',$data,true);
    }

    /////////////////////////////////////////////////////////////
    // 13th All India Police Shooting Sports Championship-2019 //
    /////////////////////////////////////////////////////////////

    function _view_header_37(){
        return '';
    }
    function _view_footer_37(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_37($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_37_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/13th_all_india_police_shooting_sports_championship_2019',$data,true);
    }


    ///////////////////////////////////////////////////////////////////////////
    // 68th All India Police Volleyball Championship 2019 //
    ///////////////////////////////////////////////////////////////////////////

    function _view_header_30(){
        return '';
    }
    function _view_footer_30(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_30($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_30_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/68th_all_india_police_volleyball_cluster_championship_2019',$data,true);
    }

    /////////////////////////////////////////////////////////////////////
    // 67th All India Police Aquatic & Cross Country Championship-2018 //
    /////////////////////////////////////////////////////////////////////

    function _view_header_34(){
        return '';
    }
    function _view_footer_34(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_34($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_34_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/68th_all_india_police_aquatic_cross_country_championship_2019',$data,true);
    }


    /////////////////////////////////////////////////////////////////////
    // 19th All India Police Water Sports Championship-2018 //
    /////////////////////////////////////////////////////////////////////

    function _view_header_22(){
        return '';
    }
    function _view_footer_22(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_22($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_22_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/20th_all_india_police_shooting_aipdm_championship_2019',$data,true);
    }


    /////////////////////////////////////////////////////////////////////
    // 19th All India Police Water Sports Championship-2018 //
    /////////////////////////////////////////////////////////////////////

    function _view_header_23(){
        return '';
    }
    function _view_footer_23(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_23($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_23_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/68th_All_India_Police_Athletics_Championship_2019',$data,true);
    }


    ////////////////////////////////////////////
    // 63rd All India Police Duty Meet - 2019 //
    ////////////////////////////////////////////

    function _view_header_33(){
        return '';
    }
    function _view_footer_33(){
        return '<div class="pdf-footer">
            <div style="text-align:right"></div>
        </div>';
    }
    function _view_html_33($user_id,$event_id,$event_data){
        $this->load->library('cluster_event/entry_form/event_id_33_lib',null,'entry_form_lib');

        $data = $this->entry_form_lib->index($event_id,$user_id);

        return $this->load->view('cluster_event/final_submit/63nd_all_india_police_duty_meet_2019',$data,true);
    }


    ///////////////////
    // Another Event //
    ///////////////////
}

/* End of file entry_form.php */
/* Location: ./application/controllers/entry_form.php */
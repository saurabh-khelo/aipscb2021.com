<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Activities_lib {
	// -------------- -------------- -------------- -------------- -------------- --------------
    private $table1 = 'aipscb_player';
    private $table2 = 'aipscb_state_cpo_list';
    private $table3 = 'aipscb_registered_players';
    private $table4 = 'aipscb_registered_state_cpo';

    private $date_Y_m_d_h_i_s = 'Y-m-d h:i:s';

    private $tbl_fcm         = 'aipscb_cls_18_fcm_user';
    private $tbl_fcm_ios     = 'aipscb_cls_18_fcm_user_ios';

    /**
     * Codeigniter object
     * @var object
     */
    private $ci;

    private  $array_chunk = 500;

    // -------------- -------------- -------------- -------------- -------------- --------------
    function __construct(){
        $this->ci =& get_instance();
        $this->ci->load->database();



      
    }

    function fcm_template ($template, $queryResult, $title_text, $push_message, $ntype, $nid, $image_url,  $third_option) {

        $this->ci->load->config('cloud',TRUE);
        $xtra = $eror = array();


        $status = '';
        $processDone = 'no';

        $template = trim(strtolower($template));

        $template = ($template =='ios')?'ios':'android';




        if (isset($queryResult)) {
            $registration_ids_all = array();

            foreach ($queryResult as $k) {
                $registration_ids_all[] = $k->fcm_regid;
            }

            $chunk = array_chunk($registration_ids_all, $this->array_chunk);


            if ($template == 'ios') {

                $send_data = array( 'title' => $title_text, 'text' => $push_message, 'nid' => $nid, 'ntype' => $ntype, 'imageUrl'=> $image_url, 'clickonurl' => $third_option);

            } else { 

                $send_data = array( 'title' => $title_text, 'message' => $push_message, 'nid' => $nid, 'ntype' => $ntype, 'imageUrl'=> $image_url, 'clickonurl' => $third_option);

            }

            

            foreach ($chunk as $k => $registration_ids)
            {
                log_message('error','FCM sent at '.$k);

                //...

                $table = '_fcm_'.$template;

                list($CURL_result,$CURL_error) = $this->$table($registration_ids,$send_data);

                $xtra[] = $CURL_result;
                $eror[] = $CURL_error;

                /*echo "<pre>";
                print_r($xtra);
                print_r($eror);*/

            }

            $status = 'success';  $processDone = 'yes';


        } else {

            $status = 'error';  $processDone = 'no';
        }


        return array('status' => $status, 'processDone' => $processDone, 'xtra' => $xtra,  'eror' => $eror);

    }


    function fcm_template_direct ($template, $registration_ids, $title_text, $push_message, $ntype, $nid, $image_url,  $third_option) {

        $this->ci->load->config('cloud',TRUE);
        $xtra = $eror = array();


        $status = '';
        $processDone = 'no';

        $template = trim(strtolower($template));

        $template = ($template =='ios')?'ios':'android';




        if (isset($queryResult)) {
           
            if ($template == 'ios') {

                $send_data = array( 'title' => $title_text, 'text' => $push_message, 'nid' => $nid, 'ntype' => $ntype, 'imageUrl'=> $image_url, 'clickonurl' => $third_option);

            } else { 

                $send_data = array( 'title' => $title_text, 'message' => $push_message, 'nid' => $nid, 'ntype' => $ntype, 'imageUrl'=> $image_url, 'clickonurl' => $third_option);

            }
           
                log_message('error','FCM sent at '.$k);

                //...

                $table = '_fcm_'.$template;

                list($CURL_result,$CURL_error) = $this->$table($registration_ids,$send_data);

                $xtra[] = $CURL_result;
                $eror[] = $CURL_error;

                /*echo "<pre>";
                print_r($xtra);
                print_r($eror);*/

            

            $status = 'success';  $processDone = 'yes';


        } else {

            $status = 'error';  $processDone = 'no';
        }


        return array('status' => $status, 'processDone' => $processDone, 'xtra' => $xtra,  'eror' => $eror);

        }


    function _fcm_android ($registration_ids,$send_data) {
        
        $CURL_url = 'https://fcm.googleapis.com/fcm/send';
        $CURL_headers = array(
            'Authorization: key=' .$this->ci->config->item('GOOGLE_FCM_AUTH_KEY', 'cloud'),
            'Content-Type:application/json'
            );

        $CURL_fields = json_encode(array(
            'registration_ids' => $registration_ids,
            'data' => $send_data
            ));

        $CURL_ = curl_init();

        //Set the url, number of POST vars, POST data
        curl_setopt($CURL_, CURLOPT_URL, $CURL_url);
        curl_setopt($CURL_, CURLOPT_POST, true);
        curl_setopt($CURL_, CURLOPT_HTTPHEADER, $CURL_headers);
        curl_setopt($CURL_, CURLOPT_RETURNTRANSFER, true);

        //Disabling SSL Certificate support temporarly
        curl_setopt($CURL_, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($CURL_, CURLOPT_POSTFIELDS, $CURL_fields);

        //Execute post
        $CURL_result = curl_exec($CURL_);
        $CURL_error = NULL;

        if ($CURL_result === FALSE)
        {
            $CURL_error = curl_error($CURL_);
        }

        //Close connection
        curl_close($CURL_);

        log_message('error',count($registration_ids));
        log_message('error',print_r($send_data,1));
        log_message('error',print_r($CURL_result,1));
        log_message('error',print_r($CURL_error,1));

        return array($CURL_result,$CURL_error);
    }


    function _fcm_ios ($registration_ids,$send_data) {

        $CURL_url = 'https://fcm.googleapis.com/fcm/send';
        $CURL_headers = array(
            'Authorization: key=' .$this->ci->config->item('GOOGLE_FCM_AUTH_KEY', 'cloud'),
            'Content-Type:application/json'
            );

        $CURL_fields = json_encode(array(
            'registration_ids' => $registration_ids,
            'notification' => $send_data
            ));

        $CURL_ = curl_init();

        //Set the url, number of POST vars, POST data
        curl_setopt($CURL_, CURLOPT_URL, $CURL_url);
        curl_setopt($CURL_, CURLOPT_POST, true);
        curl_setopt($CURL_, CURLOPT_HTTPHEADER, $CURL_headers);
        curl_setopt($CURL_, CURLOPT_RETURNTRANSFER, true);

        //Disabling SSL Certificate support temporarly
        curl_setopt($CURL_, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($CURL_, CURLOPT_POSTFIELDS, $CURL_fields);

        //Execute post
        $CURL_result = curl_exec($CURL_);
        $CURL_error = NULL;

        if ($CURL_result === FALSE)
        {
            $CURL_error = curl_error($CURL_);
        }

        //Close connection
        curl_close($CURL_);

        log_message('error',count($registration_ids));
        log_message('error',print_r($send_data,1));
        log_message('error',print_r($CURL_result,1));
        log_message('error',print_r($CURL_error,1));

        return array($CURL_result,$CURL_error);
    }



    function _get_all_event_list_for_Homepage() {


        $this->ci->load->model('admin_acitivities_model');
       
        $data = new stdClass();

        $currentDate=strtotime(date("Y-m-d"));    

        $_cancel_listData = array();
        $_yetToBeDecided_listData = array();
        $_ongoing_listData = array();
        $_concluded_listData = array();

        //if(!is_null($dynamic_calendar_data = $this->ci->admin_acitivities_model->get_allocated_tournament_list())) {

        if(!is_null($dynamic_calendar_data = $this->ci->admin_acitivities_model->get_allocated_tournament_list_2019())) {

           foreach ($dynamic_calendar_data as $event_data) {

                if($event_data->isCancel=='yes'){
                   
                    $tempArray = $event_data;

                    array_push($_cancel_listData, $tempArray);
                   
                } else {

                    if($event_data->backend_satus != 'enable'){

                        if(($event_data->ta_start_dt == "" || $event_data->ta_start_dt == NULL) OR ($event_data->ta_end_dt == "" || $event_data->ta_end_dt == NULL)) {
                            
                            $tempArray = $event_data;

                            array_push($_yetToBeDecided_listData, $tempArray);

                        } else {

                           $tempArray = $event_data;

                           array_push($_ongoing_listData, $tempArray);
                        } //END Tournament Date Exists 
                    } else { //Start backend status Enable 

                        if(($event_data->ta_start_dt == "" || $event_data->ta_start_dt == NULL) OR ($event_data->ta_end_dt == "" || $event_data->ta_end_dt == NULL)){

                            $tempArray = $event_data;

                            array_push($_yetToBeDecided_listData, $tempArray);
                        } else { //Start ongoing and concluded 

                            $tstartDate=strtotime($event_data->ta_start_dt);
                            $tendDate=strtotime($event_data->ta_end_dt);

                            if(($event_data->dt_active_reg_from == "" || $event_data->dt_active_reg_from == NULL) OR ($event_data->dt_active_reg_to == "" || $event_data->dt_active_reg_to == NULL)){

                                if($currentDate > $tendDate){ 

                                   $tempArray = $event_data;

                                   array_push($_concluded_listData, $tempArray);


                                } else {

                                    $tempArray = $event_data;

                                    array_push($_ongoing_listData, $tempArray);
                                }

                            } else { //emd reg blank 

                                $regStart=strtotime($event_data->dt_active_reg_from);
                                $regEnd=strtotime($event_data->dt_active_reg_to);

                                if(
                                    ($currentDate<$regStart) ||
                                    ($currentDate >= $regStart && $currentDate <= $regEnd) ||
                                    ($currentDate >= $tstartDate && $currentDate <= $tendDate)
                                      ){

                                    $tempArray = $event_data;

                                    array_push($_ongoing_listData, $tempArray);
                                } else if($currentDate > $tendDate) {

                                    $tempArray = $event_data;

                                    array_push($_concluded_listData, $tempArray);

                                } else {

                                    $tempArray = $event_data;

                                    array_push($_ongoing_listData, $tempArray);
                                }

                            }

                        }
                    }


                } //End Else 
           }

           $res['data'] = array_merge($_concluded_listData, $_ongoing_listData, $_cancel_listData, $_yetToBeDecided_listData);

        } else {

            $res['data'] = $data;
        }
        // print_r("<pre>");
        // print_r($res); die;
        return $res;




    }



    function _get_all_event_list_for_PrevousYear($sessionyear) {


        $this->ci->load->model('admin_acitivities_model');

        $data = new stdClass();

        $currentDate=strtotime(date("Y-m-d"));    

        $_cancel_listData = array();
        $_yetToBeDecided_listData = array();
        $_ongoing_listData = array();
        $_concluded_listData = array();

        if(!is_null($dynamic_calendar_data = $this->ci->admin_acitivities_model->get_allocated_tournament_list_2019($sessionyear))) {
        

           foreach ($dynamic_calendar_data as $event_data) {

                if($event_data->isCancel=='yes'){
                   
                    $tempArray = $event_data;

                    array_push($_cancel_listData, $tempArray);
                   
                } else {

                    if($event_data->backend_satus != 'enable'){

                        if(($event_data->ta_start_dt == "" || $event_data->ta_start_dt == NULL) OR ($event_data->ta_end_dt == "" || $event_data->ta_end_dt == NULL)) {
                            
                            $tempArray = $event_data;

                            array_push($_yetToBeDecided_listData, $tempArray);

                        } else {

                           $tempArray = $event_data;

                           array_push($_ongoing_listData, $tempArray);
                        } //END Tournament Date Exists 
                    } else { //Start backend status Enable 

                        if(($event_data->ta_start_dt == "" || $event_data->ta_start_dt == NULL) OR ($event_data->ta_end_dt == "" || $event_data->ta_end_dt == NULL)){

                            $tempArray = $event_data;

                            array_push($_yetToBeDecided_listData, $tempArray);
                        } else { //Start ongoing and concluded 

                            $tstartDate=strtotime($event_data->ta_start_dt);
                            $tendDate=strtotime($event_data->ta_end_dt);

                            if(($event_data->dt_active_reg_from == "" || $event_data->dt_active_reg_from == NULL) OR ($event_data->dt_active_reg_to == "" || $event_data->dt_active_reg_to == NULL)){

                                if($currentDate > $tendDate){ 

                                   $tempArray = $event_data;

                                   array_push($_concluded_listData, $tempArray);


                                } else {

                                    $tempArray = $event_data;

                                    array_push($_ongoing_listData, $tempArray);
                                }

                            } else { //emd reg blank 

                                $regStart=strtotime($event_data->dt_active_reg_from);
                                $regEnd=strtotime($event_data->dt_active_reg_to);

                                if(
                                    ($currentDate<$regStart) ||
                                    ($currentDate >= $regStart && $currentDate <= $regEnd) ||
                                    ($currentDate >= $tstartDate && $currentDate <= $tendDate)
                                      ){

                                    $tempArray = $event_data;

                                    array_push($_ongoing_listData, $tempArray);
                                } else if($currentDate > $tendDate) {

                                    $tempArray = $event_data;

                                    array_push($_concluded_listData, $tempArray);

                                } else {

                                    $tempArray = $event_data;

                                    array_push($_ongoing_listData, $tempArray);
                                }

                            }

                        }
                    }


                } //End Else 
           }

           $res['data'] = array_merge($_concluded_listData, $_ongoing_listData, $_cancel_listData, $_yetToBeDecided_listData);

        } else {

            $res['data'] = $data;
        }
        
        return $res;




    }

}
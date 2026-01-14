<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('get_state_cpo_list'))
{
    function get_state_cpo_list()
    {
        $CI = & get_instance();

        if ($CI->tank_auth->get_admin_access_role()==='mas' || $all_events===true) {
            $statecpo = $CI->db->query("SELECT state_cpo_name,user_id FROM aipscb_state_cpo_list");
        } else {
            $statecpo = $CI->db->query("SELECT state_cpo_name,user_id FROM aipscb_state_cpo_list");
        }
        
            //$statecpo = $CI->db->query("SELECT get_state_cpo_list FROM aipscb_state_cpo_list");
        
        
        return $statecpo->result('array');
    }
}



if ( ! function_exists('get_date_str_for_listing'))
{
    function get_date_str_for_listing($startDt = "", $endDt = "", $type = '')
    {

        if(($startDt == "" || $startDt == NULL) OR ($endDt == "" || $endDt == NULL) ) {
            if($type=="tour"){
                    $finalDate = "Yet to be decided";
            }else{
                    $finalDate = "-";
            }
           
        } else {

            $start_d =  date("d",strtotime($startDt));
            $start_m =  date("M",strtotime($startDt));
            $start_y =  date("Y",strtotime($startDt)); 

            $end_d =  date("d",strtotime($endDt));
            $end_m =  date("M",strtotime($endDt));
            $end_y =  date("Y",strtotime($endDt)); 

            if($start_m == $end_m && $start_y == $end_y) {

                $finalDate= $start_m. " ".$start_d." to ".$end_d. ", ".$end_y; 

            } else if(($start_m == $end_m && $start_y != $end_y) OR ($start_m != $end_m && $start_y != $end_y)) {

               $finalDate= $start_m. " ".$start_d.", ".$start_y." to ".$end_d. " ".$end_m.", ".$end_y; 

            } else if($start_m != $end_m && $start_y == $end_y){

                $finalDate= $start_m. " ".$start_d." to ".$end_d. " ".$end_m.", ".$end_y; 
            } else {
                $finalDate= $start_m. " ".$start_d.", ".$start_y." to ".$end_d. " ".$end_m.", ".$end_y;
            }


        }





            
        return $finalDate;
    }
}
if ( ! function_exists('get_remarks_for_listing'))
{
    function get_remarks_for_listing($startDt = "", $endDt = "",$dt_active_reg_from="",$dt_active_reg_to="",$backend_status="",$isCancel="", $eventSlug="", $event_asgn_org=0)
    {
        $currentDate=strtotime(date("Y-m-d"));        
      
        $result=0;
        $finalRemarks=array();
        $date='-';
        $remarks='-';
        if($isCancel=='yes'){
            $date='Cancelled';
            $remarks='Cancelled';

        } else {

            if($backend_status=='enable'){

                if(($startDt == "" || $startDt == NULL) OR ($endDt == "" || $endDt == NULL)){
                    $date='Yet to be decided';
                    $remarks='-';
                } else {

                    $tstartDate=strtotime($startDt);
                    $tendDate=strtotime($endDt);


                    $date = get_date_str_for_listing($startDt, $endDt, 'tour');

                    if( isset($event_asgn_org) && $event_asgn_org != 0) {

                        $PPURL = allsport_public_page_url($event_asgn_org, TRUE);
                    } else {
                        $PPURL = NULL;
                    }

                     if(($dt_active_reg_from == "" || $dt_active_reg_from == NULL) OR ($dt_active_reg_to == "" || $dt_active_reg_to == NULL)){

                            if($currentDate > $tendDate){ 

                               $remarks='Completed';
                               $remarks .= isset($PPURL)?'<br> <a target="_blank" href="'.$PPURL.'">View Result</a>':'';
                               $result=1;

                            } else {
                                $remarks='-';
                            }
                            
                    }else{

                        $regStart=strtotime($dt_active_reg_from);
                        $regEnd=strtotime($dt_active_reg_to); 

                        if($currentDate<$regStart){
                            $remarks='-';
                        } else if($currentDate >= $regStart && $currentDate <= $regEnd) {
                           $remarks='Registration Open'.'<br><a href="'.(config_item('event_aipscb_url').'plugins/cluster_events?action=add-player&event='.$eventSlug).'">Participate</a>';
                        } else if($currentDate >= $tstartDate && $currentDate <= $tendDate) {
                           $remarks='Live'; 
                           $remarks .= isset($PPURL)?'<br> <a href="'.$PPURL.'">View Result</a>':'';
                           $result=1;
                        } else if($currentDate > $tendDate){
                            $remarks='Completed';
                            $remarks .= isset($PPURL)?'<br> <a href="'.$PPURL.'">View Result</a>':'';
                            $result=1;
                        } else {
                            $remarks='-';
                        }

                    }



                } //END ELSE 



                            

            }else{

                if(($startDt == "" || $startDt == NULL) OR ($endDt == "" || $endDt == NULL)){
                    $date='Yet to be decided';
                    $remarks='-';
                }else{
                    $date=get_date_str_for_listing($startDt,$endDt,'tour');
                    $remarks='-';
                }

            }
    }
       
        $finalRemarks['date']=$date;
        $finalRemarks['remarks']=$remarks;
        $finalRemarks['result']=$result;

        return $finalRemarks;
    }
}

if ( ! function_exists('get_status_for_listing'))
{
    function get_status_for_listing($startDt = "", $endDt = "",$dt_active_reg_from="",$dt_active_reg_to="",$backend_status="",$isCancel="", $eventSlug="", $event_asgn_org=0)
    {
        $currentDate=strtotime(date("Y-m-d"));        
      
        $result=0;
        $finalRemarks=array();
        $date='-';
        $remarks='-';
        if($isCancel=='yes'){
            $date='Cancelled';
            $remarks='Cancelled';

        } else {

            if($backend_status=='enable'){

                if(($startDt == "" || $startDt == NULL) OR ($endDt == "" || $endDt == NULL)){
                    $date='Yet to be decided';
                    $remarks='';
                } else {

                    $tstartDate=strtotime($startDt);
                    $tendDate=strtotime($endDt);


                    $date = get_date_str_for_listing($startDt, $endDt, 'tour');

                    if( isset($event_asgn_org) && $event_asgn_org != 0) {

                        $PPURL = allsport_public_page_url($event_asgn_org, TRUE);
                    } else {
                        $PPURL = NULL;
                    }

                    if(($dt_active_reg_from == "" || $dt_active_reg_from == NULL) OR ($dt_active_reg_to == "" || $dt_active_reg_to == NULL)){

                        if($currentDate > $tendDate){ 
                           $remarks='Completed';
                           $result=1;
                        } else {
                            $remarks='';
                        }
                            
                    }else{

                        $regStart=strtotime($dt_active_reg_from);
                        $regEnd=strtotime($dt_active_reg_to); 

                        if($currentDate<$regStart){
                            $remarks='';
                        } else if($currentDate >= $regStart && $currentDate <= $regEnd) {
                           $remarks='Registration Open'.'<br><a href="'.(config_item('event_aipscb_url').'plugins/cluster_events?action=add-player&event='.$eventSlug).'">Participate</a>';
                        } else if($currentDate >= $tstartDate && $currentDate <= $tendDate) {
                           $remarks='Live'; 
                           $result=1;
                        } else if($currentDate > $tendDate){
                            $remarks='Completed';
                            $result=1;
                        } else {
                            $remarks='';
                        }
                    }
                }      

            }else{

                if(($startDt == "" || $startDt == NULL) OR ($endDt == "" || $endDt == NULL)){
                    $date='Yet to be decided';
                    $remarks='';
                }else{
                    $date=get_date_str_for_listing($startDt,$endDt,'tour');
                    $remarks='';
                }

            }
        }
       
        $finalRemarks['date']=$date;
        $finalRemarks['remarks']=$remarks;
        $finalRemarks['result']=$result;

        return $finalRemarks;
    }
}



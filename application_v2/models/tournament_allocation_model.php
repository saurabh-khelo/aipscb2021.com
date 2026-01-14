<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Tournament_allocation_model extends CI_model {

    /*private $tbl_sport      = 'ref_sports_activity_name';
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
    private $table8 = 'aipscb_19_player_list';*/

    private $tbl_sport      = 'ref_sports_activity_name';
    private $tbl_19evnts = 'aipscb_19_events';

    private $tbl_fb_entry = 'feedback_entry';
    private $tbl_fb_reply = 'feedback_reply';
    private $tbl_fb_fs = 'feedback_file_store';
    private $tbl_fb_ref1 = 'ref_feedback_assignto';

    private $date_Ymd_his = 'Y-m-d H:i:s';

    function get_sport_lists(){
     
        $this->db->select('sport_id,sport_view_name');
        $this->db->order_by('sport_view_name','ASC');
        $this->db->from($this->tbl_sport);
         $query = $this->db->get();
        if($query->num_rows() > 0){
            return $result =  $query->result(); 
        }
        else{
            return  NULL;
        }
    }

    function cpo_list(){
        $this->db->select('user_id,state_cpo_name');
        $this->db->order_by('state_cpo_name','ASC');
        $this->db->from('aipscb_state_cpo_list');
         $query = $this->db->get();
        if($query->num_rows() > 0){
            return $result =  $query->result(); 
        }
        else{
            return  NULL;
        }
    }

    function get_event_year(){
      // SELECT DISTINCT SUBSTRING_INDEX(session_year_db, '-', 1) AS first_year FROM ref_session_year;
      $this->db->select("DISTINCT SUBSTRING_INDEX(session_year_db, '-', 1) AS first_year", false);
       $this->db->where('is_active','1');
      $this->db->from('ref_session_year');
       $query = $this->db->get();
      if($query->num_rows() > 0){
          return $result =  $query->result(); 
      }
      else{
          return  NULL;
      }
    }

     function get_allocated_tournament_list($session=NULL,$stateCpo=NULL,$sportId=NULL){
     
        $this->db->select('event_id,
          event_name,
          dt_active_reg_from,
          dt_active_reg_to,
          ta_start_dt,
          ta_end_dt,
          state_cpo_name,
          show_on_web,
          event_sports,
          isCancel,
          backend_satus,
          other_sport,
          event_slug,
          event_asgn_org');
        $this->db->from($this->tbl_19evnts);
        
        if(!empty($session) && $session !== 'all'){
          $this->db->where('session',$session);
        }

        if(!empty($stateCpo) && $stateCpo !== 'all'){
          $this->db->where('state_cpo_name',$stateCpo);
        }

        if(!empty($sportId) && $sportId !== 'all'){
          $this->db->where("event_sports REGEXP '(^|\\\|)$sportId(\\\||$)'", null, false);
        }

        if($this->tank_auth->get_admin_access_role() != 'mas'){
          $this->db->where('event_asgn_org',$this->tank_auth->get_user_id_admin());
        }
       
        $this->db->order_by("dt_enter DESC");
         $query = $this->db->get();
        if($query->num_rows() > 0){
            return $result =  $query->result(); 
        }
        else{
            return  NULL;
        }


    }

    function get_count_tournament_by_name($event_name, $select= '',$event_year) {

      //$this->db->select('backend_satus,event_sports,session,state_cpo_name,show_on_web,event_id,event_name,dt_active_reg_from,dt_active_reg_to,ta_start_dt,ta_end_dt,state_cpo_name,show_on_web');

      if($select != '') {
        $this->db->select($select);
      }

      $this->db->from($this->tbl_19evnts);
      $this->db->where('LOWER(event_name)',strtolower($event_name));
      $this->db->where('event_year',$event_year);
      $this->db->order_by("dt_enter DESC");
      $query = $this->db->get();

      if($query->num_rows() > 0){
          return $query->num_rows(); 
      }
      else{
          return 0;
      }


    }

    function get_count_tournament_by_nameForUpdate($event_name, $select= '', $event_id,$event_year) {

      //$this->db->select('backend_satus,event_sports,session,state_cpo_name,show_on_web,event_id,event_name,dt_active_reg_from,dt_active_reg_to,ta_start_dt,ta_end_dt,state_cpo_name,show_on_web');

      if($select != '') {
        $this->db->select($select);
      }

      $this->db->from($this->tbl_19evnts);
      $this->db->where('LOWER(event_name)',strtolower($event_name));
      $this->db->where('event_id !=', $event_id);
      $this->db->where('event_year',$event_year);
      $this->db->order_by("dt_enter DESC");
      $query = $this->db->get();

      if($query->num_rows() > 0){
          return $query->num_rows(); 
      }
      else{
          return 0;
      }


    }

    function get_tournament_detail_by_id($event_id) {
            
        $this->db->select('backend_satus,event_sports,session,state_cpo_name,show_on_web,event_id,event_name,dt_active_reg_from,dt_active_reg_to,ta_start_dt,ta_end_dt,state_cpo_name,show_on_web,dt_update,location,description,other_sport, event_asgn_org,event_year');
        $this->db->from($this->tbl_19evnts);
        $this->db->where('CAST(event_id as char) = ', $event_id);
         $query = $this->db->get();

        if($query->num_rows() == 1){

            return $query->row(); 
        }
        else{
            return NULL;
        }


    }

    ////////////
    // CREATE //
    ////////////
    
    function _tournament_allocation_insert($data)
    {
      $this->db->insert('aipscb_19_events', $data);
      return $this->db->insert_id();
    }

    function _tournament_allocation_update($data, $event_id)
    {
      $this->db->where('event_id',$event_id);
      $this->db->update('aipscb_19_events',$data);
      return $event_id;
    }

  function _tournament_allocation_edit($data)
  {
    // $this->db->insert('aipscb_19_events', $data);
    // return $this->db->insert_id();

      $event_id = $data['event_id'];
      $updt_flg['event_slug'] = $data['event_slug'];
      $updt_flg['event_name'] = $data['event_name'];
      $updt_flg['state_cpo_name'] = $data['state_cpo_name'];
      if($data['backendstatus']=='Not Set'){
        $updt_flg['session'] = $data['session'];
      }
     
      $updt_flg['dt_active_reg_from'] = $data['dt_active_reg_from'];
      $updt_flg['dt_active_reg_to'] = $data['dt_active_reg_to'];
      $updt_flg['ta_start_dt'] = $data['ta_start_dt'];
      $updt_flg['ta_end_dt'] = $data['ta_end_dt'];
      if($data['backendstatus']=='Not Set'){
        $updt_flg['event_sports'] = $data['event_sports'];
      }
     
      $updt_flg['show_on_web'] = $data['show_on_web'];     
      $this->db->where('event_id',$event_id);
      $this->db->update('aipscb_19_events',$updt_flg);
  }

    //////////
    // READ //
    //////////

  

  
   


    ////////////
    // UPDATE //
    ////////////

   
 
    ////////////
    // DELETE //
    ////////////


  // Event Cancel
  function _check_tournament_cancel_activate_status($event_id)
  {
    $q="SELECT isCancel FROM aipscb_19_events WHERE event_id =". $event_id;  

    $query = $this->db->query($q);

    if($query->num_rows() == 1)
    {
      return $query->row()->isCancel; 
    }
    else
    {
      return NULL;
    }

  
  }
  function _tournament_allocation_cancel_activate($event_id,$isCancel){
    
    $data = array(
        'isCancel' =>$isCancel,
        'dt_update' => date('Y-m-d H:i:s')
    ); 
    $this->db->where('event_id',$event_id);
    $this->db->update('aipscb_19_events',$data );
    return $event_id;

  }

  // Upload joining instructin


  function upload_joining_instruction_attachment($path, $caption, $name, $size, $type, $user_id,$event_id)
  {


    if($this->tank_auth->get_admin_access_role() === 'mas'){


        $this->db->set('path',          $path);
        $this->db->set('caption',       $caption);
        $this->db->set('name',          $name);
        $this->db->set('size',          $size);
        $this->db->set('type',          $type);
        $this->db->set('uploadedby_id', $user_id);
        $this->db->set('event_id', $event_id);
       
       // $this->db->set('fb_reply_id', 0);
        $this->db->insert('aipscb_19_joining_instruction');

        $file_id = $this->db->insert_id();

        return $file_id;
      
    }else{
      $q="SELECT event_id FROM aipscb_19_events WHERE event_asgn_org =". $user_id ." and event_id=".$event_id;
      $query = $this->db->query($q);
      if($query->num_rows() >= 1){

        $this->db->set('path',          $path);
        $this->db->set('caption',       $caption);
        $this->db->set('name',          $name);
        $this->db->set('size',          $size);
        $this->db->set('type',          $type);
        $this->db->set('uploadedby_id', $user_id);
        $this->db->set('event_id', $event_id);
       
       // $this->db->set('fb_reply_id', 0);
        $this->db->insert('aipscb_19_joining_instruction');

        $file_id = $this->db->insert_id();

        return $file_id;
      }else{
        return NULL;
      }

    }


  }
  function _get_uploaded_file($event_id)
  {
    $q="SELECT caption,dt_enter,path,name,caption FROM aipscb_19_joining_instruction WHERE event_id =". $event_id;  

    $query = $this->db->query($q);

    if($query->num_rows() == 1)
    {
      return $query->result(); 
    }
    else
    {
      return NULL;
    }

  
  }
  function delete_reply_attachment($event_id, $user_id)
  {
   //echo $user_id;
   //echo $event_id;

    $q="SELECT event_id FROM aipscb_19_events WHERE event_asgn_org =". $user_id ." and event_id=".$event_id;
    $query = $this->db->query($q);

    if($query->num_rows() >= 1){

      $q="SELECT event_id FROM aipscb_19_joining_instruction WHERE event_id=".$event_id;
      $query = $this->db->query($q);

      if($query->num_rows() >= 1){

        $file_details = $this->db->select('path, name')->get_where('aipscb_19_joining_instruction',array('event_id'=>$event_id),1);                        

        if ($file_details->num_rows() == 1) {
          $file = $file_details->row();
    
          if (@file_exists($file->path.'/'.$file->name)) {
            @unlink($file->path.'/'.$file->name);
           $sql="delete from aipscb_19_joining_instruction where event_id=".$event_id ;
           $query = $this->db->query($sql);
           return 1;
           // $this->db->where('event_id',$event_id);
           // $this->db->where('uploadedby_id', $user_id);
           // $this->db->delete('aipscb_19_joining_instruction');
            
          }
          return null;
        }    
        return null;   
      }
      return null;
    }
    return null;
  }  

  function delete_reply_attachment_admin_mas($event_id, $user_id)
   {
   
              $file_details = $this->db->select('path, name,event_id,uploadedby_id,f_id')->get_where('aipscb_19_joining_instruction',array('event_id'=>$event_id),1); 
           
                       
              if ($file_details->num_rows() == 1) {
                $file = $file_details->row();  
                     
                if (@file_exists($file->path.'/'.$file->name)) {
                 
                  @unlink($file->path.'/'.$file->name);
                  $this->db->where('event_id',$event_id);
                  $this->db->delete('aipscb_19_joining_instruction');

                }
              }
             
  }


  function _get_uploaded_lo_file($event_id)
  {
    $q="SELECT caption,dt_enter,path,name,caption FROM aipscb_19_lo_details WHERE event_id =". $event_id;  

    $query = $this->db->query($q);

    if($query->num_rows() == 1)
    {
      return $query->result(); 
    }
    else
    {
      return NULL;
    }

  
  }


  function upload_liaison_officers_attachment($path, $caption, $name, $size, $type, $user_id,$event_id)
  {


    if($this->tank_auth->get_admin_access_role() === 'mas'){


        $this->db->set('path',          $path);
        $this->db->set('caption',       $caption);
        $this->db->set('name',          $name);
        $this->db->set('size',          $size);
        $this->db->set('type',          $type);
        $this->db->set('uploadedby_id', $user_id);
        $this->db->set('event_id', $event_id);
       
       // $this->db->set('fb_reply_id', 0);
        $this->db->insert('aipscb_19_lo_details');

        $file_id = $this->db->insert_id();

        return $file_id;
      
    }else{
      $q="SELECT event_id FROM aipscb_19_events WHERE event_asgn_org =". $user_id ." and event_id=".$event_id;
      $query = $this->db->query($q);
      if($query->num_rows() >= 1){

        $this->db->set('path',          $path);
        $this->db->set('caption',       $caption);
        $this->db->set('name',          $name);
        $this->db->set('size',          $size);
        $this->db->set('type',          $type);
        $this->db->set('uploadedby_id', $user_id);
        $this->db->set('event_id', $event_id);
       
       // $this->db->set('fb_reply_id', 0);
        $this->db->insert('aipscb_19_lo_details');

        $file_id = $this->db->insert_id();

        return $file_id;
      }else{
        return NULL;
      }

    }


  }

   function delete_reply_attachment_lo($event_id, $user_id)
  {
   //echo $user_id;
   //echo $event_id;

    $q="SELECT event_id FROM aipscb_19_events WHERE event_asgn_org =". $user_id ." and event_id=".$event_id;
    $query = $this->db->query($q);

    if($query->num_rows() >= 1){

      $q="SELECT event_id FROM aipscb_19_lo_details WHERE event_id=".$event_id;
      $query = $this->db->query($q);

      if($query->num_rows() >= 1){

        $file_details = $this->db->select('path, name')->get_where('aipscb_19_lo_details',array('event_id'=>$event_id),1);                        

        if ($file_details->num_rows() == 1) {
          $file = $file_details->row();
    
          if (@file_exists($file->path.'/'.$file->name)) {
            @unlink($file->path.'/'.$file->name);
           $sql="delete from aipscb_19_lo_details where event_id=".$event_id ;
           $query = $this->db->query($sql);
           return 1;
           // $this->db->where('event_id',$event_id);
           // $this->db->where('uploadedby_id', $user_id);
           // $this->db->delete('aipscb_19_joining_instruction');
            
          }
          return null;
        }    
        return null;   
      }
      return null;
    }
    return null;
  } 


  // Upload final result

  function upload_final_result_attachment($path, $caption, $name, $size, $type, $user_id,$event_id)
  {


    if($this->tank_auth->get_admin_access_role() === 'mas'){


        $this->db->set('rpath',          $path);
        $this->db->set('caption',       $caption);
        $this->db->set('rname',          $name);
        $this->db->set('size',          $size);
        $this->db->set('type',          $type);
        $this->db->set('uploadedby_id', $user_id);
        $this->db->set('event_id', $event_id);
       
       // $this->db->set('fb_reply_id', 0);
        $this->db->insert('aipscb_19_final_result_file');

        $file_id = $this->db->insert_id();

        return $file_id;
      
    }else{
      $q="SELECT event_id FROM aipscb_19_events WHERE event_asgn_org =". $user_id ." and event_id=".$event_id;
      $query = $this->db->query($q);
      if($query->num_rows() >= 1){

        $this->db->set('rpath',          $path);
        $this->db->set('caption',       $caption);
        $this->db->set('rname',          $name);
        $this->db->set('size',          $size);
        $this->db->set('type',          $type);
        $this->db->set('uploadedby_id', $user_id);
        $this->db->set('event_id', $event_id);
       
       // $this->db->set('fb_reply_id', 0);
        $this->db->insert('aipscb_19_final_result_file');

        $file_id = $this->db->insert_id();

        return $file_id;
      }else{
        return NULL;
      }

    }


  }

  function delete_reply_result_admin_mas($event_id, $user_id)
   {
   
              $file_details = $this->db->select('rpath, rname,event_id,uploadedby_id,f_id')->get_where('aipscb_19_final_result_file',array('event_id'=>$event_id),1); 
           
                       
              if ($file_details->num_rows() == 1) {
                $file = $file_details->row();  
                     
                if (@file_exists($file->rpath.'/'.$file->rname)) {
                 
                  @unlink($file->rpath.'/'.$file->rname);
                  $this->db->where('event_id',$event_id);
                  $this->db->delete('aipscb_19_final_result_file');

                }
              }
             
  }
  function delete_reply_attachment_result($event_id, $user_id)
  {
   //echo $user_id;
   //echo $event_id;

    $q="SELECT event_id FROM aipscb_19_events WHERE event_asgn_org =". $user_id ." and event_id=".$event_id;
    $query = $this->db->query($q);

    if($query->num_rows() >= 1){

      $q="SELECT event_id FROM aipscb_19_final_result_file WHERE event_id=".$event_id;
      $query = $this->db->query($q);

      if($query->num_rows() >= 1){

        $file_details = $this->db->select('rpath, rname')->get_where('aipscb_19_final_result_file',array('event_id'=>$event_id),1);                        

        if ($file_details->num_rows() == 1) {
          $file = $file_details->row();
    
          if (@file_exists($file->rpath.'/'.$file->rname)) {
            @unlink($file->rpath.'/'.$file->rname);
           $sql="delete from aipscb_19_final_result_file where event_id=".$event_id ;
           $query = $this->db->query($sql);
           return 1;
           // $this->db->where('event_id',$event_id);
           // $this->db->where('uploadedby_id', $user_id);
           // $this->db->delete('aipscb_19_joining_instruction');
            
          }
          return null;
        }    
        return null;   
      }
      return null;
    }
    return null;
  } 

  function _get_uploaded_result_file($event_id)
  {
    $q="SELECT caption,dt_enter,rpath,rname,caption FROM aipscb_19_final_result_file WHERE event_id =". $event_id;  

    $query = $this->db->query($q);

    if($query->num_rows() == 1)
    {
      return $query->result(); 
    }
    else
    {
      return NULL;
    }

  
  }

  // function event_organizer_assigned_to_events_for_upload()
  // {
  //   $events = "SELECT event_id, event_slug, event_name,event_asgn_org FROM aipscb_19_events WHERE event_asgn_org = ".$this->tank_auth->get_user_id_admin();

  //   $query = $this->db->query($events);
  //   if($query->num_rows() >0)
  //   {
  //     return $query->result(); 
  //   }
  //   else
  //   {
  //     return NULL;
  //   }

  //     // $loop = array();

  //     // $this->db->where('event_asgn_org IS NOT NULL');
  //     // $this->db->select('event_id, event_asgn_org,event_name,event_slug');
  //     // $obj = $this->db->get($this->tbl_19evnts);

  //     // if ($obj->num_rows() > 0) {
  //     //     $forname = array();
  //     //     foreach ($obj->result() as $result) {
  //     //         if (($result->event_asgn_org) && ( ! in_array($result->event_asgn_org, $forname))) {
  //     //             $forname[] = $result->event_asgn_org;
  //     //         }
  //     //     }
  //     //    // return $forname;

  //     //     $allsport_profile_name_bulk = allsport_profile_name_bulk($forname);
  //     //     $i=0;
  //     //     foreach ($obj->result() as $result) {

  //     //         $loop[$i] = array();
  //     //         $loop[$i]['event_asgn_org'] = $result->event_asgn_org;
  //     //         $loop[$i]['event_id']=$result->event_id;
  //     //         $loop[$i]['event_name']=$result->event_name;
  //     //         $loop[$i]['event_slug']=$result->event_slug;
  //     //         $i++;
  //     //     }
  //     // }

  //     // return $loop;
  // }

}

/*End of file feedback_suggestion_model.php*/
/*Location: ./application/models/feedback_suggestion_model.php*/
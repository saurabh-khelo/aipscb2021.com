<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
////////////////////////////////////////////////////////////////////////////////////////////////////////
//                                                                                                    //
//  ALSP_ER_D_0        input parameters are not in expected data type                                 //
//                                                                                                    //
////////////////////////////////////////////////////////////////////////////////////////////////////////

class Activities_mis_section_profile_model extends CI_model {
    private $tbl_events = 'aipscb_19_events';
    private $tbl_plyr_list = 'aipscb_19_player_list';
    private $tbld_scpo_rgstr = 'aipscb_19_registered_state_cpo';
    private $tbld_dogs = 'aipscb_19_dutymeet_dog_squad';
    private $tbl_scpo_list = 'aipscb_state_cpo_list';
    private $date_Ymd_his = 'Y-m-d H:i:s';



    function update_player_details_after_qualify_for_ArcheryTepmplate($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        $this->db->set('player_gender',$player_gender);
        $this->db->set('player_event',$player_event);
        $this->db->set('status',$qualifyStatus);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);

        /**
         * PLAYER PROFILE TABLE
         */

        $this->db->set('first_name',$player_name);
        $this->db->set('middle_name',NULL);
        $this->db->set('last_name',NULL);
        $this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }


    function update_player_details_for_ArcheryTepmplate($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name);
        $this->db->set('player_gender',$player_gender);
        $this->db->set('player_event',$player_event);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);

        /**
         * PLAYER PROFILE TABLE
         */

        $this->db->set('first_name',$player_name);
        $this->db->set('middle_name',NULL);
        $this->db->set('last_name',NULL);
        $this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }


    function update_player_details_for_generic_event($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name);
        $this->db->set('player_gender',$player_gender);
        $this->db->set('player_event',$player_event);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);

        /**
         * PLAYER PROFILE TABLE
         */

        $this->db->set('first_name',$player_name);
        $this->db->set('middle_name',NULL);
        $this->db->set('last_name',NULL);
        $this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }

    function update_player_details_after_qualify_for_generic_event($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        /*$this->db->set('player_gender',$player_gender);*/
        $this->db->set('player_event',$player_event);
        $this->db->set('status',$qualifyStatus);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);

        /**
         * PLAYER PROFILE TABLE
         */

        $this->db->set('first_name',$player_name);
        $this->db->set('middle_name',NULL);
        $this->db->set('last_name',NULL);
        /*$this->db->set('gender',$player_gender);*/
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }

    /*** For shooting aipdm event update player profile ***/
    function update_player_details_for_shooting_aipdm_event($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name);
        $this->db->set('player_gender',$player_gender);
        $this->db->set('player_event',$player_event);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);

        /**
         * PLAYER PROFILE TABLE
         */

        $this->db->set('first_name',$player_name);
        $this->db->set('middle_name',NULL);
        $this->db->set('last_name',NULL);
        $this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }
    /*** For shooting aipdm event update player profile after qualify ***/
    function update_player_details_after_qualify_for_shooting_aipdm_event($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        /*$this->db->set('player_gender',$player_gender);*/
        $this->db->set('player_event',$player_event);
        $this->db->set('status',$qualifyStatus);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);

        /**
         * PLAYER PROFILE TABLE
         */

        $this->db->set('first_name',$player_name);
        $this->db->set('middle_name',NULL);
        $this->db->set('last_name',NULL);
        /*$this->db->set('gender',$player_gender);*/
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }

     /*** For Golf event update player profile after qualify ***/
    function update_player_details_after_qualify_for_golf_event($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name);
        $this->db->set('player_gender',$player_gender);
        $this->db->set('player_event',$player_event);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);

        /**
         * PLAYER PROFILE TABLE
         */

        $this->db->set('first_name',$player_name);
        $this->db->set('middle_name',NULL);
        $this->db->set('last_name',NULL);
        $this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }

    /*** For Duty Meet Event update player  profile ***/
    function update_player_details_for_generic_duty_meet_event($event_id,$user_id,$player_aid,$player_name,$player_gender=false,$player_event,$player_user_id,$extra_json)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('extra',$extra_json);
        $this->db->set('player_name',$player_name);
        if ($player_gender) {
            $this->db->set('player_gender',$player_gender);
        }
        $this->db->set('player_event',$player_event);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);

        /**
         * PLAYER PROFILE TABLE
         */

        $this->db->set('first_name',$player_name);
        $this->db->set('middle_name',NULL);
        $this->db->set('last_name',NULL);
        if ($player_gender) {
            $this->db->set('gender',$player_gender);
        }
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }
}
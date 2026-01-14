<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
////////////////////////////////////////////////////////////////////////////////////////////////////////
//                                                                                                    //
//  ALSP_ER_D_0        input parameters are not in expected data type                                 //
//                                                                                                    //
////////////////////////////////////////////////////////////////////////////////////////////////////////

class Aipscb_19_events_model extends CI_model {
    private $tbl_events = 'aipscb_19_events';
    private $tbl_plyr_list = 'aipscb_19_player_list';
    private $tbld_scpo_rgstr = 'aipscb_19_registered_state_cpo';
    private $tbld_dogs = 'aipscb_19_dutymeet_dog_squad';
    private $tbl_scpo_list = 'aipscb_state_cpo_list';
    private $date_Ymd_his = 'Y-m-d H:i:s';
    private $tbld_horses = 'aipscb_19_horse_list';

    function get_player_data_in_event($event_id,$user_id,$player_aid,$select=false)
    {
        if ( ! (($event_id > 0) && ($user_id > 0) &&  ($player_aid > 0)))
        {
            show_error('ALSP_ER_D_0');
        }

        if ($select)
        {
            $this->db->select($select);
        }

        $obj = $this->db->get_where($this->tbl_plyr_list,array('event_id'=>$event_id,'user_id'=>$user_id,'player_id'=>$player_aid),1);

        if ($obj->num_rows() == 1)
        {
            return $obj->row();
        }

        return NULL;
    }

    function get_scpo_dtl_in_event($event_id,$user_id,$select=false)
    {
        if ( ! (($event_id > 0) && ($user_id > 0)))
        {
            show_error('ALSP_ER_D_0');
        }

        if ($select)
        {
            $this->db->select($select);
        }

        $obj = $this->db->get_where($this->tbld_scpo_rgstr,array('event_id'=>$event_id,'user_id'=>$user_id),1);

        if ($obj->num_rows() == 1)
        {
            return $obj->row();
        }

        return NULL;
    }

    function get_scpo_dtl($user_id,$select=false)
    {
        if ( ! ($user_id > 0))
        {
            show_error('ALSP_ER_D_0');
        }

        if ($select)
        {
            $this->db->select($select);
        }

        $obj = $this->db->get_where($this->tbl_scpo_list,array('user_id'=>$user_id),1);

        if ($obj->num_rows() == 1)
        {
            return $obj->row();
        }

        return NULL;
    }

    function get_dog_squad_data($squad_id,$event_id,$user_id,$select=false)
    {
        if ($select)
        {
            $this->db->select($select);
        }

        $wh = array('squad_id' => $squad_id,'event_id' => $event_id,'user_id' => $user_id);
        $obj = $this->db->get_where($this->tbld_dogs,$wh,1);
        return $obj->num_rows() == 1 ? $obj->row() : NULL;
    }

    function update_player_details_for_event_2($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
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

    function update_player_details_for_event_3($event_id,$user_id,$player_aid,$player_name,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name); 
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
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }

    function update_player_details_for_event_4($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
    {
        $this->update_player_details_for_event_2($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id);
    }

    function update_player_details_for_event_5($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
    {
        $this->update_player_details_for_event_2($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id);
    }

    function update_player_details_for_event_6($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
    {
        $this->update_player_details_for_event_2($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id);
    }

    function update_player_details_for_event_19($event_id,$user_id,$player_aid,$player_name,$player_gender=false,$player_event,$player_user_id,$extra_json)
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

    function update_player_details_after_qualify($event_id,$user_id,$player_aid,$player_event,$player_event_qualify,$qualify)
    {
        $this->db->set('player_event',$player_event);
        $this->db->set('player_event_qualify',$player_event_qualify);
        $this->db->set('status',($qualify?'qualify':'draft'));
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);
    }

    function update_player_details_extra_after_qualify($event_id,$user_id,$player_aid,$player_event,$player_event_qualify,$qualify,$extra_json)
    {
        $this->db->set('extra',$extra_json);
        $this->db->set('player_event',$player_event);
        $this->db->set('player_event_qualify',$player_event_qualify);
        $this->db->set('status',($qualify?'qualify':'draft'));
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('player_id',$player_aid);
        $this->db->update($this->tbl_plyr_list);
    }

    function update_dog_squad_details($squad_id,$event_id,$user_id,$dog_name,$dog_sex,$dog_dob,$dog_breed,$dog_color,$dog_mark,$dog_cert_reg_no,$dog_knl_clb_date,$dog_knl_clb_pageno,$dog_import_country,$dog_pedgr_posesn,$dog_hndlr_rank,$dog_hndlr_name,$dog_hndlr_rank2,$dog_hndlr_name2,$dog_compt_evnts)
    {
        $data = array();

        $data['dog_name']           = $dog_name;
        $data['dog_gender']         = $dog_sex;
        $data['dog_dob']            = $dog_dob;
        $data['dog_breed']          = $dog_breed;
        $data['dog_color']          = $dog_color;
        $data['dog_mark']           = $dog_mark;
        $data['dog_rc_no']          = $dog_cert_reg_no;
        $data['dog_dt_kennel']      = $dog_knl_clb_date;
        $data['dog_pageno_kennel']  = $dog_knl_clb_pageno;
        $data['dog_import_country'] = $dog_import_country;
        $data['dob_pedgr_posn']     = $dog_pedgr_posesn;
        $data['dog_hndlr_rank']     = $dog_hndlr_rank;
        $data['dog_hndlr_name']     = $dog_hndlr_name;
        $data['dog_hndlr_rank2']    = isset($dog_hndlr_rank2)?$dog_hndlr_rank2:NULL;
        $data['dog_hndlr_name2']    = isset($dog_hndlr_name2)?$dog_hndlr_name2:NULL;
        $data['dog_events']         = $dog_compt_evnts;

        $data['dt_update'] = date($this->date_Ymd_his);

        $this->db->where('squad_id',$squad_id);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->update($this->tbld_dogs,$data);
    }

    function update_dog_squad_details_after_qualify($squad_id,$event_id,$user_id,$dog_compt_evnts,$dog_compt_evnts_qualify,$qualify)
    {
        $this->db->set('dog_events',$dog_compt_evnts);
        $this->db->set('dog_events_qualify',$dog_compt_evnts_qualify);
        $this->db->set('status',($qualify?'qualify':'draft'));
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('squad_id',$squad_id);
        $this->db->update($this->tbld_dogs);
    }
    function check_chest_no_unique_in_event($event_id,$player_id,$chest_no_ar,$ref_data)
    {
        $non_unique = array();
        foreach ($chest_no_ar as $key => $value) {
            $sql = 'SELECT 1 FROM '.$this->tbl_plyr_list.' WHERE event_id = '.$event_id.' AND player_id != '.$player_id.' AND extra LIKE \'%"'.$key.'":"'.$value.'"%\'';
            $obj = $this->db->query($sql);
            if ($obj->num_rows() == 1) {
                $non_unique[] = $ref_data[$key];
            }
        }
        return $non_unique;
    }
    function update_player_details_for_event_24($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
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
    function update_player_details_after_qualify_event_24($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id,$qualifyStatus){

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
    function update_player_details_for_event_25($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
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
    function update_player_details_after_qualify_event_25($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        //$this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }
    function update_player_details_for_event_36($event_id,$user_id,$player_aid,$player_name,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name); 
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
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }

    function update_player_details_for_event_27($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name);
       // $this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }
    function update_player_details_after_qualify_event_27($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        //$this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }
    function update_player_details_for_event_35($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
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
    function update_player_details_after_qualify_event_35($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id,$qualifyStatus){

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

    function update_player_details_for_event_20($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id,$extra_field_data)
    {
        //,$player_gender,$player_event,$player_user_id,$extra_field_data
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name);
       $this->db->set('player_gender',$player_gender);
       $this->db->set('player_event',$player_event);
       $this->db->set('extra_field_data',$extra_field_data);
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
    function update_player_details_after_qualify_event_20($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id,$qualifyStatus,$extra_field_data){
        //,$player_gender,$player_event,$player_user_id,$qualifyStatus,$extra_field_data

        $this->db->set('player_name',$player_name);
       $this->db->set('player_gender',$player_gender);
        $this->db->set('player_event',$player_event);
        $this->db->set('extra_field_data',$extra_field_data);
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

    function update_player_details_for_event_37($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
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
    function update_player_details_after_qualify_event_37($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        //$this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }

    function update_player_details_for_event_22($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name);
       // $this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }
    function update_player_details_after_qualify_event_22($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        //$this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }
    function update_player_details_for_event_26($event_id,$user_id,$player_aid,$player_name,$player_gender,$player_event,$player_user_id)
    {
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

    function update_player_details_after_qualify_event_26($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        //$this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }
    function update_player_details_for_event_23($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id)
    {
        /**
         * AIPSCB TABLE
         */

        $this->db->set('player_name',$player_name);
       // $this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');
    }
    function update_player_details_after_qualify_event_23($event_id,$user_id,$player_aid,$player_name,$player_event,$player_user_id,$qualifyStatus){

        $this->db->set('player_name',$player_name);
        //$this->db->set('player_gender',$player_gender);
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
        //$this->db->set('gender',$player_gender);
        $this->db->where('user_id',$player_user_id);
        $this->db->update('individual_profile');

    }

    function update_player_details_for_event_33($event_id,$user_id,$player_aid,$player_name,$player_gender=false,$player_event,$player_user_id,$extra_json)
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

    function get_horse_data($squad_id,$event_id,$user_id,$select=false)
    {
        if ($select)
        {
            $this->db->select($select);
        }

        $wh = array('squad_id' => $squad_id,'event_id' => $event_id,'user_id' => $user_id);
        $obj = $this->db->get_where($this->tbld_horses,$wh,1);
        return $obj->num_rows() == 1 ? $obj->row() : NULL;
    }

    function update_horse_details_after_qualify($squad_id,$event_id,$user_id,$qualify)
    {
        /*$this->db->set('horse_events',$horse_compt_evnts);
        $this->db->set('horse_events_qualify',$horse_compt_evnts_qualify);*/
        $this->db->set('status',($qualify?'qualify':'draft'));
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->where('squad_id',$squad_id);
        $this->db->update($this->tbld_horses);
    }

    function update_horse_details($squad_id,$event_id,$user_id,$horse_name,$horse_sex,$horse_dob,$horse_breed,$horse_color,$horse_mark,$horse_cert_reg_no,$horse_import_country,$horse_hndlr_rank,$horse_hndlr_name,$horse_hndlr_rank2,$horse_hndlr_name2)
    {
        $data = array();

        $data['horse_name']           = $horse_name;
        $data['horse_gender']         = $horse_sex;
        $data['horse_dob']            = $horse_dob;
        $data['horse_breed']          = $horse_breed;
        $data['horse_color']          = $horse_color;
        $data['horse_mark']           = $horse_mark;
        $data['horse_rc_no']          = $horse_cert_reg_no;
        /*$data['horse_dt_kennel']      = $horse_knl_clb_date;
        $data['horse_pageno_kennel']  = $horse_knl_clb_pageno;*/
        $data['horse_import_country'] = $horse_import_country;
        /*$data['dob_pedgr_posn']     = $horse_pedgr_posesn;*/
        $data['horse_hndlr_rank']     = $horse_hndlr_rank;
        $data['horse_hndlr_name']     = $horse_hndlr_name;
        $data['horse_hndlr_rank2']    = isset($horse_hndlr_rank2)?$horse_hndlr_rank2:NULL;
        $data['horse_hndlr_name2']    = isset($horse_hndlr_name2)?$horse_hndlr_name2:NULL;
        /*$data['horse_events']         = $horse_compt_evnts;*/

        $data['dt_update'] = date($this->date_Ymd_his);

        $this->db->where('squad_id',$squad_id);
        $this->db->where('event_id',$event_id);
        $this->db->where('user_id',$user_id);
        $this->db->update($this->tbld_horses,$data);
    }

}

/*End of file aipscb_19_events_model.php*/
/*Location: ./application/models/aipscb_19_events_model.php*/
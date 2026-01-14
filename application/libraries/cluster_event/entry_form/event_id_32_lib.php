<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Event_id_32_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
    }
    function index($event_id,$user_id)
    {
        $bulk = array();

        $event_id= (int) $event_id;
        $user_id= (int) $user_id;

         $dynamicFieldIdIndexedArray=array();
         $dataIndexedArray=array();


         $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
         FROM aipscb_19_orgdtl_data a 
         INNER JOIN (
         SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = 32 AND c.`title_db` = "name" GROUP BY b.dyfield_id
         ) d  ON a.formfield_id = d.formfield_id 
         WHERE a.event_id = 32 AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "name"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['details']=$obj->result();
         //echo"<pre>";
         //print_r($rgdtl['details']);
         
        $x=0;
        $dataIndexedArray=array(0,1);
        foreach ($rgdtl['details'] as $key => $value_df) {
            $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

            if($value_df->field_title== 'team_manager_details') {

                $dataIndexedArray[]=0;

            } elseif($value_df->field_title== 'team_captain_details') {

                $dataIndexedArray[]=1;

            } 



        }
        

        $bulk['team_manager_details']=isset($rgdtl['details'][$dataIndexedArray[0]]->user_value)?$rgdtl['details'][$dataIndexedArray[0]]->user_value:'-';
        $bulk['team_captain_details']=isset($rgdtl['details'][$dataIndexedArray[1]]->user_value)?$rgdtl['details'][$dataIndexedArray[1]]->user_value:'-';

      






        $sql='SELECT b.*, a.inst_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_doc_f1,team_captain_f1,coach_a_f1,coach_b_f1,auth_sign_name,auth_sign_dsgn_text FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
        $obj=$this->ci->db->query($sql);

        $scpo_data = $obj->row(0,'array');
        $bulk['scpo_data'] = $scpo_data;

        $scpo_signature_html = '';

        if (isset($scpo_data) && isset($scpo_data['auth_sign_name']))
        {
            $scpo_signature_html .= '<span>';
            $scpo_signature_html .= $scpo_data['auth_sign_name'];
            $scpo_signature_html .= '</span>';
        }

        if (isset($scpo_data) && isset($scpo_data['auth_sign_dsgn_text']))
        {
            $scpo_signature_html .= '<span>';
            $scpo_signature_html .= $scpo_data['auth_sign_dsgn_text'];
            $scpo_signature_html .= '</span>';
        }
        if (isset($scpo_data) && isset($scpo_data['inst_name']))
        {
            $scpo_signature_html .= '<span>';
            $scpo_signature_html .= $scpo_data['inst_name'];
            $scpo_signature_html .= '</span>';
        }

        $scpo_signature_pdf = '';

        if (isset($scpo_data) && isset($scpo_data['auth_sign_name']))
        {
            $scpo_signature_pdf .= '<span>';
            $scpo_signature_pdf .= $scpo_data['auth_sign_name'];
            $scpo_signature_pdf .= '</span><br>';
        }

        if (isset($scpo_data) && isset($scpo_data['auth_sign_dsgn_text']))
        {
            $scpo_signature_pdf .= '<span>';
            $scpo_signature_pdf .= $scpo_data['auth_sign_dsgn_text'];
            $scpo_signature_pdf .= '</span><br>';
        }
        if (isset($scpo_data) && isset($scpo_data['inst_name']))
        {
            $scpo_signature_pdf .= '<span>';
            $scpo_signature_pdf .= $scpo_data['inst_name'];
            $scpo_signature_pdf .= '</span>';
        }

        $bulk['scpo_signature_html'] = $scpo_signature_html;
        $bulk['scpo_signature_pdf'] = $scpo_signature_pdf;



        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](brass_band)[[:>:]]" ';
        $obj=$this->ci->db->query($sql);
        $bulk['players_brass']=$obj->result();
        $bulk['count_brass']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](pipe_band)[[:>:]]" ';
        $obj=$this->ci->db->query($sql);
        $bulk['players_pipe']=$obj->result();
        $bulk['count_pipe']=$obj->num_rows();

        $sql=' SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND player_event REGEXP "[[:<:]](bugler)[[:>:]]" ';
        $obj=$this->ci->db->query($sql);
        $bulk['players_bugler']=$obj->result();
        $bulk['count_bugler']=$obj->num_rows();






        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $certified_that_index = 0;
        $certified_that_index_brass=0;
        $certified_that_index_pipe=0;
        $certified_that_index_bugler=0;


        if ($bulk['count_brass']>0)
        {
            $certified_that_index_brass = 1;
        }
        if ($bulk['count_pipe']>0)
        {
            $certified_that_index_pipe = 1;
        }
        if ($bulk['count_bugler']>0)
        {
            $certified_that_index_bugler = 1;
        }

        $bulk['certified_that_index_brass'] = $certified_that_index_brass;
        $bulk['certified_that_index_pipe'] = $certified_that_index_pipe;
        $bulk['certified_that_index_bugler'] = $certified_that_index_bugler;

        /**
         * @see  [https://data.stackexchange.com/stackoverflow/query/497434]
         */

        $sql='SELECT player_gender, ';
        $sql.=' COUNT(CASE WHEN player_rank = "GO" THEN player_rank END) GO, ';
        $sql.=' COUNT(CASE WHEN player_rank = "INSP" THEN player_rank END) INSP, ';
        $sql.=' COUNT(CASE WHEN player_rank = "SI" THEN player_rank END) SI, ';
        $sql.=' COUNT(CASE WHEN player_rank = "ASI" THEN player_rank END) ASI, ';
        $sql.=' COUNT(CASE WHEN player_rank = "Head Constable" THEN player_rank END) "Head Constable", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Constable" THEN player_rank END) "Constable", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Class IV" THEN player_rank END) "Class IV", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Other" THEN player_rank END) Other ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id ;
        $sql.=' GROUP BY player_gender ';
        $obj=$this->ci->db->query($sql);
        $nominal_roll_rankwise = $obj->result('array');
        $bulk['nominal_roll_rankwise'] = array(
            'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0),
            'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Other'=>0,'Total'=>0)
        );

        foreach ($nominal_roll_rankwise as $nrrw_k => $nrrw_v)
        {
            if ($nrrw_v['player_gender'] == 1)
            {
                $bulk['nominal_roll_rankwise']['men']['GO']             = $nrrw_v['GO'];
                $bulk['nominal_roll_rankwise']['men']['INSP']           = $nrrw_v['INSP'];
                $bulk['nominal_roll_rankwise']['men']['SI']             = $nrrw_v['SI'];
                $bulk['nominal_roll_rankwise']['men']['ASI']            = $nrrw_v['ASI'];
                $bulk['nominal_roll_rankwise']['men']['Head Constable'] = $nrrw_v['Head Constable'];
                $bulk['nominal_roll_rankwise']['men']['Constable']      = $nrrw_v['Constable'];
                $bulk['nominal_roll_rankwise']['men']['Class IV']       = $nrrw_v['Class IV'];
                $bulk['nominal_roll_rankwise']['men']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];
            }
            else if ($nrrw_v['player_gender'] == 2)
            {
                $bulk['nominal_roll_rankwise']['women']['GO']             = $nrrw_v['GO'];
                $bulk['nominal_roll_rankwise']['women']['INSP']           = $nrrw_v['INSP'];
                $bulk['nominal_roll_rankwise']['women']['SI']             = $nrrw_v['SI'];
                $bulk['nominal_roll_rankwise']['women']['ASI']            = $nrrw_v['ASI'];
                $bulk['nominal_roll_rankwise']['women']['Head Constable'] = $nrrw_v['Head Constable'];
                $bulk['nominal_roll_rankwise']['women']['Constable']      = $nrrw_v['Constable'];
                $bulk['nominal_roll_rankwise']['women']['Class IV']       = $nrrw_v['Class IV'];
                $bulk['nominal_roll_rankwise']['women']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other'];
            }
        }

        $bulk['men'] = array();

        $bulk['women'] = array();

        $bulk['event_name'] = array(
            'brass_band' => 'Brass Band',
            'pipe_band' => 'Pipe Band',
            'bugler' => 'Bugler',

            'brass_band|pipe_band' => 'Brass Band, Pipe Band',
            'pipe_band|brass_band' => 'Brass Band, Pipe Band',

            'brass_band|bugler' => 'Brass Band, Bugler',
            'bugler|brass_band' => 'Brass Band, Bugler',

            'pipe_band|bugler' => 'Pipe Band, Bugler',
            'bugler|pipe_band' => 'Pipe Band, Bugler',

            'pipe_band|bugler|brass_band' => 'Brass Band, Pipe Band, Bugler',
            'pipe_band|brass_band|bugler' => 'Brass Band, Pipe Band, Bugler',
            'bugler|pipe_band|brass_band' => 'Brass Band, Pipe Band, Bugler',
            'bugler|brass_band|pipe_band' => 'Brass Band, Pipe Band, Bugler',
            'brass_band|pipe_band|bugler' => 'Brass Band, Pipe Band, Bugler',
            'brass_band|bugler|pipe_band' => 'Brass Band, Pipe Band, Bugler'
        );

        return $bulk;
    }
}
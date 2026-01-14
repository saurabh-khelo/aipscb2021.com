<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class badminton_championship_lib
{
    private $ci;
    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->helpers(array('cluster_sports','dynamic_sports','tournament_allocation_helper'));
    }
    function get_event_text_12_3_25_before_merge_tt_badmintoon_event($result,$event_id,$sport_db_name){

        if($result){
            
            $text=$result;
            $added_text = explode('|', $text);

            $this->ci->config->load("sports/".$sport_db_name);
            $get_badminton_category = $this->ci->config->item($sport_db_name);
            $get_sport_type = get_single_sport_type_details($event_id,$sport_db_name);
            $ref_data = $get_badminton_category[$get_sport_type->sport_type]['type_1']; 

            $new_text = '';
            $i=0;
            $a='';
            $f1=1;$f2=1;$f3=1;$f4=1;$f5=1;$f6=1;$f7=1;$f8=1;
            $f9=1;$f10=1;$f11=1;$f12=1;$f13=1;$f14=1;$f15=1;$f16=1;$f17=1;$f18=1;$f19=1;$f20=1;
            foreach ($added_text as $category)
            {
                        
                if (array_key_exists($category, $ref_data))
                { 
                    $ref_data_category = $ref_data[$category];
                   
                    if ($f1==1 && $ref_data_category['cat']=='Team Event Open to all ranks GO') {
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        $f1=0;
                    }else if ( $f2==1 && $ref_data_category['cat']=='Open Category – Open to all ranks GO') {
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        $f2=0;
                    }else if ( $f3==1 &&  $ref_data_category['cat']=='Veteran Category Only 45+Open to all ranks GO') {
                        
                       $f3=0;
                      
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f4==1 && $ref_data_category['cat']=='Gazetted Officers only – Open Category') {
                        
                        $f4=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f5==1 && $ref_data_category['cat']=='Gazetted Officers only – Veteran Category 45+') {
                        
                        $f5=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f6==1 && $ref_data_category['cat']=='Team Event Open to all ranks NGO') {
                        
                       $f6=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f7==1 && $ref_data_category['showtxt']== 'Open Category – Open to all ranks NGO') {
                        
                       $f7=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f8==1 && $ref_data_category['cat']=='Veteran Category Only 45+Open to all ranks NGO') {
                        
                        $f8=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f9==1 && $ref_data_category['cat']=='Open Category Women GO – Open to all ranks') {
                        
                        $f9=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f10==1 && $ref_data_category['cat']=='Veteran Category Women GO Only 45+Open to all ranks') {
                        
                        $f10=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f11==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Open Category') {
                        
                        $f11=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f12==1 && $ref_data_category['cat']=='Open Category Women NGO – Open to all ranks') {
                        
                        $f12=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f13==1 && $ref_data_category['cat']=='Veteran Category Women NGO Only 45+Open to all ranks') {
                        
                        $f13=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f14==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Veteran Category 45+') {
                        
                        $f14=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }
                    else if ( $f15==1 &&  $ref_data_category['cat']=='Veteran Category Only 50+Open to all ranks GO') {

                        /*** New categories Added from 2022 event ***/
                    
                        $f15=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f16==1 && $ref_data_category['cat']=='Veteran Category Only 50+Open to all ranks NGO') {
                        
                        $f16=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f17==1 && $ref_data_category['cat']=='Gazetted Officers only – Veteran Category 50+') {
                        
                        $f17=0;
                       
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }else if ($f18==1 && $ref_data_category['cat']=='Veteran Category Women GO Only 50+Open to all ranks') {
                        
                        $f18=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f19==1 && $ref_data_category['cat']=='Veteran Category Women NGO Only 50+Open to all ranks') {
                        
                        $f19=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    
                    }else if ($f20==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Veteran Category 50+') {
                        
                        $f20=0;
                        $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                    }



                    if ($ref_data_category['t2'])
                    {
                        $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                    }
                    else
                    {
                        $new_text .= ''.$ref_data_category['t'].',<br>';
                    }

                }

            }
        
        
        return $new_text;
    }
    return '';
    }

    function get_event_text($result,$event_id,$sport_db_name)
    {
        $text=$result;               
        $added_text = explode('|', $text);
        //$ref_data = csh_event_42('type_0'); //old category get function

        $dynamic_sports_list = get_sport_list_by_EventId($event_id);
        
        if(!empty($dynamic_sports_list)){
            $new_text = '';
            foreach($dynamic_sports_list as $sport_details){
                
                $this->ci->config->load("sports/".$sport_details->sport_db_name);
                $get_badminton_category = $this->ci->config->item($sport_details->sport_db_name);
                $get_sport_type = get_single_sport_type_details($event_id,$sport_details->sport_db_name);
                $ref_data = $get_badminton_category[$get_sport_type->sport_type]['type_1'];

                $sports_list_arr[$sport_details->sport_db_name] = 
                $get_badminton_category[$get_sport_type->sport_type]['type_0']['display_as'];
            
                
                $i=0;
                $a='';
                $f1=1;$f2=1;$f3=1;$f4=1;$f5=1;$f6=1;$f7=1;$f8=1;
                $f9=1;$f10=1;$f11=1;$f12=1;$f13=1;$f14=1;$f15=1;$f16=1;$f17=1;$f18=1;$f19=1;$f20=1;
                //For Table Tennis
                $f21=1;$f22=1;$f23=1;$f24=1;$f25=1;$f26=1;$f27=1;$f28=1;$f29=1;$f30=1;
                $f31=1;$f32=1;$f33=1;$f34=1;$f35=1;$f36=1;$f37=1;$f38=1;$f39=1;$f40=1;$f41=1;$f42=1;$f43=1;$f44=1;$f45=1;$f46=1;
                if(!empty($added_text)){
                    $get_type_2 = $get_badminton_category[$get_sport_type->sport_type]['type_2'];
                    $common_val = array_intersect($get_type_2, $added_text);

                    if (!empty($common_val)) {
                       $new_text .= "<b> ".$get_badminton_category[$get_sport_type->sport_type]['type_0']['display_as']." [ </b> ";
                    }
                }
                
                //echo "<pre>"; print_r($added_text );
                foreach ($added_text as $category)
                {
                            
                    if (array_key_exists($category, $ref_data))
                    {

                        $ref_data_category = $ref_data[$category];
                        //echo "<pre>"; print_r($ref_data_category );
                        //Badminton Categories
                        if ($f1==1 && $ref_data_category['cat']=='Team Event Open to all ranks GO') {
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                            $f1=0;
                        }else if ( $f2==1 && $ref_data_category['cat']=='Open Category – Open to all ranks GO') {
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                            $f2=0;
                        }else if ( $f3==1 &&  $ref_data_category['cat']=='Veteran Category Only 45+Open to all ranks GO') {
                            
                        $f3=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f4==1 && $ref_data_category['cat']=='Gazetted Officers only – Open Category') {
                            
                            $f4=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f5==1 && $ref_data_category['cat']=='Gazetted Officers only – Veteran Category 45+') {
                            
                            $f5=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f6==1 && $ref_data_category['cat']=='Team Event Open to all ranks NGO') {
                            
                        $f6=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f7==1 && $ref_data_category['cat']== 'Open Category – Open to all ranks NGO') {
                            
                        $f7=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f8==1 && $ref_data_category['cat']=='Veteran Category Only 45+Open to all ranks NGO') {
                            
                            $f8=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f9==1 && $ref_data_category['cat']=='Open Category Women GO – Open to all ranks') {
                            
                            $f9=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f10==1 && $ref_data_category['cat']=='Veteran Category Women GO Only 45+Open to all ranks') {
                            
                            $f10=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f11==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Open Category') {
                            
                            $f11=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f12==1 && $ref_data_category['cat']=='Open Category Women NGO – Open to all ranks') {
                            
                            $f12=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f13==1 && $ref_data_category['cat']=='Veteran Category Women NGO Only 45+Open to all ranks') {
                            
                            $f13=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f14==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Veteran Category 45+') {
                            
                            $f14=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }
                        else if ( $f15==1 &&  $ref_data_category['cat']=='Veteran Category Only 50+Open to all ranks GO') {

                            /*** New categories Added from 2022 event ***/
                            
                            $f15=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';

                        }else if ($f16==1 && $ref_data_category['cat']=='Veteran Category Only 50+Open to all ranks NGO') {
                            
                            $f16=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f17==1 && $ref_data_category['cat']=='Gazetted Officers only – Veteran Category 50+') {
                            
                            $f17=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';

                        }else if ($f18==1 && $ref_data_category['cat']=='Veteran Category Women GO Only 50+Open to all ranks') {
                            
                            $f18=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f19==1 && $ref_data_category['cat']=='Veteran Category Women NGO Only 50+Open to all ranks') {
                            
                            $f19=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f20==1 && $ref_data_category['cat']=='Gazetted Officers Women GO Only – Veteran Category 50+') {
                            
                            $f20=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }


                        else if ($f21 == 1 && $ref_data_category['cat'] == 'Veteran Category Only 55+Open to all ranks GO') {
                            $f21 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f22 == 1 && $ref_data_category['cat'] == 'Gazetted Officers only – Veteran Category 55+') {
                            $f22 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f23 == 1 && $ref_data_category['cat'] == 'Veteran Category Only 55+Open to all ranks NGO') {
                            $f23 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f24 == 1 && $ref_data_category['cat'] == 'Veteran Category Women GO Only 55+Open to all ranks') {
                            $f24 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f25 == 1 && $ref_data_category['cat'] == 'Gazetted Officers Women GO Only – Veteran Category 55+') {
                            $f25 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f26 == 1 && $ref_data_category['cat'] == 'Veteran Category Women NGO Only 55+Open to all ranks') {
                            $f26 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f27 == 1 && $ref_data_category['cat'] == 'GO Team Event Open to all ranks') {
                            $f27 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f28 == 1 && $ref_data_category['cat'] == 'GO Open Category – Open to all ranks') {
                            $f28 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f29 == 1 && $ref_data_category['cat'] == 'GO Veteran Category Only 40+ to 50 Open to all ranks') {
                            $f29 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f30 == 1 && $ref_data_category['cat'] == 'GO Veteran Category Only 50+Open to all ranks') {
                            $f30 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f31 == 1 && $ref_data_category['cat'] == 'only Gazetted Officers – Open Category') {
                            $f31 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f32 == 1 && $ref_data_category['cat'] == 'only Gazetted Officers – Veteran Category 40+ to 50') {
                            $f32 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f33 == 1 && $ref_data_category['cat'] == 'only Gazetted Officers – Veteran Category 50+') {
                            $f33 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f34 == 1 && $ref_data_category['cat'] == 'NGO Team Event Open to all ranks') {
                            $f34 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f35 == 1 && $ref_data_category['cat'] == 'NGO Open Category – Open to all ranks') {
                            $f35 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f36 == 1 && $ref_data_category['cat'] == 'NGO Veteran Category Only 40+ to 50 Open to all ranks') {
                            $f36 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f37 == 1 && $ref_data_category['cat'] == 'NGO Veteran Category Only 50+Open to all ranks') {
                            $f37 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f38 == 1 && $ref_data_category['cat'] == 'GO Open Category Women – Open to all ranks') {
                            $f38 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f39 == 1 && $ref_data_category['cat'] == 'GO Veteran Category Women Only 40+ to 50 Open to all ranks') {
                            $f39 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f40 == 1 && $ref_data_category['cat'] == 'GO Veteran Category Women Only 50+Open to all ranks') {
                            $f40 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f41 == 1 && $ref_data_category['cat'] == 'only Gazetted Officers Women GO – Open Category') {
                            $f41 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f42 == 1 && $ref_data_category['cat'] == 'only Gazetted Officers Women GO – Veteran Category 40+ to 50') {
                            $f42 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f43 == 1 && $ref_data_category['cat'] == 'only Gazetted Officers Women GO – Veteran Category 50+') {
                            $f43 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f44 == 1 && $ref_data_category['cat'] == 'NGO Open Category Women – Open to all ranks') {
                            $f44 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f45 == 1 && $ref_data_category['cat'] == 'Only Veteran Category Women NGO 40+ to 50 Open to all ranks') {
                            $f45 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }
                        else if ($f46 == 1 && $ref_data_category['cat'] == 'Only Veteran Category Women NGO 50+Open to all ranks') {
                            $f46 = 0;
                            $new_text .= '(<b><u>' . $ref_data_category['showtxt'] . '</b></u>)<br>';
                        }




                        if ($ref_data_category['t2'])
                        {
                            $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                        }
                        else
                        {
                            $new_text .= ''.$ref_data_category['t'].',';
                        }
                          //  echo $new_text."<br>";
                    }


                }
                if (!empty($common_val)) {
                    $new_text .="<b> ]</b><br>";
                }

            }

        }
        return $new_text;
    }
    
    function index($event_id,$user_id,$event_data)
    {
        $bulk = array();

        $event_id= (int) $event_id;
        $user_id= (int) $user_id;
        $bulk['event_id'] = $event_id;
        $bulk['event_full_name'] = $event_data->event_name;
        $bulk['event_location'] = $event_data->location;
        $bulk['event_from_to_date'] = get_date_str_for_listing($event_data->ta_start_dt,$event_data->ta_end_dt, 'tour');
        $bulk['state_cpo_name'] = $event_data->state_cpo_name;

        
        $dynamicFieldIdIndexedArray=array();
        $dataIndexedArray=array();

         
        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
          FROM aipscb_19_orgdtl_data a 
          INNER JOIN ( SELECT  b.field_title, c.title_db, c.formfield_id,c.event_sport_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = "'.$event_id.'" GROUP BY b.dyfield_id
              ) d  ON a.formfield_id = d.formfield_id 
          WHERE a.event_id = "'.$event_id.'" AND a.state_cpo_id = "'.$user_id.'" AND (d.title_db = "name" OR d.title_db = "mobile_no")';

          
          $obj=$this->ci->db->query($sql);
          $rgdtl['details']=$obj->result();

          $bulk['og_member_details'] = array();
          $bulk['member_full_details'] = array();
          $get_sport_name_arr = array();
          $coach_count = array();
          $x=0;
          foreach ($rgdtl['details'] as $key => $value_df) {
              $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

              $bulk['og_member_details'][$value_df->dyfield_id] = array(
                "member_label"=>$value_df->form_control_label,
                "name_of_member"=> isset($value_df->user_value)?$value_df->user_value:"-",
                "field_title"=>$value_df->field_title,
                "is_other_staff"=> isset($value_df->user_value)?check_is_other_staff($value_df->dyfield_id):""
            );

          $pattern = '/_coach_details_male|_coach_details_female|_coach_details_men|_coach_details_women/i';
          $rem_sport_name = preg_replace($pattern,'',$value_df->field_title);

          $coach_string = explode("_",$value_df->field_title);
          $last_element = end($coach_string);

          if ((end($coach_string)== 'men' || end($coach_string)== 'male') && !empty($value_df->user_value)) { $coach_count[$rem_sport_name]['male'] = 1;
            } else if((end($coach_string)== 'female' || end($coach_string)== 'women') && !empty($value_df->user_value)){
                $coach_count[$rem_sport_name]['female'] = 1; 
            }
            
            if (end($coach_string)== 'men' || end($coach_string)== 'male' || end($coach_string)== 'female' || end($coach_string)== 'women') {
                if($rem_sport_name=="gymnastics"){$rem_sport_name="gymnasium";}
                $get_sport_name_arr[$value_df->field_title] = get_single_sport_view_name_by_dbname($rem_sport_name);
            }
            
      } 
      $bulk['coach_count_details'] = $coach_count;

      $bulk['sport_name_list'] = array_unique($get_sport_name_arr);

      // Get Mobile No
      $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
          FROM aipscb_19_orgdtl_data a 
          INNER JOIN (
              SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = "'.$event_id.'" AND c.`title_db` = "mobile_no" GROUP BY b.dyfield_id
              ) d  ON a.formfield_id = d.formfield_id 
          WHERE a.event_id = "'.$event_id.'" AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "mobile_no"';

          $obj=$this->ci->db->query($sql);
          $rgdtl['details_mobile']=$obj->result();
         
          $x=0;
          foreach ($rgdtl['details_mobile'] as $key => $value_df) {
              $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;

              $mobile_no_arr = array("mobile_no"=>isset($value_df->user_value)?$value_df->user_value:"-");
              $bulk['member_full_details'][$value_df->dyfield_id] = array_merge($bulk['og_member_details'][$value_df->dyfield_id], $mobile_no_arr);
          }

        /*** Get Participate As Player ***/
        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id,form_control_name,form_control_label,image_uploaded 
        FROM aipscb_19_orgdtl_data a 
        INNER JOIN (
        SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.event_id = "'.$event_id.'" AND c.`title_db` = "participate_as_player" GROUP BY b.dyfield_id
        ) d  ON a.formfield_id = d.formfield_id 
        WHERE a.event_id = "'.$event_id.'" AND a.state_cpo_id = "'.$user_id.'" AND d.title_db = "participate_as_player"';

        $obj=$this->ci->db->query($sql);
        $rgdtl['participate_as_player']=$obj->result();

        $bulk['participate_as_player_list'] = array();
       
        $x=0;
        if(!empty($rgdtl['participate_as_player'])){

            foreach ($rgdtl['participate_as_player'] as $key => $value_df) {
                $dynamicFieldIdIndexedArray[]=$value_df->dyfield_id;
                $participate_as_player = array("participate_as_player"=>isset($value_df->user_value)?$value_df->user_value:"");
                $bulk['participate_as_player_list'][$value_df->dyfield_id] = $participate_as_player;
            }
        }

        /*** Get team manager rank **/
        $sql='SELECT d.field_title, d.title_db,  data_id,a.formfield_id,a.dyfield_id,a.event_id,user_value,a.state_cpo_id 
            FROM aipscb_19_orgdtl_data a INNER JOIN ( SELECT  b.field_title, c.title_db, c.formfield_id FROM aipscb_19_dy_orgdtl_fieldsetup_main b INNER JOIN aipscb_19_dy_orgdtl_form_fieldsetup c ON b.dyfield_id = c.dyfield_id WHERE b.field_title="team_manager_details" and  b.event_id = "'.$event_id.'" and c.title_db="designation" ) d  ON a.formfield_id = d.formfield_id WHERE a.event_id = "'.$event_id.'" AND a.state_cpo_id = "'.$user_id.'"';

        $obj=$this->ci->db->query($sql);
        $team_manager_obj = $obj->row('user_value');
        $bulk['team_manager_designation'] = $team_manager_obj;


        $sql='SELECT b.*, a.inst_name FROM institution_profile a ';
        $sql.='INNER JOIN (SELECT user_id,team_mngr_f1,team_doc_f1,team_captain_f1,coach_a_f1,coach_b_f1,auth_sign_name,auth_sign_dsgn_text,extras FROM aipscb_19_registered_state_cpo WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' LIMIT 1) b ON a.user_id = b.user_id ';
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


        $bulk['no_of_ofcl_staff'] = 0;        
        $bulk['official_staff'] = array();
        $bulk['no_of_ofcl_staff_men'] = 0;
        $bulk['no_of_ofcl_staff_women'] = 0;
        $extras = array_key_exists('extras',$scpo_data) ? json_decode($scpo_data['extras'],true) : array();

        if(isset($extras)){
    
            if (array_key_exists('ofc_staff', $extras))
            { 
                if (array_key_exists('count',$extras['ofc_staff']))
                {
                    $bulk['no_of_ofcl_staff'] = $extras['ofc_staff']['count'];
                }

                if (array_key_exists('data',$extras['ofc_staff']))
                {
                    
                    $bulk['official_staff'] = $extras['ofc_staff']['data'];
                }
                if (array_key_exists('data',$extras['ofc_staff']))
                {
                    $bulk['official_staff'] = $extras['ofc_staff']['data'];

                foreach ($bulk['official_staff'] as $srno => $ofcl_staf){

                  
                    if($ofcl_staf['gender']==1){
                        $bulk['no_of_ofcl_staff_men']=$bulk['no_of_ofcl_staff_men']+1;
                    }else{
                        $bulk['no_of_ofcl_staff_women']=$bulk['no_of_ofcl_staff_women']+1;
                    }
                }

                }
            }

        }
     //get table tennis  count
     $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](go)[[:>:]]" AND player_sports REGEXP "[[:<:]](3)[[:>:]]" AND player_gender = "1"' ;
     $obj=$this->ci->db->query($sql);
    //  $bulk['players_gom']=$obj->result();
    //  $bulk['count_gom']=$obj->num_rows();
    $bulk['players']['table_tennis']['male']['go']=$obj->result();
    $bulk['count']['table_tennis']['male']['go']=$obj->num_rows();

     $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](go)[[:>:]]" AND player_sports REGEXP "[[:<:]](3)[[:>:]]" AND player_gender = "2"';
     $obj=$this->ci->db->query($sql);
    //  $bulk['players_gow']=$obj->result();
    //  $bulk['count_gow']=$obj->num_rows();
    $bulk['players']['table_tennis']['female']['go']=$obj->result();
    $bulk['count']['table_tennis']['female']['go']=$obj->num_rows();

     $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" AND player_sports REGEXP "[[:<:]](3)[[:>:]]" AND player_gender = "1"';
     $obj=$this->ci->db->query($sql);
    //  $bulk['players_ngom']=$obj->result();
    //  $bulk['count_ngom']=$obj->num_rows();
    $bulk['players']['table_tennis']['male']['ngo']=$obj->result();
    $bulk['count']['table_tennis']['male']['ngo']=$obj->num_rows();

     $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" AND player_sports REGEXP "[[:<:]](3)[[:>:]]" AND player_gender = "2"';
     $obj=$this->ci->db->query($sql);
    //  $bulk['players_ngow']=$obj->result();
    //  $bulk['count_ngow']=$obj->num_rows();
    $bulk['players']['table_tennis']['female']['ngo']=$obj->result();
    $bulk['count']['table_tennis']['female']['ngo']=$obj->num_rows();



        //get badminton count
        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](go)[[:>:]]" AND player_sports REGEXP "[[:<:]](6)[[:>:]]" AND player_gender = "1"' ;
        $obj=$this->ci->db->query($sql);
    //  $bulk['players_gom']=$obj->result();
    //  $bulk['count_gom']=$obj->num_rows();
    $bulk['players']['badminton']['male']['go']=$obj->result();
    $bulk['count']['badminton']['male']['go']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](go)[[:>:]]" AND player_sports REGEXP "[[:<:]](6)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
    //  $bulk['players_gow']=$obj->result();
    //  $bulk['count_gow']=$obj->num_rows();
    $bulk['players']['badminton']['female']['go']=$obj->result();
    $bulk['count']['badminton']['female']['go']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" AND player_sports REGEXP "[[:<:]](6)[[:>:]]" AND player_gender = "1"';
        $obj=$this->ci->db->query($sql);
    //  $bulk['players_ngom']=$obj->result();
    //  $bulk['count_ngom']=$obj->num_rows();
    $bulk['players']['badminton']['male']['ngo']=$obj->result();
    $bulk['count']['badminton']['male']['ngo']=$obj->num_rows();

        $sql='SELECT player_id,player_name,player_rank,player_rank_text,player_event,player_gender,extra_field_data FROM aipscb_19_player_list WHERE event_id = '.$event_id.' AND user_id = '.$user_id.' AND extra_field_data REGEXP "[[:<:]](ngo)[[:>:]]" AND player_sports REGEXP "[[:<:]](6)[[:>:]]" AND player_gender = "2"';
        $obj=$this->ci->db->query($sql);
    //  $bulk['players_ngow']=$obj->result();
    //  $bulk['count_ngow']=$obj->num_rows();
    $bulk['players']['badminton']['female']['ngo']=$obj->result();
    $bulk['count']['badminton']['female']['ngo']=$obj->num_rows();

        $sql='SELECT * FROM aipscb_19_travel_plans p ';
        $sql.=' LEFT JOIN (SELECT player_id as player_id2, player_name as player_name2 FROM aipscb_19_player_list WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id . ') l ON p.player_id = l.player_id2 ';
        $sql.=' WHERE p.user_id = ' . $user_id . ' AND p.event_id = '.$event_id;
        $obj=$this->ci->db->query($sql);
        $bulk['travel_plan']=$obj->result();

        $certified_that_index = 0;

        if ($bulk['count']['table_tennis']['male']['go']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count']['table_tennis']['female']['go']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count']['table_tennis']['male']['ngo']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count']['table_tennis']['female']['ngo']>0)
        {
            $certified_that_index = 1;
        }

        if ($bulk['count']['badminton']['male']['go']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count']['badminton']['female']['go']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count']['badminton']['male']['ngo']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count']['badminton']['female']['ngo']>0)
        {
            $certified_that_index = 1;
        }
        /*if ($bulk['count_ngom']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count_gow']>0)
        {
            $certified_that_index = 1;
        }
        if ($bulk['count_ngow']>0)
        {
            $certified_that_index = 1;
        } */

        $bulk['certified_that_index'] = $certified_that_index;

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
        $sql.=' COUNT(CASE WHEN player_rank = "Subedar" THEN player_rank END) "Subedar", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Major" THEN player_rank END) "Major", ';
        $sql.=' COUNT(CASE WHEN player_rank = "Other" THEN player_rank END) Other ';
        $sql.=' FROM aipscb_19_player_list ';
        $sql.=' WHERE event_id = ' . $event_id . ' AND user_id = ' . $user_id ;
        $sql.=' GROUP BY player_gender ';
        $obj=$this->ci->db->query($sql);
        $nominal_roll_rankwise = $obj->result('array');
        $bulk['nominal_roll_rankwise'] = array(
            'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
            'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0)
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
                $bulk['nominal_roll_rankwise']['men']['Subedar']       = $nrrw_v['Subedar'];
                $bulk['nominal_roll_rankwise']['men']['Major']       = $nrrw_v['Major'];
                $bulk['nominal_roll_rankwise']['men']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['men']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other']+$nrrw_v['Subedar']+$nrrw_v['Major'];
            }
            if ($nrrw_v['player_gender'] == 2)
            {
                $bulk['nominal_roll_rankwise']['women']['GO']             = $nrrw_v['GO'];
                $bulk['nominal_roll_rankwise']['women']['INSP']           = $nrrw_v['INSP'];
                $bulk['nominal_roll_rankwise']['women']['SI']             = $nrrw_v['SI'];
                $bulk['nominal_roll_rankwise']['women']['ASI']            = $nrrw_v['ASI'];
                $bulk['nominal_roll_rankwise']['women']['Head Constable'] = $nrrw_v['Head Constable'];
                $bulk['nominal_roll_rankwise']['women']['Constable']      = $nrrw_v['Constable'];
                $bulk['nominal_roll_rankwise']['women']['Class IV']       = $nrrw_v['Class IV'];
                $bulk['nominal_roll_rankwise']['women']['Other']          = $nrrw_v['Other'];
                $bulk['nominal_roll_rankwise']['women']['Subedar']       = $nrrw_v['Subedar'];
                $bulk['nominal_roll_rankwise']['women']['Major']       = $nrrw_v['Major'];
                $bulk['nominal_roll_rankwise']['women']['Total']          = $nrrw_v['GO']+$nrrw_v['INSP']+$nrrw_v['SI']+$nrrw_v['ASI']+$nrrw_v['Head Constable']+$nrrw_v['Constable']+$nrrw_v['Class IV']+$nrrw_v['Other']+$nrrw_v['Subedar']+$nrrw_v['Major'];
            }
        }

        $bulk['men'] = array();
        $bulk['women'] = array();

        /* new changes for show table tennis data with badmintopn */
        $event_name = array();

        $available_sports_list_in_event = ['badminton'=>"Badminton",'table_tennis'=>"Table Tennis"];//$sports_list_arr;
        $bulk['available_sports_list_in_event'] = ['badminton'=>"Badminton",'table_tennis'=>"Table Tennis"];//$sports_list_arr;
          //print_r($available_sports_list_in_event); die;
        foreach($available_sports_list_in_event as $sport_db_name => $sport_name){

            $bulk['nominal_roll_rankwise'][$sport_db_name] = array(
                'men' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0),
                'women' => array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0)
            );
           
        }    //$bulk['players']['badminton']['male']['ngo']=$obj->result();


        $bulk['nominal_roll_rankwise']['grand_total'] = array('GO'=>0,'INSP'=>0,'SI'=>0,'ASI'=>0,'Head Constable'=>0,'Constable'=>0,'Class IV'=>0,'Subedar'=>0,'Major'=>0,'Other'=>0,'Total'=>0);
       // echo "<pre>"; print_r($bulk['players']); die;
        foreach ($bulk['players'] as $sport_db_name => $playes_list_gender_wise)
            {  //print_r($playes_list_gender_wise['male']); die;
                
                foreach($playes_list_gender_wise as $player_gender => $player_details){

                    foreach($player_details as $player_gender => $player_details){

                   // echo "<pre>"; print_r($player_details); die;

                    foreach($player_details as $player){


                       // print_r($player); die;
                       // $data = array('name_of_tournament' => "Team data cat",'sports' => "badminton");
                        
                        $data =  $this->event_tournament_name_for_generic_event($player->player_event,
                        
                        $event_id,$sport_db_name);
                        // echo "<pre>"; print_r($data); die;
                        $p_rank = (string) $player->player_rank;
                        $p_rank = $p_rank==""?"Other":$p_rank;
                        $p_gender = $player->player_gender == 1 ? 'men' : 'women';
                        //echo $p_rank.$p_gender; die;
                        foreach ($data['sports'] as $keyss => $valuess)
                        {
                            if (!empty($valuess))
                            {  
                                if(isset($bulk['nominal_roll_rankwise'][$keyss][$p_gender])){
                                $bulk['nominal_roll_rankwise'][$keyss][$p_gender][$p_rank]++;
                                $bulk['nominal_roll_rankwise'][$keyss][$p_gender]['Total']++;
                                }
                                $bulk['nominal_roll_rankwise']['grand_total'][$p_rank]++;
                                $bulk['nominal_roll_rankwise']['grand_total']['Total']++;
                            }
                        }

                        $event_name[$player->player_id] = $data['name_of_tournament'];
                    }

                }


                }

             } 

            $bulk['event_name'] = $event_name;

           // echo "<pre>"; print_r($bulk); die;

        return $bulk;
    }

    function event_tournament_name_for_generic_event($tournament_name,$event_id,$sport_db_name)
    {  
        $text=$tournament_name;               
        $added_text = explode('|', $text);
        $dynamic_sports_list = get_sport_list_by_EventId($event_id);

        if(!empty($dynamic_sports_list)){
            $new_text = '';
           // foreach($dynamic_sports_list as $sport_details){
                
                $this->ci->config->load("sports/".$sport_db_name);
                $get_badminton_category = $this->ci->config->item($sport_db_name);
                $get_sport_type = get_single_sport_type_details($event_id,$sport_db_name);
                $ref_data = $get_badminton_category[$get_sport_type->sport_type]['type_1'];

                $sports_list_arr[$sport_db_name] = 
                $get_badminton_category[$get_sport_type->sport_type]['type_0']['display_as'];
            
                
                $i=0;
                $a='';
                $f1=1;$f2=1;$f3=1;$f4=1;$f5=1;$f6=1;$f7=1;$f8=1;
                $f9=1;$f10=1;$f11=1;$f12=1;$f13=1;$f14=1;$f15=1;$f16=1;$f17=1;$f18=1;$f19=1;$f20=1;
                //For Table Tennis
                $f21=1;$f22=1;$f23=1;$f24=1;$f25=1;$f26=1;$f27=1;$f28=1;$f29=1;$f30=1;
                $f31=1;$f32=1;$f33=1;$f34=1;$f35=1;$f36=1;$f37=1;$f38=1;$f39=1;$f40=1;
                if(!empty($added_text)){
                    $get_type_2 = $get_badminton_category[$get_sport_type->sport_type]['type_2'];
                    $common_val = array_intersect($get_type_2, $added_text);

                    if (!empty($common_val)) {
                       $new_text .= "<b> ".$get_badminton_category[$get_sport_type->sport_type]['type_0']['display_as']." [ </b> ";
                    }
                }
                
                //echo "<pre>"; print_r($added_text );
                foreach ($added_text as $category)
                {
                            
                    if (array_key_exists($category, $ref_data))
                    { 

                        $ref_data_category = $ref_data[$category];
                        //echo "<pre>"; print_r($ref_data_category );
                        //Badminton Categories
                        if ($f1==1 && $ref_data_category['cat']=='Team Event Open to all ranks GO') {
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                            $f1=0;
                        }else if ( $f2==1 && $ref_data_category['cat']=='Open Category – Open to all ranks GO') {
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                            $f2=0;
                        }else if ( $f3==1 &&  $ref_data_category['cat']=='Veteran Category Only 45+Open to all ranks GO') {
                            
                        $f3=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f4==1 && $ref_data_category['cat']=='Gazetted Officers only – Open Category') {
                            
                            $f4=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f5==1 && $ref_data_category['cat']=='Gazetted Officers only – Veteran Category 45+') {
                            
                            $f5=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f6==1 && $ref_data_category['cat']=='Team Event Open to all ranks NGO') {
                            
                        $f6=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f7==1 && $ref_data_category['cat']== 'Open Category – Open to all ranks NGO') {
                            
                        $f7=0;
                        
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f8==1 && $ref_data_category['cat']=='Veteran Category Only 45+Open to all ranks NGO') {
                            
                            $f8=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f9==1 && $ref_data_category['cat']=='Open Category Women GO – Open to all ranks') {
                            
                            $f9=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f10==1 && $ref_data_category['cat']=='Veteran Category Women GO Only 45+Open to all ranks') {
                            
                            $f10=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f11==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Open Category') {
                            
                            $f11=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f12==1 && $ref_data_category['cat']=='Open Category Women NGO – Open to all ranks') {
                            
                            $f12=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f13==1 && $ref_data_category['cat']=='Veteran Category Women NGO Only 45+Open to all ranks') {
                            
                            $f13=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f14==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Veteran Category 45+') {
                            
                            $f14=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }
                        else if ( $f15==1 &&  $ref_data_category['cat']=='Veteran Category Only 50+Open to all ranks GO') {

                            /*** New categories Added from 2022 event ***/
                            
                            $f15=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';

                        }else if ($f16==1 && $ref_data_category['cat']=='Veteran Category Only 50+Open to all ranks NGO') {
                            
                            $f16=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f17==1 && $ref_data_category['cat']=='Gazetted Officers only – Veteran Category 50+') {
                            
                            $f17=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';

                        }else if ($f18==1 && $ref_data_category['cat']=='Veteran Category Women GO Only 50+Open to all ranks') {
                            
                            $f18=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f19==1 && $ref_data_category['cat']=='Veteran Category Women NGO Only 50+Open to all ranks') {
                            
                            $f19=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        
                        }else if ($f20==1 && $ref_data_category['cat']=='Gazetted Officers Women GO only – Veteran Category 50+') {
                            
                            $f20=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }

                        // For Table Tennis

                        else if ($f21==1 && $ref_data_category['cat']=='GO Team Event Open to all ranks') {
                            
                            $f21=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f22==1 && $ref_data_category['cat']=='GO Open Category – Open to all ranks') {
                            
                            $f22=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f23==1 && $ref_data_category['cat']=='GO Veteran Category Only 40+ to 50 Open to all ranks') {
                            
                            $f23=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f24==1 && $ref_data_category['cat']=='GO Veteran Category Only 50+Open to all ranks') {
                            
                            $f24=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f25==1 && $ref_data_category['cat']=='only Gazetted Officers – Open Category') {
                            
                            $f25=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f26==1 && $ref_data_category['cat']=='only Gazetted Officers – Veteran Category 40+ to 50') {
                            
                            $f26=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f27==1 && $ref_data_category['cat']=='only Gazetted Officers – Veteran Category 50+') {
                            
                            $f27=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f28==1 && $ref_data_category['cat']=='NGO Team Event Open to all ranks') {
                            
                            $f28=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f29==1 && $ref_data_category['cat']=='NGO Open Category – Open to all ranks') {
                            
                            $f29=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f30==1 && $ref_data_category['cat']=='NGO Veteran Category Only 40+ to 50 Open to all ranks') {
                            
                            $f30=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f31==1 && $ref_data_category['cat']=='NGO Veteran Category Only 50+Open to all ranks') {
                            
                            $f31=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f32==1 && $ref_data_category['cat']=='GO Open Category Women – Open to all ranks') {
                            
                            $f32=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f33==1 && $ref_data_category['cat']=='GO Veteran Category Women Only 40+ to 50 Open to all ranks') {
                            
                            $f33=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f34==1 && $ref_data_category['cat']=='GO Veteran Category Women Only 50+Open to all ranks') {
                            
                            $f34=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f35==1 && $ref_data_category['cat']=='only Gazetted Officers Women GO – Open Category') {
                            
                            $f35=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f36==1 && $ref_data_category['cat']=='only Gazetted Officers Women GO – Veteran Category 40+ to 50') {
                            
                            $f36=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f37==1 && $ref_data_category['cat']=='only Gazetted Officers Women GO – Veteran Category 50+') {
                            
                            $f37=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f38==1 && $ref_data_category['cat']=='NGO Open Category Women – Open to all ranks') {
                            
                            $f38=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f39==1 && $ref_data_category['cat']=='Only Veteran Category Women NGO 40+ to 50 Open to all ranks') {
                            
                            $f39=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }else if ($f40==1 && $ref_data_category['cat']=='Only Veteran Category Women NGO 50+Open to all ranks') {
                            
                            $f40=0;
                            $new_text .= '(<b><u>'.$ref_data_category['showtxt'].'</b></u>)<br>';
                        }


                        if ($ref_data_category['t2'])
                        {
                            $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                        }
                        else
                        {
                            $new_text .= ''.$ref_data_category['t'].',';
                        }
                          //  echo $new_text."<br>";
                    }

                }
                if (!empty($common_val)) {
                    $new_text .="<b> ]</b><br>";
                }

          //  }

        }

        return array('name_of_tournament' => $new_text,'sports' => $sports_list_arr);
    }
}
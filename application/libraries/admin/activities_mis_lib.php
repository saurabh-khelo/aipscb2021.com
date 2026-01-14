<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Activities_mis_lib {
    private $date_YmdHis = 'Y-m-d H:i:s';

    /**
     * Codeigniter object
     * @var object
     */
    private $ci;

    function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->database();
        $this->ci->load->helper('cluster_sports');
    }

    function selected_tounament_text_in_event()
    {
        $params = func_get_args();

        $method_name = 'selected_tounament_text_in_event_'.$params[0];
        if($params[0]==20){

            return $this->selected_tounament_text_in_event_20($params[0],$params[1],$params[2],$params[3]);

        }else{
            if (method_exists($this, $method_name))
            {
                return call_user_func_array(array($this, $method_name), $params);
            }
            else
            {
                return '';
            }
        }

        
    }

    function selected_tounament_text_in_event_5($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_5('type_1');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                $ref_data_category = $ref_data[$category];

                if ($new_text == '')
                {
                    $new_text = $ref_data_category['s_t'];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data_category['s_t'];
                }

                if ($ref_data_category['t2'])
                {
                    $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {
                    $new_text .= ' ('.$ref_data_category['t'].')';
                }
            }
        }

        if (in_array('kabaddi_cls_w18',$added_text))
        {
            if ($new_text == '')
            {
                $new_text .= 'Kabaddi';
            }
            else
            {
                $new_text .= '<br> Kabaddi';
            }
        }

        return $new_text;
    }

    function selected_tounament_text_in_event_6($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_6('type_1');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                if ($new_text == '')
                {
                    $new_text = $ref_data[$category];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data[$category];
                }
            }
        }

        return $new_text;
    }

    function selected_tounament_text_in_event_7($event_id,$text)
    {
        $text = (string) $text;

        $list = csh_event_7('type_0');
        $list_swimming = $list['swimming']['data'];
        $list_diving = $list['diving']['data'];

        $added_tournament = explode('|', $text);
        $names = array();

        foreach ($added_tournament as $tournament)
        {
            if (array_key_exists($tournament,$list_swimming))
            {
                $names[] = 'Swimming ' . $list_swimming[$tournament];
            }

            if (array_key_exists($tournament,$list_diving))
            {
                $names[] = $list_diving[$tournament];
            }
        }

        if (in_array('cross_country_cls_aq18',$added_tournament))
        {
            $names[] = 'Cross Country';
        }

        if (in_array('water_polo_cls_aq18',$added_tournament))
        {
            $names[] = 'Water Polo';
        }

        $name = implode('<br>', $names);

        return $name;
    }

    function selected_tounament_text_in_event_8($event_id,$text)
    {
        $text = (string) $text;

        $added_tournament = explode('|', $text);
        $names = array();

        if (in_array('volleyball_cls_vb18',$added_tournament))
        {
            $names[] = 'Volleyball';
        }

        if (in_array('basketball_cls_vb18',$added_tournament))
        {
            $names[] = 'Basketball';
        }

        if (in_array('handball_cls_vb18',$added_tournament))
        {
            $names[] = 'Handball';
        }

        $list = csh_event_8('type_0');
        $list_yoga_men = $list['yoga']['data']['Men'];
        $list_yoga_women = $list['yoga']['data']['Women'];

        foreach ($added_tournament as $tournament)
        {
            if (array_key_exists($tournament,$list_yoga_men))
            {
                $names[] = 'Yoga ' . $list_yoga_men[$tournament];
            }
            if (array_key_exists($tournament,$list_yoga_women))
            {
                $names[] = 'Yoga ' . $list_yoga_women[$tournament];
            }
        }

        $name = implode('<br>', $names);

        return $name;
    }

    function selected_tounament_text_in_event_19($event_id,$text,$case=false)
    {
        $text = (string) $text;

        $added_tournament = explode('|', $text);
        $names = array();
        $name_str = '';

        $list = csh_event_19('type_1');

        if ($case == 'case1')
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $names[] = $list[$tournament]['t'];
                }
            }

            $name_str = implode('<br>', $names);
        }
        else if ($case == 'case2')
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $details = $list[$tournament];

                    if ($details['title'])
                    {
                        $key = $details['da'] . ' (' . $details['title'] . ')';
                    }
                    else
                    {
                        $key = $details['da'];
                    }

                    $key_word = '<span class="item_event">'.str_replace(' ', '&nbsp;', $key).'</span>';

                    $names[$key_word][] = '<span class="item_sub_event">'.$details['t'].'</span>';
                }
            }

            foreach ($names as $type => $data)
            {
                if ($name_str == '')
                {
                    $name_str = '<span class="item_event_box">';
                    $name_str .= $type;
                    $name_str .= implode('', $data);
                    $name_str .= '</span>';
                }
                else
                {
                    $name_str .= '<span class="item_event_box">';
                    $name_str .= $type;
                    $name_str .= implode('', $data);
                    $name_str .= '</span>';
                }
            }
        }
        else
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $details = $list[$tournament];

                    if ($details['title'])
                    {
                        $key = $details['da'] . ' (' . $details['title'] . ')';
                    }
                    else
                    {
                        $key = $details['da'];
                    }

                    $key_word = str_replace(' ', '&nbsp;', $key);

                    $names[$key_word][] = '- '.$details['t'];
                }
            }

            foreach ($names as $type => $data)
            {
                if ($name_str == '')
                {
                    $name_str = $type;
                    $name_str .= '<br>';
                    $name_str .= implode('<br>', $data);
                }
                else
                {
                    $name_str .= '<br>';
                    $name_str .= $type;
                    $name_str .= '<br>';
                    $name_str .= implode('<br>', $data);
                }
            }
        }

        return $name_str;
    }
    function selected_tounament_text_in_event_25($event_id,$text)
    {
        
        $ref_data = csh_event_25('type_1');
        $added_text = explode('|', $text);
        $new_text = '';
        $f1=1;
        $count=0;
        foreach ($added_text as $category)
        { 
            if (array_key_exists($category, $ref_data))
            {
                
                $ref_data_category = $ref_data[$category];

                if($ref_data_category['s_t']=='Gymnastics'){ 
                    $count++;
                }
            }
        } 
        $x=0;
        foreach ($added_text as $category)
        {
            
            if (array_key_exists($category, $ref_data))
            {   
                $ref_data_category = $ref_data[$category];
                if($ref_data_category['s_t']=='Gymnastics'){           
                    $x++;     
                    if ($f1==1 && $ref_data_category['s_t']=='Gymnastics') {
                        $new_text .= '<br>Gymnastics(';                  
                        $f1=0;
                    }
                    if ($ref_data_category['t2'])
                    {
                        $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                    }
                    else
                    {    

                        if($count==$x)
                        {
                            $new_text .= ''.$ref_data_category['t'].')';
                        }else{
                            $new_text .= ''.$ref_data_category['t'].', ';
                        }

                    }

                }else{
                    $ref_data_category = $ref_data[$category];

                    if ($new_text == '')
                    {
                        $new_text = $ref_data_category['s_t'];
                    }
                    else
                    {
                        $new_text .= '<br>'.$ref_data_category['s_t'];
                    }

                    if ($ref_data_category['t2'])
                    {
                        $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                    }
                    else
                    {
                        $new_text .= ' ('.$ref_data_category['t'].')';
                    }
                }



            }
            
        }

       

        return $new_text;
    }
    function selected_tounament_text_in_event_26($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_5('type_1');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                $ref_data_category = $ref_data[$category];

                if ($new_text == '')
                {
                    $new_text = $ref_data_category['s_t'];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data_category['s_t'];
                }

                if ($ref_data_category['t2'])
                {
                    $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {
                    $new_text .= ' ('.$ref_data_category['t'].')';
                }
            }
        }

        if (in_array('kabaddi_cls_w18',$added_text))
        {
            if ($new_text == '')
            {
                $new_text .= 'Kabaddi';
            }
            else
            {
                $new_text .= '<br> Kabaddi';
            }
        }

        return $new_text;
    }

    function selected_tounament_text_in_event_27($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_27('type_3');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                $ref_data_category = $ref_data[$category];

                if ($new_text == '')
                {
                    $new_text = $ref_data_category['s_t'];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data_category['s_t'];
                }

                if ($ref_data_category['t2'])
                {
                    $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {
                    $new_text .= ' ('.$ref_data_category['t'].')';
                }
            }
        }

       

        return $new_text;
    }

    function selected_tounament_text_in_event_35($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_35('type_3');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                $ref_data_category = $ref_data[$category];

                if ($new_text == '')
                {
                    $new_text = $ref_data_category['s_t'];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data_category['s_t'];
                }

                if ($ref_data_category['t2'])
                {
                    $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {
                    $new_text .= ' ('.$ref_data_category['t'].')';
                }
            }
        }

       

        return $new_text;
    }
  
    function selected_tounament_text_in_event_20($event_id,$text,$gender,$designation)
    {

        $added_text = explode('|', $text);
        $ref_data = csh_event_20('type_0');
        $new_text = '';
        $i=0;
        $a='';
        $f1=1;$f2=1;$f3=1;$f4=1;$f5=1;$f6=1;$f7=1;$f8=1;
        $f9=1;$f10=1;$f11=1;$f12=1;$f13=1;$f14=1;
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

    function selected_tounament_text_in_event_37($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_6('type_1');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                if ($new_text == '')
                {
                    $new_text = $ref_data[$category];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data[$category];
                }
            }
        }

        return $new_text;
    }

    function selected_tounament_text_in_event_30($event_id,$text)
    {
        $text = (string) $text;

        $added_tournament = explode('|', $text);
        $names = array();

        if (in_array('volleyball_cls_vb19',$added_tournament))
        {
            $names[] = 'Volleyball';
        }

        if (in_array('basketball_cls_vb19',$added_tournament))
        {
            $names[] = 'Basketball';
        }

        if (in_array('handball_cls_vb19',$added_tournament))
        {
            $names[] = 'Handball';
        }

        $list = csh_event_30('type_0');
        $list_yoga_men = $list['yoga']['data']['Men'];
        $list_yoga_women = $list['yoga']['data']['Women'];

        foreach ($added_tournament as $tournament)
        {
            if (array_key_exists($tournament,$list_yoga_men))
            {
                $names[] = 'Yoga ' . $list_yoga_men[$tournament];
            }
            if (array_key_exists($tournament,$list_yoga_women))
            {
                $names[] = 'Yoga ' . $list_yoga_women[$tournament];
            }
        }

        $name = implode('<br>', $names);

        return $name;
    }
    function selected_tounament_text_in_event_34($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_34('type_3');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                $ref_data_category = $ref_data[$category];

                if ($new_text == '')
                {
                    $new_text = $ref_data_category['s_t'];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data_category['s_t'];
                }

                if ($ref_data_category['t2'])
                {
                    $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {
                    $new_text .= ' ('.$ref_data_category['t'].')';
                }
            }
        }

    

        return $new_text;
    }

    function selected_tounament_text_in_event_22($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_22('type_1');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                $ref_data_category = $ref_data[$category];

                if ($new_text == '')
                {
                    $new_text = $ref_data_category['s_t'];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data_category['s_t'];
                }

                if ($ref_data_category['t2'])
                {
                    $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {
                    $new_text .= ' ('.$ref_data_category['t'].')';
                }
            }
        }

       

        return $new_text;
    }
    function selected_tounament_text_in_event_23($event_id,$text)
    {
        $text = (string) $text;

        $ref_data = csh_event_23('type_1');

        $added_text = explode('|', $text);

        $new_text = '';

        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                $ref_data_category = $ref_data[$category];

                if ($new_text == '')
                {
                    $new_text = $ref_data_category['s_t'];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data_category['s_t'];
                }

                if ($ref_data_category['t2'])
                {
                    $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {
                    $new_text .= ' ('.$ref_data_category['t'].')';
                }
            }
        }

        // if (in_array('kabaddi_cls_w18',$added_text))
        // {
        //     if ($new_text == '')
        //     {
        //         $new_text .= 'Kabaddi';
        //     }
        //     else
        //     {
        //         $new_text .= '<br> Kabaddi';
        //     }
        // }

        return $new_text;
    }

    function selected_tounament_text_in_event_33($event_id,$text,$case=false)
    {
        $text = (string) $text;

        $added_tournament = explode('|', $text);
        $names = array();
        $name_str = '';

        $list = csh_event_33('type_1');

        if ($case == 'case1')
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $names[] = $list[$tournament]['t'];
                }
            }

            $name_str = implode('<br>', $names);
        }
        else if ($case == 'case2')
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $details = $list[$tournament];

                    if ($details['title'])
                    {
                        $key = $details['da'] . ' (' . $details['title'] . ')';
                    }
                    else
                    {
                        $key = $details['da'];
                    }

                    $key_word = '<span class="item_event">'.str_replace(' ', '&nbsp;', $key).'</span>';

                    $names[$key_word][] = '<span class="item_sub_event">'.$details['t'].'</span>';
                }
            }

            foreach ($names as $type => $data)
            {
                if ($name_str == '')
                {
                    $name_str = '<span class="item_event_box">';
                    $name_str .= $type;
                    $name_str .= implode('', $data);
                    $name_str .= '</span>';
                }
                else
                {
                    $name_str .= '<span class="item_event_box">';
                    $name_str .= $type;
                    $name_str .= implode('', $data);
                    $name_str .= '</span>';
                }
            }
        }
        else
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $details = $list[$tournament];

                    if ($details['title'])
                    {
                        $key = $details['da'] . ' (' . $details['title'] . ')';
                    }
                    else
                    {
                        $key = $details['da'];
                    }

                    $key_word = str_replace(' ', '&nbsp;', $key);

                    $names[$key_word][] = '- '.$details['t'];
                }
            }

            foreach ($names as $type => $data)
            {
                if ($name_str == '')
                {
                    $name_str = $type;
                    $name_str .= '<br>';
                    $name_str .= implode('<br>', $data);
                }
                else
                {
                    $name_str .= '<br>';
                    $name_str .= $type;
                    $name_str .= '<br>';
                    $name_str .= implode('<br>', $data);
                }
            }
        }

        return $name_str;
    }
    /*** Get Tournament text in dynamic badminton event **/
    function selected_tounament_text_in_badminton_event($event_id,$text,$gender,$designation)
    {
        $dynamic_sports_list = get_sport_list_by_EventId($event_id);
        $added_text = explode('|', $text);
        $this->ci =& get_instance();
        if(!empty($dynamic_sports_list)){
            $new_text = '';
            $ref_data = get_type_1_sport_categories_list_by_EventId($event_id);

            foreach($dynamic_sports_list as $sport_details){
                $this->ci->config->load("sports/".$sport_details->sport_db_name);
                $get_badminton_category = $this->ci->config->item($sport_details->sport_db_name);
             
                $get_sport_type = get_single_sport_type_details($event_id,$sport_details->sport_db_name);
                $ref_data = $get_badminton_category[$get_sport_type->sport_type]['type_1'];
            
                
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
    /** generic functions start from here **/

    function selected_tounament_text_in_generic_event($event_id,$tournament_name)
    { 
        $dynamic_sports_list = get_sport_list_by_EventId($event_id);
        $entry_form_template = get_entry_form_template_by_event_id($event_id);
        $sports_list = array();
        $team_sports_list = array();
        if(!empty($dynamic_sports_list)){
            $this->ci =& get_instance();
            foreach($dynamic_sports_list as $sport_details){

                $sport_db_name = $sport_details->sport_db_name;
                if($sport_db_name=="track" || $sport_db_name=="field"){ $sport_db_name = "athletics";} else if($sport_db_name=="gymnastics"){$sport_db_name="gymnasium";}else if($sport_db_name=="foil" || $sport_db_name=="epee" || $sport_db_name=="sabre"){$sport_db_name="fencing";}else if($sport_db_name=="kumite" || $sport_db_name=="kata"){ $sport_db_name = "karate";}

                $this->ci->config->load("sports/".$sport_db_name);
                /** Manage shooting aipdm **/
                if($sport_db_name=="pistol_shooting" && $entry_form_template=="shooting_aipdm_cluster"){

                    $get_sport_category = $this->ci->config->item("pistol_shooting_aipdm");
                } else {
                    /***End Manage shooting aipdm **/
                    $get_sport_category = $this->ci->config->item($sport_db_name);
                }
                if(count($get_sport_category[$sport_details->sport_type]['type_1'])>0)
                {
                    $get_single_sport_cat_array = $get_sport_category[$sport_details->sport_type]['type_1'];
                    
                    foreach($get_single_sport_cat_array as $cat_slug => $cat_value){
                            /*** manage team sports sports **/
                            if($cat_slug=="cluster_".$sport_db_name."_m" || $cat_slug=="cluster_".$sport_db_name."_w"){
                                $cat_slug = 'cluster_'.$sport_db_name.'_'.$event_id;
                                $team_sports_list[$cat_slug] =  $cat_value['s_t'];

                            }else if($sport_db_name=="band" || $sport_db_name=="archery" || $sport_db_name=="golf" || $sport_db_name=="golf"){

                                /*** Manage Band, Golf, Archery Sports Category ***/
                                $pattern = '/_m|_w/i';
                                $cat_slug = preg_replace($pattern,'',$cat_slug);
                                $team_sports_list[$cat_slug] =  $cat_value['s_t'];

                            } else {

                                $sports_list[$cat_slug] =  $cat_value;
                            }
                            
                    }

                }

            }

        }

        $added_tournament = explode('|', $tournament_name);
        $name_of_tournament = '';
        foreach ($added_tournament as $tournament)
        {
            if (array_key_exists($tournament,$sports_list))
            {
                $tm_data = $sports_list[$tournament];

                if ($name_of_tournament == '')
                {
                    $name_of_tournament .= $tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                    }
                    else
                    {
                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                    }
                }
                else
                {
                    $name_of_tournament .= '<br>'.$tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                    }
                    else
                    {
                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                    }
                }

            } else if(array_key_exists($tournament,$team_sports_list)){

                if ($name_of_tournament == '')
                {
                    $name_of_tournament .= $team_sports_list[$tournament];
                }
                else
                {
                    $name_of_tournament .= '<br>'.$team_sports_list[$tournament];
                }

            }
          
        }

        return $name_of_tournament;
    }

    /*** Get Tournament text in Duty Meet Event ***/
    function selected_tounament_text_in_duty_meet_event($event_id,$text,$case=false)
    {
        $text = (string) $text;

        $added_tournament = explode('|', $text);
        $names = array();
        $name_str = '';

        $list = duty_meet_event_categories_list('type_1');

        if ($case == 'case1')
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $names[] = $list[$tournament]['t'];
                }
            }

            $name_str = implode('<br>', $names);
        }
        else if ($case == 'case2')
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $details = $list[$tournament];

                    if ($details['title'])
                    {
                        $key = $details['da'] . ' (' . $details['title'] . ')';
                    }
                    else
                    {
                        $key = $details['da'];
                    }

                    $key_word = '<span class="item_event">'.str_replace(' ', '&nbsp;', $key).'</span>';

                    $names[$key_word][] = '<span class="item_sub_event">'.$details['t'].'</span>';
                }
            }

            foreach ($names as $type => $data)
            {
                if ($name_str == '')
                {
                    $name_str = '<span class="item_event_box">';
                    $name_str .= $type;
                    $name_str .= implode('', $data);
                    $name_str .= '</span>';
                }
                else
                {
                    $name_str .= '<span class="item_event_box">';
                    $name_str .= $type;
                    $name_str .= implode('', $data);
                    $name_str .= '</span>';
                }
            }
        }
        else
        {
            foreach ($added_tournament as $tournament)
            {
                if (array_key_exists($tournament,$list))
                {
                    $details = $list[$tournament];

                    if ($details['title'])
                    {
                        $key = $details['da'] . ' (' . $details['title'] . ')';
                    }
                    else
                    {
                        $key = $details['da'];
                    }

                    $key_word = str_replace(' ', '&nbsp;', $key);

                    $names[$key_word][] = '- '.$details['t'];
                }
            }

            foreach ($names as $type => $data)
            {
                if ($name_str == '')
                {
                    $name_str = $type;
                    $name_str .= '<br>';
                    $name_str .= implode('<br>', $data);
                }
                else
                {
                    $name_str .= '<br>';
                    $name_str .= $type;
                    $name_str .= '<br>';
                    $name_str .= implode('<br>', $data);
                }
            }
        }

        return $name_str;
    }

    /** not in used **/
    function old_selected_tounament_text_in_generic_event($event_id,$text)
    {   
        $text = (string) $text;
        //$ref_data = csh_event_25('type_1');
        $ref_data = get_type_1_sport_categories_list_by_EventId($event_id);
        $added_text = explode('|', $text);
        $new_text = '';
        foreach ($added_text as $category)
        {
            if (array_key_exists($category, $ref_data))
            {
                $ref_data_category = $ref_data[$category];

                if ($new_text == '')
                {
                    $new_text = $ref_data_category['s_t'];
                }
                else
                {
                    $new_text .= '<br>'.$ref_data_category['s_t'];
                }

                if ($ref_data_category['t2'])
                {
                    $new_text .= ' ('.$ref_data_category['t2'].' - '.$ref_data_category['t'].')';
                }
                else
                {
                    $new_text .= ' ('.$ref_data_category['t'].')';
                }
            }
        }

        return $new_text;
    }

    /** Equestrian Event Generic Functions **/
    function selected_tounament_text_in_equestrian_event($event_id,$tournament_name)
    {  
        $dynamic_category_list = equestrian_event_categories_list('type_1');
        $entry_form_template = get_entry_form_template_by_event_id($event_id);
        $sports_list = array();
        $team_sports_list = array();
        $categories_arr = array();
        if(!empty($dynamic_category_list)){
            
            foreach($dynamic_category_list as $cat_key => $category_name){ 
                   
                $categories_arr[$cat_key] =  $category_name;   
            }

        }

        $added_tournament = explode('|', $tournament_name);
        $name_of_tournament = '';
        foreach ($added_tournament as $tournament)
        {
            if (array_key_exists($tournament,$categories_arr))
            {
                $tm_data = $categories_arr[$tournament];

                if ($name_of_tournament == '')
                {
                    $name_of_tournament .= $tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                    }
                    else
                    {
                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                    }
                }
                else
                {
                    $name_of_tournament .= '<br>'.$tm_data['s_t'];
                    if ($tm_data['t2'])
                    {
                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                    }
                    else
                    {
                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                    }
                }

            }
        }

        return $name_of_tournament;
    }
  
}

/* filename : activities_mis_lib */
/* filepath : ./libraries/admin/activities_mis_lib.php */

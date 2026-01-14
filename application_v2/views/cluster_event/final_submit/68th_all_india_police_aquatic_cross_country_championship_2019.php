<style>
/*
- FONT_SIZE - PX
-- MAIN HEADING - 14
-- TABLE HEAD - 13
-- TABLE CELL - 13
-- CERTIFIED THAT - 13
-- ALL OTHER TEXT - 13
*/
.box_first,
.box_head_blocks,
.box_heading,
.box_tables,
.box_tables_text_only,
.box_tables_table_only{
    width:100%;
}
.box_heading{

}
.box_heading_text_only{
    color:black;
    display:block;
    font:bold 14px Georgia,Times,Times New Roman,serif;
    line-height:20px;
    margin:5px 0px 0px 0px;
    text-align:center;
    text-decoration:underline;
    text-transform:uppercase
}
.box_tables{
    margin-top:20px;
    margin-bottom:20px;
}
.box_tables_text_only{
    margin-top:10px;
    margin-bottom:10px;
    font-size: 13px;
}
.box_tables_table_only{

}
.box_tables_table_only table{
    width:100;
    border:1px solid black;
    margin-top:20px;
    margin-bottom:20px;
}
.box_tables_table_only table th{
    border:1px solid black;
    font-size: 13px;
}
.box_tables_table_only table td{
    border:1px solid black;
    font-size: 13px;
}
.box_tables_table_only table.tdp5 th{
    padding: 5px;
    font-size: 13px;
}
.box_tables_table_only table.tdp5 td{
    padding: 5px;
    font-size: 13px;
}
.box_signature{
    text-align:right;
    font-weight:bold;
}
.certified_that{
    color:black;
    display:block;
    font:bold 10px Georgia,Times,Times New Roman,serif;
    line-height:20px;
    margin:5px 0px 0px 0px;
    text-align:left;
}
table.eform td{
    font-size:13px;
}
@page chapter_portrait {
    size: portrait;
}
@page chapter_landscape {
    size: landscape;
}
.page_orientation_portrait {
    page: chapter_portrait;
}
.page_orientation_landscape {
    page: chapter_landscape;
}
</style>
<div class="box_first">

    <!-- Entry Form (Swimming Male) -->

    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> ENTRY FORM FOR MEN
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Swimming
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?>
                        </td> 
                    </tr>                  
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Name of the team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $team_captain_details; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the team Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $swimming_coach_details; ?>
                        </td>
                    </tr>
                    
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Event</th>
                        <th colspan="3">Rank & Name of the Competitor</th>
                        <th>Reserve</th>
                    </tr>
                    <?php
                    if ($count_sw_m > 0)
                    {
                        $i=0;
                        $count=0;
                        $flag=0;
                        $reserveFlag='';
                        $showFlag=0;
                        $slnoReserve=0;
                        foreach ($swimming_ref_data_m as $sw_ref_k => $sw_ref_v)
                        {
                            $count++;                              
                            $start=strpos($sw_ref_k,"reserve");

                            $reserveFlag=substr($sw_ref_k,$start,7);
                            if($reserveFlag=='reserve' && $flag==0){
                                $flag=1;
                            }  
                            if (array_key_exists($sw_ref_k,$bulk_players_sw_m))
                            {
                                foreach ($bulk_players_sw_m[$sw_ref_k]['data'] as $srno1 => $player1)
                                {
                                    if ($srno1 == 0)
                                    {
                                        if($flag==1 && $showFlag==0){
                                          $showFlag=1;
                                            echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                        }
                                        echo '<tr class="elder">';
                                        if($reserveFlag=='reserve'){
                                         echo '<td rowspan="'.($bulk_players_sw_m[$sw_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                        }else{
                                          echo '<td rowspan="'.($bulk_players_sw_m[$sw_ref_k]['count']).'">'.(++$i).'.</td>';  
                                        }
                                       
                                        echo '<td rowspan="'.($bulk_players_sw_m[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                        echo '<td>'.(++$srno1).'.</td>';
                                        echo '<td>'.($player1->player_rank).'</td>';                                        
                                        if($reserveFlag=='reserve'){
                                           echo '<td>'.($player1->player_name).'</td>';
                                        }else{
                                            echo '<td>'.($player1->player_name).'</td>';
                                        }
                                        echo '<td rowspan="'.($bulk_players_sw_m[$sw_ref_k]['count']).'"></td>';
                                        echo '</tr>';
                                    }
                                    else
                                    {
                                        echo '<tr class="younger">';
                                        echo '<td>'.(++$srno1).'.</td>';
                                        echo '<td>'.($player1->player_rank).'</td>';
                                        echo '<td>'.($player1->player_name).'</td>';
                                        echo '</tr>';
                                    }
                                }
                            }
                            else
                            {
                                if($count<21){
                                    echo '<tr>';
                                    echo '<td>'.(++$i).'.</td>';
                                    echo '<td>'.($sw_ref_v).'</td>';
                                    echo '<td colspan="3"></td>';
                                    echo '<td></td>';
                                    echo '</tr>';
                                }
                            }
                        }
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="6">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_sw_m > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department/CAPF. <br>
                       
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Swimming FeMale) -->
    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> ENTRY FORM FOR WOMEN
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Swimming
                        </td>
                    </tr>
                    <tr>
                         <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?>
                         </td>
                    </tr>                   
                     <tr>
                         <td align="left" style="font-weight:bold;">4. Name of the team Captain</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $team_captain_details; ?>
                         </td>
                     </tr>
                     <tr>
                         <td align="left" style="font-weight:bold;">5. Name of the team Coach</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $swimming_coach_details_women; ?>
                         </td>
                     </tr>
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Event</th>
                        <th colspan="3">Rank & Name of the Competitor</th>
                        <th>Reserve</th>
                    </tr>
                    <?php
                    if ($count_sw_f > 0)
                    {
                        $i=0;
                        $count=0;
                        $flag=0;
                        $reserveFlag='';
                        $showFlag=0;
                        $slnoReserve=0;
                        foreach ($swimming_ref_data_f as $sw_ref_k => $sw_ref_v)
                        {
                            $count++;                              
                            $start=strpos($sw_ref_k,"reserve");
                            $reserveFlag=substr($sw_ref_k,$start,7);
                            if($reserveFlag=='reserve' && $flag==0){
                                $flag=1;
                            }
                            if (array_key_exists($sw_ref_k,$bulk_players_sw_f))
                            {
                                foreach ($bulk_players_sw_f[$sw_ref_k]['data'] as $srno1 => $player1)
                                {
                                    if ($srno1 == 0)
                                    {
                                        if($flag==1 && $showFlag==0){
                                          $showFlag=1;
                                            echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                        }
                                        echo '<tr class="elder">';
                                        if($reserveFlag=='reserve'){
                                         echo '<td rowspan="'.($bulk_players_sw_f[$sw_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                        }else{
                                          echo '<td rowspan="'.($bulk_players_sw_f[$sw_ref_k]['count']).'">'.(++$i).'.</td>';  
                                        }
                                       
                                        echo '<td rowspan="'.($bulk_players_sw_f[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                        echo '<td>'.(++$srno1).'.</td>';
                                        echo '<td>'.($player1->player_rank).'</td>';
                                        if($reserveFlag=='reserve'){
                                           echo '<td>'.($player1->player_name).'</td>';
                                        }else{
                                            echo '<td>'.($player1->player_name).'</td>';
                                        }
                                        echo '<td rowspan="'.($bulk_players_sw_f[$sw_ref_k]['count']).'"></td>';
                                        echo '</tr>';
                                    }
                                    else
                                    {
                                        echo '<tr class="younger">';
                                        echo '<td>'.(++$srno1).'.</td>';
                                        echo '<td>'.($player1->player_rank).'</td>';
                                        echo '<td>'.($player1->player_name).'</td>';
                                        echo '</tr>';
                                    }
                                }
                            }
                            else
                            {
                                if($count<21){
                                    echo '<tr>';
                                    echo '<td>'.(++$i).'.</td>';
                                    echo '<td>'.($sw_ref_v).'</td>';
                                    echo '<td colspan="3"></td>';
                                    echo '<td></td>';
                                    echo '</tr>';
                                }
                            }
                        }
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="6">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_sw_f > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department/CAPF. <br>
                        
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Diving Male) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> ENTRY FORM FOR MEN
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Diving
                        </td>
                    </tr>
                    <tr>
                         <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?>
                         </td>
                     </tr>                   
                     <tr>
                         <td align="left" style="font-weight:bold;">4. Name of the team Captain</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $team_captain_details; ?>
                         </td>
                     </tr>
                     <tr>
                         <td align="left" style="font-weight:bold;">5. Name of the team Coach</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $diving_coach_details; ?>
                         </td>
                     </tr>
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Event</th>
                        <th colspan="3">Rank & Name of the Competitor</th>
                        <th>Reserve</th>
                    </tr>
                    <?php
                    if ($count_dv_m > 0)
                    {
                        $j=0;
                        $count=0;
                        $flag=0;
                        $reserveFlag='';
                        $showFlag=0;
                        $slnoReserve=0;
                        foreach ($diving_ref_data_m as $dv_ref_k => $dv_ref_v)
                        {
                            $count++;                              
                            $start=strpos($dv_ref_k,"reserve");
                            $reserveFlag=substr($dv_ref_k,$start,7);
                            if($reserveFlag=='reserve' && $flag==0){
                                $flag=1;
                            }
                            if (array_key_exists($dv_ref_k,$bulk_players_dv_m))
                            {
                                foreach ($bulk_players_dv_m[$dv_ref_k]['data'] as $srno2 => $player2)
                                {
                                    if ($srno2 == 0)
                                    {
                                        if($flag==1 && $showFlag==0){
                                          $showFlag=1;
                                            echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                        }
                                        echo '<tr class="elder">';
                                       if($reserveFlag=='reserve'){
                                        echo '<td rowspan="'.($bulk_players_dv_m[$dv_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                       }else{
                                         echo '<td rowspan="'.($bulk_players_dv_m[$dv_ref_k]['count']).'">'.(++$j).'.</td>';  
                                       }

                                        echo '<td rowspan="'.($bulk_players_dv_m[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                        echo '<td>'.(++$srno2).'.</td>';
                                        echo '<td>'.($player2->player_rank).'</td>';
                                        if($reserveFlag=='reserve'){
                                           echo '<td>'.($player2->player_name).'</td>';
                                        }else{
                                            echo '<td>'.($player2->player_name).'</td>';
                                        }
                                        echo '<td rowspan="'.($bulk_players_dv_m[$dv_ref_k]['count']).'"></td>';
                                        echo '</tr>';
                                    }
                                    else
                                    {
                                        echo '<tr class="younger">';
                                        echo '<td>'.(++$srno2).'.</td>';
                                        echo '<td>'.($player2->player_rank).'</td>';
                                        echo '<td>'.($player2->player_name).'</td>';
                                        echo '</tr>';
                                    }
                                }
                            }
                            else
                            {
                                if($count<4){
                                    echo '<tr>';
                                    echo '<td>'.(++$j).'.</td>';
                                    echo '<td>'.($dv_ref_v).'</td>';
                                    echo '<td colspan="3"></td>';
                                    echo '<td></td>';
                                    echo '</tr>';
                                }
                            }
                        }
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="6">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_dv_m > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department/CAPF. <br>
                       
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Diving FemMale) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> ENTRY FORM FOR WOMEN
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Diving
                        </td>
                    </tr>
                    <tr>
                         <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?>
                         </td> 
                    </tr>                  
                     <tr>
                         <td align="left" style="font-weight:bold;">4. Name of the team Captain</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $team_captain_details; ?>
                         </td>
                     </tr>
                     <tr>
                         <td align="left" style="font-weight:bold;">5. Name of the team Coach</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $diving_coach_details_women; ?>
                         </td>
                     </tr>
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Event</th>
                        <th colspan="3">Rank & Name of the Competitor</th>
                        <th>Remarks</th>
                    </tr>
                    <?php
                    if ($count_dv_f > 0)
                    {
                     $j=0;
                     $count=0;
                     $flag=0;
                     $reserveFlag='';
                     $showFlag=0;
                     $slnoReserve=0;
                     foreach ($diving_ref_data_f as $dv_ref_k => $dv_ref_v)
                     {
                         $count++;                              
                         $start=strpos($dv_ref_k,"reserve");
                         $reserveFlag=substr($dv_ref_k,$start,7);
                         if($reserveFlag=='reserve' && $flag==0){
                             $flag=1;
                         }
                         if (array_key_exists($dv_ref_k,$bulk_players_dv_f))
                         {
                             foreach ($bulk_players_dv_f[$dv_ref_k]['data'] as $srno2 => $player2)
                             {
                                 if ($srno2 == 0)
                                 {
                                     if($flag==1 && $showFlag==0){
                                       $showFlag=1;
                                       echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                   }
                                   echo '<tr class="elder">';
                                   if($reserveFlag=='reserve'){
                                    echo '<td rowspan="'.($bulk_players_dv_f[$dv_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                }else{
                                   echo '<td rowspan="'.($bulk_players_dv_f[$dv_ref_k]['count']).'">'.(++$j).'.</td>';  
                               }

                               echo '<td rowspan="'.($bulk_players_dv_f[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                               echo '<td>'.(++$srno2).'.</td>';
                               echo '<td>'.($player2->player_rank).'</td>';
                               if($reserveFlag=='reserve'){
                                  echo '<td>'.($player2->player_name).'</td>';
                              }else{
                                 echo '<td>'.($player2->player_name).'</td>';
                             }  

                             echo '<td rowspan="'.($bulk_players_dv_f[$dv_ref_k]['count']).'"></td>';
                             echo '</tr>';
                         }
                         else
                         {
                             echo '<tr class="younger">';
                             echo '<td>'.(++$srno2).'.</td>';
                             echo '<td>'.($player2->player_rank).'</td>';
                             echo '<td>'.($player2->player_name).'</td>';
                             echo '</tr>';
                         }
                     }
                 }
                 else
                 {
                     if($count<4){
                         echo '<tr>';
                         echo '<td>'.(++$j).'.</td>';
                         echo '<td>'.($dv_ref_v).'</td>';
                         echo '<td colspan="3"></td>';
                         echo '<td></td>';
                         echo '</tr>';
                     }
                 }
             }
         }
         else
         {
             ?>
             <tr>
                 <td colspan="6">N/A</td>
             </tr>
             <?php
         }
         ?>
                </table>
            </div>
        </div>
        <?php if ($count_dv_f > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department/CAPF. <br>
                       
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <!-- Entry Form (Cross Country - 10 Kms Male) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> ENTRY FORM FOR MEN
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Cross Country - 10 Kms
                        </td>
                    </tr>
                    <tr>
                         <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?>
                         </td> 
                     </tr>                  
                     <tr>
                         <td align="left" style="font-weight:bold;">4. Name of the team Captain</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $team_captain_details; ?>
                         </td>
                     </tr>
                     <tr>
                         <td align="left" style="font-weight:bold;">5. Name of the team Coach</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $cross_country_coach_details; ?>
                         </td>
                     </tr>
                </table>
            </div>
        </div>

        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Event</th>
                        <th colspan="4">Rank, Name & Force No. of the Competitor</th>
                        <th>Remarks</th>
                    </tr>
                   <?php
                   if ($count_cc_m > 0)
                   {
                     $j=0;
                     $count=0;
                     $flag=0;
                     $reserveFlag='';
                     $showFlag=0;
                     $slnoReserve=0;

                     foreach ($cross_country_ref_data_m as $cc_ref_k => $cc_ref_v)
                     {
                         $count++;                              
                         $start=strpos($cc_ref_k,"reserve");
                         $reserveFlag=substr($cc_ref_k,$start,7);
                         if($reserveFlag=='reserve' && $flag==0){
                             $flag=1;

                         }
                         if (array_key_exists($cc_ref_k,$bulk_players_cc_m))
                         {
                             foreach ($bulk_players_cc_m[$cc_ref_k]['data'] as $srno2 => $player2)
                             {
                                $data=json_decode($player2->extra_field_data);
                                $forceno='';
                                if(isset($data->forceno)){
                                    $forceno=$data->forceno;
                                }else{
                                    $forceno="-";
                                }
                                 if ($srno2 == 0)
                                 {
                                     if($flag==1 && $showFlag==0){
                                       $showFlag=1;
                                       echo '<tr><td colspan="7"><b>Rank, Name & Force No of the Reserved Competitor</b></td></tr>';
                                   }
                                   echo '<tr class="elder">';
                                   if($reserveFlag=='reserve'){
                                    echo '<td rowspan="'.($bulk_players_cc_m[$cc_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                }else{
                                   echo '<td rowspan="'.($bulk_players_cc_m[$cc_ref_k]['count']).'">'.(++$j).'.</td>';  
                               }

                               echo '<td rowspan="'.($bulk_players_cc_m[$cc_ref_k]['count']).'">'.($cc_ref_v).'</td>';
                               echo '<td>'.(++$srno2).'.</td>';
                               echo '<td>'.($player2->player_rank).'</td>';
                               if($reserveFlag=='reserve'){
                                  echo '<td>'.($player2->player_name).'</td>';
                              }else{
                                 echo '<td>'.($player2->player_name).'</td>';
                             }  
                             echo '<td>'.($forceno).'</td>';
                             echo '<td rowspan="'.($bulk_players_cc_m[$cc_ref_k]['count']).'"></td>';
                             echo '</tr>';
                         }
                         else
                         {
                             echo '<tr class="younger">';
                             echo '<td>'.(++$srno2).'.</td>';
                             echo '<td>'.($player2->player_rank).'</td>';
                             echo '<td>'.($player2->player_name).'</td>';
                             echo '<td>'.($forceno).'</td>';
                             echo '</tr>';
                         }
                     }
                 }
                 else
                 {
                     if($count<2){
                         echo '<tr>';
                         echo '<td>'.(++$j).'.</td>';
                         echo '<td>'.($cc_ref_v).'</td>';
                         echo '<td colspan="4"></td>';
                         echo '<td></td>';
                         echo '</tr>';
                     }
                 }
             }
         }
         else
         {
             ?>
             <tr>
                 <td colspan="6">N/A</td>
             </tr>
             <?php
         }
         ?>
                </table>
            </div>
        </div>
        <?php if ($count_cc_m > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department/CAPF. <br>
                       
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
   

   

    <!-- Entry Form (Water Polo Male) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> ENTRY FORM FOR MEN
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Water Polo
                        </td>
                    </tr>
                   <tr>
                        <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?>
                        </td> 
                    </tr>                  
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Name of the team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $team_captain_details; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the team Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $water_polo_coach; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Event</th>
                        <th colspan="4">Rank, Name & Force No. of the Competitor</th>
                        <th>Remarks</th>
                    </tr>
                    <?php
                    if ($count_wp_m > 0)
                    {
                     $j=0;

                     $count=0;
                     $flag=0;
                     $reserveFlag='';
                     $showFlag=0;
                     $slnoReserve=0;
                     foreach ($water_polo_ref_data_m as $wp_ref_k => $wp_ref_v)
                     {
                         $count++;                              
                         $start=strpos($wp_ref_k,"reserve");
                         $reserveFlag=substr($wp_ref_k,$start,7);
                         if($reserveFlag=='reserve' && $flag==0){
                             $flag=1;
                         } 
                         if (array_key_exists($wp_ref_k,$bulk_players_wp_m))
                         {
                             foreach ($bulk_players_wp_m[$wp_ref_k]['data'] as $srno2 => $player2)
                             {
                                $data=json_decode($player2->extra_field_data);
                                $forceno='';
                                if(isset($data->forceno)){
                                    $forceno=$data->forceno;
                                }else{
                                    $forceno="-";
                                }
                                 if ($srno2 == 0)
                                 {
                                     if($flag==1 && $showFlag==0){
                                       $showFlag=1;
                                       echo '<tr><td colspan="7"><b>Rank, Name & Force No. of the Reserved Competitor</b></td></tr>';
                                   }
                                   echo '<tr class="elder">';
                                   if($reserveFlag=='reserve'){
                                    echo '<td rowspan="'.($bulk_players_wp_m[$wp_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                }else{
                                   echo '<td rowspan="'.($bulk_players_wp_m[$wp_ref_k]['count']).'">'.(++$j).'.</td>';  
                               }

                               echo '<td rowspan="'.($bulk_players_wp_m[$wp_ref_k]['count']).'">'.($wp_ref_v).'</td>';
                               echo '<td>'.(++$srno2).'.</td>';
                               echo '<td>'.($player2->player_rank).'</td>';
                               if($reserveFlag=='reserve'){
                                  echo '<td>'.($player2->player_name).'</td>';
                              }else{
                                 echo '<td>'.($player2->player_name).'</td>';
                             }  
                             echo '<td>'.($forceno).'</td>';
                             echo '<td rowspan="'.($bulk_players_wp_m[$wp_ref_k]['count']).'"></td>';
                             echo '</tr>';
                         }
                         else
                         {
                             echo '<tr class="younger">';
                             echo '<td>'.(++$srno2).'.</td>';
                             echo '<td>'.($player2->player_rank).'</td>';
                             echo '<td>'.($player2->player_name).'</td>';
                             echo '<td>'.($forceno).'</td>';
                             echo '</tr>';
                         }
                     }
                 }
                 else
                 {
                     if($count<2){
                         echo '<tr>';
                         echo '<td>'.(++$j).'.</td>';
                         echo '<td>'.($wp_ref_v).'</td>';
                         echo '<td colspan="4"></td>';
                         echo '<td></td>';
                         echo '</tr>';
                     }
                 }
             }
         }
         else
         {
             ?>
             <tr>
                 <td colspan="6">N/A</td>
             </tr>
             <?php
         }
         ?>
     </table>
            </div>
        </div>
        <?php if ($count_wp_m > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department/CAPF. <br>
                       
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Water Polo FeMale) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> ENTRY FORM FOR WOMEN
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Water Polo
                        </td>
                    </tr>
                    <tr>
                         <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?>
                         </td> 
                     </tr>                  
                     <tr>
                         <td align="left" style="font-weight:bold;">4. Name of the team Captain</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $team_captain_details; ?>
                         </td>
                     </tr>
                     <tr>
                         <td align="left" style="font-weight:bold;">5. Name of the team Coach</td>
                         <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                         <td align="left" style="border-bottom:1px solid black;">
                             <?php echo $water_polo_coach_details_women; ?>
                         </td>
                     </tr>
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Event</th>
                        <th colspan="4">Rank, Name & Force No. of the Competitor</th>
                        <th>Remarks</th>
                    </tr>
                    <?php

                    if ($count_wp_f > 0)
                    {
                        $j=0;
                        $count=0;
                        $flag=0;
                        $reserveFlag='';
                        $showFlag=0;
                        $slnoReserve=0;


                        foreach ($water_polo_ref_data_f as $wp_ref_k => $wp_ref_v)
                        {
                            $count++;                              
                            $start=strpos($wp_ref_k,"reserve");
                            $reserveFlag=substr($wp_ref_k,$start,7);
                            if($reserveFlag=='reserve' && $flag==0){
                                $flag=1;
                            }
                            if (array_key_exists($wp_ref_k,$bulk_players_wp_f))
                            {
                                foreach ($bulk_players_wp_f[$wp_ref_k]['data'] as $srno2 => $player2)
                                {
                                    $data=json_decode($player2->extra_field_data);
                                    $forceno='';
                                    if(isset($data->forceno)){
                                        $forceno=$data->forceno;
                                    }else{
                                        $forceno="-";
                                    }
                                    if ($srno2 == 0)
                                    {
                                        if($flag==1 && $showFlag==0){
                                          $showFlag=1;
                                          echo '<tr><td colspan="7"><b>Rank,Name & Force No. of the Reserved Competitor</b></td></tr>';
                                      }
                                      echo '<tr class="elder">';
                                      if($reserveFlag=='reserve'){
                                       echo '<td rowspan="'.($bulk_players_wp_f[$wp_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                   }else{
                                      echo '<td rowspan="'.($bulk_players_wp_f[$wp_ref_k]['count']).'">'.(++$j).'.</td>';  
                                  }

                                  echo '<td rowspan="'.($bulk_players_wp_f[$wp_ref_k]['count']).'">'.($wp_ref_v).'</td>';
                                  
                                  echo '<td>'.($player2->player_rank).'</td>';
                                  echo '<td>'.($forceno).'</td>';
                                  if($reserveFlag=='reserve'){
                                     echo '<td>'.($player2->player_name).'</td>';
                                 }else{
                                    echo '<td>'.($player2->player_name).'</td>';
                                }  
                                echo '<td>'.($forceno).'</td>';
                                echo '<td rowspan="'.($bulk_players_wp_f[$wp_ref_k]['count']).'"></td>';
                                echo '</tr>';
                            }
                            else
                            {
                                echo '<tr class="younger">';
                                echo '<td>'.(++$srno2).'.</td>';
                                echo '<td>'.($player2->player_rank).'</td>';
                                echo '<td>'.($player2->player_name).'</td>';
                                echo '<td>'.($forceno).'</td>';
                                echo '</tr>';
                            }
                        }
                    }
                    else
                    {
                        if($count<2){
                            echo '<tr>';
                            echo '<td>'.(++$j).'.</td>';
                            echo '<td>'.($wp_ref_v).'</td>';
                            echo '<td colspan="4"></td>';
                            echo '<td></td>';
                            echo '</tr>';
                        }
                    }
                }
            }
            else
            {
                ?>
                <tr>
                    <td colspan="6">N/A</td>
                </tr>
                <?php
            }
            ?>
        </table>
            </div>
        </div>
        <?php if ($count_wp_f > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department/CAPF. <br>                       
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Composition of Party -->

    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> COMPOSITION OF PARTY
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Event</th>
                        <th>GO</th>
                        <th>INSP</th>
                        <th>SI</th>
                        <th>ASI</th>
                        <th>Head <br> Constable</th>
                        <th>Constable</th>
                        <th>Class IV</th>
                        <th>Other</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td>Swimming</td>
                        <td><?php echo $composition_of_party['swimming']['GO']; ?></td>
                        <td><?php echo $composition_of_party['swimming']['INSP']; ?></td>
                        <td><?php echo $composition_of_party['swimming']['SI']; ?></td>
                        <td><?php echo $composition_of_party['swimming']['ASI']; ?></td>
                        <td><?php echo $composition_of_party['swimming']['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['swimming']['Constable']; ?></td>
                        <td><?php echo $composition_of_party['swimming']['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['swimming']['Other']; ?></td>
                        <td><?php echo $composition_of_party['swimming']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Diving</td>
                        <td><?php echo $composition_of_party['diving']['GO']; ?></td>
                        <td><?php echo $composition_of_party['diving']['INSP']; ?></td>
                        <td><?php echo $composition_of_party['diving']['SI']; ?></td>
                        <td><?php echo $composition_of_party['diving']['ASI']; ?></td>
                        <td><?php echo $composition_of_party['diving']['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['diving']['Constable']; ?></td>
                        <td><?php echo $composition_of_party['diving']['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['diving']['Other']; ?></td>
                        <td><?php echo $composition_of_party['diving']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Water Polo</td>
                        <td><?php echo $composition_of_party['water_polo']['GO']; ?></td>
                        <td><?php echo $composition_of_party['water_polo']['INSP']; ?></td>
                        <td><?php echo $composition_of_party['water_polo']['SI']; ?></td>
                        <td><?php echo $composition_of_party['water_polo']['ASI']; ?></td>
                        <td><?php echo $composition_of_party['water_polo']['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['water_polo']['Constable']; ?></td>
                        <td><?php echo $composition_of_party['water_polo']['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['water_polo']['Other']; ?></td>
                        <td><?php echo $composition_of_party['water_polo']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Cross Country</td>
                        <td><?php echo $composition_of_party['cross_country']['GO']; ?></td>
                        <td><?php echo $composition_of_party['cross_country']['INSP']; ?></td>
                        <td><?php echo $composition_of_party['cross_country']['SI']; ?></td>
                        <td><?php echo $composition_of_party['cross_country']['ASI']; ?></td>
                        <td><?php echo $composition_of_party['cross_country']['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['cross_country']['Constable']; ?></td>
                        <td><?php echo $composition_of_party['cross_country']['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['cross_country']['Other']; ?></td>
                        <td><?php echo $composition_of_party['cross_country']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Other Officers</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Total</td>
                        <td><?php echo $composition_of_party['grand_total']['GO']; ?></td>
                        <td><?php echo $composition_of_party['grand_total']['INSP']; ?></td>
                        <td><?php echo $composition_of_party['grand_total']['SI']; ?></td>
                        <td><?php echo $composition_of_party['grand_total']['ASI']; ?></td>
                        <td><?php echo $composition_of_party['grand_total']['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['grand_total']['Constable']; ?></td>
                        <td><?php echo $composition_of_party['grand_total']['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['grand_total']['Other']; ?></td>
                        <td><?php echo $composition_of_party['grand_total']['Total']; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Composition of team -->

  
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> Composition of Team
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th colspan="17">
                            68 <sup>th</sup> All India Police Aquatic & Cross Country Championship-2019
                        </th>
                    </tr>
                    <tr>
                        <th rowspan="2" text-rotate="90">S.No.</th>
                        <th rowspan="2" text-rotate="90">Team Manager</th>
                        <th rowspan="2" text-rotate="90">I/C</th>
                        <th colspan="3">Swimming</th>
                        <th colspan="3">Diving</th>
                        <th colspan="3">Water Polo</th>
                        <th colspan="2">Cross Country</th>                       
                        <th colspan="2">Other <br> Staff</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th text-rotate="90">Women</th>
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th text-rotate="90">Women</th>
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th text-rotate="90">Women</th>                       
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th>Men</th>
                        <th>Women</th>
                        <th></th>
                    </tr>
                    <tr>
                        <td>1.</td>
                        <td><?php echo $tm= $team_manager_details?1:0; ?></td>
                        <td><?php echo $tc= $team_captain_details?1:0; ?></td>                               

                        <td><?php echo $cc = ($swimming_coach_details ? 1 : 0) + ($swimming_coach_details_women ? 1 : 0);
                        ?></td>
                        <td><?php echo $sc= $swimming_coach_details?1:0; ?></td>
                        <td><?php echo $scw= $swimming_coach_details_women?1:0; ?></td>

                        <td><?php echo $cd = ($diving_coach_details ? 1 : 0) + ($diving_coach_details_women ? 1 : 0); ?></td>
                        <td><?php echo $dc= $diving_coach_details?1:0; ?></td>
                        <td><?php echo $dcw= $diving_coach_details_women?1:0; ?></td>

                        <td><?php echo $ce = ($water_polo_coach ? 1 : 0) + ($water_polo_coach_details_women ? 1 : 0); ?></td>
                        <td><?php echo $wpc= $water_polo_coach?1:0; ?></td>
                        <td><?php echo $wpcw= $water_polo_coach_details_women?1:0; ?></td>

                        

                        <td><?php echo $cg = ($cross_country_coach_details ? 1 : 0); ?></td>
                        <td><?php echo $ccc= $cross_country_coach_details?1:0; ?></td>

                        <td><?php echo $othm= $no_of_ofcl_staff_men; ?></td>
                        <td><?php echo $othw= $no_of_ofcl_staff_women; ?></td>
                        <td>
                            <?php echo $total= $tm+$tc+$sc+$dc+$ccc+$wpc+$othm+$othw+$dcw+$scw+$wpcw; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
   
 

    <!-- Nominal Roll -->

    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2019 <br>
                Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

                <br> NOMINAL ROLL
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Force No.</th>
                        <th>Rank</th>
                        <th>Name</th>
                        <th>Remarks</th>
                    </tr>
                    <?php
                    $z=0;
                    foreach ($nominal_roll as $entity)
                    {
                        $forceno='';
                        if(isset($entity[2])){
                            $forceno=$entity[2];
                        }else{
                            $forceno="-";
                        }
                        echo '<tr>';
                        echo '<td>'.(++$z).'.</td>';
                        echo '<td>'.($forceno).'</td>';
                        echo '<td>'.($entity[0]).'</td>';
                        echo '<td>'.($entity[1]).'</td>';
                        echo '<td></td>';
                        echo '</tr>';
                    }
                    if ($z==0)
                    {
                        echo '<tr><td colspan="5" align="center">N/A</td></tr>';
                    }
                    ?>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- List of Officials/Staff -->
    <pagebreak />
    <?php
    if ($no_of_ofcl_staff > 0)
    {
      ?>
      <div class="box_head_blocks">
        <div class="box_heading">

          <div class="box_heading_text_only">
             68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
             CHAMPIONSHIP-2019 <br>
             Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

            <br> List of Officials/Staff
          </div>
        </div>

        <div class="box_tables">
          <div class="box_tables_table_only">
            <table cellspacing="0" style="width:100%" class="tdp5">
              <tr>
                <th>S.No</th>
                <th>Rank/Category</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Role</th>
              </tr>  
              <?php
              foreach ($official_staff as $srno => $ofcl_staf)
              {
                echo '<tr>';
                echo '<td>';echo ++$srno;echo '</td>';
                echo '<td>';echo $ofcl_staf['rank'];echo '</td>';
                echo '<td>';echo $ofcl_staf['name'];echo '</td>';
                echo '<td>';echo $ofcl_staf['gender']==1?'Male':'Female';echo '</td>';
                echo '<td>';echo $ofcl_staf['role'];echo '</td>';
                echo '</tr>';
              }
              ?>

            </table>
          </div>
        </div>
        <div class="box_signature">
          <?php echo $scpo_signature_pdf; ?>
        </div>
      </div>

      <?php
    }
    ?>

   <!-- Travel Plan -->
   <?php if (count($travel_plan)>0) { ?>
    <pagebreak />
    <div class="box_head_blocks">
     <div class="box_heading">
       <div class="box_heading_text_only">
        68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
        CHAMPIONSHIP-2019 <br>
        Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020

        <br>TRAVEL PLAN
      </div>
    </div>
    <div class="box_tables">
      <div class="box_tables_table_only">
        <table cellspacing="0" style="width:100%" class="tdp5">
          <tr>
            <th width="5%" rowspan="2">S.No</th>
            <th width="10%" rowspan="2">Name</th>
            <th width="10%" rowspan="2">Rank</th>
            <th width="42%" colspan="3">Arrival Details</th>
            <th width="43%" colspan="3">Departure Details</th>
          </tr>
          <tr>
            <th width="15%">Date/Time</th>
            <th width="15%">Mode of<br>Transport</th>
            <th width="20%">Details</th>
            <th width="15%">Date/Time</th>
            <th width="15%">Mode of<br>Transport</th>
            <th width="20%">Details</th>
          </tr>
          <?php 

          $slno=1;


          foreach($travel_plan as $value){

            $prank="";
            if($value->player_rank=='Other')
             $prank=ucfirst($value->player_rank_text);
           else
             $prank=ucfirst($value->player_rank);
           $mot="";
           if($value->tplan_mot=='personal_vehicle'){
            $mot='Personal Vehicle';
          }else{
            $mot=ucfirst($value->tplan_mot);
          }
          $mot2="";
          if($value->tplan_mot2=='personal_vehicle'){
            $mot2='Personal Vehicle';
          }else{
            $mot2=ucfirst($value->tplan_mot2);
          }
          ?>
          <tr>
            <td><?php echo $slno.'.'; $slno++;?></td>
            <td><?php if(isset($value->player_name2)){echo ucfirst($value->player_name2);}else{echo ucfirst($value->player_name);} ?></td>
            <td><?php echo $prank;?></td>
            <td><?php echo isset($value->tplan_date) ? date('d.M.Y', strtotime($value->tplan_date)) : '-'; ?> </td>
            <td><?php echo ucfirst($mot);?></td>
            <td><?php echo ucfirst($value->tplan_dtl);?></td>
            <td><?php echo isset($value->tplan_date2) ? date('d.M.Y', strtotime($value->tplan_date2)) : '-'; ?> </td>
            <td><?php echo ucfirst($mot2);?></td>
            <td><?php echo ucfirst($value->tplan_dtl2);?></td>
          </tr>
          <?php 
        }
        ?>

      </table>
    </div>
   </div>
   <div class="box_signature">
     <?php echo $scpo_signature_pdf; ?>
   </div>
   </div>
   <?php } ?>
</div>
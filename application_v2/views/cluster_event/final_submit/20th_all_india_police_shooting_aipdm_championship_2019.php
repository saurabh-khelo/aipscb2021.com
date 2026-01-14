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

    <!-- Entry Form (Rifle men) -->

    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                20<sup>TH</sup> ALL INDIA POLICE Duty Meet Shooting Competition-2019 <br>
                Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
                w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020
               <br>
                Rifle<br>
                <br> Entry Form(Men)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Discipline of the Games</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Rifle
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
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
                        <td align="left" style="font-weight:bold;">4. Mobile No. of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $team_manager_details_mobile; ?>
                        </td>
                    </tr>
                   
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $team_captain_details; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                          <?php echo $team_captain_details_mobile; ?>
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
                    if ($count_rifle > 0)
                    {
                        $i=0;
                      foreach ($rifle_ref_data as $sw_ref_k => $sw_ref_v)
                      {
                          if (array_key_exists($sw_ref_k,$bulk_players_rifle))
                          {
                              foreach ($bulk_players_rifle[$sw_ref_k]['data'] as $srno1 => $player1)
                              {

                                  $prank_k_m="";
                                  if($player1->player_rank=='Other')
                                      $prank_k_m=ucfirst($player1->player_rank_text);
                                  else
                                      $prank_k_m=ucfirst($player1->player_rank);
                                  if ($srno1 == 0)
                                  {
                                      echo '<tr class="elder">';
                                      echo '<td rowspan="'.($bulk_players_rifle[$sw_ref_k]['count']).'">'.(++$i).'.</td>';
                                      echo '<td rowspan="'.($bulk_players_rifle[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                      echo '<td>'.(++$srno1).'.</td>';
                                      echo '<td>'.($prank_k_m).'</td>';
                                      echo '<td>'.($player1->player_name).'</td>';
                                      echo '<td rowspan="'.($bulk_players_rifle[$sw_ref_k]['count']).'"></td>';
                                      echo '</tr>';
                                  }
                                  else
                                  {
                                      echo '<tr class="younger">';
                                      echo '<td>'.(++$srno1).'.</td>';
                                      echo '<td>'.($prank_k_m).'</td>';
                                      echo '<td>'.($player1->player_name).'</td>';
                                      echo '</tr>';
                                  }
                              }
                          }
                          else
                          {
                              echo '<tr>';
                              echo '<td>'.(++$i).'.</td>';
                              echo '<td>'.($sw_ref_v).'</td>';
                              echo '<td colspan="3"></td>';
                              echo '<td></td>';
                              echo '</tr>';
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
        <?php if ($count_rifle > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of one year service in this force. <br>
                        &nbsp;&nbsp;- All the participants are good swimmers. <br>
                        &nbsp;&nbsp;- Indemnity form of the participants is being enclosed.<br>
                        &nbsp;&nbsp;- The entry fee for the above competition has been paid to the Organizing Secretary, 
                        20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Diving) -->

    <pagebreak />
   <div class="box_head_blocks page_orientation_portrait">
       <div class="box_heading">
           <div class="box_heading_text_only">
               20<sup>TH</sup> ALL INDIA POLICE Duty Meet Shooting Competition-2019 <br>
               Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
               w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020
              <br>
               rifle<br>
               <br> Entry Form(Women)<br>
           </div>
       </div>
       <div class="box_tables">
           <div class="box_tables_text_only">
               <table align="center">
                   <tr>
                       <td align="left" style="font-weight:bold;">1. Discipline of the Games</td>
                       <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                       <td align="left" style="border-bottom:1px solid black;">
                           Rifle
                       </td>
                   </tr>
                   <tr>
                       <td align="left" style="font-weight:bold;">2. Name of the State/CPO/UT</td>
                       <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                       <td align="left" style="border-bottom:1px solid black;">
                           <?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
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
                     <td align="left" style="font-weight:bold;">4. Mobile No. of the Team Manager</td>
                     <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                     <td align="left" style="border-bottom:1px solid black;">
                       <?php echo $team_manager_details_mobile; ?>
                     </td>
                   </tr>
                   
                   <tr>
                     <td align="left" style="font-weight:bold;">5. Name of the Captain</td>
                     <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                     <td align="left" style="border-bottom:1px solid black;">
                       <?php echo $team_captain_details; ?>
                     </td>
                   </tr>
                   <tr>
                     <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                     <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                     <td align="left" style="border-bottom:1px solid black;">
                       <?php echo $team_captain_details_mobile; ?>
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
                   if ($count_rifle_wm > 0)
                   {
                     $i=0;
                     foreach ($rifle_ref_data_wm as $sw_ref_k => $sw_ref_v)
                     {
                       if (array_key_exists($sw_ref_k,$bulk_players_rifle_wm))
                       {
                           foreach ($bulk_players_rifle_wm[$sw_ref_k]['data'] as $srno1 => $player1)
                           {
                               $prank_k_w="";
                               if($player1->player_rank=='Other')
                                   $prank_k_w=ucfirst($player1->player_rank_text);
                               else
                                   $prank_k_w=ucfirst($player1->player_rank);
                               if ($srno1 == 0)
                               {
                                   echo '<tr class="elder">';
                                   echo '<td rowspan="'.($bulk_players_rifle_wm[$sw_ref_k]['count']).'">'.(++$i).'.</td>';
                                   echo '<td rowspan="'.($bulk_players_rifle_wm[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                   echo '<td>'.(++$srno1).'.</td>';
                                   echo '<td>'.($prank_k_w).'</td>';
                                   echo '<td>'.($player1->player_name).'</td>';
                                   echo '<td rowspan="'.($bulk_players_rifle_wm[$sw_ref_k]['count']).'"></td>';
                                   echo '</tr>';
                               }
                               else
                               {
                                   echo '<tr class="younger">';
                                   echo '<td>'.(++$srno1).'.</td>';
                                   echo '<td>'.($prank_k_w).'</td>';
                                   echo '<td>'.($player1->player_name).'</td>';
                                   echo '</tr>';
                               }
                           }
                       }
                       else
                       {
                           echo '<tr>';
                           echo '<td>'.(++$i).'.</td>';
                           echo '<td>'.($sw_ref_v).'</td>';
                           echo '<td colspan="3"></td>';
                           echo '<td></td>';
                           echo '</tr>';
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
       <?php if ($count_rifle_wm > 0) { ?>
           <div class="box_tables">
               <div class="box_tables_text_only">
                   <div class="certified_that">
                       Certified that:-
                   </div>
                   <div class="certified_that_oaths">
                       &nbsp;&nbsp;- All competitors listed above have put in a minimum of one year service in this force. <br>
                       &nbsp;&nbsp;- All the participants are good swimmers. <br>
                       &nbsp;&nbsp;- Indemnity form of the participants is being enclosed.<br>
                       &nbsp;&nbsp;- The entry fee for the above competition has been paid to the Organizing Secretary, 
                       20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                   </div>
               </div>
           </div>
       <?php } ?>
       <div class="box_signature">
           <?php echo $scpo_signature_pdf; ?>
       </div>
   </div>

    <!-- Entry Form (revolver_men) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                20<sup>TH</sup> ALL INDIA POLICE Duty Meet Shooting Competition-2019 <br>
                Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
                w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020
               <br>
                revolver<br>
                <br> Entry Form(Men)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Discipline of the Games</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Revolver
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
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
                     <td align="left" style="font-weight:bold;">4. Mobile No. of the Team Manager</td>
                     <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                     <td align="left" style="border-bottom:1px solid black;">
                       <?php echo $team_manager_details_mobile; ?>
                     </td>
                   </tr>
                   
                   <tr>
                     <td align="left" style="font-weight:bold;">5. Name of the Captain</td>
                     <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                     <td align="left" style="border-bottom:1px solid black;">
                       <?php echo $team_captain_details; ?>
                     </td>
                   </tr>
                   <tr>
                     <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                     <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                     <td align="left" style="border-bottom:1px solid black;">
                       <?php echo $team_captain_details_mobile; ?>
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
                    if ($count_revolver > 0)
                    {
                        $j=0;
                        foreach ($revolver_ref_data as $dv_ref_k => $dv_ref_v)
                        {
                            if (array_key_exists($dv_ref_k,$bulk_players_revolver))
                            {
                                foreach ($bulk_players_revolver[$dv_ref_k]['data'] as $srno2 => $player2)
                                {
                                    $prank_c_m="";
                                    if($player2->player_rank=='Other')
                                        $prank_c_m=ucfirst($player2->player_rank_text);
                                    else
                                        $prank_c_m=ucfirst($player2->player_rank);
                                    if ($srno2 == 0)
                                    {
                                        echo '<tr class="elder">';
                                        echo '<td rowspan="'.($bulk_players_revolver[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                        echo '<td rowspan="'.($bulk_players_revolver[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                        echo '<td>'.(++$srno2).'.</td>';
                                        echo '<td>'.($prank_c_m).'</td>';
                                        echo '<td>'.($player2->player_name).'</td>';
                                        echo '<td rowspan="'.($bulk_players_revolver[$dv_ref_k]['count']).'"></td>';
                                        echo '</tr>';
                                    }
                                    else
                                    {
                                        echo '<tr class="younger">';
                                        echo '<td>'.(++$srno2).'.</td>';
                                        echo '<td>'.($prank_c_m).'</td>';
                                        echo '<td>'.($player2->player_name).'</td>';
                                        echo '</tr>';
                                    }
                                }
                            }
                            else
                            {
                                echo '<tr>';
                                echo '<td>'.(++$j).'.</td>';
                                echo '<td>'.($dv_ref_v).'</td>';
                                echo '<td colspan="3"></td>';
                                echo '<td></td>';
                                echo '</tr>';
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
        <?php if ($count_revolver > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of one year service in this force. <br>
                        &nbsp;&nbsp;- All the participants are good swimmers. <br>
                        &nbsp;&nbsp;- Indemnity form of the participants is being enclosed.<br>
                        &nbsp;&nbsp;- The entry fee for the above competition has been paid to the Organizing Secretary, 
                        20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (revolver_women) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                20<sup>TH</sup> ALL INDIA POLICE Duty Meet Shooting Competition-2019 <br>
                Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
                w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020
               <br>
                revolver<br>
                <br> Entry Form(Women)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Discipline of the Games</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Revolver
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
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
                      <td align="left" style="font-weight:bold;">4. Mobile No. of the Team Manager</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_manager_details_mobile; ?>
                      </td>
                    </tr>
                    
                    <tr>
                      <td align="left" style="font-weight:bold;">5. Name of the Captain</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_captain_details; ?>
                      </td>
                    </tr>
                    <tr>
                      <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_captain_details_mobile; ?>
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
                    if ($count_revolver_wm > 0)
                    {
                        $j=0;
                        foreach ($revolver_ref_data_wm as $dv_ref_k => $dv_ref_v)
                        {
                          if (array_key_exists($dv_ref_k,$bulk_players_revolver_wm))
                          {
                              foreach ($bulk_players_revolver_wm[$dv_ref_k]['data'] as $srno2 => $player2)
                              {
                                $prank_c_w="";
                                if($player2->player_rank=='Other')
                                    $prank_c_w=ucfirst($player2->player_rank_text);
                                else
                                    $prank_c_w=ucfirst($player2->player_rank);
                                  if ($srno2 == 0)
                                  {
                                      echo '<tr class="elder">';
                                      echo '<td rowspan="'.($bulk_players_revolver_wm[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                      echo '<td rowspan="'.($bulk_players_revolver_wm[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                      echo '<td>'.(++$srno2).'.</td>';
                                      echo '<td>'.($prank_c_w).'</td>';
                                      echo '<td>'.($player2->player_name).'</td>';
                                      echo '<td rowspan="'.($bulk_players_revolver_wm[$dv_ref_k]['count']).'"></td>';
                                      echo '</tr>';
                                  }
                                  else
                                  {
                                      echo '<tr class="younger">';
                                      echo '<td>'.(++$srno2).'.</td>';
                                      echo '<td>'.($prank_c_w).'</td>';
                                      echo '<td>'.($player2->player_name).'</td>';
                                      echo '</tr>';
                                  }
                              }
                          }
                          else
                          {
                              echo '<tr>';
                              echo '<td>'.(++$j).'.</td>';
                              echo '<td>'.($dv_ref_v).'</td>';
                              echo '<td colspan="3"></td>';
                              echo '<td></td>';
                              echo '</tr>';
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
        <?php if ($count_revolver_wm > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of one year service in this force. <br>
                        &nbsp;&nbsp;- All the participants are good swimmers. <br>
                        &nbsp;&nbsp;- Indemnity form of the participants is being enclosed.<br>
                        &nbsp;&nbsp;- The entry fee for the above competition has been paid to the Organizing Secretary, 
                        20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form carbine(men)  -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                20<sup>TH</sup> ALL INDIA POLICE Duty Meet Shooting Competition-2019 <br>
                Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
                w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020
               <br>
                carbine<br>
                <br> Entry Form(Men)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Discipline of the Games</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Carbine
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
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
                      <td align="left" style="font-weight:bold;">4. Mobile No. of the Team Manager</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_manager_details_mobile; ?>
                      </td>
                    </tr>
                    
                    <tr>
                      <td align="left" style="font-weight:bold;">5. Name of the Captain</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_captain_details; ?>
                      </td>
                    </tr>
                    <tr>
                      <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_captain_details_mobile; ?>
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
                    if ($count_carbine > 0)
                    {
                        $j=0;
                        foreach ($carbine_ref_data as $dv_ref_k => $dv_ref_v)
                        {
                         if (array_key_exists($dv_ref_k,$bulk_players_carbine))
                         {
                             foreach ($bulk_players_carbine[$dv_ref_k]['data'] as $srno2 => $player2)
                             {
                                $prank_r_m="";
                                if($player2->player_rank=='Other')
                                    $prank_r_m=ucfirst($player2->player_rank_text);
                                else
                                    $prank_r_m=ucfirst($player2->player_rank);
                                 if ($srno2 == 0)
                                 {
                                     echo '<tr class="elder">';
                                     echo '<td rowspan="'.($bulk_players_carbine[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                     echo '<td rowspan="'.($bulk_players_carbine[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                     echo '<td>'.(++$srno2).'.</td>';
                                     echo '<td>'.($prank_r_m).'</td>';
                                     echo '<td>'.($player2->player_name).'</td>';
                                     echo '<td rowspan="'.($bulk_players_carbine[$dv_ref_k]['count']).'"></td>';
                                     echo '</tr>';
                                 }
                                 else
                                 {
                                     echo '<tr class="younger">';
                                     echo '<td>'.(++$srno2).'.</td>';
                                     echo '<td>'.($prank_r_m).'</td>';
                                     echo '<td>'.($player2->player_name).'</td>';
                                     echo '</tr>';
                                 }
                             }
                         }
                         else
                         {
                             echo '<tr>';
                             echo '<td>'.(++$j).'.</td>';
                             echo '<td>'.($dv_ref_v).'</td>';
                             echo '<td colspan="3"></td>';
                             echo '<td></td>';
                             echo '</tr>';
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
        <?php if ($count_carbine > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of one year service in this force. <br>
                        &nbsp;&nbsp;- All the participants are good swimmers. <br>
                        &nbsp;&nbsp;- Indemnity form of the participants is being enclosed.<br>
                        &nbsp;&nbsp;- The entry fee for the above competition has been paid to the Organizing Secretary, 
                        20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form carbine(women)  -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                20<sup>TH</sup> ALL INDIA POLICE Duty Meet Shooting Competition-2019 <br>
                Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
                w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020
               <br>
                carbine<br>
                <br> Entry Form(Women)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Discipline of the Games</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            Carbine
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the State/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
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
                      <td align="left" style="font-weight:bold;">4. Mobile No. of the Team Manager</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_manager_details_mobile; ?>
                      </td>
                    </tr>
                    
                    <tr>
                      <td align="left" style="font-weight:bold;">5. Name of the Captain</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_captain_details; ?>
                      </td>
                    </tr>
                    <tr>
                      <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                      <td align="left" style="border-bottom:1px solid black;">
                        <?php echo $team_captain_details_mobile; ?>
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
                    if ($count_carbine_wm > 0)
                    {
                        $j=0;
                        foreach ($carbine_ref_data_wm as $dv_ref_k => $dv_ref_v)
                        {
                            if (array_key_exists($dv_ref_k,$bulk_players_carbine_wm))
                            {
                                foreach ($bulk_players_carbine_wm[$dv_ref_k]['data'] as $srno2 => $player2)
                                {
                                    $prank_r_w="";
                                    if($player2->player_rank=='Other')
                                        $prank_r_w=ucfirst($player2->player_rank_text);
                                    else
                                        $prank_r_w=ucfirst($player2->player_rank);
                                    if ($srno2 == 0)
                                    {
                                        echo '<tr class="elder">';
                                        echo '<td rowspan="'.($bulk_players_carbine_wm[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                        echo '<td rowspan="'.($bulk_players_carbine_wm[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                        echo '<td>'.(++$srno2).'.</td>';
                                        echo '<td>'.($prank_r_w).'</td>';
                                        echo '<td>'.($player2->player_name).'</td>';
                                        echo '<td rowspan="'.($bulk_players_carbine_wm[$dv_ref_k]['count']).'"></td>';
                                        echo '</tr>';
                                    }
                                    else
                                    {
                                        echo '<tr class="younger">';
                                        echo '<td>'.(++$srno2).'.</td>';
                                        echo '<td>'.($prank_r_w).'</td>';
                                        echo '<td>'.($player2->player_name).'</td>';
                                        echo '</tr>';
                                    }
                                }
                            }
                            else
                            {
                                echo '<tr>';
                                echo '<td>'.(++$j).'.</td>';
                                echo '<td>'.($dv_ref_v).'</td>';
                                echo '<td colspan="3"></td>';
                                echo '<td></td>';
                                echo '</tr>';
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
        <?php if ($count_carbine_wm > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of one year service in this force. <br>
                        &nbsp;&nbsp;- All the participants are good swimmers. <br>
                        &nbsp;&nbsp;- Indemnity form of the participants is being enclosed.<br>
                        &nbsp;&nbsp;- The entry fee for the above competition has been paid to the Organizing Secretary, 
                        20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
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
                20<sup>TH</sup> ALL INDIA POLICE Duty Meet Shooting Competition-2019 <br>
                Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
                w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020
                <br>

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
                       <td>Rifle</td>
                       <td><?php echo $composition_of_party['rifle']['GO']; ?></td>
                       <td><?php echo $composition_of_party['rifle']['INSP']; ?></td>
                       <td><?php echo $composition_of_party['rifle']['SI']; ?></td>
                       <td><?php echo $composition_of_party['rifle']['ASI']; ?></td>
                       <td><?php echo $composition_of_party['rifle']['Head Constable']; ?></td>
                       <td><?php echo $composition_of_party['rifle']['Constable']; ?></td>
                       <td><?php echo $composition_of_party['rifle']['Class IV']; ?></td>
                       <td><?php echo $composition_of_party['rifle']['Other']; ?></td>
                       <td><?php echo $composition_of_party['rifle']['Total']; ?></td>
                   </tr>
                   <tr>
                       <td>Revolver/Pistol</td>
                       <td><?php echo $composition_of_party['revolver']['GO']; ?></td>
                       <td><?php echo $composition_of_party['revolver']['INSP']; ?></td>
                       <td><?php echo $composition_of_party['revolver']['SI']; ?></td>
                       <td><?php echo $composition_of_party['revolver']['ASI']; ?></td>
                       <td><?php echo $composition_of_party['revolver']['Head Constable']; ?></td>
                       <td><?php echo $composition_of_party['revolver']['Constable']; ?></td>
                       <td><?php echo $composition_of_party['revolver']['Class IV']; ?></td>
                       <td><?php echo $composition_of_party['revolver']['Other']; ?></td>
                       <td><?php echo $composition_of_party['revolver']['Total']; ?></td>
                   </tr>
                   <tr>
                       <td>Carbine/Stengun</td>
                       <td><?php echo $composition_of_party['carbine']['GO']; ?></td>
                       <td><?php echo $composition_of_party['carbine']['INSP']; ?></td>
                       <td><?php echo $composition_of_party['carbine']['SI']; ?></td>
                       <td><?php echo $composition_of_party['carbine']['ASI']; ?></td>
                       <td><?php echo $composition_of_party['carbine']['Head Constable']; ?></td>
                       <td><?php echo $composition_of_party['carbine']['Constable']; ?></td>
                       <td><?php echo $composition_of_party['carbine']['Class IV']; ?></td>
                       <td><?php echo $composition_of_party['carbine']['Other']; ?></td>
                       <td><?php echo $composition_of_party['carbine']['Total']; ?></td>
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

    <!-- Nominal Roll -->

    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
             20<sup>TH</sup> ALL INDIA POLICE Duty Meet Shooting Competition-2019 <br>
             Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
             w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020

                <br> NOMINAL ROLL
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>F/No.</th>
                        <th>Rank</th>                       
                        <th>Name</th>
                        <th>Remarks</th>
                    </tr>
                    <?php
                    $z=0;
                    foreach ($nominal_roll as $entity)
                    {
                        echo '<tr>';
                        echo '<td>'.(++$z).'.</td>';
                        if(isset($entity[2])){ 
                          $data=json_decode($entity[2]);
                          if(isset($data->fno)){
                            echo '<td>'.$data->fno.'</td>';
                          }else{
                            echo '<td>-</td>';
                          }

                        }else{
                          echo '<td>-</td>';
                        } 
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

     <!-- Travel Plan -->
     <?php if (count($travel_plan)>0) { ?>
     <pagebreak />
    <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    20<sup>th</sup>  All India Police Duty Meet Shooting Competition - 2019
                    Scheduled to be held at B.M.P-02 Campus,Rohtas<br>
                    w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> FEBRUARY-2020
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
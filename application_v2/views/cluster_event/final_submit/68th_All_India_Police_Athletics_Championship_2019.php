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

  <!-- Entry Form (Kayaking men) -->

  <div class="box_head_blocks page_orientation_portrait">
    <div class="box_heading">
      <div class="box_heading_text_only">
        68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
        At Tau Devilal Stadium, Panchkula, Haryana
        03<sup>rd</sup> - 07<sup>TH</sup> March-2020
        <br>Track Event<br>
        <br>Entry Form(Men)<br>
      </div>
    </div>
    <div class="box_tables">
      <div class="box_tables_text_only">
        <table align="center">
          <tr>
            <td align="left" style="font-weight:bold;">1. Discipline of the Games</td>
            <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
            <td align="left" style="border-bottom:1px solid black;">
              Track Event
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
            <td align="left" style="font-weight:bold;">4. Name of the Asst. Manager</td>
            <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
            <td align="left" style="border-bottom:1px solid black;">
             <?php echo $scpo_data_team_asst_mngr_f1 = $asst_team_manager_details; ?>
           </td>
         </tr>
         <tr>
          <td align="left" style="font-weight:bold;">5. Name of the Coach</td>
          <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
          <td align="left" style="border-bottom:1px solid black;">
            <?php echo $coach_details; ?>
          </td>
        </tr>
        <tr>
          <td align="left" style="font-weight:bold;">6. Name of the Asst. Coach</td>
          <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
          <td align="left" style="border-bottom:1px solid black;">
            <?php echo $asst_coach_details; ?>
          </td>
        </tr>
        <tr>
          <td align="left" style="font-weight:bold;">7. Name of the Captain</td>
          <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
          <td align="left" style="border-bottom:1px solid black;">
            <?php echo $team_captain_details; ?>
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

        if ($count_track > 0)
        {

          $i=0;                           
          $count=0;
          $flag=0;
          $reserveFlag='';
          $showFlag=0;
          $slnoReserve=0;
          foreach ($track_ref_data as $sw_ref_k => $sw_ref_v)
          {
            $count++;                              
            $start=strpos($sw_ref_k,"reserve");
            $reserveFlag=substr($sw_ref_k,$start,7);
            if($reserveFlag=='reserve' && $flag==0){
              $flag=1;
            }                                
            if (array_key_exists($sw_ref_k,$bulk_players_track))
            {

              foreach ($bulk_players_track[$sw_ref_k]['data'] as $srno1 => $player1)
              {

                $prank_k_m="";
                if($player1->player_rank=='Other')
                  $prank_k_m=ucfirst($player1->player_rank_text);
                else
                  $prank_k_m=ucfirst($player1->player_rank);
                if ($srno1 == 0)
                {
                  if($flag==1 && $showFlag==0){
                    $showFlag=1;
                    echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                  }
                  echo '<tr class="elder">';
                  if($reserveFlag=='reserve'){
                   echo '<td rowspan="'.($bulk_players_track[$sw_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                 }else{
                  echo '<td rowspan="'.($bulk_players_track[$sw_ref_k]['count']).'">'.(++$i).'.</td>';  
                }
                echo '<td rowspan="'.($bulk_players_track[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                echo '<td>'.(++$srno1).'.</td>';
                echo '<td>'.($prank_k_m).'</td>';
                if($reserveFlag=='reserve'){
                 echo '<td>'.($player1->player_name).'</td>';
               }else{
                echo '<td>'.($player1->player_name).'</td>';
              }   
              echo '<td rowspan="'.($bulk_players_track[$sw_ref_k]['count']).'"></td>';                                            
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
          {   if($count<16){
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
<?php if ($count_track > 0) { ?>
  <div class="box_tables">
    <div class="box_tables_text_only">
      <div class="certified_that">
        Certified that:-
      </div>
      <div class="certified_that_oaths">
        &nbsp;&nbsp;- All the competitors listed above have put in more than 03 months service in the police department. <br>
        &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
        &nbsp;&nbsp;- The entry fee for the above  Competition has been paid to the Organising Secretary, 
        68<sup>th</sup> All India Police Athletics Championship-2019.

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
    68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
    At Tau Devilal Stadium, Panchkula, Haryana
    03<sup>rd</sup> - 07<sup>TH</sup> March-2020
    <br> Track Event<br>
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
        Track Event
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
      <td align="left" style="font-weight:bold;">4. Name of the Asst. Manager</td>
      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
      <td align="left" style="border-bottom:1px solid black;">
       <?php echo $scpo_data_team_asst_mngr_f1 = $asst_team_manager_details; ?>
     </td>
   </tr>
   <tr>
    <td align="left" style="font-weight:bold;">5. Name of the Coach</td>
    <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
    <td align="left" style="border-bottom:1px solid black;">
      <?php echo $coach_details_women; ?>
    </td>
  </tr>
  <tr>
    <td align="left" style="font-weight:bold;">6. Name of the Asst. Coach</td>
    <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
    <td align="left" style="border-bottom:1px solid black;">
      <?php echo $asst_coach_details_women; ?>
    </td>
  </tr>
  <tr>
    <td align="left" style="font-weight:bold;">7. Name of the Captain</td>
    <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
    <td align="left" style="border-bottom:1px solid black;">
      <?php echo $team_captain_details; ?>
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

     if ($count_track_wm > 0)
     {
      $i=0;                           
      $count=0;
      $flag=0;
      $reserveFlag='';
      $showFlag=0;
      $slnoReserve=0;
      $i=0;
      foreach ($track_ref_data_wm as $sw_ref_k => $sw_ref_v)
      {
        $count++;                              
        $start=strpos($sw_ref_k,"reserve");
        $reserveFlag=substr($sw_ref_k,$start,7);
        if($reserveFlag=='reserve' && $flag==0){
          $flag=1;
        } 
        if (array_key_exists($sw_ref_k,$bulk_players_track_wm))
        {
          foreach ($bulk_players_track_wm[$sw_ref_k]['data'] as $srno1 => $player1)
          {
            $prank_k_w="";
            if($player1->player_rank=='Other')
              $prank_k_w=ucfirst($player1->player_rank_text);
            else
              $prank_k_w=ucfirst($player1->player_rank);
            if ($srno1 == 0)
            {
              if($flag==1 && $showFlag==0){
                $showFlag=1;
                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
              }
              echo '<tr class="elder">';
              if($reserveFlag=='reserve'){

               echo '<td rowspan="'.($bulk_players_track_wm[$sw_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
             }else{
              echo '<td rowspan="'.($bulk_players_track_wm[$sw_ref_k]['count']).'">'.(++$i).'.</td>';
            }
            echo '<td rowspan="'.($bulk_players_track_wm[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
            echo '<td>'.(++$srno1).'.</td>';
            echo '<td>'.($prank_k_w).'</td>';
            if($reserveFlag=='reserve'){
             echo '<td>'.($player1->player_name).'</td>';
           }else{
            echo '<td>'.($player1->player_name).'</td>';
          }
          echo '<td rowspan="'.($bulk_players_track_wm[$sw_ref_k]['count']).'"></td>';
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
      if($count<14){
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
<?php if ($count_track_wm > 0) { ?>
 <div class="box_tables">
   <div class="box_tables_text_only">
     <div class="certified_that">
       Certified that:-
     </div>
     <div class="certified_that_oaths">
      &nbsp;&nbsp;- All the competitors listed above have put in more than 03 months service in the police department. <br>
      &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
      &nbsp;&nbsp;- The entry fee for the above  Competition has been paid to the Organising Secretary, 
      68<sup>th</sup> All India Police Athletics Championship-2019.
    </div>
  </div>
</div>
<?php } ?>
<div class="box_signature">
 <?php echo $scpo_signature_pdf; ?>
</div>
</div>

<!-- Entry Form (Canoeing_men) -->

<pagebreak />
<div class="box_head_blocks page_orientation_portrait">
  <div class="box_heading">
    <div class="box_heading_text_only">
     68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
     At Tau Devilal Stadium, Panchkula, Haryana
     03<sup>rd</sup> - 07<sup>TH</sup> March-2020
     <br> Field Event<br>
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
          Track Event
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
        <td align="left" style="font-weight:bold;">4. Name of the Asst. Manager</td>
        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
        <td align="left" style="border-bottom:1px solid black;">
         <?php echo $scpo_data_team_asst_mngr_f1 = $asst_team_manager_details; ?>
       </td>
     </tr>
     <tr>
      <td align="left" style="font-weight:bold;">5. Name of the Coach</td>
      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
      <td align="left" style="border-bottom:1px solid black;">
        <?php echo $coach_details; ?>
      </td>
    </tr>
    <tr>
      <td align="left" style="font-weight:bold;">6. Name of the Asst. Coach</td>
      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
      <td align="left" style="border-bottom:1px solid black;">
        <?php echo $asst_coach_details; ?>
      </td>
    </tr>
    <tr>
      <td align="left" style="font-weight:bold;">7. Name of the Captain</td>
      <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
      <td align="left" style="border-bottom:1px solid black;">
        <?php echo $team_captain_details; ?>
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

      if ($count_field > 0)
      {
        $j=0;                                                     
        $count=0;
        $flag=0;
        $reserveFlag='';
        $showFlag=0;
        $slnoReservej=0;

        foreach ($field_ref_data as $dv_ref_k => $dv_ref_v)
        {
          $count++;                              
          $start=strpos($dv_ref_k,"reserve");
          $reserveFlag=substr($dv_ref_k,$start,7);
          if($reserveFlag=='reserve' && $flag==0){
            $flag=1;
          } 
          if (array_key_exists($dv_ref_k,$bulk_players_field))
          {
            foreach ($bulk_players_field[$dv_ref_k]['data'] as $srno2 => $player2)
            {
              $prank_c_m="";
              if($player2->player_rank=='Other')
                $prank_c_m=ucfirst($player2->player_rank_text);
              else
                $prank_c_m=ucfirst($player2->player_rank);
              if ($srno2 == 0)
              {
                if($flag==1 && $showFlag==0){
                  $showFlag=1;
                  echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                }
                echo '<tr class="elder">';
                if($reserveFlag=='reserve'){
                  echo '<td rowspan="'.($bulk_players_field[$dv_ref_k]['count']).'">'.(++$slnoReservej).'.</td>';
                }else{
                  echo '<td rowspan="'.($bulk_players_field[$dv_ref_k]['count']).'">'.(++$j).'.</td>';  
                }
                echo '<td rowspan="'.($bulk_players_field[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                echo '<td>'.(++$srno2).'.</td>';
                echo '<td>'.($prank_c_m).'</td>';
                if($reserveFlag=='reserve'){
                 echo '<td>'.($player2->player_name).'</td>';
               }else{
                echo '<td>'.($player2->player_name).'</td>';
              }
              echo '<td rowspan="'.($bulk_players_field[$dv_ref_k]['count']).'"></td>';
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
          if($count<9){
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
<?php if ($count_field > 0) { ?>
  <div class="box_tables">
    <div class="box_tables_text_only">
      <div class="certified_that">
        Certified that:-
      </div>
      <div class="certified_that_oaths">
       &nbsp;&nbsp;- All the competitors listed above have put in more than 03 months service in the police department. <br>
       &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
       &nbsp;&nbsp;- The entry fee for the above  Competition has been paid to the Organising Secretary, 
       68<sup>th</sup> All India Police Athletics Championship-2019.
     </div>
   </div>
 </div>
<?php } ?>
<div class="box_signature">
  <?php echo $scpo_signature_pdf; ?>
</div>
</div>

<!-- Entry Form (Canoeing_women) -->

<pagebreak />
<div class="box_head_blocks page_orientation_portrait">
  <div class="box_heading">
    <div class="box_heading_text_only">
      68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
      At Tau Devilal Stadium, Panchkula, Haryana
      03<sup>rd</sup> - 07<sup>TH</sup> March-2020
      <br>
      Field Event<br>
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
            Track Event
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
          <td align="left" style="font-weight:bold;">4. Name of the Asst. Manager</td>
          <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
          <td align="left" style="border-bottom:1px solid black;">
           <?php echo $scpo_data_team_asst_mngr_f1 = $asst_team_manager_details; ?>
         </td>
       </tr>
       <tr>
        <td align="left" style="font-weight:bold;">5. Name of the Coach</td>
        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
        <td align="left" style="border-bottom:1px solid black;">
          <?php echo $coach_details_women; ?>
        </td>
      </tr>
      <tr>
        <td align="left" style="font-weight:bold;">6. Name of the Asst. Coach</td>
        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
        <td align="left" style="border-bottom:1px solid black;">
          <?php echo $asst_coach_details_women; ?>
        </td>
      </tr>
      <tr>
        <td align="left" style="font-weight:bold;">7. Name of the Captain</td>
        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
        <td align="left" style="border-bottom:1px solid black;">
          <?php echo $team_captain_details; ?>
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
      if ($count_field_wm > 0)
      {
       $count=0;
       $flag=0;
       $reserveFlag='';
       $showFlag=0;
       $slnoReservej=0;
       $j=0;
       foreach ($field_ref_data_wm as $dv_ref_k => $dv_ref_v)
       {
         $count++;                              
         $start=strpos($dv_ref_k,"reserve");
         $reserveFlag=substr($dv_ref_k,$start,7);
         if($reserveFlag=='reserve' && $flag==0){
           $flag=1;
         }
         if (array_key_exists($dv_ref_k,$bulk_players_field_wm))
         {
           foreach ($bulk_players_field_wm[$dv_ref_k]['data'] as $srno2 => $player2)
           {
             $prank_c_w="";
             if($player2->player_rank=='Other')
               $prank_c_w=ucfirst($player2->player_rank_text);
             else
               $prank_c_w=ucfirst($player2->player_rank);
             if ($srno2 == 0)
             {
               if($flag==1 && $showFlag==0){
                 $showFlag=1;
                 echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
               }
               echo '<tr class="elder">';
               if($reserveFlag=='reserve'){
                 echo '<td rowspan="'.($bulk_players_field_wm[$dv_ref_k]['count']).'">'.(++$slnoReservej).'.</td>';
               }else{
                 echo '<td rowspan="'.($bulk_players_field_wm[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
               }

               echo '<td rowspan="'.($bulk_players_field_wm[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
               echo '<td>'.(++$srno2).'.</td>';
               echo '<td>'.($prank_c_w).'</td>';

               if($reserveFlag=='reserve'){
                echo '<td>'.($player2->player_name).'</td>';
              }else{
               echo '<td>'.($player2->player_name).'</td>';
             }

             echo '<td rowspan="'.($bulk_players_field_wm[$dv_ref_k]['count']).'"></td>';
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
         if($count<9){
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
<?php if ($count_field_wm > 0) { ?>
  <div class="box_tables">
    <div class="box_tables_text_only">
      <div class="certified_that">
        Certified that:-
      </div>
      <div class="certified_that_oaths">
       &nbsp;&nbsp;- All the competitors listed above have put in more than 03 months service in the police department. <br>
       &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
       &nbsp;&nbsp;- The entry fee for the above  Competition has been paid to the Organising Secretary, 
       68<sup>th</sup> All India Police Athletics Championship-2019.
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
      68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
      At Tau Devilal Stadium, Panchkula, Haryana
      03<sup>rd</sup> - 07<sup>TH</sup> March-2020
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
          <th>Subedar</th>
          <th>Major</th>
          <th>Other</th>
          <th>Total</th>
        </tr>
        <tr>
         <td>Track Event</td>
         <td><?php echo $composition_of_party['track']['GO']; ?></td>
         <td><?php echo $composition_of_party['track']['INSP']; ?></td>
         <td><?php echo $composition_of_party['track']['SI']; ?></td>
         <td><?php echo $composition_of_party['track']['ASI']; ?></td>
         <td><?php echo $composition_of_party['track']['Head Constable']; ?></td>
         <td><?php echo $composition_of_party['track']['Constable']; ?></td>
         <td><?php echo $composition_of_party['track']['Class IV']; ?></td>
         <td><?php echo $composition_of_party['track']['Subedar']; ?></td>
         <td><?php echo $composition_of_party['track']['Major']; ?></td>
         <td><?php echo $composition_of_party['track']['Other']; ?></td>
         <td><?php echo $composition_of_party['track']['Total']; ?></td>
       </tr>
       <tr>
         <td>Field Event</td>
         <td><?php echo $composition_of_party['field']['GO']; ?></td>
         <td><?php echo $composition_of_party['field']['INSP']; ?></td>
         <td><?php echo $composition_of_party['field']['SI']; ?></td>
         <td><?php echo $composition_of_party['field']['ASI']; ?></td>
         <td><?php echo $composition_of_party['field']['Head Constable']; ?></td>
         <td><?php echo $composition_of_party['field']['Constable']; ?></td>
         <td><?php echo $composition_of_party['field']['Class IV']; ?></td>
         <td><?php echo $composition_of_party['field']['Subedar']; ?></td>
         <td><?php echo $composition_of_party['field']['Major']; ?></td>
         <td><?php echo $composition_of_party['field']['Other']; ?></td>
         <td><?php echo $composition_of_party['field']['Total']; ?></td>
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
        <td><?php echo $composition_of_party['grand_total']['Subedar']; ?></td>
        <td><?php echo $composition_of_party['grand_total']['Major']; ?></td>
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

    <!-- 
    Composition of Contingent
  --> 

  <pagebreak />
  <div class="box_head_blocks">
    <div class="box_heading">
      <div class="box_heading_text_only">
       68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
       At Tau Devilal Stadium, Panchkula, Haryana
       03<sup>rd</sup> - 07<sup>TH</sup> March-2020<br>
       Composition of Contingent
     </div>          

     <div class="box_tables">
      <div class="box_tables_table_only">

        <table cellspacing="0" style="width:100%" class="tdp5">

          <tr>
            <td width="5%">1.</td>
            <td width="20%">Name of State/UT</td>
            <td colspan="11"><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
          </tr>
          <tr>
            <td width="5%">2.</td>
            <td width="20%">Name of Manager</td>
            <td colspan="11"><?php echo $team_manager_details; ?></td>
          </tr>
          <tr>
            <td width="5%">3.</td>
            <td width="20%">Name of Captain</td>
            <td colspan="11"><?php echo $team_captain_details; ?></td>
          </tr>
          <tr>
            <td width="5%">4.</td>
            <td width="20%">Date & Mode<br>of Arrival<br>(By Air/Train/Road)</td>
            <td colspan="11">-</td>
          </tr>
          <tr>
            <td width="5%" rowspan="9">5.</td>
            <td width="20%" rowspan="9">Strength of<br>Team</td>                            
            <td><b>Event</b></td>
            <td><b>GO</b></td>
            <td><b>INSP</b></td>
            <td><b>SI</b></td>
            <td><b>ASI</b></td>
            <td><b>Head</b> <br> <b>Constable</b></td>
            <td><b>Constable</b></td>
            <td><b>Class IV</b></td>
            <td><b>Subedar</b></td>
            <td><b>Major</b></td>
            <td><b>Other</b></td>                            
          </tr>
          <tr>
            <td>Admin Staff</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>

          </tr>
          <tr>
            <td>Track(Men)</td>
            <td><?php echo $trmgo=$composition_of_party['track_m']['GO']; ?></td>
            <td><?php echo $trminsp=$composition_of_party['track_m']['INSP']; ?></td>
            <td><?php echo $trmsi=$composition_of_party['track_m']['SI']; ?></td>
            <td><?php echo $tmmasi=$composition_of_party['track_m']['ASI']; ?></td>
            <td><?php echo $trmhc=$composition_of_party['track_m']['Head Constable']; ?></td>
            <td><?php echo $trmc=$composition_of_party['track_m']['Constable']; ?></td>
            <td><?php echo $trmciv=$composition_of_party['track_m']['Class IV']; ?></td>
            <td><?php echo $trmcsub=$composition_of_party['track_m']['Subedar']; ?></td>
            <td><?php echo $trmcmaj=$composition_of_party['track_m']['Major']; ?></td>
            <td><?php echo $trmo=$composition_of_party['track_m']['Other']; ?></td>

          </tr>
          <tr>
            <td>Track<br>(Women)</td>
            <td><?php echo $composition_of_party['track_w']['GO']; ?></td>
            <td><?php echo $composition_of_party['track_w']['INSP']; ?></td>
            <td><?php echo $composition_of_party['track_w']['SI']; ?></td>
            <td><?php echo $composition_of_party['track_w']['ASI']; ?></td>
            <td><?php echo $composition_of_party['track_w']['Head Constable']; ?></td>
            <td><?php echo $composition_of_party['track_w']['Constable']; ?></td>
            <td><?php echo $composition_of_party['track_w']['Class IV']; ?></td>
            <td><?php echo $composition_of_party['track_w']['Subedar']; ?></td>
            <td><?php echo $composition_of_party['track_w']['Major']; ?></td>
            <td><?php echo $composition_of_party['track_w']['Other']; ?></td>

          </tr>
          <tr>
            <td>Field(Men)</td>
            <td><?php echo $composition_of_party['field_m']['GO']; ?></td>
            <td><?php echo $composition_of_party['field_m']['INSP']; ?></td>
            <td><?php echo $composition_of_party['field_m']['SI']; ?></td>
            <td><?php echo $composition_of_party['field_m']['ASI']; ?></td>
            <td><?php echo $composition_of_party['field_m']['Head Constable']; ?></td>
            <td><?php echo $composition_of_party['field_m']['Constable']; ?></td>
            <td><?php echo $composition_of_party['field_m']['Class IV']; ?></td>
            <td><?php echo $composition_of_party['field_m']['Subedar']; ?></td>
            <td><?php echo $composition_of_party['field_m']['Major']; ?></td>
            <td><?php echo $composition_of_party['field_m']['Other']; ?></td>

          </tr>
          <tr>
            <td>Field<br>(women)</td>
            <td><?php echo $composition_of_party['field_w']['GO']; ?></td>
            <td><?php echo $composition_of_party['field_w']['INSP']; ?></td>
            <td><?php echo $composition_of_party['field_w']['SI']; ?></td>
            <td><?php echo $composition_of_party['field_w']['ASI']; ?></td>
            <td><?php echo $composition_of_party['field_w']['Head Constable']; ?></td>
            <td><?php echo $composition_of_party['field_w']['Constable']; ?></td>
            <td><?php echo $composition_of_party['field_w']['Class IV']; ?></td>
            <td><?php echo $composition_of_party['field_w']['Subedar']; ?></td>
            <td><?php echo $composition_of_party['field_w']['Major']; ?></td>
            <td><?php echo $composition_of_party['field_w']['Other']; ?></td>

          </tr>
          <tr>
            <td>Decathlon</td>
            <td><?php echo $composition_of_party['decathlo_m']['GO']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['INSP']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['SI']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['ASI']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['Head Constable']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['Constable']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['Class IV']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['Subedar']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['Major']; ?></td>
            <td><?php echo $composition_of_party['decathlo_m']['Other']; ?></td>

          </tr>
          <tr>
            <td>Marathon</td>
            <td><?php echo $composition_of_party['marathon_m']['GO']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['INSP']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['SI']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['ASI']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['Head Constable']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['Constable']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['Class IV']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['Subedar']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['Major']; ?></td>
            <td><?php echo $composition_of_party['marathon_m']['Other']; ?></td>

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
            <td><?php echo $composition_of_party['grand_total']['Subedar']; ?></td>
            <td><?php echo $composition_of_party['grand_total']['Major']; ?></td>
            <td><?php echo $composition_of_party['grand_total']['Other']; ?></td>


          </tr>

          <tr>
            <td width="5%" rowspan="2">6.</td>
            <td width="20%" rowspan="2">Nos of teams members for which messing is required as per clause para no.6</td>
            <td colspan="5"><b>Officers</b></td>
            <td colspan="3"><b>SO,s</b></td>
            <td colspan="3"><b>OR,s</b></td>
          </tr>
          <tr>
            <td colspan="5">
              <?php echo  $officersmes; ?>

            </td>
            <td colspan="3"><?php echo $sosmes; ?></td>
            <td colspan="3">
              <?php echo  $orsmes; ?>                               
            </td>
          </tr>
          <tr>
            <td width="5%" rowspan="2">7.</td>
            <td width="20%" rowspan="2">Nos of teams members for which bedding required as per clause para no.6</td>
            <td colspan="6"><b>SO,s</b></td>
            <td colspan="6"><b>OR,s</b></td>
          </tr>
          <tr>
            <td colspan="6"><?php echo $sosbed; ?></td>
            <td colspan="6"> <?php echo  $orsbed; ?></td>
          </tr>
          <tr>
            <td width="5%">8.</td>
            <td width="20%">Particulars of<br>officers of any<br>rank likely to<br>visit</td>
            <td colspan="11"><?php echo $visiting_officers_details;
            echo " ( ".$visiting_officers_details_designation." ) ";
            ?></td>
          </tr>

        </table>
      </div>
    </div>
    <div class="crtfiedThat text-center">
      <strong>*The competent authority should not be below the rank of an Inspector General of Police.</strong>
    </div>
    <div class="box_signature">
      <?php echo $scpo_signature_pdf; ?>
    </div>
  </div>
</div>


<!-- Composition of team -->
<pagebreak />
<div class="box_head_blocks">
  <div class="box_heading">
    <div class="box_heading_text_only">

      68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
      At Tau Devilal Stadium, Panchkula, Haryana
      03<sup>rd</sup> - 07<sup>TH</sup> March-2020

      <br> Composition of Team
    </div>
  </div>

  <div class="box_tables">
   <div class="box_tables_table_only">
     <table cellspacing="0" style="width:100%" class="tdp5">
      <tr>
        <th>Team Manager</th>
        <th>Asst. Team Manager</th>
        <th>I/C</th>
        <th>Coach Men</th>
        <th>Coach Women</th>
        <th>Asst. Coach Men</th>
        <th>Asst. Coach Women</th>                           
        <th>Visiting Officers</th>
        <th>Other Staff Men</th>
        <th>Other Staff Women</th>
        <th>Total</th> 
      </tr>

      <tr>
      <td><?php echo $tm= $scpo_data_team_mngr_f1?1:0; ?> </td>
      <td><?php echo $asstm= $scpo_data_team_asst_mngr_f1?1:0; ?> </td>
      <td><?php echo $tc= $team_captain_details?1:0; ?> </td>
      <td><?php echo $cm= $coach_details?1:0; ?> </td>
      <td><?php echo $cw= $coach_details_women?1:0; ?> </td>
      <td><?php echo $acm= $asst_coach_details?1:0; ?> </td>
      <td><?php echo $acw= $asst_coach_details_women?1:0; ?> </td>
      <td><?php echo $vo= $visiting_officers_details?1:0; ?> </td>
      <td><?php echo $othm= $no_of_ofcl_staff_men; ?> </td>
      <td><?php echo $othw= $no_of_ofcl_staff_women; ?> </td>
      <td><?php echo $total= $tm+$asstm+$tc+$cm+$cw+$acm+$acw+$vo+$othm+$othw; ?> </td>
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
      68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
      At Tau Devilal Stadium, Panchkula, Haryana
      03<sup>rd</sup> - 07<sup>TH</sup> March-2020

      <br> NOMINAL ROLL
    </div>
  </div>
  <div class="box_tables">
    <div class="box_tables_table_only">
      <table cellspacing="0" style="width:100%" class="tdp5">
        <tr>
          <th>Sl.No.</th>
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
        68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
        At Tau Devilal Stadium, Panchkula, Haryana
        03<sup>rd</sup> - 07<sup>TH</sup> March-2020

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
     68<sup>TH</sup> ALL INDIA POLICE Athletics CHAMPIONSHIP-2019 <br>
     At Tau Devilal Stadium, Panchkula, Haryana
     03<sup>rd</sup> - 07<sup>TH</sup> March-2020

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
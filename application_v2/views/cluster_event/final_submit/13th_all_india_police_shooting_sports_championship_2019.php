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
    <!-- Entry Form -->
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                13<sup>TH</sup> ALL INDIA POLICE SHOOTING (SPORTS) CHAMPIONSHIP-2019 <br>
                Held At Pune,Maharashtra <br>
                (13<sup>TH</sup> TO 18<sup>TH</sup> JANAUARY, 2020) <br>
                <br> ENTRY FORM
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <?php $white_spc_20='&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;'; ?>
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the STATE/CPO/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $team_manager_details; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">3. Team Manager Designation</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $team_manager_details_designation; ?>
                        </td>
                    </tr>
                    <!-- Wrestling Male -->
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Name of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $team_captain_details; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Team Captain Designation</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $team_captain_details_designation; ?>
                        </td>
                    </tr>
                  
                    
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- List of Competitors -->
    <?php if ($count > 0) { ?>
    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                13<sup>TH</sup> ALL INDIA POLICE SHOOTING (SPORTS) CHAMPIONSHIP-2019 <br>
                Held At Pune,Maharashtra <br>
                (13<sup>TH</sup> TO 18<sup>TH</sup> JANAUARY, 2020) <br>

                <br> LIST OF COMPETITORS
            </div>
        </div>
        <div class="box_tables">
            <?php
            foreach ($categories as $catg_key => $catg_value)
            {
                ?>
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <thead>
                            <tr>
                                <th colspan="3">
                                    <?php echo $catg_value; ?>
                                </th>
                            </tr>
                            <tr>
                                <th>Sl.No.</th>
                                <th colspan="2">Rank & Name of the Competitor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (array_key_exists($catg_key,$players))
                            {
                                foreach ($players[$catg_key] as $srno => $player)
                                {
                                    $prank="";
                                    if($player->player_rank=='Other')
                                        $prank=ucfirst($player->player_rank_text);
                                    else
                                        $prank=ucfirst($player->player_rank);
                                    echo
                                    '<tr>
                                    <td align="center">'.++$srno.'.</td>
                                    <td align="center">'.$prank.'</td>
                                    <td>'.$player->player_name.'</td>
                                    </tr>';
                                }
                            }
                            else
                            {
                                echo '<tr><td></td><td colspan="2" align="center">N/A</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php
            }
            ?>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <div class="certified_that">
                    Certified that:-
                </div>
                <div class="certified_that_oaths">
                    &nbsp;&nbsp;- All the competitors listed above are bonafide members of the <b><?php echo $scpo_data['inst_name']; ?></b> and are borne on strength of the Organization as on date. <br>
                    &nbsp;&nbsp;- The entry fees amount to Rs. _____________/- (Rupees ___________________________ only) for the above competitors have been paid  to the Organising Secretary, 
                        13<sup>th</sup> All India Police Shooting(Sports) Championship-2019. Vide DD/Cash date _______________. <br>
                    
                </div>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <?php } ?>

  <!-- Travel Plan -->
  <?php if (count($travel_plan)>0) { ?>
  <pagebreak />
  <div class="box_head_blocks">
      <div class="box_heading">
          <div class="box_heading_text_only">
           13<sup>TH</sup> ALL INDIA POLICE SHOOTING (SPORTS) CHAMPIONSHIP-2019 <br>
           Held At Pune,Maharashtra <br>
           (13<sup>TH</sup> TO 18<sup>TH</sup> JANAUARY, 2020) <br>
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
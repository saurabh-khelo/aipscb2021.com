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
</style>
<div class="box_first">
    <!-- Entry Form -->
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                20th All India Police Band Competition-2019
                <br> organized by RPF
                <br> at Secunderabad from 19th to 23rd February 2020<br>

                <br> ENTRY FORM
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table style="width:100%;">
                    <tr>
                        <td align="center">
                            <?php $white_spc_20='&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;'; ?>
                            <table cellpadding="5" cellspacing="10" class="eform">
                                <tr>
                                    <td align="left" style="font-weight:bold;">1. Name of the CPO/U.T./State</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                        $isset_scpo_d = isset($scpo_data);
                                        $cpo = ($isset_scpo_d && isset($scpo_data['inst_name']));
                                        echo $cpo ? $scpo_data['inst_name'] : $white_spc_20;
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" style="font-weight:bold;">2. Name of the Team Manager</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                        $tmngr = $team_manager_details;
                                        echo $tmngr;
                                        ?>
                                    </td>
                                </tr>
                              <!--   <tr>
                                    <td align="left" style="font-weight:bold;">3. Name of the Doctor/Physiotherapist</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                       // echo ($isset_scpo_d && isset($scpo_data['team_doc_f1']))?$scpo_data['team_doc_f1']:$white_spc_20;
                                        ?>
                                    </td>
                                </tr> -->
                                <!-- <tr>
                                    <td align="left" style="font-weight:bold;">4. Name of the Coach</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                      //  $ca = ($isset_scpo_d && isset($scpo_data['coach_a_f1']));
                                       // echo $ca ? $scpo_data['coach_a_f1'] : $white_spc_20;
                                        ?>
                                    </td>
                                </tr> -->
                                <!-- <tr>
                                    <td align="left" style="font-weight:bold;">5. Name of the Asstt. Coach</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                      //  $cb = ($isset_scpo_d && isset($scpo_data['coach_b_f1']));
                                      //  echo $cb ? $scpo_data['coach_b_f1'] : $white_spc_20;
                                        ?>
                                    </td>
                                </tr> -->
                                <tr>
                                    <td align="left" style="font-weight:bold;">6. Name of the Team Band Master</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                        $tc = $team_captain_details;
                                        echo $tc ;
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <?php if ($count_brass>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    List of Competitors(BRASS BAND)
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Rank</th>
                            <th>Gender</th>
                            <th>Team</th>
                            <th></th>
                        </tr>
                        <?php
                        foreach ($players_brass as $srno => $player)
                        {
                            if ($player->player_gender == 1)
                            {
                                if ( ! in_array($player->player_id,$men))
                                {
                                    $men[]=$player->player_id;
                                }
                                $gender = 'Men';
                            }
                            else if ($player->player_gender == 2)
                            {
                                if ( ! in_array($player->player_id,$women))
                                {
                                    $women[]=$player->player_id;
                                }
                                $gender = 'Women';
                            }
                            $prank_brass="";
                            if($player->player_rank=='Other')
                                $prank_brass=ucfirst($player->player_rank_text);
                            else
                                $prank_brass=ucfirst($player->player_rank);
                            echo
                            '<tr>
                                <td style="text-align:center;">'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td style="text-align:center;">'.$prank_brass.'</td>
                                <td style="text-align:center;">'.$gender.'</td>
                                <td>'.(array_key_exists($player->player_event,$event_name) ? $event_name[$player->player_event] : '').'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index_brass==1) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are bonafide members of <?php echo $scpo_data['inst_name']; ?> and borne on the strength of the organization as on date. <br>
                    &nbsp;&nbsp;- All competitors have completed more than three months of continuous services as on 18.02.2020. <br>
                    &nbsp;&nbsp;- The entry fee amount of______(Rupees___________________________) only for the above competitors have been paid to organizing Secretary of, 20th All India Police Band Competition-2019 vide DD No._________ dated:__________..
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <?php if ($count_pipe>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    List of Competitors(PIPE BAND)
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Rank</th>
                            <th>Gender</th>
                            <th>Team</th>
                            <th></th>
                        </tr>
                        <?php
                        foreach ($players_pipe as $srno => $player)
                        {
                            if ($player->player_gender == 1)
                            {
                                if ( ! in_array($player->player_id,$men))
                                {
                                    $men[]=$player->player_id;
                                }
                                $gender = 'Men';
                            }
                            else if ($player->player_gender == 2)
                            {
                                if ( ! in_array($player->player_id,$women))
                                {
                                    $women[]=$player->player_id;
                                }
                                $gender = 'Women';
                            }
                            $prank_pipe="";
                            if($player->player_rank=='Other')
                                $prank_pipe=ucfirst($player->player_rank_text);
                            else
                                $prank_pipe=ucfirst($player->player_rank);
                            echo
                            '<tr>
                                <td style="text-align:center;">'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td style="text-align:center;">'.$prank_pipe.'</td>
                                <td style="text-align:center;">'.$gender.'</td>
                                <td>'.(array_key_exists($player->player_event,$event_name) ? $event_name[$player->player_event] : '').'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index_pipe==1) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are bonafide members of <?php echo $scpo_data['inst_name']; ?> and borne on the strength of the organization as on date. <br>
                    &nbsp;&nbsp;- All competitors have completed more than three months of continuous services as on 18.02.2020. <br>
                    &nbsp;&nbsp;- The entry fee amount of______(Rupees___________________________) only for the above competitors have been paid to organizing Secretary of, 20th All India Police Band Competition-2019 vide DD No._________ dated:__________..
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <?php if ($count_bugler>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    List of Competitors(BUGLE CALLS)
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Rank</th>
                            <th>Gender</th>
                            <th>Team</th>
                            <th></th>
                        </tr>
                        <?php
                        foreach ($players_bugler as $srno => $player)
                        {
                            if ($player->player_gender == 1)
                            {
                                if ( ! in_array($player->player_id,$men))
                                {
                                    $men[]=$player->player_id;
                                }
                                $gender = 'Men';
                            }
                            else if ($player->player_gender == 2)
                            {
                                if ( ! in_array($player->player_id,$women))
                                {
                                    $women[]=$player->player_id;
                                }
                                $gender = 'Women';
                            }
                            $prank_bugler="";
                            if($player->player_rank=='Other')
                                $prank_bugler=ucfirst($player->player_rank_text);
                            else
                                $prank_bugler=ucfirst($player->player_rank);
                            echo
                            '<tr>
                                <td style="text-align:center;">'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td style="text-align:center;">'.$prank_bugler.'</td>
                                <td style="text-align:center;">'.$gender.'</td>
                                <td>'.(array_key_exists($player->player_event,$event_name) ? $event_name[$player->player_event] : '').'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index_bugler==1) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are bonafide members of <?php echo $scpo_data['inst_name']; ?> and borne on the strength of the organization as on date. <br>
                    &nbsp;&nbsp;- All competitors have completed more than three months of continuous services as on 18.02.2020. <br>
                    &nbsp;&nbsp;- The entry fee amount of______(Rupees___________________________) only for the above competitors have been paid to organizing Secretary of, 20th All India Police Band Competition-2019 vide DD No._________ dated:__________..
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Nominal Roll -->
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                20th All India Police Band Competition-2019
                <br> organized by RPF
                <br> at Secunderabad from 19th to 23rd February 2020<br>

                <br> NOMINAL ROLL
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th colspan="7">
                            20th All India Police Band Competition 2019
                        </th>
                    </tr>
                    <tr>
                        <th rowspan="2">S.No.</th>
                        <th rowspan="2">Participating State/CPO</th>
                        <th rowspan="2">Team Manager</th>
                        <th rowspan="2">I/C</th>
                        <th colspan="3">Band</th>
                    </tr>
                    <tr>
                        
                        <th>Men</th>
                        <th>Women</th>
                    </tr>
                    <tr>
                        <td align="center">1.</td>
                        <td align="center"><?php echo $cpo?1:0; ?></td>
                        <td align="center"><?php echo $tmngr?1:0; ?></td>
                        <td align="center"><?php echo $tc?1:0; ?></td>
                        
                        <td align="center"><?php echo count($men); ?></td>
                        <td align="center"><?php echo count($women); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Nominal Roll Rank-wise Breakup -->
    <?php if (count($nominal_roll_rankwise)>0) { ?>
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                20th All India Police Band Competition-2019
                <br> organized by RPF
                <br> at Secunderabad from 19th to 23rd February 2020<br>

                <br> NOMINAL ROLL RANKWISE BREAKUP
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>S.No.</th>
                        <th>Participating State/CPO</th>
                        <th>GO's</th>
                        <th>INSP/SI/ASI</th>
                        <th>Head Constable</th>
                        <th>Constable</th>
                        <th>Class IV</th>
                        <th>Other</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td align="center">1.</td>
                        <td align="center">Band (Men)</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['men']['INSP']+$nominal_roll_rankwise['men']['SI']+$nominal_roll_rankwise['men']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td align="center">1.</td>
                        <td align="center">Band (Women)</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['women']['INSP']+$nominal_roll_rankwise['women']['SI']+$nominal_roll_rankwise['women']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['Total']; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <?php } ?>

    <!-- Travel Plan -->
    <!-- Travel Plan -->
    <?php if (count($travel_plan)>0) { ?>
    <pagebreak />
   <div class="box_head_blocks">
           <div class="box_heading">
               <div class="box_heading_text_only">
                   20th All India Police Band Competition-2019
                   <br>Secunderabad<br>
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
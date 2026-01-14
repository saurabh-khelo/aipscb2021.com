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
                10th  All India Police Commando Championship - 2019
                <br> Maharashtra <br>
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
                                <tr>
                                    <td align="left" style="font-weight:bold;">4. Name of the Trainer</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                        $ca = $trainer_details;
                                        echo $ca;
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left" style="font-weight:bold;">3. Name of the Doctor/Physiotherapist</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                        echo $doctor_details;
                                        ?>
                                    </td>
                                </tr>
                           
                               
                                <tr>
                                    <td align="left" style="font-weight:bold;">6. Name of the Team Captain</td>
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

    <?php $event_aipscb_url = $this->config->item('event_aipscb_url');
     if ($count>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    List of Competitors
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="4" align="center">Rank & Name of the Competitor</th>
                        </tr>
                        <?php
                        foreach ($players as $srno => $player)
                        {
                            if ( ! in_array($player->player_id,$men))
                            {
                                $men[]=$player->player_id;
                            }
                              $prank_n_c="";
                            if($player->player_rank=='Other')
                                $prank_n_c=ucfirst($player->player_rank_text);
                            else
                                $prank_n_c=ucfirst($player->player_rank);
                            echo
                            '<tr>
                            <td align="center">'.++$srno.'.</td>
                            <td>'.$player->player_name.'</td>
                            <td>'.$prank_n_c.'</td>
                            <td align="center">-</td>
                            <td><img width="100" height="100" src='.($event_aipscb_url).($player->image_path.$player->image_name).' alt=""></td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==1) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                   
                    &nbsp;&nbsp;- It is certified that all the participants belongs to the <?php echo $scpo_data['inst_name']; ?> <br>
                    &nbsp;&nbsp;- All the participants are physically and mentally fit to participate in 10th All India Police Commando Competition - 2019 at Pune and that during the competition, if any participant sustains any injury/grievously hurt, Organizer (Maharashtra Police) will not be responsible for it. <br>
                    &nbsp;&nbsp;- All participants have completed a minimum of three month of continuous service in <?php echo $scpo_data['inst_name']; ?> and have not participated more than twice before in All India Police Commando Competition.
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
                10th All India Police Commando Championship - 2019
                <br> Maharashtra <br>
                <br>NOMINAL ROLL
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th colspan="6">
                            10th India Police Commando Championship - 2019
                        </th>
                    </tr>
                    <tr>
                        <th rowspan="2">S.No.</th>
                        <th rowspan="2">Participating State/CPO</th>
                        <th rowspan="2">Team Manager</th>
                        <th rowspan="2">I/C</th>
                        <th colspan="2">Commando</th>
                    </tr>
                    <tr>
                        <th>Trainer</th>
                        <th>Men</th>
                    </tr>
                    <tr>
                        <td align="center">1.</td>
                        <td align="center"><?php echo $cpo?1:0; ?></td>
                        <td align="center"><?php echo $tmngr?1:0; ?></td>
                        <td align="center"><?php echo $tc?1:0; ?></td>
                        <td align="center"><?php echo (($ca?1:0)) ?></td>
                        <td align="center"><?php echo count($men); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Ravi Player List -->

    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                10 th All India Police Commando Competition - 2019
                <br>To be held at Pune, Maharashtra<br>
                <br>(From 11th December to 21st December, 2019)
            </div>
        </div>
        <?php
        $event_aipscb_url = $this->config->item('event_aipscb_url');
        foreach ($players as $srno => $player)
        {
            $extra_field_data=json_decode($player->extra_field_data);
            
            ?>

        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th colspan="2" style="text-align: center;">Basic Information</th>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <th>Name to appear on Certificate</th>
                    </tr>
                    <tr>
                        <td><?php echo $player->player_name; ?></td>
                        <td><?php 
                            if(isset($extra_field_data) ){
                                echo  $extra_field_data->ex_certificate ;
                            }else{ 
                                echo"-";
                            }
                              ?></td>
                    </tr>
                    
                </table>
                <?php  $prank_r_d_m="";
                 if($player->player_rank=='Other')
                     $prank_r_d_m=ucfirst($player->player_rank_text);
                 else
                     $prank_r_d_m=ucfirst($player->player_rank);
                   ?>
                <table cellspacing="0" style="width:100%" class="tdp5">
                    
                        <tr>
                            <th width="33.33333%">Rank</th>
                            <th width="33.33333%">Gender (M/F)</th>
                            <th width="33.33333%">Mobile No.</th>
                        </tr>
                    
                   
                        <tr>
                            <td><?php echo $prank_r_d_m; ?></td>
                            <td>M</td>
                            <td><?php echo $player->player_phone; ?></td>
                        </tr>
                    
                </table>

                <table cellspacing="0" style="width:100%" class="tdp5">
                   
                        <tr>
                            <th>Year in which any AIPDM Award<br>won</th>
                            <th>Birth Date</th>
                            <th>Service Join<br>Date</th>
                        </tr>
                    
                   
                        <tr>
                            <td><?php 

                            if(isset($extra_field_data) ){
                                echo  $extra_field_data->ex_year ;
                            }else{ 
                                echo"-";
                            }

                            ?></td>
                            <td><?php echo $player->player_dob; ?></td>
                            <td><?php if(isset($extra_field_data) ){
                                echo  $extra_field_data->ex_jdate ;
                            }else{ 
                                echo"-";
                            } ?></td>
                        </tr>
                    
                </table>

                <table cellspacing="0" style="width:100%" class="tdp5">
                    
                        <tr>
                            <th width="50%">Photo</th>
                            <th width="50%">Address</th>
                        </tr>
                    
                        <tr>
                            <td><?php  $img = ($event_aipscb_url).($player->image_path.$player->image_name);
                               ?>
                               <img width="100" height="100" src="<?php echo $img; ?>" alt=""></td>
                            <td><?php echo $player->player_address; ?></td>
                        </tr>
                    
                </table>



            </div>
       
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    <?php } ?>
    </div>

    <!-- Ravi Player List End-->


    <!-- Travel Plan -->
    <?php if (count($travel_plan)>0) { ?>
    <pagebreak />
   <div class="box_head_blocks">
           <div class="box_heading">
               <div class="box_heading_text_only">
                   68th B.N. Mullik Memorial All India Police Football Championship - 2019
                   <br>Barrackpore<br>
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
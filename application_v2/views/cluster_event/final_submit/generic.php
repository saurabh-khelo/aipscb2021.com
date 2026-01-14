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
    <?php
    $cpo = (array_key_exists('inst_name',$scpo_data));
    $state_name = $cpo ? $scpo_data['inst_name'] : '';

    $second_section_start = '';
    $second_section_start .= '</table></td></tr></table></div></div>';
    $second_section_start .=' <div class="box_signature">';
    $second_section_start .= $scpo_signature_pdf;
    $second_section_start .= '</div></div>';
    $second_section_start .= '<pagebreak /><div class="box_head_blocks">';
    $second_section_start .= '<div class="box_heading">';
    $second_section_start .= '<div class="box_heading_text_only">';
    $second_section_start .= isset($event_full_name)?$event_full_name:"Entry Form";
    $second_section_start .= '<br>to be held at ';
    $second_section_start .= isset($event_location)?$event_location:"";
    $second_section_start .= '('.$state_cpo_name.')<br>';
    $second_section_start .= isset($event_from_to_date)?"From ".$event_from_to_date:"";
    $second_section_start .= '<br><br>ENTRY FORM<br><br>Officials Details</div></div>';
    $second_section_start .= '<div class="box_tables">';
    $second_section_start .= '<div class="box_tables_text_only">';
    $second_section_start .= '<table style="width:100%;">';
    $second_section_start .= '<tr><td align="center">';
    $second_section_start .= '<table cellpadding="5" cellspacing="10" class="eform">';
    ?>
    <!-- Entry Form -->
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>ENTRY FORM<br>
                <br>Officials Details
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
                                        $cpo = $state_name;
                                        echo $cpo ? $scpo_data['inst_name'] : $white_spc_20;
                                        ?>
                                    </td>
                                </tr>
                            <?php $no = 2; $count_other_staff = 0; $team_manager_details = 0; $count_participate_as_player = 0;
                            foreach($member_full_details as $key => $og_details){

                                if($og_details["field_title"]=="team_manager_details" && !empty($og_details["name_of_member"])){$team_manager_details=1;}
                                if($og_details["is_other_staff"]=="1"){ $count_other_staff +=1; }
                                
                                if(isset($participate_as_player_list[$key]) && ($participate_as_player_list[$key]["participate_as_player"]=="1")){ $count_participate_as_player +=1; } ?>
                                <?php if($no % 12 == 0){echo $second_section_start;} ?>        
                                <tr>
                                    <td align="left" style="font-weight:bold;"><?php echo $no.'. '.$og_details['member_label'];
                                      $no++; ?></td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php echo $staff_name = $og_details['name_of_member']; ?>
                                    </td>
                                </tr>
                                <?php if($no % 12 == 0){echo $second_section_start;} ?>
                                <tr>
                                <?php $pattern = '/Name/i';
                                    $mobile_label = preg_replace($pattern, ' ', $og_details['member_label']);  ?>
                                    <td align="left" style="font-weight:bold;"><?php echo $no.'. Mobile No. of '.$mobile_label; 
                                    $no++; ?></td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?= $og_details['mobile_no']; ?>
                                    </td>
                                </tr>
                                <?php if($og_details["field_title"]=="team_manager_details"){ ?>
                                <?php if($no % 12 == 0){echo $second_section_start;} ?>
                                <tr>
                                    <td align="left" style="font-weight:bold;"><?php echo $no.'. Team Manager Rank '; $no++; ?></td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;"><?php echo isset($team_manager_designation)?$team_manager_designation:'-'; ?></td>
                                </tr>   

                                <?php }

                                 } ?>
                                 <!-- List of Officials/Staff -->
                                <?php
                                if ($no_of_ofcl_staff > 0)
                                { 
                                    foreach ($official_staff as $srno => $ofcl_staf)
                                    {   $count_other_staff +=1;
                                        if($no % 12 == 0){echo $second_section_start;}
                                        echo '<tr>';
                                        echo '<td align="left" style="font-weight:bold;">'.$no.'. Support Staff/Official Name</td>';
                                        /*echo '<td>';echo $ofcl_staf['rank'];echo '</td>';*/
                                        echo '<td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>';
                                        echo '<td align="left" style="border-bottom:1px solid black;">';echo $ofcl_staf['name'];echo '</td>';
                                        /*echo '<td>';echo $ofcl_staf['gender']==1?'Male':'Female';echo '</td>';
                                        echo '<td>';echo $ofcl_staf['role'];echo '</td>';*/
                                        echo '</tr>';
                                        $no++; 
                                    }
                                                    
                                } ?>
                               
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
<?php  if ($available_sports_list_in_event>0) { 

    foreach($available_sports_list_in_event as $sport_db_name => $sport_name){ ?>

        <!-- For Men Competitors List -->
        <pagebreak />
        <div class="box_head_blocks page_orientation_landscape">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                    <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                    <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                    <br> List of Competitors (<?= $sport_name ?>-Male)
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th style="width:10%;text-align:left;">Sr.No.</th>
                            <th style="width:10%;text-align:left;">Rank</th>
                            <th style="width:10%;text-align:left;">Name of the Participant</th>
                            <th style="width:10%;text-align:left;">Category/Event</th>
                        </tr>
                        <?php $snomale = 1;
                        if(!empty($players[$sport_db_name]['male'])){
                            foreach ($players[$sport_db_name]['male'] as $player)
                            {  
                               
                                if ( ! in_array($player->player_id,$men))
                                {
                                    $men[]=$player->player_id;
                                }

                                $prank="";
                                if($player->player_rank=='Other')
                                    $prank=isset($player->player_rank_text)?ucfirst($player->player_rank_text):'-';
                                else
                                    $prank=ucfirst($player->player_rank);
                                
                                echo
                                '<tr>
                                    <td>'.$snomale++.'.</td>
                                    <td>'.$prank.'</td>
                                    <td>'.$player->player_name.'</td>
                                    <td>'.$this->entry_form_lib->get_event_text($player->player_event,$event_id,$sport_db_name).'</td>
                                   
                                </tr>';
                            }
                        } else { echo "<tr><td>-</td><td>-</td><td>-</td><td>-</td></tr>"; } ?>
                </table>
            </div>
            <?php if ($certified_that_index == 1) { ?>
            <div class="box_tables_text_only">
                <div class="certified_that">
                            Certified that:-
                </div>
            </div>
            <div class="box_tables_text_only">
                 &nbsp;&nbsp;- All the competitors listed above have put in more than 03 months service in the police Department. <br>
                 &nbsp;&nbsp;- All competitors listed above have completed 18 years of age.<br>
                 &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?><br>
            </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
    </div>
    <!-- For Women Competitors List -->
    <pagebreak />
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br> List of Competitors (<?= $sport_name ?>-Female)
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th style="width:10%;text-align:left;">Sr.No.</th>
                        <th style="width:10%;text-align:left;">Rank</th>
                        <th style="width:10%;text-align:left;">Name of the Participant</th>
                        <th style="width:10%;text-align:left;">Category/Event</th>
                    </tr>
                    <?php $snofemale = 1;
                    if(!empty($players[$sport_db_name]['female'])){

                        foreach ($players[$sport_db_name]['female'] as $player)
                        {  
                            
                            if ( ! in_array($player->player_id,$women))
                            {
                                $women[]=$player->player_id;
                            }
                                
                            $prank="";
                            if($player->player_rank=='Other')
                                $prank=isset($player->player_rank_text)?ucfirst($player->player_rank_text):'-';
                            else
                                $prank=ucfirst($player->player_rank);
                            
                            echo
                            '<tr>
                                <td>'.$snofemale++.'.</td>
                                <td>'.$prank.'</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.$this->entry_form_lib->get_event_text($player->player_event,$event_id,$sport_db_name).'</td>
                                
                            </tr>';
                            
                        }
                    } else { echo "<tr><td>-</td><td>-</td><td>-</td><td>-</td></tr>"; }  
                    ?>
            </table>
        </div>
        <?php if ($certified_that_index == 1) { ?>
        <div class="box_tables_text_only">
            <div class="certified_that">
                        Certified that:-
            </div>
        </div>
        <div class="box_tables_text_only">
             &nbsp;&nbsp;- All the competitors listed above have put in more than 03 months service in the police Department. <br>
             &nbsp;&nbsp;- All competitors listed above have completed 18 years of age.<br>
             &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?><br>
        </div>
            <?php } ?>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    
    <?php }
    } ?>

    <!-- Nominal Roll -->
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>NOMINAL ROLL OF Officials
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <?php  $sports_coaches_list = get_sport_name_array_by_EventId($event_id); 
                if(count($sports_coaches_list) <= 4){ ?>  
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <?php $colcount = (4+ count($sports_coaches_list)*3);  ?>
                            <th colspan="<?= $colcount ?>">
                                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                            </th>
                        </tr>
                            <tr>
                                <th rowspan="2">S.No.</th>
                                <th rowspan="2">Team Manager</th>
                                <?php if(!empty($sports_coaches_list)){ 

                                    foreach($sports_coaches_list as $sport_db_name => $sport_name){ ?>
                                         <th colspan="3" style="height:65px;vertical-align:top;"><?= $sport_name ?></th>
                                    <?php }
                                }  ?>
                              
                                <th rowspan="2">Other Staff</th>
                                <th rowspan="2">Total</th>
                            </tr>
                            <tr>
                                <?php 
                                if(!empty($sports_coaches_list)){ 
                                    foreach($sports_coaches_list as $sport_db_name => $sport_name){ ?>
                                        <th>Coach</th>
                                        <th>Men</th>
                                        <th>Women</th>
                                <?php }
                                } ?>                            
                            </tr>
                            <tr>
                                <td align="center">1.</td>
                                <td align="center"><?php echo $ca = $team_manager_details; ?></td>

                                <?php
                                $total = 0;
                                if(!empty($sports_coaches_list)){ 
                                    foreach($sports_coaches_list as $sport_db_name => $sport_name){ ?>
                                        
                                        <td align="center"><?php echo $total_m_f =  (isset($coach_count_details[$sport_db_name]['male'])=='1' ? 1 : 0) + (isset($coach_count_details[$sport_db_name]['female'])=='1' ? 1 : 0); ?>
                                            <?php $total += $total_m_f; ?>
                                        </td>
                                        <td align="center"><?php echo (isset($coach_count_details[$sport_db_name]['male'])=='1' ? 1 : 0);  ?></td>
                                        <td align="center"><?php echo (isset($coach_count_details[$sport_db_name]['female'])=='1' ? 1 : 0);  ?></td>

                                    <?php }

                                }  ?>

                                <td align="center"><?php echo $count_other_staff; ?></td>           
                                <td align="center">
                                    <?php echo $total_other_staff = $ca + $total + $count_other_staff; ?>
                                </td>
                            </tr>
                    </table>
                    <?php } else { ?>
                    <table cellspacing="0" style="width:100%" class="tdp5">
                            <tr>
                                <th colspan="14">
                                    <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                                </th>
                            </tr>
                            <tr>
                                <th rowspan="2">S.No.</th>
                                <th rowspan="2">Team Manager</th>
                                <?php if(!empty($sports_coaches_list)){ $sn = 0;
                                    foreach($sports_coaches_list as $key => $value){ ?>
                                         <th colspan="3" style="height:65px;vertical-align:top;"><?= $sports_coaches_list[$key]; ?></th>
                                    <?php if ($sn++ == 3) break; }
                                }  ?>
                            </tr>
                            <tr>
                                <th>Coach</th>
                                <th>Men</th>
                                <th>Women</th>

                                <th>Coach</th>
                                <th>Men</th>
                                <th>Women</th>

                                <th>Coach</th>
                                <th>Men</th>
                                <th>Women</th>

                                <th>Coach</th>
                                <th>Men</th>
                                <th>Women</th>
                            </tr>
                            <tr>
                                <td align="center">1.</td>
                                <td align="center"><?php echo $ca = $team_manager_details; ?></td>
                                <?php
                                $total = 0; $sn = 0;
                                if(!empty($sports_coaches_list)){ 
                                    foreach($sports_coaches_list as $sport_db_name => $sport_name){ ?>
                                        
                                        <td align="center"><?php echo $total_m_f =  (isset($coach_count_details[$sport_db_name]['male'])=='1' ? 1 : 0) + (isset($coach_count_details[$sport_db_name]['female'])=='1' ? 1 : 0); ?>
                                            <?php $total += $total_m_f; ?>
                                        </td>
                                        <td align="center"><?php echo (isset($coach_count_details[$sport_db_name]['male'])=='1' ? 1 : 0);  ?></td>
                                        <td align="center"><?php echo (isset($coach_count_details[$sport_db_name]['female'])=='1' ? 1 : 0);  ?></td>

                                    <?php if ($sn++ == 3) break; }
                                    
                                }  ?>
                            </tr>
                    </table>
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <?php $colcount = (2+ (count($sports_coaches_list)*3)-12);  ?>
                            <th colspan="<?= $colcount ?>">
                                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                            </th>
                        </tr>
                        <tr>
                            <?php if(!empty($sports_coaches_list)){ 
                                foreach(array_slice($sports_coaches_list, 4) as $sport_db_name => $sport_name){ ?>
                                     <th colspan="3" style="height:65px;vertical-align:top;"><?= $sport_name; ?></th>
                                <?php }
                            }  ?>

                            <th rowspan="2">Other Staff</th>
                            <th rowspan="2">Total</th>
                        </tr>
                        <tr>
                            <?php foreach(array_slice($sports_coaches_list, 4) as $sport_db_name){ ?>
                                <th>Coach</th>
                                <th>Men</th>
                                <th>Women</th>
                            <?php } ?>
                        </tr>
                        <tr>
                            <?php
                            if(!empty($sports_coaches_list)){ 
                                foreach(array_slice($sports_coaches_list, 4) as $sport_db_name => $sport_name){ ?>
                                    
                                    <td align="center"><?php echo $total_m_f_1 =  (isset($coach_count_details[$sport_db_name]['male'])=='1' ? 1 : 0) + (isset($coach_count_details[$sport_db_name]['female'])=='1' ? 1 : 0); ?>
                                        <?php $total += $total_m_f_1; ?>
                                    </td>
                                    <td align="center"><?php echo (isset($coach_count_details[$sport_db_name]['male'])=='1' ? 1 : 0);  ?></td>
                                    <td align="center"><?php echo (isset($coach_count_details[$sport_db_name]['female'])=='1' ? 1 : 0);  ?></td>

                                <?php }

                            }  ?>

                            <td align="center"><?php echo $count_other_staff; ?></td>           
                            <td align="center">
                                <?php echo $total_other_staff = $ca + $total + $count_other_staff; ?>
                            </td>
                        </tr>
                    </table>
                <?php } ?>    
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <?php $count_nominal_roll_rankwise = count($nominal_roll_rankwise); ?>    
    <?php if ($count_nominal_roll_rankwise>0) { ?>
    <!-- Nominal Roll Rankwise Breakup -->
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>Nominal Roll Rank Wise (Players)
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>S.No.</th>
                        <th>Participating State/CPO</th>
                        <th>GO's</th>
                        <th>SO's</th>
                        <th>Other</th>
                        <th>Total</th>
                    </tr>
                         <?php $no =0; foreach($available_sports_list_in_event as $sport_db_name => $sport_name){ ?>
                             <?php if (!empty($nominal_roll_rankwise[$sport_db_name]['men'])){ ?> 
                            <tr>
                                <td align="center"><?php echo ++$no; ?>.</td>
                                <td style="text-align:left;"><?= $sport_name ?> Men</td>
                                <td align="center"><?php echo $nominal_roll_rankwise[$sport_db_name]['men']['GO']; ?></td>
                                <td align="center"><?php echo ($nominal_roll_rankwise[$sport_db_name]['men']['INSP'] + $nominal_roll_rankwise[$sport_db_name]['men']['SI'] + $nominal_roll_rankwise[$sport_db_name]['men']['ASI']); ?></td>
                                <td align="center"><?php echo $nominal_roll_rankwise[$sport_db_name]['men']['Head Constable'] + $nominal_roll_rankwise[$sport_db_name]['men']['Constable'] + $nominal_roll_rankwise[$sport_db_name]['men']['Class IV'] + $nominal_roll_rankwise[$sport_db_name]['men']['Subedar'] + $nominal_roll_rankwise[$sport_db_name]['men']['Major'] + $nominal_roll_rankwise[$sport_db_name]['men']['Other']; ?></td>
                                <td align="center"><?php echo $nominal_roll_rankwise[$sport_db_name]['men']['Total']; ?></td>
                            </tr>
                        <?php } ?>
                         <?php if (!empty($nominal_roll_rankwise[$sport_db_name]['women'])){ ?>
                            <tr>
                                <td align="center"><?php echo ++$no; ?>.</td>
                                <td style="text-align:left;"><?= $sport_name ?> Women</td>
                                <td align="center"><?php echo $nominal_roll_rankwise[$sport_db_name]['women']['GO']; ?></td>
                                <td align="center"><?php echo ($nominal_roll_rankwise[$sport_db_name]['women']['INSP'] + $nominal_roll_rankwise[$sport_db_name]['women']['SI'] + $nominal_roll_rankwise[$sport_db_name]['women']['ASI']); ?></td>
                                <td align="center"><?php echo $nominal_roll_rankwise[$sport_db_name]['women']['Head Constable'] + $nominal_roll_rankwise[$sport_db_name]['women']['Constable'] + $nominal_roll_rankwise[$sport_db_name]['women']['Class IV'] + $nominal_roll_rankwise[$sport_db_name]['women']['Subedar'] + $nominal_roll_rankwise[$sport_db_name]['women']['Major'] + $nominal_roll_rankwise[$sport_db_name]['women']['Other']; ?></td>
                                <td align="center"><?php echo $nominal_roll_rankwise[$sport_db_name]['women']['Total']; ?></td>
                            </tr>
                        <?php } ?>

                  <?php } ?>
                        <tr>
                            <td align="center"><?php echo ++$no; ?>.</td>
                            <td style="text-align:left;">Grand Total</td>
                            <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['GO']; ?></td>
                            <td align="center"><?php echo ($nominal_roll_rankwise['grand_total']['INSP']+$nominal_roll_rankwise['grand_total']['SI']+$nominal_roll_rankwise['grand_total']['ASI']); ?></td>
                            <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['Head Constable'] + $nominal_roll_rankwise['grand_total']['Constable'] + $nominal_roll_rankwise['grand_total']['Class IV'] + $nominal_roll_rankwise['grand_total']['Subedar'] + $nominal_roll_rankwise['grand_total']['Major'] + $nominal_roll_rankwise['grand_total']['Other']; ?></td>
                            <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['Total']; ?></td>
                        </tr>       
                    </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <?php } ?>

    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>Composition of Team/Party
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                       <th>Name of the Team</th>
                        <th>GO's</th>
                        <th>SO's</th>
                        <th>Other</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td align="center"><?php echo $cpo ? $scpo_data['inst_name'] : '-'; ?></td>
                        <td align="center"><?php echo ($party_composition['men']['GO']+$party_composition['women']['GO']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['SO'] + $party_composition['women']['SO']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['other_rank']+$party_composition['women']['other_rank'] + $total_other_staff) - ($count_participate_as_player); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['Total']+$party_composition['women']['Total'] + $total_other_staff) - ($count_participate_as_player); ?></td>
                   </tr>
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
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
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
                   <?php  $slno=1;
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
                 } ?>
               </table>
           </div>
       </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <?php } ?>
</div>
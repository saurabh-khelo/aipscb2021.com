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
        margin-top: 90px;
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
    .od_left {
        font-weight:bold;
        text-align:left;
    }
    .od_right {
        border-bottom:1px solid black;
        text-align:left;
    }
    .table_ovrflo_w {
        overflow:wrap;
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
                                <?php if($no % 8 == 0){echo $second_section_start;} ?>        
                                <tr>
                                    <td align="left" style="font-weight:bold;"><?php echo $no.'. '.$og_details['member_label'];
                                      $no++; ?></td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php echo $staff_name = $og_details['name_of_member']; ?>
                                    </td>
                                </tr>
                                <?php if($no % 8 == 0){echo $second_section_start;} ?>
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
                                <?php if($no % 8 == 0){echo $second_section_start;} ?>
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
                                        if($no % 8 == 0){echo $second_section_start;}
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

    <!-- Entry Form For One Day Event -->
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>Entry Form (One Day Event)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Events</th>
                        <th>Gender</th>
                    </tr>
                     <?php
                        if ($count_players_all_one_day_event > 0)
                        {
                            foreach ($bulk_players_all_one_day_event as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['one_day_event'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                        }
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
     <pagebreak />
    <!-- Entry Form For Dressage -->
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>Entry Form (Dressage)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Events</th>
                        <th>Gender</th>
                    </tr>
                     <?php
                        if ($count_players_all_dressage > 0)
                        {
                            foreach ($bulk_players_all_dressage as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['dressage'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                        }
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
     <pagebreak />
    <!-- Entry Form For Show Jumping -->
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>Entry Form (Show Jumping)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Events</th>
                        <th>Gender</th>
                    </tr>
                     <?php
                        if ($count_players_all_show_jumping > 0)
                        {
                            foreach ($bulk_players_all_show_jumping as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['show_jumping'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                        }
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
     <pagebreak />
    <!-- Entry Form For Tent Pegging -->
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>Entry Form (Tent Pegging)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Events</th>
                        <th>Gender</th>
                    </tr>
                     <?php
                        if ($count_players_all_tent_pegging > 0)
                        {
                            foreach ($bulk_players_all_tent_pegging as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['tent_pegging'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                        }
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
     <pagebreak />
    <!-- Entry Form For Mounted Police Duty Meet -->
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>Entry Form (Mounted Police Duty Meet)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Events</th>
                        <th>Gender</th>
                    </tr>
                     <?php
                        if ($count_players_all_mounted_police_duty_meet > 0)
                        {
                            foreach ($bulk_players_all_mounted_police_duty_meet as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['mounted_police_duty_meet'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                        }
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
     <pagebreak />
    <!-- Entry Form For Hacks -->
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>Entry Form (Hacks)<br>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Events</th>
                        <th>Gender</th>
                    </tr>
                     <?php
                        if ($count_players_all_hacks > 0)
                        {
                            foreach ($bulk_players_all_hacks as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['hacks'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                        }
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
    <!-- Entry for HORSE Competition -->
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
             <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
            <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
            <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
            <br> ENTRY FORM FOR HORSE COMPETITION
            </div>
        </div>
        <div class="box_tables">

            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th valign="bottom">S.No</th>
                        <th valign="bottom">Name of the Horse</th>
                        <th valign="bottom">Sex</th>
                        <th valign="bottom">Date of Birth</th>
                        <th valign="bottom">Breed</th>
                        <th valign="bottom">Color &amp; Marking</th>
                        <th valign="bottom">Horse ID</th>
                        <th valign="bottom">Horse Handler <br> Name & Rank</th>
                        <!-- <th valign="bottom">Events Participated</th> -->
                    </tr>
                    <?php
                    if (count($entry_of_horses) > 0)
                    {
                        foreach ($entry_of_horses as $SrNo => $horse)
                        {
                            ?>
                            <tr>
                                <td><?php echo ++$SrNo; ?></td>
                                <td><?php echo $horse->horse_name; ?></td>
                                <td><?php echo $gender_ary[$horse->horse_gender]; ?></td>
                                <td><?php echo ($horse->horse_dob)? date('d M, Y',strtotime($horse->horse_dob)):''; ?></td>
                                <td><?php echo $horse->horse_breed; ?></td>
                                <td><?php echo $horse->horse_color.'<br>'.$horse->horse_mark; ?></td>
                                <td>
                                    <?php
                                    echo $horse->horse_rc_no;
                                    /*if (isset($horse->horse_import_country)) {
                                        echo '<br>'.$horse->horse_import_country;
                                    }*/
                                    ?>
                                </td>
                                <!-- <td><?php //echo $horse->dob_pedgr_posn; ?></td> -->
                                <td>
                                    <?php
                                    $horse_hndlr = '';

                                    if (isset($horse->horse_hndlr_name)) {
                                        $horse_hndlr .= $horse->horse_hndlr_name;

                                        if (isset($horse->horse_hndlr_rank)) {
                                            $horse_hndlr .= '('.$horse->horse_hndlr_rank.')';
                                        }
                                    } else {
                                        if (isset($horse->horse_hndlr_rank)) {
                                            $horse_hndlr .= $horse->horse_hndlr_rank;
                                        }
                                    }

                                    $horse_hndlr2 = '';

                                    if (isset($horse->horse_hndlr_name2)) {
                                        if ($horse_hndlr == '') {
                                            $horse_hndlr2 .= $horse->horse_hndlr_name2;
                                        } else {
                                            $horse_hndlr2 .= '<br>'.$horse->horse_hndlr_name2;
                                        }

                                        if (isset($horse->horse_hndlr_rank2)) {
                                            $horse_hndlr2 .= '('.$horse->horse_hndlr_rank2.')';
                                        }
                                    } else {
                                        if (isset($horse->horse_hndlr_rank2)) {
                                            $horse_hndlr2 .= '<br>'.$horse->horse_hndlr_rank2;
                                        }
                                    }

                                    echo $horse_hndlr.$horse_hndlr2;
                                    ?>
                                </td>
                                <!-- <td><?php //echo $horse_events[$horse->squad_id]; ?></td> -->
                            </tr> 
                            <?php
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="10" align="center">No Entries Registered</td></tr>';
                    }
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
    <!-- List of Assistant(s) -->
    <?php
    if ($no_of_assistant > 0)
    {
        ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                    <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                    <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                    <br>ENTRY FORM<br>

                    <br> LIST OF ASSISTANTS
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                        <tr>
                            <th>S.No</th>
                            <th>Rank/Category</th>
                            <th>Name</th>
                            <th>Gender</th>
                        </tr>
                        <?php
                        foreach ($assistants as $srno => $assistant)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$srno;echo '</td>';
                            echo '<td>';echo $assistant['rank'];echo '</td>';
                            echo '<td>';echo $assistant['name'];echo '</td>';
                            echo '<td>';echo $assistant['gender']==1?'Male':'Female';echo '</td>';
                            echo '</tr>';
                        }
                        ?>
                    </table>
                </div>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        <?php
    }
    ?>
    <!-- List of Officials/Staff -->
    <?php
    if ($no_of_ofcl_staff > 0)
    {
        ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                    <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                    <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                    <br>ENTRY FORM<br>

                    <br> LIST OF OFFICIALS/STAFF
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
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
        <?php
    }
    ?>
    <!-- Travel Plan -->
    <?php
    if (count($travel_plan)>0)
    {
        ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                    <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                    <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                    <br>ENTRY FORM<br>

                    <br> TRAVEL PLAN
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                        <tr>
                            <th rowspan="2">S.No</th>
                            <th rowspan="2">Name & Rank</th>
                            <th colspan="3">Arrival Details</th>
                            <th colspan="3">Departure Details</th>
                        </tr>
                        <tr>
                            <th>Date/Time</th>
                            <th>Mode of Transport</th>
                            <th>Details</th>
                            <th>Date/Time</th>
                            <th>Mode of Transport</th>
                            <th>Details</th>
                        </tr>
                        <?php
                        foreach ($travel_plan as $tp_srno => $tplan)
                        {
                            $t1 = strtotime($tplan->tplan_date);
                            $t2 = strtotime($tplan->tplan_date2);

                            echo '<tr>';
                            echo '<td>'; echo (++$tp_srno); echo '</td>';
                            echo '<td>';
                            echo (is_null($tplan->player_id2) ? $tplan->player_name : $tplan->player_name2);
                            echo '<br>(' . ($tplan->player_rank!='Other' ? $tplan->player_rank : $tplan->player_rank_text) . ')';
                            echo '</td>';
                            echo '<td>'; echo ($t1 ? date('d M, Y',$t1) : ''); echo '</td>';
                            echo '<td>'; echo (array_key_exists($tplan->tplan_mot,$tplan_mot) ? $tplan_mot[$tplan->tplan_mot] : ''); echo '</td>';
                            echo '<td>'; echo (nl2br($tplan->tplan_dtl)); echo '</td>';
                            echo '<td>'; echo ($t2 ? date('d M, Y',$t2) : ''); echo '</td>';
                            echo '<td>'; echo (array_key_exists($tplan->tplan_mot2,$tplan_mot) ? $tplan_mot[$tplan->tplan_mot2] : ''); echo '</td>';
                            echo '<td>'; echo (nl2br($tplan->tplan_dtl2)); echo '</td>';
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
    <?php
    if (count($travel_plan) > 0 && $covid_declaration=="yes")
    {
        ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                    <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                    <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                    <br>ENTRY FORM<br>

                    <br> Covid Declaration
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                        <tr>
                            <th>S.No</th>
                            <th>Name & Rank</th>
                            <th>Have you visited or returned from overseas in the last 14 days?</th>
                            <th>Please indicate your return date, if you have</th>
                            <th>Have you been in contact with anyone who has been overseas returned in the past 14 days?</th>
                            <th>If yes, Please indicate the date of return</th>
                        </tr>

                        <?php
                        foreach ($travel_plan as $tp_srno => $tplan)
                        {   
                            if(!empty($tplan->covid_declaration_data)){

                                $covid_data = json_decode($tplan->covid_declaration_data);

                                $visited_or_returned = $covid_data->visited_or_returned;
                                $return_date = $covid_data->return_date ? date('j/n/Y',strtotime($covid_data->return_date)) : '';
                                $contact_with_anyone = $covid_data->contact_with_anyone;
                                $date_of_contact_with_anyone = $covid_data->date_of_contact_with_anyone ? date('j/n/Y',strtotime($covid_data->date_of_contact_with_anyone)) : '';
                                $accurate_and_complete_date = $covid_data->accurate_and_complete_date ? date('j/n/Y',strtotime($covid_data->accurate_and_complete_date)) : '';
                                $signature = $covid_data->signature;

                                } else{

                                    $visited_or_returned = '';
                                    $return_date = '';
                                    $contact_with_anyone = '';
                                    $date_of_contact_with_anyone = '';
                                    $accurate_and_complete_date = '';
                                    $signature = '';

                                }

                                echo '<tr>';
                                echo '<td>'; echo (++$tp_srno); echo '</td>';
                                echo '<td>';
                                echo (is_null($tplan->player_id2) ? $tplan->player_name : $tplan->player_name2);
                                echo '<br>(' . ($tplan->player_rank!='Other' ? $tplan->player_rank : $tplan->player_rank_text) . ')';
                                echo '</td>';

                                echo '<td>'; echo ($visited_or_returned) ? ucfirst($visited_or_returned) : ''; echo '</td>';
                                echo '<td>'; echo ($return_date) ? $return_date : '';echo '</td>'; 
                                echo '<td>'; echo ($contact_with_anyone) ? ucfirst($contact_with_anyone) : ''; echo '</td>';
                                echo '<td>'; echo ($date_of_contact_with_anyone) ? $date_of_contact_with_anyone : '';echo '</td>';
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
</div>
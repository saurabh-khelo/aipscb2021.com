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
    <!-- Entry Form (Scientific Aids to Investigation Competition) -->
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>ENTRY FORM<br>
                <br> ENTRY FORM FOR SCIENTIFIC AIDS TO INVESTIGATION
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center" class="table_ovrflo_w">
                    <tr><td class="od_left">1. Name of State/CAPF/UT</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $scpo_data_inst_name; ?></td></tr>
                    <tr><td class="od_left">2. Name of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">3. Mobile No. of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">4. Name of Asst. Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_asst_team_manager; ?></td></tr>
                    <tr><td class="od_left">5. Asst. Team Number</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $asst_team_number; ?></td></tr>
                    <tr><td class="od_left">6. Name of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">7. Mobile No. of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">8. Name of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_chief_coach; ?></td></tr>
                    <tr><td class="od_left">9. Mobile No. of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_chief_coach; ?></td></tr>
                    <tr><td class="od_left">10. Name of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_asst_coach; ?></td></tr>
                    <tr><td class="od_left">11. Mobile No. of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_asst_coach; ?></td></tr>
                    <tr><td class="od_left">12. Name of Photo Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_photo_coach; ?></td></tr>
                    <tr><td class="od_left">13. Mobile No. of Photo Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_photo_coach; ?></td></tr>
                </table>
            </div>
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Sub Events</th>
                        <th>Gender</th>
                    </tr>
                    <tr>
                        <td colspan="5" align="center"><b>Team - A</b></td>
                    </tr>
                    <?php
                    if ($count_players_saic_a > 0)
                    {
                        foreach ($bulk_players_saic_a as $SrNo => $player1)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player1->player_rank!='Other'?$player1->player_rank:$player1->player_rank_text);echo '</td>';
                            echo '<td>';echo $player1->player_name;echo '</td>';
                            echo '<td>';echo $sub_categories['sai_compt'][$player1->player_id];echo '</td>';
                            echo '<td>';echo $gender_ary[$player1->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="5" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                    <tr>
                        <td colspan="5" align="center"><b>Team - B</b></td>
                    </tr>
                    <?php
                    if ($count_players_saic_b > 0)
                    {
                        foreach ($bulk_players_saic_b as $SrNo => $player2)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player2->player_rank!='Other'?$player2->player_rank:$player2->player_rank_text);echo '</td>';
                            echo '<td>';echo $player2->player_name;echo '</td>';
                            echo '<td>';echo $sub_categories['sai_compt'][$player2->player_id];echo '</td>';
                            echo '<td>';echo $gender_ary[$player2->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="5" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                    <tr>
                        <td colspan="5" align="center"><b>Team - C</b></td>
                    </tr>
                    <?php
                    if ($count_players_saic_c > 0)
                    {
                        foreach ($bulk_players_saic_c as $SrNo => $player12)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player12->player_rank!='Other'?$player12->player_rank:$player12->player_rank_text);echo '</td>';
                            echo '<td>';echo $player12->player_name;echo '</td>';
                            echo '<td>';echo $sub_categories['sai_compt'][$player12->player_id];echo '</td>';
                            echo '<td>';echo $gender_ary[$player12->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="5" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                    <tr>
                        <td colspan="5" align="center"><b>Reserve</b></td>
                    </tr>
                    <?php
                    if ($count_players_saic_r > 0)
                    {
                        foreach ($bulk_players_saic_r as $SrNo => $player3)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player3->player_rank!='Other'?$player3->player_rank:$player3->player_rank_text);echo '</td>';
                            echo '<td>';echo $player3->player_name;echo '</td>';
                            echo '<td>Reserve</td>';
                            echo '<td>';echo $gender_ary[$player3->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="5" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                </table>
            </div>
            <div class="box_tables_text_only">
                <div class="certified_that">
                    Certified that:-
                </div>
                <div class="certified_that_oaths">
                    &nbsp;- The 5 competitors listed above have not served in the State Finger Print Bureau as experts during their service career and each one of them has served for more than three months in the Police Department as on (date of competition)<br>
                    &nbsp;- None of the above competitior has obtained 1<sup>st</sup>, 2<sup>nd</sup> and 3<sup>rd</sup> position in this competition during the preceding three events<br>
                    &nbsp;- The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, <?= isset($event_full_name)?$event_full_name:'Entry Form';?>"
                </div>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <!-- Entry Form (Anti Sabotage Check) -->
    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>ENTRY FORM<br>

                <br> ENTRY FORM FOR ANTI SABOTAGE CHECK
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center" class="table_ovrflo_w">
                    <tr><td class="od_left">1. Name of State/CAPF/UT</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $scpo_data_inst_name; ?></td></tr>
                    <tr><td class="od_left">2. Name of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">3. Mobile No. of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">4. Name of Asst. Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_asst_team_manager; ?></td></tr>
                    <tr><td class="od_left">5. Asst. Team Number</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $asst_team_number; ?></td></tr>
                    <tr><td class="od_left">6. Name of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">7. Mobile No. of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">8. Name of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_chief_asc; ?></td></tr>
                    <tr><td class="od_left">9. Mobile No. of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_chief_asc; ?></td></tr>
                    <tr><td class="od_left">10. Name of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_asst_asc; ?></td></tr>
                    <tr><td class="od_left">11. Mobile No. of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_asst_asc; ?></td></tr>
                </table>
            </div>
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Sub Events</th>
                        <th>Gender</th>
                    </tr>
                    <tr>
                        <td colspan="5" align="center"><b>Main Team</b></td>
                    </tr>
                    <?php
                    if ($count_players_asc > 0)
                    {
                        foreach ($bulk_players_asc as $SrNo => $player4)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player4->player_rank!='Other'?$player4->player_rank:$player4->player_rank_text);echo '</td>';
                            echo '<td>';echo $player4->player_name;echo '</td>';
                            echo '<td>';echo $sub_categories['anti_sabotage_check'][$player4->player_id];echo '</td>';
                            echo '<td>';echo $gender_ary[$player4->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="5" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                    <tr>
                        <td colspan="5" align="center"><b>Reserve</b></td>
                    </tr>
                    <?php
                    if ($count_players_asc_r > 0)
                    {
                        foreach ($bulk_players_asc_r as $SrNo => $player5)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player5->player_rank!='Other'?$player5->player_rank:$player5->player_rank_text);echo '</td>';
                            echo '<td>';echo $player5->player_name;echo '</td>';
                            echo '<td>Reserve</td>';
                            echo '<td>';echo $gender_ary[$player5->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="5" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                </table>
            </div>
            <div class="box_tables_text_only">
                <div class="certified_that">
                    Certified that:-
                </div>
                <div class="certified_that_oaths">
                    &nbsp;- All the competitors listed above have put in more than 03 months service in the police Department.<br>
                    &nbsp;- None of the above competitor has obtained 1<sup>st</sup> 2<sup>nd</sup> or 3<sup>rd</sup> position in Anti Sabotage Check Competition during the preceding three meets<br>
                    &nbsp;- The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, <?= isset($event_full_name)?$event_full_name:'Entry Form';?>"
                </div>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <!-- Entry Form (Computer Awareness Competition) -->
    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>ENTRY FORM<br>

                <br> ENTRY FORM FOR COMPUTER AWARENESS
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center" class="table_ovrflo_w">
                    <tr><td class="od_left">1. Name of State/CAPF/UT</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $scpo_data_inst_name; ?></td></tr>
                    <tr><td class="od_left">2. Name of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">3. Mobile No. of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">4. Name of Asst. Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_asst_team_manager; ?></td></tr>
                    <tr><td class="od_left">5. Asst. Team Number</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $asst_team_number; ?></td></tr>
                    <tr><td class="od_left">6. Name of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">7. Mobile No. of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">8. Name of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_chief_cac; ?></td></tr>
                    <tr><td class="od_left">9. Mobile No. of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_chief_cac; ?></td></tr>
                    <tr><td class="od_left">10. Name of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_asst_cac; ?></td></tr>
                    <tr><td class="od_left">11. Mobile No. of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_asst_cac; ?></td></tr>
                </table>
            </div>
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Sub Events</th>
                        <th>Gender</th>
                    </tr>
                    <tr>
                        <td colspan="5" align="center"><b>Main Team</b></td>
                    </tr>
                    <?php
                    if ($count_players_cac > 0)
                    {
                        foreach ($bulk_players_cac as $SrNo => $player6)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player6->player_rank!='Other'?$player6->player_rank:$player6->player_rank_text);echo '</td>';
                            echo '<td>';echo $player6->player_name;echo '</td>';
                            echo '<td>';echo $sub_categories['computer_awareness_compt'][$player6->player_id];echo '</td>';
                            echo '<td>';echo $gender_ary[$player6->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="5" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                    <tr>
                        <td colspan="5" align="center"><b>Reserve</b></td>
                    </tr>
                    <?php
                    if ($count_players_cac_r > 0)
                    {
                        foreach ($bulk_players_cac_r as $SrNo => $player7)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player7->player_rank!='Other'?$player7->player_rank:$player7->player_rank_text);echo '</td>';
                            echo '<td>';echo $player7->player_name;echo '</td>';
                            echo '<td>Reserve</td>';
                            echo '<td>';echo $gender_ary[$player7->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="5" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                </table>
            </div>
            <div class="box_tables_text_only">
                <div class="certified_that">
                    Certified that:-
                </div>
                <div class="certified_that_oaths">
                    &nbsp;- All the competitors listed above have put in more than 03 months service in the police Department.<br>
                    &nbsp;- None of the above competitors has attained 1<sup>st</sup> 2<sup>nd</sup> or 3<sup>rd</sup> position in the competitions during the preceding three meets<br>
                    &nbsp;- The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, <?= isset($event_full_name)?$event_full_name:'Entry Form';?>"
                </div>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <!-- Entry Form (Photography) -->
    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>ENTRY FORM<br>

                <br> ENTRY FORM FOR PHOTOGRAPHY COMPETITION
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center" class="table_ovrflo_w">
                    <tr><td class="od_left">1. Name of State/CAPF/UT</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $scpo_data_inst_name; ?></td></tr>
                    <tr><td class="od_left">2. Name of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">3. Mobile No. of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">4. Name of Asst. Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_asst_team_manager; ?></td></tr>
                    <tr><td class="od_left">5. Asst. Team Number</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $asst_team_number; ?></td></tr>
                    <tr><td class="od_left">6. Name of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">7. Mobile No. of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">8. Name of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_chief_ph; ?></td></tr>
                    <tr><td class="od_left">9. Mobile No. of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_chief_ph; ?></td></tr>
                    <tr><td class="od_left">10. Name of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_asst_ph; ?></td></tr>
                    <tr><td class="od_left">11. Mobile No. of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_asst_ph; ?></td></tr>
                </table>
            </div>
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Gender</th>
                    </tr>
                    <tr>
                        <td colspan="4" align="center"><b>Main Team</b></td>
                    </tr>
                    <?php
                    if ($count_players_photo > 0)
                    {
                        foreach ($bulk_players_photo as $SrNo => $player8)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player8->player_rank!='Other'?$player8->player_rank:$player8->player_rank_text);echo '</td>';
                            echo '<td>';echo $player8->player_name;echo '</td>';
                            echo '<td>';echo $gender_ary[$player8->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="4" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                    <tr>
                        <td colspan="4" align="center"><b>Reserve</b></td>
                    </tr>
                    <?php
                    if ($count_players_photo_r > 0)
                    {
                        foreach ($bulk_players_photo_r as $SrNo => $player9)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player9->player_rank!='Other'?$player9->player_rank:$player9->player_rank_text);echo '</td>';
                            echo '<td>';echo $player9->player_name;echo '</td>';
                            echo '<td>';echo $gender_ary[$player9->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="4" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                </table>
            </div>
            <div class="box_tables_text_only">
                <div class="certified_that">
                    Certified that:-
                </div>
                <div class="certified_that_oaths">
                    &nbsp;- All the competitors listed above have put in more than 03 months service in the police Department.<br>
                    &nbsp;- None of the above competitior has obtained 1<sup>st</sup>, 2<sup>nd</sup> and 3<sup>rd</sup> position in this competition during the preceding three events<br>
                    &nbsp;- The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, <?= isset($event_full_name)?$event_full_name:'Entry Form';?>"
                </div>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <!-- Entry Form (Videography) -->
    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>ENTRY FORM<br>

                <br> ENTRY FORM FOR VIDEOGRAPHY COMPETITION
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center" class="table_ovrflo_w">
                    <tr><td class="od_left">1. Name of State/CAPF/UT</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $scpo_data_inst_name; ?></td></tr>
                    <tr><td class="od_left">2. Name of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">3. Mobile No. of Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_manager; ?></td></tr>
                    <tr><td class="od_left">4. Name of Asst. Team Manager</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_asst_team_manager; ?></td></tr>
                    <tr><td class="od_left">5. Asst. Team Number</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $asst_team_number; ?></td></tr>
                    <tr><td class="od_left">6. Name of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">7. Mobile No. of Team Captain</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $mobile_no_of_team_captain; ?></td></tr>
                    <tr><td class="od_left">8. Name of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_chief_vid; ?></td></tr>
                    <tr><td class="od_left">9. Mobile No. of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_chief_vid; ?></td></tr>
                    <tr><td class="od_left">10. Name of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_asst_vid; ?></td></tr>
                    <tr><td class="od_left">11. Mobile No. of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_asst_vid; ?></td></tr>
                </table>
            </div>
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th>S.No</th>
                        <th>Rank</th>
                        <th>Name of Participant</th>
                        <th>Gender</th>
                    </tr>
                    <tr>
                        <td colspan="4" align="center"><b>Main Team</b></td>
                    </tr>
                    <?php
                    if ($count_players_video > 0)
                    {
                        foreach ($bulk_players_video as $SrNo => $player10)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player10->player_rank!='Other'?$player10->player_rank:$player10->player_rank_text);echo '</td>';
                            echo '<td>';echo $player10->player_name;echo '</td>';
                            echo '<td>';echo $gender_ary[$player10->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="4" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                    <tr>
                        <td colspan="4" align="center"><b>Reserve</b></td>
                    </tr>
                    <?php
                    if ($count_players_video_r > 0)
                    {
                        foreach ($bulk_players_video_r as $SrNo => $player11)
                        {
                            echo '<tr>';
                            echo '<td>';echo ++$SrNo;echo '</td>';
                            echo '<td>';echo ($player11->player_rank!='Other'?$player11->player_rank:$player11->player_rank_text);echo '</td>';
                            echo '<td>';echo $player11->player_name;echo '</td>';
                            echo '<td>';echo $gender_ary[$player11->player_gender];echo '</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        echo '<tr><td colspan="4" align="center">No Participants Registered</td></tr>';
                    }
                    ?>
                </table>
            </div>
            <div class="box_tables_text_only">
                <div class="certified_that">
                    Certified that:-
                </div>
                <div class="certified_that_oaths">
                    &nbsp;- All the competitors listed above have put in more than 03 months service in the police Department.<br>
                    &nbsp;- None of the above competitior has obtained 1<sup>st</sup>, 2<sup>nd</sup> and 3<sup>rd</sup> position in this competition during the preceding three events<br>
                    &nbsp;- The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, <?= isset($event_full_name)?$event_full_name:'Entry Form';?>"
                </div>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <!-- Entry for Dog Competition -->
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
             <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
            <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
            <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
            <br> ENTRY FORM FOR DOG SQUAD COMPETITION
            <br> (THE WORD 'DOG' INCLUDES BOTH SEX)
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr><td class="od_left">1. Name of State/CAPF/UT</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $scpo_data_inst_name; ?></td></tr>
                    <tr><td class="od_left">2. Name of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_chief_dc; ?></td></tr>
                    <tr><td class="od_left">3. Mobile No. of Chief Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_chief_dc; ?></td></tr>
                    <tr><td class="od_left">4. Name of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $name_coach_asst_dc; ?></td></tr>
                    <tr><td class="od_left">5. Mobile No. of Asst. Coach</td><td>&nbsp;&nbsp;:&nbsp;&nbsp;</td><td class="od_right"><?php echo $number_coach_asst_dc; ?></td></tr>
                </table>
            </div>
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5 table_ovrflo_w">
                    <tr>
                        <th valign="bottom">S.No</th>
                        <th valign="bottom">Name of the Dog</th>
                        <th valign="bottom">Sex</th>
                        <th valign="bottom">Date of Birth</th>
                        <th valign="bottom">Breed</th>
                        <th valign="bottom">Color &amp; Marking</th>
                        <th valign="bottom">Registration Certificate No. &amp; Date of the Kennel Clubs of India as at page No.____ to be given or the country from where imported</th>
                        <th valign="bottom">Whether in process of pedigree papers to be produced before the competition starts</th>
                        <th valign="bottom">Dog Handler <br> Name & Rank</th>
                        <th valign="bottom">Events Participated</th>
                    </tr>
                    <?php
                    if (count($entry_of_dogs) > 0)
                    {
                        foreach ($entry_of_dogs as $SrNo => $dog)
                        {
                            ?>
                            <tr>
                                <td><?php echo ++$SrNo; ?></td>
                                <td><?php echo $dog->dog_name; ?></td>
                                <td><?php echo $gender_ary[$dog->dog_gender]; ?></td>
                                <td><?php echo date('d M, Y',strtotime($dog->dog_dob)); ?></td>
                                <td><?php echo $dog->dog_breed; ?></td>
                                <td><?php echo $dog->dog_color.'<br>'.$dog->dog_mark; ?></td>
                                <td>
                                    <?php
                                    echo $dog->dog_rc_no;
                                    if (isset($dog->dog_dt_kennel)) {
                                        echo '<br>'.$dog->dog_dt_kennel;
                                    }
                                    if (isset($dog->dog_pageno_kennel)) {
                                        echo '<br>Page No. '.$dog->dog_pageno_kennel;
                                    }
                                    if (isset($dog->dog_import_country)) {
                                        echo '<br>'.$dog->dog_import_country;
                                    }
                                    ?>
                                </td>
                                <td><?php echo $dog->dob_pedgr_posn; ?></td>
                                <td>
                                    <?php
                                    $dog_hndlr = '';

                                    if (isset($dog->dog_hndlr_name)) {
                                        $dog_hndlr .= $dog->dog_hndlr_name;

                                        if (isset($dog->dog_hndlr_rank)) {
                                            $dog_hndlr .= '('.$dog->dog_hndlr_rank.')';
                                        }
                                    } else {
                                        if (isset($dog->dog_hndlr_rank)) {
                                            $dog_hndlr .= $dog->dog_hndlr_rank;
                                        }
                                    }

                                    $dog_hndlr2 = '';

                                    if (isset($dog->dog_hndlr_name2)) {
                                        if ($dog_hndlr == '') {
                                            $dog_hndlr2 .= $dog->dog_hndlr_name2;
                                        } else {
                                            $dog_hndlr2 .= '<br>'.$dog->dog_hndlr_name2;
                                        }

                                        if (isset($dog->dog_hndlr_rank2)) {
                                            $dog_hndlr2 .= '('.$dog->dog_hndlr_rank2.')';
                                        }
                                    } else {
                                        if (isset($dog->dog_hndlr_rank2)) {
                                            $dog_hndlr2 .= '<br>'.$dog->dog_hndlr_rank2;
                                        }
                                    }

                                    echo $dog_hndlr.$dog_hndlr2;
                                    ?>
                                </td>
                                <td><?php echo $dog_events[$dog->squad_id]; ?></td>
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
            <div class="box_tables_text_only">
                <div class="certified_that">
                    Certified that:-
                </div>
                <div class="certified_that_oaths">
                    &nbsp;- No Dog below 18 months of age and no Bitch in season or over 33 days in whole have been entered in the competition<br>
                    &nbsp;- No Dog entered in this competition is totally blind or afflicted with a tendency to produce any hereditary or defective in hearing or, suffering from an infectious or contagious disease<br>
                    &nbsp;- The pedigree papers and registration certificates of the Kennel Clubs of India as at page No.____ to be given or the country from where the dog(s) is (are) imported shall be produced before the competition required by the judges<br>
                    &nbsp;- The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, <?= isset($event_full_name)?$event_full_name:'Entry Form';?>"<br>
                    &nbsp;- None of the above Dog or its handler has attained 1<sup>st</sup> 2<sup>nd</sup> or 3<sup>rd</sup> position in the competition during the preceding one Meet
                </div>
            </div>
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
</div>
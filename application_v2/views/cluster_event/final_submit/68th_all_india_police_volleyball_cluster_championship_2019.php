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
    <!-- Entry Form (Volleyball) -->

    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2019 <br>
                25 Bn BSF Chhawla camp and 95 Bn BSF Bhondsi, Gurugram <br>
                w.e.f 03<sup>rd</sup> to 07<sup>th</sup> March, 2020<br>

                <br> ENTRY FORM
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CAPF/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">Volleyball</td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_team_mngr_f1 = $team_manager_details_volleyball; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_team_mngr_f3 = $team_manager_details_volleyball_mobile; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $tc_name = $team_captain_details_volleyball; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $tc_nmbr = $team_captain_details_volleyball_mobile; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">7. Name of the Coach (Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $volleyball_coach_details_men; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">8. Mobile No. of the Coach (Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $volleyball_coach_details_men_mobile; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">9. Name of the Coach (Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $volleyball_coach_details_women; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">10. Mobile No. of the Coach (Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $volleyball_coach_details_women_mobile; ?></td>
                    </tr>
                    
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Rank</th>
                        <th>Name of the Competitor</th>
                        <th>Gender</th>
                    </tr>
                    <?php
                    if ($count_vb > 0)
                    {
                        foreach ($bulk_players_vb as $srno1 => $player1)
                        {
                            echo '<tr>';
                            echo '<td>'.(++$srno1).'.</td>';
                            echo '<td>'.($player1->player_rank!='Other'?$player1->player_rank:$player1->player_rank_text).'</td>';
                            echo '<td>'.($player1->player_name).'</td>';
                            echo '<td>'.($gender_ary[$player1->player_gender]).'</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="4" align="center">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_vb > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in minimum three months service in this department. <br>
                        &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
                        &nbsp;&nbsp;- The entry fee for the above championship have been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Volleyball Cluster-2019
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Basketball) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2019 <br>
                25 Bn BSF Chhawla camp and 95 Bn BSF Bhondsi, Gurugram <br>
                w.e.f 03<sup>rd</sup> to 07<sup>th</sup> March, 2020<br>

                <br> ENTRY FORM
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CAPF/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_inst_name; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">Basketball</td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_team_mngr_f1; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_team_mngr_f3; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $tc_name; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $tc_nmbr; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">7. Name of the Coach (Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $basketball_coach_details_men; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">8. Mobile No. of the Coach (Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $basketball_coach_details_men_mobile; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">9. Name of the Coach (Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $basketball_coach_details_women; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">10. Mobile No. of the Coach (Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $basketball_coach_details_women_mobile; ?></td>
                    </tr>
                   
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Rank</th>
                        <th>Name of the Competitor</th>
                        <th>Gender</th>
                    </tr>
                    <?php
                    if ($count_bb > 0)
                    {
                        foreach ($bulk_players_bb as $srno2 => $player2)
                        {
                            echo '<tr>';
                            echo '<td>'.(++$srno2).'.</td>';
                            echo '<td>'.($player2->player_rank!='Other'?$player2->player_rank:$player2->player_rank_text).'</td>';
                            echo '<td>'.($player2->player_name).'</td>';
                            echo '<td>'.($gender_ary[$player2->player_gender]).'</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="4" align="center">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_bb > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in minimum three months service in this department. <br>
                        &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
                        &nbsp;&nbsp;- The entry fee for the above championship have been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Volleyball Cluster-2018
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Handball) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
             68<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2019 <br>
             25 Bn BSF Chhawla camp and 95 Bn BSF Bhondsi, Gurugram <br>
             w.e.f 03<sup>rd</sup> to 07<sup>th</sup> March, 2020<br>

            <br> ENTRY FORM
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CAPF/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_inst_name; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">Handball</td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_team_mngr_f1; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_team_mngr_f3; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $tc_name; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $tc_nmbr; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">7. Name of the Coach (Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $handball_coach_details_men; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">8. Mobile No. of the Coach (Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $handball_coach_details_men_mobile; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">9. Name of the Coach (Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $handball_coach_details_women; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">10. Mobile No. of the Coach (Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $handball_coach_details_women_mobile; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Rank</th>
                        <th>Name of the Competitor</th>
                        <th>Gender</th>
                    </tr>
                    <?php
                    if ($count_hb > 0)
                    {
                        foreach ($bulk_players_hb as $srno3 => $player3)
                        {
                            echo '<tr>';
                            echo '<td>'.(++$srno3).'.</td>';
                            echo '<td>'.($player3->player_rank!='Other'?$player3->player_rank:$player3->player_rank_text).'</td>';
                            echo '<td>'.($player3->player_name).'</td>';
                            echo '<td>'.($gender_ary[$player3->player_gender]).'</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="4" align="center">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_hb > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in minimum three months service in this department. <br>
                        &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
                        &nbsp;&nbsp;- The entry fee for the above championship have been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Volleyball Cluster-2018
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Yoga) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
             68<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2019 <br>
             25 Bn BSF Chhawla camp and 95 Bn BSF Bhondsi, Gurugram <br>
             w.e.f 03<sup>rd</sup> to 07<sup>th</sup> March, 2020<br>

                <br> ENTRY FORM
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table align="center">
                    <tr>
                        <td align="left" style="font-weight:bold;">1. Name of the State/CAPF/UT</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_inst_name; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Game</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">Yoga</td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">3. Name of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_team_mngr_f1; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $scpo_data_team_mngr_f3; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $tc_name; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $tc_nmbr; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">7. Name of the Coach (Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $yoga_coach_details_men; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">8. Mobile No. of the Coach (Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $yoga_coach_details_men_mobile; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">9. Name of the Coach (Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $yoga_coach_details_women; ?></td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">10. Mobile No. of the Coach (Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;"><?php echo $yoga_coach_details_women_mobile; ?></td>
                    </tr>
                   
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>National Yogasana <br> Competition Age Group</th>
                        <th>Sl.No.</th>
                        <th>Rank</th>
                        <th>Name of the Competitor</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                    </tr>
                    <?php
                    if ($count_yg > 0)
                    {
                        if ($collection_yoga['yoga_1_snr_grp_a_18_21_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_snr_grp_a_18_21_yr']['data'] as $slno1 => $player4)
                            {
                                if ($slno1 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_a_18_21_yr']['count'].'">1.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_a_18_21_yr']['count'].'">
                                    Senior Group – A <br>
                                    (Men 18-21 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1998 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$slno1).'.</td>';
                                    echo '<td>'.($player4->player_rank!='Other'?$player4->player_rank:$player4->player_rank_text).'</td>';
                                    echo '<td>'.($player4->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player4->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player4->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno1).'.</td>';
                                    echo '<td>'.($player4->player_rank!='Other'?$player4->player_rank:$player4->player_rank_text).'</td>';
                                    echo '<td>'.($player4->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player4->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player4->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>1.</td>
                                <td>
                                    Senior Group – A <br>
                                    (Men 18-21 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1998 to 31.12.2000
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_2_snr_grp_a_18_21_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_2_snr_grp_a_18_21_yr']['data'] as $slno2 => $player5)
                            {
                                if ($slno2 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_a_18_21_yr']['count'].'">2.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_a_18_21_yr']['count'].'">
                                    Senior Group - A <br>
                                    (Women 18-21 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1998 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$slno2).'.</td>';
                                    echo '<td>'.($player5->player_rank!='Other'?$player5->player_rank:$player5->player_rank_text).'</td>';
                                    echo '<td>'.($player5->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player5->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player5->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno2).'.</td>';
                                    echo '<td>'.($player5->player_rank!='Other'?$player5->player_rank:$player5->player_rank_text).'</td>';
                                    echo '<td>'.($player5->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player5->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player5->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>2.</td>
                                <td>
                                    Senior Group - A <br>
                                    (Women 18-21 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1998 to 31.12.2000
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_1_snr_grp_b_21_25_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_snr_grp_b_21_25_yr']['data'] as $slno3 => $player6)
                            {
                                if ($slno3 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_b_21_25_yr']['count'].'">3.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_b_21_25_yr']['count'].'">
                                    Senior Group – B <br>
                                    (Men 21-25 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1994 to 31.12.1997
                                    </td>';
                                    echo '<td>'.(++$slno3).'.</td>';
                                    echo '<td>'.($player6->player_rank!='Other'?$player6->player_rank:$player6->player_rank_text).'</td>';
                                    echo '<td>'.($player6->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player6->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player6->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno3).'.</td>';
                                    echo '<td>'.($player6->player_rank!='Other'?$player6->player_rank:$player6->player_rank_text).'</td>';
                                    echo '<td>'.($player6->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player6->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player6->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>3.</td>
                                <td>
                                    Senior Group – B <br>
                                    (Men 21-25 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1994 to 31.12.1997
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_2_snr_grp_b_21_25_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_2_snr_grp_b_21_25_yr']['data'] as $slno4 => $player7)
                            {
                                if ($slno4 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_b_21_25_yr']['count'].'">4.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_b_21_25_yr']['count'].'">
                                    Senior Group - B <br>
                                    (Women 21-25 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1994 to 31.12.1997
                                    </td>';
                                    echo '<td>'.(++$slno4).'.</td>';
                                    echo '<td>'.($player7->player_rank!='Other'?$player7->player_rank:$player7->player_rank_text).'</td>';
                                    echo '<td>'.($player7->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player7->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player7->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno4).'.</td>';
                                    echo '<td>'.($player7->player_rank!='Other'?$player7->player_rank:$player7->player_rank_text).'</td>';
                                    echo '<td>'.($player7->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player7->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player7->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>4.</td>
                                <td>
                                    Senior Group - B <br>
                                    (Women 21-25 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1994 to 31.12.1997
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_1_snr_grp_c_25_30_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_snr_grp_c_25_30_yr']['data'] as $slno5 => $player8)
                            {
                                if ($slno5 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_c_25_30_yr']['count'].'">5.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_c_25_30_yr']['count'].'">
                                    Senior Group – C <br>
                                    (Men 25-30 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1989 to 31.12.1993
                                    </td>';
                                    echo '<td>'.(++$slno5).'.</td>';
                                    echo '<td>'.($player8->player_rank!='Other'?$player8->player_rank:$player8->player_rank_text).'</td>';
                                    echo '<td>'.($player8->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player8->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player8->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno5).'.</td>';
                                    echo '<td>'.($player8->player_rank!='Other'?$player8->player_rank:$player8->player_rank_text).'</td>';
                                    echo '<td>'.($player8->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player8->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player8->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>5.</td>
                                <td>
                                    Senior Group – C <br>
                                    (Men 25-30 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1989 to 31.12.1993
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_2_snr_grp_c_25_30_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_2_snr_grp_c_25_30_yr']['data'] as $slno6 => $player9)
                            {
                                if ($slno6 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_c_25_30_yr']['count'].'">6.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_c_25_30_yr']['count'].'">
                                    Senior Group - C <br>
                                    (Women 25-30 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1989 to 31.12.1993
                                    </td>';
                                    echo '<td>'.(++$slno6).'.</td>';
                                    echo '<td>'.($player9->player_rank!='Other'?$player9->player_rank:$player9->player_rank_text).'</td>';
                                    echo '<td>'.($player9->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player9->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player9->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno6).'.</td>';
                                    echo '<td>'.($player9->player_rank!='Other'?$player9->player_rank:$player9->player_rank_text).'</td>';
                                    echo '<td>'.($player9->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player9->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player9->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>6.</td>
                                <td>
                                    Senior Group - C <br>
                                    (Women 25-30 Years) <br>
                                    Age As on or in between <br>
                                    01.01.1989 to 31.12.1993
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_1_snr_grp_d_30_35_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_snr_grp_d_30_35_yr']['data'] as $slno7 => $player10)
                            {
                                if ($slno7 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_d_30_35_yr']['count'].'">7.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_d_30_35_yr']['count'].'">
                                    Senior Group - D <br>
                                    (Men 30-35 Years) <br>
                                    Age As on before <br>
                                    01.01.1984 to 31.12.1988
                                    </td>';
                                    echo '<td>'.(++$slno7).'.</td>';
                                    echo '<td>'.($player10->player_rank!='Other'?$player10->player_rank:$player10->player_rank_text).'</td>';
                                    echo '<td>'.($player10->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player10->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player10->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno7).'.</td>';
                                    echo '<td>'.($player10->player_rank!='Other'?$player10->player_rank:$player10->player_rank_text).'</td>';
                                    echo '<td>'.($player10->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player10->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player10->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>7.</td>
                                <td>
                                    Senior Group - D <br>
                                    (Men 30-35 Years) <br>
                                    Age As on before <br>
                                    01.01.1984 to 31.12.1988
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_2_snr_grp_d_30_35_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_2_snr_grp_d_30_35_yr']['data'] as $slno8 => $player11)
                            {
                                if ($slno8 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_d_30_35_yr']['count'].'">8.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_d_30_35_yr']['count'].'">
                                    Senior Group - D <br>
                                    (Women 30-35 Years) <br>
                                    Age As on before <br>
                                    01.01.1984 to 31.12.1988
                                    </td>';
                                    echo '<td>'.(++$slno8).'.</td>';
                                    echo '<td>'.($player11->player_rank!='Other'?$player11->player_rank:$player11->player_rank_text).'</td>';
                                    echo '<td>'.($player11->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player11->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player11->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno8).'.</td>';
                                    echo '<td>'.($player11->player_rank!='Other'?$player11->player_rank:$player11->player_rank_text).'</td>';
                                    echo '<td>'.($player11->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player11->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player11->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>8.</td>
                                <td>
                                    Senior Group - D <br>
                                    (Women 30-35 Years) <br>
                                    Age As on before <br>
                                    01.01.1984 to 31.12.1988
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_1_snr_grp_e_35_45_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_snr_grp_e_35_45_yr']['data'] as $slno9 => $player12)
                            {
                                if ($slno9 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_e_35_45_yr']['count'].'">9.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_e_35_45_yr']['count'].'">
                                    Senior Group - E <br>
                                    (Men 35-45 Years) <br>
                                    Age As on before <br>
                                    01.01.1974 to 31.12.1983
                                    </td>';
                                    echo '<td>'.(++$slno9).'.</td>';
                                    echo '<td>'.($player12->player_rank!='Other'?$player12->player_rank:$player12->player_rank_text).'</td>';
                                    echo '<td>'.($player12->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player12->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player12->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno9).'.</td>';
                                    echo '<td>'.($player12->player_rank!='Other'?$player12->player_rank:$player12->player_rank_text).'</td>';
                                    echo '<td>'.($player12->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player12->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player12->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>9.</td>
                                <td>
                                    Senior Group - E <br>
                                    (Men 35-45 Years) <br>
                                    Age As on before <br>
                                    01.01.1974 to 31.12.1983
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_2_snr_grp_e_35_45_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_2_snr_grp_e_35_45_yr']['data'] as $slno10 => $player13)
                            {
                                if ($slno10 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_e_35_45_yr']['count'].'">10.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_e_35_45_yr']['count'].'">
                                    Senior Group - E <br>
                                    (Women 35-45 Years) <br>
                                    Age As on before <br>
                                    01.01.1974 to 31.12.1983
                                    </td>';
                                    echo '<td>'.(++$slno10).'.</td>';
                                    echo '<td>'.($player13->player_rank!='Other'?$player13->player_rank:$player13->player_rank_text).'</td>';
                                    echo '<td>'.($player13->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player13->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player13->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno10).'.</td>';
                                    echo '<td>'.($player13->player_rank!='Other'?$player13->player_rank:$player13->player_rank_text).'</td>';
                                    echo '<td>'.($player13->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player13->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player13->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>10.</td>
                                <td>
                                    Senior Group - E <br>
                                    (Women 35-45 Years) <br>
                                    Age As on before <br>
                                    01.01.1974 to 31.12.1983
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_1_snr_grp_f_45_above_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_snr_grp_f_45_above_yr']['data'] as $slno11 => $player14)
                            {
                                if ($slno11 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_f_45_above_yr']['count'].'">11.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_snr_grp_f_45_above_yr']['count'].'">
                                    Senior Group – F <br>
                                    (Men 45 &amp; above Years) <br>
                                    Age As on before 31.12.1973
                                    </td>';
                                    echo '<td>'.(++$slno11).'.</td>';
                                    echo '<td>'.($player14->player_rank!='Other'?$player14->player_rank:$player14->player_rank_text).'</td>';
                                    echo '<td>'.($player14->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player14->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player14->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno11).'.</td>';
                                    echo '<td>'.($player14->player_rank!='Other'?$player14->player_rank:$player14->player_rank_text).'</td>';
                                    echo '<td>'.($player14->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player14->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player14->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>11.</td>
                                <td>
                                    Senior Group – F <br>
                                    (Men 45 &amp; above Years) <br>
                                    Age As on before 31.12.1973
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_2_snr_grp_f_45_above_yr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_2_snr_grp_f_45_above_yr']['data'] as $slno12 => $player15)
                            {
                                if ($slno12 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_f_45_above_yr']['count'].'">12.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_snr_grp_f_45_above_yr']['count'].'">
                                    Senior Group – F <br>
                                    (Women 45 &amp; above Yrs) <br>
                                    Age As on before 31.12.1973
                                    </td>';
                                    echo '<td>'.(++$slno12).'.</td>';
                                    echo '<td>'.($player15->player_rank!='Other'?$player15->player_rank:$player15->player_rank_text).'</td>';
                                    echo '<td>'.($player15->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player15->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player15->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno12).'.</td>';
                                    echo '<td>'.($player15->player_rank!='Other'?$player15->player_rank:$player15->player_rank_text).'</td>';
                                    echo '<td>'.($player15->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player15->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player15->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>12.</td>
                                <td>
                                    Senior Group – F <br>
                                    (Women 45 &amp; above Yrs) <br>
                                    Age As on before 31.12.1973
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_1_artistic_single_yoga_competition_18_35_yr_snr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_artistic_single_yoga_competition_18_35_yr_snr']['data'] as $slno13 => $player16)
                            {
                                if ($slno13 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_artistic_single_yoga_competition_18_35_yr_snr']['count'].'">13.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_1_artistic_single_yoga_competition_18_35_yr_snr']['count'].'">
                                    Artistic (Single) Yoga Competition <br>
                                    18 to 35 years (Senior Men) <br>
                                    01.01.1984 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$slno13).'.</td>';
                                    echo '<td>'.($player16->player_rank!='Other'?$player16->player_rank:$player16->player_rank_text).'</td>';
                                    echo '<td>'.($player16->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player16->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player16->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno13).'.</td>';
                                    echo '<td>'.($player16->player_rank!='Other'?$player16->player_rank:$player16->player_rank_text).'</td>';
                                    echo '<td>'.($player16->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player16->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player16->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>13.</td>
                                <td>
                                    Artistic (Single) Yoga Competition <br>
                                    18 to 35 years (Senior Men) <br>
                                    01.01.1984 to 31.12.2000
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_2_artistic_single_yoga_competition_18_35_yr_snr']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_2_artistic_single_yoga_competition_18_35_yr_snr']['data'] as $slno14 => $player17)
                            {
                                if ($slno14 == 0)
                                {
                                    echo '<tr>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_artistic_single_yoga_competition_18_35_yr_snr']['count'].'">14.</td>';
                                    echo '<td rowspan="'.$collection_yoga['yoga_2_artistic_single_yoga_competition_18_35_yr_snr']['count'].'">
                                    Artistic (Single) Yoga Competition <br>
                                    18 to 35 years (Senior Women) <br>
                                    01.01.1984 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$slno14).'.</td>';
                                    echo '<td>'.($player17->player_rank!='Other'?$player17->player_rank:$player17->player_rank_text).'</td>';
                                    echo '<td>'.($player17->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player17->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player17->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno14).'.</td>';
                                    echo '<td>'.($player17->player_rank!='Other'?$player17->player_rank:$player17->player_rank_text).'</td>';
                                    echo '<td>'.($player17->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player17->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player17->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>14.</td>
                                <td>
                                    Artistic (Single) Yoga Competition <br>
                                    18 to 35 years (Senior Women) <br>
                                    01.01.1984 to 31.12.2000
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if (
                            $collection_yoga['yoga_1_artistic_pair_yoga_competition_18_35_yr_snr']['count'] > 0 || 
                            $collection_yoga['yoga_2_artistic_pair_yoga_competition_18_35_yr_snr']['count'] > 0 
                        )
                        {
                            $i = 0;
                            $pair_not_set = true;
                            foreach ($collection_yoga['yoga_1_artistic_pair_yoga_competition_18_35_yr_snr']['data'] as $slno15 => $player18)
                            {
                                if ($i == 0)
                                {
                                    $pair_not_set = false;
                                    echo '<tr>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_artistic_pair_yoga_competition_18_35_yr_snr']['count']+$collection_yoga['yoga_2_artistic_pair_yoga_competition_18_35_yr_snr']['count']).'">15.</td>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_artistic_pair_yoga_competition_18_35_yr_snr']['count']+$collection_yoga['yoga_2_artistic_pair_yoga_competition_18_35_yr_snr']['count']).'">
                                    Artistic Pair Yoga Competition <br>
                                    18 to 35 years (Senior) <br>
                                    01.01.1984 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$i).'.</td>';
                                    echo '<td>'.($player18->player_rank!='Other'?$player18->player_rank:$player18->player_rank_text).'</td>';
                                    echo '<td>'.($player18->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player18->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player18->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$i).'.</td>';
                                    echo '<td>'.($player18->player_rank!='Other'?$player18->player_rank:$player18->player_rank_text).'</td>';
                                    echo '<td>'.($player18->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player18->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player18->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                            foreach ($collection_yoga['yoga_2_artistic_pair_yoga_competition_18_35_yr_snr']['data'] as $slno16 => $player19)
                            {
                                if ($i == 0 && $pair_not_set)
                                {
                                    $pair_set = true;
                                    echo '<tr>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_artistic_pair_yoga_competition_18_35_yr_snr']['count']+$collection_yoga['yoga_2_artistic_pair_yoga_competition_18_35_yr_snr']['count']).'">15.</td>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_artistic_pair_yoga_competition_18_35_yr_snr']['count']+$collection_yoga['yoga_2_artistic_pair_yoga_competition_18_35_yr_snr']['count']).'">
                                    Artistic Pair Yoga Competition <br>
                                    18 to 35 years (Senior) <br>
                                    01.01.1984 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$i).'.</td>';
                                    echo '<td>'.($player19->player_rank!='Other'?$player19->player_rank:$player19->player_rank_text).'</td>';
                                    echo '<td>'.($player19->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player19->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player19->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$i).'.</td>';
                                    echo '<td>'.($player19->player_rank!='Other'?$player19->player_rank:$player19->player_rank_text).'</td>';
                                    echo '<td>'.($player19->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player19->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player19->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>15.</td>
                                <td>
                                    Artistic Pair Yoga Competition <br>
                                    18 to 35 years (Senior) <br>
                                    01.01.1984 to 31.12.2000
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if (
                            $collection_yoga['yoga_1_rhythmic_yoga_competition_18_35_yr_snr']['count'] > 0 || 
                            $collection_yoga['yoga_2_rhythmic_yoga_competition_18_35_yr_snr']['count'] > 0 
                        )
                        {
                            $j = 0;
                            $pair_not_set = true;
                            foreach ($collection_yoga['yoga_1_rhythmic_yoga_competition_18_35_yr_snr']['data'] as $slno17 => $player20)
                            {
                                if ($j == 0)
                                {
                                    $pair_not_set = false;
                                    echo '<tr>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_rhythmic_yoga_competition_18_35_yr_snr']['count']+$collection_yoga['yoga_2_rhythmic_yoga_competition_18_35_yr_snr']['count']).'">16.</td>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_rhythmic_yoga_competition_18_35_yr_snr']['count']+$collection_yoga['yoga_2_rhythmic_yoga_competition_18_35_yr_snr']['count']).'">
                                    Rhythmic Yoga Competition <br>
                                    18 to 35 years (Senior) <br>
                                    01.01.1984 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$j).'.</td>';
                                    echo '<td>'.($player20->player_rank!='Other'?$player20->player_rank:$player20->player_rank_text).'</td>';
                                    echo '<td>'.($player20->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player20->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player20->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$j).'.</td>';
                                    echo '<td>'.($player20->player_rank!='Other'?$player20->player_rank:$player20->player_rank_text).'</td>';
                                    echo '<td>'.($player20->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player20->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player20->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                            foreach ($collection_yoga['yoga_2_rhythmic_yoga_competition_18_35_yr_snr']['data'] as $slno18 => $player21)
                            {
                                if ($j == 0 && $pair_not_set)
                                {
                                    $pair_set = true;
                                    echo '<tr>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_rhythmic_yoga_competition_18_35_yr_snr']['count']+$collection_yoga['yoga_2_rhythmic_yoga_competition_18_35_yr_snr']['count']).'">16.</td>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_rhythmic_yoga_competition_18_35_yr_snr']['count']+$collection_yoga['yoga_2_rhythmic_yoga_competition_18_35_yr_snr']['count']).'">
                                    Rhythmic Yoga Competition <br>
                                    18 to 35 years (Senior) <br>
                                    01.01.1984 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$j).'.</td>';
                                    echo '<td>'.($player21->player_rank!='Other'?$player21->player_rank:$player21->player_rank_text).'</td>';
                                    echo '<td>'.($player21->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player21->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player21->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$j).'.</td>';
                                    echo '<td>'.($player21->player_rank!='Other'?$player21->player_rank:$player21->player_rank_text).'</td>';
                                    echo '<td>'.($player21->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player21->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player21->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>16.</td>
                                <td>
                                    Rhythmic Yoga Competition <br>
                                    18 to 35 years (Senior) <br>
                                    01.01.1984 to 31.12.2000
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if (
                            $collection_yoga['yoga_1_free_flow_yoga_dance_competition_18_35_yr']['count'] > 0 || 
                            $collection_yoga['yoga_2_free_flow_yoga_dance_competition_18_35_yr']['count'] > 0 
                        )
                        {
                            $k = 0;
                            $pair_not_set = true;
                            foreach ($collection_yoga['yoga_1_free_flow_yoga_dance_competition_18_35_yr']['data'] as $slno19 => $player22)
                            {
                                if ($k == 0)
                                {
                                    $pair_not_set = false;
                                    echo '<tr>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_free_flow_yoga_dance_competition_18_35_yr']['count']+$collection_yoga['yoga_2_free_flow_yoga_dance_competition_18_35_yr']['count']).'">17.</td>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_free_flow_yoga_dance_competition_18_35_yr']['count']+$collection_yoga['yoga_2_free_flow_yoga_dance_competition_18_35_yr']['count']).'">
                                    Free Flow Yoga Dance Competition <br>
                                    18 to 35 years <br>
                                    01.01.1984 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$k).'.</td>';
                                    echo '<td>'.($player22->player_rank!='Other'?$player22->player_rank:$player22->player_rank_text).'</td>';
                                    echo '<td>'.($player22->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player22->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player22->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$k).'.</td>';
                                    echo '<td>'.($player22->player_rank!='Other'?$player22->player_rank:$player22->player_rank_text).'</td>';
                                    echo '<td>'.($player22->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player22->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player22->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                            foreach ($collection_yoga['yoga_2_free_flow_yoga_dance_competition_18_35_yr']['data'] as $slno20 => $player23)
                            {
                                if ($k == 0 && $pair_not_set)
                                {
                                    $pair_set = true;
                                    echo '<tr>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_free_flow_yoga_dance_competition_18_35_yr']['count']+$collection_yoga['yoga_2_free_flow_yoga_dance_competition_18_35_yr']['count']).'">17.</td>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_free_flow_yoga_dance_competition_18_35_yr']['count']+$collection_yoga['yoga_2_free_flow_yoga_dance_competition_18_35_yr']['count']).'">
                                    Free Flow Yoga Dance Competition <br>
                                    18 to 35 years <br>
                                    01.01.1984 to 31.12.2000
                                    </td>';
                                    echo '<td>'.(++$k).'.</td>';
                                    echo '<td>'.($player23->player_rank!='Other'?$player23->player_rank:$player23->player_rank_text).'</td>';
                                    echo '<td>'.($player23->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player23->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player23->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$k).'.</td>';
                                    echo '<td>'.($player23->player_rank!='Other'?$player23->player_rank:$player23->player_rank_text).'</td>';
                                    echo '<td>'.($player23->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player23->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player23->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>17.</td>
                                <td>
                                    Free Flow Yoga Dance Competition <br>
                                    18 to 35 years <br>
                                    01.01.1984 to 31.12.2000
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_1_professional_yogasana_competition_under_30_year']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_professional_yogasana_competition_under_30_year']['data'] as $slno21 => $player24)
                            {
                                if ($slno21 == 0)
                                {
                                    $pair_set = true;
                                    echo '<tr>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_professional_yogasana_competition_under_30_year']['count']).'">18.</td>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_professional_yogasana_competition_under_30_year']['count']).'">
                                    Professional Yogasana Competition <br>
                                    (Men Under 30 Year) <br>
                                    1.1.1989 to 31.12.1997
                                    </td>';
                                    echo '<td>'.(++$slno21).'.</td>';
                                    echo '<td>'.($player24->player_rank!='Other'?$player24->player_rank:$player24->player_rank_text).'</td>';
                                    echo '<td>'.($player24->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player24->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player24->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno21).'.</td>';
                                    echo '<td>'.($player24->player_rank!='Other'?$player24->player_rank:$player24->player_rank_text).'</td>';
                                    echo '<td>'.($player24->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player24->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player24->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>18.</td>
                                <td>
                                    Professional Yogasana Competition <br>
                                    (Men Under 30 Year) <br>
                                    1.1.1989 to 31.12.1997
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }

                        if ($collection_yoga['yoga_1_professional_yogasana_competition_above_30_year']['count'] > 0)
                        {
                            foreach ($collection_yoga['yoga_1_professional_yogasana_competition_above_30_year']['data'] as $slno22 => $player25)
                            {
                                if ($slno22 == 0)
                                {
                                    $pair_set = true;
                                    echo '<tr>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_professional_yogasana_competition_above_30_year']['count']).'">19.</td>';
                                    echo '<td rowspan="'.($collection_yoga['yoga_1_professional_yogasana_competition_above_30_year']['count']).'">
                                    Professional Yogasana Competition <br>
                                    (Men Above 30 Year) <br>
                                    31.12.1988
                                    </td>';
                                    echo '<td>'.(++$slno22).'.</td>';
                                    echo '<td>'.($player25->player_rank!='Other'?$player25->player_rank:$player25->player_rank_text).'</td>';
                                    echo '<td>'.($player25->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player25->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player25->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                                else
                                {
                                    echo '<tr>';
                                    echo '<td>'.(++$slno22).'.</td>';
                                    echo '<td>'.($player25->player_rank!='Other'?$player25->player_rank:$player25->player_rank_text).'</td>';
                                    echo '<td>'.($player25->player_name).'</td>';
                                    echo '<td>'.(date('d M Y',strtotime($player25->player_dob))).'</td>';
                                    echo '<td>'.($gender_ary[$player25->player_gender]).'</td>';
                                    echo '</tr>';
                                }
                            }
                        }
                        else
                        {
                            ?>
                            <tr>
                                <td>19.</td>
                                <td>
                                    Professional Yogasana Competition <br>
                                    (Men Above 30 Year) <br>
                                    31.12.1988
                                </td>
                                <td colspan="5"></td>
                            </tr>
                            <?php
                        }
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="7" align="center">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_yg > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in minimum three months service in this department. <br>
                        &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
                        &nbsp;&nbsp;- The entry fee for the above championship have been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Volleyball Cluster-2018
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
                68<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2019 <br>
                25 Bn BSF Chhawla camp and 95 Bn BSF Bhondsi, Gurugram <br>
                w.e.f 03<sup>rd</sup> to 07<sup>th</sup> March, 2020<br>

                <br> NOMINAL ROLL RANK WISE BREAKUP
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
                        <td>Volleyball (Men)</td>
                        <td><?php echo $composition_of_party['volleyball'][1]['GO']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][1]['INSP']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][1]['SI']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][1]['ASI']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][1]['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][1]['Constable']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][1]['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][1]['Other']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][1]['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Volleyball (Women)</td>
                        <td><?php echo $composition_of_party['volleyball'][2]['GO']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][2]['INSP']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][2]['SI']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][2]['ASI']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][2]['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][2]['Constable']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][2]['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][2]['Other']; ?></td>
                        <td><?php echo $composition_of_party['volleyball'][2]['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Basketball (Men)</td>
                        <td><?php echo $composition_of_party['basketball'][1]['GO']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][1]['INSP']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][1]['SI']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][1]['ASI']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][1]['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][1]['Constable']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][1]['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][1]['Other']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][1]['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Basketball (Women)</td>
                        <td><?php echo $composition_of_party['basketball'][2]['GO']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][2]['INSP']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][2]['SI']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][2]['ASI']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][2]['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][2]['Constable']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][2]['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][2]['Other']; ?></td>
                        <td><?php echo $composition_of_party['basketball'][2]['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Handball (Men)</td>
                        <td><?php echo $composition_of_party['handball'][1]['GO']; ?></td>
                        <td><?php echo $composition_of_party['handball'][1]['INSP']; ?></td>
                        <td><?php echo $composition_of_party['handball'][1]['SI']; ?></td>
                        <td><?php echo $composition_of_party['handball'][1]['ASI']; ?></td>
                        <td><?php echo $composition_of_party['handball'][1]['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['handball'][1]['Constable']; ?></td>
                        <td><?php echo $composition_of_party['handball'][1]['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['handball'][1]['Other']; ?></td>
                        <td><?php echo $composition_of_party['handball'][1]['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Handball (Women)</td>
                        <td><?php echo $composition_of_party['handball'][2]['GO']; ?></td>
                        <td><?php echo $composition_of_party['handball'][2]['INSP']; ?></td>
                        <td><?php echo $composition_of_party['handball'][2]['SI']; ?></td>
                        <td><?php echo $composition_of_party['handball'][2]['ASI']; ?></td>
                        <td><?php echo $composition_of_party['handball'][2]['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['handball'][2]['Constable']; ?></td>
                        <td><?php echo $composition_of_party['handball'][2]['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['handball'][2]['Other']; ?></td>
                        <td><?php echo $composition_of_party['handball'][2]['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Yoga (Men)</td>
                        <td><?php echo $composition_of_party['yoga'][1]['GO']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][1]['INSP']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][1]['SI']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][1]['ASI']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][1]['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][1]['Constable']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][1]['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][1]['Other']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][1]['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Yoga (Women)</td>
                        <td><?php echo $composition_of_party['yoga'][2]['GO']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][2]['INSP']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][2]['SI']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][2]['ASI']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][2]['Head Constable']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][2]['Constable']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][2]['Class IV']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][2]['Other']; ?></td>
                        <td><?php echo $composition_of_party['yoga'][2]['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>Total</td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['GO']+
                            $composition_of_party['grand_total'][2]['GO'];
                            ?>
                        </td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['INSP']+
                            $composition_of_party['grand_total'][2]['INSP'];
                            ?>
                        </td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['SI']+
                            $composition_of_party['grand_total'][2]['SI'];
                            ?>
                        </td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['ASI']+
                            $composition_of_party['grand_total'][2]['ASI'];
                            ?>
                        </td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['Head Constable']+
                            $composition_of_party['grand_total'][2]['Head Constable'];
                            ?>
                        </td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['Constable']+
                            $composition_of_party['grand_total'][2]['Constable'];
                            ?>
                        </td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['Class IV']+
                            $composition_of_party['grand_total'][2]['Class IV'];
                            ?>
                        </td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['Other']+
                            $composition_of_party['grand_total'][2]['Other'];
                            ?>
                        </td>
                        <td>
                            <?php echo 
                            $composition_of_party['grand_total'][1]['Total']+
                            $composition_of_party['grand_total'][2]['Total'];
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

  
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
             68<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2019 <br>
             25 Bn BSF Chhawla camp and 95 Bn BSF Bhondsi, Gurugram <br>
             w.e.f 03<sup>rd</sup> to 07<sup>th</sup> March, 2020<br>

                <br> COMPOSITION OF TEAM
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Name of the Team</th>
                        <th>GOs with Ranks</th>
                        <th>Inspector</th>
                        <th>SIs</th>
                        <th>ASIs</th>
                        <th>HCs</th>
                        <th>Constables</th>
                        <th>Class IV</th>
                        <th>Other</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td align="center"><?php echo $cpo ? $scpo_data['inst_name'] : '-'; ?></td>
                        <td align="center"><?php echo ($party_composition['men']['GO']+$party_composition['women']['GO']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['INSP']+$party_composition['women']['INSP']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['SI']+$party_composition['women']['SI']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['ASI']+$party_composition['women']['ASI']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['Head Constable']+$party_composition['women']['Head Constable']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['Constable']+$party_composition['women']['Constable']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['Class IV']+$party_composition['women']['Class IV']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['Other']+$party_composition['women']['Other']); ?></td>
                        <td align="center"><?php echo ($party_composition['men']['Total']+$party_composition['women']['Total']); ?></td>
                    </tr>
                </table>
            </div>
        </div>
     <div class="box_signature">
         <?php echo $scpo_signature_pdf; ?>
     </div>
    </div>

    <!-- List of Officials/Staff -->
    <?php
    if ($no_of_ofcl_staff > 0)
    {
        ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                 68<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2019 <br>
                 25 Bn BSF Chhawla camp and 95 Bn BSF Bhondsi, Gurugram <br>
                 w.e.f 03<sup>rd</sup> to 07<sup>th</sup> March, 2020<br>
                    <br>List of Officials/Staff
                </div>
                <div style="clear:both"></div>
            
                <div class="box_tables">
                    <div class="box_tables_table_only">
                        <table cellspacing="0" style="width:100%" class="tdp5">
                            <tr>
                                                    <th width="5%" >S.No</th>
                                                    <th width="20%" >Rank/Category</th>
                                                    <th width="40%" >Name</th>
                                                    <th width="15%" >Gender</th>
                                                    <th width="20%" >Role</th>
                                                </tr>
                                               <?php
                                               foreach ($official_staff as $srno => $ofcl_staf)
                                               {?>
                                            
                                                    <tr>
                                                        <td><?php echo ++$srno;?></td>                      
                                                        <td><?php echo $ofcl_staf['rank']; ?></td>
                                                        <td><?php echo $ofcl_staf['name']; ?> </td>
                                                        <td><?php echo $ofcl_staf['gender']==1?'Male':'Female';?></td>
                                                        <td><?php echo $ofcl_staf['role'];?></td>
                                                       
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
                   68<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2019 <br>
                   25 Bn BSF Chhawla camp and 95 Bn BSF Bhondsi, Gurugram <br>
                   w.e.f 03<sup>rd</sup> to 07<sup>th</sup> March, 2020<br>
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
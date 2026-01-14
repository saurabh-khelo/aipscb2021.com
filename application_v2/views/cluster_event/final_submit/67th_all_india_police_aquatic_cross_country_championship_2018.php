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

    <!-- Entry Form (Swimming) -->

    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2018 <br>
                TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH <br>
                FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019 <br>

                <br> ENTRY FORM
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
                            <?php echo $scpo_data_team_mngr_f1 = array_key_exists('team_mngr_f1',$scpo_data)?$scpo_data['team_mngr_f1']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_team_mngr_f3 = array_key_exists('team_mngr_f3',$scpo_data)?$scpo_data['team_mngr_f3']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('coach_a_f1',$scpo_data)?$scpo_data['coach_a_f1']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('coach_a_f2',$scpo_data)?$scpo_data['coach_a_f2']:''; ?>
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
                    if ($count_sw > 0)
                    {
                        $i=0;
                        foreach ($swimming_ref_data as $sw_ref_k => $sw_ref_v)
                        {
                            if (array_key_exists($sw_ref_k,$bulk_players_sw))
                            {
                                foreach ($bulk_players_sw[$sw_ref_k]['data'] as $srno1 => $player1)
                                {
                                    if ($srno1 == 0)
                                    {
                                        echo '<tr class="elder">';
                                        echo '<td rowspan="'.($bulk_players_sw[$sw_ref_k]['count']).'">'.(++$i).'.</td>';
                                        echo '<td rowspan="'.($bulk_players_sw[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                        echo '<td>'.(++$srno1).'.</td>';
                                        echo '<td>'.($player1->player_rank).'</td>';
                                        echo '<td>'.($player1->player_name).'</td>';
                                        echo '<td rowspan="'.($bulk_players_sw[$sw_ref_k]['count']).'"></td>';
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
        <?php if ($count_sw > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department. <br>
                        &nbsp;&nbsp;- All competitors listed above have completed 18 years (in age). <br>
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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
                67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2018 <br>
                TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH <br>
                FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019 <br>

                <br> ENTRY FORM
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
                            <?php echo $scpo_data_team_mngr_f1; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_team_mngr_f3; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('coach_a_f3',$scpo_data)?$scpo_data['coach_a_f3']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('coach_a_f4',$scpo_data)?$scpo_data['coach_a_f4']:''; ?>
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
                    if ($count_dv > 0)
                    {
                        $j=0;
                        foreach ($diving_ref_data as $dv_ref_k => $dv_ref_v)
                        {
                            if (array_key_exists($dv_ref_k,$bulk_players_dv))
                            {
                                foreach ($bulk_players_dv[$dv_ref_k]['data'] as $srno2 => $player2)
                                {
                                    if ($srno2 == 0)
                                    {
                                        echo '<tr class="elder">';
                                        echo '<td rowspan="'.($bulk_players_dv[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                        echo '<td rowspan="'.($bulk_players_dv[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                        echo '<td>'.(++$srno2).'.</td>';
                                        echo '<td>'.($player2->player_rank).'</td>';
                                        echo '<td>'.($player2->player_name).'</td>';
                                        echo '<td rowspan="'.($bulk_players_dv[$dv_ref_k]['count']).'"></td>';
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
        <?php if ($count_dv > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department. <br>
                        &nbsp;&nbsp;- All competitors listed above have completed 18 years (in age). <br>
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Cross Country - 10 Kms) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2018 <br>
                TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH <br>
                FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019 <br>

                <br> ENTRY FORM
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
                            <?php echo $scpo_data_team_mngr_f1; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_team_mngr_f3; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('coach_a_f5',$scpo_data)?$scpo_data['coach_a_f5']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('coach_a_f6',$scpo_data)?$scpo_data['coach_a_f6']:''; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th style="text-align:left;">Sl.No.</th>
                        <th style="text-align:left;">Rank</th>
                        <th style="text-align:left;">Name of the Competitor</th>
                    </tr>
                    <?php
                    if ($count_cc > 0)
                    {
                        foreach ($bulk_players_cc as $srno3 => $player3)
                        {
                            echo '<tr>';
                            echo '<td>'.(++$srno3).'.</td>';
                            echo '<td>'.($player3->player_rank).'</td>';
                            echo '<td>'.($player3->player_name).'</td>';
                            echo '</tr>';
                        }
                        echo '<tr>';
                        echo '<th colspan="3" style="text-align:left;">Reserve</th>';
                        echo '</tr>';
                        echo '<tr>';
                        echo '<td>'.(++$srno3).'.</td>';
                        echo '<td></td>';
                        echo '<td></td>';
                        echo '</tr>';
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="3">N/A</td>
                        </tr>
                        <tr>
                            <th colspan="3" style="text-align:left;">Reserve</th>
                        </tr>
                        <tr>
                            <td colspan="3">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_cc > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department. <br>
                        &nbsp;&nbsp;- All competitors listed above have completed 18 years (in age). <br>
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
                    </div>
                </div>
            </div>
        <?php } ?>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Entry Form (Water Polo) -->

    <pagebreak />
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2018 <br>
                TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH <br>
                FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019 <br>

                <br> ENTRY FORM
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
                            <?php echo $scpo_data_team_mngr_f1; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo $scpo_data_team_mngr_f3; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Name of the Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('coach_a_f7',$scpo_data)?$scpo_data['coach_a_f7']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Mobile No. of the Coach</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('coach_a_f8',$scpo_data)?$scpo_data['coach_a_f8']:''; ?>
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
                        <th>Rank</th>
                        <th>Name of the Competitor</th>
                    </tr>
                    <?php
                    if ($count_wp > 0)
                    {
                        foreach ($bulk_players_wp as $srno4 => $player4)
                        {
                            echo '<tr>';
                            echo '<td>'.(++$srno4).'.</td>';
                            echo '<td>'.($player4->player_rank).'</td>';
                            echo '<td>'.($player4->player_name).'</td>';
                            echo '</tr>';
                        }
                    }
                    else
                    {
                        ?>
                        <tr>
                            <td colspan="3">N/A</td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <?php if ($count_wp > 0) { ?>
            <div class="box_tables">
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                    <div class="certified_that_oaths">
                        &nbsp;&nbsp;- All competitors listed above have put in a minimum of three months service in this state Police department. <br>
                        &nbsp;&nbsp;- All competitors listed above have completed 18 years (in age). <br>
                        &nbsp;&nbsp;- The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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
                67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2018 <br>
                TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH <br>
                FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019 <br>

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

    <!-- Nominal Roll -->

    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                CHAMPIONSHIP-2018 <br>
                TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH <br>
                FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019 <br>

                <br> NOMINAL ROLL
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Sl.No.</th>
                        <th>Rank</th>
                        <th>No.</th>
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
                        echo '<td></td>';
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
                    67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY <br>
                    CHAMPIONSHIP-2018 <br>
                    TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH <br>
                    FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019 <br>

                    <br> TRAVEL PLAN
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>Name</th>
                            <th>Date/Time</th>
                            <th>Mode of Transport</th>
                            <th>Details</th>
                        </tr>
                        <?php
                        foreach ($travel_plan as $tplan)
                        {
                            echo 
                            '<tr>
                            <td>'.(is_null($tplan->player_id2) ? $tplan->player_name : $tplan->player_name2).'</td>
                            <td>'.(date('d M, Y',strtotime($tplan->tplan_date))).'</td>
                            <td>'.($tplan->tplan_mot=='bus' ? 'Bus' : ($tplan->tplan_mot=='train' ? 'Train' : ($tplan->tplan_mot=='air' ? 'Air' : ($tplan->tplan_mot=='personal_vehicle' ? 'Personal Vehicle' : '')))).'</td>
                            <td>'.($tplan->tplan_dtl).'</td>
                            </tr>';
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
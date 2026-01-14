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
                12<sup>TH</sup> ALL INDIA POLICE SHOOTING SPORTS CHAMPIONSHIP-2018 <br>
                VATTIYOORKAVU SHOOTING RANGE, THIRUVANANTHAPURAM, KERALA <br>
                (FROM 27<sup>TH</sup> FEBRUARY TO 04<sup>TH</sup> MARCH, 2019) <br>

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
                            <?php echo array_key_exists('team_mngr_f1',$scpo_data)?$scpo_data['team_mngr_f1']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">3. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('team_mngr_f3',$scpo_data)?$scpo_data['team_mngr_f3']:''; ?>
                        </td>
                    </tr>
                    <!-- Wrestling Male -->
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Name of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('team_captain_f1',$scpo_data)?$scpo_data['team_captain_f1']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Mobile No. of Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('team_captain_f3',$scpo_data)?$scpo_data['team_captain_f3']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Name of The Medical Officer</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('team_doc_f1',$scpo_data)?$scpo_data['team_doc_f1']:''; ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">7. Mobile No. of Medical Officer</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php echo array_key_exists('team_doc_f3',$scpo_data)?$scpo_data['team_doc_f3']:''; ?>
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
                12<sup>TH</sup> ALL INDIA POLICE SHOOTING SPORTS CHAMPIONSHIP-2018 <br>
                VATTIYOORKAVU SHOOTING RANGE, THIRUVANANTHAPURAM, KERALA <br>
                (FROM 27<sup>TH</sup> FEBRUARY TO 04<sup>TH</sup> MARCH, 2019) <br>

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
                                    echo
                                    '<tr>
                                    <td align="center">'.++$srno.'.</td>
                                    <td align="center">'.$player->player_rank.'</td>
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
                    &nbsp;&nbsp;- All the competitors listed above have completed more than three months service in this department. <br>
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years of age. <br>
                    &nbsp;&nbsp;- The entry fee for the above championship has been paid to the Organising Secretary, 
                    12<sup>th</sup> All India Police Shooting Sports Championship-2018. <br>
                    &nbsp;&nbsp;- All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.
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
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                12<sup>TH</sup> ALL INDIA POLICE SHOOTING SPORTS CHAMPIONSHIP-2018 <br>
                VATTIYOORKAVU SHOOTING RANGE, THIRUVANANTHAPURAM, KERALA <br>
                (FROM 27<sup>TH</sup> FEBRUARY TO 04<sup>TH</sup> MARCH, 2019) <br>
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
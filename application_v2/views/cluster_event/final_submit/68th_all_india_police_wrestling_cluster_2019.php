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
                68 <sup>th</sup> All India Police Wrestling Cluster-2019
                <br> at Madhuban(Karnal)
                <br> from 24 <sup>th</sup> to 28 <sup>th</sup> February, 2020. <br>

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
                            <?php
                            $cpo = (array_key_exists('inst_name',$scpo_data));
                            echo $cpo ? $scpo_data['inst_name'] : $white_spc_20;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">2. Name of the Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $tmngr = $team_manager_details;
                            echo  $tmngr;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">3. Mobile No. of Team Manager</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $team_manager_details_mobile;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Name of the Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $tc = $team_captain_details;
                            echo  $tc;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Mobile No. of Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $team_captain_details_mobile;
                            ?>
                        </td>
                    </tr>

                    <!-- Wrestling Men -->
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Name of coach (Wrestling Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_wr = $wrestling_coach_details_men;
                            echo $c_m_wr ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">7. Mobile No. of coach (Wrestling Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $wrestling_coach_details_men_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Wrestling Women -->
                    <tr>
                        <td align="left" style="font-weight:bold;">8. Name of coach (Wrestling Women)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_f_wr = $wrestling_coach_details_women;
                            echo $c_f_wr ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">9. Mobile No. of coach (Wrestling Women)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $wrestling_coach_details_women_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Weight Lifting Men -->
                    <tr>
                        <td align="left" style="font-weight:bold;">10. Name of coach (Weight Lifting Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_wl = $weight_lifting_coach_details_men;
                            echo $c_m_wl ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">11. Mobile No. of coach (Weight Lifting Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $weight_lifting_coach_details_men_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Weight Lifting Women -->
                    <tr>
                        <td align="left" style="font-weight:bold;">12. Name of coach (Weight Lifting Women)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_f_wl = $weight_lifting_coach_details_women;
                            echo $c_f_wl ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">13. Mobile No. of coach (Weight Lifting Women)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $weight_lifting_coach_details_women_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Boxing Men -->
                    <tr>
                        <td align="left" style="font-weight:bold;">14. Name of coach (Boxing Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_bx = $boxing_coach_details_men;
                            echo $c_m_bx ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">15. Mobile No. of coach (Boxing Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $boxing_coach_details_men_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Boxing Women -->
                    <tr>
                        <td align="left" style="font-weight:bold;">16. Name of coach (Boxing Women)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_f_bx = $boxing_coach_details_women;
                            echo $c_f_bx ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">17. Mobile No. of coach (Boxing Women)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $boxing_coach_details_women_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Kabaddi Men -->
                    <tr>
                        <td align="left" style="font-weight:bold;">18. Name of coach (Kabaddi Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_kb =$kabaddi_coach_details_men;
                            echo $c_m_kb ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">19. Mobile No. of coach (Kabaddi Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $kabaddi_coach_details_men_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Kabaddi Women -->
                    <tr>
                        <td align="left" style="font-weight:bold;">20. Name of coach (Kabaddi Women)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_f_kb =$kabaddi_coach_details_women;
                            echo $c_f_kb ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">21. Mobile No. of coach (Kabaddi Women)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $kabaddi_coach_details_women_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Body Building Men -->
                    <tr>
                        <td align="left" style="font-weight:bold;">22. Name of coach (Body Building Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_bb = $body_building_coach_details_men;
                            echo $c_m_bb ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">23. Mobile No. of coach (Body Building Men)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $body_building_coach_details_men_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Sports First Aid Asst. -->
                    <tr>
                        <td align="left" style="font-weight:bold;">24. Name of Doctor</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $doctor_details;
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

    

    <!-- List of Competitors -->
    <?php if ($count>0) { ?>
        <div class="box_head_blocks page_orientation_landscape">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    68 <sup>th</sup> All India Police Wrestling Cluster-2019
                    <br> at Madhuban(Karnal)
                    <br> from 24 <sup>th</sup> to 28 <sup>th</sup> February, 2020. <br>

                    <br> LIST OF COMPETITORS
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th style="width:10%;text-align:left;">Sr.No.</th>
                            <th style="width:10%;text-align:left;">Rank</th>
                            <th style="width:10%;text-align:left;">Name of the Participant</th>
                            <th style="width:10%;text-align:left;">Gender</th>
                            <th style="width:10%;text-align:left;">Weight Category/Event</th>
                            <th style="width:10%;text-align:left;">Remarks if Any</th>
                        </tr>
                        <?php
                        foreach ($players as $srno => $player)
                        {
                            if ($player->player_gender == 1)
                            {
                                if ( ! in_array($player->player_id,$men))
                                {
                                    $men[]=$player->player_id;
                                }
                            }
                            else if ($player->player_gender == 2)
                            {
                                if ( ! in_array($player->player_id,$women))
                                {
                                    $women[]=$player->player_id;
                                }
                            }
                               $prankt="";
                            if(isset($player->player_rank) && $player->player_rank=='Other')
                                $prankt=isset($player->player_rank_text) ? ucfirst($player->player_rank_text):"-";
                            else
                                $prankt=isset($player->player_rank) ? ucfirst($player->player_rank): "-";
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$prankt.'</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.($player->player_gender == 1 ? 'Men' : 'Women').'</td>
                                <td>'.(
                                    $event_name[$player->player_id]
                                    ).'</td>
                                <td></td>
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
                        &nbsp;&nbsp;- All the competitors listed above have completed more than three months of service in this department as on 23/02/2020. <br>
                        &nbsp;&nbsp;- All the participants listed above are more than 18 years of age as on 23/02/2020. <br>
                        &nbsp;&nbsp;- The entry fee for the above championship will be paid to the Organising Secretary, 68<sup>th</sup> All India Police Wrestling Cluster-2019. <br>
                       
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
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
             68 <sup>th</sup> All India Police Wrestling Cluster-2019
             <br> at Madhuban(Karnal)
             <br> from 24 <sup>th</sup> to 28 <sup>th</sup> February, 2020. <br>

                <br> NOMINAL ROLL
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th colspan="20">
                            68 <sup>th</sup> All India Police Wrestling Cluster-2019
                        </th>
                    </tr>
                    <tr>
                        <th rowspan="2" text-rotate="90">S.No.</th>
                        <th rowspan="2" text-rotate="90">Team Manager</th>
                        <th rowspan="2" text-rotate="90">I/C</th>
                        <th colspan="3">Wrestling</th>
                        <th colspan="3">Weight Lifting</th>
                        <th colspan="3">Boxing</th>
                        <th colspan="3">Kabaddi</th>
                        <th colspan="2">Body <br> Building</th>
                        <th colspan="2">Other <br> Staff</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th text-rotate="90">Women</th>
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th text-rotate="90">Women</th>
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th text-rotate="90">Women</th>
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th text-rotate="90">Women</th>
                        <th text-rotate="90">Coach</th>
                        <th text-rotate="90">Men</th>
                        <th>Men</th>
                        <th>Women</th>
                        <th></th>
                    </tr>
                    <tr>
                        <td>1.</td>
                        <td><?php echo $ca = $tmngr?1:0; ?></td>
                        <td><?php echo $cb = $tc?1:0; ?></td>

                        <td><?php echo $cc = ($c_m_wr ? 1 : 0) + ($c_f_wr ? 1 : 0); ?></td>
                        <td><?php echo $c_m_wr ? 1 : 0; ?></td>
                        <td><?php echo $c_f_wr ? 1 : 0; ?></td>

                        <td><?php echo $cd = ($c_m_wl ? 1 : 0) + ($c_f_wl ? 1 : 0); ?></td>
                        <td><?php echo $c_m_wl ? 1 : 0; ?></td>
                        <td><?php echo $c_f_wl ? 1 : 0; ?></td>

                        <td><?php echo $ce = ($c_m_bx ? 1 : 0) + ($c_f_bx ? 1 : 0); ?></td>
                        <td><?php echo $c_m_bx ? 1 : 0; ?></td>
                        <td><?php echo $c_f_bx ? 1 : 0; ?></td>

                        <td><?php echo $cf = ($c_m_kb ? 1 : 0) + ($c_f_kb ? 1 : 0); ?></td>
                        <td><?php echo $c_m_kb ? 1 : 0; ?></td>
                        <td><?php echo $c_f_kb ? 1 : 0; ?></td>

                        <td><?php echo $cg = ($c_m_bb ? 1 : 0); ?></td>
                        <td><?php echo $c_m_bb ? 1 : 0; ?></td>

                        <td><?php echo $no_of_ofcl_staff_men; ?></td>
                        <td><?php echo $no_of_ofcl_staff_women; ?></td>
                        <td><?php echo $ca + $cb + $cc + $cd + $ce + $cf + $cg+$no_of_ofcl_staff_men+$no_of_ofcl_staff_women; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Nominal Roll Rank wise Breakup -->
    <pagebreak />
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
                68 <sup>th</sup> All India Police Wrestling Cluster-2019
                <br> at Madhuban(Karnal)
                <br> from 24 <sup>th</sup> to 28 <sup>th</sup> February, 2020. <br>

                <br> NOMINAL ROLL RANK WISE BREAKUP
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
                    <!-- Wrestling -->
                    <tr>
                        <td>1.</td>
                        <td style="text-align:left;">Wrestling Men</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['men']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['wrestling']['men']['INSP']+$nominal_roll_rankwise['wrestling']['men']['SI']+$nominal_roll_rankwise['wrestling']['men']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['men']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['men']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['men']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['men']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['men']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>2.</td>
                        <td style="text-align:left;">Wrestling Women</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['women']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['wrestling']['women']['INSP']+$nominal_roll_rankwise['wrestling']['women']['SI']+$nominal_roll_rankwise['wrestling']['women']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['women']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['women']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['women']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['women']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['wrestling']['women']['Total']; ?></td>
                    </tr>
                    <!-- Weight Lifting -->
                    <tr>
                        <td>3.</td>
                        <td style="text-align:left;">Weight Lifting Men</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['men']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['weight_lifting']['men']['INSP']+$nominal_roll_rankwise['weight_lifting']['men']['SI']+$nominal_roll_rankwise['weight_lifting']['men']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>4.</td>
                        <td style="text-align:left;">Weight Lifting Women</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['women']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['weight_lifting']['women']['INSP']+$nominal_roll_rankwise['weight_lifting']['women']['SI']+$nominal_roll_rankwise['weight_lifting']['women']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Total']; ?></td>
                    </tr>
                    <!-- Boxing -->
                    <tr>
                        <td>5.</td>
                        <td style="text-align:left;">Boxing Men</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['men']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['boxing']['men']['INSP']+$nominal_roll_rankwise['boxing']['men']['SI']+$nominal_roll_rankwise['boxing']['men']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['men']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['men']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['men']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['men']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['men']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>6.</td>
                        <td style="text-align:left;">Boxing Women</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['women']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['boxing']['women']['INSP']+$nominal_roll_rankwise['boxing']['women']['SI']+$nominal_roll_rankwise['boxing']['women']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['women']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['women']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['women']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['women']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['boxing']['women']['Total']; ?></td>
                    </tr>
                    <!-- Kabaddi -->
                    <tr>
                        <td>7.</td>
                        <td style="text-align:left;">Kabaddi Men</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['men']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['kabaddi']['men']['INSP']+$nominal_roll_rankwise['kabaddi']['men']['SI']+$nominal_roll_rankwise['kabaddi']['men']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['men']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['men']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['men']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['men']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['men']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>8.</td>
                        <td style="text-align:left;">Kabaddi Women</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['women']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['kabaddi']['women']['INSP']+$nominal_roll_rankwise['kabaddi']['women']['SI']+$nominal_roll_rankwise['kabaddi']['women']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['women']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['women']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['women']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['women']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['kabaddi']['women']['Total']; ?></td>
                    </tr>
                    <!-- Body Building -->
                    <tr>
                        <td>9.</td>
                        <td style="text-align:left;">Body Building Men</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['body_building']['men']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['body_building']['men']['INSP']+$nominal_roll_rankwise['body_building']['men']['SI']+$nominal_roll_rankwise['body_building']['men']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['body_building']['men']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['body_building']['men']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['body_building']['men']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['body_building']['men']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['body_building']['men']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td>10.</td>
                        <td style="text-align:left;">ADM Staff</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>11.</td>
                        <td style="text-align:left;">Grand Total</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['grand_total']['INSP']+$nominal_roll_rankwise['grand_total']['SI']+$nominal_roll_rankwise['grand_total']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['Head Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['Constable']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['Class IV']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['grand_total']['Total']; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Composition of Party -->
    <pagebreak />
    <div class="box_head_blocks page_orientation_landscape">
        <div class="box_heading">
            <div class="box_heading_text_only">
              68 <sup>th</sup> All India Police Wrestling Cluster-2019
              <br> at Madhuban(Karnal)
              <br> from 24 <sup>th</sup> to 28 <sup>th</sup> February, 2020. <br>

                <br> COMPOSITION OF PARTY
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
                    68 <sup>th</sup> All India Police Wrestling Cluster-2019
                    <br> at Madhuban(Karnal)
                    <br> from 24 <sup>th</sup> to 28 <sup>th</sup> February, 2020. <br>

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

    <?php if (count($travel_plan)>0) { ?>
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
             68 <sup>th</sup> All India Police Wrestling Cluster-2019
             <br> at Madhuban(Karnal)
             <br> from 24 <sup>th</sup> to 28 <sup>th</sup> February, 2020. <br>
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
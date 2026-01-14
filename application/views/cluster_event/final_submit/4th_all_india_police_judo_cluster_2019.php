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
                4<sup>th</sup> All India Police Judo Cluster(Judo,Gymtastics,wushu & Taekwondo)Championship-2019
                <br> to be held at I.G Stadium, New Delhi
                <br> (From 3 <sup>rd</sup> to 7 <sup>th</sup> January, 2020) <br>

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
                           $tmngr=$team_manager_details;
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
                    <!-- Judo Male -->
                    <tr>
                        <td align="left" style="font-weight:bold;">4. Name of coach (Judo Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_wr = $judo_coach_details_male;
                            echo $c_m_wr ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">5. Mobile No. of coach (Judo Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $judo_coach_details_male_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Judo Female -->
                    <tr>
                        <td align="left" style="font-weight:bold;">6. Name of coach (Judo Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_f_wr =$judo_coach_details_female;
                            echo $c_f_wr ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">7. Mobile No. of coach (Judo Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $judo_coach_details_female_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Wushu  Male -->
                    <tr>
                        <td align="left" style="font-weight:bold;">8. Name of coach (Wushu Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_wl = $wushu_coach_details_male;
                            echo $c_m_wl ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">9. Mobile No. of coach (Wushu Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $wushu_coach_details_male_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Wushu  Female -->
                    <tr>
                        <td align="left" style="font-weight:bold;">10. Name of coach (Wushu Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_f_wl =$wushu_coach_details_female;
                            echo $c_f_wl ;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">11. Mobile No. of coach (Wushu Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $wushu_coach_details_female_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Taekwondo Male -->
                    <tr>
                        <td align="left" style="font-weight:bold;">12. Name of coach (Taekwondo Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_bx =$taekwondo_coach_details_male;
                            echo $c_m_bx;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">13. Mobile No. of coach (Taekwondo Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $taekwondo_coach_details_male_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Taekwondo Female -->
                    <tr>
                        <td align="left" style="font-weight:bold;">14. Name of coach (Taekwondo Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_f_bx = $taekwondo_coach_details_female;
                            echo $c_f_bx;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">15. Mobile No. of coach (Taekwondo Female)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $taekwondo_coach_details_female_mobile;
                            ?>
                        </td>
                    </tr>
          
                    <!-- Gymnastics Male -->
                    <tr>
                        <td align="left" style="font-weight:bold;">16. Name of coach (Gymnastics Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $c_m_bb = $gymnastics_coach_details_male;
                            echo $c_m_bb;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">17. Mobile No. of coach (Gymnastics Male)</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            echo $gymnastics_coach_details_male_mobile;
                            ?>
                        </td>
                    </tr>
                    <!-- Sports First Aid Asst. -->
                    <tr>
                        <td align="left" style="font-weight:bold;">18. Name of Sports First Aid Asst.</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php
                            $ostaff=$sports_first_aid_assistant;
                            echo $sports_first_aid_assistant;
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="left" style="font-weight:bold;">19. Name of Team Captain</td>
                        <td>&nbsp;&nbsp;:&nbsp;&nbsp;</td>
                        <td align="left" style="border-bottom:1px solid black;">
                            <?php 
                            $tc = $team_captain_details;
                            echo $tc;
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
                    4<sup>th</sup> All India Police Judo Cluster(Judo,Gymtastics,wushu & Taekwondo)Championship-2019
                    <br>  to be held at I.G Stadium, New Delhi
                    <br> (From 3 <sup>rd</sup> to 7 <sup>th</sup> January,2020 <br>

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
                            $prank="";
                            if($player->player_rank=='Other')
                                $prank=isset($player->player_rank_text)?ucfirst($player->player_rank_text):'-';
                            else
                                $prank=ucfirst($player->player_rank);
                            
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$prank.'</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.($player->player_gender == 1 ? 'Male' : 'Female').'</td>
                               <td>'.$this->entry_form_lib->get_event_text($player->player_event).'</td>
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
                        &nbsp;&nbsp;- All the competitors listed above have completed more than three months service in this department. <br>
                        &nbsp;&nbsp;- All participants listed above have completed 18 years of age on 03/01/2020. <br>
                        &nbsp;&nbsp;- All participants listed above are medically fit to complete in Championship. <br>
                        &nbsp;&nbsp;- The entry fee for the above championship has been paid to the Organising Secretary, 4<sup>th</sup> All India Police Judo Cluster(Judo,Gymnastics,Wushu & Taekwondo) Championship-2019. <br>
                        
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
                4<sup>th</sup> All India Police Judo Cluster(Judo,Gymtastics,wushu & Taekwondo)Championship-2019
                <br>  to be held at I.G Stadium, New Delhi
                <br> (From 3 <sup>rd</sup> to 7 <sup>th</sup> January,2020 <br>

                <br> NOMINAL ROLL
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th colspan="16">
                            4 <sup>th</sup> All India Police Judo Cluster-2019
                        </th>
                    </tr>
                    <tr>
                        <th rowspan="2" text-rotate="90">S.No.</th>
                        <th rowspan="2" text-rotate="90">Team Manager</th>
                        <th rowspan="2" text-rotate="90">I/C</th>
                        <th colspan="3">Judo</th>
                        <th colspan="3">Wushu</th>
                        <th colspan="3">Taekwondo</th>
                       
                        <th colspan="2">Gymnastics</th>
                        <th colspan="1">Other <br> Staff</th>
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
                        <th></th>
                        <th></th>
                      
                    </tr>
                    <tr>
                        <td>1.</td>
                        <td><?php echo $ca = $tmngr !='-' ?1:0; ?></td>
                        <td><?php echo $cb = $tc !='-' ?1:0; ?></td>

                        <td><?php echo $cc = ($c_m_wr !='-'  ? 1 : 0) + ($c_f_wr !='-'  ? 1 : 0); ?></td>
                        <td><?php echo $c_m_wr !='-'  ? 1 : 0; ?></td>
                        <td><?php echo $c_f_wr !='-'  ? 1 : 0; ?></td>

                        <td><?php echo $cd = ($c_m_wl !='-'  ? 1 : 0) + ($c_f_wl !='-'  ? 1 : 0); ?></td>
                        <td><?php echo $c_m_wl !='-'  ? 1 : 0; ?></td>
                        <td><?php echo $c_f_wl !='-'  ? 1 : 0; ?></td>

                        <td><?php echo $ce = ($c_m_bx !='-'  ? 1 : 0) + ($c_f_bx !='-'  ? 1 : 0); ?></td>
                        <td><?php echo $c_m_bx !='-'  ? 1 : 0; ?></td>
                        <td><?php echo $c_f_bx !='-'  ? 1 : 0; ?></td>

                      

                        <td><?php echo $cg = ($c_m_bb !='-'  ? 1 : 0); ?></td>
                        <td><?php echo $c_m_bb !='-'  ? 1 : 0; ?></td>

                       <td><?php echo $ostaff = $ostaff!='-' ?1:0; ?></td>
                       
                        <td><?php echo $ca + $cb + $cc + $cd + $ce + $cg + $ostaff; ?></td>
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
                4<sup>th</sup> All India Police Judo Cluster(Judo,Gymtastics,wushu & Taekwondo)Championship-2019
                <br>  to be held at I.G Stadium, New Delhi
                <br> (From 3 <sup>rd</sup> to 7 <sup>th</sup> January,2020 <br>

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
                  <!-- judo -->
                  <tr>
                      <td>1.</td>
                      <td style="text-align:left;">judo Men</td>
                      <td><?php echo $nominal_roll_rankwise['judo']['men']['GO']; ?></td>
                      <td><?php echo ($nominal_roll_rankwise['judo']['men']['INSP']+$nominal_roll_rankwise['judo']['men']['SI']+$nominal_roll_rankwise['judo']['men']['ASI']); ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['men']['Head Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['men']['Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['men']['Class IV']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['men']['Other']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['men']['Total']; ?></td>
                  </tr>
                  <tr>
                      <td>2.</td>
                      <td style="text-align:left;">judo Women</td>
                      <td><?php echo $nominal_roll_rankwise['judo']['women']['GO']; ?></td>
                      <td><?php echo ($nominal_roll_rankwise['judo']['women']['INSP']+$nominal_roll_rankwise['judo']['women']['SI']+$nominal_roll_rankwise['judo']['women']['ASI']); ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['women']['Head Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['women']['Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['women']['Class IV']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['women']['Other']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['judo']['women']['Total']; ?></td>
                  </tr>
                  <!-- Wushu -->
                  <tr>
                      <td>3.</td>
                      <td style="text-align:left;">Wushu Men</td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['men']['GO']; ?></td>
                      <td><?php echo ($nominal_roll_rankwise['wushu']['men']['INSP']+$nominal_roll_rankwise['wushu']['men']['SI']+$nominal_roll_rankwise['wushu']['men']['ASI']); ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['men']['Head Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['men']['Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['men']['Class IV']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['men']['Other']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['men']['Total']; ?></td>
                  </tr>
                  <tr>
                      <td>4.</td>
                      <td style="text-align:left;">Wushu Women</td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['women']['GO']; ?></td>
                      <td><?php echo ($nominal_roll_rankwise['wushu']['women']['INSP']+$nominal_roll_rankwise['wushu']['women']['SI']+$nominal_roll_rankwise['wushu']['women']['ASI']); ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['women']['Head Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['women']['Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['women']['Class IV']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['women']['Other']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['wushu']['women']['Total']; ?></td>
                  </tr>
                  <!-- taekwondo -->
                  <tr>
                      <td>5.</td>
                      <td style="text-align:left;">taekwondo Men</td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['men']['GO']; ?></td>
                      <td><?php echo ($nominal_roll_rankwise['taekwondo']['men']['INSP']+$nominal_roll_rankwise['taekwondo']['men']['SI']+$nominal_roll_rankwise['taekwondo']['men']['ASI']); ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['men']['Head Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['men']['Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['men']['Class IV']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['men']['Other']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['men']['Total']; ?></td>
                  </tr>
                  <tr>
                      <td>6.</td>
                      <td style="text-align:left;">taekwondo Women</td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['women']['GO']; ?></td>
                      <td><?php echo ($nominal_roll_rankwise['taekwondo']['women']['INSP']+$nominal_roll_rankwise['taekwondo']['women']['SI']+$nominal_roll_rankwise['taekwondo']['women']['ASI']); ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['women']['Head Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['women']['Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['women']['Class IV']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['women']['Other']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['taekwondo']['women']['Total']; ?></td>
                  </tr>
                  
                  <!-- Gymnastics -->
                  <tr>
                      <td>9.</td>
                      <td style="text-align:left;">Gymnastics Men</td>
                      <td><?php echo $nominal_roll_rankwise['gymnastics']['men']['GO']; ?></td>
                      <td><?php echo ($nominal_roll_rankwise['gymnastics']['men']['INSP']+$nominal_roll_rankwise['gymnastics']['men']['SI']+$nominal_roll_rankwise['gymnastics']['men']['ASI']); ?></td>
                      <td><?php echo $nominal_roll_rankwise['gymnastics']['men']['Head Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['gymnastics']['men']['Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['gymnastics']['men']['Class IV']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['gymnastics']['men']['Other']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['gymnastics']['men']['Total']; ?></td>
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
                      <td><?php echo $nominal_roll_rankwise['grand_total']['GO']; ?></td>
                      <td><?php echo ($nominal_roll_rankwise['grand_total']['INSP']+$nominal_roll_rankwise['grand_total']['SI']+$nominal_roll_rankwise['grand_total']['ASI']); ?></td>
                      <td><?php echo $nominal_roll_rankwise['grand_total']['Head Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['grand_total']['Constable']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['grand_total']['Class IV']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['grand_total']['Other']; ?></td>
                      <td><?php echo $nominal_roll_rankwise['grand_total']['Total']; ?></td>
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
                4<sup>th</sup> All India Police Judo Cluster(Judo,Gymtastics,wushu & Taekwondo)Championship-2019
                <br> to be  to be held at I.G Stadium, New Delhi
                <br> (From 3 <sup>rd</sup> to 7 <sup>th</sup> January,2020 <br>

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


        <?php if (count($travel_plan)>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    4th All India Police Judo Cluster(Judo,Gymnastics,wushu,taekwondo) Championship-2019
                    <br> to be held at I.G Stadium, New Delhi From 3rd January to 29th
                    <br>January-2020<br>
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>63rd All India Police Duty Meet - 2019</title>
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('favicon.ico');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/bootstrap.min.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/font-awesome.min.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/event_mis_report.css');?>">
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>
    <div class="boton_imprimir">
        <button type="button" class="imprimir" onclick="window.print();">Print</button>
    </div>

    <!-- Entry Form (Scientific Aids to Investigation Competition) -->
    <div class="Prnt-page">
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                    <h4>
                     <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                     <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                     <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                    </h4>
                </div>
                <div style="clear:both"></div>
                <div class="PrntPageHeader">
                    <h4>Entry Form for Scientific Aids to Investigation</h4>
                </div>
                <div class="orgnztnDtls2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1. Name of State/CAPF/UT</td><td>-</td><td><?php echo $scpo_data_inst_name; ?></td></tr>
                            <tr><td>2. Name of Team Manager</td><td>-</td><td><?php echo $name_of_team_manager; ?></td></tr>
                            <tr><td>3. Mobile No. of Team Manager</td><td>-</td><td><?php echo $mobile_no_of_team_manager; ?></td></tr>
                            <tr><td>4. Name of Asst. Team Manager</td><td>-</td><td><?php echo $name_of_asst_team_manager; ?></td></tr>
                            <tr><td>5. Asst. Team Number</td><td>-</td><td><?php echo $asst_team_number; ?></td></tr>
                            <tr><td>6. Name of Team Captain</td><td>-</td><td><?php echo $name_of_team_captain; ?></td></tr>
                            <tr><td>7. Mobile No. of Team Captain</td><td>-</td><td><?php echo $mobile_no_of_team_captain; ?></td></tr>
                            <tr><td>8. Name of Chief Coach</td><td>-</td><td><?php echo $name_of_chief_coach; ?></td></tr>
                            <tr><td>9. Mobile No. of Chief Coach</td><td>-</td><td><?php echo $mobile_no_of_chief_coach; ?></td></tr>
                            <tr><td>10. Name of Asst. Coach</td><td>-</td><td><?php echo $name_of_asst_coach; ?></td></tr>
                            <tr><td>11. Mobile No. of Asst. Coach</td><td>-</td><td><?php echo $mobile_no_of_asst_coach; ?></td></tr>
                            <tr><td>12. Name of Photo Coach</td><td>-</td><td><?php echo $name_of_photo_coach; ?></td></tr>
                            <tr><td>13. Mobile No. of Photo Coach</td><td>-</td><td><?php echo $mobile_no_of_photo_coach; ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Sub Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5"><b>Team - A</b></td>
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
                                echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="5"><b>Team - B</b></td>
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
                                echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="5"><b>Team - C</b></td>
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
                                echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="5"><b>Reserve</b></td>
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
                                echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>The 5 competitors listed above have not served in the State Finger Print Bureau as experts during their service career and each one of them has served for more than three months in the Police Department as on (date of competition)</li>
                        <li>None of the above competitior has obtained 1<sup>st</sup>, 2<sup>nd</sup> and 3<sup>rd</sup> position in this competition during the preceding three events</li>
                        <li>The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, 63RD ALL INDIA POLICE DUTY MEET-19"</li>
                    </ul>
                </div>
                <div class="authoSigntry">
                    <p>
                        <?php echo $scpo_signature_html; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Entry Form (Anti Sabotage Check) -->
    <div class="Prnt-page">
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                 <h4>
                    <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                    <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                    <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                </h4>
                </div>
                <div style="clear:both"></div>
                <div class="PrntPageHeader">
                    <h4>Entry Form for Anti Sabotage Check</h4>
                </div>
                <div class="orgnztnDtls2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1. Name of State/CAPF/UT</td><td>-</td><td><?php echo $scpo_data_inst_name; ?></td></tr>
                            <tr><td>2. Name of Team Manager</td><td>-</td><td><?php echo $name_of_team_manager; ?></td></tr>
                            <tr><td>3. Mobile No. of Team Manager</td><td>-</td><td><?php echo $mobile_no_of_team_manager; ?></td></tr>
                            <tr><td>4. Name of Asst. Team Manager</td><td>-</td><td><?php echo $name_of_asst_team_manager; ?></td></tr>
                            <tr><td>5. Asst. Team Number</td><td>-</td><td><?php echo $asst_team_number; ?></td></tr>
                            <tr><td>6. Name of Team Captain</td><td>-</td><td><?php echo $name_of_team_captain; ?></td></tr>
                            <tr><td>7. Mobile No. of Team Captain</td><td>-</td><td><?php echo $mobile_no_of_team_captain; ?></td></tr>
                            <tr><td>8. Name of Chief Coach</td><td>-</td><td><?php echo $name_coach_chief_asc; ?></td></tr>
                            <tr><td>9. Mobile No. of Chief Coach</td><td>-</td><td><?php echo $number_coach_chief_asc; ?></td></tr>
                            <tr><td>10. Name of Asst. Coach</td><td>-</td><td><?php echo $name_coach_asst_asc; ?></td></tr>
                            <tr><td>11. Mobile No. of Asst. Coach</td><td>-</td><td><?php echo $number_coach_asst_asc; ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Sub Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5"><b>Main Team</b></td>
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
                                echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="5"><b>Reserve</b></td>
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
                                echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>The 02 competitors listed above have served for more than three months in the Police Department as on (date of competition)</li>
                        <li>None of the above competitor has obtained 1<sup>st</sup> 2<sup>nd</sup> or 3<sup>rd</sup> position in Anti Sabotage Check Competition during the preceding three meets</li>
                        <li>The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, 63RD ALL INDIA POLICE DUTY MEET-19"</li>
                    </ul>
                </div>
                <div class="authoSigntry">
                    <p>
                        <?php echo $scpo_signature_html; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Entry Form (Computer Awareness Competition) -->
    <div class="Prnt-page">
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                    <h4>
                       <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                       <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                       <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                   </h4>
                </div>
                <div style="clear:both"></div>
                <div class="PrntPageHeader">
                    <h4>Entry Form for Computer Awareness</h4>
                </div>
                <div class="orgnztnDtls2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1. Name of State/CAPF/UT</td><td>-</td><td><?php echo $scpo_data_inst_name; ?></td></tr>
                            <tr><td>2. Name of Team Manager</td><td>-</td><td><?php echo $name_of_team_manager; ?></td></tr>
                            <tr><td>3. Mobile No. of Team Manager</td><td>-</td><td><?php echo $mobile_no_of_team_manager; ?></td></tr>
                            <tr><td>4. Name of Asst. Team Manager</td><td>-</td><td><?php echo $name_of_asst_team_manager; ?></td></tr>
                            <tr><td>5. Asst. Team Number</td><td>-</td><td><?php echo $asst_team_number; ?></td></tr>
                            <tr><td>6. Name of Team Captain</td><td>-</td><td><?php echo $name_of_team_captain; ?></td></tr>
                            <tr><td>7. Mobile No. of Team Captain</td><td>-</td><td><?php echo $mobile_no_of_team_captain; ?></td></tr>
                            <tr><td>8. Name of Chief Coach</td><td>-</td><td><?php echo $name_coach_chief_cac; ?></td></tr>
                            <tr><td>9. Mobile No. of Chief Coach</td><td>-</td><td><?php echo $number_coach_chief_cac; ?></td></tr>
                            <tr><td>10. Name of Asst. Coach</td><td>-</td><td><?php echo $name_coach_asst_cac; ?></td></tr>
                            <tr><td>11. Mobile No. of Asst. Coach</td><td>-</td><td><?php echo $number_coach_asst_cac; ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Sub Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5"><b>Main Team</b></td>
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
                                echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="5"><b>Reserve</b></td>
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
                                echo '<tr><td colspan="5">No Participants Registered</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>All the competitors listed have served for more than three months in the Police Department as on (date of competition)</li>
                        <li>None of the above competitors has attained 1<sup>st</sup> 2<sup>nd</sup> or 3<sup>rd</sup> position in the competitions during the preceding three meets</li>
                        <li>The entry fee of above competitors has been paid online to "ORGANIZING SECRETARY, 63RD ALL INDIA POLICE DUTY MEET-19"</li>
                    </ul>
                </div>
                <div class="authoSigntry">
                    <p>
                        <?php echo $scpo_signature_html; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Entry Form (Photography) -->
    <div class="Prnt-page">
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                 <h4>
                    <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                    <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                    <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                </h4>
                </div>
                <div style="clear:both"></div>
                <div class="PrntPageHeader">
                    <h4>Entry Form for Photography Competition</h4>
                </div>
                <div class="orgnztnDtls2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1. Name of State/CAPF/UT</td><td>-</td><td><?php echo $scpo_data_inst_name; ?></td></tr>
                            <tr><td>2. Name of Team Manager</td><td>-</td><td><?php echo $name_of_team_manager; ?></td></tr>
                            <tr><td>3. Mobile No. of Team Manager</td><td>-</td><td><?php echo $mobile_no_of_team_manager; ?></td></tr>
                            <tr><td>4. Name of Asst. Team Manager</td><td>-</td><td><?php echo $name_of_asst_team_manager; ?></td></tr>
                            <tr><td>5. Asst. Team Number</td><td>-</td><td><?php echo $asst_team_number; ?></td></tr>
                            <tr><td>6. Name of Team Captain</td><td>-</td><td><?php echo $name_of_team_captain; ?></td></tr>
                            <tr><td>7. Mobile No. of Team Captain</td><td>-</td><td><?php echo $mobile_no_of_team_captain; ?></td></tr>
                            <tr><td>8. Name of Chief Coach</td><td>-</td><td><?php echo $name_coach_chief_ph; ?></td></tr>
                            <tr><td>9. Mobile No. of Chief Coach</td><td>-</td><td><?php echo $number_coach_chief_ph; ?></td></tr>
                            <tr><td>10. Name of Asst. Coach</td><td>-</td><td><?php echo $name_coach_asst_ph; ?></td></tr>
                            <tr><td>11. Mobile No. of Asst. Coach</td><td>-</td><td><?php echo $number_coach_asst_ph; ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4"><b>Main Team</b></td>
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
                                echo '<tr><td colspan="4">No Participants Registered</td></tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="4"><b>Reserve</b></td>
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
                                echo '<tr><td colspan="4">No Participants Registered</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>The 02 competitors listed have served for more than three months in the Police Department as on (date of competition)</li>
                        <li>None of the above competitior has obtained 1<sup>st</sup>, 2<sup>nd</sup> and 3<sup>rd</sup> position in this competition during the preceding three events</li>
                        <li>The entry fee of above competitors has been paid online to the "ORGANIZING SECRETARY, 63RD ALL INDIA POLICE DUTY MEET-19"</li>
                        <!-- <li>"___" of the above Competitors are Non- Vegetarians and "___" are Vegetarians</li> -->
                    </ul>
                </div>
                <div class="authoSigntry">
                    <p>
                        <?php echo $scpo_signature_html; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Entry Form (Videography) -->
    <div class="Prnt-page">
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                 <h4>
                    <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                    <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                    <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                </h4>
                </div>
                <div style="clear:both"></div>
                <div class="PrntPageHeader">
                    <h4>Entry Form for Videography Competition</h4>
                </div>
                <div class="orgnztnDtls2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1. Name of State/CAPF/UT</td><td>-</td><td><?php echo $scpo_data_inst_name; ?></td></tr>
                            <tr><td>2. Name of Team Manager</td><td>-</td><td><?php echo $name_of_team_manager; ?></td></tr>
                            <tr><td>3. Mobile No. of Team Manager</td><td>-</td><td><?php echo $mobile_no_of_team_manager; ?></td></tr>
                            <tr><td>4. Name of Asst. Team Manager</td><td>-</td><td><?php echo $name_of_asst_team_manager; ?></td></tr>
                            <tr><td>5. Asst. Team Number</td><td>-</td><td><?php echo $asst_team_number; ?></td></tr>
                            <tr><td>6. Name of Team Captain</td><td>-</td><td><?php echo $name_of_team_captain; ?></td></tr>
                            <tr><td>7. Mobile No. of Team Captain</td><td>-</td><td><?php echo $mobile_no_of_team_captain; ?></td></tr>
                            <tr><td>8. Name of Chief Coach</td><td>-</td><td><?php echo $name_coach_chief_vid; ?></td></tr>
                            <tr><td>9. Mobile No. of Chief Coach</td><td>-</td><td><?php echo $number_coach_chief_vid; ?></td></tr>
                            <tr><td>10. Name of Asst. Coach</td><td>-</td><td><?php echo $name_coach_asst_vid; ?></td></tr>
                            <tr><td>11. Mobile No. of Asst. Coach</td><td>-</td><td><?php echo $number_coach_asst_vid; ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4"><b>Main Team</b></td>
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
                                echo '<tr><td colspan="4">No Participants Registered</td></tr>';
                            }
                            ?>
                            <tr>
                                <td colspan="4"><b>Reserve</b></td>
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
                                echo '<tr><td colspan="4">No Participants Registered</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>The competitors listed have served for more than three months in the Police Department as on (date of competition)</li>
                        <li>None of the above competitior has obtained 1<sup>st</sup>, 2<sup>nd</sup> and 3<sup>rd</sup> position in this competition during the preceding three events</li>
                        <li>The entry fee of above competitors has been paid online to the "ORGANIZING SECRETARY, 63RD ALL INDIA POLICE DUTY MEET-19"</li>
                    </ul>
                </div>
                <div class="authoSigntry">
                    <p>
                        <?php echo $scpo_signature_html; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Entry for Dog Competition -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
             <h4>
                <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
            </h4>
            </div>
            <div style="clear:both"></div>
            <div class="Printheader">
                <h4>
                    <span>Entry Form for Dog Squad Competition</span>
                    <span>(The Word 'Dog' includes both Sex)</span>
                </h4>
            </div>
            <div class="orgnztnDtls2">
                <table class="table">
                    <thead>
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1. Name of State/CAPF/UT</td><td>-</td><td><?php echo $scpo_data_inst_name; ?></td></tr>
                        <tr><td>2. Name of Chief Coach</td><td>-</td><td><?php echo $name_coach_chief_dc; ?></td></tr>
                        <tr><td>9. Mobile No. of Chief Coach</td><td>-</td><td><?php echo $number_coach_chief_dc; ?></td></tr>
                        <tr><td>10. Name of Asst. Coach</td><td>-</td><td><?php echo $name_coach_asst_dc; ?></td></tr>
                        <tr><td>11. Mobile No. of Asst. Coach</td><td>-</td><td><?php echo $number_coach_asst_dc; ?></td></tr>
                    </tbody>
                </table>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th width="5%">S.No</th>
                            <th width="10%">Name of the Dog</th>
                            <th width="5%">Sex</th>
                            <th width="10%">Date of Birth</th>
                            <th width="10%">Breed</th>
                            <th width="10%">Color &amp; Marking</th>
                            <th width="15%">Registration Certificate No. &amp; Date of the Kennel Clubs of India as at page No.____ to be given or the country from where imported</th>
                            <th width="15%">Whether in process of pedigree papers to be produced before the competition starts</th>
                            <th width="10%">Dog&nbsp;Handler <br> Name&nbsp;&&nbsp;Rank</th>
                            <th width="10%">Events Participated</th>
                        </tr>
                    </thead>
                    <tbody>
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
                            echo '<tr><td colspan="10">No Entries Registered</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>No Dog below 18 months of age and no Bitch in season or over 33 days in whole have been entered in the competition</li>
                    <li>No Dog entered in this competition is totally blind or afflicted with a tendency to produce any hereditary or defective in hearing or, suffering from an infectious or contagious disease</li>
                    <li>The pedigree papers and registration certificates of the Kennel Clubs of India as at page No.____ to be given or the country from where the dog(s) is (are) imported shall be produced before the competition required by the judges</li>
                    <li>Entry fee in r/o Handlers and others has been paid online to "ORGANIZING SECRETARY, 63RD ALL INDIA POLICE DUTY MEET-19"</li>
                    <li>None of the above Dog or its handler has attained 1<sup>st</sup> 2<sup>nd</sup> or 3<sup>rd</sup> position in the competition during the preceding one Meet</li>
                </ul>
            </div>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- List of Assistant(s) -->
    <?php
    if ($no_of_assistant > 0)
    {
        ?>
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                    <h4>
                       <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                       <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                       <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                   </h4>
                </div>
                <div style="clear:both"></div>
                <div class="Printheader">
                    <h4>
                        <span>List of Assistants</span>
                    </h4>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank/Category</th>
                                <th>Name</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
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
                        </tbody>
                    </table>
                </div>
                <div class="authoSigntry">
                    <p>
                        <?php echo $scpo_signature_html; ?>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }
    ?>

    <!-- List of Officials/Staff -->
    <?php
    if ($no_of_ofcl_staff > 0)
    {
        ?>
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                    <h4>
                       <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                       <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                       <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                   </h4>
                </div>
                <div style="clear:both"></div>
                <div class="Printheader">
                    <h4>
                        <span>List of Officials/Staff</span>
                    </h4>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank/Category</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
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
                        </tbody>
                    </table>
                </div>
                <div class="authoSigntry">
                    <p>
                        <?php echo $scpo_signature_html; ?>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }
    ?>

    <!-- Travel Plan -->
    <?php
    if (count($travel_plan) > 0)
    {
        ?>
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                    <h4>
                       <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                       <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                       <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                   </h4>
                </div>
                <div style="clear:both"></div>
                <div class="PrntPageHeader">
                    <h4>Travel Plan</h4>
                </div>
                <div class="travelTable">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="5%" rowspan="2">S.No</th>
                                <th width="10%" rowspan="2">Name & Rank</th>
                                <th width="42%" colspan="3">Arrival Details</th>
                                <th width="43%" colspan="3">Departure Details</th>
                            </tr>
                            <tr>
                                <th width="5%">Date/Time</th>
                                <th width="15%">Mode of Transport</th>
                                <th width="30%">Details</th>
                                <th width="5%">Date/Time</th>
                                <th width="15%">Mode of Transport</th>
                                <th width="30%">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($travel_plan as $tp_slno => $tplan)
                            {
                                $t1 = strtotime($tplan->tplan_date);
                                $t2 = strtotime($tplan->tplan_date2);

                                echo '<tr>';
                                echo '<td>'; echo (++$tp_slno); echo '</td>';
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
                        </tbody>
                    </table>
                </div>
                <div class="authoSigntry">
                    <p>
                        <?php echo $scpo_signature_html; ?>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }
    ?>
</body>
</html>
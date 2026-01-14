<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>67th All India Police Volleyball Cluster – 2018</title>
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

    <!-- Entry Form (Volleyball) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2018</span>
                    <span>95 Bn BSF Bhondsi, Gurugram <!-- : 25 TO 29 MARCH 2019 --> </span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form</h4>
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
                        <tr>
                            <td>1. Name of the State/CAPF/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Volleyball</td>
                        </tr>
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1 = array_key_exists('team_mngr_f1',$scpo_data)?$scpo_data['team_mngr_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f3 = array_key_exists('team_mngr_f3',$scpo_data)?$scpo_data['team_mngr_f3']:''; ?></td>
                        </tr>
                        <tr>
                            <td>5. Name of the Coach (Male)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f1',$scpo_data)?$scpo_data['coach_a_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Coach (Male)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f2',$scpo_data)?$scpo_data['coach_a_f2']:''; ?></td>
                        </tr>
                        <tr>
                            <td>7. Name of the Coach (Female)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_b_f1',$scpo_data)?$scpo_data['coach_b_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>8. Mobile No. of the Coach (Female)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_b_f2',$scpo_data)?$scpo_data['coach_b_f2']:''; ?></td>
                        </tr>
                        <tr>
                            <td>9. Name of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $tc_name = array_key_exists('team_captain_f1',$scpo_data)?$scpo_data['team_captain_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>10. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $tc_nmbr = array_key_exists('team_captain_f3',$scpo_data)?$scpo_data['team_captain_f3']:''; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>Rank</th>
                            <th>Name of the Competitor</th>
                            <th>Gender</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                <td colspan="4">N/A</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($count_vb > 0) { ?>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>All competitors listed above have put in minimum three months service in this department.</li>
                        <li>All competitors listed above have completed 18 years of age.</li>
                        <li>
                            The entry fee for the above championship have been paid to the Organizing Secretary, 
                            67<sup>th</sup> All India Police Volleyball Cluster-2018
                        </li>
                    </ul>
                </div>
            <?php } ?>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Entry Form (Basketball) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2018</span>
                    <span>25 Bn BSF Chhawla <!-- : 25 TO 29 MARCH 2019 --> </span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form</h4>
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
                        <tr>
                            <td>1. Name of the State/CAPF/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Basketball</td>
                        </tr>
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f3; ?></td>
                        </tr>
                        <tr>
                            <td>5. Name of the Coach (Male)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f3',$scpo_data)?$scpo_data['coach_a_f3']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Coach (Male)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f4',$scpo_data)?$scpo_data['coach_a_f4']:''; ?></td>
                        </tr>
                        <tr>
                            <td>7. Name of the Coach (Female)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_b_f3',$scpo_data)?$scpo_data['coach_b_f3']:''; ?></td>
                        </tr>
                        <tr>
                            <td>8. Mobile No. of the Coach (Female)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_b_f4',$scpo_data)?$scpo_data['coach_b_f4']:''; ?></td>
                        </tr>
                        <tr>
                            <td>9. Name of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $tc_name; ?></td>
                        </tr>
                        <tr>
                            <td>10. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $tc_nmbr; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>Rank</th>
                            <th>Name of the Competitor</th>
                            <th>Gender</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                <td colspan="4">N/A</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($count_bb > 0) { ?>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>All competitors listed above have put in minimum three months service in this department.</li>
                        <li>All competitors listed above have completed 18 years of age.</li>
                        <li>
                            The entry fee for the above championship have been paid to the Organizing Secretary, 
                            67<sup>th</sup> All India Police Volleyball Cluster-2018
                        </li>
                    </ul>
                </div>
            <?php } ?>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Entry Form (Handball) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2018</span>
                    <span>25 Bn BSF Chhawla <!-- : 25 TO 29 MARCH 2019 --> </span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form</h4>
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
                        <tr>
                            <td>1. Name of the State/CAPF/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Handball</td>
                        </tr>
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f3; ?></td>
                        </tr>
                        <tr>
                            <td>5. Name of the Coach (Male)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f5',$scpo_data)?$scpo_data['coach_a_f5']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Coach (Male)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f6',$scpo_data)?$scpo_data['coach_a_f6']:''; ?></td>
                        </tr>
                        <tr>
                            <td>7. Name of the Coach (Female)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_b_f5',$scpo_data)?$scpo_data['coach_b_f5']:''; ?></td>
                        </tr>
                        <tr>
                            <td>8. Mobile No. of the Coach (Female)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_b_f6',$scpo_data)?$scpo_data['coach_b_f6']:''; ?></td>
                        </tr>
                        <tr>
                            <td>9. Name of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $tc_name; ?></td>
                        </tr>
                        <tr>
                            <td>10. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $tc_nmbr; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>Rank</th>
                            <th>Name of the Competitor</th>
                            <th>Gender</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                <td colspan="4">N/A</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($count_hb > 0) { ?>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>All competitors listed above have put in minimum three months service in this department.</li>
                        <li>All competitors listed above have completed 18 years of age.</li>
                        <li>
                            The entry fee for the above championship have been paid to the Organizing Secretary, 
                            67<sup>th</sup> All India Police Volleyball Cluster-2018
                        </li>
                    </ul>
                </div>
            <?php } ?>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Entry Form (Yoga) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2018</span>
                    <span>95 Bn BSF Bhondsi, Gurugram <!-- : 25 TO 29 MARCH 2019 --> </span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form</h4>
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
                        <tr>
                            <td>1. Name of the State/CAPF/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Yoga</td>
                        </tr>
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f3; ?></td>
                        </tr>
                        <tr>
                            <td>5. Name of the Coach (Male)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f7',$scpo_data)?$scpo_data['coach_a_f7']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Coach (Male)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f8',$scpo_data)?$scpo_data['coach_a_f8']:''; ?></td>
                        </tr>
                        <tr>
                            <td>7. Name of the Coach (Female)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_b_f7',$scpo_data)?$scpo_data['coach_b_f7']:''; ?></td>
                        </tr>
                        <tr>
                            <td>8. Mobile No. of the Coach (Female)</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_b_f8',$scpo_data)?$scpo_data['coach_b_f8']:''; ?></td>
                        </tr>
                        <tr>
                            <td>9. Name of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $tc_name; ?></td>
                        </tr>
                        <tr>
                            <td>10. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $tc_nmbr; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>National Yogasana <br> Competition Age Group</th>
                            <th>Sl.No.</th>
                            <th>Rank</th>
                            <th>Name of the Competitor</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                        </tr>
                    </thead>
                    <tbody>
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
                                <td colspan="7">N/A</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($count_yg > 0) { ?>
                <div class="crtfiedThat">
                    <strong>Certified that: -</strong>
                    <ul>
                        <li>All competitors listed above have put in minimum three months service in this department.</li>
                        <li>All competitors listed above have completed 18 years of age.</li>
                        <li>
                            The entry fee for the above championship have been paid to the Organizing Secretary, 
                            67<sup>th</sup> All India Police Volleyball Cluster-2018
                        </li>
                    </ul>
                </div>
            <?php } ?>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Composition of Party -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2018</span>
                    <!-- <span>25 TO 29 MARCH 2019 </span> -->
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Composition of Party</h4>
            </div>
            <div class="travelTable">
                <table class="table table-bordered">
                    <thead>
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
                    </thead>
                    <tbody>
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

    <!-- Travel Plan -->
    <?php if (count($travel_plan) > 0) { ?>
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                    <h4>
                        <span>67<sup>TH</sup> ALL INDIA POLICE VOLLEYBALL CLUSTER – 2018</span>
                        <!-- <span>25 TO 29 MARCH 2019 </span> -->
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
                                <th rowspan="2">Name</th>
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
                        </thead>
                        <tbody>
                            <?php
                            foreach ($travel_plan as $tplan)
                            {
                                $t1 = strtotime($tplan->tplan_date);
                                $t2 = strtotime($tplan->tplan_date2);
                                echo
                                '<tr>
                                <td>'.(is_null($tplan->player_id2) ? $tplan->player_name : $tplan->player_name2).'</td>
                                <td>'.($t1 ? date('d M, Y',$t1) : '').'</td>
                                <td>'.(array_key_exists($tplan->tplan_mot,$tplan_mot) ? $tplan_mot[$tplan->tplan_mot] : '').'</td>
                                <td>'.(nl2br($tplan->tplan_dtl)).'</td>
                                <td>'.($t2 ? date('d M, Y',$t2) : '').'</td>
                                <td>'.(array_key_exists($tplan->tplan_mot2,$tplan_mot) ? $tplan_mot[$tplan->tplan_mot2] : '').'</td>
                                <td>'.(nl2br($tplan->tplan_dtl2)).'</td>
                                </tr>';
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
    <?php } ?>
</body>
</html>
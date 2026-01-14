<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>67th All India Police Wrestling Cluster 2018</title>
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

    <!-- Entry Form -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>th</sup> All India Police Wrestling Cluster-2018</span>
                    <span> to be held at RPA, Jaipur</span>
                    <span>w.e.f. 27<sup>th</sup> February to 03<sup>rd</sup> March, 2019</span>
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
                            <td>1. Name of the STATE/CPO/UT</td>
                            <td>-</td>
                            <td>
                                <?php
                                $cpo = (array_key_exists('inst_name',$scpo_data));
                                echo $cpo ? $scpo_data['inst_name'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>2. Name of the Team Manager</td>
                            <td>-</td>
                            <td>
                                <?php
                                $tmngr = (array_key_exists('team_mngr_f1',$scpo_data));
                                echo $tmngr ? $scpo_data['team_mngr_f1'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>3. Mobile No. of Team Manager</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (array_key_exists('team_mngr_f3',$scpo_data))
                                {
                                    echo $scpo_data['team_mngr_f3'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Wrestling Male -->
                        <tr>
                            <td>4. Name of coach (Wrestling Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_wr = (isset($scpo_data['coach_a_f1']));
                                echo $c_m_wr ? $scpo_data['coach_a_f1'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>5. Mobile No. of coach (Wrestling Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_a_f2']))
                                {
                                    echo $scpo_data['coach_a_f2'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Wrestling Female -->
                        <tr>
                            <td>6. Name of coach (Wrestling Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_wr = (isset($scpo_data['coach_b_f1']));
                                echo $c_f_wr ? $scpo_data['coach_b_f1'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>7. Mobile No. of coach (Wrestling Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_b_f2']))
                                {
                                    echo $scpo_data['coach_b_f2'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Weight Lifting Male -->
                        <tr>
                            <td>8. Name of coach (Weight Lifting Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_wl = (isset($scpo_data['coach_a_f3']));
                                echo $c_m_wl ? $scpo_data['coach_a_f3'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>9. Mobile No. of coach (Weight Lifting Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_a_f4']))
                                {
                                    echo $scpo_data['coach_a_f4'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Weight Lifting Female -->
                        <tr>
                            <td>10. Name of coach (Weight Lifting Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_wl = (isset($scpo_data['coach_b_f3']));
                                echo $c_f_wl ? $scpo_data['coach_b_f3'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>11. Mobile No. of coach (Weight Lifting Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_b_f4']))
                                {
                                    echo $scpo_data['coach_b_f4'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Boxing Male -->
                        <tr>
                            <td>12. Name of coach (Boxing Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_bx = (isset($scpo_data['coach_a_f5']));
                                echo $c_m_bx ? $scpo_data['coach_a_f5'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>13. Mobile No. of coach (Boxing Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_a_f6']))
                                {
                                    echo $scpo_data['coach_a_f6'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Boxing Female -->
                        <tr>
                            <td>14. Name of coach (Boxing Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_bx = (isset($scpo_data['coach_b_f5']));
                                echo $c_f_bx ? $scpo_data['coach_b_f5'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>15. Mobile No. of coach (Boxing Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_b_f6']))
                                {
                                    echo $scpo_data['coach_b_f6'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Kabaddi Male -->
                        <tr>
                            <td>16. Name of coach (Kabaddi Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_kb = (isset($scpo_data['coach_a_f7']));
                                echo $c_m_kb ? $scpo_data['coach_a_f7'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>17. Mobile No. of coach (Kabaddi Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_a_f8']))
                                {
                                    echo $scpo_data['coach_a_f8'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Kabaddi Female -->
                        <tr>
                            <td>18. Name of coach (Kabaddi Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_kb = (isset($scpo_data['coach_b_f7']));
                                echo $c_f_kb ? $scpo_data['coach_b_f7'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>19. Mobile No. of coach (Kabaddi Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_b_f8']))
                                {
                                    echo $scpo_data['coach_b_f8'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Body Building Male -->
                        <tr>
                            <td>20. Name of coach (Body Building Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_bb = (isset($scpo_data['coach_a_f9']));
                                echo $c_m_bb ? $scpo_data['coach_a_f9'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>21. Mobile No. of coach (Body Building Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                if (isset($scpo_data['coach_a_f10']))
                                {
                                    echo $scpo_data['coach_a_f10'];
                                }
                                ?>
                            </td>
                        </tr>
                        <!-- Sports First Aid Asst. -->
                        <tr>
                            <td>22. Name of Sports First Aid Asst.</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('team_doc_f1',$scpo_data)?$scpo_data['team_doc_f1']:''; ?></td>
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

    <?php
    $tc = (isset($scpo_data) && isset($scpo_data['team_captain_f1']));
    ?>

    <?php if ($count>0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>th</sup> All India Police Wrestling Cluster-2018</span>
                    <span> to be held at RPA, Jaipur</span>
                    <span>w.e.f. 27<sup>th</sup> February to 03<sup>rd</sup> March, 2019</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="Printheader">
                <h4>List of Competitors</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>Sr.No.</th>
                            <th>Rank</th>
                            <th>Name of the Participant</th>
                            <th>Gender</th>
                            <th>Weight Category/Event</th>
                            <th>Remarks if Any</th>
                        </tr>
                    </thead>
                    <tbody>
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
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$player->player_rank.'</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.($player->player_gender == 1 ? 'Male' : 'Female').'</td>
                                <td>'.(
                                    $event_name[$player->player_id]
                                    ).'</td>
                                <td></td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 1) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All the competitors listed above have completed more than three months service in this department.</li>
                    <li>All competitors listed above have completed 18 years of age.</li>
                    <li>The entry fee for the above championship has been paid to the Organising Secretary, 67<sup>th</sup> All India Police Wrestling Cluster-2018.
                    </li>
                    <li>All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.</li>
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
    <?php } ?>

    <!-- Nominal Roll -->
    <div class="Prnt-summary">
        <div class="page_margin_bottom">
            <div class="smmryTable">
                <div class="Printheader">
                    <h4>
                        <span>67<sup>th</sup> All India Police Wrestling Cluster-2018</span>
                        <span> to be held at RPA, Jaipur</span>
                        <span>w.e.f. 27<sup>th</sup> February to 03<sup>rd</sup> March, 2019</span>
                    </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll</h4>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="21">
                                67<sup>th</sup> All India Police Wrestling Cluster-2018
                            </th>
                        </tr>
                        <tr>
                            <th rowspan="4">
                                <div class="verticalText">Sr.No.</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">Team Manager</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">I/C</div>
                            </th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Wrestling</th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Weight Lifting</th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Boxing</th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Kabaddi</th>
                            <th colspan="2" style="height:65px;vertical-align:top;">Body Building</th>
                            <th colspan="2" style="height:65px;vertical-align:top;">Other Staff</th>
                            <th colspan="2" style="height:65px;vertical-align:top;">Total</th>
                        </tr>
                        <tr>
                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>
                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>
                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>
                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>
                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">&nbsp;&nbsp;&nbsp;&nbsp;</div></th>
                            <th><div class="verticalText">&nbsp;&nbsp;&nbsp;&nbsp;</div></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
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

                            <td></td>
                            <td></td>
                            <td>
                                <?php echo $ca + $cb + $cc + $cd + $ce + $cf + $cg; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <?php $count_nominal_roll_rankwise = count($nominal_roll_rankwise); ?>
            <?php if ($count_nominal_roll_rankwise == 0) { ?>
            <?php } ?>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>

    <?php if ($count_nominal_roll_rankwise>0) { ?>
    <!-- Nominal Roll Rankwise Breakup -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>th</sup> All India Police Wrestling Cluster-2018</span>
                    <span> to be held at RPA, Jaipur</span>
                    <span>w.e.f. 27<sup>th</sup> February to 03<sup>rd</sup> March, 2019</span>
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>Nominal Roll Rank Wise Breakup</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered">
                    <thead>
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
                    </thead>
                    <tbody>
                        <!-- Wrestling -->
                        <tr>
                            <td>1.</td>
                            <td style="text-align:left;">Wrestling Men</td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['men']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['wrestling']['men']['INSP']+$nominal_roll_rankwise['wrestling']['men']['SI']+$nominal_roll_rankwise['wrestling']['men']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['men']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['men']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['men']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['men']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['men']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td style="text-align:left;">Wrestling Women</td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['women']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['wrestling']['women']['INSP']+$nominal_roll_rankwise['wrestling']['women']['SI']+$nominal_roll_rankwise['wrestling']['women']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['women']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['women']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['women']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['women']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['wrestling']['women']['Total']; ?></td>
                        </tr>
                        <!-- Weight Lifting -->
                        <tr>
                            <td>3.</td>
                            <td style="text-align:left;">Weight Lifting Men</td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['men']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['weight_lifting']['men']['INSP']+$nominal_roll_rankwise['weight_lifting']['men']['SI']+$nominal_roll_rankwise['weight_lifting']['men']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['men']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>4.</td>
                            <td style="text-align:left;">Weight Lifting Women</td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['women']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['weight_lifting']['women']['INSP']+$nominal_roll_rankwise['weight_lifting']['women']['SI']+$nominal_roll_rankwise['weight_lifting']['women']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['weight_lifting']['women']['Total']; ?></td>
                        </tr>
                        <!-- Boxing -->
                        <tr>
                            <td>5.</td>
                            <td style="text-align:left;">Boxing Men</td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['men']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['boxing']['men']['INSP']+$nominal_roll_rankwise['boxing']['men']['SI']+$nominal_roll_rankwise['boxing']['men']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['men']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['men']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['men']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['men']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['men']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>6.</td>
                            <td style="text-align:left;">Boxing Women</td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['women']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['boxing']['women']['INSP']+$nominal_roll_rankwise['boxing']['women']['SI']+$nominal_roll_rankwise['boxing']['women']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['women']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['women']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['women']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['women']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['boxing']['women']['Total']; ?></td>
                        </tr>
                        <!-- Kabaddi -->
                        <tr>
                            <td>7.</td>
                            <td style="text-align:left;">Kabaddi Men</td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['men']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['kabaddi']['men']['INSP']+$nominal_roll_rankwise['kabaddi']['men']['SI']+$nominal_roll_rankwise['kabaddi']['men']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['men']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['men']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['men']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['men']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['men']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>8.</td>
                            <td style="text-align:left;">Kabaddi Women</td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['women']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['kabaddi']['women']['INSP']+$nominal_roll_rankwise['kabaddi']['women']['SI']+$nominal_roll_rankwise['kabaddi']['women']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['women']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['women']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['women']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['women']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['kabaddi']['women']['Total']; ?></td>
                        </tr>
                        <!-- Body Building -->
                        <tr>
                            <td>9.</td>
                            <td style="text-align:left;">Body Building Men</td>
                            <td><?php echo $nominal_roll_rankwise['body_building']['men']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['body_building']['men']['INSP']+$nominal_roll_rankwise['body_building']['men']['SI']+$nominal_roll_rankwise['body_building']['men']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['body_building']['men']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['body_building']['men']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['body_building']['men']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['body_building']['men']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['body_building']['men']['Total']; ?></td>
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

    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>th</sup> All India Police Wrestling Cluster-2018</span>
                    <span> to be held at RPA, Jaipur</span>
                    <span>w.e.f. 27<sup>th</sup> February to 03<sup>rd</sup> March, 2019</span>
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>Composition of Party</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered">
                    <thead>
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
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $cpo ? $scpo_data['inst_name'] : '-'; ?></td>
                            <td><?php echo ($party_composition['men']['GO']+$party_composition['women']['GO']); ?></td>
                            <td><?php echo ($party_composition['men']['INSP']+$party_composition['women']['INSP']); ?></td>
                            <td><?php echo ($party_composition['men']['SI']+$party_composition['women']['SI']); ?></td>
                            <td><?php echo ($party_composition['men']['ASI']+$party_composition['women']['ASI']); ?></td>
                            <td><?php echo ($party_composition['men']['Head Constable']+$party_composition['women']['Head Constable']); ?></td>
                            <td><?php echo ($party_composition['men']['Constable']+$party_composition['women']['Constable']); ?></td>
                            <td><?php echo ($party_composition['men']['Class IV']+$party_composition['women']['Class IV']); ?></td>
                            <td><?php echo ($party_composition['men']['Other']+$party_composition['women']['Other']); ?></td>
                            <td><?php echo ($party_composition['men']['Total']+$party_composition['women']['Total']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <?php if (count($travel_plan) > 0) { ?>
            <div class="PrntPageHeader">
                <h4>Travel Plan</h4>
            </div>
            <div class="travelTable">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Date/Time</th>
                            <th>Mode of Transport</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>
            </div>
            <?php } ?>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
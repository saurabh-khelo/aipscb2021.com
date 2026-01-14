<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>19th All India Police Band Competition 2018</title>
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
                    <span>19<sup>th</sup> All India Police Band Competition - 2018</span>
                    <span>organized by J&K Police</span>
                    <span>at Jammu from 5<sup>th</sup> to 9<sup>th</sup> February 2019</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form</h4>
            </div>
            <div class="orgnztnDtls">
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
                            <td>1. Name of the CPO/U.T./State</td>
                            <td>-</td>
                            <td>
                                <?php
                                $isset_scpo_d = isset($scpo_data);
                                $cpo = (isset($scpo_data) && isset($scpo_data['inst_name']));
                                echo $cpo ? $scpo_data['inst_name'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>2. Name of the Team Manager</td>
                            <td>-</td>
                            <td>
                                <?php
                                $tmngr = (isset($scpo_data) && isset($scpo_data['team_mngr_f1']));
                                echo $tmngr ? $scpo_data['team_mngr_f1'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>3. Name of the Doctor/Physiotherapist</td>
                            <td>-</td>
                            <td><?php echo (isset($scpo_data) && isset($scpo_data['team_doc_f1']))?$scpo_data['team_doc_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>4. Name of the Coach</td>
                            <td>-</td>
                            <td>
                                <?php
                                $ca = (isset($scpo_data) && isset($scpo_data['coach_a_f1']));
                                echo $ca ? $scpo_data['coach_a_f1'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>5. Name of the Asstt. Coach</td>
                            <td>-</td>
                            <td>
                                <?php
                                $cb = (isset($scpo_data) && isset($scpo_data['coach_b_f1']));
                                echo $cb ? $scpo_data['coach_b_f1'] : '';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>6. Name of the Team Captain</td>
                            <td>-</td>
                            <td>
                                <?php
                                $tc = (isset($scpo_data) && isset($scpo_data['team_captain_f1']));
                                echo $tc ? $scpo_data['team_captain_f1'] : '';
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($count>0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>List of Competitors</span>
                </h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Name</th>
                            <th>Rank</th>
                            <th>Gender</th>
                            <th>Team</th>
                            <th></th>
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
                                $gender = 'Men';
                            }
                            else if ($player->player_gender == 2)
                            {
                                if ( ! in_array($player->player_id,$women))
                                {
                                    $women[]=$player->player_id;
                                }
                                $gender = 'Women';
                            }
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.$player->player_rank.'</td>
                                <td>'.$gender.'</td>
                                <td>'.(array_key_exists($player->player_event,$event_name) ? $event_name[$player->player_event] : '').'</td>
                                <td>-</td>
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
                    <li>All competitors listed above are appointed as permanent basis of the Organization.</li>
                    <li>All competitors listed above have put in more than three month’s service in the Police Department.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above championship has been paid to the organizing Secretary, 19<sup>th</sup> All India Police Band Competition 2018.</li>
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
                        <span>19<sup>th</sup> All India Police Band Competition - 2018</span>
                        <span>organized by J&K Police</span>
                        <span>at Jammu from 5<sup>th</sup> to 9<sup>th</sup> February 2019</span>
                    </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll</h4>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="7">
                                19<sup>th</sup> All India Police Band Competition 2018
                            </th>
                        </tr>
                        <tr>
                            <th rowspan="4">
                                <div class="verticalText">S.No.</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">Participating State/CPO</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">Team Manager</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">I/C</div>
                            </th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Band</th>
                        </tr>
                        <tr>
                            <th>
                                <div class="verticalText">Coach</div>
                            </th>
                            <th>
                                <div class="verticalText">Men</div>
                            </th>
                            <th>
                                <div class="verticalText">Women</div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td><?php echo $cpo?1:0; ?></td>
                            <td><?php echo $tmngr?1:0; ?></td>
                            <td><?php echo $tc?1:0; ?></td>
                            <td><?php echo (($ca?1:0) + ($cb?1:0)) ?></td>
                            <td><?php echo count($men); ?></td>
                            <td><?php echo count($women); ?></td>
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

    <?php if (count($nominal_roll_rankwise)>0) { ?>
    <!-- Nominal Roll Rankwise Breakup -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>19<sup>th</sup> All India Police Band Competition - 2018</span>
                    <span>organized by J&K Police</span>
                    <span>at Jammu from 5<sup>th</sup> to 9<sup>th</sup> February 2019</span>
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>Nominal Roll Rankwise Breakup</h4>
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
                        <tr>
                            <td>1.</td>
                            <td>Band (Men)</td>
                            <td><?php echo $nominal_roll_rankwise['men']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['INSP']+$nominal_roll_rankwise['men']['SI']+$nominal_roll_rankwise['men']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['men']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['men']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['men']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['men']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['men']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td>Band (Women)</td>
                            <td><?php echo $nominal_roll_rankwise['women']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['women']['INSP']+$nominal_roll_rankwise['women']['SI']+$nominal_roll_rankwise['women']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['women']['Head Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['women']['Constable']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['women']['Class IV']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['women']['Other']; ?></td>
                            <td><?php echo $nominal_roll_rankwise['women']['Total']; ?></td>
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

    <?php if (count($travel_plan)>0) { ?>
    <!-- Travel Plan -->
    <div class="Prnt-trvlPlan">
        <div class="travelPlan">
            <div class="Printheader">
                <h4>
                    <span>19<sup>th</sup> All India Police Band Competition - 2018</span>
                    <span>organized by J&K Police</span>
                    <span>at Jammu from 5<sup>th</sup> to 9<sup>th</sup> February 2019</span>
                </h4>
            </div>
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
                            <tr>';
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
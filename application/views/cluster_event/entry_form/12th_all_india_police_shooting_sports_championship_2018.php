<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>12th All India Police Shooting Sports Championship-2018</title>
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
                    <span>12<sup>TH</sup> ALL INDIA POLICE SHOOTING SPORTS CHAMPIONSHIP-2018</span>
                    <span>VATTIYOORKAVU SHOOTING RANGE, THIRUVANANTHAPURAM, KERALA</span>
                    <span>(FROM 27<sup>TH</sup> FEBRUARY TO 04<sup>TH</sup> MARCH, 2019)</span>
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
                            <td><?php echo array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('team_mngr_f1',$scpo_data)?$scpo_data['team_mngr_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>3. Mobile No. of Team Manager</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('team_mngr_f3',$scpo_data)?$scpo_data['team_mngr_f3']:''; ?></td>
                        </tr>
                        <tr>
                            <td>4. Name of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('team_captain_f1',$scpo_data)?$scpo_data['team_captain_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>5. Mobile No. of Team Captain</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('team_captain_f3',$scpo_data)?$scpo_data['team_captain_f3']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Name of The Medical Officer</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('team_doc_f1',$scpo_data)?$scpo_data['team_doc_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>7. Mobile No. of Medical Officer</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('team_doc_f3',$scpo_data)?$scpo_data['team_doc_f3']:''; ?></td>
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

    <?php if ($count > 0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <!-- Player List -->
            <div class="Printheader">
                <h4>
                    <span>12<sup>TH</sup> ALL INDIA POLICE SHOOTING SPORTS CHAMPIONSHIP-2018</span>
                    <span>VATTIYOORKAVU SHOOTING RANGE, THIRUVANANTHAPURAM, KERALA</span>
                    <span>(FROM 27<sup>TH</sup> FEBRUARY TO 04<sup>TH</sup> MARCH, 2019)</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>List of Competitors</h4>
            </div>
            <div class="summryTableTwo">
            <?php
            foreach ($categories as $catg_key => $catg_value)
            {
                ?>
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th colspan="3"><?php echo $catg_value; ?></th>
                        </tr>
                        <tr>
                            <th style="width:5%">Sl.No.</th>
                            <th style="width:95%" colspan="2">Rank & Name of the Competitor</th>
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
                                <td style="width:5%">'.++$srno.'.</td>
                                <td style="width:25%">'.$player->player_rank.'</td>
                                <td style="width:75%">'.$player->player_name.'</td>
                                </tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td></td><td>N/A</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
                <?php
            }
            ?>
            </div>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All the competitors listed above have completed more than three months service in this department.</li>
                    <li>All competitors listed above have completed 18 years of age.</li>
                    <li>
                        The entry fee for the above championship has been paid to the Organising Secretary, 
                        12<sup>th</sup> All India Police Shooting Sports Championship-2018
                    </li>
                    <li>All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.</li>
                </ul>
            </div>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>
    <?php } ?>

    <?php if (count($travel_plan) > 0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>12<sup>TH</sup> ALL INDIA POLICE SHOOTING SPORTS CHAMPIONSHIP-2018</span>
                    <span>VATTIYOORKAVU SHOOTING RANGE, THIRUVANANTHAPURAM, KERALA</span>
                    <span>(FROM 27<sup>TH</sup> FEBRUARY TO 04<sup>TH</sup> MARCH, 2019)</span>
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
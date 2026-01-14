<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>67th All India Police Aquatic & Cross Country Championship-2018</title>
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('favicon.ico');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/bootstrap.min.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/font-awesome.min.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/event_mis_report.css');?>">
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
    tr.elder td:nth-child(1) {width: 5%;}
    tr.elder td:nth-child(2) {width: 30%;}
    tr.elder td:nth-child(3) {width: 5%;}
    tr.elder td:nth-child(4) {width: 10%;}
    tr.elder td:nth-child(5) {width: 50%;}
    tr.elder td:nth-child(6) {width: 10%;}
    tr.younger td:nth-child(1) {width: 10%;}
    tr.younger td:nth-child(2) {width: 10%;}
    tr.younger td:nth-child(3) {width: 90%;}
</style>
</head>
<body>
    <div class="boton_imprimir">
        <button type="button" class="imprimir" onclick="window.print();">Print</button>
    </div>

    <!-- Entry Form (Swimming) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2018</span>
                    <span>TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH</span>
                    <span>FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019</span>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Swimming</td>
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
                            <td>5. Name of the Coach</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f1',$scpo_data)?$scpo_data['coach_a_f1']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Coach</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f2',$scpo_data)?$scpo_data['coach_a_f2']:''; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>Event</th>
                            <th colspan="3">Rank & Name of the Competitor</th>
                            <th>Reserve</th>
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>
            </div>
            <?php if ($count_sw > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department.</li>
                    <li>All competitors listed above have completed 18 years (in age).</li>
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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

    <!-- Entry Form (Diving) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2018</span>
                    <span>TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH</span>
                    <span>FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019</span>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Diving</td>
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
                            <td>5. Name of the Coach</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f3',$scpo_data)?$scpo_data['coach_a_f3']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Coach</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f4',$scpo_data)?$scpo_data['coach_a_f4']:''; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>Event</th>
                            <th colspan="3">Rank & Name of the Competitor</th>
                            <th>Reserve</th>
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>
            </div>
            <?php if ($count_dv > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department.</li>
                    <li>All competitors listed above have completed 18 years (in age).</li>
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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

    <!-- Entry Form (Cross Country - 10 Kms) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2018</span>
                    <span>TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH</span>
                    <span>FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019</span>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Cross Country - 10 Kms</td>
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
                            <td>5. Name of the Coach</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f5',$scpo_data)?$scpo_data['coach_a_f5']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Coach</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f6',$scpo_data)?$scpo_data['coach_a_f6']:''; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th style="text-align:left;">Sl.No.</th>
                            <th style="text-align:left;">Rank</th>
                            <th style="text-align:left;">Name of the Competitor</th>
                        </tr>
                    </thead>
                    <?php
                    if ($count_cc > 0)
                    {
                        echo '<tbody>';
                        foreach ($bulk_players_cc as $srno3 => $player3)
                        {
                            echo '<tr>';
                            echo '<td>'.(++$srno3).'.</td>';
                            echo '<td>'.($player3->player_rank).'</td>';
                            echo '<td>'.($player3->player_name).'</td>';
                            echo '</tr>';
                        }
                        echo '</tbody>';
                        echo '<thead>';
                        echo '<tr>';
                        echo '<th colspan="3" style="text-align:left;">Reserve</th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody>';
                        echo '<tr>';
                        echo '<td>'.(++$srno3).'.</td>';
                        echo '<td></td>';
                        echo '<td></td>';
                        echo '</tr>';
                        echo '</tbody>';
                    }
                    else
                    {
                        ?>
                        <tbody>
                            <tr>
                                <td colspan="3">N/A</td>
                            </tr>
                        </tbody>
                        <thead>
                            <tr>
                                <th colspan="3" style="text-align:left;">Reserve</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="3">N/A</td>
                            </tr>
                        </tbody>
                        <?php
                    }
                    ?>
                </table>
            </div>
            <?php if ($count_cc > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department.</li>
                    <li>All competitors listed above have completed 18 years (in age).</li>
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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

    <!-- Entry Form (Water Polo) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2018</span>
                    <span>TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH</span>
                    <span>FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019</span>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Water Polo</td>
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
                            <td>5. Name of the Coach</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f7',$scpo_data)?$scpo_data['coach_a_f7']:''; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Coach</td>
                            <td>-</td>
                            <td><?php echo array_key_exists('coach_a_f8',$scpo_data)?$scpo_data['coach_a_f8']:''; ?></td>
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
                        </tr>
                    </thead>
                    <tbody>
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
                    </tbody>
                </table>
            </div>
            <?php if ($count_wp > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department.</li>
                    <li>All competitors listed above have completed 18 years (in age).</li>
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        67<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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
                    <span>67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2018</span>
                    <span>TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH</span>
                    <span>FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019</span>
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

    <!-- Nominal Roll -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2018</span>
                    <span>TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH</span>
                    <span>FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Nominal Roll</h4>
            </div>
            <div class="travelTable">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>Rank</th>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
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
                        <span>67<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                        <span>CHAMPIONSHIP-2018</span>
                        <span>TO BE HELD AT VISAKHAPATNAM CITY, ANDHRA PRADESH</span>
                        <span>FROM 5<sup>TH</sup> TO 09<sup>TH</sup> MARCH, 2019</span>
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
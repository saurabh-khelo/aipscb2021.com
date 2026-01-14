<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>68th All India Police Wrestling Cluster 2019</title>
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
                    <span>68<sup>th</sup> All India Police Wrestling Cluster-2019</span>
                    <span> at Madhuban(Karnal)</span>
                    <span>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</span>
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
                                $tmngr = $team_manager_details;
                                echo  $tmngr;
                                ?>
                            </td>
                        </tr>                       
                        <tr>
                            <td>3. Mobile No. of Team Manager</td>
                            <td>-</td>
                            <td>
                                <?php
                               
                                    echo $team_manager_details_mobile;
                               
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td>4. Name of the Team Captain</td>
                            <td>-</td>
                            <td>
                                <?php
                                $tc = $team_captain_details;
                                echo  $tc;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>5. Mobile No. of Team Captain</td>
                            <td>-</td>
                            <td>
                                <?php
                               
                                    echo $team_captain_details_mobile;
                               
                                ?>
                            </td>
                        </tr>

                        <!-- Wrestling Male -->
                        <tr>
                            <td>6. Name of coach (Wrestling Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_wr = $wrestling_coach_details_men;
                                echo $c_m_wr;
                                
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>7. Mobile No. of coach (Wrestling Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                               
                                    echo $wrestling_coach_details_men_mobile;
                                
                                ?>
                            </td>
                        </tr>
                        <!-- Wrestling Female -->
                        <tr>
                            <td>8. Name of coach (Wrestling Women)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_wr = $wrestling_coach_details_women;
                                echo $c_f_wr ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>9. Mobile No. of coach (Wrestling Women)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $wrestling_coach_details_women_mobile;
                               
                                ?>
                            </td>
                        </tr>
                        <!-- Weight Lifting Male -->
                        <tr>
                            <td>10. Name of coach (Weight Lifting Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_wl = $weight_lifting_coach_details_men;
                                echo $c_m_wl ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>11. Mobile No. of coach (Weight Lifting Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                               
                                    echo $weight_lifting_coach_details_men_mobile;
                                
                                ?>
                            </td>
                        </tr>
                        <!-- Weight Lifting Female -->
                        <tr>
                            <td>12. Name of coach (Weight Lifting Women)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_wl = $weight_lifting_coach_details_women;
                                echo $c_f_wl ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>13. Mobile No. of coach (Weight Lifting Women)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $weight_lifting_coach_details_women_mobile;
                               
                                ?>
                            </td>
                        </tr>
                        <!-- Boxing Male -->
                        <tr>
                            <td>14. Name of coach (Boxing Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_bx = $boxing_coach_details_men;
                                echo $c_m_bx ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>15. Mobile No. of coach (Boxing Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $boxing_coach_details_men_mobile;
                               
                                ?>
                            </td>
                        </tr>
                        <!-- Boxing Female -->
                        <tr>
                            <td>16. Name of coach (Boxing Women)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_bx = $boxing_coach_details_women;
                                echo $c_f_bx ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>17. Mobile No. of coach (Boxing Women)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $boxing_coach_details_women_mobile;
                                
                                ?>
                            </td>
                        </tr>
                        <!-- Kabaddi Male -->
                        <tr>
                            <td>18. Name of coach (Kabaddi Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_kb = $kabaddi_coach_details_men;
                                echo $c_m_kb ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>19. Mobile No. of coach (Kabaddi Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $kabaddi_coach_details_men_mobile;
                               
                                ?>
                            </td>
                        </tr>
                        <!-- Kabaddi Female -->
                        <tr>
                            <td>20. Name of coach (Kabaddi Women)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_kb = $kabaddi_coach_details_women;
                                echo $c_f_kb ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>21. Mobile No. of coach (Kabaddi Women)</td>
                            <td>-</td>
                            <td>
                                <?php
                               
                                    echo $kabaddi_coach_details_women_mobile;
                               
                                ?>
                            </td>
                        </tr>
                        <!-- Body Building Male -->
                        <tr>
                            <td>22. Name of coach (Body Building Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_bb = $body_building_coach_details_men;
                                echo $c_m_bb ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>23. Mobile No. of coach (Body Building Men)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $body_building_coach_details_men_mobile;
                               
                                ?>
                            </td>
                        </tr>
                        <!-- Sports First Aid Asst. -->
                        <tr>
                            <td>24. Name of Doctor</td>
                            <td>-</td>
                            <td><?php echo $doctor_details; ?></td>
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
    <?php if ($count>0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>68<sup>th</sup> All India Police Wrestling Cluster-2019</span>
                    <span> at Madhuban(Karnal)</span>
                    <span>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</span>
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
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 1) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All the competitors listed above have completed more than three months of service in this department as on 23/02/2020.</li>
                    <li>All the participants listed above are more than 18 years of age as on 23/02/2020.</li>
                    <li>The entry fee for the above competition will be paid to the Organising Secretary, 68<sup>th</sup> All India Police Wrestling Cluster-2019.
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
    <?php } ?>

    <!-- Nominal Roll -->
    <div class="Prnt-summary">
        <div class="page_margin_bottom">
            <div class="smmryTable">
                <div class="Printheader">
                    <h4>
                        <span>68<sup>th</sup> All India Police Wrestling Cluster-2019</span>
                        <span> at Madhuban(Karnal)</span>
                        <span>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</span>
                    </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll</h4>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="21">
                                68<sup>th</sup> All India Police Wrestling Cluster-2019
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
                            
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td><?php echo $ca = $tmngr?1:0; ?></td>
                            <td><?php echo $cb = $tc?1:0; ?></td>                               

                            <td><?php 

                                    echo $cc = ($c_m_wr ? 1 : 0) + ($c_f_wr ? 1 : 0);
                            ?></td>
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
                            <td>
                                <?php echo $ca + $cb + $cc + $cd + $ce + $cf + $cg+$no_of_ofcl_staff_men+$no_of_ofcl_staff_women; ?>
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
                    <span>68<sup>th</sup> All India Police Wrestling Cluster-2019</span>
                    <span> at Madhuban(Karnal)</span>
                    <span>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</span>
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
                 <span>68<sup>th</sup> All India Police Wrestling Cluster-2019</span>
                 <span> at Madhuban(Karnal)</span>
                 <span>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</span>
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
      
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- List of Officials/Staff -->
    <?php
    if ($no_of_ofcl_staff > 0)
    {
        ?>
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                    <h4>
                        <span>68<sup>th</sup> All India Police Wrestling Cluster-2019</span>
                        <span> at Madhuban(Karnal)</span>
                        <span>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</span>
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
    
    <?php if (count($travel_plan)>0) { ?>
    <!-- Travel Plan -->
    <div class="Prnt-trvlPlan">
           <div class="travelPlan">
               <div class="PrntPageHeader">
                   <h4>Travel Plan</h4>
               </div>
               <div class="Printheader">
                <h4>
                    <span>68<sup>th</sup> All India Police Wrestling Cluster-2019</span>
                    <span> at Madhuban(Karnal)</span>
                    <span>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</span>
                </h4>
               </div>
              <div class="travelTable">
                  <table class="table table-bordered">
                      <thead>
                          <tr>
                              <th width="5%" rowspan="2">S.No</th>
                              <th width="10%" rowspan="2">Name</th>
                              <th width="10%" rowspan="2">Rank</th>
                              <th width="42%" colspan="3">Arrival Details</th>
                              <th width="43%" colspan="3">Departure Details</th>
                          </tr>
                          <tr>
                              <th width="10%">Date/Time</th>
                              <th width="15%">Mode of<br>Transport</th>
                              <th width="25%">Details</th>
                              <th width="10%">Date/Time</th>
                              <th width="15%">Mode of<br>Transport</th>
                              <th width="25%">Details</th>
                          </tr>
                      </thead>
                      <tbody>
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
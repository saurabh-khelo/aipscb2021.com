<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>4th ALL India Police Judo Cluster Championship - 2019</title>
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
                    <span>4<sup>th</sup> All India Police Judo Cluster(Judo,Gymnastics,wushu & taekwondo) championship-2019</span>
                    <span> to be held at I.G Stadium, New Delhi</span>
                    <span>(From 3<sup>rd</sup> to 7<sup>th</sup> January, 2020)</span>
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
                        <!-- judo Male -->
                        <tr>
                            <td>4. Name of coach (Judo Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_wr = $judo_coach_details_male;
                                echo $c_m_wr ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>5. Mobile No. of coach (judo Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                               echo $judo_coach_details_male_mobile;
                                ?>
                            </td>
                        </tr>
                        <!-- judo Female -->
                        <tr>
                            <td>6. Name of coach (Judo Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_wr = $judo_coach_details_female;
                                echo $c_f_wr ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>7. Mobile No. of coach (judo Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $judo_coach_details_female_mobile;
                                
                                ?>
                            </td>
                        </tr>
                        <!-- Wushu Male -->
                        <tr>
                            <td>8. Name of coach (Wushu Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_wl = $wushu_coach_details_male;
                                echo $c_m_wl ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>9. Mobile No. of coach (Wushu Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $wushu_coach_details_male_mobile;
                               
                                ?>
                            </td>
                        </tr>
                        <!-- Wushu Female -->
                        <tr>
                            <td>10. Name of coach (Wushu Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_wl =  $wushu_coach_details_female;
                                echo $c_f_wl ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>11. Mobile No. of coach (Wushu Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                               
                                    echo $wushu_coach_details_female_mobile;
                                
                                ?>
                            </td>
                        </tr>
                        <!-- taekwondo Male -->
                        <tr>
                            <td>12. Name of coach (Taekwondo Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_bx = $taekwondo_coach_details_male;
                                echo $c_m_bx ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>13. Mobile No. of coach (Taekwondo Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                               
                                    echo $taekwondo_coach_details_male_mobile;
                               
                                ?>
                            </td>
                        </tr>
                        <!-- taekwondo Female -->
                        <tr>
                            <td>14. Name of coach (Taekwondo Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_f_bx = $taekwondo_coach_details_female;
                                echo $c_f_bx ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>15. Mobile No. of coach (Taekwondo Female)</td>
                            <td>-</td>
                            <td>
                                <?php
                                
                                    echo $taekwondo_coach_details_female_mobile;
                                
                                ?>
                            </td>
                        </tr>
         
                        <!-- Gymnastics Male -->
                        <tr>
                            <td>16. Name of coach (Gymnastics Male)</td>
                            <td>-</td>
                            <td>
                                <?php
                                $c_m_bb =$gymnastics_coach_details_male;
                                echo $c_m_bb ;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>17. Mobile No. of coach (Gymnastics Male)</td>
                            <td>-</td>
                            <td>
                                <?php                                
                                    echo $gymnastics_coach_details_male_mobile;
                                ?>
                            </td>
                        </tr>
                        <!-- Sports First Aid Asst. -->                      
                        <tr>
                            <td>18. Name of Sports First Aid Asst.</td>
                            <td>-</td>
                            <td>
                                <?php 
                                    $ostaff=$sports_first_aid_assistant;
                                    echo $ostaff; 
                                ?>                                    
                            </td>
                        </tr>
                        <tr>
                            <td>19. Name of Team Captain</td>
                            <td>-</td>
                            <td><?php
                                $tc = $team_captain_details;
                                echo $tc; ?>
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

   

    <?php if ($count>0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>4<sup>th</sup> All India Police Judo Cluster(Judo,Gymnastics,wushu & taekwondo) championship-2019</span>
                    <span> to be held at I.G Stadium, New Delhi</span>
                    <span>(From 3<sup>rd</sup> to 7<sup>th</sup> January, 2020)</span>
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
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 1) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All the participants listed above have completed more than three months service in this department.</li>
                    <li>All participants listed above have completed 18 years of age on 03/01/2020.</li>
                    <li>All participants listed above are medically fit to complete in Championship.</li>
                    <li>The entry fee for the above participants has been paid to the Organising Secretary, 4<sup>th</sup> All India Police Judo Cluster(Judo,Gymnastics,Wushu & Taekwondo) Championship-2019.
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
                        <span>4<sup>th</sup> All India Police Judo Cluster(Judo,Gymnastics,wushu & taekwondo) championship-2019</span>
                        <span> to be held at I.G Stadium, New Delhi</span>
                        <span>(From 3<sup>rd</sup> to 7<sup>th</sup> January, 2020)</span>
                    </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll</h4>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="16">
                                4<sup>th</sup> All India Police Judo Cluster-2019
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
                            <th colspan="3" style="height:65px;vertical-align:top;">Judo</th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Wushu</th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Taekwondo</th>
                            <th colspan="2" style="height:65px;vertical-align:top;">Gymnastics</th>
                            <th style="height:65px;vertical-align:top;">Other Staff</th>
                            <th style="height:65px;vertical-align:top;">Total</th>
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
                          
                           
                            <th><div class="verticalText">&nbsp;&nbsp;&nbsp;&nbsp;</div></th>
                            <th><div class="verticalText">&nbsp;&nbsp;&nbsp;&nbsp;</div></th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td><?php echo $ca = $tmngr!='-' ? 1:0; ?></td>
                            <td><?php echo $cb = $tc!='-' ?1:0; ?></td>

                            <td><?php echo $cc = ($c_m_wr!='-' ? 1 : 0) + ($c_f_wr!='-' ? 1 : 0); ?></td>
                            <td><?php echo ($c_m_wr!='-' ? 1 : 0); ?></td>
                            <td><?php echo $c_f_wr!='-' ? 1 : 0; ?></td>

                            <td><?php echo $cd = ($c_m_wl!='-' ? 1 : 0) + ($c_f_wl!='-' ? 1 : 0); ?></td>
                            <td><?php echo $c_m_wl!='-' ? 1 : 0; ?></td>
                            <td><?php echo $c_f_wl!='-' ? 1 : 0; ?></td>

                            <td><?php echo $ce = ($c_m_bx!='-' ? 1 : 0) + ($c_f_bx!='-' ? 1 : 0); ?></td>
                            <td><?php echo $c_m_bx!='-' ? 1 : 0; ?></td>
                            <td><?php echo $c_f_bx!='-' ? 1 : 0; ?></td>

                            <td><?php echo $cg = ($c_m_bb!='-' ? 1 : 0); ?></td>
                            <td><?php echo $c_m_bb!='-' ? 1 : 0; ?></td>

                           <td><?php echo $ostaff = $ostaff!='-' ?1:0; ?></td>               
                            <td>
                                <?php echo $ca + $cb + $cc + $cd + $ce +  $cg + $ostaff; ?>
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
                  <span>4<sup>th</sup> All India Police Judo Cluster(Judo,Gymnastics,wushu & taekwondo) championship-2019</span>
                  <span> to be held at I.G Stadium, New Delhi</span>
                  <span>(From 3<sup>rd</sup> to 7<sup>th</sup> January, 2020)</span>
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
                  <span>4<sup>th</sup> All India Police Judo Cluster(Judo,Gymnastics,wushu & taekwondo) championship-2019</span>
                  <span> to be held at I.G Stadium, New Delhi</span>
                  <span>(From 3<sup>rd</sup> to 7<sup>th</sup> January, 2020)</span>
              </h4>
          </div>
          <div class="PrntPageHeader">
            <h4>Composition of Team</h4>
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


<?php if (count($travel_plan)>0) { ?>
<!-- Travel Plan -->
<div class="Prnt-trvlPlan">
       <div class="travelPlan">
           <div class="PrntPageHeader">
               <h4>Travel Plan</h4>
           </div>
           <div class="Printheader">
            <h4>
                <span>4<sup>th</sup> All India Police Judo Cluster(Judo,Gymnastics,wushu & taekwondo) championship-2019</span>
                <span> to be held at I.G Stadium, New Delhi</span>
                <span>(From 3<sup>rd</sup> to 7<sup>th</sup> January, 2020)</span>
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
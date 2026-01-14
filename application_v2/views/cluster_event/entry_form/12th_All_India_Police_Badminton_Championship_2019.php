<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>12th All India Police Badminton Championship 2019</title>
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo base_url('favicon.ico');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/bootstrap.min.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/font-awesome.min.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/css/event_mis_report.css');?>">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <script src="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/js/jquery-2.1.1.js');?>"></script>
    <script>$path = '<?php echo base_url(); ?>';</script>
</head>
<body>
    <div class="boton_imprimir">
        <button type="button" class="imprimir">Print</button>
    </div>

    <!-- Entry Form -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>12<sup>th</sup> All India Police Badminton Championship-2019</span>
                    <span>To Be Held at CAPT Sports Complex,Bhopal
                    <br>From 03<sup>rd</sup> to 09<sup>th</sup>February-2020</span>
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
                                echo $cpo ? $scpo_data['inst_name'] : '-';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>2. Name of the Team Manager</td>
                            <td>-</td>
                            <td>
                                <?php
                                $tmngr = $team_manager_details;
                                echo $team_manager_details;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>3. Mobile No of Team Manager</td>
                            <td>-</td>
                            <td>
                                <?php                                
                                echo $team_manager_details_mobile;
                                ?>
                            </td>
                        </tr>
                       
                       
                        <tr>
                            <td>4. Name of the Coach</td>
                            <td>-</td>
                            <td>
                                <?php
                                $cb = $coach_details;
                                echo $coach_details;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>5. Name of the Team Captain</td>
                            <td>-</td>
                            <td>
                                <?php
                                $tc = $team_captain_details;
                                echo $team_captain_details;
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>6. Mobile No of Team Captain</td>
                            <td>-</td>
                            <td>
                                <?php                              
                                echo $team_captain_details_mobile;
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <?php if ($count_gom>0) { ?>
    <!-- GO for men -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>GO's Competitor List</span>
                    
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>For Men</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>S.L.</th>
                            <th>Name of the Competitor </th>
                            <th>Rank</th>
                            <th>Event/Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        
                        foreach ($players_gom as $srno => $player)
                        {

                           // print_r($this->entry_form_lib->get_event_text($player->player_event));
                            if ( ! in_array($player->player_id,$men))
                            {
                                $men[]=$player->player_id;
                            }
                            $prank_r_d_m="";
                            if($player->player_rank=='Other')
                                $prank_r_d_m=ucfirst($player->player_rank_text);
                            else
                                $prank_r_d_m=ucfirst($player->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.$prank_r_d_m.'</td>
                                <td>'.$this->entry_form_lib->get_event_text($player->player_event).'</td>
                                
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
                 <li>All the participants listed above have completed 18 years of age on 13/01/2020. </li>
                 <li>All the participants listed above are appointed on permanent basis of the organization and completed three months service.</li>
                 <li>All the participants listed above are medically fit to compete in the Championship.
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

    <?php if ($count_gow>0) { ?>
    <!-- GO for women -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>GO's Competitor List</span>
                    
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>For Women</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>S.L.</th>
                            <th>Name of the Competitor </th>
                            <th>Rank</th>
                            <th>Event/Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_gow as $srno => $player)
                        {
                            if ( ! in_array($player->player_id,$men))
                            {
                                $men[]=$player->player_id;
                            }
                            $prank_r_d_m="";
                            if($player->player_rank=='Other')
                                $prank_r_d_m=ucfirst($player->player_rank_text);
                            else
                                $prank_r_d_m=ucfirst($player->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.$prank_r_d_m.'</td>
                                <td>'.$this->entry_form_lib->get_event_text($player->player_event).'</td>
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
                  <li>All the participants listed above have completed 18 years of age on 13/01/2020. </li>
                  <li>All the participants listed above are appointed on permanent basis of the organization and completed three months service.</li>
                  <li>All the participants listed above are medically fit to compete in the Championship.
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
    

    <?php if ($count_ngom>0) { ?>
    <!-- NGO for men -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>NGO's Competitor List</span>
                    
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>For Men</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>S.L.</th>
                            <th>Name of the Competitor </th>
                            <th>Rank</th>
                            <th>Event/Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_ngom as $srno2 => $player2)
                        {
                            if ( ! in_array($player2->player_id,$women))
                            {
                                $women[]=$player2->player_id;
                            }
                            $prank_r_d_w="";
                            if($player2->player_rank=='Other')
                                $prank_r_d_w=ucfirst($player2->player_rank_text);
                            else
                                $prank_r_d_w=ucfirst($player2->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno2.'.</td>
                                <td>'.$player2->player_name.'</td>
                                <td>'.$prank_r_d_w.'</td>
                                <td>'.$this->entry_form_lib->get_event_text($player2->player_event).'</td>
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
                    <li>All the participants listed above have completed 18 years of age on 13/01/2020. </li>
                    <li>All the participants listed above are appointed on permanent basis of the organization and completed three months service.</li>
                    <li>All the participants listed above are medically fit to compete in the Championship.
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

    <?php if ($count_ngow>0) { ?>
    <!-- NGO for Women -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>NGO's Competitor List</span>
                    
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>For Women</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>S.L.</th>
                            <th>Name of the Competitor </th>
                            <th>Rank</th>
                            <th>Event/Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        foreach ($players_ngow as $srno2 => $player2)
                        {
                            if ( ! in_array($player2->player_id,$women))
                            {
                                $women[]=$player2->player_id;
                            }
                            $prank_r_d_w="";
                            if($player2->player_rank=='Other')
                                $prank_r_d_w=ucfirst($player2->player_rank_text);
                            else
                                $prank_r_d_w=ucfirst($player2->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno2.'.</td>
                                <td>'.$player2->player_name.'</td>
                                <td>'.$prank_r_d_w.'</td>
                                <td>'.$this->entry_form_lib->get_event_text($player2->player_event).'</td>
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
                 <li>All the participants listed above have completed 18 years of age on 13/01/2020. </li>
                 <li>All the participants listed above are appointed on permanent basis of the organization and completed three months service.</li>
                 <li>All the participants listed above are medically fit to compete in the Championship.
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

    <!-- Composition of Team -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>12<sup>th</sup> All India Police Badminton Championship-2019</span>
                    <span>To Be Held at CAPT Sports Complex,Bhopal
                    <br>From 03<sup>rd</sup> to 09<sup>th</sup>February-2020</span>
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>Composition of Team</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="2">Name of the Team</th>
                            <th rowspan="2">GOs with Ranks</th>
                            <th rowspan="2">Inspector</th>
                            <th rowspan="2">SIs</th>
                            <th rowspan="2">ASIs</th>
                            <th rowspan="2">HCs</th>
                            <th colspan="2" style="text-align:center;">Constables</th>
                            <th rowspan="2">Class IV</th>
                            <th rowspan="2">Other</th>
                            <th rowspan="2">Total</th>
                        </tr>
                        <tr>
                            <th>Men</th>
                            <th>Women</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $cpo ? $scpo_data['inst_name'] : '-'; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['GO']+$nominal_roll_rankwise['women']['GO']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['INSP']+$nominal_roll_rankwise['women']['INSP']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['SI']+$nominal_roll_rankwise['women']['SI']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['ASI']+$nominal_roll_rankwise['women']['ASI']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['Head Constable']+$nominal_roll_rankwise['women']['Head Constable']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['Constable']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['women']['Constable']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['Class IV']+$nominal_roll_rankwise['women']['Class IV']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['Other']+$nominal_roll_rankwise['women']['Other']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['Total']+$nominal_roll_rankwise['women']['Total']); ?></td>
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
    <div class="Prnt-summary">
        <div class="page_margin_bottom">
            <div class="smmryTable">
                <div class="Printheader">
                 <h4>
                     <span>12<sup>th</sup> All India Police Badminton Championship-2019</span>
                     <span>To Be Held at CAPT Sports Complex,Bhopal
                     <br>From 03<sup>rd</sup> to 09<sup>th</sup>February-2020</span>
                 </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll</h4>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="7">
                                12<sup>th</sup> All India Police Badminton Championship 2019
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
                            <th colspan="3" style="height:65px;vertical-align:top;">Badminton</th>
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
                            <td><?php echo ($cb?1:0); ?></td>
                            <td><?php echo $nominal_roll_rankwise['men']['Total']; ?></td>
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

    <?php if (count($nominal_roll_rankwise)>0) { ?>
    <!-- Nominal Roll Rankwise Breakup -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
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
                            <td>Badminton (Men)</td>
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
                            <td>Badminton (Women)</td>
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
            <div class="PrntPageHeader">
                <h4>Travel Plan</h4>
            </div>
            <div class="Printheader">
                <h4>
                    <span>12<sup>th</sup> All India Police Badminton Championship-2019</span>
                    <span>To Be Held at CAPT Sports Complex,Bhopal
                    <br>From 03<sup>rd</sup> to 09<sup>th</sup>February-2020</span>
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

    <script>
        $(".imprimir").click(function () {
            print();
        });
    </script>
</body>
</html>
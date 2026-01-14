<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>13th All India Police Shooting Sports Championship-2019</title>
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
                    <span>13<sup>TH</sup> ALL INDIA POLICE SHOOTING(SPORTS) CHAMPIONSHIP-2019</span>
                    <span>Held At Pune,Maharashtra</span>
                    <span>(13<sup>TH</sup> TO 18<sup>TH</sup> JANAUARY, 2020)</span>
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
                            <td><?php echo $team_manager_details; ?></td>
                        </tr>

                        <tr>
                            <td>3. Team Manager Designation</td>
                            <td>-</td>
                            <td><?php echo $team_manager_details_designation; ?></td>
                        </tr>

                        
                        <tr>
                            <td>4. Name of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
                        </tr>
                        <tr>
                            <td>5. Team Captain Designation</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details_designation; ?></td>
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
                 <span>13<sup>TH</sup> ALL INDIA POLICE SHOOTING(SPORTS) CHAMPIONSHIP-2019</span>
                 <span>Held At Pune,Maharashtra</span>
                 <span>(13<sup>TH</sup> TO 18<sup>TH</sup> JANAUARY, 2020)</span>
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
                              $prank="";
                              if($player->player_rank=='Other')
                                  $prank=ucfirst($player->player_rank_text);
                              else
                                  $prank=ucfirst($player->player_rank);
                                echo
                                '<tr>
                                <td style="width:5%">'.++$srno.'.</td>
                                <td style="width:25%">'.$prank.'</td>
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
                    <li>All the competitors listed above are bonafide members of the <b><?php echo $scpo_data['inst_name']; ?></b> and are borne on strength of the Organization as on date.</li>
                    
                    <li>
                        The entry fees amount to Rs. _____________/- (Rupees ___________________________ only) for the above competitors have been paid  to the Organising Secretary, 
                        13<sup>th</sup> All India Police Shooting(Sports) Championship-2019. Vide DD/Cash date _______________.
                    </li>
                   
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

    <?php if (count($travel_plan)>0) { ?>
    <!-- Travel Plan -->
    <div class="Prnt-trvlPlan">
        <div class="travelPlan">
            <div class="PrntPageHeader">
                <h4>Travel Plan</h4>
            </div>
            <div class="Printheader">
                <h4>
                 <span>13<sup>TH</sup> ALL INDIA POLICE SHOOTING(SPORTS) CHAMPIONSHIP-2019</span>
                 <span>Held At Pune,Maharashtra</span>
                 <span>(13<sup>TH</sup> TO 18<sup>TH</sup> JANAUARY, 2020)</span>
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
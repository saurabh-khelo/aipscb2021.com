<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>20th All India Police Band Competition 2019</title>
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
                    <span>20<sup>th</sup> All India Police Band Competition - 2019</span>
                    <span>organized by RPF</span>
                    <span>at Secunderabad from 19<sup>th</sup> to 23<sup>rd</sup> February 2020</span>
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
                                $tmngr = $team_manager_details;
                                echo $tmngr ;
                                ?>
                            </td>
                        </tr>               
                        <tr>
                            <td>6. Name of Team Band Master</td>
                            <td>-</td>
                            <td>
                                <?php
                                $tc = $team_captain_details;
                                echo $tc ;
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($count_brass>0) {  ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">

                <h4>
                    <span>List of Competitors(BRASS BAND)</span>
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
                        foreach ($players_brass as $srno => $player)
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
                            $prank_brass="";
                            if($player->player_rank=='Other')
                                $prank_brass=ucfirst($player->player_rank_text);
                            else
                                $prank_brass=ucfirst($player->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.$prank_brass.'</td>
                                <td>'.$gender.'</td>
                                <td>'.(array_key_exists($player->player_event,$event_name) ? $event_name[$player->player_event] : '').'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index_brass == 1) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are bonafide members of <?php echo $scpo_data['inst_name']; ?> and borne on the strength of the organization as on date.</li>
                   
                    <li>All competitors have completed more than three months of continuous services as on 18.02.2020.</li>
                    <li>The entry fee amount of______(Rupees___________________________) only for the above competitors have been paid to organizing Secretary of, 20<sup>th</sup> All India Police Band Competition-2019 vide DD No._________ dated:__________.</li>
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

    <?php if ($count_pipe>0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>List of Competitors(PIPE BAND)</span>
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
                        foreach ($players_pipe as $srno => $player)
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
                            $prank_pipe="";
                            if($player->player_rank=='Other')
                                $prank_pipe=ucfirst($player->player_rank_text);
                            else
                                $prank_pipe=ucfirst($player->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.$prank_pipe.'</td>
                                <td>'.$gender.'</td>
                                <td>'.(array_key_exists($player->player_event,$event_name) ? $event_name[$player->player_event] : '').'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index_pipe == 1) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are bonafide members of <?php echo $scpo_data['inst_name']; ?> and borne on the strength of the organization as on date.</li>
                   
                    <li>All competitors have completed more than three months of continuous services as on 18.02.2020.</li>
                    <li>The entry fee amount of______(Rupees___________________________) only for the above competitors have been paid to organizing Secretary of, 20<sup>th</sup> All India Police Band Competition-2019 vide DD No._________ dated:__________.</li>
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

    <?php if ($count_bugler>0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>List of Competitors(BUGLE CALLS )</span>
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
                        foreach ($players_bugler as $srno => $player)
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
                            $prank_bugler="";
                            if($player->player_rank=='Other')
                                $prank_bugler=ucfirst($player->player_rank_text);
                            else
                                $prank_bugler=ucfirst($player->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.$prank_bugler.'</td>
                                <td>'.$gender.'</td>
                                <td>'.(array_key_exists($player->player_event,$event_name) ? $event_name[$player->player_event] : '').'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index_bugler == 1) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are bonafide members of <?php echo $scpo_data['inst_name']; ?> and borne on the strength of the organization as on date.</li>
                   
                    <li>All competitors have completed more than three months of continuous services as on 18.02.2020.</li>
                    <li>The entry fee amount of______(Rupees___________________________) only for the above competitors have been paid to organizing Secretary of, 20<sup>th</sup> All India Police Band Competition-2019 vide DD No._________ dated:__________.</li>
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
                     <span>20<sup>th</sup> All India Police Band Competition - 2019</span>
                     <span>organized by RPF</span>
                     <span>at Secunderabad from 19<sup>th</sup> to 23<sup>rd</sup> February 2020</span>
                 </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll</h4>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="7">
                                20<sup>th</sup> All India Police Band Competition 2019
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
                    <span>20<sup>th</sup> All India Police Band Competition - 2019</span>
                    <span>organized by RPF</span>
                    <span>at Secunderabad from 19<sup>th</sup> to 23<sup>rd</sup> February 2020</span>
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
               <div class="PrntPageHeader">
                   <h4>Travel Plan</h4>
               </div>
               <div class="Printheader">
                <h4>
                    <span>20<sup>th</sup> All India Police Band Competition - 2019</span>
                    <span>organized by RPF</span>
                    <span>at Secunderabad from 19<sup>th</sup> to 23<sup>rd</sup> February 2020</span>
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
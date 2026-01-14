<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>10th All India Police Commando Championship 2019</title>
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
                 <span>10<sup>th</sup> All India Police Commando Competition - 2019</span>
                 <span>To be held at Pune, Maharashtra</span>
                 <span>(From 11<sup>th</sup>December to 21<sup>st</sup> December, 2019)</span>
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
                                echo $tmngr;
                                ?>
                            </td>
                        </tr>
                         <tr>
                             <td>3. Name of the Trainer</td>
                             <td>-</td>
                             <td>
                                 <?php
                                 $ca = $trainer_details;
                                 echo $ca ;
                                 ?>
                             </td>
                         </tr>
                 
                        <tr>
                            <td>4. Name of the Doctor</td>
                            <td>-</td>
                            <td><?php echo $doctor_details; ?></td>
                        </tr>
                
                        <tr>
                            <td>5. Name of the Team Captain</td>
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

    <?php $event_aipscb_url = $this->config->item('event_aipscb_url');
    if ($count>0) { ?>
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
                            <th>S.L.</th>
                            <th colspan="4">Rank & Name of the Competitor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players as $srno => $player)
                        {
                            if ( ! in_array($player->player_id,$men))
                            {
                                $men[]=$player->player_id;
                            }
                              $prank_n_c="";
                            if($player->player_rank=='Other')
                                $prank_n_c=ucfirst($player->player_rank_text);
                            else
                                $prank_n_c=ucfirst($player->player_rank);
                            echo
                           // $img = ($event_aipscb_url).($player->image_path.$player->image_name);
                            '<tr>
                                <td>'.++$srno.'.</td>
                                <td>'.$player->player_name.'</td>
                                <td>'.$prank_n_c.'</td>
                                <td>-</td>
                                <td>                              
                               <img width="100" height="100" src='.($event_aipscb_url).($player->image_path.$player->image_name).' alt=""></td>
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
                   <li>It is certified that all the participants belongs to the <?php echo $scpo_data['inst_name']; ?>.</li>
                   <li>All the participants are physically and mentally fit to participate in 10<sup>th</sup> All India Police Commando Competition - 2019 at Pune and that during the competition, if any participant sustains any injury/grievously hurt, Organizer (Maharashtra Police) will not be responsible for it.</li>
                   <li>All participants have completed a minimum of three month of continuous service in <?php echo $scpo_data['inst_name']; ?> and have not participated more than twice before in All India Police Commando Competition.</li>

                 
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
                       <span>10<sup>th</sup> All India Police Commando Competition - 2019</span>
                       <span>To be held at Pune, Maharashtra</span>
                       <span>(From 11<sup>th</sup>December to 21<sup>st</sup> December, 2019)</span>
                   </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll</h4>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="6">
                                10<sup>th</sup>  All India Police Commando Championship - 2019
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
                            <th colspan="2" style="height:65px;vertical-align:top;">Commando</th>
                        </tr>
                        <tr>
                            <th>
                                <div class="verticalText">Trainer</div>
                            </th>
                            <th>
                                <div class="verticalText">Men</div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td><?php echo $cpo?1:0; ?></td>
                            <td><?php echo $tmngr?1:0; ?></td>
                            <td><?php echo $tc?1:0; ?></td>
                            <td><?php echo ($ca?1:0) ?></td>
                            <td><?php echo count($men); ?></td>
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

    <!-- Ravi Player List -->

    
    <div class="Print_page">
        <div class="Printheader">
            <h4>
                <span>10<sup>th</sup> All India Police Commando Competition - 2019</span>
                <span>To be held at Pune, Maharashtra</span>
                <span>(From 11<sup>th</sup>December to 21<sup>st</sup> December, 2019)</span>
            </h4>
        </div>
       
        <?php
        $event_aipscb_url = $this->config->item('event_aipscb_url');
        foreach ($players as $srno => $player)
        {
            $extra_field_data=json_decode($player->extra_field_data);
            //print_r($extra_field_data);
            ?>
    <div class="Prnt-page">
        <div class="PrntPageHeader">
            <h4>Participant Details</h4>
        </div>
        <div class="margin_bt50">
            <div class="Print_table">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="2" style="text-align: center;">Basic Information</th>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <th>Name to appear on Certificate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $player->player_name; ?></td>
                            <td><?php 
                            if(isset($extra_field_data) ){
                                echo  $extra_field_data->ex_certificate ;
                            }else{ 
                                echo"-";
                            }
                              ?></td>
                            
                        </tr>
                    </tbody>
                </table>
               <?php  $prank_r_d_m="";
                if($player->player_rank=='Other')
                    $prank_r_d_m=ucfirst($player->player_rank_text);
                else
                    $prank_r_d_m=ucfirst($player->player_rank);
                  ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="33.33333%">Rank</th>
                            <th width="33.33333%">Gender (M/F)</th>
                            <th width="33.33333%">Mobile No.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $prank_r_d_m; ?></td>
                            <td>M</td>
                            <td><?php echo $player->player_phone; ?></td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Year in which any AIPDM Award<br>won</th>
                            <th>Birth Date</th>
                            <th>Service Join<br>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php 

                            if(isset($extra_field_data) ){
                                echo  $extra_field_data->ex_year ;
                            }else{ 
                                echo"-";
                            }

                            ?></td>
                            <td><?php echo $player->player_dob; ?></td>
                            <td><?php if(isset($extra_field_data) ){
                                echo  $extra_field_data->ex_jdate ;
                            }else{ 
                                echo"-";
                            } ?></td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="50%">Photo</th>
                            <th width="50%">Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                              <?php  $img = ($event_aipscb_url).($player->image_path.$player->image_name);
                               ?>
                               <span><img width="100" height="100" src="<?php echo $img; ?>" alt=""></span>  
                            </td>
                            <td><?php echo $player->player_address; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    
        
        <div class="authorized_signatory">
            <p>
                <?php echo $scpo_signature_html; ?>
            </p>
        </div>
    </div>
        <?php } ?>

    </div>
 

  <!-- Player List end -->
   

    <?php if (count($travel_plan)>0) { ?>
    <!-- Travel Plan -->
    <div class="Prnt-trvlPlan">
           <div class="travelPlan">
               <div class="PrntPageHeader">
                   <h4>Travel Plan</h4>
               </div>
               <div class="Printheader">
                <h4>
                   <span>10<sup>th</sup> All India Police Commando Competition - 2019</span>
                   <span>To be held at Pune, Maharashtra</span>
                   <span>(From 11<sup>th</sup>December to 21<sup>st</sup> December, 2019)</span>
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
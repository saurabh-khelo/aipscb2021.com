<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title><?= isset($event_full_name)?$event_full_name:'Entry Form';?></title>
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
                    <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?></span>
                    <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form</h4>
                <h4>Officials Details</h4>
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
                        <?php $no = 2; $count_other_staff = 0; $team_manager_details = 0;
                        foreach($member_full_details as $key => $og_details){

                            if($og_details["field_title"]=="team_manager_details" && !empty($og_details["name_of_member"])){$team_manager_details=1;}
                            if($og_details["is_other_staff"]=="1"){ $count_other_staff +=1; } ?>
                        <tr>
                            <td><?php echo $no.'. '.$og_details['member_label'];
                            $no++; ?></td>
                            <td>-</td>
                            <td>
                               <?php echo $og_details['name_of_member']; ?>
                            </td>
                        </tr>
                        <tr> 
                            <?php $pattern = '/Name/i';
                            $mobile_label = preg_replace($pattern, ' ', $og_details['member_label']);  ?>
                            <td><?php echo $no.'. Mobile No. of '.$mobile_label; 
                            $no++; ?></td>
                            <td>-</td>
                            <td>
                                <?= $og_details['mobile_no']; ?>
                            </td>
                        </tr>
                        <?php if($og_details["field_title"]=="team_manager_details"){ ?>
                         <tr>
                            <td><?php echo $no.'. Team Manager Rank '; 
                            $no++; ?></td>
                            <td>-</td>
                            <td>
                               <?php echo isset($team_manager_designation)?$team_manager_designation:'-'; ?>
                            </td>
                        </tr>   

                        <?php }

                        } ?>
                    
                        <!-- List of Officials/Staff -->
                        <?php
                        if ($no_of_ofcl_staff > 0)
                        { 
                            foreach ($official_staff as $srno => $ofcl_staf)
                            {   $count_other_staff +=1;
                                echo '<tr>';
                                echo '<td>'.$no.'. Support Staff/Official Name</td>';
                                /*echo '<td>';echo $ofcl_staf['rank'];echo '</td>';*/
                                echo '<td>-</td>';
                                echo '<td>';echo $ofcl_staf['name'];echo '</td>';
                                /*echo '<td>';echo $ofcl_staf['gender']==1?'Male':'Female';echo '</td>';
                                echo '<td>';echo $ofcl_staf['role'];echo '</td>';*/
                                echo '</tr>';
                                $no++; 
                            }
                                            
                        } ?>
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

    <?php $event_aipscb_url = $this->config->item('event_aipscb_url');
    if ($count>0) { ?>
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?></span>
                    <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
                </h4>
            </div>
            <div style="clear:both"></div>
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
                        foreach ($players['commando']['male'] as $srno => $player)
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
                 <li>All the competitors listed above have put in more than 03 months service in the police Department. </li>
                 <li>All competitors listed above have completed 18 years of age.</li>
                 <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> 
                 </li>
                </ul>

                 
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
                    <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?></span>
                    <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
                </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll of Officials</h4>
                </div>
                    <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="16">
                                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                            </th>
                        </tr>
                        <tr>
                            <th rowspan="4">
                                <div class="verticalText">Sr.No.</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">Team Manager</div>
                            </th>
                            <th colspan="2" style="height:65px;vertical-align:top;">Commando</th>
                            <th style="height:65px;vertical-align:top;">Other Staff</th>
                            <th style="height:65px;vertical-align:top;">Total</th>
                        </tr>
                        <tr>
                            
                            <th><div class="verticalText">Trainer</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">&nbsp;&nbsp;&nbsp;&nbsp;</div></th>
                            <th><div class="verticalText">&nbsp;&nbsp;&nbsp;&nbsp;</div></th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1.</td>
                            <td><?php echo $ca = $team_manager_details; ?></td>
                            <td><?php echo $total_m_f =  (isset($coach_count_details['commando']['male'])=='1' ? 1 : 0); ?></td>
                            <td><?php echo (isset($coach_count_details['commando']['male'])=='1' ? 1 : 0);  ?></td>
                            <td><?php echo $count_other_staff; ?></td>      
                            <td><?php echo $total_other_staff = $ca + $total_m_f  + $count_other_staff; ?></td>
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

    <div class="Print_page">
        <div class="Printheader">
            <h4>
                <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                <span> to be held at <?= isset($event_location)?$event_location:'';?></span>
                <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
             </h4>
        </div>
       
        <?php
        $event_aipscb_url = $this->config->item('event_aipscb_url');
        foreach ($players['commando']['male'] as $srno => $player)
        {
            $extra_field_data=json_decode($player->extra_field_data);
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
    <?php $count_nominal_roll_rankwise = count($nominal_roll_rankwise); ?>
    <?php if ($count_nominal_roll_rankwise>0) { ?>
    <!-- Nominal Roll Rankwise Breakup -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
              <h4>
                  <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?></span>
                    <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
              </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>Nominal Roll Rank Wise (Players)</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Participating State/CPO</th>
                            <th>GO's</th>
                            <th>SO's</th>
                            <th>Other</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                         <?php $no =0; foreach($available_sports_list_in_event as $sport_db_name => $sport_name){ ?>
                             <?php if (!empty($nominal_roll_rankwise[$sport_db_name]['men'])){ ?> 
                            <tr>
                                <td><?php echo ++$no; ?>.</td>
                                <td style="text-align:left;"><?= $sport_name ?> Men</td>
                                <td><?php echo $nominal_roll_rankwise[$sport_db_name]['men']['GO']; ?></td>
                                <td><?php echo ($nominal_roll_rankwise[$sport_db_name]['men']['INSP'] + $nominal_roll_rankwise[$sport_db_name]['men']['SI'] + $nominal_roll_rankwise[$sport_db_name]['men']['ASI']); ?></td>
                                <td><?php echo $nominal_roll_rankwise[$sport_db_name]['men']['Head Constable'] + $nominal_roll_rankwise[$sport_db_name]['men']['Constable'] + $nominal_roll_rankwise[$sport_db_name]['men']['Class IV'] + $nominal_roll_rankwise[$sport_db_name]['men']['Other']; ?></td>
                                <td><?php echo $nominal_roll_rankwise[$sport_db_name]['men']['Total']; ?></td>
                            </tr>
                        <?php } ?>

                        <?php } ?>
                        <tr>
                            <td colspan="2" style="text-align:center;">Grand Total</td>
                            <td><?php echo $nominal_roll_rankwise['grand_total']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['grand_total']['INSP']+$nominal_roll_rankwise['grand_total']['SI']+$nominal_roll_rankwise['grand_total']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['grand_total']['Head Constable'] + $nominal_roll_rankwise['grand_total']['Constable'] + $nominal_roll_rankwise['grand_total']['Class IV'] + $nominal_roll_rankwise['grand_total']['Other']; ?></td>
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
                  <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?></span>
                    <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
              </h4>
          </div>
          <div class="PrntPageHeader">
            <h4>Composition of Team/Party</h4>
        </div>
        <div class="summryTableTwo">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name of the Team</th>
                        <th>GO's</th>
                        <th>SO's</th>
                        <th>Other</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo $cpo ? $scpo_data['inst_name'] : '-'; ?></td>
                        <td><?php echo ($party_composition['men']['GO']+$party_composition['women']['GO']); ?></td>
                        <td><?php echo ($party_composition['men']['SO'] + $party_composition['women']['SO']); ?></td>
                        <td><?php echo ($party_composition['men']['other_rank']+$party_composition['women']['other_rank'] + $total_other_staff); ?></td>
                        <td><?php echo ($party_composition['men']['Total']+$party_composition['women']['Total'] + $total_other_staff); ?></td>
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
                    <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?></span>
                    <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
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
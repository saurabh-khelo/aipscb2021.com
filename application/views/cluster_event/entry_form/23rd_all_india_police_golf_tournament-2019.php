
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>23rd All India Police Golf Tournament 2019</title>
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

<!--
Entry Form
-->
<div class="Print_page">
    <div class="margin_bt50">
        <div class="Printheader">
            <h4>
                <span>23<sup>rd</sup> All India Police Golf Tournament 2019</span>
                <span>To be held at Oxford Golf Resort, Pune</span>
                <span>(From 04<sup>th</sup> to 06<sup>th</sup> November, 2019)</span>
            </h4>
        </div>
        <div class="PrntPageHeader">
            <h4>Entry Form</h4>
        </div>
        <div class="entry_table">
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
                        <td>Name of the participating State/Organization</td>
                        <td>:</td>
                        <td><?php echo $state_cpo_dtl->inst_name; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="Print_table Table_center">
            <table class="table table-bordered">
                <thead>

                    <tr>
                        <th width="5%" rowspan="2">S.No</th>
                        <th rowspan="2">Name & Rank<br> of participating officer</th>
                        <th rowspan="2">Team/Individual</th>
                        <th rowspan="2">E-mail ID</th>
                        <th rowspan="2">Mobile No.</th>
                        <th colspan="2">Travel Plan</th>
                        <th rowspan="2"> Handicap</th>
                    </tr>
                    <tr>
                        <th>Date & Time of arrival</th>
                        <th>Date & Time of departure</th>
                    </tr>


                    <!-- <tr>
                        <th>S.No</th>
                        <th>Name & Rank<br> of participating officer</th>
                        <th>Team/Individual</th>
                        <th>E-mail ID</th>
                        <th>Mobile No.</th>
                        <th>Date & Time of arrival</th>
                        <th>Date & Time of departure</th>
                        <th>Handicap</th>
                    </tr> -->
                </thead>
                <tbody>
                    <?php  $slno=1; 
                   // echo"<pre>";
                    //print_r($entry_form);
                      foreach($entry_form as $value){ 
                       // echo $value->extra_field_data;
                        $data=json_decode($value->extra_field_data);
                        $tm=$value->player_event;
                        $prank="";
                        $event="";

                        if($tm=='team_a'){
                            $tm="Team A";
                           // $prank=ucfirst($value->player_rank);

                        }else if($tm=='team_b'){
                            $tm="Team B";
                            //$prank=ucfirst($value->player_rank);
                        }else if($tm=='individual') {
                            $tm="Individual";
                        }else{
                            $tm="-";
                        }
                        
                     
                        if($value->player_rank=='Other')
                            $prank=ucfirst($value->player_rank_text);
                        else
                            $prank=ucfirst($value->player_rank);
                       
                        if(isset($value->player_email)){
                            $email=substr($value->player_email, 0,6); 
                            if($email=='vsport'){
                                $email="-";
                            }else{
                               $email=$value->player_email; 
                            }
                        }else{
                            $email="-";
                        }
                        ?>
                    <tr><?php
                     if(isset($value->player_name2))
                        {$nm= $value->player_name2;}
                    else{ $nm=$value->player_name;} ?>
                        <td><?php echo $slno.'.'; $slno++;?></td>
                        <td><?php echo ucfirst($nm).' -<br>'.$prank ; ?></td>
                        <td><?php echo $tm; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo isset($value->player_phone) ?  $value->player_phone:'-'; ?></td>
                        <td><?php echo $value->tplan_date;?></td>
                        <td><?php echo $value->tplan_date2;?></td>
                        <td><?php if(isset($data->handicapped)){ echo $data->handicapped;}else{echo"-";} ?></td>
                  
                    </tr>
                <?php  } ?>
                    
                </tbody>
            </table>
        </div>
        <div class="crtfiedThat">
            <strong>Certificate: -</strong>
            <ul>
                <li>This is to certify that the participant nominated above has completed one year of service.</li>
                <li>The entry fee of the tournament has been paid to the Secretary, Organising Committee 23<sup>rd</sup> All India Police Golf Tournament 2019.</li>
            </ul>
        </div>
        <div class="authorized_signatory">
            <p><?php //print_r($reg_state_cpo);  ?>
                <span><?php echo ucfirst($reg_state_cpo->auth_sign_name); ?></span>
                <span><?php echo ucfirst($reg_state_cpo->auth_sign_dsgn_text); ?></span>
                <span><?php echo $state_cpo_dtl->inst_name; ?></span>
            </p>
        </div>
    </div>
</div>

<!--
Details
-->
<div class="Print_page">
    <div class="margin_bt50">
        <div class="Printheader">
            <h4>
                <span>23<sup>rd</sup> All India Police Golf Tournament 2019</span>
                <span>To be held at Oxford Golf Resort, Pune</span>
                <span>(From 04<sup>th</sup> to 06<sup>th</sup> November, 2019)</span>
            </h4>
        </div>
        <div class="PrntPageHeader">
            <h4>Details</h4>
        </div>
        <div class="entry_table">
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
                        <td>Name of the participating State/Organization</td>
                        <td>:</td>
                        <td><?php echo $state_cpo_dtl->inst_name; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="Print_table Table_center">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th rowspan="2">S.No</th>
                        <th rowspan="2">Name</th>
                        <th rowspan="2">Rank<br> of participating officer</th>
                        <th rowspan="2">Mobile No.</th>
                        <th>T-Shirt<br>size</th>
                        <th>Gloves<br>size</th>
                        <th>Food<br>Preference</th>
                        <th>Travelling alone or<br>with Spouse</th>
                    </tr>
                    <tr>
                        <th>S/M/L<br>XL/XXL</th>
                        <th>S/M<br>M-L/L</th>
                        <th>V/NV</th>
                        <th>-</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $slno=1;   foreach($player_list as $value){ 
                       // echo $value->extra_field_data;
                        $data=json_decode($value->extra_field_data);
                        $prank="";
                        if($value->player_rank=='Other')
                            $prank=isset($value->player_rank_text)?ucfirst($value->player_rank_text):'-';
                        else
                            $prank=ucfirst($value->player_rank);
                        ?>
                    <tr>
                        <td><?php echo $slno.'.'; $slno++;?></td>
                        <td><?php echo ucfirst($value->player_name); ?></td>
                        <td><?php echo $prank; ?></td>
                        <td><?php echo $value->player_phone; ?></td>
                        <td><?php echo $data->tshirtsize; ?></td>
                        <td><?php echo $data->glubssize; ?></td>
                        <td><?php echo $data->foodpreference; ?></td>
                        <td><?php if(isset($data->travel_alone_spouse)){ echo $data->travel_alone_spouse;}else{echo"-";} ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <div class="authorized_signatory">
            <p>
                <span><?php echo ucfirst($reg_state_cpo->auth_sign_name); ?></span>
                <span><?php echo ucfirst($reg_state_cpo->auth_sign_dsgn_text); ?></span>
                <span><?php echo $state_cpo_dtl->inst_name; ?></span>
            </p>
        </div>
    </div>
</div>


<!-- Travel Plan -->
<?php 
//echo "<pre>";
// print_r($player_list); ?>
<div class="Prnt-page">
    <div class="page_margin_bottom">
        <div class="Printheader">
            <h4>
                <span>23<sup>rd</sup> All India Police Golf Tournament 2019</span>
                <span>To be held at Oxford Golf Resort, Pune</span>
                <span>(From 04<sup>th</sup> to 06<sup>th</sup> November, 2019)</span>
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
                        <th width="5%" rowspan="2">S.No</th>
                        <th width="10%" rowspan="2">Name</th>
                        <th width="10%" rowspan="2">Rank</th>
                        <th width="42%" colspan="3">Arrival Details</th>
                        <th width="43%" colspan="3">Departure Details</th>
                    </tr>
                    <tr>
                        <th width="5%">Date/Time</th>
                        <th width="15%">Mode of<br>Transport</th>
                        <th width="30%">Details</th>
                        <th width="5%">Date/Time</th>
                        <th width="15%">Mode of<br>Transport</th>
                        <th width="30%">Details</th>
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
                        <td><?php echo $value->tplan_date;?></td>
                        <td><?php echo ucfirst($mot);?></td>
                        <td><?php echo ucfirst($value->tplan_dtl);?></td>
                        <td><?php echo $value->tplan_date2;?></td>
                        <td><?php echo ucfirst($mot2);?></td>
                        <td><?php echo ucfirst($value->tplan_dtl2);?></td>
                    </tr>
                    <?php 
                }
                ?>
                </tbody>
            </table>
        </div>
        <div class="authorized_signatory">
            <p>
                <span><?php echo ucfirst($reg_state_cpo->auth_sign_name); ?></span>
                <span><?php echo ucfirst($reg_state_cpo->auth_sign_dsgn_text); ?></span>
                <span><?php echo $state_cpo_dtl->inst_name; ?></span>
            </p>
        </div>
    </div>
</div>
<script>
    $(".imprimir").click(function () {
        print();
    });
</script>

</body>
</html>
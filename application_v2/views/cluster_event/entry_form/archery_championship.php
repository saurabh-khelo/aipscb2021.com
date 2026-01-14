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

    <script src="<?php echo base_url('assets/cluster_event/entry_form_archery_2019/js/jquery-2.1.1.js');?>"></script>
    <script>$path = '<?php echo base_url(); ?>';</script>
</head>
<body>
    <div class="boton_imprimir">
        <button type="button" class="imprimir">Print</button>
    </div>
    <?php
    $cpo = (array_key_exists('inst_name',$scpo_data));
    $state_name = $cpo ? $scpo_data['inst_name'] : '';
    ?>
    <!-- Entry Form -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)</span>
                    <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form</h4>
                <h4>Officials Details</h4>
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
                                <?php echo $state_name; ?>
                            </td>
                        </tr>
                        <?php $no = 2; $count_other_staff = 0; $team_manager_details = 0; $count_participate_as_player = 0;
                        foreach($member_full_details as $key => $og_details){

                            if($og_details["field_title"]=="team_manager_details" && !empty($og_details["name_of_member"])){$team_manager_details=1;}
                            if($og_details["is_other_staff"]=="1"){ $count_other_staff +=1; }
                            if(isset($participate_as_player_list[$key]) && ($participate_as_player_list[$key]["participate_as_player"]=="1")){ $count_participate_as_player +=1; }
                             ?>

                        <tr>
                            <td><?php echo $no.'. '.$og_details['member_label'];
                            $no++; ?></td>
                            <td>-</td>
                            <td>
                               <?php echo $staff_name = $og_details['name_of_member']; ?>
                              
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

    <?php if ($count_rdm>0) { ?>
    <!-- Recurve Division table fo rmen -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Recurve Division Men (Individual/Team events/Olympic-</span>
                    <span>Round/Elimination Round)</span>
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
                            <th colspan="3">Rank & Name of the Competitor for 90, 70, 50, 30 mtr.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_recurve_division_men as $srno => $player)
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
                                <td>-</td>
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
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> 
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
   

    <?php if ($count_rdw>0) { ?>
    <!-- Recurve Division table fo Wormen -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Recurve Division Women (Individual/Team events/Olympic-</span>
                    <span>Round/Elimination Round)</span>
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
                            <th colspan="3">Rank & Name of the Competitor for 70, 60, 50, 30 mtr.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_recurve_division_women as $srno2 => $player2)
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
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 2) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> 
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

    <?php if ($count_cdm>0) { ?>
    <!-- Compound Division table fo rmen -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Compound Division Men (Individual/Team events/Olympic-</span>
                    <span>Round/Elimination Round)</span>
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
                            <th colspan="3">Rank & Name of the Competitor for 50 + 50 mtr.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_compound_division_men as $srno3 => $player3)
                        {
                            if ( ! in_array($player3->player_id,$men))
                            {
                                $men[]=$player3->player_id;
                            }
                            $prank_c_d_m="";
                            if($player3->player_rank=='Other')
                                $prank_c_d_m=ucfirst($player3->player_rank_text);
                            else
                                $prank_c_d_m=ucfirst($player3->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno3.'.</td>
                                <td>'.$player3->player_name.'</td>
                                <td>'.$prank_c_d_m.'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 3) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> 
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

    <?php if ($count_cdw>0) { ?>
    <!-- Compound Division table fo Wormen -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Compound Division Women (Individual/Team events/Olympic-</span>
                    <span>Round/Elimination Round)</span>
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
                            <th colspan="3">Rank & Name of the Competitor for 50 + 50 mtr.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_compound_division_women as $srno4 => $player4)
                        {
                            if ( ! in_array($player4->player_id,$women))
                            {
                                $women[]=$player4->player_id;
                            }
                            $prank_c_d_w="";
                            if($player4->player_rank=='Other')
                                $prank_c_d_w=ucfirst($player4->player_rank_text);
                            else
                                $prank_c_d_w=ucfirst($player4->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno4.'.</td>
                                <td>'.$player4->player_name.'</td>
                                <td>'.$prank_c_d_w.'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 4) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> 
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

    <?php if ($count_irm>0) { ?>
    <!-- Indian Round Division table fo rmen -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Indian Round Division Men (Individual/Team events/Olympic-</span>
                    <span>Round/Elimination Round)</span>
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
                            <th colspan="3">Rank & Name of the Competitor for 50, 30 mtr.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_indian_round_men as $srno5 => $player5)
                        {
                            if ( ! in_array($player5->player_id,$men))
                            {
                                $men[]=$player5->player_id;
                            }
                            $prank_i_r_m="";
                            if($player5->player_rank=='Other')
                                $prank_i_r_m=ucfirst($player5->player_rank_text);
                            else
                                $prank_i_r_m=ucfirst($player5->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno5.'.</td>
                                <td>'.$player5->player_name.'</td>
                                <td>'.$prank_i_r_m.'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 5) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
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

    <?php if ($count_irw>0) { ?>
    <!-- Indian Round Division table fo Wormen -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Indian Round Division Women (Individual/Team events/Olympic-</span>
                    <span>Round/Elimination Round)</span>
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
                            <th colspan="3">Rank & Name of the Competitor for 50, 30 mtr.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_indian_round_women as $srno6 => $player6)
                        {
                            if ( ! in_array($player6->player_id,$women))
                            {
                                $women[]=$player6->player_id;
                            }
                            $prank_i_r_w="";
                            if($player6->player_rank=='Other')
                                $prank_i_r_w=ucfirst($player6->player_rank_text);
                            else
                                $prank_i_r_w=ucfirst($player6->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno6.'.</td>
                                <td>'.$player6->player_name.'</td>
                                <td>'.$prank_i_r_w.'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 6) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> 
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

    <?php if ($count_rd_mixed>0) { ?>
    <!-- Recurve Division table fo mixed -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Recurve Division : Men & Women mixed team. 70 Mtrs.</span>
                    
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>For MIXED</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3">Rank & Name of Competitior</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_recurve_division_mixed as $srno => $player)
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
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 7) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> </li>  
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

    <?php if ($count_cd_mixed>0) { ?>
    <!-- Compound Division table fo rmen -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Compound Division : Men & Women mixed team.</span>
                    
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>For MIXED </h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3">Rank & Name of Competitior</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_compound_division_mixed as $srno3 => $player3)
                        {
                            if ( ! in_array($player3->player_id,$men))
                            {
                                $men[]=$player3->player_id;
                            }
                            $prank_c_d_m="";
                            if($player3->player_rank=='Other')
                                $prank_c_d_m=ucfirst($player3->player_rank_text);
                            else
                                $prank_c_d_m=ucfirst($player3->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno3.'.</td>
                                <td>'.$player3->player_name.'</td>
                                <td>'.$prank_c_d_m.'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 8) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> </li>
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

    <?php if ($count_ir_mixed>0) { ?>
    <!-- Indian Round Division table fo rmen -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>Indian Round Division : Men & Women mixed team. for 70 Mtrs. </span>
                    
                </h4>
            </div>
            <div class="PrntPageHeader">
                <h4>For MIXED</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3">Name & Rank of Competitor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($players_indian_round_mixed as $srno5 => $player5)
                        {
                            if ( ! in_array($player5->player_id,$men))
                            {
                                $men[]=$player5->player_id;
                            }
                            $prank_i_r_m="";
                            if($player5->player_rank=='Other')
                                $prank_i_r_m=ucfirst($player5->player_rank_text);
                            else
                                $prank_i_r_m=ucfirst($player5->player_rank);
                            echo
                            '<tr>
                                <td>'.++$srno5.'.</td>
                                <td>'.$player5->player_name.'</td>
                                <td>'.$prank_i_r_m.'</td>
                                <td>-</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($certified_that_index == 9) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above are appointed as permanent basis of the Organization and completed three months service.</li>
                    <li>All competitors listed above have completed 18 years age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?> </li>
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
                    <span> to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)</span>
                    <span><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?></span>
                </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Nominal Roll of Officials</h4>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="7">
                                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                            </th>
                        </tr>
                        <tr>
                            <th rowspan="4">
                                <div class="verticalText">S.No.</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">Team Manager</div>
                            </th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Archery</th>
                            <th rowspan="4">
                                <div class="verticalText">Other Staff</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">Total</div>
                            </th>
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
                             <td><?php echo $ca = $team_manager_details; ?></td>
                           
                           <td><?php echo $total_m_f =  (isset($coach_count_details['archery']['male'])=='1' ? 1 : 0) + (isset($coach_count_details['archery']['female'])=='1' ? 1 : 0); ?></td>
                            <td><?php echo (isset($coach_count_details['archery']['male'])=='1' ? 1 : 0);  ?></td>
                            <td><?php echo (isset($coach_count_details['archery']['female'])=='1' ? 1 : 0);  ?></td>

                           <td><?php echo $count_other_staff; ?></td>
                           <td><?php echo $total_other_staff = $team_manager_details + $total_m_f  + $count_other_staff; ?></td>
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
                        <tr>
                            <td>1.</td>
                            <td>Archery (Men)</td>
                            <td><?php echo $nominal_roll_rankwise['men']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['INSP']+$nominal_roll_rankwise['men']['SI']+$nominal_roll_rankwise['men']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['men']['Head Constable'] + $nominal_roll_rankwise['men']['Constable']+ $nominal_roll_rankwise['men']['Class IV'] + $nominal_roll_rankwise['men']['Subedar'] + $nominal_roll_rankwise['men']['Major'] + $nominal_roll_rankwise['men']['Other']; ?></td> 
                            <td><?php echo $nominal_roll_rankwise['men']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>2.</td>
                            <td>Archery (Women)</td>
                            <td><?php echo $nominal_roll_rankwise['women']['GO']; ?></td>
                            <td><?php echo ($nominal_roll_rankwise['women']['INSP']+$nominal_roll_rankwise['women']['SI']+$nominal_roll_rankwise['women']['ASI']); ?></td>
                            <td><?php echo $nominal_roll_rankwise['women']['Head Constable'] + $nominal_roll_rankwise['women']['Constable']+ $nominal_roll_rankwise['women']['Class IV'] + $nominal_roll_rankwise['women']['Subedar'] + $nominal_roll_rankwise['women']['Major'] + $nominal_roll_rankwise['women']['Other']; ?></td>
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

    <!-- Composition of Party -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)</span>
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
                            <td><?php echo ($nominal_roll_rankwise['men']['GO']+$nominal_roll_rankwise['women']['GO']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['INSP']+$nominal_roll_rankwise['women']['INSP']) + ($nominal_roll_rankwise['men']['SI']+$nominal_roll_rankwise['women']['SI']) + ($nominal_roll_rankwise['men']['ASI']+$nominal_roll_rankwise['women']['ASI']); ?></td>
                            <td><?php echo ($nominal_roll_rankwise['men']['Head Constable']+$nominal_roll_rankwise['women']['Head Constable'])+ ($nominal_roll_rankwise['men']['Constable']) + ($nominal_roll_rankwise['women']['Constable'])+ ($nominal_roll_rankwise['men']['Class IV']+$nominal_roll_rankwise['women']['Class IV'])+ ($nominal_roll_rankwise['men']['Subedar']+$nominal_roll_rankwise['women']['Subedar'])+ ($nominal_roll_rankwise['men']['Major']+$nominal_roll_rankwise['women']['Major'])+ ($nominal_roll_rankwise['men']['Other']+$nominal_roll_rankwise['women']['Other'] + $total_other_staff) - ($count_participate_as_player); ?></td>

                            <td><?php echo ($nominal_roll_rankwise['men']['Total']+$nominal_roll_rankwise['women']['Total'] + $total_other_staff) - ($count_participate_as_player); ?></td>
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
                    <span><?= isset($event_full_name)?$event_full_name:'Entry Form';?></span>
                    <span> to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)</span>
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

    <script>
        $(".imprimir").click(function () {
            print();
        });
    </script>
</body>
</html>
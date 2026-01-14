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

   <!-- Entry Form (Rifle_men) -->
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
                <h4>RIFLE</h4>
                <h4>Entry Form(Men)</h4>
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
                        if ($count_rifle > 0)
                        {
                            $i=0;
                            foreach ($rifle_ref_data as $sw_ref_k => $sw_ref_v)
                            {
                                if (array_key_exists($sw_ref_k,$bulk_players_rifle))
                                {
                                    foreach ($bulk_players_rifle[$sw_ref_k]['data'] as $srno1 => $player1)
                                    {

                                        $prank_k_m="";
                                        if($player1->player_rank=='Other')
                                            $prank_k_m=ucfirst($player1->player_rank_text);
                                        else
                                            $prank_k_m=ucfirst($player1->player_rank);
                                        if ($srno1 == 0)
                                        {
                                            echo '<tr class="elder">';
                                            echo '<td rowspan="'.($bulk_players_rifle[$sw_ref_k]['count']).'">'.(++$i).'.</td>';
                                            echo '<td rowspan="'.($bulk_players_rifle[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($prank_k_m).'</td>';
                                            echo '<td>'.($player1->player_name).'</td>';
                                            echo '<td rowspan="'.($bulk_players_rifle[$sw_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($prank_k_m).'</td>';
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
            <?php if ($count_rifle > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All the competitors listed above have put in more than 03 months service in the police Department. </li>
                    <li>All competitors listed above have completed 18 years of age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?></li>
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

    <!-- Entry Form (rifle_women) -->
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
                <h4>RIFLE</h4>
                <h4>Entry Form(Women)</h4>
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
                        if ($count_rifle_wm > 0)
                        {
                            $i=0;
                            foreach ($rifle_ref_data_wm as $sw_ref_k => $sw_ref_v)
                            {
                                if (array_key_exists($sw_ref_k,$bulk_players_rifle_wm))
                                {
                                    foreach ($bulk_players_rifle_wm[$sw_ref_k]['data'] as $srno1 => $player1)
                                    {
                                        $prank_k_w="";
                                        if($player1->player_rank=='Other')
                                            $prank_k_w=ucfirst($player1->player_rank_text);
                                        else
                                            $prank_k_w=ucfirst($player1->player_rank);
                                        if ($srno1 == 0)
                                        {
                                            echo '<tr class="elder">';
                                            echo '<td rowspan="'.($bulk_players_rifle_wm[$sw_ref_k]['count']).'">'.(++$i).'.</td>';
                                            echo '<td rowspan="'.($bulk_players_rifle_wm[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($prank_k_w).'</td>';
                                            echo '<td>'.($player1->player_name).'</td>';
                                            echo '<td rowspan="'.($bulk_players_rifle_wm[$sw_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($prank_k_w).'</td>';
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
            <?php if ($count_rifle_wm > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All the competitors listed above have put in more than 03 months service in the police Department. </li>
                    <li>All competitors listed above have completed 18 years of age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?></li>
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
    <!-- Entry Form (revolver_men) -->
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
                <h4>REVOLVER/PISTOL</h4>
                <h4>Entry Form(Men)</h4>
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
                        if ($count_revolver > 0)
                        {
                            $j=0;
                            foreach ($revolver_ref_data as $dv_ref_k => $dv_ref_v)
                            {
                                if (array_key_exists($dv_ref_k,$bulk_players_revolver))
                                {
                                    foreach ($bulk_players_revolver[$dv_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $prank_c_m="";
                                        if($player2->player_rank=='Other')
                                            $prank_c_m=ucfirst($player2->player_rank_text);
                                        else
                                            $prank_c_m=ucfirst($player2->player_rank);
                                        if ($srno2 == 0)
                                        {
                                            echo '<tr class="elder">';
                                            echo '<td rowspan="'.($bulk_players_revolver[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                            echo '<td rowspan="'.($bulk_players_revolver[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_c_m).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';
                                            echo '<td rowspan="'.($bulk_players_revolver[$dv_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_c_m).'</td>';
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
            <?php if ($count_revolver > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                   <li>All the competitors listed above have put in more than 03 months service in the police Department. </li>
                   <li>All competitors listed above have completed 18 years of age.</li>
                    <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?></li>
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

    <!-- Entry Form (revolver_women) -->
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
                <h4>REVOLVER/PISTOL</h4>
                <h4>Entry Form(Women)</h4>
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
                        if ($count_revolver_wm > 0)
                        {
                            $j=0;
                            foreach ($revolver_ref_data_wm as $dv_ref_k => $dv_ref_v)
                            {
                                if (array_key_exists($dv_ref_k,$bulk_players_revolver_wm))
                                {
                                    foreach ($bulk_players_revolver_wm[$dv_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $prank_c_w="";
                                        if($player2->player_rank=='Other')
                                            $prank_c_w=ucfirst($player2->player_rank_text);
                                        else
                                            $prank_c_w=ucfirst($player2->player_rank);
                                        if ($srno2 == 0)
                                        {
                                            echo '<tr class="elder">';
                                            echo '<td rowspan="'.($bulk_players_revolver_wm[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                            echo '<td rowspan="'.($bulk_players_revolver_wm[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_c_w).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';
                                            echo '<td rowspan="'.($bulk_players_revolver_wm[$dv_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_c_w).'</td>';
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
            <?php if ($count_revolver_wm > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                  <li>All the competitors listed above have put in more than 03 months service in the police Department. </li>
                  <li>All competitors listed above have completed 18 years of age.</li>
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

    <!-- Entry Form (carbine_men) -->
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
                <h4>CARBINE/STENGUN</h4>
                <h4>Entry Form(Men)</h4>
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
                        if ($count_carbine > 0)
                        {
                            $j=0;
                            foreach ($carbine_ref_data as $dv_ref_k => $dv_ref_v)
                            {
                                if (array_key_exists($dv_ref_k,$bulk_players_carbine))
                                {
                                    foreach ($bulk_players_carbine[$dv_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $prank_r_m="";
                                        if($player2->player_rank=='Other')
                                            $prank_r_m=ucfirst($player2->player_rank_text);
                                        else
                                            $prank_r_m=ucfirst($player2->player_rank);
                                        if ($srno2 == 0)
                                        {
                                            echo '<tr class="elder">';
                                            echo '<td rowspan="'.($bulk_players_carbine[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                            echo '<td rowspan="'.($bulk_players_carbine[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_r_m).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';
                                            echo '<td rowspan="'.($bulk_players_carbine[$dv_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_r_m).'</td>';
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
            <?php if ($count_carbine > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                  <li>All the competitors listed above have put in more than 03 months service in the police Department. </li>
                  <li>All competitors listed above have completed 18 years of age.</li>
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

    <!-- Entry Form (carbine_women) -->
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
                <h4>CARBINE/STENGUN</h4>
                <h4>Entry Form(Women)</h4>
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
                        if ($count_carbine_wm > 0)
                        {
                            $j=0;
                            foreach ($carbine_ref_data_wm as $dv_ref_k => $dv_ref_v)
                            {
                                if (array_key_exists($dv_ref_k,$bulk_players_carbine_wm))
                                {
                                    foreach ($bulk_players_carbine_wm[$dv_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $prank_r_w="";
                                        if($player2->player_rank=='Other')
                                            $prank_r_w=ucfirst($player2->player_rank_text);
                                        else
                                            $prank_r_w=ucfirst($player2->player_rank);
                                        if ($srno2 == 0)
                                        {
                                            echo '<tr class="elder">';
                                            echo '<td rowspan="'.($bulk_players_carbine_wm[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                            echo '<td rowspan="'.($bulk_players_carbine_wm[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_r_w).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';
                                            echo '<td rowspan="'.($bulk_players_carbine_wm[$dv_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_r_w).'</td>';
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
            <?php if ($count_carbine_wm > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                   <li>All the competitors listed above have put in more than 03 months service in the police Department. </li>
                   <li>All competitors listed above have completed 18 years of age.</li>
                   <li>The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?></li>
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
                            <th colspan="3" style="height:65px;vertical-align:top;">Shooting Aipdm</th>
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
                           
                           <td><?php echo $total_m_f =  (isset($coach_count_details['pistol_shooting']['male'])=='1' ? 1 : 0) + (isset($coach_count_details['pistol_shooting']['female'])=='1' ? 1 : 0); ?></td>
                            <td><?php echo (isset($coach_count_details['pistol_shooting']['male'])=='1' ? 1 : 0);  ?></td>
                            <td><?php echo (isset($coach_count_details['pistol_shooting']['female'])=='1' ? 1 : 0);  ?></td>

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
    <!-- Nominal Roll -->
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
                <h4>Nominal Roll Rank Wise (Players)</h4>
            </div>
            <?php 
                if(isset($player_data) && isset($player_data['extra_field_data']) ){
                $data=json_decode($player_data['extra_field_data']);
                }

            //echo "<pre>"; print_r($nominal_roll); ?>
            <div class="travelTable">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>F/No.</th>
                            <th>Rank</th>
                           
                            <th>Name</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $z=0;
                        if(!empty($nominal_roll)){

                            foreach ($nominal_roll as $entity)
                            {
                                
                               
                            
                                echo '<tr>';
                                    echo '<td>'.(++$z).'.</td>';
                                   
                                    if(isset($entity[2])){
                                            echo '<td>'.$entity[2].'</td>';
                                    } else{
                                            echo '<td>-</td>';
                                        }                               
                                   

                                   
                                    echo '<td>'.($entity[0]).'</td>';
                                   
                                    echo '<td>'.($entity[1]).'</td>';
                                    echo '<td></td>';
                                echo '</tr>';
                            }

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
                        <td><?php echo ($party_composition['men']['other_rank']+$party_composition['women']['other_rank'] + $total_other_staff) - ($count_participate_as_player); ?></td>
                        <td><?php echo ($party_composition['men']['Total']+$party_composition['women']['Total'] + $total_other_staff) - ($count_participate_as_player); ?></td>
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
  <!-- Travel Plan -->
  <?php if (count($travel_plan)>0) { ?>
 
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
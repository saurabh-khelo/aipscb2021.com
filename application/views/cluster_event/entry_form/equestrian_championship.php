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

    <!-- Entry Form For One Day Event -->
    <div class="Prnt-page">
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
                    <h4>Entry Form (One Day Event)</h4>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($count_players_all_one_day_event > 0)
                        {
                            foreach ($bulk_players_all_one_day_event as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['one_day_event'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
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
    </div>

    <!-- Entry Form For Dressage -->
    <div class="Prnt-page">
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
                    <h4>Entry Form (Dressage)</h4>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($count_players_all_dressage > 0)
                        {
                            foreach ($bulk_players_all_dressage as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['dressage'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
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
    </div>

    <!-- Entry Form For Show Jumping -->
    <div class="Prnt-page">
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
                    <h4>Entry Form (Show Jumping)</h4>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($count_players_all_show_jumping > 0)
                        {
                            foreach ($bulk_players_all_show_jumping as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['show_jumping'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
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
    </div>

    <!-- Entry Form For Tent Pegging -->
    <div class="Prnt-page">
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
                    <h4>Entry Form (Tent Pegging)</h4>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($count_players_all_tent_pegging > 0)
                        {
                            foreach ($bulk_players_all_tent_pegging as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['tent_pegging'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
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
    </div>

    <!-- Entry Form For Mounted Police Duty Meet -->
    <div class="Prnt-page">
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
                    <h4>Entry Form (Mounted Police Duty Meet)</h4>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($count_players_all_mounted_police_duty_meet > 0)
                        {
                            foreach ($bulk_players_all_mounted_police_duty_meet as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['mounted_police_duty_meet'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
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
    </div>

        <!-- Entry Form For Hacks -->
    <div class="Prnt-page">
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
                    <h4>Entry Form (Hacks)</h4>
                </div>
                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Rank</th>
                                <th>Name of Participant</th>
                                <th>Events</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($count_players_all_hacks > 0)
                        {
                            foreach ($bulk_players_all_hacks as $SrNo => $player)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$SrNo;echo '</td>';
                                echo '<td>';echo ($player->player_rank!='Other'?$player->player_rank:$player->player_rank_text);echo '</td>';
                                echo '<td>';echo $player->player_name;echo '</td>';
                                echo '<td>';echo $sub_categories['hacks'][$player->player_id];echo '</td>';
                                echo '<td>';echo $gender_ary[$player->player_gender];echo '</td>';
                                echo '</tr>';
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="5">No Participants Registered</td></tr>';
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
    </div>

    <!-- Entry for Horse Competition -->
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
                    <span>Entry Form for Horses</span>
                </h4>
            </div>

            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <thead>
                        <tr>
                            <th width="5%">S.No</th>
                            <th width="10%">Name of the Horse</th>
                            <th width="5%">Sex</th>
                            <th width="10%">Date of Birth</th>
                            <th width="10%">Breed</th>
                            <th width="10%">Color &amp; Marking</th>
                            <th width="15%">Horse ID</th>
                            <th width="10%">Horse&nbsp;Handler <br> Name&nbsp;&&nbsp;Rank</th>
                            <!-- <th width="10%">Events Participated</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (count($entry_of_horses) > 0)
                        {
                            foreach ($entry_of_horses as $SrNo => $horse)
                            {
                                ?>
                                <tr>
                                    <td><?php echo ++$SrNo; ?></td>
                                    <td><?php echo $horse->horse_name; ?></td>
                                    <td><?php echo $gender_ary[$horse->horse_gender]; ?></td>
                                    <td><?php echo ($horse->horse_dob)? date('d M, Y',strtotime($horse->horse_dob)):''; ?></td>
                                    <td><?php echo $horse->horse_breed; ?></td>
                                    <td><?php echo $horse->horse_color.'<br>'.$horse->horse_mark; ?></td>
                                    <td>
                                        <?php
                                        echo $horse->horse_rc_no;
                                        /*if (isset($horse->horse_dt_kennel)) {
                                            echo '<br>'.$horse->horse_dt_kennel;
                                        }
                                        if (isset($horse->horse_pageno_kennel)) {
                                            echo '<br>Page No. '.$horse->horse_pageno_kennel;
                                        }*/
                                        /*if (isset($horse->horse_import_country)) {
                                            echo '<br>'.$horse->horse_import_country;
                                        }*/
                                        ?>
                                    </td>
                                    <!-- <td><?php //echo $horse->dob_pedgr_posn; ?></td> -->
                                    <td>
                                        <?php
                                        $horse_hndlr = '';

                                        if (isset($horse->horse_hndlr_name)) {
                                            $horse_hndlr .= $horse->horse_hndlr_name;

                                            if (isset($horse->horse_hndlr_rank)) {
                                                $horse_hndlr .= '('.$horse->horse_hndlr_rank.')';
                                            }
                                        } else {
                                            if (isset($horse->horse_hndlr_rank)) {
                                                $horse_hndlr .= $horse->horse_hndlr_rank;
                                            }
                                        }

                                        $horse_hndlr2 = '';

                                        if (isset($horse->horse_hndlr_name2)) {
                                            if ($horse_hndlr == '') {
                                                $horse_hndlr2 .= $horse->horse_hndlr_name2;
                                            } else {
                                                $horse_hndlr2 .= '<br>'.$horse->horse_hndlr_name2;
                                            }

                                            if (isset($horse->horse_hndlr_rank2)) {
                                                $horse_hndlr2 .= '('.$horse->horse_hndlr_rank2.')';
                                            }
                                        } else {
                                            if (isset($horse->horse_hndlr_rank2)) {
                                                $horse_hndlr2 .= '<br>'.$horse->horse_hndlr_rank2;
                                            }
                                        }

                                        echo $horse_hndlr.$horse_hndlr2;
                                        ?>
                                    </td>
                                    <!-- <td><?php //echo $horse_events[$horse->squad_id]; ?></td> -->
                                </tr> 
                                <?php
                            }
                        }
                        else
                        {
                            echo '<tr><td colspan="10">No Entries Registered</td></tr>';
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

    <!-- List of Assistant(s) -->
    <?php
    if ($no_of_assistant > 0)
    {
        ?>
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
                        <span>List of Assistants</span>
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
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($assistants as $srno => $assistant)
                            {
                                echo '<tr>';
                                echo '<td>';echo ++$srno;echo '</td>';
                                echo '<td>';echo $assistant['rank'];echo '</td>';
                                echo '<td>';echo $assistant['name'];echo '</td>';
                                echo '<td>';echo $assistant['gender']==1?'Male':'Female';echo '</td>';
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

    <!-- List of Officials/Staff -->
    <?php
    if ($no_of_ofcl_staff > 0)
    {
        ?>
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

    <!-- Travel Plan -->
    <?php
    if (count($travel_plan) > 0)
    {
        ?>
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
                    <h4>Travel Plan</h4>
                </div>
                <div class="travelTable">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="5%" rowspan="2">S.No</th>
                                <th width="10%" rowspan="2">Name & Rank</th>
                                <th width="42%" colspan="3">Arrival Details</th>
                                <th width="43%" colspan="3">Departure Details</th>
                            </tr>
                            <tr>
                                <th width="5%">Date/Time</th>
                                <th width="15%">Mode of Transport</th>
                                <th width="30%">Details</th>
                                <th width="5%">Date/Time</th>
                                <th width="15%">Mode of Transport</th>
                                <th width="30%">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($travel_plan as $tp_slno => $tplan)
                            {
                                $t1 = strtotime($tplan->tplan_date);
                                $t2 = strtotime($tplan->tplan_date2);

                                echo '<tr>';
                                echo '<td>'; echo (++$tp_slno); echo '</td>';
                                echo '<td>';
                                echo (is_null($tplan->player_id2) ? $tplan->player_name : $tplan->player_name2);
                                echo '<br>(' . ($tplan->player_rank!='Other' ? $tplan->player_rank : $tplan->player_rank_text) . ')';
                                echo '</td>';
                                echo '<td>'; echo ($t1 ? date('d M, Y',$t1) : ''); echo '</td>';
                                echo '<td>'; echo (array_key_exists($tplan->tplan_mot,$tplan_mot) ? $tplan_mot[$tplan->tplan_mot] : ''); echo '</td>';
                                echo '<td>'; echo (nl2br($tplan->tplan_dtl)); echo '</td>';
                                echo '<td>'; echo ($t2 ? date('d M, Y',$t2) : ''); echo '</td>';
                                echo '<td>'; echo (array_key_exists($tplan->tplan_mot2,$tplan_mot) ? $tplan_mot[$tplan->tplan_mot2] : ''); echo '</td>';
                                echo '<td>'; echo (nl2br($tplan->tplan_dtl2)); echo '</td>';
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

    <!-- Covid Declaration -->
    <?php
    if (count($travel_plan) > 0 && $covid_declaration=="yes")
    {
        ?>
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
                    <h4>Covid Declaration</h4>
                </div>
                <div class="travelTable">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="5%" rowspan="2">S.No</th>
                                <th width="10%" rowspan="2">Name & Rank</th>
                                <th width="25%" rowspan="2">Have you visited or returned from overseas in the last 14 days?</th>
                                <th width="15%" rowspan="2">Please indicate your return date, if you have</th>
                                <th width="25%" rowspan="2">Have you been in contact with anyone who has been overseas returned in the past 14 days?</th>
                                <th width="20%" rowspan="2">If yes, Please indicate the date of return </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                            foreach ($travel_plan as $tp_slno => $tplan)
                            {   
                                if(!empty($tplan->covid_declaration_data)){

                                    $covid_data = json_decode($tplan->covid_declaration_data);

                                    $visited_or_returned = $covid_data->visited_or_returned;
                                    $return_date = $covid_data->return_date ? date('j/n/Y',strtotime($covid_data->return_date)) : '';
                                    $contact_with_anyone = $covid_data->contact_with_anyone;
                                    $date_of_contact_with_anyone = $covid_data->date_of_contact_with_anyone ? date('j/n/Y',strtotime($covid_data->date_of_contact_with_anyone)) : '';
                                    $accurate_and_complete_date = $covid_data->accurate_and_complete_date ? date('j/n/Y',strtotime($covid_data->accurate_and_complete_date)) : '';
                                    $signature = $covid_data->signature;
                                } else{

                                    $visited_or_returned = '';
                                    $return_date = '';
                                    $contact_with_anyone = '';
                                    $date_of_contact_with_anyone = '';
                                    $accurate_and_complete_date = '';
                                    $signature = '';

                                }

                                echo '<tr>';
                                echo '<td>'; echo (++$tp_slno); echo '</td>';
                                echo '<td>';
                                echo (is_null($tplan->player_id2) ? $tplan->player_name : $tplan->player_name2);
                                echo '<br>(' . ($tplan->player_rank!='Other' ? $tplan->player_rank : $tplan->player_rank_text) . ')';
                                echo '</td>';

                                echo '<td>'; echo ($visited_or_returned) ? ucfirst($visited_or_returned) : ''; echo '</td>';
                                echo '<td>'; echo ($return_date) ? $return_date : '';echo '</td>'; 
                                echo '<td>'; echo ($contact_with_anyone) ? ucfirst($contact_with_anyone) : ''; echo '</td>';
                                echo '<td>'; echo ($date_of_contact_with_anyone) ? $date_of_contact_with_anyone : '';echo '</td>';   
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
</body>
</html>
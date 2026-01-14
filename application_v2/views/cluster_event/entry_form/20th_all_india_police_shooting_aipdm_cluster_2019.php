<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>20th All India Police Duty Meet Shooting Competition-2019</title>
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

    <!-- Entry Form (Rifle_men) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                    <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                    <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>RIFLE</h4>
                <h4>Entry Form(Men)</h4>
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
                            <td>1. Discipline of the Games</td>
                            <td>-</td>
                            <td>Rifle</td>
                        </tr>
                        <tr>
                            <td>2. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>                        
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $team_manager_details_mobile; ?></td>
                        </tr>                        
                        <tr>
                            <td>5. Name of the Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details_mobile; ?></td>
                        </tr>
                                            
                    </tbody>
                </table>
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
                    <li>All the competitors listed above have completed more than three months service in this department.</li>
                    <li>All competitors listed above have completed 18 years of age.</li>
                    <li>
                        The entry fee for the above  Competition has been paid to the Organising Secretary, 
                        20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                    </li>
                    <li>All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.</li>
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
                    <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                    <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                    <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>RIFLE</h4>
                <h4>Entry Form(Women)</h4>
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
                            <td>1. Discipline of the Games</td>
                            <td>-</td>
                            <td>Rifle</td>
                        </tr>
                        <tr>
                            <td>2. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>                        
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $team_manager_details_mobile; ?></td>
                        </tr>                        
                        <tr>
                            <td>5. Name of the Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details_mobile; ?></td>
                        </tr>

                    </tbody>
                </table>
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
                <li>All the competitors listed above have completed more than three months service in this department.</li>
                <li>All competitors listed above have completed 18 years of age.</li>
                <li>
                    The entry fee for the above  Competition has been paid to the Organising Secretary, 
                    20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                </li>
                <li>All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.</li>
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
                   <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                   <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                   <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
               </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>REVOLVER/PISTOL</h4>
                <h4>Entry Form(Men)</h4>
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
                           <td>1. Discipline of the Games</td>
                           <td>-</td>
                           <td>Revolver/Pistol</td>
                       </tr>
                       <tr>
                           <td>2. Name of the State/CPO/UT</td>
                           <td>-</td>
                           <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                       </tr>                       
                       <tr>
                          <td>3. Name of the Team Manager</td>
                          <td>-</td>
                          <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                      </tr>
                      <tr>
                          <td>4. Mobile No. of the Team Manager</td>
                          <td>-</td>
                          <td><?php echo $team_manager_details_mobile; ?></td>
                      </tr>                        
                      <tr>
                          <td>5. Name of the Captain</td>
                          <td>-</td>
                          <td><?php echo $team_captain_details; ?></td>
                      </tr>
                      <tr>
                          <td>6. Mobile No. of the Team Captain</td>
                          <td>-</td>
                          <td><?php echo $team_captain_details_mobile; ?></td>
                      </tr>
                                         
                   </tbody>
                </table>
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
                   <li>All the competitors listed above have completed more than three months service in this department.</li>
                   <li>All competitors listed above have completed 18 years of age.</li>
                   <li>
                       The entry fee for the above  Competition has been paid to the Organising Secretary, 
                       20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                   </li>
                   <li>All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.</li>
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
                    <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                    <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                    <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>REVOLVER/PISTOL</h4>
                <h4>Entry Form(Women)</h4>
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
                            <td>1. Discipline of the Games</td>
                            <td>-</td>
                            <td>Revolver/Pistol</td>
                        </tr>
                        <tr>
                            <td>2. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $team_manager_details_mobile; ?></td>
                        </tr>                        
                        <tr>
                            <td>5. Name of the Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details_mobile; ?></td>
                        </tr>
                                            
                    </tbody>
                </table>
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
                    <li>All the competitors listed above have completed more than three months service in this department.</li>
                    <li>All competitors listed above have completed 18 years of age.</li>
                    <li>
                        The entry fee for the above  Competition has been paid to the Organising Secretary, 
                        20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                    </li>
                    <li>All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.</li>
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
                    <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                    <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                    <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>CARBINE/STENGUN</h4>
                <h4>Entry Form(Men)</h4>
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
                            <td>1. Discipline of the Games</td>
                            <td>-</td>
                            <td>Carbine/Stengun</td>
                        </tr>
                        <tr>
                            <td>2. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $team_manager_details_mobile; ?></td>
                        </tr>                        
                        <tr>
                            <td>5. Name of the Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details_mobile; ?></td>
                        </tr>
                                            
                    </tbody>
                </table>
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
                   <li>All the competitors listed above have completed more than three months service in this department.</li>
                   <li>All competitors listed above have completed 18 years of age.</li>
                   <li>
                       The entry fee for the above  Competition has been paid to the Organising Secretary, 
                       20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                   </li>
                   <li>All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.</li>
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
                   <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                   <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                   <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
               </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>CARBINE/STENGUN</h4>
                <h4>Entry Form(Women)</h4>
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
                            <td>1. Discipline of the Games</td>
                            <td>-</td>
                            <td>Carbine/Stengun</td>
                        </tr>
                        <tr>
                            <td>2. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                        </tr>
                        <tr>
                            <td>4. Mobile No. of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $team_manager_details_mobile; ?></td>
                        </tr>                        
                        <tr>
                            <td>5. Name of the Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
                        </tr>
                        <tr>
                            <td>6. Mobile No. of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details_mobile; ?></td>
                        </tr>

                    </tbody>
                </table>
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
                   <li>All the competitors listed above have completed more than three months service in this department.</li>
                   <li>All competitors listed above have completed 18 years of age.</li>
                   <li>
                       The entry fee for the above  Competition has been paid to the Organising Secretary, 
                       20<sup>th</sup> All India Police Duty Meet Shooting Competition-2019
                   </li>
                   <li>All participants will be authorised by <?php echo $scpo_signature_dsgn; ?> of respective Organizations.</li>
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

    <!-- Composition of Party -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                    <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                    <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Composition of Party</h4>
            </div>
            <div class="travelTable">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>GO</th>
                            <th>INSP</th>
                            <th>SI</th>
                            <th>ASI</th>
                            <th>Head <br> Constable</th>
                            <th>Constable</th>
                            <th>Class IV</th>
                            <th>Other</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Rifle</td>
                            <td><?php echo $composition_of_party['rifle']['GO']; ?></td>
                            <td><?php echo $composition_of_party['rifle']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['rifle']['SI']; ?></td>
                            <td><?php echo $composition_of_party['rifle']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['rifle']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['rifle']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['rifle']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['rifle']['Other']; ?></td>
                            <td><?php echo $composition_of_party['rifle']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>Revolver/Pistol</td>
                            <td><?php echo $composition_of_party['revolver']['GO']; ?></td>
                            <td><?php echo $composition_of_party['revolver']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['revolver']['SI']; ?></td>
                            <td><?php echo $composition_of_party['revolver']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['revolver']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['revolver']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['revolver']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['revolver']['Other']; ?></td>
                            <td><?php echo $composition_of_party['revolver']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>Carbine/Stengun</td>
                            <td><?php echo $composition_of_party['carbine']['GO']; ?></td>
                            <td><?php echo $composition_of_party['carbine']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['carbine']['SI']; ?></td>
                            <td><?php echo $composition_of_party['carbine']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['carbine']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['carbine']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['carbine']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['carbine']['Other']; ?></td>
                            <td><?php echo $composition_of_party['carbine']['Total']; ?></td>
                        </tr>
                      
                        <tr>
                            <td>Other Officers</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td><?php echo $composition_of_party['grand_total']['GO']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['SI']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['Other']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['Total']; ?></td>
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
                    <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                    <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                    <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Nominal Roll</h4>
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
                        foreach ($nominal_roll as $entity)
                        {
                            
                           
                        
                            echo '<tr>';
                                echo '<td>'.(++$z).'.</td>';
                               
                                if(isset($entity[2])){ 
                                    $data=json_decode($entity[2]);
                                    if(isset($data->fno)){
                                        echo '<td>'.$data->fno.'</td>';
                                    }else{
                                        echo '<td>-</td>';
                                    }

                                }else{
                                    echo '<td>-</td>';
                                }                                 
                               

                               
                                echo '<td>'.($entity[0]).'</td>';
                               
                                echo '<td>'.($entity[1]).'</td>';
                                echo '<td></td>';
                            echo '</tr>';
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


    <!-- Travel Plan -->
  <?php if (count($travel_plan)>0) { ?>
 
  <div class="Prnt-trvlPlan">
         <div class="travelPlan">
             <div class="PrntPageHeader">
                 <h4>Travel Plan</h4>
             </div>
             <div class="Printheader">
               <h4>
                   <span>20<sup>TH</sup> ALL INDIA POLICE Duty Meet SHOOTING Competition-2019</span>
                   <span>Scheduled to be held at B.M.P-02 Campus,Rohtas</span>
                   <span>w.e.f 10<sup>TH</sup> - 15<sup>TH</sup> February-2020</span>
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
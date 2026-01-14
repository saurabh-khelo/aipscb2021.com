<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>68th All India Police Aquatic & Cross Country Championship-2019</title>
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

    <!-- Entry Form (Swimming- Male) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2019</span>
                    <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form For Men</h4>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Swimming</td>
                        </tr>
                        <tr>
                            <td>3. Name of the Team Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                        </tr>                        
                        <tr>
                            <td>4. Name of the Team Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
                        </tr>
                        <tr>
                            <td>5. Name of the Coach</td>
                            <td>-</td>
                            <td><?php echo $swimming_coach_details; ?></td>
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
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($count_sw_m > 0)
                        {
                            $i=0;
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;
                          
                            foreach ($swimming_ref_data_m as $sw_ref_k => $sw_ref_v)
                            {
                                $count++;                              
                                $start=strpos($sw_ref_k,"reserve");

                                $reserveFlag=substr($sw_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                }  
                                if (array_key_exists($sw_ref_k,$bulk_players_sw_m))
                                {
                                    foreach ($bulk_players_sw_m[$sw_ref_k]['data'] as $srno1 => $player1)
                                    {
                                        if ($srno1 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                             echo '<td rowspan="'.($bulk_players_sw_m[$sw_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                              echo '<td rowspan="'.($bulk_players_sw_m[$sw_ref_k]['count']).'">'.(++$i).'.</td>';  
                                            }
                                          
                                            echo '<td rowspan="'.($bulk_players_sw_m[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($player1->player_rank).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player1->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player1->player_name).'</td>';
                                            } 
                                           
                                            echo '<td rowspan="'.($bulk_players_sw_m[$sw_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($player1->player_rank).'</td>';
                                            echo '<td>'.($player1->player_name).'</td>';
                                            echo '</tr>';
                                        }
                                    }
                                }
                                else
                                {
                                    if($count<21){
                                        echo '<tr>';
                                        echo '<td>'.(++$i).'.</td>';
                                        echo '<td>'.($sw_ref_v).'</td>';
                                        echo '<td colspan="3"></td>';
                                        echo '<td></td>';
                                        echo '</tr>';
                                    }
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
            <?php if ($count_sw_m > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department/CAPF.</li>
                    
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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
    <!-- Entry Form (Swimming- FeMale) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                 <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                 <span>CHAMPIONSHIP-2019</span>
                 <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
             </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form Women</h4>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Swimming</td>
                        </tr>
                        <tr>
                         <td>3. Name of the Team Manager</td>
                         <td>-</td>
                         <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                     </tr>                        
                     <tr>
                         <td>4. Name of the Team Captain</td>
                         <td>-</td>
                         <td><?php echo $team_captain_details; ?></td>
                     </tr>
                     <tr>
                         <td>5. Name of the Coach</td>
                         <td>-</td>
                         <td><?php echo $swimming_coach_details_women; ?></td>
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
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($count_sw_f > 0)
                        {
                            $i=0;
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;

                            foreach ($swimming_ref_data_f as $sw_ref_k => $sw_ref_v)
                            {
                                $count++;                              
                                $start=strpos($sw_ref_k,"reserve");
                                $reserveFlag=substr($sw_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                } 
                                if (array_key_exists($sw_ref_k,$bulk_players_sw_f))
                                {
                                    foreach ($bulk_players_sw_f[$sw_ref_k]['data'] as $srno1 => $player1)
                                    {
                                        if ($srno1 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';

                                            if($reserveFlag=='reserve'){
                                             echo '<td rowspan="'.($bulk_players_sw_f[$sw_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                              echo '<td rowspan="'.($bulk_players_sw_f[$sw_ref_k]['count']).'">'.(++$i).'.</td>';  
                                            }

                                       
                                            echo '<td rowspan="'.($bulk_players_sw_f[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($player1->player_rank).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player1->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player1->player_name).'</td>';
                                            }

                                           
                                            echo '<td rowspan="'.($bulk_players_sw_f[$sw_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($player1->player_rank).'</td>';
                                            echo '<td>'.($player1->player_name).'</td>';
                                            echo '</tr>';
                                        }
                                    }
                                }
                                else
                                {
                                    if($count<21){
                                        echo '<tr>';
                                        echo '<td>'.(++$i).'.</td>';
                                        echo '<td>'.($sw_ref_v).'</td>';
                                        echo '<td colspan="3"></td>';
                                        echo '<td></td>';
                                        echo '</tr>';
                                    }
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
            <?php if ($count_sw_f > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department/CAPF.</li>
                   
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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

    <!-- Entry Form (Diving Male) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2019</span>
                    <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form For Men</h4>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Diving</td>
                        </tr>
                        <tr>
                           <td>3. Name of the Team Manager</td>
                           <td>-</td>
                           <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                       </tr>                        
                       <tr>
                           <td>4. Name of the Team Captain</td>
                           <td>-</td>
                           <td><?php echo $team_captain_details; ?></td>
                       </tr>
                       <tr>
                           <td>5. Name of the Coach</td>
                           <td>-</td>
                           <td><?php echo $diving_coach_details; ?></td>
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
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($count_dv_m > 0)
                        {
                            $j=0;
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;
                            foreach ($diving_ref_data_m as $dv_ref_k => $dv_ref_v)
                            {
                                $count++;                              
                                $start=strpos($dv_ref_k,"reserve");
                                $reserveFlag=substr($dv_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                } 
                                if (array_key_exists($dv_ref_k,$bulk_players_dv_m))
                                {
                                    foreach ($bulk_players_dv_m[$dv_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        if ($srno2 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                             echo '<td rowspan="'.($bulk_players_dv_m[$dv_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                              echo '<td rowspan="'.($bulk_players_dv_m[$dv_ref_k]['count']).'">'.(++$j).'.</td>';  
                                            }
                                           
                                            echo '<td rowspan="'.($bulk_players_dv_m[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player2->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player2->player_name).'</td>';
                                            }  
                                            
                                            echo '<td rowspan="'.($bulk_players_dv_m[$dv_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';
                                            echo '</tr>';
                                        }
                                    }
                                }
                                else
                                {
                                    if($count<4){
                                        echo '<tr>';
                                        echo '<td>'.(++$j).'.</td>';
                                        echo '<td>'.($dv_ref_v).'</td>';
                                        echo '<td colspan="3"></td>';
                                        echo '<td></td>';
                                        echo '</tr>';
                                    }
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
            <?php if ($count_dv_m > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department/CAPF.</li>
                   
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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

    <!-- Entry Form (Diving Female) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
             <h4>
              <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
              <span>CHAMPIONSHIP-2019</span>
              <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
             </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form for Women</h4>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Diving</td>
                        </tr>
                        <tr>
                         <td>3. Name of the Team Manager</td>
                         <td>-</td>
                         <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                     </tr>                        
                     <tr>
                         <td>4. Name of the Team Captain</td>
                         <td>-</td>
                         <td><?php echo $team_captain_details; ?></td>
                     </tr>
                     <tr>
                         <td>5. Name of the Coach</td>
                         <td>-</td>
                         <td><?php echo $diving_coach_details_women; ?></td>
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
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($count_dv_f > 0)
                        {
                            $j=0;
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;
                            foreach ($diving_ref_data_f as $dv_ref_k => $dv_ref_v)
                            {
                                $count++;                              
                                $start=strpos($dv_ref_k,"reserve");
                                $reserveFlag=substr($dv_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                }
                                if (array_key_exists($dv_ref_k,$bulk_players_dv_f))
                                {
                                    foreach ($bulk_players_dv_f[$dv_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        if ($srno2 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                             echo '<td rowspan="'.($bulk_players_dv_f[$dv_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                              echo '<td rowspan="'.($bulk_players_dv_f[$dv_ref_k]['count']).'">'.(++$j).'.</td>';  
                                            }
                                            
                                            echo '<td rowspan="'.($bulk_players_dv_f[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player2->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player2->player_name).'</td>';
                                            }  
                                            
                                            echo '<td rowspan="'.($bulk_players_dv_f[$dv_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';
                                            echo '</tr>';
                                        }
                                    }
                                }
                                else
                                {
                                    if($count<4){
                                        echo '<tr>';
                                        echo '<td>'.(++$j).'.</td>';
                                        echo '<td>'.($dv_ref_v).'</td>';
                                        echo '<td colspan="3"></td>';
                                        echo '<td></td>';
                                        echo '</tr>';
                                    }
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
            <?php if ($count_dv_f > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department/CAPF.</li>
                    
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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



    <!-- Entry Form (Cross Country - 10 Kms Male) -->

    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
             <h4>
              <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
              <span>CHAMPIONSHIP-2019</span>
              <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
             </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form for Men</h4>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Cross Country</td>
                        </tr>
                        <tr>
                         <td>3. Name of the Team Manager</td>
                         <td>-</td>
                         <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                     </tr>                        
                     <tr>
                         <td>4. Name of the Team Captain</td>
                         <td>-</td>
                         <td><?php echo $team_captain_details; ?></td>
                     </tr>
                     <tr>
                         <td>5. Name of the Coach</td>
                         <td>-</td>
                         <td><?php echo $cross_country_coach_details; ?></td>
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
                            <th colspan="4">Rank,Name & Force No. of the Competitor</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($count_cc_m > 0)
                        {
                            $j=0;
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;
                           
                            foreach ($cross_country_ref_data_m as $cc_ref_k => $cc_ref_v)
                            {
                                $count++;                              
                                $start=strpos($cc_ref_k,"reserve");
                                $reserveFlag=substr($cc_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                   
                                }
                                if (array_key_exists($cc_ref_k,$bulk_players_cc_m))
                                {
                                    foreach ($bulk_players_cc_m[$cc_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $data=json_decode($player2->extra_field_data);
                                        $forceno='';
                                        if(isset($data->forceno)){
                                            $forceno=$data->forceno;
                                        }else{
                                            $forceno="-";
                                        } 
                                        if ($srno2 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="7"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                             echo '<td rowspan="'.($bulk_players_cc_m[$cc_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                              echo '<td rowspan="'.($bulk_players_cc_m[$cc_ref_k]['count']).'">'.(++$j).'.</td>';  
                                            }                                           

                                            
                                            echo '<td rowspan="'.($bulk_players_cc_m[$cc_ref_k]['count']).'">'.($cc_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                           
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player2->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player2->player_name).'</td>';
                                            }  
                                            echo '<td>'.($forceno).'</td>';
                                            echo '<td rowspan="'.($bulk_players_cc_m[$cc_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';    
                                            echo '<td>'.($forceno).'</td>';
                                            echo '</tr>';
                                        }
                                    }
                                }
                                else
                                {
                                    if($count<2){
                                        echo '<tr>';
                                        echo '<td>'.(++$j).'.</td>';
                                        echo '<td>'.($cc_ref_v).'</td>';
                                        echo '<td colspan="4"></td>';
                                        echo '<td></td>';
                                        echo '</tr>';
                                    }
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
            <?php if ($count_cc_m > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department/CAPF.</li>
                    
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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
   
    <!-- Entry Form (Water Polo Male) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                    <span>CHAMPIONSHIP-2019</span>
                    <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form For Men</h4>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Water Polo</td>
                        </tr>
                        <tr>
                           <td>3. Name of the Team Manager</td>
                           <td>-</td>
                           <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                       </tr>                        
                       <tr>
                           <td>4. Name of the Team Captain</td>
                           <td>-</td>
                           <td><?php echo $team_captain_details; ?></td>
                       </tr>
                       <tr>
                           <td>5. Name of the Coach</td>
                           <td>-</td>
                           <td><?php echo $water_polo_coach; ?></td>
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
                            <th colspan="4">Rank,Name & Force No. of the Competitor</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($count_wp_m > 0)
                        {
                            $j=0;

                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;
                            foreach ($water_polo_ref_data_m as $wp_ref_k => $wp_ref_v)
                            {
                                $count++;                              
                                $start=strpos($wp_ref_k,"reserve");
                                $reserveFlag=substr($wp_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                } 
                                if (array_key_exists($wp_ref_k,$bulk_players_wp_m))
                                {
                                    foreach ($bulk_players_wp_m[$wp_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $data=json_decode($player2->extra_field_data);
                                        $forceno='';
                                        if(isset($data->forceno)){
                                            $forceno=$data->forceno;
                                        }else{
                                            $forceno="-";
                                        }
                                        if ($srno2 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="7"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                             echo '<td rowspan="'.($bulk_players_wp_m[$wp_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                              echo '<td rowspan="'.($bulk_players_wp_m[$wp_ref_k]['count']).'">'.(++$j).'.</td>';  
                                            }
                                           
                                            echo '<td rowspan="'.($bulk_players_wp_m[$wp_ref_k]['count']).'">'.($wp_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player2->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player2->player_name).'</td>';
                                            }  
                                            echo '<td>'.($forceno).'</td>';
                                            echo '<td rowspan="'.($bulk_players_wp_m[$wp_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';
                                            echo '<td>'.($forceno).'</td>';
                                            echo '</tr>';
                                        }
                                    }
                                }
                                else
                                {
                                    if($count<2){
                                        echo '<tr>';
                                        echo '<td>'.(++$j).'.</td>';
                                        echo '<td>'.($wp_ref_v).'</td>';
                                        echo '<td colspan="4"></td>';
                                        echo '<td></td>';
                                        echo '</tr>';
                                    }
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
            <?php if ($count_wp_m > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department/CAPF.</li>
                   
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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

    <!-- Entry Form (Water Polo Female) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
             <h4>
              <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
              <span>CHAMPIONSHIP-2019</span>
              <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
             </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Entry Form for Women</h4>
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
                            <td>1. Name of the State/CPO/UT</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_inst_name; ?></td>
                        </tr>
                        <tr>
                            <td>2. Name of the Game</td>
                            <td>-</td>
                            <td>Water Polo</td>
                        </tr>
                        <tr>
                         <td>3. Name of the Team Manager</td>
                         <td>-</td>
                         <td><?php echo $scpo_data_team_mngr_f1 = $team_manager_details; ?></td>
                     </tr>                        
                     <tr>
                         <td>4. Name of the Team Captain</td>
                         <td>-</td>
                         <td><?php echo $team_captain_details; ?></td>
                     </tr>
                     <tr>
                         <td>5. Name of the Coach</td>
                         <td>-</td>
                         <td><?php echo $water_polo_coach_details_women; ?></td>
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
                            <th colspan="4">Rank, Name & Force No. of the Competitor</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        if ($count_wp_f > 0)
                        {
                            $j=0;
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;

                            
                            foreach ($water_polo_ref_data_f as $wp_ref_k => $wp_ref_v)
                            {
                                $count++;                              
                                $start=strpos($wp_ref_k,"reserve");
                                $reserveFlag=substr($wp_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                }
                                if (array_key_exists($wp_ref_k,$bulk_players_wp_f))
                                {
                                    foreach ($bulk_players_wp_f[$wp_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $data=json_decode($player2->extra_field_data);
                                        $forceno='';
                                        if(isset($data->forceno)){
                                            $forceno=$data->forceno;
                                        }else{
                                            $forceno="-";
                                        }
                                        if ($srno2 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="7"><b>Rank, Name & Force No. of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                             echo '<td rowspan="'.($bulk_players_wp_f[$wp_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                              echo '<td rowspan="'.($bulk_players_wp_f[$wp_ref_k]['count']).'">'.(++$j).'.</td>';  
                                            }
                                            
                                            echo '<td rowspan="'.($bulk_players_wp_f[$wp_ref_k]['count']).'">'.($wp_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player2->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player2->player_name).'</td>';
                                            }  
                                            echo '<td>'.($forceno).'</td>';
                                            echo '<td rowspan="'.($bulk_players_wp_f[$wp_ref_k]['count']).'"></td>';
                                            echo '</tr>';
                                        }
                                        else
                                        {
                                            echo '<tr class="younger">';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($player2->player_rank).'</td>';
                                            echo '<td>'.($player2->player_name).'</td>';
                                            echo '<td>'.($forceno).'</td>';
                                            echo '</tr>';
                                        }
                                    }
                                }
                                else
                                {
                                    if($count<2){
                                        echo '<tr>';
                                        echo '<td>'.(++$j).'.</td>';
                                        echo '<td>'.($wp_ref_v).'</td>';
                                        echo '<td colspan="4"></td>';
                                        echo '<td></td>';
                                        echo '</tr>';
                                    }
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
            <?php if ($count_wp_f > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All competitors listed above have put in a minimum of three months service in this state Police department/CAPF.</li>
                    
                    <li>
                        The entry fee for the above said competition has been paid to the Organizing Secretary, 
                        68<sup>th</sup> All India Police Aquatic & Cross Country Race Championship-2018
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
   

    <!-- Composition of Party -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                 <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                 <span>CHAMPIONSHIP-2019</span>
                 <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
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
                            <td>Swimming</td>
                            <td><?php echo $composition_of_party['swimming']['GO']; ?></td>
                            <td><?php echo $composition_of_party['swimming']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['swimming']['SI']; ?></td>
                            <td><?php echo $composition_of_party['swimming']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['swimming']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['swimming']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['swimming']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['swimming']['Other']; ?></td>
                            <td><?php echo $composition_of_party['swimming']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>Diving</td>
                            <td><?php echo $composition_of_party['diving']['GO']; ?></td>
                            <td><?php echo $composition_of_party['diving']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['diving']['SI']; ?></td>
                            <td><?php echo $composition_of_party['diving']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['diving']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['diving']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['diving']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['diving']['Other']; ?></td>
                            <td><?php echo $composition_of_party['diving']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>Water Polo</td>
                            <td><?php echo $composition_of_party['water_polo']['GO']; ?></td>
                            <td><?php echo $composition_of_party['water_polo']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['water_polo']['SI']; ?></td>
                            <td><?php echo $composition_of_party['water_polo']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['water_polo']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['water_polo']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['water_polo']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['water_polo']['Other']; ?></td>
                            <td><?php echo $composition_of_party['water_polo']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>Cross Country</td>
                            <td><?php echo $composition_of_party['cross_country']['GO']; ?></td>
                            <td><?php echo $composition_of_party['cross_country']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['cross_country']['SI']; ?></td>
                            <td><?php echo $composition_of_party['cross_country']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['cross_country']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['cross_country']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['cross_country']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['cross_country']['Other']; ?></td>
                            <td><?php echo $composition_of_party['cross_country']['Total']; ?></td>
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

    <!-- Composition of team -->
    <div class="Prnt-summary">
        <div class="page_margin_bottom">
            <div class="smmryTable">
                <div class="Printheader">
                    <h4>
                       <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                       <span>CHAMPIONSHIP-2019</span>
                       <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
                   </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Composition Of Team</h4>
                </div>
               
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="table_head_row" colspan="19">
                                68<sup>th</sup> All India Police  Aquatic & Cross Country Championship-2019
                            </th>
                        </tr>
                        <tr>
                            <th rowspan="4">
                                <div class="verticalText">Sr.No.</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">Team Manager</div>
                            </th>
                            <th rowspan="4">
                                <div class="verticalText">I/C</div>
                            </th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Swimming</th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Diving</th>
                            <th colspan="3" style="height:65px;vertical-align:top;">Water Polo</th>
                            <th colspan="2" style="height:65px;vertical-align:top;">Cross Country</th>                          
                            <th colspan="2" style="height:65px;vertical-align:top;">Other Staff</th>
                            <th colspan="2" style="height:65px;vertical-align:top;">Total</th>
                        </tr>
                        <tr>
                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>

                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>

                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>                          

                            <th><div class="verticalText">Coach</div></th>
                            <th><div class="verticalText">Men</div></th>
                            
                            <th><div class="verticalText">Men</div></th>
                            <th><div class="verticalText">Women</div></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <td>1.</td>
                            <td><?php echo $tm= $team_manager_details?1:0; ?></td>
                            <td><?php echo $tc= $team_captain_details?1:0; ?></td>                               

                            <td><?php echo $cc = ($swimming_coach_details ? 1 : 0) + ($swimming_coach_details_women ? 1 : 0);
                            ?></td>
                            <td><?php echo $sc= $swimming_coach_details?1:0; ?></td>
                            <td><?php echo $scw= $swimming_coach_details_women?1:0; ?></td>

                            <td><?php echo $cd = ($diving_coach_details ? 1 : 0) + ($diving_coach_details_women ? 1 : 0); ?></td>
                            <td><?php echo $dc= $diving_coach_details?1:0; ?></td>
                            <td><?php echo $dcw= $diving_coach_details_women?1:0; ?></td>

                            <td><?php echo $ce = ($water_polo_coach ? 1 : 0) + ($water_polo_coach_details_women ? 1 : 0); ?></td>
                            <td><?php echo $wpc= $water_polo_coach?1:0; ?></td>
                            <td><?php echo $wpcw= $water_polo_coach_details_women?1:0; ?></td>

                           

                            <td><?php echo $cg = ($cross_country_coach_details ? 1 : 0); ?></td>
                            <td><?php echo $ccc= $cross_country_coach_details?1:0; ?></td>

                            <td><?php echo $othm= $no_of_ofcl_staff_men; ?></td>
                            <td><?php echo $othw= $no_of_ofcl_staff_women; ?></td>
                            <td>
                                <?php echo $total= $tm+$tc+$sc+$dc+$ccc+$wpc+$othm+$othw+$dcw+$scw+$wpcw; ?>
                            </td>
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
                 <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                 <span>CHAMPIONSHIP-2019</span>
                 <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
             </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Nominal Roll</h4>
            </div>
            <div class="travelTable">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Sl.No.</th>
                            <th>Force No.</th> 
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
                            $forceno='';
                            if(isset($entity[2])){
                                $forceno=$entity[2];
                            }else{
                                $forceno="-";
                            }
                            echo '<tr>';
                                echo '<td>'.(++$z).'.</td>';
                                echo '<td>'.($forceno).'</td>';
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
   
    <!-- List of Officials/Staff -->
    <?php
    if ($no_of_ofcl_staff > 0)
    {
        ?>
        <div class="Prnt-page">
            <div class="page_margin_bottom">
                <div class="Printheader">
                   <h4>
                       <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                       <span>CHAMPIONSHIP-2019</span>
                       <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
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
  <?php if (count($travel_plan)>0) { ?>

  <div class="Prnt-trvlPlan">
         <div class="travelPlan">
             <div class="PrntPageHeader">
                 <h4>Travel Plan</h4>
             </div>
             <div class="Printheader">
            <h4>
                <span>68<sup>TH</sup> ALL INDIA POLICE AQUATIC & CROSS COUNTRY</span>
                <span>CHAMPIONSHIP-2019</span>
                <span>Scheduled TO BE HELD AT NSG W.E.F 24.03.2020-28.03.2020</span>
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

                         if(empty($value->player_name2) && empty($value->player_name)){}
                            else{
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
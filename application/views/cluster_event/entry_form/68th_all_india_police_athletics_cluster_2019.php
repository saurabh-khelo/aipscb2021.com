<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
    <title>68th All India Police Athletics Championship-2019</title>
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

    <!-- Entry Form (track_men_participating) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                    <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                    <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Track Event</h4>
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
                            <td>Track Event</td>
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
                            <td>4. Name of the Asst. Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_asst_mngr_f1 = $asst_team_manager_details; ?></td>
                        </tr>
                        <tr>
                            <td>5. Name of the Coach</td>
                            <td>-</td>
                            <td><?php echo $coach_details; ?></td>
                        </tr> 
                        <tr>
                            <td>6. Name of the Asst. Coach</td>
                            <td>-</td>
                            <td><?php echo $asst_coach_details; ?></td>
                        </tr>                                              
                        <tr>
                            <td>7. Name of the Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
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
                            <th colspan="3">Rank & Name of the Main Competitor</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($count_track > 0)
                        {
                           
                            $i=0;                           
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;
                            foreach ($track_ref_data as $sw_ref_k => $sw_ref_v)
                            {
                                $count++;                              
                                $start=strpos($sw_ref_k,"reserve");
                                $reserveFlag=substr($sw_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                }                                
                                if (array_key_exists($sw_ref_k,$bulk_players_track))
                                {

                                    foreach ($bulk_players_track[$sw_ref_k]['data'] as $srno1 => $player1)
                                    {
                                       
                                        $prank_k_m="";
                                        if($player1->player_rank=='Other')
                                            $prank_k_m=ucfirst($player1->player_rank_text);
                                        else
                                            $prank_k_m=ucfirst($player1->player_rank);
                                        if ($srno1 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                             echo '<td rowspan="'.($bulk_players_track[$sw_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                              echo '<td rowspan="'.($bulk_players_track[$sw_ref_k]['count']).'">'.(++$i).'.</td>';  
                                            }
                                            echo '<td rowspan="'.($bulk_players_track[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($prank_k_m).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player1->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player1->player_name).'</td>';
                                            }   
                                            echo '<td rowspan="'.($bulk_players_track[$sw_ref_k]['count']).'"></td>';                                            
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
                                {   if($count<16){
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
            <?php if ($count_track > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All the competitors listed above have put in more than 03 months service in the police department.</li>
                    <li>All competitors listed above have completed 18 years of age.</li>
                    <li>
                        The entry fee for the above  Competition has been paid to the Organising Secretary, 
                        68<sup>th</sup> All India Police Athletics Championship-2019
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

   

    <!-- Entry Form (track_women) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
             <h4>
                 <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                 <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                 <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
             </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Track Event</h4>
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
                            <td>Track Event</td>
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
                            <td>4. Name of the Asst. Manager</td>
                            <td>-</td>
                            <td><?php echo $scpo_data_team_asst_mngr_f1 = $asst_team_manager_details; ?></td>
                        </tr>
                        <tr>
                            <td>5. Name of the Coach</td>
                            <td>-</td>
                            <td><?php echo $coach_details_women; ?></td>
                        </tr> 
                        <tr>
                            <td>6. Name of the Asst. Coach</td>
                            <td>-</td>
                            <td><?php echo $asst_coach_details_women; ?></td>
                        </tr>                      
                        <tr>
                            <td>7. Name of the Captain</td>
                            <td>-</td>
                            <td><?php echo $team_captain_details; ?></td>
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
                        
                        if ($count_track_wm > 0)
                        {
                            $i=0;                           
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReserve=0;
                            $i=0;
                            foreach ($track_ref_data_wm as $sw_ref_k => $sw_ref_v)
                            {
                                $count++;                              
                                $start=strpos($sw_ref_k,"reserve");
                                $reserveFlag=substr($sw_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                } 
                                if (array_key_exists($sw_ref_k,$bulk_players_track_wm))
                                {
                                    foreach ($bulk_players_track_wm[$sw_ref_k]['data'] as $srno1 => $player1)
                                    {
                                        $prank_k_w="";
                                        if($player1->player_rank=='Other')
                                            $prank_k_w=ucfirst($player1->player_rank_text);
                                        else
                                            $prank_k_w=ucfirst($player1->player_rank);
                                        if ($srno1 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){

                                                 echo '<td rowspan="'.($bulk_players_track_wm[$sw_ref_k]['count']).'">'.(++$slnoReserve).'.</td>';
                                            }else{
                                                echo '<td rowspan="'.($bulk_players_track_wm[$sw_ref_k]['count']).'">'.(++$i).'.</td>';
                                            }
                                            echo '<td rowspan="'.($bulk_players_track_wm[$sw_ref_k]['count']).'">'.($sw_ref_v).'</td>';
                                            echo '<td>'.(++$srno1).'.</td>';
                                            echo '<td>'.($prank_k_w).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player1->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player1->player_name).'</td>';
                                            }
                                            echo '<td rowspan="'.($bulk_players_track_wm[$sw_ref_k]['count']).'"></td>';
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
                                    if($count<14){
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
            <?php if ($count_track_wm > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <li>All the competitors listed above have put in more than 03 months service in the police department.</li>
                <li>All competitors listed above have completed 18 years of age.</li>
                <li>
                    The entry fee for the above  Competition has been paid to the Organising Secretary, 
                    68<sup>th</sup> All India Police Athletics Championship-2019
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
    <!-- Entry Form (field_men) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
              <h4>
                  <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                  <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                  <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
              </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Field Event</h4>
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
                          <td>Field Event</td>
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
                          <td>4. Name of the Asst. Manager</td>
                          <td>-</td>
                          <td><?php echo $scpo_data_team_asst_mngr_f1 = $asst_team_manager_details; ?></td>
                      </tr>
                      <tr>
                          <td>5. Name of the Coach</td>
                          <td>-</td>
                          <td><?php echo $coach_details; ?></td>
                      </tr> 
                      <tr>
                          <td>6. Name of the Asst. Coach</td>
                          <td>-</td>
                          <td><?php echo $asst_coach_details; ?></td>
                      </tr>                      
                      <tr>
                          <td>7. Name of the Captain</td>
                          <td>-</td>
                          <td><?php echo $team_captain_details; ?></td>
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
                        if ($count_field > 0)
                        {
                            $j=0;                                                     
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReservej=0;

                            foreach ($field_ref_data as $dv_ref_k => $dv_ref_v)
                            {
                                $count++;                              
                                $start=strpos($dv_ref_k,"reserve");
                                $reserveFlag=substr($dv_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                } 
                                if (array_key_exists($dv_ref_k,$bulk_players_field))
                                {
                                    foreach ($bulk_players_field[$dv_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $prank_c_m="";
                                        if($player2->player_rank=='Other')
                                            $prank_c_m=ucfirst($player2->player_rank_text);
                                        else
                                            $prank_c_m=ucfirst($player2->player_rank);
                                        if ($srno2 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                                echo '<td rowspan="'.($bulk_players_field[$dv_ref_k]['count']).'">'.(++$slnoReservej).'.</td>';
                                            }else{
                                                echo '<td rowspan="'.($bulk_players_field[$dv_ref_k]['count']).'">'.(++$j).'.</td>';  
                                            }
                                            echo '<td rowspan="'.($bulk_players_field[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_c_m).'</td>';
                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player2->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player2->player_name).'</td>';
                                            }
                                            echo '<td rowspan="'.($bulk_players_field[$dv_ref_k]['count']).'"></td>';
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
                                    if($count<9){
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
            <?php if ($count_field > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                   <li>All the competitors listed above have put in more than 03 months service in the police department.</li>
                   <li>All competitors listed above have completed 18 years of age.</li>
                   <li>
                       The entry fee for the above  Competition has been paid to the Organising Secretary, 
                       68<sup>th</sup> All India Police Athletics Championship-2019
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

    <!-- Entry Form (field_women) -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                    <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                    <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Field Event(Participating Player)</h4>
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
                         <td>Field Event</td>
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
                         <td>4. Name of the Asst. Manager</td>
                         <td>-</td>
                         <td><?php echo $scpo_data_team_asst_mngr_f1 = $asst_team_manager_details; ?></td>
                     </tr>
                     <tr>
                         <td>5. Name of the Coach</td>
                         <td>-</td>
                         <td><?php echo $coach_details_women; ?></td>
                     </tr> 
                     <tr>
                         <td>6. Name of the Asst. Coach</td>
                         <td>-</td>
                         <td><?php echo $asst_coach_details_women; ?></td>
                     </tr>                      
                     <tr>
                         <td>7. Name of the Captain</td>
                         <td>-</td>
                         <td><?php echo $team_captain_details; ?></td>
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
                        if ($count_field_wm > 0)
                        {
                            $count=0;
                            $flag=0;
                            $reserveFlag='';
                            $showFlag=0;
                            $slnoReservej=0;
                            $j=0;
                            foreach ($field_ref_data_wm as $dv_ref_k => $dv_ref_v)
                            {
                                $count++;                              
                                $start=strpos($dv_ref_k,"reserve");
                                $reserveFlag=substr($dv_ref_k,$start,7);
                                if($reserveFlag=='reserve' && $flag==0){
                                    $flag=1;
                                }
                                if (array_key_exists($dv_ref_k,$bulk_players_field_wm))
                                {
                                    foreach ($bulk_players_field_wm[$dv_ref_k]['data'] as $srno2 => $player2)
                                    {
                                        $prank_c_w="";
                                        if($player2->player_rank=='Other')
                                            $prank_c_w=ucfirst($player2->player_rank_text);
                                        else
                                            $prank_c_w=ucfirst($player2->player_rank);
                                        if ($srno2 == 0)
                                        {
                                            if($flag==1 && $showFlag==0){
                                              $showFlag=1;
                                                echo '<tr><td colspan="6"><b>Rank & Name of the Reserved Competitor</b></td></tr>';
                                            }
                                            echo '<tr class="elder">';
                                            if($reserveFlag=='reserve'){
                                                echo '<td rowspan="'.($bulk_players_field_wm[$dv_ref_k]['count']).'">'.(++$slnoReservej).'.</td>';
                                            }else{
                                                echo '<td rowspan="'.($bulk_players_field_wm[$dv_ref_k]['count']).'">'.(++$j).'.</td>';
                                            }

                                            echo '<td rowspan="'.($bulk_players_field_wm[$dv_ref_k]['count']).'">'.($dv_ref_v).'</td>';
                                            echo '<td>'.(++$srno2).'.</td>';
                                            echo '<td>'.($prank_c_w).'</td>';

                                            if($reserveFlag=='reserve'){
                                               echo '<td>'.($player2->player_name).'</td>';
                                            }else{
                                                echo '<td>'.($player2->player_name).'</td>';
                                            }
                                            
                                            echo '<td rowspan="'.($bulk_players_field_wm[$dv_ref_k]['count']).'"></td>';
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
                                    if($count<9){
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
            <?php if ($count_field_wm > 0) { ?>
            <div class="crtfiedThat">
                <strong>Certified that: -</strong>
                <ul>
                    <li>All the competitors listed above have put in more than 03 months service in the police department.</li>
                    <li>All competitors listed above have completed 18 years of age.</li>
                    <li>
                        The entry fee for the above  Competition has been paid to the Organising Secretary, 
                        68<sup>th</sup> All India Police Athletics Championship-2019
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
                    <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                    <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                    <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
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
                            <th>Subedar</th>
                            <th>Major</th>
                            <th>Other</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Track Event</td>
                            <td><?php echo $composition_of_party['track']['GO']; ?></td>
                            <td><?php echo $composition_of_party['track']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['track']['SI']; ?></td>
                            <td><?php echo $composition_of_party['track']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['track']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['track']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['track']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['track']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['track']['Major']; ?></td>
                            <td><?php echo $composition_of_party['track']['Other']; ?></td>
                            <td><?php echo $composition_of_party['track']['Total']; ?></td>
                        </tr>
                        <tr>
                            <td>Field Event</td>
                            <td><?php echo $composition_of_party['field']['GO']; ?></td>
                            <td><?php echo $composition_of_party['field']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['field']['SI']; ?></td>
                            <td><?php echo $composition_of_party['field']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['field']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['field']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['field']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['field']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['field']['Major']; ?></td>
                            <td><?php echo $composition_of_party['field']['Other']; ?></td>
                            <td><?php echo $composition_of_party['field']['Total']; ?></td>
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
                            <td><?php echo $composition_of_party['grand_total']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['Major']; ?></td>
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

    <!--
    Composition of Contingent
    -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="Printheader">
                <h4>
                    <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                    <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                    <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
                </h4>
            </div>
            <div style="clear:both"></div>
            <div class="PrntPageHeader">
                <h4>Composition of Contingent</h4>
            </div>
            <div class="summryTableTwo">
                <table class="table table-bordered table_text_center">
                    <tbody>
                        <tr>
                            <td width="5%">1.</td>
                            <td width="20%">Name of State/UT</td>
                            <td colspan="11"><?php echo $scpo_data_inst_name = array_key_exists('inst_name',$scpo_data) ? $scpo_data['inst_name'] : ''; ?></td>
                        </tr>
                        <tr>
                            <td width="5%">2.</td>
                            <td width="20%">Name of Manager</td>
                            <td colspan="11"><?php echo $team_manager_details; ?></td>
                        </tr>
                        <tr>
                            <td width="5%">3.</td>
                            <td width="20%">Name of Captain</td>
                            <td colspan="11"><?php echo $team_captain_details; ?></td>
                        </tr>
                        <tr>
                            <td width="5%">4.</td>
                            <td width="20%">Date & Mode<br>of Arrival<br>(By Air/Train/Road)</td>
                            <td colspan="11">-</td>
                        </tr>
                        <tr>
                            <td width="5%" rowspan="9">5.</td>
                            <td width="20%" rowspan="9">Strength of<br>Team</td>                            
                            <td><b>Event</b></td>
                            <td><b>GO</b></td>
                            <td><b>INSP</b></td>
                            <td><b>SI</b></td>
                            <td><b>ASI</b></td>
                            <td><b>Head</b> <br> <b>Constable</b></td>
                            <td><b>Constable</b></td>
                            <td><b>Class IV</b></td>
                            <td><b>Subedar</b></td>
                            <td><b>Major</b></td>
                            <td><b>Other</b></td>                            
                        </tr>
                        <tr>
                            <td>Admin Staff</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            
                        </tr>
                        <tr>
                            <td>Track(Men)</td>
                            <td><?php echo $trmgo=$composition_of_party['track_m']['GO']; ?></td>
                            <td><?php echo $trminsp=$composition_of_party['track_m']['INSP']; ?></td>
                            <td><?php echo $trmsi=$composition_of_party['track_m']['SI']; ?></td>
                            <td><?php echo $tmmasi=$composition_of_party['track_m']['ASI']; ?></td>
                            <td><?php echo $trmhc=$composition_of_party['track_m']['Head Constable']; ?></td>
                            <td><?php echo $trmc=$composition_of_party['track_m']['Constable']; ?></td>
                            <td><?php echo $trmciv=$composition_of_party['track_m']['Class IV']; ?></td>
                            <td><?php echo $trmcsub=$composition_of_party['track_m']['Subedar']; ?></td>
                            <td><?php echo $trmcmaj=$composition_of_party['track_m']['Major']; ?></td>
                            <td><?php echo $trmo=$composition_of_party['track_m']['Other']; ?></td>
                            
                        </tr>
                        <tr>
                            <td>Track<br>(Women)</td>
                            <td><?php echo $composition_of_party['track_w']['GO']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['SI']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['Major']; ?></td>
                            <td><?php echo $composition_of_party['track_w']['Other']; ?></td>
                            
                        </tr>
                        <tr>
                            <td>Field(Men)</td>
                            <td><?php echo $composition_of_party['field_m']['GO']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['SI']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['Major']; ?></td>
                            <td><?php echo $composition_of_party['field_m']['Other']; ?></td>
                           
                        </tr>
                        <tr>
                            <td>Field<br>(women)</td>
                            <td><?php echo $composition_of_party['field_w']['GO']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['SI']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['Major']; ?></td>
                            <td><?php echo $composition_of_party['field_w']['Other']; ?></td>
                           
                        </tr>
                        <tr>
                            <td>Decathlon</td>
                            <td><?php echo $composition_of_party['decathlo_m']['GO']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['SI']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['Major']; ?></td>
                            <td><?php echo $composition_of_party['decathlo_m']['Other']; ?></td>
                            
                        </tr>
                        <tr>
                            <td>Marathon</td>
                            <td><?php echo $composition_of_party['marathon_m']['GO']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['INSP']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['SI']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['ASI']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['Head Constable']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['Constable']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['Class IV']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['Major']; ?></td>
                            <td><?php echo $composition_of_party['marathon_m']['Other']; ?></td>
                            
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
                            <td><?php echo $composition_of_party['grand_total']['Subedar']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['Major']; ?></td>
                            <td><?php echo $composition_of_party['grand_total']['Other']; ?></td>

                            
                        </tr>

                        <tr>
                            <td width="5%" rowspan="2">6.</td>
                            <td width="20%" rowspan="2">Nos of teams members for which messing is required as per clause para no.6</td>
                            <td colspan="5"><b>Officers</b></td>
                            <td colspan="3"><b>SO,s</b></td>
                            <td colspan="3"><b>OR,s</b></td>
                        </tr>
                        <tr>
                            <td colspan="5">
                                <?php echo  $officersmes; ?>
                                    
                            </td>
                            <td colspan="3"><?php echo $sosmes; ?></td>
                            <td colspan="3">
                            <?php echo  $orsmes; ?>                               
                            </td>
                        </tr>
                        <tr>
                            <td width="5%" rowspan="2">7.</td>
                            <td width="20%" rowspan="2">Nos of teams members for which bedding required as per clause para no.6</td>
                            <td colspan="6"><b>SO,s</b></td>
                            <td colspan="6"><b>OR,s</b></td>
                        </tr>
                        <tr>
                            <td colspan="6"><?php echo $sosbed; ?></td>
                            <td colspan="6"> <?php echo  $orsbed; ?></td>
                        </tr>
                        <tr>
                            <td width="5%">8.</td>
                            <td width="20%">Particulars of<br>officers of any<br>rank likely to<br>visit</td>
                            <td colspan="11"><?php echo $visiting_officers_details;
                                                   echo " ( ".$visiting_officers_details_designation." ) ";
                             ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="crtfiedThat text-center">
                <strong>*The competent authority should not be below the rank of an Inspector General of Police.</strong>
            </div>
            <div class="authoSigntry">
                <p>
                    <?php echo $scpo_signature_html; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Composition of team -->
    <div class="Prnt-page">
        <div class="page_margin_bottom">
            <div class="summryTableTwo">
                <div class="Printheader">
                   <h4>
                       <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                       <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                       <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
                   </h4>
                </div>
                <div class="PrntPageHeader">
                    <h4>Composition Of Team</h4>
                </div>

                <div class="summryTableTwo">
                    <table class="table table-bordered table_text_center">
                        <thead>
                            <tr>
                                
                                <th>Team Manager</th>
                                <th>Asst. Team Manager</th>
                                <th>I/C</th>
                                <th>Coach Men</th>
                                <th>Coach Women</th>
                                <th>Asst. Coach Men</th>
                                <th>Asst. Coach Women</th>                           
                                <th>Visiting Officers</th>
                                <th>Other Staff Men</th>
                                <th>Other Staff Women</th>
                                <th>Total</th> 
                            </tr>
                        </thead>
                        <tbody>
                            
                            <td><?php echo $tm= $scpo_data_team_mngr_f1?1:0; ?> </td>
                            <td><?php echo $asstm= $scpo_data_team_asst_mngr_f1?1:0; ?> </td>
                            <td><?php echo $tc= $team_captain_details?1:0; ?> </td>
                            <td><?php echo $cm= $coach_details?1:0; ?> </td>
                            <td><?php echo $cw= $coach_details_women?1:0; ?> </td>
                            <td><?php echo $acm= $asst_coach_details?1:0; ?> </td>
                            <td><?php echo $acw= $asst_coach_details_women?1:0; ?> </td>
                            <td><?php echo $vo= $visiting_officers_details?1:0; ?> </td>
                            <td><?php echo $othm= $no_of_ofcl_staff_men; ?> </td>
                            <td><?php echo $othw= $no_of_ofcl_staff_women; ?> </td>
                            <td><?php echo $total= $tm+$asstm+$tc+$cm+$cw+$acm+$acw+$vo+$othm+$othw; ?> </td>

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
                    <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                    <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                    <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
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
                     <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                     <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                     <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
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
                     <span>68<sup>th</sup> All India Police Athletics Championship - 2019</span>
                     <span>At Tau Devilal Stadium, Panchkula, Haryana</span>
                     <span>(From 03<sup>rd</sup> to 07<sup>th</sup> March, 2020)</span>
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
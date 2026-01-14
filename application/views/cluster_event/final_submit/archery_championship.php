<style>
/*
- FONT_SIZE - PX
-- MAIN HEADING - 14
-- TABLE HEAD - 13
-- TABLE CELL - 13
-- CERTIFIED THAT - 13
-- ALL OTHER TEXT - 13
*/
.box_first,
.box_head_blocks,
.box_heading,
.box_tables,
.box_tables_text_only,
.box_tables_table_only{
    width:100%;
}
.box_heading{

}
.box_heading_text_only{
    color:black;
    display:block;
    font:bold 14px Georgia,Times,Times New Roman,serif;
    line-height:20px;
    margin:5px 0px 0px 0px;
    text-align:center;
    text-decoration:underline;
    text-transform:uppercase
}
.box_tables{
    margin-top:20px;
    margin-bottom:20px;
}
.box_tables_text_only{
    margin-top:10px;
    margin-bottom:10px;
    font-size: 13px;
}
.box_tables_table_only{

}
.box_tables_table_only table{
    width:100;
    border:1px solid black;
    margin-top:20px;
    margin-bottom:20px;
}
.box_tables_table_only table th{
    border:1px solid black;
    font-size: 13px;
}
.box_tables_table_only table td{
    border:1px solid black;
    font-size: 13px;
}
.box_tables_table_only table.tdp5 th{
    padding: 5px;
    font-size: 13px;
}
.box_tables_table_only table.tdp5 td{
    padding: 5px;
    font-size: 13px;
}
.box_signature{
    text-align:right;
    font-weight:bold;
}
.certified_that{
    color:black;
    display:block;
    font:bold 10px Georgia,Times,Times New Roman,serif;
    line-height:20px;
    margin:5px 0px 0px 0px;
    text-align:left;
}
table.eform td{
    font-size:13px;
}
</style>
<div class="box_first">
    <?php
    $cpo = (array_key_exists('inst_name',$scpo_data));
    $state_name = $cpo ? $scpo_data['inst_name'] : '';

    $second_section_start = '';
    $second_section_start .= '</table></td></tr></table></div></div>';
    $second_section_start .=' <div class="box_signature">';
    $second_section_start .= $scpo_signature_pdf;
    $second_section_start .= '</div></div>';
    $second_section_start .= '<pagebreak /><div class="box_head_blocks">';
    $second_section_start .= '<div class="box_heading">';
    $second_section_start .= '<div class="box_heading_text_only">';
    $second_section_start .= isset($event_full_name)?$event_full_name:"Entry Form";
    $second_section_start .= '<br>to be held at ';
    $second_section_start .= isset($event_location)?$event_location:"";
    $second_section_start .= '('.$state_cpo_name.')<br>';
    $second_section_start .= isset($event_from_to_date)?"From ".$event_from_to_date:"";
    $second_section_start .= '<br><br>ENTRY FORM<br><br>Officials Details</div></div>';
    $second_section_start .= '<div class="box_tables">';
    $second_section_start .= '<div class="box_tables_text_only">';
    $second_section_start .= '<table style="width:100%;">';
    $second_section_start .= '<tr><td align="center">';
    $second_section_start .= '<table cellpadding="5" cellspacing="10" class="eform">';
?>
    <!-- Entry Form -->
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>ENTRY FORM<br>
                <br>Officials Details
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_text_only">
                <table style="width:100%;">
                    <tr>
                        <td align="center">
                            <?php $white_spc_20='&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;'; ?>
                            <table cellpadding="5" cellspacing="10" class="eform">
                                <tr>
                                    <td align="left" style="font-weight:bold;">1. Name of the CPO/U.T./State</td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php
                                        $cpo = $state_name;
                                        echo $cpo ? $scpo_data['inst_name'] : $white_spc_20;
                                        ?>
                                    </td>
                                </tr>
                            <?php $no = 2; $count_other_staff = 0; $team_manager_details = 0;  $count_participate_as_player = 0;
                            foreach($member_full_details as $key => $og_details){

                                if($og_details["field_title"]=="team_manager_details" && !empty($og_details["name_of_member"])){$team_manager_details=1;}
                                if($og_details["is_other_staff"]=="1"){ $count_other_staff +=1; }
                                
                                if(isset($participate_as_player_list[$key]) && ($participate_as_player_list[$key]["participate_as_player"]=="1")){ $count_participate_as_player +=1; } ?>

                                <?php if($no % 12 == 0){echo $second_section_start;} ?>    
                                <tr>
                                    <td align="left" style="font-weight:bold;"><?php echo $no.'. '.$og_details['member_label'];
                                      $no++; ?></td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?php echo $staff_name = $og_details['name_of_member']; ?>
                                    </td>
                                </tr>
                                <?php if($no % 12 == 0){echo $second_section_start;} ?>                             
                                <tr>
                                <?php $pattern = '/Name/i';
                                    $mobile_label = preg_replace($pattern, ' ', $og_details['member_label']);  ?>
                                    <td align="left" style="font-weight:bold;"><?php echo $no.'. Mobile No. of '.$mobile_label; 
                                    $no++; ?></td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;">
                                        <?= $og_details['mobile_no']; ?>
                                    </td>
                                </tr>
                                <?php if($og_details["field_title"]=="team_manager_details"){ ?>
                                <?php if($no % 12 == 0){echo $second_section_start;} ?>
                                <tr>
                                    <td align="left" style="font-weight:bold;"><?php echo $no.'. Team Manager Rank '; $no++; ?></td>
                                    <td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>
                                    <td align="left" style="border-bottom:1px solid black;"><?php echo isset($team_manager_designation)?$team_manager_designation:'-'; ?></td>
                                </tr>   
                                <?php } 

                                 } ?>

                                 <!-- List of Officials/Staff -->
                                <?php
                                if ($no_of_ofcl_staff > 0)
                                { 
                                    foreach ($official_staff as $srno => $ofcl_staf)
                                    {   $count_other_staff +=1;
                                        if($no % 12 == 0){echo $second_section_start;}
                                        echo '<tr>';
                                        echo '<td align="left" style="font-weight:bold;">'.$no.'. Support Staff/Official Name</td>';
                                        /*echo '<td>';echo $ofcl_staf['rank'];echo '</td>';*/
                                        echo '<td>&nbsp;&nbsp;-&nbsp;&nbsp;</td>';
                                        echo '<td align="left" style="border-bottom:1px solid black;">';echo $ofcl_staf['name'];echo '</td>';
                                        /*echo '<td>';echo $ofcl_staf['gender']==1?'Male':'Female';echo '</td>';
                                        echo '<td>';echo $ofcl_staf['role'];echo '</td>';*/
                                        echo '</tr>';
                                        $no++; 
                                    }
                                                    
                                } ?>
                               
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <!-- Recurve Division table for men -->

    <?php if ($count_rdm>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Recurve Division Men (Individual/Team events/Olympic-
                    <br>Round/Elimination Round)<br>
                    <br>For Men
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor for 90, 70, 50, 30 mtr.</th>
                        </tr>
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
                            <td align="center">'.++$srno.'.</td>
                            <td>'.$player->player_name.'</td>
                            <td>'.$prank_r_d_m.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==1) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>   

                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Recurve Division table for women -->

    <?php if ($count_rdw>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Recurve Division Women (Individual/Team events/Olympic-
                    <br>Round/Elimination Round)<br>
                    <br>For Women
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor for 70, 60, 50, 30 mtr.</th>
                        </tr>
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
                            <td align="center">'.++$srno2.'.</td>
                            <td>'.$player2->player_name.'</td>
                            <td>'.$prank_r_d_w.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==2) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>                     
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Compound Division table for men -->

    <?php if ($count_cdm>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Compound Division Men (Individual/Team events/Olympic-
                    <br>Round/Elimination Round)<br>
                    <br>For Men
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor for 50 + 50 mtr.</th>
                        </tr>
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
                            <td align="center">'.++$srno3.'.</td>
                            <td>'.$player3->player_name.'</td>
                            <td>'.$prank_c_d_m.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==3) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>                      
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Compound Division table for women -->

    <?php if ($count_cdw>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Compound Division Women (Individual/Team events/Olympic-
                    <br>Round/Elimination Round)<br>
                    <br>For Women<br>
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor for 50 + 50 mtr.</th>
                        </tr>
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
                            <td align="center">'.++$srno4.'.</td>
                            <td>'.$player4->player_name.'</td>
                            <td>'.$prank_c_d_w.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==4) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>   
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Indian Round table for men -->

    <?php if ($count_irm>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Indian Round Men (Individual/Team events/Olympic-
                    <br>Round/Elimination Round)<br>
                    <br>For Men
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor for 50, 30 mtr.</th>
                        </tr>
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
                            <td align="center">'.++$srno5.'.</td>
                            <td>'.$player5->player_name.'</td>
                            <td>'.$prank_i_r_m.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==5) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>   
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Indian Round table for women -->

    <?php if ($count_irw>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Indian Round Women (Individual/Team events/Olympic-
                    <br>Round/Elimination Round)<br>
                    <br>For Women<br>
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor for 50, 30 mtr.</th>
                        </tr>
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
                            <td align="center">'.++$srno6.'.</td>
                            <td>'.$player6->player_name.'</td>
                            <td>'.$prank_i_r_w.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==6) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>   
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Recurve Division table for mixed -->

    <?php if ($count_rd_mixed>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Recurve Division : Men & Women mixed team. 70 Mtrs.
                    
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor </th>
                        </tr>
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
                            <td align="center">'.++$srno.'.</td>
                            <td>'.$player->player_name.'</td>
                            <td>'.$prank_r_d_m.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==7) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>                     
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Compound Division table for mixed -->

    <?php if ($count_cd_mixed>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Compound Division : Men & Women mixed team.                    
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor .</th>
                        </tr>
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
                            <td align="center">'.++$srno3.'.</td>
                            <td>'.$player3->player_name.'</td>
                            <td>'.$prank_c_d_m.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==8) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>                  
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Indian Round table for mixed -->

    <?php if ($count_ir_mixed>0) { ?>
        <pagebreak />
        <div class="box_head_blocks">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    Indian Round Division : Men & Women mixed team. for 70 Mtrs.
                </div>
            </div>
            <div class="box_tables">
                <div class="box_tables_table_only">
                    <table cellspacing="0" style="width:100%" class="tdp5">
                        <tr>
                            <th>S.L.</th>
                            <th colspan="3" align="center">Rank & Name of the Competitor.</th>
                        </tr>
                        <?php
                        foreach ($players_indian_round_mixed as $srno6 => $player6)
                        {
                            if ( ! in_array($player6->player_id,$women))
                            {
                                $women[]=$player6->player_id;
                            }
                            $prank_i_r_m="";
                            if($player6->player_rank=='Other')
                                $prank_i_r_m=ucfirst($player6->player_rank_text);
                            else
                                $prank_i_r_m=ucfirst($player6->player_rank);
                            echo
                            '<tr>
                            <td align="center">'.++$srno6.'.</td>
                            <td>'.$player6->player_name.'</td>
                            <td>'.$prank_i_r_m.'</td>
                            <td align="center">-</td>
                            </tr>';
                        }
                        ?>
                    </table>
                </div>
                <?php if ($certified_that_index==9) { ?>
                <div class="box_tables_text_only">
                    <div class="certified_that">
                        Certified that:-
                    </div>
                </div>
                <div class="box_tables_text_only">
                    &nbsp;&nbsp;- All competitors listed above are appointed as permanent basis of the Organization and completed three months service. <br>                  
                    &nbsp;&nbsp;- All competitors listed above have completed 18 years age. <br> 
                    &nbsp;&nbsp;- The entry fee for the above Competition has been paid to the Organising Secretary, <?= isset($event_full_name)?$event_full_name:''; ?>. <br>   
                </div>
                <?php } ?>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>

    <!-- Nominal Roll -->
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>NOMINAL ROLL OF Officials
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th colspan="7">
                            <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                        </th>
                    </tr>
                    <tr>
                        <th rowspan="2">S.No.</th>
                        <th rowspan="2">Team Manager</th>
                        <th colspan="3" style="height:65px;vertical-align:top;">Archery</th>
                        <th rowspan="2">Other Staff</th>
                        <th rowspan="2">Total</th>
                    </tr>
                    <tr>
                        <th>Coach</th>
                        <th>Men</th>
                        <th>Women</th>
                    </tr>
                    <tr>
                        <td align="center">1.</td>
                        <td align="center"><?php echo $ca = $team_manager_details; ?></td>
                        <td align="center"><?php echo $total_m_f =  (isset($coach_count_details['archery']['male'])=='1' ? 1 : 0) + (isset($coach_count_details['archery']['female'])=='1' ? 1 : 0); ?></td>
                        <td align="center"><?php echo (isset($coach_count_details['archery']['male'])=='1' ? 1 : 0);  ?></td>
                        <td align="center"><?php echo (isset($coach_count_details['archery']['female'])=='1' ? 1 : 0);  ?></td>
                       <td align="center"><?php echo $count_other_staff; ?></td>
                       <td align="center"><?php echo $total_other_staff = $team_manager_details + $total_m_f  + $count_other_staff; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <!-- Nominal Roll Rank-wise Breakup -->
    <?php if (count($nominal_roll_rankwise)>0) { ?>
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>NOMINAL ROLL RANKWISE BREAKUP
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>S.No.</th>
                        <th>Participating State/CPO</th>
                        <th>GO's</th>
                        <th>SO's</th>
                        <th>Other</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td align="center">1.</td>
                        <td align="center">Archery (Men)</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['men']['INSP']+$nominal_roll_rankwise['men']['SI']+$nominal_roll_rankwise['men']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['Head Constable'] + $nominal_roll_rankwise['men']['Constable']+ $nominal_roll_rankwise['men']['Class IV'] + $nominal_roll_rankwise['men']['Other']; ?></td> 
                        <td align="center"><?php echo $nominal_roll_rankwise['men']['Total']; ?></td>
                    </tr>
                    <tr>
                        <td align="center">2.</td>
                        <td align="center">Archery (Women)</td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['GO']; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['women']['INSP']+$nominal_roll_rankwise['women']['SI']+$nominal_roll_rankwise['women']['ASI']); ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['Head Constable'] + $nominal_roll_rankwise['women']['Constable']+ $nominal_roll_rankwise['women']['Class IV'] + $nominal_roll_rankwise['women']['Other']; ?></td>
                        <td align="center"><?php echo $nominal_roll_rankwise['women']['Total']; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <?php } ?>

    <!-- Composition of Party -->
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>COMPOSITION OF PARTY
            </div>
        </div>
        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
                    <tr>
                        <th>Name of the Team</th>
                        <th>GO's</th>
                        <th>SO's</th>
                        <th>Other</th>
                        <th>Total</th>
                    </tr>
                    <tr>
                        <td align="center"><?php echo $cpo ? $scpo_data['inst_name'] : '-'; ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['men']['GO']+$nominal_roll_rankwise['women']['GO']); ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['men']['INSP']+$nominal_roll_rankwise['women']['INSP']) + ($nominal_roll_rankwise['men']['SI']+$nominal_roll_rankwise['women']['SI']) + ($nominal_roll_rankwise['men']['ASI']+$nominal_roll_rankwise['women']['ASI']); ?></td>
                        <td align="center"><?php echo ($nominal_roll_rankwise['men']['Head Constable']+$nominal_roll_rankwise['women']['Head Constable'])+ ($nominal_roll_rankwise['men']['Constable']) + ($nominal_roll_rankwise['women']['Constable'])+ ($nominal_roll_rankwise['men']['Class IV']+$nominal_roll_rankwise['women']['Class IV'])+ ($nominal_roll_rankwise['men']['Other']+$nominal_roll_rankwise['women']['Other'] + $total_other_staff) - ($count_participate_as_player); ?></td>

                        <td align="center"><?php echo ($nominal_roll_rankwise['men']['Total']+$nominal_roll_rankwise['women']['Total'] + $total_other_staff) - ($count_participate_as_player);; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>


    <!-- Travel Plan -->
    <?php if (count($travel_plan)>0) { ?>
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                <?= isset($event_full_name)?$event_full_name:'Entry Form';?>
                <br>to be held at <?= isset($event_location)?$event_location:'';?> (<?= $state_cpo_name ?>)
                <br><?= isset($event_from_to_date)?'From '.$event_from_to_date:'';?><br>
                <br>TRAVEL PLAN
            </div>
        </div>
       <div class="box_tables">
           <div class="box_tables_table_only">
               <table cellspacing="0" style="width:100%" class="tdp5">
                   <tr>
                       <th width="5%" rowspan="2">S.No</th>
                       <th width="10%" rowspan="2">Name</th>
                       <th width="10%" rowspan="2">Rank</th>
                       <th width="42%" colspan="3">Arrival Details</th>
                       <th width="43%" colspan="3">Departure Details</th>
                   </tr>
                   <tr>
                       <th width="15%">Date/Time</th>
                       <th width="15%">Mode of<br>Transport</th>
                       <th width="20%">Details</th>
                       <th width="15%">Date/Time</th>
                       <th width="15%">Mode of<br>Transport</th>
                       <th width="20%">Details</th>
                   </tr>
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
     
               </table>
           </div>
       </div>
        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>
    <?php } ?>
</div>
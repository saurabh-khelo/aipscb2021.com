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
@page chapter_portrait {
    size: portrait;
}
@page chapter_landscape {
    size: landscape;
}
.page_orientation_portrait {
    page: chapter_portrait;
}
.page_orientation_landscape {
    page: chapter_landscape;
}
</style>
<div class="box_first">



    <!-- Entry Form -->
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                23rd All India Police Golf Tournament 2019
                <br> to be held at Oxford Golf Resort, Pune <br>
                w.e.f. 4th to 6th November, 2019 <br>
                <br> ENTRY FORM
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
                                        $isset_scpo_d = isset($scpo_data);
                                        $cpo = ($isset_scpo_d && isset($scpo_data['inst_name']));
                                        echo $cpo ? $scpo_data['inst_name'] : $white_spc_20;
                                        ?>
                                    </td>
                                </tr>
                                
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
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


                        <?php  $slno=1; 
                     
                          foreach($entry_form as $value){ 
                            $data=json_decode($value->extra_field_data);
                            $tm=$value->player_event;
                            $prank="";
                            $event="";

                            if($tm=='team_a'){
                                $tm="Team A";

                            }else if($tm=='team_b'){
                                $tm="Team B";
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

                </table>
            </div>
        </div>

        <div class="box_tables">
            <div class="box_tables_text_only">
                <div class="certified_that">
                    Certified that:-
                </div>
                <div class="certified_that_oaths">
                    &nbsp;&nbsp;- This is to certify that the participant nominated above has completed one year of service. <br>
                    &nbsp;&nbsp;- The entry fee of the tournament has been paid to the Secretary, Organising Committee 23<sup>rd</sup> All India Police Golf Tournament 2019.<br>
                    
                </div>
            </div>
        </div>

        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>

    <pagebreak />

    <!-- 2nd Page -->
    <div class="box_head_blocks page_orientation_portrait">
        <div class="box_heading">
            <div class="box_heading_text_only">
                23rd All India Police Golf Tournament 2019
                                <br> to be held at Oxford Golf Resort, Pune <br>
                                w.e.f. 4th to 6th November, 2019 <br>
                <br> DETAILS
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
                                        $isset_scpo_d = isset($scpo_data);
                                        $cpo = ($isset_scpo_d && isset($scpo_data['inst_name']));
                                        echo $cpo ? $scpo_data['inst_name'] : $white_spc_20;
                                        ?>
                                    </td>
                                </tr>
                                
                            </table>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="box_tables">
            <div class="box_tables_table_only">
                <table cellspacing="0" style="width:100%" class="tdp5">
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

                       <?php $slno=1;   foreach($player_list as $value){ 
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

                </table>
            </div>
        </div>

        

        <div class="box_signature">
            <?php echo $scpo_signature_pdf; ?>
        </div>
    </div>


    <?php if (count($travel_plan)>0) { ?>
        <pagebreak />
        <div class="box_head_blocks page_orientation_portrait">
            <div class="box_heading">
                <div class="box_heading_text_only">
                    23rd All India Police Golf Tournament 2019
                                    <br> to be held at Oxford Golf Resort, Pune <br>
                                     w.e.f. 4th to 6th November, 2019 <br>

                    <br> TRAVEL PLAN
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
                                                <th width="12%">Date/Time</th>
                                                <th width="15%">Mode of<br>Transport</th>
                                                <th width="23%">Details</th>
                                                <th width="12%">Date/Time</th>
                                                <th width="15%">Mode of<br>Transport</th>
                                                <th width="23%">Details</th>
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
          <!--               <?php
                        foreach ($travel_plan as $tplan)
                        {
                            echo 
                            '<tr>
                            <td>'.(is_null($tplan->player_id2) ? $tplan->player_name : $tplan->player_name2).'</td>
                            <td>'.(date('d M, Y',strtotime($tplan->tplan_date))).'</td>
                            <td>'.($tplan->tplan_mot=='bus' ? 'Bus' : ($tplan->tplan_mot=='train' ? 'Train' : ($tplan->tplan_mot=='air' ? 'Air' : ($tplan->tplan_mot=='personal_vehicle' ? 'Personal Vehicle' : '')))).'</td>
                            <td>'.($tplan->tplan_dtl).'</td>
                            </tr>';
                        }
                        ?> -->
                    </table>
                </div>
            </div>
            <div class="box_signature">
                <?php echo $scpo_signature_pdf; ?>
            </div>
        </div>
    <?php } ?>




</div>



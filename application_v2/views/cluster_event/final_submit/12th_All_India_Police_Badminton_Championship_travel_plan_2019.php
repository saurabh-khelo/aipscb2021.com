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

    <!-- Travel Plan -->
    <?php if (count($travel_plan)>0) { ?>
    <pagebreak />
    <div class="box_head_blocks">
        <div class="box_heading">
            <div class="box_heading_text_only">
                12th All India Police Badminton Championship-2019
                <br>To Be Held at CAPT Sports Complex,Bhopal From 03rd to 09th
                February-2019<br>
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
<style>
    #doc_Ready_Not {margin-top: 30px;}
    .doc_Ready {margin-top: 30px;}
    .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, 
    .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {vertical-align: middle;}
    /* table-print */
    .btt{border-top:1px solid transparent !important;}
    .brt{border-right:1px solid transparent !important;}
    .bbt{border-bottom:1px solid transparent !important;}
    .blt{border-left:1px solid transparent !important;}
    table.td25 td {width:25% !important;}
    tr.emptea td {background-color: rgba(218, 48, 48, 0.47843137254901963);}
    tr.greentea td {background-color: rgba(194, 232, 173, 0.5882352941176471);}
    /* tr.emptea td {background-color:#da30307a;}
    tr.greentea td {background-color:#c2e8ad96;} */
    #Body_exampleModal > .row label,
    #Body_exampleModal > .row div.col-lg-6 {padding:10px;}
    .showOnPrint {display:none;}
    @media print{
    .hideOnPrint {display:none;}
    .showOnPrint {display:inline-block;}
    .Prnt-page {margin:0;}
    .Prnt-page td:nth-child(7){display:none !important;}
    #tableDivInCenter > table > thead > tr:nth-child(1) > th:nth-child(4) {display:none !important;}
    }    
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php
                function setstr($class='',$user_id=0,$sport_id=0,$gender_id,$val='',$gender=NULL,$sport_name)
                {
                    if($class != 'class="emptea"')
                    {
                        $s = '<a class="hideOnPrint" href="'.base_url('registration-detail-cpo-section?event='.ce_event_slug().'&user='.$user_id.'&sport='.$sport_id.'&gender='.$gender_id.'&sport_name='.$sport_name).'">';
                        $e = '</a>';
                        $a = '<span class="showOnPrint">';
                        $b = '</span>';
                    }
                    else
                    {
                        $s = '<span class="hideOnPrint">';
                        $e = '</span>';
                        $a = '<span class="showOnPrint">';
                        $b = '</span>';
                    }

                    if($gender == NULL)
                    {
                        if ($val < 1)
                        {
                            return $val;
                        }
                        else
                        {
                            return $s.$val.$e.$a.$val.$b;
                        }
                    }
                    else
                    {
                        if ($val < 1)
                        {
                            return $val.' <span style="font-size:11px">('.ucwords($gender).')</span>';
                        }
                        else
                        {
                            return $s.$val.$e.$a.$val.$b.' <span style="font-size:11px">('.ucwords($gender).')</span>';
                        }
                    }
                }
                ?>
                <div class="Prnt-page" id="tableDivInCenter">
                    <div class="boton_imprimir">
                        <button type="button" class="imprimir">Print</button>
                        <a href="<?php echo base_url('registration-detail-section'); ?>" class="imprimir_gb"> Go Back</a>
                        <a href="<?php echo base_url('registration-detail-report-section?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Report</a>
                    </div>
                    <div class="Printheader">
                        <h4>
                            <?= get_event_details_info_by_event_id($event_id);?>
                            
                        </h4>
                    </div>
                    <table class="table table-bordered" width="800px">
                        <thead>
                            <tr>
                                <th rowspan="2" width="5%">Sr.No</th>
                                <th rowspan="2" width="20%">State/CPO</th>
                                <th colspan="5" width="70%" style="text-align:center;">Event Entry</th>
                                <th rowspan="2" width="5%" class="hideOnPrint">Action</th>
                            </tr>
                            <tr>
                                <th width="20%">GO's (Badminton)</th>
                                <th width="20%">NGO's (Badminton)</th>
                                <th width="20%">GO's (Table Tennis)</th>
                                <th width="20%">NGO's (Table Tennis)</th>
                                <th width="10%">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $I=0;
                            foreach ($state_cpo as $key => $value)
                            {
                             
                                $I++;
                                $class='';
                                if (strlen(trim($value['cpo_id']))==0)
                                {
                                    $class = 'class="emptea"';
                                }
                                if ($value['status'] == 'final_submit')
                                {
                                    $class = 'class="greentea"';
                                }
                                ?>
                                <tr <?php echo $class; ?>>
                                    <td><?php echo $I; ?></td>
                                    <td>
                                        <a href="<?php echo base_url('registration-detail-players-section?event='.ce_event_slug().'&user_id='.$value['user_id']); ?>" class="hideOnPrint"><?php echo $value['name']; ?></a>
                                        <span class="showOnPrint"><?php echo $value['name']; ?></span>
                                       </td>
                                    <?php //echo "<pre>"; print_r($value); die;
                                    if ($value['status'] == 'final_submit')
                                    {
                                        ?>
                                        <td class="btt bbt-blt">
                                            <?php echo isset($value['entries']['badminton']['go_men'])? setstr($class,$value['user_id'],'go','1',$value['entries']['badminton']['go_men'], 'm','Badminton'):'0 (M)'; ?>

                                            <?php echo isset($value['entries']['badminton']['go_women'])?setstr($class,$value['user_id'],'go','2',$value['entries']['badminton']['go_women'], 'f','Badminton'):'0 (F)'; ?>
                                        </td>
                                        <td class="btt">
                                            <?php echo isset($value['entries']['badminton']['ngo_men'])?setstr($class,$value['user_id'],'ngo','1',$value['entries']['badminton']['ngo_men'], 'm','Badminton'):'0 (M)'; ?>

                                            <?php echo isset($value['entries']['badminton']['ngo_women'])?setstr($class,$value['user_id'],'ngo','2',$value['entries']['badminton']['ngo_women'], 'f','Badminton'):'0 (F)'; ?>
                                        </td>



                                        <td class="btt bbt-blt">
                                            <?php echo isset($value['entries']['table_tennis']['go_men']) ? setstr($class,$value['user_id'],'go','1',$value['entries']['table_tennis']['go_men'], 'm','Table Tennis'):'0 (M)'; ?>

                                            <?php echo isset($value['entries']['table_tennis']['go_women']) ? setstr($class,$value['user_id'],'go','2',$value['entries']['table_tennis']['go_women'], 'f','Table Tennis'):'0 (F)'; ?>
                                        </td>
                                        <td class="btt">
                                            <?php echo isset($value['entries']['table_tennis']['ngo_men']) ? setstr($class,$value['user_id'],'ngo','1',$value['entries']['table_tennis']['ngo_men'], 'm','Table Tennis'):'0 (M)'; ?>

                                            <?php echo isset($value['entries']['table_tennis']['ngo_women']) ? setstr($class,$value['user_id'],'ngo','2',$value['entries']['table_tennis']['ngo_women'], 'f','Table Tennis'):'0 (F)'; ?>
                                        </td>


                                    
                                        <td class="btt bbt-brt">
                                            <?php 

                                            //echo ($value['entries']['table_tennis']['all_men']);
                                            //echo (isset($value['entries']['badminton']['all_men']) + isset($value['entries']['badminton']['all_women']) + isset($value['entries']['table_tennis']['all_men']) + isset($value['entries']['table_tennis']['all_women'])); ?>

                                            <?php

                                             echo ((isset($value['entries']['all_men'])?$value['entries']['all_men']:0) + (isset($value['entries']['all_women'])?$value['entries']['all_women']:0));
                                                // echo (
                                                //     (isset($value['entries']['badminton']['all_men']) ? $value['entries']['badminton']['all_men'] : 0) +
                                                //     (isset($value['entries']['badminton']['all_women']) ? $value['entries']['badminton']['all_women'] : 0) +
                                                //     (isset($value['entries']['table_tennis']['all_men']) ? $value['entries']['table_tennis']['all_men'] : 0) +
                                                //     (isset($value['entries']['table_tennis']['all_women']) ? $value['entries']['table_tennis']['all_women'] : 0)
                                                // );
                                            ?>

                                        </td>
                                        <td class="hideOnPrint">
                                            <?php
                                            if ($class != 'class="emptea"')
                                            {
                                                ?>
                                                <div class="dropdown">
                                                    <button class="btn btn-xs btn-primary dropdown-toggle" type="button" data-toggle="dropdown">Action
                                                        <span class="caret"></span>
                                                    </button>
                                                    <ul class="dropdown-menu pull-right">
                                                        <!-- <li><a href="javascript:void(0);" data-key="<?php echo $key; ?>" class="nodlofcr">Nodal Officer</a></li> -->
                                                        <li><a href="javascript:void(0);" data-key="<?php echo $key; ?>" class="orgdtl">Organization Details</a></li>
                                                        <?php
                                                        if ($value['status'] == 'final_submit' && $value['mail_sent'] == 1)
                                                        {
                                                            ?>
                                                            <li><a href="<?php echo base_url('entryformpdf?event='.ce_event_slug().'&for='.base64_encode($value['user_id'])); ?>">Download Entry Form</a></li>
                                                            <?php
                                                        }
                                                        ?>
                                                        <?php
                                                         $event_id = ce_event_id();
                                                         if (($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo') &&  ($activeEventStatus = $this->_db->get_event_if_tournament_active($event_id))==1 && ($activeEventStatus = $this->_db->get_qualify_player_count_in_tournament($event_id,$value['user_id']))==0)
                                                        {
                                                            ?>
                                                        <li><a href="javascript:void(0);" data-key="<?php echo $key; ?>" class="removeodtlfinalsubmit">Remove Final Submit </a></li>
                                                            <?php 
                                                        }
                                                        ?>
                                                    </ul>
                                                </div>
                                                <?php
                                            }
                                            ?>
                                        </td>
                                        <?php
                                    }
                                    else
                                    {
                                        echo "<td colspan=\"7\" style=\"text-align:center;\">Registration details not completed</td>";
                                    }
                                    ?>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt15">&nbsp;</div>
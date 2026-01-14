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
                function setstr($class='',$user_id=0,$sport_id=0,$gender_id,$val='',$gender=NULL)
                {
                    if($class != 'class="emptea"')
                    {
                        $s = '<a class="hideOnPrint" href="'.base_url('registration-detail-cpo?event='.ce_event_slug().'&user='.$user_id.'&sport='.$sport_id.'&gender='.$gender_id).'">';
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
                        <a href="<?php echo base_url('registration-detail'); ?>" class="imprimir_gb"> Go Back</a>
                        <a href="<?php echo base_url('registration-detail-report?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Report</a>
                    </div>
                    <div class="Printheader">
                        <h4>
                            <span>8th<sup>th</sup> All India Police Archery Championship-2018</span>
                            <span>To Be Held at Siliguri w.e.f.-18<sup>th</sup> November to 23<sup>rd</sup></span>
                            <span>November-2019</span>
                        </h4>
                    </div>
                    <table class="table table-bordered" width="800px">
                        <thead>
                            <tr>
                                <th rowspan="2" width="5%">Sr.No</th>
                                <th rowspan="2" width="30%">State/CPO</th>
                                <th colspan="6" width="60%" style="text-align:center;">Event Entry</th>
                                <th rowspan="2" width="5%">Action</th>
                            </tr>
                            <tr>
                                <th width="13%">Team Champions</th>
                                <th width="13%">Open Singles</th>
                                <th width="13%">Open Doubles</th>
                                <th width="13%">Veteran Singles 50+</th>
                                <th width="13%">Veteran Doubles 50+</th>
                                <th width="5%">Total</th>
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
                                        <a href="<?php echo base_url('registration-detail-players?event='.ce_event_slug().'&user_id='.$value['user_id']); ?>" class="hideOnPrint"><?php echo $value['name']; ?></a>
                                        <span class="showOnPrint"><?php echo $value['name']; ?></span>
                                       </td>
                                    <?php
                                    if ($value['status'] == 'final_submit')
                                    {
                                        ?>
                                        <td class="btt bbt-blt">
                                            <?php echo setstr($class,$value['user_id'],'team_championship','1',$value['entries']['tc_men'], 'm'); ?>
                                            <?php echo setstr($class,$value['user_id'],'team_championship','2',$value['entries']['tc_women'], 'f'); ?>
                                        </td>
                                        <td class="btt">
                                            <?php echo setstr($class,$value['user_id'],'open_singles','1',$value['entries']['os_men'], 'm'); ?>
                                            <?php echo setstr($class,$value['user_id'],'open_singles','2',$value['entries']['os_women'], 'f'); ?>
                                        </td>
                                        <td class="btt">
                                            <?php echo setstr($class,$value['user_id'],'open_doubles','1',$value['entries']['od_men'], 'm'); ?>
                                            <?php echo setstr($class,$value['user_id'],'open_doubles','2',$value['entries']['od_women'], 'f'); ?>
                                        </td>
                                        <td class="btt">
                                            <?php echo setstr($class,$value['user_id'],'veteran_singles_50_plus','1',$value['entries']['vs_men'], 'm'); ?>
                                            <?php echo setstr($class,$value['user_id'],'veteran_singles_50_plus','2',$value['entries']['vs_women'], 'f'); ?>
                                        </td>
                                        <td class="btt">
                                            <?php echo setstr($class,$value['user_id'],'veteran_doubles_50_plus','1',$value['entries']['vd_men'], 'm'); ?>
                                            <?php echo setstr($class,$value['user_id'],'veteran_doubles_50_plus','2',$value['entries']['vd_women'], 'f'); ?>
                                        </td>
                                        <td class="btt bbt-brt">
                                            <?php echo ($value['entries']['all_men'] + $value['entries']['all_women']); ?>
                                        </td>
                                        <td>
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
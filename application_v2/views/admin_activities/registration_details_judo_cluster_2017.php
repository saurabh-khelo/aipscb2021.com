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
    .Prnt-page td:nth-child(12){display:none !important;}
    #tableDivInCenter > table > thead > tr:nth-child(1) > th:nth-child(5) {display:none !important;}
    }    
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php
                function setstr($class='',$user_id=0,$sport_id,$gender_id=0,$val='',$gender=NULL)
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
                        $s = $e = $a = $b = '';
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
                    </div>
                    <div class="Printheader">
                        <h4>2<sup>nd</sup> All India Police Judo Cluster Championship-2017</h4>
                        <span>(Judo, Gymnastics, Wushu &amp; Taekwondo)</span>
                        <small>to be held New Delhi w.e.f 17<sup>th</sup> to 21<sup>st</sup> April, 2018</small>
                    </div>
                    <table class="table table-bordered" width="800px">
                        <thead>
                            <tr>
                                <th rowspan="2" width="5%">Sr.No</th>
                                <th rowspan="2" width="26%">State/CPO</th>
                                <th colspan="4" width="32%" style="text-align: center;">Registration Details</th>
                                <th colspan="5" width="32%" style="text-align: center;">Event Entry</th>
                                <th rowspan="2" width="5%">Action</th>
                            </tr>
                            <tr>            
                                <th class="" width="5%">Gymnastics</th>
                                <th class="" width="9%">Judo&nbsp;&nbsp;&nbsp;</th>
                                <th class="" width="9%">Wushu</th>
                                <th class="" width="9%">Taekwondo</th>
                                <th class="" width="5%">Gymnastics</th>
                                <th class="" width="9%">Judo&nbsp;&nbsp;&nbsp;</th>
                                <th class="" width="9%">Wushu</th>
                                <th class="" width="9%">Taekwondo</th>
                                <th class="" width="5%">Total</th>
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
                                    <td><?php echo $value['name']; ?></td>
                                    <td class="btt bbt-blt">
                                        <?php echo $value['all']['men_gymnastics_count'], '<span style="font-size:11px"> (M)</span>'; ?>
                                    </td>
                                    <td class="btt">
                                        <?php echo $value['all']['men_judo_count'], '<span style="font-size:11px"> (M)</span>'; ?>
                                        <?php echo $value['all']['women_judo_count'], '<span style="font-size:11px"> (F)</span>'; ?>
                                    </td>
                                    <td class="btt">
                                        <?php echo $value['all']['men_wushu_count'], '<span style="font-size:11px"> (M)</span>'; ?>
                                        <?php echo $value['all']['women_wushu_count'], '<span style="font-size:11px"> (F)</span>'; ?>
                                    </td>
                                    <td class="btt bbt-brt">
                                        <?php echo $value['all']['men_taekwondo_count'], '<span style="font-size:11px"> (M)</span>'; ?>
                                        <?php echo $value['all']['women_taekwondo_count'], '<span style="font-size:11px"> (F)</span>'; ?>
                                    </td>
                                    <td class="btt bbt-blt">
                                        <?php echo setstr($class,$value['user_id'],'14','1',$value['entries']['men_gymnastics'],'m'); ?>
                                    </td>
                                    <td class="btt">
                                        <?php echo setstr($class,$value['user_id'],'38','1',$value['entries']['men_judo'],'m'); ?>
                                        <?php echo setstr($class,$value['user_id'],'38','2',$value['entries']['women_judo'],'f'); ?>
                                    </td>
                                    <td class="btt">
                                        <?php echo setstr($class,$value['user_id'],'41','1',$value['entries']['men_wushu'],'m'); ?>
                                        <?php echo setstr($class,$value['user_id'],'41','2',$value['entries']['women_wushu'],'f'); ?>
                                    </td>
                                    <td class="btt bbt-brt">
                                        <?php echo setstr($class,$value['user_id'],'27','1',$value['entries']['men_taekwondo'],'m'); ?>
                                        <?php echo setstr($class,$value['user_id'],'27','2',$value['entries']['women_taekwondo'],'f'); ?>
                                    </td>
                                    <td class="btt bbt-brt">
                                        <?php echo count($value['entries']['common_players']); ?>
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
                                                    <li><a href="javascript:void(0);" data-key="<?php echo $key; ?>" class="nodlofcr">Nodal Officer</a></li>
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
<?php
function setstr($class='',$user_id=0,$sport_id=0,$gender_id,$val='',$gender=NULL)
{
    if ($class != 'class="emptea"')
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

    if ($gender == NULL)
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
            return $val.' <span style="font-size:11px">('.ucwords($gender).')</span> ';
        }
        else
        {
            return $s.$val.$e.$a.$val.$b.' <span style="font-size:11px">('.ucwords($gender).')</span> ';
        }
    }
}
?>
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
    .Prnt-page td:nth-child(10){display:none !important;}
    #tableDivInCenter > table > thead > tr:nth-child(1) > th:nth-child(5) {display:none !important;}
    }    
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="Prnt-page" id="tableDivInCenter">
                    <div class="boton_imprimir">
                        <button type="button" class="imprimir">Print</button>
                        <a href="<?php echo base_url('registration-detail'); ?>" class="imprimir_gb"> Go Back</a>
                        <a href="<?php echo base_url('registration-detail-report?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Report</a>
                    </div>
                    <div class="Printheader">
                        <h4>
                            <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                            <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                            <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                        </h4>
                    </div>
                    <table class="table table-bordered" width="800px">
                        <thead>
                            <tr>
                                <th rowspan="2" width="5%">Sr.No</th>
                                <th rowspan="2" width="28%">State/CPO</th>
                                <th colspan="6" width="57%" style="text-align:center;">Event Entry</th>
                                <th rowspan="2" width="5%">Athletes & Dog Handlers<br><small>(Excl. Dogs)</small></th>
                                <th rowspan="2" width="5%">Action</th>
                            </tr>
                            <tr>
                                <th width="">Scientific Aids to Investigation Competition</th>
                                <th width="">Computer Awareness Competition</th>
                                <th width="">Anti Sabotage Check</th>
                                <th width="">Photography</th>
                                <th width="">Videography</th>
                                <th width="">Dog Competition<br><small>(Dogs)</small></th>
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
                                            <?php
                                            echo setstr($class,$value['user_id'],'sai_compt','1',$value['entries']['sai_compt']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'sai_compt','2',$value['entries']['sai_compt']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'cac','1',$value['entries']['cac']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'cac','2',$value['entries']['cac']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'asc','1',$value['entries']['asc']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'asc','2',$value['entries']['asc']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'photo','1',$value['entries']['photo']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'photo','2',$value['entries']['photo']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'video','1',$value['entries']['video']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'video','2',$value['entries']['video']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'dc','1',$value['entries']['dc']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'dc','2',$value['entries']['dc']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt bbt-brt">
                                            <?php echo 
                                            $value['entries']['all']['men'] + 
                                            $value['entries']['all']['women']; 
                                            ?>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-xs btn-primary dropdown-toggle" type="button" data-toggle="dropdown">
                                                    Action <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu pull-right">
                                                    <li><a href="javascript:void(0);" data-key="<?php echo $key; ?>" class="orgdtl">Organization Details</a></li>
                                                    <?php
                                                    if ($value['mail_sent'] == 1)
                                                    {
                                                        ?>
                                                        <li>
                                                            <a href="<?php echo base_url('entryformpdf?event='.ce_event_slug().'&for='.base64_encode($value['user_id'])); ?>">
                                                                Download Entry Form
                                                            </a>
                                                        </li>
                                                        <?php
                                                    }
                                                    if ($value['signed_doc_upld'] == 1)
                                                    {
                                                        ?>
                                                        <li>
                                                            <a href="<?php echo ($this->config->item('event_aipscb_url')).('plugins/ce_dwnld_vef?event='.ce_event_slug().'&for='.$value['user_id']); ?>">
                                                                Download Verified Entry Form
                                                            </a>
                                                        </li>
                                                        <?php
                                                    }
                                                    if ($value['preceipt_upld'] == 1)
                                                    {
                                                        ?>
                                                        <li>
                                                            <a href="<?php echo ($this->config->item('event_aipscb_url')).('plugins/ce_dwnld_pr?event='.ce_event_slug().'&for='.$value['user_id']); ?>">
                                                                Download Payment Receipt
                                                            </a>
                                                        </li>
                                                        <?php
                                                    }            
                                                     $event_id = ce_event_id();
                                                     if ($this->tank_auth->get_admin_access_role() === 'mas' &&  ($activeEventStatus = $this->_db->get_event_if_tournament_active($event_id))==1)
                                                    {
                                                        ?>
                                                    <li><a href="javascript:void(0);" data-key="<?php echo $key; ?>" class="removeodtlfinalsubmit">Remove Final Submit </a></li>
                                                        <?php 
                                                    }
                                                    ?>
                                                </ul>
                                            </div>
                                        </td>
                                        <?php
                                    }
                                    else if ($value['status'] == 'draft')
                                    {
                                        echo "<td colspan=\"8\" style=\"text-align:center;\">Final Submit is pending</td>";
                                    }
                                    else
                                    {
                                        echo "<td colspan=\"8\" style=\"text-align:center;\">Registration details not completed</td>";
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
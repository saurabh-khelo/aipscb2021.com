<?php
function setstr($class='',$user_id=0,$sport_id=0,$gender_id,$val='',$gender=NULL)
{
    if ($class != 'class="emptea"')
    {
        $s = '<a class="hideOnPrint" href="'.base_url('registration-detail-cpo-section?event='.ce_event_slug().'&user='.$user_id.'&sport='.$sport_id.'&gender='.$gender_id).'">';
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
                        <a href="<?php echo base_url('registration-detail-section'); ?>" class="imprimir_gb"> Go Back</a>
                        <a href="<?php echo base_url('registration-detail-report-section?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Report</a>
                    </div>
                    <div class="Printheader">
                        <?= get_event_details_info_by_event_id($event_id);?>
                    </div>
                    <table class="table table-bordered" width="800px">
                        <thead>
                            <tr>
                                <th rowspan="2" width="5%">Sr.No</th>
                                <th rowspan="2" width="28%">State/CPO</th>
                                <th colspan="6" width="57%" style="text-align:center;">Event Entry</th>
                                <th rowspan="2" width="5%">Horse Entry<br><small>(Horses)</small></th>
                                <th rowspan="2" width="5%">Athletes</th>
                                <th rowspan="2" width="5%">Horse Handlers</th>
                                <th rowspan="2" width="5%">Action</th>
                            </tr>
                            <tr>
                                <th width="">One Day Event</th>
                                <th width="">Dressage</th>
                                <th width="">Show Jumping</th>
                                <th width="">Tent Pegging</th>
                                <th width="">Mounted Police Duty Meet</th>
                                <th width="">Hacks</th>
                                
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
                                    <?php
                                    if ($value['status'] == 'final_submit')
                                    {
                                        ?>
                                        <td class="btt bbt-blt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'one_day_event','1',$value['entries']['one_day_event']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'one_day_event','2',$value['entries']['one_day_event']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'dressage','1',$value['entries']['dressage']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'dressage','2',$value['entries']['dressage']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'show_jumping','1',$value['entries']['show_jumping']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'show_jumping','2',$value['entries']['show_jumping']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'tent_pegging','1',$value['entries']['tent_pegging']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'tent_pegging','2',$value['entries']['tent_pegging']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'mounted_police_duty_meet','1',$value['entries']['mounted_police_duty_meet']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'mounted_police_duty_meet','2',$value['entries']['mounted_police_duty_meet']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'hacks','1',$value['entries']['hacks']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'hacks','2',$value['entries']['hacks']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt">
                                            <?php
                                            echo setstr($class,$value['user_id'],'horses','1',$value['entries']['horses']['men'], 'm');
                                            echo setstr($class,$value['user_id'],'horses','2',$value['entries']['horses']['women'], 'f');
                                            ?>
                                        </td>
                                        <td class="btt bbt-brt">
                                            <?php echo 
                                            $value['entries']['all']['men'] + 
                                            $value['entries']['all']['women'];
                                            ?>
                                        </td>
                                        <td class="btt bbt-brt">
                                            <?php echo isset($value['entries']['handler']['men']) + 
                                            isset($value['entries']['handler']['women']); 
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
                                                    if ($value['status'] == 'final_submit' && $value['mail_sent'] == 1)
                                                        {
                                                            ?>
                                                            <li><a href="<?php echo base_url('entryformpdf?event='.ce_event_slug().'&for='.base64_encode($value['user_id'])); ?>">Download Entry Form</a></li>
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
                                                     if (($this->tank_auth->get_admin_access_role() === 'mas' || $this->tank_auth->get_admin_access_role() === 'eo') &&  ($activeEventStatus = $this->_db->get_event_if_tournament_active($event_id))==1 && ($activeEventStatus = $this->_db->get_qualify_player_count_in_tournament($event_id,$value['user_id']))==0)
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
                                        echo "<td colspan=\"10\" style=\"text-align:center;\">Final Submit is pending</td>";
                                    }
                                    else
                                    {
                                        echo "<td colspan=\"10\" style=\"text-align:center;\">Registration details not completed</td>";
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
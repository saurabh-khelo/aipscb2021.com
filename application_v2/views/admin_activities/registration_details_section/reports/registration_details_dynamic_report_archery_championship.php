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
                        <a href="<?php echo base_url('registration-detail-section?event='.$_GET['event']); ?>" class="imprimir_gb"> Go Back</a>
                       
                    </div>
                    <div class="Printheader">
                        <h4>
                            <span><?php echo ce_event_text(); ?></span>
                            <small>Team Manager Report</small>
                        </h4>
                    </div>
                    <h2>Team Manager List</h2>
                    <table class="table table-bordered" width="800px">
                        <thead>
                            <tr>
                                <th width="5%">Sr.No</th>
                                <th width="30%">Team Manager Name</th>
                                <th width="30%">State/CPO</th>
                                <th width="10%">Rank</th>
                                <th width="25%">Contact No</th>
                               
                            </tr>
                            
                        </thead>
                        <tbody>
                            <?php
                            $I=0;
                            if(count($state_cpo)>0){
                            foreach ($state_cpo as $key => $value)
                            {
                                $I++;
                                
                                ?>
                                <tr>
                                    <td><?php echo $I; ?></td>
                                    <td><?php echo $value['team_manager_name']; ?></td>
                                    <td><?php echo $value['name']; ?></td>
                                    <td><?php echo $value['team_manager_designation']; ?></td>
                                    <td><?php echo $value['team_manager_mobile']; ?></td>
                                </tr>
                                <?php
                            }
                        }else{ ?>
                            <tr><td colspan="5" align="center">Team Manager List is not available</td></tr>
                       <?php }
                            ?>
                        
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt15">&nbsp;</div>
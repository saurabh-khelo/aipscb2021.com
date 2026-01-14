<style>
#doc_Ready_Not {margin-top: 30px;}
.doc_Ready {margin-top: 30px;}
.ascb_prnt + .ascb_prnt {margin-top: 40px;}
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="Prnt-page">
                    <div class="boton_imprimir">
                        <button type="button" class="imprimir"> Print</button>
                        <a href="<?php echo base_url('registration-detail?event='.ce_event_slug()); ?>" class="imprimir_gb"> Go Back</a>
                    </div>
                    <div class="Printheader">
                        <small>68<sup>th</sup> All India Police Wrestling Cluster-2019</small>
                        <small> at Madhuban(Karnal)</small>
                        <small>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</small>                      
                    </div>
                    <div class="ascb_prnt">
                        <div class="PrntPageHeader">
                            <h4>Organization Details</h4>
                        </div>
                        <div class="misDtlsTble">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td colspan="4">
                                            <span style="font-weight:normal;">State/CPO</span>
                                            <span style="padding-left:26px;"><?php echo $state_cpo['gov_org']->state_cpo_name; ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" width="50%">
                                            <span style="font-weight:normal;">Sport</span>
                                            <span style="padding-left:54px;"><?php echo $Sports; ?></span>
                                        </td>
                                        <td colspan="2" width="50%">
                                            <span style="font-weight:normal;">Gender</span>
                                            <span style="padding-left:15px;"><?php echo $Gender; ?></span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="ascb_prnt">
                        <div class="PrntPageHeader">
                            <h4>Player List</h4>
                        </div>
                        <div class="misDtlsTble">
                            <table class="table">
                                <thead>
                                    <tr><th colspan="3"></th></tr>
                                    <tr>
                                        <th style="font-weight:normal;">NAME</th>
                                        <th style="font-weight:normal;">PARTICIPATION</th>
                                        <th style="font-weight:normal;">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($state_cpo['players'] as $player)
                                    {
                                        $added_tournament = explode('|', $player->player_event);
                                        $name_of_tournament = '';

                                        foreach ($added_tournament as $tournament)
                                        {
                                            if (array_key_exists($tournament,$sports_details))
                                            {
                                                $tm_data = $sports_details[$tournament];

                                                if ($name_of_tournament == '')
                                                {
                                                    $name_of_tournament .= $tm_data['s_t'];
                                                    if ($tm_data['t2'])
                                                    {
                                                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                                                    }
                                                    else
                                                    {
                                                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                                                    }
                                                }
                                                else
                                                {
                                                    $name_of_tournament .= '<br>'.$tm_data['s_t'];
                                                    if ($tm_data['t2'])
                                                    {
                                                        $name_of_tournament .= ' ('.$tm_data['t2'].' - '.$tm_data['t'].')';
                                                    }
                                                    else
                                                    {
                                                        $name_of_tournament .= ' ('.$tm_data['t'].')';
                                                    }
                                                }
                                            }
                                        }

                                        if (in_array('kabaddi_cls_w18',$added_tournament))
                                        {
                                            if ($name_of_tournament == '')
                                            {
                                                $name_of_tournament .= 'Kabaddi';
                                            }
                                            else
                                            {
                                                $name_of_tournament .= '<br> Kabaddi';
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td><?php echo $player->player_name; ?></td>
                                            <td><?php echo $name_of_tournament; ?></td>
                                            <td><?php echo $player->status=='qualify' ? 'Qualified' : '-'; ?></td>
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
    </div>
</div>

<div class="mt15">&nbsp;</div>

<script>
    $(function() {
        $('body').on('click', '.imprimir', function(e) {
            print();
        })
    });
</script>
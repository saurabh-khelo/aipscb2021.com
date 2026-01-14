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
                        <span>13<sup>TH</sup> ALL INDIA POLICE SHOOTING (SPORTS)CHAMPIONSHIP-2019</span>
                        <span>Held At Pune,Maharashtra</span>
                        <span>(13<sup>TH</sup> JANAUARY TO 18<sup>TH</sup> JANAUARY, 2020)</span>
                    </div>

                    <div class="ascb_prnt">
                        <div class="PrntPageHeader">
                            <h4>Organization Details</h4>
                        </div>
                        <div class="misDtlsTble">
                            <table class="table table-bordered">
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
                            <table class="table table-bordered">
                                <thead>
                                    <tr><th colspan="4" style="border:0 !important;padding:0;"></th></tr>
                                    <tr>
                                        <th style="font-weight:normal;border-bottom-width:1px;border:0 !important;">NAME</th>
                                        <th style="font-weight:normal;border-bottom-width:1px;border:0 !important;">IMAGE</th>
                                        <th style="font-weight:normal;border-bottom-width:1px;border:0 !important;">EVENT</th>
                                        <th style="font-weight:normal;border-bottom-width:1px;border:0 !important;">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $event_aipscb_url = $this->config->item('event_aipscb_url');
                                    foreach ($state_cpo['players'] as $player)
                                    {
                                        ?>
                                        <tr>
                                            <td><?php echo $player->player_name; ?></td>
                                            <td>
                                                <?php
                                                if ($player->image_uploaded == 1)
                                                {
                                                    $img = ($event_aipscb_url).($player->image_path.$player->image_name);
                                                    $extn = end(explode('.', $player->image_path.$player->image_name));
                                                    $title = url_title($player->player_name,'_',true) . '.' . $extn;
                                                    ?>
                                                    <div class="image_container">
                                                        <span><img src="<?php echo $img; ?>" alt=""></span>
                                                        <a href="<?php echo $img; ?>" download="<?php echo $title; ?>" target="_blank" class="hideOnPrint btn btn-xs btn_text_white plain_green" title="Download Image">
                                                            <i class="fa fa-download" style="font-size: 12px;" aria-hidden="true"></i>
                                                        </a>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                foreach (explode('|', $player->player_event) as $selected_event)
                                                {
                                                    if (array_key_exists($selected_event,$sports_details))
                                                    {
                                                        echo $sports_details[$selected_event];
                                                        echo '<br>';
                                                    }
                                                }
                                                ?>
                                            </td>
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
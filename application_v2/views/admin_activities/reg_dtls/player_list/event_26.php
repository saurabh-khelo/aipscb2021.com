<style>
    #doc_Ready_Not {margin-top: 30px;}
    .doc_Ready {margin-top: 30px;}
    .ascb_prnt + .ascb_prnt {margin-top: 40px;}
    table.dataTable thead .sorting_asc {background-image: none;}
    div.dt-buttons {float: right;}
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="Prnt-page">
                    <div class="boton_imprimir">
                        <a href="<?php echo base_url('registration-detail?event='.ce_event_slug()); ?>" class="imprimir_gb">Go Back</a>
                    </div>
                    <div class="Printheader">                                                 
                            <span>68<sup>th</sup> All India Police Wrestling Cluster-2019</span>
                            <span>ORGANISED BY Haryana Plice</span>
                            <span>from  24<sup>th</sup> to 28<sup>th</sup> February, 2020</span>
                        
                    </div>
                    <div class="ascb_prnt">
                        <div class="PrntPageHeader">
                            <h4>Organization Details</h4>
                        </div>
                        <div class="misDtlsTble">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td>
                                            <span style="font-weight:normal;">State/CPO</span>
                                            <span style="padding-left:27px;"><?php echo $state_cpo; ?></span>
                                        </td>
                                        <td class="text-right hideOnPrint">
                                            <?php
                                            if ($players_ic > 0)
                                            {
                                                ?>
                                                Player Images 
                                                <a href="<?php echo base_url('players-images-zipped?event='.ce_event_slug().'&user_id='.$user_id); ?>" class="btn btn-sm btn_text_white plain_blue btn_m_lt">
                                                    <i class="fa fa-download" style="font-size: 12px;" aria-hidden="true"></i>
                                                    Download
                                                </a>
                                                <?php
                                            }
                                            ?>
                                        </td>
                                        
                                    </tr>
                                    <tr>
                                        <td class="text-right hideOnPrint" colspan="2">
                                            <?php
                                            if ($officers_ic > 0)
                                            {
                                                ?>
                                                Officer Images 
                                                <a href="<?php echo base_url('officers-images-zipped?event='.ce_event_slug().'&user_id='.$user_id); ?>" class="btn btn-sm btn_text_white plain_blue btn_m_lt">
                                                    <i class="fa fa-download" style="font-size: 12px;" aria-hidden="true"></i>
                                                    Download
                                                </a>
                                                <?php
                                            }
                                            ?>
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
                        <div class="misDtlsTble custom_dtable">
                            <table class="table" id="tabl_plyr_list">
                                <thead>
                                    <tr>
                                        <th style="font-weight:600;">NAME</th>
                                        <th style="font-weight:600;">RANK</th>
                                        <th style="font-weight:600;" class="text-right">IMAGE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (isset($players))
                                    {
                                        $event_aipscb_url = $this->config->item('event_aipscb_url');
                                        $prfx = $state_cpo.'_'.$event_id.'_';
                                        foreach ($players as $player)
                                        {
                                            ?>
                                            <tr>
                                                <td>
                                                    <?php echo $player->player_name; ?>
                                                </td>
                                                <td>
                                                    <?php echo $player->player_rank=='Other' ? $player->player_rank_text : $player->player_rank; ?>
                                                </td>
                                                <td class="text-right">
                                                    <?php
                                                    if ($player->image_uploaded == 1)
                                                    {
                                                        $img = ($event_aipscb_url).($player->image_path.$player->image_name);
                                                        $extn = end(explode('.', $player->image_path.$player->image_name));
                                                        $title = url_title($prfx.$player->player_name,'_',true) . '.' . $extn;
                                                       // echo $img;
                                                        ?>
                                                        <div class="image_container" style="justify-content:flex-end;">
                                                            <span><img src="<?php echo $img; ?>" alt=""></span>
                                                            <a href="<?php echo $img; ?>" download="<?php echo $title; ?>" target="_blank" class="hideOnPrint btn btn-xs btn_text_white plain_green" title="Download Image">
                                                                <i class="fa fa-floppy-o" style="font-size: 12px;" aria-hidden="true"></i>
                                                            </a>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        ?>
                                        <tr><td colspan="3" class="text-center">Players not registered</td></tr>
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
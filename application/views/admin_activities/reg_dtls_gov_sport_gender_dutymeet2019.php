<style>
    .ascb_prnt + .ascb_prnt {margin-top: 40px;}
</style>

<div id="doc_Ready_Not" class="container text-center m-t30">Loading...</div>

<div class="container doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="Prnt-page">
                    <div class="boton_imprimir">
                        <button type="button" class="imprimir"> Print</button>
                        <a href="<?php echo base_url('registration-detail?event='.ce_event_slug()); ?>" class="imprimir_gb"> Go Back</a>
                    </div>
                    <div class="Printheader">
                        <span>63<sup>RD</sup> ALL INDIA POLICE DUTY MEET - 2019</span>
                        <span>ORGANISED BY PUNJAB POLICE AT MAHARAJA RANJIT SINGH PUNJAB POLICE ACADEMY<BR>PHILLAUR ,DISTRICT JALANDHAR,PUNJAB</span>
                        <span>FROM 16<sup>TH</sup> TO 20<sup>TH</sup> March, 2020</span>
                    </div>
                    <div class="ascb_prnt">
                        <div class="PrntPageHeader">
                            <h4>Organization Details</h4>
                        </div>
                        <div class="misDtlsTble">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <td colspan="2">
                                            <span style="font-weight:normal;">State/CPO</span>
                                            <span style="padding-left:27px;"><?php echo $state_cpo['gov_org']->state_cpo_name; ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span style="font-weight:normal;">Sport</span>
                                            <span style="padding-left:57px;"><?php echo $Sports; ?></span>
                                        </td>
                                        <td>
                                            <span style="font-weight:normal;">Gender</span>
                                            <span style="padding-left:27px;"><?php echo $Gender; ?></span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php
                    if ($Sports=='Dog Competition')
                    {
                        ?>
                        <div class="ascb_prnt">
                            <div class="PrntPageHeader">
                                <h4>Dogs List</h4>
                            </div>
                            <div class="misDtlsTble">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th style="font-weight:normal;">NAME</th>
                                            <th style="font-weight:normal;">PARTICIPATION</th>
                                            <th style="font-weight:normal;">NAME & RANK OF DOG HANDLER</th>
                                            <th style="font-weight:normal;">STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($state_cpo['players'] as $player)
                                        {
                                            ?>
                                            <tr>
                                                <td><?php echo $player->player_name; ?></td>
                                                <td><?php echo $event_name[$player->player_id]; ?></td>
                                                <td>
                                                    <?php
                                                    $dog_hndlr = '';

                                                    if (isset($player->dog_hndlr_name)) {
                                                        $dog_hndlr .= $player->dog_hndlr_name;

                                                        if (isset($player->dog_hndlr_rank)) {
                                                            $dog_hndlr .= '('.$player->dog_hndlr_rank.')';
                                                        }
                                                    } else {
                                                        if (isset($player->dog_hndlr_rank)) {
                                                            $dog_hndlr .= $player->dog_hndlr_rank;
                                                        }
                                                    }

                                                    $dog_hndlr2 = '';

                                                    if (isset($player->dog_hndlr_name2)) {
                                                        if ($dog_hndlr == '') {
                                                            $dog_hndlr2 .= $player->dog_hndlr_name2;
                                                        } else {
                                                            $dog_hndlr2 .= '<br>'.$player->dog_hndlr_name2;
                                                        }

                                                        if (isset($player->dog_hndlr_rank2)) {
                                                            $dog_hndlr2 .= '('.$player->dog_hndlr_rank2.')';
                                                        }
                                                    } else {
                                                        if (isset($player->dog_hndlr_rank2)) {
                                                            $dog_hndlr2 .= '<br>'.$player->dog_hndlr_rank2;
                                                        }
                                                    }

                                                    echo $dog_hndlr.$dog_hndlr2;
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
                        <?php
                    }
                    else
                    {
                        ?>
                        <div class="ascb_prnt">
                            <div class="PrntPageHeader">
                                <h4>Player List</h4>
                            </div>
                            <div class="misDtlsTble">
                                <table class="table">
                                    <thead>
                                        <tr><th colspan="4"></th></tr>
                                        <tr>
                                            <th style="font-weight:normal;">NAME</th>
                                            <th style="font-weight:normal;">IMAGE</th>
                                            <th style="font-weight:normal;">PARTICIPATION</th>
                                            <th style="font-weight:normal;">STATUS</th>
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
                                                <td><?php echo $event_name[$player->player_id]; ?></td>
                                                <td><?php echo $player->status=='qualify' ? 'Qualified' : '-'; ?></td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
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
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
                        <h4>2<sup>nd</sup> All India Police Judo Cluster Championship-2017</h4>
                        <span>(Judo, Gymnastics, Wushu &amp; Taekwondo)</span>
                        <small>to be held New Delhi w.e.f 17<sup>th</sup> to 21<sup>st</sup> April, 2018</small>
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
                                            <span style="padding-left:15px;"><?php echo $state_cpo['gov_org']->state_cpo_name; ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" width="50%">
                                            <span style="font-weight:normal;">Sports</span>
                                            <span style="padding-left:35px;"><?php echo $Sports; ?></span>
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
                                        <th style="font-weight:normal;">EVENT</th>
                                        <th style="font-weight:normal;">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($state_cpo['players'] as $player)
                                    {
                                        ?>
                                        <tr>
                                            <td>
                                                <?php
                                                echo $player->first_name;
                                                echo isset($player->middle_name) ? ' '.$player->middle_name : '';
                                                echo isset($player->last_name) ? ' '.$player->last_name : '';
                                                ?>
                                            </td>
                                            <td><?php echo $event_name[$player->player_event]; ?></td>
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
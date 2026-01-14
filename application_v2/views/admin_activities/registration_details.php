<style>
    #doc_Ready_Not {margin-top: 30px;}
    .doc_Ready {margin-top: 30px;}
    /* list */
    .rd-event-list{margin: 10px;}
    .rd-event{margin: 5px;}
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <h4>Please choose an event from event list</h4>
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
             

                       <!-- -->
            <div class="panel panel-default panel_material">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h3 class="panel-title">
                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#year_2025" aria-expanded="true" aria-controls="year_2025">
                            2025
                        </a>
                    </h3>
                </div>
                <div id="year_2025" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <ul class="rd-event-list">
                                    <?php
                                    if(count(aipscb_events_list_2025())>0){
                                                foreach (aipscb_events_list_2025() as $event)
                                                {
                                                 echo '<li class="rd-event">';
                                                    echo '<a href="'.base_url('registration-detail-section?event='.$event['event_slug']).'">'.$event['event_name'].'</a>';
                                                    echo '</li>';
                                                }
                                     }else{
                                        echo "No Any Event Is Found In This Year.";
                                     }
                                ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <!-- -->
            <div class="panel panel-default panel_material">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h3 class="panel-title">
                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#year_2024" aria-expanded="false" aria-controls="year_2024">
                            2024
                        </a>
                    </h3>
                </div>
                <div id="year_2024" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <ul class="rd-event-list">
                                    <?php
                                    if(count(aipscb_events_list_2024())>0){
                                                foreach (aipscb_events_list_2024() as $event)
                                                {
                                                 echo '<li class="rd-event">';
                                                    echo '<a href="'.base_url('registration-detail-section?event='.$event['event_slug']).'">'.$event['event_name'].'</a>';
                                                    echo '</li>';
                                                }
                                     }else{
                                        echo "No Any Event Is Found In This Year.";
                                     }
                                ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel panel-default panel_material">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h3 class="panel-title">
                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#year_2023" aria-expanded="false" aria-controls="year_2023">
                            2023
                        </a>
                    </h3>
                </div>
                <div id="year_2023" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <ul class="rd-event-list">
                                    <?php
                                    if(count(aipscb_events_list_2023())>0){
                                                foreach (aipscb_events_list_2023() as $event)
                                                {
                                                 echo '<li class="rd-event">';
                                                    echo '<a href="'.base_url('registration-detail-section?event='.$event['event_slug']).'">'.$event['event_name'].'</a>';
                                                    echo '</li>';
                                                }
                                     }else{
                                        echo "No Any Event Is Found In This Year.";
                                     }
                                ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- -->
            <!-- -->
            <div class="panel panel-default panel_material">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h3 class="panel-title">
                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#year_2022" aria-expanded="false" aria-controls="year_2022">
                            2022
                        </a>
                    </h3>
                </div>
                <div id="year_2022" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <ul class="rd-event-list">
                                    <?php
                                    if(count(aipscb_events_list_2022())>0){
                                                foreach (aipscb_events_list_2022() as $event)
                                                {
                                                 echo '<li class="rd-event">';
                                                    echo '<a href="'.base_url('registration-detail-section?event='.$event['event_slug']).'">'.$event['event_name'].'</a>';
                                                    echo '</li>';
                                                }
                                     }else{
                                        echo "No Any Event Is Found In This Year.";
                                     }
                                ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- -->
            <div class="panel panel-default panel_material">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h3 class="panel-title">
                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#year_2021" aria-expanded="false" aria-controls="year_2021">
                            2021
                        </a>
                    </h3>
                </div>
                <div id="year_2021" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <ul class="rd-event-list">
                                    <?php
                                    if(count(aipscb_events_list_2021())>0){
                                                foreach (aipscb_events_list_2021() as $event)
                                                {
                                                 echo '<li class="rd-event">';
                                                    echo '<a href="'.base_url('registration-detail-section?event='.$event['event_slug']).'">'.$event['event_name'].'</a>';
                                                    echo '</li>';
                                                }
                                     }else{
                                        echo "No Any Event Is Found In This Year.";
                                     }
                                ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- -->
            <div class="panel panel-default panel_material">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h3 class="panel-title">
                        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#year_2019" aria-expanded="false" aria-controls="year_2019">
                            2019
                        </a>
                    </h3>
                </div>
                <div id="year_2019" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <ul class="rd-event-list">
                                    <?php
                                    if(count(aipscb_events_list_2019())>0){
                                                foreach (aipscb_events_list_2019() as $event)
                                                {
                                                 echo '<li class="rd-event">';
                                                    echo '<a href="'.base_url('registration-detail?event='.$event['event_slug']).'">'.$event['event_name'].'</a>';
                                                    echo '</li>';
                                                }
                                     }else{
                                        echo "No Any Event Is Found In This Year.";
                                     }
                                ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel panel-default panel_material">
                <div class="panel-heading" role="tab" id="headingTwo">
                    <h3 class="panel-title">
                        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#year_2018" aria-expanded="false" aria-controls="year_2018">
                            2018
                        </a>
                    </h3>
                </div>
                <div id="year_2018" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <ul class="rd-event-list">
                                    <?php
                                    if(count(aipscb_events_list_2018())>0){
                                                foreach (aipscb_events_list_2018() as $event)
                                                {
                                                 echo '<li class="rd-event">';
                                                 echo '<a href="'.base_url('registration-detail?event='.$event['event_slug']).'">'.$event['event_name'].'</a>';
                                                    echo '</li>';
                                                }
                                        }else{
                                                   echo "No Any Event Is Found In This Year.";
                                        }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt15">&nbsp;</div>
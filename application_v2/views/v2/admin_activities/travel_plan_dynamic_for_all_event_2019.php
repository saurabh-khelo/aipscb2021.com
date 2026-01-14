<style>
    #doc_Ready_Not {margin-top: 30px;}
    .doc_Ready {margin-top: 30px;}
    /*data-table*/
    div.dt-buttons {float: right;}
    td input[type="checkbox"] {cursor: pointer;}
</style>
<div id="doc_Ready_Not" class="container text-center">Loading...</div>
<div class="container mt15 doc_Ready" style="display:none;">
    <div class="page_card">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-left">
                
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 text-right">
                <button id="Reset_All" class="btn btn-xs custom_xs plain_red">Reset</button>
                <a href="<?php echo base_url('mis?event='.$_GET['event']); ?>" class="btn btn-xs custom_xs plain_red">Go Back</a>
               
                
            </div>
        </div>
        <div class="admin_form">
            <div class="row">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                    <label>State/CPO</label>
                    <select name="" id="Search_via_StateCPO" class="form-control Search_via" multiple="" data-placeholder="Select State/CPO">
                        <option value="" selected>All</option>
                        <?php echo $scpo_html; ?>
                    </select>
                </div>
            </div>
        </div>
      
    </div>
    <div class="page_card" style="margin-top: 30px;">
       
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-info hide" id="Result_Table_loading"></div>
        </div>
        
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="custom_dtable">
                   
                    <div id="Result_Table_InThis">
                        please select at least one option
                    </div>
                </div>
            </div>
        </div>
    </div>
   
</div>
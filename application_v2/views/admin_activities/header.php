<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1.0,user-scalable=no">
<meta name="description" content="">
<meta name="author" content="">
<link rel="shortcut icon" href="<?php echo base_url("assets/img/favicon.ico"); ?>">
<title><?php echo $title; ?></title>
<!-- Site font family starts -->
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap" rel="stylesheet">
<!-- Site font family starts -->
<?php foreach ($stylesheet as $css_path) { echo '<link rel="stylesheet" href="',base_url($css_path),'">'; } ?>
<style>
.m5{margin:5px}
.m10{margin:10px}
.mt10,.m-t-sm{margin-top:10px}
.mt15{margin-top:5px}
.chosen-container-multi .chosen-choices{max-height:65px;overflow:auto;}
.swal2-popup .swal2-title{font-size:1.5rem!important;font-weight:500!important;}
table.dataTable thead .sorting,table.dataTable thead .sorting_asc,table.dataTable thead .sorting_desc,table.dataTable thead .sorting_asc_disabled,table.dataTable thead .sorting_desc_disabled{background-position: center left!important;padding-left: 20px!important;}
[id^="er_"]{color:red;display:block;margin-top:5px;}
<?php if ($page==='aa_mis') { ?>
<?php } else if ($page==='aa_mis_ac2018' || $page==='aa_mis_fc2018' || $page==='aa_mis_bandc2018' || $page==='aa_mis_wrestlec2018' || $page==='aa_mis_shootingc2018' || $page==='aa_mis_aqua_cc_wp_c2018' || $page==='aa_mis_voly_c2018' || $page==='aa_mis_dutymeet_c2018' || $page==='aa_mis_dutymeet_c2018_dog_squad') { ?>
.dataTables_filter{display:none}
div.dt-buttons{float:right}
#Result_Table_InThis table.dataTable th:first-child{background-image:none;cursor:default;padding-left:10px!important}
#Result_Table_InThis table.dataTable th,#Result_Table_InThis table.dataTable td{padding:10px;}
.ptb5{padding-top:5px;padding-bottom:5px}
table,thead{width:100%}
.table-responsive{border:0}
<?php } else if ($page==='aa_notf_gnrl') { ?>
#example > thead > tr th:first-child{background:initial;padding:8px 10px !important;}
<?php } else if ($page==='aa_prs_rls') { ?>
th:nth-child(1){width:15%!important}/*15*/
th:nth-child(2){width:35%!important}/*50*/
th:nth-child(3){width:35%!important}/*85*/
th:nth-child(4){width:15%!important}/*100*/
.table_card table tbody tr td {word-break:break-all}
<?php } else if ($page==='aa_fcm') { ?>
.form_er_msg{color:#F00;}
.header_text_w_b{font-size:15px;font-weight:600;border-bottom:1px solid #ccc;margin-bottom:20px;}
.header_text{font-size:15px;font-weight:600;margin-bottom:20px;}
.modal-backdrop{background-color:rgba(0,0,0,0.4)}
.no-margin-lr{margin-left:0px;margin-right:0px;}
.no_br{border-radius:0px;}
textarea.resize_non{resize:none;}
<?php } else if ($page==='aa_vrf_crtf') { ?>
.binfo {/* background-color: #e7e7e7; */border-radius: 3px;/*border: 1px solid #ccc;*/display: inline-block;font-size: 12px;line-height: 1.5;padding: 1px 5px;}
th:nth-child(1){width:5%}
th:nth-child(2){width:20%}
th:nth-child(3){width:12%}
th:nth-child(4){width:19%}
th:nth-child(5){width:19%}
th:nth-child(6){width:17%}
th:nth-child(7){width:13%}
.dataTables_filter{display:none;}
#Result_Table_InThis table.dataTable th:first-child{background-image:none;cursor:default;padding-left:10px!important}
#Result_Table_InThis table.dataTable th,#Result_Table_InThis table.dataTable td{padding: 10px}
.filters_listDT .form-control{height:30px;}
<?php } else if ($page==='i_medal_w') { ?>
#Result_Table_wrapper .dataTables_filter{display:none}
#Result_Table_InThis table.dataTable th,#Result_Table_InThis table.dataTable td{padding: 10px}
table.dataTable th:first-child{background-image:none;cursor:default;}
.dz-success-mark,.dz-error-mark{display:none}
#Result_Table th:nth-child(1){width:8%!important}/*8*/
#Result_Table th:nth-child(2){width:18%!important}/*26*/
#Result_Table th:nth-child(3){width:18%!important}/*44*/
#Result_Table th:nth-child(4){width:10%!important}/*54*/
#Result_Table th:nth-child(5){width:18%!important}/*72*/
#Result_Table th:nth-child(6){width:18%!important}/*90*/
#Result_Table th:nth-child(7){width:10%!important}/*100*/
#table_imwList td:nth-child(3){text-align:center;}/*37*/
#form_update_DCertif div.note-toolbar.btn-toolbar{border-bottom:0px;margin-bottom:10px}
.plyer_details_list_certificate {position: relative;padding-left: 25px;}
.plyer_details_list_certificate:before {font-family: 'FontAwesome';content: "\f105";position: absolute;top: 0;left: 0;font-size: 18px;color: #2e3192;}
#table_imwList_wrapper .dt-buttons{float:right;}
span[id^='sprtxt']:empty:after{content:"Add Sport"}
<?php } else if ($page==='fs_index') { ?>
#doc_Ready_Not {margin-top: 30px;}
.doc_Ready {margin-top: 30px;}
.dt-buttons {float: right !important;}
.dataTables_filter {display: none;}
.page_card {display: inline-block; width: 100%; margin-top: 30px;}
.container:last-child .page_card {margin-bottom: 30px;}
.img-circle {max-width: 15%;}
table.dataTable th:first-child{background-image:none;cursor:default;}
.sugg_box {background-color: #f2f2f2;border: 1px solid #fff;margin-bottom: 40px;;position: absolute;z-index: 1;box-shadow: 0 6px 10px -4px rgba(0,0,0,.15);-webkit-box-shadow: 0 6px 10px -4px rgba(0,0,0,.15);-moz-box-shadow: 0 6px 10px -4px rgba(0,0,0,.15);-o-box-shadow: 0 6px 10px -4px rgba(0,0,0,.15);-ms-box-shadow: 0 6px 10px -4px rgba(0,0,0,.15);}
.sugg_box_close {cursor: pointer;position: absolute;}
.sugg_result_ul {border-top: 1px solid #fff;margin-bottom: 0px;max-height: 250px; overflow: auto;}
.sugg_result_li {border-bottom: 1px solid #fff;cursor: pointer;font-size: smaller;list-style: none;padding: 5px 5px 5px 10px;}
<?php } else if ($page==='fs_faq') { ?>
.page_card {display: inline-block; width: 100%; margin-top: 30px;}
.feedback_custom_table .table thead tr th:first-child {padding-left: 20px !important;}
.dataTables_filter {display: none;}
<?php } else if ($page==='fs_setting') { ?>
#doc_Ready_Not {margin-top: 30px;}
.doc_Ready {margin-top: 30px;}
.event_li {margin-left: 15px;padding: 5px;}
<?php } else if ($page==='fs_timeline') { ?>
#doc_Ready_Not {margin-top: 30px;}
.doc_Ready {margin-top: 30px;}
.page_card {display: inline-block; width: 100%; margin-bottom: 30px;}
.f-smaller {font-size: smaller;}
.img-circle {max-width: 40px;}
.switch-time {font-weight: normal;}
.note-editor.note-frame {border:0px;}
.panel-default>.panel-heading {color: #333; background-color: transparent; border-color: transparent;}
.note-editor.note-frame.panel {box-shadow: none;}
.note-editor.note-frame .note-statusbar {background-color: transparent; border: 0px;}
.note-editor.note-frame .note-editing-area .note-editable {background-color:#f5f5f5; margin-top: 15px;}
.tt-single-topic .tt-item-header .tt-item-info.info-top .tt-avatar-title a,
.tt-single-topic .tt-item-header .tt-item-info.info-top .tt-info-time {font-weight: normal;}
.force-text-left-swal h2.swal2-title {text-align: left !important;}
.fb_rating {font-size: 20px;}
/*.flpCrcleBox input[type='checkbox']:checked~.toggle,
.flpCrcleBox input[type='checkbox']:checked~.switch {background: #1cbbb4;}*/
<?php } else if ($page==='fs_acreate_post' || $page==='fs_updt_reply') { ?>
.note-editor.note-frame {border:0px;}
.panel-default>.panel-heading {color: #333; background-color: transparent; border-color: transparent;}
.note-editor.note-frame.panel {box-shadow: none;}
.note-editor.note-frame .note-statusbar {background-color: transparent; border: 0px;}
.note-editor.note-frame .note-editing-area .note-editable {background-color:#f5f5f5; margin-top: 15px;}
.note-editor.note-frame .note-placeholder {top: 15px; font-size: 16px; font-weight: normal;}
<?php } ?>
</style>
<script>window.ALSP={APP:{},f:{},v:{}};</script>
<script> $path = '<?php echo base_url(); ?>'; </script>
<?php foreach ($javascript as $js_path) { echo '<script src="',base_url($js_path),'"></script>'; } ?>
</head>
<body>
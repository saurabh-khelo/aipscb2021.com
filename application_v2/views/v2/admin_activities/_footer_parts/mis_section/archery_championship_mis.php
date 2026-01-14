

        var search_ = function (init){
            "use strict"
            this.kill = false
            this.luggage = {}
            this.options = $(".Search_via")
            this.table_DT = null
            this.table = function(makeTable){
                if (makeTable) {
                    $('#Result_Table_InThis').html($('<table/>',{id:'Result_Table', class:"table"}))
                }
                return $('#Result_Table')
            };
            this.destroyTable = function(makeTable){
                if (this.table_DT && this.table_DT.destroy) {
                    this.table_DT.destroy(1)
                    this.table_DT = null
                }
                if (makeTable) {
                    $('#Result_Table_InThis').html($('<table/>',{id:'Result_Table', class:"table"}))
                }
                return this;
            };
            this.getColumnsAndPostData = function(){
                var cols = []
                var post = {}
                cols.push({title: 'Sr.no'})
                cols.push({title: 'Name'})
                cols.push({title: 'Email'})
                cols.push({title: 'Contact No.'})
                cols.push({title: 'Tournament<br>Participated'})
                cols.push({title: 'Tournament<br>Qualified'})
                cols.push({title: 'Organization Name'})
                cols.push({title: 'Gender'})
                cols.push({title: 'Status'})
                cols.push({title: 'Action'})
                this.options.each(function(index, el) {
                    var s = $(el)
                    var i = s.attr('id')
                    var vl = s.val() && s.val().length ? s.val().length : false
                    if (i === 'Search_via_Gender' && vl > 0){
                        post['gender'] = s.val()
                    } else if (i === 'Search_via_Event' && vl > 0){
                        post['events'] = s.val()
                    } else if (i === 'Search_via_StateCPO' && vl > 0){
                        post['scpo'] = s.val()
                    }
                })

                var scpo = []/*$('#Search_via_StateCPO').combotreegrid('getValues');*/
                if (scpo.length>0) {
                    post['scpo'] = scpo
                }

                var name = $.trim($('#Search_via_Name').val())
                if (name.length>0) {
                    post['name'] = name
                }

                return [cols,post]
            };
            this.MisTableExtras = function(){
                $(".dataTables_filter input").addClass('form-control dtable_search')
                $(".dataTables_length select").addClass('form-control dtable_select')
            };
            this.makeTable = function(){
                var it = this
                it.MisTableExtras()
                if (it.kill) {
                    return false
                }
                it.destroyTable(1)

                it.ifSelectedAll()

                var colsData = it.getColumnsAndPostData()
                var cols = colsData[0]
                var postData = colsData[1]

                var piData = it.preInitData()

                it.table_DT = it.table().DataTable({
                    columnDefs: [{targets: [1,2,6], sortable: true},{targets: '_all', sortable: false}],
                    processing:true,serverSide: true,
                    "searching": false,
                    dom:'<"row"<"col-lg-12 col-md-12 col-sm-12 col-xs-12"Bflr>><"table-responsive ptb5 ms-table-border-grey"t><"row"<"col-lg-12 col-md-12 col-sm-12 col-xs-12"ip>>',buttons: [
                    {extend:'copy',exportOptions:{columns:piData.exOptCol},title:piData.dwnldText},
                    {extend:'excel',exportOptions:{columns:piData.exOptCol,stripNewlines:false},title:piData.dwnldText,filename:piData.dwnldText},
                    {extend:'pdf',exportOptions:{columns:piData.exOptCol,stripNewlines:false},customize:function(doc) {doc.pageOrientation='landscape';doc.content[0].text=piData.dwnldText;doc.styles.title.fontSize = 10},filename:piData.dwnldText},
                    {extend:'print',exportOptions:{columns:piData.exOptCol,stripHtml:false},title:'',messageTop:'<div class="Print_header">'+piData.dwnldText+'</div>'}
                    ],
                    lengthMenu:[10,20,50,100,500],
                    ajax:{

                        url : ALSP.f.path('mis_section?event=<?php echo ce_Slug_byId($event_id); ?>'),
                        type: "post",
                        data: postData,
                        error: function(){
                            $("#Result_Table_loading").addClass('hide')
                        },
                        beforeSend:function(){
                            $("#Result_Table_loading").removeClass('hide')
                        },
                        dataSrc:function(jSon){
                            $("#Result_Table_loading").addClass('hide')
                            var b = (jSon.data.length == 0)
                            $('.QlfyAll').attr('disabled', b).prop('checked', false)
                            $('#Qualify_InThis')[b?'addClass':'removeClass']('hide')
                            it.showSearchedCrieteria(postData)
                            return jSon.data
                        }
                    },
                    columns: cols
                })

                it.MisTableExtras()
                return it
            };
            this.setEventBySport = function(v){
                if (v && v.length && v.length > 0){
                    var d = [];
                    var h = [];
                    if (d[v]) {
                        h.push(d[v])
                    }
                    var e = $('#Search_via_Event')
                    e.html(h.join(' '))
                    e.trigger('chosen:updated')
                    /*this.kill = true*/
                }else{
                    /*this.kill = false*/
                }
                return this
            }
            this.ResetOrAll = function(bool){
                var it = this

                it.options.each(function(index, el) {
                    var i = $(el).attr('id')
                    if (i == 'Search_via_Sport'){
                        $(el).children('option').attr('selected',bool)
                        it.setEventBySport($(el).val())
                        $('#Search_via_Event').children('option').attr('selected',bool)
                    }else if (i == 'Search_via_StateCPO'){
                        $(el).val('')
                    }else if (i == 'Search_via_Event'){
                        $(el).val("")
                    }else if (i == 'Search_via_Gender'){
                        $(el).val(bool?'a':'a')
                    }
                }).trigger('chosen:updated')

                $('#Search_via_Name').val('')

                $('.cb_srch_colmn_togggle').attr('checked',false)
                /*$('#Search_via_StateCPO').combotreegrid('clear')*/

                return this
            }
            this.ifSelectedAll = function(){
                $('#Search_via_Event,#Search_via_StateCPO').each(function(index, el) {
                    var v = $(el).val()
                    var b = (v && v.length && v.length > 0)
                    if (b && $(el).attr('id') == 'Search_via_Event') {
                        var options = 'option[value!=""]'
                        var disabled = (v.indexOf("") != -1)
                    } else if (b && $(el).attr('id') == 'Search_via_StateCPO') {
                        var options = 'option[value!=""]'
                        var disabled = (v.indexOf("") != -1)
                    } else {
                        var options = 'option'
                        var disabled = false
                    }
                    $(el).children(options).attr('disabled',disabled)
                    $(el).trigger('chosen:updated')
                });
                return this
            }
            this.showSearchedCrieteria = function(p){
                $('div.srch_criteria span').hide().find('i.SCtext').html('')
                if ('object' === typeof p) {
                    var ifObject = function(a,b,id){
                        if ('object' !== typeof p[a]) return false
                        var h = []
                        for (var k in p[a]) if ('string' === typeof p[a][k] && 'string' === typeof b[p[a][k]]) h.push(b[p[a][k]])
                        if (h.length > 0) $(id).show().find('i.SCtext').html(h.join(', '))
                    }
                    var ifString = function(a,b,id){
                        if ('string' === typeof p[a] && 'string' === typeof b[p[a]]) {
                            $(id).show().find('i.SCtext').html(b[p[a]])
                        }
                    }
                    /* ifString('sport',<?php //echo $sports_ary; ?>,'#srch_criteriaSports')*/
                    if ('object' === typeof p['events'] && p['events'].indexOf("") !== -1) {
                        $('#srch_criteriaEvent').show().find('i.SCtext').html("All")
                    }
                    var e = <?php echo $evnt_ary; ?>;
                    if ('object' === typeof e) {
                        ifObject('events',e,'#srch_criteriaEvent')
                    }
                    var c = <?php echo $scpo_ary; ?>;
                    if ('object' === typeof c) {
                        ifObject('scpo',c,'#srch_criteriaStateCPO')
                    }
                    ifString('gender',{m:'Male',f:'Female',a:'All'},'#srch_criteriaGender')
                }
                return this
            }
            this.preInitData = function(){
                var d = {}
                d.dwnldText = 'AIPSCB - MIS Report'
                d.exOptCol = ':visible:not(:last)'
                return d
            }
            var it = this
            this.options
            .each(function(index, el) {
                $(el).chosen({placeholder_text_multiple: $(el).attr('placeholder')})
            })
            .change(function(e) {
                it.ifSelectedAll();
                it.makeTable()
            });

            if (init) {this.makeTable()}
        };
        ALSP.APP['search'] = new search_(1);
        $('body')
        .on('click', '#Reset_All', function(e) {
            ALSP.APP.search.ResetOrAll(false).makeTable()
        })
        .on('click', '.plr[data-key1][data-key2].btn1', function(e) {
            var p = $(this)
            var k1 = parseInt(p.attr('data-key1'))
            var k2 = parseInt(p.attr('data-key2'))
            if (!isNaN(k1) && !isNaN(k2) && k1>0 && k2>0) {
                $.ajax({
                    url: ALSP.f.path('ajax/pdtl_ac2018'),
                    type: 'POST',
                    dataType: 'JSON',
                    data: {param1: k1,param2: k2},
                    beforeSend:function(){
                        $('#exampleModal').modal('show')
                        $('#exampleModalLabel').html('Update Player Details')
                    },
                    success:function(jSon){
                        if (jSon.status==='success') {
                            $('#Body_exampleModal').html(jSon.msg)
                            $event_box = $('#player_details_edit #container_player_event')
                            $event = $('#player_details_edit #player_event')
                        } else if (jSon.status==='error') {
                            swal(jSon.msg,'','warning')
                            $('#exampleModal').modal('hide')
                        }
                    }
                })
            }
        })
        .on('change', '.QlfyAll', function(e) {
            $('.QlfyAll,.QlfyPlyr').prop('checked',$(this).is(':checked'))
            $('#Qualify_Players').attr('disabled',$('.QlfyPlyr:checked').length==0)
        })
        .on('change', '.QlfyPlyr', function(e) {
            $('#Qualify_Players').attr('disabled',$('.QlfyPlyr:checked').length==0)
        })
        .on('click', '#Qualify_Players', function(e) {
            var qlfy = $(this)
            if ($('.QlfyPlyr:checked').length>0) {
                swal({
                    type: 'info',
                    title: 'Once players are Qualified then the process cannot be undo!',
                    text: '',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                    showLoaderOnConfirm: true,
                    preConfirm: function() {
                        var q = []
                        $('.QlfyPlyr:checked').each(function(index, el) {
                            var k = $(el).attr('data-key')
                            if (k) {
                                k = parseInt(k)
                                if ( ! isNaN(k)) {
                                    q.push(k)
                                }
                            }
                        })
                        var t = $('#Qualify_Players_tm').val()
                        var g = $('#Qualify_Players_g').val()
                        if (q.length>0){
                            return new Promise(function(resolve) {
                                $.ajax({
                                    url: ALSP.f.path('qualify_section?event=<?php echo ce_Slug_byId($event_id); ?>'),
                                    type: 'POST',
                                    dataType: 'JSON',
                                    data: {param1:q,param2:t,param3:g},
                                    beforeSend:function(){
                                        $('.QlfyPlyr,.QlfyAll').attr('disabled', true)
                                        qlfy.attr('disabled', true).text('Processing ...')
                                    },
                                    success:function(jSon){
                                        $('.QlfyPlyr,.QlfyAll').attr('disabled', false).prop('checked', false)
                                        qlfy.attr('disabled', false).text('Qualify for Event')
                                        if (jSon.status==='success') {
                                            ALSP.APP.search.makeTable()
                                            swal(jSon.msg,'','success')
                                        } else if (jSon.status==='error') {
                                            swal(jSon.msg,'','warning')
                                        }
                                    }
                                })
                            })
                        }
                    },
                    allowOutsideClick: function () {
                        !swal.isLoading()
                    }
                })
            }
        })
        .on('click','.updt_crnt_ctgr_get',function(){
            var plyr = $(this);
            var iconHtml = '<i class="far fa-edit mis-table-action-edit-button"></i>';
            $.ajax({
                url: ALSP.f.path('updt_crnt_ctgr_get_section?event=<?php echo ce_Slug_byId($event_id); ?>'),
                type: 'POST',
                dataType: 'json',
                data: {param1: plyr.attr('data-key'), param2: plyr.attr('data-key2')},
                beforeSend: function(){
                    plyr.html(iconHtml)
                },
                error: function(){
                    <!-- plyr.text('Edit Details') -->
                    ALSP.f.fade_msg("Oops!!!\nSome error occurred,\nPlease try again later","warning")
                },
                success: function(jSon){
                    <!-- plyr.text('Edit Details') -->
                    if (jSon.status==='success') {
                        $('#Body_exampleModal').html(jSon.data)
                        $('#Label_exampleModal').html('Update Tournament Details').addClass('mis-modal-title-custom');
                        $('#Footer_exampleModal').removeClass('hide')
                        $('#Footer_exampleModal_1').attr({'disabled': false, 'type': 'submit', 'form': 'updt_crnt_ctgr_set'}).text('Update Details').addClass('mis-modal-update-btn');
                        $('#Footer_exampleModal_0').attr('disabled', false).text('Close').addClass('mis-modal-close-btn');
                        $('#exampleModal').modal('show')
                        setTimeout(function(){
                            $('#updt_crnt_ctgr_set select').chosen()
                        },500)
                    } else if (jSon.status==='error') {
                        ALSP.f.fade_msg(jSon.msg,"warning")
                    }
                }
            })
        })
        .on('submit','form#updt_crnt_ctgr_set',function(e){
            e.preventDefault()
            var plyr = $(this)
            $.ajax({
                url: ALSP.f.path('updt_crnt_ctgr_set_section?event=<?php echo ce_Slug_byId($event_id); ?>'),
                type: 'POST',
                dataType: 'json',
                data: plyr.serialize(),
                beforeSend: function(){
                },
                error: function(){
                    ALSP.f.fade_msg("Oops!!!\nSome error occurred,\nPlease try again later","warning")
                },
                success: function(jSon){
                    if (jSon.status==='success') {
                        ALSP.APP.search.makeTable()
                        $('#exampleModal').modal('hide')
                        ALSP.f.fade_msg(jSon.msg,"success")
                    } else if (jSon.status==='error') {
                        ALSP.f.fade_msg(jSon.msg,"warning")
                    }
                }
            })
        })
        .on('hidden.bs.modal', '#exampleModal', function(e) {
            $('#Label_exampleModal').html('Loading...')
            $('#Body_exampleModal').html('Loading...')
            $('#Footer_exampleModal').addClass('hide')
            $('#Footer_exampleModal_0').attr('disabled', true).text('Loading...')
            $('#Footer_exampleModal_1').attr({'disabled': true, 'type': 'button', 'form': ''}).text('Loading...')
        })


        // filter above and bottom same
        $('#Search_via_Gender').change(function(){
            var vl = $(this).val()
            $('#Qualify_Players_g').val(vl=='m'?1:(vl=='f'?2:'')).trigger('chosen:updated').change()
        });
 
        $('#Search_via_Event').change(function(){
            var vl = $(this).val()
            var v = vl ? vl[vl.length-1] : ''
            $('#Qualify_Players_tm').val(v).trigger('chosen:updated').change()
        });

        $('#Qualify_Players_g,#Qualify_Players_tm').chosen({
            allow_single_deselect: true
        })
    
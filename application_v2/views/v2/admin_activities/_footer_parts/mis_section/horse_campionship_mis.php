var search_bTG_ = {};
var search_ = function(init){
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
    this.ifSelectedAll = function(){
        //'#Search_via_Event,
        $('#Search_via_StateCPO').each(function(index, el) {
            var v = $(el).val()
            var b = (v && v.length && v.length > 0)
            /*if (b && $(el).attr('id') == 'Search_via_Event') {
                var options = 'option[value!=""]'
                var disabled = (v.indexOf("") != -1)
            } else*/ if (b && $(el).attr('id') == 'Search_via_StateCPO') {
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
    this.getColumnsAndPostData = function(){
        var cols = []
        var post = {}
        cols.push({title: 'Sr.no'})
        cols.push({title: 'Name of the Horse'})
        cols.push({title: 'Horse Handler <br> Name & Rank'})
        cols.push({title: 'Date of Birth'})
        /*cols.push({title: 'Tournament<br>Participated'})*/
        /*cols.push({title: 'Tournament<br>Qualified'})*/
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
            }/* else if (i === 'Search_via_EventSports' && vl > 0){
                post['sport'] = s.val()
            } else if (i === 'Search_via_Event' && vl > 0){
                post['events'] = s.val()
            } */else if (i === 'Search_via_StateCPO' && vl > 0){
                post['scpo'] = s.val()
            }
        })

        post['qlfd'] = ($('#q_or_p').is(':checked')?'1':'0')

        return [cols,post]
    };
    this.preInitData = function(){
        var d = {}
        d.dwnldText = 'AIPSCB - MIS Report (Horse Competition)'
        d.exOptCol = ':visible:not(:first):not(:last)'
        return d
    }
    this.resetBtnActiveState = function(postData){
        /*var boola = ('object' !== typeof postData.gender && postData.gender==='a' ? true : false);
        var boolb = ('undefined' !== typeof postData.scpo && postData.scpo.length == 1 && postData.scpo[0] === "" ? true : false);
        var boolc = ('undefined' === typeof postData.sport)
        $('#Reset_All').attr('disabled',(boola && boolb && boolc))*/
    }
    this.beforeTableGenereted = function(jQobj){
        var jQobjId = jQobj.attr('id')
        if ('function' === typeof search_bTG_[jQobjId]) {
            search_bTG_[jQobjId](jQobj)
        }
    }
    this.tableExtras = function(){
        $(".dataTables_filter input").addClass('form-control dtable_search')
        $(".dataTables_length select").addClass('form-control dtable_select')
    };
    /*this.setEventBySport = function(v){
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
        /*}else{*/
            /*this.kill = false*/
       /* }
        return this
    }*/
    this.resetOrAll = function(bool){
        var it = this

        it.options.each(function(index, el) {
            var i = $(el).attr('id')
            /*if (i == 'Search_via_EventSports'){
                $(el).val('')
            }else*/ if (i == 'Search_via_StateCPO'){
                $(el).val('')
            }else if (i == 'Search_via_Gender'){
                $(el).val('a')
            }
        }).trigger('chosen:updated')

        $('.toggle_column_cb').prop('checked', true)

        it.makeTable().toggleShowHideColmn(false,null,false)

        return it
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
            /*ifObject('sport',<?php echo $evnt_ary; ?>,'#srch_criteriaEventSports')
            if ('object' === typeof p['events'] && p['events'].indexOf("") !== -1) {
                $('#srch_criteriaEvent').show().find('i.SCtext').html("All")
            }*/
            var c = <?php echo $scpo_ary; ?>;
            if ('object' === typeof c) {
                ifObject('scpo',c,'#srch_criteriaStateCPO')
            }
            ifString('gender',{m:'Male',f:'Female',a:'All'},'#srch_criteriaGender')
        }
        return this
    }
    this.toggleShowHideColmn = function(boolColmn,boolElm,boolPreserve){
        var it = this

        if (boolPreserve) {
            $('.toggle_column_cb').each(function(index,el){
                var column = $(el).attr('data-column')
                if ( ! isNaN(parseInt(column))) {
                    it.table_DT.column(column).visible($(el).is(':checked'))
                }
            })
        } else {
            if (boolElm === true || boolElm === false) {
                $('.toggle_column_cb').each(function(index,el){
                    $(el).attr('checked',boolElm)
                    var column = $(el).attr('data-column')
                    if ( ! isNaN(parseInt(column))) {
                        it.table_DT.column(column).visible(boolColmn)
                    }
                })
            } else {
                $('.toggle_column_cb').each(function(index,el){
                    var column = $(el).attr('data-column')
                    if ( ! isNaN(parseInt(column))) {
                       //// it.table_DT.column(column).visible($(el).is(':checked'))
                    }
                })
            }
        }
    }
    this.makeTable = function(){
        var it = this
        it.tableExtras()
        if (it.kill) {
            return false
        }
        it.destroyTable(1)

        it.ifSelectedAll()

        var colsData = it.getColumnsAndPostData()
        var cols = colsData[0]
        var postData = colsData[1]

        var piData = it.preInitData()

        it.resetBtnActiveState(postData)

        it.table_DT = it.table().DataTable({
            columnDefs: [{targets: [1,3,6], sortable: true},{targets: '_all', sortable: false}],
            processing:true,serverSide: true,
            searching:false,
            dom:'<"row"<"col-lg-12 col-md-12 col-sm-12 col-xs-12"Bflr>><"table-responsive ptb5 ms-table-border-grey"t><"row"<"col-lg-12 col-md-12 col-sm-12 col-xs-12"ip>>',buttons: [
            <!-- {extend:'copy',exportOptions:{columns:piData.exOptCol},title:piData.dwnldText}, -->
            <!-- {extend:'excel',exportOptions:{columns:piData.exOptCol,stripNewlines:false},title:piData.dwnldText,filename:piData.dwnldText}, -->
            <!-- {extend:'pdf',exportOptions:{columns:piData.exOptCol,stripNewlines:false},customize:function(doc) {doc.pageOrientation='landscape';doc.content[0].text=piData.dwnldText;doc.styles.title.fontSize = 10},filename:piData.dwnldText}, -->
            <!-- {extend:'print',exportOptions:{columns:piData.exOptCol,stripHtml:false},title:'',messageTop:'<div class="Print_header">'+piData.dwnldText+'</div>'} -->
            ],
            lengthMenu:[10,20,50,100,500],
            ajax:{
                url : ALSP.f.path('mis_section?event=<?php echo ce_event_slug() ?>&section=horses-list'),
                type: "post",
                data: postData,
                beforeSend:function(){
                    $("#Result_Table_loading").removeClass('hide')
                },
                error:function(){
                    ALSP.f.fade_msg("Some error occurred!\nPlease try again later",'error')
                    $("#Result_Table_loading").addClass('hide')
                },
                dataSrc:function(jSon){
                    $("#Result_Table_loading").addClass('hide')
                    var b = (jSon.data.length == 0)
                    $('.QlfyAll').attr('disabled', b).prop('checked', false)
                    $('#Qualify_InThis')[b?'addClass':'removeClass']('hide')
                    $('div.dt-buttons button.dt-button').attr('disabled',b)
                    it.showSearchedCrieteria(postData)
                    return jSon.data
                }
            },
            columns: cols
        })

        it.tableExtras()
        return it
    };
    var it = this
    this.options
    .each(function(index, el) {
        $(el).chosen({placeholder_text_multiple: $(el).attr('placeholder'),allow_single_deselect: true})
    })
    .change(function(e) {
        it.beforeTableGenereted($(this))
        it.ifSelectedAll()
        it.makeTable().toggleShowHideColmn(false,null,true);
    });

    if (init) {
        this.makeTable()
    }
};

ALSP.APP['search'] = new search_(1);
ALSP.APP.search.toggleShowHideColmn(false,null,false);

$('body')
.on('click', '#Reset_All', function(e) {
    ALSP.APP.search.resetOrAll(false)
})
.on('click','.toggle_column_cb', function (e) {
    var column = ALSP.APP.search.table_DT.column( $(this).attr('data-column') )
    column.visible( $(this).is(':checked') )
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
    swal({
        type: 'info',
        title: 'Once participants are Qualified then the process cannot be undo!',
        text: '',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        showLoaderOnConfirm: true,
        preConfirm: function() {
            var q = []
            var postData = {}

            $('.QlfyPlyr:checked').each(function(index, el) {
                var k = $(el).attr('data-key')
                if (k) {
                    k = parseInt(k)
                    if ( ! isNaN(k)) {
                        q.push(k)
                    }
                }
            })

            postData.param1 = q
            postData.param2 = $('#Search_via_EventSports').val()

            return new Promise(function(resolve) {
                $.ajax({
                    url: ALSP.f.path('qualify_section?event=<?php echo ce_event_slug() ?>&section=horses-list'),
                    type: 'POST',
                    dataType: 'JSON',
                    data: postData,
                    beforeSend:function(){
                        $('.QlfyPlyr,.QlfyAll').attr('disabled', true)
                        qlfy.attr('disabled', true).text('Processing ...')
                    },
                    error:function(){
                        ALSP.f.fade_msg("Some error occurred!\nPlease try again later",'error')
                        $('.QlfyPlyr,.QlfyAll').attr('disabled', false).prop('checked', false)
                        qlfy.attr('disabled', false).text('Qualify for Event').attr('disabled',$('.QlfyPlyr:checked').length==0)
                    },
                    success:function(jSon){
                        $('.QlfyPlyr,.QlfyAll').attr('disabled', false).prop('checked', false)
                        qlfy.attr('disabled', false).text('Qualify for Event')
                        if (jSon.status==='success') {
                            ALSP.f.fade_msg(jSon.msg,'success')
                        } else if (jSon.status==='error') {
                            ALSP.f.fade_msg(jSon.msg,'error')
                        }
                        ALSP.APP.search.makeTable().toggleShowHideColmn(false,null,false)
                        console.group('Report:')
                        console.log(jSon.data)
                        console.log(':Ends')
                        console.groupEnd();
                        qlfy.attr('disabled',$('.QlfyPlyr:checked').length==0)
                    }
                })
            })
        },
        allowOutsideClick: function() {
            !swal.isLoading()
        }
    })
})
.on('click','.updt_crnt_ctgr_get',function(){
    var plyr = $(this);
    var iconHtml = '<i class="far fa-edit mis-table-action-edit-button"></i>';
    $.ajax({
        url: ALSP.f.path('updt_crnt_ctgr_get_section?event=<?php echo ce_event_slug() ?>&section=horses-list'),
        type: 'POST',
        dataType: 'json',
        data: {param1: plyr.attr('data-key'), param2: plyr.attr('data-key2')},
        beforeSend:function(){
            plyr.html(iconHtml)
        },
        error:function(){
            ALSP.f.fade_msg("Some error occurred!\nPlease try again later",'error')
            plyr.html(iconHtml)
        },
        success:function(jSon){
            plyr.html(iconHtml)
            if (jSon.status==='success') {
                $('#Body_exampleModal').html(jSon.data)
                $('#Label_exampleModal').html('Update Horse Details' + '<br><a href="javascript:;" class="close close_player_modal mrgin_minus_top" style="color:#000 !important;" data-dismiss="modal" aria-label="Close"><i class="fa fa-times" aria-hidden="true"></i></a>')
                $('#Footer_exampleModal').removeClass('hide')
                $('#Footer_exampleModal_1').attr({'disabled': false, 'type': 'submit', 'form': 'updt_crnt_ctgr_set'}).text('Update Details').addClass('btn-sm btn_text_white plain_green').removeClass('btn-primary')
                $('#Footer_exampleModal_0').attr('disabled', false).text('Cancel').addClass('btn-sm btn_text_white plain_red').removeClass('btn-default')
                $('#exampleModal').modal('show')
                setTimeout(function(){
                    $('#updt_crnt_ctgr_set select').chosen({allow_single_deselect: true})
                },500)
            } else if (jSon.status==='error') {
                ALSP.f.fade_msg(jSon.msg,'error')
            }
        }
    })
})
.on('submit','form#updt_crnt_ctgr_set',function(e){
    e.preventDefault()
    var plyr = $(this)
    $.ajax({
        url: ALSP.f.path('updt_crnt_ctgr_set_section?event=<?php echo ce_event_slug() ?>&section=horses-list'),
        type: 'POST',
        dataType: 'json',
        data: plyr.serialize(),
        beforeSend:function(){
            $('button#Footer_exampleModal_1[type="submit"][form="updt_crnt_ctgr_set"]').attr('disabled', true).text('Processing...')
        },
        error:function(){
            ALSP.f.fade_msg("Some error occurred!\nPlease try again later",'error')
            $('button#Footer_exampleModal_1[type="submit"][form="updt_crnt_ctgr_set"]').attr('disabled', false).text('Update Details')
        },
        success:function(jSon){
            if (jSon.status==='success') {
                ALSP.APP.search.makeTable().toggleShowHideColmn(false,null,false)
                $('#exampleModal').modal('hide')
                ALSP.f.fade_msg(jSon.msg,"success")
            } else if (jSon.status==='error') {
                ALSP.f.fade_msg(jSon.msg,'error')
                $('button#Footer_exampleModal_1[type="submit"][form="updt_crnt_ctgr_set"]').attr('disabled', false).text('Update Details')
            }
        }
    })
})
.on('hidden.bs.modal', '#exampleModal', function(e) {
});
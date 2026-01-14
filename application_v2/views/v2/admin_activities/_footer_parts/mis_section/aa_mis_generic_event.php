     
    var bsModal = {
        val: 0,
        reset: function(){this.val=0},
        set: function(arg1){this.val=arg1},
        equalTo: function(arg1){return this.val==arg1}
    }
        var getCatg = function(s,g){
            var ary = <?php echo isset($scategories_ary)?$scategories_ary:json_encode(array()); ?>;
            if (ary[s] && ary[s][g]) {
                var ctgObj = ary[s][g]
                var ctgAry = []
                for (i in ctgObj) {
                    ctgAry.push('<option value="'+i+'">'+ctgObj[i]+'</option>')
                }
                var ctgStr = ctgAry.join(' ')
                return ctgStr
            }
            return ''
        };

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
                } else if (i === 'Search_via_EventSports' && vl > 0){
                    post['sport'] = s.val()
                } else if (i === 'Search_via_Event' && vl > 0){
                    post['events'] = s.val()
                } else if (i === 'Search_via_StateCPO' && vl > 0){
                    post['scpo'] = s.val()
                }
            })
            post['qlfd'] = ($('#q_or_p').is(':checked')?'1':'0') 
            return [cols,post]
        };
        this.MisTableExtras = function(){
            $(".dataTables_filter input").addClass('form-control dtable_search')
            $(".dataTables_length select").addClass('form-control dtable_select')
        };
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
                            it.table_DT.column(column).visible($(el).is(':checked'))
                        }
                    })
                }
            }
        }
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
                    url : ALSP.f.path('mis_section?event=<?php echo ce_event_slug() ?>'),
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
                        $('div.dt-buttons button.dt-button').attr('disabled',b)
                        it.showSearchedCrieteria(postData)
                        return jSon.data
                    }
                },
                columns: cols
            })

            .on('draw',function () {
                if ($('#q_or_p').is(':checked')) {
                  
                    create_lb_ck.setCheckBox()
                }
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
            $('#Search_via_EventSports').val('').trigger('chosen:updated')
            $('#Search_via_Event').html('').attr('disabled',true).trigger('chosen:updated')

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
                /* ifString('sport',echo $sports_ary;,'#srch_criteriaSports')*/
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
            $(el).chosen({placeholder_text_multiple: $(el).attr('placeholder'),allow_single_deselect: true})
        })
        .change(function(e) {
            var noAction = [];
            if (noAction.indexOf($(this).attr('id')) !== -1) {
                return;
            }
            it.ifSelectedAll();
            it.makeTable()
        });

        if (init) {
            this.makeTable()
        }
    };

    //change for leaderboard
    var create_lb_ck = {
        plyrNames: {},
        setCheckBox: function () { 
           
            var bool = 0
            if (docCookies.hasItem('clb')) {
                var clb = JSON.parse(docCookies.getItem('clb'))
                //var event = 'watersports'
                var event = $('#Search_via_Event').val()
                for (i in clb.plyr) {
                    if (event && i != event) {
                        continue
                    }
                    if (clb.plyr[i]) {
                        var p = clb.plyr[i].split('|')
                        for (j in p) {
                            //console.log(p[j]);
                            $('.QlfyPlyr[data-key="'+(p[j])+'"]').attr('checked', true)
                            bool++
                        }
                    }
                }
            }
            $('#create_lb').attr('disabled', bool===0);
        },
        setPlayersName: function () {
            var it = this
            $('#qoa_splyrs').hide()

            if (docCookies.hasItem('clb')) {
                var clb = JSON.parse(docCookies.getItem('clb'))
               
                for (i in clb.plyr) {
                    if (clb.plyr[i]) {
                        var p = clb.plyr[i].split('|')
                        if (it.plyrNames==null) {
                            $('#txt_'+i).html(p.length)
                        } else {
                            var pl = []
                            for (j in p) {
                                pl.push(it.plyrNames[p[j]])
                            }
                            $('#txt_total'+i).html(pl.join(', '))
                        }
                    } else {
                        $('#txt_'+i).html(0)
                    }
                }

                $('#qoa_splyrs').show()
            }

            return this
        },
        setPlayers: function () {
            var it = this
          
          
            
          if ($('#q_or_p').is(':checked')) {
                var event = $('#Search_via_Event').val()
                //var event='watersports';
                if ( ! event) {
                    ALSP.f.fade_msg("Please select an Event/Team in search criteria\nbefore Selecting Players",'error')
                    return false
                }
              
                var q = []
                var qn = {}

                $('.QlfyPlyr:checked').each(function(index, el) {
                    var k = $(el).attr('data-key')

                    if (k) {
                        k = parseInt(k)
                        if ( ! isNaN(k)) {
                            q.push(k)
                            it.plyrNames[k] = $(el).parents('tr').find('td:nth-child(2)').text()
                        }
                    }
                })

                if ( ! docCookies.hasItem('clb')) {
                    var clb = {ntr:'',evnt:'',colm:'',cstyl:'',plyr:{sai_compt:'',asc:'',cac:'',photo:'',video:''}}
                    clb.plyr[event] = q.join('|')
                    //clb.evnt = event
                    clb.evnt = event
                    docCookies.setItem('clb',JSON.stringify(clb))
                } else {
                    var clb = JSON.parse(docCookies.getItem('clb'))
                    clb.plyr[event] = q.join('|')
                    //clb.evnt = event
                    clb.evnt = event
                    docCookies.setItem('clb',JSON.stringify(clb))
                }
            }

            it.setPlayersName()

            return this
        },
        makeColm: function(colmName) {
            var divAry = []
            var colmDataOptn = function(){
                slctd = arguments[0]||''
                var val = {
                    '':'Leave Blank',
                    'player_name':'Name of Athlete',
                    'player_rank':'Rank of Athlete',
                    'player_chst':'Chest No. of Athlete',
                    'scpo_name':'State/CPO Name'
                }
                var optn = []
                for (var i in val) {
                    if (slctd && slctd == i) {
                        optn.push('<option value="'+i+'" selected>'+val[i]+'</option>')
                    } else {
                        optn.push('<option value="'+i+'">'+val[i]+'</option>')
                    }
                }
                return optn.join('')
            }
            for (i in colmName) {
                if (colmName[i]) {
                    if (colmName[i][0]) {
                        divAry.push('<tr class="lb_rpt_colmnbx"><td><i class="glyphicon glyphicon-move manejar_reordenar"></i></td><td><input type="text" name="lb_rpt_colmn[]" class="lb_rpt_colmn form-control input-sm" placeholder="Enter Column Name" value="'+colmName[i][0]+'" /></td><td><select class="form-control input-sm">'+colmDataOptn(colmName[i][1])+'</select></td><td><i class="glyphicon glyphicon-remove lb_rpt_close"></i></td></tr>')
                    } else {
                        divAry.push('<tr class="lb_rpt_colmnbx"><td><i class="glyphicon glyphicon-move manejar_reordenar"></i></td><td><input type="text" name="lb_rpt_colmn[]" class="lb_rpt_colmn form-control input-sm" placeholder="Enter Column Name" /></td><td><select class="form-control input-sm">'+colmDataOptn()+'</select></td><td><i class="glyphicon glyphicon-remove lb_rpt_close"></i></td></tr>')
                    }
                }
            }
            return divAry.join('')
        }
    };
    var modalCloseAlt = function(){
        if (bsModal.equalTo(1)) {
            if ($('#rootwizard').bootstrapWizard('currentIndex') > 0) {
                swal({
                    type: 'info',
                    title: "Are you sure?\nYou will loose all unsaved data!",
                    text: '',
                    showCancelButton: true,
                    confirmButtonText: 'Cancel',
                    cancelButtonText: 'Stay',
                    preConfirm: function() {
                        $('#exampleModal').modal('hide')
                    },
                    allowOutsideClick: function() {
                        !swal.isLoading()
                    }
                })
            } else {
                $('#exampleModal').modal('hide')
            }
        } else {
            $('#exampleModal').modal('hide')
        }
    }


    ALSP.APP['search'] = new search_(1);
    $('body')
    .on('click', '#Reset_All', function(e) {
        ALSP.APP.search.ResetOrAll(false).makeTable()
    })
    .on('change', '.QlfyAll', function(e) {
        $('.QlfyAll,.QlfyPlyr').prop('checked',$(this).is(':checked'))
        $('#Qualify_Players').attr('disabled',$('.QlfyPlyr:checked').length==0)
    })
    // .on('change', '.QlfyPlyr', function(e) {
    //     $('#Qualify_Players').attr('disabled',$('.QlfyPlyr:checked').length==0)
    // })
    .on('click', '.QlfyPlyr', function(e) {
        if ($('#q_or_p').is(':checked') && ( ! $('#Search_via_EventSports').val())) {
            ALSP.f.fade_msg("Please select an Event/Team in search criteria\nbefore Selecting Players",'error')
            return false
        }
    })
    .on('change', '.QlfyPlyr', function(e) {
        if ($('#q_or_p').is(':checked')) {
            $('#Qualify_Players,#create_lb').attr('disabled',$('.QlfyPlyr:checked').length==0)
        } else {
            $('#Qualify_Players').attr('disabled',$('.QlfyPlyr:checked').length==0)
        }
        create_lb_ck.setPlayers()
    })


    .on('click', '#Qualify_Players', function(e) {
        var qlfy = $(this)
        /*if ($('.QlfyPlyr:checked').length>0) {*/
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
                    var c = $('#Qualify_Players_tm_ct').val()
                    var team = $('#Qualify_Players_tm_team').val()
                    /*if (q.length>0){*/
                        return new Promise(function(resolve) {
                            $.ajax({
                                url: ALSP.f.path('qualify_section?event=<?php echo ce_event_slug() ?>'),
                                type: 'POST',
                                dataType: 'JSON',
                                data: {param1:q,param2:g,param3:t,param4:c,param5:team},
                                beforeSend:function(){
                                    $('.QlfyPlyr,.QlfyAll').attr('disabled', true)
                                    qlfy.attr('disabled', true).text('')
                                },
                                error:function(){ALSP.f.fade_msg("Some error occurred! \nPlease try again later",'warning')},
                                success:function(jSon){
                                    $('.QlfyPlyr,.QlfyAll').attr('disabled', false).prop('checked', false)
                                    qlfy.attr('disabled', false).text('Qualify for Event')
                                    if (jSon.status==='success') {
                                        swal(jSon.msg,'','success')
                                    } else if (jSon.status==='error') {

                                        swal(jSon.msg,'','warning')
                                        $('#Qualify_Players').attr('disabled',true);
                                    }
                                        ALSP.APP.search.makeTable()
                                }
                            })
                        })
                    /*}*/
                },
                allowOutsideClick: function () {
                    !swal.isLoading()
                }
            })
        /*}*/
    })

    .on('change', '#Search_via_Event', function(e) {
        /* top to bottom */
        var sport = $(this).val()
        var g = $('#Search_via_Gender').val()
       // var html = getCatg(sport,g)
        //$('#Search_via_Event').attr('disabled',(!html)).html(html).trigger('chosen:updated')
        /*** hide/show leaderboard button **/
        /*var s = $('#Search_via_EventSports')
        var sv = s.val()
        var showleaderboard = ['pencak_silat','taolu','yoga','karate','swimming','commando','cycling','shooting','taekwondo','gymnastics','weight_lifting','body_building','athletics','kayaking','rowing','canoeing','tennis']
        if (showleaderboard.indexOf(sv) === -1) {
            $("#show_hide_leaderboard").hide();
        }else{
            $("#show_hide_leaderboard").show();
        } */
        /*** hide/show leaderboard button **/

        if ($('#q_or_p').is(':checked')) {
            
            if ( ! docCookies.hasItem('clb')) {
                var clb = {ntr:'',evnt:'',colm:'',cstyl:'',plyr:{sai_compt:'',asc:'',cac:'',photo:'',video:''}}
                clb.evnt = sport
                docCookies.setItem('clb',JSON.stringify(clb))
            } else {
                var clb = JSON.parse(docCookies.getItem('clb'))
                clb.evnt = sport
                docCookies.setItem('clb',JSON.stringify(clb))
            }
        }
    })

    .on('click','.updt_crnt_ctgr_get',function(){
        var plyr = $(this)
        var iconHtml = '<i class="far fa-edit mis-table-action-edit-button"></i>';
        $.ajax({
            url: ALSP.f.path('updt_crnt_ctgr_get_section?event=<?php echo ce_event_slug() ?>'),
            type: 'POST',
            dataType: 'json',
            data: {param1: plyr.attr('data-key'), param2: plyr.attr('data-key2')},
            beforeSend: function(){
                plyr.html(iconHtml)
            },
            error: function(){
                 plyr.html(iconHtml);
                ALSP.f.fade_msg("Oops!!!\nSome error occurred,\nPlease try again later","warning")
            },
            success: function(jSon){
                 plyr.html(iconHtml);
                if (jSon.status==='success') {
                    $('#Body_exampleModal').html(jSon.data)
                    $('#Label_exampleModal').html('Update Tournament Details').addClass('mis-modal-title-custom');
                    $('#Footer_exampleModal').removeClass('hide')
                    $('#Footer_exampleModal_1').attr({'disabled': false, 'type': 'submit', 'form': 'updt_crnt_ctgr_set'}).text('Update Details').addClass('mis-modal-update-btn');
                    $('#Footer_exampleModal_0').attr('disabled', false).text('Close').addClass('mis-modal-close-btn');
                    $('#exampleModal').modal('show')
                    setTimeout(function(){
                        $('#updt_crnt_ctgr_set select').chosen({allow_single_deselect: true})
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
            url: ALSP.f.path('updt_crnt_ctgr_set_section?event=<?php echo ce_event_slug() ?>'),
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


    .on('change', '#q_or_p', function(e) {
            var qop = $(this)
          
            if (qop.is(':checked')) {
             
                if ($('#q_or_p').is(':checked')) {
                    if ( ! docCookies.hasItem('clb')) {
                        var clb = {ntr:'',evnt:'',colm:'',cstyl:'',plyr:{sai_compt:'',asc:'',cac:'',photo:'',video:''}}
                        clb.evnt = event
                        docCookies.setItem('clb',JSON.stringify(clb))
                    } else {
                        
                        var clb = JSON.parse(docCookies.getItem('clb'))
                        clb.evnt = event
                        docCookies.setItem('clb',JSON.stringify(clb))
                    }
                }


                $('#create_lb').attr('disabled', $('.QlfyPlyr:checked').length==0)
                $('#q_or_p_sall').attr('disabled', false)
                $('#lb_forge').show()
                $('#Qualify_InThis').hide()

            } else {
                $('#q_or_p_sall').attr({'disabled': false,'checked': false})
                $('#create_lb').attr('disabled', true);
                $('#lb_forge').hide()
                $('#Qualify_InThis').show()
            }
            ALSP.APP.search.makeTable().toggleShowHideColmn(false,null,false)
            create_lb_ck.setPlayersName()
        })
        .on('click', '#q_or_p_sall', function(e) {
            // console.log("ffafa");
            if ( ! $('#Search_via_Event').val()) {
                ALSP.f.fade_msg("Please select an Event/Team in search criteria\nbefore Selecting Players",'error')
                return false
            }
        })
        .on('change', '#q_or_p_sall', function(e) {
            var qsall = $(this)
            $('.QlfyPlyr').prop('checked', qsall.is(':checked'))
            $('#create_lb').attr('disabled',$('.QlfyPlyr:checked').length==0)
            create_lb_ck.setPlayers()
        })
        .on('click', '#create_lb', function(e) {
            if ( ! $('#Search_via_EventSports').val()) {
                ALSP.f.fade_msg("Please select an Event/Team in search criteria\nbefore Selecting Players",'error')
                return false
            }

            if ( ! docCookies.hasItem('clb')) {
                ALSP.f.fade_msg("Please select an Event/Team in search criteria\nand select players\nto Create Leader Board",'error')
                return false
            } else {
                var clb = JSON.parse(docCookies.getItem('clb'))
                clb.colm = ''
                docCookies.setItem('clb',JSON.stringify(clb))
                var evntName = $('#Search_via_EventSports option[value="'+clb.evnt+'"]').text()
                var sportName = $('#Search_via_EventSports option:selected').text()
                var label = ': <br><small>(' + evntName + '<span id="lb_modal_gt"></span>)</small>'
                var label='<br><small>( '+ sportName +' Tournament <span id="lb_modal_gt"></span>)</small>'
                var event_sports_nm = $('#Search_via_EventSports option:selected').text()
                //var event_category = $('#Qualify_Players_tm_ct option:selected').text()
                var event_category = $('#Qualify_Players_tm_ct').val()
                var event_sports_nm = event_sports_nm; 
                event_sports_nm = event_sports_nm.replace(/^./, event_sports_nm[0].toUpperCase()); 
                var event_gender = $('#Qualify_Players_g').val()
           }

            var modalHtml
            ='<div id="rootwizard" style="display: none;">'
            +'    <ul>'
            +'        <li><a href="#tab1" data-toggle="tab">Leader Board Type</a></li>'
            +'        <li><a href="#tab2" data-toggle="tab">Table Column</a></li>'
            +'        <li><a href="#tab3" data-toggle="tab">Table Format</a></li>'
            +'        <li><a href="#tab4" data-toggle="tab">Leader Board Details</a></li>'
            +'    </ul>'
            +'    <div class="tab-content">'
            +'        <div class="tab-pane" id="tab1">'
            +'            <div class="admin_form">'
            +'                <div class="form-group">'
            +'                     <label class="wizard_radio_label m-b-t10">Select Leader Board type</label>'
            +' <input type="hidden" name="lb_sport_test" value="'+event_sports_nm+'" />'
            +'                     <div class="site_radio">'
            +'                          <span class="custom_radio">'
            +'                              <input type="radio" name="lb_type" class="lb_type" value="individual" />'
            +'                              <label>Individual</label>'
            +'                          </span>'
            +'                          <span class="custom_radio">'
            +'                              <input type="radio" name="lb_type" class="lb_type" value="team" />'
            +'                              <label>Team</label>'
            +'                          </span>'
            +'                      </div>'
            +'                 </div>'
            +'            </div>'
            +'        </div>'
            +'        <div class="tab-pane" id="tab2">'
            +'             <table class="table table-striped wizard_table">'
    +'                <thead><tr><th>Re-Order</th><th>Text in Column</th><th>Import Data</th><th></th></tr></thead>'
    +'                <tbody class="lb_rpt_inpbx">'+create_lb_ck.makeColm([['State/CPO','scpo_name'],['Name','player_name'],['Rank','player_rank'],[null]])+'</tbody>'
    +'                <tfoot><tr><td colspan="4" class="text-right"><button id="lb_rpt_btn" class="btn btn-sm btn_text_white plain_green"><i class="fa fa-plus icon_p_rt5" aria-hidden="true"></i>Add More</button></td></tr></tfoot>'
    +'            </table>'
            +'        </div>'
            +'        <div class="tab-pane" id="tab3">'
            +'            <div class="admin_form">'
            +'                 <div class="form-group">'
            +'                     <label class="wizard_radio_label m-b-t10">Select format of table</label>'
            +'                     <div class="site_radio">'
            +'                          <span class="custom_radio">'
            +'                              <input type="radio" name="lb_skin_type" class="lb_skin_type" value="m" />'
            +'                              <label>Group</label>'
            +'                          </span>'
            +'                          <span class="custom_radio">'
            +'                              <input type="radio" name="lb_skin_type" class="lb_skin_type" value="s" />'
            +'                              <label>Individual</label>'
            +'                          </span>'
            +'                      </div>'
            +'                 </div>'
            +'                 <div class="form-group" id="lb_skin_type_demo"></div>'
            +'            </div>'
            +'        </div>'
            +'        <div class="tab-pane" id="tab4">'
            +'            <div class="feedback_admin_form">'
            +'                <div class="form-group form_row">'
            +'                     <span class="has-float-label">'
            +'                         <input type="text" name="lb_title" id="lb_title" placeholder="Enter Title" class="form-control" form="cr_lb_form" value="<?php echo ce_event_text(); ?>" />'
            +'                         <label for="lb_title">Enter Title</label>'
            +'                     </span>'
            +'                </div>'
            +'                <div class="form-group form_row">'
            +'                     <span class="has-float-label">'
            +'                         <textarea name="lb_desc" id="lb_desc" placeholder="Enter Description" rows="7" class="form-control" form="cr_lb_form"></textarea>'
            +'                         <label for="lb_desc">Enter Description</label>'
            +'                     </span>'
            +'                </div>'
            +'                <div class="form-group form_row">'
            +'                     <span class="has-float-label">'
            +'                         <input type="text" name="lb_sport" id="lb_sport" placeholder="Enter Sport" class="form-control" form="cr_lb_form" value="'+event_sports_nm+'" />'
            +' <input type="hidden" id="lb_event_category" name="lb_event_category" value="'+event_category+'" form="cr_lb_form" />'
            +' <input type="hidden" id="lb_event_gender" name="lb_event_gender" value="'+event_gender+'" form="cr_lb_form" />'
            +'                         <label for="lb_sport">Enter Sport</label>'
            +'                     </span>'
            +'                </div>'
            +'                <form action="'+(ALSP.f.path('create-leaderboard?event=<?php echo ce_event_slug() ?>'))+'" id="cr_lb_form" method="POST"></form>'
            +'            </div>'
            +'        </div>'
            +'        <ul class="pager wizard margin_0 leaderboard_wizard_navs">'
            +'            <li class="previous"><a href="javascript:;">Previous</a></li>'
            +'            <li class="next"><a href="javascript:;">Next</a></li>'
            +'        </ul>'
            +'    </div>'
            +'</div>'
            $('#Header_exampleModal').addClass('modal_padding')
            $('#Body_exampleModal').html(modalHtml).addClass('modal_padding')
            $('#Label_exampleModal').html('Create Leader Board' + label + '<a href="javascript:;" class="close close_player_modal mrgin_minus_top" style="color:#000 !important;" data-dismiss="modal" aria-label="Close"><i class="fa fa-times" aria-hidden="true"></i></a>')
            $('#Footer_exampleModal').removeClass('hide').addClass('modal_padding')
            $('#Footer_exampleModal_1').hide().addClass('btn-sm btn_text_white plain_green').removeClass('btn-primary')
            $('#Footer_exampleModal_0').attr('disabled', false).text('Cancel').addClass('btn-sm btn_text_white plain_red').removeClass('btn-default')
            $('#exampleModal').modal({show: true, keyboard: false, backdrop: 'static'})
            bsModal.set(1)
        })


        .on('click', '.lb_rpt_close', function() {
            if ($('.lb_rpt_colmn').length == 1) {
                ALSP.f.fade_msg('Minimum 1 Column Name is required','error')
            } else {
                var close = $(this)
                var row = close.parents('.lb_rpt_colmnbx')
                if (row.find('input').val() || row.find('select').val()) {
                    swal({
                        type: 'info',
                        title: 'Are you sure?',
                        text: '',
                        showCancelButton: true,
                        confirmButtonText: 'Remove',
                        cancelButtonText: 'Cancel',
                        preConfirm: function() {
                            row.remove()
                        },
                        allowOutsideClick: function() {
                            !swal.isLoading()
                        }
                    })
                } else {
                    row.remove()
                }
            }
        })
        .on('click', '#lb_rpt_btn', function() {
            $('#rootwizard .lb_rpt_inpbx').append(create_lb_ck.makeColm([[null]]))
            $('.lb_rpt_colmn:last').focus()
        })
        .on('change', '.lb_skin_type', function() {
            var vl = $(this).val()
            if (vl=='s') {
                var tbl = '<table class="table table-bordered"><thead><tr><th>State/CPO</th><th>Name of Athlete</th></tr></thead><tbody><tr><td>CRPF</td><td>Player Name</td></tr><tr><td>CRPF</td><td>Player Name</td></tr><tr><td>BSF</td><td>Player Name</td></tr><tr><td>BSF</td><td>Player Name</td></tr></tbody></table>'
            } else if (vl=='m') {
                var tbl = '<table class="table table-bordered"><thead><tr><th>State/CPO</th><th>Name of Athlete</th></tr></thead><tbody><tr><td rowspan="2">CRPF</td><td>Player Name</td></tr><tr><td>Player Name</td></tr><tr><td rowspan="2">BSF</td><td>Player Name</td></tr><tr><td>Player Name</td></tr></tbody></table>'
            } else {
                var tbl = ''
            }
            $('#lb_skin_type_demo').html('Example: ' + tbl)
        })
        .on('click', '#Label_exampleModal>.close_player_modal', function(e) {
            modalCloseAlt()
        })
        .on('click', '#Footer_exampleModal_0', function(e) {
            modalCloseAlt()
        })
        .on('click', '#Footer_exampleModal_1', function(e) {
            if (bsModal.equalTo(1)) {
                e.preventDefault()
                var title = $.trim($('#lb_title').val())
                var desc = $.trim($('#lb_desc').val())
                var sport = $.trim($('#lb_sport').val())
                var err = ''
                if ( ! title) {
                    err += "\nTitle field is required\n"
                }
                if ( ! desc) {
                    err += "\nDescription field is required\n"
                }
                if ( ! sport) {
                    err += "\nSport field is required\n"
                }
                if (err != '') {
                    ALSP.f.fade_msg(err,'error')
                    return false
                }
                swal({
                    type: 'info',
                    title: 'Are you sure?',
                    text: '',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                    showLoaderOnConfirm: true,
                    preConfirm: function() {
                        $('#cr_lb_form').submit()
                    },
                    allowOutsideClick: function() {
                        !swal.isLoading()
                    }
                })
            }
        })
        .on('shown.bs.modal', '#exampleModal', function(e) {
            if (bsModal.equalTo(1)) {
                $('#rootwizard').show().bootstrapWizard({
                    onNext: function(tab, navigation, index) {
                        if (index==1) {
                            if ( ! $('.lb_type:checked').val()) {
                                ALSP.f.fade_msg('Please select Leader Board type','error')
                                return false
                            }
                        } else if (index==3) {
                            if ( ! $('.lb_skin_type:checked').val()) {
                                ALSP.f.fade_msg('Please select a Format','error')
                                return false
                            }
                        } else if (index==4) {
                            var all_empty = true
                            var all_empty2 = true
                            $('.lb_rpt_colmn').each(function(index, el) {
                                var vl = $.trim($(el).val())
                                if (vl) {
                                    var vl2 = $.trim($(el).parents('tr.lb_rpt_colmnbx').find('select').val())
                                    if (vl2) {
                                        all_empty2 = false
                                    }
                                    all_empty = false
                                    return
                                }
                            });
                            if (all_empty) {
                                ALSP.f.fade_msg('Minimum 1 Column Name is required','error')
                                return false
                            }
                            if (all_empty2) {
                                ALSP.f.fade_msg("All Columns cannot be \"Blank Column\"",'error')
                                return false
                            }
                        }
                    },
                    onTabShow: function(tab, navigation, index) {
                        $('#Footer_exampleModal_1').attr('disabled',true).hide()
                        var lbTyp = $('.lb_type:checked').val()
                        if (index == 1) {
                            $('#rootwizard .lb_rpt_inpbx').sortable({axis:'y',handle:'.manejar_reordenar',opacity: 0.5})
                            if (lbTyp == 'team') {
                                $('.lb_rpt_colmn[value="Name"]').parents('.lb_rpt_colmnbx').remove()
                                $('.lb_rpt_colmn[value="Rank"]').parents('.lb_rpt_colmnbx').remove()
                                $('.lb_rpt_colmn[value="Chest No."]').parents('.lb_rpt_colmnbx').remove()
                                if ($('.lb_rpt_colmn').length == 0) {
                                    $('#rootwizard .lb_rpt_inpbx').append(create_lb_ck.makeColm([[null]]))
                                }
                            } else if (lbTyp == 'individual') {
                                
                                if ($('.lb_rpt_colmn[value="Rank"]').length == 0) {
                                    $('#rootwizard .lb_rpt_inpbx').prepend(create_lb_ck.makeColm([['Rank','player_rank']]))
                                }
                                if ($('.lb_rpt_colmn[value="Name"]').length == 0) {
                                    $('#rootwizard .lb_rpt_inpbx').prepend(create_lb_ck.makeColm([['Name','player_name']]))
                                }
                            }
                            $('#lb_modal_gt').text(' -' + $('.lb_type:checked').siblings('label').text())
                        } else if (index == 3) {
                            var colmns = []
                            $('.lb_rpt_colmn').each(function(index, el) {
                                var vl = $.trim($(el).val())
                                if (vl) {
                                    var vl2 = $.trim($(el).parents('tr.lb_rpt_colmnbx').find('select').val())
                                    var vl2_str = vl2 ? vl2 : ''
                                    colmns.push([vl,vl2_str])
                                }
                            });
                            if (docCookies.hasItem('clb')) {
                                var clb = JSON.parse(docCookies.getItem('clb'))
                                clb.ntr = lbTyp
                                clb.colm = colmns
                                clb.cstyl = $('.lb_skin_type:checked').val()
                                docCookies.setItem('clb',JSON.stringify(clb))
                            }
                            $('#Footer_exampleModal_1').attr('disabled',false).text('Create Leader Board').show()
                        } else {
                            if ($('#rootwizard .lb_rpt_inpbx').sortable('instance')) {
                                $('#rootwizard .lb_rpt_inpbx').sortable('destroy')
                            }
                        }
                    },
                    onTabClick: function() {
                        return false
                    }
                });
                $('#Footer_exampleModal_0, #Label_exampleModal>.close_player_modal').removeAttr('data-dismiss')
            } else {
                $('#Footer_exampleModal_0, #Label_exampleModal>.close_player_modal').attr('data-dismiss','modal')
            }
        })
        .on('hidden.bs.modal', '#exampleModal', function(e) {
            bsModal.reset()
            $('#Footer_exampleModal_1').show()
        })

        .on('hidden.bs.modal', '#exampleModal', function(e) {
            $('#Label_exampleModal').html('Loading...')
            $('#Body_exampleModal').html('Loading...')
            $('#Footer_exampleModal').addClass('hide')
            $('#Footer_exampleModal_0').attr('disabled', true).text('Loading...')
            $('#Footer_exampleModal_1').attr({'disabled': true, 'type': 'button', 'form': ''}).text('Loading...')
        })
        $('#Qualify_Players_g,#Qualify_Players_tm').chosen({
            allow_single_deselect: true
        });


    // .on('hidden.bs.modal', '#exampleModal', function(e) {
    //     $('#Label_exampleModal').html('Loading...')
    //     $('#Body_exampleModal').html('Loading...')
    //     $('#Footer_exampleModal').addClass('hide')
    //     $('#Footer_exampleModal_0').attr('disabled', true).text('Loading...')
    //     $('#Footer_exampleModal_1').attr({'disabled': true, 'type': 'button', 'form': ''}).text('Loading...')
    // });

    $('#Search_via_EventSports').change(function(){
        var g = $('#Search_via_Gender')
        var s = $('#Search_via_EventSports')
        var sv = s.val()
        var gv = g.val()
        if (gv == 'a') {
            $('#Search_via_Event').attr('disabled',true).html('').trigger('chosen:updated')
        } else {
            var option = getCatg(sv,(gv=='m'?'men':'women'))
            $('#Search_via_Event').attr('disabled',(option.length===0)).html(option).trigger('chosen:updated')
        }

        /*** hide/show leaderboard button **/
        var showleaderboard = ['pencak_silat','taolu','yoga','karate','swimming','cycling','shooting','taekwondo','gymnastics','weight_lifting','body_building','kayaking','rowing','canoeing','tennis','track','field','table_tennis']
        if (showleaderboard.indexOf(sv) === -1) {
            $("#show_hide_leaderboard").hide();
        }else{
            $("#show_hide_leaderboard").show();
        } 
        /*** hide/show leaderboard button **/
    });

    $('#Search_via_Gender').change(function(){
        var g = $('#Search_via_Gender')
        var s = $('#Search_via_EventSports')
        var sv = s.val()
        var gv = g.val()
        <?php if($sport_pattern==1){ ?>
            $('#Search_via_Event').hide()
        <?php } ?>
        if (gv == 'a') {
            $('#Search_via_Event').attr('disabled',true).html('').trigger('chosen:updated')
        } else {
            var option = getCatg(sv,(gv=='m'?'men':'women'))
            $('#Search_via_Event').attr('disabled',(option.length===0)).html(option).trigger('chosen:updated')
        }

        /*** hide/show leaderboard button **/
        var showleaderboard = ['pencak_silat','taolu','yoga','karate','swimming','cycling','shooting','taekwondo','gymnastics','weight_lifting','body_building','kayaking','rowing','canoeing','tennis','track','field','table_tennis']
        if (showleaderboard.indexOf(sv) === -1) {
            $("#show_hide_leaderboard").hide();
        }else{
            $("#show_hide_leaderboard").show();
        } 
        /*** hide/show leaderboard button **/
    });
    $('#Qualify_Players_g,#Qualify_Players_tm').change(function(){
        var s = $('#Qualify_Players_tm').val()
        var g = $('#Qualify_Players_g').val()
        g = g=='1'?'men':(g=='2'?'women':'')
        var option = getCatg(s,g)
        $('#Qualify_Players_tm_ct').html(option.length===0?'':'<option value=""><option>'+option).trigger('chosen:updated')
    });
    $('#Qualify_Players_tm').change(function(){
        var key = $(this).val()
        var teamSport = ['football','hockey','kabaddi','basketball','handball','volleyball','kho_kho','commando','water_polo','sepak_takraw']
        if (teamSport.indexOf(key) === -1) {
            $('#Qualify_Players_tm_team_box').hide()
            $('#Qualify_Players_tm_team').chosen('destroy')
            if ($('.QlfyPlyr:checked').length===0) {
                $('#Qualify_Players').attr('disabled', true)
            }
            $('.QlfyAll').attr('disabled', false)
        } else {
            $('#Qualify_Players_tm_team_box').show()
            $('#Qualify_Players_tm_team').val('').chosen({allow_single_deselect: true})
            $('#Qualify_Players').attr('disabled', false)
            $('.QlfyAll').attr('disabled', true)
        }
    });
    $('#Search_via_Gender').change(function(){
        var vl = $(this).val()
        $('#Qualify_Players_g').val(vl=='m'?1:(vl=='f'?2:'')).trigger('chosen:updated').change()
    });
    $('#Search_via_EventSports').change(function(){
        var vl = $(this).val()
        $('#Qualify_Players_tm').val(vl).trigger('chosen:updated').change()
    });
    $('#Search_via_EventSports').change(function(){
        var vl = $(this).val()
        $('#Qualify_Players_tm').val(vl).trigger('chosen:updated').change()
    });
    $('#Search_via_Event').change(function(){
            var vl = $(this).val()
            var v = vl ? vl[vl.length-1] : ''
            /** enable team selection for team categories**/
            var teamcategories = ['kumite_team_m','kumite_team_w','kata_team_m','kata_team_w','foil_team_m','foil_team_w','sabre_team_m','sabre_team_w','epee_team_m','epee_team_w','ganda_m','ganda_w','regu_m','regu_w','yoga_1_artistic_pair_yoga_competition_18_35_yr_snr','yoga_1_rhythmic_yoga_competition_18_35_yr_snr','yoga_1_free_flow_yoga_dance_competition_18_35_yr','yoga_2_artistic_pair_yoga_competition_18_35_yr_snr','yoga_2_rhythmic_yoga_competition_18_35_yr_snr','yoga_2_free_flow_yoga_dance_competition_18_35_yr','men_team','women_team','team_championship','women_team_championship','yoga_1_artistic_pair_yoga_competition_36_55_yr_snr','yoga_1_rhythmic_yoga_competition_36_55_yr_snr','yoga_1_artistic_yoga_competition_18_35_yr_snr','yoga_1_artistic_yoga_competition_36_55_yr_snr','yoga_2_artistic_pair_yoga_competition_36_55_yr_snr','yoga_2_rhythmic_yoga_competition_36_55_yr_snr','yoga_2_artistic_yoga_competition_18_35_yr_snr','yoga_2_artistic_yoga_competition_36_55_yr_snr']
            var sport_name = $('#Qualify_Players_tm').val()
            var teamSport = ['football','hockey','kabaddi','basketball','handball','volleyball','kho_kho','commando','water_polo','sepak_takraw']

            if (teamSport.indexOf(sport_name) >=0) {
                $('#Qualify_Players_tm_team_box').show()
                $('#Qualify_Players_tm_team').val('').chosen({allow_single_deselect: true})
                $('#Qualify_Players').attr('disabled', false)
                $('.QlfyAll').attr('disabled', true)
            } else if(teamcategories.indexOf(v) >=0){

                $('#Qualify_Players_tm_team_box').show()
                $('#Qualify_Players_tm_team').val('').chosen({allow_single_deselect: true})
                $('#Qualify_Players').attr('disabled', false)
                $('.QlfyAll').attr('disabled', true)   
            }else {
                $('#Qualify_Players_tm_team_box').hide()
                $('#Qualify_Players_tm_team').chosen('destroy')
                if ($('.QlfyPlyr:checked').length===0) {
                    $('#Qualify_Players').attr('disabled', true)
                } 
                $('.QlfyAll').attr('disabled', false)
            }
            /** enable team selection for team categories**/
            $('#Qualify_Players_tm_ct').val(v).trigger('chosen:updated').change()
    });
    /** added in v2.0 from generic events **/
    /*$('#Search_via_StateCPO').change(function(){
        var vl = $(this).val()
        var v = vl ? vl[vl.length-1] : ''
        $('#Qualify_Players_tm_team').val(v).trigger('chosen:updated').change()
    });*/
    /** added in v2.0 from generic events **/
    $('#Qualify_Players_g,#Qualify_Players_tm,#Qualify_Players_tm_ct').chosen({allow_single_deselect: true});

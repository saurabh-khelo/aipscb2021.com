        var getCatg = function(s,g,sp){
            //console.log(s);
            //console.log(g);
            //console.log(sp)
            var ary = <?php echo isset($scategories_ary)?json_encode($scategories_ary):json_encode(array()); ?>;
                if(s && g && sp){
                gender = gender =g;
                    var options = []
               
                var evnts = <?php echo json_encode($scategories_ary); ?>;
              
                var evnt_data = evnts[sp][gender][s];
                
                for (var i in evnt_data) {
                    var tm_data = evnt_data[i].tournament;
                    var tm_k = Object.keys(tm_data);
                    var tm_v = Object.values(tm_data);
                    options += '<optgroup label="'+evnt_data[i].event+'">';
                    for (var j=0; j<tm_k.length; j++) {
                        options += '<option value="'+tm_k[j]+'" >'+tm_v[j]+'</option>';
                    }
                    options += '</optgroup><br>';
                }
                return options;
                } 
                return '';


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
                cols.push({title: 'DOB'})
                cols.push({title: 'Rank.'})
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
                    } else if (i === 'Search_via_Sports' && vl > 0){
                        post['sport_name'] = s.val()
                    }
                })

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
                    }else if (i == 'Search_via_Sports'){
                        $(el).val("")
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
                    /* ifString('sport',<?php //echo $sports_ary; ?>,'#srch_criteriaSports')*/
                    /* ifString('sport',<?php // echo $sports_ary; ?>,'#srch_criteriaSports')*/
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
        ALSP.APP['search'] = new search_(1);
        $('body')
        .on('click', '#Reset_All', function(e) {
            ALSP.APP.search.ResetOrAll(false).makeTable()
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
                                        qlfy.attr('disabled', true).text('Processing ...')
                                    },
                                    error:function(){ALSP.f.fade_msg("Some error occurred! \nPlease try again later",'warning')},
                                    success:function(jSon){
                                        $('.QlfyPlyr,.QlfyAll').attr('disabled', false).prop('checked', false)
                                        qlfy.attr('disabled', false).text('Qualify for Event')
                                        if (jSon.status==='success') {
                                            swal(jSon.msg,'','success')
                                        } else if (jSon.status==='error') {
                                            swal(jSon.msg,'','warning')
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
                    plyr.html(iconHtml)
                    ALSP.f.fade_msg("Oops!!!\nSome error occurred,\nPlease try again later","warning")
                },
                success: function(jSon){
                    plyr.html(iconHtml)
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
        .on('hidden.bs.modal', '#exampleModal', function(e) {
            $('#Label_exampleModal').html('Loading...')
            $('#Body_exampleModal').html('Loading...')
            $('#Footer_exampleModal').addClass('hide')
            $('#Footer_exampleModal_0').attr('disabled', true).text('Loading...')
            $('#Footer_exampleModal_1').attr({'disabled': true, 'type': 'button', 'form': ''}).text('Loading...')
        });
        $('#Search_via_Gender,#Search_via_EventSports,#Search_via_Sports').change(function(){
           
            var g = $('#Search_via_Gender')
            var s = $('#Search_via_EventSports')
            var sport = $('#Search_via_Sports')
            var sv = s.val()
            var gv = g.val()
            var sp = sport.val()
        
        if (gv == 'a' && (sp != 'table_tennis' && sp != 'badminton')) {
                $('#Search_via_Event').attr('disabled',true).html('').trigger('chosen:updated')
            }else {
                var option = getCatg(sv,(gv=='m'?'men':'women'),sp)
               // console.log(">>>event name");
                //console.log(option);
                $('#Search_via_Event').attr('disabled',(option.length===0)).html(option).trigger('chosen:updated')
            }
        });
        $('#Qualify_Players_g,#Qualify_Players_tm,#Qualify_Players_s').change(function(){
            var s = $('#Qualify_Players_tm').val()
            var g = $('#Qualify_Players_g').val()
            var sp = $('#Qualify_Players_s').val()
           
            g = g=='1'?'men':(g=='2'?'women':'')
            var option = getCatg(s,g,sp)
            $('#Qualify_Players_tm_ct').html(option.length===0?'':'<option value=""><option>'+option).trigger('chosen:updated')
        });
        $('#Qualify_Players_tm').change(function(){
            var key = $(this).val()
            var teamSport = ['kabaddi']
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
        $('#Search_via_Event').change(function(){
            var vl = $(this).val()
            var v = vl ? vl[vl.length-1] : ''
            $('#Qualify_Players_tm_ct').val(v).trigger('chosen:updated').change()
        });
        $('#Qualify_Players_g,#Qualify_Players_tm,#Qualify_Players_tm_ct').chosen({allow_single_deselect: true});
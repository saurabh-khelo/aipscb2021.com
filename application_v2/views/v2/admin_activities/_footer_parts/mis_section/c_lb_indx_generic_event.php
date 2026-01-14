/**** Generic event leaderboard ***/
var highlightByFirstColumn = {
    highlight: false,
    prepare: function(){
        $('table>tbody>tr').each(function(){
            var cell_1 = $.trim($(this).children('td').eq(0).text())
            $(this).attr('data-hl_group',cell_1).addClass('hl_group')
        })
    },
    switchOn: function(tr){
        $('tr.hl_group[data-hl_group="'+tr.attr('data-hl_group')+'"]').addClass('hl_active')
    },
    switchOff: function(tr){
        $('tr.hl_group[data-hl_group="'+tr.attr('data-hl_group')+'"]').removeClass('hl_active')
    }
}

highlightByFirstColumn.highlight = ALSP.APP.highlight

highlightByFirstColumn.prepare()

$('.hl_group').hover(function() {
    highlightByFirstColumn.switchOn($(this))
}, function() {
    highlightByFirstColumn.switchOff($(this))
})
$('.extra_input').focusin(function() {
    highlightByFirstColumn.switchOn($(this).parents('tr'))
}).focusout(function() {
    highlightByFirstColumn.switchOff($(this).parents('tr'))
});
$('#create_lb_form').submit(function(e){
    e.preventDefault()
    var clb = $(this);
    swal({
        title: 'Are you sure?',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        showLoaderOnConfirm: true,
        preConfirm: function() {
            return new Promise(function(resolve) {
                $.ajax({
                    type: 'POST',
                    url: ALSP.f.path('create-leaderboard?event=<?php echo ce_event_slug(); ?>'),
                    data: clb.serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $('#sbmt_create_lb_form').html('processing...')
                    },
                    error: function(){
                        ALSP.f.fade_msg("Some error occurred\nPlease try again later",'error')
                        $('#sbmt_create_lb_form').html('Create Leader Board')
                    },
                    success: function (jSon) {
                        $('#sbmt_create_lb_form').html('Create Leader Board')
                        if (jSon.status === 'success') {
                            docCookies.removeItem("clb")
                            ALSP.f.fade_msg(jSon.msg,'success')
                            setTimeout(function(){
                                window.open(jSon.data[0])
                                window.location.href = ALSP.f.path('mis_section?event=<?php echo ce_event_slug(); ?>')
                            },1501)
                        } else if (jSon.status === 'error') {
                            ALSP.f.fade_msg(jSon.msg,'error')
                        } else if (jSon.status === 'logout') {
                            ALSP.f.fade_msg(jSon.msg,'error').showLogin()
                            window.location.href = "adminlogin"; 
                        }
                    }
                })
            })
        },
        allowOutsideClick: function () {
            !swal.isLoading()
        }
    })
})

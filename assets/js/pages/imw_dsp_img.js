/*
References:
https://codepen.io/forest-devil/pen/gwWjmz
http://stackoverflow.com/questions/29396413/using-cropper-js-before-dropzone-js-send-image-to-server
http://stackoverflow.com/questions/4998908/convert-data-uri-to-file-then-append-to-formdata
https://fengyuanchen.github.io/cropperjs
https://www.script-tutorials.com/demos/303
*/

var $tabHandleUpload;
var $tabHandleCropper;
var $imageCropper;
var $dataRotate;
var $dataZoom;
var cropperOptions = {
    aspectRatio: 196/274,
    /*autoCropArea: 1,*/
    cropBoxResizable: false,
    dragMode: 'move',
    preview: '.dz-cr-img-thumbnail',
    crop: function (e) {
        $dataRotate.text(e.rotate);
    },
    zoom: function(e){
        var ratio = Math.round(e.ratio * 1000)/10;
        $dataZoom.text(ratio);
    }
};
var cachedFilename;
var cachedFiletype;
var croppingSrc;
var compressedFile;

var myAwesomeDropzone = {
    autoProcessQueue: false,
    url: ALSP.f.path('international-medal-winners?action=update-picture'),
    maxFiles: 1,
    uploadMultiple : false,
    acceptedFiles : 'image/.jpg,.jpeg,.png,.JPG,.JPEG,.PNG',
    maxFilesize: 20,
    dictFileTooBig: 'File is too big ({{filesize}} MB). Max filesize: {{maxFilesize}} MB.',
    dictInvalidFileType: 'Error! Only jpg,jpeg,png images can be uploaded.',
    init: function() {
        this.on("sending", function(file, xhr, formData) {
            formData.append("for", alsp_forplayer.get())
        })
    },
    success: function (file,resp) {
        try {
            jSon = JSON.parse(resp || null);
            if (jSon && jSon.status) {
                if (jSon.status==='success') {
                    $('#exampleModal').modal('hide')
                    ALSP.f.fade_msg('Uploaded successfully','success')
                    alsp_setImage(jSon.data)
                    this.removeFile(file)
                    alsp_forplayer.set()
                } else if (jSon.status==='error') {
                    ALSP.f.fade_msg(jSon.msg,'error')
                    this.removeFile(file)
                } else if (jSon.status==='logout') {
                    ALSP.f.fade_msg(jSon.msg,'error').showLogin()
                }
            } else {
                console.log('Upload Failed')
                this.removeFile(file)
            }
        } catch (e) {}
    },
    error: function(file,errMsgLocal,errXHR) {
        if (errMsgLocal) {
            ALSP.f.fade_msg(errMsgLocal,'error')
            this.removeFile(file)
        }
    }
};

var alsp_setImage = function (data){
    var winner = data[0];
    var href = data[1] + '?' + Math.random();
    $('#img_'+winner).html('<a href="'+href+'" class="table_uploaded_image" data-fancybox="'+winner+'"><img src="'+href+'" /></a><a href="javascript:void(0);" data-uid="" data-wid="'+winner+'" class="table_edit_image btn custom_xs plain_navy update_DImage" data-utype="'+data[2]+'"><i class="fa fa-pencil" aria-hidden="true"></i> Replace</a>');
};

var alsp_forplayer = function (){
    var uploadForPlayer = 0
    return {
        get: function(){
            return uploadForPlayer
        },
        set: function(val){
            uploadForPlayer = val||0
        }
    }
}();

var dz_onThumbnail = function(file) {
    /*ignore files which were already cropped and re-rendered*/
    /*to prevent infinite loop*/
    if (file.cropped) {
        return;
    }

    /*cache filetype to re-assign it to cropped file output*/
    cachedFiletype = file.type
    /*cache filename to re-assign it to cropped file*/
    cachedFilename = file.name;
    /*remove not cropped file from dropzone (we will replace it later)*/
    ALSP.APP.myDropzone.removeFile(file);

    var reader = new FileReader();
    reader.onloadend = function(event){
        $imageCropper[0].onload = function(){
            $imageCropper.cropper('destroy').cropper(cropperOptions);
            $imageCropper[0].onload = null;
        }

        $imageCropper[0].src = event.target.result;
    }
    /*read uploaded file (triggers code above)*/
    reader.readAsDataURL(file);

    $('#Dialog_exampleModal').addClass('modal-lg')

    $tabHandleUpload.hide()
    $tabHandleCropper.show()
}

/*Cropper*/
var dataURItoBlob = function(dataURI) {
    /*convert base64/URLEncoded data component to raw binary data held in a string*/
    var byteString;
    if (dataURI.split(',')[0].indexOf('base64') >= 0)
        byteString = atob(dataURI.split(',')[1]);
    else
        byteString = unescape(dataURI.split(',')[1]);

    /*separate out the mime component*/
    var mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];

    /*write the bytes of the string to a typed array*/
    var ia = new Uint8Array(byteString.length);
    for (var i = 0; i < byteString.length; i++) {
        ia[i] = byteString.charCodeAt(i);
    }

    return new Blob([ia], {type:mimeString});
}

/*Compress*/
var compress = function(){
    var canvasOptions = {
        fillColor: '#fff',
        width: 196,
        height: 274,
        minWidth: 196,
        minHeight: 274,
        maxWidth: 196,
        maxHeight: 274
    };
    var canvas = $imageCropper.cropper('getCroppedCanvas', canvasOptions);
    /*get cropped image data*/
    /*var dataUrl = canvas.toDataURL('image/jpeg', jpgQuality);*/
    var dataUrl = canvas.toDataURL(cachedFiletype||'image/jpeg');
    /*transform it to Blob object*/
    compressedFile = dataURItoBlob(dataUrl);
    /*set 'cropped to true' (so that we don't get to that listener again)*/
    compressedFile.cropped = true;
    /*assign original filename*/
    compressedFile.name = cachedFilename;
}

Dropzone.autoDiscover = false;

ALSP.APP.myDropzone = null

$(function() {
    $('head').append($('<style>', {id:'dz-cr-style'}));
    $('#dz-cr-style').html(
        '.dz-cr-content .cropper-container,.dz-cr-content .preview-container,.dz-cr-content .camera-container,.dz-cr-content .dz-cr-img-thumbnail {width: 100%;text-align: center;}'
        +'.dz-cr-content .cropper-container,.dz-cr-content .preview-container,.dz-cr-content .camera-container {min-height: 200px;max-height: 516px;margin-bottom: 20px;}'
        +'.dz-cr-content .cropper-container > img,.dz-cr-content .preview-container > img {max-width: 100%;}'
        +'.dz-cr-content .dz-cr-tab {display:none;}.dz-cr-content .dz-cr-tab.active {display:block;}.dz-cr-content .dz-cr-img-thumbnail {background: #f7f7f7;float: left;height: 200px;margin-bottom: 10px;margin-right: 10px;overflow: hidden;width: 100%;}'
        +'@media (min-width: 768px) {.dz-cr-content .cropper-container,.dz-cr-content .preview-container,.dz-cr-content .camera-container {min-height: 516px;}}'
        );

    $('body')
    .on('click', '.update_DImage', function(){
        var updt_Image = $(this)
        var name = updt_Image.parents('tr').find('td:nth-child(2)').text()
        var html 
        ='<div class="dz-cr-content">'
        +'    <div class="dz-cr-tab active" id="dz-cr-tab-upload">'
        +'        <div class="dropzone_section text-center" style="cursor:pointer">'
        +'            <form class="dropzone" id="dropzone-form">'
        +'                <div class="dz-message">'
        +'                    <div class="upload_customization">'
        +'                        <span class="glyphicon glyphicon-cloud-upload" style="font-size:4em"></span><br/><br/>'
        +'                        <span>DRAG AND DROP</span><br/><br/>'
        +'                        <small>OR</small><br/><br/>'
        +'                        <label class="btn site_btn plain_green">Browse Image</label>'
        +'                    </div>'
        +'                </div>'
        +'            </form>'
        +'        </div>';

        if (updt_Image.attr('data-utype') == 'n') {

        html +=
         '        <div style="margin-top:10px;text-align:center;"><small>OR</small></div>'
        +'        <div style="border:2px solid rgba(0,0,0,0.3);padding:20px;margin-top:10px;text-align:center;">'
        +'            <span>Directly show Image from Allsport Account of '+name+'</b></span><br/><br/>'
        +'            <label class="btn site_btn plain_green pick_image">Show Image</label>'
        +'        </div>';

        }

        html +=
         '    </div>'
        +'    <div class="dz-cr-tab" id="dz-cr-tab-cropper">'
        +'        <div class="row">'
        +'            <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12 pdrght_none">'
        +'                <div class="cropper-container">'
        +'                    <img id="image-cropper"/>'
        +'                </div>'
        +'                <div class="preview-container" style="display:none">'
        +'                    <img id="image-preview"/>'
        +'                </div>'
        +'            </div>'
        +'            <div class="col-lg-5 col-md-5 col-sm-5 col-xs-12 pdleft_none">'
        +'                <form name="toolbarForm" class="toolbarForm">'
        +'                    <div class="toolbar-buttons toolbar-cropper">'
        +'                        <div class="clearfix">'
        +'                            <div class="dz-cr-img-thumbnail"></div>'
        +'                        </div>'
        +'                        <div class="btn-group crop_actions">'
        +'                            <button type="button" class="btn btn-md plain_navy" data-method="zoom" data-option="0.1" title="Zoom In">Zoom In <i class="fa fa-search-plus" aria-hidden="true"></i></button>'
        +'                            <button type="button" class="btn btn-md plain_navy" data-method="zoom" data-option="-0.1" title="Zoom Out">Zoom Out <i class="fa fa-search-minus" aria-hidden="true"></i></button>'
        +'                        </div>'
        +'                        <div class="btn-group crop_actions">'
        +'                            <button type="button" class="btn btn-md plain_navy" data-method="rotate" data-option="-90" title="Rotate Left">Rotate Left <i class="fa fa-rotate-left" aria-hidden="true"></i></button>'
        +'                            <button type="button" class="btn btn-md plain_navy" data-method="rotate" data-option="90" title="Rotate Right">Rotate Right <i class="fa fa-rotate-right" aria-hidden="true"></i></button>'
        +'                        </div>'
        +'                    </div>'
        +'                    <div class="toolbar-buttons toolbar_btns toolbar-preview">'
        +'                        <div class="btn-group">'
        +'                            <button type="button" class="btn btn-md plain_red" data-method="destroy">Browse another Image <i class="fa fa-pencil" aria-hidden="true"></i></button>'
        +'                            <button type="button" class="btn btn-md plain_green" id="btn-upload">Upload <i class="fa fa-upload" aria-hidden="true"></i></button>'
        +'                        </div>'
        +'                    </div>'
        +'                </form>'
        +'            </div>'        
        +'        </div>'
        +'    </div>'
        +'</div>'

        alsp_forplayer.set(updt_Image.attr('data-wid'))

        $('#Dialog_exampleModal').addClass('modal-sm')
        $('.modal-header').addClass('player_modal_header')
        $('.modal-body').addClass('player_modal_body_input')
        $('#Label_exampleModal').html('Set display image for <br/><b>'+name+'</b>  <a href="javascript:void(0);" class="close close_player_modal mrgin_minus_top" data-dismiss="modal" aria-label="Close"><i class="fa fa-times" aria-hidden="true"></i></a>')
        $('#Body_exampleModal').html(html)

        $tabHandleUpload = $('.dz-cr-content #dz-cr-tab-upload');
        $tabHandleCropper = $('.dz-cr-content #dz-cr-tab-cropper');
        $imageCropper = $('.dz-cr-content #image-cropper');
        $dataRotate = $('.dz-cr-content #dataRotate');
        $dataZoom = $('.dz-cr-content #dataZoom');

        ALSP.APP.myDropzone = new Dropzone("#dropzone-form", myAwesomeDropzone)

        ALSP.APP.myDropzone.on("thumbnail",dz_onThumbnail);

        $('#exampleModal').modal('show')
    })
    .on('mouseenter', '.update_DImage', function(){
        var cnfg = {}
        cnfg.title=$(this).text()===' Replace'?'Update Image':'Add Image'
        cnfg.placement='left'
        $(this).tooltip(cnfg).tooltip('show')
    })
    .on('click', '.dz-cr-content [data-method]', function(){
        var $this = $(this);
        var data = $this.data();
        var result;

        if ($imageCropper.data('cropper') && data.method) {
            if (data.method == 'destroy'){
                $('#Dialog_exampleModal').removeClass('modal-lg').addClass('modal-sm')
                $tabHandleUpload.show();
                $tabHandleCropper.hide();
                $imageCropper.cropper('clear');
                $imageCropper.removeAttr('src')
            }

            result = $imageCropper.cropper(data.method, data.option, data.secondOption);
        }
    })
    .on('click', '.dz-cr-content #btn-upload', function(){
        $('#Dialog_exampleModal').removeClass('modal-lg').addClass('modal-sm')
        $tabHandleUpload.show();
        $tabHandleCropper.hide();
        /*compress image*/
        compress();
        /*add cropped file to dropzone*/
        ALSP.APP.myDropzone.addFile(compressedFile);
        /*upload cropped file with dropzone*/
        ALSP.APP.myDropzone.processQueue();
    })
    .on('click', '.pick_image', function(){
        var pick_image = $(this);
        $.ajax({
            url: ALSP.f.path('international-medal-winners?action=pick-allsport-picture'),
            type: 'POST',
            dataType: 'json',
            data: {param1: alsp_forplayer.get()},
            beforeSend: function(){
                pick_image.text('Fetching Image...');
            },
            success: function(jSon){
                if (jSon.status==='success') {
                    jSon.data.push('n');
                    $('#exampleModal').modal('hide');
                    ALSP.f.fade_msg('Uploaded successfully.','success');
                    alsp_setImage(jSon.data);
                    alsp_forplayer.set();
                } else if (jSon.status==='error') {
                    ALSP.f.fade_msg(jSon.msg,'error');
                    pick_image.text('Pick Image');
                } else if (jSon.status==='logout') {
                    ALSP.f.fade_msg(jSon.msg,'error').showLogin();
                }
            }
        });
    })
    .on('hidden.bs.modal', '#exampleModal', function() {
        if ($imageCropper && $imageCropper.cropper) {
            $imageCropper.cropper('clear');
            $imageCropper.cropper('destroy');
        }
    })
})

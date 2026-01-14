<style>
    .page_card {
        margin: 0 0 30px;
    }
</style>
<div class="page_container">
    <div class="prsrls_container">
        <div class="row">
            <div class="col-lg-5 col-md-5 col sm-6 col-xs-12 pull-right">
                <div class="page_card">
                    <h4>Guidelines to upload Basic Announcements documents</h4>
                    <div class="upload_instructions">
                        <ul class="list-unstyled">
                            <li>Enter Title.</li>
                            <li>Select a PDF File.</li>
                            <li>Uploaded basic announcements will be displayed after click on <span style="cursor:default;" class="btn btn-xs custom_xs plain_green">Activate</span> button. You can also hide it any time on clicking <span style="cursor:default;" class="btn btn-xs custom_xs plain_yellow">Deactivate</span> button.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 col-md-7 col sm-6 col-xs-12 pull-left">
                <div class="page_card">
                    <h4>Basic Announcements</h4>
                    <div class="admin_form">
                        <div class="form-group">
                            <input type="text" id="titleMyAwesomeDropzone" placeholder="Enter title here ..." class="form-control" />
                        </div>
                        <div class="form-group">
                            <form class="dropzone m-t" id="myAwesomeDropzone">
                                <div class="fallback"><input style="display:none;" name="file" type="file" multiple /></div>
                                <div class="dz-message" data-dz-message>
                                    <h3>
                                        <h4>Drop or Upload Your Files Here</h4>
                                        <span><img width="36" height="36" src="<?php echo base_url('assets/img/admin-panel/upload-pdf.png') ?>" alt=""></span>
                                        Only PDF Files Supported
                                    </h3>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="files_table">
        <div class="container">
            <div class="table_card">
                <div class="table-responsive">
                    <table class="table m-b-none" id="prs_rls">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Title</th>
                                <th>File</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="saved"></tbody>
                    </table>
                </div>
            </div>
        </div>   
    </div>
</div>
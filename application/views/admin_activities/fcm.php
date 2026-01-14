<style>
@media (max-width: 767px) {
    .admin_form .form-control {
        margin-bottom: 0;
    }
}
</style>
<div class="page_container">
    <div class="container">
        <div class="prsrls_container" style="max-width: 100%;margin-bottom: 30px;display:inline-block;">
            <div class="col-lg-5 col-md-5 col sm-6 col-xs-12 pull-right">
                <div class="page_card">
                    <h4>Guidelines for Sending Push Notifications</h4>
                    <div class="upload_instructions">
                        <p>(To send notifications on the android app to the all AIPSCB sport users who have installed the app, please follow given below steps:)</p>
                        <ul class="list-unstyled">
                            <li>
                                Enter a Notification Title that Represents heading of the Notification. <br/> 
                                <span style="color:#23c6c8;font-weight:bold">An ideal Notification Title should not exceed 30 characters.</span>
                            </li>
                            <li>
                                Enter Notification Message. <br/>
                                <span style="color:#23c6c8;font-weight:bold">An ideal Notification Message should not exceed 100 characters.</span>
                            </li>
                            <li>Enter a complete URL of an Image if you want to show Image along with Notification to the users.</li>
                            <li>Enter a Complete URL of a page which you want to be open when a user clicks on the Notification.</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 col-md-7 col sm-6 col-xs-12 pull-left">
                <div class="page_card">
                    <h4>App Notifications</h4>
                    <div class="admin_form">
                        <form role="form" name="notf_form" id="notf_form">
                            <div class="form-group">
                                <label>Title:</label>
                                <input type="text" class="form-control clr" id="notf_title" name="param1" placeholder="Enter Notification Title">
                                <span id="error_param1" class="form_er_msg"></span>
                            </div>
                            <div class="form-group">
                                <label>Message:</label>
                                <textarea class="form-control clr resize_non" id="notf_msg" name="param2" placeholder="Enter Notification Message" rows="5"></textarea>
                                <span id="error_param2" class="form_er_msg"></span>
                            </div>
                            <div class="form-group">
                                <label>Image URL:</label>
                                <input type="text" class="form-control clr" id="notf_img" name="param3" placeholder="Enter Link of image" data-preview="#prev_img_of_link">
                                <span id="error_param3" class="form_er_msg"></span>
                            </div>
                            <!-- <div class="form-group">
                                <label></label>
                                <label><input class="input-xs clr param4" type="radio" name="param4" value="param4_1" /> Webview URL</label>
                                <label><input class="input-xs clr param4" type="radio" name="param4" value="param4_2" /> Second Option</label>
                                <br><span id="error_param4" class="form_er_msg"></span>
                            </div> -->
                            <input type="hidden" name="param4" value="param4_1" />
                            <div class="form-group param4_12" id="param4_1">
                                <label>URL to open:</label>
                                <input type="text" class="form-control clr" id="notf_url" name="param5" placeholder="Enter URL of page whom you want to open">
                                <span id="error_param5" class="form_er_msg"></span>
                            </div>
                            <div class="form-group param4_12 hide" id="param4_2">
                                <label>Browser Url:</label>
                                <textarea class="form-control clr resize_non" id="" name="param6" placeholder="Browserurl "></textarea>
                                <span id="error_param6" class="form_er_msg"></span>
                            </div>
                            <div class="notification_img">
                                <img id="prev_img_of_link" class="img-responsive" src="" alt="">
                            </div>
                            <div class="snd_notf_btn">
                                <input type="submit" class="btn site_btn" value="Send Notification"/>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
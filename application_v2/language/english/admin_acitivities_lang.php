<?php

$lang['unauthorizes_url'] = 'You are not authorized to access the requested functionality. ';


$lang['aa_ivrq'] = 'Invalid request';
$lang['aa_logout'] = "Session expired!\nPlease Login";
$lang['aa_fill_corctly'] = 'Fill all the details correctly';

/* index */
$lang['aa_title_index'] = 'AIPSCB | Dashboard';

/* MIS */
$lang['aa_title_mis'] = 'AIPSCB | Manage Registrations';
$lang['aa_mis_0'] = "Invalid request!\nPlayer does not belongs to any cluster's venues";
$lang['aa_mis_1'] = 'Certificate added Successfully';
$lang['aa_mis_2'] = 'Award added Successfully';

/* FCM */
$lang['aa_title_fcm'] = 'AIPSCB | Send Notifications';
$lang['aa_fcm_0'] = 'Entered URL is not valid';
$lang['aa_fcm_1'] = 'Notification Sent';
$lang['aa_fcm_2'] = 'It seems that not any player have installed the app. So notification will not be send right now';

/* Basic Announcements */
$lang['aa_title_pr'] = 'AIPSCB | Manage Basic Announcements';
$lang['aa_pr_0'] = 'No Documents Uploaded yet';
$lang['aa_pr_1'] = 'Please enter Title';
$lang['aa_pr_2'] = 'Deactivated Successfully';
$lang['aa_pr_3'] = 'Activated Successfully';
$lang['aa_pr_4'] = 'Deleted Successfully';

/* Message */
$lang['aa_title_ntfgn'] = 'AIPSCB | Send Messages to Users';
$lang['aa_ntfgn_0'] = 'Please select Player or Tournament or State/CPO in "Send Notification to" field';
$lang['aa_ntfgn_1'] = 'Sport Gender field is required';
$lang['aa_ntfgn_2'] = 'Players not available';
$lang['aa_ntfgn_3'] = 'Please enter message title';
$lang['aa_ntfgn_4'] = 'Please enter message short description';
$lang['aa_ntfgn_5'] = 'Please select at least one Users to send notification';
$lang['aa_ntfgn_6'] = 'Message sent successfully';

/* Message */
$lang['aa_title_cvrf'] = 'AIPSCB | Verify Players Certificates & Awards';
$lang['aa_cvrf_0'] = "Invalid request!\n It seems that Certificate is verified by other user.\nPlease contact cluster's head user";
$lang['aa_cvrf_1'] = 'Certificate Verified';
$lang['aa_cvrf_2'] = "Invalid request!\nUser might have canceled verification request.\nPlease reload this page";
$lang['aa_cvrf_3'] = "Invalid request!\n It seems that Award is verified by other user.\nPlease contact cluster's head user";
$lang['aa_cvrf_4'] = 'Award Verified';

/* International Medal Winners */
$lang['aa_title_imw'] = 'AIPSCB | Manage Medal Winners';
$lang['aa_imw_0'] = 'Uploaded successfully';
$lang['aa_imw_1'] = "Player successfully added in medal winners list.\nTo showcase them on the sport portal add their image, sport and certificates if available\nthen enable showcase button in the medal winners list OPTIONS Heading.";
$lang['aa_imw_2'] = 'Removed from list successfully';
$lang['aa_imw_3'] = 'Upload an Image first to showcase';
$lang['aa_imw_4'] = 'Player does not have any Verified Certificates';
$lang['aa_imw_5'] = 'Updated Successfully';
$lang['aa_imw_6'] = 'Upload an Image first to Showcase Player';
$lang['aa_imw_7'] = 'Player Showcased Successfully';
$lang['aa_imw_8'] = 'Player removed from display list successfully';
$lang['aa_imw_9'] = 'Enter a Sport name first to Showcase Player';
$lang['aa_imw_10'] = "Click on Certificates button.\n\nEnter the Sports Certificates to Showcase Player";
$lang['aa_imw_11'] = $lang['aa_imw_4']."\nto show on the sports portal";
$lang['aa_imw_12'] = $lang['aa_ivrq']."\nVirtual Player cannot perform this action";
$lang['aa_imw_13'] = "Player has not Uploaded Image in Allsport account";
$lang['aa_imw_14'] = "Player successfully added in medal winners list.\nTo showcase them on the sports portal add also their image and certificates if available\nthen enable showcase button in the medal winners list OPTIONS Heading.";

/* Edit Certificate */
$lang['aa_ce_f_0'] = "Invalid request!\nCertificate you are about to edit does not belongs to any player of this cluster's venues";
$lang['aa_ce_f_1'] = 'Certificate details updated';
$lang['aa_ce_f_2'] = 'Certificate Year cannot be greater than current year i.e. ' . date('Y');

/* Edit Award */
$lang['aa_ae_f_0'] = 'Award Year cannot be greater than current year i.e. ' . date('Y');
$lang['aa_ae_f_1'] = "Invalid request!\Award you are about to edit does not belongs to any player of this cluster's venues";
$lang['aa_ae_f_2'] = 'Award details updated';

/* International Medal Winners - Certificate List */
$lang['aa_wc_0'] = $lang['aa_imw_4'];

/* Registration Details */
$lang['aa_title_rg_dtl'] = 'AIPSCB | Registration Details';

/*Cluster*/
$lang['aa_title_cluster'] = 'Manage Cluster';

/*Feedback Suggestion Dashboard*/
$lang['fs_title_dashboard'] = 'AIPSCB | Feedback & Suggestion - Dashboard';

/*Feedback Suggestion*/
$lang['fs_title_index'] = 'AIPSCB | Feedback & Suggestion';

/*Feedback Suggestion FAQ*/
$lang['fs_title_faq'] = 'AIPSCB | Feedback & Suggestion - FAQ';

/*Feedback Suggestion Setting*/
$lang['fs_title_setting'] = 'AIPSCB | Feedback & Suggestion - Setting';

/*Feedback Suggestion Timeline*/
$lang['fs_title_timeline'] = 'AIPSCB | Feedback & Suggestion - Timeline';

/*Feedback Suggestion AIPSCB Create Post*/
$lang['fs_title_acreate_post'] = 'AIPSCB | Feedback & Suggestion - Create Post';

/*Feedback Suggestion AIPSCB Create Post*/
$lang['fs_title_updt_reply'] = 'AIPSCB | Feedback & Suggestion - Edit Replies';

/*Tournament Allocation*/
$lang['ta_title_index'] = 'AIPSCB | Tournament Allocation';

$lang['ta_title_add'] = 'AIPSCB | Create Tournament ';
$lang['ta_confirm_tournament_add'] = 'Are you sure you want to allocate the event';
$lang['ta_success_tournament_add'] = 'Successfully event allocated';
$lang['ta_edit_tournament_add'] = 'Event allocation successfully updated ';

$lang['ta_title_edit'] = 'AIPSCB | Edit Tournament ';
$lang['ta_confirm_tournament_edit'] = 'Are you sure you want to allocate the event';
$lang['ta_confirm_tournament_edit_eo'] = 'Are you sure you want to update the event';

$lang['ta_cance_msg'] = 'Are you sure you want to cancel the event ';
$lang['ta_active_event_msg'] = 'Are you sure you want to activate the cancelled event ';
$lang['ta_edit_tournament_activate'] = 'Event successfully activated ';
$lang['ta_edit_tournament_deactivate'] = 'Event successfully cancelled ';
$lang['ta_title_joining_instruction'] = 'AIPSCB | Joining Instruction ';

/*Create Leader Board*/
$lang['clb_title_index'] = 'Create Leader Board';

/* End of file admin_acitivities_lang.php */
/* Location: ./application/language/english/admin_acitivities_lang.php */
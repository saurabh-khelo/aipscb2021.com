<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|   example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|   http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|   $route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|   $route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] = 'welcome';
/*$route['default_controller'] = 'welcome/index_temp';*/
$route['404_override'] = '';

$route['la-games'] = 'welcome/la_games';
// $route['la-games/judo'] = 'welcome/judo';
// $route['7th-all-india-police-archery-championship-2018'] = 'welcome/archery_cluster';

$route['^(index|login|register|logout|send_again|forgot_password|reset_password|adminlogin|adminlogout)(/:any)?$'] = "auth/$0";

$route['^(eo_adminlogin)(/:any)?$'] = "auth/$0";


$route['admin-panel'] = 'admin/acitivities/index';
$route['communication'] = 'admin/acitivities/communication';
$route['notifications-data'] = 'admin/acitivities/notifications_data';
$route['delete-notification'] = 'admin/acitivities/delete_notification';
$route['notification-detail'] = 'admin/acitivities/notification_delail';

$route['announcements-data'] = 'admin/acitivities/announcements_data';
$route['delete-announcement'] = 'admin/acitivities/delete_announcement';
$route['announcements-status-update'] = 'admin/acitivities/announcements_status_update';

$route['team-representation'] = 'admin/acitivities/team_representation';
$route['player-list-by-team'] = 'admin/acitivities/player_list_by_team';
$route['cpo-player-list'] = 'admin/acitivities/cpo_player_data';


$route['fcm'] = 'admin/acitivities/notification_fcm';
$route['press-release'] = 'admin/acitivities/press_releases';
$route['pressdoc'] = 'admin/acitivities/download_prelease_doc';
$route['notification'] = 'admin/acitivities/notification_general';
$route['verify-certificates'] = 'admin/acitivities/verify_player_certificates';
$route['international-medal-winners'] = 'admin/acitivities/intrnatnl_medal_winrs';

$route['event-list-data'] = 'admin/acitivities/event_list';
$route['add-event'] = 'admin/acitivities/add_event';
$route['get-single-event'] = 'admin/acitivities/get_single_event';
$route['update-event'] = 'admin/acitivities/update_event';
$route['delete-event'] = 'admin/acitivities/delete_event';

$route['medal-winner-data'] = 'admin/acitivities/medal_winner_list';
$route['get-events-by-sesion-year'] = 'admin/acitivities/event_list_by_session';
$route['add-medal-winner'] = 'admin/acitivities/add_medal_winner';
$route['delete-medal-winner'] = 'admin/acitivities/delete_medal_winner';
$route['medal-winner-status-update'] = 'admin/acitivities/update_status';
$route['get-single-medal-winner-data'] = 'admin/acitivities/get_single_medal_winner';
$route['update-medal-winner'] = 'admin/acitivities/update_medal_winner';
$route['get-medal-winner-player-list'] = 'welcome/get_medal_winner_player_list';

$route['edit-certificate'] = 'admin/acitivities/certificate_edit';
$route['edit-award'] = 'admin/acitivities/award_edit';
$route['edit-details/(:num)'] = 'admin/acitivities/edit_player/$1';
$route['profile-details'] = 'generic_info/user_details';

$route['registration-detail-report'] = 'admin/registration_details/regi_dtls_report';

$route['registration-detail-cpo'] = 'admin/registration_details/regi_dtls_cpo/';
$route['registration-detail-players'] = 'admin/registration_details/regi_dtls_players/';
$route['ajax/pqlfy_jc2017'] = 'admin/acitivities/player_qualify_jc2017';

$route['ajax/nodl'] = 'admin/acitivities/details_nodal_ofcr';
$route['ajax/odtl'] = 'admin/acitivities/details_organization';
$route['entryformpdf'] = 'admin/acitivities/download_pdf_entryform';

$route['cluster'] = 'admin/acitivities/manage_cluster';

$route['entry_form/(:num)/(:num)'] = 'entry_form/$0';
$route['final_submit/(:num)/(:num)'] = 'final_submit/$0';

$route['create-leaderboard'] = 'create_leader_board/index';

$route['ajax/pdtl'] = 'admin/acitivities/details_player_jc2017';
$route['ajax/pdtl_ac2018'] = 'admin/acitivities/pdtl_to_edit_ac2018';

$route['updt_crnt_ctgr_get'] = 'admin/acitivities_v2/updt_slctd_ctgr_get';
$route['updt_crnt_ctgr_set'] = 'admin/acitivities_v2/updt_slctd_ctgr_set';
$route['qualify'] = 'admin/acitivities_v2/qualify';

$route['players-images-zipped'] = 'plugins/download_report/registered_players_images_zip';
$route['officers-images-zipped'] = 'plugins/download_report/registered_officers_images_zip'; // Officers images OD form 

$route['feedback-suggestion-dashboard'] = 'admin/feedback_suggestion/dashboard';
$route['feedback-suggestion'] = 'admin/feedback_suggestion/fdbk_n_sugg';
$route['feedback-suggestion-faq'] = 'admin/feedback_suggestion/faq';
$route['feedback-suggestion-create-posts'] = 'admin/feedback_suggestion/aipscb_create_post';
$route['feedback-suggestion-setting'] = 'admin/feedback_suggestion/setting';
$route['feedback-suggestion-timeline/(:num)'] = 'admin/feedback_suggestion/timeline/$1';
$route['feedback-suggestion-timeline-reply-edit/(:num)'] = 'admin/feedback_suggestion/update_reply/$1';


//Tournament Allocation

$route['tournament-allocation'] = 'admin/tournament_allocation/index';

$route['tournament-allocation-add'] = 'admin/tournament_allocation/tournament_add';
$route['^(tournament-allocation-edit/)(:any)?$'] = "admin/tournament_allocation/tournament_edit/$2";

//$route['tournament-allocation-listing'] = 'admin/tournament_allocation/listing';


$route['privacy-policy'] = 'welcome/privacy_policy';
$route['terms-conditions'] = 'welcome/terms_conditions';
$route['sports-app'] = 'welcome/sports_app'; /* By Kumar */
$route['world-police-and-fire-games-2019'] = 'welcome/fire_games_2019'; /* Added by Kumar on 05-June-2019 */

$route['world-police-and-fire-games'] = 'welcome/fire_games_2023'; 
$route['world-police-and-fire-games-2025'] = 'welcome/fire_games_2025'; 

$route['aipscb-2018-events-brief'] = 'welcome/aipscb_2018_brief'; /* Added by Kumar on 06-August-2019 */

$route['previous-calendar-2018-19'] = 'welcome/previous_calendar'; /* Added by Kumar on 28-August-2019 */

$route['aipscb-gallery-2018'] = 'welcome/gallery_2018'; /* Added by Kumar on 07-November-2019 */

$route['aipscb-gallery-2019'] = 'welcome/gallery_2019'; /* Added by Kumar on 04-October-2021 */

$route['aipscb-gallery-2021'] = 'welcome/gallery_2021'; /* Added by Kamal on 022-June-2022 */
$route['aipscb-gallery-2022'] = 'welcome/gallery_2022'; /* Added by Kamal on 10-April-2023 */
$route['aipscb-gallery-2023'] = 'welcome/gallery_2023'; /* Added by Kamal on 13-June-2024 */

$route['band-tune'] = 'welcome/band_tune'; /* Added by Kumar on 09-December-2019 */
$route['get-events-by-year'] = 'welcome/ajax_event_list';
$route['get-event-details'] = 'welcome/ajax_event_details';
$route['fetch-gallery-data'] = 'welcome/fetch_gallery_data';

//new route
$route['about-us'] = 'welcome/about_us';

$route['privacy-policy'] = 'welcome/privacy_police';
$route['terms-and-condition'] = 'welcome/terms_and_condition';
$route['notification'] = 'welcome/notification';
$route['world-police'] = 'welcome/world_police';
$route['achievement'] = 'welcome/achievement';
$route['get-file-based-event'] = 'welcome/download_event_file';
$route['get-notification-and-announcement'] = 'welcome/get_notification_and_announcement';
$route['get-notification-and-announcement-data'] = 'welcome/get_notification_and_announcement_data';
//new route end

/* for remove final submit */
$route['remove_final_submit'] = 'admin/acitivities/remove_final_submit';
$route['ajax/removedtl'] = 'admin/acitivities/remove_final_submit_by_admin';

$route['event-wise-detail-report'] = 'admin/acitivities/event_wise_dtls_report';

$route['previous-calendar-2019-20'] = 'welcome/previous_calendar_2019_20'; /* Added by Ravi on 26-May-2020 */
$route['previous-calendar-2020-21'] = 'welcome/previous_calendar_2020_21'; /* Added by Ravi on 26-May-2020 */

$route['sports-calendar-2022-23'] = 'welcome/latest_sports_calender'; /* Added by Kumnar on 13-April-2022 */

$route['previous-calendar-2021-22'] = 'welcome/previous_calendar_2021_22'; /* Added by Kamal on 22-June-2022 */
$route['previous-calendar-2022-23'] = 'welcome/previous_calendar_2022_23'; /* Added by Kamal on 10-April-2023 */
$route['previous-calendar-2023-24'] = 'welcome/previous_calendar_2023_24'; /* Added by Kamal on 13-June-2024 */


// begin::Rules pages routes
$route['aip-games'] = 'welcome/aip_games';
$route['band-competition'] = 'welcome/band_competition';
$route['commando-competition'] = 'welcome/commando_competition';
$route['duty-meet'] = 'welcome/duty_meet';
$route['duty-meet-shooting'] = 'welcome/duty_meet_shooting';
$route['equistrian-meet'] = 'welcome/equistrian_meet';
$route['pm-medal-for-life-saving'] = 'welcome/pm_medal_for_life_saving';
// end::Rules pages routes

/*
| -------------------------------------------------------------------------
| Setup Controller for each request
| -------------------------------------------------------------------------
|
| -------------------------------------------------------------------------
| OLD ROUTES
| -------------------------------------------------------------------------
|	$route['mis'] = 'admin/acitivities/mng_info_sys';
|   $route['registration-detail'] = 'registration_details';
|   $route['registration-detail'] = 'admin/registration_details/regi_dtls';
|	$route['qualify'] = 'admin/acitivities_v2/qualify';
|	$route['updt_crnt_ctgr_get'] = 'admin/acitivities_v2/updt_slctd_ctgr_get';
|	$route['updt_crnt_ctgr_set'] = 'admin/acitivities_v2/updt_slctd_ctgr_set';
|
|   --- Registration Details -- 
|	$route['registration-detail-report'] = 'admin/registration_details/regi_dtls_report';

|	$route['final_submit/(:num)/(:num)'] = 'final_submit/$0';
|	$route['ajax/odtl'] = 'admin/acitivities/details_organization';
|
|
| -------------------------------------------------------------------------
| New ROUTES
| -------------------------------------------------------------------------
|
|
*/

$route['final_submit_section/(:num)/(:num)'] = 'final_submit_section/$0';


$route['registration-detail'] = 'admin/registration_details/regi_dtls';
$route['registration-detail-section'] = 'admin/registration_details_section/regi_dtls_section';

$route['get-all-event-and-event-status-count'] = 'admin/registration_details/get_all_event_and_event_status_count';

$route['registration-detail-report-section'] = 'admin/registration_details_section/regi_dtls_report_section';
$route['registration-detail-cpo-section'] = 'admin/registration_details_section/regi_dtls_cpo_section';
$route['registration-detail-players-section'] = 'admin/registration_details_section/regi_dtls_players_section/';


$route['mis'] = 'admin/acitivities_mis/mng_info_sys';
$route['mis_section'] = 'admin/acitivities_mis_section/mng_info_sys';


$route['updt_crnt_ctgr_get_section'] = 'admin/activities_mis_section_profile/updt_slctd_ctgr_get_section';
$route['updt_crnt_ctgr_set_section'] = 'admin/activities_mis_section_profile/updt_crnt_ctgr_set_section';


$route['qualify_section'] = 'admin/qualify_section/qualify';
$route['wpfg-vendors-regarding-supply-kit-items'] = 'welcome/wpfg_vendors_supply_kit_items';
$route['tenders-and-notices'] = 'welcome/notice';
/* End of file routes.php */
/* Location: ./application/config/routes.php */
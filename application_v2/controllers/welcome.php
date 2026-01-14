<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Welcome extends CI_Controller{
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function __construct(){
        parent::__construct();
        $this->load->helper(array('url', 'top_navbar', 'event_gallery'));

        if (strpos($this->input->server('REQUEST_URI'), 'welcome')){
            show_404();
        }

        $this->load->library(array('tank_auth', 'admin/activities_lib'));
        $this->load->helper('tournament_allocation');
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    function _load_view(&$header, &$main_path, &$footer, &$data)
    {
        $this->load->view('v2/parts/header', $header);
        $this->load->view($main_path['page_name'], $data);
        if (isset($main_path['page_name']) && !in_array($main_path['page_name'], array('la_games'))) {
            $this->load->view('v2/parts/footer', $footer);
        } else {
            $this->load->view('v2/parts/footer_lagames', $footer);
        }
    }

    function index_temp()
    {
        $this->load->model('admin_acitivities_model');

        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'index';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url();
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'index';
        $footer['page']             = 'index';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/fonts/flaticons/flaticon.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );

        $data['imw_list'] = $this->admin_acitivities_model->imw_showcased();
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_Homepage();

        $this->load->view('temporarily_unavailable_page');
    }

    function index()
    {
        $this->load->model('admin_acitivities_model');

        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'index';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url();
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'v2/index';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
            'assets/v2/js/landing.js',
        );
        $data['session_years'] = $this->admin_acitivities_model->get_session_year();
        $data['sport_lagacy'] = $this->admin_acitivities_model->sport_legacy();
        $data['sport_image'] = $this->admin_acitivities_model->sport_image();
        $data['imw_list'] = $this->admin_acitivities_model->imw_showcased();
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_Homepage();

        // print_r('<pre>');
        // print_r($data );
        // die;
        $this->_load_view($header, $main_path, $footer, $data);
    }

    public function ajax_event_list()
    {
        $session_year = $this->input->post('session_year');
        $month = $this->input->post('month');
        $this->load->model('admin_acitivities_model');
        $events = $this->admin_acitivities_model->get_event_list($session_year,$month);

        if (!empty($events)) {
            foreach ($events as &$event) {
                $event->status= get_status_for_listing(
                    $event->ta_start_dt,
                    $event->ta_end_dt,
                    $event->dt_active_reg_from,
                    $event->dt_active_reg_to,
                    $event->backend_satus,
                    $event->isCancel,
                    $event->event_slug,
                    $event->event_asgn_org
                );
            }
        }
        header('Content-Type: application/json');
        echo json_encode(['events' => $events]);
    }

    public function ajax_event_details(){
        $event_id = $this->input->post('event_id');
        $this->load->model('admin_acitivities_model');
        $event = $this->admin_acitivities_model->get_event_details($event_id);

        if (!empty($event)) {
            $event->status = get_remarks_for_listing(
                $event->ta_start_dt,
                $event->ta_end_dt,
                $event->dt_active_reg_from,
                $event->dt_active_reg_to,
                $event->backend_satus,
                $event->isCancel,
                $event->event_slug, // ✅ fixed spelling
                $event->event_asgn_org
            );
            
            $event->evnet_profile = !empty($event->event_asgn_org) ? allsport_profile_image($event->event_asgn_org) : ''; 
            $event->event_date =  !empty($event->ta_start_dt) ? date('M j', strtotime($event->ta_start_dt)) . ' to ' . date('j, Y', strtotime($event->ta_end_dt)):'Yet to be decided';
            $event->registration_date = !empty($event->dt_active_reg_from) ? date('M j', strtotime($event->dt_active_reg_from)) . ' to ' . date('j, Y', strtotime($event->dt_active_reg_to)):'Yet to be decided';
        }
       
        header('Content-Type: application/json');
        echo json_encode(['events' => $event]);
        exit;
    }

    public function fetch_gallery_data()
    {
        $this->load->model('admin_acitivities_model');
        $sessionYear = $this->input->post('session_year');
        $eventId = $this->input->post('event_id');
        $page = !empty($this->input->post('page')) ? $this->input->post('page') : 1;
      
        $limit = 6; 
        $offset = ($page - 1) * $limit;

        // Get filtered gallery items
        $galleryItems = $this->admin_acitivities_model->get_gallery_items($sessionYear, $eventId, $limit, $offset);
        $totalItems = $this->admin_acitivities_model->get_gallery_count($sessionYear, $eventId);
    
       $currentPage = isset($_POST['page']) ? (int)$_POST['page'] : 1;
        $totalPages = ceil($totalItems / $limit);

        echo json_encode([
            'data' => $galleryItems,
            'total' => $totalItems,
            'limit' => $limit,
            'current_page' => $currentPage,
            'total_pages' => $totalPages
        ]);
    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    /*function judo()
    {
        $header['title'] = 'Judo | All India Police Sports Control Board';
        $header['description'] = '';
        $header['keywords'] = '';
        $header['page'] = 'judo';

        $header['og_title'] = $header['title'];
        $header['og_desc'] =  $header['description'];
        $header['og_image'] =base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_img_width'] ='1000';
        $header['og_img_height'] ='500';
        $header['og_site_name'] =base_url().'la-games/judo';

        // $header['twitter_card'] ='summary_large_image';
        // $header['twitter_title'] =$header['title'];
        // $header['twitter_site'] ='@allsportin';
        // $header['twitter_creator'] ='@allsportin';
        // $header['twitter_desc'] =$header['og_desc'];
        // $header['twitter_url'] =$header['og_site_name'];
        // $header['twitter_img'] =$header['og_image'];

        $header['canonical_url'] = $header['og_site_name'];

        $main_path['page_name'] = 'judo';
        $footer['page'] = 'judo';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/style.css',
            'assets/lagames/css/style-judo.css',
            'assets/lagames/css/responsive-judo.css'
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );
        $footer['javascript'] = array(
            'assets/js/bootstrap.min.js',
            'assets/lagames/js/jquery.gotop.js',
            'assets/lagames/js/lagames-index.js'
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }*/

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function la_games()
    {
        $header['title']            = 'LA Games | All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'lagames';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'la-games';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'la_games';
        $footer['page']             = 'lagames';

        $header['stylesheet'] = array(
            'assets/lagames/css/portfolio/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/lagames/css/portfolio/plyr.css',
            'assets/lagames/css/portfolio/jquery.fancybox.min.css',
            'assets/lagames/css/portfolio/slick.css',
            'assets/lagames/css/portfolio/jquery.mCustomScrollbar.css',
            'assets/lagames/css/portfolio/style.css',
            'assets/lagames/css/portfolio/portfolio.css',
            'assets/css/style.css',
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );
        $footer['javascript'] = array(
            'assets/lagames/js/portfolio/bootstrap.min.js',
            'assets/lagames/js/portfolio/plyr.js',
            'assets/lagames/js/portfolio/playr-init.js',
            'assets/lagames/js/portfolio/jquery.fancybox.min.js',
            'assets/lagames/js/portfolio/slick.min.js',
            'assets/lagames/js/portfolio/jquery.mCustomScrollbar.concat.min.js',
            'assets/lagames/js/portfolio/portfolio.js',
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function sports_app()
    {
        $header['title']            = 'Application | All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'sports_app';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'sports-app';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'sports_app';
        $footer['page']             = 'sports_app';

        $this->load->view($main_path['page_name'], $main_path);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function privacy_policy()
    {
        $header['title']            = 'Privacy Policy | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'privacy-policy';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'privacy-policy';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'privacy-policy';
        $footer['page']             = 'privacy-policy';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/fonts/flaticons/flaticon.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function terms_conditions()
    {
        $header['title']            = 'Terms & Conditions | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'terms-conditions';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'terms-conditions';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'terms-conditions';
        $footer['page']             = 'terms-conditions';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/fonts/flaticons/flaticon.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function fire_games_2019()
    {
        $header['title']            = 'World Police and Fire Games - 2019 | AIPSCB';
        $header['description']      = 'The World Police and Fire Games is a worldwide sporting event held every two years with +10,000 attendees. The games are an Olympic-style competition of policemen and firefighters from 70+ countries across the world who compete in +60 sports. The World Police and Fire Games will be held in Chengdu, China in 2019 (August 8 - 18, 2019).';
        $header['keywords']         = 'AIPSCB, World Police and Fire Games - 2019, Chengdu, Chengdu China';
        $header['page']             = 'worldpolice2019';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'world-police-and-fire-games-2019';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/wpfg-2019-social-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'v2/worldpolice2019';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/wow_book.css'
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
            'assets/v2/js/imglazyload.js',
            'assets/v2/js/wow_book.min.js',
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }

    function fire_games_2025()
    {
        $header['title']            = 'World Police and Fire Games - 2019 | AIPSCB';
        $header['description']      = 'The World Police and Fire Games is a worldwide sporting event held every two years with +10,000 attendees. The games are an Olympic-style competition of policemen and firefighters from 70+ countries across the world who compete in +60 sports. The World Police and Fire Games will be held in Chengdu, China in 2019 (August 8 - 18, 2019).';
        $header['keywords']         = 'AIPSCB, World Police and Fire Games - 2019, Chengdu, Chengdu China';
        $header['page']             = 'worldpolice2019';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'world-police-and-fire-games-2019';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/wpfg-2019-social-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'v2/worldpolice2025';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/wow_book.css'
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
            'assets/v2/js/imglazyload.js',
            'assets/v2/js/wow_book.min.js',
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }

    function fire_games_2023()
    {
        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'worldpolice';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'world-police-and-fire-games-2019';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'v2/worldpolice';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/wow_book.css'
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
            'assets/v2/js/imglazyload.js',
            'assets/v2/js/wow_book.min.js',
            'assets/v2/js/worldpolice.js',
        );
    
        $this->_load_view($header, $main_path, $footer, $data);
    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function aipscb_2018_brief()
    {
        $header['title']            = 'AIPSCB - 2018 Events Brief | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'aipscb-2018-brief';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'aipscb-2018-events-brief';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'aipscb-2018-brief';
        $footer['page']             = 'aipscb-2018-brief';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/wow_book.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/wow_book.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function previous_calendar()
    {
        $header['title']            = 'Last Year Calendar 2018-19 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'previous-calendar';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'previous-calendar-2018-19';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'previous-calendar-2018-19';
        $footer['page']             = 'previous-calendar';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2018-2019');

        $this->_load_view($header, $main_path, $footer, $data);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function gallery_2018()
    {
        $header['title']            = 'AIPSCB Event Gallery 2018 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'gallery-2018';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'aipscb-gallery-2018';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'event_gallery_2018';
        $footer['page']             = 'gallery-2018';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2018-2019');

        $this->_load_view($header, $main_path, $footer, $data);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function gallery_2019()
    {
        $header['title']            = 'AIPSCB Event Gallery 2019 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'gallery-2019';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'aipscb-gallery-2019';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'event_gallery_2019';
        $footer['page']             = 'gallery-2019';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2019-2020');

        $this->_load_view($header, $main_path, $footer, $data);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------
    
    function gallery_2021()
    {
        $header['title']            = 'AIPSCB Event Gallery 2021 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'gallery-2021';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'aipscb-gallery-2021';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'event_gallery_2021';
        $footer['page']             = 'gallery-2021';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2021-2022');

        $this->_load_view($header, $main_path, $footer, $data);
    }

    function gallery_2022()
    {
        $header['title']            = 'AIPSCB Event Gallery 2022 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'gallery-2022';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'aipscb-gallery-2022';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'event_gallery_2022';
        $footer['page']             = 'gallery-2022';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2022-2023');

        $this->_load_view($header, $main_path, $footer, $data);
    }

    function gallery_2023()
    {
        $header['title']            = 'AIPSCB Event Gallery 2023 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'gallery-2023';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'aipscb-gallery-2023';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'event_gallery_2023';
        $footer['page']             = 'gallery-2023';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2023-2024');

        $this->_load_view($header, $main_path, $footer, $data);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function band_tune()
    {
        $header['title']            = 'Band Tunes | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'band-tune';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'band-tune';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'band_tune';
        $footer['page']             = 'band-tune';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/wow_book.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/wow_book.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }
    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function previous_calendar_2019_20()
    {
        $header['title']            = 'Last Year Calendar 2019-20 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'previous-calendar';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'previous-calendar-2019-20';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'previous-calendar-2019-20';
        $footer['page']             = 'previous-calendar';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2019-2020');

        $this->_load_view($header, $main_path, $footer, $data);
    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function previous_calendar_2020_21()
    {
        $header['title']            = 'Last Year Calendar 2020-21 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'previous-calendar';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'previous-calendar-2020-21';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'previous-calendar-2020-21';
        $footer['page']             = 'previous-calendar';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2020-2021');

        $this->_load_view($header, $main_path, $footer, $data);
    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    function latest_sports_calender()
    {
        redirect('#calendar_table');
        
        $header['title']            = 'Sports Calendar 2022-23 | AIPSCB';
        $header['description']      = 'Sports Calendar of AIPSCB for the year 2022-23.';
        $header['keywords']         = 'AIPSCB, AIPSCB Sports Calendar, Duty Meet Calendar, Sports Calendar 2022-23';
        $header['page']             = 'latest_sports_calender';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'sports-calendar-2022-23';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'latest-sports-calender';
        $footer['page']             = 'latest_sports_calender';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/datatables.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/datatables.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }

    function previous_calendar_2021_22()
    {
        $header['title']            = 'Last Year Calendar 2021-22 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'previous-calendar';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'previous-calendar-2021-22';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'previous-calendar-2021-22';
        $footer['page']             = 'previous-calendar';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2021-2022');

        $this->_load_view($header, $main_path, $footer, $data);
    }

    function previous_calendar_2022_23()
    {
        $header['title']            = 'Last Year Calendar 2022-23 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'previous-calendar';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'previous-calendar-2022-23';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'previous-calendar-2022-23';
        $footer['page']             = 'previous-calendar';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2022-2023');

        $this->_load_view($header, $main_path, $footer, $data);
    }

    function previous_calendar_2023_24()
    {
        $header['title']            = 'Last Year Calendar 2023-24 | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'previous-calendar';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'previous-calendar-2023-24';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'previous-calendar-2023-24';
        $footer['page']             = 'previous-calendar';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $data['dynamic_calendar_data'] = $this->activities_lib->_get_all_event_list_for_PrevousYear('2023-2024');

        $this->_load_view($header, $main_path, $footer, $data);
    }

    /** Rules pages **/
    function aip_games()
    {
        $header['title']            = ' AIP Games | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'aip_games';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'aip-games';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'aip-games';
        $footer['page']             = 'aip_games';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $this->_load_view($header, $main_path, $footer, $data);
    }

    function band_competition()
    {
        $header['title']            = 'Band Competition | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'band_competition';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'band-competition';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'band-competition';
        $footer['page']             = 'band_competition';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $this->_load_view($header, $main_path, $footer, $data);
    }

    function commando_competition()
    {
        $header['title']            = 'Commando Competition | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'commando_competition';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'commando-competition';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'commando-competition';
        $footer['page']             = 'commando_competition';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $this->_load_view($header, $main_path, $footer, $data);
    }

    function duty_meet()
    {
        $header['title']            = 'Duty Meet | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'duty_meet';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'duty-meet';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'duty-meet';
        $footer['page']             = 'duty_meet';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $this->_load_view($header, $main_path, $footer, $data);
    }

    function duty_meet_shooting()
    {
        $header['title']            = 'Duty Meet Shooting | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'duty_meet_shooting';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'duty-meet-shooting';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'duty-meet-shooting';
        $footer['page']             = 'duty_meet_shooting';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $this->_load_view($header, $main_path, $footer, $data);
    }

    function equistrian_meet()
    {
        $header['title']            = 'Equistrian Meet | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'equistrian_meet';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'equistrian-meet';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'equistrian-meet';
        $footer['page']             = 'equistrian_meet';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $this->_load_view($header, $main_path, $footer, $data);
    }

    function pm_medal_for_life_saving()
    {
        $header['title']            = 'PM Medal For Life Saving | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'pm_medal_for_life_saving';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'pm-medal-for-life-saving';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'pm-medal-for-life-saving';
        $footer['page']             = 'pm_medal_for_life_saving';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );
        
        $this->_load_view($header, $main_path, $footer, $data);
    }

    function wpfg_vendors_supply_kit_items()
    {
        $header['title']            = 'Empanelment of vendors regarding supply of kit items | AIPSCB';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'wpfg-vendors-regarding-supply-kit-items';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url().'wpfg-vendors-regarding-supply-kit-items';
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = $header['og_site_name'];

        $main_path['page_name']     = 'wpfg-vendors-regarding-supply-kit-items';
        $footer['page']             = 'wpfg-vendors-regarding-supply-kit-items';

        $header['stylesheet'] = array(
            'assets/css/bootstrap.min.css',
            'assets/css/font-awesome.min.css',
            'assets/fonts/flaticons/flaticon.css',
            'assets/css/reset.css',
            'assets/css/jquery.fancybox.min.css',
            'assets/css/style.css?ver='.time(),
            'assets/css/responsive.css?ver='.time()
        );
        $header['javascript'] = array(
            'assets/js/jquery-2.1.4.min.js',
            'assets/js/modernizr-2.8.3.min.js'
        );

        $footer['javascript'] = array(
            'assets/js/popper.js',
            'assets/js/bootstrap.min.js',
            'assets/js/lazysizes.min.js',
            'assets/js/isotope.pkgd.min.js',
            'assets/js/jquery.fancybox.min.js',
            'assets/js/imglazyload.js',
            'assets/js/smoothscroll.js',
            'assets/js/index.js?ver='.time(),
        );

        $this->_load_view($header, $main_path, $footer, $data);
    }

    function notice()
    {
        $this->load->model('admin_acitivities_model');

        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'tenders';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url();
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'v2/tenders';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/aboutus.css',
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
        );
        $data['session_years'] = $this->admin_acitivities_model->get_session_year();
    
        $this->_load_view($header, $main_path, $footer, $data);
    }

    // --------- --------- --------- --------- --------- --------- --------- --------- --------- ---------

    // ABOUT US PAGE 
    public function about_us(){
        $this->load->model('admin_acitivities_model');

        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'aboutus';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url();
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'v2/aboutus';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/aboutus.css',
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
            'assets/v2/js/aboutus.js',
        );
        $data['session_years'] = $this->admin_acitivities_model->get_session_year();
    
        $this->_load_view($header, $main_path, $footer, $data);
    }

    public function privacy_police(){
       
        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'privacypolicy';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url();
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'v2/privacypolicy';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/privacypolicy.css',
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
        );
    
        $this->_load_view($header, $main_path, $footer, $data);
    }

    public function terms_and_condition(){
       
        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'termsandcondition';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url();
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'v2/termsandcondition';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/privacypolicy.css',
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
        );
    
        $this->_load_view($header, $main_path, $footer, $data);
    }

    public function notification(){
        $this->load->model('admin_acitivities_model');
        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'notification';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url();
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'v2/notification';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/notification.css',
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
            'assets/v2/js/notification.js',
        );

        $data['session_years'] = $this->admin_acitivities_model->get_session_year();
        $this->_load_view($header, $main_path, $footer, $data);
    }

    public function achievement(){
        $this->load->model('admin_acitivities_model');
        $header['title']            = 'All India Police Sports Control Board';
        $header['description']      = '';
        $header['keywords']         = '';
        $header['page']             = 'achievement';

        $header['og_title']         = $header['title'];
        $header['og_type']          = 'website';
        $header['og_url']           = base_url();
        $header['og_desc']          = $header['description'];
        $header['og_site_name']     = $header['og_url'];
        $header['og_image']         = base_url().'assets/img/aipscb-facebook-share.jpg';
        $header['og_image_type']    = 'image/jpg';
        $header['og_img_width']     = '1000';
        $header['og_img_height']    = '500';

        $header['canonical_url']    = base_url();

        $main_path['page_name']     = 'v2/achievement';
        $footer['page']             = 'v2/parts/footer';

        $header['stylesheet'] = array(
            'assets/v2/css/header.css?ver='.time(),
            'assets/v2/css/footer.css?ver='.time(),
            'assets/v2/css/herosection.css',
            'assets/v2/css/landing.css',
            'assets/v2/css/global.css',
            'assets/v2/css/achievement.css',
        );
        $header['javascript'] = array(
        );

        $footer['javascript'] = array(
            'assets/v2/js/CollapseMobileSportsCalender.js',
            'assets/v2/js/notification.js',
            'assets/v2/js/achievement.js',
        );
        $data['session_years'] = $this->admin_acitivities_model->get_session_year();
    
        $this->_load_view($header, $main_path, $footer, $data);
    }

    public function download_event_file(){
        $event_id = $this->input->post('event_id');
        $file_type = $this->input->post('file_type');
        $this->load->model('admin_acitivities_model');
        $events = $this->admin_acitivities_model->download_event_file($event_id);

        $allFile = [
            'joiningInstruction' => !empty($events->join_file_path) ? base_url() . $events->join_file_path . '/' . $events->join_file_name:null,
            'fianlResult'=> !empty($events->result_file_path) ? base_url() . $events->result_file_path . '/' . $events->result_file_name : null,
            'other'=> !empty($events->lo_path) ? base_url() . $events->lo_path . '/' . $events->lo_name : null,
        ];
    
        $filePath =$allFile[$file_type];
       
        header('Content-Type: application/json');
        echo json_encode(['filePath' => $filePath]);
    }

    public function get_notification_and_announcement(){
      
        //  $event_id = $this->input->post('event_id');
        $file_type = $this->input->post('alerts_type');
      
        $this->load->model('admin_acitivities_model');
        $allData = $this->admin_acitivities_model->get_notification_and_announcement($file_type);
    
        header('Content-Type: application/json');
        echo json_encode(['data' => $allData]);
    }

    public function get_notification_and_announcement_data(){
        $this->load->model('admin_acitivities_model');
        $notify_id = $this->input->post('notifyId');
        $notify_type = $this->input->post('notifyType');
        
        if($notify_type === 'announcement'){
            $data = $this->admin_acitivities_model->get_announcement($notify_id);
        }else{
            $data = $this->admin_acitivities_model->get_notification($notify_id);
        }

        header('Content-Type: application/json');
        echo json_encode(['data' => $data]);
        
    }

    public function get_medal_winner_player_list(){
        $session_year = $this->input->post('session_year');
        // print_r($session_year );die;
        $events = $this->db->query("
            SELECT id, event_name, session_year 
            FROM medal_event_list 
            WHERE session_year = '".$session_year."'
        ")->result_array();

        $this->db->select('
            mwp.id,
            mwp.player_name,
            mwp.session_year,
            mwp.event_id,
            e.event_name,
            mwp.sport_id,
            s.sport_name,
            mwp.state_cpo_id,
            st.state_cpo_name,
            st.icon_name,
            mwp.gold,
            mwp.silver,
            mwp.bronze,
            mwp.image_path,
            mwp.image_name,
            mwp.image_original_name,
            mwp.status,
            mwp.created_at,
            mwp.updated_at
        ');
        $this->db->from('medal_winner_players mwp');
        $this->db->join('medal_event_list e', 'e.id = mwp.event_id', 'left');
        $this->db->join('ref_sports_name s', 's.sport_id = mwp.sport_id', 'left');
        $this->db->join('aipscb_state_cpo_list st', 'st.user_id = mwp.state_cpo_id', 'left');
        $this->db->where('mwp.session_year', $session_year);

        $players = $this->db->get()->result_array();

        // Event wise players 
        $groupedPlayers = [];
        foreach ($players as $p) {
            $groupedPlayers[$p['event_id']][] = $p;
        }

        // Final response build
        $result = [];
        foreach ($events as $e) {
            $result[] = [
                "event_name"   => $e['event_name'],
                "session_year" => $e['session_year'],
                "players"      => isset($groupedPlayers[$e['id']]) ? $groupedPlayers[$e['id']] : []
            ];
        }
        // print_r( $result);die;
        header('Content-Type: application/json');
        echo json_encode($result, JSON_PRETTY_PRINT);
    }

}
/* End of file user_list.php */
/* Location: ./application/controllers/user_list.php */
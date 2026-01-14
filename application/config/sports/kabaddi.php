<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

   $config['kabaddi']['type_1']['type_0'] = array(
    'sport_id' => 16,
    'sport_patten' => 1,
    'display_as' => 'Kabaddi',
	    'data' => array(
	        'Men' => array(
	        			'cluster_kabaddi_m' => 'Cluster Kabaddi Men'
	        	),
	        'Women' => array(
	        			'cluster_kabaddi_W' => 'Cluster Kabaddi Women'

	    	)
	    )
);
$config['kabaddi']['type_1']['type_1'] = array(

    'cluster_kabaddi_m'  => array('s'=>'kabaddi','s_t'=>'Kabaddi','s_i'=>16,'g'=>'men','g_t'=>'Men','t'=>'Cluster Kabaddi Men','t2'=>false),
    'cluster_kabaddi_w'  => array('s'=>'kabaddi','s_t'=>'Kabaddi','s_i'=>16,'g'=>'women','g_t'=>'Women','t'=>'Cluster Kabaddi Women','t2'=>false)
);
$config['kabaddi']['type_1']['type_2'] = array(
    
			    'cluster_kabaddi_m',
			    'cluster_kabaddi_w'
);

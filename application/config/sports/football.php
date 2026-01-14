<?php 
 if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['football']['type_1']['type_0'] = array(
    'sport_id' => 2,
    'sport_patten' => 1,
    'display_as' => 'Football',
	    'data' => array(
	        'Men' => array(
	        			'cluster_football_m' => 'Cluster Football Men'
	        	),
	        'Women' => array(
	        			'cluster_football_w' => 'Cluster Football Women'

	    	)
	    )
);
$config['football']['type_1']['type_1'] = array(

    'cluster_football_m'  => array('s'=>'football','s_t'=>'Football','s_i'=>2,'g'=>'men','g_t'=>'Men','t'=>'Cluster Football Men','t2'=>false),
    'cluster_football_w'  => array('s'=>'football','s_t'=>'Football','s_i'=>2,'g'=>'women','g_t'=>'Women','t'=>'Cluster Football Women','t2'=>false)
);
$config['football']['type_1']['type_2'] = array(
    
			    'cluster_football_m',
			    'cluster_football_w'
);

/*$config['football']['type_1']['setting'] = array(
    
        'cluster_football_m' => array('max_players'=>1, 'min_players'=>0, 'sport_cat_text'=> 'Football Men Team'),
        'cluster_football_w'=> array('max_players'=>1,'min_players'=>0, 'sport_cat_text'=> 'Football Women Team')
);*/
    

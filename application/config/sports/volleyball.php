<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['volleyball']['type_1']['type_0'] = array(
    'sport_id' => 7,
    'sport_patten' => 1,
    'display_as' => 'Volleyball',
	    'data' => array(
	        'Men' => array(
	        			'cluster_volleyball_m' => 'Cluster Volleyball Men'
	        	),
	        'Women' => array(
	        			'cluster_volleyball_w' => 'Cluster Volleyball Women'

	    	)
	    )
);
$config['volleyball']['type_1']['type_1'] = array(

    'cluster_volleyball_m'  => array('s'=>'volleyball','s_t'=>'Volleyball','s_i'=>7,'g'=>'men','g_t'=>'Men','t'=>'Cluster Volleyball Men','t2'=>false),
    'cluster_volleyball_w'  => array('s'=>'volleyball','s_t'=>'Volleyball','s_i'=>7,'g'=>'women','g_t'=>'Women','t'=>'Cluster Volleyball Women','t2'=>false)
);
$config['volleyball']['type_1']['type_2'] = array(
    
			    'cluster_volleyball_m',
			    'cluster_volleyball_w'
);
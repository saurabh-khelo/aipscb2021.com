<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['handball']['type_1']['type_0'] = array(
    'sport_id' => 15,
    'sport_patten' => 1,
    'display_as' => 'Handball',
	    'data' => array(
	        'Men' => array(
	        			'cluster_handball_m' => 'Cluster Handball Men'
	        	),
	        'Women' => array(
	        			'cluster_handball_w' => 'Cluster Handball Women'

	    	)
	    )
);
$config['handball']['type_1']['type_1'] = array(

    'cluster_handball_m'  => array('s'=>'handball','s_t'=>'handball','s_i'=>15,'g'=>'men','g_t'=>'Men','t'=>'Cluster Handball Men','t2'=>false),
    'cluster_handball_w'  => array('s'=>'handball','s_t'=>'Handball','s_i'=>15,'g'=>'women','g_t'=>'Women','t'=>'Cluster Handball Women','t2'=>false)
);
$config['handball']['type_1']['type_2'] = array(
    
			    'cluster_handball_m',
			    'cluster_handball_w'
);
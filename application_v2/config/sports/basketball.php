<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['basketball']['type_1']['type_0'] = array(
    'sport_id' => 8,
    'sport_patten' => 1,
    'display_as' => 'Basketball',
	    'data' => array(
	        'Men' => array(
	        			'cluster_basketball_m' => 'Cluster Basketball Men'
	        	),
	        'Women' => array(
	        			'cluster_basketball_w' => 'Cluster Basketball Women'

	    	)
	    )
);
$config['basketball']['type_1']['type_1'] = array(

    'cluster_basketball_m'  => array('s'=>'basketball','s_t'=>'Basketball','s_i'=>8,'g'=>'men','g_t'=>'Men','t'=>'Cluster Basketball Men','t2'=>false),
    'cluster_basketball_w'  => array('s'=>'basketball','s_t'=>'Basketball','s_i'=>8,'g'=>'women','g_t'=>'Women','t'=>'Cluster Basketball Women','t2'=>false)
);
$config['basketball']['type_1']['type_2'] = array(
    
			    'cluster_basketball_m',
			    'cluster_basketball_w'
);

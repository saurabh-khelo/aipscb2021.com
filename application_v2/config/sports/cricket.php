<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['cricket']['type_1']['type_0'] = array(
    'sport_id' => 1,
    'sport_patten' => 1,
    'display_as' => 'Cricket',
	'data' => array(
	    'Men' => array(
	    		'cluster_cricket_m' => 'Cluster Cricket Men'
	    	),
	    'Women' => array(
	    		'cluster_cricket_w' => 'Cluster Cricket Women'
		)
	)
);

$config['cricket']['type_1']['type_1'] = array(
    'cluster_cricket_m'  => array('s'=>'cricket','s_t'=>'Cricket','s_i'=>2,'g'=>'men','g_t'=>'Men','t'=>'Cluster Cricket Men','t2'=>false),
    'cluster_cricket_w'  => array('s'=>'cricket','s_t'=>'Cricket','s_i'=>2,'g'=>'women','g_t'=>'Women','t'=>'Cluster Cricket Women','t2'=>false)
);

$config['cricket']['type_1']['type_2'] = array(
	'cluster_cricket_m',
	'cluster_cricket_w'
);

    

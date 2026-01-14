<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

$config['kho_kho']['type_1']['type_0'] = array(
    'sport_id' => 35,
    'sport_patten' => 1,
    'display_as' => 'Kho Kho',
	    'data' => array(
	        'Men' => array(
	        			'cluster_kho_kho_m' => 'Cluster Kho Kho Men'
	        	),
	        'Women' => array(
	        			'cluster_kho_kho_w' => 'Cluster Kho Kho Women'

	    	)
	    )
);
$config['kho_kho']['type_1']['type_1'] = array(

    'cluster_kho_kho_m'  => array('s'=>'kho_kho','s_t'=>'Kho Kho','s_i'=>35,'g'=>'men','g_t'=>'Men','t'=>'Cluster Kho Kho Men','t2'=>false),
    'cluster_kho_kho_w'  => array('s'=>'kho_kho','s_t'=>'Kho Kho','s_i'=>35,'g'=>'women','g_t'=>'Women','t'=>'Cluster Kho Kho Women','t2'=>false)
);
$config['kho_kho']['type_1']['type_2'] = array(
    
			    'cluster_kho_kho_m',
			    'cluster_kho_kho_w'
);
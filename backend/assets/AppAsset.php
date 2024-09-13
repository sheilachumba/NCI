<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{
	public $basePath = '@webroot';
	public $baseUrl = '@web';
	public $css = [
        'css/site.css',
        "assets/vendors/font-awesome/css/font-awesome.min.css",
        "assets/vendors/line-awesome/css/line-awesome.min.css",
        "assets/vendors/themify-icons/css/themify-icons.css",
        "assets/vendors/animate.css/animate.min.css",
        "assets/vendors/toastr/toastr.min.css",
        "assets/vendors/bootstrap-select/dist/css/bootstrap-select.min.css",
        "assets/css/glyphicons.css",
        "assets/vendors/dataTables/datatables.min.css",
        "assets/css/main.min.css",
    ];
	public $js = [

	];
	public $depends = [
		/* 'yii\web\YiiAsset',*/
		'yii\bootstrap4\BootstrapAsset', 
	];
}

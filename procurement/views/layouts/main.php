<?php

/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use common\widgets\Alert;


$baseUrl = Yii::$app->request->baseUrl;
$UserName = Yii::$app->user->identity->FirstName.' '.Yii::$app->user->identity->MiddleName;
$CompanyName = Yii::$app->user->identity->CompanyName;
$ProfilePhoto = Yii::$app->user->identity->ProfilePhoto;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
	<meta charset="<?= Yii::$app->charset ?>">
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta name="description" content="Modern admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities with bitcoin dashboard.">
	<meta name="keywords" content="admin template, modern admin template, dashboard template, flat admin template, responsive admin template, web app, crypto dashboard, bitcoin dashboard">
	<meta name="author" content="PIXINVENT">
	<!-- <meta name="viewport" content="width=device-width, initial-scale=1"> -->

	
	<link rel="apple-touch-icon" href="<?= $baseUrl; ?>/images/icon-1.png">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $baseUrl; ?>/images/icon-1.png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
    <link href="http://fonts.cdnfonts.com/css/helvetica-neue-9" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->	
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/vendors/css/material-vendors.min.css">
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/vendors/css/pickers/daterange/daterangepicker.css">
	<link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/vendors/css/tables/datatable/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/datatables/datatables.min.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/material.css">
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/components.css">
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/material-extended.css">
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/material-colors.css">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/core/menu/menu-types/material-vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/plugins/forms/wizard.css">
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/plugins/pickers/daterange/daterange.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/assets/css/style.css">
     <link rel="stylesheet" type="text/css" href="<?= $baseUrl; ?>/css/site.css">
    <!-- END: Custom CSS-->
	<?php $this->registerCsrfMetaTags() ?>
	<title><?= Html::encode($this->title) ?></title>



	<?php $this->head() ?>	
	<style>
        /*body{
            font-size: 12px;
            font-family: 'Helvetica Neue'!important;
        }
        .header-navbar{
            font-size: 12px;
            font-family: 'Helvetica Neue'!important;

        }        
        .main-menu{
            font-size: 12px;
            font-family: 'Helvetica Neue'!important;

        }*/
		form div.required label.control-label:after {
            content:" * ";
            color:red;
        }
        .hideexternally{
            display: none;
        }		
	</style>	
</head>
<body class="vertical-layout vertical-menu-modern material-vertical-layout material-layout 2-columns   fixed-navbar" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
<?php $this->beginBody() ?>
	<!-- BEGIN: Header-->
	<nav class="header-navbar navbar-expand-lg navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-dark navbar-shadow" style="background-color: #D53131!important;">
    <div class="navbar-wrapper">
        <div class="navbar-header" style="background-color: #D53131!important;">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mobile-menu d-lg-none mr-auto">
                    <a class="nav-link nav-menu-main menu-toggle" href="#" data-toggle="collapse" data-target="#navbar-mobile">
                        <i class="ft-menu font-large-1"></i>
                    </a>
                </li>
                <li class="nav-item mr-auto">
                    <a class="navbar-brand" href="<?= $baseUrl; ?>/home/">
                        <h3 class="brand-text">Supplier Portal</h3>
                    </a>
                </li>
                <li class="nav-item d-lg-none">
                    <a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile">
                        <i class="material-icons mt-1">more_vert</i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="navbar-container content">
            <div class="collapse navbar-collapse" id="navbar-mobile">
                <ul class="nav navbar-nav mr-auto float-left">
                    <li class="nav-item d-lg-block d-none">
                        <a class="nav-link nav-link-expand" style="color: white!important;" href="#">
                            <i class="ficon ft-maximize"></i>
                        </a>
                    </li>
                </ul>
                <?php
                $identity = Yii::$app->user->identity;
                ?>
                <li class="dropdown dropdown-user">
                    <a class="nav-link dropdown-toggle link" data-toggle="dropdown" aria-expanded="false">
                        <span class="mr-1 user-name text-bold-700" style="color: white"><?= is_object($identity) ? $identity->FirstName . ' ' . $identity->MiddleName : 'John Doe' ?></span>
                        <i class="material-icons" style="font-size: 48px; color: white;">account_circle</i>
                    </a>
                    <div class="dropdown-menu dropdown-arrow dropdown-menu-right admin-dropdown-menu" style="background-color: #B92027!important;">
                        <div class="dropdown-header text-center">
                            User Profile
                        </div>
                        <div class="admin-menu-features" style="display: grid; grid-template-columns: repeat(2, 1fr); text-align: center;">
                            <a class="admin-features-item" href="<?= $baseUrl; ?>/supplierdata/user-profile" style="display: flex; flex-direction: column; align-items: center;">
                                <i class="material-icons">person</i>
                                <span>Profile</span>
                            </a>
                            <a class="admin-features-item" href="<?= $baseUrl; ?>/site/logout" style="display: flex; flex-direction: column; align-items: center;">
                                <i class="material-icons">logout</i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </li>
            </div>
        </div>
    </div>
</nav>

	<!-- END: Header-->
	<!-- BEGIN: Main Menu-->
	<div class="main-menu material-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true" style="background-color: #009EE5!important">
		<div style="background-color: #009EE5!important" class="">
			<div class="user-info text-center pb-2"><img class="user-img img-fluid rounded-circle w-0 mt-2"  />
				<div class="name-wrapper d-block dropdown mt-1">
					<a class="" id="user-account" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="user-name">
						<strong><a class="white" href="<?= $baseUrl; ?>/supplierdata/profile"><?= $CompanyName; ?></a></strong></span>
					</a>	
				</div>
			</div>
		</div>
		<div class="main-menu-content" style="background-color: #009EE5!important">
			<ul  class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">					
				<li class="nav-item">
					<a style="background-color: #009EE5!important" class="white" href="<?= $baseUrl; ?>/supplierdata/profile"><i class="material-icons">home</i><span class="menu-title" data-i18n="">Business Particulars</span></a>
				</li>			
				<li class="nav-item">
					<a style="background-color: #009EE5!important" class="white" href="<?= $baseUrl; ?>/home/dashboard"><i class="material-icons">person</i><span class="menu-title" data-i18n="">Registration Dashboard</span></a>
				</li>
				<li class=" nav-item">
					<a style="background-color: #009EE5!important" class="white" href="<?= $baseUrl; ?>/home/favourites"><i class="material-icons">star</i><span class="menu-title" data-i18n="">My Favourites</span></a>
				</li>			
				<!-- <li class=" nav-item">
					<a style="background-color: #009EE5!important" class="white" href="<?= $baseUrl; ?>/home/successful-applications"><i class="material-icons">pending</i><span class="menu-title" data-i18n="">Award Pending Acceptance</span></a>
				</li> -->
				<li class=" nav-item">
					<a style="background-color: #009EE5!important" class="white" href="<?= $baseUrl; ?>/home/applications"><i class="material-icons">approval</i><span class="menu-title" data-i18n="">My Applications</span></a>
				</li>				
				<li class=" nav-item"><a style="background-color: #009EE5!important" class="white" href="#"><i class="material-icons">touch_app</i><span class="menu-title" data-i18n="nav.menu_levels.main">Tenders</span></a>
					<ul class="menu-content" style="background-color: #912ECB">
						<li class="menu-item">
							<a class="white" href="/home/list?active=1"><i class="material-icons">lock_open</i><span class="menu-title" data-i18n="">Open RFX</span></a>
						</li>						
						<li class="menu-item">
							<!-- <a class="white" href="/home/list?active=0"><i class="material-icons">lock</i><span class="menu-title" data-i18n="">Expired RFX</span></a> -->
						</li>
					</ul>
				</li>
				<li class=" nav-item">
					<a style="background-color: #009EE5!important" class="white" href="/home/help"><i class="material-icons">help</i><span class="menu-title" data-i18n="">Help</span></a>
				</li>	
			</ul>
		</div>
	</div>
	
	<!-- END: Main Menu-->


	 <!-- BEGIN: Content-->
	<div class="app-content content">
        <div class="content-wrapper">
            <div class="content-body">

            <!----Body   -->
			<?= Breadcrumbs::widget([
				'itemTemplate' => "<div style='color: #19AAD8;'>{link}</div> / ",
				'activeItemTemplate' => "<div style='color: #19AAD8;'>{link}</div>",
				'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
			]) ?>
			<?= $content ?>

            <!-- end Body -->

            </div>
        </div>
    </div>

	<div class="sidenav-overlay"></div>
	<div class="drag-target"></div>

	<!-- BEGIN: Footer-->
	<footer class="footer footer-static footer-light navbar-shadow">
        <p class="clearfix blue-grey lighten-2 text-sm-center mb-0 px-2" style="color:#36454F !important;"><span class="float-md-left d-block d-md-inline-block"><b>Copyright &copy; <?= date('Y') ?> <a class="text-bold-800 grey darken-2" href="https://tepngcpfa.com/"style="color:#36454F !important;" target="_blank">TotalEnergies EP Nigeria CPFA</a></b></span><span class="float-md-right d-none d-lg-block"><b>Powered By <a class="text-bold-800 grey darken-2" href="http://attain-es.com" style="color:#36454F !important;" target="_blank">Attain Enterprise Solutions Limited</a></b><span id="scroll-top"></span></span></p>
    </footer>
	<!-- END: Footer--> 
	
	<!-- BEGIN: Vendor JS-->
	<script src="<?= $baseUrl; ?>/vendors/js/material-vendors.min.js"></script>
	<!-- BEGIN Vendor JS-->

	<!-- BEGIN: Page Vendor JS-->
	<!----Jquery---->
	
	<script src="<?= $baseUrl; ?>/vendors/js/extensions/jquery.steps.min.js"></script>
	<script src="<?= $baseUrl; ?>/vendors/js/pickers/dateTime/moment-with-locales.min.js"></script>
	<script src="<?= $baseUrl; ?>/vendors/js/pickers/daterange/daterangepicker.js"></script>
	<script src="<?= $baseUrl; ?>/vendors/js/forms/validation/jquery.validate.min.js"></script>
	<script src="<?= $baseUrl; ?>/vendors/js/tables/jquery.dataTables.min.js"></script>
	<script src="<?= $baseUrl; ?>/vendors/js/tables/datatable/dataTables.bootstrap4.min.js"></script>
	<!-- END: Page Vendor JS-->

	<!-- BEGIN: Theme JS-->
	<script src="<?= $baseUrl; ?>/js/core/app-menu.js"></script>
	<script src="<?= $baseUrl; ?>/js/core/app.js"></script>
	
	<!-- BEGIN: Page JS-->
	<script src="<?= $baseUrl; ?>/js/scripts/pages/material-app.js"></script>
	<?php $this->registerJsFile($baseUrl.'/datatables/datatables.min.js', ['depends' => [yii\web\JqueryAsset::className()]]); ?>
	<!-- END: Page JS-->
	<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
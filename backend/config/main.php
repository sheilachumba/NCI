<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'name' => 'TotalEnergies EP Nigeria CPFA',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'defaultRoute'=>'welcome/index',
    'bootstrap' => ['log'],
    'modules' => [],
    'components' => [
        'assetManager' => [
            'appendTimestamp' => false,
            'bundles' => [
                // BootstrapAsset
                // 'yii\bootstrap4\BootstrapAsset' => [
                // 'sourcePath' => NULL,
                // 'css' => [],
                // ],
                // BootstrapAsset
                // 'yii\bootstrap4\BootstrapPluginAsset' => [
                // 'sourcePath' => NULL,
                // 'js' => [],
                // ],
                // JqueryAsset
                'yii\web\JqueryAsset' => [
                    'sourcePath' => NULL,
                    'basePath' => '@webroot',
                    'baseUrl' => '@web',
                    'js' => [
                        'js/jquery.min.js',
                    ],
                    'jsOptions' => [ 'position' => \yii\web\View::POS_HEAD ],
                ],
            ],
        ],
        'request' => [
            'csrfParam' => '_csrf-backend',
            'enableCsrfValidation' => false,
        ],
        'user' => [
            'identityClass' => 'backend\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-bbackend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
            ],
        ],
         'navision' => [
            'class' => 'backend\library\Navision',
        ],
         'navhelper'=>[
            'class' => 'backend\library\Navhelper',
        ],
        /*'errorcatcher' => [
            'class' => 'app\library\Errorcatcher',
        ],*/
        'recruitment'=>[
            'class' => 'backend\library\Recruitment',
        ],
        'db_auth'=>[//Authenticating external Hr users
            'class' => 'yii\db\Connection',
            'dsn' => 'sqlsrv:Server=KEPROBA;Database=RBA',
            'username' => 'recruitment',
            'password' => '123456Aa',
            'charset' => 'utf8',
        ],
        /* 'db_auth'=>[//Authenticating external Hr users
            'class' => 'yii\db\Connection',
            'dsn' => 'sqlsrv:Server=TOTALENERGIES;Database=Demo Database BC (22-0)',
            'username' => '',
            'password' => '',
            'charset' => 'utf8',
        ], */
        
    ],
    'params' => $params,
];

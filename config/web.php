<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'auto-blog',
    'name' => 'AutoBlog',
    'language' => 'uk-UA',
    'timeZone' => 'Europe/Kyiv',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'container' => [
        'singletons' => [
            \yii\mail\MailerInterface::class => [
                'class' => \yii\symfonymailer\Mailer::class,
                // send all mails to a file by default.
                'useFileTransport' => true,
                'viewPath' => '@app/mail',
            ],
        ],
    ],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'wg7UhRlpK4FGXABjZElA4Z7ehI3Li_Qs',
        ],
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
        'user' => [
            'identityClass' => \app\models\User::class,
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => \yii\mail\MailerInterface::class,
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                '<action:(about|contact|login|logout|signup|comment)>' => 'site/<action>',

                // Публічна частина блогу
                'post/delete-comment/<id:\d+>' => 'post/delete-comment',
                'statistics' => 'statistics/index',
                'post/<post_id:\d+>/review' => 'site/comment',
                'posts' => 'post/index',
                'category/<slug:[\w\-]+>' => 'post/index',
                'tag/<tag:[^/]+>' => 'post/index',
                'post/<id:\d+>' => 'post/view',

                // Адмінпанель
                'admin/posts' => 'admin-post/index',
                'admin/posts/create' => 'admin-post/create',
                'admin/posts/<id:\d+>' => 'admin-post/view',
                'admin/posts/<id:\d+>/update' => 'admin-post/update',
                'admin/posts/<id:\d+>/delete' => 'admin-post/delete',
                'admin/categories' => 'admin-category/index',
                'admin/categories/<id:\d+>/update' => 'admin-category/update',
                'admin/categories/<id:\d+>/delete' => 'admin-category/delete',
                'admin/comments' => 'admin-comment/index',
                'admin/comments/<id:\d+>/delete' => 'admin-comment/delete',
                'admin/users' => 'admin-user/index',
                'admin/users/<id:\d+>/toggle-role' => 'admin-user/toggle-role',
                'admin/users/<id:\d+>/delete' => 'admin-user/delete',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => \yii\debug\Module::class,
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => \yii\gii\Module::class,
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;

<?php

use yii\symfonymailer\Mailer;

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'x0H9PKBEf3bQHTDtUSpPUXOsqQufWvF8',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => Mailer::class,
            'viewPath' => '@app/mail',
            'useFileTransport' => true,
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
        'db' => $db,

        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'defaultTimeZone' => 'Europe/Moscow',
            'timeZone'        => 'Europe/Moscow',
            'locale'          => 'ru-RU',
            'dateFormat'      => 'php:d MMMM yyyy',
            'datetimeFormat'  => 'php:d MMMM yyyy HH:mm',
            'timeFormat'      => 'php:HH:mm',
            'decimalSeparator' => ',',
            'thousandSeparator' => ' ',
            'currencyCode'     => 'RUB',
        ],

        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => true,

            'rules' => [
                '' => 'subscriber/index',

                'subscribers'                  => 'subscriber/index',
                'subscribers/create'           => 'subscriber/create',
                'subscriber/<id:\d+>'          => 'subscriber/view',
                'subscriber/<id:\d+>/change-tariff' => 'subscriber/change-tariff',
                'subscriber/<id:\d+>/toggle-block'  => 'subscriber/toggle-block',

                'subscriber/<id:\d+>/history'  => 'subscriber/history',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
    ];
}

return $config;

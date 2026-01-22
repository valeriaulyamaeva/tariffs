<?php
return [
    'class'             => 'yii\db\Connection',
    'dsn'               => 'sqlite::memory:',
    'username'          => '',
    'password'          => '',
    'charset'           => 'utf8',
    'enableLogging'     => defined('YII_DEBUG') && YII_DEBUG,
    'enableProfiling'   => defined('YII_DEBUG') && YII_DEBUG,
    'enableSchemaCache' => false,
];
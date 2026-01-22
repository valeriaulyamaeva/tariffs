<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../vendor/yiisoft/yii2/Yii.php';

Yii::setAlias('@tests', __DIR__);

$config = require __DIR__ . '/../../config/test.php';

(new yii\web\Application($config));

yii\helpers\Console::stdout("Applying migrations for unit tests...\n");
(new yii\console\Application)->runAction('migrate/up', ['interactive' => 0, 'migrationPath' => '@app/migrations']);
yii\helpers\Console::stdout("Migrations applied.\n");
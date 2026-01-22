<?php
use yii\helpers\Html;

/** @var $model app\models\Subscriber */
/** @var $tariffs array */
/** @var $localities array */

$this->title = 'Создание абонента';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?= $this->render('_form', [
    'model'      => $model,
    'tariffs'    => $tariffs,
    'localities' => $localities,
]) ?>

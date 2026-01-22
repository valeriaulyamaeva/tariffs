<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\JqueryAsset;
use yii\web\View;
use yii\widgets\DetailView;

/** @var $model app\models\Subscriber */
/** @var $this yii\web\View */

$this->title = 'Карточка абонента';

$changeTariffUrl = Url::to(['subscriber/change-tariff', 'id' => $model->id]);
$historyUrl = Url::to(['subscriber/history', 'id' => $model->id]);

$this->registerJsFile('@web/js/change-tariff.js', [
    'depends' => [JqueryAsset::class],
    'position' => View::POS_END,
]);

$this->registerJsFile('@web/js/history.js', [
    'depends' => [JqueryAsset::class],
    'position' => View::POS_END,
]);

$this->registerJs("initHistoryModal('$historyUrl');");

$this->registerJs("initChangeTariffForm('$changeTariffUrl');");
?>

<h1><?= Html::encode($this->title) ?></h1>

<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'full_name',
        'phone',
        [
            'attribute' => 'contract_number',
            'label' => 'Номер договора',
        ],
        [
            'attribute' => 'address',
        ],
        [
            'attribute' => 'locality_id',
            'label' => 'Населённый пункт',
            'value' => $model->locality->displayName ?? '-',
        ],
        [
            'attribute' => 'tariff_id',
            'label' => 'Тариф',
            'value' => $model->tariff->name ?? '-',
        ],
        [
            'attribute' => 'is_blocked',
            'label' => 'Статус',
            'format' => 'raw',
            'value' => function($model) {
                return $model->is_blocked
                    ? '<span class="badge bg-danger">Заблокирован</span>'
                    : '<span class="badge bg-success">Активен</span>';
            },
        ],
    ],
]) ?>

<hr>

<?= Html::button('Сменить тариф', [
    'class' => 'btn btn-primary',
    'id' => 'change-tariff-btn',
    'data-id' => $model->id,
]) ?>

<?= Html::button('История смен тарифов', [
    'class' => 'btn btn-info',
    'id' => 'history-btn',
    'data-id' => $model->id,
]) ?>

<div id="tariff-modal"></div>
<div id="history-modal"></div>

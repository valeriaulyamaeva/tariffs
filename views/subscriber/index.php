<?php
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\search\SubscriberSearch $searchModel */
/** @var array $localities */

use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\Pjax;

$this->title = 'Абоненты';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?= Html::beginForm(['index'], 'get', [
    'data-pjax' => 1,
    'class' => 'mb-4',
]) ?>

<div class="row g-2 align-items-end">
    <div class="col-md-3">
        <?= Html::label('Имя абонента') ?>
        <?= Html::activeTextInput($searchModel, 'full_name', [
            'class' => 'form-control',
            'placeholder' => 'ФИО',
        ]) ?>
    </div>

    <div class="col-md-3">
        <?= Html::label('Номер договора') ?>
        <?= Html::activeTextInput($searchModel, 'contract_number', [
            'class' => 'form-control',
            'placeholder' => 'Номер договора',
        ]) ?>
    </div>

    <div class="col-md-3">
        <?= Html::label('Населённый пункт') ?>
        <?= Html::activeDropDownList(
            $searchModel,
            'locality_id',
            $localities,
            ['class' => 'form-control', 'prompt' => 'Все']
        ) ?>
    </div>

    <div class="col-md-3 d-flex gap-2">
        <?= Html::submitButton('Найти', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Сброс', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>

<?= Html::endForm() ?>

<?php Pjax::begin([
    'id' => 'subscriber-grid',
    'timeout' => 8000,
    'enablePushState' => false,
]); ?>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => null,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'full_name',
        'contract_number',
        'phone',

        [
            'attribute' => 'locality_id',
            'label' => 'Населённый пункт',
            'value' => fn($model) => $model->locality->name ?? '-',
        ],

        [
            'attribute' => 'tariff_id',
            'label' => 'Тариф',
            'value' => fn($model) => $model->tariff->name ?? '-',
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

        [
            'class' => 'yii\grid\ActionColumn',
            'template' => '{view} {toggle}',
            'buttons' => [
                'view' => fn($url, $model) => Html::a(
                    'Профиль',
                    $url,
                    ['class' => 'btn btn-sm btn-outline-primary me-1']
                ),

                'toggle' => fn($url, $model) => Html::beginForm(
                        ['toggle-block', 'id' => $model->id],
                        'post',
                        ['data-pjax' => 1, 'style' => 'display:inline']
                    ) .
                    Html::submitButton(
                        $model->is_blocked ? 'Разблокировать' : 'Заблокировать',
                        ['class' => 'btn btn-sm btn-warning']
                    ) .
                    Html::endForm(),
            ],
        ],

    ],
]); ?>

<?php Pjax::end(); ?>

<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\MaskedInput;

/** @var $model app\models\Subscriber */
/** @var $tariffs array */
/** @var $localities array */

$form = ActiveForm::begin();
?>

<?= $form->field($model, 'full_name')->textInput([
    'maxlength' => 100,
    'placeholder' => 'ФИО'
]) ?>

<?= $form->field($model, 'phone')->widget(MaskedInput::class, [
    'mask' => '+375999999999',
    'options' => ['class' => 'form-control', 'placeholder' => '+375XXXXXXXXX'],
]) ?>

<?= $form->field($model, 'tariff_id')->dropDownList(
    $tariffs,
    ['prompt' => 'Выберите тариф']
) ?>

<?= $form->field($model, 'locality_id')->dropDownList(
    $localities,
    ['prompt' => 'Выберите город']
) ?>

<?= $form->field($model, 'contract_last6')->textInput([
    'maxlength' => 6,
    'placeholder' => 'Введите последние 6 цифр договора',
    'pattern' => '\d*',
    'value' => $model->contract_last6 ?? ''
])->label('Номер договора (последние 6 цифр)') ?>


<?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>

<div class="form-group">
    <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>

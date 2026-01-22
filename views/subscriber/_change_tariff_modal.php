<?php

use app\models\forms\TariffChangeForm;
use app\models\Subscriber;
use yii\widgets\ActiveForm;
use yii\helpers\Html;

/** @var $model TariffChangeForm */
/** @var $tariffs array */
/** @var $subscriber Subscriber */
?>

<div class="modal fade" id="change-tariff-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Смена тарифа</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="change-tariff-alert"></div>

                <?php $form = ActiveForm::begin([
                    'id' => 'change-tariff-form',
                    'action' => ['subscriber/change-tariff', 'id' => $subscriber->id],
                ]); ?>

                <?= $form->field($model, 'new_tariff_id')->dropDownList($tariffs, ['prompt'=>'Выберите тариф']) ?>

                <div class="form-group mt-3">
                    <?= Html::submitButton('Сменить', ['class'=>'btn btn-success']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php

namespace app\models\forms;

use app\models\Subscriber;
use app\models\Tariff;
use yii\base\Model;

class TariffChangeForm extends Model
{
    public ?int $subscriber_id = null;
    public ?int $new_tariff_id = null;

    public function rules(): array
    {
        return [
            [['subscriber_id', 'new_tariff_id'], 'required'],

            [['subscriber_id', 'new_tariff_id'], 'integer'],

            [
                'subscriber_id',
                'exist',
                'targetClass' => Subscriber::class,
                'targetAttribute' => 'id',
                'message' => 'Абонент не найден',
            ],

            [
                'new_tariff_id',
                'exist',
                'targetClass' => Tariff::class,
                'targetAttribute' => 'id',
                'message' => 'Выбранный тариф не существует',
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'subscriber_id' => 'Абонент',
            'new_tariff_id' => 'Новый тарифный план',
        ];
    }
}

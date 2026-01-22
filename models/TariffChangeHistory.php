<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\BaseActiveRecord;
use yii\db\Expression;

/**
 * @property int         $id
 * @property int         $subscriber_id
 * @property int|null    $old_tariff_id
 * @property int         $new_tariff_id
 * @property string      $changed_at
 *
 * @property-read Subscriber $subscriber
 * @property-read Tariff|null $oldTariff
 * @property-read Tariff $newTariff
 */
class TariffChangeHistory extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%tariff_change_history}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'attributes' => [
                    BaseActiveRecord::EVENT_BEFORE_INSERT => 'changed_at',
                ],
                'value' => new Expression('CURRENT_TIMESTAMP'),
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['subscriber_id', 'new_tariff_id'], 'required'],
            [['subscriber_id', 'new_tariff_id'], 'integer'],

            ['old_tariff_id', 'integer'],
            ['old_tariff_id', 'default', 'value' => null],

            ['subscriber_id', 'exist', 'targetClass' => Subscriber::class, 'targetAttribute' => 'id'],
            ['old_tariff_id',  'exist', 'targetClass' => Tariff::class, 'targetAttribute' => 'id'],
            ['new_tariff_id',  'exist', 'targetClass' => Tariff::class, 'targetAttribute' => 'id'],

            ['old_tariff_id', 'compare', 'compareAttribute' => 'new_tariff_id', 'operator' => '!=',
                'when' => static fn($model) => $model->old_tariff_id !== null,
                'message' => 'Старый и новый тариф не могут быть одинаковыми',
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'subscriber_id' => 'Абонент',
            'old_tariff_id' => 'Старый тариф',
            'new_tariff_id' => 'Новый тариф',
            'changed_at'    => 'Дата изменения',
        ];
    }

    public function getSubscriber(): ActiveQuery
    {
        return $this->hasOne(Subscriber::class, ['id' => 'subscriber_id']);
    }

    public function getOldTariff(): ActiveQuery
    {
        return $this->hasOne(Tariff::class, ['id' => 'old_tariff_id']);
    }

    public function getNewTariff(): ActiveQuery
    {
        return $this->hasOne(Tariff::class, ['id' => 'new_tariff_id']);
    }

    public function isInitialAssignment(): bool
    {
        return $this->old_tariff_id === null;
    }
}

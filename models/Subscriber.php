<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * @property int $id
 * @property string $full_name
 * @property string $contract_number
 * @property string $phone
 * @property string $address
 * @property int $locality_id
 * @property int $tariff_id
 * @property bool $is_blocked
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read Tariff $tariff
 * @property-read Locality $locality
 * @property-read TariffChangeHistory[] $tariffChanges
 */
class Subscriber extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%subscriber}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('CURRENT_TIMESTAMP'),
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['full_name', 'contract_number', 'phone', 'address', 'locality_id', 'tariff_id'], 'required'],

            ['contract_number', 'match', 'pattern' => '/^\d{8}$/'],

            ['phone', 'match', 'pattern' => '/^\+375\d{9}$/'],

            [['locality_id', 'tariff_id'], 'integer'],
            [['locality_id'], 'exist', 'targetClass' => Locality::class, 'targetAttribute' => 'id'],
            [['tariff_id'], 'exist', 'targetClass' => Tariff::class, 'targetAttribute' => 'id'],

            ['is_blocked', 'boolean'],
            ['is_blocked', 'default', 'value' => false],

            [['full_name', 'address'], 'trim'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'full_name'       => 'ФИО',
            'contract_number' => 'Номер договора',
            'phone'           => 'Телефон',
            'address'         => 'Адрес',
            'locality_id'     => 'Населённый пункт',
            'tariff_id'       => 'Тарифный план',
            'is_blocked'      => 'Заблокирован',
        ];
    }

    public function getTariff(): ActiveQuery
    {
        return $this->hasOne(Tariff::class, ['id' => 'tariff_id']);
    }

    public function getLocality(): ActiveQuery
    {
        return $this->hasOne(Locality::class, ['id' => 'locality_id']);
    }

    public function getTariffChanges(): ActiveQuery
    {
        return $this->hasMany(TariffChangeHistory::class, ['subscriber_id' => 'id'])
            ->orderBy(['changed_at' => SORT_DESC]);
    }

    public function isBlocked(): bool
    {
        return $this->is_blocked;
    }
}

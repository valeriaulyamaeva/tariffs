<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * @property int    $id
 * @property string $name
 * @property string|null $description
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read Subscriber[] $subscribers
 */
class Tariff extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%tariff}}';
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
            ['name', 'required'],
            ['name', 'string', 'min' => 3, 'max' => 50],
            ['name', 'trim'],
            ['name', 'unique'],

            ['description', 'string', 'max' => 255],
            ['description', 'trim'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'          => 'ID',
            'name'        => 'Название тарифа',
            'description' => 'Описание',
            'created_at'  => 'Создан',
            'updated_at'  => 'Обновлён',
        ];
    }

    public function getSubscribers(): ActiveQuery
    {
        return $this->hasMany(Subscriber::class, ['tariff_id' => 'id'])
            ->orderBy(['full_name' => SORT_ASC]);
    }

    public static function getDropdownList(): array
    {
        return self::find()
            ->select(['name', 'id'])
            ->orderBy(['name' => SORT_ASC])
            ->indexBy('id')
            ->column();
    }

    public function getDisplayName(): string
    {
        if ($this->description === null) {
            return $this->name;
        }

        return $this->name . ' — ' .
            mb_substr($this->description, 0, 60) .
            (mb_strlen($this->description) > 60 ? '…' : '');
    }

    public function __toString(): string
    {
        return $this->name;
    }
}

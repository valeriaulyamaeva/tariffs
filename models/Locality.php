<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * @property int    $id
 * @property string $name
 * @property string $code
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read Subscriber[] $subscribers
 * @property-read string $displayName
 */
class Locality extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%locality}}';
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
            [['name', 'code'], 'required'],

            ['name', 'string', 'max' => 50],
            ['code', 'string', 'max' => 5],

            ['code', 'match', 'pattern' => '/^\d{1,5}$/'],

            ['name', 'unique'],
            ['code', 'unique'],

            [['name', 'code'], 'trim'],

            ['name', 'filter', 'filter' => static fn($value) =>
            mb_convert_case($value, MB_CASE_TITLE, 'UTF-8')
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id'         => 'ID',
            'name'       => 'Название',
            'code'       => 'Код префикса',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлён',
        ];
    }

    public function getSubscribers(): ActiveQuery
    {
        return $this->hasMany(Subscriber::class, ['locality_id' => 'id'])
            ->orderBy(['full_name' => SORT_ASC]);
    }

    public static function getDropdownItems(): array
    {
        return self::find()
            ->select(['name', 'id'])
            ->orderBy(['name' => SORT_ASC])
            ->indexBy('id')
            ->column();
    }

    public function getDisplayName(): string
    {
        return $this->name . (!empty($this->code) ? " ($this->code)" : '');
    }

    public function __toString(): string
    {
        return $this->displayName;
    }
}

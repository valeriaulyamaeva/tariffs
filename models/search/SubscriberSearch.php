<?php

namespace app\models\search;

use app\models\Subscriber;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class SubscriberSearch extends Model
{
    public ?string $full_name = null;
    public ?string $contract_number = null;
    public ?string $phone = null;
    public ?string $address = null;
    public ?int $locality_id = null;
    public ?int $tariff_id = null;
    public ?int $is_blocked = null;

    public function rules(): array
    {
        return [
            [['full_name', 'contract_number', 'phone', 'address'], 'trim'],
            [['full_name', 'contract_number', 'phone', 'address'], 'safe'],

            [['locality_id', 'tariff_id', 'is_blocked'], 'integer'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Subscriber::find()
            ->with(['locality', 'tariff'])
            ->orderBy([
                'is_blocked' => SORT_ASC,
                'full_name'  => SORT_ASC,
            ]);

        $dataProvider = new ActiveDataProvider([
            'query'      => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => false,
        ]);

        if (isset($params['SubscriberSearch']['locality_id'])) {
            $val = $params['SubscriberSearch']['locality_id'];
            $params['SubscriberSearch']['locality_id'] = ($val === '' || $val === null) ? null : (int)$val;
        }

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query
            ->andFilterWhere(['like', 'full_name', $this->full_name])
            ->andFilterWhere(['like', 'contract_number', $this->contract_number])
            ->andFilterWhere(['like', 'phone', $this->phone])
            ->andFilterWhere(['like', 'address', $this->address])
            ->andFilterWhere(['locality_id' => $this->locality_id])
            ->andFilterWhere(['tariff_id' => $this->tariff_id])
            ->andFilterWhere(['is_blocked' => $this->is_blocked]);

        return $dataProvider;
    }
}

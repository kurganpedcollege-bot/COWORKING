<?php

namespace app\models\search;

use app\models\Booking;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class BookingSearch extends Booking
{
    public function rules(): array
    {
        return [
            [['id', 'user_id', 'workspace_id'], 'integer'],
            [['start_at', 'end_at', 'status', 'notes'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Booking::find()->with(['user', 'workspace']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 15],
            'sort' => ['defaultOrder' => ['start_at' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'user_id' => $this->user_id,
            'workspace_id' => $this->workspace_id,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'notes', $this->notes]);

        if ($this->start_at) {
            $query->andWhere(['>=', 'start_at', $this->start_at . ' 00:00:00']);
        }
        if ($this->end_at) {
            $query->andWhere(['<=', 'end_at', $this->end_at . ' 23:59:59']);
        }

        return $dataProvider;
    }
}

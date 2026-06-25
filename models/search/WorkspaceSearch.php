<?php

namespace app\models\search;

use app\models\Booking;
use app\models\Workspace;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class WorkspaceSearch extends Workspace
{
    public $capacity_min;
    public $available_date;

    public function rules(): array
    {
        return [
            [['id', 'capacity', 'capacity_min', 'floor', 'is_active'], 'integer'],
            [['name', 'type', 'description', 'available_date'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return array_merge(parent::attributeLabels(), [
            'capacity_min' => 'Мин. вместимость',
            'available_date' => 'Свободно на дату',
        ]);
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Workspace::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 12],
            'sort' => ['defaultOrder' => ['name' => SORT_ASC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'type' => $this->type,
            'capacity' => $this->capacity,
            'floor' => $this->floor,
            'is_active' => $this->is_active,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'description', $this->description]);

        if ($this->capacity_min) {
            $query->andWhere(['>=', 'capacity', (int) $this->capacity_min]);
        }

        if (!empty($this->available_date)) {
            $dayStart = $this->available_date . ' 00:00:00';
            $dayEnd = $this->available_date . ' 23:59:59';
            $busyIds = Booking::find()
                ->select('workspace_id')
                ->where(['status' => Booking::activeStatuses()])
                ->andWhere(['<', 'start_at', $dayEnd])
                ->andWhere(['>', 'end_at', $dayStart])
                ->column();
            if ($busyIds) {
                $query->andWhere(['not in', 'id', $busyIds]);
            }
        }

        return $dataProvider;
    }
}

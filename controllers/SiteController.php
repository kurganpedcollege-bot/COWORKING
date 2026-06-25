<?php

namespace app\controllers;

use app\models\Booking;
use app\models\Tariff;
use app\models\Workspace;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class SiteController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index'],
                'rules' => [
                    ['allow' => true, 'actions' => ['index', 'error'], 'roles' => ['?', '@']],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        return [
            'error' => [
                'class' => yii\web\ErrorAction::class,
            ],
        ];
    }

    public function actionIndex()
    {
        $activeQuery = Workspace::find()->where(['is_active' => 1]);

        return $this->render('index', [
            'workspaceCount' => (clone $activeQuery)->count(),
            'bookingCount' => Booking::find()->where(['status' => Booking::activeStatuses()])->count(),
            'openSpaceCount' => (clone $activeQuery)->andWhere(['type' => Workspace::TYPE_OPEN_SPACE])->count(),
            'deskCount' => (clone $activeQuery)->andWhere(['type' => Workspace::TYPE_FIXED_DESK])->count(),
            'officeCount' => (clone $activeQuery)->andWhere(['type' => Workspace::TYPE_OFFICE])->count(),
            'tariffs' => Tariff::find()->orderBy(['price_per_hour' => SORT_ASC])->all(),
            'featuredWorkspaces' => Workspace::activeQuery()->orderBy(['type' => SORT_ASC, 'name' => SORT_ASC])->limit(6)->all(),
        ]);
    }
}

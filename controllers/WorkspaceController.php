<?php

namespace app\controllers;

use app\models\BookingSlotHelper;
use app\models\Booking;
use app\models\search\WorkspaceSearch;
use app\models\Workspace;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class WorkspaceController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new WorkspaceSearch();
        $searchModel->is_active = 1;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id)
    {
        $model = $this->findModel($id);
        $busyNow = Booking::hasConflict(
            $model->id,
            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s', strtotime('+1 hour'))
        );

        $bookingParams = Yii::$app->params['booking'] ?? [];
        $slots = BookingSlotHelper::getFreeSlots(
            $model->id,
            date('Y-m-d'),
            $bookingParams['workDayStart'] ?? '08:00',
            $bookingParams['workDayEnd'] ?? '22:00'
        );

        return $this->render('view', [
            'model' => $model,
            'busyNow' => $busyNow,
            'slots' => $slots,
        ]);
    }

    public function actionSlots(int $id, ?string $date = null)
    {
        $model = $this->findModel($id);
        $date = $date ?: date('Y-m-d');
        $bookingParams = Yii::$app->params['booking'] ?? [];
        $slots = BookingSlotHelper::getFreeSlots(
            $model->id,
            $date,
            $bookingParams['workDayStart'] ?? '08:00',
            $bookingParams['workDayEnd'] ?? '22:00'
        );

        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['slots' => $slots, 'date' => $date];
        }

        return $this->render('slots', [
            'model' => $model,
            'slots' => $slots,
            'date' => $date,
        ]);
    }

    public function actionMap()
    {
        $workspaces = Workspace::activeQuery()->all();

        return $this->render('map', ['workspaces' => $workspaces]);
    }

    protected function findModel(int $id): Workspace
    {
        if (($model = Workspace::findOne(['id' => $id, 'is_active' => 1])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Пространство не найдено.');
    }
}

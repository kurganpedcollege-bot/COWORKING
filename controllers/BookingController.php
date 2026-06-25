<?php

namespace app\controllers;

use app\models\Booking;
use app\models\BookingForm;
use app\models\search\BookingSearch;
use app\models\Workspace;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class BookingController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'create', 'view', 'cancel', 'history'],
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'cancel' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new BookingSearch();
        $searchModel->user_id = Yii::$app->user->id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionHistory()
    {
        $searchModel = new BookingSearch();
        $searchModel->user_id = Yii::$app->user->id;
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere(['in', 'status', [
            Booking::STATUS_COMPLETED,
            Booking::STATUS_CANCELLED,
        ]]);

        return $this->render('history', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(?int $workspace_id = null)
    {
        $model = new BookingForm();
        if ($workspace_id) {
            $model->workspace_id = $workspace_id;
        }
        $model->date = date('Y-m-d');

        if ($model->load(Yii::$app->request->post()) && ($booking = $model->createBooking((int) Yii::$app->user->id))) {
            Yii::$app->session->setFlash('success', 'Бронирование создано.');
            return $this->redirect(['view', 'id' => $booking->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'workspaces' => Workspace::activeQuery()->orderBy(['name' => SORT_ASC])->all(),
        ]);
    }

    public function actionView(int $id)
    {
        $model = $this->findModel($id);
        $model->markCompletedIfPast();

        return $this->render('view', ['model' => $model]);
    }

    public function actionCancel(int $id)
    {
        $model = $this->findModel($id);
        if (!$model->canCancel()) {
            throw new ForbiddenHttpException('Отмена возможна не менее чем за 1 час до начала.');
        }
        $model->status = Booking::STATUS_CANCELLED;
        if ($model->save(false, ['status', 'updated_at'])) {
            if ($model->payment) {
                $model->payment->status = \app\models\Payment::STATUS_REFUNDED;
                $model->payment->save(false);
            }
            Yii::$app->session->setFlash('success', 'Бронирование отменено.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Booking
    {
        $model = Booking::find()
            ->where(['id' => $id, 'user_id' => Yii::$app->user->id])
            ->with(['workspace', 'payment'])
            ->one();

        if ($model !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Бронирование не найдено.');
    }
}

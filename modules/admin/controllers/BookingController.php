<?php

namespace app\modules\admin\controllers;

use app\models\Booking;
use app\models\search\BookingSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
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
                        'matchCallback' => fn () => !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin(),
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['post']],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new BookingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionView(int $id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        $model = new Booking();
        if ($model->load(Yii::$app->request->post())) {
            if (Booking::hasConflict((int) $model->workspace_id, $model->start_at, $model->end_at)) {
                Yii::$app->session->setFlash('error', 'Конфликт бронирования.');
            } elseif ($model->save()) {
                Yii::$app->session->setFlash('success', 'Бронирование создано.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post())) {
            if (Booking::hasConflict((int) $model->workspace_id, $model->start_at, $model->end_at, (int) $model->id)) {
                Yii::$app->session->setFlash('error', 'Конфликт бронирования.');
            } elseif ($model->save()) {
                Yii::$app->session->setFlash('success', 'Бронирование обновлено.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Бронирование удалено.');
        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Booking
    {
        if (($model = Booking::find()->where(['id' => $id])->with(['user', 'workspace', 'payment'])->one()) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Бронирование не найдено.');
    }
}

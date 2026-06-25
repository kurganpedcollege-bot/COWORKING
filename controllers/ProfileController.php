<?php

namespace app\controllers;

use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class ProfileController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        /** @var User $model */
        $model = Yii::$app->user->identity;
        $bookingCount = $model->getBookings()->count();

        return $this->render('index', [
            'model' => $model,
            'bookingCount' => $bookingCount,
        ]);
    }

    public function actionUpdate()
    {
        /** @var User $model */
        $model = User::findOne(Yii::$app->user->id);
        $model->scenario = 'profile';

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Профиль обновлён.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }
}

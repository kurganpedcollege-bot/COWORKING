<?php

namespace app\modules\admin\controllers;

use app\models\search\UserSearch;
use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class UserController extends Controller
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
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionView(int $id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        $model = new User();
        if ($model->load(Yii::$app->request->post())) {
            $password = Yii::$app->request->post('password');
            if ($password) {
                $model->setPassword($password);
            }
            $model->generateAuthKey();
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Пользователь создан.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post())) {
            $password = Yii::$app->request->post('password');
            if ($password) {
                $model->setPassword($password);
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Пользователь обновлён.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id)
    {
        $model = $this->findModel($id);
        if ($model->id === Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'Нельзя удалить себя.');
        } else {
            $model->delete();
            Yii::$app->session->setFlash('success', 'Пользователь удалён.');
        }
        return $this->redirect(['index']);
    }

    protected function findModel(int $id): User
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Пользователь не найден.');
    }
}

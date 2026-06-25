<?php

namespace app\modules\admin\controllers;

use app\models\Booking;
use app\models\Payment;
use app\models\User;
use app\models\Workspace;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class DashboardController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'matchCallback' => function () {
                            return !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $stats = [
            'users' => User::find()->count(),
            'workspaces' => Workspace::find()->count(),
            'bookings' => Booking::find()->count(),
            'activeBookings' => Booking::find()->where(['status' => Booking::activeStatuses()])->count(),
            'revenue' => (float) Payment::find()->where(['status' => Payment::STATUS_PAID])->sum('amount'),
            'pendingPayments' => Payment::find()->where(['status' => Payment::STATUS_PENDING])->count(),
        ];

        $recentBookings = Booking::find()
            ->with(['user', 'workspace'])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(10)
            ->all();

        $popularWorkspaces = Booking::find()
            ->select(['workspace_id', 'cnt' => 'COUNT(*)'])
            ->groupBy('workspace_id')
            ->orderBy(['cnt' => SORT_DESC])
            ->limit(5)
            ->asArray()
            ->all();

        $occupancyByDay = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime("-{$i} days"));
            $occupancyByDay[$day] = (int) Booking::find()
                ->where(['between', 'start_at', $day . ' 00:00:00', $day . ' 23:59:59'])
                ->andWhere(['status' => Booking::activeStatuses()])
                ->count();
        }

        return $this->render('index', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'popularWorkspaces' => $popularWorkspaces,
            'occupancyByDay' => $occupancyByDay,
        ]);
    }
}

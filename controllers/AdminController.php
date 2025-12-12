<?php

namespace app\controllers;

use app\models\Order;
use Yii;
use yii\web\Controller;

class AdminController extends Controller
{
    public function actionIndex($date = null)
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->is_admin == 0) {
            return $this->goHome();
        }

        if (!$date) {
            $date = date('Y-m-d');
        }

        $query = Order::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->with([
                'cart.cartItems',
                'cart.cartItems.product'
            ]);

        $query->andWhere(['date_of_order' => $date]);

        $orders = $query->orderBy(['time_of_order' => SORT_ASC])->all();

        $datesWithOrders = Order::find()
            ->select('date_of_order, COUNT(*) as count')
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->andWhere(['>=', 'date_of_order', date('Y-m-d', strtotime('-7 days'))])
            ->groupBy('date_of_order')
            ->asArray()
            ->all();

        $datesMap = [];
        foreach ($datesWithOrders as $item) {
            $datesMap[$item['date_of_order']] = $item['count'];
        }

        $context = [
            'orders' => $orders,
            'selectedDate' => $date,
            'datesMap' => $datesMap,
        ];

        return $this->render('index', $context);
    }

    public function actionUpdateStatus()
    {
        if (!Yii::$app->user->identity->is_admin) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещен');
        }

        $orderId = Yii::$app->request->post('order_id');
        $status = Yii::$app->request->post('status');

        $order = Order::findOne($orderId);

        if ($order && in_array($status, [0, 1, 2, 3, 4, 5, 6])) {
            $order->status = $status;
            if ($order->save()) {
                Yii::$app->session->setFlash('success', 'Статус заказа обновлен');
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при обновлении статуса');
            }
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['index']);
    }
}
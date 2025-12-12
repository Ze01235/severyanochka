<?php

namespace app\controllers;

use app\models\Cart;
use app\models\CartItems;
use app\models\Order;
use Yii;
use yii\web\Controller;

class OrderController extends Controller
{
    public function actionIndex(){
        $orders = Order::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->with([
                'cart.cartItems',
                'cart.cartItems.product'
            ])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        $context = [
            'orders' => $orders,
        ];
        return $this->render('index', $context);
    }
}
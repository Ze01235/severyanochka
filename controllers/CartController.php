<?php

namespace app\controllers;

use app\models\Card;
use app\models\Cart;
use app\models\CartItems;
use app\models\Order;
use app\models\Product;
use Yii;
use yii\web\Controller;

class CartController extends Controller
{
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        $cart = Cart::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->andWhere(['status' => 0])
            ->one();
        if (!$cart){
            $cart = new Cart();
            $cart->user_id = Yii::$app->user->identity->id;
            $cart->save();
        }
        $cartItems = CartItems::find()
            ->where(['cart_id' => $cart->id])
            ->all();
        $card = Card::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->one();
        $totalWithoutDiscount = 0;
        $totalWithDiscount = 0;
        $totalBonus = 0;
        foreach ($cartItems as $item) {
            $product = $item->product;
            $quantity = $item->quantity;
            $totalWithoutDiscount += $product->price * $quantity;
            if ($product->price_discount) {
                $totalWithDiscount += $product->price_discount * $quantity;
            } else {
                $totalWithDiscount += $product->price * $quantity;
            }
            if ($product->bonus) {
                $totalBonus += $product->bonus * $quantity;
            }
        }
        $hasCard = $card !== null;
        $total = $hasCard ? $totalWithDiscount : $totalWithoutDiscount;
        $discount = $hasCard ? ($totalWithoutDiscount - $totalWithDiscount) : 0;
        $cardBalance = ($card && $card->balance) ? $card->balance : 0;
        $minOrderSum = 1000;
        $context = [
            'cart' => $cart,
            'cartItems' => $cartItems,
            'card' => $card,
            'hasCard' => $hasCard,
            'totalWithoutDiscount' => $totalWithoutDiscount,
            'totalWithDiscount' => $totalWithDiscount,
            'total' => $total,
            'discount' => $discount,
            'totalBonus' => $totalBonus,
            'cardBalance' => $cardBalance,
            'minOrderSum' => $minOrderSum,
        ];
        return $this->render('index', $context);
    }

    public function actionMinus($id){
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $item = CartItems::findOne($id);

        if (Yii::$app->request->get()) {
            if ($item->quantity > 1) {
                $item->quantity -= 1;
                if ($item->save()){
                    return $this->redirect(['cart/index']);
                }
            } else {
                if ($item->delete()){
                    return $this->redirect(['cart/index']);
                }
            }
        }
        Yii::$app->session->setFlash('error', 'Ошибка');
        return $this->redirect(['cart/index']);
    }

    public function actionPlus($id){
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $item = CartItems::findOne($id);

        if (Yii::$app->request->get()) {
            $item->quantity += 1;
            if ($item->save()){
                return $this->redirect(['cart/index']);
            }
            Yii::$app->session->setFlash('error', 'Ошибка');
            return $this->redirect(['cart/index']);
        }
        Yii::$app->session->setFlash('error', 'Ошибка');
        return $this->redirect(['cart/index']);
    }

    public function actionAdd($id){
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Войдите в аккаунт');
            return $this->goHome();
        }
        $cart = Cart::find()
            ->where(['user_id' => \Yii::$app->user->identity->id])
            ->andWhere(['status' => 0])
            ->one();

        if (\Yii::$app->request->get()){
            if ($cart){
                $existingCartItem = CartItems::find()
                    ->where(['cart_id' => $cart->id])
                    ->andWhere(['product_id' => $id])
                    ->one();

                if ($existingCartItem) {
                    $existingCartItem->quantity += 1;
                    if ($existingCartItem->save()){
                        Yii::$app->session->setFlash('success', 'Товар добавлен в корзину');
                        return $this->redirect(['product/index']);
                    }
                } else {
                    $cartItem = new CartItems();
                    $cartItem->cart_id = $cart->id;
                    $cartItem->product_id = $id;
                    $cartItem->quantity = 1;
                    if ($cartItem->save()){
                        Yii::$app->session->setFlash('success', 'Товар добавлен в корзину');
                        return $this->redirect(['product/index']);
                    }
                }
            } else {
                $cart = new Cart();
                $cart->user_id = Yii::$app->user->identity->id;
                if ($cart->save()){
                    $cartItem = new CartItems();
                    $cartItem->cart_id = $cart->id;
                    $cartItem->product_id = $id;
                    $cartItem->quantity = 1;
                    if ($cartItem->save()){
                        Yii::$app->session->setFlash('success', 'Товар добавлен в корзину');
                        return $this->redirect(['product/index']);
                    }
                }
            }
        }
        Yii::$app->session->setFlash('error', 'Товар не добавлен в корзину');
        return $this->redirect(['product/index']);
    }

    public function actionRemove(){
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Войдите в аккаунт');
            return $this->goHome();
        }
        $item = Cart::find()->where(['status' => 0])->andWhere(['user_id' => Yii::$app->user->id])->one();
        if ($item) {
            if ($item->delete()){
                Yii::$app->session->setFlash('success', 'Корзина очищена');
                return $this->redirect(['cart/index']);
            }
        }
        Yii::$app->session->setFlash('error', 'Ошибка');
        return $this->goHome();
    }

    public function actionCheckout()
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $cart = Cart::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->andWhere(['status' => 0])
            ->one();

        if (!$cart) {
            return $this->redirect(['cart/index']);
        }

        $cartItems = CartItems::find()
            ->where(['cart_id' => $cart->id])
            ->all();

        if (empty($cartItems)) {
            Yii::$app->session->setFlash('error', 'Корзина пуста');
            return $this->redirect(['cart/index']);
        }

        list($totalWithoutDiscount, $totalWithDiscount, $total, $discount, $totalBonus) = $this->calculateTotals($cartItems);

        $card = Card::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->one();

        $hasCard = $card !== null;
        $cardBalance = ($card && $card->balance) ? $card->balance : 0;
        $minOrderSum = 1000;

        if ($total < $minOrderSum) {
            Yii::$app->session->setFlash('error', 'Минимальная сумма заказа ' . $minOrderSum . ' руб.');
            return $this->redirect(['cart/index']);
        }

        $order = new Order();
        $order->scenario = 'create';

        if ($order->load(Yii::$app->request->post())) {
            $useBonus = Yii::$app->request->post('use_bonus', false);
            $finalPrice = $total;

            if ($useBonus && $card && $cardBalance > 0) {
                $usedBonus = min($cardBalance, $finalPrice);
                $finalPrice -= $usedBonus;

                $card->balance -= $usedBonus;

                $card->save();
            }

            $order->user_id = Yii::$app->user->identity->id;
            $order->cart_id = $cart->id;
            $order->price = $finalPrice;
            $order->status = 0;

            if ($order->save()) {
                $cart->status = 1;
                $cart->save();

                Yii::$app->session->setFlash('success', 'Заказ успешно оформлен');
                return $this->redirect(['cart/index']);
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при оформлении заказа');
            }
        }

        $context = [
            'cart' => $cart,
            'cartItems' => $cartItems,
            'card' => $card,
            'hasCard' => $hasCard,
            'totalWithoutDiscount' => $totalWithoutDiscount,
            'totalWithDiscount' => $totalWithDiscount,
            'total' => $total,
            'discount' => $discount,
            'totalBonus' => $totalBonus,
            'cardBalance' => $cardBalance,
            'minOrderSum' => $minOrderSum,
            'order' => $order,
        ];

        return $this->render('checkout', $context);
    }

    private function calculateTotals($cartItems)
    {
        $totalWithoutDiscount = 0;
        $totalWithDiscount = 0;
        $totalBonus = 0;

        foreach ($cartItems as $item) {
            $product = $item->product;
            $quantity = $item->quantity;

            $totalWithoutDiscount += $product->price * $quantity;

            if ($product->price_discount) {
                $totalWithDiscount += $product->price_discount * $quantity;
            } else {
                $totalWithDiscount += $product->price * $quantity;
            }

            if ($product->bonus) {
                $totalBonus += $product->bonus * $quantity;
            }
        }

        $card = Card::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->one();

        $hasCard = $card !== null;
        $total = $hasCard ? $totalWithDiscount : $totalWithoutDiscount;
        $discount = $hasCard ? ($totalWithoutDiscount - $totalWithDiscount) : 0;

        return [$totalWithoutDiscount, $totalWithDiscount, $total, $discount, $totalBonus];
    }
}
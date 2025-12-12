<?php

namespace app\controllers;

use app\models\Card;
use Yii;
use yii\web\Controller;

class CardController extends Controller
{
    public function actionCreate()
    {
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Войдите в аккаунт');
            return $this->goHome();
        }
        $card = Card::find()
            ->where(['user_id' => Yii::$app->user->identity->id])
            ->one();
        if ($card) {
            Yii::$app->session->setFlash('error', 'У вас уже есть карта');
            return $this->goHome();
        } else {
            $card = new Card();
            $card->user_id = Yii::$app->user->identity->id;
            if ($card->save()) {
                Yii::$app->session->setFlash('success', 'Карта оформлена');
                return $this->goHome();
            }
            \Yii::$app->session->setFlash('error', 'Карта не оформлена');
            return $this->goHome();
        }
    }
}
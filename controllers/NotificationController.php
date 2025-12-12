<?php

namespace app\controllers;

use app\models\Notification;
use Yii;
use yii\web\Controller;

class NotificationController extends Controller
{
    public function actionAdd($id){
        if (Yii::$app->request->get()){
            $notification = new Notification();
            $notification->user_id = Yii::$app->user->identity->id;
            $notification->product_id = $id;
            if($notification->save()){
                return $this->redirect(['product/view', 'id' => $id]);
            }
        }
        return $this->redirect(['product/view', 'id' => $id]);
    }
}
<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\LoginForm;
use app\models\RegisterForm;

class AuthController extends Controller
{
    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    public function actionLogin()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->login()) {
                return $this->goHome();
            } else {
                $errors = [];
                if ($model->hasErrors()) {
                    foreach ($model->getErrors() as $attribute => $errorMessages) {
                        $errors[] = implode(', ', $errorMessages);
                    }
                }

                return [
                    'success' => false,
                    'errors' => implode('<br>', $errors),
                    'validation' => $model->errors
                ];
            }
        }

        return [
            'success' => false,
            'errors' => 'Неверные данные формы'
        ];
    }

    public function actionRegister()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = new RegisterForm();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->register()) {
                return [
                    'success' => true,
                    'message' => 'Регистрация успешна!'
                ];
            } else {
                $errors = [];
                if ($model->hasErrors()) {
                    foreach ($model->getErrors() as $attribute => $errorMessages) {
                        $errors[] = implode(', ', $errorMessages);
                    }
                }

                return [
                    'success' => false,
                    'errors' => implode('<br>', $errors),
                    'validation' => $model->errors
                ];
            }
        }

        return [
            'success' => false,
            'errors' => 'Неверные данные формы'
        ];
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}
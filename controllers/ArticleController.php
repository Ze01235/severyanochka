<?php

namespace app\controllers;

use app\models\Article;
use yii\web\Controller;

class ArticleController extends Controller
{
    public function actionIndex(){
        $articles = Article::find()
            ->orderBy(['id' => SORT_DESC])
            ->all();
        return $this->render('index', ['articles' => $articles]);
    }

    public function actionView($id){
        $article = Article::findOne($id);
        $context = [
            'article' => $article
        ];
        return $this->render('view', $context);
    }
}
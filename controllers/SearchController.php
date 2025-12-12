<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Product;
use app\models\Category;
use yii\helpers\Json;

class SearchController extends Controller
{
    public function actionIndex($q = '')
    {
        $query = Product::find()
            ->joinWith('category')
            ->where(['or',
                ['like', 'product.title', $q],
                ['like', 'category.title', $q],
                ['like', 'product.brand', $q],
                ['like', 'product.article', $q]
            ]);

        $products = $query->all();

        return $this->render('search', [
            'products' => $products,
            'query' => $q,
        ]);
    }
}
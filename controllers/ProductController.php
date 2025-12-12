<?php

namespace app\controllers;

use app\models\Article;
use app\models\Category;
use app\models\Comment;
use app\models\CommentForm;
use app\models\Product;
use app\models\ProductImage;
use Yii;
use yii\data\Pagination;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ProductController extends Controller
{
    public function actionIndex(){
        $discountProducts = Product::find()
            ->where(['not', ['price_discount' => null]])
            ->limit(4)
            ->all();
        $newProducts = Product::find()
            ->orderBy(['id' => SORT_DESC])
            ->limit(4)
            ->all();
        $articles = Article::find()
            ->orderBy(['id' => SORT_DESC])
            ->limit(3)
            ->all();
        $context = [
            'discountProducts' => $discountProducts,
            'newProducts' => $newProducts,
            'articles' => $articles,
        ];
        return $this->render('index', $context);
    }

    public function actionCategories(){
        $categories = Category::find()
            ->where(['parent_id' => null])
            ->all();
        $context = [
            'categories' => $categories,
        ];
        return $this->render('categories', $context);
    }

    public function actionCategory($id)
    {
        $category = Category::findOne($id);

        if (!$category) {
            throw new NotFoundHttpException('Категория не найдена.');
        }

        $request = Yii::$app->request;
        $filters = [
            'min_price' => $request->get('min_price'),
            'max_price' => $request->get('max_price'),
            'brand' => $request->get('brand'),
            'in_stock' => $request->get('in_stock'),
        ];
        $childCategories = Category::find()->where(['parent_id' => $id])->all();

        $includeChildren = !empty($childCategories);

        $query = Product::getFilteredProducts($id, $filters, $includeChildren);

        $pagination = new Pagination([
            'defaultPageSize' => 6,
            'totalCount' => $query->count(),
            'pageSizeParam' => false,
            'forcePageParam' => false,
            'pageParam' => 'page',
        ]);

        $products = $query
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        $context = [
            'category' => $category,
            'products' => $products,
            'pagination' => $pagination,
            'filters' => $filters,
            'childCategories' => $childCategories,
        ];

        return $this->render('category', $context);
    }

    public function actionView($id){
        $product = Product::findOne($id);
        $productMainImage = ProductImage::find()
            ->where(['product_id' => $id])
            ->andWhere(['is_main' => 1])
            ->one();
        $productImages = ProductImage::find()
            ->where(['product_id' => $id])
            ->andWhere(['is_main' => 0])
            ->all();
        $recommendedProducts = Product::find()
            ->where(['category_id' => $product->category_id])
            ->all();
        $comments = Comment::find()
            ->where(['product_id' => $id])
            ->all();
        $discountProducts = Product::find()
            ->where(['not', ['price_discount' => null]])
            ->limit(4)
            ->all();

        $model = new CommentForm();

        if ($model->load(Yii::$app->request->post())) {
            $model->product_id = $id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Отзыв отправлен');
                return $this->refresh();
            }
        }
        $context = [
            'product' => $product,
            'productMainImage' => $productMainImage,
            'productImages' => $productImages,
            'recommendedProducts' => $recommendedProducts,
            'comments' => $comments,
            'discountProducts' => $discountProducts,
            'model' => $model,
        ];
        return $this->render('view', $context);
    }

    public function actionDiscount(){
        $products = Product::find()
            ->where(['not', ['price_discount' => null]])
            ->all();
        $context = [
            'products' => $products,
        ];
        return $this->render('discount', $context);
    }

    public function actionNew(){
        $products = Product::find()
            ->orderBy(['id' => SORT_DESC])
            ->all();
        $context = [
            'products' => $products,
        ];
        return $this->render('new', $context);
    }
}
<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "product".
 *
 * @property int $id
 * @property string $title
 * @property int $category_id
 * @property string $brand
 * @property float $price
 * @property float|null $price_discount
 * @property int $quantity
 * @property string $country
 * @property int|null $rating
 * @property int|null $bonus
 * @property int $weight
 * @property string $article
 * @property string|null $created_at
 *
 * @property CartItems[] $cartItems
 * @property Category $category
 * @property Comment[] $comments
 * @property ProductImage[] $productImages
 * @property Notification[] $notifications
 */
class Product extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'category_id', 'brand', 'price', 'quantity', 'country', 'weight', 'article'], 'required'],
            [['category_id', 'rating', 'quantity', 'bonus'], 'integer'],
            [['price', 'price_discount'], 'number'],
            [['created_at'], 'safe'],
            [['title', 'brand', 'country', 'weight', 'article'], 'string', 'max' => 255],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'category_id' => 'Category ID',
            'brand' => 'Brand',
            'price' => 'Price',
            'price_discount' => 'Price Discount',
            'quantity' => 'Quantity',
            'country' => 'Country',
            'bonus' => 'Bonus',
            'weight' => 'Weight',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[Comments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(Comment::class, ['product_id' => 'id']);
    }

    /**
     * Gets query for [[ProductImages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductImages()
    {
        return $this->hasMany(ProductImage::class, ['product_id' => 'id']);
    }

    public static function getFilteredProducts($categoryId, $filters = [], $includeChildren = false)
    {
        $query = self::find();

        if ($includeChildren) {
            $categoryIds = self::getCategoryIdsWithChildren($categoryId);
            $query->where(['IN', 'category_id', $categoryIds]);
        } else {
            $query->where(['category_id' => $categoryId]);
        }

        if (!empty($filters['min_price']) && is_numeric($filters['min_price'])) {
            $query->andWhere(['>=', 'price', $filters['min_price']]);
        }

        if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
            $query->andWhere(['<=', 'price', $filters['max_price']]);
        }

        if (!empty($filters['in_stock'])) {
            $query->andWhere(['>', 'quantity', 0]);
        }

        return $query;
    }

    public static function getCategoryIdsWithChildren($categoryId)
    {
        $ids = [$categoryId];

        $children = Category::find()
            ->select('id')
            ->where(['parent_id' => $categoryId])
            ->column();

        foreach ($children as $childId) {
            $ids = array_merge($ids, self::getCategoryIdsWithChildren($childId));
        }

        return $ids;
    }

    public function getAverageRating()
    {
        $average = Comment::find()
            ->where(['product_id' => $this->id])
            ->average('rating');

        return $average ? round($average, 1) : 0;
    }

    public function getRatingCount()
    {
        return Comment::find()
            ->where(['product_id' => $this->id])
            ->count();
    }

    public function updateRating()
    {
        $this->rating = $this->getAverageRating();
        return $this->save(false);
    }

    public function getOneStarRating()
    {
        return Comment::find()
            ->where(['product_id' => $this->id])
            ->andWhere(['rating' => '1'])
            ->count();
    }

    public function getTwoStarRating()
    {
        return Comment::find()
            ->where(['product_id' => $this->id])
            ->andWhere(['rating' => '2'])
            ->count();
    }

    public function getThreeStarRating()
    {
        return Comment::find()
            ->where(['product_id' => $this->id])
            ->andWhere(['rating' => '3'])
            ->count();
    }

    public function getFourStarRating()
    {
        return Comment::find()
            ->where(['product_id' => $this->id])
            ->andWhere(['rating' => '4'])
            ->count();
    }

    public function getFiveStarRating()
    {
        return Comment::find()
            ->where(['product_id' => $this->id])
            ->andWhere(['rating' => '5'])
            ->count();
    }
}

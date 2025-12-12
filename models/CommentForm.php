<?php


namespace app\models;

use Yii;
use yii\base\Model;

class CommentForm extends Model
{
    public $text;
    public $rating;
    public $product_id;


    public function rules()
    {
        return [
            [['text', 'rating'], 'required'],
            [['text'], 'string'],
            [['rating'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'text' => 'Отзыв',
            'rating' => 'Ваша оценка',
        ];
    }

    public function save()
    {
        if ($this->validate()) {
            $comment = new Comment();
            $comment->text = $this->text;
            $comment->rating = $this->rating;
            $comment->product_id = $this->product_id;
            $comment->user_id = Yii::$app->user->identity->id;
            if ($comment->save()) {
                $product = Product::findOne($this->product_id);
                if ($product) {
                    $product->updateRating();
                }
                return $comment;
            }
        }
        return false;
    }
}
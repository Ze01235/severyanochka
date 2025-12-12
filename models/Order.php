<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order".
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $cart_id
 * @property int|null $status
 * @property string|null $locality
 * @property string|null $street
 * @property string|null $house
 * @property string|null $apartment
 * @property string|null $additionally
 * @property string|null $date_of_order
 * @property string|null $time_of_order
 * @property int|null $payment_method
 * @property float|null $price
 *
 * @property Cart $cart
 * @property User $user
 */
class Order extends \yii\db\ActiveRecord
{
    const PAYMENT_ONLINE = 1;
    const PAYMENT_COD = 2;

    const STATUS_IN_PROGRESS = 0;
    const STATUS_DELIVERED = 1;
    const STATUS_RETURN = 2;
    const STATUS_NOT_DELIVERED = 2;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'cart_id', 'status', 'payment_method'], 'integer'],
            [['date_of_order'], 'safe'],
            [['price'], 'number'],
            [['locality', 'street', 'house', 'apartment', 'additionally', 'time_of_order'], 'string', 'max' => 255],
            [['cart_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cart::class, 'targetAttribute' => ['cart_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],

            [['locality', 'street', 'house', 'date_of_order', 'time_of_order', 'payment_method'], 'required', 'on' => 'create'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'cart_id' => 'Cart ID',
            'status' => 'Status',
            'locality' => 'Населенный пункт',
            'street' => 'Улица',
            'house' => 'Дом',
            'apartment' => 'Квартира',
            'additionally' => 'Дополнительно',
            'date_of_order' => 'Дата доставки',
            'time_of_order' => 'Время доставки',
            'payment_method' => 'Способ оплаты',
            'price' => 'Цена',
        ];
    }

    /**
     * Gets query for [[Cart]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCart()
    {
        return $this->hasOne(Cart::class, ['id' => 'cart_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public static function getTimeIntervals()
    {
        return [
            '8:00 - 10:00',
            '10:00 - 12:00',
            '12:00 - 14:00',
            '14:00 - 16:00',
            '16:00 - 18:00',
            '18:00 - 22:00',
        ];
    }

    public static function getPaymentMethods()
    {
        return [
            self::PAYMENT_ONLINE => 'Оплатить на сайте',
            self::PAYMENT_COD => 'Оплатить при получении',
        ];
    }

    public function getClassStatus()
    {
        if ($this->status == 0) {
            return 'bg-[#F3F2F1]';
        } elseif ($this->status == 1) {
            return 'bg-[#70C05B] text-[#F2F2F2]';
        } elseif ($this->status == 2) {
            return 'bg-[#F3F2F1]';
        } elseif ($this->status == 3) {
            return 'bg-[#008C49] text-[#F2F2F2]';
        } elseif ($this->status == 4) {
            return 'bg-[#FCA21C] text-[#F3F2F1]';
        } elseif ($this->status == 5) {
            return 'bg-[#D80000] text-[#F2F2F2]';
        } elseif ($this->status == 6) {
            return 'bg-[#1CB9FC] text-[#F2F2F2]';
        }
        return 'bg-[#F3F2F1]';
    }

    public function getTextStatus()
    {
        if ($this->status == 0) {
            return 'text-[#F3F2F1]';
        } elseif ($this->status == 1) {
            return 'text-[#70C05B]';
        } elseif ($this->status == 2) {
            return 'text-[#F3F2F1]';
        } elseif ($this->status == 3) {
            return 'text-[#008C49]';
        } elseif ($this->status == 4) {
            return 'text-[#FCA21C]';
        } elseif ($this->status == 5) {
            return 'text-[#D80000]';
        } elseif ($this->status == 6) {
            return 'text-[#1CB9FC]';
        }
        return '';
    }

    public function getStatus()
    {
        if ($this->status == 0) {
            return 'Новый';
        } elseif ($this->status == 1) {
            return 'Собран';
        } elseif ($this->status == 2) {
            return 'Доставляется';
        } elseif ($this->status == 3) {
            return 'Подтверждён';
        } elseif ($this->status == 4) {
            return 'Не подтвердили';
        } elseif ($this->status == 5) {
            return 'Возврат';
        } elseif ($this->status == 6) {
            return 'Вернули';
        }
        return '';
    }

    public function getIconStatus()
    {
        if ($this->status == 0) {
            return 'bag.png';
        } elseif ($this->status == 1) {
            return 'check.png';
        } elseif ($this->status == 2) {
            return 'delivery.png';
        } elseif ($this->status == 3) {
            return 'check-circle-dark.png';
        } elseif ($this->status == 4) {
            return 'alert-circle.png';
        } elseif ($this->status == 5) {
            return 'alert-triangle.png';
        } elseif ($this->status == 6) {
            return 'home.png';
        }
        return '';
    }

    public function getTextStatusForValue($statusValue)
    {
        $textClasses = [
            0 => 'text-[#606060]',
            1 => 'text-[#70C05B]',
            2 => 'text-[#606060]',
            3 => 'text-[#008C49]',
            4 => 'text-[#FCA21C]',
            5 => 'text-[#D80000]',
            6 => 'text-[#1CB9FC]',
        ];

        return $textClasses[$statusValue] ?? 'text-[#606060]';
    }
}
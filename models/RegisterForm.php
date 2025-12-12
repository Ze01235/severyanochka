<?php


namespace app\models;

use Yii;
use yii\base\Model;

class RegisterForm extends Model
{
    public $first_name;
    public $last_name;
    public $patronymic;
    public $email;
    public $phone;
    public $address;
    public $password;
    public $password_repeat;

    public function rules()
    {
        return [
            [['first_name', 'last_name', 'email', 'phone', 'password', 'password_repeat'], 'required'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Этот email уже используется'],
            ['phone', 'unique', 'targetClass' => User::class, 'message' => 'Этот телефон уже используется'],
            ['phone', 'match', 'pattern' => '/^\+?[0-9\s\-\(\)]+$/', 'message' => 'Неверный формат телефона'],
            ['password', 'string', 'min' => 6],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают'],
            [['patronymic', 'address'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'patronymic' => 'Отчество',
            'email' => 'Email',
            'phone' => 'Телефон',
            'address' => 'Адрес',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
        ];
    }

    public function register()
    {
        if ($this->validate()) {
            $user = new User();
            $user->first_name = $this->first_name;
            $user->last_name = $this->last_name;
            $user->patronymic = $this->patronymic;
            $user->email = $this->email;
            $user->phone = $this->phone;
            $user->address = $this->address;
            $user->setPassword($this->password);
            if ($user->save()) {
                return Yii::$app->user->login($user, 3600 * 24 * 30);
            }
        }
        return false;
    }
}
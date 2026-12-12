<?php

namespace app\models;

use yii\base\Model;

class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $password_repeat;

    public function rules(): array
    {
        return [
            [['username', 'email'], 'trim'],
            [['username', 'email', 'password', 'password_repeat'], 'required', 'message' => 'Це поле є обов’язковим для заповнення.'],

            // Довжина та формат логіна (латиниця, цифри, підкреслення)
            ['username', 'string', 'min' => 3, 'max' => 50,
                'tooShort' => 'Логін має містити щонайменше 3 символи.',
                'tooLong' => 'Логін не може перевищувати 50 символів.',
            ],
            ['username', 'match', 'pattern' => '/^[a-zA-Z0-9_]+$/',
                'message' => 'Логін може містити лише латинські літери, цифри та символ "_".',
            ],
            ['username', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'username',
                'message' => 'Користувач із таким логіном уже зареєстрований.',
            ],

            // Формат, довжина та унікальність e-mail
            ['email', 'email', 'message' => 'Введіть коректну адресу електронної пошти.'],
            ['email', 'string', 'max' => 100],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email',
                'message' => 'Ця електронна пошта вже використовується.',
            ],

            // Довжина та формат пароля (мінімум 8 символів, хоча б 1 літера і 1 цифра)
            ['password', 'string', 'min' => 8, 'max' => 64,
                'tooShort' => 'Пароль має містити щонайменше 8 символів.',
                'tooLong' => 'Пароль не може перевищувати 64 символи.',
            ],
            ['password', 'match', 'pattern' => '/^(?=.*[A-Za-z])(?=.*\d).+$/',
                'message' => 'Пароль має містити щонайменше одну латинську літеру та одну цифру.',
            ],

            // Збіг пароля з підтвердженням
            ['password_repeat', 'compare', 'compareAttribute' => 'password',
                'message' => 'Паролі не збігаються.',
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'username' => 'Логін',
            'email' => 'Електронна пошта',
            'password' => 'Пароль',
            'password_repeat' => 'Підтвердження пароля',
        ];
    }

    public function signup(): ?User
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->role = User::ROLE_READER;
        $user->created_at = date('Y-m-d H:i:s');
        $user->setPassword($this->password);
        $user->generateAuthKey();

        return $user->save() ? $user : null;
    }
}
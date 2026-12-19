<?php

namespace tests\unit\models;

use app\models\SignupForm;
use app\models\User;
use Codeception\Test\Unit;

class SignupFormTest extends Unit
{
    public function testRequiredFieldsValidation(): void
    {
        $model = new SignupForm();

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('username', $model->errors);
        $this->assertArrayHasKey('email', $model->errors);
        $this->assertArrayHasKey('password', $model->errors);
        $this->assertArrayHasKey('password_repeat', $model->errors);
        $this->assertNull($model->signup());
    }

    public function testUsernameAndPasswordLengthAndFormatValidation(): void
    {
        $model = new SignupForm([
            'username' => 'a!',
            'email' => 'valid@example.com',
            'password' => 'onlyletters',
            'password_repeat' => 'onlyletters',
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('username', $model->errors);
        $this->assertArrayHasKey('password', $model->errors);

        $shortPass = new SignupForm([
            'username' => 'valid_user',
            'email' => 'valid2@example.com',
            'password' => 'Ab123',
            'password_repeat' => 'Ab123',
        ]);

        $this->assertFalse($shortPass->validate());
        $this->assertArrayHasKey('password', $shortPass->errors);
    }

    public function testInvalidEmailFormatValidation(): void
    {
        $model = new SignupForm([
            'username' => 'driver_test',
            'email' => 'not-an-email@',
            'password' => 'Secret123',
            'password_repeat' => 'Secret123',
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('email', $model->errors);
    }

    public function testPasswordMismatchValidation(): void
    {
        $model = new SignupForm([
            'username' => 'driver_test',
            'email' => 'driver@example.com',
            'password' => 'Secret123',
            'password_repeat' => 'Different123',
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('password_repeat', $model->errors);
    }

    public function testSuccessfulSignupAndUniquenessInDatabase(): void
    {
        $first = new SignupForm([
            'username' => 'unique_driver',
            'email' => 'unique_driver@example.com',
            'password' => 'StrongPass1',
            'password_repeat' => 'StrongPass1',
        ]);

        $createdUser = $first->signup();
        $this->assertInstanceOf(User::class, $createdUser);
        $this->assertNotNull($createdUser->id);
        $this->assertSame(User::ROLE_READER, $createdUser->role);
        $this->assertTrue($createdUser->validatePassword('StrongPass1'));

        // Повторна реєстрація з тим самим логіном і поштою має бути відхилена
        $duplicate = new SignupForm([
            'username' => 'unique_driver',
            'email' => 'unique_driver@example.com',
            'password' => 'StrongPass2',
            'password_repeat' => 'StrongPass2',
        ]);

        $this->assertFalse($duplicate->validate());
        $this->assertArrayHasKey('username', $duplicate->errors);
        $this->assertArrayHasKey('email', $duplicate->errors);
        $this->assertNull($duplicate->signup());
    }
}
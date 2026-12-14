<?php

namespace Object\Human\Traits;

trait MobileUserAuthentication
{
    private $mobileLogin = 'mobile_user';
    private $mobilePassword = 'mobile_pass';

    public function authenticate(string $login, string $password): string
    {
        if ($login === $this->mobileLogin && $password === $this->mobilePassword) {
            return "Пользователь мобильного приложения авторизован";
        }
        return "Пользователь мобильного приложения не авторизован";
    }
}
<?php

namespace Object\Human\Traits;

trait AppUserAuthentication
{
    private $appLogin = 'app_user';
    private $appPassword = 'app_pass';

    public function authenticate(string $login, string $password): string
    {
        if ($login === $this->appLogin && $password === $this->appPassword) {
            return "Пользователь приложения авторизован";
        }
        return "Пользователь приложения не авторизован";
    }
}
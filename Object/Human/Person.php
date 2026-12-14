<?php

namespace Object\Human;

use Object\Human\Traits\AppUserAuthentication;
use Object\Human\Traits\MobileUserAuthentication;

class Person
{
    private $name = '';
    private $surname = '';
    private $age = 0;
    private $login = '';
    private $password = '';
    private static $count = 0;
    const MAX_AGE = 100;

    use AppUserAuthentication, MobileUserAuthentication {
        AppUserAuthentication::authenticate insteadof MobileUserAuthentication;
        MobileUserAuthentication::authenticate as authenticateMobile;
    }

    /**
     * Person constructor.
     * @param int $age
     * @param string $name
     * @param string $surname
     * @param string $login
     * @param string $password
     */
    public function __construct(string $name, string $surname, int $age, string $login, string $password)
    {
        $this->setAge($age);
        $this->setName($name);
        $this->setSurname($surname);
        $this->setLogin($login);
        $this->setPassword($password);
        self::$count++;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        if (trim($name) !== '') {
            $this->name = $name;
        }
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $surname
     */
    public function setSurname(string $surname): void
    {
        if (trim($surname) !== '') {
            $this->surname = $surname;
        }
    }

    /**
     * @return string
     */
    public function getSurname(): string
    {
        return $this->surname;
    }

    /**
     * @return string
     */
    public function getFullName(): string
    {
        return trim($this->name . ' ' . $this->surname);
    }

    /**
     * @param int $age
     */
    public function setAge(int $age): void
    {
        if ($age > 0 && $age <= self::MAX_AGE) {
            $this->age = $age;
        }
    }

    /**
     * @return int
     */
    public function getAge(): int
    {
        return $this->age;
    }

    /**
     * @param string $login
     */
    public function setLogin(string $login): void
    {
        if (trim($login) !== '') {
            $this->login = $login;
        }
    }

    /**
     * @return string
     */
    public function getLogin(): string
    {
        return $this->login;
    }

    /**
     * @param string $password
     */
    public function setPassword(string $password): void
    {
        if (trim($password) !== '') {
            $this->password = $password;
        }
    }

    /**
     * @return string
     */
    public function getPassword(): string
    {
        return $this->password;
    }

        public function __get(string $name)
    {
        return $this->$name ?? null;
    }

    public function __set(string $name, $value): void
    {
        $this->$name = $value;
    }

    public function __sleep(): array
    {
        return ['name', 'surname', 'age', 'login'];
    }

    public function __wakeup(): void
    {
        echo "Объект восстановлен<br>";
    }

    public function __toString(): string
    {
        return $this->getFullName() . ', ' . $this->getAge() . ' лет, логин: ' . $this->getLogin();
    }
}
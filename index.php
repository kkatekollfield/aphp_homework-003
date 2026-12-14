<?php

require_once __DIR__ . '/autoload.php';

use Object\Human\Person;
use Object\Human\PeopleList;

// ========== 1. СОЗДАНИЕ ОБЪЕКТОВ ==========
$person1 = new Person('Иван', 'Иванов', 25, 'app_user', 'app_pass');
$person2 = new Person('Петр', 'Петров', 30, 'mobile_user', 'mobile_pass');

echo "<h2>Созданные объекты</h2>";
echo $person1 . "<br>";
echo $person2 . "<br>";

// ========== 2. ПРОВЕРКА ТРЕЙТОВ (АВТОРИЗАЦИЯ) ==========
echo "<h2>Авторизация через трейты</h2>";
echo $person1->authenticate('app_user', 'app_pass') . "<br>";
echo $person2->authenticateMobile('mobile_user', 'mobile_pass') . "<br>";
echo $person1->authenticate('mobile_user', 'mobile_pass') . "<br>"; // неверные данные для app

// ========== 3. МАГИЯ __GET и __SET ==========
echo "<h2>Магические методы __get и __set</h2>";
echo "Через __get: " . $person1->name . "<br>"; // свойство private, но магия работает
$person1->age = 26; // через __set
echo "После __set(age = 26): " . $person1->getAge() . "<br>";

// ========== 4. СЕРИАЛИЗАЦИЯ (__sleep) ==========
echo "<h2>Сериализация</h2>";
$serialized = serialize($person1);
echo "Сериализовано: " . $serialized . "<br>";

// ========== 5. ЗАМЕНА ТОГО ЖЕ РАЗМЕРА (8 символов) ==========
echo "<h2>Замена на строку того же размера (app_user → hacker12)</h2>";
$serializedSame = str_replace('app_user', 'hacker12', $serialized);
echo "После замены: " . $serializedSame . "<br>";

$restoredSame = unserialize($serializedSame);
echo "Результат десериализации (var_dump):<br>";
var_dump($restoredSame);
echo "<br>";

// ========== 6. ЗАМЕНА ДРУГОГО РАЗМЕРА (6 символов) ==========
echo "<h2>Замена на строку другого размера (app_user → hacker)</h2>";
$serializedDiff = str_replace('app_user', 'hacker', $serialized);
echo "После замены: " . $serializedDiff . "<br>";

$restoredDiff = unserialize($serializedDiff);
echo "Результат десериализации (var_dump):<br>";
var_dump($restoredDiff);
echo "<br>";

// ========== 7. ВЫВОД СВОЙСТВ ПОСЛЕ ДЕСЕРИАЛИЗАЦИИ ==========
echo "<h2>Свойства восстановленного объекта (того же размера)</h2>";
if ($restoredSame instanceof Person) {
    echo "Имя: " . $restoredSame->getName() . "<br>";
    echo "Фамилия: " . $restoredSame->getSurname() . "<br>";
    echo "Возраст: " . $restoredSame->getAge() . "<br>";
    echo "Логин: " . $restoredSame->getLogin() . "<br>";
    echo "Пароль: " . $restoredSame->getPassword() . "<br>"; // должен быть пустым (__sleep исключил)
}

// ========== 8. PeopleList и Iterator ==========
echo "<h2>PeopleList (foreach)</h2>";
$list = new PeopleList();
$list->addPerson($person1);
$list->addPerson($person2);

foreach ($list as $key => $person) {
    echo "Элемент $key: " . $person . "<br>";
}
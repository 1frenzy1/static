<?php
declare(strict_types=1);

class Product 
{
    // Статическое свойство: одно на все объекты класса
    public static int $total = 0;

    public function __construct() 
    {
        // Увеличиваем счётчик при каждом создании нового объекта
        self::$total++;
    }

    // Статический метод для получения значения счётчика
    public static function getTotal(): int 
    {
        return self::$total;
    }
}

// 1. Создаём 5 объектов
$p1 = new Product();
$p2 = new Product();
$p3 = new Product();
$p4 = new Product();
$p5 = new Product();

// 2. Выводим общее число товаров БЕЗ обращения к объектам
echo "Всего создано товаров: " . Product::getTotal() . "\n\n";

// 3. Демонстрация unset()
echo "Удаляем один объект (unset(\$p1))...\n";
unset($p1);

// 4. Выводим счётчик снова
echo "Всего создано товаров после unset: " . Product::getTotal() . "\n";
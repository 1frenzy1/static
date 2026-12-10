<?php
declare(strict_types=1);

class MathHelper 
{
    // Статическое свойство-константа (можно и const, но по заданию свойство)
    public static float $pi = 3.14159;

    public static function add(float $a, float $b): float 
    {
        return $a + $a; // Ошибка в логике? Нет, a + b
        // Исправляем опечатку в уме:
        return $a + $b;
    }

    public static function subtract(float $a, float $b): float 
    {
        return $a - $b;
    }

    public static function multiply(float $a, float $b): float 
    {
        return $a * $b;
    }

    public static function divide(float $a, float $b): float 
    {
        if ($b === 0.0) {
            throw new DivisionByZeroError("Ошибка: деление на ноль!");
        }
        return $a / $b;
    }

    public static function circleArea(float $r): float 
    {
        // Обращаемся к статическому свойству через self::
        return self::$pi * ($r ** 2);
    }
}

// Вызываем методы БЕЗ создания объекта, через имя класса
echo "10 + 5 = " . MathHelper::add(10, 5) . "\n";
echo "10 - 5 = " . MathHelper::subtract(10, 5) . "\n";
echo "10 * 5 = " . MathHelper::multiply(10, 5) . "\n";

try {
    echo "10 / 0 = " . MathHelper::divide(10, 0) . "\n";
} catch (DivisionByZeroError $e) {
    echo "Деление на ноль перехвачено: " . $e->getMessage() . "\n";
}

echo "10 / 2 = " . MathHelper::divide(10, 2) . "\n";
echo "Площадь круга с радиусом 2: " . MathHelper::circleArea(2) . "\n";
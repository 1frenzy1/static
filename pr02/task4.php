<?php
declare(strict_types=1);

class BaseModel 
{
    protected static string $table = 'base';

    // Позднее статическое связывание (Late Static Binding)
    public static function getTableLate(): string 
    {
        return static::$table;
    }

    // Раннее связывание
    public static function getTableEarly(): string 
    {
        return self::$table;
    }
}

class User extends BaseModel 
{
    // Переопределяем статическое свойство в наследнике
    protected static string $table = 'users';
}

class Order extends BaseModel 
{
    protected static string $table = 'orders';
}

echo "=== Демонстрация static:: (Позднее связывание) ===\n";
echo "User::getTableLate() возвращает: " . User::getTableLate() . "\n";     // users
echo "Order::getTableLate() возвращает: " . Order::getTableLate() . "\n";   // orders

echo "\n=== Демонстрация self:: (Раннее связывание) ===\n";
echo "User::getTableEarly() возвращает: " . User::getTableEarly() . "\n";   // base (!)
echo "Order::getTableEarly() возвращает: " . Order::getTableEarly() . "\n"; // base (!)
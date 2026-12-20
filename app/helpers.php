<?php

// В БД суммы хранятся как DECIMAL, а в интерфейсе нулевые копейки скрыты.
function rub($value): string
{
    return preg_replace('/,00$/', '', number_format((float) $value, 2, ',', ' ')) . ' ₽';
}

// Согласование единицы измерения с количеством в наличии.
function pairs(int $count): string
{
    $unit = match (true) {
        $count % 100 >= 11 && $count % 100 <= 14 => 'пар',
        $count % 10 === 1 => 'пара',
        in_array($count % 10, [2, 3, 4], true) => 'пары',
        default => 'пар',
    };

    return $count.' '.$unit;
}

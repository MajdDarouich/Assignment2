<?php

namespace App;

enum ProductCategory: string
{
    case Electronics = 'electronics';
    case Clothing = 'clothing';
    case Accessories = 'accessories';

    public function label(): string
    {
        return match($this) {
            self::Electronics => 'Electronics',
            self::Clothing => 'Clothing',
            self::Accessories => 'Accessories',
        };
    }
}

<?php
declare(strict_types=1);
// Mershack Ababio Eyiram | 22451353 | Q2
// Run separately to demonstrate the final method error.
require __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function getSku(): string
    {
        return 'CHANGED';
    }
}

<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Laptop',
                'price' => 750.00,
                'stock' => 10,
            ],
            [
                'name' => 'Mouse',
                'price' => 15.00,
                'stock' => 25,
            ],
            [
                'name' => 'Keyboard',
                'price' => 30.00,
                'stock' => 20,
            ],
            [
                'name' => 'Monitor',
                'price' => 200.00,
                'stock' => 8,
            ],
            [
                'name' => 'Headphones',
                'price' => 50.00,
                'stock' => 15,
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}

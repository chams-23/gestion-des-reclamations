<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Billing', 'description' => 'Invoices, payments, refunds'],
            ['name' => 'Technical', 'description' => 'Product bugs, outages, access issues'],
            ['name' => 'Service', 'description' => 'Support quality and delivery'],
            ['name' => 'Account', 'description' => 'Profile, security, credentials'],
        ];

        foreach ($rows as $row) {
            Category::query()->firstOrCreate(['name' => $row['name']], $row);
        }
    }
}

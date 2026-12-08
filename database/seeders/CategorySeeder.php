<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['ملابس', 'أحذية', 'اكسسوارات'] as $name) {
            Category::query()->firstOrCreate(['name' => $name]);
        }
    }
}

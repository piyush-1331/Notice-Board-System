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
        $categories = [
            ['name' => 'Academic',      'color' => '#6366f1'],
            ['name' => 'Examination',   'color' => '#ef4444'],
            ['name' => 'Events',        'color' => '#f59e0b'],
            ['name' => 'Placement',     'color' => '#10b981'],
            ['name' => 'Scholarships',  'color' => '#3b82f6'],
            ['name' => 'Sports',        'color' => '#f97316'],
            ['name' => 'General',       'color' => '#6b7280'],
        ];

        foreach ($categories as $cat) {
            $cat['slug'] = \Illuminate\Support\Str::slug($cat['name']);
            Category::create($cat);
        }
    }
}

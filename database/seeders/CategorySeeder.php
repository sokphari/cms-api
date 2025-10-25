<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Paste your categories array here
        $categories = [
            ['name' => 'ទំព័រដើម', 'slug' => 'home'],
            ['name' => 'ព័ត៏មានថ្មី', 'slug' => 'news'],
            ['name' => 'បច្ចេកវិទ្យា', 'slug' => 'technology'],
            ['name' => 'កីឡា', 'slug' => 'sports'],
            ['name' => 'កម្សាន្ត', 'slug' => 'komsan'],
        ];

        // Loop to insert into database
        foreach ($categories as $cat) {
            DB::table('categories')->insert([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

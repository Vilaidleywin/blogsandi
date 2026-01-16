<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Semua', 'Edutech', 'Inspirasi', 'Parenting', 'Tips Pintar', 'UN', 'Pendidikan', 'Beasiswa'];

        foreach ($names as $name) {
            // "Semua" hanya untuk UI, kita tetap simpan biar gampang render
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}

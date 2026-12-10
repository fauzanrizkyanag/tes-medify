<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $categories = [
            ['KAT-001', 'Obat'],
            ['KAT-002', 'Alkes'],
            ['KAT-003', 'Matkes'],
            ['KAT-004', 'Umum'],
            ['KAT-005', 'ATK'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'kode' => $category[0],
                'nama' => $category[1],
            ]);
        }
    }
}

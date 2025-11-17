<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\animal;

class animalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        animal::create([
            'name' => 'user',
            'email' => 'user@gmail.com'
        ]);
    }
}

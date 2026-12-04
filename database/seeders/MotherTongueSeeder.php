<?php

namespace Database\Seeders;

use App\Models\MotherTongue;
use Illuminate\Database\Seeder;

class MotherTongueSeeder extends Seeder
{
    public function run(): void
    {
        foreach (MotherTongue::names() as $name) {
            MotherTongue::query()->firstOrCreate(['name' => $name]);
        }
    }
}

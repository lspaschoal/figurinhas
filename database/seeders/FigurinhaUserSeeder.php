<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FigurinhaUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('figurinha_user')->insert([
            ['user_id' => 1,'figurinha_id' => 10, 'quantidade' => 1],
            ['user_id' => 1,'figurinha_id' => 95, 'quantidade' => 1],
            ['user_id' => 1,'figurinha_id' => 100, 'quantidade' => 1],
            ['user_id' => 1,'figurinha_id' => 108, 'quantidade' => 1],
            ['user_id' => 1,'figurinha_id' => 200, 'quantidade' => 1],
            ['user_id' => 1,'figurinha_id' => 575, 'quantidade' => 1],
            ['user_id' => 1,'figurinha_id' => 900, 'quantidade' => 1],
        ]);
    }
}

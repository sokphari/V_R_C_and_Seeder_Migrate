<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Students =[
            [
                'name' => 'John Doe',
                'age' => 20,
                'email' => 'sokphari@gmail.com',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Jane Smith',
                'age' => 22,
                'email' => 'janesmith@gmail.com',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('student')->insert($Students);
    }
}

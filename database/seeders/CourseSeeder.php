<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('courses')->insert([
            ['name' => 'Основы алгоритмизации и программирования'],
            ['name' => 'Основы веб-дизайна'],
            ['name' => 'Основы проектирования баз данных'],
        ]);
    }
}

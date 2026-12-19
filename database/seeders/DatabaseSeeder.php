<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Алия Иванова', 'ИС-22', 'aliya@example.com'],
            ['Данияр Сеитов', 'ИС-22', 'daniyar@example.com'],
            ['Мария Петрова', 'ИС-23', 'maria@example.com'],
        ] as [$name, $group, $email]) {
            Student::create(['full_name' => $name, 'group_name' => $group, 'email' => $email]);
        }
    }
}

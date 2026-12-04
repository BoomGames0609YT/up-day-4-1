<?php
namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder {
    public function run(): void {
        Course::create(['name' => 'PHP-разработчик', 'type' => 'Повышение квалификации']);
        Course::create(['name' => 'Веб-дизайнер', 'type' => 'Переподготовка']);
        Course::create(['name' => 'Охрана труда', 'type' => 'Охрана труда']);
        Course::create(['name' => '1С:Предприятие', 'type' => 'Повышение квалификации']);
        Course::create(['name' => 'Python для анализа данных', 'type' => 'Переподготовка']);
    }
}
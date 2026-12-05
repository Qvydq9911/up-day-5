<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'login' => 'Admin26',
            'password' => bcrypt('Demo20'),
            'fio' => 'Администратор Системы',
            'phone' => '+8 800 555-35-35',
            'email' => 'admin@konferenci_rf'
        ]);

        DB::table('venues')->insert([
            ['name' => 'Аудитория А-101', 'type' => 'Аудитория', 'capacity' => 30, 'description' => 'Просторный зал с проектором'],
            ['name' => 'Коворкинг "Точка"', 'type' => 'Коворкинг', 'capacity' => 50, 'description' => 'Современное пространство'],
            ['name' => 'Кинозал "Кинозал"', 'type' => 'Кинозал', 'capacity' => 120, 'description' => 'Зал с большим экраном'],
        ]);
    }
}

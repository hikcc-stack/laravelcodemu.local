<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'       => 'Иван Иванов',
                'email'      => 'ivan@example.com',
                'password'   => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Анна Смирнова',
                'email'      => 'anna@example.com',
                'password'   => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Дмитрий Кузнецов',
                'email'      => 'dmitry@example.com',
                'password'   => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Елена Попова',
                'email'      => 'elena@example.com',
                'password'   => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Алексей Соколов',
                'email'      => 'alexey@example.com',
                'password'   => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        DB::table('posts')->insert([
            [
                'title'       => 'Первый пост о Laravel',
                'description' => 'Краткое описание первого поста о работе с миграциями и сидерами.',
                'user_id'     => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Изучаем контроллеры',
                'description' => 'Разбираем маршруты, параметры и возврат ответов Response.',
                'user_id'     => 2,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Работа с Blade-шаблонами',
                'description' => 'Как передавать переменные из контроллера в представление и выводить их.',
                'user_id'     => 3,
                'created_at'  => now(),
                'updated_at' => now(),
            ],
            [
                'title'       => 'Основы Eloquent ORM',
                'description' => 'Знакомство с моделями и получением данных из базы данных.',
                'user_id'     => 4,
                'created_at'  => now(),
                'updated_at' => now(),
            ],
            [
                'title'       => 'Валидация форм в Laravel',
                'description' => 'Проверяем входящие данные от пользователя перед сохранением в БД.',
                'user_id'     => 5,
                'created_at'  => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

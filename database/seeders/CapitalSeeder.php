<?php

namespace Database\Seeders;

use App\Models\Capital;
use Illuminate\Database\Seeder;

class CapitalSeeder extends Seeder
{
    public function run(): void
    {
        $capitals = [
            [
                'name' => 'Москва', 'country' => 'Россия', 'country_code' => 'RU',
                'population' => 12.5,
                'description' => 'Крупнейший город России и Европы, политический и культурный центр.',
                'image' => 'capitals/moscow.jpg',
            ],
            [
                'name' => 'Париж', 'country' => 'Франция', 'country_code' => 'FR',
                'population' => 2.1,
                'description' => 'Город любви, моды и искусства, родина Эйфелевой башни и Лувра.',
                'image' => 'capitals/paris.jpg',
            ],
            [
                'name' => 'Токио', 'country' => 'Япония', 'country_code' => 'JP',
                'population' => 13.9,
                'description' => 'Крупнейший мегаполис планеты, символ технологий и традиций.',
                'image' => 'capitals/tokyo.jpg',
            ],
            [
                'name' => 'Лондон', 'country' => 'Великобритания', 'country_code' => 'GB',
                'population' => 9,
                'description' => 'Финансовый центр мира, город Биг-Бена и Букингемского дворца.',
                'image' => 'capitals/london.jpg',
            ],
            [
                'name' => 'Рим', 'country' => 'Италия', 'country_code' => 'IT',
                'population' => 4.3,
                'description' => 'Вечный город, колыбель европейской цивилизации, дом Колизея.',
                'image' => 'capitals/rome.jpg',
            ],
        ];

        foreach ($capitals as $capital) {
            Capital::create($capital);
        }
    }
}
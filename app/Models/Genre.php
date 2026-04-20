<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
        [
            'id'          => 1,
            'name'        => 'Adventure',
            'description' => 'Cerita yang melibatkan perjalanan seru, eksplorasi, dan tantangan di wilayah yang belum dikenal.',
        ],
        [
            'id'          => 2,
            'name'        => 'Action',
            'description' => 'Cerita bertempo cepat yang penuh dengan aktivitas fisik intens, konflik, dan adegan menegangkan.',
        ],
        [
            'id'          => 3,
            'name'        => 'Romance',
            'description' => 'Cerita yang berpusat pada hubungan cinta dan koneksi emosional antar tokoh.',
        ],
        [
            'id'          => 4,
            'name'        => 'Horror',
            'description' => 'Cerita yang dirancang untuk menakuti dan membuat tidak nyaman, sering melibatkan elemen supranatural.',
        ],
        [
            'id'          => 5,
            'name'        => 'Comedy',
            'description' => 'Cerita ringan yang menghibur dan mengundang tawa melalui humor dan kecerdasan.',
        ],
        [
            'id'          => 6,
            'name'        => 'Drama',
            'description' => 'Narasi serius yang berfokus pada karakter realistis dan tema-tema emosional yang mendalam.',
        ],
        [
            'id'          => 7,
            'name'        => 'Thriller',
            'description' => 'Cerita penuh ketegangan yang membuat penonton terus waspada dengan twist tak terduga.',
        ],
        [
            'id'          => 8,
            'name'        => 'Science Fiction',
            'description' => 'Cerita yang mengeksplorasi konsep futuristik, teknologi canggih, luar angkasa, dan kemungkinan ilmiah.',
        ],
        [
            'id'          => 9,
            'name'        => 'Fantasy',
            'description' => 'Cerita yang berlatar dunia imajinasi dengan sihir, makhluk mitos, dan elemen supranatural.',
        ],
        [
            'id'          => 10,
            'name'        => 'Mystery',
            'description' => 'Cerita yang berkisar pada pemecahan teka-teki, kejahatan, atau peristiwa yang tidak dapat dijelaskan.',
        ],
    ];

    public function getGenres(): array {
        return $this->genres;
    }
}

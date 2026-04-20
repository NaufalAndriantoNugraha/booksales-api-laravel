<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    private $authors = [
        [
            'id' => 1,
            'name' => 'Raditya Dika',
            'photo' => 'raditya_dika.jpg',
            'bio' => 'Penulis, komedian, dan sutradara Indonesia.',
        ],
        [
            'id' => 2,
            'name' => 'Andrea Hirata',
            'photo' => 'andrea_hirata.jpg',
            'bio' => 'Penulis novel Laskar Pelangi yang mendunia.',
        ],
        [
            'id' => 3,
            'name' => 'Dee Lestari',
            'photo' => 'dee_lestari.jpg',
            'bio' => 'Penulis dan penyanyi, dikenal lewat Supernova.',
        ],
        [
            'id' => 4,
            'name' => 'Tere Liye',
            'photo' => 'tere_liye.jpg',
            'bio' => 'Penulis novel populer Indonesia dengan banyak karya.',
        ],
        [
            'id' => 5,
            'name' => 'Pramoedya Ananta Toer',
            'photo' => 'pramoedya.jpg',
            'bio' => 'Sastrawan besar Indonesia, penulis Tetralogi Buru.',
        ],
        [
            'id' => 6,
            'name' => 'Habiburrahman El Shirazy',
            'photo' => 'kang_abik.jpg',
            'bio' => 'Penulis Ayat-Ayat Cinta.',
        ],
        [
            'id' => 7,
            'name' => 'Asma Nadia',
            'photo' => 'asma_nadia.jpg',
            'bio' => 'Penulis produktif dengan tema keluarga dan religi.',
        ],
        [
            'id' => 8,
            'name' => 'Fiersa Besari',
            'photo' => 'fiersa_besari.jpg',
            'bio' => 'Penulis dan musisi dengan karya puitis.',
        ],
        [
            'id' => 9,
            'name' => 'Boy Candra',
            'photo' => 'boy_candra.jpg',
            'bio' => 'Penulis muda dengan gaya romantis.',
        ],
        [
            'id' => 10,
            'name' => 'Ika Natassa',
            'photo' => 'ika_natassa.jpg',
            'bio' => 'Penulis novel metropop populer.',
        ],
    ];

    public function getAuthors(): array {
        return $this->authors;
    }
}

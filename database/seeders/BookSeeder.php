<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // DB::table('books')->insert([
        //     [
        //         'title' => 'Cinta Brontosaurus',
        //         'price' => 79000.0,
        //         'stock' => 45,
        //         'description' => 'Komedi romantis tentang seorang penulis yang tidak percaya cinta sejati hingga bertemu seseorang yang mengubah hidupnya.',
        //         'cover_photos' => 'cinta_brontosaurus.jpg',
        //         'genre_id' => 3,
        //         'author_id' => 1,
        //     ],
        //     [
        //         'title' => 'Laskar Pelangi',
        //         'price' => 95000.0,
        //         'stock' => 97,
        //         'description' => 'Kisah inspiratif tentang sepuluh anak dari keluarga miskin di Belitung yang berjuang untuk mendapatkan pendidikan.',
        //         'cover_photos' => 'laskar_pelangi.jpg',
        //         'genre_id' => 6,
        //         'author_id' => 2,
        //     ],
        //     [
        //         'title' => 'Sang Pemimpi',
        //         'price' => 89000.0,
        //         'stock' => 75,
        //         'description' => 'Kisah dua sahabat di Belitung yang bermimpi besar untuk mengubah nasib mereka dan meraih pendidikan di luar negeri.',
        //         'cover_photos' => 'sang_pemimpi.jpg',
        //         'genre_id' => 6,
        //         'author_id' => 2,
        //     ],
        //     [
        //         'title' => 'Supernova: Ksatria, Puteri, dan Bintang Jatuh',
        //         'price' => 110000.0,
        //         'stock' => 60,
        //         'description' => 'Novel yang memadukan sains, filsafat, dan kisah cinta dalam alur cerita yang kompleks dan penuh makna.',
        //         'cover_photos' => 'supernova_1.jpg',
        //         'genre_id' => 8,
        //         'author_id' => 3,
        //     ],
        //     [
        //         'title' => 'Pergi',
        //         'price' => 99000.0,
        //         'stock' => 55,
        //         'description' => 'Kisah petualangan dan pencarian jati diri seorang pemuda yang melarikan diri dari kehidupannya menuju ke berbagai penjuru dunia.',
        //         'cover_photos' => 'pergi.jpg',
        //         'genre_id' => 1,
        //         'author_id' => 4,
        //     ],
        //     [
        //         'title' => 'Bumi',
        //         'price' => 105000.0,
        //         'stock' => 80,
        //         'description' => 'Petualangan epik seorang anak bernama Raib yang memiliki kemampuan menghilang dan menemukan dunia lain yang menakjubkan.',
        //         'cover_photos' => 'bumi.jpg',
        //         'genre_id' => 9,
        //         'author_id' => 4,
        //     ],
        //     [
        //         'title' => 'Bumi Manusia',
        //         'price' => 120000.0,
        //         'stock' => 40,
        //         'description' => 'Novel sejarah tentang perjuangan Minke, seorang pribumi terpelajar di era kolonial Belanda yang jatuh cinta pada Annelies.',
        //         'cover_photos' => 'bumi_manusia.jpg',
        //         'genre_id' => 6,
        //         'author_id' => 5,
        //     ],
        //     [
        //         'title' => 'Ayat-Ayat Cinta',
        //         'price' => 95000.0,
        //         'stock' => 70,
        //         'description' => 'Kisah cinta yang menyentuh hati antara Fahri, mahasiswa Indonesia di Mesir, dengan wanita-wanita yang hadir dalam hidupnya.',
        //         'cover_photos' => 'ayat_ayat_cinta.jpg',
        //         'genre_id' => 3,
        //         'author_id' => 6,
        //     ],
        //     [
        //         'title' => 'Assalamualaikum Beijing',
        //         'price' => 88000.0,
        //         'stock' => 50,
        //         'description' => 'Kisah cinta yang penuh liku antara seorang wanita Indonesia dan pria China yang dipertemukan di kota Beijing.',
        //         'cover_photos' => 'assalamualaikum_beijing.jpg',
        //         'genre_id' => 3,
        //         'author_id' => 7,
        //     ],
        //     [
        //         'title' => 'Garis Waktu',
        //         'price' => 79000.0,
        //         'stock' => 65,
        //         'description' => 'Kumpulan puisi dan prosa tentang perjalanan seseorang melewati luka, kehilangan, dan akhirnya menemukan kedamaian.',
        //         'cover_photos' => 'garis_waktu.jpg',
        //         'genre_id' => 6,
        //         'author_id' => 8,
        //     ],
        //     [
        //         'title' => 'Sebuah Usaha Melupakan',
        //         'price' => 75000.0,
        //         'stock' => 60,
        //         'description' => 'Kumpulan puisi dan cerita pendek tentang cinta, kehilangan, dan proses seseorang bangkit dari patah hati.',
        //         'cover_photos' => 'sebuah_usaha_melupakan.jpg',
        //         'genre_id' => 3,
        //         'author_id' => 9,
        //     ],
        //     [
        //         'title' => 'Critical Eleven',
        //         'price' => 98000.0,
        //         'stock' => 55,
        //         'description' => 'Kisah cinta antara Ale dan Anya yang dimulai dalam sebelas menit kritis di sebuah penerbangan dan terus berlanjut penuh liku.',
        //         'cover_photos' => 'critical_eleven.jpg',
        //         'genre_id' => 3,
        //         'author_id' => 10,
        //     ],
        //     [
        //         'title' => 'And Then There Were None',
        //         'price' => 115000.0,
        //         'stock' => 45,
        //         'description' => 'Sepuluh orang asing terjebak di sebuah pulau terpencil dan mulai terbunuh satu per satu oleh pembunuh misterius.',
        //         'cover_photos' => 'and_then_there_were_none.jpg',
        //         'genre_id' => 10,
        //         'author_id' => 12,
        //     ],
        //     [
        //         'title' => 'Harry Potter and the Philosopher Stone',
        //         'price' => 130000.0,
        //         'stock' => 90,
        //         'description' => 'Kisah seorang anak yatim piatu bernama Harry Potter yang menemukan dirinya adalah seorang penyihir dan memulai petualangan di Hogwarts.',
        //         'cover_photos' => 'harry_potter_1.jpg',
        //         'genre_id' => 9,
        //         'author_id' => 13,
        //     ],
        // ]);
    }
}

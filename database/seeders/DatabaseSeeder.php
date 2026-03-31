<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password')
            ]
        );

        // Seed categories/genres
        $kategoris = [
            'Romance',
            'Action',
            'Mystery',
            'Fantasy',
            'Science Fiction',
            'Biography',
            'History',
            'Education',
            'Horror',
            'Comedy',
            'Drama',
            'Adventure'
        ];

        foreach ($kategoris as $kategori) {
            Kategori::firstOrCreate(['nama' => $kategori]);
        }

        // Seed sample books
        $books = [
            [
                'judul' => 'The Midnight Library',
                'penulis' => 'Matt Haig',
                'kategori' => 'Fantasy',
                'deskripsi' => 'Between life and death there is a library, and within that library, the shelves go on forever. Every book provides a chance to try another life you could have lived.',
                'penerbit' => 'Canongate Books',
                'tahun_terbit' => 2020,
                'isbn' => '978-1786892737',
                'jumlah_halaman' => 304,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'kategori' => 'Education',
                'deskripsi' => 'No matter your goals, Atomic Habits offers a proven framework for improving every day. James Clear reveals practical strategies that will teach you exactly how to form good habits.',
                'penerbit' => 'Avery',
                'tahun_terbit' => 2018,
                'isbn' => '978-0735211292',
                'jumlah_halaman' => 320,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'The Silent Patient',
                'penulis' => 'Alex Michaelides',
                'kategori' => 'Mystery',
                'deskripsi' => 'Alicia Berenson\'s life is seemingly perfect. A famous painter married to an in-demand fashion photographer, she lives in a grand house. One evening her husband returns home late, and Alicia shoots him five times in the face, and then never speaks another word.',
                'penerbit' => 'Celadon Books',
                'tahun_terbit' => 2019,
                'isbn' => '978-1250301697',
                'jumlah_halaman' => 336,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'Project Hail Mary',
                'penulis' => 'Andy Weir',
                'kategori' => 'Science Fiction',
                'deskripsi' => 'Ryland Grace is the sole survivor on a desperate, last-chance mission—and if he fails, humanity and the earth itself will perish. A spectacular and emotionally resonant novel.',
                'penerbit' => 'Ballantine Books',
                'tahun_terbit' => 2021,
                'isbn' => '978-0593135204',
                'jumlah_halaman' => 496,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'It Ends with Us',
                'penulis' => 'Colleen Hoover',
                'kategori' => 'Romance',
                'deskripsi' => 'A brave and heartbreaking novel that digs its claws into you and doesn\'t let go, long after you\'ve finished it.',
                'penerbit' => 'Atria Books',
                'tahun_terbit' => 2016,
                'isbn' => '978-1501110368',
                'jumlah_halaman' => 384,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'The Seven Husbands of Evelyn Hugo',
                'penulis' => 'Taylor Jenkins Reid',
                'kategori' => 'Drama',
                'deskripsi' => 'Aging and reclusive Hollywood movie icon Evelyn Hugo is finally ready to tell the truth about her glamorous and scandalous life.',
                'penerbit' => 'Atria Books',
                'tahun_terbit' => 2017,
                'isbn' => '978-1501139239',
                'jumlah_halaman' => 400,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'Dune',
                'penulis' => 'Frank Herbert',
                'kategori' => 'Science Fiction',
                'deskripsi' => 'Set on the desert planet Arrakis, Dune is the story of the boy Paul Atreides, heir to a noble family tasked with ruling an inhospitable world.',
                'penerbit' => 'Chilton Books',
                'tahun_terbit' => 1965,
                'isbn' => '978-0441172719',
                'jumlah_halaman' => 688,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'The Hobbit',
                'penulis' => 'J.R.R. Tolkien',
                'kategori' => 'Fantasy',
                'deskripsi' => 'Bilbo Baggins is a hobbit who enjoys a comfortable, unambitious life. But his contentment is disturbed when the wizard Gandalf and a company of dwarves arrive on his doorstep.',
                'penerbit' => 'George Allen & Unwin',
                'tahun_terbit' => 1937,
                'isbn' => '978-0547928227',
                'jumlah_halaman' => 310,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'Educated',
                'penulis' => 'Tara Westover',
                'kategori' => 'Biography',
                'deskripsi' => 'An unforgettable memoir about a young girl who, kept out of school, leaves her survivalist family and goes on to earn a PhD from Cambridge University.',
                'penerbit' => 'Random House',
                'tahun_terbit' => 2018,
                'isbn' => '978-0399590504',
                'jumlah_halaman' => 334,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'The Da Vinci Code',
                'penulis' => 'Dan Brown',
                'kategori' => 'Mystery',
                'deskripsi' => 'While in Paris, Harvard symbologist Robert Langdon is awakened by a phone call in the dead of the night. The elderly curator of the Louvre has been murdered.',
                'penerbit' => 'Doubleday',
                'tahun_terbit' => 2003,
                'isbn' => '978-0385504201',
                'jumlah_halaman' => 454,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'Harry Potter and the Sorcerer\'s Stone',
                'penulis' => 'J.K. Rowling',
                'kategori' => 'Fantasy',
                'deskripsi' => 'Harry Potter has never been the star of a Quidditch team, scoring points while riding a broom far above the ground. He knows no spells, has never helped to hatch a dragon, and has never worn a cloak of invisibility.',
                'penerbit' => 'Scholastic',
                'tahun_terbit' => 1997,
                'isbn' => '978-0439708180',
                'jumlah_halaman' => 309,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'The Hunger Games',
                'penulis' => 'Suzanne Collins',
                'kategori' => 'Action',
                'deskripsi' => 'In the ruins of a place once known as North America lies the nation of Panem, a shining Capitol surrounded by twelve outlying districts.',
                'penerbit' => 'Scholastic Press',
                'tahun_terbit' => 2008,
                'isbn' => '978-0439023481',
                'jumlah_halaman' => 374,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'To Kill a Mockingbird',
                'penulis' => 'Harper Lee',
                'kategori' => 'Drama',
                'deskripsi' => 'The unforgettable novel of a childhood in a sleepy Southern town and the crisis of conscience that rocked it.',
                'penerbit' => 'J.B. Lippincott & Co.',
                'tahun_terbit' => 1960,
                'isbn' => '978-0061120084',
                'jumlah_halaman' => 324,
                'bahasa' => 'English',
            ],
            [
                'judul' => '1984',
                'penulis' => 'George Orwell',
                'kategori' => 'Science Fiction',
                'deskripsi' => 'Among the seminal texts of the 20th century, Nineteen Eighty-Four is a rare work that grows more haunting as its futuristic purgatory becomes more real.',
                'penerbit' => 'Secker & Warburg',
                'tahun_terbit' => 1949,
                'isbn' => '978-0451524935',
                'jumlah_halaman' => 328,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'The Alchemist',
                'penulis' => 'Paulo Coelho',
                'kategori' => 'Adventure',
                'deskripsi' => 'Paulo Coelho\'s masterpiece tells the mystical story of Santiago, an Andalusian shepherd boy who yearns to travel in search of a worldly treasure.',
                'penerbit' => 'HarperOne',
                'tahun_terbit' => 1988,
                'isbn' => '978-0062315007',
                'jumlah_halaman' => 208,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'Sapiens',
                'penulis' => 'Yuval Noah Harari',
                'kategori' => 'History',
                'deskripsi' => 'From a renowned historian comes a groundbreaking narrative of humanity\'s creation and evolution that explores the ways in which biology and history have defined us.',
                'penerbit' => 'Harper',
                'tahun_terbit' => 2011,
                'isbn' => '978-0062316097',
                'jumlah_halaman' => 443,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'The Shining',
                'penulis' => 'Stephen King',
                'kategori' => 'Horror',
                'deskripsi' => 'Jack Torrance\'s new job at the Overlook Hotel is the perfect chance for a fresh start. As the off-season caretaker, he\'ll have plenty of time to spend reconnecting with his family.',
                'penerbit' => 'Doubleday',
                'tahun_terbit' => 1977,
                'isbn' => '978-0307743657',
                'jumlah_halaman' => 447,
                'bahasa' => 'English',
            ],
            [
                'judul' => 'Good Omens',
                'penulis' => 'Neil Gaiman & Terry Pratchett',
                'kategori' => 'Comedy',
                'deskripsi' => 'According to The Nice and Accurate Prophecies of Agnes Nutter, Witch, the world will end on a Saturday. Next Saturday, in fact. Just before dinner.',
                'penerbit' => 'William Morrow',
                'tahun_terbit' => 1990,
                'isbn' => '978-0060853983',
                'jumlah_halaman' => 432,
                'bahasa' => 'English',
            ],
        ];

        foreach ($books as $bookData) {
            $kategori = Kategori::where('nama', $bookData['kategori'])->first();
            
            if ($kategori) {
                \App\Models\Book::firstOrCreate(
                    ['judul' => $bookData['judul']],
                    [
                        'penulis' => $bookData['penulis'],
                        'kategori_id' => $kategori->id,
                        'deskripsi' => $bookData['deskripsi'] ?? null,
                        'penerbit' => $bookData['penerbit'] ?? null,
                        'tahun_terbit' => $bookData['tahun_terbit'] ?? null,
                        'isbn' => $bookData['isbn'] ?? null,
                        'jumlah_halaman' => $bookData['jumlah_halaman'] ?? null,
                        'bahasa' => $bookData['bahasa'] ?? 'Indonesia',
                        'stok' => rand(3, 10),
                    ]
                );
            }
        }
    }
}

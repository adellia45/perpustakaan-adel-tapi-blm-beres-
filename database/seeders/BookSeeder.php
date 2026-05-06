<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'isbn' => '978-979-1227-01-2', 'penerbit' => 'Bentang Pustaka', 'tahun' => 2005, 'kategori' => 'Novel', 'stok' => 5, 'sinopsis' => 'Novel yang mengisahkan perjuangan 10 anak dari Belitung untuk mendapatkan pendidikan yang layak di sekolah yang hampir rubuh.'],
            ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'isbn' => '978-979-9731-28-0', 'penerbit' => 'Hasta Mitra', 'tahun' => 1980, 'kategori' => 'Novel', 'stok' => 3, 'sinopsis' => 'Karya pertama dari Tetralogi Buru yang mengisahkan kehidupan Minke di era kolonial Belanda.'],
            ['judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'isbn' => '978-602-291-545-1', 'penerbit' => 'Penerbit Buku Kompas', 'tahun' => 2018, 'kategori' => 'Pengembangan Diri', 'stok' => 4, 'sinopsis' => 'Buku yang mengajarkan filsafat Stoisisme dalam kehidupan modern dengan bahasa yang ringan dan relevan.'],
            ['judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 'penulis' => 'Yuval Noah Harari', 'isbn' => '978-0-06-231609-7', 'penerbit' => 'Harper', 'tahun' => 2015, 'kategori' => 'Sejarah', 'stok' => 2, 'sinopsis' => 'Eksplorasi bagaimana Homo sapiens menjadi spesies dominan di Bumi melalui revolusi kognitif, pertanian, dan sains.'],
            ['judul' => 'Clean Code', 'penulis' => 'Robert C. Martin', 'isbn' => '978-0-13-235088-4', 'penerbit' => 'Prentice Hall', 'tahun' => 2008, 'kategori' => 'Teknik', 'stok' => 3, 'sinopsis' => 'Panduan praktis menulis kode yang bersih, mudah dibaca, dan mudah dipelihara bagi para software developer.'],
            ['judul' => 'Pulang', 'penulis' => 'Tere Liye', 'isbn' => '978-602-291-355-6', 'penerbit' => 'Republika', 'tahun' => 2015, 'kategori' => 'Novel', 'stok' => 6, 'sinopsis' => 'Novel tentang perjalanan seorang anak mencari jati diri dan kembali ke rumah dengan segala rahasia keluarga.'],
            ['judul' => 'Atomic Habits', 'penulis' => 'James Clear', 'isbn' => '978-0-7352-1174-1', 'penerbit' => 'Avery', 'tahun' => 2018, 'kategori' => 'Pengembangan Diri', 'stok' => 4, 'sinopsis' => 'Cara mudah dan terbukti untuk membangun kebiasaan baik dan menghilangkan kebiasaan buruk.'],
            ['judul' => 'Dilan 1990', 'penulis' => 'Pidi Baiq', 'isbn' => '978-602-7870-52-4', 'penerbit' => 'Pastel Books', 'tahun' => 2014, 'kategori' => 'Novel', 'stok' => 7, 'sinopsis' => 'Kisah cinta remaja antara Dilan dan Milea di Bandung tahun 1990 yang penuh kehangatan dan humor.'],
            ['judul' => 'Ensiklopedia Teknologi Informasi', 'penulis' => 'Tim Penulis Informatika', 'isbn' => '978-979-456-123-4', 'penerbit' => 'Penerbit Andi', 'tahun' => 2020, 'kategori' => 'Teknik', 'stok' => 2, 'sinopsis' => 'Referensi lengkap tentang teknologi informasi mulai dari hardware, software, jaringan, hingga keamanan siber.'],
            ['judul' => 'Sejarah Indonesia Modern 1200-2008', 'penulis' => 'M.C. Ricklefs', 'isbn' => '978-979-9023-45-6', 'penerbit' => 'Serambi Ilmu Semesta', 'tahun' => 2008, 'kategori' => 'Sejarah', 'stok' => 3, 'sinopsis' => 'Buku sejarah komprehensif Indonesia dari masa kerajaan hingga era reformasi yang menjadi referensi utama.'],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\Schema;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Question::truncate();
        Quiz::truncate();
        Schema::enableForeignKeyConstraints();

        $quiz = Quiz::create([
            'title' => 'Kuis Sejarah & Budaya Nusantara',
            'description' => 'Uji pengetahuanmu!',
        ]);

        $questions = [
            // --- SOAL TEKS BIASA ---
            ['q' => 'Kerajaan Majapahit dikenal sebagai kerajaan terbesar di Nusantara pada masa...?', 'a' => 'Hindu-Buddha', 'b' => 'Islam', 'c' => 'Kolonial', 'd' => 'Modern', 'ans' => 'a'],
            ['q' => 'Siapa nama Mahapatih yang terkenal dengan Sumpah Palapa?', 'a' => 'Hayam Wuruk', 'b' => 'Gajah Mada', 'c' => 'Raden Wijaya', 'd' => 'Ken Arok', 'ans' => 'b'],
            ['q' => 'Pahlawan wanita yang memperjuangkan emansipasi dan pendidikan bagi perempuan adalah...?', 'a' => 'Cut Nyak Dhien', 'b' => 'R.A. Kartini', 'c' => 'Dewi Sartika', 'd' => 'Martha Christina Tiahahu', 'ans' => 'b'],
            ['q' => 'Makanan tradisional khas Sumatera Barat yang dimasak dengan rempah dan santan hingga kering adalah...?', 'a' => 'Gudeg', 'b' => 'Soto Betawi', 'c' => 'Rendang', 'd' => 'Rawon', 'ans' => 'c'],
            ['q' => 'Candi Borobudur merupakan peninggalan dari kerajaan bercorak...?', 'a' => 'Hindu', 'b' => 'Buddha', 'c' => 'Islam', 'd' => 'Animisme', 'ans' => 'b'],
            ['q' => 'Senjata tradisional khas dari daerah Aceh yang sangat legendaris adalah...?', 'a' => 'Keris', 'b' => 'Rencong', 'c' => 'Mandau', 'd' => 'Kujang', 'ans' => 'b'],
            ['q' => 'Rumah adat "Honai" merupakan rumah adat dari provinsi...?', 'a' => 'Sumatera Utara', 'b' => 'Papua', 'c' => 'Nusa Tenggara Timur', 'd' => 'Sulawesi Selatan', 'ans' => 'b'],
            ['q' => 'Peristiwa proklamasi kemerdekaan Indonesia terjadi pada tanggal...?', 'a' => '17 Agustus 1945', 'b' => '28 Oktober 1928', 'c' => '1 Juni 1945', 'd' => '10 November 1945', 'ans' => 'a'],
            ['q' => 'Peninggalan sejarah berupa prasasti Yupa berasal dari kerajaan...?', 'a' => 'Kutai', 'b' => 'Majapahit', 'c' => 'Sriwijaya', 'd' => 'Singasari', 'ans' => 'a'],
            ['q' => 'Danau Toba yang menjadi ikon Sumatera Utara terbentuk akibat letusan gunung...?', 'a' => 'Gunung Krakatau', 'b' => 'Gunung Tambora', 'c' => 'Gunung Toba', 'd' => 'Gunung Merapi', 'ans' => 'c'],
            ['q' => 'Alat musik tradisional Angklung berasal dari daerah...?', 'a' => 'Jawa Barat', 'b' => 'Jawa Timur', 'c' => 'Bali', 'd' => 'Madura', 'ans' => 'a'],
            ['q' => 'Lagu daerah "Ampar-Ampar Pisang" berasal dari provinsi...?', 'a' => 'Kalimantan Selatan', 'b' => 'Kalimantan Barat', 'c' => 'Kalimantan Tengah', 'd' => 'Kalimantan Timur', 'ans' => 'a'],
            ['q' => 'Upacara adat "Ngaben" yang merupakan kremasi jenazah berasal dari daerah...?', 'a' => 'Bali', 'b' => 'Jawa Tengah', 'c' => 'Nusa Tenggara Barat', 'd' => 'Sulawesi Selatan', 'ans' => 'a'],
            ['q' => 'Pakaian adat "Ulos" merupakan pakaian adat suku...?', 'a' => 'Batak', 'b' => 'Minang', 'c' => 'Dayak', 'd' => 'Bugis', 'ans' => 'a'],
            ['q' => 'Pahlawan yang memimpin perang gerilya di Jawa dan dikenal dengan taktik "Perang Semesta" adalah...?', 'a' => 'Jenderal Sudirman', 'b' => 'Pangeran Diponegoro', 'c' => 'Pattimura', 'd' => 'Bung Tomo', 'ans' => 'a'],
            ['q' => 'Tempat bersejarah "Kota Tua" yang dahulu bernama Batavia terletak di provinsi...?', 'a' => 'DKI Jakarta', 'b' => 'Jawa Barat', 'c' => 'Banten', 'd' => 'Jawa Tengah', 'ans' => 'a'],
            ['q' => 'Tari Piring merupakan tarian tradisional yang berasal dari daerah...?', 'a' => 'Sumatera Barat', 'b' => 'Riau', 'c' => 'Jambi', 'd' => 'Bengkulu', 'ans' => 'a'],
            ['q' => 'Peninggalan sejarah "Candi Prambanan" merupakan candi bercorak...?', 'a' => 'Hindu', 'b' => 'Buddha', 'c' => 'Islam', 'd' => 'Kristen', 'ans' => 'a'],
            
            // --- SOAL BERGAMBAR (MENGGUNAKAN FOLDER LOKAL) ---
            // Pastikan file 'tari-kecak.jpg' ada di public/images/cultures/
            ['q' => 'Tarian pada gambar di atas merupakan Tari Kecak yang berasal dari daerah...?', 'img' => 'cultures/tari-kecak.jpg', 'a' => 'Aceh', 'b' => 'Bali', 'c' => 'Jawa Barat', 'd' => 'Sumatera Utara', 'ans' => 'b'],
            
            // Pastikan file 'kebaya.jpg' ada di public/images/cultures/
            ['q' => 'Pakaian adat perempuan pada gambar di atas dikenal dengan nama...?', 'img' => 'cultures/kebaya.jpg', 'a' => 'Ulos', 'b' => 'Kebaya', 'c' => 'Baju Bodo', 'd' => 'Baju Kurung', 'ans' => 'b'],
            
            // Pastikan file 'rendang.jpg' ada di public/images/cultures/
            ['q' => 'Makanan pada gambar di atas adalah makanan khas Padang yang bernama...?', 'img' => 'cultures/rendang.jpg', 'a' => 'Soto', 'b' => 'Gudeg', 'c' => 'Rendang', 'd' => 'Rawon', 'ans' => 'c'],
            
            // Pastikan file 'rumah-gadang.jpg' ada di public/images/cultures/
            ['q' => 'Rumah adat pada gambar di atas merupakan Rumah Gadang dari provinsi...?', 'img' => 'cultures/rumah-gadang.jpg', 'a' => 'Sumatera Barat', 'b' => 'Jawa Barat', 'c' => 'Sulawesi Selatan', 'd' => 'Papua', 'ans' => 'a'],
            
            // Pastikan file 'tari-saman.jpg' ada di public/images/cultures/
            ['q' => 'Tarian pada gambar di atas adalah Tari Saman yang berasal dari daerah...?', 'img' => 'cultures/tari-saman.jpg', 'a' => 'Aceh', 'b' => 'Bali', 'c' => 'Jawa Tengah', 'd' => 'Kalimantan Timur', 'ans' => 'a'],
        ];

        foreach ($questions as $q) {
            Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $q['q'],
                'image_url' => $q['img'] ?? null, // Akan menyimpan string path lokal
                'option_a' => $q['a'], 'option_b' => $q['b'], 'option_c' => $q['c'], 'option_d' => $q['d'],
                'correct_answer' => $q['ans'],
            ]);
        }
    }
}
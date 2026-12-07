<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Era;
use App\Models\Event;

class EraSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Zaman Prasejarah
        $prasejarah = Era::create(['name' => 'Zaman Prasejarah', 'start_year' => -2500000, 'end_year' => -3000, 'description' => 'Era sebelum dikenalnya tulisan, manusia hidup secara nomaden.']);
        $events1 = [
            ['title' => 'Pithecantropus Erectus', 'year' => -1000000, 'desc' => 'Pithecantropus Erectus merupakan fosil manusia purba tertua yang ditemukan di lembah Bengawan Solo. Penemuan ini menjadi bukti penting bahwa Indonesia pernah dihuni oleh manusia purba pada zaman Pleistosen. Mereka hidup dengan cara berburu binatang dan mengumpulkan makanan dari alam sekitar (food gathering).'],
            ['title' => 'Zaman Paleolitikum', 'year' => -500000, 'desc' => 'Zaman Batu Tua ini ditandai dengan penggunaan alat-alat dari batu yang masih kasar. Manusia pada masa ini hidup secara nomaden, berpindah dari satu tempat ke tempat lain mengikuti sumber air dan hewan buruan. Kebudayaan ini banyak ditemukan di daerah Pacitan, Jawa Timur, dan Ngandong.'],
            ['title' => 'Zaman Mesolitikum', 'year' => -10000, 'desc' => 'Pada Zaman Batu Madya ini, manusia mulai mengenal cara bercocok tanam sederhana dan tinggal di gua-gua (abris sous roche). Mereka juga mulai menangkap ikan dan membuat kerajinan dari tulang. Sisa-sisa kebudayaan ini banyak ditemukan di gua-gua di Sulawesi dan Jawa Timur.'],
            ['title' => 'Zaman Neolitikum', 'year' => -3000, 'desc' => 'Zaman Batu Muda merupakan titik balik besar dalam sejarah manusia karena mereka mulai bercocok tanam dan menetap secara permanen. Alat-alat batu sudah diasah dengan halus, dan masyarakat mulai mengenal sistem kepemimpinan primitif. Kebudayaan ini sering disebut sebagai kebudayaan bercocok tanam.'],
            ['title' => 'Zaman Megalitikum', 'year' => -2500, 'desc' => 'Megalitikum atau Zaman Batu Besar ditandai dengan munculnya bangunan-bangunan besar dari batu untuk keperluan ritual pemujaan roh nenek moyang. Beberapa bangunan yang menonjol antara lain dolmen, menhir, sarkofagus, dan punden berundak. Sisa-sisa peninggalannya masih bisa dilihat hingga saat ini.'],
            ['title' => 'Zaman Perunggu', 'year' => -1500, 'desc' => 'Memasuki Zaman Perunggu, manusia mulai mengenal teknologi peleburan logam. Mereka membuat alat dan senjata dari perunggu seperti kapak corong, nekara, dan moko. Kemampuan ini menandakan kemajuan pesat dalam peradaban manusia pada masa itu.'],
            ['title' => 'Zaman Besi', 'year' => -500, 'desc' => 'Zaman Besi menjadi akhir dari masa prasejarah karena manusia sudah sangat mahir mengolah logam besi yang jauh lebih keras. Alat-alat besi digunakan untuk membuka lahan pertanian, senjata perang, dan perkakas rumah tangga. Hal ini mendorong munculnya kerajaan-kerajaan awal.'],
        ];

        // 2. Zaman Hindu-Buddha
        $hindubuddha = Era::create(['name' => 'Zaman Hindu-Buddha', 'start_year' => 400, 'end_year' => 1500, 'description' => 'Era kejayaan kerajaan-kerajaan bercorak Hindu dan Buddha di Nusantara.']);
        $events2 = [
            ['title' => 'Kerajaan Kutai', 'year' => 400, 'desc' => 'Kerajaan Kutai di Kalimantan Timur dianggap sebagai kerajaan Hindu tertua di Indonesia. Bukti keberadaannya tertulis pada Prasasti Yupa yang menggunakan huruf Pallawa dan bahasa Sanskerta. Kerajaan ini dipimpin oleh Raja Mulawarman yang terkenal sangat dermawan kepada kaum Brahmana.'],
            ['title' => 'Kerajaan Tarumanegara', 'year' => 450, 'desc' => 'Tarumanegara terletak di Jawa Barat dan dipimpin oleh Raja Purnawarman. Raja ini sangat memperhatikan kesejahteraan rakyatnya, terbukti dengan pembangunan saluran irigasi sungai Gomati untuk mencegah banjir dan membantu pertanian. Peninggalannya dapat dilihat pada Prasasti Ciaruteun.'],
            ['title' => 'Kerajaan Sriwijaya', 'year' => 683, 'desc' => 'Sriwijaya merupakan kerajaan maritim Buddha terbesar yang berpusat di Palembang, Sumatera Selatan. Kekuatannya terletak pada armada laut yang tangguh, sehingga menguasai jalur perdagangan rempah dan menjadi pusat pendidikan agama Buddha di Asia Tenggara.'],
            ['title' => 'Candi Borobudur', 'year' => 800, 'desc' => 'Candi Borobudur dibangun oleh Dinasti Syailendra dari Kerajaan Mataram Kuno. Candi ini merupakan monumen Buddha terbesar di dunia dan menjadi mahakarya arsitektur yang luar biasa. Relief di dindingnya menggambarkan ajaran Buddha dan kisah kehidupan masyarakat Jawa pada masa itu.'],
            ['title' => 'Kerajaan Singasari', 'year' => 1222, 'desc' => 'Kerajaan Singasari didirikan oleh Ken Arok setelah merebut kekuasaan dari Tunggul Ametung. Kerajaan ini mencapai puncak kejayaan pada masa Raja Kertanegara yang bercita-cita menyatukan seluruh Nusantara melalui Ekspedisi Pamalayu. Singasari menjadi cikal bakal berdirinya Majapahit.'],
            ['title' => 'Kerajaan Majapahit', 'year' => 1293, 'desc' => 'Majapahit didirikan oleh Raden Wijaya setelah berhasil mengusir pasukan Mongol. Puncak kejayaannya terjadi pada masa pemerintahan Hayam Wuruk dengan Mahapatih Gajah Mada. Sumpah Palapa Gajah Mada menjadi simbol persatuan Nusantara yang berhasil menyatukan hampir seluruh wilayah Indonesia saat ini.'],
            ['title' => 'Runtuhnya Majapahit', 'year' => 1527, 'desc' => 'Setelah Hayam Wuruk dan Gajah Mada wafat, Majapahit perlahan mengalami kemunduran akibat perang saudara (Perang Paregreg). Kerajaan ini akhirnya runtuh pada tahun 1527 setelah diserang oleh pasukan Kesultanan Demak yang dipimpin oleh Sultan Trenggana.'],
        ];

        // 3. Zaman Islam
        $islam = Era::create(['name' => 'Zaman Islam', 'start_year' => 1300, 'end_year' => 1900, 'description' => 'Penyebaran agama Islam melalui jalur perdagangan dan berdirinya kesultanan.']);
        $events3 = [
            ['title' => 'Kerajaan Samudera Pasai', 'year' => 1267, 'desc' => 'Samudera Pasai di Aceh adalah kerajaan Islam pertama di Indonesia. Didirikan oleh Marah Silu yang bergelar Sultan Malik as-Saleh. Letaknya yang strategis di jalur pelayaran internasional menjadikannya pusat perdagangan dan penyebaran Islam yang sangat ramai pada abad ke-13 hingga ke-15.'],
            ['title' => 'Kesultanan Demak', 'year' => 1475, 'desc' => 'Demak merupakan kerajaan Islam pertama di Pulau Jawa yang didirikan oleh Raden Patah. Kesultanan ini berperan besar dalam menyebarkan Islam di Jawa dan menjadi pelindung bagi Wali Songo. Salah satu pencapaian terbesarnya adalah berhasil meruntuhkan Kerajaan Majapahit.'],
            ['title' => 'Kesultanan Aceh Darussalam', 'year' => 1496, 'desc' => 'Aceh Darussalam mencapai puncak kejayaan pada masa Sultan Iskandar Muda. Wilayah kekuasaannya meliputi sebagian besar Sumatera dan Semenanjung Malaya. Aceh dikenal sebagai penghasil lada terbesar dan menjadi pusat kajian ilmu agama Islam yang sangat maju.'],
            ['title' => 'Wali Songo', 'year' => 1500, 'desc' => 'Wali Songo adalah dewan sembilan ulama yang berperan besar dalam penyebaran Islam di Jawa. Mereka menyebarkan agama Islam dengan cara damai melalui pendekatan budaya, seperti wayang, gamelan, dan tembang. Pendekatan ini membuat Islam mudah diterima oleh masyarakat Jawa.'],
            ['title' => 'Kesultanan Mataram Islam', 'year' => 1587, 'desc' => 'Mataram Islam didirikan oleh Sutawijaya dengan gelar Panembahan Senopati. Kerajaan ini berpusat di Kotagede, Yogyakarta. Masa kejayaannya terjadi pada masa Sultan Agung Hanyakrakusuma yang berani menyerang Batavia untuk mengusir penjajah Belanda.'],
            ['title' => 'Masjid Agung Demak', 'year' => 1479, 'desc' => 'Masjid Agung Demak adalah masjid tertua di Jawa dan menjadi saksi bisu penyebaran Islam. Masjid ini dibangun secara gotong royong oleh para Wali Songo. Salah satu keunikannya adalah salah satu tiang utamanya yang terbuat dari tatal kayu (serpihan kayu), karya Sunan Kalijaga.'],
            ['title' => 'Perlawanan Sultan Agung', 'year' => 1628, 'desc' => 'Sultan Agung dari Mataram melancarkan dua serangan besar ke Batavia pada tahun 1628 dan 1629. Tujuannya adalah mengusir VOC dan menghentikan monopoli perdagangan Belanda. Meskipun gagal karena masalah logistik dan wabah penyakit, perlawanan ini menunjukkan kekuatan militer Nusantara.'],
        ];

        // 4. Zaman Kolonial
        $kolonial = Era::create(['name' => 'Zaman Kolonial', 'start_year' => 1602, 'end_year' => 1942, 'description' => 'Masa penjajahan bangsa Eropa, terutama Belanda, di Nusantara.']);
        $events4 = [
            ['title' => 'Berdirinya VOC', 'year' => 1602, 'desc' => 'VOC (Vereenigde Oostindische Compagnie) didirikan oleh Belanda untuk memonopoli perdagangan rempah-rempah. VOC memiliki hak istimewa (octrooi) untuk berperang, membangun benteng, dan mencetak uang. Kekejamannya dalam monopoli membuat rakyat Nusantara sangat menderita.'],
            ['title' => 'Pembangunan Jalan Raya Anyer-Panarukan', 'year' => 1808, 'desc' => 'Gubernur Jenderal Herman Willem Daendels memerintahkan pembangunan jalan sepanjang 1000 km dari Anyer hingga Panarukan. Proyek ini bertujuan untuk mempercepat mobilitas militer, namun dibangun dengan kerja rodi (paksa) yang memakan banyak korban jiwa akibat kelaparan dan kelelahan.'],
            ['title' => 'Perang Diponegoro', 'year' => 1825, 'desc' => 'Perang Jawa (1825-1830) dipimpin oleh Pangeran Diponegoro untuk melawan penjajahan Belanda. Perang ini merupakan perang terbesar yang dihadapi Belanda di Jawa, menggunakan strategi perang gerilya. Belanda akhirnya menggunakan tipu muslihat untuk menangkap Diponegoro di Magelang.'],
            ['title' => 'Sistem Tanam Paksa', 'year' => 1830, 'desc' => 'Sistem Tanam Paksa (Cultuurstelsel) dicetuskan oleh Van den Bosch. Rakyat diwajibkan menanam komoditas ekspor seperti kopi, tebu, dan nila di seperlima tanahnya. Sistem ini membawa kekayaan luar biasa bagi Belanda, tetapi menyebabkan kelaparan dan kemiskinan parah di kalangan rakyat.'],
            ['title' => 'Politik Etis', 'year' => 1901, 'desc' => 'Politik Etis dipelopori oleh Ratu Wilhelmina sebagai balas budi Belanda kepada rakyat Indonesia. Kebijakan ini meliputi bidang irigasi, edukasi, dan emigrasi. Meskipun tujuannya baik, dalam praktiknya kebijakan ini tetap mengeksploitasi dan menguntungkan pihak kolonial.'],
            ['title' => 'Kebangkitan Nasional', 'year' => 1908, 'desc' => 'Kebangkitan Nasional ditandai dengan berdirinya Budi Utomo pada 20 Mei 1908 oleh dr. Sutomo. Organisasi ini bergerak di bidang pendidikan dan menjadi awal munculnya kesadaran nasional. Kaum terpelajar mulai menyadari pentingnya bersatu untuk melawan penjajahan.'],
            ['title' => 'Pendudukan Jepang', 'year' => 1942, 'desc' => 'Jepang masuk ke Indonesia dan berhasil mengusir Belanda pada tahun 1942. Meskipun awalnya disambut baik, pendudukan Jepang ternyata sangat kejam dengan sistem kerja paksa (romusha). Namun, Jepang juga memberikan pelatihan militer (PETA) yang berguna untuk kemerdekaan.'],
        ];

        // 5. Indonesia Modern
        $modern = Era::create(['name' => 'Indonesia Modern', 'start_year' => 1945, 'end_year' => 2024, 'description' => 'Masa kemerdekaan hingga era reformasi dan modernisasi.']);
        $events5 = [
            ['title' => 'Proklamasi Kemerdekaan', 'year' => 1945, 'desc' => 'Proklamasi Kemerdekaan Indonesia dibacakan oleh Soekarno didampingi Mohammad Hatta pada 17 Agustus 1945 di Jalan Pegangsaan Timur No. 56, Jakarta. Peristiwa ini menjadi puncak perjuangan panjang bangsa Indonesia dan menandai lahirnya negara Republik Indonesia yang berdaulat.'],
            ['title' => 'Perang Kemerdekaan', 'year' => 1945, 'desc' => 'Setelah proklamasi, Indonesia harus menghadapi agresi militer Belanda yang ingin kembali menjajah. Terjadi pertempuran besar seperti di Surabaya (10 November 1945), Bandung Lautan Api, dan Palagan Ambarawa. Rakyat bersatu mempertahankan kemerdekaan dengan segala cara.'],
            ['title' => 'Pemilu Pertama', 'year' => 1955, 'desc' => 'Pemilihan Umum pertama di Indonesia diselenggarakan pada tahun 1955. Pemilu ini diikuti oleh banyak partai politik dan dinilai sebagai pemilu paling demokratis dan berhasil di dunia. Tujuannya adalah memilih anggota DPR dan Konstituante.'],
            ['title' => 'Orde Baru', 'year' => 1966, 'desc' => 'Orde Baru di bawah kepemimpinan Presiden Soeharto menggantikan Orde Lama. Fokus utamanya adalah pembangunan ekonomi dan stabilitas politik. Indonesia mengalami kemajuan ekonomi yang pesat (swasembada pangan), namun juga dibayangi dengan pemerintahan yang otoriter.'],
            ['title' => 'Reformasi', 'year' => 1998, 'desc' => 'Reformasi terjadi pada Mei 1998 ditandai dengan mundurnya Soeharto dari kursi kepresidenan. Peristiwa ini dipicu oleh krisis ekonomi dan tuntutan rakyat untuk demokrasi. Era reformasi membuka kebebasan pers, kebebasan berpendapat, dan desentralisasi kekuasaan.'],
            ['title' => 'Era Desentralisasi', 'year' => 2001, 'desc' => 'Era Desentralisasi dimulai pada tahun 2001 dengan diterapkannya otonomi daerah. Pemerintah pusat memberikan sebagian besar kewenangannya kepada pemerintah daerah untuk mengurus wilayahnya sendiri. Hal ini bertujuan mempercepat pembangunan dan pemerataan kesejahteraan.'],
            ['title' => 'Era Digital', 'year' => 2015, 'desc' => 'Memasuki Era Digital, Indonesia mengalami lonjakan penggunaan internet dan telepon pintar. Muncul berbagai startup unicorn yang mengubah gaya hidup masyarakat, seperti transportasi online, e-commerce, dan dompet digital. Transformasi digital ini mendorong pertumbuhan ekonomi yang sangat cepat.'],
        ];

        // Simpan semua event ke database
        $allEvents = [$events1, $events2, $events3, $events4, $events5];
        $allEras = [$prasejarah, $hindubuddha, $islam, $kolonial, $modern];

        foreach ($allEras as $index => $era) {
            foreach ($allEvents[$index] as $event) {
                Event::create([
                    'era_id' => $era->id,
                    'title' => $event['title'],
                    'year' => $event['year'],
                    'description' => $event['desc'],
                ]);
            }
        }
    }
}
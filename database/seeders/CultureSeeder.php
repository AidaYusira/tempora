<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Culture;
use Illuminate\Support\Facades\Schema;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Culture::truncate();
        Schema::enableForeignKeyConstraints();

        $cultures = [
            // ===== 1. PAKAIAN ADAT (5 Data) =====
            [
                'name' => 'Kebaya', 'type' => 'Pakaian Adat', 'region' => 'Jawa',
                'description' => "Kebaya adalah pakaian tradisional perempuan Jawa yang identik dengan keanggunan dan kelembutan. Pakaian ini biasanya terbuat dari bahan kain tipis seperti sutra, brokat, atau katun, dengan potongan yang pas di badan dan dihiasi dengan sulaman atau bordir yang indah. Kebaya sering dipadukan dengan kain batik atau songket sebagai bawahan, serta selendang yang disampirkan di bahu.\n\nDalam sejarahnya, kebaya bukan hanya sekadar pakaian, tetapi juga simbol perjuangan dan identitas perempuan Indonesia. Pada masa penjajahan, kebaya menjadi seragam bagi para istri pejuang dan organisasi perempuan. Kini, kebaya tetap dilestarikan dan sering dikenakan dalam acara-acara resmi, upacara adat, hingga peringatan Hari Kartini.",
                'image_url' => 'kebaya.jpg'
            ],
            [
                'name' => 'Ulos', 'type' => 'Pakaian Adat', 'region' => 'Sumatera Utara',
                'description' => "Ulos adalah kain tenun khas suku Batak yang memiliki nilai sakral dan filosofi mendalam. Kain ini ditenun dengan tangan menggunakan alat tradisional dan benang pilihan. Setiap motif dan warna pada Ulos memiliki makna tersendiri, yang berkaitan dengan kehidupan, kematian, dan hubungan dengan leluhur. Ulos juga dianggap sebagai simbol restu dan kasih sayang.\n\nDalam budaya Batak, Ulos wajib diberikan dalam berbagai upacara adat, seperti pernikahan, kelahiran, dan kematian. Memberikan Ulos kepada seseorang berarti memberikan doa dan perlindungan. Kini, Ulos tidak hanya digunakan sebagai pakaian adat, tetapi juga dikembangkan menjadi produk fashion modern seperti syal, tas, dan aksesoris lainnya.",
                'image_url' => 'ulos.jpg'
            ],
            [
                'name' => 'Baju Bodo', 'type' => 'Pakaian Adat', 'region' => 'Sulawesi Selatan',
                'description' => "Baju Bodo adalah pakaian adat tradisional perempuan Bugis-Makassar di Sulawesi Selatan. Pakaian ini berbentuk persegi panjang tanpa lengan dan biasanya terbuat dari kain sutra atau katun yang berwarna cerah. Warna pada Baju Bodo tidak sembarangan, karena setiap warna melambangkan usia dan status sosial pemakainya, seperti merah untuk anak-anak, dan hijau untuk perempuan dewasa.\n\nBaju Bodo biasanya dipadukan dengan sarung sutra dan perhiasan emas. Seiring dengan perkembangan zaman, Baju Bodo tidak hanya digunakan dalam upacara adat, tetapi juga sering dikenakan pada acara pernikahan dan festival budaya. Keberadaan Baju Bodo menjadi bukti kekayaan budaya dan kearifan lokal suku Bugis-Makassar.",
                'image_url' => 'baju-bodo.jpg'
            ],
            [
                'name' => 'Baju Kurung', 'type' => 'Pakaian Adat', 'region' => 'Riau',
                'description' => "Baju Kurung adalah pakaian adat perempuan Melayu yang sangat populer di berbagai daerah di Indonesia, terutama di Riau. Pakaian ini berbentuk longgar dengan lengan panjang, yang mencerminkan kesopanan dan keanggunan perempuan Melayu. Baju Kurung biasanya dipadukan dengan kain songket dan selendang yang diletakkan di pundak.\n\nSelain sebagai pakaian adat, Baju Kurung juga sering digunakan sebagai pakaian sehari-hari, terutama di daerah-daerah yang kental dengan budaya Melayu. Baju Kurung tidak hanya sekadar busana, tetapi juga menjadi simbol identitas dan jati diri perempuan Melayu yang menjunjung tinggi nilai-nilai agama dan budaya.",
                'image_url' => 'baju-kurung.jpg'
            ],
            [
                'name' => 'Aesan Gede', 'type' => 'Pakaian Adat', 'region' => 'Sumatera Selatan',
                'description' => "Aesan Gede adalah pakaian adat pengantin perempuan Palembang yang melambangkan kejayaan dan kemewahan. Pakaian ini berbentuk seperti baju kurung dengan hiasan brokat dan bordir emas yang sangat detail. Aesan Gede juga dilengkapi dengan mahkota dan perhiasan emas yang berat, yang menjadi simbol status sosial pemakainya.\n\nProsesi pemakaian Aesan Gede biasanya dilakukan dalam upacara pernikahan adat Palembang. Pakaian ini tidak hanya menjadi kebanggaan masyarakat Palembang, tetapi juga menjadi salah satu warisan budaya yang tetap dilestarikan hingga saat ini.",
                'image_url' => 'aesan-gede.jpg'
            ],

            // ===== 2. TARIAN (5 Data) =====
            [
                'name' => 'Tari Saman', 'type' => 'Tarian', 'region' => 'Aceh',
                'description' => "Tari Saman adalah tari tradisional suku Gayo di Aceh yang sudah mendunia. Tarian ini menampilkan gerakan tangan, kepala, dan badan yang sangat dinamis dan kompak. Para penari biasanya mengenakan pakaian adat berwarna hitam dengan hiasan bordir yang indah. Tari Saman tidak menggunakan alat musik, melainkan menggunakan suara dan tepukan tangan penari sebagai pengiringnya.\n\nTari Saman awalnya digunakan sebagai media dakwah untuk menyebarkan agama Islam di Aceh. Kini, Tari Saman sering ditampilkan dalam berbagai acara budaya dan telah diakui oleh UNESCO sebagai Warisan Budaya Takbenda. Keunikan gerakan dan kekompakan para penari membuat Tari Saman selalu memukau penonton.",
                'image_url' => 'tari-saman.jpg'
            ],
            [
                'name' => 'Tari Kecak', 'type' => 'Tarian', 'region' => 'Bali',
                'description' => "Tari Kecak adalah tarian khas Bali yang sangat unik karena tidak menggunakan alat musik sama sekali. Pengiringnya adalah suara puluhan penari pria yang duduk melingkar dan mengucapkan kata 'cak' secara berulang-ulang. Tari Kecak biasanya menceritakan kisah Ramayana, dengan penari utama yang memerankan tokoh Rama, Sita, dan Rahwana.\n\nTari Kecak awalnya merupakan bagian dari ritual Sanghyang, yaitu tradisi mengusir roh jahat. Namun, seiring dengan perkembangan zaman, Tari Kecak diubah menjadi pertunjukan seni yang menarik bagi wisatawan. Pertunjukan Tari Kecak saat matahari terbenam di Pura Uluwatu menjadi salah satu atraksi wisata paling populer di Bali.",
                'image_url' => 'tari-kecak.jpg'
            ],
            [
                'name' => 'Tari Piring', 'type' => 'Tarian', 'region' => 'Sumatera Barat',
                'description' => "Tari Piring adalah tarian tradisional Minangkabau yang menampilkan atraksi memukau dengan piring. Para penari, baik pria maupun wanita, menari sambil memegang dua piring di tangan dan menggerakkannya dengan cepat dan lincah. Tarian ini diiringi oleh musik tradisional seperti talempong dan saluang.\n\nTari Piring awalnya digunakan sebagai ritual untuk menghormati dewa dan memohon hasil panen yang melimpah. Namun, setelah masuknya agama Islam, tarian ini diubah menjadi pertunjukan seni untuk menghibur masyarakat. Tari Piring menjadi simbol kegembiraan dan rasa syukur masyarakat Minangkabau.",
                'image_url' => 'tari-piring.jpg'
            ],
            [
                'name' => 'Tari Jaipong', 'type' => 'Tarian', 'region' => 'Jawa Barat',
                'description' => "Tari Jaipong adalah tarian tradisional Jawa Barat yang diciptakan oleh H. Suanda pada tahun 1970-an. Tarian ini menggabungkan gerakan tari ketuk tilu, bajidor, dan pencak silat, sehingga menghasilkan gerakan yang enerjik dan lincah. Tari Jaipong diiringi oleh musik degung dan kendang yang bertempo cepat.\n\nTari Jaipong awalnya dianggap sebagai tarian yang sensual dan kontroversial. Namun, seiring berjalannya waktu, tarian ini diterima oleh masyarakat dan menjadi salah satu ikon kesenian Jawa Barat. Tari Jaipong sering ditampilkan dalam berbagai acara budaya dan festival, baik di dalam maupun luar negeri.",
                'image_url' => 'tari-jaipong.jpg'
            ],
            [
                'name' => 'Tari Pendet', 'type' => 'Tarian', 'region' => 'Bali',
                'description' => "Tari Pendet adalah tarian tradisional Bali yang awalnya merupakan tarian sakral untuk menyambut para dewa yang turun ke bumi. Tarian ini dibawakan oleh sekelompok perempuan yang membawa bokor berisi bunga dan menaburkannya sebagai simbol penyambutan. Gerakannya lembut dan penuh dengan penghormatan.\n\nSeiring dengan perkembangan zaman, Tari Pendet diubah menjadi tarian penyambutan bagi para tamu kehormatan. Tari Pendet biasanya ditampilkan di awal pertunjukan, sebagai tanda selamat datang dan rasa hormat kepada penonton. Tarian ini menjadi salah satu ikon seni budaya Bali yang paling dikenal.",
                'image_url' => 'tari-pendet.jpg'
            ],

            // ===== 3. MAKANAN (5 Data) =====
            [
                'name' => 'Rendang', 'type' => 'Makanan', 'region' => 'Sumatera Barat',
                'description' => "Rendang adalah makanan khas Minangkabau yang terbuat dari daging sapi yang dimasak dengan bumbu rempah yang kaya. Proses memasak rendang memakan waktu berjam-jam, bahkan hingga berhari-hari, untuk menghasilkan daging yang empuk dan bumbu yang meresap sempurna. Rendang memiliki cita rasa yang pedas, gurih, dan sedikit manis.\n\nRendang bukan hanya sekadar makanan, tetapi juga memiliki makna filosofis bagi masyarakat Minangkabau. Rendang melambangkan musyawarah, kesabaran, dan ketekunan. Rendang juga sering dijadikan sebagai oleh-oleh khas dan telah diakui oleh dunia sebagai salah satu makanan terenak di dunia.",
                'image_url' => 'rendang.jpg'
            ],
            [
                'name' => 'Gudeg', 'type' => 'Makanan', 'region' => 'Yogyakarta',
                'description' => "Gudeg adalah makanan khas Yogyakarta yang terbuat dari nangka muda yang dimasak dengan santan dan gula merah. Proses memasaknya memakan waktu yang lama untuk menghasilkan rasa yang manis dan tekstur yang lembut. Gudeg biasanya disajikan dengan nasi, ayam kampung, telur, dan sambal krecek.\n\nGudeg awalnya merupakan makanan rakyat yang disajikan saat ada acara-acara adat. Namun, kini Gudeg telah menjadi makanan ikonik Yogyakarta yang sangat populer di kalangan wisatawan. Rasa manis dan legit dari Gudeg mencerminkan karakter masyarakat Yogyakarta yang lembut dan ramah.",
                'image_url' => 'gudeg.jpg'
            ],
            [
                'name' => 'Soto Betawi', 'type' => 'Makanan', 'region' => 'DKI Jakarta',
                'description' => "Soto Betawi adalah makanan khas Jakarta yang terbuat dari daging sapi yang dimasak dengan kuah santan dan rempah-rempah. Soto ini memiliki cita rasa yang gurih dan kaya akan rempah. Soto Betawi biasanya disajikan dengan potongan daging, tomat, emping, dan bawang goreng.\n\nSoto Betawi mencerminkan akulturasi budaya yang terjadi di Jakarta. Pengaruh budaya Betawi, Arab, dan Eropa bercampur dalam satu mangkuk Soto Betawi. Makanan ini menjadi salah satu ikon kuliner Jakarta yang wajib dicoba oleh para wisatawan.",
                'image_url' => 'soto-betawi.jpg'
            ],
            [
                'name' => 'Papeda', 'type' => 'Makanan', 'region' => 'Papua',
                'description' => "Papeda adalah makanan khas Papua yang terbuat dari sagu. Makanan ini memiliki tekstur yang kenyal dan lengket, dan biasanya disajikan dengan kuah ikan kuning yang gurih. Papeda adalah makanan pokok bagi sebagian besar masyarakat Papua, terutama di daerah pesisir.\n\nPapeda bukan hanya makanan, tetapi juga memiliki nilai budaya yang tinggi. Tradisi makan Papeda biasanya dilakukan secara bersama-sama menggunakan mangkuk besar. Papeda menjadi simbol kebersamaan dan persaudaraan bagi masyarakat Papua.",
                'image_url' => 'papeda.jpg'
            ],
            [
                'name' => 'Coto Makassar', 'type' => 'Makanan', 'region' => 'Sulawesi Selatan',
                'description' => "Coto Makassar adalah makanan khas Makassar yang terbuat dari daging sapi, jeroan, dan kacang tanah yang dimasak dengan rempah-rempah. Coto Makassar memiliki cita rasa yang gurih dan sedikit pedas. Makanan ini biasanya disajikan dengan buras atau ketupat.\n\nCoto Makassar awalnya merupakan makanan yang disajikan untuk para raja dan bangsawan. Namun, kini Coto Makassar telah menjadi makanan rakyat yang sangat populer. Coto Makassar menjadi salah satu warisan kuliner Makassar yang tetap dilestarikan hingga saat ini.",
                'image_url' => 'coto-makassar.jpg'
            ],

            // ===== 4. RUMAH ADAT (5 Data) =====
            [
                'name' => 'Rumah Gadang', 'type' => 'Rumah Adat', 'region' => 'Sumatera Barat',
                'description' => "Rumah Gadang adalah rumah adat Minangkabau yang memiliki atap menyerupai tanduk kerbau. Rumah ini terbuat dari bahan kayu dan biasanya didirikan di atas tiang. Rumah Gadang memiliki filosofi yang mendalam, yaitu melambangkan kebersamaan dan kekeluargaan.\n\nRumah Gadang bukan hanya sekadar tempat tinggal, tetapi juga menjadi pusat kegiatan adat dan budaya. Berbagai upacara adat, seperti pernikahan dan musyawarah, biasanya diadakan di Rumah Gadang. Keberadaan Rumah Gadang menjadi bukti kearifan lokal masyarakat Minangkabau yang menjunjung tinggi nilai-nilai kebersamaan.",
                'image_url' => 'rumah-gadang.jpg'
            ],
            [
                'name' => 'Rumah Joglo', 'type' => 'Rumah Adat', 'region' => 'Jawa Tengah',
                'description' => "Rumah Joglo adalah rumah adat Jawa yang memiliki struktur atap yang khas, yaitu berbentuk seperti gunung. Rumah Joglo terbuat dari bahan kayu jati dan memiliki banyak tiang penyangga. Rumah ini melambangkan status sosial dan kehormatan bagi pemiliknya.\n\nRumah Joglo tidak hanya menjadi tempat tinggal, tetapi juga memiliki nilai filosofis yang tinggi. Setiap bagian dari Rumah Joglo, mulai dari atap hingga tiang, memiliki makna tersendiri. Kini, Rumah Joglo masih banyak ditemukan di daerah pedesaan Jawa dan sering dijadikan sebagai cagar budaya.",
                'image_url' => 'rumah-joglo.jpg'
            ],
            [
                'name' => 'Rumah Honai', 'type' => 'Rumah Adat', 'region' => 'Papua',
                'description' => "Rumah Honai adalah rumah adat suku Dani di Papua yang berbentuk bulat dan terbuat dari jerami. Rumah ini didirikan di atas bukit dan memiliki fungsi untuk melindungi diri dari cuaca dingin. Rumah Honai sangat sederhana, tanpa jendela, dan hanya memiliki satu pintu masuk.\n\nRumah Honai bukan hanya tempat tinggal, tetapi juga menjadi pusat kehidupan sosial masyarakat Dani. Di dalam Honai, keluarga berkumpul, memasak, dan menceritakan kisah-kisah leluhur. Keunikan Rumah Honai menjadi salah satu daya tarik budaya Papua yang harus dilestarikan.",
                'image_url' => 'rumah-honai.jpg'
            ],
            [
                'name' => 'Rumah Panjang', 'type' => 'Rumah Adat', 'region' => 'Kalimantan Barat',
                'description' => "Rumah Panjang adalah rumah adat suku Dayak di Kalimantan yang berbentuk memanjang. Rumah ini dibangun secara gotong royong dan biasanya dihuni oleh banyak keluarga. Rumah Panjang memiliki tiang yang tinggi, yang berfungsi untuk melindungi diri dari banjir dan hewan buas.\n\nRumah Panjang bukan hanya tempat tinggal, tetapi juga menjadi simbol persatuan dan kebersamaan. Setiap keluarga memiliki ruangan sendiri, namun mereka tetap berbagi area bersama untuk kegiatan sosial. Rumah Panjang menjadi salah satu warisan budaya Dayak yang paling menonjol.",
                'image_url' => 'rumah-panjang.jpg'
            ],
            [
                'name' => 'Bale Sakenem', 'type' => 'Rumah Adat', 'region' => 'Bali',
                'description' => "Bale Sakenem adalah rumah adat Bali yang memiliki struktur atap berbentuk segitiga. Rumah ini terbuat dari bahan kayu dan batu bata. Bale Sakenem melambangkan keseimbangan antara manusia, alam, dan Tuhan.\n\nBale Sakenem tidak hanya menjadi tempat tinggal, tetapi juga memiliki nilai spiritual yang tinggi. Setiap bagian dari Bale Sakenem memiliki makna tersendiri. Kini, Bale Sakenem masih banyak ditemukan di Bali dan sering dijadikan sebagai cagar budaya.",
                'image_url' => 'bale-sakenem.jpg'
            ],

            // ===== 5. TRADISI (5 Data) =====
            [
                'name' => 'Ngaben', 'type' => 'Tradisi', 'region' => 'Bali',
                'description' => "Ngaben adalah upacara kremasi jenazah dalam agama Hindu Bali. Upacara ini dilakukan untuk membebaskan roh dari tubuh fisik dan mengantarkannya ke alam baka. Ngaben biasanya dilakukan dengan prosesi yang meriah, diiringi oleh musik tradisional dan tari-tarian.\n\nNgaben bukan hanya sekadar upacara kematian, tetapi juga memiliki makna filosofis yang mendalam. Ngaben melambangkan siklus kehidupan dan kematian. Masyarakat Bali percaya bahwa dengan melakukan Ngaben, roh orang yang meninggal akan mendapatkan kedamaian abadi.",
                'image_url' => 'ngaben.jpg'
            ],
            [
                'name' => 'Sekaten', 'type' => 'Tradisi', 'region' => 'Yogyakarta',
                'description' => "Sekaten adalah tradisi tahunan di Yogyakarta untuk memperingati kelahiran Nabi Muhammad SAW. Tradisi ini ditandai dengan adanya pasar malam dan prosesi gamelan sekaten. Gamelan sekaten dibunyikan selama seminggu penuh sebagai tanda dimulainya perayaan.\n\nSekaten bukan hanya sekadar perayaan, tetapi juga menjadi wadah untuk mempererat tali silaturahmi antarwarga. Sekaten mencerminkan akulturasi budaya Islam dan Jawa yang harmonis. Tradisi ini tetap dilestarikan hingga saat ini dan menjadi salah satu daya tarik wisata budaya Yogyakarta.",
                'image_url' => 'sekaten.jpg'
            ],
            [
                'name' => 'Karapan Sapi', 'type' => 'Tradisi', 'region' => 'Madura',
                'description' => "Karapan Sapi adalah tradisi balapan sapi yang berasal dari Madura. Tradisi ini biasanya dilakukan setelah musim panen. Dalam karapan sapi, sepasang sapi jantan ditarik dengan kereta kayu kecil dan berlomba di lintasan sepanjang 200 meter.\n\nKarapan Sapi bukan hanya sekadar perlombaan, tetapi juga memiliki nilai budaya yang tinggi. Tradisi ini melambangkan semangat dan kerja keras masyarakat Madura. Karapan Sapi menjadi salah satu identitas budaya Madura yang paling dikenal.",
                'image_url' => 'karapan-sapi.jpg'
            ],
            [
                'name' => 'Lompat Batu', 'type' => 'Tradisi', 'region' => 'Nias',
                'description' => "Lompat Batu adalah tradisi melompati batu setinggi 2 meter yang berasal dari Nias. Tradisi ini awalnya merupakan syarat bagi pemuda Nias untuk menjadi prajurit. Kini, Lompat Batu menjadi atraksi wisata budaya yang sangat populer.\n\nLompat Batu bukan hanya sekadar atraksi, tetapi juga melambangkan keberanian dan kedewasaan. Tradisi ini mengajarkan nilai-nilai keberanian dan tanggung jawab kepada generasi muda Nias. Lompat Batu menjadi salah satu warisan budaya Nias yang harus dilestarikan.",
                'image_url' => 'lompat-batu.jpg'
            ],
            [
                'name' => 'Tabuik', 'type' => 'Tradisi', 'region' => 'Sumatera Barat',
                'description' => "Tabuik adalah tradisi peringatan hari Asyura yang berasal dari Pariaman, Sumatera Barat. Tradisi ini ditandai dengan pembuatan tabuik, yaitu replika keranda yang dihiasi dengan warna-warni. Tabuik kemudian diarak keliling kota dan dilarung ke laut.\n\nTabuik bukan hanya sekadar peringatan, tetapi juga memiliki nilai budaya yang tinggi. Tradisi ini mencerminkan akulturasi budaya Islam dan Minangkabau. Tabuik menjadi salah satu daya tarik wisata budaya Sumatera Barat yang paling populer.",
                'image_url' => 'tabuik.jpg'
            ],
        ];

        foreach ($cultures as $culture) {
            Culture::create($culture);
        }
    }
}
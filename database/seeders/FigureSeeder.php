<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Figure;
use Illuminate\Support\Facades\Schema;

class FigureSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Figure::truncate();
        Schema::enableForeignKeyConstraints();

        $figures = [
            [
                'name' => 'Ir. Soekarno', 'title' => 'Presiden Pertama RI',
                'birth_place' => 'Surabaya, Jawa Timur', 'birth_year' => 1901, 'death_year' => 1970,
                'father_name' => 'Raden Soekemi Sosrodihardjo', 'mother_name' => 'Ida Ayu Nyoman Rai',
                'spouse_name' => 'Fatmawati, Hartini, dll', 'children_names' => 'Guntur, Megawati, Guruh, dll',
                'region' => 'Jawa Timur',
                'description' => "Dr. (H.C.) Ir. Soekarno adalah Presiden pertama Republik Indonesia yang menjabat pada periode 1945–1967. Ia memainkan peran kunci dalam memimpin perjuangan kemerdekaan Indonesia dari penjajahan Belanda.\n\nBersama Mohammad Hatta, ia memproklamasikan kemerdekaan Indonesia pada 17 Agustus 1945. Soekarno adalah tokoh karismatik yang mampu membangkitkan semangat nasionalisme rakyat melalui pidato-pidatonya yang membara.",
                'image_url' => 'ir-soekarno.jpg'
            ],
            [
                'name' => 'Mohammad Hatta', 'title' => 'Wakil Presiden Pertama RI',
                'birth_place' => 'Bukittinggi, Sumatera Barat', 'birth_year' => 1902, 'death_year' => 1980,
                'father_name' => 'Haji Mohammad Djamil', 'mother_name' => 'Siti Saleha',
                'spouse_name' => 'Rahmi Rachim', 'children_names' => 'Meutia Hatta, Gemala Hatta, Halida Hatta',
                'region' => 'Sumatera Barat',
                'description' => "Dr. (H.C.) Drs. Mohammad Hatta adalah Wakil Presiden pertama Indonesia dan salah satu Proklamator Kemerdekaan. Ia dikenal sebagai 'Bapak Koperasi Indonesia' karena pemikirannya yang mendalam tentang ekonomi kerakyatan.\n\nHatta berperan besar dalam perumusan UUD 1945 dan memimpin delegasi Indonesia dalam Konferensi Meja Bundar. Ia adalah simbol dari intelektualitas, kesederhanaan, dan integritas seorang pemimpin.",
                'image_url' => 'mohammad-hatta.jpg'
            ],
            [
                'name' => 'Gajah Mada', 'title' => 'Mahapatih Majapahit',
                'birth_place' => 'Trowulan, Jawa Timur', 'birth_year' => 1290, 'death_year' => 1364,
                'father_name' => 'Tidak diketahui', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Jawa Timur',
                'description' => "Gajah Mada adalah Mahapatih Kerajaan Majapahit yang membawa kerajaan tersebut ke puncak kejayaannya. Ia terkenal karena Sumpah Palapa, sebuah ikrar bahwa ia tidak akan menikmati kemewahan duniawi sebelum berhasil menyatukan seluruh Nusantara di bawah kekuasaan Majapahit.\n\nKepemimpinan dan strategi militernya yang brilian membuat Majapahit disegani oleh kerajaan-kerajaan lain di Asia Tenggara.",
                'image_url' => 'gajah-mada.jpg'
            ],
            [
                'name' => 'R.A. Kartini', 'title' => 'Pahlawan Emansipasi Wanita',
                'birth_place' => 'Jepara, Jawa Tengah', 'birth_year' => 1879, 'death_year' => 1904,
                'father_name' => 'R.M. Adipati Ario Sosroningrat', 'mother_name' => 'M.A. Ngasirah',
                'spouse_name' => 'R.M. Adipati Ario Singgih Djojo Adhiningrat', 'children_names' => 'Soesalit Djojoadhiningrat',
                'region' => 'Jawa Tengah',
                'description' => "Raden Adjeng Kartini adalah seorang pahlawan nasional yang memperjuangkan emansipasi wanita. Pada masa itu, perempuan pribumi tidak diperbolehkan mengenyam pendidikan tinggi.\n\nMelalui surat-suratnya yang kemudian dibukukan menjadi 'Habis Gelap Terbitlah Terang', Kartini menyuarakan pentingnya pendidikan bagi perempuan. Pemikirannya membuka jalan bagi perempuan Indonesia untuk mendapatkan hak dan kesempatan yang sama.",
                'image_url' => 'ra-kartini.jpg'
            ],
            [
                'name' => 'Pangeran Diponegoro', 'title' => 'Pemimpin Perang Jawa',
                'birth_place' => 'Yogyakarta', 'birth_year' => 1785, 'death_year' => 1855,
                'father_name' => 'Sultan Hamengkubuwono III', 'mother_name' => 'R.A. Mangkarawati',
                'spouse_name' => 'Kedhaton, Retnaningsih, dll', 'children_names' => '17 Anak',
                'region' => 'Yogyakarta',
                'description' => "Pangeran Diponegoro adalah pemimpin Perang Jawa (1825-1830) yang menjadi salah satu perlawanan terbesar terhadap penjajahan Belanda. Ia menggunakan strategi perang gerilya yang sangat efektif sehingga merepotkan Belanda.\n\nPerang ini menelan banyak biaya dan korban di pihak Belanda. Belanda akhirnya menggunakan tipu daya untuk menangkapnya, dan ia diasingkan hingga akhir hayatnya.",
                'image_url' => 'pangeran-diponegoro.jpg'
            ],
            [
                'name' => 'Cut Nyak Dhien', 'title' => 'Pahlawan dari Aceh',
                'birth_place' => 'Aceh Besar', 'birth_year' => 1848, 'death_year' => 1908,
                'father_name' => 'Teuku Nanta Setia', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Ibrahim Lamnga, Teuku Umar', 'children_names' => 'Cut Gambang',
                'region' => 'Aceh',
                'description' => "Cut Nyak Dhien adalah pahlawan nasional dari Aceh yang memimpin perlawanan rakyat Aceh melawan Belanda. Semangat juangnya tidak pernah surut meskipun suami dan kerabatnya banyak yang gugur.\n\nIa memimpin pasukan gerilya dengan sangat gigih. Meskipun akhirnya tertangkap dan diasingkan, namanya tetap harum sebagai simbol keberanian perempuan Aceh.",
                'image_url' => 'cut-nyak-dhien.jpg'
            ],
            [
                'name' => 'Pattimura', 'title' => 'Kapitan Maluku',
                'birth_place' => 'Saparua, Maluku', 'birth_year' => 1783, 'death_year' => 1817,
                'father_name' => 'Antoni Matulessy', 'mother_name' => 'Fransina Silahoi',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Maluku',
                'description' => "Kapitan Pattimura (Thomas Matulessy) adalah pemimpin perlawanan rakyat Maluku terhadap kekejaman penjajahan Belanda. Ia berhasil merebut Benteng Duurstede di Saparua.\n\nPerlawanannya didasari oleh rasa ketidakadilan dan penindasan yang dilakukan oleh Belanda. Meskipun perlawanannya berhasil dipadamkan dan ia dihukum mati, semangatnya tetap menginspirasi rakyat Maluku.",
                'image_url' => 'pattimura.jpg'
            ],
            [
                'name' => 'Tuanku Imam Bonjol', 'title' => 'Pemimpin Perang Padri',
                'birth_place' => 'Bonjol, Sumatera Barat', 'birth_year' => 1772, 'death_year' => 1864,
                'father_name' => 'Bayang', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Sumatera Barat',
                'description' => "Tuanku Imam Bonjol adalah ulama dan pemimpin Perang Padri di Sumatera Barat. Awalnya perang ini adalah konflik internal antar sesama Minangkabau (Kaum Padri vs Kaum Adat), namun berubah menjadi perang melawan Belanda ketika Belanda ikut campur.\n\nIa memimpin perlawanan sengit selama bertahun-tahun sebelum akhirnya ditangkap dan diasingkan.",
                'image_url' => 'tuanku-imam-bonjol.jpg'
            ],
            [
                'name' => 'Ki Hajar Dewantara', 'title' => 'Bapak Pendidikan Nasional',
                'birth_place' => 'Yogyakarta', 'birth_year' => 1889, 'death_year' => 1959,
                'father_name' => 'K.P.H. Soerjaningrat', 'mother_name' => 'Raden Ayu Sandiah',
                'spouse_name' => 'R.A. Sutartinah', 'children_names' => 'Aster Purbayan, dll',
                'region' => 'Yogyakarta',
                'description' => "Raden Mas Soewardi Soerjaningrat atau Ki Hajar Dewantara adalah Bapak Pendidikan Nasional Indonesia. Ia mendirikan perguruan Taman Siswa yang memberikan kesempatan pendidikan bagi rakyat pribumi.\n\nSemboyannya, 'Ing Ngarsa Sung Tuladha, Ing Madya Mangun Karsa, Tut Wuri Handayani', menjadi prinsip dasar pendidikan di Indonesia. Hari kelahirannya diperingati sebagai Hari Pendidikan Nasional.",
                'image_url' => 'ki-hajar-dewantara.jpg'
            ],
            [
                'name' => 'Jenderal Sudirman', 'title' => 'Panglima Besar TNI',
                'birth_place' => 'Purbalingga, Jawa Tengah', 'birth_year' => 1915, 'death_year' => 1950,
                'father_name' => 'Karsid Kartawiraji', 'mother_name' => 'Siyem',
                'spouse_name' => 'Siti Alfiah', 'children_names' => 'Tidak diketahui',
                'region' => 'Jawa Tengah',
                'description' => "Jenderal Besar Soedirman adalah Panglima Besar Tentara Nasional Indonesia (TNI) pertama. Meskipun menderita penyakit paru-paru yang parah, ia tetap memimpin perang gerilya melawan Belanda saat Agresi Militer Belanda II.\n\nIa ditandu selama bergerilya masuk keluar hutan untuk mempertahankan kemerdekaan. Semangat pantang menyerahnya menjadi teladan bagi seluruh prajurit Indonesia.",
                'image_url' => 'jenderal-sudirman.jpg'
            ],
            [
                'name' => 'Bung Tomo', 'title' => 'Pemimpin 10 November',
                'birth_place' => 'Surabaya, Jawa Timur', 'birth_year' => 1920, 'death_year' => 1981,
                'father_name' => 'Tidak diketahui', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Sulastri', 'children_names' => 'Tidak diketahui',
                'region' => 'Jawa Timur',
                'description' => "Sutomo atau yang lebih dikenal sebagai Bung Tomo adalah pemimpin pertempuran 10 November 1945 di Surabaya. Melalui siaran radionya yang berapi-api, ia berhasil membangkitkan semangat rakyat Surabaya untuk melawan pasukan Sekutu dan Belanda.\n\nPidatonya yang terkenal adalah 'Merdeka atau Mati!' yang membakar semangat juang arek-arek Suroboyo.",
                'image_url' => 'bung-tomo.jpg'
            ],
            [
                'name' => 'Sultan Hasanuddin', 'title' => 'Ayam Jantan dari Timur',
                'birth_place' => 'Makassar, Sulawesi Selatan', 'birth_year' => 1631, 'death_year' => 1670,
                'father_name' => 'Sultan Malikussaid', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Sulawesi Selatan',
                'description' => "Sultan Hasanuddin adalah Raja Gowa ke-16 yang dijuluki 'Ayam Jantan dari Timur' oleh Belanda karena keberaniannya. Ia gigih menentang monopoli dagang VOC di wilayah Sulawesi.\n\nPerang Makassar adalah bukti perlawanannya. Meskipun akhirnya harus menandatangani Perjanjian Bongaya yang merugikan, ia tetap dikenang sebagai pahlawan yang berani melawan ketidakadilan.",
                'image_url' => 'sultan-hasanuddin.jpg'
            ],
            [
                'name' => 'Sultan Iskandar Muda', 'title' => 'Sultan Aceh Terbesar',
                'birth_place' => 'Banda Aceh', 'birth_year' => 1593, 'death_year' => 1636,
                'father_name' => 'Sultan Alauddin Riayat Syah', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Aceh',
                'description' => "Sultan Iskandar Muda adalah sultan terbesar Kesultanan Aceh Darussalam. Pada masa pemerintahannya, Aceh mencapai puncak kejayaan ekonomi dan politik.\n\nIa berhasil menguasai jalur perdagangan di Selat Malaka dan mengusir kekuatan Portugis. Kebijakannya yang tegas dan visinya yang luas membuat Aceh menjadi kekuatan maritim yang disegani di Asia Tenggara.",
                'image_url' => 'sultan-iskandar-muda.jpg'
            ],
            [
                'name' => 'Hayam Wuruk', 'title' => 'Raja Majapahit',
                'birth_place' => 'Trowulan, Jawa Timur', 'birth_year' => 1334, 'death_year' => 1389,
                'father_name' => 'Tribhuwana Tunggadewi', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Sri Sudewi', 'children_names' => 'Tidak diketahui',
                'region' => 'Jawa Timur',
                'description' => "Sri Rajasanagara atau Hayam Wuruk adalah Raja Majapahit yang membawa kerajaan ke puncak kejayaan. Di bawah pemerintahannya, bersama Mahapatih Gajah Mada, Majapahit berhasil menyatukan hampir seluruh wilayah Nusantara.\n\nIa dikenal sebagai raja yang bijaksana dan peduli pada kesejahteraan rakyatnya. Kekuasaannya meliputi wilayah yang sangat luas, mencakup sebagian besar Asia Tenggara.",
                'image_url' => 'hayam-wuruk.jpg'
            ],
            [
                'name' => 'Ken Arok', 'title' => 'Pendiri Singasari',
                'birth_place' => 'Jawa Timur', 'birth_year' => 1182, 'death_year' => 1227,
                'father_name' => 'Tidak diketahui', 'mother_name' => 'Ken Ndok',
                'spouse_name' => 'Ken Dedes, Ken Umang', 'children_names' => 'Anusapati, Tohjaya',
                'region' => 'Jawa Timur',
                'description' => "Ken Arok adalah pendiri Kerajaan Singasari. Kisah hidupnya penuh dengan intrik dan pertumpahan darah, ia merebut kekuasaan dari Tunggul Ametung dan menikahi Ken Dedes.\n\nMeskipun berasal dari latar belakang yang sederhana, ia berhasil mendirikan dinasti yang kelak menurunkan raja-raja besar di Jawa, termasuk Majapahit. Kisahnya banyak dicatat dalam Kitab Pararaton.",
                'image_url' => 'ken-arok.jpg'
            ],
            [
                'name' => 'Raden Wijaya', 'title' => 'Pendiri Majapahit',
                'birth_place' => 'Jawa Timur', 'birth_year' => 1267, 'death_year' => 1309,
                'father_name' => 'Raden Hadi', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tribhuwana Tunggadewi, dll', 'children_names' => 'Jayanegara',
                'region' => 'Jawa Timur',
                'description' => "Raden Wijaya adalah pendiri Kerajaan Majapahit. Ia adalah menantu Raja Kertanegara dari Singasari. Setelah Singasari runtuh akibat pemberontakan Jayakatwang, ia berhasil melarikan diri dan meminta bantuan pasukan Mongol untuk mengalahkan Jayakatwang.\n\nSetelah berhasil, ia berbalik mengusir pasukan Mongol dan mendirikan Majapahit, kerajaan Hindu-Buddha terbesar di Indonesia.",
                'image_url' => 'raden-wijaya.jpg'
            ],
            [
                'name' => 'Sultan Agung', 'title' => 'Raja Mataram Islam',
                'birth_place' => 'Kotagede, Yogyakarta', 'birth_year' => 1591, 'death_year' => 1645,
                'father_name' => 'Panembahan Hanyakrawati', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Amangkurat I',
                'region' => 'Yogyakarta',
                'description' => "Sultan Agung Hanyakrakusuma adalah raja terbesar Kesultanan Mataram Islam. Ia bercita-cita menyatukan seluruh Jawa di bawah kekuasaannya dan mengusir penjajah Belanda dari Batavia.\n\nIa melancarkan serangan besar ke Batavia pada tahun 1628 dan 1629. Ia juga merupakan pencipta Kalender Jawa dan penulis Serat Sastra Gendhing.",
                'image_url' => 'sultan-agung.jpg'
            ],
            [
                'name' => 'Teuku Umar', 'title' => 'Pahlawan Gerilya Aceh',
                'birth_place' => 'Meulaboh, Aceh', 'birth_year' => 1854, 'death_year' => 1899,
                'father_name' => 'Teuku Mahmud', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Cut Nyak Dhien', 'children_names' => 'Cut Gambang',
                'region' => 'Aceh',
                'description' => "Teuku Umar adalah pahlawan nasional dari Aceh yang terkenal dengan taktik perang gerilyanya. Ia bersama istrinya, Cut Nyak Dhien, memimpin perlawanan terhadap Belanda.\n\nTeuku Umar dikenal licik dalam menghadapi Belanda, ia pernah berpura-pura menyerah dan bekerja sama, namun kemudian berbalik menyerang dengan senjata yang ia dapatkan dari Belanda.",
                'image_url' => 'teuku-umar.jpg'
            ],
            [
                'name' => 'Dewi Sartika', 'title' => 'Pahlawan Pendidikan Perempuan',
                'birth_place' => 'Bandung, Jawa Barat', 'birth_year' => 1884, 'death_year' => 1947,
                'father_name' => 'R. Rangga Somanegara', 'mother_name' => 'R. A. Rajapermas',
                'spouse_name' => 'Kanduruan Agah Suriawinata', 'children_names' => 'Tidak diketahui',
                'region' => 'Jawa Barat',
                'description' => "Raden Dewi Sartika adalah pahlawan nasional yang memperjuangkan pendidikan bagi perempuan. Ia mendirikan Sekolah Isteri pada tahun 1904 di Bandung.\n\nSekolah ini mengajarkan berbagai keterampilan dan pengetahuan bagi perempuan pribumi. Perjuangannya membuka jalan bagi perempuan untuk mendapatkan pendidikan yang layak.",
                'image_url' => 'dewi-sartika.jpg'
            ],
            [
                'name' => 'Martha Christina Tiahahu', 'title' => 'Pahlawan Wanita Maluku',
                'birth_place' => 'Nusalaut, Maluku', 'birth_year' => 1800, 'death_year' => 1818,
                'father_name' => 'Kapitan Paulus Tiahahu', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Maluku',
                'description' => "Martha Christina Tiahahu adalah pahlawan nasional wanita termuda dari Maluku. Ia ikut berjuang bersama ayahnya melawan penjajahan Belanda sejak usia 17 tahun.\n\nIa dikenal sangat berani dan pantang menyerah. Setelah ayahnya dihukum mati, ia terus berjuang hingga akhirnya tertangkap dan diasingkan ke Jawa.",
                'image_url' => 'martha-christina-tiahahu.jpg'
            ],
            [
                'name' => 'Sisingamangaraja XII', 'title' => 'Raja Batak',
                'birth_place' => 'Bakara, Sumatera Utara', 'birth_year' => 1845, 'death_year' => 1907,
                'father_name' => 'Sisingamangaraja XI', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Sumatera Utara',
                'description' => "Sisingamangaraja XII adalah raja terakhir dari Dinasti Sisingamangaraja di Tanah Batak. Ia memimpin perlawanan rakyat Batak terhadap penjajahan Belanda selama hampir 30 tahun.\n\nPerang Batak adalah salah satu perang terlama yang dihadapi Belanda. Ia gugur dalam pertempuran di Dairi, dan jasadnya dimakamkan di Tarutung.",
                'image_url' => 'sisingamangaraja-xii.jpg'
            ],
            [
                'name' => 'Pangeran Antasari', 'title' => 'Pemimpin Perang Banjar',
                'birth_place' => 'Banjarmasin, Kalimantan Selatan', 'birth_year' => 1797, 'death_year' => 1862,
                'father_name' => 'Pangeran Mashud', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Kalimantan Selatan',
                'description' => "Pangeran Antasari adalah pemimpin Perang Banjar melawan penjajahan Belanda. Ia berhasil menyatukan kekuatan rakyat Banjar dan Dayak untuk melawan Belanda.\n\nPerlawanannya sangat gigih dan merepotkan Belanda. Meskipun ia gugur karena penyakit, perjuangannya dilanjutkan oleh keturunannya.",
                'image_url' => 'pangeran-antasari.jpg'
            ],
            [
                'name' => 'I Gusti Ngurah Rai', 'title' => 'Pahlawan Puputan Margarana',
                'birth_place' => 'Badung, Bali', 'birth_year' => 1917, 'death_year' => 1946,
                'father_name' => 'I Gusti Ngurah Palung', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Bali',
                'description' => "I Gusti Ngurah Rai adalah pemimpin perlawanan rakyat Bali terhadap Belanda setelah kemerdekaan. Ia memimpin pasukan Ciung Wanara dalam pertempuran sengit di Margarana.\n\nIa dan seluruh pasukannya gugur dalam pertempuran tersebut, yang dikenal sebagai Puputan Margarana (perang habis-habisan). Peristiwa ini menjadi simbol perlawanan tanpa menyerah rakyat Bali.",
                'image_url' => 'i-gusti-ngurah-rai.jpg'
            ],
            [
                'name' => 'Silas Papare', 'title' => 'Pahlawan Integrasi Papua',
                'birth_place' => 'Serui, Papua', 'birth_year' => 1918, 'death_year' => 1973,
                'father_name' => 'Tidak diketahui', 'mother_name' => 'Tidak diketahui',
                'spouse_name' => 'Tidak diketahui', 'children_names' => 'Tidak diketahui',
                'region' => 'Papua',
                'description' => "Silas Papare adalah pahlawan nasional dari Papua yang berjuang keras agar Papua kembali ke pangkuan Republik Indonesia. Ia aktif dalam berbagai organisasi perjuangan dan sempat dipenjara karena aktivitasnya.\n\nIa juga berperan dalam Konferensi Meja Bundar. Dedikasinya yang besar membuatnya dianugerahi gelar Pahlawan Nasional Indonesia.",
                'image_url' => 'silas-papare.jpg'
            ],
            [
                'name' => 'Fatmawati', 'title' => 'Ibu Negara Pertama',
                'birth_place' => 'Bengkulu', 'birth_year' => 1923, 'death_year' => 1980,
                'father_name' => 'Hassan Din', 'mother_name' => 'Siti Chadidjah',
                'spouse_name' => 'Ir. Soekarno', 'children_names' => 'Guntur, Megawati, Rachmawati, Sukmawati, Guruh',
                'region' => 'Bengkulu',
                'description' => "Fatmawati adalah Ibu Negara pertama Indonesia, istri dari Presiden Soekarno. Ia dikenal sebagai penjahit bendera pusaka Sang Saka Merah Putih yang dikibarkan pada Proklamasi Kemerdekaan 17 Agustus 1945.\n\nMeskipun mesin jahitnya saat itu dalam kondisi kurang baik, ia berhasil menjahit bendera bersejarah tersebut dengan penuh ketelitian dan perjuangan.",
                'image_url' => 'fatmawati.jpg'
            ]
        ];

        foreach ($figures as $fig) {
            Figure::create($fig);
        }
    }
}
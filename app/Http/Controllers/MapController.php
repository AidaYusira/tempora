<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
    {
        $historicalLocations = [
            // ===== SUMATERA =====
            ['title' => 'Titik Nol Sabang', 'year' => 2024, 'category' => 'Modern', 'description' => 'Wilayah paling barat Indonesia, gerbang masuk Selat Malaka.', 'lat' => 5.8933, 'lng' => 95.3214, 'image' => 'https://picsum.photos/seed/sabang/400/300'],
            ['title' => 'Kesultanan Aceh Darussalam', 'year' => 1496, 'category' => 'Kerajaan', 'description' => 'Kerajaan Islam yang kuat di ujung barat Sumatera.', 'lat' => 5.5483, 'lng' => 95.3238, 'image' => 'https://picsum.photos/seed/aceh/400/300'],
            ['title' => 'Danau Toba (Suku Batak)', 'year' => 1600, 'category' => 'Kerajaan', 'description' => 'Danau vulkanik yang menjadi pusat peradaban Suku Batak.', 'lat' => 2.6845, 'lng' => 98.8756, 'image' => 'https://picsum.photos/seed/toba/400/300'],
            ['title' => 'Kerajaan Sriwijaya', 'year' => 683, 'category' => 'Kerajaan', 'description' => 'Kerajaan maritim Buddha terbesar di Asia Tenggara.', 'lat' => -2.9761, 'lng' => 104.7754, 'image' => 'https://picsum.photos/seed/sriwijaya/400/300'],
            ['title' => 'Kawasan Bukit Barisan', 'year' => 1900, 'category' => 'Kolonial', 'description' => 'Saksi bisu perjuangan gerilya rakyat Sumatera.', 'lat' => -4.0000, 'lng' => 103.0000, 'image' => 'https://picsum.photos/seed/bukit/400/300'],
            ['title' => 'Benteng Fort de Kock', 'year' => 1825, 'category' => 'Kolonial', 'description' => 'Benteng pertahanan Belanda di Bukittinggi.', 'lat' => -0.3054, 'lng' => 100.3693, 'image' => 'https://picsum.photos/seed/fortdekock/400/300'],
            ['title' => 'Kerajaan Pagaruyung', 'year' => 1347, 'category' => 'Kerajaan', 'description' => 'Kerajaan Minangkabau yang bercorak Islam.', 'lat' => -0.4667, 'lng' => 100.6167, 'image' => 'https://picsum.photos/seed/pagaruyung/400/300'],
            ['title' => 'Museum Lampung', 'year' => 1988, 'category' => 'Modern', 'description' => 'Museum yang menyimpan koleksi sejarah Provinsi Lampung.', 'lat' => -5.4000, 'lng' => 105.2667, 'image' => 'https://picsum.photos/seed/lampung/400/300'],

            // ===== JAWA & BALI =====
            ['title' => 'Taman Mini Indonesia Indah', 'year' => 1975, 'category' => 'Modern', 'description' => 'Miniatur kebudayaan Indonesia.', 'lat' => -6.3025, 'lng' => 106.8953, 'image' => 'https://picsum.photos/seed/tmii/400/300'],
            ['title' => 'Kota Tua Batavia', 'year' => 1619, 'category' => 'Kolonial', 'description' => 'Pusat pemerintahan VOC di Hindia Belanda.', 'lat' => -6.1352, 'lng' => 106.8133, 'image' => 'https://picsum.photos/seed/batavia/400/300'],
            ['title' => 'Proklamasi Kemerdekaan', 'year' => 1945, 'category' => 'Kemerdekaan', 'description' => 'Jl. Pegangsaan Timur 56, tempat Soekarno membacakan teks proklamasi.', 'lat' => -6.1754, 'lng' => 106.8272, 'image' => 'https://picsum.photos/seed/proklamasi/400/300'],
            ['title' => 'Museum Sri Baduga', 'year' => 1980, 'category' => 'Modern', 'description' => 'Museum sejarah kebudayaan Jawa Barat.', 'lat' => -6.9147, 'lng' => 107.6098, 'image' => 'https://picsum.photos/seed/sribaduga/400/300'],
            ['title' => 'Candi Borobudur', 'year' => 800, 'category' => 'Kerajaan', 'description' => 'Candi Buddha terbesar di dunia peninggalan Dinasti Syailendra.', 'lat' => -7.6079, 'lng' => 110.2038, 'image' => 'https://picsum.photos/seed/borobudur/400/300'],
            ['title' => 'Candi Prambanan', 'year' => 850, 'category' => 'Kerajaan', 'description' => 'Candi Hindu terbesar di Indonesia.', 'lat' => -7.7520, 'lng' => 110.4915, 'image' => 'https://picsum.photos/seed/prambanan/400/300'],
            ['title' => 'Keraton Yogyakarta', 'year' => 1755, 'category' => 'Kerajaan', 'description' => 'Pusat Kesultanan Ngayogyakarta Hadiningrat.', 'lat' => -7.8053, 'lng' => 110.3642, 'image' => 'https://picsum.photos/seed/keraton/400/300'],
            ['title' => 'Kerajaan Majapahit', 'year' => 1293, 'category' => 'Kerajaan', 'description' => 'Pusat kekuasaan Majapahit di Trowulan.', 'lat' => -7.5575, 'lng' => 112.5025, 'image' => 'https://picsum.photos/seed/majapahit/400/300'],
            ['title' => 'Gunung Penanggungan', 'year' => 977, 'category' => 'Kerajaan', 'description' => 'Situs suci dari masa Airlangga.', 'lat' => -7.6167, 'lng' => 112.6167, 'image' => 'https://picsum.photos/seed/penanggungan/400/300'],
            ['title' => 'Tari Kecak (Bali)', 'year' => 1930, 'category' => 'Modern', 'description' => 'Situs budaya Bali yang mendunia.', 'lat' => -8.6500, 'lng' => 115.2167, 'image' => 'https://picsum.photos/seed/kecak/400/300'],

            // ===== KALIMANTAN & SULAWESI =====
            ['title' => 'Kerajaan Kutai', 'year' => 400, 'category' => 'Kerajaan', 'description' => 'Kerajaan Hindu tertua di Indonesia.', 'lat' => -0.4667, 'lng' => 117.0333, 'image' => 'https://picsum.photos/seed/kutai/400/300'],
            ['title' => 'Kesultanan Banjar', 'year' => 1526, 'category' => 'Kerajaan', 'description' => 'Kesultanan Islam yang kuat di Kalimantan Selatan.', 'lat' => -3.4167, 'lng' => 114.8500, 'image' => 'https://picsum.photos/seed/banjar/400/300'],
            ['title' => 'Benteng Rotterdam', 'year' => 1545, 'category' => 'Kolonial', 'description' => 'Benteng peninggalan kolonial Belanda di Makassar.', 'lat' => -5.1333, 'lng' => 119.4050, 'image' => 'https://picsum.photos/seed/rotterdam/400/300'],
            ['title' => 'Kesultanan Gowa-Tallo', 'year' => 1300, 'category' => 'Kerajaan', 'description' => 'Kerajaan maritim besar di Sulawesi Selatan.', 'lat' => -5.1500, 'lng' => 119.4000, 'image' => 'https://picsum.photos/seed/gowa/400/300'],
            ['title' => 'Situs Bada Valley', 'year' => -2000, 'category' => 'Prasejarah', 'description' => 'Lembah prasejarah dengan patung megalitikum.', 'lat' => -1.4000, 'lng' => 120.3000, 'image' => 'https://picsum.photos/seed/bada/400/300'],
            ['title' => 'Taman Nasional Lore Lindu', 'year' => -1500, 'category' => 'Prasejarah', 'description' => 'Situs peninggalan leluhur dengan patung batu kuno.', 'lat' => -1.5000, 'lng' => 120.2500, 'image' => 'https://picsum.photos/seed/lorelindu/400/300'],
            ['title' => 'Benteng Otanaha', 'year' => 1522, 'category' => 'Kerajaan', 'description' => 'Benteng pertahanan Kerajaan Gorontalo.', 'lat' => 0.5000, 'lng' => 123.0000, 'image' => 'https://picsum.photos/seed/otanaha/400/300'],
            ['title' => 'Situs Megalitikum Bada', 'year' => -1500, 'category' => 'Prasejarah', 'description' => 'Peninggalan batu besar di Sulawesi Tengah.', 'lat' => -1.4333, 'lng' => 120.3167, 'image' => 'https://picsum.photos/seed/megalitikum/400/300'],
            ['title' => 'Museum Negeri Sulawesi Utara', 'year' => 1982, 'category' => 'Modern', 'description' => 'Museum sejarah budaya Minahasa.', 'lat' => 1.4748, 'lng' => 124.8421, 'image' => 'https://picsum.photos/seed/sulut/400/300'],

            // ===== INDONESIA TIMUR =====
            ['title' => 'Kesultanan Ternate', 'year' => 1257, 'category' => 'Kerajaan', 'description' => 'Kesultanan Islam di Maluku Utara.', 'lat' => 0.7833, 'lng' => 127.3667, 'image' => 'https://picsum.photos/seed/ternate/400/300'],
            ['title' => 'Banda Neira', 'year' => 1600, 'category' => 'Kolonial', 'description' => 'Pulau penghasil pala yang menjadi rebutan bangsa Eropa.', 'lat' => -4.5167, 'lng' => 129.9000, 'image' => 'https://picsum.photos/seed/bandaneira/400/300'],
            ['title' => 'Situs Liang Bua', 'year' => -100000, 'category' => 'Prasejarah', 'description' => 'Gua tempat ditemukannya fosil Homo Floresiensis.', 'lat' => -8.5333, 'lng' => 120.4500, 'image' => 'https://picsum.photos/seed/liangbua/400/300'],
            ['title' => 'Taman Nasional Lorentz', 'year' => -1000, 'category' => 'Prasejarah', 'description' => 'Situs warisan dunia di Papua.', 'lat' => -4.5000, 'lng' => 137.5000, 'image' => 'https://picsum.photos/seed/lorentz/400/300'],
            ['title' => 'Kota Merauke', 'year' => 1902, 'category' => 'Kolonial', 'description' => 'Wilayah paling timur Indonesia.', 'lat' => -8.4932, 'lng' => 140.4018, 'image' => 'https://picsum.photos/seed/merauke/400/300'],
            ['title' => 'Benteng Keraton Buton', 'year' => 1541, 'category' => 'Kerajaan', 'description' => 'Benteng terluas di dunia di Sulawesi Tenggara.', 'lat' => -5.4733, 'lng' => 122.5833, 'image' => 'https://picsum.photos/seed/buton/400/300'],
            ['title' => 'Kesultanan Tidore', 'year' => 1109, 'category' => 'Kerajaan', 'description' => 'Kesultanan Islam saingan Ternate.', 'lat' => 0.6833, 'lng' => 127.5500, 'image' => 'https://picsum.photos/seed/tidore/400/300'],
            ['title' => 'Situs Gua Liang Panning', 'year' => -5000, 'category' => 'Prasejarah', 'description' => 'Situs prasejarah di Maros, Sulawesi Selatan.', 'lat' => -5.0167, 'lng' => 119.6667, 'image' => 'https://picsum.photos/seed/panning/400/300'],
            ['title' => 'Kampung Wuring', 'year' => 1800, 'category' => 'Kolonial', 'description' => 'Kampung nelayan bersejarah di Maumere, Flores.', 'lat' => -8.6167, 'lng' => 122.2167, 'image' => 'https://picsum.photos/seed/wuring/400/300'],
            ['title' => 'Kota Kupang', 'year' => 1646, 'category' => 'Kolonial', 'description' => 'Kota pelabuhan bersejarah di Timor Barat.', 'lat' => -10.1667, 'lng' => 123.5833, 'image' => 'https://picsum.photos/seed/kupang/400/300'],
            ['title' => 'Situs Gunung Tambora', 'year' => 1815, 'category' => 'Kolonial', 'description' => 'Gunung berapi yang meletus dahsyat.', 'lat' => -8.2500, 'lng' => 118.0000, 'image' => 'https://picsum.photos/seed/tambora/400/300'],
            ['title' => 'Gua Leang-Leang', 'year' => -8000, 'category' => 'Prasejarah', 'description' => 'Gua prasejarah dengan lukisan dinding tertua.', 'lat' => -5.0333, 'lng' => 119.6333, 'image' => 'https://picsum.photos/seed/leangleang/400/300'],
            ['title' => 'Kota Ambon', 'year' => 1575, 'category' => 'Kolonial', 'description' => 'Kota bersejarah di Maluku, pusat rempah.', 'lat' => -3.6954, 'lng' => 128.1814, 'image' => 'https://picsum.photos/seed/ambon/400/300'],

            // ===== TAMBAHAN 5 TITIK KEMERDEKAAN =====
            ['title' => 'Pertempuran Surabaya', 'year' => 1945, 'category' => 'Kemerdekaan', 'description' => 'Pertempuran besar 10 November 1945 yang menjadi Hari Pahlawan.', 'lat' => -7.2458, 'lng' => 112.7378, 'image' => 'https://picsum.photos/seed/surabaya/400/300'],
            ['title' => 'Bandung Lautan Api', 'year' => 1946, 'category' => 'Kemerdekaan', 'description' => 'Peristiwa pembumihangusan Bandung Selatan untuk mencegah pendudukan Sekutu.', 'lat' => -6.9175, 'lng' => 107.6191, 'image' => 'https://picsum.photos/seed/bandung/400/300'],
            ['title' => 'Palagan Ambarawa', 'year' => 1945, 'category' => 'Kemerdekaan', 'description' => 'Pertempuran sengit pasukan TKR melawan Sekutu di Ambarawa.', 'lat' => -7.2667, 'lng' => 110.4000, 'image' => 'https://picsum.photos/seed/ambarawa/400/300'],
            ['title' => 'Puputan Margarana', 'year' => 1946, 'category' => 'Kemerdekaan', 'description' => 'Pertempuran habis-habisan pasukan Ciung Wanara di Bali.', 'lat' => -8.4167, 'lng' => 115.1333, 'image' => 'https://picsum.photos/seed/margarana/400/300'],
            ['title' => 'Serangan Umum 1 Maret', 'year' => 1949, 'category' => 'Kemerdekaan', 'description' => 'Serangan besar-besaran TNI ke Yogyakarta yang diduduki Belanda.', 'lat' => -7.7972, 'lng' => 110.3688, 'image' => 'https://picsum.photos/seed/yogya/400/300'],
        ];

        return view('map.index', ['locations' => $historicalLocations]);
    }
}
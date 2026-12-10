<?php

namespace App\Http\Controllers;

class EducationController extends Controller
{
    /**
     * Halaman Edukasi Bencana (Dapat diakses oleh User/Murid, Admin, dan Dosen)
     */
    public function index()
    {
        $emergencyNumbers = [
            [
                'nama' => 'Layanan Darurat Nasional',
                'nomor' => '112',
                'kategori' => 'Umum',
                'deskripsi' => 'Nomor darurat terintegrasi bebas pulsa seluruh Indonesia untuk segala kondisi kegawatdaruratan.',
            ],
            [
                'nama' => 'BASARNAS (SAR Nasional)',
                'nomor' => '115',
                'kategori' => 'Evakuasi & Banjir',
                'deskripsi' => 'Pencarian, pertolongan, dan evakuasi korban banjir atau bencana alam berat.',
            ],
            [
                'nama' => 'BNPB (Penanggulangan Bencana)',
                'nomor' => '117',
                'kategori' => 'Informasi Bencana',
                'deskripsi' => 'Pusat komando laporan dan koordinasi penanggulangan bencana alam.',
            ],
            [
                'nama' => 'Pemadam Kebakaran (Damkar)',
                'nomor' => '113',
                'kategori' => 'Penyelamatan',
                'deskripsi' => 'Penanganan kebakaran, penyelamatan hewan berbahaya pascabanjir, dan evakuasi darurat.',
            ],
            [
                'nama' => 'Ambulans / Kemenkes PSC',
                'nomor' => '119',
                'kategori' => 'Medis',
                'deskripsi' => 'Layanan gawat darurat medis, ambulans, dan rujukan rumah sakit terdekat.',
            ],
            [
                'nama' => 'Kepolisian (Polri)',
                'nomor' => '110',
                'kategori' => 'Keamanan',
                'deskripsi' => 'Pengamanan lokasi terdampak bencana dan pengaturan lalu lintas area banjir.',
            ],
            [
                'nama' => 'PLN (Gangguan Listrik)',
                'nomor' => '123',
                'kategori' => 'Kelistrikan',
                'deskripsi' => 'Pelaporan tiang listrik tumbang, kabel putus, atau pemadaman darurat saat banjir.',
            ],
            [
                'nama' => 'Posko Siaga & Klinik Kampus Tel-U',
                'nomor' => '022-7564108',
                'kategori' => 'Kampus Tel-U',
                'deskripsi' => 'Kontak informasi keamanan kampus & layanan kesehatan Telkom Medika (sesuaikan ekstensi posko internal).',
            ],
        ];

        $attributeGuides = [
            [
                'nama' => 'Perahu Karet',
                'ikon' => '🚤',
                'fungsi' => 'Alat transportasi dan evakuasi korban di area banjir dengan ketinggian air dalam atau arus deras.',
                'langkah' => [
                    'Periksa tekanan udara pada tiap ruang (chamber) dan pastikan katup udara tertutup rapat.',
                    'Wajib gunakan Pelampung / Life Jacket sebelum menaiki perahu karet.',
                    'Naik dari sisi tengah perahu secara bergantian dan sebarkan beban penumpang agar seimbang.',
                    'Gunakan dayung secara terkoordinasi dan hindari puing tajam, pagar terendam, atau tiang listrik.',
                ],
            ],
            [
                'nama' => 'Kotak P3K',
                'ikon' => '🧰',
                'fungsi' => 'Wadah perlengkapan medis dasar untuk penanganan luka ringan hingga pertolongan awal sebelum bantuan medis tiba.',
                'langkah' => [
                    'Cuci tangan dengan air bersih/hand sanitizer dan gunakan sarung tangan medis sebelum menyentuh luka.',
                    'Periksa kelengkapan isi: kasa steril, perban, plester, antiseptik (Betadine), gunting, dan obat dasar.',
                    'Bersihkan luka dengan air bersih mengalir lalu oleskan antiseptik di sekitar luka.',
                    'Tutup luka menggunakan kasa steril/perban dan rekatkan dengan plester agar tidak terkontaminasi air banjir.',
                ],
            ],
            [
                'nama' => 'Pelampung / Life Jacket',
                'ikon' => '🦺',
                'fungsi' => 'Menjaga tubuh tetap mengapung di permukaan air saat evakuasi banjir sehingga meminimalkan risiko tenggelam.',
                'langkah' => [
                    'Pilih ukuran pelampung yang sesuai dengan berat dan lingkar badan pengguna.',
                    'Masukkan kedua lengan ke lubang pelampung dan pasang seluruh kunci gesper (buckle) di bagian dada serta pinggang.',
                    'Kencangkan tali pengikat hingga pas (saat ditarik ke atas di bahu, pelampung tidak terangkat melewati dagu).',
                    'Pastikan peluit darurat yang menempel pada pelampung mudah dijangkau untuk memberi sinyal bantuan.',
                ],
            ],
            [
                'nama' => 'Obat-obatan (Paracetamol, Alkohol, Obat Demam, Flu, dll.)',
                'ikon' => '💊',
                'fungsi' => 'Mengatasi keluhan kesehatan ringan akibat paparan hujan, dingin, atau kelelahan selama situasi bencana.',
                'langkah' => [
                    'Paracetamol / Obat Demam: Digunakan untuk menurunkan demam dan meredakan nyeri (ikuti dosis pada kemasan; dewasa umumnya 500 mg tiap 4–6 jam bila perlu, jangan melebihi dosis harian).',
                    'Alkohol 70%: Digunakan untuk mensterilkan alat (seperti gunting/pinset) atau membersihkan kulit utuh di sekitar luka; hindari menuangkan langsung ke luka terbuka dalam.',
                    'Obat Flu / Pilek: Membantu meredakan hidung tersumbat dan bersin akibat kehujanan; perhatikan efek kantuk sebelum mengoperasikan alat.',
                    'Selalu cek tanggal kedaluwarsa, alergi obat pengguna, dan segera rujuk ke klinik/119 bila gejala memburuk.',
                ],
            ],
            [
                'nama' => 'Perban',
                'ikon' => '🩹',
                'fungsi' => 'Membalut luka agar tetap steril, membantu menghentikan perdarahan ringan-sedang, dan menopang sendi yang terkilir.',
                'langkah' => [
                    'Pastikan luka sudah dibersihkan dan ditutup terlebih dahulu dengan kasa steril sebelum dililit perban.',
                    'Lilitkan perban secara rapi dan merata dari bagian yang lebih sempit ke arah jantung.',
                    'Pastikan ikatan tidak terlalu kencang (periksa ujung jari tidak pucat, dingin, atau kesemutan).',
                    'Kunci ujung perban menggunakan plester medis atau pengait perban, dan ganti secara berkala jika basah.',
                ],
            ],
        ];

        $firstAidGuides = [
            [
                'kondisi' => 'Pingsan (Sinkop)',
                'tingkat' => 'Prioritas Tinggi',
                'warna' => 'red',
                'gejala' => 'Penurunan kesadaran tiba-tiba, wajah pucat, keringat dingin, pusing sebelum jatuh.',
                'langkah' => [
                    'Pindahkan korban ke tempat yang aman, teduh, dan memiliki sirkulasi udara baik.',
                    'Baringkan korban telentang dan tinggikan kedua kaki sekitar 30 cm (jangan tinggikan kaki jika ada dugaan cedera kepala/leher/punggung).',
                    'Longgarkan pakaian yang ketat di area leher, dada, dan pinggang.',
                    'Periksa respons dan pernapasan. JANGAN berikan makanan atau minuman saat korban belum sadar penuh.',
                    'Jika korban tidak bernapas atau tidak sadar lebih dari 1–2 menit, segera hubungi 119 / 112.',
                ],
            ],
            [
                'kondisi' => 'Tersedak (Choking)',
                'tingkat' => 'Darurat Napas',
                'warna' => 'red',
                'gejala' => 'Memegangi leher, sulit atau tidak bisa berbicara, batuk melemah, wajah membiru.',
                'langkah' => [
                    'Jika korban masih bisa batuk dengan kuat, biarkan dan dorong korban terus batuk untuk mengeluarkan sumbatan.',
                    'Jika korban tidak bisa bersuara/bernapas (sumbatan total): lakukan 5 kali tepukan punggung (Back Blows) di antara tulang belikat.',
                    'Lanjutkan dengan 5 kali dorongan perut (Heimlich Maneuver): peluk dari belakang, kepalkan tangan sedikit di atas pusar, tarik ke dalam dan ke atas.',
                    'Ulangi bergantian (5 Back Blows + 5 Heimlich) hingga benda keluar atau korban tidak sadar (segera hubungi 119 jika pingsan).',
                ],
            ],
            [
                'kondisi' => 'Demam',
                'tingkat' => 'Perawatan Awal',
                'warna' => 'amber',
                'gejala' => 'Suhu tubuh > 37,5°C, badan terasa panas, menggigil, lemas, atau sakit kepala.',
                'langkah' => [
                    'Pindahkan ke ruangan nyaman yang tidak pengap dan kenakan pakaian tipis yang menyerap keringat.',
                    'Berikan kompres air hangat (bukan air dingin/alkohol) di dahi, ketiak, dan lipatan paha.',
                    'Berikan cairan/air mineral yang cukup agar tidak terjadi dehidrasi.',
                    'Berikan obat penurun panas seperti Paracetamol sesuai dosis aman jika diperlukan.',
                    'Segera periksakan ke dokter/klinik apabila suhu > 39°C, disertai kejang, atau berlangsung lebih dari 3 hari.',
                ],
            ],
            [
                'kondisi' => 'Chilblains (Iritasi Kulit Dingin & Lembap)',
                'tingkat' => 'Paparan Banjir/Dingin',
                'warna' => 'blue',
                'gejala' => 'Bercak kemerahan/keunguan pada jari tangan/kaki, terasa gatal, perih, atau bengkak setelah terpapar dingin & basah.',
                'langkah' => [
                    'Segera lepas sepatu, kaus kaki, atau pakaian yang basah dan dingin.',
                    'Hangatkan area yang terdampak secara perlahan menggunakan selimut kering atau suhu ruangan hangat.',
                    'JANGAN merendam di air panas langsung, mendekatkan ke api, atau menggosok kulit dengan keras.',
                    'Jaga kulit tetap bersih dan kering; hindari menggaruk bagian yang gatal agar tidak timbul luka/infeksi.',
                ],
            ],
            [
                'kondisi' => 'Frostbite (Radang Dingin Ekstrem)',
                'tingkat' => 'Prioritas Tinggi',
                'warna' => 'blue',
                'gejala' => 'Kulit pucat keabu-abuan/putih kekuningan, mati rasa (kebas), terasa keras atau kaku seperti lilin.',
                'langkah' => [
                    'Pindahkan korban ke tempat yang hangat dan lepas pakaian basah serta perhiasan/cincin sebelum bengkak.',
                    'Hangatkan area perlahan menggunakan air hangat suam-suam kuku (37–39°C) selama 20–30 menit atau kehangatan tubuh.',
                    'JANGAN memijat/menggosok kulit yang beku dan JANGAN memecahkan lepuh (blister) yang muncul.',
                    'Setelah menghangat, balut longgar dengan kain/perban steril kering dan segera bawa ke fasilitas medis (119).',
                ],
            ],
            [
                'kondisi' => 'Heatstroke (Serangan Panas)',
                'tingkat' => 'Darurat Medis',
                'warna' => 'orange',
                'gejala' => 'Suhu tubuh sangat tinggi (> 40°C), kulit panas dan merah, pusing berat, bingung/linglung, hingga pingsan.',
                'langkah' => [
                    'Segera hubungi 119 / 112 dan pindahkan korban ke tempat teduh atau ber-AC.',
                    'Lepaskan lapisan pakaian luar yang tebal agar panas tubuh cepat keluar.',
                    'Dinginkan tubuh secepat mungkin: kompres basah/dingin di leher, ketiak, dan selangkangan, serta kipasi tubuh korban.',
                    'Jika korban sadar penuh dan tidak muntah, berikan minum air mineral secara perlahan; jika tidak sadar, posisikan miring mantap.',
                ],
            ],
        ];

        return view('edukasi.index', compact('emergencyNumbers', 'attributeGuides', 'firstAidGuides'));
    }
}
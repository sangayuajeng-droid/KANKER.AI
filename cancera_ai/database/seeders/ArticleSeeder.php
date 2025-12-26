<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel agar data lama yang sedikit itu hilang
        DB::table('articles')->truncate();

        $articles = [
            [
                'title' => 'Mengenal Gejala Awal Kanker Payudara & Cara SADARI',
                'category' => 'Pencegahan',
                'excerpt' => 'Jangan tunggu sakit. Pelajari metode SADARI (Periksa Payudara Sendiri) dan kenali tanda fisik yang sering diabaikan.',
                'content' => "Kanker payudara adalah salah satu jenis kanker yang paling umum diderita wanita di seluruh dunia. Namun, kabar baiknya adalah tingkat kesembuhan sangat tinggi jika penyakit ini dideteksi sejak dini.\n\n" .
                             "Salah satu cara paling efektif untuk deteksi dini adalah dengan metode SADARI (Periksa Payudara Sendiri) yang sebaiknya dilakukan setiap bulan, 7-10 hari setelah menstruasi.\n\n" .
                             "Berikut adalah tanda-tanda fisik yang harus Anda waspadai:\n" .
                             "1. Benjolan: Raba apakah ada benjolan keras di dalam payudara atau di area ketiak. Benjolan ini biasanya tidak terasa sakit.\n" .
                             "2. Perubahan Kulit: Perhatikan apakah ada kulit yang mengkerut seperti kulit jeruk (peau d'orange), kemerahan, atau bersisik.\n" .
                             "3. Perubahan pada Puting: Waspadai jika puting tertarik ke dalam (retraksi), terasa sakit, atau mengeluarkan cairan yang tidak normal (seperti darah atau nanah).\n" .
                             "4. Perubahan Ukuran: Perhatikan jika ada pembengkakan atau perubahan bentuk yang signifikan pada salah satu payudara.\n\n" .
                             "Jika Anda menemukan salah satu dari tanda di atas, jangan panik, namun segeralah berkonsultasi dengan dokter untuk pemeriksaan lebih lanjut seperti USG atau Mammografi.",
            ],
            [
                'title' => 'Revolusi AI: Bagaimana Teknologi Membantu Deteksi Kanker?',
                'category' => 'Teknologi',
                'excerpt' => 'Kecerdasan buatan kini mampu membaca hasil rontgen lebih cepat dari manusia. Simak bagaimana Cancera.AI bekerja.',
                'content' => "Dunia medis sedang mengalami revolusi besar berkat kehadiran Artificial Intelligence (AI) atau Kecerdasan Buatan. Dalam konteks onkologi (kanker), AI bukan lagi sekadar fiksi ilmiah, melainkan alat bantu vital bagi para dokter.\n\n" .
                             "Bagaimana cara kerjanya? AI dilatih menggunakan jutaan gambar medis, mulai dari hasil MRI, CT Scan, hingga biopsi jaringan. Sistem seperti Cancera.AI dapat mengenali pola mikroskopis yang mungkin terlewatkan oleh mata manusia karena kelelahan atau bias visual.\n\n" .
                             "Keunggulan utama AI dalam deteksi kanker meliputi:\n" .
                             "- Kecepatan: AI dapat memproses ribuan data pasien dalam hitungan detik.\n" .
                             "- Akurasi Dini: AI mampu mendeteksi anomali sel pada tahap yang sangat awal (stadium 0 atau 1), di mana peluang kesembuhan masih di atas 90%.\n" .
                             "- Personalisasi: AI membantu dokter merancang rencana pengobatan yang spesifik berdasarkan data genetik pasien.\n\n" .
                             "Meskipun canggih, AI tidak menggantikan peran dokter. Ia berfungsi sebagai 'asisten super' yang memberikan opini kedua (second opinion) yang objektif dan berbasis data.",
            ],
            [
                'title' => '7 Makanan Super (Superfood) Penangkal Sel Kanker',
                'category' => 'Tips Kesehatan',
                'excerpt' => 'Dapur Anda adalah farmasi terbaik. Temukan daftar makanan kaya antioksidan yang wajib ada di piring Anda.',
                'content' => "Apa yang kita makan memiliki dampak langsung pada kemampuan tubuh melawan penyakit. Pola makan yang kaya akan antioksidan dapat membantu menetralkan radikal bebas yang merusak DNA sel dan memicu kanker.\n\n" .
                             "Berikut adalah 7 makanan super yang direkomendasikan para ahli gizi:\n" .
                             "1. Brokoli & Sayuran Cruciferous: Mengandung sulforaphane, senyawa yang terbukti dapat memperlambat pertumbuhan tumor.\n" .
                             "2. Buah Beri (Blueberry/Stroberi): Kaya akan vitamin C dan antioksidan kuat yang melindungi sel dari kerusakan.\n" .
                             "3. Tomat: Sumber likopen terbaik, terutama jika dimasak. Likopen dikaitkan dengan penurunan risiko kanker prostat.\n" .
                             "4. Teh Hijau: Mengandung EGCG (epigallocatechin gallate) yang memiliki sifat anti-inflamasi dan anti-kanker.\n" .
                             "5. Kunyit: Senyawa aktifnya, kurkumin, adalah anti-inflamasi alami yang sangat kuat.\n" .
                             "6. Bawang Putih: Mengandung senyawa sulfur yang dapat merangsang pertahanan kekebalan tubuh alami terhadap kanker.\n" .
                             "7. Ikan Berlemak (Salmon/Sarden): Kaya Omega-3 yang membantu mengurangi peradangan kronis dalam tubuh.\n\n" .
                             "Mulailah mengintegrasikan bahan-bahan ini ke dalam menu harian Anda untuk investasi kesehatan jangka panjang.",
            ],
            [
                'title' => 'Mengapa Olahraga Rutin "Membunuh" Risiko Kanker?',
                'category' => 'Tips Kesehatan',
                'excerpt' => 'Bukan sekadar untuk kurus. Aktivitas fisik membantu mengatur hormon dan sistem imun tubuh secara alami.',
                'content' => "Seringkali kita malas berolahraga karena alasan sibuk. Namun, tahukah Anda bahwa gaya hidup sedenter (kurang gerak) adalah salah satu faktor risiko utama kanker?\n\n" .
                             "Olahraga memiliki mekanisme biologis langsung dalam mencegah kanker:\n" .
                             "Pertama, Mengontrol Berat Badan. Obesitas diketahui meningkatkan risiko 13 jenis kanker. Jaringan lemak berlebih dapat memproduksi hormon estrogen dan insulin berlebih yang memicu pertumbuhan sel kanker.\n\n" .
                             "Kedua, Meningkatkan Sirkulasi Limfatik. Tidak seperti darah yang dipompa jantung, sistem getah bening (limfa) hanya mengalir jika otot kita bergerak. Sistem ini penting untuk membuang racun dari tubuh.\n\n" .
                             "Ketiga, Menyeimbangkan Hormon. Aktivitas fisik membantu menurunkan kadar insulin dan faktor pertumbuhan mirip insulin (IGF-1) yang sering dikaitkan dengan perkembangan tumor.\n\n" .
                             "Rekomendasi: Lakukan aktivitas fisik intensitas sedang minimal 150 menit per minggu. Ini bisa berupa jalan cepat, berenang, atau bersepeda. Konsistensi lebih penting daripada intensitas.",
            ],
            [
                'title' => 'Harapan Baru: Perkembangan Vaksin Kanker Berbasis mRNA',
                'category' => 'Berita',
                'excerpt' => 'Teknologi yang sama dengan vaksin COVID-19 kini digunakan untuk melatih tubuh menyerang sel tumor.',
                'content' => "Dunia sains sedang menyaksikan terobosan besar. Teknologi mRNA, yang menjadi pahlawan di masa pandemi COVID-19, kini dialihkan untuk melawan musuh yang lebih tua: Kanker.\n\n" .
                             "Vaksin kanker ini bekerja dengan cara yang unik. Berbeda dengan vaksin tradisional yang mencegah virus masuk, vaksin kanker terapeutik ini diberikan kepada orang yang *sudah* menderita kanker.\n\n" .
                             "Caranya? Ilmuwan mengambil sampel sel kanker pasien, memetakan DNA-nya, dan menciptakan vaksin mRNA yang spesifik. Saat disuntikkan, vaksin ini bertugas 'mengajarkan' sistem imun pasien untuk mengenali protein unik pada sel kanker tersebut dan menyerangnya, tanpa merusak sel sehat di sekitarnya.\n\n" .
                             "Uji klinis awal untuk kanker kulit (melanoma) dan kanker pankreas menunjukkan hasil yang sangat menjanjikan. Meski masih dalam tahap pengembangan, ini adalah secercah harapan bahwa di masa depan, kanker bisa diobati dengan sistem imun kita sendiri.",
            ],
            [
                'title' => 'Kesehatan Mental: Pondasi Penting Selama Pengobatan',
                'category' => 'Pencegahan',
                'excerpt' => 'Stres kronis dapat melemahkan imun. Simak tips menjaga kewarasan dan semangat di tengah diagnosis.',
                'content' => "Menerima diagnosis kanker atau mendampingi keluarga yang sakit adalah beban mental yang luar biasa berat. Seringkali, fokus kita hanya pada pengobatan fisik (kemoterapi/operasi), padahal kesehatan mental memegang peran kunci dalam kesembuhan.\n\n" .
                             "Stres kronis memicu tubuh memproduksi hormon kortisol secara terus-menerus. Kadar kortisol yang tinggi dapat menekan sistem kekebalan tubuh, padahal sistem imunlah yang kita butuhkan untuk melawan sel kanker.\n\n" .
                             "Tips menjaga kesehatan mental bagi pasien dan pendamping:\n" .
                             "1. Validasi Perasaan: Wajar untuk merasa marah, takut, atau sedih. Jangan memaksakan diri untuk selalu 'positif' setiap saat (toxic positivity).\n" .
                             "2. Cari Komunitas: Bergabung dengan support group survivor kanker bisa memberikan rasa senasib dan mengurangi isolasi sosial.\n" .
                             "3. Teknik Relaksasi: Meditasi, latihan pernapasan dalam, atau yoga dapat membantu menurunkan kadar kortisol secara alami.\n" .
                             "4. Batasi Informasi: Terlalu banyak membaca berita negatif (doomscrolling) dapat meningkatkan kecemasan. Fokuslah pada informasi dari dokter Anda.\n\n" .
                             "Ingat, meminta bantuan psikolog atau psikiater bukanlah tanda kelemahan, melainkan strategi cerdas untuk memperkuat pertahanan tubuh.",
            ],
        ];

        foreach ($articles as $article) {
            DB::table('articles')->insert([
                'title' => $article['title'],
                'slug' => Str::slug($article['title']) . '-' . Str::random(5),
                'excerpt' => $article['excerpt'],
                'content' => $article['content'],
                'image' => null, // Biarkan null, sistem view akan menghandle placeholder
                'category' => $article['category'],
                'author' => 'Dr. Cancera AI',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
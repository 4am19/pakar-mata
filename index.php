<?php
session_start();
require_once 'config.php';

// Tangani form submission
$form_submitted = false;
$form_message = "";
$form_type = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jadwal_form'])) {
    // Validasi input
    $nama = isset($_POST['nama']) ? escapeString($_POST['nama']) : '';
    $tanggal = isset($_POST['tanggal']) ? escapeString($_POST['tanggal']) : '';
    $jam = isset($_POST['jam']) ? escapeString($_POST['jam']) : '';
    $lokasi = isset($_POST['lokasi']) ? escapeString($_POST['lokasi']) : '';
    
    if ($nama && $tanggal && $jam && $lokasi) {
        // Insert ke database
        $sql = "INSERT INTO jadwal_temu (nama, tanggal, jam, lokasi, status) 
                VALUES ('$nama', '$tanggal', '$jam', '$lokasi', 'pending')";
        
        if ($conn->query($sql) === TRUE) {
            $form_submitted = true;
            $form_type = "success";
            $form_message = "Jadwal temu Anda berhasil dibuat! Kami akan menghubungi Anda segera.";
        } else {
            $form_submitted = true;
            $form_type = "error";
            $form_message = "Error: " . $conn->error;
        }
    } else {
        $form_submitted = true;
        $form_type = "error";
        $form_message = "Semua field harus diisi!";
    }
}

// Data FAQ
$faq_items = [
    [
        'id' => 1,
        'title' => 'Pemeriksaan Kelainan Penglihatan',
        'content' => 'Ini tentu saja pemeriksaan yang paling penting. Semua pemakai kacamata familiar dengan tes ini. Ahli optik meminta Anda membaca huruf atau angka dan mengidentifikasi arah bukaan pada cincin khusus (cincin Landolt) – masing-masing dengan ukuran berbeda pada permukaan proyeksi. Ahli optik memeriksa ukuran berbagai elemen sehingga Anda dapat mengidentifikasinya tanpa kesulitan. Proses yang dikenal sebagai refraksi subjektif juga dilakukan setelah ini oleh ahli optik. Setelah berbagai lensa dengan kekuatan berbeda dimasukkan ke dalam alat yang dikenal sebagai bingkai percobaan, kami menunjukkan apakah kami melihat lebih baik atau lebih buruk dengan setiap lensa. Ahli optik mulai mengoptimalkan lensa terlebih dahulu untuk satu mata, lalu untuk mata lainnya. Kemudian penting untuk memeriksa interaksi mata dengan menggunakan tes binokular. Tes lain juga dapat digunakan untuk mengidentifikasi suatu kondisi yang dikenal sebagai heteroforia terkait, yang kemudian dapat dikoreksi dan, dalam beberapa kasus, diobati.
Di Bagian 1 pemeriksaan online gratis kami, kami mensimulasikan pengujian kinerja visual Anda di layar. Ini tidak dimaksudkan sebagai pengganti tes yang dilakukan oleh ahli optik Anda. Namun, Anda akan mendapatkan gambaran awal tentang kualitas penglihatan Anda.
Selama pemeriksaan mata, daya refraksi yang diperlukan untuk mengoreksi penglihatan yang cacat ditentukan tanpa akomodasi (adaptasi otomatis mata terhadap berbagai jarak).
'
    ],
    [
        'id' => 2,
        'title' => 'Pemeriksaan Penglihatan Kontras',
        'content' => 'Awalnya, Anda mungkin berpikir bahwa tes ini tidak terlalu penting. Namun, penglihatan kontras sangat penting untuk kenyamanan penglihatan. Jika kita tidak dapat membedakan perbedaan dalam kontras, kelelahan mata mungkin hasilnya. Kita semua tahu bagaimana rasanya ketika kontras tidak diatur dengan benar di layar komputer kita, atau jika kita mencoba membaca dalam cahaya yang buruk.

Memeriksa penglihatan kontras penting untuk mengidentifikasi perubahan apa pun yang terjadi pada penglihatan kita. Perubahan sensitivitas kontras dapat, misalnya, menjadi indikasi glaukoma.

Di  Bagian 2  pemeriksaan penyaringan online kami mensimulasikan penglihatan kontras. Tes ini mungkin memberi Anda indikasi awal bahwa penglihatan kontras Anda tidak sebaik yang seharusnya. Ahli kacamata Anda akan dengan senang hati menyelidiki hal ini secara lebih rinci.'
    ],
    [
        'id' => 3,
        'title' => 'Tes Penglihatan Warna',
        'content' => 'Apa yang kita kenal sebagai "buta warna" memengaruhi lebih banyak pria daripada wanita. Ini adalah cacat genetik yang memengaruhi hingga 180 juta orang di seluruh dunia. Berbagai jenis lensa tersedia.
Orang dengan kondisi ini hanya memiliki kemampuan terbatas untuk mengenali warna-warna tertentu. Semua sel sensorik – kerucut merah, hijau, dan biru – terdapat di dalam retina, tetapi beberapa di antaranya tidak berfungsi dengan baik. Bentuk paling umum dari kondisi ini adalah kebutaan merah/hijau.
Buta warna parsial: Pada bentuk gangguan ini, beberapa sel sensorik tidak ada sama sekali atau tidak berfungsi. Orang yang terkena hanya memiliki dua jenis reseptor yang masih berfungsi. Akibatnya: penglihatan warna terganggu secara signifikan. Hal ini terkadang bisa berbahaya, terutama bagi pengemudi mobil yang buta warna merah dan buta warna merah. Saat berkabut, misalnya, mereka hanya melihat warna hitam, bukan lampu belakang kendaraan berwarna merah di depan mereka.
Buta warna total: Gangguan yang dikenal sebagai akromatopsia sangat langka. Orang dengan kondisi ini tidak dapat melihat nuansa warna sama sekali.
Untuk mendiagnosis kondisi tersebut, profesional perawatan mata menggunakan tiga tes berbeda: pelat pseudoisokromatik, tes Farnsworth, dan anomaloskop Nagel.'
    ],
    [
        'id' => 4,
        'title' => 'Pemeriksaan Astigmatisme',
        'content' => 'Astigmatisme adalah jenis kesalahan bias mata manusia di mana titik fokus tidak merata di sepanjang meridian. Seperti kesalahan bias lainnya, astigmatisme dapat berubah secara bertahap misalnya seiring bertambahnya usia. Gejala astigmatisme dapat berupa kelelahan mata, sakit kepala, atau kesulitan mengemudi di malam hari. Astigmatisme dapat diperbaiki dengan kacamata atau kontak yang dipasang dengan benar.
Di  Bagian 4  anda dapat memeriksa mata Anda untuk Astigmatisme. Pemeriksaan tersebut memberikan simbol yang berisi kelompok garis hitam dengan orientasi berbeda. Garis-garis ini dirancang untuk muncul dalam nuansa abu-abu yang berbeda jika mata Anda memiliki beberapa astigmatisme. Tugas Anda adalah untuk menunjukkan apakah Anda melihat berbeda tajam/hitam yang merupakan tanda pertama untuk astigmatisme.'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes Kesehatan Mata Online Gratis - VisiHealth</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #e0e7ff 0%, #f0f9ff 100%);
        }

        .hero-bg {
            background: linear-gradient(180deg, #f0f9ff 0%, #e0e7ff 50%, #f0f9ff 100%);
        }

        .accordion-button {
            cursor: pointer;
            transition: all 0.3s ease;
            user-select: none;
        }

        .accordion-button:hover {
            background-color: #f3f4f6;
        }

        .accordion-button.active {
            color: #3b82f6;
            font-weight: 600;
        }

        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .accordion-content.open {
            max-height: 500px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(63, 81, 181, 0.3);
        }

        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #3b82f6;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .alert {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .hero-content {
                padding: 20px;
            }

            .hero-image {
                display: none;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header/Navbar -->
    <header class="sticky top-0 z-50 bg-white shadow-sm">
        <nav class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <!-- Logo -->
             
            <div class="flex items-center space-x-2">
                <img src="assets/logo.png" alt="logo">
            </div>

            <!-- Nav Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="#" class="nav-link text-gray-700 font-medium">Beranda</a>
                <a href="#informasi" class="nav-link text-gray-700 font-medium">Informasi</a>
                <a href="#tes" class="nav-link text-gray-700 font-medium">Tes</a>
                <a href="#jadwal" class="nav-link text-gray-700 font-medium">Jadwal</a>
                <!-- <a href="admin/dashboard.php" class="nav-link text-gray-700 font-medium">Admin</a> -->
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center space-x-3">
                <a href="login.php" class="hidden sm:px-6 sm:py-2 sm:text-gray-700 sm:font-medium sm:inline-block hover:text-blue-600 transition">
                    Login</a>
                <!-- <button 
                </button> -->
                <a href="register.php" class="px-6 py-2 bg-gradient-to-r from-indigo-300 to-blue-300 text-white font-medium rounded-full hover:shadow-lg transition">
                    Daftar
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden p-2" onclick="toggleMobileMenu()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </nav>
    </header>

    <!-- Hero Section -->
 <section class="hero-bg py-20 md:py-18 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <!-- Left Content -->
      <div class="hero-content space-y-6">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
          Test Kesehatan Mata Online Gratis!
        </h1>
        <p class="text-lg text-gray-700 leading-relaxed">
          Dapatkan pemeriksaan kesehatan mata berkualitas dari kenyamanan rumah Anda. Deteksi dini kelainan mata dan dapatkan rekomendasi ahli.
        </p>
        <button class="btn-primary px-8 py-4 text-white font-bold rounded-lg inline-block">
          Mulai Test Sekarang
        </button>
      </div>

      <!-- Right Image -->
      <div class="hero-image relative w-full h-96 flex justify-center items-center">
        <img
          src="assets/dokter.png"
          alt="dok"
          class="w-full h-200 object-contain"
        />
      </div>
    </div>
  </div>
</section>


    <!-- Informasi Section -->
    <section id="informasi" class="py-8 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="mb-12 pb-8 border-b-4 border-blue-400">
                <h2 class="text-2xl font-bold text-gray-900">Informasi</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <img src="assets/tes.png" alt="tes">
                    <svg viewBox="0 0 1000 255" class="w-full max-w-xs">
                    </svg>
                </div>

                <div class="space-y-6">
                    <h3 class="text-2xl font-bold text-gray-900">Periksa penglihatan anda secara online</h3>
                    <p class="text-gray-700 leading-relaxed">
                        Penglihatan yang lebih baik juga berarti kualitas hidup yang lebih baik, karena penglihatan adalah organ sensorik terpenting kita. 
            80 persen kesan yang kita terima dari lingkungan sekitar diperoleh melalui mata. Mata disebut "jendela dunia" karena alasan yang sangat baik. 
            Memeriksakan mata secara teratur oleh ahli optik yang berkualifikasi harus menjadi bagian integral dari perawatan kesehatan preventif. 
            Tidak hanya untuk diri sendiri, tetapi juga untuk keselamatan orang lain jika Anda mengemudi di jalan raya, misalnya. Secara umum, jika kita tidak memiliki masalah mata yang ada atau diketahui, kita harus memeriksakan mata kita setiap dua tahun sekali.
                    </p>

                    <div class="space-y-4">
                        <h3 class="text-2xl font-bold text-gray-900">Kapan anda harus memeriksa kesehatan mata anda?</h3>
    
                        <h4 class="font-bold text-gray-900">Orang dewasa (tanpa masalah mata yang ada atau diketahui) harus memeriksakan matanya secara teratur</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">berusia antara 20 dan 39 tahun setidaknya 5-10 kali selama periode ini</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">sejak usia 40 tahun ke atas: sekali setiap 2-3 tahun</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">mulai usia 65 tahun ke atas setiap 1-2 tahun.</span>
                            </li>
                           
                        </ul>
                        <h4 class="font-bold text-gray-900">Anak-anak harus memeriksakan matanya secara teratur ke ahli optik:</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">Pemeriksaan pertama: paling lambat berusia antara 2 dan 3 1/2 tahun </span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">Ujian kedua: sebelum mereka mulai sekolah</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">Kemudian setiap dua tahun-bahkan jika mereka tidak memiliki masalah mata yang jelas-untuk memastikan bahwa sinyal peringatan dini terhadap setiap penurunan penglihatan mereka terdeteksi pada tahap awal.</span>
                            </li>
                            <li class="flex items-start space-x-3">
                                <span class="text-blue-500 font-bold mt-1">•</span>
                                <span class="text-gray-700">Semua bayi prematur dan semua anak yang orang tua atau saudara kandungnya juling atau memiliki gangguan penglihatan berat harus diperiksa sedini mungkin – antara usia  6 dan 12 bulan  – dan kemudian secara teratur setelahnya.</span>
                           
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 bg-gradient-to-b from-white to-indigo-50">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Pemeriksaan apa saja yang tersedia?</h2>

            <div class="space-y-3">
                <?php foreach ($faq_items as $item): ?>
                <div class="border-b border-gray-200">
                    <button class="accordion-button w-full py-4 px-6 flex items-center justify-between text-left font-semibold text-gray-900" 
                            onclick="toggleAccordion(<?= $item['id'] ?>)">
                        <span class="flex items-center space-x-3">
                            <span><?= $item['id'] ?>.</span>
                            <span><?= $item['title'] ?></span>
                        </span>
                        <svg class="w-5 h-5 transition-transform" id="icon-<?= $item['id'] ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </button>
                    <div class="accordion-content overflow-hidden" id="content-<?= $item['id'] ?>">
                        <p class="px-6 pb-4 text-gray-700"><?= $item['content'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Tes Mata Section -->
    <section id="tes" class="py-16 bg-gradient-to-b from-indigo-50 to-white">
        <div class="max-w-4xl mx-auto px-4">
            <div class="mb-8 pb-4 border-b-4 border-blue-400">
                <h2 class="text-2xl font-bold text-gray-900">Tes Mata</h2>
            </div>

            <div class="text-center mb-8">
                <p class="text-gray-700">Mulai tes mata Anda sekarang dan dapatkan hasil dalam beberapa menit</p>
            </div>

            <div class="text-center mb-8">
                <img src="assets/teslogo.png" alt="tes" viewBox="0 0 150 150" class="w-26 h-40 mx-auto mb-4">
                
            </div>

            <button class="block mx-auto px-8 py-3 btn-primary text-white font-bold rounded-lg mb-8">
                Mulai seluruh Test
            </button>

            <div class="grid md:grid-cols-2 gap-4">
                <button class="p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800">
                    Pemeriksaan Kelainan Penglihatan
                </button>
                <button class="p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800">
                    Pemeriksaan Penglihatan Kontras
                </button>
                <button class="p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800">
                    Pemeriksaan Astigmatisme
                </button>
                <button class="p-4 border-2 border-gray-200 rounded-lg hover:bg-blue-50 transition font-semibold text-gray-800">
                    Tes Buta Warna
                </button>
            </div>
        </div>
    </section>

    <!-- Jadwal Temu Section -->
    <section id="jadwal" class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-gray-900 mb-12">Jadwal Temu</h2>

            <?php if ($form_submitted): ?>
            <div class="mb-8 alert p-4 rounded-lg <?= $form_type === 'success' ? 'bg-green-100 border border-green-400 text-green-700' : 'bg-red-100 border border-red-400 text-red-700' ?>">
                <?= $form_message ?>
            </div>
            <?php endif; ?>

            <div class="grid md:grid-cols-2 gap-12">
                <!-- Form -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">LOPLOPMATA</h3>
                    
                    <form method="POST" class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Pasien</label>
                            <input type="text" name="nama" placeholder="Masukkan nama lengkap Anda" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal</label>
                            <input type="date" name="tanggal" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu</label>
                            <input type="time" name="jam" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                                   required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Layanan</label>
                            <select name="lokasi" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400" 
                                    required>
                                    <option value="">Pilih Layanan</option>
                                    <option value="Pemeriksaan Mata Umum">Pemeriksaan Mata Umum</option>
                                    <option value="Konsultasi Kacamata">Konsultasi Kacamata</option>
                                    <option value="Tes Mata Komprehensif">Tes Mata Komprehensif</option>
                                    <option value="Lensa Kontak">Lensa Kontak</option>
                            </select>
                        </div>

                        <input type="hidden" name="jadwal_form" value="1">

                        <button class="block mx-auto px-8 py-3 btn-primary text-white font-bold rounded-lg mb-8">
                            Buat Jadwal</button>
                    </form>
                </div>

                <!-- Image -->
                <div>
                    <svg viewBox="0 0 400 90" class="w-full max-w-xs">
                        <img src="assets/jadwal.png" alt="jadwal">
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>© 2024 VisiHealth - Tes Kesehatan Mata Online Gratis. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        function toggleAccordion(id) {
            const content = document.getElementById(`content-${id}`);
            const icon = document.getElementById(`icon-${id}`);
            const button = event.target.closest('.accordion-button');

            // Close all other accordion items
            document.querySelectorAll('.accordion-content').forEach(el => {
                if (el.id !== `content-${id}`) {
                    el.classList.remove('open');
                }
            });

            document.querySelectorAll('.accordion-button').forEach(btn => {
                if (btn !== button) {
                    btn.classList.remove('active');
                }
            });

            // Toggle current item
            content.classList.toggle('open');
            button.classList.toggle('active');
            
            // Rotate icon
            if (icon) {
                icon.style.transform = content.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0)';
            }
        }

        function toggleMobileMenu() {
            const navLinks = document.querySelector('.nav-links');
            if (navLinks) {
                navLinks.classList.toggle('hidden');
            }
        }
    </script>
</body>
</html>
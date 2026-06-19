<?php
/**
 * Pertemuan 4 - Web Portofolio (CSS + Backend + CRUD)
 * Nama : Muhammad Rezidan
 * NPM  : 243510668
 * Kelas: 4G
 */
include 'koneksi.php';

$status = isset($_GET['status']) ? $_GET['status'] : '';
$statusMessage = '';
$statusClass   = '';

if ($status === 'sukses') {
    $statusMessage = '✅ Pesan berhasil dikirim ke email dan tersimpan di database!';
    $statusClass   = 'success';
} elseif ($status === 'sukses_db') {
    $statusMessage = '✅ Pesan tersimpan di database. (Email gagal terkirim, cek konfigurasi SMTP)';
    $statusClass   = 'success';
} elseif ($status === 'gagal') {
    $statusMessage = 'Maaf, terjadi kesalahan. Silakan coba lagi.';
    $statusClass   = 'error';
} elseif ($status === 'kosong') {
    $statusMessage = 'Mohon lengkapi semua kolom sebelum mengirim pesan.';
    $statusClass   = 'error';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Muhammad Rezidan - Mahasiswa TI UIR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.33.0/dist/tabler-icons.min.css">
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>

<!-- ===== LOGO (top left) ===== -->
<a href="#hero" class="glass-logo">✦ <span>My</span>Portfolio</a>

<!-- ===== DARK MODE TOGGLE (top right) ===== -->
<button id="theme-toggle" class="glass-theme-btn">🌙 Dark</button>

<!-- ===== LIQUID GLASS TAB BAR ===== -->
<nav class="glass-tabbar" id="glassTabbar" aria-label="Navigasi utama">
    <!-- sliding pill indicator -->
    <div class="glass-tabbar-pill" id="tabPill"></div>

    <a href="#hero"      class="glass-tab active" data-tab="hero">
        <i class="ti ti-home" aria-hidden="true"></i>
        <span>Home</span>
    </a>
    <a href="#about"     class="glass-tab" data-tab="about">
        <i class="ti ti-user" aria-hidden="true"></i>
        <span>Tentang</span>
    </a>
    <a href="#education" class="glass-tab" data-tab="education">
        <i class="ti ti-school" aria-hidden="true"></i>
        <span>Pendidikan</span>
    </a>
    <a href="#contact"   class="glass-tab" data-tab="contact">
        <i class="ti ti-mail" aria-hidden="true"></i>
        <span>Kontak</span>
    </a>
    <a href="#todo-app"  class="glass-tab" data-tab="todo-app">
        <i class="ti ti-checkbox" aria-hidden="true"></i>
        <span>Todo</span>
    </a>
</nav>

<!-- ===== HERO ===== -->
<section id="hero" class="hero-wrapper">
    <div class="hero-cloud hc-1">☁</div>
    <div class="hero-cloud hc-2">☁</div>
    <div class="hero-cloud hc-3">☁</div>
    <div class="hero-cloud hc-4">☁</div>
    <div class="hero-cloud hc-5">☁</div>
    <div class="hero-sparkle hs-1">✦</div>
    <div class="hero-sparkle hs-2">✦</div>
    <div class="hero-sparkle hs-3">✦</div>

    <div class="hero-content">
        <div class="hero-left">
            <h1 class="hero-name">
                <span class="name-line1">Muhammad</span>
                <span class="name-highlight">Rezidan</span>
            </h1>
            <p class="hero-desc">
                Mengubah ide menjadi pengalaman digital yang menarik ✦ Spesialisasi di bidang
                Web Development, Backend PHP &amp; MySQL, dan desain antarmuka modern.
            </p>
            <div class="hero-btns">
                <a href="#education" class="btn-primary ripple-btn">Lihat Riwayat</a>
                <a href="#contact"   class="btn-outline ripple-btn">Kontak Saya</a>
            </div>
        </div>

        <div class="hero-right">
            <div class="photo-ring">
                <div class="photo-dashed-border"></div>
                <?php if (file_exists('foto_profil.jpg')): ?>
                    <img src="foto_profil.jpg" alt="Foto Profil" class="hero-photo">
                <?php elseif (file_exists('rezidan.png')): ?>
                    <img src="rezidan.png" alt="Foto Profil" class="hero-photo">
                <?php else: ?>
                    <div class="avatar-fallback-hero">MR</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ===== MAIN SECTIONS ===== -->
<div class="page-body">
    <div class="section-cloud">☁</div>

    <main class="container">

        <article id="about" class="card about-section reveal">
            <h2 class="sec-title">Tentang Saya</h2>
            <p>Saya adalah mahasiswa Teknik Informatika yang sedang mendalami teknologi pengembangan web, khususnya di sisi backend menggunakan PHP dan MySQL serta sisi frontend menggunakan HTML5, CSS3, dan JavaScript.</p>
        </article>

        <section id="education" class="card reveal">
            <h2 class="sec-title">Riwayat Pendidikan</h2>
            <table class="edu-table">
                <thead>
                    <tr>
                        <th>Tahun</th><th>Institusi</th><th>Jurusan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2024 – Sekarang</td>
                        <td>Universitas Islam Riau</td>
                        <td>Teknik Informatika</td>
                    </tr>
                    <tr>
                        <td>2021 – 2023</td>
                        <td>SMK Yuppentek 7 Tangerang</td>
                        <td>TKJ</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="contact" class="card contact-section reveal">
            <h2 class="sec-title">Hubungi Saya</h2>
            <?php if ($statusMessage): ?>
                <div class="form-status <?php echo $statusClass; ?>">
                    <?php echo htmlspecialchars($statusMessage); ?>
                </div>
            <?php endif; ?>
            <form action="proses_kontak.php" method="POST">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="contoh@email.com" required>
                </div>
                <div class="form-group">
                    <label for="pesan">Pesan</label>
                    <textarea id="pesan" name="pesan" rows="4" placeholder="Tulis pesan Anda di sini" required></textarea>
                </div>
                <button type="submit" name="kirim_pesan" class="btn-submit ripple-btn">Kirim Pesan ♡</button>
            </form>
        </section>

        <section id="todo-app" class="card todo-wrapper reveal">
            <h2 class="sec-title">My Tasks</h2>
            <form action="proses_todo.php" method="POST" class="todo-input-group">
                <input type="text" name="task_text" placeholder="Tambah task baru..." required>
                <button type="submit" name="add_task" class="ripple-btn">Add ✦</button>
            </form>
            <ul id="todo-list">
                <?php
                $query = mysqli_query($conn, "SELECT * FROM todos ORDER BY id DESC");
                if (mysqli_num_rows($query) > 0):
                    $i = 0;
                    while ($row = mysqli_fetch_assoc($query)):
                        $done = ($row['completed'] == 1);
                        $textClass = $done ? 'done' : '';
                        $jsSafe = htmlspecialchars(json_encode($row['task_text'], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                        $delay = $i * 55;
                ?>
                    <li class="todo-item" style="animation-delay:<?php echo $delay; ?>ms">
                        <a href="proses_todo.php?toggle=<?php echo $row['id']; ?>&status=<?php echo $row['completed']; ?>"
                           class="todo-text <?php echo $textClass; ?>"
                           style="text-decoration:none;color:inherit;">
                            <?php echo htmlspecialchars($row['task_text']); ?>
                        </a>
                        <button type="button" class="todo-edit-btn" title="Edit"
                                onclick='editTask(<?php echo (int)$row['id']; ?>, <?php echo $jsSafe; ?>)'>✎</button>
                        <a href="proses_todo.php?delete=<?php echo $row['id']; ?>"
                           class="todo-delete-btn"
                           style="text-decoration:none;"
                           onclick="return confirm('Hapus task ini?')">×</a>
                    </li>
                <?php
                        $i++;
                    endwhile;
                else:
                    echo '<li class="todo-empty">Belum ada task. Tambahkan sekarang! ✦</li>';
                endif;
                ?>
            </ul>
        </section>

    </main>

    <div class="section-cloud" style="animation-delay:1.5s">☁</div>
</div>

<footer class="main-footer">
    <p>☁ &copy; 2026 Teknik Informatika UIR &middot; Disusun oleh Muhammad Rezidan &middot;
</footer>

<script src="script.js?v=5"></script>
</body>
</html>

<?php
// =============================================================================
// proses_kontak.php - Simpan ke database + kirim email via SMTP socket langsung
// TIDAK perlu PHPMailer, tidak perlu Composer
// =============================================================================

// ─── KONFIGURASI EMAIL 163.com ───────────────────────────────────────────────
$smtp_host = 'smtp.163.com';
$smtp_port = 465;
$smtp_user = 'rezidan123@163.com';      // email 163.com kamu
$smtp_pass = 'MDHqCTqsSRyCZgz5'; // App Password 163.com (bukan password login)
$mail_to   = 'rezidan123@163.com';      // email tujuan (sama atau beda)
// ─────────────────────────────────────────────────────────────────────────────

include 'koneksi.php';

if (!isset($_POST['kirim_pesan'])) {
    header("Location: pert4.php");
    exit();
}

// 1. Ambil & bersihkan input
$nama  = trim($_POST['nama']  ?? '');
$email = trim($_POST['email'] ?? '');
$pesan = trim($_POST['pesan'] ?? '');

// 2. Validasi
if (empty($nama) || empty($email) || empty($pesan)) {
    header("Location: pert4.php?status=kosong#contact");
    exit();
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: pert4.php?status=gagal#contact");
    exit();
}

// 3. Simpan ke database
$stmt   = mysqli_prepare($conn, "INSERT INTO kontak (nama, email, pesan) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $pesan);
$simpan = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if (!$simpan) {
    header("Location: pert4.php?status=gagal#contact");
    exit();
}

// 4. Kirim email via SMTP SSL socket (tanpa library)
$email_berhasil = kirim_smtp($smtp_host, $smtp_port, $smtp_user, $smtp_pass, $mail_to, $nama, $email, $pesan);

if ($email_berhasil) {
    header("Location: pert4.php?status=sukses#contact");
} else {
    // Data sudah tersimpan di DB, hanya email yang gagal
    header("Location: pert4.php?status=sukses_db#contact");
}
exit();

// =============================================================================
// Fungsi kirim email via SMTP SSL langsung (port 465)
// =============================================================================
function kirim_smtp($host, $port, $user, $pass, $to, $nama, $email_pengirim, $pesan) {
    // Buka koneksi SSL ke SMTP server
    $errno = 0; $errstr = '';
    $sock = @fsockopen("ssl://{$host}", $port, $errno, $errstr, 15);
    if (!$sock) return false;

    // Helper: baca respons SMTP
    $baca = function() use ($sock) {
        $resp = '';
        while ($line = fgets($sock, 512)) {
            $resp .= $line;
            if (substr($line, 3, 1) === ' ') break; // baris terakhir respons
        }
        return $resp;
    };

    // Helper: kirim perintah SMTP
    $kirim = function($cmd) use ($sock) {
        fputs($sock, $cmd . "\r\n");
    };

    // Cek greeting
    $resp = $baca();
    if (substr($resp, 0, 3) !== '220') { fclose($sock); return false; }

    // EHLO
    $kirim("EHLO localhost");
    $baca();

    // AUTH LOGIN
    $kirim("AUTH LOGIN");
    $baca();
    $kirim(base64_encode($user));
    $baca();
    $kirim(base64_encode($pass));
    $resp = $baca();
    if (substr($resp, 0, 3) !== '235') { fclose($sock); return false; } // auth gagal

    // MAIL FROM
    $kirim("MAIL FROM:<{$user}>");
    $baca();

    // RCPT TO
    $kirim("RCPT TO:<{$to}>");
    $baca();

    // DATA
    $kirim("DATA");
    $baca();

    // Buat isi email
    $tanggal   = date('D, d M Y H:i:s +0700');
    $boundary  = md5(uniqid());
    $nama_safe = htmlspecialchars($nama);
    $pesan_safe = htmlspecialchars($pesan);
    $pesan_nl  = nl2br($pesan_safe);

    $html = "
<div style='font-family:Arial,sans-serif;max-width:520px;margin:auto;border:1px solid #e0e0e0;border-radius:12px;overflow:hidden;'>
  <div style='background:linear-gradient(135deg,#7c5cbf,#e8698a);padding:24px 28px;'>
    <h2 style='color:#fff;margin:0;font-size:1.2rem;'>&#128236; Pesan Baru Masuk</h2>
    <p style='color:rgba(255,255,255,0.85);margin:4px 0 0;font-size:.9rem;'>MyPortfolio — Muhammad Rezidan</p>
  </div>
  <div style='padding:24px 28px;background:#fff;'>
    <table style='width:100%;border-collapse:collapse;font-size:.95rem;'>
      <tr><td style='padding:8px 0;color:#888;width:80px;'>Nama</td><td style='padding:8px 0;font-weight:600;color:#1e1a35;'>{$nama_safe}</td></tr>
      <tr><td style='padding:8px 0;color:#888;'>Email</td><td style='padding:8px 0;color:#5b8def;'>{$email_pengirim}</td></tr>
      <tr><td style='padding:8px 0;color:#888;vertical-align:top;'>Pesan</td><td style='padding:8px 0;color:#333;line-height:1.6;'>{$pesan_nl}</td></tr>
    </table>
  </div>
  <div style='background:#f8f6ff;padding:14px 28px;text-align:center;font-size:.8rem;color:#aaa;'>
    Dikirim otomatis dari form portofolio &nbsp;&bull;&nbsp; {$tanggal}
  </div>
</div>";

    $pesan_plain = "Pesan dari: {$nama} ({$email_pengirim})\n\n{$pesan}";

    $headers  = "Date: {$tanggal}\r\n";
    $headers .= "From: MyPortfolio <{$user}>\r\n";
    $headers .= "To: {$to}\r\n";
    $headers .= "Reply-To: {$email_pengirim}\r\n";
    $headers .= "Subject: =?UTF-8?B?" . base64_encode("📩 Pesan Baru dari Portfolio - {$nama}") . "?=\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/alternative; boundary=\"{$boundary}\"\r\n";

    $body  = "--{$boundary}\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $body .= $pesan_plain . "\r\n";
    $body .= "--{$boundary}\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $body .= $html . "\r\n";
    $body .= "--{$boundary}--\r\n";

    fputs($sock, $headers . "\r\n" . $body . "\r\n.\r\n");
    $resp = $baca();

    $kirim("QUIT");
    fclose($sock);

    return substr($resp, 0, 3) === '250';
}
?>

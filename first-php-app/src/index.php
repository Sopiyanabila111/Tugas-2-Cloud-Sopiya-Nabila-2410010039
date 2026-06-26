<?php

$host = 'db';
$user = 'root';
$pass = 'root';
$db = 'my_first_db';

$conn = mysqli_connect($host, $user, $pass, $db);
?>

<?php
// ===========================
// Konfigurasi sederhana
// ===========================
$site_name = "MyWebsite";
$nama_pemilik = "Nama Anda";

// Proses form kontak
$pesan_sukses = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["kirim"])) {
    $nama  = htmlspecialchars(trim($_POST["nama"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $pesan = htmlspecialchars(trim($_POST["pesan"] ?? ""));

    if ($nama && $email && $pesan) {
        $pesan_sukses = "Terima kasih, <strong>$nama</strong>! Pesan Anda telah kami terima.";
    }
}

// Data fitur/layanan
$layanan = [
    ["ikon" => "🎨", "judul" => "Desain Kreatif",   "deskripsi" => "Tampilan modern dan responsif yang menarik perhatian pengguna."],
    ["ikon" => "⚡", "judul" => "Performa Cepat",    "deskripsi" => "Dioptimalkan agar halaman memuat dengan ringan dan efisien."],
    ["ikon" => "🔒", "judul" => "Keamanan Terjaga",  "deskripsi" => "Data Anda aman dengan standar keamanan terkini."],
    ["ikon" => "📱", "judul" => "Mobile Friendly",   "deskripsi" => "Tampil sempurna di semua perangkat, dari HP hingga desktop."],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $site_name ?></title>
  <style>
    /* ─── Reset & Base ─── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:        #0d0f14;
      --surface:   #161a22;
      --border:    #252b38;
      --accent:    #4f8ef7;
      --accent2:   #a259ff;
      --text:      #e4e8f0;
      --muted:     #7a8394;
      --radius:    14px;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Segoe UI', system-ui, sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.65;
      font-size: 16px;
    }

    /* ─── Navbar ─── */
    nav {
      position: sticky;
      top: 0;
      z-index: 100;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      background: rgba(13, 15, 20, 0.85);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border);
    }
    .logo {
      font-size: 1.3rem;
      font-weight: 700;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      letter-spacing: -.5px;
    }
    .nav-links { display: flex; gap: 1.8rem; list-style: none; }
    .nav-links a {
      color: var(--muted);
      text-decoration: none;
      font-size: .9rem;
      font-weight: 500;
      transition: color .2s;
    }
    .nav-links a:hover { color: var(--text); }

    /* ─── Hero ─── */
    .hero {
      min-height: 90vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 5rem 1.5rem;
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 60% 50% at 30% 40%, rgba(79,142,247,.15) 0%, transparent 70%),
        radial-gradient(ellipse 50% 40% at 70% 60%, rgba(162,89,255,.12) 0%, transparent 70%);
      pointer-events: none;
    }
    .hero-badge {
      display: inline-block;
      padding: .35rem .9rem;
      border: 1px solid var(--border);
      border-radius: 999px;
      font-size: .78rem;
      color: var(--muted);
      margin-bottom: 1.5rem;
      letter-spacing: .5px;
    }
    .hero h1 {
      font-size: clamp(2.4rem, 6vw, 4.2rem);
      font-weight: 800;
      line-height: 1.12;
      letter-spacing: -1.5px;
      max-width: 700px;
      margin-bottom: 1.2rem;
    }
    .hero h1 span {
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .hero p {
      color: var(--muted);
      font-size: 1.1rem;
      max-width: 480px;
      margin-bottom: 2.4rem;
    }
    .btn-group { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; }
    .btn {
      display: inline-block;
      padding: .75rem 1.8rem;
      border-radius: var(--radius);
      font-size: .95rem;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      border: none;
      transition: opacity .2s, transform .15s;
    }
    .btn:hover { opacity: .85; transform: translateY(-1px); }
    .btn-primary {
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      color: #fff;
    }
    .btn-outline {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--text);
    }

    /* ─── Section wrapper ─── */
    section { padding: 5rem 1.5rem; }
    .container { max-width: 1100px; margin: auto; }
    .section-title {
      text-align: center;
      margin-bottom: 3rem;
    }
    .section-title h2 {
      font-size: 2rem;
      font-weight: 700;
      letter-spacing: -.5px;
      margin-bottom: .5rem;
    }
    .section-title p { color: var(--muted); }

    /* ─── Layanan/Grid ─── */
    #layanan { background: var(--surface); }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
    }
    .card {
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 1.8rem;
      transition: border-color .25s, transform .2s;
    }
    .card:hover { border-color: var(--accent); transform: translateY(-3px); }
    .card-icon { font-size: 2.2rem; margin-bottom: 1rem; }
    .card h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: .5rem; }
    .card p  { font-size: .88rem; color: var(--muted); line-height: 1.55; }

    /* ─── Statistik ─── */
    #tentang { border-top: 1px solid var(--border); }
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
      gap: 2rem;
      text-align: center;
      margin-top: 3rem;
    }
    .stat-num {
      font-size: 2.6rem;
      font-weight: 800;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .stat-label { color: var(--muted); font-size: .85rem; margin-top: .3rem; }

    /* ─── Kontak ─── */
    #kontak { background: var(--surface); border-top: 1px solid var(--border); }
    .form-wrap {
      max-width: 560px;
      margin: auto;
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    label { font-size: .82rem; color: var(--muted); display: block; margin-bottom: .3rem; }
    input, textarea {
      width: 100%;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: .7rem 1rem;
      color: var(--text);
      font-size: .95rem;
      font-family: inherit;
      transition: border-color .2s;
      outline: none;
      resize: vertical;
    }
    input:focus, textarea:focus { border-color: var(--accent); }
    textarea { min-height: 130px; }
    .alert-success {
      background: rgba(79,142,247,.12);
      border: 1px solid rgba(79,142,247,.3);
      border-radius: 10px;
      padding: .8rem 1rem;
      font-size: .9rem;
      color: var(--accent);
    }

    /* ─── Footer ─── */
    footer {
      border-top: 1px solid var(--border);
      text-align: center;
      padding: 2rem 1rem;
      color: var(--muted);
      font-size: .82rem;
    }

    /* ─── Responsive ─── */
    @media (max-width: 600px) {
      .form-row { grid-template-columns: 1fr; }
      .nav-links { display: none; }
    }
  </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav>
  <div class="logo"><?= $site_name ?></div>
  <ul class="nav-links">
    <li><a href="#layanan">Layanan</a></li>
    <li><a href="#tentang">Tentang</a></li>
    <li><a href="#kontak">Kontak</a></li>
  </ul>
</nav>

<!-- ===== HERO ===== -->
<section class="hero">
  <div class="hero-badge">✦ Selamat Datang</div>
  <h1>Web Sederhana yang <span>Terlihat Luar Biasa</span></h1>
  <p>Dibangun hanya dengan satu file PHP. Ringan, cepat, dan siap digunakan untuk berbagai kebutuhan.</p>
  <div class="btn-group">
    <a href="#layanan" class="btn btn-primary">Lihat Layanan</a>
    <a href="#kontak"  class="btn btn-outline">Hubungi Kami</a>
  </div>
</section>

<!-- ===== LAYANAN ===== -->
<section id="layanan">
  <div class="container">
    <div class="section-title">
      <h2>Apa yang Kami Tawarkan</h2>
      <p>Solusi lengkap untuk kebutuhan digital Anda</p>
    </div>
    <div class="grid">
      <?php foreach ($layanan as $item): ?>
      <div class="card">
        <div class="card-icon"><?= $item["ikon"] ?></div>
        <h3><?= $item["judul"] ?></h3>
        <p><?= $item["deskripsi"] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== TENTANG ===== -->
<section id="tentang">
  <div class="container">
    <div class="section-title">
      <h2>Tentang Kami</h2>
      <p>Kami berkomitmen menghadirkan solusi terbaik untuk Anda</p>
    </div>
    <p style="text-align:center; color:var(--muted); max-width:580px; margin:auto;">
      Kami adalah tim profesional yang berdedikasi membantu bisnis Anda berkembang secara digital.
      Dengan pengalaman bertahun-tahun, kami siap menjadi mitra terpercaya Anda.
    </p>
    <div class="stats">
      <div><div class="stat-num">150+</div><div class="stat-label">Proyek Selesai</div></div>
      <div><div class="stat-num">98%</div><div class="stat-label">Klien Puas</div></div>
      <div><div class="stat-num">5★</div><div class="stat-label">Rating Rata-rata</div></div>
      <div><div class="stat-num">24/7</div><div class="stat-label">Dukungan</div></div>
    </div>
  </div>
</section>

<!-- ===== KONTAK ===== -->
<section id="kontak">
  <div class="container">
    <div class="section-title">
      <h2>Hubungi Kami</h2>
      <p>Ada pertanyaan? Kami siap membantu</p>
    </div>

    <?php if ($pesan_sukses): ?>
      <div class="form-wrap">
        <div class="alert-success">✓ <?= $pesan_sukses ?></div>
      </div>
    <?php endif; ?>

    <div class="form-wrap">
      <div action="" method="POST">
        <div class="form-row">
          <div>
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" placeholder="Nama lengkap Anda" required />
          </div>
          <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="email@contoh.com" required />
          </div>
        </div>
        <div>
          <label for="pesan">Pesan</label>
          <textarea id="pesan" name="pesan" placeholder="Tulis pesan Anda di sini..." required></textarea>
        </div>
        <button type="submit" name="kirim" class="btn btn-primary" style="width:100%; margin-top:.5rem;">
          Kirim Pesan →
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
  <p>© <?= date("Y") ?> <strong><?= $site_name ?></strong> · Dibuat dengan ❤️ oleh <?= $nama_pemilik ?></p>
</footer>

</body>
</html>
<?php
include "koneksi.php"; 
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Sehat Bersama - Aulia Rahman Afryansyah</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root{
      --main:#48b9a5;
      --accent:#c8f5eb;
      --text:#1b3d36;
      --muted:#6c757d;
    }

    /* Basic */
    html { scroll-behavior: smooth; }
    body {
      font-family: "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial;
      background: #f4fdfb;
      color: var(--text);
      transition: background .35s ease, color .35s ease;
    }

    /* Navbar */
    .navbar { background: var(--main); }
    .navbar .nav-link, .navbar-brand { color: #fff !important; font-weight:600; }
    .theme-btn {
      background: rgba(255,255,255,0.12);
      border: none;
      color: #fff;
      padding: .45rem .6rem;
      border-radius: .6rem;
      margin-left: .45rem;
      display: inline-flex;
      align-items:center;
      gap:.4rem;
    }

    /* Header / Hero */
    header#home {
      background: var(--accent);
      padding: 4rem 0;
      text-align: center;
    }
    header h1 { font-weight: 800; font-size: clamp(1.6rem, 2.6vw, 2.6rem); color: #2e7b6a; }
    header p { color: #417d6c; margin-bottom:.5rem; }

    /* Article (majalah style handled earlier) */
    .article-section { padding: 3.2rem 0; }
    .main-article, .sub-article { transition: transform .35s ease, opacity .35s ease; }
    .main-article { background: #fff; border-radius: .8rem; box-shadow:0 6px 18px rgba(30,30,30,0.06); padding:1.4rem; }
    .main-article img { border-radius:.6rem; max-height:320px; object-fit:cover; width:100%; }
    .sub-article { background:#fff; padding:1rem; border-radius:.6rem; box-shadow:0 4px 12px rgba(30,30,30,0.04); }

    /* Gallery */
    .gallery { background: var(--accent); padding:3rem 0; }

    /* Schedule */
    .schedule-section { padding:3rem 0; }
    .day-card { background: #fff; border-radius:.6rem; padding:1rem; box-shadow:0 4px 12px rgba(30,30,30,0.04); height:100%; }
    .class-item { border-left:4px solid var(--main); padding-left:.8rem; margin-bottom:.8rem; }

    /* Profile */
    .profile-section { padding:3rem 0; }
    .profile-photo {
      width:220px; height:220px; object-fit:cover; border-radius:50%; box-shadow:0 8px 20px rgba(0,0,0,0.12);
    }
    .profile-card { background:#fff; border-radius:.8rem; padding:1.2rem; box-shadow:0 6px 18px rgba(30,30,30,0.06); }

    /* Footer */
    footer.footer { background: var(--main); color:#fff; padding:1.4rem 0; text-align:center; }

    /* Dark theme */
    body.dark {
      background: #111;
      color: #e8f6f0;
    }
    body.dark header { background:#1e2f2b; }
    body.dark .navbar { background:#0f2a27; }
    body.dark .main-article, body.dark .sub-article, body.dark .day-card, body.dark .profile-card {
      background:#162a28; color:#d8efe9; box-shadow:none;
    }
    body.dark .gallery { background:#152b29; }
    body.dark footer.footer { background:#0f2a27; }

    /* Reveal animation initial state */
    .reveal { opacity:0; transform:translateY(18px); }
    .reveal.show { opacity:1; transform:none; }

    /* Responsiveness tweaks */
    @media (max-width:767.98px){
      .profile-photo { width:140px; height:140px; margin:0 auto 1rem; display:block; }
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">Sehat Bersama</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
          <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
          <li class="nav-item">
  <a class="nav-link" href="login.php" target="_blank">Login</a>
</li>

          <!-- Theme buttons (two separate buttons) -->
          <li class="nav-item ms-3 d-flex align-items-center">
            <button id="lightBtn" class="theme-btn" title="Light theme">
              <i class="bi bi-sun-fill"></i> <span class="d-none d-md-inline">Light</span>
            </button>
            <button id="darkBtn" class="theme-btn" title="Dark theme">
              <i class="bi bi-moon-fill"></i> <span class="d-none d-md-inline">Dark</span>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HEADER/HERO -->
  <header id="home">
    <div class="container">
      <h1>Menjaga Kesehatan di Era Modern</h1>
      <p>Tips & informasi terbaru untuk hidup sehat dan seimbang</p>
      <small id="tanggalJam" class="text-muted"></small>
    </div>
  </header>

  <!-- ARTICLE FROM DATABASE -->
<section id="article" class="article-section container">
  <h2 class="text-center fw-bold mb-4">Artikel Kesehatan</h2>

  <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">

    <?php
    include "koneksi.php";

    // Query ambil artikel
    $sql = "SELECT * FROM article ORDER BY tanggal DESC";
    $hasil = $conn->query($sql);

    // Loop data
    while ($row = $hasil->fetch_assoc()) {
    ?>
      <div class="col">
        <div class="card h-100 shadow-sm">
          <img src="gambar/<?php echo $row['gambar']; ?>" class="card-img-top" alt="gambar artikel">

          <div class="card-body">
            <h5 class="card-title"><?php echo $row['judul']; ?></h5>
            <p class="card-text">
              <?php echo $row['isi']; ?>
            </p>
          </div>

          <div class="card-footer">
            <small class="text-muted">
              Dipublikasi pada: <?php echo $row['tanggal']; ?>
            </small>
          </div>
        </div>
      </div>
    <?php } ?>

  </div>
</section>


  <!-- GALLERY -->
  <section id="gallery" class="gallery">
    <div class="container">
      <h2 class="text-center fw-bold mb-4">Gallery</h2>
      <div class="row g-3 justify-content-center reveal">
        <div class="col-12 col-md-4"><img src="gambar/doctors-reading-data-digital-tablet-scaled.jpg" class="img-fluid rounded"></div>
        <div class="col-12 col-md-4"><img src="gambar/doctors-reading-data-digital-tablet-scaled.jpg" class="img-fluid rounded"></div>
        <div class="col-12 col-md-4"><img src="gambar/doctors-reading-data-digital-tablet-scaled.jpg" class="img-fluid rounded"></div>
      </div>
    </div>
  </section>

  <!-- SCHEDULE -->
  <section id="schedule" class="schedule-section container">
    <h2 class="text-center fw-bold mb-4">Jadwal Kuliah</h2>

    <!-- Grid: 1 kolom di bawah md, 4 kolom di md ke atas -->
    <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
      <!-- Senin -->
      <div class="col reveal">
        <div class="day-card text-center">
          <h5 class="mb-2">Senin</h5>
          <div class="class-item text-start">
            <strong>Logika Informatika</strong><br>
            09:30 - 12:00 — Ruang H.5.12
          </div>
          <div class="class-item text-start">
            <strong>Basis Data</strong><br>
            14:10 - 15:50 — Ruang H.5.10
          </div>
        </div>
      </div>

      <!-- Selasa -->
      <div class="col reveal">
        <div class="day-card text-center">
          <h5 class="mb-2">Selasa</h5>
          <div class="class-item text-start">
            <strong>Rekayasa Perangkat Lunak</strong><br>
            12:30 - 15:00 — Ruang H.5.10
          </div>
          <div class="class-item text-start">
            <strong>Sistem Operasi</strong><br>
            15:30 - 18:00 — Ruang H.3.2
          </div>
        </div>
      </div>

      <!-- Rabu -->
      <div class="col reveal">
        <div class="day-card text-center">
          <h5 class="mb-2">Rabu</h5>
          <div class="class-item text-start">
            <strong>Kriptografi</strong><br>
            09:30 - 12:00 — Ruang H.5.13
          </div>
          <div class="class-item text-start">
            <strong>Pemrograman Berbasis Web</strong><br>
            12:30 - 14:10 — Ruang D.2.J
          </div>
        </div>
      </div>

      <!-- Kamis -->
      <div class="col reveal">
        <div class="day-card text-center">
          <h5 class="mb-2">Kamis</h5>
          <div class="class-item text-start">
            <strong>Basis Data</strong><br>
            14:10 - 15:50 — Ruang D.2.K
          </div>
        </div>
      </div>

      <!-- Jumat -->
      <div class="col reveal">
        <div class="day-card text-center">
          <h5 class="mb-2">Jumat</h5>
          <div class="class-item text-start">
            <strong>Probabilitas & Statistik</strong><br>
            09:30 - 12:00 — Ruang H.3.2
          </div>
          <div class="class-item text-start">
            <strong>Penambangan Data</strong><br>
            12:30 - 15:00 — Ruang H.4.3
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PROFILE -->
  <section id="profile" class="profile-section container">
    <h2 class="text-center fw-bold mb-4">Profile</h2>

    <div class="row align-items-center g-4">
      <!-- Foto -->
      <div class="col-12 col-md-4 text-center">
        <img src="gambar/A11.webp" alt="Profil Aulia Rahman Afryansyah" class="profile-photo reveal">
      </div>

      <!-- Data diri -->
      <div class="col-12 col-md-8">
        <div class="profile-card reveal">
          <h4 class="mb-3">Aulia Rahman Afryansyah</h4>
          <div class="row">
            <div class="col-12 col-lg-6">
              <table class="table table-borderless mb-0">
                <tbody>
                  <tr><th scope="row">NIM</th><td>A11202415810</td></tr>
                  <tr><th scope="row">Program Studi</th><td>Teknik Informatika</td></tr>
                  <tr><th scope="row">Email</th><td>111202415810@mhs.dinus.ac.id</td></tr>
                </tbody>
              </table>
            </div>
            <div class="col-12 col-lg-6">
              <table class="table table-borderless mb-0">
                <tbody>
                  <tr><th scope="row">Telepon</th><td>+62 812 8038 6377</td></tr>
                  <tr><th scope="row">Alamat</th>
                    <td>JALAN HASANUDIN RT 016 RW 006, Kec. Arut Selatan, Kab. Kotawaringin Barat, Kalimantan Tengah</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <hr>

          <p class="mb-0"><strong>Ringkasan: </strong>Mahasiswa Teknik Informatika yang Sedang mengerjakan UTS tentang web development untuk mendapatkan nilai yang memuaskan.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="mb-2">
        <a href="#" class="text-white me-3"><i class="bi bi-instagram"></i></a>
        <a href="#" class="text-white me-3"><i class="bi bi-twitter"></i></a>
        <a href="#" class="text-white"><i class="bi bi-youtube"></i></a>
      </div>
      <div>© 2025 Aulia Rahman Afryansyah</div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Jam dan tanggal (update setiap detik)
    function startTime() {
      const el = document.getElementById('tanggalJam');
      function update(){
        const d = new Date();
        const tanggal = `${d.getDate()}/${d.getMonth()+1}/${d.getFullYear()}`;
        const jam = d.toLocaleTimeString();
        el.textContent = `${tanggal} — ${jam}`;
      }
      update();
      setInterval(update, 1000);
    }
    startTime();

    // Theme switcher: dua tombol
    const lightBtn = document.getElementById('lightBtn');
    const darkBtn = document.getElementById('darkBtn');
    const body = document.body;

    function setLight(){
      body.classList.remove('dark');
      localStorage.setItem('theme','light');
    }
    function setDark(){
      body.classList.add('dark');
      localStorage.setItem('theme','dark');
    }

    lightBtn.addEventListener('click', setLight);
    darkBtn.addEventListener('click', setDark);

    // apply saved theme on load
    if(localStorage.getItem('theme')==='dark') setDark();

    // Reveal on scroll (IntersectionObserver)
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if(e.isIntersecting){
          e.target.classList.add('show');
          observer.unobserve(e.target);
        }
      });
    }, {threshold: 0.15});

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  </script>
</body>
</html>

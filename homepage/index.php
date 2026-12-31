<?php
include "koneksi.php";
$q = isset($_GET['q']) ? trim($_GET['q']) : "";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" type="image/svg+xml" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/icons/journal-text.svg" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      html {
        scroll-behavior: smooth;
      }
      #tanggal {
        font-variant-numeric: tabular-nums;
      }
      /* scroll to top */
      #btn-top {
        position: fixed;
        right: 24px;
        bottom: 24px;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        z-index: 1030;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
      }
      /* theme switcher */
      body,
      section,
      .card {
        transition: background-color 0.3s, color 0.3s;
      }
      .theme-btn.active {
        outline: 3px solid #0d6efd;
        outline-offset: 2px;
      }
    </style>
  </head>
  <body id="body">
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Daily Journal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#aboutme">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a>
            </li>
            <!-- theme switcher begin -->
            <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
              <button id="btn-dark" class="btn btn-dark theme-btn" type="button" title="Dark theme" aria-label="Dark theme">
                <i class="bi bi-moon-stars-fill"></i> Dark
              </button>
              <button id="btn-light" class="btn btn-danger theme-btn active" type="button" title="Light theme" aria-label="Light theme">
                <i class="bi bi-brightness-high"></i> Light
              </button>
            </li>
            <!-- theme switcher end -->
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center text-sm-start p-5 bg-danger-subtle">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="https://images.unsplash.com/photo-1569230808822-681b7544bdbb?auto=format&fit=crop&w=400&h=600&q=80" class="img-fluid" width="300" alt="Banner Daily Journal" />
          <div>
            <h1 class="fw-bold display-4">
              Create Memories, Save Memories, Everyday
            </h1>
            <h4 class="lead display-6">
              Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
            </h4>
            <!-- tanggal dan jam -->
            <p id="tanggal" class="fs-5 mb-0"></p>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>

        <!-- pencarian article -->
        <form method="get" action="index.php#article" class="row justify-content-center mb-4">
          <div class="col-12 col-md-6">
            <div class="input-group">
              <input type="text" name="q" class="form-control" placeholder="Cari article..." value="<?= htmlspecialchars($q) ?>" aria-label="Cari article" />
              <button class="btn btn-danger" type="submit"><i class="bi bi-search"></i> Cari</button>
              <?php if ($q !== "") { ?>
                <a href="index.php#article" class="btn btn-outline-secondary">Reset</a>
              <?php } ?>
            </div>
          </div>
        </form>
        <?php if ($q !== "") { ?>
          <p class="text-body-secondary">Hasil pencarian untuk "<strong><?= htmlspecialchars($q) ?></strong>"</p>
        <?php } ?>

        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          // pencarian: cocokkan kata kunci dengan judul atau isi
          if ($q !== "") {
            $kata = "%" . addcslashes($q, "%_\\") . "%";
            $stmt = mysqli_prepare($conn, "SELECT * FROM article WHERE judul LIKE ? OR isi LIKE ? ORDER BY tanggal DESC, id DESC");
            mysqli_stmt_bind_param($stmt, "ss", $kata, $kata);
            mysqli_stmt_execute($stmt);
            $artikel = mysqli_stmt_get_result($stmt);
          } else {
            $artikel = mysqli_query($conn, "SELECT * FROM article ORDER BY tanggal DESC, id DESC");
          }
          if ($artikel && mysqli_num_rows($artikel) > 0) {
            while ($row = mysqli_fetch_assoc($artikel)) {
              $gambar = $row['gambar'];
              if ($gambar !== "" && !preg_match('#^https?://#', $gambar)) {
                $gambar = "img/" . $gambar;
              }
          ?>
          <div class="col">
            <div class="card h-100">
              <?php if ($gambar !== "") { ?>
              <img src="<?= htmlspecialchars($gambar) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>" />
              <?php } ?>
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary">Last updated <?= date("d M Y, H:i", strtotime($row['tanggal'])) ?></small>
              </div>
            </div>
          </div>
          <?php
            }
          } else {
            echo '<p class="text-body-secondary">' . ($q !== "" ? 'Article tidak ditemukan.' : 'Belum ada article.') . '</p>';
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="https://images.unsplash.com/photo-1741795821804-451ccc87aec8?auto=format&fit=crop&w=1600&h=900&q=80" class="d-block w-100" alt="Gallery 1" />
            </div>
            <div class="carousel-item">
              <img src="https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=1600&h=900&q=80" class="d-block w-100" alt="Gallery 2" />
            </div>
            <div class="carousel-item">
              <img src="https://images.unsplash.com/photo-1747515203898-2df8f083f417?auto=format&fit=crop&w=1600&h=900&q=80" class="d-block w-100" alt="Gallery 3" />
            </div>
            <div class="carousel-item">
              <img src="https://images.unsplash.com/photo-1741795822895-efe35bad6761?auto=format&fit=crop&w=1600&h=900&q=80" class="d-block w-100" alt="Gallery 4" />
            </div>
            <div class="carousel-item">
              <img src="https://images.unsplash.com/photo-1637068302763-a8284115e920?auto=format&fit=crop&w=1600&h=900&q=80" class="d-block w-100" alt="Gallery 5" />
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">schedule</h1>
        <div class="row row-cols-2 row-cols-sm-3 g-4">
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Senin-Rabu</h5>
                <p class="card-text">
                  Pada hari-hari ini saya berkuliah pada pagi hari yang cuma sebentar, hanya sekitar 3 SKS.
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Kamis</h5>
                <p class="card-text">
                  Pada hari ini saya memakan banyak waktu untuk berkuliah dari pagi hari hingga sore hari yang membuat saya mudah capek.
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Jumat</h5>
                <p class="card-text">
                  Pada hari ini saya cuma kuliah satu matkul saja sehingga waktu saya pada Jumat masih banyak, dan tidak lupa setelah berkuliah saya langsung sholat Jumat.
                </p>
              </div>
            </div>
          </div>
          <div class="col col-sm-8">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Weekend</h5>
                <p class="card-text">
                  Pada weekend saya mengisi waktu dengan menonton ataupun main game.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- about me begin -->
    <section id="aboutme" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">about me</h1>
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4 gap-sm-5">
          <img
            src="https://api.dicebear.com/9.x/avataaars/svg?seed=Makoto&top=shortFlat&facialHairProbability=0&backgroundColor=ffdfbf"
            class="rounded-circle object-fit-cover flex-shrink-0"
            width="200"
            height="200"
            alt="Foto profil"
          />
          <div>
            <p>
              Halo, saya mahasiswa UDINUS yang suka bermain game dan menonton film. Website My Daily Journal ini saya buat untuk menyimpan jadwal kegiatan saya selama kuliah supaya selalu bisa diingat.
            </p>
            <p class="mb-0">
              Saya juga sedang belajar pemrograman web, dan project ini adalah salah satu latihan saya menggunakan HTML dan Bootstrap.
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- about me end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="#"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
      </div>
      <div>My Daily Journal &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- scroll to top -->
    <button id="btn-top" class="btn btn-danger" type="button" title="Kembali ke atas" aria-label="Kembali ke atas">
      <i class="bi bi-arrow-up"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script type="text/javascript">
      /* ===== 1. TANGGAL DAN JAM ===== */
      function tampilkanWaktu() {
        const waktu = new Date();
        const hari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
        const bulan = [
          "Januari", "Februari", "Maret", "April", "Mei", "Juni",
          "Juli", "Agustus", "September", "Oktober", "November", "Desember",
        ];

        // tambahkan 0 di depan agar selalu 2 digit
        function dua(n) {
          return String(n).padStart(2, "0");
        }

        document.getElementById("tanggal").innerHTML =
          hari[waktu.getDay()] + ", " +
          waktu.getDate() + " " +
          bulan[waktu.getMonth()] + " " +
          waktu.getFullYear() + " | " +
          dua(waktu.getHours()) + ":" +
          dua(waktu.getMinutes()) + ":" +
          dua(waktu.getSeconds());
      }

      tampilkanWaktu();
      setInterval(tampilkanWaktu, 1000);

      /* ===== 2. SCROLL TO TOP ===== */
      const tombolAtas = document.getElementById("btn-top");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 200) {
          tombolAtas.style.display = "flex";
        } else {
          tombolAtas.style.display = "none";
        }
      });

      tombolAtas.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      /* ===== 3. THEME SWITCHER ===== */
      const btnDark = document.getElementById("btn-dark");
      const btnLight = document.getElementById("btn-light");

      // ganti class: hapus class lama, tambah class baru
      function ubahClass(elemen, hapus, tambah) {
        elemen.classList.remove(...hapus);
        elemen.classList.add(...tambah);
      }

      function gantiTema(tema) {
        const gelap = tema === "dark";
        const body = document.getElementById("body");
        const bagian = ["hero", "gallery", "aboutme"]; // section berlatar pink
        const cards = document.getElementsByClassName("card");
        const judulCard = document.querySelectorAll(".card-title");
        const kecil = document.querySelectorAll(".card small");
        const ikon = document.querySelectorAll("footer i");
        const footer = document.querySelector("footer");

        // body: background gelap + teks terang (atau sebaliknya)
        if (gelap) {
          ubahClass(body, ["bg-white", "text-dark"], ["bg-dark", "text-white"]);
          ubahClass(footer, ["text-dark"], ["text-white"]);
        } else {
          ubahClass(body, ["bg-dark", "text-white"], ["bg-white", "text-dark"]);
          ubahClass(footer, ["text-white"], ["text-dark"]);
        }

        // section berlatar pink
        for (let i = 0; i < bagian.length; i++) {
          const el = document.getElementById(bagian[i]);
          if (gelap) {
            ubahClass(el, ["bg-danger-subtle"], ["bg-secondary", "text-white"]);
          } else {
            ubahClass(el, ["bg-secondary", "text-white"], ["bg-danger-subtle"]);
          }
        }

        // semua card
        for (let i = 0; i < cards.length; i++) {
          if (gelap) {
            ubahClass(cards[i], ["bg-white"], ["bg-secondary", "text-white"]);
          } else {
            ubahClass(cards[i], ["bg-secondary", "text-white"], []);
          }
        }
        for (let i = 0; i < judulCard.length; i++) {
          if (judulCard[i].dataset.merah === undefined) {
            judulCard[i].dataset.merah = judulCard[i].classList.contains("text-danger") ? "1" : "0";
          }
          if (judulCard[i].dataset.merah === "1") {
            if (gelap) ubahClass(judulCard[i], ["text-danger"], ["text-warning"]);
            else ubahClass(judulCard[i], ["text-warning"], ["text-danger"]);
          }
        }
        for (let i = 0; i < kecil.length; i++) {
          if (gelap) ubahClass(kecil[i], ["text-body-secondary"], ["text-light"]);
          else ubahClass(kecil[i], ["text-light"], ["text-body-secondary"]);
        }

        // ikon footer
        for (let i = 0; i < ikon.length; i++) {
          if (gelap) ubahClass(ikon[i], ["text-dark"], ["text-white"]);
          else ubahClass(ikon[i], ["text-white"], ["text-dark"]);
        }

        // tombol aktif
        btnDark.classList.toggle("active", gelap);
        btnLight.classList.toggle("active", !gelap);

        try {
          localStorage.setItem("tema", tema);
        } catch (e) {}
      }

      btnDark.addEventListener("click", function () {
        gantiTema("dark");
      });
      btnLight.addEventListener("click", function () {
        gantiTema("light");
      });

      // pulihkan tema terakhir
      try {
        if (localStorage.getItem("tema") === "dark") gantiTema("dark");
      } catch (e) {}
    </script>
  </body>
</html>
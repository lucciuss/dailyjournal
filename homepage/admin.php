<?php
session_start();

// Halaman ini hanya boleh diakses setelah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// token CSRF untuk tombol hapus
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

// pesan sekali tampil (setelah tambah / ubah / hapus)
$flash = "";
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// pencarian: cocokkan kata kunci dengan judul atau isi
$q = isset($_GET['q']) ? trim($_GET['q']) : "";
if ($q !== "") {
    $kata = "%" . addcslashes($q, "%_\\") . "%";
    $stmt = mysqli_prepare($conn, "SELECT * FROM article WHERE judul LIKE ? OR isi LIKE ? ORDER BY tanggal DESC, id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $kata, $kata);
    mysqli_stmt_execute($stmt);
    $daftar = mysqli_stmt_get_result($stmt);
} else {
    $daftar = mysqli_query($conn, "SELECT * FROM article ORDER BY tanggal DESC, id DESC");
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin | My Daily Journal</title>
    <link rel="icon" type="image/svg+xml" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/icons/journal-text.svg" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <script>
      try {
        if (localStorage.getItem("tema") === "dark") {
          document.documentElement.setAttribute("data-bs-theme", "dark");
        }
      } catch (e) {}
    </script>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="index.php">My Daily Journal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="admin.php"><i class="bi bi-speedometer2"></i> Admin</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- admin begin -->
    <section class="p-5 bg-danger-subtle" style="min-height: 80vh">
      <div class="container">
        <h1 class="fw-bold display-5 pb-2">Halaman Admin</h1>
        <p class="lead">Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>! Kelola data article di bawah ini.</p>

        <?= $flash ?>

        <div class="card shadow-sm mt-4">
          <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">Data Article</span>
            <a href="article_form.php" class="btn btn-danger btn-sm"><i class="bi bi-plus-lg"></i> Tambah Article</a>
          </div>
          <div class="card-body">
            <form method="get" action="admin.php" class="mb-3">
              <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Cari judul atau isi article..." value="<?= htmlspecialchars($q) ?>" aria-label="Cari article" />
                <button class="btn btn-danger" type="submit"><i class="bi bi-search"></i> Cari</button>
                <?php if ($q !== "") { ?>
                  <a href="admin.php" class="btn btn-outline-secondary">Reset</a>
                <?php } ?>
              </div>
            </form>
            <?php if ($q !== "") { ?>
              <p class="text-body-secondary">Hasil pencarian untuk "<strong><?= htmlspecialchars($q) ?></strong>"</p>
            <?php } ?>
            <div class="table-responsive">
              <table class="table table-striped align-middle mb-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Isi</th>
                    <th>Tanggal</th>
                    <th style="width: 150px">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  if ($daftar && mysqli_num_rows($daftar) > 0) {
                    while ($row = mysqli_fetch_assoc($daftar)) {
                      $gambar = $row['gambar'];
                      if ($gambar !== "" && !preg_match('#^https?://#', $gambar)) {
                        $gambar = "img/" . $gambar;
                      }
                  ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td>
                      <?php if ($gambar !== "") { ?>
                        <img src="<?= htmlspecialchars($gambar) ?>" alt="" width="80" class="img-thumbnail" />
                      <?php } else { ?>
                        <span class="text-body-secondary">-</span>
                      <?php } ?>
                    </td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($row['isi'], 0, 80, "...")) ?></td>
                    <td class="text-nowrap"><?= date("d M Y H:i", strtotime($row['tanggal'])) ?></td>
                    <td>
                      <a href="article_form.php?id=<?= (int)$row['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                      <form method="post" action="article_hapus.php" class="d-inline" onsubmit="return confirm('Yakin hapus article ini?');">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>" />
                        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>" />
                        <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                      </form>
                    </td>
                  </tr>
                  <?php
                    }
                  } else {
                    echo '<tr><td colspan="6" class="text-center text-body-secondary">' . ($q !== "" ? 'Article tidak ditemukan.' : 'Belum ada data article.') . '</td></tr>';
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <a href="logout.php" class="btn btn-outline-danger mt-4"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </section>
    <!-- admin end -->

    <footer class="text-center p-5">
      <div>My Daily Journal &copy; 2026</div>
    </footer>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>

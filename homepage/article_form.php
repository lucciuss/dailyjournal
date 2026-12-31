<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$id     = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$judul  = "";
$isi    = "";
$gambar = "";
$error  = "";

// mode edit: ambil data lama
if ($id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT judul, isi, gambar FROM article WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$lama) {
        $_SESSION['flash'] = '<div class="alert alert-danger">Article tidak ditemukan.</div>';
        header("Location: admin.php");
        exit;
    }
    $judul  = $lama['judul'];
    $isi    = $lama['isi'];
    $gambar = $lama['gambar'];
}

// hapus file gambar lokal (bukan URL)
function hapusFileGambar($nama)
{
    if ($nama !== "" && !preg_match('#^https?://#', $nama)) {
        $path = __DIR__ . "/img/" . basename($nama);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $judul = trim($_POST['judul'] ?? "");
    $isi   = trim($_POST['isi'] ?? "");

    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        $error = "Token tidak valid, silakan coba lagi.";
    } elseif ($judul === "" || $isi === "") {
        $error = "Judul dan isi wajib diisi.";
    } else {
        $gambarBaru = $gambar;

        // proses upload gambar (opsional)
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $f = $_FILES['gambar'];
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $boleh = array("jpg", "jpeg", "png", "gif", "webp");

            if ($f['error'] !== UPLOAD_ERR_OK) {
                $error = "Upload gambar gagal.";
            } elseif (!in_array($ext, $boleh)) {
                $error = "Format gambar harus jpg, jpeg, png, gif, atau webp.";
            } elseif ($f['size'] > 2 * 1024 * 1024) {
                $error = "Ukuran gambar maksimal 2 MB.";
            } elseif (@getimagesize($f['tmp_name']) === false) {
                $error = "File yang diunggah bukan gambar.";
            } else {
                if (!is_dir(__DIR__ . "/img")) {
                    mkdir(__DIR__ . "/img", 0755, true);
                }
                $namaFile = uniqid("img_") . "." . $ext;
                if (move_uploaded_file($f['tmp_name'], __DIR__ . "/img/" . $namaFile)) {
                    $gambarBaru = $namaFile;
                } else {
                    $error = "Gagal menyimpan gambar.";
                }
            }
        }

        if ($error === "") {
            if ($id > 0) {
                $stmt = mysqli_prepare($conn, "UPDATE article SET judul = ?, isi = ?, gambar = ?, tanggal = NOW(), username = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ssssi", $judul, $isi, $gambarBaru, $_SESSION['username'], $id);
                mysqli_stmt_execute($stmt);
                if ($gambarBaru !== $gambar) {
                    hapusFileGambar($gambar); // gambar lama diganti
                }
                $_SESSION['flash'] = '<div class="alert alert-success">Article berhasil diubah.</div>';
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, NOW(), ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $judul, $isi, $gambarBaru, $_SESSION['username']);
                mysqli_stmt_execute($stmt);
                $_SESSION['flash'] = '<div class="alert alert-success">Article berhasil ditambahkan.</div>';
            }
            header("Location: admin.php");
            exit;
        }
    }
}

$judulHalaman = $id > 0 ? "Edit Article" : "Tambah Article";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= $judulHalaman ?> | My Daily Journal</title>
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

    <section class="p-5 bg-danger-subtle" style="min-height: 80vh">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm">
              <div class="card-body p-4">
                <h2 class="fw-bold mb-4"><?= $judulHalaman ?></h2>

                <?php if ($error !== "") { ?>
                  <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php } ?>

                <form method="post" action="article_form.php" enctype="multipart/form-data">
                  <input type="hidden" name="id" value="<?= $id ?>" />
                  <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>" />

                  <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" class="form-control" id="judul" name="judul" maxlength="150" value="<?= htmlspecialchars($judul) ?>" required />
                  </div>
                  <div class="mb-3">
                    <label for="isi" class="form-label">Isi</label>
                    <textarea class="form-control" id="isi" name="isi" rows="5" required><?= htmlspecialchars($isi) ?></textarea>
                  </div>
                  <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar <?= $id > 0 ? "(kosongkan jika tidak diganti)" : "(opsional)" ?></label>
                    <?php
                    if ($gambar !== "") {
                        $tampil = preg_match('#^https?://#', $gambar) ? $gambar : "img/" . $gambar;
                        echo '<div class="mb-2"><img src="' . htmlspecialchars($tampil) . '" alt="" width="160" class="img-thumbnail" /></div>';
                    }
                    ?>
                    <input type="file" class="form-control" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.gif,.webp" />
                    <div class="form-text">Format jpg, png, gif, webp. Maksimal 2 MB.</div>
                  </div>

                  <button type="submit" class="btn btn-danger">Simpan</button>
                  <a href="admin.php" class="btn btn-outline-secondary">Batal</a>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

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

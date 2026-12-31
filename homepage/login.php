<?php
session_start();
include "koneksi.php";

// Jika sudah login, langsung ke halaman admin
if (isset($_SESSION['username'])) {
    header("Location: admin.php");
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = isset($_POST['user']) ? trim($_POST['user']) : "";
    $password = isset($_POST['pass']) ? $_POST['pass'] : "";

    // cari user di database (prepared statement agar aman dari SQL injection)
    $stmt = mysqli_prepare($conn, "SELECT username, password FROM user WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data  = mysqli_fetch_assoc($hasil);

    if ($data && password_verify($password, $data['password'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $data['username'];
        header("Location: admin.php");
        exit;
    } else {
        $pesan = '<div class="alert alert-danger mt-3 mb-0">Username atau password salah</div>';
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link rel="icon" type="image/svg+xml" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/icons/journal-text.svg" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <script>
      // ikuti tema yang dipilih di halaman utama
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
            <li class="nav-item"><a class="nav-link" href="index.php#article">Article</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php#schedule">Schedule</a></li>
            <li class="nav-item"><a class="nav-link" href="index.php#aboutme">About Me</a></li>
            <li class="nav-item"><a class="nav-link active" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- login begin -->
    <section class="p-5 bg-danger-subtle" style="min-height: 80vh">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-8 col-md-6 col-lg-4">
            <div class="card shadow-sm">
              <div class="card-body p-4">
                <h2 class="fw-bold text-center mb-4">Form Login</h2>
                <form method="post" action="login.php">
                  <div class="mb-3">
                    <label for="user" class="form-label">Username</label>
                    <input type="text" class="form-control" id="user" name="user" required />
                  </div>
                  <div class="mb-3">
                    <label for="pass" class="form-label">Password</label>
                    <input type="password" class="form-control" id="pass" name="pass" required />
                  </div>
                  <button type="submit" class="btn btn-danger w-100">Login</button>
                </form>

                <?= $pesan ?>

                <div class="text-center mt-3">
                  <a href="index.php" class="link-danger">&larr; Kembali ke Home</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- login end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>My Daily Journal &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>

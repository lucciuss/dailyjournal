<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == "POST"
    && isset($_POST['csrf'], $_SESSION['csrf'])
    && hash_equals($_SESSION['csrf'], $_POST['csrf'])) {

    $id = (int)($_POST['id'] ?? 0);

    // ambil nama gambar dulu supaya filenya ikut terhapus
    $stmt = mysqli_prepare($conn, "SELECT gambar FROM article WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($data) {
        $stmt = mysqli_prepare($conn, "DELETE FROM article WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $g = $data['gambar'];
        if ($g !== "" && !preg_match('#^https?://#', $g)) {
            $path = __DIR__ . "/img/" . basename($g);
            if (is_file($path)) {
                unlink($path);
            }
        }
        $_SESSION['flash'] = '<div class="alert alert-success">Article berhasil dihapus.</div>';
    } else {
        $_SESSION['flash'] = '<div class="alert alert-danger">Article tidak ditemukan.</div>';
    }
} else {
    $_SESSION['flash'] = '<div class="alert alert-danger">Permintaan tidak valid.</div>';
}

header("Location: admin.php");
exit;

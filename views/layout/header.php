<?php
$nguoi = $_SESSION['nguoi_dung'] ?? 'Nguyễn Văn S';
$thong_bao = $_SESSION['thong_bao'] ?? '';
unset($_SESSION['thong_bao']);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hệ thống quản lý kho</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/quanlykho_v3/assets/css/style.css">
</head>
<body>
  <header class="topbar bg-light border-bottom">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div class="brand text-primary fw-bold">Hệ thống quản lý kho</div>
      <div class="user-info">
        Thủ kho: <span class="fw-semibold"><?= htmlspecialchars($nguoi) ?></span>
        <a href="index.php?hanh_dong=dangXuat" class="btn btn-sm btn-outline-secondary ms-2">Đăng xuất</a>
      </div>
    </div>
  </header>
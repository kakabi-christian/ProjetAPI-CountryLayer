<?php
// includes/header.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Country Explorer — CountryLayer TP</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Optional icons / fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- App CSS -->
  <link rel="stylesheet" href="../public/assets/css/style.css">

  <!-- jQuery (for AJAX convenience) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body class="bg-dark text-light" data-theme="dark">
  <header class="py-3 border-bottom mb-4">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <img src="../public/assets/img/logo.jpg" alt="logo" style="width:42px;height:42px" onerror="this.style.display='none'">
        <div>
          <h1 class="h5 mb-0">Country Explorer</h1>
          <small class="text-muted">Interactive Country Data — CountryLayer</small>
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <button id="btnToggleTheme" class="btn btn-sm btn-outline-light" title="Toggle theme">🌗</button>
        <button id="btnOpenFilters" class="btn btn-sm btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#offcanvasFilters">Filters</button>
      </div>
    </div>
  </header>

  <!-- Offcanvas for filters (Bootstrap) -->
  <div class="offcanvas offcanvas-end text-dark" tabindex="-1" id="offcanvasFilters">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Filters</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
      <!-- filters content will be loaded / created by JS -->
      <div id="filtersContainer"></div>
    </div>
  </div>

  <main class="container mb-4">

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $title ?? 'OnlyCakes' ?></title>

  <!-- Fonts & Bootstrap -->
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>

  <style>
    :root {
      --main-bg: #f9d5e5;
      --accent: #f5b0c2;
      --light-bg: #fef6e4;
      --mint: #cde7d8;
      --sky: #a2c7e5;
    }

    body {
      margin: 0;
      font-family: 'Quicksand', sans-serif;
      background-color: var(--main-bg);
      color: #3a3a3a;
      height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .navbar {
      background-color: var(--accent);
      padding: 0.75rem 1.5rem;
    }

    .navbar-brand {
      font-size: 1.5rem;
      font-weight: 700;
      color: white !important;
    }

    .nav-link {
      color: white !important;
      font-weight: 600;
      margin-left: 1rem;
      font-size: 0.95rem;
    }

    .nav-link:hover {
      color: #ffeef2 !important;
    }

    .hero {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 2rem;
    }

    .hero h1 {
      font-size: 4.5rem;
      font-weight: 700;
      color: #d46085;
      margin-bottom: 1rem;
    }

    .hero p {
      font-size: 1.4rem;
      margin-bottom: 2rem;
    }

    .btn-main {
      background-color: white;
      color: var(--accent);
      font-weight: 600;
      border: none;
      border-radius: 25px;
      padding: 0.65rem 1.8rem;
      font-size: 1.1rem;
      transition: background-color 0.3s ease;
    }

    .btn-main:hover {
      background-color: var(--light-bg);
    }
  </style>

  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <link rel="icon" href="<?= base_url('assets/images/favicon.ico') ?>">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="<?= site_url('recipes') ?>">OnlyCakes 🍰</a>
    <div>
      <?php if (!auth()->loggedIn()) : ?>
        <a class="nav-link d-inline" href="<?= site_url('login') ?>">Login</a>
        <a class="nav-link d-inline" href="<?= site_url('register') ?>">Register</a>
      <?php else: ?>
        <a class="nav-link d-inline" href="<?= site_url('logout') ?>">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Hero -->
<div class="hero">
  <h1>OnlyCakes 🍰</h1>
  <p>Recipes for every occasion</p>
  <a href="<?= site_url('recipes') ?>" class="btn btn-main">Recipes</a>
</div>

<!-- Dynamic Content -->
<main>
  <?= $this->renderSection('content') ?>
</main>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

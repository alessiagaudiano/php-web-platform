<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'OnlyCakes' ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="icon" href="<?= base_url('assets/images/favicon.ico') ?>">
</head>
<body>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Navbar  Style -->
<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Compact OnlyCakes Banner -->
<nav class="navbar navbar-expand-lg" style="
    background-color: #f5b0c2;
    padding: 0.5rem 1.2rem; /* reduced by ~25% */
    font-family: 'Comfortaa', cursive;
    border-bottom: none;
    box-shadow: none;
">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="<?= site_url('recipes') ?>" style="
        font-size: 1.35rem; /* reduced by ~25% */
        font-weight: 700;
        color: white;
        text-decoration: none;
    ">
      OnlyCakes 🍰
    </a>
    <div class="d-flex">
      <?php if (!auth()->loggedIn()) : ?>
        <a href="<?= site_url('login') ?>" style="
            color: white;
            font-weight: 600;
            margin-left: 0.9rem;
            font-size: 0.8rem;
            text-decoration: none;
            line-height: 1.2;
        ">Login</a>
        <a href="<?= site_url('register') ?>" style="
            color: white;
            font-weight: 600;
            margin-left: 0.9rem;
            font-size: 0.8rem;
            text-decoration: none;
            line-height: 1.2;
        ">Register</a>
      <?php else: ?>
        <a href="<?= site_url('logout') ?>" style="
            color: white;
            font-weight: 600;
            margin-left: 0.9rem;
            font-size: 0.8rem;
            text-decoration: none;
            line-height: 1.2;
        ">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>



<main class="py-4">
    <?= $this->renderSection('content') ?>
</main>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
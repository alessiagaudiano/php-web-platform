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
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('recipes') ?>">OnlyCakes🍰</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('recipes') ?>">Recipes</a>
                </li>
                <?php if (auth()->loggedIn()) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('recipes/create') ?>">Add Recipe</a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (!auth()->loggedIn()) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('login') ?>">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('register') ?>">Register</a>
                    </li>
                <?php else: ?>
                    <?php if (auth()->loggedIn() && auth()->user()->role === 'admin') : ?>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="<?= site_url('admin') ?>">Admin Panel</a>
                        </li>
                    <?php endif; ?>
                    <?php if (auth()->loggedIn()) : ?>
                        <li class="nav-item">
                            <span class="navbar-text mr-3">Hello, <?= esc(auth()->user()->username) ?></span>
                        </li>
                        <li class="nav-item">
                            <form method="post" action="<?= site_url('logout') ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-link nav-link" style="display: inline; padding: 0; border: none; background: none;">
                                    Logout
                                </button>
                            </form>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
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
<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>

<style>
    .onlycakes-padding {
        padding-left: 24px;
        padding-right: 24px;
    }

    .sticky-navbar {
        position: sticky;
        top: 0;
        z-index: 1030;
    }

    .onlycakes-title {
        color: #f06b90;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 2rem;
        margin-top: 1.5rem;
    }

    .btn-pink-rounded {
        background-color: #d6406a;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 999px;
        padding: 0.5rem 1.3rem;
    }

    .btn-pink-square {
        background-color: #d6406a;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        padding: 0.4rem 1rem;
    }

    .onlycakes-card {
        background-color: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        border: none;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .card-body {
        flex-grow: 1;
    }

    .form-control, .btn {
        border-radius: 12px;
    }

    .card-footer {
        background-color: #fef6e4;
        border-top: none;
    }

    .card-text {
        font-size: 0.95rem;
        color: #444;
    }

    .search-bar {
        margin-bottom: 2rem;
    }
</style>

<div class="container onlycakes-padding">
    <h1 class="onlycakes-title"><?= $title ?></h1>

    <!-- Search Bar -->
    <div class="search-bar">
        <form method="get" action="<?= site_url('recipes/search') ?>">
            <div class="form-group">
                <label for="ingredients">Search by Ingredients (comma-separated):</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="ingredients" name="ingredients"
                           value="<?= $searchTerm ?? '' ?>" placeholder="e.g., tomato, onion, garlic">
                    <div class="input-group-append">
                        <button class="btn btn-pink-rounded" type="submit">Search Recipes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Recipe List -->
    <?php if (!empty($recipes)): ?>
        <div class="row">
            <?php foreach ($recipes as $recipe): ?>
                <div class="col-md-6 d-flex mb-4">
                    <div class="card onlycakes-card w-100">
                        <div class="card-body">
                            <h3 class="card-title"><?= esc($recipe['name']) ?></h3>
                            <p class="text-muted">Posted by <?= esc($recipe['username']) ?></p>
                            <p class="card-text"><strong>Ingredients:</strong> <?= esc($recipe['ingredients']) ?></p>
                            <p class="card-text"><?= nl2br(esc($recipe['RecipeSteps'])) ?></p>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <a href="<?= site_url('recipes/view/'.$recipe['id']) ?>" class="btn btn-sm btn-pink-square">View</a>
                            <?php if (logged_in() && (user()->id == $recipe['user_id'] || in_groups('admin'))): ?>
                                <div class="d-flex gap-2">
                                    <a href="<?= site_url('recipes/edit/'.$recipe['id']) ?>" class="btn btn-sm btn-warning mr-2">Edit</a>
                                    <a href="<?= site_url('recipes/delete/'.$recipe['id']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure?')">Delete</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No recipes found.</div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

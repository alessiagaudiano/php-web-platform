<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
    <div class="container">
        <h1 class="my-4"><?= $title ?></h1>

        <!-- Search Form -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="get" action="<?= site_url('recipes/search') ?>">
                    <div class="form-group">
                        <label for="ingredients">Search by Ingredients (comma-separated):</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="ingredients" name="ingredients"
                                   value="<?= $searchTerm ?? '' ?>" placeholder="e.g., tomato, onion, garlic">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">Search Recipes</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recipe List -->
        <?php if (!empty($recipes)): ?>
            <div class="row">
                <?php foreach ($recipes as $recipe): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h3 class="card-title"><?= esc($recipe['name']) ?></h3>
                                <p class="text-muted">Posted by <?= esc($recipe['username']) ?></p>
                                <p class="card-text"><strong>Ingredients:</strong> <?= esc($recipe['ingredients']) ?></p>
                                <p class="card-text"><?= nl2br(esc($recipe['RecipeSteps'])) ?></p>
                            </div>
                            <div class="card-footer">
                                <a href="<?= site_url('recipes/view/'.$recipe['id']) ?>" class="btn btn-sm btn-info">View</a>
                                <?php if (logged_in() && (user()->id == $recipe['user_id'] || in_groups('admin'))): ?>
                                    <a href="<?= site_url('recipes/edit/'.$recipe['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="<?= site_url('recipes/delete/'.$recipe['id']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure?')">Delete</a>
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
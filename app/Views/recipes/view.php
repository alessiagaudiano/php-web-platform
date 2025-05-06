<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
    <div class="container">
        <div class="card mb-4" style="background-color: lightpink; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <h1 class="mb-3"><?= esc($recipe['name']) ?></h1>
                    <?php if (logged_in() && (user()->id == $recipe['user_id'] || in_groups('admin'))) : ?>
                        <div class="btn-group">
                            <a href="<?= base_url('recipes/edit/' . $recipe['id']) ?>"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>
                            <a href="<?= base_url('recipes/delete/' . $recipe['id']) ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure?')">
                                Delete
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                <span class="badge badge-<?=
                $recipe['Difficulty'] == 'Easy' ? 'success' :
                    ($recipe['Difficulty'] == 'Medium' ? 'warning' : 'danger')
                ?>">
                    <?= esc($recipe['Difficulty']) ?>
                </span>
                    <span class="text-muted ml-2">
                    Posted by <?= esc($recipe['username']) ?>
                </span>
                </div>

                <div class="mb-4">
                    <h4>Ingredients</h4>
                    <ul class="list-group">
                        <?php foreach (explode(',', $recipe['ingredients']) as $ingredient) : ?>
                            <li class="list-group-item" style="background-color: rgba(255,255,255,0.5);">
                                <?= esc(trim($ingredient)) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="mb-4">
                    <h4>Instructions</h4>
                    <div class="card p-3" style="background-color: rgba(255,255,255,0.5);">
                        <?= nl2br(esc($recipe['RecipeSteps'])) ?>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="<?= base_url('recipes') ?>" class="btn btn-primary">
                        Back to Recipes
                    </a>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>  
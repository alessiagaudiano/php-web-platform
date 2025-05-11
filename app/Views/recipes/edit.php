<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
    <div class="container">
        <h1 class="my-4">Edit Recipe: <?= esc($recipe['name']) ?></h1>

        <?php if (session()->has('errors')) : ?>
            <div class="alert alert-danger">
                <?php foreach (session('errors') as $error) : ?>
                    <p class="mb-1"><?= esc($error) ?></p>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <?php if (session()->has('message')) : ?>
            <div class="alert alert-success">
                <?= esc(session('message')) ?>
            </div>
        <?php endif ?>

        <div class="card"
             style="background-color: lightpink; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="card-body">
<!--                <form action="--><?php //= base_url('recipes/update/' . $recipe['id']) ?><!--" method="post">-->
<!--                    --><?php //= csrf_field() ?>
                <form method="post" action="<?= base_url('recipes/update/' . $recipe['id']) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="form-group">
                        <label for="name">Recipe Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= old('name', esc($recipe['name'])) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="ingredients">Ingredients (comma-separated)</label>
                        <textarea class="form-control" id="ingredients" name="ingredients"
                                  rows="3" required><?= old('ingredients', esc($ingredientsList)) ?></textarea>
                        <small class="form-text text-muted">Example: tomato, onion, garlic, butter</small>
                    </div>

                    <div class="form-group">
                        <label for="difficulty">Difficulty</label>
                        <select class="form-control" id="difficulty" name="difficulty" required>
                            <option value="Easy" <?= old('difficulty', $recipe['Difficulty']) === 'Easy' ? 'selected' : '' ?>>
                                Easy
                            </option>
                            <option value="Medium" <?= old('difficulty', $recipe['Difficulty']) === 'Medium' ? 'selected' : '' ?>>
                                Medium
                            </option>
                            <option value="Hard" <?= old('difficulty', $recipe['Difficulty']) === 'Hard' ? 'selected' : '' ?>>
                                Hard
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="instructions">Instructions</label>
                        <textarea class="form-control" id="instructions" name="instructions"
                                  rows="6" required><?= old('instructions', esc($recipe['RecipeSteps'])) ?></textarea>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"
                                style="background-color: #28a745; border-color: #218838;">
                            Update Recipe
                        </button>
                        <a href="<?= base_url('recipes') ?>" class="btn btn-secondary">Cancel</a>
                        <?php if (logged_in() && (in_groups('admin') || user()->id == $recipe['user_id'])) : ?>
                            <a href="<?= base_url('recipes/delete/' . $recipe['id']) ?>"
                               class="btn btn-danger float-right"
                               onclick="return confirm('Are you sure you want to delete this recipe?')">
                                Delete Recipe
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>
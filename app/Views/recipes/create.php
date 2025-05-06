<?= $this->extend('templates/default') ?>

<?= $this->section('content') ?>
    <div class="container">
        <h1 class="my-4">Submit New Recipe</h1>

        <?php if (session()->has('errors')) : ?>
            <div class="alert alert-danger">
                <?php foreach (session('errors') as $error) : ?>
                    <p class="mb-1"><?= esc($error) ?></p>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <div class="card">
            <div class="card-body">
                <form method="post" action="<?= base_url('recipes/store') ?>">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="name">Recipe Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                               value="<?= old('name') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="ingredients">Ingredients (comma-separated)</label>
                        <textarea class="form-control" id="ingredients" name="ingredients"
                                  rows="3" required><?= old('ingredients') ?></textarea>
                        <small class="form-text text-muted">Example: tomato, onion, garlic, butter</small>
                    </div>

                    <div class="form-group">
                        <label for="difficulty">Difficulty</label>
                        <select class="form-control" id="difficulty" name="difficulty" required>
                            <option value="Easy" <?= old('difficulty') === 'Easy' ? 'selected' : '' ?>>Easy</option>
                            <option value="Medium" <?= old('difficulty') === 'Medium' ? 'selected' : '' ?>>Medium</option>
                            <option value="Hard" <?= old('difficulty') === 'Hard' ? 'selected' : '' ?>>Hard</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="instructions">Instructions</label>
                        <textarea class="form-control" id="instructions" name="instructions"
                                  rows="6" required><?= old('instructions') ?></textarea>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Submit Recipe</button>
                        <a href="<?= base_url('recipes') ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>
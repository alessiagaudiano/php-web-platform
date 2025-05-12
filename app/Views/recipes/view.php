<?= $this->extend('templates/default') ?>
<?php helper('recipe'); ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="card mb-4"
         style="background-color: lightpink; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <h1 class="mb-3"><?= esc($recipe['name']) ?></h1>

<!--                Debugging-->
                <?php if (auth()->loggedIn()) : ?>
                    <p>User is logged in!</p>
                <?php else : ?>
                    <p>User is not logged in!</p>
                <?php endif; ?>
                <?php if (auth()->loggedIn() && auth()->user()->role === 'admin') : ?>
                    <p>Welcome, admin <?= esc(auth()->user()->username) ?>!</p>
                <?php endif; ?>

                
                <?php if (auth()->loggedIn() && (auth()->user()->id === $recipe['user_id'] || auth()->user()->role === 'admin')) : ?>
                    <div class="btn-group">
                        <a href="<?= base_url('recipes/edit/' . $recipe['id']) ?>" class="btn btn-sm btn-warning">
                            Edit
                        </a>
                        <a href="<?= base_url('recipes/delete/' . $recipe['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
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
                    <?php foreach ($ingredients as $ingredient) : ?>
                        <li class="list-group-item" style="background-color: rgba(255,255,255,0.5);">
                            <?= esc($ingredient['name']) ?>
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


<div class="card mt-4">
    <div class="card-body">
        <h4>💬 Comments</h4>

        <?php if (auth()->loggedIn()) : ?>
            <form action="<?= base_url('recipes/comment/' . $recipe['id']) ?>" method="post">
                <div class="form-group">
                    <textarea name="comment" rows="3" class="form-control" placeholder="Leave a comment..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        <?php else : ?>
            <p>Please <a href="<?= base_url('login') ?>">log in</a> to leave a comment.</p>
        <?php endif; ?>

        <hr>

        <?php foreach ($comments as $comment): ?>
            <div id="comment-<?= $comment['id'] ?>">
                <?php if (auth()->loggedIn() && (auth()->user()->username === $comment['user'] || auth()->user()->role === 'admin')): ?>
                    <form id="edit-form-<?= $comment['id'] ?>" action="<?= base_url('comments/edit/' . $comment['id']) ?>" method="post" style="display: none;">
                        <textarea name="comment" class="form-control" rows="2"><?= esc($comment['comment']) ?></textarea>
                        <button type="submit" class="btn btn-sm btn-success">💾Save</button>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="cancelEdit(<?= $comment['id'] ?>)">❌Cancel</button>
                    </form>
                <?php endif; ?>
                
                <div class="comment-box">
                <strong><?= esc($comment['user']) ?></strong> <small class="text-muted"><?= $comment['created_at'] ?></small>
                

                <?php if (auth()->loggedIn() && (auth()->user()->username === $comment['user'] || auth()->user()->role === 'admin')): ?>
                    <button class="btn btn-sm btn-link" onclick="editComment(<?= $comment['id'] ?>)">✏️Edit</button>
                    <a href="<?= base_url('comments/delete/' . $comment['id']) ?>" class="btn btn-sm btn-link text-danger" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
                <?php endif; ?>

                <p id="comment-text-<?= $comment['id'] ?>"><?= esc($comment['comment']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?/*Java script to make inline editing of comments*/?>
<script>
    function editComment(id) {
        document.getElementById('comment-text-' + id).style.display = 'none';
        document.getElementById('edit-form-' + id).style.display = 'block';
    }

    function cancelEdit(id) {
        document.getElementById('edit-form-' + id).style.display = 'none';
        document.getElementById('comment-text-' + id).style.display = 'block';
    }
</script>

<?= $this->endSection() ?>
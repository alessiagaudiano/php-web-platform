<?= $this->extend('templates/default') ?>
<?= $this->section('content') ?>

<div class="container">
    <h2>Edit Comment</h2>
    <form action="<?= base_url('comments/edit/' . $comment['id']) ?>" method="post">
         <?= csrf_field() ?>
        <div class="form-group">
            <textarea name="comment" class="form-control" rows="4"><?= esc($comment['comment']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Save Changes</button>
        <a href="<?= base_url('recipes/show/' . $comment['recipe_id']) ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?= $this->endSection() ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-left">
        <h2>Edit Notebook</h2>
    </div>
    <a href="/notebooks" class="btn btn-outline">← Back</a>
</div>

<?php $error = flash_error(); if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST" action="/notebooks/<?= $notebook['id'] ?>/update" class="note-form neumorph-card">
    <?= csrf_field() ?>
    <div class="form-group">
        <label for="name">Notebook Name</label>
        <input type="text" id="name" name="name" value="<?= e(old('name', $notebook['name'])) ?>" placeholder="e.g. Work, Personal, Study" required autofocus class="form-input-lg">
    </div>
    <div class="form-group">
        <label for="color">Color</label>
        <div class="color-picker-group">
            <input type="color" id="color" name="color" value="<?= e(old('color', $notebook['color'])) ?>" class="color-picker">
            <span class="color-hex"><?= e(old('color', $notebook['color'])) ?></span>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Notebook</button>
        <a href="/notebooks" class="btn btn-outline">Cancel</a>
    </div>
</form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

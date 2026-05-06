<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-left">
        <h2>Create Label</h2>
    </div>
    <a href="/labels" class="btn btn-outline">← Back</a>
</div>

<?php $error = flash_error(); if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST" action="/labels/store" class="note-form neumorph-card">
    <?= csrf_field() ?>
    <div class="form-group">
        <label for="name">Label Name</label>
        <input type="text" id="name" name="name" value="<?= e(old('name')) ?>" placeholder="e.g. Urgent, Important, Personal" required autofocus class="form-input-lg">
    </div>
    <div class="form-group">
        <label for="color">Color</label>
        <div class="color-picker-group">
            <input type="color" id="color" name="color" value="<?= e(old('color', '#ff6b6b')) ?>" class="color-picker">
            <span class="color-hex"><?= e(old('color', '#ff6b6b')) ?></span>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Create Label</button>
        <a href="/labels" class="btn btn-outline">Cancel</a>
    </div>
</form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

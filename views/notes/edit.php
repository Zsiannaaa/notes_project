<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-left">
        <h2>Edit Note</h2>
    </div>
    <a href="/notes/<?= $note['id'] ?>" class="btn btn-outline">← Back</a>
</div>

<?php $error = flash_error(); if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST" action="/notes/<?= $note['id'] ?>/update" class="note-form neumorph-card">
    <?= csrf_field() ?>
    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= e(old('title', $note['title'])) ?>" placeholder="Note title" required autofocus class="form-input-lg">
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="notebook_id">Notebook</label>
            <select id="notebook_id" name="notebook_id" class="form-select">
                <option value="">Uncategorized</option>
                <?php foreach ($notebooks as $nb): ?>
                    <option value="<?= $nb['id'] ?>" <?= old('notebook_id', (string) $note['notebook_id']) === (string) $nb['id'] ? 'selected' : '' ?>>
                        <?= e($nb['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="active" <?= old('status', $note['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="archived" <?= old('status', $note['status']) === 'archived' ? 'selected' : '' ?>>Archived</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="content">Content</label>
        <textarea id="content" name="content" rows="12" placeholder="Write your note here..." class="form-textarea"><?= e(old('content', $note['content'] ?? '')) ?></textarea>
    </div>
    <?php if (!empty($labels)): ?>
    <div class="form-group">
        <label>Labels</label>
        <div class="label-checkboxes">
            <?php foreach ($labels as $label): ?>
                <label class="label-checkbox">
                    <input type="checkbox" name="label_ids[]" value="<?= $label['id'] ?>"
                        <?= in_array($label['id'], $currentLabelIds) ? 'checked' : '' ?>>
                    <span class="label-tag" style="background: <?= e($label['color']) ?>20; color: <?= e($label['color']) ?>; border-color: <?= e($label['color']) ?>40;">
                        <?= e($label['name']) ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Note</button>
        <a href="/notes/<?= $note['id'] ?>" class="btn btn-outline">Cancel</a>
    </div>
</form>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<?php include __DIR__ . '/../layouts/header.php'; ?>

<?php $error = flash_error(); if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php $success = flash_success(); if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<div class="page-header">
    <div class="page-header-left">
        <a href="/notes" class="btn btn-outline btn-sm">← Back</a>
        <h2><?= e($note['title']) ?></h2>
        <?php if ($note['status'] === 'archived'): ?>
            <span class="badge badge-archived">Archived</span>
        <?php endif; ?>
    </div>
    <div class="page-header-actions">
        <a href="/notes/<?= $note['id'] ?>/edit" class="btn btn-outline">Edit</a>
        <form method="POST" action="/notes/<?= $note['id'] ?>/delete" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this note?')">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </div>
</div>

<div class="note-detail neumorph-card">
    <div class="note-meta">
        <div class="note-meta-item">
            <strong>Notebook:</strong>
            <?php if ($note['notebook_name']): ?>
                <span class="notebook-tag" style="background: <?= e($note['notebook_color'] ?? '#6c63ff') ?>20; color: <?= e($note['notebook_color'] ?? '#6c63ff') ?>;">
                    <?= e($note['notebook_name']) ?>
                </span>
            <?php else: ?>
                <span class="notebook-tag uncategorized">Uncategorized</span>
            <?php endif; ?>
        </div>
        <div class="note-meta-item">
            <strong>Created:</strong> <?= e(date('F j, Y \a\t g:i A', strtotime($note['created_at']))) ?>
        </div>
        <div class="note-meta-item">
            <strong>Updated:</strong> <?= e(date('F j, Y \a\t g:i A', strtotime($note['updated_at']))) ?>
        </div>
    </div>

    <?php if (!empty($labels)): ?>
    <div class="note-labels">
        <?php foreach ($labels as $label): ?>
            <span class="label-tag" style="background: <?= e($label['color']) ?>20; color: <?= e($label['color']) ?>; border-color: <?= e($label['color']) ?>40;">
                <?= e($label['name']) ?>
            </span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="note-content">
        <?= nl2br(e($note['content'] ?? '')) ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

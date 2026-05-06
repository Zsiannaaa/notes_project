<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-left">
        <h2>Labels</h2>
    </div>
    <a href="/labels/create" class="btn btn-primary">+ New Label</a>
</div>

<?php $error = flash_error(); if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php $success = flash_success(); if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<div class="info-box neumorph-card" style="margin-bottom: 1.5rem;">
    <div class="info-box-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
        </svg>
    </div>
    <div class="info-box-content">
        <strong>Protected Labels</strong> — These labels use <code>ON DELETE RESTRICT</code>. You cannot delete a label that is still attached to notes. Remove the label from all notes first.
    </div>
</div>

<?php if (empty($labels)): ?>
    <div class="empty-state neumorph-card">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1">
            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
            <line x1="7" y1="7" x2="7.01" y2="7"/>
        </svg>
        <h3>No labels yet</h3>
        <p>Create labels to categorize your notes.</p>
        <a href="/labels/create" class="btn btn-primary">Create Label</a>
    </div>
<?php else: ?>
    <div class="labels-grid">
        <?php foreach ($labels as $label): ?>
            <div class="label-card neumorph-card">
                <div class="label-card-color" style="background: <?= e($label['color']) ?>"></div>
                <div class="label-card-body">
                    <h3><?= e($label['name']) ?></h3>
                    <span class="label-usage">Used in <?= $label['usage_count'] ?> note<?= $label['usage_count'] !== 1 ? 's' : '' ?></span>
                </div>
                <div class="label-card-actions">
                    <?php if ($label['usage_count'] > 0): ?>
                        <span class="label-protected-hint" title="This label cannot be deleted because it is still attached to notes (ON DELETE RESTRICT)">
                            🔒 Protected
                        </span>
                    <?php endif; ?>
                    <form method="POST" action="/labels/<?= $label['id'] ?>/delete" onsubmit="return confirm('Delete this label?')" class="inline-form">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-left">
        <h2>Notebooks</h2>
    </div>
    <a href="/notebooks/create" class="btn btn-primary">+ New Notebook</a>
</div>

<?php $error = flash_error(); if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php $success = flash_success(); if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<?php if (empty($notebooks)): ?>
    <div class="empty-state neumorph-card">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1">
            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
        </svg>
        <h3>No notebooks yet</h3>
        <p>Create a notebook to organize your notes.</p>
        <a href="/notebooks/create" class="btn btn-primary">Create Notebook</a>
    </div>
<?php else: ?>
    <div class="notebooks-grid">
        <?php foreach ($notebooks as $nb): ?>
            <div class="notebook-card neumorph-card">
                <div class="notebook-card-accent" style="background: <?= e($nb['color']) ?>"></div>
                <div class="notebook-card-body">
                    <h3><?= e($nb['name']) ?></h3>
                    <span class="notebook-note-count"><?= $nb['note_count'] ?> note<?= $nb['note_count'] !== 1 ? 's' : '' ?></span>
                </div>
                <div class="notebook-card-actions">
                    <a href="/notes?notebook_id=<?= $nb['id'] ?>" class="btn btn-sm btn-outline">View Notes</a>
                    <a href="/notebooks/<?= $nb['id'] ?>/edit" class="btn btn-sm btn-outline">Edit</a>
                    <form method="POST" action="/notebooks/<?= $nb['id'] ?>/delete" onsubmit="return confirm('Are you sure? Notes in this notebook will become Uncategorized.')" class="inline-form">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

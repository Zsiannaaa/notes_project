<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-left">
        <h2>My Notes</h2>
    </div>
    <a href="/notes/create" class="btn btn-primary">+ New Note</a>
</div>

<div class="filters-bar neumorph-card">
    <form method="GET" action="/notes" class="filters-form">
        <div class="search-group">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" name="search" placeholder="Search notes..." value="<?= e($searchQuery) ?>" class="search-input">
        </div>
        <select name="notebook_id" class="form-select" onchange="this.form.submit()">
            <option value="">All Notebooks</option>
            <?php foreach ($notebooks as $nb): ?>
                <option value="<?= $nb['id'] ?>" <?= ($currentNotebook ?? '') == (string) $nb['id'] ? 'selected' : '' ?>>
                    <?= e($nb['name']) ?> (<?= $nb['note_count'] ?>)
                </option>
            <?php endforeach; ?>
            <option value="uncategorized" <?= ($currentNotebook ?? '') === 'uncategorized' ? 'selected' : '' ?>>Uncategorized</option>
        </select>
        <?php if ($searchQuery !== '' || ($currentNotebook ?? '') !== ''): ?>
            <a href="/notes" class="btn btn-sm btn-outline">Clear</a>
        <?php endif; ?>
    </form>
</div>

<?php $error = flash_error(); if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php $success = flash_success(); if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<?php if (empty($notes)): ?>
    <div class="empty-state neumorph-card">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
        </svg>
        <h3>No notes found</h3>
        <p><?= $searchQuery !== '' ? 'No notes match your search.' : 'Create your first note to get started.' ?></p>
        <?php if ($searchQuery === ''): ?>
            <a href="/notes/create" class="btn btn-primary">Create Note</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="notes-grid">
        <?php foreach ($notes as $note): ?>
            <a href="/notes/<?= $note['id'] ?>" class="note-card neumorph-card">
                <div class="note-card-header">
                    <h3 class="note-card-title"><?= e($note['title']) ?></h3>
                    <?php if ($note['status'] === 'archived'): ?>
                        <span class="badge badge-archived">Archived</span>
                    <?php endif; ?>
                </div>
                <p class="note-card-preview"><?= e(mb_strlen($note['content'] ?? '') > 120 ? mb_substr($note['content'], 0, 120) . '...' : ($note['content'] ?? 'No content')) ?></p>
                <div class="note-card-footer">
                    <span class="note-card-notebook">
                        <?php if ($note['notebook_name']): ?>
                            <span class="notebook-dot" style="background: <?= e($note['notebook_color'] ?? '#6c63ff') ?>"></span>
                            <?= e($note['notebook_name']) ?>
                        <?php else: ?>
                            <span class="notebook-dot uncategorized"></span>
                            Uncategorized
                        <?php endif; ?>
                    </span>
                    <span class="note-card-date"><?= e(date('M j, Y', strtotime($note['updated_at']))) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<?php include __DIR__ . '/../layouts/header.php'; ?>

<?php $error = flash_error(); if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php $success = flash_success(); if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card neumorph-card">
        <div class="stat-icon" style="background: #e8e0ff;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-value"><?= $totalNotes ?></span>
            <span class="stat-label">Total Notes</span>
        </div>
    </div>
    <div class="stat-card neumorph-card">
        <div class="stat-icon" style="background: #fff0e0;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#f39c12" stroke-width="2">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-value"><?= $totalNotebooks ?></span>
            <span class="stat-label">Notebooks</span>
        </div>
    </div>
    <div class="stat-card neumorph-card">
        <div class="stat-icon" style="background: #e0ffe8;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#2ecc71" stroke-width="2">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-value"><?= count($recentActivity) ?></span>
            <span class="stat-label">Activities</span>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="dashboard-section neumorph-card">
        <div class="section-header">
            <h3>Recent Notes</h3>
            <a href="/notes" class="btn btn-sm btn-outline">View All</a>
        </div>
        <?php if (empty($recentNotes)): ?>
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ccc" stroke-width="1.5">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <p>No notes yet. <a href="/notes/create">Create your first note</a></p>
            </div>
        <?php else: ?>
            <div class="note-list-dashboard">
                <?php foreach ($recentNotes as $note): ?>
                    <a href="/notes/<?= $note['id'] ?>" class="note-item-dashboard">
                        <span class="note-item-title"><?= e($note['title']) ?></span>
                        <span class="note-item-meta">
                            <?php if ($note['notebook_name']): ?>
                                <span class="note-notebook-tag" style="color: <?= e($note['notebook_color'] ?? '#6c63ff') ?>">
                                    <?= e($note['notebook_name']) ?>
                                </span>
                            <?php else: ?>
                                <span class="note-notebook-tag uncategorized">Uncategorized</span>
                            <?php endif; ?>
                            <span class="note-item-date"><?= e(date('M j, Y', strtotime($note['updated_at']))) ?></span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="dashboard-section neumorph-card">
        <div class="section-header">
            <h3>Recent Activity</h3>
        </div>
        <?php if (empty($recentActivity)): ?>
            <div class="empty-state">
                <p>No activity yet.</p>
            </div>
        <?php else: ?>
            <div class="activity-list">
                <?php foreach (array_slice($recentActivity, 0, 8) as $log): ?>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <?php if ($log['action'] === 'created'): ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2ecc71" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <?php else: ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f39c12" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            <?php endif; ?>
                        </div>
                        <div class="activity-info">
                            <span class="activity-desc"><?= e($log['description']) ?></span>
                            <span class="activity-time"><?= e(date('M j, g:i A', strtotime($log['created_at']))) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

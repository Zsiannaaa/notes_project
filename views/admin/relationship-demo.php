<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div class="page-header-left">
        <h2>Database Relationship Demo</h2>
    </div>
</div>

<div class="demo-container">

    <div class="demo-card neumorph-card">
        <div class="demo-card-header" style="background: #e8e0ff;">
            <h3>🔽 CASCADE</h3>
        </div>
        <div class="demo-card-body">
            <p><strong>Rule:</strong> When a parent record is deleted, all child records are automatically deleted.</p>
            <p><strong>Used in:</strong></p>
            <ul>
                <li><code>users → notes</code> — Delete a user → all their notes are deleted.</li>
                <li><code>users → notebooks</code> — Delete a user → all their notebooks are deleted.</li>
                <li><code>notes → note_label_links</code> — Delete a note → its label links are deleted.</li>
                <li><code>notes → activity_logs</code> — Delete a note → its activity logs are deleted.</li>
                <li><code>users → activity_logs</code> — Delete a user → their activity logs are deleted.</li>
            </ul>
            <div class="demo-example">
                <strong>Test it:</strong> Try deleting user "John Doe" (ID 2) from the database. All his notes, notebooks, and activity logs will be automatically removed.
            </div>
        </div>
    </div>

    <div class="demo-card neumorph-card">
        <div class="demo-card-header" style="background: #fff0e0;">
            <h3>🔲 SET NULL</h3>
        </div>
        <div class="demo-card-body">
            <p><strong>Rule:</strong> When a parent record is deleted, the foreign key in child records is set to NULL. The child records remain.</p>
            <p><strong>Used in:</strong></p>
            <ul>
                <li><code>notebooks → notes</code> — Delete a notebook → notes become <em>Uncategorized</em> (notebook_id = NULL).</li>
            </ul>
            <div class="demo-example">
                <strong>Test it:</strong> Go to Notebooks, create a notebook, add some notes to it, then delete the notebook. Your notes will remain — they just become "Uncategorized".
            </div>
        </div>
    </div>

    <div class="demo-card neumorph-card">
        <div class="demo-card-header" style="background: #ffe0e0;">
            <h3>🔒 RESTRICT</h3>
        </div>
        <div class="demo-card-body">
            <p><strong>Rule:</strong> The database blocks deletion of a parent record if any child records still reference it. You must remove the child records first.</p>
            <p><strong>Used in:</strong></p>
            <ul>
                <li><code>protected_labels → note_label_links</code> — Cannot delete a label that is still attached to notes.</li>
            </ul>
            <div class="demo-example">
                <strong>Test it:</strong> Go to Labels and try deleting the "Urgent" or "Important" label (they're still used by seed notes). You'll see an error — ON DELETE RESTRICT is in effect! Remove the label from all notes first, then delete it.
            </div>
        </div>
    </div>

</div>

<div class="demo-section neumorph-card" style="margin-top: 2rem;">
    <h3>Current System Users</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= e($user['name']) ?></td>
                <td><?= e($user['email']) ?></td>
                <td><span class="badge <?= $user['role'] === 'admin' ? 'badge-admin' : '' ?>"><?= e($user['role']) ?></span></td>
                <td><?= e(date('M j, Y', strtotime($user['created_at']))) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="demo-section neumorph-card" style="margin-top: 2rem;">
    <h3>Current Protected Labels</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Color</th>
                <th>Used In</th>
                <th>Deletable?</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($labels as $label): ?>
            <tr>
                <td><?= $label['id'] ?></td>
                <td>
                    <span class="label-tag" style="background: <?= e($label['color']) ?>20; color: <?= e($label['color']) ?>; border-color: <?= e($label['color']) ?>40;">
                        <?= e($label['name']) ?>
                    </span>
                </td>
                <td><span class="color-swatch" style="background: <?= e($label['color']) ?>"></span> <?= e($label['color']) ?></td>
                <td><?= $label['usage_count'] ?> notes</td>
                <td>
                    <?php if ($label['usage_count'] > 0): ?>
                        <span style="color: #e74c3c;">🔒 Restricted (in use)</span>
                    <?php else: ?>
                        <span style="color: #2ecc71;">✅ Can delete</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if (!empty($logs)): ?>
<div class="demo-section neumorph-card" style="margin-top: 2rem;">
    <h3>Recent Activity Logs</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Note</th>
                <th>Action</th>
                <th>Description</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($logs, 0, 10) as $log): ?>
            <tr>
                <td><?= e($log['user_name'] ?? 'N/A') ?></td>
                <td><?= e($log['note_title'] ?? 'Deleted Note') ?></td>
                <td><span class="badge"><?= e($log['action']) ?></span></td>
                <td><?= e($log['description']) ?></td>
                <td><?= e(date('M j, g:i A', strtotime($log['created_at']))) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

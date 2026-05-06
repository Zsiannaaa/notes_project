<header class="topbar">
    <button class="mobile-menu-toggle" onclick="document.querySelector('.sidebar').classList.toggle('open')">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
    </button>
    <div class="topbar-title">
        <h1><?= e($title ?? APP_NAME) ?></h1>
    </div>
    <div class="topbar-actions">
        <?php if (is_admin()): ?>
        <span class="badge badge-admin">Admin</span>
        <?php endif; ?>
    </div>
</header>

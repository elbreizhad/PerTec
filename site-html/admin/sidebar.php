<aside class="admin-sidebar">
    <div class="sidebar-logo">
        <h2>Per<span>Tec</span></h2>
        <p>Administration</p>
    </div>

    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
            <span class="nav-icon">📊</span>
            Dashboard
        </a>
        <a href="stats.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'stats.php' ? 'active' : '' ?>">
            <span class="nav-icon">📈</span>
            Statistiques
        </a>
        <a href="visiteurs.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'visiteurs.php' ? 'active' : '' ?>">
            <span class="nav-icon">👣</span>
            Visiteurs
        </a>
        <a href="prospection.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'prospection.php' ? 'active' : '' ?>">
            <span class="nav-icon">🎯</span>
            Prospection
            <?php
            $pf = pertec_data_file('prospection/prospects.json');
            $pros = file_exists($pf) ? ((json_decode(file_get_contents($pf), true) ?: [])['prospects'] ?? []) : [];
            $aFaireNb = count(array_filter($pros, fn($p) => empty($p['archive']) && ($p['action'] ?? '') !== '' && $p['action'] <= date('Y-m-d') && !in_array($p['etape'] ?? '', ['gagne', 'perdu'], true)));
            if ($aFaireNb > 0): ?>
                <span class="badge"><?= $aFaireNb ?></span>
            <?php endif; ?>
        </a>
        <a href="articles.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'articles.php' ? 'active' : '' ?>">
            <span class="nav-icon">📝</span>
            Articles
        </a>
        <a href="messages.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'messages.php' ? 'active' : '' ?>">
            <span class="nav-icon">📧</span>
            Messages
            <?php
            $mf = pertec_data_file('messages.json');
            $msgs = file_exists($mf) ? (json_decode(file_get_contents($mf), true) ?: []) : [];
            $unread = count(array_filter($msgs, fn($m) => !($m['read'] ?? false)));
            if ($unread > 0): ?>
                <span class="badge"><?= $unread ?></span>
            <?php endif; ?>
        </a>
        <a href="devis.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'devis.php' ? 'active' : '' ?>">
            <span class="nav-icon">🧾</span>
            Devis
            <?php
            $df = pertec_data_file('devis.json');
            $dvs = file_exists($df) ? (json_decode(file_get_contents($df), true) ?: []) : [];
            $unreadDv = count(array_filter($dvs, fn($d) => empty($d['lu'])));
            if ($unreadDv > 0): ?>
                <span class="badge"><?= $unreadDv ?></span>
            <?php endif; ?>
        </a>
        <a href="outils-pro.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'outils-pro.php' ? 'active' : '' ?>">
            <span class="nav-icon">🧰</span>
            Version pro
            <?php
            $opf = pertec_data_file('outils-pro.json');
            $ops = file_exists($opf) ? (json_decode(file_get_contents($opf), true) ?: []) : [];
            $unreadOp = count(array_filter($ops, fn($i) => empty($i['lu'])));
            if ($unreadOp > 0): ?>
                <span class="badge"><?= $unreadOp ?></span>
            <?php endif; ?>
        </a>
        <?php
        // Anciennes estimations (avant le devis en ligne) : visibles seulement s'il en reste
        $ef = pertec_data_file('estimations.json');
        $ests = file_exists($ef) ? (json_decode(file_get_contents($ef), true) ?: []) : [];
        if ($ests || basename($_SERVER['PHP_SELF']) === 'estimations.php'):
            $unreadEst = count(array_filter($ests, fn($e) => !($e['read'] ?? false))); ?>
        <a href="estimations.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'estimations.php' ? 'active' : '' ?>">
            <span class="nav-icon">💰</span>
            Estimations
            <?php if ($unreadEst > 0): ?>
                <span class="badge"><?= $unreadEst ?></span>
            <?php endif; ?>
        </a>
        <?php endif; ?>
        <a href="assistant.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'assistant.php' ? 'active' : '' ?>">
            <span class="nav-icon">💬</span>
            Assistant IA
        </a>
        <a href="settings.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>">
            <span class="nav-icon">⚙️</span>
            Paramètres
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="index.php?logout=1" class="nav-item">
            <span class="nav-icon">🚪</span>
            Déconnexion
        </a>
    </div>
</aside>

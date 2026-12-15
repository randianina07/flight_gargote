<?php
$layoutUser = $_SESSION['user'] ?? [];

$role = $layoutUser['role'] ?? 'VISITEUR';

$displayName = trim(
    ($layoutUser['prenom'] ?? '') . ' ' .
    ($layoutUser['nom'] ?? '')
);

if ($displayName === '') {
    $displayName = $layoutUser['email'] ?? 'Utilisateur';
}
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($displayName === '') $displayName = $user['email'] ?? 'Utilisateur';
$menu = [
    ['label' => 'Tableau de bord', 'url' => '/dashboard', 'icon' => '▦', 'show' => in_array($role, ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)],
    ['label' => 'Clients', 'url' => '/clients', 'icon' => '♙', 'show' => in_array($role, ['UTILISATEUR', 'GESTIONNAIRE'], true)],
    ['label' => 'Produits', 'url' => '/produits', 'icon' => '▣', 'show' => AuthMiddleware::hasPermission('produits.consulter')],
    ['label' => 'Catégories', 'url' => '/categories', 'icon' => '▤', 'show' => AuthMiddleware::hasPermission('categories.consulter')],
    ['label' => 'Commandes', 'url' => '/commandes', 'icon' => '🛒', 'show' => in_array($role, ['UTILISATEUR', 'GESTIONNAIRE', 'ADMINISTRATEUR'], true)],
    ['label' => 'Gestion du stock', 'url' => '/stocks', 'icon' => '▥', 'show' => in_array($role, ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)],
    ['label' => 'Mouvements', 'url' => '/stocks/mouvements', 'icon' => '↕', 'show' => in_array($role, ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)],
    ['label' => 'Utilisateurs', 'url' => '/admin/utilisateurs', 'icon' => '♧', 'show' => $role === 'ADMINISTRATEUR'],
    ['label' => 'Journal', 'url' => '/admin/journal', 'icon' => '▤', 'show' => $role === 'ADMINISTRATEUR'],
];
$pageTitles = [
    '/dashboard' => 'Tableau de bord', '/clients' => 'Gestion des clients',
    '/produits' => 'Gestion des produits', '/categories' => 'Gestion des catégories',
    '/commandes' => 'Gestion des commandes', '/stocks' => 'Gestion du stock',
    '/profile' => 'Mon profil', '/admin/utilisateurs' => 'Gestion des utilisateurs'
];
$pageTitle = 'Gargote';
foreach ($pageTitles as $prefix => $label) {
    if (str_starts_with($currentPath, $prefix)) { $pageTitle = $label; break; }
}
if (str_contains($currentPath, '/modifier')) $pageTitle = 'Modification';
elseif (str_contains($currentPath, '/nouveau')) $pageTitle = 'Nouvel enregistrement';
elseif (str_contains($currentPath, '/mouvements')) $pageTitle = 'Historique des mouvements';
elseif (preg_match('~/(\d+)$~', $currentPath)) $pageTitle = 'Détails';
?>
<link rel="stylesheet" href="/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/app-layout.css">
<div class="gargote-shell">
    <aside class="gargote-sidebar" id="gargoteSidebar">
        <a class="gargote-brand" href="/dashboard" aria-label="Gargote - accueil">
            <img src="/images/logo-gargote.svg" alt="" class="gargote-logo">
            <span><strong>GARGOTE</strong><small>Gestion restaurant</small></span>
        </a>
        <div class="sidebar-caption">MENU PRINCIPAL</div>
        <nav class="sidebar-nav" aria-label="Navigation principale">
            <?php foreach ($menu as $item): if (!$item['show']) continue;
                $active = $currentPath === $item['url'] || ($item['url'] !== '/dashboard' && str_starts_with($currentPath, $item['url'] . '/'));
            ?>
                <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>" class="sidebar-link <?= $active ? 'active' : '' ?>">
                    <span class="sidebar-icon" aria-hidden="true"><?= $item['icon'] ?></span>
                    <span><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-bottom">
            <a href="/profile" class="sidebar-link <?= str_starts_with($currentPath, '/profile') ? 'active' : '' ?>"><span class="sidebar-icon">⚙</span><span>Mon profil</span></a>
            <form method="POST" action="/logout" onsubmit="return confirm('Voulez-vous vraiment vous déconnecter ?');">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="sidebar-link sidebar-logout"><span class="sidebar-icon">↪</span><span>Déconnexion</span></button>
            </form>
        </div>
    </aside>
    <div class="gargote-main">
        <header class="gargote-topbar">
            <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Ouvrir le menu" aria-controls="gargoteSidebar" aria-expanded="false">☰</button>
            <div class="topbar-heading"><span class="topbar-eyebrow">ESPACE DE GESTION</span><strong><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div class="topbar-user"><span class="user-avatar"><?= htmlspecialchars(strtoupper(substr($displayName, 0, 1)), ENT_QUOTES, 'UTF-8') ?></span><span class="user-details"><strong><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars(ucfirst(strtolower($role)), ENT_QUOTES, 'UTF-8') ?></small></span></div>
        </header>
        <main class="gargote-content">
            <div class="content-inner">

<?php
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$segments = array_values(array_filter(explode('/', trim($uri, '/'))));
$labels = ['dashboard'=>'Accueil','categories'=>'Catégories','produits'=>'Produits','commandes'=>'Commandes','stocks'=>'Stocks','clients'=>'Clients','modifier'=>'Modifier','nouveau'=>'Nouveau','mouvements'=>'Historique'];
$crumbs = [['Accueil','/dashboard']]; $path='';
foreach ($segments as $i=>$segment) { $path .= '/'.$segment; $label=$labels[$segment] ?? (ctype_digit($segment) ? 'Détail' : ucfirst(str_replace('-', ' ', $segment))); $crumbs[]=[$label,$path]; }
?>
<nav aria-label="Fil d’Ariane" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/dashboard">Accueil</a></li><?php foreach(array_slice($crumbs,1) as $i=>$crumb): ?><li class="breadcrumb-item <?= $i===count($crumbs)-2?'active':'' ?>"><?php if($i!==count($crumbs)-2): ?><a href="<?= htmlspecialchars($crumb[1],ENT_QUOTES,'UTF-8') ?>"><?= htmlspecialchars($crumb[0],ENT_QUOTES,'UTF-8') ?></a><?php else: ?><?= htmlspecialchars($crumb[0],ENT_QUOTES,'UTF-8') ?><?php endif ?></li><?php endforeach ?></ol></nav>
<?php if (!empty($_SESSION['message'])): ?><div class="alert alert-info alert-dismissible fade show" role="status"><span aria-hidden="true">ℹ️</span> <?= htmlspecialchars((string)$_SESSION['message'],ENT_QUOTES,'UTF-8') ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div><?php unset($_SESSION['message']); endif ?>

<?php
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mon profil - Gargote</title>

    <style>
        .gargote-content .profile-page { 
            max-width: 1050px; 
            margin: 0 auto; 
            color: #243447; 
        }

        .gargote-content .profile-page .profile-heading { 
            margin: 4px 0 24px; 
            font-size: 29px; 
            text-align: left; 
            color: #20364b; 
        }

        .gargote-content .profile-page .top-actions { 
            display:flex; 
            justify-content:flex-start; 
            *margin: 0 0 18px; 
        }

        .gargote-content .profile-page .back { 
            display:inline-flex; 
            align-items:center; 
            gap:8px; 
            padding:10px 17px; 
            border-radius:9px; 
            background:#fff1dc; 
            color:#20364b; 
            text-decoration:none; 
            font-weight:700; transition:.2s; 
        }

        .gargote-content .profile-page .back:hover { 
            background:#f2a23a; 
            color:#20364b; 
            transform:translateX(-2px); 
        }

        .gargote-content .profile-page .profile-card { 
            background:#fff !important; 
            border:1px solid #e4eaf0 !important; 
            border-radius:15px !important; 
            padding:25px 28px !important; 
            margin:0 0 20px !important; 
            box-shadow:0 5px 18px rgba(32,54,75,.06) !important; 
        }

        .gargote-content .profile-page .profile-card h2 { 
            margin:0 0 18px; 
            color:#20364b; 
            font-size:21px; 
            font-weight:700; 
        }

        .gargote-content .profile-page .profile-card h3 { 
            margin:0 0 16px; 
            color:#294b66; 
            font-size:17px; 
            font-weight:700; 
        }

        .gargote-content .profile-page label { 
            display:block; 
            margin:16px 0 7px; 
            color:#34495e; 
            font-size:14px; 
            font-weight:650; 
        }

        .gargote-content .profile-page input:not([type=hidden]) { 
            display:block; 
            width:100%; 
            min-height:44px; 
            padding:10px 13px; 
            border:1px solid #d7e0e8; 
            border-radius:9px; 
            background:#fbfcfd; 
            color:#243447; 
            font-size:14px; 
            transition:border-color .2s, box-shadow .2s; 
        }

        .gargote-content .profile-page input:not([type=hidden]):focus { 
            outline:0; 
            border-color:#294b66; 
            box-shadow:0 0 0 3px rgba(41,75,102,.12); 
            background:#fff; 
        }

        .gargote-content .profile-page .profile-info { 
            margin:7px 0; 
            color:#718096; 
            font-size:14px; 
        }

        .gargote-content .profile-page .profile-info strong { 
            color:#34495e; 
        }

        .gargote-content .profile-page .profile-actions { 
            display:flex; 
            flex-wrap:wrap; 
            gap:10px; 
            margin-top:19px; 
        }

        .gargote-content .profile-page .profile-btn { 
            display:inline-flex; 
            align-items:center; 
            justify-content:center; 
            gap:8px; 
            min-height:42px; 
            margin:0 !important; 
            padding:10px 18px !important; 
            border:1px solid #20364b !important; 
            border-radius:9px !important; 
            background:#20364b !important; 
            color:#fff !important; 
            font-size:14px; 
            font-weight:650; 
            cursor:pointer; 
            box-shadow:0 3px 8px rgba(32,54,75,.12); 
            transition:background .2s, border-color .2s, transform .2s, box-shadow .2s;
         }

        .gargote-content .profile-page .profile-btn:hover { 
            background:#294b66 !important; 
            border-color:#294b66 !important; 
            transform:translateY(-1px); 
            box-shadow:0 5px 12px rgba(32,54,75,.17); 
        }

        .gargote-content .profile-page .profile-btn-accent { 
            background:#f2a23a !important; 
            border-color:#f2a23a !important; 
            color:#20364b !important; 
        }

        .gargote-content .profile-page .profile-btn-accent:hover { 
            background:#e89427 !important; 
            border-color:#e89427 !important; 
        }

        .gargote-content .profile-page .profile-alert { 
            padding:13px 16px; 
            margin:0 0 18px; 
            border-radius:10px; 
            font-size:14px; 
        }

        .gargote-content .profile-page .success { 
            background:#e8f4ed; 
            color:#176b45; 
            border:1px solid #cce6d6; 
        }

        .gargote-content .profile-page .error { 
            background:#fff0ef; 
            color:#a83232; 
            border:1px solid #f2d0cd; 
        }

        .gargote-content .profile-page .pending-email { 
            padding:11px 13px; 
            border-radius:9px; 
            background:#fff8ec; 
            color:#72501e; 
            font-size:14px; 
        }

        @media(max-width:600px) { 
            .gargote-content .profile-page .profile-card { 
                padding:19px 16px !important; 
            }
            .gargote-content .profile-page .profile-heading { 
                font-size:25px; 
            } 
            .gargote-content .profile-page .profile-btn { 
                width:100%; 
            } 
        }
    </style>
</head>

<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container profile-page">

    <div class="top-actions">
        <a href="<?= $e(AuthMiddleware::homeUrl()) ?>" class="back">← Retour</a>
    </div>

    <h1 class="profile-heading">Mon profil</h1>

    <?php if (!empty($message)): ?>
        <div class="profile-alert success">
            <?= $e($message) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="profile-alert error">
            <?= $e($error) ?>
        </div>
    <?php endif; ?>

    <!-- Informations du compte -->
    <div class="card profile-card">

        <h2>Informations personnelles</h2>

        <p class="profile-info">
            Rôle : <strong><?= $e($user['role']) ?></strong>
        </p>

        <p class="profile-info">
            Compte créé le :
            <strong><?= $e($user['created_at']) ?></strong>
        </p>

        <form action="/profile/update" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <label for="nom">Nom</label>

            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= $e($user['nom']) ?>"
                required
                maxlength="150"
            >

            <label for="prenom">Prénom</label>

            <input
                type="text"
                id="prenom"
                name="prenom"
                value="<?= $e($user['prenom']) ?>"
                required
                maxlength="150"
            >

            <div class="profile-actions">
                <button type="submit" class="profile-btn">✓ Enregistrer les modifications</button>
            </div>

        </form>

    </div>

    <!-- Vérification de l'adresse e-mail -->
    <div class="card profile-card">

        <?php if (empty($user['email_verified_at']) || !empty($user['pending_email'])): ?>
            <h2>Vérification de l'adresse e-mail</h2>

            <form action="/resend-verification" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $e($csrfToken) ?>"
                >

                <div class="profile-actions">
                    <button type="submit" class="profile-btn profile-btn-accent">↻ Renvoyer le lien de vérification</button>
                </div>

            </form>

        <?php endif; ?>

        <h3>Changer mon adresse e-mail</h3>

        <?php if (!empty($user['pending_email'])): ?>
            <p class="pending-email">Nouvelle adresse en attente : <strong><?= $e($user['pending_email']) ?></strong></p>
        <?php endif; ?>

        <form action="/change-email" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <label for="new_email">Nouvelle adresse e-mail</label>

            <input
                type="email"
                id="new_email"
                name="email"
                required
            >

            <div class="profile-actions">
                <button type="submit" class="profile-btn profile-btn-accent">✉ Demander le changement</button>
            </div>

        </form>

    </div>

    <!-- Changement du mot de passe -->
    <div class="card profile-card">

        <h2>Changer mon mot de passe</h2>

        <form action="/profile/password" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <label for="current_password">
                Mot de passe actuel
            </label>

            <input
                type="password"
                id="current_password"
                name="current_password"
                required
                autocomplete="current-password"
            >

            <label for="new_password">
                Nouveau mot de passe
            </label>

            <input
                type="password"
                id="new_password"
                name="new_password"
                minlength="8"
                required
                autocomplete="new-password"
            >

            <label for="confirm_password">
                Confirmer le nouveau mot de passe
            </label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                required
                autocomplete="new-password"
            >

            <div class="profile-actions">
                <button type="submit" class="profile-btn">🔒 Changer le mot de passe</button>
            </div>

        </form>

    </div>

</div>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>
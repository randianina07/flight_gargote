<?php

?>
<form
    method="POST"
    action="/logout"
    class="logout-form"
    onsubmit="if (!confirm('Voulez-vous vraiment vous déconnecter ?')) { return false; } this.querySelector('button').disabled = true; this.querySelector('button').textContent = 'Déconnexion...';"
>
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
    >

    <button type="submit" class="logout-btn">Se déconnecter</button>
</form>

<style>
    .logout-form {
        display: inline-block;
        margin: 0;
    }

    .logout-form .logout-btn {
        margin: 0;
        padding: 10px 16px;
        background: #dc2626;
        color: #fff;
        border: none;
        border-radius: 7px;
        font-weight: bold;
        font-size: 14px;
        cursor: pointer;
    }

    .logout-form .logout-btn:hover {
        background: #b91c1c;
    }

    .logout-form .logout-btn:disabled {
        opacity: 0.7;
        cursor: wait;
    }
</style>
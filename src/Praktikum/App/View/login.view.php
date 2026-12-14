<?php
$title = $data['title'] ?? 'Login';

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/navigation.php';
?>

<main>

    <h2>Anmeldung</h2>

    <?php if (!empty($data['error'])): ?>

        <p style="color: red;">
            <?= htmlspecialchars($data['error']) ?>
        </p>

    <?php endif; ?>

    <form action="<?= htmlspecialchars(Router::generateUrl('login')) ?>"
          method="POST">

        <p>
            <label for="username">Benutzername:</label>

            <input type="text"
                   id="username"
                   name="username"
                   required>
        </p>

        <p>
            <label for="password">Passwort:</label>

            <input type="password"
                   id="password"
                   name="password"
                   required>
        </p>

        <button type="submit">Anmelden</button>

    </form>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
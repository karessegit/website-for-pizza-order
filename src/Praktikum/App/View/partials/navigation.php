<nav class="main-nav">

    <a href="<?= htmlspecialchars(Router::generateUrl('order')) ?>">
        Bestellung
    </a>

    <a href="<?= htmlspecialchars(Router::generateUrl('baker')) ?>">
        Bäcker
    </a>

    <a href="<?= htmlspecialchars(Router::generateUrl('driver')) ?>">
        Fahrer
    </a>

    <a href="<?= htmlspecialchars(Router::generateUrl('customer')) ?>">
        Kunde
    </a>

    <?php if (isset($_SESSION['role'])): ?>

        <form action="<?= htmlspecialchars(Router::generateUrl('logout')) ?>"
              method="POST"
              style="display: inline;">

            <button type="submit">Logout</button>

        </form>

    <?php else: ?>

        <a href="<?= htmlspecialchars(Router::generateUrl('login')) ?>">
            Login
        </a>

    <?php endif; ?>

</nav>
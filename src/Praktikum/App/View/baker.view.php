<?php
$title = $data['title'] ?? 'Backer';

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/navigation.php';
?>

<main>
    <h1>Bäcker - Bestellungen</h1>

<?php if (empty($data['orders'])): ?>

    <p>Keine offenen Bestellungen vorhanden.</p>

<?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Bestellnummer</th>
                <th>Pizza</th>
                <th>Bestellzeit</th>
                <th>Status</th>
                <th>Aktion</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($data['orders'] as $order): ?>
                <tr>
                    <td>
                        <?= (int)$order['ordering_id'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['article_name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['ordering_time']) ?>
                    </td>

                    <td>
                        <?php if ((int)$order['status'] === 0): ?>
                            Bestellt
                        <?php elseif ((int)$order['status'] === 1): ?>
                            In Vorbereitung
                        <?php elseif ((int)$order['status'] === 2): ?>
                            Fertig
                        <?php endif; ?>
                    </td>

                    <td>
                        <form action="<?= Router::generateUrl('baker') ?>"
                              method="POST">

                            <input type="hidden"
                                   name="ordered_article_id"
                                   value="<?= (int)$order['ordered_article_id'] ?>">

                            <?php if ((int)$order['status'] === 0): ?>

                                <input type="hidden"
                                       name="status"
                                       value="1">

                                <button type="submit">
                                    In Vorbereitung
                                </button>

                            <?php elseif ((int)$order['status'] === 1): ?>

                                <input type="hidden"
                                       name="status"
                                       value="2">

                                <button type="submit">
                                    Fertig
                                </button>

                            <?php endif; ?>

                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
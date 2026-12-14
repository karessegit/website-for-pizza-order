<?php
$title = $data['title'] ?? 'Fahrer';

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/navigation.php';
?>

<main>

    <h1>Fahrer - Lieferungen</h1>

    <?php if (empty($data['orders'])): ?>

        <p>Keine Lieferungen vorhanden.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Bestellnummer</th>
                    <th>Pizzen</th>
                    <th>Lieferadresse</th>
                    <th>Bestellzeit</th>
                    <th>Gesamtpreis</th>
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
                            <?= htmlspecialchars($order['article_names']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['address']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['ordering_time']) ?>
                        </td>

                        <td>
                            <?= number_format(
                                (float)$order['total_price'],
                                2,
                                ',',
                                '.'
                            ) ?> €
                        </td>

                        <td>
                            <?php if ((int)$order['status'] === 2): ?>

                                Fertig

                            <?php elseif ((int)$order['status'] === 3): ?>

                                Unterwegs

                            <?php endif; ?>
                        </td>

                        <td>
                            <form
                                action="<?= htmlspecialchars(Router::generateUrl('driver')) ?>"
                                method="POST"
                            >

                                <input
                                    type="hidden"
                                    name="ordering_id"
                                    value="<?= (int)$order['ordering_id'] ?>"
                                >

                                <?php if ((int)$order['status'] === 2): ?>

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="unterwegs"
                                    >

                                    <button type="submit">
                                        Unterwegs
                                    </button>

                                <?php elseif ((int)$order['status'] === 3): ?>

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="ausgeliefert"
                                    >

                                    <button type="submit">
                                        Ausgeliefert
                                    </button>

                                <?php endif; ?>

                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    <?php endif; ?>

    <p>
        <a href="<?= htmlspecialchars(Router::generateUrl('order')) ?>">
            Zur Bestellseite
        </a>
    </p>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
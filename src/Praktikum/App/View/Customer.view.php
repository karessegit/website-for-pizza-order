
<?php
$title = $data['title'] ?? 'Kunde';

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/navigation.php';
?>

<main>

<h1>Kundenstatus</h1>

<?php if ($data['ordering_id'] === null): ?>

    <p>Keine Bestellung vorhanden.</p>

<?php else: ?>

    <h2>Vielen Dank für Ihre Bestellung!</h2>

    <p>
        Bestellnummer:
        <?= (int)$data['ordering_id'] ?>
    </p>

    <?php if (empty($data['orders'])): ?>

        <p>Ihre Bestellung wurde ausgeliefert.</p>

    <?php else: ?>

        <table>
            <thead>
                <tr>
                    <th>Pizza</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($data['orders'] as $order): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($order['article_name']) ?>
                        </td>

                        <td>
                            <?php
                            echo match ((int)$order['status']) {
                                0 => 'Bestellt',
                                1 => 'In Vorbereitung',
                                2 => 'Fertig',
                                3 => 'Unterwegs',
                                default => 'Unbekannt'
                            };
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>

<?php endif; ?>

<p>
    <a href="/Praktikum/customer">
        Status aktualisieren
    </a>
</p>

<p>
    <a href="/Praktikum/order">
        Neue Bestellung aufgeben
    </a>
</p>

</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

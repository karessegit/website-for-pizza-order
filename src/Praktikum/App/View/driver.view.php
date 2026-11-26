
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Fahrer - Pizzaservice</title>
</head>
<body>

<h1>Fahrer - Lieferungen</h1>

<?php if (empty($data['orders'])): ?>

    <p>Keine Lieferungen vorhanden.</p>

<?php else: ?>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Bestellnummer</th>
                <th>Pizza</th>
                <th>Lieferadresse</th>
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
                        <?= htmlspecialchars($order['address']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['ordering_time']) ?>
                    </td>

                    <td>
                        <?php if ((int)$order['status'] === 2): ?>
                            Fertig
                        <?php elseif ((int)$order['status'] === 3): ?>
                            Unterwegs
                        <?php endif; ?>
                    </td>

                    <td>
                       <form action="<?= Router::generateUrl('driver') ?>"
      method="POST">

                            <input
                                type="hidden"
                                name="ordered_article_id"
                                value="<?= (int)$order['ordered_article_id'] ?>"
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
    <a href="/Praktikum/order">
        Zur Bestellseite
    </a>
</p>

</body>
</html>


<?php
$title = $data['title'] ?? 'Pizza bestellen';

require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/navigation.php';
?>

<main>

<h1>Pizza bestellen</h1>


<h2>Speisekarte</h2>

<form action="/Praktikum/order" method="POST">

    <?php foreach ($data['articles'] as $article): ?>

        <article>
            <h3><?= htmlspecialchars($article['name']) ?></h3>

            <img
                src="/Praktikum/assets/bilder/<?= rawurlencode(basename($article['picture'])) ?>"
                alt="<?= htmlspecialchars($article['name']) ?>"
                width="150"
            >

            <p>
                Preis:
                <?= number_format((float)$article['price'], 2, ',', '.') ?> €
            </p>

            <label for="pizza-<?= (int)$article['article_id'] ?>">
                Anzahl:
            </label>

            <input
                type="number"
                id="pizza-<?= (int)$article['article_id'] ?>"
                name="quantity[<?= (int)$article['article_id'] ?>]"
                min="0"
                max="20"
                value="0"
            >
        </article>

    <?php endforeach; ?>

    <h2>Lieferadresse</h2>

    <label for="address">Adresse:</label>

    <textarea
        id="address"
        name="address"
        required
    ></textarea>

    <p>
        <button type="submit">Bestellen</button>
    </p>

</form>


</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

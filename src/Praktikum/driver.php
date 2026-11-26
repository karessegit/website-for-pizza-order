<?php
$pageUrl = 'http://localhost/Praktikum/driver.php';
$pageTitle = 'Pizzaservice – Fahrer';
$pageHeading = 'Fahrer';
$pageDescription = 'Lieferübersicht für den Fahrer.';
?>

<!DOCTYPE html>
<html lang="de">
<?php require 'partials/head.php'; ?>
<body>
    <?php require 'partials/header.php'; ?>

    <main>
        <h2>Lieferungen</h2>
        <form action="https://echo.hofmann-thomas.de" method="post">
            <h3>Bestellung 1</h3>

            <p>Adresse: Musterstraße 10, Darmstadt</p>
            <p>Pizzen: Margherita, Salami</p>
            <p>Gesamtpreis: 18,00 €</p>

            <p>
                <input type="radio" id="bereit_1" name="bestellung_1"
                       value="bereit" checked>
                <label for="bereit_1">Bereit zur Lieferung</label>
            </p>

            <p>
                <input type="radio" id="unterwegs_1" name="bestellung_1"
                       value="unterwegs">
                <label for="unterwegs_1">Unterwegs</label>
            </p>

            <p>
                <input type="radio" id="geliefert_1" name="bestellung_1"
                       value="geliefert">
                <label for="geliefert_1">Geliefert</label>
            </p>

            <button type="submit">Status speichern</button>
        </form>
    </main>

    <?php require 'partials/footer.php'; ?>
</body>
</html>

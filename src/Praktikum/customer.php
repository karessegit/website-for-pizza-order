<?php
$pageUrl = 'http://localhost/Praktikum/customer.php';
$pageTitle = 'Pizzaservice – Kunde';
$pageHeading = 'Kunde';
$pageDescription = 'Status Ihrer Bestellung.';
?>

<!DOCTYPE html>
<html lang="de">
<?php require 'partials/head.php'; ?>
<body>
    <?php require 'partials/header.php'; ?>

    <main>
        <h2>Ihre Bestellung</h2>

        <h3>Bestellung 1</h3>
        <p>Margherita – 8,50 €</p>
        <p>Salami – 9,50 €</p>
        <p>Gesamtpreis: 18,00 €</p>
        <p>Status: Im Ofen</p>
    </main>

    <?php require 'partials/footer.php'; ?>
</body>
</html>
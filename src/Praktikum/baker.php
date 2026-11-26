<?php
$pageUrl = 'http://localhost/Praktikum/baker.php';
$pageTitle = 'Pizzaservice – Bäcker';
$pageHeading = 'Bäcker';
$pageDescription = 'Bestellübersicht für den Bäcker.';
?>

<!DOCTYPE html>
<html lang="de">
<?php require 'partials/head.php'; ?>
<body>
    <?php require 'partials/header.php'; ?>

    <main>
        <h2>Bestellte Pizzen</h2>
        <form action="https://echo.hofmann-thomas.de" method="post">
            <h3>Margherita – Bestellung 1</h3>
            <p>
              <input type="radio" id="bestellt_1" name="pizza_1"
                     value="bestellt" checked>
              <label for="bestellt_1">Bestellt</label>
           </p>

           <p>
              <input type="radio" id="ofen_1" name="pizza_1"
                     value="im_ofen">
              <label for="ofen_1">Im Ofen</label>
          </p>

          <p>
             <input type="radio" id="fertig_1" name="pizza_1"
                    value="fertig">
             <label for="fertig_1">Fertig</label>
          </p>

          

          <h3>Salami – Bestellung 1</h3>

          <p>
              <input type="radio" id="bestellt_2" name="pizza_2"
                     value="bestellt" checked>
              <label for="bestellt_2">Bestellt</label>
          </p>

          <p>
              <input type="radio" id="ofen_2" name="pizza_2"
                     value="im_ofen">
              <label for="ofen_2">Im Ofen</label>
          </p>

          <p>
              <input type="radio" id="fertig_2" name="pizza_2"
                     value="fertig">
              <label for="fertig_2">Fertig</label>
          </p>

          <button type="submit">Status speichern</button>
          </form>
    </main>

    <?php require 'partials/footer.php'; ?>
</body>
</html>

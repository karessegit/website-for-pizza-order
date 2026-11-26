<?php
$title = "About";
require 'partials/head.php';
require 'partials/header.php';
require 'partials/navigation.php';
?>
<main>
    <section>
        <h2>About</h2>
        <p>This demo page is reachable via <code>/about</code>.</p>
        <p>The URL is rewritten by <code>.htaccess</code> to <code>index.php?url=about</code>.</p>
        <p>In <code>index.php</code>, the router splits <code>url</code> into <code>base</code>, <code>resource</code> and <code>parameter</code>. The <code>switch</code> uses <code>$route['base']</code> to select <code>AboutController</code>.</p>
        <p>This is the same pattern you can use for your own routes and pages.</p>
    </section>
</main>
<?php require 'partials/footer.php'; ?>

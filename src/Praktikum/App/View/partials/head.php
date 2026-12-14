<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">

    <title><?= htmlspecialchars(
        $title ?? 'Pizzaservice',
        ENT_QUOTES,
        'UTF-8'
    ) ?></title>

    <link rel="stylesheet"
          href="<?= htmlspecialchars(Router::generateUrl('assets/css/style.css')) ?>">

    <script
        src="<?= htmlspecialchars(Router::generateUrl('assets/js/script.js')) ?>"
        defer>
    </script>
</head>
<body>
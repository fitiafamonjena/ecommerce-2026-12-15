<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre) ?></title>
    <base href="<?= Flight::request()->base ?>/">
    <!-- liens CSS du template, chemins relatifs à public/ -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?= $header ?>
<?= $contenu ?>
<?= $footer ?>
<!-- balises script du template -->
<script src="assets/js/main.js"></script>
</body>
</html>
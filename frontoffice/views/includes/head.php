<?php /* includes/head.php : contenu de <head> UNIQUEMENT.
         Variables attendues : $pageTitle, $extraHead (optionnel) */ ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'AgriSmart') ?> | AgriSmart</title>
<meta name="description" content="AgriSmart : plateforme web guidée par l'IA pour une agriculture durable.">

<!-- Polices et icônes -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Charte graphique AgriSmart -->
<link href="css/agrismart.css" rel="stylesheet">

<?php if (!empty($extraHead)): ?>
    <?= $extraHead ?>
<?php endif; ?>

<!doctype html>
<html lang="el" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?=htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= $base_path ?>../pictures/book.svg">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">

    <?php // Load Leaflet (CSS and JS) only on pages that display a map. ?>
    <?php if (!empty($use_leaflet)): ?>
    <link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
    crossorigin=""/>
     <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin="" defer></script>
    <?php endif; ?>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geologica:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/style.css">   

    <?php if (!empty($js_path)): ?>
    <script src="<?=htmlspecialchars($js_path, ENT_QUOTES, 'UTF-8') ?>" defer></script>
    <?php endif; ?>
    </head>
<body>

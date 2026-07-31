<?php
/**
 * Header HTML (meta tags, CSS links, Open Graph)
 * Requiere que las variables $pageTitle y $pageDescription estén definidas antes de incluir
 */
$pageTitle       = $pageTitle       ?? SITE_NAME . ' - Inicio';
$pageDescription = $pageDescription ?? 'Colegio Profesional de Fonoaudiología de la Provincia de Santa Fe - 1° Circunscripción. Información institucional, matrícula y búsqueda de profesionales.';
$pageImage       = $pageImage       ?? SITE_URL . '/assets/images/og-image.jpg';
$canonicalUrl    = $canonicalUrl    ?? SITE_URL . $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="<?= h($pageDescription) ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= h($canonicalUrl) ?>">

    <!-- Open Graph -->
    <meta property="og:type"        content="website">
    <meta property="og:title"       content="<?= h($pageTitle) ?>">
    <meta property="og:description" content="<?= h($pageDescription) ?>">
    <meta property="og:image"       content="<?= h($pageImage) ?>">
    <meta property="og:url"         content="<?= h($canonicalUrl) ?>">
    <meta property="og:locale"      content="es_AR">
    <meta property="og:site_name"   content="<?= h(SITE_NAME) ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?= h($pageTitle) ?>">
    <meta name="twitter:description" content="<?= h($pageDescription) ?>">
    <meta name="twitter:image"       content="<?= h($pageImage) ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
    <link rel="apple-touch-icon"          href="/assets/images/apple-touch-icon.png">

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:wght@400;700&display=swap">
</head>
<body>
    <a href="#main-content" class="skip-link">Saltar al contenido principal</a>

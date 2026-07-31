<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Historia | ' . SITE_NAME;
$pageDescription = 'Historia e hitos del Colegio Profesional de Fonoaudiología de Santa Fe – 1° Circunscripción.';
$canonicalUrl    = SITE_URL . '/pages/historia.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li><a href="/pages/institucional.php">Institucional</a></li>
            <li>Historia</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Trayectoria</span>
        <h1>Historia del Colegio</h1>
        <p>Décadas de trabajo al servicio de la profesión y la comunidad santafesina.</p>
    </div>
</div>
<main id="main-content">
    <div class="section">
        <div class="container">
            <div class="content-block reveal">
                <h2>Orígenes</h2>
                <p>El Colegio Profesional de Fonoaudiología de la Provincia de Santa Fe – 1° Circunscripción fue fundado con el objetivo de encuadrar legalmente el ejercicio de la fonoaudiología y otorgar a sus profesionales un ámbito de representación y defensa.</p>

                <h2>Desarrollo institucional</h2>
                <p>A lo largo de su historia, el Colegio ha trabajado activamente para consolidar la profesión fonoaudiológica en el ámbito sanitario provincial, promoviendo la educación continua, el diálogo con las instituciones y la protección de los derechos de los profesionales matriculados.</p>

                <h2>Presente</h2>
                <p>Hoy el Colegio cuenta con un padrón de profesionales matriculados que ejercen en toda la primera circunscripción de la Provincia de Santa Fe, brindando servicios de atención en diversas áreas como audiología, voz, lenguaje, deglución y comunicación.</p>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

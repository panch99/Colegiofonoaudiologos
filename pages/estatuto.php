<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Estatuto | ' . SITE_NAME;
$pageDescription = 'Estatuto y normativa del Colegio Profesional de Fonoaudiología de Santa Fe – 1° Circunscripción.';
$canonicalUrl    = SITE_URL . '/pages/estatuto.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li><a href="/pages/institucional.php">Institucional</a></li>
            <li>Estatuto</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Normativa</span>
        <h1>Estatuto</h1>
        <p>Reglamento y disposiciones que rigen el funcionamiento del Colegio.</p>
    </div>
</div>
<main id="main-content">
    <div class="section">
        <div class="container">
            <div class="content-block reveal">
                <h2>Estatuto del Colegio</h2>
                <p>El Estatuto del Colegio Profesional de Fonoaudiología establece su organización, objetivos, derechos y obligaciones de los matriculados, funcionamiento del Consejo Directivo y demás disposiciones institucionales.</p>
                <p>Para acceder al texto completo del Estatuto podés solicitarlo en la sede del Colegio o comunicarte por email a <a href="mailto:<?= h(SITE_EMAIL) ?>"><?= h(SITE_EMAIL) ?></a>.</p>

                <h2>Código de Ética</h2>
                <p>El ejercicio de la fonoaudiología está regido por un Código de Ética que establece los principios, deberes y responsabilidades de los profesionales matriculados.</p>
                <p>El incumplimiento del Código de Ética puede dar lugar a sanciones disciplinarias por parte del Consejo Directivo del Colegio.</p>

                <h2>Consultas</h2>
                <p>Para consultas sobre normativa vigente, sanciones o procedimientos disciplinarios, contactate con el Colegio a través de <a href="/pages/contacto.php">nuestro formulario</a>.</p>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

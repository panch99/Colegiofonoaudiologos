<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Institucional | ' . SITE_NAME;
$pageDescription = 'Conocé la historia, misión y objetivos del Colegio Profesional de Fonoaudiología de Santa Fe – 1° Circunscripción.';
$canonicalUrl    = SITE_URL . '/pages/institucional.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li>Institucional</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Quiénes somos</span>
        <h1>El Colegio</h1>
        <p>Organismo oficial que regula y representa el ejercicio de la Fonoaudiología en Santa Fe.</p>
    </div>
</div>
<main id="main-content">
    <div class="section">
        <div class="container">
            <div class="content-block reveal">
                <h2>Misión</h2>
                <p>El Colegio Profesional de Fonoaudiología de la Provincia de Santa Fe – 1° Circunscripción es el organismo público no estatal que nuclea, representa y regula el ejercicio de la profesión fonoaudiológica en su jurisdicción.</p>
                <p>Velamos por la calidad y ética profesional, garantizando que la comunidad acceda a fonoaudiólogos debidamente habilitados y certificados.</p>

                <h2>Objetivos</h2>
                <ul>
                    <li>Ordenar y fiscalizar el ejercicio ético de la profesión.</li>
                    <li>Defender los derechos e intereses de los profesionales matriculados.</li>
                    <li>Representar a la profesión ante organismos públicos y privados.</li>
                    <li>Promover la formación continua y actualización científica.</li>
                    <li>Colaborar con el sistema de salud provincial en materia fonoaudiológica.</li>
                    <li>Orientar a la comunidad en la búsqueda de profesionales habilitados.</li>
                </ul>

                <h2>Marco legal</h2>
                <p>El Colegio fue creado por ley provincial y opera bajo las normas que regulan el ejercicio de las profesiones de la salud en la Provincia de Santa Fe.</p>
                <p>La matrícula otorgada por el Colegio es requisito legal indispensable para ejercer la fonoaudiología en la jurisdicción correspondiente a la Primera Circunscripción.</p>

                <h2>Sede</h2>
                <p>Nuestra sede se encuentra en la ciudad de Santa Fe, capital provincial, atendiendo a los matriculados y a la comunidad en general.</p>
                <p>Para consultas, trámites o información adicional podés comunicarte a través de nuestra <a href="/pages/contacto.php">página de contacto</a>.</p>
            </div>
            <div class="mt-8">
                <a href="/pages/autoridades.php" class="btn btn--primary btn--sm">Ver autoridades</a>
                &nbsp;
                <a href="/pages/historia.php" class="btn btn--outline btn--sm">Historia del Colegio</a>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

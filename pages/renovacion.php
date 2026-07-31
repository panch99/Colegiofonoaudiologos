<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Renovación de Matrícula | ' . SITE_NAME;
$pageDescription = 'Procedimiento para la renovación anual de matrícula profesional en el Colegio de Fonoaudiología de Santa Fe.';
$canonicalUrl    = SITE_URL . '/pages/renovacion.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li><a href="/pages/matriculados.php">Matriculados</a></li>
            <li>Renovación</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Trámite anual</span>
        <h1>Renovación de Matrícula</h1>
        <p>Mantené tu matrícula al día para continuar ejerciendo la profesión.</p>
    </div>
</div>
<main id="main-content">
    <div class="section">
        <div class="container">
            <div class="content-block reveal">
                <h2>¿Cuándo renovar?</h2>
                <p>La renovación de la matrícula se realiza anualmente. Es obligatoria para continuar ejerciendo la fonoaudiología en la jurisdicción de la Primera Circunscripción de Santa Fe.</p>

                <h2>Documentación requerida</h2>
                <ul>
                    <li>Formulario de renovación de matrícula completado.</li>
                    <li>Fotocopia del DNI actualizada.</li>
                    <li>Comprobante de pago del arancel de renovación.</li>
                    <li>Comprobante de domicilio actualizado (si cambió).</li>
                    <li>Constancia de formación continua (si corresponde según normativa vigente).</li>
                </ul>

                <h2>Mora y sanciones</h2>
                <p>La falta de renovación en tiempo y forma puede generar recargos por mora y, en casos graves, la suspensión temporal del ejercicio profesional hasta tanto se regularice la situación.</p>
                <p>Se recomienda realizar la renovación dentro de los plazos establecidos por el Consejo Directivo para cada período.</p>

                <h2>Consultas</h2>
                <p>Para consultas sobre vencimientos, descuentos especiales o situaciones particulares, contactate con el Colegio.</p>
            </div>
            <div class="mt-4">
                <a href="/pages/aranceles.php" class="btn btn--outline btn--sm">Ver aranceles</a>
                &nbsp;
                <a href="/pages/contacto.php" class="btn btn--primary btn--sm">Consultar</a>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

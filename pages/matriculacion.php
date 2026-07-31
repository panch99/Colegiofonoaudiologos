<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Matriculación | ' . SITE_NAME;
$pageDescription = 'Requisitos y procedimiento para obtener la matrícula profesional en el Colegio de Fonoaudiología de Santa Fe.';
$canonicalUrl    = SITE_URL . '/pages/matriculacion.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li><a href="/pages/matriculados.php">Matriculados</a></li>
            <li>Matriculación</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Trámite</span>
        <h1>Matriculación</h1>
        <p>Requisitos para obtener tu matrícula profesional.</p>
    </div>
</div>
<main id="main-content">
    <div class="section">
        <div class="container">
            <div class="content-block reveal">
                <h2>Requisitos para la matriculación</h2>
                <p>Para obtener la matrícula profesional en el Colegio Profesional de Fonoaudiología de la Provincia de Santa Fe – 1° Circunscripción, el solicitante deberá presentar la siguiente documentación:</p>
                <ul>
                    <li>Solicitud de matriculación completada y firmada.</li>
                    <li>Fotocopia del DNI (frente y dorso).</li>
                    <li>Título universitario habilitante (original y fotocopia).</li>
                    <li>Certificado analítico (original y fotocopia).</li>
                    <li>Certificado de buena conducta (expedido por la Policía).</li>
                    <li>2 fotos carnet actualizadas.</li>
                    <li>Comprobante de pago del arancel de matriculación.</li>
                    <li>Constancia de domicilio actualizada.</li>
                </ul>

                <h2>Procedimiento</h2>
                <ol>
                    <li>Reunir la documentación indicada.</li>
                    <li>Solicitar un turno en la sede del Colegio.</li>
                    <li>Presentar la documentación en el horario acordado.</li>
                    <li>Abonar el arancel correspondiente.</li>
                    <li>Aguardar la emisión de la matrícula (plazo estimado: 15 días hábiles).</li>
                </ol>

                <h2>Turnos y horarios</h2>
                <p>Para solicitar turno o realizar consultas sobre el proceso de matriculación, comunicarse con el Colegio a través de <a href="/pages/contacto.php">nuestros canales de contacto</a>.</p>
            </div>
            <div class="mt-4">
                <a href="/pages/aranceles.php" class="btn btn--outline btn--sm">Ver aranceles vigentes</a>
                &nbsp;
                <a href="/pages/contacto.php" class="btn btn--primary btn--sm">Solicitar turno</a>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

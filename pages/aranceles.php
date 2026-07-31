<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Aranceles | ' . SITE_NAME;
$pageDescription = 'Aranceles profesionales vigentes del Colegio de Fonoaudiología de Santa Fe – 1° Circunscripción.';
$canonicalUrl    = SITE_URL . '/pages/aranceles.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li><a href="/pages/matriculados.php">Matriculados</a></li>
            <li>Aranceles</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Vigente <?= date('Y') ?></span>
        <h1>Aranceles</h1>
        <p>Valores actualizados de aranceles profesionales para el período en curso.</p>
    </div>
</div>
<main id="main-content">
    <div class="section">
        <div class="container">
            <div class="content-block reveal">
                <h2>Aranceles de matrícula</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Concepto</th>
                            <th>Descripción</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Inscripción inicial</td>
                            <td>Matriculación nueva</td>
                            <td>Consultar</td>
                        </tr>
                        <tr>
                            <td>Renovación anual</td>
                            <td>Renovación de matrícula vigente</td>
                            <td>Consultar</td>
                        </tr>
                        <tr>
                            <td>Reposición de credencial</td>
                            <td>Por pérdida o deterioro</td>
                            <td>Consultar</td>
                        </tr>
                        <tr>
                            <td>Certificado de matrícula</td>
                            <td>Para presentar ante organismos</td>
                            <td>Consultar</td>
                        </tr>
                    </tbody>
                </table>

                <h2>Aranceles profesionales</h2>
                <p>El Colegio establece periódicamente los aranceles mínimos sugeridos para la atención de pacientes. Estos valores son orientativos y se actualizan según las condiciones económicas del período.</p>
                <p>Para obtener el listado actualizado de aranceles profesionales por prestación, solicitarlo en la sede del Colegio o comunicarse por email.</p>

                <h2>Actualización</h2>
                <p>Los aranceles son aprobados por el Consejo Directivo y publicados mediante resolución oficial. Los valores son actualizados periódicamente.</p>
                <p>Para consultas sobre aranceles específicos o situaciones de excepción, <a href="/pages/contacto.php">contactate con el Colegio</a>.</p>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

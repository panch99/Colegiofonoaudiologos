<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Matriculados | ' . SITE_NAME;
$pageDescription = 'Información para profesionales matriculados en el Colegio de Fonoaudiología de Santa Fe – 1° Circunscripción.';
$canonicalUrl    = SITE_URL . '/pages/matriculados.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li>Matriculados</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Área profesional</span>
        <h1>Matriculados</h1>
        <p>Información y recursos para profesionales matriculados en el Colegio.</p>
    </div>
</div>
<main id="main-content">
    <div class="section section--light">
        <div class="container">
            <div class="quick-access__grid">
                <a href="/pages/matriculacion.php" class="quick-card reveal">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <h3 class="quick-card__title">Matriculación</h3>
                    <p class="quick-card__text">Obtené tu matrícula profesional.</p>
                </a>
                <a href="/pages/renovacion.php" class="quick-card reveal">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                    </div>
                    <h3 class="quick-card__title">Renovación</h3>
                    <p class="quick-card__text">Renová tu matrícula anual.</p>
                </a>
                <a href="/pages/aranceles.php" class="quick-card reveal">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3 class="quick-card__title">Aranceles</h3>
                    <p class="quick-card__text">Consultá los aranceles vigentes.</p>
                </a>
                <a href="/pages/buscador.php" class="quick-card reveal">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    </div>
                    <h3 class="quick-card__title">Padrón</h3>
                    <p class="quick-card__text">Consultá el padrón de profesionales.</p>
                </a>
            </div>

            <div class="content-block reveal mt-8">
                <h2>Obligaciones del matriculado</h2>
                <ul>
                    <li>Mantener la matrícula al día mediante el pago de los aranceles correspondientes.</li>
                    <li>Comunicar al Colegio cualquier cambio en los datos personales o de contacto.</li>
                    <li>Cumplir con el Código de Ética profesional.</li>
                    <li>Participar de las instancias de formación continua propuestas por el Colegio.</li>
                    <li>Notificar el cese o suspensión temporal del ejercicio profesional.</li>
                </ul>

                <h2>Beneficios de la matriculación</h2>
                <ul>
                    <li>Habilitación legal para el ejercicio de la profesión en la 1° Circunscripción.</li>
                    <li>Representación gremial ante organismos públicos y privados.</li>
                    <li>Acceso a actividades de formación continua y actualización.</li>
                    <li>Asesoramiento legal y profesional.</li>
                    <li>Inclusión en el padrón oficial de profesionales habilitados.</li>
                </ul>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

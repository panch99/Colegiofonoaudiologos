<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Autoridades | ' . SITE_NAME;
$pageDescription = 'Consejo Directivo y autoridades del Colegio Profesional de Fonoaudiología de Santa Fe – 1° Circunscripción.';
$canonicalUrl    = SITE_URL . '/pages/autoridades.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';

/* Autoridades — ajustar con datos reales */
$autoridades = [
    ['rol' => 'Presidente',          'nombre' => 'Nombre Apellido'],
    ['rol' => 'Vicepresidente',      'nombre' => 'Nombre Apellido'],
    ['rol' => 'Secretaria',          'nombre' => 'Nombre Apellido'],
    ['rol' => 'Tesorera',            'nombre' => 'Nombre Apellido'],
    ['rol' => 'Vocal Titular',       'nombre' => 'Nombre Apellido'],
    ['rol' => 'Vocal Titular',       'nombre' => 'Nombre Apellido'],
    ['rol' => 'Vocal Suplente',      'nombre' => 'Nombre Apellido'],
    ['rol' => 'Revisor de Cuentas',  'nombre' => 'Nombre Apellido'],
];
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li><a href="/pages/institucional.php">Institucional</a></li>
            <li>Autoridades</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Gobierno</span>
        <h1>Autoridades</h1>
        <p>Consejo Directivo del período vigente.</p>
    </div>
</div>
<main id="main-content">
    <div class="section">
        <div class="container">
            <div class="autoridades-grid">
                <?php foreach ($autoridades as $i => $a): ?>
                <div class="autoridad-card reveal" style="transition-delay: <?= $i * 60 ?>ms">
                    <div class="autoridad-card__avatar" aria-hidden="true"><?= mb_strtoupper(mb_substr($a['nombre'], 0, 1)) ?></div>
                    <div class="autoridad-card__role"><?= h($a['rol']) ?></div>
                    <h3 class="autoridad-card__name"><?= h($a['nombre']) ?></h3>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

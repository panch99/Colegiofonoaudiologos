<?php
require_once dirname(__DIR__) . '/config.php';
$pageTitle       = 'Noticias | ' . SITE_NAME;
$pageDescription = 'Últimas noticias, resoluciones y comunicados del Colegio Profesional de Fonoaudiología de Santa Fe.';
$canonicalUrl    = SITE_URL . '/pages/noticias.php';
require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';

/*
 * Noticias de ejemplo.
 * Reemplazar con consulta real a la base de datos si existe tabla de noticias.
 * Ejemplo de query:
 *   $stmt = getDB()->query("SELECT * FROM noticias ORDER BY fecha DESC LIMIT 20");
 *   $noticias = $stmt->fetchAll();
 */
$noticias = [
    [
        'titulo'  => 'Resolución sobre aranceles ' . date('Y'),
        'fecha'   => date('d/m/Y'),
        'resumen' => 'El Consejo Directivo aprobó la actualización de aranceles profesionales para el año en curso, incluyendo los valores de matriculación, renovación y aranceles sugeridos por prestación.',
    ],
    [
        'titulo'  => 'Jornada de actualización profesional',
        'fecha'   => date('d/m/Y'),
        'resumen' => 'Se realizará una nueva jornada de formación continua abierta a todos los matriculados del Colegio. El encuentro abordará temáticas de actualidad en fonoaudiología clínica y educacional.',
    ],
    [
        'titulo'  => 'Convocatoria a Asamblea Ordinaria',
        'fecha'   => date('d/m/Y'),
        'resumen' => 'Se convoca a todos los matriculados a la Asamblea Ordinaria anual del Colegio Profesional. La misma tendrá lugar en la sede del Colegio en fecha a confirmar.',
    ],
    [
        'titulo'  => 'Nuevos requisitos para certificados de matrícula',
        'fecha'   => date('d/m/Y'),
        'resumen' => 'A partir de la fecha se modifican los requisitos para la emisión de certificados de matrícula destinados a organismos públicos y obras sociales. Consultá los detalles en sede.',
    ],
    [
        'titulo'  => 'Actualización de datos en el padrón',
        'fecha'   => date('d/m/Y'),
        'resumen' => 'Se solicita a todos los matriculados que verifiquen y actualicen sus datos de contacto en el Colegio para mantener el padrón oficial actualizado.',
    ],
    [
        'titulo'  => 'Acuerdo con obra social provincial',
        'fecha'   => date('d/m/Y'),
        'resumen' => 'El Colegio alcanzó un nuevo acuerdo de aranceles con la obra social provincial. Los profesionales podrán acceder a los valores acordados en la sede del Colegio.',
    ],
];
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li>Noticias</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Novedades</span>
        <h1>Noticias</h1>
        <p>Comunicados, resoluciones y novedades del Colegio.</p>
    </div>
</div>
<main id="main-content">
    <div class="section section--light">
        <div class="container">
            <div class="news-grid">
                <?php foreach ($noticias as $i => $noticia): ?>
                <article class="news-card reveal">
                    <div class="news-card__date"><time><?= h($noticia['fecha']) ?></time></div>
                    <h2 class="news-card__title"><?= h($noticia['titulo']) ?></h2>
                    <p class="news-card__excerpt"><?= h($noticia['resumen']) ?></p>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

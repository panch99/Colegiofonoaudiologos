<?php
/**
 * Página de inicio - Colegio Profesional de Fonoaudiología
 * Pcia. de Santa Fe - 1° Circunscripción
 */
require_once __DIR__ . '/config.php';

$pageTitle       = SITE_NAME . ' | Inicio';
$pageDescription = 'Colegio Profesional de Fonoaudiología de la Provincia de Santa Fe – 1° Circunscripción. Información institucional, matriculación y búsqueda de profesionales habilitados.';
$canonicalUrl    = SITE_URL . '/index.php';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main id="main-content">

    <!-- ═══════════════════════════════════════════════
         HERO
    ═══════════════════════════════════════════════════ -->
    <section class="hero" aria-label="Bienvenida">
        <div class="hero__overlay"></div>
        <div class="container hero__content">
            <span class="hero__eyebrow">Provincia de Santa Fe · 1° Circunscripción</span>
            <h1 class="hero__title">Colegio Profesional<br>de Fonoaudiología</h1>
            <p class="hero__subtitle">Representamos, regulamos y acompañamos a los fonoaudiólogos matriculados de la Primera Circunscripción de Santa Fe.</p>
            <div class="hero__actions">
                <a href="/pages/buscador.php" class="btn btn--primary">Buscar Profesionales</a>
                <a href="/pages/matriculados.php" class="btn btn--outline">Información de Matrícula</a>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         ACCESOS RÁPIDOS
    ═══════════════════════════════════════════════════ -->
    <section class="section section--light" aria-label="Accesos rápidos">
        <div class="container">
            <div class="quick-access__grid">
                <a href="/pages/buscador.php" class="quick-card" aria-label="Buscar profesionales habilitados">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    </div>
                    <h3 class="quick-card__title">Buscar Profesionales</h3>
                    <p class="quick-card__text">Verificá la matrícula de un fonoaudiólogo habilitado.</p>
                </a>
                <a href="/pages/matriculacion.php" class="quick-card" aria-label="Información sobre matriculación">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                    <h3 class="quick-card__title">Matriculación</h3>
                    <p class="quick-card__text">Requisitos y procedimientos para obtener tu matrícula.</p>
                </a>
                <a href="/pages/renovacion.php" class="quick-card" aria-label="Renovación de matrícula">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                    </div>
                    <h3 class="quick-card__title">Renovación</h3>
                    <p class="quick-card__text">Renová tu matrícula profesional anualmente.</p>
                </a>
                <a href="/pages/aranceles.php" class="quick-card" aria-label="Aranceles vigentes">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3 class="quick-card__title">Aranceles</h3>
                    <p class="quick-card__text">Consultá los aranceles profesionales vigentes.</p>
                </a>
                <a href="/pages/contacto.php" class="quick-card" aria-label="Contactar al colegio">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <h3 class="quick-card__title">Contacto</h3>
                    <p class="quick-card__text">Comunicate con el Colegio para consultas y trámites.</p>
                </a>
                <a href="/pages/noticias.php" class="quick-card" aria-label="Noticias y novedades">
                    <div class="quick-card__icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10l6 6v8a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    </div>
                    <h3 class="quick-card__title">Noticias</h3>
                    <p class="quick-card__text">Novedades, resoluciones y comunicados del Colegio.</p>
                </a>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         SOBRE EL COLEGIO
    ═══════════════════════════════════════════════════ -->
    <section class="section" aria-labelledby="about-heading">
        <div class="container">
            <div class="about-grid">
                <div class="about-grid__text reveal">
                    <span class="section-eyebrow">Quiénes somos</span>
                    <h2 id="about-heading" class="section-title">El Colegio Profesional de Fonoaudiología</h2>
                    <p>Somos el organismo oficial que nuclea, representa y regula el ejercicio de la profesión fonoaudiológica en la Primera Circunscripción de la Provincia de Santa Fe.</p>
                    <p>Trabajamos para garantizar la calidad y ética profesional, la habilitación legal de los matriculados y el acceso de la comunidad a profesionales debidamente certificados.</p>
                    <a href="/pages/institucional.php" class="btn btn--primary btn--sm">Conocer más</a>
                </div>
                <div class="about-grid__features reveal">
                    <div class="feature-item">
                        <div class="feature-item__num">01</div>
                        <div>
                            <h4>Regulación profesional</h4>
                            <p>Habilitamos y fiscalizamos el ejercicio ético de la fonoaudiología.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-item__num">02</div>
                        <div>
                            <h4>Representación gremial</h4>
                            <p>Defendemos los derechos e intereses de los profesionales matriculados.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-item__num">03</div>
                        <div>
                            <h4>Educación continua</h4>
                            <p>Promovemos la formación permanente y la actualización científica.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-item__num">04</div>
                        <div>
                            <h4>Protección a la comunidad</h4>
                            <p>Garantizamos que los ciudadanos accedan a profesionales habilitados.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         BUSCADOR RÁPIDO
    ═══════════════════════════════════════════════════ -->
    <section class="section section--accent" aria-labelledby="search-heading">
        <div class="container">
            <div class="search-banner">
                <div class="search-banner__text">
                    <h2 id="search-heading" class="section-title section-title--white">¿Necesitás verificar un profesional?</h2>
                    <p class="search-banner__sub">Consultá el padrón oficial de fonoaudiólogos habilitados en la Primera Circunscripción de Santa Fe.</p>
                </div>
                <a href="/pages/buscador.php" class="btn btn--white">Ir al Buscador</a>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════════
         NOTICIAS RECIENTES
    ═══════════════════════════════════════════════════ -->
    <section class="section" aria-labelledby="news-heading">
        <div class="container">
            <div class="section-header">
                <h2 id="news-heading" class="section-title">Últimas Noticias</h2>
                <a href="/pages/noticias.php" class="section-link">Ver todas</a>
            </div>
            <div class="news-grid">
                <article class="news-card reveal">
                    <div class="news-card__date"><time>2025</time></div>
                    <h3 class="news-card__title"><a href="/pages/noticias.php">Resolución sobre aranceles 2025</a></h3>
                    <p class="news-card__excerpt">El Consejo Directivo aprobó la actualización de aranceles profesionales para el año en curso.</p>
                    <a href="/pages/noticias.php" class="news-card__more" aria-label="Leer más sobre resolución de aranceles">Leer más →</a>
                </article>
                <article class="news-card reveal">
                    <div class="news-card__date"><time>2025</time></div>
                    <h3 class="news-card__title"><a href="/pages/noticias.php">Jornada de actualización profesional</a></h3>
                    <p class="news-card__excerpt">Se realizará una nueva jornada de formación continua abierta a todos los matriculados del Colegio.</p>
                    <a href="/pages/noticias.php" class="news-card__more" aria-label="Leer más sobre jornada de actualización">Leer más →</a>
                </article>
                <article class="news-card reveal">
                    <div class="news-card__date"><time>2025</time></div>
                    <h3 class="news-card__title"><a href="/pages/noticias.php">Convocatoria a Asamblea Ordinaria</a></h3>
                    <p class="news-card__excerpt">Se convoca a todos los matriculados a la Asamblea Ordinaria anual del Colegio Profesional.</p>
                    <a href="/pages/noticias.php" class="news-card__more" aria-label="Leer más sobre convocatoria a asamblea">Leer más →</a>
                </article>
            </div>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

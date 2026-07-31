<?php
/**
 * Barra de navegación principal
 */
$currentPage = basename($_SERVER['PHP_SELF']);
$currentDir  = basename(dirname($_SERVER['PHP_SELF']));

function navActive(string $file, string $current): string {
    return (str_contains($current, $file)) ? ' aria-current="page" class="nav__link nav__link--active"' : ' class="nav__link"';
}
?>
<header class="site-header" role="banner">
    <div class="header-top">
        <div class="container header-top__inner">
            <span class="header-top__info">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.86a16 16 0 0 0 6 6l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16.92z"/></svg>
                <?= h(SITE_PHONE) ?>
            </span>
            <span class="header-top__info">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <a href="mailto:<?= h(SITE_EMAIL) ?>"><?= h(SITE_EMAIL) ?></a>
            </span>
        </div>
    </div>

    <nav class="navbar" role="navigation" aria-label="Navegación principal">
        <div class="container navbar__inner">
            <a href="/index.php" class="navbar__brand" aria-label="Inicio - <?= h(SITE_NAME) ?>">
                <div class="navbar__logo">
                    <img src="/assets/images/logo.png" alt="Logo <?= h(SITE_ABBR) ?>" width="60" height="60" onerror="this.style.display='none'">
                    <div class="navbar__brand-text">
                        <span class="navbar__brand-name">Colfonos</span>
                        <span class="navbar__brand-sub">Santa Fe · 1° Circunscripción</span>
                    </div>
                </div>
            </a>

            <button class="navbar__toggle" aria-controls="nav-menu" aria-expanded="false" aria-label="Abrir menú">
                <span></span><span></span><span></span>
            </button>

            <ul class="nav__list" id="nav-menu" role="list">
                <li class="nav__item">
                    <a href="/index.php"<?= navActive('index', $currentPage) ?>>Inicio</a>
                </li>
                <li class="nav__item nav__item--dropdown">
                    <a href="/pages/institucional.php" class="nav__link nav__link--has-dropdown" aria-haspopup="true" aria-expanded="false">
                        Institucional
                        <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </a>
                    <ul class="nav__dropdown" role="list">
                        <li><a href="/pages/institucional.php" class="nav__dropdown-link">El Colegio</a></li>
                        <li><a href="/pages/autoridades.php" class="nav__dropdown-link">Autoridades</a></li>
                        <li><a href="/pages/historia.php" class="nav__dropdown-link">Historia</a></li>
                        <li><a href="/pages/estatuto.php" class="nav__dropdown-link">Estatuto</a></li>
                    </ul>
                </li>
                <li class="nav__item nav__item--dropdown">
                    <a href="/pages/matriculados.php" class="nav__link nav__link--has-dropdown" aria-haspopup="true" aria-expanded="false">
                        Matriculados
                        <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </a>
                    <ul class="nav__dropdown" role="list">
                        <li><a href="/pages/matriculados.php" class="nav__dropdown-link">Información</a></li>
                        <li><a href="/pages/matriculacion.php" class="nav__dropdown-link">Matriculación</a></li>
                        <li><a href="/pages/renovacion.php" class="nav__dropdown-link">Renovación</a></li>
                        <li><a href="/pages/aranceles.php" class="nav__dropdown-link">Aranceles</a></li>
                    </ul>
                </li>
                <li class="nav__item">
                    <a href="/pages/buscador.php"<?= navActive('buscador', $currentPage) ?>>Buscar Profesionales</a>
                </li>
                <li class="nav__item">
                    <a href="/pages/noticias.php"<?= navActive('noticias', $currentPage) ?>>Noticias</a>
                </li>
                <li class="nav__item">
                    <a href="/pages/contacto.php"<?= navActive('contacto', $currentPage) ?>>Contacto</a>
                </li>
            </ul>
        </div>
    </nav>
</header>

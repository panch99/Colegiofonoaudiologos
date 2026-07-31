<?php
/**
 * Footer del sitio
 */
?>
    <footer class="site-footer" role="contentinfo">
        <div class="footer-main">
            <div class="container footer-main__grid">

                <!-- Columna: Identidad -->
                <div class="footer-col">
                    <div class="footer-brand">
                        <img src="/assets/images/logo.png" alt="Logo <?= h(SITE_ABBR) ?>" width="50" height="50" loading="lazy" onerror="this.style.display='none'">
                        <div>
                            <strong class="footer-brand__name">Colfonos Santa Fe</strong>
                            <small class="footer-brand__sub">1° Circunscripción</small>
                        </div>
                    </div>
                    <p class="footer-col__text">Colegio Profesional de Fonoaudiología de la Provincia de Santa Fe – Primera Circunscripción.</p>
                </div>

                <!-- Columna: Navegación -->
                <div class="footer-col">
                    <h3 class="footer-col__title">Navegación</h3>
                    <ul class="footer-col__list" role="list">
                        <li><a href="/index.php" class="footer-col__link">Inicio</a></li>
                        <li><a href="/pages/institucional.php" class="footer-col__link">Institucional</a></li>
                        <li><a href="/pages/matriculados.php" class="footer-col__link">Matriculados</a></li>
                        <li><a href="/pages/buscador.php" class="footer-col__link">Buscar Profesionales</a></li>
                        <li><a href="/pages/noticias.php" class="footer-col__link">Noticias</a></li>
                        <li><a href="/pages/contacto.php" class="footer-col__link">Contacto</a></li>
                    </ul>
                </div>

                <!-- Columna: Accesos rápidos -->
                <div class="footer-col">
                    <h3 class="footer-col__title">Trámites</h3>
                    <ul class="footer-col__list" role="list">
                        <li><a href="/pages/matriculacion.php" class="footer-col__link">Matriculación</a></li>
                        <li><a href="/pages/renovacion.php" class="footer-col__link">Renovación de matrícula</a></li>
                        <li><a href="/pages/aranceles.php" class="footer-col__link">Aranceles</a></li>
                        <li><a href="/pages/estatuto.php" class="footer-col__link">Estatuto</a></li>
                        <li><a href="/pages/autoridades.php" class="footer-col__link">Autoridades</a></li>
                    </ul>
                </div>

                <!-- Columna: Contacto -->
                <div class="footer-col">
                    <h3 class="footer-col__title">Contacto</h3>
                    <address class="footer-contact" style="font-style:normal;">
                        <p>
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <?= h(SITE_ADDRESS) ?>
                        </p>
                        <p>
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.86a16 16 0 0 0 6 6l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16.92z"/></svg>
                            <a href="tel:<?= h(SITE_PHONE) ?>" class="footer-col__link"><?= h(SITE_PHONE) ?></a>
                        </p>
                        <p>
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <a href="mailto:<?= h(SITE_EMAIL) ?>" class="footer-col__link"><?= h(SITE_EMAIL) ?></a>
                        </p>
                    </address>
                </div>

            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom__inner">
                <p>&copy; <?= date('Y') ?> <?= h(SITE_NAME) ?>. Todos los derechos reservados.</p>
                <p>Diseño web institucional</p>
            </div>
        </div>
    </footer>

    <script src="/assets/js/main.js" defer></script>
</body>
</html>

<?php
/**
 * Página de contacto con formulario
 * El envío real requiere configurar SMTP o mail() según el hosting
 */
require_once dirname(__DIR__) . '/config.php';

$pageTitle       = 'Contacto | ' . SITE_NAME;
$pageDescription = 'Comunicate con el Colegio Profesional de Fonoaudiología de Santa Fe – 1° Circunscripción.';
$canonicalUrl    = SITE_URL . '/pages/contacto.php';

/* ── Procesamiento del formulario ─────────────────────────────────── */
$formSuccess = false;
$formError   = false;
$formErrors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre']  ?? '');
    $email   = trim($_POST['email']   ?? '');
    $asunto  = trim($_POST['asunto']  ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    // Validaciones
    if (empty($nombre))               $formErrors['nombre']  = 'Ingresá tu nombre.';
    if (empty($email))                $formErrors['email']   = 'Ingresá tu email.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $formErrors['email'] = 'Email inválido.';
    if (empty($asunto))               $formErrors['asunto']  = 'Ingresá un asunto.';
    if (empty($mensaje))              $formErrors['mensaje'] = 'Ingresá tu mensaje.';
    elseif (mb_strlen($mensaje) < 10) $formErrors['mensaje'] = 'El mensaje es muy corto.';

    if (empty($formErrors)) {
        /*
         * Envío de email — descomenta y ajusta según tu servidor:
         *
         * $to      = SITE_EMAIL;
         * $subject = '[Contacto Web] ' . $asunto;
         * $body    = "Nombre: {$nombre}\nEmail: {$email}\n\n{$mensaje}";
         * $headers = "From: {$email}\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";
         * $formSuccess = mail($to, $subject, $body, $headers);
         */
        $formSuccess = true; // Simulado — reemplazar con mail() real
    } else {
        $formError = true;
    }
}

require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>
<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li>Contacto</li>
        </ol>
    </div>
</nav>
<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Comunicación</span>
        <h1>Contacto</h1>
        <p>Consultá, informate o solicitá un turno con el Colegio.</p>
    </div>
</div>
<main id="main-content">
    <div class="section">
        <div class="container">
            <div class="contact-grid">

                <!-- Datos de contacto -->
                <aside class="contact-info reveal">
                    <h2>Información de contacto</h2>
                    <div class="contact-info-item">
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <div>
                            <strong>Dirección</strong>
                            <?= h(SITE_ADDRESS) ?>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.86a16 16 0 0 0 6 6l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16.92z"/></svg>
                        <div>
                            <strong>Teléfono</strong>
                            <a href="tel:<?= h(SITE_PHONE) ?>"><?= h(SITE_PHONE) ?></a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <div>
                            <strong>Email</strong>
                            <a href="mailto:<?= h(SITE_EMAIL) ?>"><?= h(SITE_EMAIL) ?></a>
                        </div>
                    </div>

                    <h3 style="margin-top: 2rem; margin-bottom: 1rem; font-size: var(--text-base);">Horarios de atención</h3>
                    <p style="font-size: var(--text-sm); color: var(--color-text-muted);">
                        Lunes a Viernes<br>
                        08:00 – 12:00 hs y 16:00 – 20:00 hs
                    </p>
                </aside>

                <!-- Formulario -->
                <section aria-labelledby="form-heading" class="reveal">
                    <h2 id="form-heading" style="font-size: var(--text-xl); margin-bottom: var(--space-6);">Envianos un mensaje</h2>

                    <?php if ($formSuccess): ?>
                    <div class="alert alert--info" role="status" aria-live="polite">
                        <strong>¡Mensaje enviado correctamente!</strong> Nos comunicaremos a la brevedad a través del email indicado.
                    </div>
                    <?php else: ?>

                    <?php if ($formError): ?>
                    <div class="alert alert--error" role="alert">
                        Revisá los campos marcados e intentá nuevamente.
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="/pages/contacto.php" novalidate>
                        <div class="form-grid" style="grid-template-columns: 1fr 1fr;">
                            <div class="form-group">
                                <label class="form-label" for="nombre">
                                    Nombre <span aria-hidden="true">*</span>
                                </label>
                                <input
                                    class="form-input <?= isset($formErrors['nombre']) ? 'is-error' : '' ?>"
                                    type="text"
                                    id="nombre"
                                    name="nombre"
                                    value="<?= h($_POST['nombre'] ?? '') ?>"
                                    required
                                    autocomplete="name"
                                    aria-required="true"
                                    <?= isset($formErrors['nombre']) ? 'aria-invalid="true"' : '' ?>>
                                <?php if (isset($formErrors['nombre'])): ?>
                                <span class="form-error" role="alert"><?= h($formErrors['nombre']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="email">
                                    Email <span aria-hidden="true">*</span>
                                </label>
                                <input
                                    class="form-input <?= isset($formErrors['email']) ? 'is-error' : '' ?>"
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="<?= h($_POST['email'] ?? '') ?>"
                                    required
                                    autocomplete="email"
                                    aria-required="true"
                                    <?= isset($formErrors['email']) ? 'aria-invalid="true"' : '' ?>>
                                <?php if (isset($formErrors['email'])): ?>
                                <span class="form-error" role="alert"><?= h($formErrors['email']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="form-group form-group--full">
                                <label class="form-label" for="asunto">
                                    Asunto <span aria-hidden="true">*</span>
                                </label>
                                <input
                                    class="form-input <?= isset($formErrors['asunto']) ? 'is-error' : '' ?>"
                                    type="text"
                                    id="asunto"
                                    name="asunto"
                                    value="<?= h($_POST['asunto'] ?? '') ?>"
                                    required
                                    aria-required="true"
                                    <?= isset($formErrors['asunto']) ? 'aria-invalid="true"' : '' ?>>
                                <?php if (isset($formErrors['asunto'])): ?>
                                <span class="form-error" role="alert"><?= h($formErrors['asunto']) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="form-group form-group--full">
                                <label class="form-label" for="mensaje">
                                    Mensaje <span aria-hidden="true">*</span>
                                </label>
                                <textarea
                                    class="form-textarea <?= isset($formErrors['mensaje']) ? 'is-error' : '' ?>"
                                    id="mensaje"
                                    name="mensaje"
                                    required
                                    aria-required="true"
                                    rows="6"
                                    <?= isset($formErrors['mensaje']) ? 'aria-invalid="true"' : '' ?>
                                ><?= h($_POST['mensaje'] ?? '') ?></textarea>
                                <?php if (isset($formErrors['mensaje'])): ?>
                                <span class="form-error" role="alert"><?= h($formErrors['mensaje']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn--primary">
                                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                Enviar mensaje
                            </button>
                        </div>
                    </form>

                    <?php endif; ?>
                </section>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

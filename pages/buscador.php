<?php
/**
 * Buscador de Profesionales
 * Conectado a la base de datos existente mediante PDO + Prepared Statements
 */
require_once dirname(__DIR__) . '/config.php';

$pageTitle       = 'Buscar Profesionales | ' . SITE_NAME;
$pageDescription = 'Buscá fonoaudiólogos habilitados en la Primera Circunscripción de Santa Fe. Verificá nombre, matrícula, localidad y especialidad.';
$canonicalUrl    = SITE_URL . '/pages/buscador.php';

/* ═══════════════════════════════════════════════════════════════
   LÓGICA DE BÚSQUEDA
   ═══════════════════════════════════════════════════════════════ */

$results    = [];
$totalCount = 0;
$searched   = false;
$dbError    = false;

// Parámetros de búsqueda (sanitizados)
$q_nombre      = trim($_GET['nombre']      ?? '');
$q_apellido    = trim($_GET['apellido']    ?? '');
$q_matricula   = trim($_GET['matricula']   ?? '');
$q_localidad   = trim($_GET['localidad']   ?? '');
$q_especialidad = trim($_GET['especialidad'] ?? '');

// Paginación
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = RESULTS_PER_PAGE;
$offset  = ($page - 1) * $perPage;

// Solo buscar si hay al menos un filtro
$hasFilter = $q_nombre || $q_apellido || $q_matricula || $q_localidad || $q_especialidad;

if ($hasFilter) {
    $searched = true;

    try {
        $db = getDB();

        /*
         * Detectar las columnas disponibles en la tabla de profesionales.
         * Se intenta usar nombres comunes; ajustar si la estructura es diferente.
         * Las columnas se verifican dinámicamente para no romper con distintas BDs.
         *
         * Nombres de columna intentados:
         *   - nombre / apellido   OR   nombre_completo
         *   - matricula           OR   nro_matricula   OR   numero_matricula
         *   - localidad           OR   ciudad
         *   - especialidad        OR   especialidades
         *   - telefono / email / direccion
         *
         * Cambia 'profesionales' por el nombre real de tu tabla si es distinto.
         */
        $tableName = 'profesionales';   // <-- Cambiar al nombre real de la tabla

        // Detectar columnas disponibles
        $colStmt = $db->query("DESCRIBE `{$tableName}`");
        $existingCols = array_column($colStmt->fetchAll(), 'Field');

        // Función de ayuda: devuelve el primer nombre de columna que exista
        $col = function(array $candidates, array $existing): ?string {
            foreach ($candidates as $c) {
                if (in_array($c, $existing, true)) return $c;
            }
            return null;
        };

        $colNombre      = $col(['nombre',    'nombre_completo', 'first_name'], $existingCols);
        $colApellido    = $col(['apellido',  'last_name',       'apellidos'],  $existingCols);
        $colMatricula   = $col(['matricula', 'nro_matricula',   'numero_matricula', 'mat'], $existingCols);
        $colLocalidad   = $col(['localidad', 'ciudad',          'localidad_id'], $existingCols);
        $colEspecialidad = $col(['especialidad', 'especialidades', 'area'], $existingCols);
        $colTelefono    = $col(['telefono',  'tel',             'phone', 'celular'], $existingCols);
        $colEmail       = $col(['email',     'correo',          'mail'],  $existingCols);
        $colDireccion   = $col(['direccion', 'domicilio',       'address'], $existingCols);
        $colEstado      = $col(['estado',    'activo',          'status',  'habilitado'], $existingCols);

        // Construir SELECT dinámico
        $selectCols = ['id'];
        foreach (array_filter([$colNombre, $colApellido, $colMatricula, $colLocalidad, $colEspecialidad, $colTelefono, $colEmail, $colDireccion, $colEstado]) as $c) {
            $selectCols[] = "`{$c}`";
        }
        $selectSql = implode(', ', $selectCols);

        // Construir WHERE dinámico con Prepared Statements
        $conditions = [];
        $params     = [];

        if ($q_nombre && $colNombre) {
            $conditions[] = "`{$colNombre}` LIKE :nombre";
            $params[':nombre'] = '%' . $q_nombre . '%';
        }
        if ($q_apellido && $colApellido) {
            $conditions[] = "`{$colApellido}` LIKE :apellido";
            $params[':apellido'] = '%' . $q_apellido . '%';
        }
        // Si no hay columna separada de apellido, buscar nombre completo
        if ($q_apellido && !$colApellido && $colNombre) {
            $conditions[] = "`{$colNombre}` LIKE :apellido_nombre";
            $params[':apellido_nombre'] = '%' . $q_apellido . '%';
        }
        if ($q_matricula && $colMatricula) {
            $conditions[] = "`{$colMatricula}` LIKE :matricula";
            $params[':matricula'] = '%' . $q_matricula . '%';
        }
        if ($q_localidad && $colLocalidad) {
            $conditions[] = "`{$colLocalidad}` LIKE :localidad";
            $params[':localidad'] = '%' . $q_localidad . '%';
        }
        if ($q_especialidad && $colEspecialidad) {
            $conditions[] = "`{$colEspecialidad}` LIKE :especialidad";
            $params[':especialidad'] = '%' . $q_especialidad . '%';
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        // COUNT para paginación
        $countSql  = "SELECT COUNT(*) FROM `{$tableName}` {$whereSql}";
        $countStmt = $db->prepare($countSql);
        $countStmt->execute($params);
        $totalCount = (int)$countStmt->fetchColumn();

        // Resultados paginados
        $dataSql  = "SELECT {$selectSql} FROM `{$tableName}` {$whereSql} ORDER BY `id` ASC LIMIT :limit OFFSET :offset";
        $dataStmt = $db->prepare($dataSql);
        foreach ($params as $key => $val) {
            $dataStmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $dataStmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $dataStmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
        $dataStmt->execute();
        $rawResults = $dataStmt->fetchAll();

        // Normalizar resultados a claves estándar
        foreach ($rawResults as $row) {
            $results[] = [
                'nombre'       => $row[$colNombre]       ?? null,
                'apellido'     => $row[$colApellido]     ?? null,
                'matricula'    => $row[$colMatricula]    ?? null,
                'localidad'    => $row[$colLocalidad]    ?? null,
                'especialidad' => $row[$colEspecialidad] ?? null,
                'telefono'     => $row[$colTelefono]     ?? null,
                'email'        => $row[$colEmail]        ?? null,
                'direccion'    => $row[$colDireccion]    ?? null,
                'estado'       => $row[$colEstado]       ?? null,
            ];
        }

    } catch (PDOException $e) {
        error_log('Buscador error: ' . $e->getMessage());
        $dbError = true;
    }
}

// Paginación: calcular páginas totales
$totalPages = $totalCount > 0 ? (int)ceil($totalCount / $perPage) : 0;

/* Helper para nombre completo */
function buildFullName(array $prof): string {
    $apellido = trim($prof['apellido'] ?? '');
    $nombre   = trim($prof['nombre']   ?? '');
    if ($apellido && $nombre) return h($apellido) . ', ' . h($nombre);
    if ($apellido)            return h($apellido);
    if ($nombre)              return h($nombre);
    return '—';
}

/* Helper para iniciales del avatar */
function buildInitials(array $prof): string {
    $apellido = strtoupper(mb_substr(trim($prof['apellido'] ?? ''), 0, 1));
    $nombre   = strtoupper(mb_substr(trim($prof['nombre']   ?? ''), 0, 1));
    return h($apellido ?: ($nombre ?: '?'));
}

/* Helper: estado del profesional */
function buildStatusBadge(?string $estado): string {
    if ($estado === null) return '';
    $inactive = in_array(strtolower($estado), ['inactivo', 'baja', '0', 'false', 'n', 'no', 'inactive'], true);
    $class = $inactive ? 'prof-card__status prof-card__status--inactive' : 'prof-card__status';
    $label = $inactive ? 'Inactivo' : 'Activo';
    return "<span class=\"{$class}\">{$label}</span>";
}

/* Construir URL de paginación */
function buildPageUrl(int $p): string {
    $params = $_GET;
    $params['page'] = $p;
    return '?' . http_build_query($params);
}

require_once dirname(__DIR__) . '/includes/header.php';
require_once dirname(__DIR__) . '/includes/navbar.php';
?>

<nav class="breadcrumb" aria-label="Ruta de navegación">
    <div class="container">
        <ol class="breadcrumb__list">
            <li><a href="/index.php">Inicio</a></li>
            <li>Buscar Profesionales</li>
        </ol>
    </div>
</nav>

<div class="page-hero">
    <div class="container">
        <span class="page-hero__eyebrow">Padrón oficial</span>
        <h1>Buscar Profesionales</h1>
        <p>Consultá el listado de fonoaudiólogos habilitados en la Primera Circunscripción de Santa Fe.</p>
    </div>
</div>

<main id="main-content">
    <div class="section section--light">
        <div class="container">

            <!-- ═══════════════════════════════════════════════
                 FORMULARIO DE BÚSQUEDA
            ═══════════════════════════════════════════════════ -->
            <form id="search-form" class="search-form" method="GET" action="/pages/buscador.php" role="search" aria-label="Buscar profesionales">
                <h2 class="search-form__title">Filtros de búsqueda</h2>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="nombre">Nombre</label>
                        <input
                            class="form-input"
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="<?= h($q_nombre) ?>"
                            placeholder="Ej: María"
                            autocomplete="off"
                            aria-label="Buscar por nombre">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="apellido">Apellido</label>
                        <input
                            class="form-input"
                            type="text"
                            id="apellido"
                            name="apellido"
                            value="<?= h($q_apellido) ?>"
                            placeholder="Ej: González"
                            autocomplete="off"
                            aria-label="Buscar por apellido">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="matricula">N° de Matrícula</label>
                        <input
                            class="form-input"
                            type="text"
                            id="matricula"
                            name="matricula"
                            value="<?= h($q_matricula) ?>"
                            placeholder="Ej: 1234"
                            autocomplete="off"
                            aria-label="Buscar por número de matrícula"
                            inputmode="numeric">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="localidad">Localidad</label>
                        <input
                            class="form-input"
                            type="text"
                            id="localidad"
                            name="localidad"
                            value="<?= h($q_localidad) ?>"
                            placeholder="Ej: Santa Fe, Rosario"
                            autocomplete="off"
                            aria-label="Buscar por localidad">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="especialidad">Especialidad</label>
                        <input
                            class="form-input"
                            type="text"
                            id="especialidad"
                            name="especialidad"
                            value="<?= h($q_especialidad) ?>"
                            placeholder="Ej: Voz, Audiología"
                            autocomplete="off"
                            aria-label="Buscar por especialidad">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">
                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                        Buscar
                    </button>
                    <?php if ($hasFilter): ?>
                    <a href="/pages/buscador.php" class="btn btn--outline">Limpiar filtros</a>
                    <?php endif; ?>
                </div>
            </form>

            <!-- ═══════════════════════════════════════════════
                 RESULTADOS
            ═══════════════════════════════════════════════════ -->
            <?php if ($dbError): ?>
                <div class="alert alert--error" role="alert">
                    <strong>Error de conexión:</strong> No se pudo conectar a la base de datos. Por favor, intentá nuevamente más tarde o contactá al administrador.
                </div>

            <?php elseif (!$searched): ?>
                <div class="alert alert--info" role="status">
                    Ingresá al menos un criterio de búsqueda para ver resultados. Podés buscar por nombre, apellido, número de matrícula, localidad o especialidad.
                </div>

            <?php elseif ($totalCount === 0): ?>
                <div class="empty-state" role="status">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    <h3>Sin resultados</h3>
                    <p>No se encontraron profesionales que coincidan con los filtros ingresados.<br>Intentá con otros términos o verificá la ortografía.</p>
                </div>

            <?php else: ?>
                <p class="results-meta" role="status" aria-live="polite">
                    Se encontraron <strong><?= number_format($totalCount) ?></strong> profesional<?= $totalCount !== 1 ? 'es' : '' ?>.
                    <?php if ($totalPages > 1): ?>
                        Página <strong><?= $page ?></strong> de <strong><?= $totalPages ?></strong>.
                    <?php endif; ?>
                </p>

                <div class="professionals-grid" aria-label="Resultados de búsqueda">
                    <?php foreach ($results as $prof): ?>
                    <article class="prof-card">
                        <div class="prof-card__header">
                            <div class="prof-card__avatar" aria-hidden="true"><?= buildInitials($prof) ?></div>
                            <div>
                                <h3 class="prof-card__name"><?= buildFullName($prof) ?></h3>
                                <?php if (!empty($prof['matricula'])): ?>
                                <span class="prof-card__matricula">Mat. <?= h($prof['matricula']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="prof-card__body">
                            <?php if (!empty($prof['especialidad'])): ?>
                            <div class="prof-card__row">
                                <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a3 3 0 0 0-3 3v1H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-3V5a3 3 0 0 0-3-3z"/></svg>
                                <span><?= h($prof['especialidad']) ?></span>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($prof['localidad'])): ?>
                            <div class="prof-card__row">
                                <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span><?= h($prof['localidad']) ?></span>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($prof['telefono'])): ?>
                            <div class="prof-card__row">
                                <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.86a16 16 0 0 0 6 6l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16.92z"/></svg>
                                <a href="tel:<?= h(preg_replace('/[^0-9+]/', '', $prof['telefono'])) ?>"><?= h($prof['telefono']) ?></a>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($prof['email'])): ?>
                            <div class="prof-card__row">
                                <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                <a href="mailto:<?= h($prof['email']) ?>"><?= h($prof['email']) ?></a>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($prof['direccion'])): ?>
                            <div class="prof-card__row">
                                <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                                <span><?= h($prof['direccion']) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($prof['estado'] !== null): ?>
                        <div><?= buildStatusBadge($prof['estado']) ?></div>
                        <?php endif; ?>
                    </article>
                    <?php endforeach; ?>
                </div>

                <!-- Paginación -->
                <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Paginación de resultados">
                    <?php if ($page > 1): ?>
                    <a href="<?= h(buildPageUrl($page - 1)) ?>" class="pagination__link" aria-label="Página anterior">&lsaquo;</a>
                    <?php endif; ?>

                    <?php
                    // Mostrar máximo 7 páginas con puntos suspensivos
                    $range = 2;
                    for ($i = 1; $i <= $totalPages; $i++):
                        if ($i === 1 || $i === $totalPages || ($i >= $page - $range && $i <= $page + $range)):
                    ?>
                        <?php if ($i === $page): ?>
                            <span class="pagination__current" aria-current="page"><?= $i ?></span>
                        <?php else: ?>
                            <a href="<?= h(buildPageUrl($i)) ?>" class="pagination__link" aria-label="Página <?= $i ?>"><?= $i ?></a>
                        <?php endif; ?>
                    <?php
                        elseif ($i === $page - $range - 1 || $i === $page + $range + 1):
                            echo '<span class="pagination__dots">…</span>';
                        endif;
                    endfor;
                    ?>

                    <?php if ($page < $totalPages): ?>
                    <a href="<?= h(buildPageUrl($page + 1)) ?>" class="pagination__link" aria-label="Página siguiente">&rsaquo;</a>
                    <?php endif; ?>
                </nav>
                <?php endif; ?>

            <?php endif; ?>

        </div>
    </div>
</main>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>

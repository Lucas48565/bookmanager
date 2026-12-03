<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$pageTitle  = 'Panel Principal';
$activePage = 'inicio';
$baseUrl    = '';

$error = null;
$totalTiendas = 0;
$totalTitulos = 0;
$totalPublicadores = 0;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tituloModel = new Titulo($db);

    $totalTiendas      = $tiendaModel->countAll();
    $totalTitulos      = $tituloModel->countAll();
    $totalPublicadores = $tituloModel->countPublicadores();
} catch (Throwable $e) {
    $error = $e->getMessage();
}

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($error !== null): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($error) ?>
    </div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase text-muted small fw-bold">Total de Tiendas</div>
                    <div class="fs-2 fw-bold text-dark mt-1"><?= $totalTiendas ?></div>
                </div>
                <i class="bi bi-shop fs-1 text-primary opacity-75"></i>
            </div>
            <a href="views/tiendas/index.php" class="small text-decoration-none mt-2 d-inline-block">
                Administrar tiendas <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card success p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase text-muted small fw-bold">Total de Títulos</div>
                    <div class="fs-2 fw-bold text-dark mt-1"><?= $totalTitulos ?></div>
                </div>
                <i class="bi bi-journal-bookmark fs-1 text-success opacity-75"></i>
            </div>
            <a href="views/titulos/index.php" class="small text-decoration-none text-success mt-2 d-inline-block">
                Administrar títulos <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card warning p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase text-muted small fw-bold">Editoriales Activas</div>
                    <div class="fs-2 fw-bold text-dark mt-1"><?= $totalPublicadores ?></div>
                </div>
                <i class="bi bi-building fs-1 text-warning opacity-75"></i>
            </div>
            <span class="small text-muted mt-2 d-inline-block">Relacionadas con el catálogo de libros</span>
        </div>
    </div>
</div>

<div class="card table-card p-4">
    <h2 class="h5 fw-bold mb-2">Bienvenido a BookManager</h2>
    <p class="text-muted mb-4">
        Utiliza los accesos rápidos o el menú lateral para gestionar el inventario de libros y la red de tiendas de la librería.
    </p>
    <div class="d-flex flex-wrap gap-2">
        <a href="views/tiendas/crear.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>Nueva Tienda
        </a>
        <a href="views/titulos/crear.php" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>Nuevo Título
        </a>
        <a href="views/tiendas/index.php" class="btn btn-outline-secondary">
            <i class="bi bi-list-ul me-1"></i>Ver Tiendas
        </a>
        <a href="views/titulos/index.php" class="btn btn-outline-secondary">
            <i class="bi bi-list-ul me-1"></i>Ver Títulos
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
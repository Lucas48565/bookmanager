<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle  = 'Gestión de Tiendas';
$activePage = 'tiendas';
$baseUrl    = '../../';

$error = null;
$tiendas = [];

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);
    $tiendas = $tiendaModel->getAll();
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$msg = $_GET['msg'] ?? '';
$mensajes = [
    'creado'      => 'Tienda registrada correctamente.',
    'actualizado' => 'Tienda actualizada correctamente.',
    'eliminado'   => 'Tienda eliminada correctamente.',
];

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h4 fw-bold mb-0">Listado de Tiendas</h2>
        <small class="text-muted">Red de distribución y sucursales registradas</small>
    </div>
    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nueva Tienda
    </a>
</div>

<?php if (isset($mensajes[$msg])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= e($mensajes[$msg]) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error !== null): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card table-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>C.P.</th>
                        <th>Términos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tiendas)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No hay tiendas registradas.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tiendas as $t): ?>
                            <tr>
                                <td class="fw-bold"><?= e($t['id_tienda']) ?></td>
                                <td><?= e($t['nombre_tienda']) ?></td>
                                <td><?= e($t['direcc_tienda']) ?></td>
                                <td><?= e($t['ciudad']) ?></td>
                                <td><span class="badge text-bg-secondary"><?= e($t['estado']) ?></span></td>
                                <td><?= e($t['pais']) ?></td>
                                <td><?= e($t['cod_postal']) ?></td>
                                <td><span class="badge text-bg-info"><?= e($t['terminos']) ?></span></td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= urlencode((string)$t['id_tienda']) ?>" class="btn btn-sm btn-outline-warning me-1" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode((string)$t['id_tienda']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
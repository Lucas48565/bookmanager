<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle  = 'Gestión de Títulos (Libros)';
$activePage = 'titulos';
$baseUrl    = '../../';

$error = null;
$titulos = [];

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $titulos = $tituloModel->getAll();
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$msg = $_GET['msg'] ?? '';
$mensajes = [
    'creado'      => 'Título registrado correctamente.',
    'actualizado' => 'Título actualizado correctamente.',
    'eliminado'   => 'Título eliminado correctamente.',
];

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h4 fw-bold mb-0">Catálogo de Títulos</h2>
        <small class="text-muted">Inventario de libros y editoriales asignadas</small>
    </div>
    <a href="crear.php" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>Nuevo Título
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
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Ventas</th>
                        <th>Contrato</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($titulos)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No hay títulos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($titulos as $lib): ?>
                            <tr>
                                <td class="fw-bold"><?= e($lib['id_titulo']) ?></td>
                                <td><?= e($lib['titulo']) ?></td>
                                <td><span class="badge text-bg-secondary"><?= e($lib['tipo']) ?></span></td>
                                <td><?= e($lib['nombre_pub'] ?? $lib['id_pub']) ?></td>
                                <td>
                                    <?= $lib['precio'] !== null
                                        ? '$' . number_format((float)$lib['precio'], 2)
                                        : '<span class="text-muted">Sin precio</span>' ?>
                                </td>
                                <td>
                                    <?= $lib['total_ventas'] !== null
                                        ? number_format((int)$lib['total_ventas'])
                                        : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td>
                                    <?php if ((string)$lib['contrato'] === '1'): ?>
                                        <span class="badge text-bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-warning">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="editar.php?id=<?= urlencode((string)$lib['id_titulo']) ?>" class="btn btn-sm btn-outline-warning me-1" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode((string)$lib['id_titulo']) ?>" class="btn btn-sm btn-outline-danger" title="Eliminar">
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
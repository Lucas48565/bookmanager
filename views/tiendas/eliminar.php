<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$id = trim((string)($_GET['id'] ?? $_POST['id_tienda'] ?? ''));
if ($id === '') {
    header('Location: index.php');
    exit;
}

$error = null;
$tienda = null;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tiendaModel->delete($id);
        header('Location: index.php?msg=eliminado');
        exit;
    }

    $tienda = $tiendaModel->getById($id);
    if ($tienda === null) {
        header('Location: index.php');
        exit;
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$pageTitle  = 'Eliminar Tienda';
$activePage = 'tiendas';
$baseUrl    = '../../';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card table-card border-top border-danger border-4">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold text-danger mb-3">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i>Confirmar Eliminación
                </h2>

                <?php if ($error !== null): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <?php if ($tienda !== null): ?>
                    <p class="mb-3">¿Estás seguro de que deseas eliminar permanentemente esta tienda?</p>

                    <ul class="list-group mb-4">
                        <li class="list-group-item"><strong>Código:</strong> <?= e($tienda['id_tienda']) ?></li>
                        <li class="list-group-item"><strong>Nombre:</strong> <?= e($tienda['nombre_tienda']) ?></li>
                        <li class="list-group-item"><strong>Ubicación:</strong> <?= e($tienda['ciudad']) ?>, <?= e($tienda['estado']) ?> (<?= e($tienda['pais']) ?>)</li>
                    </ul>

                    <form method="POST" action="eliminar.php" class="d-flex justify-content-end gap-2">
                        <input type="hidden" name="id_tienda" value="<?= e($tienda['id_tienda']) ?>">
                        <a href="index.php" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Sí, Eliminar Tienda
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
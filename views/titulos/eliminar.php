<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$id = trim((string)($_GET['id'] ?? $_POST['id_titulo'] ?? ''));
if ($id === '') {
    header('Location: index.php');
    exit;
}

$error = null;
$titulo = null;

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tituloModel->delete($id);
        header('Location: index.php?msg=eliminado');
        exit;
    }

    $titulo = $tituloModel->getById($id);
    if ($titulo === null) {
        header('Location: index.php');
        exit;
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$pageTitle  = 'Eliminar Título';
$activePage = 'titulos';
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

                <?php if ($titulo !== null): ?>
                    <p class="mb-3">¿Estás seguro de que deseas eliminar permanentemente este libro del catálogo?</p>

                    <ul class="list-group mb-4">
                        <li class="list-group-item"><strong>Código:</strong> <?= e($titulo['id_titulo']) ?></li>
                        <li class="list-group-item"><strong>Título:</strong> <?= e($titulo['titulo']) ?></li>
                        <li class="list-group-item"><strong>Editorial:</strong> <?= e($titulo['nombre_pub'] ?? $titulo['id_pub']) ?></li>
                        <li class="list-group-item">
                            <strong>Precio:</strong>
                            <?= $titulo['precio'] !== null ? '$' . number_format((float)$titulo['precio'], 2) : 'Sin precio' ?>
                        </li>
                    </ul>

                    <form method="POST" action="eliminar.php" class="d-flex justify-content-end gap-2">
                        <input type="hidden" name="id_titulo" value="<?= e($titulo['id_titulo']) ?>">
                        <a href="index.php" class="btn btn-light border">Cancelar</a>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Sí, Eliminar Título
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
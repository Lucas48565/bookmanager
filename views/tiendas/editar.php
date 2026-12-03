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
$formData = null;

try {
    $db = (new Database())->getConnection();
    $tiendaModel = new Tienda($db);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formData = [
            'id_tienda'     => $id,
            'nombre_tienda' => trim((string)($_POST['nombre_tienda'] ?? '')),
            'direcc_tienda' => trim((string)($_POST['direcc_tienda'] ?? '')),
            'ciudad'        => trim((string)($_POST['ciudad'] ?? '')),
            'estado'        => trim((string)($_POST['estado'] ?? '')),
            'pais'          => trim((string)($_POST['pais'] ?? '')),
            'cod_postal'    => trim((string)($_POST['cod_postal'] ?? '')),
            'terminos'      => trim((string)($_POST['terminos'] ?? '')),
        ];

        $tiendaModel->update($id, $formData);
        header('Location: index.php?msg=actualizado');
        exit;
    } else {
        $formData = $tiendaModel->getById($id);
        if ($formData === null) {
            header('Location: index.php');
            exit;
        }
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$pageTitle  = 'Editar Tienda';
$activePage = 'tiendas';
$baseUrl    = '../../';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold mb-0">Editar Tienda #<?= e($id) ?></h2>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<?php if ($error !== null): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($error) ?>
    </div>
<?php endif; ?>

<?php if ($formData !== null): ?>
<div class="card table-card">
    <div class="card-body p-4">
        <form method="POST" action="editar.php?id=<?= urlencode($id) ?>" class="row g-3">
            <input type="hidden" name="id_tienda" value="<?= e($id) ?>">

            <div class="col-md-3">
                <label class="form-label fw-semibold">Código de Tienda</label>
                <input type="text" class="form-control bg-light" value="<?= e($formData['id_tienda']) ?>" readonly>
            </div>

            <div class="col-md-9">
                <label class="form-label fw-semibold">Nombre de la Tienda *</label>
                <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required
                       value="<?= e($formData['nombre_tienda']) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Dirección *</label>
                <input type="text" name="direcc_tienda" class="form-control" maxlength="40" required
                       value="<?= e($formData['direcc_tienda']) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Ciudad *</label>
                <input type="text" name="ciudad" class="form-control" maxlength="15" required
                       value="<?= e($formData['ciudad']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Estado (2 letras) *</label>
                <input type="text" name="estado" class="form-control text-uppercase" maxlength="2" required
                       value="<?= e($formData['estado']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">País (3 letras) *</label>
                <input type="text" name="pais" class="form-control text-uppercase" maxlength="3" required
                       value="<?= e($formData['pais']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Código Postal *</label>
                <input type="text" name="cod_postal" class="form-control" maxlength="5" required
                       value="<?= e($formData['cod_postal']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Términos de Pago *</label>
                <input type="text" name="terminos" class="form-control" maxlength="6" required
                       value="<?= e($formData['terminos']) ?>">
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                <a href="index.php" class="btn btn-light border">Cancelar</a>
                <button type="submit" class="btn btn-warning fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Actualizar Tienda
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
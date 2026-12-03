<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$error = null;
$formData = [
    'id_tienda'     => '',
    'nombre_tienda' => '',
    'direcc_tienda' => '',
    'ciudad'        => '',
    'estado'        => '',
    'pais'          => 'USA',
    'cod_postal'    => '',
    'terminos'      => 'Net 30',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $key => $val) {
        $formData[$key] = trim((string)($_POST[$key] ?? ''));
    }

    try {
        $db = (new Database())->getConnection();
        $tiendaModel = new Tienda($db);
        $tiendaModel->create($formData);
        header('Location: index.php?msg=creado');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$pageTitle  = 'Nueva Tienda';
$activePage = 'tiendas';
$baseUrl    = '../../';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold mb-0">Registrar Nueva Tienda</h2>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al listado
    </a>
</div>

<?php if ($error !== null): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($error) ?>
    </div>
<?php endif; ?>

<div class="card table-card">
    <div class="card-body p-4">
        <form method="POST" action="crear.php" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Código de Tienda *</label>
                <input type="text" name="id_tienda" class="form-control" maxlength="4" required
                       placeholder="Ej. 9001" value="<?= e($formData['id_tienda']) ?>">
                <div class="form-text">Máximo 4 caracteres (único).</div>
            </div>

            <div class="col-md-9">
                <label class="form-label fw-semibold">Nombre de la Tienda *</label>
                <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required
                       placeholder="Ej. Librería Central" value="<?= e($formData['nombre_tienda']) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Dirección *</label>
                <input type="text" name="direcc_tienda" class="form-control" maxlength="40" required
                       placeholder="Ej. Av. Winston Churchill #45" value="<?= e($formData['direcc_tienda']) ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Ciudad *</label>
                <input type="text" name="ciudad" class="form-control" maxlength="15" required
                       placeholder="Ej. Santo Domingo" value="<?= e($formData['ciudad']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Estado (2 letras) *</label>
                <input type="text" name="estado" class="form-control text-uppercase" maxlength="2" required
                       placeholder="Ej. CA" value="<?= e($formData['estado']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">País (3 letras) *</label>
                <input type="text" name="pais" class="form-control text-uppercase" maxlength="3" required
                       placeholder="Ej. USA" value="<?= e($formData['pais']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Código Postal *</label>
                <input type="text" name="cod_postal" class="form-control" maxlength="5" required
                       placeholder="Ej. 10101" value="<?= e($formData['cod_postal']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Términos de Pago *</label>
                <input type="text" name="terminos" class="form-control" maxlength="6" required
                       placeholder="Ej. Net 30" value="<?= e($formData['terminos']) ?>">
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                <a href="index.php" class="btn btn-light border">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Guardar Tienda
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$error = null;
$publicadores = [];
$formData = [
    'id_titulo'    => '',
    'titulo'       => '',
    'tipo'         => 'business',
    'id_pub'       => '',
    'precio'       => '',
    'avance'       => '',
    'total_ventas' => '',
    'notas'        => '',
    'fecha_pub'    => date('Y-m-d'),
    'contrato'     => '1',
];

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $publicadores = $tituloModel->getPublicadores();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($formData as $key => $val) {
            $formData[$key] = trim((string)($_POST[$key] ?? ''));
        }

        $tituloModel->create($formData);
        header('Location: index.php?msg=creado');
        exit;
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$pageTitle  = 'Nuevo Título';
$activePage = 'titulos';
$baseUrl    = '../../';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold mb-0">Registrar Nuevo Título</h2>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al catálogo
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
                <label class="form-label fw-semibold">Código de Título *</label>
                <input type="text" name="id_titulo" class="form-control text-uppercase" maxlength="6" required
                       placeholder="Ej. BK1001" value="<?= e($formData['id_titulo']) ?>">
                <div class="form-text">Máximo 6 caracteres (único).</div>
            </div>

            <div class="col-md-9">
                <label class="form-label fw-semibold">Nombre del Libro *</label>
                <input type="text" name="titulo" class="form-control" maxlength="60" required
                       placeholder="Ej. Arquitectura Limpia en PHP" value="<?= e($formData['titulo']) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Categoría / Tipo *</label>
                <input type="text" name="tipo" class="form-control" maxlength="15" required
                       placeholder="Ej. business, psychology" value="<?= e($formData['tipo']) ?>">
            </div>

            <div class="col-md-5">
                <label class="form-label fw-semibold">Editorial (Publicador) *</label>
                <select name="id_pub" class="form-select" required>
                    <option value="">-- Selecciona una editorial --</option>
                    <?php foreach ($publicadores as $pub): ?>
                        <option value="<?= e($pub['id_pub']) ?>" <?= $formData['id_pub'] === (string)$pub['id_pub'] ? 'selected' : '' ?>>
                            <?= e($pub['nombre_pub']) ?> (<?= e($pub['ciudad']) ?>, <?= e($pub['estado']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Estado del Contrato *</label>
                <select name="contrato" class="form-select" required>
                    <option value="1" <?= $formData['contrato'] === '1' ? 'selected' : '' ?>>1 - Activo</option>
                    <option value="0" <?= $formData['contrato'] === '0' ? 'selected' : '' ?>>0 - Inactivo</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Precio ($)</label>
                <input type="number" name="precio" class="form-control" step="0.01" min="0"
                       placeholder="Ej. 19.99" value="<?= e($formData['precio']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Avance ($)</label>
                <input type="number" name="avance" class="form-control" step="0.01" min="0"
                       placeholder="Ej. 5000" value="<?= e($formData['avance']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Total de Ventas</label>
                <input type="number" name="total_ventas" class="form-control" step="1" min="0"
                       placeholder="Ej. 1200" value="<?= e($formData['total_ventas']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Fecha de Publicación *</label>
                <input type="date" name="fecha_pub" class="form-control" required
                       value="<?= e($formData['fecha_pub']) ?>">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Notas / Resumen</label>
                <textarea name="notas" class="form-control" rows="3" maxlength="255"
                          placeholder="Descripción breve del libro (opcional)"><?= e($formData['notas']) ?></textarea>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                <a href="index.php" class="btn btn-light border">Cancelar</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Guardar Título
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
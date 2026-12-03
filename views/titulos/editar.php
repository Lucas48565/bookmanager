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
$publicadores = [];
$formData = null;

try {
    $db = (new Database())->getConnection();
    $tituloModel = new Titulo($db);
    $publicadores = $tituloModel->getPublicadores();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formData = [
            'id_titulo'    => $id,
            'titulo'       => trim((string)($_POST['titulo'] ?? '')),
            'tipo'         => trim((string)($_POST['tipo'] ?? '')),
            'id_pub'       => trim((string)($_POST['id_pub'] ?? '')),
            'precio'       => trim((string)($_POST['precio'] ?? '')),
            'avance'       => trim((string)($_POST['avance'] ?? '')),
            'total_ventas' => trim((string)($_POST['total_ventas'] ?? '')),
            'notas'        => trim((string)($_POST['notas'] ?? '')),
            'fecha_pub'    => trim((string)($_POST['fecha_pub'] ?? '')),
            'contrato'     => trim((string)($_POST['contrato'] ?? '1')),
        ];

        $tituloModel->update($id, $formData);
        header('Location: index.php?msg=actualizado');
        exit;
    } else {
        $row = $tituloModel->getById($id);
        if ($row === null) {
            header('Location: index.php');
            exit;
        }
        $formData = [
            'id_titulo'    => (string)$row['id_titulo'],
            'titulo'       => (string)$row['titulo'],
            'tipo'         => (string)$row['tipo'],
            'id_pub'       => (string)$row['id_pub'],
            'precio'       => $row['precio'] !== null ? (string)$row['precio'] : '',
            'avance'       => $row['avance'] !== null ? (string)$row['avance'] : '',
            'total_ventas' => $row['total_ventas'] !== null ? (string)$row['total_ventas'] : '',
            'notas'        => (string)$row['notas'],
            'fecha_pub'    => substr((string)$row['fecha_pub'], 0, 10),
            'contrato'     => (string)$row['contrato'],
        ];
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$pageTitle  = 'Editar Título';
$activePage = 'titulos';
$baseUrl    = '../../';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold mb-0">Editar Título #<?= e($id) ?></h2>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Volver al catálogo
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
            <input type="hidden" name="id_titulo" value="<?= e($id) ?>">

            <div class="col-md-3">
                <label class="form-label fw-semibold">Código de Título</label>
                <input type="text" class="form-control bg-light" value="<?= e($formData['id_titulo']) ?>" readonly>
            </div>

            <div class="col-md-9">
                <label class="form-label fw-semibold">Nombre del Libro *</label>
                <input type="text" name="titulo" class="form-control" maxlength="60" required
                       value="<?= e($formData['titulo']) ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Categoría / Tipo *</label>
                <input type="text" name="tipo" class="form-control" maxlength="15" required
                       value="<?= e($formData['tipo']) ?>">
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
                       value="<?= e($formData['precio']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Avance ($)</label>
                <input type="number" name="avance" class="form-control" step="0.01" min="0"
                       value="<?= e($formData['avance']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Total de Ventas</label>
                <input type="number" name="total_ventas" class="form-control" step="1" min="0"
                       value="<?= e($formData['total_ventas']) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Fecha de Publicación *</label>
                <input type="date" name="fecha_pub" class="form-control" required
                       value="<?= e($formData['fecha_pub']) ?>">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Notas / Resumen</label>
                <textarea name="notas" class="form-control" rows="3" maxlength="255"><?= e($formData['notas']) ?></textarea>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                <a href="index.php" class="btn btn-light border">Cancelar</a>
                <button type="submit" class="btn btn-warning fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Actualizar Título
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
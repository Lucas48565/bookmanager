<?php
$pageTitle  = $pageTitle  ?? 'BookManager';
$activePage = $activePage ?? 'inicio';
$baseUrl    = $baseUrl    ?? '';

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e($baseUrl) ?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex flex-column flex-md-row">
    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column">
        <a href="<?= e($baseUrl) ?>index.php" class="brand text-white text-decoration-none d-flex align-items-center gap-2">
            <i class="bi bi-book-half fs-4"></i>
            <span>BookManager</span>
        </a>
        <div class="px-3 pt-3 pb-1 text-uppercase small text-white-50 fw-semibold">Navegación</div>
        <nav class="nav flex-column mb-auto">
            <a class="nav-link <?= $activePage === 'inicio' ? 'active' : '' ?>" href="<?= e($baseUrl) ?>index.php">
                <i class="bi bi-speedometer2 me-2"></i>Inicio
            </a>
            <a class="nav-link <?= $activePage === 'tiendas' ? 'active' : '' ?>" href="<?= e($baseUrl) ?>views/tiendas/index.php">
                <i class="bi bi-shop me-2"></i>Tiendas
            </a>
            <a class="nav-link <?= $activePage === 'titulos' ? 'active' : '' ?>" href="<?= e($baseUrl) ?>views/titulos/index.php">
                <i class="bi bi-journal-bookmark me-2"></i>Títulos (Libros)
            </a>
        </nav>
        <div class="p-3 small text-white-50 border-top border-light border-opacity-25">
            PHP 8 POO + PDO + MySQL
        </div>
    </aside>

    <!-- Contenido Principal -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0 fw-bold text-dark"><?= e($pageTitle) ?></h1>
            <span class="badge text-bg-primary px-3 py-2">
                <i class="bi bi-database-check me-1"></i>Sistema de Librería
            </span>
        </header>
        <main class="p-4 flex-grow-1">
<?php

declare(strict_types=1);

class Titulo
{
    private PDO $db;
    private string $table = 'titulos';

    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private ?float $precio = null;
    private ?float $avance = null;
    private ?int $total_ventas = null;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '1';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // --- Getters y Setters (Encapsulamiento y Validación) ---

    public function getIdTitulo(): string { return $this->id_titulo; }
    public function getTitulo(): string { return $this->titulo; }
    public function getTipo(): string { return $this->tipo; }
    public function getIdPub(): string { return $this->id_pub; }
    public function getPrecio(): ?float { return $this->precio; }
    public function getAvance(): ?float { return $this->avance; }
    public function getTotalVentas(): ?int { return $this->total_ventas; }
    public function getNotas(): string { return $this->notas; }
    public function getFechaPub(): string { return $this->fecha_pub; }
    public function getContrato(): string { return $this->contrato; }

    public function setIdTitulo(string $valor): void
    {
        $valor = strtoupper(trim($valor));
        if ($valor === '' || $this->len($valor) > 6) {
            throw new InvalidArgumentException('El código del título es obligatorio (máximo 6 caracteres, ej. BU1032).');
        }
        $this->id_titulo = $valor;
    }

    public function setTitulo(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 60) {
            throw new InvalidArgumentException('El nombre del libro es obligatorio (máximo 60 caracteres).');
        }
        $this->titulo = $valor;
    }

    public function setTipo(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 15) {
            throw new InvalidArgumentException('La categoría/tipo es obligatoria (máximo 15 caracteres).');
        }
        $this->tipo = $valor;
    }

    public function setIdPub(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 4) {
            throw new InvalidArgumentException('Debes seleccionar una editorial válida.');
        }
        $this->id_pub = $valor;
    }

    public function setPrecio(mixed $valor): void
    {
        if ($valor === null || trim((string)$valor) === '') {
            $this->precio = null;
            return;
        }
        if (!is_numeric($valor)) {
            throw new InvalidArgumentException('El precio debe ser un valor numérico.');
        }
        $num = (float)$valor;
        if ($num < 0) {
            throw new InvalidArgumentException('El precio no puede ser negativo.');
        }
        $this->precio = $num;
    }

    public function setAvance(mixed $valor): void
    {
        if ($valor === null || trim((string)$valor) === '') {
            $this->avance = null;
            return;
        }
        if (!is_numeric($valor)) {
            throw new InvalidArgumentException('El avance debe ser un valor numérico.');
        }
        $num = (float)$valor;
        if ($num < 0) {
            throw new InvalidArgumentException('El avance no puede ser negativo.');
        }
        $this->avance = $num;
    }

    public function setTotalVentas(mixed $valor): void
    {
        if ($valor === null || trim((string)$valor) === '') {
            $this->total_ventas = null;
            return;
        }
        if (!is_numeric($valor) || (int)$valor < 0) {
            throw new InvalidArgumentException('El total de ventas debe ser un número entero mayor o igual a 0.');
        }
        $this->total_ventas = (int)$valor;
    }

    public function setNotas(string $valor): void
    {
        $valor = trim($valor);
        if ($this->len($valor) > 255) {
            throw new InvalidArgumentException('Las notas no pueden superar los 255 caracteres.');
        }
        $this->notas = $valor;
    }

    public function setFechaPub(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '') {
            $this->fecha_pub = date('Y-m-d H:i:s');
            return;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor)) {
            $this->fecha_pub = $valor . ' 00:00:00';
            return;
        }
        $timestamp = strtotime($valor);
        if ($timestamp === false) {
            throw new InvalidArgumentException('La fecha de publicación no tiene un formato válido.');
        }
        $this->fecha_pub = date('Y-m-d H:i:s', $timestamp);
    }

    public function setContrato(string $valor): void
    {
        $valor = trim($valor);
        if (!in_array($valor, ['0', '1'], true)) {
            throw new InvalidArgumentException('El estado del contrato debe ser 1 (Activo) o 0 (Inactivo).');
        }
        $this->contrato = $valor;
    }

    private function len(string $text): int
    {
        return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
    }

    private function hydrate(array $datos): void
    {
        $this->setIdTitulo((string)($datos['id_titulo'] ?? ''));
        $this->setTitulo((string)($datos['titulo'] ?? ''));
        $this->setTipo((string)($datos['tipo'] ?? ''));
        $this->setIdPub((string)($datos['id_pub'] ?? ''));
        $this->setPrecio($datos['precio'] ?? null);
        $this->setAvance($datos['avance'] ?? null);
        $this->setTotalVentas($datos['total_ventas'] ?? null);
        $this->setNotas((string)($datos['notas'] ?? ''));
        $this->setFechaPub((string)($datos['fecha_pub'] ?? ''));
        $this->setContrato((string)($datos['contrato'] ?? '1'));
    }

    // --- Operaciones CRUD con Sentencias Preparadas (PDO) ---

    public function getAll(): array
    {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, p.nombre_pub,
                       t.precio, t.avance, t.total_ventas, t.notas, t.fecha_pub, t.contrato
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.id_pub, p.nombre_pub,
                       t.precio, t.avance, t.total_ventas, t.notas, t.fecha_pub, t.contrato
                FROM {$this->table} t
                LEFT JOIN publicadores p ON t.id_pub = p.id_pub
                WHERE t.id_titulo = :id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => trim($id)]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function getPublicadores(): array
    {
        $sql = "SELECT id_pub, nombre_pub, ciudad, estado
                FROM publicadores
                ORDER BY nombre_pub ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $datos): bool
    {
        $this->hydrate($datos);

        if ($this->getById($this->id_titulo) !== null) {
            throw new InvalidArgumentException("Ya existe un título con el código '{$this->id_titulo}'.");
        }

        $sql = "INSERT INTO {$this->table}
                (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                (:id_titulo, :titulo, :tipo, :id_pub, :precio, :avance, :total_ventas, :notas, :fecha_pub, :contrato)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $datos['id_titulo'] = $id;
        $this->hydrate($datos);

        $sql = "UPDATE {$this->table}
                SET titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :id_pub,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :total_ventas,
                    notas = :notas,
                    fecha_pub = :fecha_pub,
                    contrato = :contrato
                WHERE id_titulo = :id_titulo";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_titulo'    => $this->id_titulo,
            ':titulo'       => $this->titulo,
            ':tipo'         => $this->tipo,
            ':id_pub'       => $this->id_pub,
            ':precio'       => $this->precio,
            ':avance'       => $this->avance,
            ':total_ventas' => $this->total_ventas,
            ':notas'        => $this->notas,
            ':fecha_pub'    => $this->fecha_pub,
            ':contrato'     => $this->contrato,
        ]);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id_titulo = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => trim($id)]);
    }

    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function countPublicadores(): int
    {
        $sql = "SELECT COUNT(*) FROM publicadores";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }
}
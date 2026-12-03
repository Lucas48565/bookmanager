<?php

declare(strict_types=1);

class Tienda
{
    private PDO $db;
    private string $table = 'tiendas';

    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // --- Getters y Setters (Encapsulamiento y Validación) ---

    public function getIdTienda(): string { return $this->id_tienda; }
    public function getNombreTienda(): string { return $this->nombre_tienda; }
    public function getDireccTienda(): string { return $this->direcc_tienda; }
    public function getCiudad(): string { return $this->ciudad; }
    public function getEstado(): string { return $this->estado; }
    public function getPais(): string { return $this->pais; }
    public function getCodPostal(): string { return $this->cod_postal; }
    public function getTerminos(): string { return $this->terminos; }

    public function setIdTienda(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 4) {
            throw new InvalidArgumentException('El código de tienda es obligatorio y debe tener máximo 4 caracteres.');
        }
        $this->id_tienda = $valor;
    }

    public function setNombreTienda(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 40) {
            throw new InvalidArgumentException('El nombre de la tienda es obligatorio (máximo 40 caracteres).');
        }
        $this->nombre_tienda = $valor;
    }

    public function setDireccTienda(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 40) {
            throw new InvalidArgumentException('La dirección es obligatoria (máximo 40 caracteres).');
        }
        $this->direcc_tienda = $valor;
    }

    public function setCiudad(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 15) {
            throw new InvalidArgumentException('La ciudad es obligatoria (máximo 15 caracteres).');
        }
        $this->ciudad = $valor;
    }

    public function setEstado(string $valor): void
    {
        $valor = strtoupper(trim($valor));
        if ($valor === '' || $this->len($valor) > 2) {
            throw new InvalidArgumentException('El estado es obligatorio (máximo 2 letras, ej. CA).');
        }
        $this->estado = $valor;
    }

    public function setPais(string $valor): void
    {
        $valor = strtoupper(trim($valor));
        if ($valor === '' || $this->len($valor) > 3) {
            throw new InvalidArgumentException('El país es obligatorio (máximo 3 letras, ej. USA o DOM).');
        }
        $this->pais = $valor;
    }

    public function setCodPostal(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 5) {
            throw new InvalidArgumentException('El código postal es obligatorio (máximo 5 caracteres).');
        }
        $this->cod_postal = $valor;
    }

    public function setTerminos(string $valor): void
    {
        $valor = trim($valor);
        if ($valor === '' || $this->len($valor) > 6) {
            throw new InvalidArgumentException('Los términos son obligatorios (máximo 6 caracteres, ej. Net 30).');
        }
        $this->terminos = $valor;
    }

    private function len(string $text): int
    {
        return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
    }

    private function hydrate(array $datos): void
    {
        $this->setIdTienda((string)($datos['id_tienda'] ?? ''));
        $this->setNombreTienda((string)($datos['nombre_tienda'] ?? ''));
        $this->setDireccTienda((string)($datos['direcc_tienda'] ?? ''));
        $this->setCiudad((string)($datos['ciudad'] ?? ''));
        $this->setEstado((string)($datos['estado'] ?? ''));
        $this->setPais((string)($datos['pais'] ?? ''));
        $this->setCodPostal((string)($datos['cod_postal'] ?? ''));
        $this->setTerminos((string)($datos['terminos'] ?? ''));
    }

    // --- Operaciones CRUD con Sentencias Preparadas (PDO) ---

    public function getAll(): array
    {
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM {$this->table}
                ORDER BY nombre_tienda ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $sql = "SELECT id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos
                FROM {$this->table}
                WHERE id_tienda = :id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => trim($id)]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public function create(array $datos): bool
    {
        $this->hydrate($datos);

        if ($this->getById($this->id_tienda) !== null) {
            throw new InvalidArgumentException("Ya existe una tienda con el código '{$this->id_tienda}'.");
        }

        $sql = "INSERT INTO {$this->table}
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES
                (:id_tienda, :nombre_tienda, :direcc_tienda, :ciudad, :estado, :pais, :cod_postal, :terminos)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
        ]);
    }

    public function update(string $id, array $datos): bool
    {
        $datos['id_tienda'] = $id;
        $this->hydrate($datos);

        $sql = "UPDATE {$this->table}
                SET nombre_tienda = :nombre_tienda,
                    direcc_tienda = :direcc_tienda,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :cod_postal,
                    terminos = :terminos
                WHERE id_tienda = :id_tienda";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_tienda'     => $this->id_tienda,
            ':nombre_tienda' => $this->nombre_tienda,
            ':direcc_tienda' => $this->direcc_tienda,
            ':ciudad'        => $this->ciudad,
            ':estado'        => $this->estado,
            ':pais'          => $this->pais,
            ':cod_postal'    => $this->cod_postal,
            ':terminos'      => $this->terminos,
        ]);
    }

    public function delete(string $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id_tienda = :id";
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
}
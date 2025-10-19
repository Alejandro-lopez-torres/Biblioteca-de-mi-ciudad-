<?php
namespace App\Models;


use App\Core\Database;
class Cita extends BaseModel
{

    public function all(?string $q = null, ?string $desde = null, ?string $hasta = null, ?string $estado = null, int $limit = 20, int $offset = 0): array
    {
        $where = [];
        $params = [];

        if ($q) {
            $where[] = "(p.nombre_libro LIKE :q OR l.nombre LIKE :q OR l.apellido LIKE :q)";
            $params[':q'] = "%$q%";
        }
        if ($desde) {
            $where[] = "p.fecha_inicio >= :d";
            $params[':d'] = $desde;
        }
        if ($hasta) {
            $where[] = "p.fecha_inicio <= :h";
            $params[':h'] = $hasta;
        }
        if ($estado) {
            $where[] = "p.estado = :e";
            $params[':e'] = $estado;
        }

        $sql = "SELECT p.*, CONCAT(l.nombre,' ',l.apellido) AS lector_nombre
                FROM prestamo p
                JOIN lector l ON l.id_lector = p.lector_id";
        if ($where)
            $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY p.fecha_inicio DESC LIMIT :o, :l";

        $st = $this->db->prepare($sql);
        foreach ($params as $k => $v)
            $st->bindValue($k, $v);
        $st->bindValue(':o', $offset, \PDO::PARAM_INT);
        $st->bindValue(':l', $limit, \PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public function count(?string $q = null, ?string $desde = null, ?string $hasta = null, ?string $estado = null): int
    {
        $where = [];
        $params = [];

        if ($q) {
            $where[] = "(p.nombre_libro LIKE :q OR l.nombre LIKE :q OR l.apellido LIKE :q)";
            $params[':q'] = "%$q%";
        }
        if ($desde) {
            $where[] = "p.fecha_inicio >= :d";
            $params[':d'] = $desde;
        }
        if ($hasta) {
            $where[] = "p.fecha_inicio <= :h";
            $params[':h'] = $hasta;
        }
        if ($estado) {
            $where[] = "p.estado = :e";
            $params[':e'] = $estado;
        }

        $sql = "SELECT COUNT(*) c FROM prestamo p
                JOIN lector l ON l.id_lector = p.lector_id";
        if ($where)
            $sql .= " WHERE " . implode(" AND ", $where);

        $st = $this->db->prepare($sql);
        $st->execute($params);
        return (int) ($st->fetch()['c'] ?? 0);
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare("SELECT * FROM prestamo WHERE id_prestamo=?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function hasDuplicateLoan(int $lector_id, string $fecha_inicio, string $nombre_libro, int $excludeId = 0): bool
    {
        $sql = "SELECT COUNT(*) c FROM prestamo WHERE lector_id=? AND fecha_inicio=? AND nombre_libro=?";
        $params = [$lector_id, $fecha_inicio, $nombre_libro];
        if ($excludeId > 0) {
            $sql .= " AND id_prestamo <> ?";
            $params[] = $excludeId;
        }
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return ((int) $st->fetch()['c']) > 0;
    }

    public function create(array $data): int
    {
        $st = $this->db->prepare("INSERT INTO prestamo
            (lector_id, fecha_inicio, fecha_entrega, nombre_libro, estado, imagen)
            VALUES (?,?,?,?,?,?)");
        $st->execute([
            (int) $data['lector_id'],
            $data['fecha_inicio'],
            $data['fecha_entrega'],
            trim($data['nombre_libro']),
            $data['estado'] ?? 'prestado',
            $data['imagen'] ?? ''
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $st = $this->db->prepare("UPDATE prestamo SET
            lector_id=?, fecha_inicio=?, fecha_entrega=?, nombre_libro=?, estado=?, imagen=?
            WHERE id_prestamo=?");
        return $st->execute([
            (int) $data['lector_id'],
            $data['fecha_inicio'],
            $data['fecha_entrega'],
            trim($data['nombre_libro']),
            $data['estado'] ?? 'prestado',
            $data['imagen'] ?? '',
            $id
        ]);
    }

    public function delete(int $id): bool
    {
        $st = $this->db->prepare("DELETE FROM prestamo WHERE id_prestamo=?");
        return $st->execute([$id]);
    }
}

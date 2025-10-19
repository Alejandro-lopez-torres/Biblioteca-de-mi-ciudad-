<?php
namespace App\Core;

class Helpers {

    public static function ensureSession() {
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    public static function csrfToken(): string {
        self::ensureSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfOrFail(?string $token) {
        self::ensureSession();
        if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(400);
            exit('Token CSRF inválido.');
        }
    }

    public static function sanitize(array $data): array {
        foreach ($data as $k=>$v) if (is_string($v)) $data[$k] = trim($v);
        return $data;
    }

    public static function validateCliente(array $data): array {
        $errors = [];
        if (empty($data['nombre'])) $errors['nombre'] = 'Nombre es obligatorio';
        if (empty($data['apellido'])) $errors['apellido'] = 'Apellido es obligatorio';
        if (empty($data['correo']) || !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) $errors['correo'] = 'Correo inválido';
        if (empty($data['dni'])) $errors['dni'] = 'DNI es obligatorio';
        if (!empty($data['dni']) && !preg_match('/^\d{6,12}$/', $data['dni'])) $errors['dni'] = 'DNI debe ser numérico (6-12)';
        if (!empty($data['telefono']) && !preg_match('/^[0-9\-\+\s]{6,20}$/', $data['telefono'])) $errors['telefono'] = 'Teléfono inválido';
        return $errors;
    }

    public static function validatePrestamo(array $data): array {
        $errors = [];
        $valid_estados = ['prestado', 'devuelto', 'en biblioteca'];

        if (empty($data['lector_id']) || !ctype_digit((string)$data['lector_id'])) {
            $errors['lector_id'] = 'Debe seleccionar un lector.';
        }
        if (empty($data['nombre_libro'])) {
            $errors['nombre_libro'] = 'El nombre del libro es obligatorio.';
        }
        if (empty($data['fecha_inicio']) || !\DateTime::createFromFormat('Y-m-d', $data['fecha_inicio'])) {
            $errors['fecha_inicio'] = 'La fecha de inicio es inválida (formato YYYY-MM-DD).';
        }
        if (empty($data['fecha_entrega']) || !\DateTime::createFromFormat('Y-m-d', $data['fecha_entrega'])) {
            $errors['fecha_entrega'] = 'La fecha de entrega es inválida (formato YYYY-MM-DD).';
        }
        if (isset($data['fecha_inicio']) && isset($data['fecha_entrega']) && $data['fecha_inicio'] > $data['fecha_entrega']) {
            $errors['fecha_entrega'] = 'La fecha de entrega no puede ser anterior a la de inicio.';
        }

        if (empty($data['estado']) || !in_array($data['estado'], $valid_estados)) {
            $errors['estado'] = 'El estado no es válido.';
        }
        
        if (empty($data['imagen'])) {
            $errors['imagen'] = 'La URL de la imagen es obligatoria.';
        }

        return $errors;
    }

    public static function paginate(int $total, int $page, int $limit): array {
        $pages = max(1, (int)ceil($total / $limit));
        $page = max(1, min($page, $pages));
        return ['pages'=>$pages,'page'=>$page,'limit'=>$limit];
    }

    public static function rangeToDates(?string $range): array {
    // range: hoy | semana | mes | anio
    $hoy = new \DateTimeImmutable('today');
    
    if ($range === 'hoy') {
        return [$hoy->format('Y-m-d'), $hoy->format('Y-m-d')];
    }
    
    if ($range === 'semana') {
        // La semana actual va de Lunes a Domingo
        $ini = $hoy->modify('monday this week');
        $fin = $ini->modify('+6 days');
        return [$ini->format('Y-m-d'), $fin->format('Y-m-d')];
    }
    
    if ($range === 'mes') {
        $ini = $hoy->modify('first day of this month');
        $fin = $hoy->modify('last day of this month');
        return [$ini->format('Y-m-d'), $fin->format('Y-m-d')];
    }
    
    if ($range === 'anio') {
        // El año calendario actual (1 de Enero a 31 de Diciembre)
        $ini = $hoy->modify('first day of January this year');
        $fin = $hoy->modify('last day of December this year');
        return [$ini->format('Y-m-d'), $fin->format('Y-m-d')];
    }
    
    return [null, null];
}


    public static function json($data) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

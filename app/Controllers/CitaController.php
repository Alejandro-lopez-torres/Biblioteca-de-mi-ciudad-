<?php
namespace App\Controllers;

use App\Models\Cita;
use App\Models\Cliente;
use App\Core\Helpers;

class CitaController {
    // Apuntamos al modelo Prestamo
    private Cita $model;
    // Apuntamos al modelo Lector para búsquedas relacionadas
    private Cliente $lectores;

    public function __construct() {
        $this->model = new Cita();
        $this->lectores = new Cliente();
    }

    public function index() {
    $q = $_GET['q'] ?? null;
    $estado = $_GET['estado'] ?? null;
    $range = $_GET['range'] ?? null;

    [$desde, $hasta] = Helpers::rangeToDates($range);
    
    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = 10; $offset = ($page-1)*$limit;

    $prestamos = $this->model->all($q, $desde, $hasta, $estado, $limit, $offset);
    $total = $this->model->count($q, $desde, $hasta, $estado);
    $pagination = Helpers::paginate($total, $page, $limit);

    include __DIR__ . '/../../views/citas/index.php';
}



    public function form() {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    
    $prestamo = $id ? $this->model->find($id) : null;
    $errors = [];

    $lectores = $this->lectores->all(null, 9999, 0); 

    include __DIR__ . '/../../views/citas/form.php'; 
}

    public function save() {
        Helpers::verifyCsrfOrFail($_POST['csrf_token'] ?? null);

        $id = $_POST['id_prestamo'] ?? null;
        $data = Helpers::sanitize($_POST);
        
        $errors = Helpers::validatePrestamo($data);

        $duplicate = $this->model->hasDuplicateLoan(
            (int)$data['lector_id'],
            $data['fecha_inicio'],
            $data['nombre_libro'],
            (int)($id ?? 0)
        );
        if ($duplicate) $errors['lector_id'] = 'Este lector ya tiene un préstamo idéntico para este libro y fecha.';

        if ($errors) {
            $prestamo = $id ? array_merge($data, ['id_prestamo'=>$id]) : $data;
            include __DIR__ . '/../../views/citas/form.php';
            return;
        }

        try {
            if ($id) {
                $this->model->update((int)$id, $data);
            } else {
                $id = $this->model->create($data);
            }
            header("Location: ?c=citas&a=index&msg=ok");
        } catch (\Throwable $e) {
            $prestamo = $id ? array_merge($data, ['id_prestamo'=>$id]) : $data;
            $errors = ['_global' => $e->getMessage()];
            include __DIR__ . '/../../views/citas/form.php';
        }
    }

    public function delete() {
        Helpers::verifyCsrfOrFail($_POST['csrf_token'] ?? null);
        // Usamos id_prestamo para eliminar
        $id = (int)($_POST['id_prestamo'] ?? 0);
        if ($id) $this->model->delete($id);
        header("Location: ?c=citas&a=index&msg=deleted");
    }
}


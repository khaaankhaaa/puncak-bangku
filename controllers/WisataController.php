<?php
require_once __DIR__ . '/../models/WisataModels.php';

class WisataController {
    private $model;

    public function __construct($db) {
        $this->model = new WisataModel($db);
    }

    private function checkAdmin() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?page=login");
            exit;
        }
    }

    public function index() {
        $destinasiList = $this->model->getAll();
        require __DIR__ . '/../views/index.php';
    }

    public function adminDashboard() {
        $this->checkAdmin();
        $destinasiList = $this->model->getAll();
        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function create() {
        $this->checkAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
            header("Location: index.php?page=admin_dashboard");
            exit;
        }
        $destinasi = null;
        require __DIR__ . '/../views/admin/form_wisata.php';
    }

    public function edit() {
        $this->checkAdmin();
        $id = $_GET['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST);
            header("Location: index.php?page=admin_dashboard");
            exit;
        }
        $destinasi = $this->model->getById($id);
        require __DIR__ . '/../views/admin/form_wisata.php';
    }

    public function delete() {
        $this->checkAdmin();
        $id = $_GET['id'] ?? 0;
        $this->model->delete($id);
        header("Location: index.php?page=admin_dashboard");
        exit;
    }
}
?>
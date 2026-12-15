<?php
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/WisataModels.php';

class BookingController {
    private $bookingModel;
    private $wisataModel;

    public function __construct($db) {
        $this->bookingModel = new BookingModel($db);
        $this->wisataModel = new WisataModel($db);
    }

    public function book() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $destinasiId = $_GET['id'] ?? 0;
        $destinasi = $this->wisataModel->getById($destinasiId);
        if (!$destinasi) {
            header("Location: index.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $durasi = (int)$_POST['durasi_hari'];
            $orang = (int)$_POST['jumlah_orang'];
            $totalHarga = $destinasi['harga'] * $durasi * $orang;

            $this->bookingModel->create([
                'user_id' => $_SESSION['user']['id'],
                'destinasi_id' => $destinasiId,
                'tanggal_mulai' => $_POST['tanggal_mulai'],
                'durasi_hari' => $durasi,
                'jumlah_orang' => $orang,
                'total_harga' => $totalHarga
            ]);

            header("Location: index.php?page=my_bookings&success=1");
            exit;
        }

        require __DIR__ . '/../views/user/booking_form.php';
    }

    public function myBookings() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }
        $bookings = $this->bookingModel->getByUser($_SESSION['user']['id']);
        require __DIR__ . '/../views/user/my_bookings.php';
    }

    public function adminBookings() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?page=login");
            exit;
        }
        $bookings = $this->bookingModel->getAll();
        require __DIR__ . '/../views/admin/bookings.php';
    }

    public function updateStatus() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?page=login");
            exit;
        }
        $id = $_GET['id'] ?? 0;
        $status = $_GET['status'] ?? 'pending';
        $this->bookingModel->updateStatus($id, $status);
        header("Location: index.php?page=admin_bookings");
        exit;
    }
}
?>
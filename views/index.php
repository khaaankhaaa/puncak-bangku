<?php
require_once 'config/database.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/WisataController.php';
require_once 'controllers/BookingController.php';

$page = $_GET['page'] ?? 'home';

$auth = new AuthController.php($db);
$wisata = new WisataController.php($db);
$booking = new BookingController.php($db);

switch ($page) {
    case 'login':
        $auth->login();
        break;
    case 'register':
        $auth->register();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'admin_dashboard':
        $wisata->adminDashboard();
        break;
    case 'admin_create_wisata':
        $wisata->create();
        break;
    case 'admin_edit_wisata':
        $wisata->edit();
        break;
    case 'admin_delete_wisata':
        $wisata->delete();
        break;
    case 'book':
        $booking->book();
        break;
    case 'my_bookings':
        $booking->myBookings();
        break;
    case 'admin_bookings':
        $booking->adminBookings();
        break;
    case 'admin_booking_status':
        $booking->updateStatus();
        break;
    case 'home':
    default:
        $wisata->index();
        break;
}
?>
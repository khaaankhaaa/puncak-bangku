<?php
require_once 'config/database.php';
require_once 'controllers/WisataController.php';

$controller = new WisataController($db);
$controller->index();
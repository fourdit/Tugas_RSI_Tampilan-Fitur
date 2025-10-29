<?php
/**
 * ZENERGY - Main Entry Point
 * Router utama aplikasi
 */

session_start();

require_once 'controllers/CatatanController.php';

$controller = new CatatanController();
$page = $_GET['page'] ?? '';

// Routing
switch ($page) {
    case 'create':
        ob_start();
        $controller->create();
        $content = ob_get_clean();
        break;
        
    case 'store':
        $controller->store();
        break;
        
    case 'delete':
        $id = $_GET['id'] ?? 0;
        $controller->delete($id);
        break;
        
    default:
        ob_start();
        $controller->index();
        $content = ob_get_clean();
        break;
}

// Load layout
require_once 'views/layout.php';
?>
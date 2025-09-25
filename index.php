<?php
session_start();

// Routing sederhana
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

switch($action) {
    case 'login':
        require_once 'controllers/AuthController.php';
        $authController = new AuthController();
        $authController->login();
        break;
        
    case 'logout':
        require_once 'controllers/AuthController.php';
        $authController = new AuthController();
        $authController->logout();
        break;
        
    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        $dashboardController = new DashboardController();
        $dashboardController->dashboard();
        break;
        
    case 'students':
        require_once 'controllers/DashboardController.php';
        $dashboardController = new DashboardController();
        $dashboardController->students();
        break;
        
    case 'attendance':
        require_once 'controllers/DashboardController.php';
        $dashboardController = new DashboardController();
        $dashboardController->attendance();
        break;
        
    default:
        require_once 'controllers/AuthController.php';
        $authController = new AuthController();
        $authController->login();
        break;
}
?>


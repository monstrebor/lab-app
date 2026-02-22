<?php
session_start();

//classes
require_once "../app/Core/View.php";
require_once "../app/Core/Auth.php";

//controllers
require_once "../app/Controllers/AuthController.php";
require_once "../app/Controllers/DashboardController.php";
require_once "../app/Controllers/AdminController.php";
require_once "../app/Controllers/LaboratoryController.php";
require_once "../app/Controllers/EquipmentController.php";

$url = $_GET['url'] ?? 'home';

$publicRoutes = [
    'home',
    'login',
    'session-expired'
];

/**
 * Session timeout check
 */
if (
    !in_array($url, $publicRoutes) &&
    isset($_SESSION['last_activity']) &&
    time() - $_SESSION['last_activity'] > 1800
) {
    header("Location: index.php?url=session-expired");
    exit;
}

// Update activity time only if logged in
if (Auth::check()) {
    $_SESSION['last_activity'] = time();
}

switch (true) {

    case $url === 'home':
        View::render("home", ['title' => 'Welcome | LAB-APP']);
        break;

    case $url === 'set-password':
        (new AuthController)->setPassword();
        break;

    case $url === 'save-password':
        (new AuthController)->savePassword();
        break;

    case $url === 'login':
        (new AuthController)->login();
        break;

    case $url === 'dashboard':
        (new DashboardController)->index();
        break;

    case $url === 'logout':
        (new AuthController)->logout();
        break;

    case $url === 'session-expired':
        (new AuthController)->sessionExpired();
        break;

    case $url === 'user-index':
        (new AdminController)->index();
        break;

    case $url === 'admin-users-create':
        (new AdminController)->create();
        break;

    case $url === 'admin-users-update':
        (new AdminController)->update();
        break;

    case $url === 'admin-users-delete':
        (new AdminController)->delete();
        break;

    case $url === 'admin-users-activate':
        (new AdminController)->activate();
        break;

    case $url === 'laboratory-index':
        (new LaboratoryController)->index();
        break;

    case $url === 'admin-laboratory-store':
        (new LaboratoryController)->create();
        break;

    case $url === 'admin-laboratory-update':
        (new LaboratoryController)->update();
        break;

    case $url === 'admin-laboratory-delete':
        (new LaboratoryController)->delete();
        break;

    case $url === 'admin-equipment-store':
        (new EquipmentController)->create();
        break;

    case $url === 'admin-equipment-update':
        (new EquipmentController)->update();
        break;

    case $url === 'admin-equipment-delete':
        (new EquipmentController)->delete();
        break;

    default:
        View::render("error", ['title' => '404 Not Found | LAB-APP']);
        break;
}

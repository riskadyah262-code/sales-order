<?php
// index.php - Router Utama (Front Controller)

session_start();
require_once 'config/database.php';

// Autoload controllers & models
spl_autoload_register(function ($class) {
    $paths = ['app/controllers/', 'app/models/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Routing sederhana
$controller = $_GET['c'] ?? 'auth';
$action     = $_GET['a'] ?? 'index';

$controllerMap = [
    'auth'     => 'AuthController',
    'admin'    => 'AdminController',
    'sales'    => 'SalesController',
    'manager'  => 'ManagerController',
    'produk'   => 'ProdukController',
    'pelanggan'=> 'PelangganController',
    'order'    => 'OrderController',
];

$controllerClass = $controllerMap[$controller] ?? null;

if ($controllerClass && class_exists($controllerClass)) {
    $obj = new $controllerClass();
    if (method_exists($obj, $action)) {
        $obj->$action();
    } else {
        echo "Action tidak ditemukan.";
    }
} else {
    header("Location: index.php?c=auth&a=index");
    exit;
}

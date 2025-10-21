<?php
session_start();
require_once './common/env.php';
require_once './common/function.php';

$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Chỉ khởi tạo đúng 1 controller
switch ($controller) {
    case 'admin':
        require_once './controllers/AdminController.php';
        $ctrl = new AdminController();
        break;
    case 'category':
        require_once './controllers/CategoryController.php';
        $ctrl = new CategoryController();
        break;
    case 'product':
        require_once './controllers/ProductController.php';
        $ctrl = new ProductController();
        break;
    case 'order':
        require_once './controllers/Ordercontroller.php';
        $ctrl = new OrderController();
        break;
    case 'member':
        require_once './controllers/MemberController.php';
        $ctrl = new MemberController();
        break;
    case 'comment':
        require_once './controllers/CommentController.php';
        $ctrl = new CommentController();
        break;
    case 'user':
        require_once './controllers/UserController.php';
        $ctrl = new UserController();
        break;
    case 'home':
        require_once './controllers/HomeController.php';
        $ctrl = new HomeController();
        break;
}

if (method_exists($ctrl, $action)) {
    $ctrl->$action();
}

<?php
require_once './common/env.php';
require_once './common/function.php';
require_once './models/Order.php';

class OrderController
{
    public function __construct()
    {
        if (!is_admin()) {
            header('Location: index.php?controller=home');
            exit;
        }
    }

    public function index()
    {
        $orders = Order::all();
        require './view/admin/order/index.php';
    }

    public function detail()
    {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id > 0) {
            $details = Order::details($id);
            require './view/admin/order/detail.php'; // Sửa lại nếu file nằm trong admin
        } else {
            header("Location: index.php?controller=order");
            exit;
        }
    }

    public function delete()
    {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if ($id > 0) {
            Order::delete($id);
        }
        header("Location: index.php?controller=order");
        exit;
    }
}

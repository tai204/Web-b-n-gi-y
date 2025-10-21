<?php
require_once './common/env.php';
require_once './common/function.php';
require_once './models/Home.php';
require_once './models/Product.php';
require_once './models/Category.php';  // Thêm dòng này
require_once './models/Comment.php';  // Thêm dòng này

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class HomeController
{
    public function index()
    {
        // Lấy danh sách sản phẩm
        $products = Product::all();

        // Lấy danh sách danh mục (nếu cần cho sidebar)
        $categories = Category::all();

        // Truyền biến vào view
        require './view/home/index.php';
    }
    public function category()
    {
        $id = $_GET['id'];
        $products = Product::findByCategory($id);
        require './view/home/category.php';
    }

    public function detail()
    {
        $id = $_GET['id'] ?? 0;
        $product = Product::find($id);
        $comments = Comment::allByProduct($id);
        require './view/home/detail.php';
    }
    // ✅ Thêm vào giỏ hàng
    public function addToCart()
    {
        $id = $_GET['id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $quantity;
        } else {
            $_SESSION['cart'][$id] = $quantity;
        }
        header("Location: index.php?controller=home&action=cart");
        exit;
    }

    // ✅ Hiển thị giỏ hàng
    public function cart()
    {
        $cart = $_SESSION['cart'] ?? [];
        $cartProducts = [];
        if ($cart) {
            foreach ($cart as $id => $quantity) {
                $sp = Product::find($id);
                if ($sp) {
                    $sp['quantity'] = $quantity;
                    $cartProducts[] = $sp;
                }
            }
        }
        require './view/home/cart.php';
    }

    // ✅ Xóa 1 sản phẩm khỏi giỏ
    public function removeFromCart()
    {
        $id = $_GET['id'] ?? 0;
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header("Location: index.php?controller=home&action=cart");
        exit;
    }

    // ✅ Cập nhật số lượng
    public function updateCart()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($_POST['qty'] as $id => $qty) {
                if ($qty > 0) {
                    $_SESSION['cart'][$id]['qty'] = $qty;
                } else {
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
        header("Location: index.php?controller=home&action=cart");
    }







    // Các hàm khác vẫn giữ nguyên: category, detail, cart, checkout
}

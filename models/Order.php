<?php
require_once __DIR__ . '/../common/env.php';
require_once __DIR__ . '/../common/function.php';
require_once './controllers/ProductController.php';

class Order
{
    public static function all()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM donhang ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function details($id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM donhang_details WHERE order_id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function delete($id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("DELETE FROM donhang WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}
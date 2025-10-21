<?php
require_once './common/env.php';
require_once './common/function.php';

class Home
{
    public static function all()
    {
        try {
            $conn = connectDB();
            $stmt = $conn->prepare("SELECT * FROM sanpham ORDER BY id DESC LIMIT 8");
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $conn = null;
            return $result;
        } catch (PDOException $e) {
            return [];
        }
    }
}

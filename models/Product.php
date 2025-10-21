<?php
require_once './common/env.php';
require_once './common/function.php';

class Product
{
    public static function connect()
    {
        return connectDB();
    }

    public static function findByCategory($id)
    {
        $stmt = self::connect()->prepare("SELECT * FROM sanpham WHERE id_dm = ?");
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($masp)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM sanpham WHERE masp = ?");
        $stmt->execute([$masp]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public static function delete($id)
    {
        $conn = self::connect();
        $stmt = $conn->prepare("DELETE FROM sanpham WHERE masp = ?");
        return $stmt->execute([$id]);
    }
    public static function all()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT masp, tensp, gia, madm, hinh FROM sanpham ORDER BY masp DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($data, $file)
    {
        $tensp = $data['tensp'] ?? '';
        $gia = $data['gia'] ?? 0;
        $madm = $data['madm'] ?? 0;
        $hinh = '';

        if (isset($file['hinh']) && $file['hinh']['error'] == UPLOAD_ERR_OK) {
            $ext = pathinfo($file['hinh']['name'], PATHINFO_EXTENSION);
            $hinh = time() . '.' . $ext;
            move_uploaded_file($file['hinh']['tmp_name'], 'uploads/' . $hinh);
        }

        $conn = connectDB();
        $stmt = $conn->prepare("INSERT INTO sanpham (tensp, gia, madm, hinh) VALUES (?, ?, ?, ?)");
        $stmt->execute([$tensp, $gia, $madm, $hinh]);
    }

    public static function update($masp, $data, $file)
    {
        $conn = connectDB();
        $tensp = $data['tensp'] ?? '';
        $gia = $data['gia'] ?? 0;
        $madm = $data['madm'] ?? '';
        $hinh = $data['hinh_old'] ?? '';

        // Nếu upload ảnh mới
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $hinh = uniqid('sp_') . '.' . $ext;
            move_uploaded_file($file['tmp_name'], 'uploads/' . $hinh);
        }

        $stmt = $conn->prepare("UPDATE sanpham SET tensp = ?, gia = ?, madm = ?, hinh = ? WHERE masp = ?");
        $stmt->execute([$tensp, $gia, $madm, $hinh, $masp]);
    }

    public static function search($keyword)
    {
        $conn = self::connect();
        $stmt = $conn->prepare("SELECT * FROM sanpham WHERE tensp LIKE ?");
        $stmt->execute(['%' . $keyword . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Thêm các hàm khác nếu cần cho quản lý sản phẩm
}
<?php
require_once './common/env.php';
require_once './common/function.php';

class User
{
    public static function create($data)
    {
        $tentk = $data['tentk'] ?? '';
        $hoten = $data['hoten'] ?? '';
        $email = $data['email'] ?? '';
        $diachi = $data['diachi'] ?? '';
        $matkhau = $data['matkhau'] ?? '';
        $id_quyen = $data['id_quyen'] ?? 2; // 2 = thành viên
        if (!$tentk || !$hoten || !$email || !$diachi || !$matkhau) {
            // Có thể trả về false hoặc thông báo lỗi
            return false;
        }

        $conn = connectDB();
        $stmt = $conn->prepare("INSERT INTO taikhoan (tentk, hoten, email, diachi, matkhau, id_quyen) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$tentk, $hoten, $email, $diachi, $matkhau, $id_quyen]);
    }

    public static function findLogin($tentk)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM taikhoan WHERE tentk = ?");
        $stmt->execute([$tentk]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function all()
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM taikhoan");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($matk)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT * FROM taikhoan WHERE matk=?");
        $stmt->execute([$matk]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($matk, $data)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("UPDATE taikhoan SET hoten=?, email=?, diachi=?, matkhau=? WHERE matk=?");
        return $stmt->execute([$data['hoten'], $data['email'], $data['diachi'], $data['matkhau'], $matk]);
    }

    public static function delete($matk)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("DELETE FROM taikhoan WHERE matk=?");
        return $stmt->execute([$matk]);
    }

    // Thêm các hàm khác nếu cần cho quản lý thành viên
}

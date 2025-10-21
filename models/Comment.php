<?php
class Comment
{
    public static function allByProduct($product_id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT c.*, tv.tentv FROM binhluan c JOIN thanhvien tv ON c.matv = tv.id WHERE c.masp = ? ORDER BY c.ngaybinhluan DESC");
        $stmt->execute([$product_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($data)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("INSERT INTO binhluan (masp, matv, noidung, ngaybinhluan) VALUES (?, ?, ?, ?)");
        return $stmt->execute([
            $data['masp'],
            $data['matv'],
            $data['noidung'],
            $data['ngaybinhluan']
        ]);
    }

    public static function findByProduct($product_id)
    {
        $conn = connectDB();
        $stmt = $conn->prepare("SELECT c.*, tv.tentv FROM binhluan c JOIN thanhvien tv ON c.matv = tv.id WHERE c.masp = ? ORDER BY c.ngaybinhluan DESC");
        $stmt->execute([$product_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
